<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReturnResource extends JsonResource{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array{
        return [
            'id' => $this->id,
            'transaction_code' => $this->transaction_code,
            'borrowing_transaction' => [
                'id' => $this->borrowingTransaction->id,
                'transaction_code' => $this->borrowingTransaction->transaction_code,
                'borrow_date' => $this->borrowingTransaction->borrow_date?->format('Y-m-d H:i:s'),
                'borrower' => [
                    'id' => $this->borrowingTransaction->borrower->id,
                    'nik' => $this->borrowingTransaction->borrower->nik,
                    'name' => $this->borrowingTransaction->borrower->name,
                ],
            ],
            'receiver_officer' => [
                'id' => $this->receiverOfficer->id,
                'name' => $this->receiverOfficer->name,
                'role' => $this->receiverOfficer->role->name,
            ],
            'return_date' => $this->return_date?->format('Y-m-d H:i:s'),
            'status' => $this->status,
            'notes' => $this->notes,
            'items' => $this->when(
                $this->relationLoaded('details'),
                fn() => $this->details->map(fn($detail) => [
                    'id' => $detail->id,
                    'equipment' => [
                        'id' => $detail->equipment->id,
                        'code' => $detail->equipment->code,
                        'name' => $detail->equipment->name,
                        'type' => $detail->equipment->type->name,
                    ],
                    'returned_condition' => $detail->returned_condition,
                    'damage_description' => $detail->damage_description,
                    'is_damaged' => $detail->is_damaged,
                ])
            ),
            'items_count' => $this->when(
                $this->relationLoaded('details'),
                fn() => $this->details->count()
            ),
            'damaged_items_count' => $this->when(
                $this->relationLoaded('details'),
                fn() => $this->details->where('is_damaged', true)->count()
            ),
            'duration_hours' => $this->borrowingTransaction->borrow_date
                ->diffInHours($this->return_date),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
