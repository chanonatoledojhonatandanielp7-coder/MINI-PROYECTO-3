<?php

namespace App\Mail;

use App\Models\Sale;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SaleStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Sale $sale)
    {
        $this->sale->loadMissing(['buyer', 'seller', 'details.product']);
    }

    public function envelope(): Envelope
    {
        $estado = ucfirst($this->sale->status);

        return new Envelope(
            subject: "Venta #{$this->sale->id} {$estado}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.sales.status-updated',
        );
    }
}