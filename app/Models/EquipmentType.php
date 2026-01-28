<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentType extends Model{
    protected $fillable = ['name', 'description'];
    public $timestamps = false;
    protected $casts = [
        'created_at' => 'datetime'
    ];

    public function equipment(){
        return $this->hasMany(Equipment::class, 'type_id');
    }
}
