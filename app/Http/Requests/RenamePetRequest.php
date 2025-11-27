<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RenamePetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // La autorización se maneja en la Policy (PetPolicy::rename)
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
            'nombre' => ['required', 'string', 'max:50'],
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
            'nombre.required' => 'El nombre de la mascota es obligatorio.',
            'nombre.max'      => 'El nombre no puede tener más de 50 caracteres.',
        ];
    }
}
