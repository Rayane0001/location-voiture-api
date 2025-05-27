<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $location = Location::firstOrCreate();

        $document = new Document();
        $document->id_location = $location->id_location;
        $document->type_document = 'FACTURE_FINALE';
        $document->chemin_fichier = '/path/to/facture_finale.pdf';
        $document->date_generation = now();
        $document->save();

        if (Location::count() > 0) {
            Document::factory()->count(2)->create();
        }
    }
}
