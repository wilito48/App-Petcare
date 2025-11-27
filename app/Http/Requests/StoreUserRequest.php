<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization handled by UserPolicy
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'name'                  => ['required', 'string', 'min:3', 'max:50'],
            'email'                 => ['required', 'string', 'email', 'max:255', 'unique:App\Models\User,email'],
            'password'              => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()->symbols()],
            'password_confirmation' => ['required'],
        ];

        // Validación específica de rol (nuevo sistema) o admin (legado)
        if ($this->filled('role')) {
            $rules['role'] = ['required', 'in:admin,vet,client'];
        } else {
            $rules['admin'] = ['required', 'in:0,1'];
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required'                  => 'El nombre es obligatorio.',
            'name.min'                       => 'El nombre debe tener al menos :min caracteres.',
            'name.max'                       => 'El nombre no puede exceder :max caracteres.',
            'email.required'                 => 'El correo electrónico es obligatorio.',
            'email.email'                    => 'El correo electrónico debe ser válido.',
            'email.unique'                   => 'Este correo electrónico ya está registrado.',
            'password.required'              => 'La contraseña es obligatoria.',
            'password.confirmed'             => 'Las contraseñas no coinciden.',
            'password_confirmation.required' => 'Debes confirmar la contraseña.',
            'role.required'                  => 'El rol es obligatorio.',
            'role.in'                        => 'El rol seleccionado no es válido.',
            'admin.required'                 => 'Debes especificar si es administrador.',
            'admin.in'                       => 'El valor de admin debe ser 0 o 1.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name'                  => 'nombre',
            'email'                 => 'correo electrónico',
            'password'              => 'contraseña',
            'password_confirmation' => 'confirmación de contraseña',
            'role'                  => 'rol',
            'admin'                 => 'administrador',
        ];
    }
}
