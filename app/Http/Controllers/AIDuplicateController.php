<?php

namespace App\Http\Controllers;

use App\Models\AIDuplicateLog;
use App\Models\Farmer;
use Illuminate\Http\Request;

class AIDuplicateController extends Controller
{
    // ── List all AI duplicate flags ───────────────────
    public function index(Request $request)
    {
        $confidence = $request->input('confidence');
        $resolved   = $request->input('resolved');

        $logs = AIDuplicateLog::with(
                    'farmer.barangay',
                    'matchedFarmer',
                    'resolvedBy'
                )
            ->when($confidence, fn($q) =>
                $q->where('confidence', $confidence))
            ->when($resolved !== null && $resolved !== '',
                fn($q) => $q->where('resolved', (bool) $resolved))
            ->where('is_duplicate', true)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('ai-duplicates.index', compact(
            'logs', 'confidence', 'resolved'
        ));
    }

    // ── Resolve a duplicate flag ───────────────────────
    public function resolve(AIDuplicateLog $log)
    {
        $log->update([
            'resolved'    => true,
            'resolved_by' => auth()->id(),
            'resolved_at' => now(),
        ]);

        // Also remove duplicate flag from farmer
        $log->farmer->update(['is_duplicate' => false]);

        return redirect()
            ->back()
            ->with('success', 'Duplicate flag resolved.');
    }

    // ── Confirm and merge (delete the duplicate) ──────
    public function confirmDuplicate(AIDuplicateLog $log)
    {
        // Delete the flagged farmer record
        $log->farmer->delete();

        // Mark log as resolved
        $log->update([
            'resolved'    => true,
            'resolved_by' => auth()->id(),
            'resolved_at' => now(),
        ]);

        return redirect()
            ->route('ai-duplicates.index')
            ->with('success',
                'Duplicate confirmed and record removed.');
    }
}