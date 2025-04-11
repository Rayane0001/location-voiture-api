<?php

namespace Database\Seeders;

use App\Models\Agence;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::factory()->create();

        $agence = Agence::factory()->create();


        $agent = new Agent();
        $agent->id_user = $user->id;
        $agent->nom = 'Agent';
        $agent->prenom = 'Par Défaut';
        $agent->id_agence_affectation = $agence->id_agence;
        $agent->save();

        if (Agence::count() > 0 && User::count() > 0) {
            Agent::factory()->count(5)->create();
        }

    }
}
