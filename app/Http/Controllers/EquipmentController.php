<?php

namespace App\Http\Controllers;

use App\Services\EquipmentService;
use App\Models\Equipment;
use App\Http\Requests\EquipmentRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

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
        return view('equipment.show', compact('equipment', 'equipmentCount'));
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

    public function borrowingHistory($id): JsonResponse
    {
        $equipment = Equipment::with([
            'borrowingDetails.transaction.borrower',
            'borrowingDetails.transaction.officer',
            'borrowingDetails.transaction.returnTransaction.details'
        ])
            ->find($id);

        if (!$equipment) {
            return response()->json([
                'success' => false,
                'message' => 'Equipment tidak ditemukan'
            ], 404);
        }

        $formatTime = function ($time, $fallbackDate = null) {
            if ($time) {
                return substr((string) $time, 0, 5);
            }
            if ($fallbackDate) {
                return optional($fallbackDate)->format('H:i');
            }
            return null;
        };

        $history = $equipment->borrowingDetails->map(function($detail) use ($formatTime) {
            $returnTransaction = $detail->transaction->returnTransaction;
            $returnDetail = $returnTransaction?->details
                ?->firstWhere('equipment_id', $detail->equipment_id);
            $borrowDate = optional($detail->transaction->borrow_date)->format('d M Y');
            $borrowTime = $formatTime($detail->transaction->borrow_time, $detail->transaction->borrow_date);
            $borrowedAt = $borrowDate ? trim($borrowDate . ' ' . ($borrowTime ?: '')) : '-';
            $returnDate = optional($returnTransaction?->return_date)->format('d M Y');
            $returnTime = $formatTime($returnTransaction?->return_time, $returnTransaction?->return_date);
            $returnedAt = $returnDate ? trim($returnDate . ' ' . ($returnTime ?: '')) : '-';

            return [
                'borrower_name' => $detail->transaction->borrower->name,
                'officer_name' => $detail->transaction->officer->name,
                'borrowed_date' => $borrowedAt,
                'returned_date' => $returnedAt,
                'status' => $detail->transaction->status,
                'returned_condition' => $returnDetail?->returned_condition,
                'notes' => $detail->notes,
                'created_at' => $detail->created_at
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }
}
