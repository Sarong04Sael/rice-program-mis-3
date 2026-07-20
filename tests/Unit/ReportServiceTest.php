<?php

namespace Tests\Unit;

use App\Models\Farmer;
use App\Models\Intervention;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ReportService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ReportService();
    }

    public function test_farmer_report_filters_by_sex(): void
    {
        Farmer::factory()->create(['sex' => 'Male']);
        Farmer::factory()->create(['sex' => 'Female']);
        Farmer::factory()->create(['sex' => 'Female']);

        $results = $this->service->getFarmerReport(['sex' => 'Female']);

        $this->assertCount(2, $results);
    }

    public function test_farmer_summary_calculates_correctly(): void
    {
        Farmer::factory()->create([
            'sex' => 'Male', 'farm_area' => 1.5,
            'is_duplicate' => false,
        ]);
        Farmer::factory()->create([
            'sex' => 'Female', 'farm_area' => 2.5,
            'is_duplicate' => true,
        ]);

        $farmers = Farmer::all();
        $summary = $this->service->getFarmerSummary($farmers);

        $this->assertEquals(2, $summary['total']);
        $this->assertEquals(1, $summary['male']);
        $this->assertEquals(1, $summary['female']);
        $this->assertEquals(1, $summary['duplicates']);
        $this->assertEquals(4.0, $summary['total_farm_area']);
    }

    public function test_intervention_report_filters_by_type(): void
    {
        Intervention::factory()->create(['type' => 'Seeds']);
        Intervention::factory()->create(['type' => 'Fertilizer']);
        Intervention::factory()->create(['type' => 'Seeds']);

        $results = $this->service->getInterventionReport(
            ['type' => 'Seeds']
        );

        $this->assertCount(2, $results);
    }

    public function test_intervention_summary_groups_by_type(): void
    {
        Intervention::factory()->create(['type' => 'Seeds']);
        Intervention::factory()->create(['type' => 'Seeds']);
        Intervention::factory()->create(['type' => 'Training']);

        $interventions = Intervention::all();
        $summary = $this->service->getInterventionSummary($interventions);

        $this->assertEquals(3, $summary['total']);
        $this->assertEquals(2, $summary['by_type']['Seeds']);
        $this->assertEquals(1, $summary['by_type']['Training']);
    }
}