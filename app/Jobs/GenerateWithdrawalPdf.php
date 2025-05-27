<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Models\Retrait;
use App\Models\Document;
use App\Enums\TypeDocument;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class GenerateWithdrawalPdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $retraitId;

    /**
     * Create a new job instance.
     *
     * @param int $retraitId L'ID de l'enregistrement Retrait.
     * @return void
     */
    public function __construct(int $retraitId)
    {
        $this->retraitId = $retraitId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        try {
            $retrait = Retrait::with(['location.voiture', 'location.client', 'location.garantie', 'location.options'])->find($this->retraitId);

            if (!$retrait) {
                Log::warning("GenerateWithdrawalPdf Job: Client or email not found for Retrait ID {$retrait->id_retrait}. Email not sent.");
                return;
            }

            $pdfContent = 'Contenu du PDF pour le retrait ' . $retrait->id_retrait;

            $pdf = Pdf::loadView('pdf.withdrawal', ['retrait' => $retrait]);
            $pdfContent = $pdf->output();


            $fileName = 'retrait_' . $retrait->id_retrait . '_' . now()->format('Ymd_His') . '.pdf';
            $folderPath = 'public/documents/retraits';

            Storage::put($folderPath . '/' . $fileName, $pdfContent);

            $filePathForDb = 'documents/retraits/' . $fileName;


            $document = new Document();
            $document->id_retrait = $retrait->id_retrait;
            $document->type_document = TypeDocument::CONTRAT_RETRAIT;
            $document->chemin_fichier = $filePathForDb;
            $document->date_generation = now();
            $document->save();

            Log::info("GenerateWithdrawalPdf Job successful for Retrait ID {$this->retraitId}. Document saved to {$filePathForDb}");

        } catch (\Exception $e) {
            Log::error("GenerateWithdrawalPdf Job failed for Retrait ID {$this->retraitId}: " . $e->getMessage());
        }
    }

}
