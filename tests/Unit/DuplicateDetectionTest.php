<?php

namespace Tests\Unit;

use App\Models\Barangay;
use App\Models\Farmer;
use App\Services\DuplicateDetectionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DuplicateDetectionTest extends TestCase
{
    use RefreshDatabase;

    protected DuplicateDetectionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DuplicateDetectionService();
    }

    public function test_detects_duplicate_by_rsbsa_number(): void
    {
        Farmer::factory()->create([
            'rsbsa_number' => '07-0001-000099',
        ]);

        $isDuplicate = $this->service->isDuplicate([
            'rsbsa_number' => '07-0001-000099',
        ]);

        $this->assertTrue($isDuplicate);
    }

    public function test_detects_duplicate_by_name_and_barangay(): void
    {
        $barangay = Barangay::factory()->create();

        Farmer::factory()->create([
            'first_name'   => 'Juan',
            'last_name'    => 'Dela Cruz',
            'barangay_id'  => $barangay->id,
            'rsbsa_number' => null,
        ]);

        $isDuplicate = $this->service->isDuplicate([
            'first_name'  => 'Juan',
            'last_name'   => 'Dela Cruz',
            'barangay_id' => $barangay->id,
        ]);

        $this->assertTrue($isDuplicate);
    }

    public function test_does_not_flag_unique_farmer_as_duplicate(): void
    {
        $barangay = Barangay::factory()->create();

        $isDuplicate = $this->service->isDuplicate([
            'first_name'  => 'Unique',
            'last_name'   => 'Person',
            'barangay_id' => $barangay->id,
        ]);

        $this->assertFalse($isDuplicate);
    }

    public function test_counts_duplicates_in_batch(): void
    {
        Farmer::factory()->create(['rsbsa_number' => '07-0001-000001']);
        Farmer::factory()->create(['rsbsa_number' => '07-0001-000002']);

        $rows = [
            ['rsbsa_number' => '07-0001-000001'], // duplicate
            ['rsbsa_number' => '07-0001-000002'], // duplicate
            ['rsbsa_number' => '07-0001-999999'], // not duplicate
        ];

        $count = $this->service->countDuplicates($rows);

        $this->assertEquals(2, $count);
    }
}