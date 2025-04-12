<?php

namespace Database\Factories;

use App\Models\Agence;
use App\Models\Client;
use App\Models\Garantie;
use App\Models\User;
use App\Models\Voiture;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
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

        $client = Client::InRandomOrder()->first();

        if(!$client) {
            $client = Client::factory()->create();
        }

        $voiture = Voiture::inRandomOrder()->first();

        if (!$voiture) {
            $voiture = Voiture::factory()->create();
        }

        $agenceDepart = Agence::inRandomOrder()->first();
        if (!$agenceDepart) {
            $agenceDepart = Agence::factory()->create();
        }

        $agenceRetour = Agence::inRandomOrder()->first();
        if (!$agenceRetour) {
            $agenceRetour = Agence::factory()->create();
        }

        $garantie = Garantie::inRandomOrder()->first();
        if (!$garantie) {
            $garantie = Garantie::factory()->create();
        }
        return [
            'date_debut' => $this->faker->dateTimeBetween('now', '+1 week'),
            'date_fin' => $this->faker->dateTimeBetween('+1 week', '+2 weeks'),
            'date_reservation' => now(),
            'montant_total_estime' => $this->faker->randomFloat(2, 100, 1000),
            'statut' => $this->faker->randomElement(['CONFIRMEE', 'EN_COURS', 'TERMINEE', 'ANNULEE']),
            'id_client' => $client->id_client,
            'id_voiture_reservee' => $voiture->id_voiture,
            'id_agence_depart' => $agenceDepart->id_agence,
            'id_agence_retour' => $agenceRetour->id_agence,
            'id_garantie' => $garantie->id_garantie,
        ];
    }
}
