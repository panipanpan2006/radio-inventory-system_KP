<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowingDetail extends Model{
    protected $fillable = [
        'transaction_id', 'equipment_id',
        'borrowed_condition', 'notes'
    ];

    public $timestamps = false;
    protected $casts = [
        'created_at' => 'datetime'
    ];

    public function transaction(){
        return $this->belongsTo(BorrowingTransaction::class, 'transaction_id');
    }

    public function equipment(){
        return $this->belongsTo(Equipment::class);
    }
}
