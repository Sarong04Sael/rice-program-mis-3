@extends('layouts.app')

@section('title', 'System Logs')
@section('header', '🗂️ System Logs')

@section('content')

{{-- ── FILTERS ─────────────────────────────────────── --}}
<form method="GET" action="{{ route('system-logs.index') }}"
      class="bg-white rounded-2xl shadow p-4 mb-5">

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

        {{-- User --}}
        <div>
            <select name="user_id"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500">
                <option value="">All Users</option>
                @foreach($users as $u)
                <option value="{{ $u->id }}"
                    {{ $userId == $u->id ? 'selected' : '' }}>
                    {{ $u->name }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Module --}}
        <div>
            <select name="module"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500">
                <option value="">All Modules</option>
                @foreach($modules as $m)
                <option value="{{ $m }}"
                    {{ $module === $m ? 'selected' : '' }}>
                    {{ $m }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Date From --}}
        <div>
            <input type="date" name="date_from" value="{{ $dateFrom }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500" />
        </div>

        {{-- Date To --}}
        <div>
            <input type="date" name="date_to" value="{{ $dateTo }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500" />
        </div>

    </div>

    <div class="flex gap-2 mt-3">
        <button type="submit"
            class="bg-green-700 hover:bg-green-800 text-white text-sm
                   px-5 py-2 rounded-lg transition">
            Filter
        </button>
        <a href="{{ route('system-logs.index') }}"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm
                   px-5 py-2 rounded-lg transition">
            Clear
        </a>
        <div class="flex-1"></div>
        <form method="POST" action="{{ route('system-logs.prune') }}"
              onsubmit="return confirm(
                'Delete all logs older than 90 days?')">
            @csrf
            <button type="submit"
                class="bg-red-100 hover:bg-red-200 text-red-700 text-sm
                       px-5 py-2 rounded-lg transition">
                🗑 Prune Old Logs (90+ days)
            </button>
        </form>
    </div>
</form>

{{-- ── TABLE ──────────────────────────────────────── --}}
<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">#</th>
                <th class="px-4 py-3 text-left">User</th>
                <th class="px-4 py-3 text-left">Action</th>
                <th class="px-4 py-3 text-left">Module</th>
                <th class="px-4 py-3 text-left">IP Address</th>
                <th class="px-4 py-3 text-left">Date/Time</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($logs as $log)
            <tr class="hover:bg-green-50 transition">
                <td class="px-4 py-3 text-gray-400">
                    {{ $logs->firstItem() + $loop->index }}
                </td>
                <td class="px-4 py-3 font-medium text-gray-700">
                    {{ $log->user->name ?? 'Unknown User' }}
                </td>
                <td class="px-4 py-3 text-gray-600 text-xs font-mono">
                    {{ $log->action }}
                </td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs
                                 font-medium bg-gray-100 text-gray-600">
                        {{ $log->module }}
                    </span>
                </td>
                <td class="px-4 py-3 text-gray-400 text-xs">
                    {{ $log->ip_address ?? '—' }}
                </td>
                <td class="px-4 py-3 text-gray-500 text-xs">
                    {{ $log->created_at->format('M d, Y h:i A') }}
                    <span class="text-gray-400">
                        ({{ $log->created_at->diffForHumans() }})
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6"
                    class="px-5 py-12 text-center text-gray-400 text-sm">
                    No activity logs found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($logs->hasPages())
    <div class="px-5 py-4 border-t">
        {{ $logs->links() }}
    </div>
    @endif
</div>

<p class="text-xs text-gray-400 mt-3">
    Showing {{ $logs->firstItem() ?? 0 }}–{{ $logs->lastItem() ?? 0 }}
    of {{ $logs->total() }} log entries
</p>

@endsection