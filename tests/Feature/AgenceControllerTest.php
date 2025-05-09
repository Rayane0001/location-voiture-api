<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgenceControllerTest extends TestCase
{
    public function test_agences_endpoint_returns_successful_response()
    {
        $response = $this->getJson('/api/agences');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'agences' => [
                    '*' => ['id_agence', 'nom', 'adresse', 'ville', 'code_postal']
                ]
            ]);
    }
}
