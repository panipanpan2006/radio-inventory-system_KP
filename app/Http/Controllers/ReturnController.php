<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturnEquipmentRequest;
use App\Http\Requests\ReturnEquipmentBatchRequest;
use App\Services\ReturnService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\ReturnTransaction;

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

    public function showManual()
    {
        $workers = \App\Models\User::with('role')
            ->whereHas('role', function ($q) {
                $q->where('name', 'Pekerja');
            })
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('returns.manual', [
            'workers' => $workers
        ]);
    }

    public function showCreateItems(Request $request)
    {
        $borrowingId = $request->query('borrowing_id');
        $selectedEquipmentId = $request->query('equipment_id');
        $selectedEquipmentIds = $request->query('equipment_ids');
        $borrowing = null;
        $workers = \App\Models\User::with('role')
            ->whereHas('role', function ($q) {
                $q->where('name', 'Pekerja');
            })
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        if (!empty($borrowingId)) {
            $borrowing = \App\Models\BorrowingTransaction::with([
                'borrower',
                'officer',
                'details.equipment.type'
            ])->find($borrowingId);
        }

        return view('returns.create-items', [
            'borrowingId' => $borrowingId,
            'borrowing' => $borrowing,
            'workers' => $workers,
            'selectedEquipmentId' => $selectedEquipmentId,
            'selectedEquipmentIds' => $selectedEquipmentIds,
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

        $returnId = null;
        $returnCode = null;
        $dataResult = $result['data'] ?? null;
        if ($dataResult instanceof \App\Models\ReturnTransaction) {
            $returnId = $dataResult->id;
            $returnCode = $dataResult->transaction_code;
        } elseif (is_object($dataResult) && isset($dataResult->id)) {
            $returnId = $dataResult->id;
            $returnCode = $dataResult->transaction_code ?? null;
        } elseif (is_array($dataResult)) {
            $returnCode = $dataResult['transaction_code'] ?? null;
        }

        if (!$returnId && $returnCode) {
            $returnTransaction = ReturnTransaction::where('transaction_code', $returnCode)->first();
            $returnId = $returnTransaction?->id;
        }

        if ($returnId) {
            return redirect()->route('returns.invoice', $returnId)
                ->with('success', 'Pengembalian berhasil dicatat');
        }

        return redirect()->route('returns.index')->with('success', 'Pengembalian berhasil dicatat');
    }

    public function storeBatch(ReturnEquipmentBatchRequest $request)
    {
        $data = $request->validated();
        $lostFormScan = $request->hasFile('lost_form_scan') ? $request->file('lost_form_scan') : null;

        $errors = [];
        $results = [];
        $returnId = null;
        $returnCode = null;

        foreach ($data['items'] as $item) {
            $payload = [
                'borrowing_transaction_id' => $data['borrowing_transaction_id'],
                'receiver_officer_id' => $data['receiver_officer_id'],
                'equipment_id' => $item['equipment_id'],
                'condition' => $item['condition'],
                'damage_description' => $item['damage_description'] ?? null,
                'damage_photo' => $item['damage_photos'] ?? null,
                'transfer_to_user_id' => $item['transfer_to_user_id'] ?? null,
                'transfer_location' => $item['transfer_location'] ?? null,
            ];

            if ($item['condition'] === 'lost' && $lostFormScan) {
                $payload['lost_form_scan'] = $lostFormScan;
            }

            $result = $this->returnService->returnEquipment($payload);
            $results[] = $result;

            if (!$result['success']) {
                $errors[] = $result['message'];
                continue;
            }

            if ($returnId === null) {
                $dataResult = $result['data'] ?? null;
                if ($dataResult instanceof \App\Models\ReturnTransaction) {
                    $returnId = $dataResult->id;
                    $returnCode = $dataResult->transaction_code;
                } elseif (is_object($dataResult) && isset($dataResult->id)) {
                    $returnId = $dataResult->id;
                    $returnCode = $dataResult->transaction_code ?? null;
                } elseif (is_array($dataResult)) {
                    $returnCode = $dataResult['transaction_code'] ?? null;
                }
            }
        }

        if (!empty($errors)) {
            return back()->withErrors(['error' => implode('\n', $errors)])->withInput();
        }

        if (!$returnId && $returnCode) {
            $returnTransaction = ReturnTransaction::where('transaction_code', $returnCode)->first();
            $returnId = $returnTransaction?->id;
        }

        if ($returnId) {
            return redirect()->route('returns.invoice', $returnId)
                ->with('success', 'Pengembalian berhasil dicatat');
        }

        return redirect()->route('returns.index')->with('success', 'Pengembalian berhasil dicatat');
    }

    public function showInvoice($id)
    {
        $return = ReturnTransaction::with([
            'borrowingTransaction.borrower',
            'receiverOfficer',
            'details.equipment.type'
        ])->findOrFail($id);

        return view('returns.invoice', [
            'return' => $return
        ]);
    }

    public function downloadInvoicePdf($id)
    {
        $return = ReturnTransaction::with([
            'borrowingTransaction.borrower',
            'receiverOfficer',
            'details.equipment.type'
        ])->findOrFail($id);

        $pdf = app('dompdf.wrapper')
            ->loadView('returns.invoice-pdf', [
                'return' => $return
            ])
            ->setPaper('a4', 'portrait');

        return $pdf->download("pengembalian-{$return->transaction_code}.pdf");
    }

    public function downloadLostFormPdf(Request $request)
    {
        $borrowingId = $request->query('borrowing_id');
        $lostIds = collect(explode(',', (string) $request->query('lost_ids')))
            ->filter()
            ->map(fn($id) => (int) $id)
            ->values();

        if (!$borrowingId || $lostIds->isEmpty()) {
            abort(404);
        }

        $borrowing = \App\Models\BorrowingTransaction::with([
            'borrower',
            'officer',
            'details.equipment.type'
        ])->findOrFail($borrowingId);

        $lostItems = $borrowing->details
            ->filter(fn($detail) => $lostIds->contains((int) $detail->equipment_id))
            ->values();

        if ($lostItems->isEmpty()) {
            abort(404);
        }

        $printDate = now('Asia/Jakarta')->translatedFormat('d F Y H:i:s');

        $pdf = app('dompdf.wrapper')
            ->loadView('returns.lost-form-pdf', [
                'borrowing' => $borrowing,
                'lostItems' => $lostItems,
                'printDate' => $printDate,
                'currentOfficer' => Auth::user()
            ])
            ->setPaper('a4', 'portrait');

        return $pdf->download("form-kehilangan-{$borrowing->transaction_code}.pdf");
    }
}
