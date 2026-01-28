<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentStatus extends Model{
    protected $fillable = ['status_name', 'description'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function equipment(){
        return $this->hasMany(Equipment::class, 'status_id');
    }
}
