<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReniecDataResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'dni' => $this->dni,
            'nombres' => $this->nombres,
            'apellido_paterno' => $this->apellido_paterno,
            'apellido_materno' => $this->apellido_materno,
            'nombre_completo' => $this->nombres . ' ' . $this->apellido_paterno . ' ' . $this->apellido_materno,
            'fecha_nacimiento' => $this->fecha_nacimiento?->format('Y-m-d'),
            'edad' => $this->when($this->fecha_nacimiento, function () {
                return $this->fecha_nacimiento->age;
            }),
            'direccion' => $this->direccion,
            'ubigeo_direccion' => $this->ubigeo_direccion,      
            'sexo' => $this->sexo == '1' ? 'M' : 'F',
            'estado_civil' => $this->estado_civil,             
            'nombre_madre' => $this->nombre_madre,
            'nombre_padre' => $this->nombre_padre,
        ];
    }

}