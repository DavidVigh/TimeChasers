<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RacelapWeatherResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "racelap_id" => $this->racelap_id,
            "daytime" => $this->daytime,
            "wind_speed" => $this->wind_speed . " km/h",
            "humidity" => $this->humidity . "%",
            "precipitation" => $this->precipitation
        ];
    }
}
