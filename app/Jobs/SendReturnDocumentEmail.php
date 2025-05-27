<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Mail\ReturnDocumentMail; // La Mailable ci-dessous

class SendReturnDocumentEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $recipientEmail;
    protected string $pdfFilePath;

    /**
     * @param string $recipientEmail
     * @param string $pdfFilePath Chemin relatif sous storage/app/public, ex. 'documents/retours/...'
     */
    public function __construct(string $recipientEmail, string $pdfFilePath)
    {
        $this->recipientEmail = $recipientEmail;
        $this->pdfFilePath    = $pdfFilePath;
    }

    public function handle(): void
    {
        try {
            // Vérifie l'existence du fichier
            if (!Storage::exists('public/' . $this->pdfFilePath)) {
                Log::error("SendReturnDocumentEmail: PDF introuvable public/{$this->pdfFilePath}");
                return;
            }

            $absolutePath = Storage::path('public/' . $this->pdfFilePath);

            Mail::to($this->recipientEmail)
                ->send(new ReturnDocumentMail($absolutePath));

            Log::info("SendReturnDocumentEmail: mail envoyé à {$this->recipientEmail} avec PDF {$this->pdfFilePath}");
        } catch (\Exception $e) {
            Log::error("SendReturnDocumentEmail erreur: " . $e->getMessage());
        }
    }
}
