<?php

namespace Database\Seeders;

use App\Enums\EtatVoiture;
use App\Enums\StatutLocation;
use App\Models\Agence;
use App\Models\Client;
use App\Models\Garantie;
use App\Models\Location;
use App\Models\Voiture;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $client    = Client::firstOrCreate();
        $agenceDep = Agence::firstOrCreate();
        $agenceRet = Agence::firstOrCreate();
        $garantie  = Garantie::firstOrCreate();

        // Récupération des 4 voitures dédiées
        $voiture1 = Voiture::where('immatriculation', 'AB-123-CD')->first();
        $voiture2 = Voiture::where('immatriculation', 'CD-456-EF')->first();
        $voiture3 = Voiture::where('immatriculation', 'EF-789-GH')->first();
        $voiture4 = Voiture::where('immatriculation', 'GH-012-IJ')->first();

        // 1. CONFIRMEE (début dans +2 jours)
        $loc1 = Location::create([
            'date_debut'           => now()->addDays(2),
            'date_fin'             => now()->addDays(5),
            'date_reservation'     => now(),
            'montant_total_estime' => 200,
            'statut'               => StatutLocation::CONFIRMEE->value,
            'id_client'            => $client->id_client,
            'id_voiture_reservee'  => $voiture1->id_voiture,
            'id_agence_depart'     => $agenceDep->id_agence,
            'id_agence_retour'     => $agenceRet->id_agence,
            'id_garantie'          => $garantie->id_garantie,
        ]);
        $this->markReserved($voiture1);

        // 2. EN_COURS (début hier, fin demain)
        $loc2 = Location::create([
            'date_debut'           => now()->subDay(),
            'date_fin'             => now()->addDay(),
            'date_reservation'     => now()->subDays(2),
            'montant_total_estime' => 300,
            'statut'               => StatutLocation::EN_COURS->value,
            'id_client'            => $client->id_client,
            'id_voiture_reservee'  => $voiture2->id_voiture,
            'id_agence_depart'     => $agenceDep->id_agence,
            'id_agence_retour'     => $agenceRet->id_agence,
            'id_garantie'          => $garantie->id_garantie,
        ]);
        $this->markReserved($voiture2);

        // 3. TERMINEE (fin il y a 2 jours)
        $loc3 = Location::create([
            'date_debut'           => now()->subDays(10),
            'date_fin'             => now()->subDays(2),
            'date_reservation'     => now()->subDays(12),
            'montant_total_estime' => 400,
            'statut'               => StatutLocation::TERMINEE->value,
            'id_client'            => $client->id_client,
            'id_voiture_reservee'  => $voiture3->id_voiture,
            'id_agence_depart'     => $agenceDep->id_agence,
            'id_agence_retour'     => $agenceRet->id_agence,
            'id_garantie'          => $garantie->id_garantie,
        ]);
        $voiture3->update(['etat' => EtatVoiture::EN_LOCATION->value]);

        // 4. ANNULEE
        $loc4 = Location::create([
            'date_debut'           => now()->addDays(3),
            'date_fin'             => now()->addDays(6),
            'date_reservation'     => now()->addDays(1),
            'montant_total_estime' => 250,
            'statut'               => StatutLocation::ANNULEE->value,
            'id_client'            => $client->id_client,
            'id_voiture_reservee'  => $voiture4->id_voiture,
            'id_agence_depart'     => $agenceDep->id_agence,
            'id_agence_retour'     => $agenceRet->id_agence,
            'id_garantie'          => $garantie->id_garantie,
        ]);
        $voiture4->update(['etat' => EtatVoiture::DISPONIBLE->value]);

        // 5. Génération de 5 autres réservations aléatoires
        Location::factory()
            ->count(5)
            ->create()
            ->each(fn($location) => $this->markReserved($location->voiture));
    }

    /**
     * Passe la voiture en état RESERVEE
     */
    private function markReserved(Voiture $voiture): void
    {
        $voiture->update(['etat' => EtatVoiture::RESERVEE->value]);
    }
}
