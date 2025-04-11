<?php

namespace Database\Seeders;

use App\Models\Garantie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GarantieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $garantieRc = new Garantie();
        $garantieRc->nom = 'Responsabilité Civile';
        $garantieRc->description = 'Garantie de base incluse.';
        $garantieRc->tarif_journalier = 0.00;
        $garantieRc->save();

        $garantieTousRisques = new Garantie();
        $garantieTousRisques->nom = 'Tous Risques';
        $garantieTousRisques->description = 'Couverture complète contre les dommages.';
        $garantieTousRisques->tarif_journalier = 15.00;
        $garantieTousRisques->save();

        Garantie::factory()->count(2)->create();
    }
}
