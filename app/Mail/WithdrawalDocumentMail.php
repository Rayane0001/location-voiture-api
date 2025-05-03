<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment; // Importer Attachment

class WithdrawalDocumentMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $pdfAbsolutePath; // Chemin absolu vers le fichier PDF

    /**
     * Create a new message instance.
     *
     * @param string $pdfAbsolutePath Le chemin absolu vers le fichier PDF généré.
     * @return void
     */
    public function __construct(string $pdfAbsolutePath)
    {
        $this->pdfAbsolutePath = $pdfAbsolutePath;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre Contrat de Retrait de Véhicule', // Sujet de l'email
        // Si vous voulez définir l'expéditeur
        // from: new Address('votre.email@example.com', 'Votre Nom/Entreprise'),
        // replyTo: [ new Address('replyto@example.com', 'Support'), ],
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.withdrawal_document', // <<< Créez cette vue Blade
        // Vous pouvez passer des données à la vue si nécessaire
        // with: [ 'userName' => 'Client', ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->pdfAbsolutePath)
                ->as('contrat_retrait.pdf')
                ->withMime('application/pdf'),
        ];
    }

    /**
     * Get the raw in-line attachments for the message.
     *
     * @return array
     */
    public function from(): array
    {
        return [
            new \Illuminate\Mail\Mailables\Address('locationSAE@example.fr', 'Location SAE'),
        ];
    }
}
