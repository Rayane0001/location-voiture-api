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
        $user = User::where('role', 'AGENT')->firstOrCreate(['email' => 'agent.retrait@example.com']);

        $retrait = new Retrait();
        $retrait->id_location = $location->id_location;
        $retrait->date_heure_retrait = now()->addDay()->setTime(10, 0, 0);
        $retrait->kilometrage_depart = 50050;
        $retrait->niveau_carburant_depart = 'Plein';
        $retrait->etat_general_depart = 'Bon';
        $retrait->observations_depart = null;
        $retrait->id_user = $user->id_user;
        $retrait->save();

        if (Location::count() > 0 && User::count() > 0) {
            Retrait::factory()->count(3)->create();
        }
    }
}
