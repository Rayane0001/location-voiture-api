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

        Agence::factory()->count(3)->create();

        User::factory()->count(5)->create(['role' => 'AGENT']);

        $agentUsers = User::where('role', 'AGENT')->get();

        $agentUsers->each(function ($user) {
            $agence = Agence::inRandomOrder()->first();
            Agent::factory()->create([
                'id_user' => $user->id_user,
                'id_agence_affectation' => $agence->id_agence,
            ]);
        });

    }
}
