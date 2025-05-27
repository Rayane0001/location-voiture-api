<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Retour;
use App\Models\User;
use Illuminate\Database\Seeder;

class RetourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupère tous les agents
        $agents = User::where('role', 'AGENT')->get();

        if ($agents->isEmpty()) {
            $this->command->warn('Aucun agent trouvé, impossible de semer les retours.');
            return;
        }

        // Sélectionne uniquement les réservations qui :
        //  - ont déjà un retrait (has('retrait'))
        //  - n'ont pas encore de retour (doesntHave('retour'))
        $locations = Location::has('retrait')
            ->doesntHave('retour')
            ->get();

        if ($locations->isEmpty()) {
            $this->command->info('Aucune réservation admissible pour semer des retours.');
            return;
        }

        foreach ($locations as $location) {
            // Choisit un agent au hasard
            $agent = $agents->random();

            Retour::factory()->create([
                'id_location'         => $location->id_location,
                'id_user'             => $agent->id_user,
            ]);
        }

        $this->command->info('Retours semés pour ' . $locations->count() . ' réservations ayant un retrait.');
    }
}
