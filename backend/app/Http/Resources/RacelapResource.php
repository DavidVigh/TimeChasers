<?php

namespace App\Http\Resources;

use App\Models\RacelapWeather;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RacelapResource extends JsonResource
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
            "time" => $this->time,
            "date" => Carbon::parse($this->date)->format("Y-m-d"),
            "video" => $this->video,
            "status" => $this->status,
            "user" => new UserResource($this->whenLoaded("user")),
            "circuit" => new CircuitResource($this->whenLoaded("circuit")),
            "car" => new CarResource($this->whenLoaded("car")),
            "racelapWeather" => new RacelapWeatherResource($this->whenLoaded("racelapWeather")),
            "comments" => CommentResource::collection($this->whenLoaded("comments")),
            "image" => new RacelapProofImageResource($this->whenLoaded("image")),
        ];
    }
}
