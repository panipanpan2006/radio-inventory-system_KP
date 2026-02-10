<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnTransaction extends Model{
    protected $fillable = [
        'transaction_code', 'borrowing_transaction_id',
        'receiver_officer_id', 'return_date', 'return_time', 'status', 'notes'
    ];

    protected $casts = [
        'return_date' => 'datetime',
        'return_time' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function borrowingTransaction(){
        return $this->belongsTo(BorrowingTransaction::class, 'borrowing_transaction_id');
    }

    public function receiverOfficer(){
        return $this->belongsTo(User::class, 'receiver_officer_id');
    }

    public function details(){
        return $this->hasMany(ReturnDetail::class, 'return_transaction_id');
    }
}
