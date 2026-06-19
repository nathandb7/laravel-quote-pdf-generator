<?php

namespace Tests\Feature;

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_be_created_and_updated(): void
    {
        $response = $this->post(route('clients.store'), [
            'name' => 'Nathan de Barros',
            'company_name' => 'Quote Studio',
            'email' => 'nathan@example.com',
        ]);

        $client = Client::first();
        $response->assertRedirect(route('clients.show', $client));
        $this->assertDatabaseHas('clients', ['email' => 'nathan@example.com']);

        $this->put(route('clients.update', $client), [
            'name' => 'Nathan B.',
            'email' => 'nathanb@example.com',
        ])->assertRedirect(route('clients.show', $client));

        $this->assertDatabaseHas('clients', ['name' => 'Nathan B.']);
    }
}
