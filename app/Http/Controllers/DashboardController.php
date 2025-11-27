<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;


/**
 * @method bool hasRole(string $role)
 */
class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Verificar si el usuario está autenticado
        if (!$user) {
            return redirect()->route('login');
        }

        // Redirigir según el rol
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('vet')) {
            return redirect()->route('vet.dashboard');
        }

        if ($user->hasRole('client')) {
            return redirect()->route('client.dashboard');
        }

        // Fallback para usuarios sin rol asignado
        return redirect('/')
            ->with('error', 'No tienes un rol asignado. Por favor, contacta al administrador.');
    }
}