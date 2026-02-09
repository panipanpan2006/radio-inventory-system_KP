<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ReturnIssueMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $payload;

    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    public function build()
    {
        $condition = $this->payload['condition'] ?? '-';
        $mail = $this->subject('Laporan Pengembalian: ' . strtoupper($condition))
            ->view('emails.return-issue')
            ->with($this->payload);

        $damagePhotoPath = $this->payload['damage_photo_path'] ?? null;
        $damagePaths = [];
        if (is_string($damagePhotoPath)) {
            $decoded = json_decode($damagePhotoPath, true);
            $damagePaths = is_array($decoded) ? $decoded : [$damagePhotoPath];
        } elseif (is_array($damagePhotoPath)) {
            $damagePaths = $damagePhotoPath;
        }

        foreach ($damagePaths as $path) {
            if ($path && Storage::disk('public')->exists($path)) {
                $mail->attach(Storage::disk('public')->path($path));
            }
        }

        $lostFormPath = $this->payload['lost_form_path'] ?? null;
        if ($lostFormPath && Storage::disk('public')->exists($lostFormPath)) {
            $mail->attach(Storage::disk('public')->path($lostFormPath));
        }

        return $mail;
    }
}
