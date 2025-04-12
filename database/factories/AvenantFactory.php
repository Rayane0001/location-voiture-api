<?php

namespace Database\Factories;

use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class AvenantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $location = Location::inRandomOrder()->first();

        return [
            'id_location' => $location->id_location,
            'description' => $this->faker->sentence,
            'montant' => $this->faker->randomFloat(2, 10, 100),
            'date_ajout' => now(),
        ];
    }
}
