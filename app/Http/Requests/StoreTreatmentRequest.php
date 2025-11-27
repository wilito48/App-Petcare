<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTreatmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // La autorización se maneja en TreatmentPolicy
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nombre'          => ['required', 'string', 'min:5', 'max:50'],
            'dosis'           => ['required', 'numeric', 'min:1', 'max:999'],
            'fecha_caducidad' => ['required', 'date', 'after:today'],
            'tipo'            => ['required', 'in:medicina,vacuna'],
            'descripcion'     => ['nullable', 'string', 'max:1000'],
            'frecuencia'      => ['required', 'in:diaria,semanal,mensual,única_vez'],
            'estado'          => ['required', 'in:activo,suspendido,finalizado'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nombre.required'          => 'El nombre del tratamiento es obligatorio.',
            'nombre.min'               => 'El nombre debe tener al menos :min caracteres.',
            'nombre.max'               => 'El nombre no puede exceder :max caracteres.',
            'dosis.required'           => 'La dosis es obligatoria.',
            'dosis.numeric'            => 'La dosis debe ser un número.',
            'dosis.min'                => 'La dosis mínima es :min.',
            'dosis.max'                => 'La dosis máxima es :max.',
            'fecha_caducidad.required' => 'La fecha de caducidad es obligatoria.',
            'fecha_caducidad.date'     => 'La fecha de caducidad debe ser una fecha válida.',
            'fecha_caducidad.after'    => 'La fecha de caducidad debe ser posterior a hoy.',
            'tipo.required'            => 'El tipo de tratamiento es obligatorio.',
            'tipo.in'                  => 'El tipo debe ser medicina o vacuna.',
            'descripcion.max'          => 'La descripción no puede exceder :max caracteres.',
            'frecuencia.required'      => 'La frecuencia es obligatoria.',
            'frecuencia.in'            => 'La frecuencia debe ser: diaria, semanal, mensual o única_vez.',
            'estado.required'          => 'El estado es obligatorio.',
            'estado.in'                => 'El estado debe ser: activo, suspendido o finalizado.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'nombre'          => 'nombre del tratamiento',
            'dosis'           => 'dosis',
            'fecha_caducidad' => 'fecha de caducidad',
            'tipo'            => 'tipo',
            'descripcion'     => 'descripción',
            'frecuencia'      => 'frecuencia',
            'estado'          => 'estado',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Agregar user_id automáticamente
        $this->merge([
            'user_id' => $this->user()->id,
        ]);
    }
}
