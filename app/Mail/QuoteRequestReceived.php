<?php

namespace App\Mail;

use App\Models\QuoteRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteRequestReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public QuoteRequest $quote) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nueva solicitud de cotización',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.quote-request-received',
            with: [
                'quote' => $this->quote,
                'panelUrl' => route('filament.admin.resources.quote-requests.edit', [
                    'record' => $this->quote,
                ]),
            ],
        );
    }
}
