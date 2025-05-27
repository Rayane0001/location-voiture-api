<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vérifier si l'email existe déjà avant de créer l'utilisateur
        $clientUser = User::firstOrCreate(
            ['email' => 'client@example.com'], // Chercher un utilisateur existant avec cet email
            [
                'name' => 'Client User',
                'password' => bcrypt('password'),
                'role' => 'CLIENT',
            ]
        );
        $clientUser->assignRole('Client');

        // Vérifier si un client avec ce user existe, sinon créer
        $client = Client::firstOrCreate(
            ['id_user' => $clientUser->id_user], // Chercher un client associé à cet utilisateur
            [
                'nom' => 'Client',
                'prenom' => 'User',
                'email_contact' => 'client@example.com',
                'telephone' => '0123456789',
                'date_naissance' => '1990-01-01',
                'num_permis' => 'PERMIS123',
                'date_delivrance_permis' => '2010-01-01',
                'pays_delivrance_permis' => 'France',
                'adresse' => '1 rue Exemple',
                'code_postal' => '75000',
                'ville' => 'Paris',
                'pays' => 'France',
                'adresse_facturation' => '1 rue Exemple',
                'code_postal_facturation' => '75000',
                'ville_facturation' => 'Paris',
                'pays_facturation' => 'France',
            ]
        );

        // Ajouter d'autres clients de manière similaire
        // Exemple pour un autre utilisateur
        $anotherClientUser = User::firstOrCreate(
            ['email' => 'janedoe@example.com'],
            [
                'name' => 'Jane Doe',
                'password' => bcrypt('password'),
                'role' => 'CLIENT',
            ]
        );
        $anotherClientUser->assignRole('Client');

        $anotherClient = Client::firstOrCreate(
            ['id_user' => $anotherClientUser->id_user],
            [
                'nom' => 'Doe',
                'prenom' => 'Jane',
                'email_contact' => 'janedoe@example.com',
                'telephone' => '0123456789',
                'date_naissance' => '1992-05-14',
                'num_permis' => 'PERMIS456',
                'date_delivrance_permis' => '2012-05-14',
                'pays_delivrance_permis' => 'France',
                'adresse' => '123 rue Exemplar',
                'code_postal' => '75001',
                'ville' => 'Paris',
                'pays' => 'France',
                'adresse_facturation' => '123 rue Exemplar',
                'code_postal_facturation' => '75001',
                'ville_facturation' => 'Paris',
                'pays_facturation' => 'France',
            ]
        );
    }
}
