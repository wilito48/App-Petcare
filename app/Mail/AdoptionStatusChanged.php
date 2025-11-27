<?php

// app/Mail/AdoptionStatusChanged.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Adoption;

class AdoptionStatusChanged extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $adoption;

    public function __construct(Adoption $adoption)
    {
        $this->adoption = $adoption;
    }

    public function build()
    {
        return $this->subject('Actualización de tu solicitud de adopción')
            ->view('emails.adoptionStatusChanged');
    }
}
