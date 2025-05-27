<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            AgencesSeeder::class,
            CategorieSeeder::class,
            OptionSeeder::class,
            GarantieSeeder::class,
            RoleAndPermissionSeeder::class,
            UserSeeder::class,
            ClientSeeder::class,
            AgentSeeder::class,
            VoitureSeeder::class,
            LocationSeeder::class,
            RetraitSeeder::class,
            RetourSeeder::class,
            AvenantSeeder::class,
            DocumentSeeder::class,
        ]);
    }
}
