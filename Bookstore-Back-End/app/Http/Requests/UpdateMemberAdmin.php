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

            'status' => 'required|boolean',
            'admin_role' => 'sometimes|nullable|in:admin,super_admin,stock',
        ];
    }
    public function messages(): array
    {
        return [
            'admin_role.in' => 'Admin role must be either admin, super_admin, or stock.',
            'status.required' => 'Status is required.',
            'status.boolean' => 'Status must be a boolean value.',
        ];
    }
}
