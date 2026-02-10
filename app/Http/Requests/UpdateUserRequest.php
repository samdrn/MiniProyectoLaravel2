<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'username' => "required|unique:users,username,$userId",
            'email' => "required|email|unique:users,email,$userId",
        ];
    }
}