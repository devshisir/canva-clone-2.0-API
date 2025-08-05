<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DesignResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'json_data' => $this->json_data,
            'lowerthird_id' => $this->lowerthird_id,
            'lowerthird' => new LowerthirdResource($this->whenLoaded('lowerthird')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}