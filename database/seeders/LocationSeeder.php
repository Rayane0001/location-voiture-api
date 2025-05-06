<?php

namespace Database\Seeders;

use App\Models\Agence;
use App\Models\Client;
use App\Models\Garantie;
use App\Models\Location;
use App\Models\Voiture;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création d'un jeu de 4 réservations démonstratives

        $client       = Client::firstOrCreate();
        $voiture      = Voiture::firstOrCreate();
        $agenceDep    = Agence::firstOrCreate();
        $agenceRet    = Agence::firstOrCreate();
        $garantie     = Garantie::firstOrCreate();

        // 1. CONFIRMEE (début dans +2 jours)
        Location::create([
            'date_debut'             => now()->addDays(2),
            'date_fin'               => now()->addDays(5),
            'date_reservation'       => now(),
            'montant_total_estime'   => 200,
            'statut'                 => 'CONFIRMEE',
            'id_client'              => $client->id_client,
            'id_voiture_reservee'    => $voiture->id_voiture,
            'id_agence_depart'       => $agenceDep->id_agence,
            'id_agence_retour'       => $agenceRet->id_agence,
            'id_garantie'            => $garantie->id_garantie,
        ]);

        // 2. EN_COURS (début hier, fin demain)
        Location::create([
            'date_debut'             => now()->subDay(),
            'date_fin'               => now()->addDay(),
            'date_reservation'       => now()->subDays(2),
            'montant_total_estime'   => 300,
            'statut'                 => 'EN_COURS',
            'id_client'              => $client->id_client,
            'id_voiture_reservee'    => $voiture->id_voiture,
            'id_agence_depart'       => $agenceDep->id_agence,
            'id_agence_retour'       => $agenceRet->id_agence,
            'id_garantie'            => $garantie->id_garantie,
        ]);

        // 3. TERMINEE (fin il y a 2 jours)
        Location::create([
            'date_debut'             => now()->subDays(10),
            'date_fin'               => now()->subDays(2),
            'date_reservation'       => now()->subDays(12),
            'montant_total_estime'   => 400,
            'statut'                 => 'TERMINEE',
            'id_client'              => $client->id_client,
            'id_voiture_reservee'    => $voiture->id_voiture,
            'id_agence_depart'       => $agenceDep->id_agence,
            'id_agence_retour'       => $agenceRet->id_agence,
            'id_garantie'            => $garantie->id_garantie,
        ]);

        // 4. ANNULEE (peu importe la date)
        Location::create([
            'date_debut'             => now()->addDays(3),
            'date_fin'               => now()->addDays(6),
            'date_reservation'       => now()->addDays(1),
            'montant_total_estime'   => 250,
            'statut'                 => 'ANNULEE',
            'id_client'              => $client->id_client,
            'id_voiture_reservee'    => $voiture->id_voiture,
            'id_agence_depart'       => $agenceDep->id_agence,
            'id_agence_retour'       => $agenceRet->id_agence,
            'id_garantie'            => $garantie->id_garantie,
        ]);

        // Puis on génère 5 réservations aléatoires
        Location::factory()->count(5)->create();
    }
}
