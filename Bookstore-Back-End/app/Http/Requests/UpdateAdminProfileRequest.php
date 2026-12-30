<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdminProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
     public function rules(): array
    {
        return [
            'first_name' => ['required','string','max:255'],
            'last_name' => ['required','nullable','string','max:255'],
            'email' => [ 'required', 'string', 'email', 'max:255'],
            'phone_number' => ['required', 'nullable', 'string', 'max:20', Rule::unique('admin', 'phone_number')->ignore($this->user()->id)],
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
        ];
    }
}
