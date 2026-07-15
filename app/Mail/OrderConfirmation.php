<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function build()
    {
        return $this->from('tienda@ejemplo.com', 'Mi Tienda')
                    ->subject('Confirmación de Pedido')
                    ->view('emails.order-confirmation')
                    ->with([
                        'orderTotal' => $this->order->total,
                        'orderItems' => $this->order->items
                    ]);
    }
}
