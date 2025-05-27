<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class ReturnDocumentMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    protected string $pdfAbsolutePath;

    public function __construct(string $pdfAbsolutePath)
    {
        $this->pdfAbsolutePath = $pdfAbsolutePath;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre Contrat de Retour de Véhicule',
        // from, replyTo, etc. si besoin
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.return_document' // Crée resources/views/emails/return_document.blade.php
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->pdfAbsolutePath)
                ->as('contrat_retour.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
