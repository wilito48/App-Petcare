<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdoptionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // La autorización se maneja en el controlador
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
            'pet_id'          => ['required', 'exists:App\Models\Pet,id'],
            'owner_id'        => ['nullable', 'exists:App\Models\Owner,id'],
            'estado'          => ['nullable', 'in:pendiente,aprobada,rechazada'],
            'fecha_solicitud' => ['nullable', 'date'],
            'fecha_resolucion'=> ['nullable', 'date'],
            'notas'           => ['nullable', 'string', 'max:5000'],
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
            'pet_id.required'          => 'Debe seleccionar una mascota.',
            'pet_id.exists'            => 'La mascota seleccionada no existe.',
            'estado.required'          => 'El estado es obligatorio.',
            'estado.in'                => 'El estado debe ser: pendiente, aprobada o rechazada.',
            'fecha_solicitud.required' => 'La fecha de solicitud es obligatoria.',
            'fecha_solicitud.date'     => 'La fecha de solicitud debe ser una fecha válida.',
            'notas.max'                => 'Las notas no pueden tener más de 5000 caracteres.',
        ];
    }
}
