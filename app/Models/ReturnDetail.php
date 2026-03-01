<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class ReturnDetail extends Model{
    protected $fillable = [
        'return_transaction_id', 'equipment_id',
        'returned_condition', 'damage_description', 'damage_photo_path', 'lost_form_path',
        'is_damaged', 'transferred_to_user_id', 'transfer_location'
    ];

    public $timestamps = false;
    protected $casts = [
        'is_damaged' => 'boolean',
        'created_at' => 'datetime'
    ];

    public function returnTransaction(){
        return $this->belongsTo(ReturnTransaction::class, 'return_transaction_id');
    }

    public function equipment(){
        return $this->belongsTo(Equipment::class);
    }

    public function transferredToUser(){
        return $this->belongsTo(User::class, 'transferred_to_user_id');
    }

    public function scopeDamaged($query){
        return $query->where('is_damaged', true);
    }
}
