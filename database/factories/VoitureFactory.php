<?php

namespace Database\Factories;

use App\Models\Agence;
use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class VoitureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $agence = Agence::inRandomOrder()->first();
        if (!$agence) {
            $agence = Agence::factory()->create();
        }

        $categorie = Categorie::inRandomOrder()->first();
        if (!$categorie) {
            $categorie = Categorie::factory()->create();
        }

        return [
            'immatriculation' => $this->faker->unique()->regexify('[A-Z]{2}-[0-9]{3}-[A-Z]{2}'),
            'marque' => $this->faker->company,
            'modele' => $this->faker->word,
            'annee' => $this->faker->year,
            'kilometrage' => $this->faker->numberBetween(10000, 200000),
            'etat' => $this->faker->randomElement(['DISPONIBLE', 'EN_LOCATION', 'EN_REPARATION']),
            'id_agence' => $agence->id_agence,
            'id_categorie' => $categorie->id_categorie
        ];
    }
}
