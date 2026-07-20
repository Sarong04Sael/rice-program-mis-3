<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Farmer;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InterventionTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_intervention_list(): void
    {
        $user = User::factory()->create();
        Intervention::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/interventions');

        $response->assertOk();
    }

    public function test_user_can_create_an_intervention(): void
    {
        $user    = User::factory()->create();
        $farmer  = Farmer::factory()->create();
        $agency  = Agency::factory()->create();

        $response = $this->actingAs($user)->post('/interventions', [
            'farmer_id'         => $farmer->id,
            'agency_id'         => $agency->id,
            'type'              => 'Seeds',
            'funding_source'    => 'National',
            'distribution_date' => now()->format('Y-m-d'),
        ]);

        $response->assertRedirect('/interventions');
        $this->assertDatabaseHas('interventions', [
            'farmer_id' => $farmer->id,
            'type'      => 'Seeds',
        ]);
    }

    public function test_intervention_requires_valid_type(): void
    {
        $user   = User::factory()->create();
        $farmer = Farmer::factory()->create();
        $agency = Agency::factory()->create();

        $response = $this->actingAs($user)->post('/interventions', [
            'farmer_id'         => $farmer->id,
            'agency_id'         => $agency->id,
            'type'              => 'InvalidType',
            'funding_source'    => 'National',
            'distribution_date' => now()->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors(['type']);
    }

    public function test_user_can_delete_an_intervention(): void
    {
        $user         = User::factory()->create();
        $intervention = Intervention::factory()->create();

        $response = $this->actingAs($user)
            ->delete("/interventions/{$intervention->id}");

        $response->assertRedirect('/interventions');
        $this->assertDatabaseMissing('interventions', [
            'id' => $intervention->id,
        ]);
    }
}