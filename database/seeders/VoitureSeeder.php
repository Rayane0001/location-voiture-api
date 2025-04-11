<?php

namespace Database\Seeders;

use App\Models\Agence;
use App\Models\Categorie;
use App\Models\Voiture;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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

        $voiture = new Voiture();
        $voiture->immatriculation = 'AB-123-CD';
        $voiture->marque = 'Renault';
        $voiture->modele = 'Clio';
        $voiture->annee = 2020;
        $voiture->kilometrage = 50000;
        $voiture->etat = 'DISPONIBLE';
        $voiture->id_agence = $agence->id_agence;
        $voiture->id_categorie = $categorie->id_categorie;
        $voiture->save();

        if (Agence::count() > 0 && Categorie::count() > 0) {
            Voiture::factory()->count(10)->create();
        }
    }
}
