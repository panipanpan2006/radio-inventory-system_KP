<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model{
    protected $table = 'audit_logs';
    protected $fillable = [
        'user_id', 'table_name', 'operation',
        'record_id', 'old_value', 'new_value', 'ip_address'
    ];

    public $timestamps = false;
    protected $casts = [
        'old_value' => 'array',
        'new_value' => 'array',
        'created_at' => 'datetime'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
