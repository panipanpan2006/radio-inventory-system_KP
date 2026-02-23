<?php

namespace App\Http\Controllers;

use App\Http\Requests\BorrowEquipmentRequest;
use App\Services\BorrowingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BorrowingController extends Controller{
    protected $borrowingService;
    public function __construct(BorrowingService $borrowingService){
        $this->borrowingService = $borrowingService;
    }

    public function index(Request $request): JsonResponse{
        $borrowings = $this->borrowingService->getAllBorrowings($request->all());
        return response()->json([
            'success' => true,
            'data' => $borrowings
        ]);
    }

    public function store(BorrowEquipmentRequest $request): JsonResponse{
        $result = $this->borrowingService->borrowEquipment($request->validated());

        // Ensure status code matches success flag
        $statusCode = $result['success'] ? 201 : 400;

        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $statusCode);
    }

    public function show($id): JsonResponse{
        $borrowing = $this->borrowingService->getBorrowingById($id);
        if (!$borrowing) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi peminjaman tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $borrowing
        ]);
    }

    public function active(): JsonResponse{
        $activeBorrowings = $this->borrowingService->getActiveBorrowings();
        return response()->json([
            'success' => true,
            'data' => $activeBorrowings
        ]);
    }

    public function activeByUser(Request $request): JsonResponse
    {
        $userId = (int) $request->query('user_id');
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'user_id wajib diisi'
            ], 422);
        }

        $borrowings = $this->borrowingService->getActiveBorrowingsByUser($userId);
        return response()->json([
            'success' => true,
            'data' => $borrowings
        ]);
    }

    public function userBorrowings(): JsonResponse{
        $authId = Auth::id();
        $userId = (int) $authId;
        /** @var int $userId */
        $userBorrowings = $this->borrowingService->getUserBorrowings($userId);
        return response()->json([
            'success' => true,
            'data' => $userBorrowings
        ]);
    }

    public function indexView()
    {
        return view('borrowings.index');
    }

    public function showCreate()
    {
        $availableEquipment = \App\Models\Equipment::where('status_id', 1)->get();
        $users = \App\Models\User::where('is_active', true)->get();
        return view('borrowings.create', compact('availableEquipment', 'users'));
    }

    public function showScanBorrow()
    {
        return view('borrowings.scan');
    }

    public function showManualBorrow()
    {
        $workers = \App\Models\User::with('role')
            ->whereHas('role', function ($q) {
                $q->where('name', 'Pekerja');
            })
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('borrowings.manual', compact('workers'));
    }

    public function showReviewBorrow()
    {
        return view('borrowings.review');
    }

    public function showDetail($id)
    {
        $borrowing = \App\Models\BorrowingTransaction::with('equipment', 'borrower', 'officer', 'returnTransaction')->findOrFail($id);
        return view('borrowings.show', compact('borrowing'));
    }

    public function storeWeb(\App\Http\Requests\BorrowEquipmentRequest $request)
    {
        $result = $this->borrowingService->borrowEquipment($request->validated());

        if (!$result['success']) {
            return back()->withErrors(['error' => $result['message']]);
        }

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dicatat');
    }

    public function showQuickBorrow()
    {
        return view('borrowings.quick-borrow');
    }

    public function workerHistoryView()
    {
        return view('borrowings.worker-history');
    }

    public function workerHistoryData(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $search = trim((string) $request->query('search', ''));
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $perPage = $request->query('per_page', '10');

        $query = \App\Models\BorrowingTransaction::with([
                'officer',
                'details.equipment.type',
                'returnTransaction.receiverOfficer',
                'returnTransaction.details'
            ])
            ->where('borrower_id', $userId);

        if (!empty($startDate)) {
            $query->whereDate('borrow_date', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $query->whereDate('borrow_date', '<=', $endDate);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                    ->orWhereHas('officer', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('details.equipment', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
            });
        }

        $query->latest('borrow_date');

        if ($perPage !== 'all') {
            $limit = (int) $perPage;
            if ($limit > 0) {
                $query->limit($limit);
            }
        }

        $transactions = $query->get();

        $items = $transactions->map(function ($tx) {
            $returnTx = $tx->returnTransaction;
            $borrowDate = $tx->borrow_date;
            $returnDate = $returnTx?->return_date;
            $borrowTime = !empty($tx->borrow_time) ? substr((string) $tx->borrow_time, 0, 8) : null;
            $returnTime = !empty($returnTx?->return_time) ? substr((string) $returnTx->return_time, 0, 8) : null;

            $borrowAt = $borrowDate
                ? Carbon::parse($borrowDate->toDateString() . ' ' . ($borrowTime ?: '00:00:00'))
                : null;
            $returnAt = $returnDate
                ? Carbon::parse($returnDate->toDateString() . ' ' . ($returnTime ?: '00:00:00'))
                : null;

            $durationText = '-';
            if ($borrowAt && $returnAt) {
                $diff = $borrowAt->diff($returnAt);
                $hours = ($diff->days * 24) + $diff->h;
                $minutes = $diff->i;
                $durationText = trim("{$hours} jam {$minutes} menit");
            }

            $equipmentCodes = ($tx->details ?? collect())
                ->map(fn($d) => $d->equipment?->code)
                ->filter()
                ->implode(', ');

            $conditions = '-';
            if ($returnTx && $returnTx->details) {
                $hasDamage = $returnTx->details->contains(fn($d) => (bool) $d->is_damaged);
                $conditions = $hasDamage ? 'Ada Kerusakan' : 'Semua Baik';
            } elseif ($tx->status === 'borrowed') {
                $conditions = 'Belum dikembalikan';
            }

            return [
                'transaction_code' => $tx->transaction_code,
                'status' => $tx->status,
                'borrow_date' => $borrowDate?->toDateString(),
                'borrow_time' => $borrowTime,
                'borrow_at' => $borrowAt?->toIso8601String(),
                'return_date' => $returnDate?->toDateString(),
                'return_time' => $returnTime,
                'return_at' => $returnAt?->toIso8601String(),
                'duration' => $durationText,
                'officer_name' => $tx->officer?->name ?? '-',
                'receiver_name' => $returnTx?->receiverOfficer?->name ?? '-',
                'equipment_codes' => $equipmentCodes ?: '-',
                'conditions' => $conditions
            ];
        })->toArray();

        return response()->json([
            'success' => true,
            'data' => $items
        ]);
    }

    public function storeQuickBorrow(Request $request)
    {
        $request->validate([
            'borrower_id' => 'required|exists:users,id',
            'equipment_ids' => 'required|string',
            'expected_return_date' => 'nullable|date|after:today',
            'shift' => 'nullable|in:Pagi,Siang,Malam',
            'notes' => 'nullable|string|max:500'
        ]);

        // Parse equipment IDs
        $equipmentIds = explode(',', $request->equipment_ids);

        // Create transaction
        $transactionCode = 'BRW-' . date('Y') . '-' . str_pad(\App\Models\BorrowingTransaction::count() + 1, 3, '0', STR_PAD_LEFT);

        $expectedReturnDate = $request->input('expected_return_date') ?: now()->addDay()->toDateString();
        $shift = $request->input('shift') ?: 'Pagi';

        $transaction = \App\Models\BorrowingTransaction::create([
            'transaction_code' => $transactionCode,
            'borrower_id' => $request->borrower_id,
            'officer_id' => Auth::id(),
            'borrow_date' => now(),
            'borrow_time' => now()->format('H:i:s'),
            'expected_return_date' => $expectedReturnDate,
            'status' => 'borrowed',
            'notes' => $request->notes
        ]);

        // Create borrowing details
        foreach ($equipmentIds as $equipmentId) {
            \App\Models\BorrowingDetail::create([
                'transaction_id' => $transaction->id,
                'equipment_id' => $equipmentId,
                'borrowed_condition' => 'good',
                'notes' => 'Shift: ' . $shift,
                'created_at' => now()
            ]);

            // Update equipment status to borrowed
            \App\Models\Equipment::where('id', $equipmentId)->update(['status_id' => 2]);
        }

        // Redirect to invoice
        return redirect()->route('borrowings.invoice', ['id' => $transaction->id]);
    }

    public function showInvoice($id)
    {
        $transaction = \App\Models\BorrowingTransaction::with([
            'borrower.role',
            'officer.role',
            'details.equipment.type',
            'details.equipment.status'
        ])->findOrFail($id);

        return view('borrowings.invoice', compact('transaction'));
    }

    public function downloadInvoicePDF($id)
    {
        $transaction = \App\Models\BorrowingTransaction::with([
            'borrower.role',
            'officer.role',
            'details.equipment.type',
            'details.equipment.status'
        ])->findOrFail($id);

        // Generate PDF using DomPDF
        $pdf = app('dompdf.wrapper')->loadView('borrowings.invoice-pdf', compact('transaction'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf->download("invoice-{$transaction->transaction_code}.pdf");
    }
}

