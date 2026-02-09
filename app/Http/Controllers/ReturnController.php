<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturnEquipmentRequest;
use App\Http\Requests\ReturnEquipmentBatchRequest;
use App\Services\ReturnService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReturnController extends Controller{
    protected $returnService;
    public function __construct(ReturnService $returnService){
        $this->returnService = $returnService;
    }

    public function index(Request $request): JsonResponse{
        $returns = $this->returnService->getAllReturns($request->all());
        return response()->json([
            'success' => true,
            'data' => $returns
        ]);
    }

    public function store(ReturnEquipmentRequest $request): JsonResponse{
        $data = $request->validated();
        if ($request->hasFile('damage_photo')) {
            $data['damage_photo'] = $request->file('damage_photo');
        }
        if ($request->hasFile('lost_form_scan')) {
            $data['lost_form_scan'] = $request->file('lost_form_scan');
        }
        $result = $this->returnService->returnEquipment($data);
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['success'] ? 201 : 400);
    }

    public function show($id): JsonResponse{
        $return = $this->returnService->getReturnById($id);
        if (!$return) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi pengembalian tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $return
        ]);
    }

    public function indexView()
    {
        return view('returns.index');
    }

    public function showCreate()
    {
        return view('returns.create');
    }

    public function showCreateItems(Request $request)
    {
        $borrowingId = $request->query('borrowing_id');
        $borrowing = null;

        if (!empty($borrowingId)) {
            $borrowing = \App\Models\BorrowingTransaction::with([
                'borrower',
                'officer',
                'details.equipment.type'
            ])->find($borrowingId);
        }

        return view('returns.create-items', [
            'borrowingId' => $borrowingId,
            'borrowing' => $borrowing
        ]);
    }

    public function showDetail($id)
    {
        $return = \App\Models\ReturnTransaction::with('borrowingTransaction.equipment', 'borrowingTransaction.borrower')->findOrFail($id);
        return view('returns.show', compact('return'));
    }

    public function storeWeb(\App\Http\Requests\ReturnEquipmentRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('damage_photo')) {
            $data['damage_photo'] = $request->file('damage_photo');
        }
        if ($request->hasFile('lost_form_scan')) {
            $data['lost_form_scan'] = $request->file('lost_form_scan');
        }
        $result = $this->returnService->returnEquipment($data);

        if (!$result['success']) {
            return back()->withErrors(['error' => $result['message']]);
        }

        return redirect()->route('returns.index')->with('success', 'Pengembalian berhasil dicatat');
    }

    public function storeBatch(ReturnEquipmentBatchRequest $request)
    {
        $data = $request->validated();

        $errors = [];
        $results = [];

        foreach ($data['items'] as $item) {
            $payload = [
                'borrowing_transaction_id' => $data['borrowing_transaction_id'],
                'receiver_officer_id' => $data['receiver_officer_id'],
                'equipment_id' => $item['equipment_id'],
                'condition' => $item['condition'],
                'damage_description' => $item['damage_description'] ?? null,
                'damage_photo' => $item['damage_photos'] ?? null
            ];

            $result = $this->returnService->returnEquipment($payload);
            $results[] = $result;

            if (!$result['success']) {
                $errors[] = $result['message'];
            }
        }

        if (!empty($errors)) {
            return back()->withErrors(['error' => implode('\n', $errors)])->withInput();
        }

        return redirect()->route('returns.index')->with('success', 'Pengembalian berhasil dicatat');
    }
}
