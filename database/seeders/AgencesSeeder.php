<?php

namespace Database\Seeders;

use App\Models\Agence;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AgencesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agence = new Agence();
        $agence->nom = 'Agence de Paris';
        $agence->adresse = '123 Rue de Paris';
        $agence->ville = 'Paris';
        $agence->code_postal = '75001';
        $agence->save();

        Agence::factory()->count(5)->create();
    }
}
