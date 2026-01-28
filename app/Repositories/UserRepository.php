<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserRepository{
    protected $model;
    public function __construct(User $model){
        $this->model = $model;
    }

    public function all(array $filters = []){
        $query = $this->model->with('role');

        // Filter by role
        if (isset($filters['role_id'])) {
            $query->where('role_id', $filters['role_id']);
        }

        // Filter by status
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        // Search by name, nik, or email
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }
        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function find($id){
        return $this->model->with(['role', 'borrowingTransactions'])->find($id);
    }

    public function findByEmail($email){
        return $this->model->where('email', $email)->first();
    }

    public function findByNik($nik){
        return $this->model->where('nik', $nik)->first();
    }

    public function create(array $data){
        return $this->model->create($data);
    }

    public function update($id, array $data){
        $user = $this->find($id);
        if ($user) {
            $user->update($data);
            return $user->fresh('role');
        }
        return null;
    }

    public function delete($id){
        $user = $this->find($id);
        if ($user) {
            return $user->delete();
        }
        return false;
    }

    public function activate($id){
        DB::statement('CALL sp_activate_user(?, @status)', [$id]);
        $result = DB::select('SELECT @status as status');
        return [
            'success' => $result[0]->status === 'SUCCESS',
            'message' => $result[0]->status
        ];
    }

    public function getByRole($roleName){
        return $this->model->whereHas('role', function($query) use ($roleName) {
            $query->where('name', $roleName);
        })->get();
    }

    public function getActiveUsers(){
        return $this->model->where('is_active', true)->with('role')->get();
    }
}
