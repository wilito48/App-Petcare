<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage; // <--- para base de datos

class NewAdoptionRequest extends Notification
{
    use Queueable;
    public $adoption;

    public function __construct($adoption)
    {
        $this->adoption = $adoption;
    }

    public function via($notifiable)
    {
        return ['database']; // Puedes agregar 'mail', 'broadcast', etc.
    }

public function toDatabase($notifiable)
{
    return [
        'title'    => 'Nueva solicitud de adopción',
        'body'     => 'Mascota: <b>' . ($this->adoption->pet->nombre ?? '-') .
                      '</b><br>Solicitante: <b>' . ($this->adoption->owner->nombre ?? '-') . '</b>',
        'icon'     => 'fa-paw',
        'url'      => route('panel.adoption.show', $this->adoption->id),
    ];
}

}
