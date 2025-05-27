<?php

namespace Database\Factories;

use App\Models\Agence;
use App\Models\Client;
use App\Models\Garantie;
use App\Models\Voiture;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Location>
 */
class LocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // On tire une date de début entre -2 semaines et +2 semaines
        $dateDebut = $this->faker->dateTimeBetween('-2 weeks', '+2 weeks');
        // On fixe la fin quelques jours après
        $dateFin   = (clone $dateDebut)->modify('+'.mt_rand(1, 7).' days');
        $today     = new \DateTime();

        // Détermination automatique du statut selon les dates
        if ($dateDebut > $today) {
            $statut = 'CONFIRMEE';
        } elseif ($dateFin < $today) {
            $statut = 'TERMINEE';
        } else {
            $statut = 'EN_COURS';
        }

        // 10% de chances de forcer un statut ANNULÉ
        if ($this->faker->boolean(10)) {
            $statut = 'ANNULEE';
        }

        // Récupération ou création de toutes les entités liées
        $client        = Client::inRandomOrder()->first()  ?? Client::factory()->create();
        $voiture       = Voiture::inRandomOrder()->first() ?? Voiture::factory()->create();
        $agenceDepart  = Agence::inRandomOrder()->first() ?? Agence::factory()->create();
        $agenceRetour  = Agence::inRandomOrder()->first() ?? Agence::factory()->create();
        $garantie      = Garantie::inRandomOrder()->first() ?? Garantie::factory()->create();

        return [
            'date_debut'             => $dateDebut,
            'date_fin'               => $dateFin,
            'date_reservation'       => now(),
            'montant_total_estime'   => $this->faker->randomFloat(2, 100, 1000),
            'statut'                 => $statut,
            'id_client'              => $client->id_client,
            'id_voiture_reservee'    => $voiture->id_voiture,
            'id_agence_depart'       => $agenceDepart->id_agence,
            'id_agence_retour'       => $agenceRetour->id_agence,
            'id_garantie'            => $garantie->id_garantie,
        ];
    }
}
