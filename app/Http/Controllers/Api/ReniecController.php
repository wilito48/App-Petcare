<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReniecData;
use App\Http\Resources\ReniecDataResource;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReniecController extends Controller
{
    public function buscarPorDni($dni)
    {
        $persona = ReniecData::where('dni', $dni)->firstOrFail();
        return response()->json([
            'success' => true,
            'data' => new ReniecDataResource($persona)
        ]);
    }

public function buscarPorNombre($nombre)
{
    $nombre = trim($nombre);
    if (strlen($nombre) < 3) {
        return response()->json([
            'success' => false,
            'error' => 'Debe ingresar al menos 3 caracteres para buscar'
        ], 400);
    }

    // Normalizar y preparar términos de búsqueda
    $terminos = collect(explode(' ', strtoupper($nombre)))
        ->filter(fn($t) => strlen($t) >= 3)
        ->map(fn($t) => "+{$t}*")
        ->implode(' ');

    if (empty($terminos)) {
        return response()->json([
            'success' => false,
            'error' => 'No se encontraron términos válidos para buscar'
        ], 400);
    }

    try {
        $personas = ReniecData::query()
            ->whereRaw("MATCH(nombres, apellido_paterno, apellido_materno) 
                       AGAINST(? IN BOOLEAN MODE)", [$terminos])
            ->orderByRaw("
                CASE 
                    WHEN CONCAT(nombres, ' ', apellido_paterno, ' ', apellido_materno) LIKE ? THEN 1
                    WHEN CONCAT(apellido_paterno, ' ', apellido_materno) LIKE ? THEN 2
                    WHEN CONCAT(apellido_paterno, ' ', nombres) LIKE ? THEN 3
                    ELSE 4
                END
            ", [$nombre . '%', $nombre . '%', $nombre . '%'])
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'total' => $personas->count(),
            'data' => ReniecDataResource::collection($personas)
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => 'Error al realizar la búsqueda: ' . $e->getMessage()
        ], 500);
    }
}

}