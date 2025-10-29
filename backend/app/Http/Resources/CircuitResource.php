<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CircuitResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "length" => $this->length,
            "country" => $this->country,
            "opening_date" => $this->opening_date,
            "racelaps" => RacelapResource::collection($this->whenLoaded("racelaps"))
        ];
    }
}
