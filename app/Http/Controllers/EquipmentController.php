<?php

namespace App\Http\Controllers;

use App\Services\EquipmentService;
use App\Models\BorrowingDetail;
use App\Models\Equipment;
use App\Http\Requests\EquipmentRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class EquipmentController extends Controller{
    protected $equipmentService;
    public function __construct(EquipmentService $equipmentService){
        $this->equipmentService = $equipmentService;
    }

    public function index(Request $request): JsonResponse{
        $equipment = $this->equipmentService->getAllEquipment($request->all());
        return response()->json([
            'success' => true,
            'data' => $equipment
        ]);
    }

    public function store(EquipmentRequest $request): JsonResponse{
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('equipment-images', 'public');
            $data['image_path'] = $path;
            $data['image_uploaded_by'] = Auth::id();
            $data['image_uploaded_at'] = now();
        }

        $result = $this->equipmentService->createEquipment($data);
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['success'] ? 201 : 400);
    }

    public function show($id): JsonResponse{
        $equipment = $this->equipmentService->getEquipmentById($id);
        if (!$equipment) {
            return response()->json([
                'success' => false,
                'message' => 'Equipment tidak ditemukan'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $equipment
        ]);
    }

    public function update(EquipmentRequest $request, $id): JsonResponse{
        $equipment = Equipment::find($id);
        $data = $request->validated();

        if ($equipment && $request->hasFile('image')) {
            if ($equipment->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($equipment->image_path);
            }
            $path = $request->file('image')->store('equipment-images', 'public');
            $data['image_path'] = $path;
            $data['image_uploaded_by'] = Auth::id();
            $data['image_uploaded_at'] = now();
        }

        $result = $this->equipmentService->updateEquipment($id, $data);
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['success'] ? 200 : 400);
    }

    public function destroy($id): JsonResponse{
        if (Auth::check() && Auth::user()?->role?->name !== 'Manager') {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus alat'
            ], 403);
        }
        $result = $this->equipmentService->deleteEquipment($id);
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message']
        ], $result['success'] ? 200 : 400);
    }

    public function scanQR($code): JsonResponse{
        $equipment = $this->equipmentService->getEquipmentByCode($code);
        if (!$equipment) {
            return response()->json([
                'success' => false,
                'message' => 'Equipment tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $equipment
        ]);
    }

    public function generateQR($id): JsonResponse{
        $result = $this->equipmentService->generateQRCode($id);
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['success'] ? 200 : 400);
    }

    public function statusSummary(): JsonResponse{
        $summary = $this->equipmentService->getStatusSummary();
        return response()->json([
            'success' => true,
            'data' => $summary
        ]);
    }

    public function indexView()
    {
        $equipmentTypes = \App\Models\EquipmentType::whereIn('name', ['Handy Talky', 'Baterai', 'Tablet'])->get();
        $equipmentStatuses = \App\Models\EquipmentStatus::all();
        $equipmentCounts = [
            'total' => \App\Models\Equipment::count(),
            'handy_talky' => \App\Models\Equipment::whereHas('type', fn($q) => $q->where('name', 'Handy Talky'))->count(),
            'baterai' => \App\Models\Equipment::whereHas('type', fn($q) => $q->where('name', 'Baterai'))->count(),
            'tablet' => \App\Models\Equipment::whereHas('type', fn($q) => $q->where('name', 'Tablet'))->count(),
        ];
        return view('equipment.index', compact('equipmentTypes', 'equipmentStatuses', 'equipmentCounts'));
    }

    public function showCreate()
    {
        $equipmentTypes = \App\Models\EquipmentType::whereIn('name', ['Handy Talky', 'Baterai', 'Tablet'])->get();
        $equipmentStatuses = \App\Models\EquipmentStatus::all();
        return view('equipment.create', compact('equipmentTypes', 'equipmentStatuses'));
    }

    public function showEdit($id)
    {
        $equipment = \App\Models\Equipment::with('type', 'status')->findOrFail($id);
        $equipmentTypes = \App\Models\EquipmentType::whereIn('name', ['Handy Talky', 'Baterai', 'Tablet'])->get();
        $equipmentStatuses = \App\Models\EquipmentStatus::all();
        return view('equipment.edit', compact('equipment', 'equipmentTypes', 'equipmentStatuses'));
    }

    public function showDetail($id)
    {
        $equipment = \App\Models\Equipment::with('type', 'status', 'imageUploader', 'imageDeleter')->findOrFail($id);
        $equipmentCount = \App\Models\Equipment::count();
        $initialPayload = $this->buildBorrowingHistoryPayload($equipment->id, 10, 1);
        $initialHistory = $initialPayload['history'];
        $initialPagination = $initialPayload['pagination'];
        return view('equipment.show', compact('equipment', 'equipmentCount', 'initialHistory', 'initialPagination'));
    }

    public function storeWeb(EquipmentRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('equipment-images', 'public');
            $data['image_path'] = $path;
            $data['image_uploaded_by'] = Auth::id();
            $data['image_uploaded_at'] = now();
        }

        $result = $this->equipmentService->createEquipment($data);

        if (!$result['success']) {
            return back()->withErrors($result['errors'] ?? ['error' => $result['message']]);
        }

        return redirect()->route('equipment.index')->with('success', 'Equipment berhasil ditambahkan');
    }

    public function updateWeb(EquipmentRequest $request, $id)
    {
        $equipment = \App\Models\Equipment::findOrFail($id);
        $data = $request->validated();

        if ($request->boolean('remove_image')) {
            if ($equipment->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($equipment->image_path);
            }
            $data['image_path'] = null;
            $data['image_uploaded_by'] = null;
            $data['image_uploaded_at'] = null;
            $data['image_deleted_by'] = Auth::id();
            $data['image_deleted_at'] = now();
        }

        if ($request->hasFile('image')) {
            if ($equipment->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($equipment->image_path);
            }
            $path = $request->file('image')->store('equipment-images', 'public');
            $data['image_path'] = $path;
            $data['image_uploaded_by'] = Auth::id();
            $data['image_uploaded_at'] = now();
            $data['image_deleted_by'] = null;
            $data['image_deleted_at'] = null;
        }

        $result = $this->equipmentService->updateEquipment($id, $data);

        if (!$result['success']) {
            return back()->withErrors($result['errors'] ?? ['error' => $result['message']]);
        }

        return redirect()->route('equipment.show', $id)->with('success', 'Equipment berhasil diupdate');
    }

    public function borrowingHistory(Request $request, $id): JsonResponse
    {
        $equipment = Equipment::find($id);

        if (!$equipment) {
            return response()->json([
                'success' => false,
                'message' => 'Equipment tidak ditemukan'
            ], 404);
        }

        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min($perPage, 50));
        $page = max(1, (int) $request->query('page', 1));
        $cacheKey = sprintf('equipment:%d:history:page:%d:per:%d', $equipment->id, $page, $perPage);

        $payload = Cache::remember(
            $cacheKey,
            now()->addSeconds(30),
            fn () => $this->buildBorrowingHistoryPayload($equipment->id, $perPage, $page)
        );

        return response()->json([
            'success' => true,
            'data' => $payload['history'],
            'pagination' => $payload['pagination']
        ]);
    }

    private function buildBorrowingHistoryPayload(int $equipmentId, int $perPage, int $page): array
    {
        $formatTime = function ($time, $fallbackDate = null): ?string {
            if ($time) {
                return substr((string) $time, 0, 5);
            }

            if ($fallbackDate) {
                try {
                    return Carbon::parse($fallbackDate)->format('H:i');
                } catch (\Throwable $e) {
                    return null;
                }
            }

            return null;
        };

        $details = BorrowingDetail::query()
            ->where('borrowing_details.equipment_id', $equipmentId)
            ->join('borrowing_transactions', 'borrowing_transactions.id', '=', 'borrowing_details.transaction_id')
            ->leftJoin('users as borrowers', 'borrowers.id', '=', 'borrowing_transactions.borrower_id')
            ->leftJoin('users as officers', 'officers.id', '=', 'borrowing_transactions.officer_id')
            ->orderByDesc('borrowing_transactions.borrow_date')
            ->orderByDesc('borrowing_transactions.id')
            ->select([
                'borrowing_details.notes',
                'borrowing_details.created_at',
                'borrowing_transactions.id as transaction_id',
                'borrowing_transactions.borrow_date',
                'borrowing_transactions.borrow_time',
                'borrowing_transactions.status',
                'borrowers.name as borrower_name',
                'officers.name as officer_name',
            ])
            ->paginate($perPage, ['*'], 'page', $page);

        $transactionIds = collect($details->items())
            ->pluck('transaction_id')
            ->filter()
            ->values();

        $returnsByTransaction = collect();

        if ($transactionIds->isNotEmpty()) {
            $returnsByTransaction = DB::table('return_transactions')
                ->leftJoin('return_details', function ($join) use ($equipmentId) {
                    $join->on('return_details.return_transaction_id', '=', 'return_transactions.id')
                        ->where('return_details.equipment_id', '=', $equipmentId);
                })
                ->leftJoin('users as transfer_users', 'transfer_users.id', '=', 'return_details.transferred_to_user_id')
                ->whereIn('return_transactions.borrowing_transaction_id', $transactionIds)
                ->select([
                    'return_transactions.borrowing_transaction_id',
                    'return_transactions.return_date',
                    'return_transactions.return_time',
                    'return_details.returned_condition',
                    'return_details.transfer_location',
                    'transfer_users.name as transfer_user_name',
                ])
                ->get()
                ->keyBy('borrowing_transaction_id');
        }

        $history = collect($details->items())->map(function ($row) use ($formatTime, $returnsByTransaction) {
            $borrowDate = $row->borrow_date ? Carbon::parse($row->borrow_date)->format('d M Y') : null;
            $borrowTime = $formatTime($row->borrow_time, $row->borrow_date);
            $borrowedAt = $borrowDate ? trim($borrowDate . ' ' . ($borrowTime ?: '')) : '-';

            $returnInfo = $returnsByTransaction->get($row->transaction_id);
            $returnDate = $returnInfo?->return_date ? Carbon::parse($returnInfo->return_date)->format('d M Y') : null;
            $returnTime = $formatTime($returnInfo?->return_time, $returnInfo?->return_date);
            $returnedAt = $returnDate ? trim($returnDate . ' ' . ($returnTime ?: '')) : '-';

            return [
                'borrower_name' => $row->borrower_name,
                'officer_name' => $row->officer_name,
                'borrowed_date' => $borrowedAt,
                'returned_date' => $returnedAt,
                'status' => $row->status,
                'returned_condition' => $returnInfo?->returned_condition,
                'transfer_user_name' => $returnInfo?->transfer_user_name,
                'transfer_location' => $returnInfo?->transfer_location,
                'notes' => $row->notes,
                'created_at' => $row->created_at,
            ];
        })->values();

        return [
            'history' => $history,
            'pagination' => [
                'current_page' => $details->currentPage(),
                'last_page' => $details->lastPage(),
                'per_page' => $details->perPage(),
                'total' => $details->total(),
                'from' => $details->firstItem(),
                'to' => $details->lastItem(),
            ],
        ];
    }
}
