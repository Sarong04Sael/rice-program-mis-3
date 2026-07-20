<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\Intervention;
use App\Models\MasterList;
use App\Models\SystemLog;
use App\Models\AIDuplicateLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Summary Stats ──────────────────────────────
        $totalFarmers       = Farmer::count();
        $totalInterventions = Intervention::count();
        $pendingDuplicates  = Farmer::where('is_duplicate', true)->count();
        $pendingMasterLists = MasterList::where('status', 'Pending')->count();

        // ── AI Duplicate Pending Count ────────────────
        $aiPendingDuplicates = AIDuplicateLog::where('is_duplicate', true)
            ->where('resolved', false)
            ->count();

        // ── Unread Notification Count ──────────────────
        $unreadNotifications = \App\Models\FarmerNotification
            ::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        // ── Interventions by Type (Bar Chart) ──────────
        $interventionTypes = Intervention::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type');

        $chartLabels = ['Seeds', 'Fertilizer', 'Machinery', 'Training'];

        $chartData = collect($chartLabels)->map(
            fn ($type) => $interventionTypes[$type] ?? 0
        )->values();

        // ── Interventions by Funding Source (Pie Chart) ─
        $byFunding = Intervention::selectRaw('funding_source, COUNT(*) as count')
            ->groupBy('funding_source')
            ->pluck('count', 'funding_source');

        // ── Farmers by Barangay (Horizontal Bar) ────────
        $farmersByBarangay = Farmer::selectRaw('barangay_id, COUNT(*) as count')
            ->with('barangay')
            ->groupBy('barangay_id')
            ->get()
            ->map(fn ($f) => [
                'barangay' => $f->barangay->name ?? 'Unknown',
                'count'    => $f->count,
            ]);

        // ── Recent Activity (last 5 logs) ────────────────
        $recentLogs = SystemLog::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalFarmers',
            'totalInterventions',
            'pendingDuplicates',
            'pendingMasterLists',
            'aiPendingDuplicates',
            'unreadNotifications',
            'chartLabels',
            'chartData',
            'byFunding',
            'farmersByBarangay',
            'recentLogs'
        ));
    }
}
