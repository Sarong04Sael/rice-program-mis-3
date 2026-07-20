<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFarmerRequest;
use App\Http\Requests\UpdateFarmerRequest;
use App\Models\Barangay;
use App\Models\Farmer;
use App\Models\AIDuplicateLog;
use App\Services\AIDuplicateService;
use App\Services\FarmerNotificationService;
use Illuminate\Http\Request;

class FarmerController extends Controller
{
    // ── List all farmers ─────────────────────────────
    public function index(Request $request)
    {
        $search     = $request->input('search');
        $barangay   = $request->input('barangay_id');
        $sex        = $request->input('sex');
        $duplicate  = $request->input('duplicate');

        $farmers = Farmer::with('barangay')
            ->when($search, function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('rsbsa_number', 'like', "%{$search}%");
            })
            ->when($barangay, fn($q) =>
                $q->where('barangay_id', $barangay)
            )
            ->when($sex, fn($q) =>
                $q->where('sex', $sex)
            )
            ->when(
                $duplicate !== null && $duplicate !== '',
                fn($q) => $q->where('is_duplicate', (bool) $duplicate)
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $barangays = Barangay::orderBy('name')->get();

        return view('farmers.index', compact(
            'farmers',
            'barangays',
            'search',
            'barangay',
            'sex',
            'duplicate'
        ));
    }

    // ── Show create form ─────────────────────────────
    public function create()
    {
        $barangays = Barangay::orderBy('name')->get();

        return view('farmers.create', compact('barangays'));
    }

    // ── Store new farmer with AI duplicate detection ─
    public function store(StoreFarmerRequest $request)
    {
        $farmer  = Farmer::create($request->validated());
        $notifService = app(FarmerNotificationService::class);

        try {
            $aiService = app(AIDuplicateService::class);
            $result    = $aiService->checkDuplicate($request->validated());

            AIDuplicateLog::create([
                'farmer_id'         => $farmer->id,
                'matched_farmer_id' => $result['matched_farmer'],
                'confidence'        => $result['confidence'],
                'reason'            => $result['reason'],
                'is_duplicate'      => $result['is_duplicate'],
            ]);

            if ($result['is_duplicate']) {
                $farmer->update(['is_duplicate' => true]);

                // ── Shortcut: Notify admins ──────────────────
                $notifService->notifyDuplicate(
                    $farmer,
                    $result['reason'],
                    $result['confidence']
                );

                return redirect()
                    ->route('farmers.show', $farmer)
                    ->with('warning',
                        '⚠ AI detected possible duplicate: '
                        . $result['reason']);
            }

        } catch (\Exception $e) {
            \Log::error('AI check failed: ' . $e->getMessage());
        }

        return redirect()
            ->route('farmers.index')
            ->with('success', 'Farmer record created successfully.');
    }

    // ── Show farmer profile ──────────────────────────
    public function show(Farmer $farmer)
    {
        $farmer->load('barangay', 'interventions.agency');

        return view('farmers.show', compact('farmer'));
    }

    // ── Show edit form ───────────────────────────────
    public function edit(Farmer $farmer)
    {
        $barangays = Barangay::orderBy('name')->get();

        return view('farmers.edit', compact(
            'farmer',
            'barangays'
        ));
    }

    // ── Update farmer ────────────────────────────────
    public function update(
        UpdateFarmerRequest $request,
        Farmer $farmer
    ) {
        $farmer->update($request->validated());

        return redirect()
            ->route('farmers.show', $farmer)
            ->with(
                'success',
                'Farmer record updated successfully.'
            );
    }

    // ── Delete farmer ────────────────────────────────
    public function destroy(Farmer $farmer)
    {
        $farmer->delete();

        return redirect()
            ->route('farmers.index')
            ->with(
                'success',
                'Farmer record deleted.'
            );
    }

    // ── Resolve duplicate flag ───────────────────────
    public function resolveDuplicate(Farmer $farmer)
    {
        $farmer->update([
            'is_duplicate' => false
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Duplicate flag resolved.'
            );
    }
}
