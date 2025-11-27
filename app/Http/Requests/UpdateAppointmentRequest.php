<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        // Si sólo llega 'fin', agrega 'inicio' actual para que 'after:inicio' funcione
        if ($this->has('fin') && !$this->has('inicio') && $this->route('appointment')) {
            $this->merge(['inicio' => optional($this->route('appointment'))->inicio]);
        }

        $this->merge([
            'motivo' => $this->filled('motivo') ? trim($this->motivo) : null,
            'notas'  => $this->filled('notas')  ? trim($this->notas)  : null,
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'inicio'   => ['sometimes','date'],
            'fin'      => ['sometimes','date','after:inicio'],
            'tipo'     => ['sometimes','in:consulta,vacuna,baño,cirugia,emergencia'],
            'motivo'   => ['nullable','string','max:255'],
            'notas'    => ['nullable','string'],
            'canal'    => ['nullable','in:web,recep,tel'],
        ];

        // Si cambian owner_id/pet_id, valida pertenencia
        if ($this->has('owner_id')) {
            $rules['owner_id'] = ['required','integer','exists:owners,id'];
        }
        if ($this->has('pet_id')) {
            $ownerId = $this->input('owner_id') ?? optional($this->route('appointment'))->owner_id;
            $rules['pet_id'] = [
                'required','integer',
                Rule::exists('pets','id')->where(fn($q) =>
                    $q->where('owner_id', $ownerId)
                ),
            ];
        }

        // Precio sólo para admin/vet
        $user = auth()->user();
        if ($user && ($user->hasRole('admin') || $user->hasRole('vet'))) {
            $rules['precio'] = ['nullable','numeric','min:0'];
        }

        // No permitir mover inicio al pasado (tolerancia 5 min)
        if ($this->has('inicio')) {
            $rules['inicio'][] = function($attribute,$value,$fail){
                $start = Carbon::parse($value);
                if ($start->lt(now()->subMinutes(5))) {
                    $fail('La hora de inicio no puede estar en el pasado.');
                }
            };
        }

        // ML Fields
        $rules['confirmacion_metodo']  = ['nullable', 'in:email,sms,llamada,whatsapp'];
        $rules['satisfaccion']         = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['duracion_real']        = ['nullable', 'integer', 'min:0', 'max:480'];
        $rules['diagnostico_principal'] = ['nullable', 'string', 'max:255'];
        $rules['peso_registrado']      = ['nullable', 'numeric', 'min:0', 'max:200'];

        return $rules;
    }
}
