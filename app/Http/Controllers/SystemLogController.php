<?php

namespace App\Http\Controllers;

use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Http\Request;

class SystemLogController extends Controller
{
    // ── List all system logs ─────────────────────────
    public function index(Request $request)
    {
        $userId = $request->input('user_id');
        $module = $request->input('module');
        $dateFrom = $request->input('date_from');
        $dateTo   = $request->input('date_to');

        $logs = SystemLog::with('user')
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when($module, fn($q) => $q->where('module', $module))
            ->when($dateFrom, fn($q) =>
                $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn($q) =>
                $q->whereDate('created_at', '<=', $dateTo))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $users   = User::orderBy('name')->get();
        $modules = SystemLog::distinct()->pluck('module');

        return view('system-logs.index', compact(
            'logs', 'users', 'modules',
            'userId', 'module', 'dateFrom', 'dateTo'
        ));
    }

    // ── Clear logs older than 90 days (admin maintenance) ──
    public function prune()
    {
        $deleted = SystemLog::where('created_at', '<',
            now()->subDays(90))->delete();

        return redirect()
            ->route('system-logs.index')
            ->with('success',
                "Pruned {$deleted} log(s) older than 90 days.");
    }
}