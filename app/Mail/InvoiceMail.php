<?php

namespace App\Mail;

use App\Models\Pesanan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pesanan;
    public $pdfPath;

    public function __construct(Pesanan $pesanan, $pdfPath)
    {
        $this->pesanan = $pesanan;
        $this->pdfPath = $pdfPath;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invoice Pesanan #' . $this->pesanan->kode_pesanan . ' - Raja Futsal',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice',
            with: [
                'pesanan' => $this->pesanan,
                'user' => $this->pesanan->user,
            ],
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->pdfPath)
                ->as('invoice-' . $this->pesanan->kode_pesanan . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}