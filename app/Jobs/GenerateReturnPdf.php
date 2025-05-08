<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Models\Retour; // Importer le modèle Retour
use App\Models\Document; // Importer le modèle Document
use App\Enums\TypeDocument; // Importer l'Enum TypeDocument
use Illuminate\Support\Facades\Storage; // Pour stocker le fichier
use Barryvdh\DomPDF\Facade\Pdf; // Importer la Facade Pdf (assurez-vous que barryvdh/laravel-dompdf est installé)
use Illuminate\Support\Facades\Log; // Pour logger les erreurs
// Job d'envoi d'email (si c'est le même que pour le retrait)
use App\Jobs\SendWithdrawalDocumentEmail; // Assurez-vous que ce Job existe


class GenerateReturnPdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $retourId;

    /**
     * Create a new job instance.
     *
     * @param int $retourId L'ID de l'enregistrement Retour.
     * @return void
     */
    public function __construct(int $retourId)
    {
        $this->retourId = $retourId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        Log::info("GenerateReturnPdf Job started for Retour ID {$this->retourId}.");

        try {
            $retour = Retour::with([
                'location.avenants',
                'location.voiture',
                'location.client',
                'location.agenceDepart',
                'location.agenceRetour',
                'location.garantie',
                'location.options',
                'location.retrait'
            ])->find($this->retourId);

            if (!$retour || !$retour->location) {
                Log::error("GenerateReturnPdf Job failed: Retour with ID {$this->retourId} not found or missing Location.");
                return;
            }

            $pdf = Pdf::loadView('pdf.return', ['retour' => $retour]);
            $pdfContent = $pdf->output();

            $fileName = 'retour_' . $retour->id_retour . '_' . now()->format('Ymd_His') . '.pdf';
            $folderPath = 'public/documents/retours';
            if (!Storage::exists($folderPath)) {
                Storage::makeDirectory($folderPath);
            }

            $filePathInStorage = $folderPath . '/' . $fileName;
            Storage::put($filePathInStorage, $pdfContent);

            $filePathForDb = str_replace('public/', '', $filePathInStorage);


            $document = new Document();
            $document->id_location = $retour->id_location;
            $document->type_document = TypeDocument::ETAT_RETOUR;
            $document->chemin_fichier = $filePathForDb;
            $document->date_generation = now();
            $document->save();


            if ($retour->location->client && $retour->location->client->email) {

            } else {
                Log::warning("GenerateReturnPdf Job: Client or email not found for Retour ID {$this->retourId}. Email not sent.");
            }

            Log::info("GenerateReturnPdf Job successful for Retour ID {$this->retourId}. Document saved to {$filePathForDb}. Email Job dispatched.");

        } catch (\Exception $e) {
            Log::error("GenerateReturnPdf Job failed for Retour ID {$this->retourId}: " . $e->getMessage(), ['exception' => $e]);

        }
    }

}
