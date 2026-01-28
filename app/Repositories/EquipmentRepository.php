<?php

namespace App\Repositories;

use App\Models\Equipment;
use Illuminate\Support\Facades\DB;

class EquipmentRepository{
    protected $model;
    public function __construct(Equipment $model){
        $this->model = $model;
    }

    public function all(array $filters = []){
        $query = $this->model->with(['type', 'status']);
        // Filter by type
        if (isset($filters['type_id'])) {
            $query->where('type_id', $filters['type_id']);
        }

        // Filter by status
        if (isset($filters['status_id'])) {
            $query->where('status_id', $filters['status_id']);
        }

        // Filter by status code
        if (isset($filters['status_code'])) {
            $query->whereHas('status', function($q) use ($filters) {
                $q->where('status_code', $filters['status_code']);
            });
        }

        // Search by code or name
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%");
            });
        }
        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function find($id){
        return $this->model->with(['type', 'status'])->find($id);
    }

    public function findByCode($code){
        return $this->model->with(['type', 'status'])->where('code', $code)->first();
    }

    public function create(array $data){
        return $this->model->create($data);
    }

    public function update($id, array $data){
        $equipment = $this->find($id);
        if ($equipment) {
            $equipment->update($data);
            return $equipment->fresh(['type', 'status']);
        }
        return null;
    }

    public function delete($id){
        $equipment = $this->find($id);
        if ($equipment) {
            return $equipment->delete();
        }
        return false;
    }

    public function getAvailable(){
        return $this->model->whereHas('status', function($query) {
            $query->where('status_code', 'AVAILABLE');
        })->with(['type', 'status'])->get();
    }

    public function getBorrowed(){
        return $this->model->whereHas('status', function($query) {
            $query->where('status_code', 'BORROWED');
        })->with(['type', 'status'])->get();
    }

    public function getDamaged(){
        return $this->model->whereHas('status', function($query) {
            $query->where('status_code', 'DAMAGED');
        })->with(['type', 'status'])->get();
    }

    public function getByType($typeId){
        return $this->model->where('type_id', $typeId)
            ->with(['type', 'status'])
            ->get();
    }

    public function checkAvailability(array $equipmentIds): array{
        $ids = implode(',', $equipmentIds);
        DB::statement('CALL sp_check_equipment_availability(?, @available, @unavailable)', [$ids]);
        $result = DB::select('SELECT @available as available, @unavailable as unavailable');
        return [
            'all_available' => (bool) $result[0]->available,
            'unavailable_items' => $result[0]->unavailable
        ];
    }

    public function getStatusSummary(){
        return DB::select('CALL sp_get_equipment_status_summary()');
    }
}
