<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Rules\MatchPassword;

class ProveedorController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','verified','role:admin|vet']);
        $this->authorizeResource(Proveedor::class, 'proveedor');
    }

    /**
     * 📦 Listado de proveedores con buscador
     */
    public function index(Request $request)
    {
        $q = Proveedor::query()->orderBy('nombre');

        // Filtro por texto
        if ($search = trim($request->query('q'))) {
            $q->where(function ($sub) use ($search) {
                $sub->where('nombre', 'like', "%{$search}%")
                    ->orWhere('ruc', 'like', "%{$search}%")
                    ->orWhere('telefono', 'like', "%{$search}%")
                    ->orWhere('correo', 'like', "%{$search}%");
            });
        }

        $proveedors = $q->paginate(10)->withQueryString();

        return view('proveedors.index', compact('proveedors', 'search'));
    }

    /**
     * 📄 Mostrar formulario de registro
     */
    public function create()
    {
        return view('proveedors.create');
    }

    /**
     * 🧾 Guardar nuevo proveedor
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'    => ['required','string','max:100'],
            'ruc'       => ['nullable','string','max:15', Rule::unique('proveedors','ruc')],
            'telefono'  => ['nullable','string','max:30'],
            'correo'    => ['nullable','email','max:100'],
            'direccion' => ['nullable','string','max:255'],
        ]);

        Proveedor::create($validated);

        return redirect()
            ->route('proveedor.index')
            ->with('message', '¡Proveedor registrado correctamente!');
    }

    /**
     * 🧍 Mostrar detalle de proveedor
     */
    public function show(Proveedor $proveedor)
    {
        // Puedes mostrar los productos asociados si lo deseas
        $proveedor->load('productos');
        return view('proveedors.show', compact('proveedor'));
    }

    /**
     * ✏️ Editar proveedor
     */
    public function edit(Proveedor $proveedor)
    {
        return view('proveedors.edit', compact('proveedor'));
    }

    /**
     * 💾 Actualizar proveedor
     */
    public function update(Request $request, Proveedor $proveedor)
    {
        $validated = $request->validate([
            'nombre'    => ['required','string','max:100'],
            'ruc'       => ['nullable','string','max:15', Rule::unique('proveedors','ruc')->ignore($proveedor->id)],
            'telefono'  => ['nullable','string','max:30'],
            'correo'    => ['nullable','email','max:100'],
            'direccion' => ['nullable','string','max:255'],
        ]);

        $proveedor->update($validated);

        return redirect()
            ->route('proveedor.index')
            ->with('message', '¡Proveedor actualizado con éxito!');
    }

    /**
     * 🗑️ Eliminar proveedor (pide contraseña)
     */
    public function destroy(Request $request, Proveedor $proveedor)
    {
        $request->validate(['password' => ['required', new MatchPassword]]);

        // Si deseas impedir eliminar si tiene productos asociados:
        if ($proveedor->productos()->count() > 0) {
            return back()->with('error', 'No puedes eliminar un proveedor con productos asociados.');
        }

        $proveedor->delete();

        return redirect()
            ->route('proveedor.index')
            ->with('message', '¡Proveedor eliminado correctamente!');
    }
}
