<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Barangay;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    // ── Show report filter page ───────────────────────
    public function index()
    {
        $barangays = Barangay::orderBy('name')->get();
        $agencies  = Agency::orderBy('name')->get();

        return view('reports.index', compact('barangays', 'agencies'));
    }

    // ── Preview farmer report (HTML, before PDF) ──────
    public function previewFarmers(Request $request)
    {
        $filters = $request->only(['barangay_id', 'sex', 'duplicate']);
        $farmers = $this->reportService->getFarmerReport($filters);
        $summary = $this->reportService->getFarmerSummary($farmers);

        return view('reports.farmers-preview', compact(
            'farmers', 'summary', 'filters'
        ));
    }

    // ── Generate farmer PDF ────────────────────────────
    public function exportFarmersPdf(Request $request)
    {
        $filters = $request->only(['barangay_id', 'sex', 'duplicate']);
        $farmers = $this->reportService->getFarmerReport($filters);
        $summary = $this->reportService->getFarmerSummary($farmers);

        $pdf = Pdf::loadView('reports.pdf.farmers', compact(
            'farmers', 'summary', 'filters'
        ))->setPaper('a4', 'portrait');

        return $pdf->download(
            'farmer-report-' . now()->format('Y-m-d') . '.pdf'
        );
    }

    // ── Preview intervention report (HTML) ─────────────
    public function previewInterventions(Request $request)
    {
        $filters = $request->only([
            'agency_id', 'type', 'funding_source',
            'season', 'date_from', 'date_to',
        ]);

        $interventions = $this->reportService
            ->getInterventionReport($filters);
        $summary = $this->reportService
            ->getInterventionSummary($interventions);

        return view('reports.interventions-preview', compact(
            'interventions', 'summary', 'filters'
        ));
    }

    // ── Generate intervention PDF ──────────────────────
    public function exportInterventionsPdf(Request $request)
    {
        $filters = $request->only([
            'agency_id', 'type', 'funding_source',
            'season', 'date_from', 'date_to',
        ]);

        $interventions = $this->reportService
            ->getInterventionReport($filters);
        $summary = $this->reportService
            ->getInterventionSummary($interventions);

        $pdf = Pdf::loadView('reports.pdf.interventions', compact(
            'interventions', 'summary', 'filters'
        ))->setPaper('a4', 'landscape');

        return $pdf->download(
            'intervention-report-' . now()->format('Y-m-d') . '.pdf'
        );
    }
}