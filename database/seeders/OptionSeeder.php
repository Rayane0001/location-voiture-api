<?php

namespace Database\Seeders;

use App\Models\Option;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $optionGps = new Option();
        $optionGps->nom = 'GPS';
        $optionGps->description = 'Système de navigation intégré.';
        $optionGps->tarif_journalier = 5.00;
        $optionGps->save();

        $optionSiegeBebe = new Option();
        $optionSiegeBebe->nom = 'Siège Bébé';
        $optionSiegeBebe->description = 'Siège auto pour enfant.';
        $optionSiegeBebe->tarif_journalier = 7.00;
        $optionSiegeBebe->save();

        Option::factory()->count(5)->create();
    }
}
