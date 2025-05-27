<?php

namespace Database\Factories;

use App\Models\Agence;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class AgentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::where('role', 'AGENT')->first();
        $agence = Agence::factory()->create();

        return [
            'id_user' => $user->id_user,
            'nom' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'id_agence_affectation' => $agence->id_agence,
        ];
    }
}
