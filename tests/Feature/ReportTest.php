<?php

namespace Tests\Feature;

use App\Models\Farmer;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_reports_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/reports');

        $response->assertOk();
        $response->assertSee('Generate Reports');
    }

    public function test_user_can_preview_farmer_report(): void
    {
        $user = User::factory()->create();
        Farmer::factory()->count(5)->create();

        $response = $this->actingAs($user)
            ->get('/reports/farmers/preview');

        $response->assertOk();
    }

    public function test_user_can_export_farmer_pdf(): void
    {
        $user = User::factory()->create();
        Farmer::factory()->count(3)->create();

        $response = $this->actingAs($user)
            ->get('/reports/farmers/pdf');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_user_can_export_intervention_pdf(): void
    {
        $user = User::factory()->create();
        Intervention::factory()->count(3)->create();

        $response = $this->actingAs($user)
            ->get('/reports/interventions/pdf');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_guest_cannot_access_reports(): void
    {
        $response = $this->get('/reports');
        $response->assertRedirect('/login');
    }
}