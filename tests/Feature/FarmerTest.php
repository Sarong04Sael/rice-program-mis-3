<?php

namespace Tests\Feature;

use App\Models\Barangay;
use App\Models\Farmer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FarmerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_farmer_list(): void
    {
        $user = User::factory()->create();
        Farmer::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/farmers');

        $response->assertOk();
        $response->assertSee('Farmer Master List');
    }

    public function test_guest_cannot_view_farmer_list(): void
    {
        $response = $this->get('/farmers');
        $response->assertRedirect('/login');
    }

    public function test_user_can_create_a_farmer(): void
    {
        $user     = User::factory()->create();
        $barangay = Barangay::factory()->create();

        $response = $this->actingAs($user)->post('/farmers', [
            'first_name'  => 'Juan',
            'last_name'   => 'Dela Cruz',
            'sex'         => 'Male',
            'barangay_id' => $barangay->id,
        ]);

        $response->assertRedirect('/farmers');
        $this->assertDatabaseHas('farmers', [
            'first_name' => 'Juan',
            'last_name'  => 'Dela Cruz',
        ]);
    }

    public function test_farmer_creation_requires_first_and_last_name(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/farmers', [
            'sex' => 'Male',
        ]);

        $response->assertSessionHasErrors(['first_name', 'last_name']);
    }

    public function test_rsbsa_number_must_be_unique(): void
    {
        $user     = User::factory()->create();
        $barangay = Barangay::factory()->create();

        Farmer::factory()->create(['rsbsa_number' => '07-0001-000001']);

        $response = $this->actingAs($user)->post('/farmers', [
            'rsbsa_number' => '07-0001-000001',
            'first_name'   => 'Pedro',
            'last_name'    => 'Santos',
            'sex'          => 'Male',
            'barangay_id'  => $barangay->id,
        ]);

        $response->assertSessionHasErrors(['rsbsa_number']);
    }

    public function test_user_can_update_a_farmer(): void
    {
        $user   = User::factory()->create();
        $farmer = Farmer::factory()->create(['first_name' => 'OldName']);

        $response = $this->actingAs($user)->put(
            "/farmers/{$farmer->id}", [
                'first_name'  => 'NewName',
                'last_name'   => $farmer->last_name,
                'sex'         => $farmer->sex,
                'barangay_id' => $farmer->barangay_id,
            ]
        );

        $response->assertRedirect("/farmers/{$farmer->id}");
        $this->assertDatabaseHas('farmers', [
            'id'         => $farmer->id,
            'first_name' => 'NewName',
        ]);
    }

    public function test_user_can_delete_a_farmer(): void
    {
        $user   = User::factory()->create();
        $farmer = Farmer::factory()->create();

        $response = $this->actingAs($user)
            ->delete("/farmers/{$farmer->id}");

        $response->assertRedirect('/farmers');
        $this->assertDatabaseMissing('farmers', ['id' => $farmer->id]);
    }

    public function test_can_resolve_duplicate_flag(): void
    {
        $user   = User::factory()->create();
        $farmer = Farmer::factory()->create(['is_duplicate' => true]);

        $response = $this->actingAs($user)->patch(
            "/farmers/{$farmer->id}/resolve-duplicate"
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('farmers', [
            'id'           => $farmer->id,
            'is_duplicate' => false,
        ]);
    }
}