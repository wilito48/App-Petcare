<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class NewPetNotification extends Notification
{
    use Queueable;
    
    public $pet;
    
    public function __construct($pet)
    {
        $this->pet = $pet;
    }
    
    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }
    
    public function toDatabase($notifiable)
    {
        $user = auth()->user();
        $registeredBy = $user ? $user->name : 'Sistema';
        $userRole = $user ? $user->roles->first()->name ?? 'user' : 'system';
        
        // Mensaje diferente según el rol del receptor
        if ($notifiable->hasRole('admin')) {
            $body = "{$registeredBy} ha registrado una nueva mascota: {$this->pet->name} ({$this->pet->species})";
        } else {
            // Para veterinarios, mensaje simple
            $body = "Se ha registrado una nueva mascota: {$this->pet->name} ({$this->pet->species})";
        }
        
        return [
            'title' => 'Nueva Mascota Registrada',
            'body' => $body,
            'icon' => 'fa-paw',
            'url' => route('pet.show', $this->pet),
            'pet_id' => $this->pet->id,
            'owner_name' => $this->pet->owner ? $this->pet->owner->name : 'Sin dueño',
            'registered_by' => $registeredBy,
            'registered_by_role' => $userRole
        ];
    }
    
    public function toBroadcast($notifiable)
    {
        $user = auth()->user();
        $registeredBy = $user ? $user->name : 'Sistema';
        $userRole = $user ? $user->roles->first()->name ?? 'user' : 'system';
        
        // Mensaje diferente según el rol del receptor
        if ($notifiable->hasRole('admin')) {
            $body = "{$registeredBy} ha registrado una nueva mascota: {$this->pet->name}";
        } else {
            // Para veterinarios, mensaje simple
            $body = "Se ha registrado una nueva mascota: {$this->pet->name}";
        }
        
        return new BroadcastMessage([
            'title' => 'Nueva Mascota Registrada',
            'body' => $body,
            'icon' => 'fa-paw',
            'url' => route('pet.show', $this->pet),
            'pet' => $this->pet,
            'registered_by' => $registeredBy,
            'registered_by_role' => $userRole
        ]);
    }
}