<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Retour;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RetourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $location = Location::firstOrCreate();
        $user = User::where('role', 'AGENT')->firstOrCreate(['role' => 'AGENT']);

        $retour = new Retour();
        $retour->id_location = $location->id_location;
        $retour->date_heure_retour = now()->addDays(5)->setTime(16, 0, 0);
        $retour->kilometrage_retour = 50550;
        $retour->niveau_carburant_retour = 'Moitié';
        $retour->etat_general_retour = 'RAS';
        $retour->observations_retour = null;
        $retour->id_user = $user->id_user;
        $retour->save();


        $users = User::all();
        $locationsSansRetour = Location::doesntHave('retour')->get();

        if ($users->isNotEmpty() && $locationsSansRetour->isNotEmpty()) {
            foreach ($locationsSansRetour as $location) {
                $user = $users->random();
                Retour::factory()->create([
                    'id_location' => $location->id_location,
                    'id_user' => $user->id_user,
                ]);
            }
        }

    }
}
