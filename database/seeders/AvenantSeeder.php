<?php

namespace Database\Seeders;

use App\Models\Avenant;
use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AvenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $location = Location::firstOrCreate(['statut' => 'EN_COURS']);

        $avenant = new Avenant();
        $avenant->id_location = $location->id_location;
        $avenant->description = 'Ajout d\'un conducteur supplémentaire.';
        $avenant->montant = 30.00;
        $avenant->date_ajout = now();
        $avenant->save();

        if (Location::count() > 0) {
            Avenant::factory()->count(2)->create();
        }
    }
}
