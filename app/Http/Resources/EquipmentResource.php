<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EquipmentResource extends JsonResource{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array{
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'type' => [
                'id' => $this->type->id,
                'name' => $this->type->name,
                'description' => $this->type->description,
            ],
            'status' => [
                'id' => $this->status->id,
                'code' => $this->status->status_code,
                'name' => $this->status->status_name,
                'description' => $this->status->description,
            ],
            'qr_code_path' => $this->qr_code_path,
            'qr_code_url' => $this->qr_code_path
                ? url('storage/' . $this->qr_code_path)
                : null,
            'condition_notes' => $this->condition_notes,
            'is_available' => $this->status->status_code === 'AVAILABLE',
            'is_borrowed' => $this->status->status_code === 'BORROWED',
            'is_damaged' => $this->status->status_code === 'DAMAGED',
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            // Conditional: Last borrower info
            'last_borrower' => $this->when(
                $this->relationLoaded('borrowingDetails'),
                fn() => $this->borrowingDetails->last()?->transaction->borrower->name
            ),
        ];
    }
}
