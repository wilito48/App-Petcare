<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOwnerRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $ownerId = $this->route('owner')->id;

        return [
            "dni"              => ['required', 'string', 'max:15'],
            "nombre"           => ['required', 'string', 'min:2', 'max:100'],
            "apellido_paterno" => ['required', 'string', 'min:2', 'max:60'],
            "apellido_materno" => ['required', 'string', 'min:2', 'max:60'],
            "fecha_nacimiento" => ['nullable', 'date'],
            "sexo"             => ['nullable', 'in:M,F,Otro'],
            "estado_civil"     => ['nullable', 'string', 'max:30'],
            "telefono"         => ['required', 'string', 'min:7', 'max:20'],
            "correo"           => ['required', 'string', 'email', 'max:255', 'unique:owners,correo,' . $ownerId],
            "direccion"        => ['required', 'string', 'min:5', 'max:100'],
            "ubigeo_direccion" => ['nullable', 'string', 'max:40'],
            "user_id"          => ['nullable', 'exists:users,id'],
            
            // ML Fields
            "preferencia_contacto" => ['nullable', 'in:email,telefono,whatsapp,sms'],
            "acepta_marketing"     => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'dni.required'              => 'El DNI es obligatorio.',
            'nombre.required'           => 'El nombre es obligatorio.',
            'apellido_paterno.required' => 'El apellido paterno es obligatorio.',
            'apellido_materno.required' => 'El apellido materno es obligatorio.',
            'telefono.required'         => 'El teléfono es obligatorio.',
            'correo.required'           => 'El correo electrónico es obligatorio.',
            'correo.email'              => 'El correo electrónico debe ser válido.',
            'correo.unique'             => 'Este correo electrónico ya está registrado.',
            'direccion.required'        => 'La dirección es obligatoria.',
        ];
    }
}
