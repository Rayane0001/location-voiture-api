<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User();
        $user->name = 'Jhon Doe';
        $user->email = 'test@gmail.com';
        $user->password = bcrypt('password');
        $user->role = 'CLIENT';
        $user->save();

        $client = new Client();
        $client->nom = 'jhon';
        $client->prenom = 'Doe';
        $client->telephone = '0123456789';
        $client->date_naissance = '1990-01-01';
        $client->num_permis = 'PERMIS123';
        $client->date_delivrance_permis = '2010-01-01';
        $client->pays_delivrance_permis = 'France';
        $client->adresse = '1 rue Exemple';
        $client->code_postal = '75000';
        $client->ville = 'Paris';
        $client->pays = 'France';
        $client->adresse_facturation = '1 rue Exemple';
        $client->code_postal_facturation = '75000';
        $client->ville_facturation = 'Paris';
        $client->pays_facturation = 'France';
        $client->email_contact = 'test@gmail.com';
        $client->save();

        if (User::where('role', 'CLIENT')->count() > 0) {
            Client::factory()->count(5)->create();
        }
    }
}
