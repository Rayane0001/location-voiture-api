<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type_document' => $this->faker->randomElement(['FACTURE_PROVISOIRE', 'CONTRAT_RETRAIT', 'ETAT_RETOUR', 'FACTURE_FINALE']),
            'chemin_fichier' => $this->faker->filePath(),
            'date_generation' => now(),
        ];
    }
}
