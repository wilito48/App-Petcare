<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // Solo admin puede actualizar datos de la empresa
        return $this->user()->hasRole('admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'nombre'       => ['required', 'string', 'max:100'],
            'ruc'          => ['required', 'string', 'max:20'],
            'direccion'    => ['nullable', 'string', 'max:255'],
            'telefono'     => ['nullable', 'string', 'max:30'],
            'logo'         => ['nullable', 'image', 'max:2048'],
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
            'nombre.required'   => 'El nombre de la empresa es obligatorio.',
            'ruc.required'      => 'El RUC es obligatorio.',
            'ruc.max'           => 'El RUC no puede tener más de 20 caracteres.',
            'logo.image'        => 'El logo debe ser una imagen.',
            'logo.max'          => 'El logo no puede pesar más de 2MB.',
        ];
    }
}
