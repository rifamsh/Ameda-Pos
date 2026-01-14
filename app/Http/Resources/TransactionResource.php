<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'total_price' => $this->total_price,
            'cash_amount' => $this->cash_amount,
            'change' => $this->cash_amount - $this->total_price, // Hitung kembalian otomatis
            'created_at' => $this->created_at->format('d-m-Y H:i'),
            'cashier' => $this->user->name,
            'items' => TransactionDetailResource::collection($this->whenLoaded('details')),
        ];
    }
}
