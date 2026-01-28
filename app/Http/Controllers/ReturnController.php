<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturnEquipmentRequest;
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
        $result = $this->returnService->returnEquipment($request->validated());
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
        $activeBorrowings = \App\Models\BorrowingTransaction::where('status', 'active')->with('equipment', 'borrower')->get();
        return view('returns.create', compact('activeBorrowings'));
    }

    public function showDetail($id)
    {
        $return = \App\Models\ReturnTransaction::with('borrowingTransaction.equipment', 'borrowingTransaction.borrower')->findOrFail($id);
        return view('returns.show', compact('return'));
    }

    public function storeWeb(\App\Http\Requests\ReturnEquipmentRequest $request)
    {
        $result = $this->returnService->returnEquipment($request->validated());

        if (!$result['success']) {
            return back()->withErrors(['error' => $result['message']]);
        }

        return redirect()->route('returns.index')->with('success', 'Pengembalian berhasil dicatat');
    }
}
