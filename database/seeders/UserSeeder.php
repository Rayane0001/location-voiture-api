<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création d'un utilisateur ADMIN
        $user = new User();
        $user->name = 'admin1';
        $user->email = 'admin@gmail.com';
        $user->password = bcrypt('password');
        $user->role = 'ADMIN';
        $user->assignRole('Admin');
        $user->save();

        // Création d'un utilisateur CLIENT
        $user = new User();
        $user->name = 'client1';
        $user->email = 'client@gmail.com';
        $user->password = bcrypt('password');
        $user->role = 'CLIENT';
        $user->assignRole('Client');
        $user->save();

        // Création d'un utilisateur AGENT
        $user = new User();
        $user->name = 'agent1';
        $user->email = 'agent@gmail.com';
        $user->password = bcrypt('password');
        $user->role = 'AGENT';
        $user->assignRole('Agent');
        $user->save();

        // Ajout de 5 utilisateurs supplémentaires avec un client associé
        User::factory()->count(5)->create();
    }
}
