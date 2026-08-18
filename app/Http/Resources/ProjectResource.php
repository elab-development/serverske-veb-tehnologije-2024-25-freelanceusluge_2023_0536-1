<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'budget' => $this->budget,
            'status' => $this->status,
            'deadline' => $this->deadline,
            'client' => new UserResource($this->whenLoaded('client')),
            'bids_count' => $this->whenCounted('bids'),
            'bids' => BidResource::collection($this->whenLoaded('bids')),
            'created_at' => $this->created_at,
        ];
    }
}