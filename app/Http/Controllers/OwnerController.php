<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use App\Models\Pet;
use Illuminate\Http\Request;
use App\Http\Requests\StoreOwnerRequest;
use App\Http\Requests\UpdateOwnerRequest;

class OwnerController extends Controller
{
    // Constructor limpio, sin reglas hardcodeadas


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
public function store(StoreOwnerRequest $request)
{
    // Validando todos los datos completos del dueño
    $data = $request->validated();

    Owner::create($data);

    if($request->filled('pet_id') && $request->pet_id != 0){
        $pet = Pet::findOrFail($request->pet_id);
        return redirect()->route('pet.edit', $pet);
    }
    return redirect()->route('pet.create')->with('message','¡Se ha registrado al dueño exitosamente!');
}


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Owner  $owner
     * @return \Illuminate\Http\Response
     */
public function update(UpdateOwnerRequest $request, Owner $owner, Pet $pet)
{
    // Validando todos los datos del dueño (exceptuando el unique de correo para sí mismo)
    $data = $request->validated();

    $owner->update($data);

    return redirect()->route('pet.edit',$pet)->with('message','¡Se ha modificado la información del dueño con éxito!');
}

}
