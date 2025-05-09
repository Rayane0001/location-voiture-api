<?php

namespace Database\Seeders;

use App\Models\Agence;
use App\Models\Categorie;
use App\Models\Voiture;
use Illuminate\Database\Seeder;

class VoitureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agence = Agence::factory()->create();
        $categorie = Categorie::factory()->create();

        // Création de 4 voitures spécifiques (pour les 4 cas manuels)
        $voitures = [
            ['AB-123-CD', 'Renault', 'Clio'],
            ['CD-456-EF', 'Peugeot', '208'],
            ['EF-789-GH', 'Citroen', 'C3'],
            ['GH-012-IJ', 'Toyota', 'Yaris'],
        ];

        foreach ($voitures as [$immat, $marque, $modele]) {
            Voiture::create([
                'immatriculation' => $immat,
                'marque'          => $marque,
                'modele'          => $modele,
                'annee'           => 2020,
                'kilometrage'     => 50000,
                'etat'            => 'DISPONIBLE',
                'id_agence'       => $agence->id_agence,
                'id_categorie'    => $categorie->id,
            ]);
        }

        // Génération de 10 voitures aléatoires supplémentaires
        if (Agence::count() > 0 && Categorie::count() > 0) {
            Voiture::factory()->count(10)->create();
        }
    }
}
