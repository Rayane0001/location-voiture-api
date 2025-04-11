<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorie = new Categorie();
        $categorie->nom = 'Citadine';
        $categorie->description = 'Voiture compacte et idéale pour la ville.';
        $categorie->tarif_journalier_base = 30.00;
        $categorie->save();

        Categorie::factory()->count(3)->create();
    }
}
