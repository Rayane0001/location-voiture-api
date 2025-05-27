<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Illuminate\Support\Facades\Mail; // Importer la Facade Mail
use Illuminate\Support\Facades\Storage; // Pour accéder au fichier stocké
use Illuminate\Support\Facades\Log; // Pour logger les erreurs
use App\Mail\WithdrawalDocumentMail; // Importer la classe Mailable


class SendWithdrawalDocumentEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $recipientEmail;
    protected $pdfFilePath;

    /**
     * Create a new job instance.
     *
     * @param string $recipientEmail L'adresse email du client.
     * @param string $pdfFilePath Le chemin relatif du fichier PDF dans le stockage Laravel.
     * @return void
     */
    public function __construct(string $recipientEmail, string $pdfFilePath)
    {
        $this->recipientEmail = $recipientEmail;
        $this->pdfFilePath = $pdfFilePath;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        try {

            $absolutePdfPath = Storage::path($this->pdfFilePath);

            if (!Storage::exists($this->pdfFilePath)) {
                Log::error("SendWithdrawalDocumentEmail Job failed: PDF file not found at {$this->pdfFilePath}.");
                return;
            }


            Mail::to($this->recipientEmail)->send(new WithdrawalDocumentMail($absolutePdfPath));


            Log::info("SendWithdrawalDocumentEmail Job successful for email {$this->recipientEmail} with PDF {$this->pdfFilePath}.");

        } catch (\Exception $e) {
            Log::error("SendWithdrawalDocumentEmail Job failed for email {$this->recipientEmail} with PDF {$this->pdfFilePath}: " . $e->getMessage());
        }
    }

}
