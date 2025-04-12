<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Retrait;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RetraitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $location = Location::firstOrCreate(['statut' => 'CONFIRMEE']);
        $user = User::where('role', 'AGENT')->firstOrCreate();

        $retrait = new Retrait();
        $retrait->id_location = $location->id_location;
        $retrait->date_heure_retrait = now()->addDay()->setTime(10, 0, 0);
        $retrait->kilometrage_depart = 50050;
        $retrait->niveau_carburant_depart = 'Plein';
        $retrait->etat_general_depart = 'Bon';
        $retrait->observations_depart = null;
        $retrait->id_user = $user->id_user;
        $retrait->save();

        $users = User::all();
        $locationsSansRetrait = Location::doesntHave('retrait')->get();

        if ($users->isNotEmpty() && $locationsSansRetrait->isNotEmpty()) {
            foreach ($locationsSansRetrait as $location) {
                $user = $users->random();
                Retrait::factory()->create([
                    'id_location' => $location->id_location,
                    'id_user' => $user->id_user,
                ]);
            }
        }
    }
}
