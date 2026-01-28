<?php

namespace App\Http\Controllers;

use App\Services\EquipmentService;
use App\Models\Equipment;
use App\Http\Requests\EquipmentRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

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
        $result = $this->equipmentService->createEquipment($request->validated());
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
        $result = $this->equipmentService->updateEquipment($id, $request->validated());
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['success'] ? 200 : 400);
    }

    public function destroy($id): JsonResponse{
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
        return view('equipment.index', compact('equipmentTypes', 'equipmentStatuses'));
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
        $equipment = \App\Models\Equipment::with('type', 'status')->findOrFail($id);
        return view('equipment.show', compact('equipment'));
    }

    public function storeWeb(EquipmentRequest $request)
    {
        $result = $this->equipmentService->createEquipment($request->validated());

        if (!$result['success']) {
            return back()->withErrors($result['errors'] ?? ['error' => $result['message']]);
        }

        return redirect()->route('equipment.index')->with('success', 'Equipment berhasil ditambahkan');
    }

    public function updateWeb(EquipmentRequest $request, $id)
    {
        $result = $this->equipmentService->updateEquipment($id, $request->validated());

        if (!$result['success']) {
            return back()->withErrors($result['errors'] ?? ['error' => $result['message']]);
        }

        return redirect()->route('equipment.show', $id)->with('success', 'Equipment berhasil diupdate');
    }

    public function borrowingHistory($id): JsonResponse
    {
        $equipment = Equipment::with(['borrowingDetails.transaction.borrower', 'borrowingDetails.transaction.officer'])
            ->find($id);

        if (!$equipment) {
            return response()->json([
                'success' => false,
                'message' => 'Equipment tidak ditemukan'
            ], 404);
        }

        $history = $equipment->borrowingDetails->map(function($detail) {
            return [
                'borrower_name' => $detail->transaction->borrower->name,
                'officer_name' => $detail->transaction->officer->name,
                'borrowed_date' => $detail->transaction->borrow_date,
                'expected_return_date' => $detail->transaction->expected_return_date,
                'status' => $detail->transaction->status,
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
