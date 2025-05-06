<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::factory()->create([
            'role' => 'CLIENT',
        ]);

        return [
            'id_user' => $user->id_user,
            'nom' => $this->faker->lastName,
            'prenom' => $this->faker->firstName,
            'email_contact' => $this->faker->unique()->safeEmail,
            'telephone' => $this->faker->phoneNumber,
            'date_naissance' => $this->faker->date(),
            'num_permis' => $this->faker->numerify('#########'),
            'date_delivrance_permis' => $this->faker->date(),
            'pays_delivrance_permis' => $this->faker->country,
            'adresse' => $this->faker->address,
            'code_postal' => $this->faker->postcode,
            'ville' => $this->faker->city,
            'pays' => $this->faker->country,
            'adresse_facturation' => $this->faker->address,
            'code_postal_facturation' => $this->faker->postcode,
            'ville_facturation' => $this->faker->city,
            'pays_facturation' => $this->faker->country,
        ];
    }
}
