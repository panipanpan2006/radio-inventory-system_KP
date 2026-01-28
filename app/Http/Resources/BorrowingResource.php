<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BorrowingResource extends JsonResource{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array{
        return [
            'id' => $this->id,
            'transaction_code' => $this->transaction_code,
            'borrower' => [
                'id' => $this->borrower->id,
                'nik' => $this->borrower->nik,
                'name' => $this->borrower->name,
                'email' => $this->borrower->email,
            ],
            'officer' => [
                'id' => $this->officer->id,
                'name' => $this->officer->name,
                'role' => $this->officer->role->name,
            ],
            'borrow_date' => $this->borrow_date?->format('Y-m-d H:i:s'),
            'expected_return_date' => $this->expected_return_date?->format('Y-m-d H:i:s'),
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
                    'borrowed_condition' => $detail->borrowed_condition,
                    'notes' => $detail->notes,
                ])
            ),
            'items_count' => $this->when(
                $this->relationLoaded('details'),
                fn() => $this->details->count()
            ),
            'return_transaction' => $this->when(
                $this->relationLoaded('returnTransaction') && $this->returnTransaction,
                fn() => [
                    'id' => $this->returnTransaction->id,
                    'transaction_code' => $this->returnTransaction->transaction_code,
                    'return_date' => $this->returnTransaction->return_date?->format('Y-m-d H:i:s'),
                    'status' => $this->returnTransaction->status,
                ]
            ),
            'duration_hours' => $this->when(
                $this->relationLoaded('returnTransaction') && $this->returnTransaction,
                fn() => $this->borrow_date->diffInHours($this->returnTransaction->return_date)
            ),
            'is_active' => $this->status === 'borrowed',
            'is_returned' => $this->status === 'returned',
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
