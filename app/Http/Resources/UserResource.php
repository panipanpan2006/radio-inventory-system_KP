<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array{
        return [
            'id' => $this->id,
            'nik' => $this->nik,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'is_active' => $this->is_active,
            'role' => [
                'id' => $this->role->id,
                'name' => $this->role->name,
                'description' => $this->role->description,
            ],
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            // Conditional data
            'total_borrowings' => $this->when(
                $this->relationLoaded('borrowingTransactions'),
                fn() => $this->borrowingTransactions->count()
            ),
            'active_borrowings' => $this->when(
                $this->relationLoaded('borrowingTransactions'),
                fn() => $this->borrowingTransactions->where('status', 'borrowed')->count()
            ),
        ];
    }
}
