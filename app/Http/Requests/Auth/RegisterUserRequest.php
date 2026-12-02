<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'register_name' => ['required', 'string', 'max:255'],
            'register_email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'register_password' => ['required', 'string', 'min:8'],
            'register_password_confirmation' => ['required', 'string', 'same:register_password'],
            'terms' => ['accepted'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'register_name.required' => 'Nama lengkap wajib diisi.',
            'register_email.required' => 'Email wajib diisi.',
            'register_email.email' => 'Format email tidak valid.',
            'register_email.unique' => 'Email ini sudah terdaftar.',
            'register_password.required' => 'Kata sandi wajib diisi.',
            'register_password.min' => 'Minimal 8 karakter.',
            'register_password_confirmation.required' => 'Konfirmasi kata sandi wajib diisi.',
            'register_password_confirmation.same' => 'Konfirmasi kata sandi tidak cocok.',
            'terms.accepted' => 'Harap setujui Syarat & Ketentuan dan Kebijakan Privasi.',
        ];
    }
}
