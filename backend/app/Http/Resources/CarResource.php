<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarResource extends JsonResource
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
            "weight" => $this->weight,
            "gearbox" => $this->gearbox,
            "power_hp" => $this->power_hp,
            "power_kw" => $this->power_kw,
            "fuel_type" => $this->fuel_type,
            "drivetrain" =>$this->drivetrain,
            "user" => new UserResource($this->whenLoaded("user")),
            "images" => CarImageResource::collection($this->whenLoaded("images")),
        ];
    }
}
