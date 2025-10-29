<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class StoreRacelapRequest extends FormRequest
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
            'user_id' => ["required", "integer", "exists:users,id"],
            'circuit_id' => ["required", "integer", "exists:circuits,id"],
            'car_id' => ["nullable", "exists:cars,id"],
            'time' => ["required", 'date_format:H:i:s'],
            'date' => ['required', 'date', 'before_or_equal:today'],
            "video" => [
                "nullable",
                "string",
                "regex:/^(https?:\/\/)?(www\.)?(tiktok\.com\/.*|youtube\.com\/.*|youtu\.be\/.*)$/"
            ],
            "status" => ["nullable", "string", "in:pending, approved, rejected"],
            "image.0.file" => ["required", File::types(["jpeg", "png", "jpg"])->max(2048)],
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'status' => $this->input('status', 'pending'), // Set default value if not provided
        ]);
    }
}
