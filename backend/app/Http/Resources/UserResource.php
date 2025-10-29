<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            "username" => $this->username,
            "email" => $this->email,
            "phone" => $this->phone,
            "birth" => $this->birth,
            "role" => $this->role,
            "description" => $this->description,
            "racelaps" => RacelapResource::collection($this->whenLoaded("racelaps")),
            "cars" => CarResource::collection($this->whenLoaded("cars")),
            "image" => $this->whenLoaded("image", function () {
                return new ProfilePictureResource($this->image);
            }),


        ];
    }
}
