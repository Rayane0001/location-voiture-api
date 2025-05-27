<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Retrait;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RetraitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupère tous les agents
        $agents = User::where('role', 'AGENT')->get();

        if ($agents->isEmpty()) {
            $this->command->warn('Aucun agent trouvé, impossible de semer les retraits.');
            return;
        }

        // Sélectionne uniquement les réservations terminées ou annulées
        $locations = Location::whereIn('statut', ['TERMINEE', 'ANNULEE'])
            ->doesntHave('retrait')
            ->get();

        foreach ($locations as $location) {
            // Choisit un agent au hasard
            $agent = $agents->random();

            Retrait::factory()->create([
                'id_location' => $location->id_location,
                'id_user'     => $agent->id_user,
            ]);
        }

        $this->command->info('Retraits semés pour ' . $locations->count() . ' réservations terminées ou annulées.');
    }
}
