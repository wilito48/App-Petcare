<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusChanged extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $order;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Actualización de Pedido - DrPet #' . $this->order->id;
        
        if ($this->order->estado === 'aprobado') {
            $subject = '¡Pedido Aprobado! - DrPet #' . $this->order->id;
        } elseif ($this->order->estado === 'rechazado') {
            $subject = 'Pedido Rechazado - DrPet #' . $this->order->id;
        }

        return $this->subject($subject)
                    ->view('emails.order-status-changed');
    }
}
