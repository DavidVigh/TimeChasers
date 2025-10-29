<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRacelapWeatherRequest extends FormRequest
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
            "racelap_id" => ["required", "integer", "exists:racelaps,id"],
            "daytime" => ["required", "in:Morning, Afternoon, Evening, Dusk/Dawn"],
            "wind_speed" => ["required", "numeric", "between:0.1,100"],
            "humidity" => ["required", "integer", "between:0,100"],
            "precipitation" => ["required", "in:drizzle,rain,sleet,snow,icep ellets,graupel,hail"]
        ];
    }
}
