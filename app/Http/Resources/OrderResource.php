<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user' => new UserResource($this->whenLoaded('user')),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'total' => $this->total_amount ?? $this->attributes['total_amount'] ?? null,
            'status' => $this->status ?? null,
            'created_at' => $this->created_at,
        ];
    }
}
