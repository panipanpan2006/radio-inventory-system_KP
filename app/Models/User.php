<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class User extends Authenticatable{
    use HasApiTokens, Notifiable;
    protected $fillable = [
        'nik', 'name', 'email', 'password',
        'role_id', 'is_active', 'phone', 'qr_code_path', 'qr_code_data', 'qr_refreshed_at', 'profile_photo_path', 'custom_qr_path'
    ];

    protected $hidden = [
        'password', 'remember_token'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'email_verified_at' => 'datetime',
        'qr_refreshed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $appends = [
        'qr_code_url',
        'profile_photo_url',
        'custom_qr_url'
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

    // QR Code Generation
    public function generateQRCode(){
        try {
            $generatedAt = Carbon::now();

            // Create QR data: USER-{ID}-{NIK}-{NAME}
            $qrData = "USER-{$this->id}-{$this->nik}-{$this->name}-QR{$generatedAt->format('YmdHis')}";

            // Generate QR Code
            $qrCode = new QrCode($qrData);
            $qrCode->setSize(300);
            $qrCode->setMargin(10);

            $writer = new SvgWriter();
            $result = $writer->write($qrCode);

            // Save to storage
            $fileName = "qr_user_{$this->id}_{$this->nik}.svg";
            $path = "qr_codes/users/{$fileName}";

            Storage::disk('public')->put($path, $result->getString());

            // Update user record
            $this->qr_code_path = $path;
            $this->qr_code_data = $qrData;
            if (Schema::hasColumn('users', 'qr_refreshed_at')) {
                $this->qr_refreshed_at = $generatedAt;
            }
            $this->save();

            return [
                'success' => true,
                'path' => $path,
                'url' => Storage::url($path)
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function getQRCodeUrlAttribute(){
        return $this->qr_code_path ? Storage::url($this->qr_code_path) : null;
    }

    public function getProfilePhotoUrlAttribute(){
        return $this->profile_photo_path ? Storage::url($this->profile_photo_path) : null;
    }

    public function getCustomQrUrlAttribute(){
        return $this->custom_qr_path ? Storage::url($this->custom_qr_path) : null;
    }
}
