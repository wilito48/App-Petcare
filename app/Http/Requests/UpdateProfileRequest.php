<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // El usuario solo puede actualizar su propio perfil
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'  => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email,' . $this->user()->id
            ],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required'           => 'El nombre es obligatorio.',
            'email.required'          => 'El correo electrónico es obligatorio.',
            'email.email'             => 'Debe ingresar un correo electrónico válido.',
            'email.unique'            => 'Este correo ya está registrado.',
            'profile_photo.image'     => 'El archivo debe ser una imagen.',
            'profile_photo.mimes'     => 'La imagen debe ser de tipo: jpeg, png, jpg o gif.',
            'profile_photo.max'       => 'La imagen no puede pesar más de 2MB.',
        ];
    }
}
