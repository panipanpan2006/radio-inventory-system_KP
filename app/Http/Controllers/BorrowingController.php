<?php

namespace App\Http\Controllers;

use App\Http\Requests\BorrowEquipmentRequest;
use App\Services\BorrowingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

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
}
