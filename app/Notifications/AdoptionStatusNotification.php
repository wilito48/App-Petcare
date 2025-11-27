<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\Adoption;

class AdoptionStatusNotification extends Notification
{
    use Queueable;

    public $adoption;

    /**
     * Create a new notification instance.
     */
    public function __construct(Adoption $adoption)
    {
        $this->adoption = $adoption;
    }

    /**
     * Decide los canales (solo "database" por ahora)
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Lo que se guarda en la BD y se muestra en la web
     */
    public function toDatabase($notifiable)
    {
        $petName = $this->adoption->pet->nombre ?? 'Mascota';
        $estado = ucfirst($this->adoption->estado);
        $motivo = $this->adoption->motivo_rechazo ?? null;
        $icono = $estado == 'Aprobada' ? 'fa-check-circle' : ($estado == 'Rechazada' ? 'fa-times-circle' : 'fa-info-circle');

        $mensaje = "Tu solicitud de adopción para <b>$petName</b> fue <b>$estado</b>.";
        if ($estado == 'Rechazada' && $motivo) {
            $mensaje .= "<br><span class='text-danger'>Motivo: $motivo</span>";
        }

        return [
            'title' => 'Estado de solicitud de adopción',
            'body'  => $mensaje,
            'icon'  => $icono,
            'adoption_id' => $this->adoption->id,
            'pet_id' => $this->adoption->pet_id,
            'url'   => $notifiable->hasRole('client')
                            ? route('adoption.show.client', $this->adoption->id)
                            : route('adoption.show', $this->adoption->id),
            'fecha' => now()->toDateTimeString(),
        ];
    }
}
