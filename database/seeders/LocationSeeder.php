<?php

namespace Database\Seeders;

use App\Models\Agence;
use App\Models\Client;
use App\Models\Garantie;
use App\Models\Location;
use App\Models\Voiture;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $client = Client::firstOrCreate(['nom' => 'Client Exemple']);
        $voiture = Voiture::firstOrCreate(['immatriculation' => 'XX-000-YY']);
        $agenceDepart = Agence::firstOrCreate(['nom' => 'Agence Départ Exemple']);
        $agenceRetour = Agence::firstOrCreate(['nom' => 'Agence Retour Exemple']);
        $garantie = Garantie::firstOrCreate(['nom' => 'Garantie Exemple']);

        $location = new Location();
        $location->date_debut = now()->addDay();
        $location->date_fin = now()->addDays(5);
        $location->date_reservation = now();
        $location->montant_total_estime = 150.00;
        $location->statut = 'CONFIRMEE';
        $location->id_client = $client->id_client;
        $location->id_voiture_reservee = $voiture->id_voiture;
        $location->id_agence_depart = $agenceDepart->id_agence;
        $location->id_agence_retour = $agenceRetour->id_agence;
        $location->id_garantie = $garantie->id_garantie;
        $location->save();

        if (Client::count() > 0 && Voiture::count() > 0 && Agence::count() > 1 && Garantie::count() > 0) {
            Location::factory()->count(5)->create();
        }
    }
}
