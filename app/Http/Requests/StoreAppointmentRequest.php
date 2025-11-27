<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'canal' => $this->input('canal', 'web'),
            'inicio' => $this->input('inicio') ? date('Y-m-d H:i:s', strtotime($this->input('inicio'))) : null,
            'fin'    => $this->input('fin') ? date('Y-m-d H:i:s', strtotime($this->input('fin'))) : null,
            'motivo' => $this->filled('motivo') ? trim($this->motivo) : null,
            'notas'  => $this->filled('notas')  ? trim($this->notas)  : null,
        ]);

        if (Auth::check()) {
            $u = Auth::user();
            $isClient = method_exists($u, 'hasRole')
                ? ($u->hasRole('client') || $u->hasRole('cliente'))
                : (($u->role ?? null) === 'client' || ($u->role ?? null) === 'cliente');

            if ($isClient && empty($this->owner_id)) {
                $this->merge(['owner_id' => optional($u->owner)->id]);
            }
        }
    }

    public function rules(): array
    {
        $rules = [
            'owner_id' => ['required','integer','exists:owners,id'],

            // La mascota debe existir y estar ligada al owner_id dado
            'pet_id'   => [
                'required','integer',
                Rule::exists('pets','id')->where(fn($q) =>
                    $q->where('owner_id', $this->input('owner_id'))
                ),
            ],

            'vet_id'   => ['required','integer','exists:users,id'],
            'inicio'   => ['required','date'],
            'fin'      => ['required','date','after:inicio'],
            'tipo'     => ['required','in:consulta,vacuna,baño,cirugia,emergencia'],
            'motivo'   => ['nullable','string','max:255'],
            'notas'    => ['nullable','string'],
            'canal'    => ['required','in:web,recep,tel'],
        ];

        // Sólo admin/vet puede tocar precio
        $user = auth()->user();
        if ($user && ($user->hasRole('admin') || $user->hasRole('vet'))) {
            $rules['precio'] = ['nullable','numeric','min:0'];
        }

        // Regla adicional: no permitir inicio en el pasado (tolerancia 5 min)
        $rules['inicio'][] = function($attribute, $value, $fail) {
            $start = Carbon::parse($value);
            if ($start->lt(now()->subMinutes(5))) {
            $fail('La hora de inicio no puede estar en el pasado.');
            }
        };

        // ML Fields
        $rules['confirmacion_metodo']  = ['nullable', 'in:email,sms,llamada,whatsapp'];
        $rules['satisfaccion']         = ['nullable', 'integer', 'min:1', 'max:5'];
        $rules['duracion_real']        = ['nullable', 'integer', 'min:0', 'max:480'];
        $rules['diagnostico_principal'] = ['nullable', 'string', 'max:255'];
        $rules['peso_registrado']      = ['nullable', 'numeric', 'min:0', 'max:200'];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'fin.after' => 'La hora de finalización debe ser posterior al inicio.',
            'tipo.in'   => 'El tipo de cita no es válido.',
            'canal.in'  => 'El canal debe ser web, recep o tel.',
            'pet_id.exists' => 'La mascota no pertenece al propietario seleccionado.',
        ];
    }
}
