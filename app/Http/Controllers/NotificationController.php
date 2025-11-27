<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    /**
     * Mostrar todas las notificaciones del usuario
     * 
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        /** @var User $user */
        $user = auth()->user();
        
        if (!$user instanceof User) {
            abort(403, 'Usuario no autenticado');
        }
        
        $notifications = $user->notifications()->latest()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    /**
     * Marcar una notificación como leída
     * 
     * @param  string  $id
     * @return \Illuminate\Http\RedirectResponse
     */
public function markAsRead($id): RedirectResponse
{
        /** @var User $user */
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión');
        }
        if (!$user instanceof User) {
            abort(403, 'Tipo de usuario no válido');
        }

        try {
            $notification = $user->notifications->find($id);
            if (!$notification) {
                return back()->with('error', 'Notificación no encontrada');
            }
            $notification->markAsRead();
            return back()->with('success', 'Notificación marcada como leída');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al marcar la notificación: ' . $e->getMessage());
        }
    }

    /**
     * Marcar todas las notificaciones como leídas
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function markAllAsRead(): RedirectResponse
    {
        /* @var \App\Models\User $user */
        $user = auth()->user();

        // Marca cada notificación no leída individualmente
        $user->unreadNotifications->each(function ($notification) {
            $notification->markAsRead();
        });

        return back()->with('success', 'Todas las notificaciones marcadas como leídas');
    }

}