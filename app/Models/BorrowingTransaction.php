<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowingTransaction extends Model{
    protected $fillable = [
        'transaction_code', 'borrower_id', 'officer_id',
        'borrow_date', 'borrow_time', 'expected_return_date', 'status', 'notes'
    ];

    protected $casts = [
        'borrow_date' => 'datetime',
        'borrow_time' => 'string',
        'expected_return_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function borrower(){
        return $this->belongsTo(User::class, 'borrower_id');
    }

    public function officer(){
        return $this->belongsTo(User::class, 'officer_id');
    }

    public function details(){
        return $this->hasMany(BorrowingDetail::class, 'transaction_id');
    }

    public function returnTransaction(){
        return $this->hasOne(ReturnTransaction::class, 'borrowing_transaction_id');
    }

    // Scopes
    public function scopeActive($query){
        return $query->where('status', 'borrowed');
    }

    public function scopeReturned($query){
        return $query->where('status', 'returned');
    }
}
