<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LowerthirdResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'parent_id' => $this->parent_id,
            'parent_type' => $this->parent_type,
            'parent' => $this->when($this->relationLoaded('parent'), function () {
                if ($this->parent_type === 'brand') {
                    return new BrandResource($this->parent);
                } else {
                    return new FolderResource($this->parent);
                }
            }),
            'designs_count' => $this->whenCounted('designs'),
            'designs' => DesignResource::collection($this->whenLoaded('designs')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}