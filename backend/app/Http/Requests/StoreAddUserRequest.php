<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAddUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => ["required", "string", "unique:users", "between:3,25"],
            'firstname' => ["required", "string"],
            'lastname' => ["required", "string"],
            'email' => ["required", "string", "email", "unique:users"],
            'phone' => ["nullable", "string", "regex:/^(\+|0{0,2})([0-9\s\-\(\)]{8,20})$/"],
            'birth' => ["required", "date", "before:today"],
            'role' => ["required", "in:admin,user"],
            'password' => ["required", "string", "confirmed", "min:8"]
            
        ];
    }
}
