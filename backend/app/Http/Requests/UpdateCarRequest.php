<?php

namespace App\Http\Requests;

use App\Models\Car;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\File;

class UpdateCarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $id = $this->route("id");
        $car = Car::findOrFail($id);
        return Gate::authorize("update", $car)->allowed();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ["required", "string", "max:50"], 
            'weight' => ["required", "integer", "min:0", "max:50000"], 
            'gearbox' => ["required", "in:Manual,Automatic"], 
            'power_hp' => ["required", "integer", "min:0", "max:5000"], 
            'power_kw' => ["required", "integer", "min:0", "max:3700"], 
            "fuel_type" => ["required", "in:Petrol,Diesel,Electric,Hybrid"], 
            "drivetrain" => ["required", "in:FWD,RWD,AWD,4WD"],
            "images" => ["nullable", "array", "max:6"],
            "images.*.file" => ["required", File::types(["jpeg", "png", "jpg"])->max(2048)],
            'user_id' => ['nullable', 'exists:users,id']
        ];
    }
}
