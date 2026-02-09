<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model{
    protected $table = 'equipment';
    protected $fillable = [
        'code', 'name', 'type_id', 'status_id',
        'serial_number', 'purchase_date', 'warranty_end',
        'location', 'description', 'qr_code_path', 'condition_notes',
        'image_path', 'image_uploaded_by', 'image_uploaded_at',
        'image_deleted_by', 'image_deleted_at'
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'warranty_end' => 'date',
        'image_uploaded_at' => 'datetime',
        'image_deleted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function type(){
        return $this->belongsTo(EquipmentType::class, 'type_id');
    }

    public function status(){
        return $this->belongsTo(EquipmentStatus::class, 'status_id');
    }

    public function borrowingDetails(){
        return $this->hasMany(BorrowingDetail::class);
    }

    public function returnDetails(){
        return $this->hasMany(ReturnDetail::class);
    }

    public function imageUploader(){
        return $this->belongsTo(User::class, 'image_uploaded_by');
    }

    public function imageDeleter(){
        return $this->belongsTo(User::class, 'image_deleted_by');
    }

    // Scopes
    public function scopeAvailable($query){
        return $query->whereHas('status', function($q) {
            $q->where('status_name', 'Available');
        });
    }

    public function scopeBorrowed($query){
        return $query->whereHas('status', function($q) {
            $q->where('status_name', 'Borrowed');
        });
    }

    public function scopeDamaged($query){
        return $query->whereHas('status', function($q) {
            $q->where('status_name', 'Damaged');
        });
    }

    public function scopeByType($query, $typeId){
        return $query->where('type_id', $typeId);
    }
}
