<?php

namespace Database\Factories;

use App\Models\User;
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
        return [
            'date_debut' => $this->faker->dateTimeBetween('now', '+1 week'),
            'date_fin' => $this->faker->dateTimeBetween('+1 week', '+2 weeks'),
            'date_reservation' => now(),
            'montant_total_estime' => $this->faker->randomFloat(2, 100, 1000),
            'statut' => $this->faker->randomElement(['CONFIRMEE', 'EN_COURS', 'TERMINEE', 'ANNULEE']),

        ];
    }
}
