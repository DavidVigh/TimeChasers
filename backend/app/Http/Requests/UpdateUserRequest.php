<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $id = $this->route("id");
        $user = User::findOrFail($id);
        return Gate::authorize("update", $user)->allowed();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('id');
        return [
            'username' => ["required", "string", Rule::unique('users', 'username')->ignore($userId), "between:3,25"],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'birth' => ['required', 'date', 'before:today'],
            'phone' => ['nullable', 'string', "regex:/^(\+|0{0,2})([0-9\s\-\(\)]{8,20})$/"],
            'role' => ["nullable", "in:admin,user"],
            'description' => ["nullable", "string", "max:1000"],
            'password' => ["nullable", "string", "confirmed", "min:8"],
            "image.*.file" => ["required", File::types(["jpeg", "png", "jpg"])->max(2048)],
        ];
    }
}
