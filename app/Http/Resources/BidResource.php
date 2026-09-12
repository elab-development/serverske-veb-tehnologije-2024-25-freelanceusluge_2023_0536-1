<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BidResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'proposed_price' => $this->proposed_price,
            'proposed_deadline' => $this->proposed_deadline,
            'message' => $this->message,
            'status' => $this->status,
            'freelancer' => new UserResource($this->whenLoaded('freelancer')),
            'created_at' => $this->created_at,
        ];
    }
}