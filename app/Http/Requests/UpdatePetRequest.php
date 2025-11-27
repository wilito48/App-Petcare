<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization handled by PetPolicy
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $petId = $this->route('pet')->id;
        
        return [
            "nombre"          => ['required', 'string', 'min:3', 'max:30'],
            "raza"            => ['required', 'string', 'min:5', 'max:50'],
            "color"           => ['required', 'string', 'min:3', 'max:25'],
            "specie_id"       => ['required', 'exists:App\Models\Specie,id'],
            "observaciones"   => ['required', 'min:5'],
            "sexo"            => ['required'],
            "foto"            => ['nullable', 'image', 'max:5120'],
            "owner_id"        => ['nullable', 'min:0'],
            "nacimiento"      => ['nullable', 'date'],
            "peso_actual"     => ['nullable', 'numeric', 'max:200'],
            "vacunas_al_dia"  => ['nullable', 'boolean'],
            "alergias"        => ['nullable', 'string', 'max:255'],
            "activo"          => ['nullable', 'boolean'],
            "adoptable"       => ['nullable', 'boolean'],
            "fecha_consulta"  => ['nullable', 'date', 'after:yesterday'],
            "edad"            => ['nullable', 'string', 'max:20'],
            
            // ML Fields
            "microchip"             => ['nullable', 'string', 'max:50', 'unique:pets,microchip,' . $petId],
            "esterilizado"          => ['nullable', 'boolean'],
            "fecha_esterilizacion"  => ['nullable', 'date', 'before_or_equal:today'],
            "condiciones_cronicas"  => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nombre.required'        => 'El nombre de la mascota es obligatorio.',
            'nombre.min'             => 'El nombre debe tener al menos :min caracteres.',
            'nombre.max'             => 'El nombre no puede exceder :max caracteres.',
            'raza.required'          => 'La raza es obligatoria.',
            'raza.min'               => 'La raza debe tener al menos :min caracteres.',
            'color.required'         => 'El color es obligatorio.',
            'specie_id.required'     => 'La especie es obligatoria.',
            'specie_id.exists'       => 'La especie seleccionada no es válida.',
            'observaciones.required' => 'Las observaciones son obligatorias.',
            'observaciones.min'      => 'Las observaciones deben tener al menos :min caracteres.',
            'sexo.required'          => 'El sexo es obligatorio.',
            'foto.image'             => 'El archivo debe ser una imagen.',
            'foto.max'               => 'La imagen no puede ser mayor a 5MB.',
            'nacimiento.date'        => 'La fecha de nacimiento debe ser una fecha válida.',
            'peso_actual.numeric'    => 'El peso debe ser un número.',
            'peso_actual.max'        => 'El peso máximo es :max kg.',
            'fecha_consulta.after'   => 'La fecha de consulta debe ser hoy o posterior.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'nombre'         => 'nombre',
            'raza'           => 'raza',
            'color'          => 'color',
            'specie_id'      => 'especie',
            'observaciones'  => 'observaciones',
            'sexo'           => 'sexo',
            'foto'           => 'foto',
            'owner_id'       => 'dueño',
            'nacimiento'     => 'fecha de nacimiento',
            'peso_actual'    => 'peso actual',
            'vacunas_al_dia' => 'vacunas al día',
            'alergias'       => 'alergias',
        ];
    }
}
