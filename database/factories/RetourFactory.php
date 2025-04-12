<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class RetourFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $user = User::inRandomOrder()->first();

        $location = Location::whereDoesntHave('retour')->inRandomOrder()->first();

        if (!$location) {
            $location = Location::factory()->create();
        }


        return [
            'id_location' => $location->id_location,
            'date_heure_retour' => $this->faker->dateTimeBetween('+1 week', '+2 weeks'),
            'kilometrage_retour' => $this->faker->numberBetween(10000, 200000),
            'niveau_carburant_retour' => $this->faker->randomElement(['Plein', '3/4', '1/2', '1/4', 'Vide']),
            'etat_general_retour' => $this->faker->randomElement(['Excellent', 'Bon', 'Moyen', 'Mauvais']),
            'observations_retour' => $this->faker->sentence,
            'id_user' => $user->id_user,
        ];
    }
}
