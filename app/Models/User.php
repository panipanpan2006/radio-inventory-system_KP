<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable{
    use HasApiTokens, Notifiable;
    protected $fillable = [
        'nik', 'name', 'email', 'password',
        'role_id', 'is_active', 'phone'
    ];

    protected $hidden = [
        'password', 'remember_token'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function role(){
        return $this->belongsTo(Role::class);
    }

    public function borrowingTransactions(){
        return $this->hasMany(BorrowingTransaction::class, 'borrower_id');
    }

    public function officerBorrowings(){
        return $this->hasMany(BorrowingTransaction::class, 'officer_id');
    }

    public function returnTransactions(){
        return $this->hasMany(ReturnTransaction::class, 'receiver_officer_id');
    }

    public function auditLogs(){
        return $this->hasMany(AuditLog::class);
    }

    // Scopes
    public function scopeActive($query){
        return $query->where('is_active', true);
    }

    public function scopeByRole($query, $roleName){
        return $query->whereHas('role', function($q) use ($roleName) {
            $q->where('name', $roleName);
        });
    }
}
