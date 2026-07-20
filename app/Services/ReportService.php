<?php

namespace App\Services;

use App\Models\Farmer;
use App\Models\Intervention;
use Illuminate\Support\Collection;

class ReportService
{
    // ── Filtered farmer report ────────────────────────
    public function getFarmerReport(array $filters): Collection
    {
        return Farmer::with('barangay')
            ->when($filters['barangay_id'] ?? null,
                fn($q, $v) => $q->where('barangay_id', $v))
            ->when($filters['sex'] ?? null,
                fn($q, $v) => $q->where('sex', $v))
            ->when(isset($filters['duplicate']) && $filters['duplicate'] !== '',
                fn($q) => $q->where('is_duplicate',
                    (bool) $filters['duplicate']))
            ->orderBy('last_name')
            ->get();
    }

    // ── Filtered intervention report ──────────────────
    public function getInterventionReport(array $filters): Collection
    {
        return Intervention::with('farmer.barangay', 'agency')
            ->when($filters['agency_id'] ?? null,
                fn($q, $v) => $q->where('agency_id', $v))
            ->when($filters['type'] ?? null,
                fn($q, $v) => $q->where('type', $v))
            ->when($filters['funding_source'] ?? null,
                fn($q, $v) => $q->where('funding_source', $v))
            ->when($filters['season'] ?? null,
                fn($q, $v) => $q->where('season', 'like', "%{$v}%"))
            ->when($filters['date_from'] ?? null,
                fn($q, $v) => $q->whereDate(
                    'distribution_date', '>=', $v))
            ->when($filters['date_to'] ?? null,
                fn($q, $v) => $q->whereDate(
                    'distribution_date', '<=', $v))
            ->orderBy('distribution_date', 'desc')
            ->get();
    }

    // ── Summary counts for report header ──────────────
    public function getInterventionSummary(Collection $interventions): array
    {
        return [
            'total'        => $interventions->count(),
            'by_type'      => $interventions->groupBy('type')
                                ->map->count(),
            'by_funding'   => $interventions->groupBy('funding_source')
                                ->map->count(),
            'unique_farmers' => $interventions->pluck('farmer_id')
                                ->unique()->count(),
        ];
    }

    // ── Summary counts for farmer report ───────────────
    public function getFarmerSummary(Collection $farmers): array
    {
        return [
            'total'          => $farmers->count(),
            'male'           => $farmers->where('sex', 'Male')->count(),
            'female'         => $farmers->where('sex', 'Female')->count(),
            'duplicates'     => $farmers->where('is_duplicate', true)
                                  ->count(),
            'total_farm_area'=> $farmers->sum('farm_area'),
            'by_barangay'    => $farmers->groupBy(
                                    fn($f) => $f->barangay->name ?? 'Unknown'
                                )->map->count(),
        ];
    }
}