<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInterventionRequest;
use App\Http\Requests\UpdateInterventionRequest;
use App\Models\Agency;
use App\Models\Farmer;
use App\Models\Intervention;
use App\Services\FarmerNotificationService;
use Illuminate\Http\Request;

class InterventionController extends Controller
{
    // ── List all interventions ───────────────────────
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $type    = $request->input('type');
        $agency  = $request->input('agency_id');
        $funding = $request->input('funding_source');
        $season  = $request->input('season');

        $interventions = Intervention::with('farmer', 'agency')
            ->when($search, function ($q) use ($search) {
                $q->whereHas('farmer', function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name',  'like', "%{$search}%")
                      ->orWhere('rsbsa_number', 'like', "%{$search}%");
                });
            })
            ->when($type,    fn($q) => $q->where('type', $type))
            ->when($agency,  fn($q) => $q->where('agency_id', $agency))
            ->when($funding, fn($q) => $q->where('funding_source', $funding))
            ->when($season,  fn($q) => $q->where('season', 'like',
                                                  "%{$season}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $agencies = Agency::orderBy('name')->get();

        return view('interventions.index', compact(
            'interventions',
            'agencies',
            'search',
            'type',
            'agency',
            'funding',
            'season',
        ));
    }

    // ── Show create form ─────────────────────────────
    public function create(Request $request)
    {
        $agencies = Agency::orderBy('name')->get();
        $farmers  = Farmer::orderBy('last_name')->get();

        // Pre-select farmer if coming from farmer profile
        $selectedFarmer = $request->input('farmer_id')
            ? Farmer::find($request->input('farmer_id'))
            : null;

        return view('interventions.create', compact(
            'agencies',
            'farmers',
            'selectedFarmer',
        ));
    }

    // ── Store new intervention ───────────────────────
    public function store(StoreInterventionRequest $request)
    {
        $intervention = Intervention::create($request->validated());

        // Load relationships for email
        $intervention->load('farmer.barangay', 'agency');

        // Send in-system + email notification
        $notifService = app(FarmerNotificationService::class);
        $notifService->notifyInterventionAdded($intervention);

        // Redirect back to farmer profile if farmer_id in query
        if ($request->query('farmer_id')) {
            return redirect()
                ->route('farmers.show', $request->farmer_id)
                ->with('success', 'Intervention added successfully.');
        }

        return redirect()
            ->route('interventions.index')
            ->with('success', 'Intervention recorded successfully.');
    }

    // ── Show single intervention ─────────────────────
    public function show(Intervention $intervention)
    {
        $intervention->load('farmer.barangay', 'agency');
        return view('interventions.show', compact('intervention'));
    }

    // ── Show edit form ───────────────────────────────
    public function edit(Intervention $intervention)
    {
        $agencies = Agency::orderBy('name')->get();
        $farmers  = Farmer::orderBy('last_name')->get();
        return view('interventions.edit', compact(
            'intervention',
            'agencies',
            'farmers',
        ));
    }

    // ── Update intervention ──────────────────────────
    public function update(
        UpdateInterventionRequest $request,
        Intervention $intervention
    ) {
        $intervention->update($request->validated());

        return redirect()
            ->route('interventions.show', $intervention)
            ->with('success', 'Intervention updated successfully.');
    }

    // ── Delete intervention ──────────────────────────
    public function destroy(Intervention $intervention)
    {
        $intervention->delete();

        return redirect()
            ->route('interventions.index')
            ->with('success', 'Intervention deleted.');
    }
}
