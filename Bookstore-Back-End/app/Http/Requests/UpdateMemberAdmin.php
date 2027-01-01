<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberAdmin extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255|unique:admin,first_name,' . $this->route('id'),
            'last_name' => 'required|string|max:255|unique:admin,last_name,' . $this->route('id'),
            'email' => 'required|string|email|max:255|unique:admin,email,' . $this->route('id'),
            'status' => 'required|boolean',
            'phone_number' => 'nullable|string|max:20|unique:admin,phone_number,' . $this->route('id'),
            'admin_role' => 'sometimes|nullable|in:admin,super_admin,stock',
        ];
    }
    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Email must be a valid email address.',
            'phone_number.unique' => 'Phone number has already been taken.',
            'admin_role.in' => 'Admin role must be either admin, super_admin, or stock.',
            'status.required' => 'Status is required.',
            'status.boolean' => 'Status must be a boolean value.',
        ];
    }
}
