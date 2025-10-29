<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRacelapRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "circuit_id" => ["required", "integer", "exists:circuits,id"],
            "user_id" => ["required", "integer", "exists:users,id"],
            'time' => ["required", 'date_format:H:i:s'],
            "car_id" => ["nullable", "integer", "exists:cars,id"],
            "date" => ["required", "date"],
            "video" => ["nullable", "string"],
            "status" => ["required", "string", "in:pending,approved,rejected"],

            "environment_details" => ["nullable", "object"],

            "environment_details.daytime" => ["required", "in:Morning,Afternoon,Evening,Dusk/Dawn"],
            "environment_details.wind_speed" => ["required", "numeric", "between:0.1,100"],
            "environment_details.humidity" => ["required", "integer", "between:0,100"],
            "environment_details.precipitation" => ["required", "in:drizzle,rain,sleet,snow,ice pellets,graupel,hail"]
        ];
    }
}
