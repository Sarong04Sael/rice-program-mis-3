@extends('layouts.app')

@section('title', 'AI Duplicate Detection')
@section('header', '🤖 AI Duplicate Detection')

@section('content')

{{-- ── FILTERS ─────────────────────────────────────── --}}
<form method="GET" action="{{ route('ai-duplicates.index') }}"
      class="bg-white rounded-2xl shadow p-4 mb-5">
    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">

        {{-- Confidence --}}
        <div>
            <select name="confidence"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500">
                <option value="">All Confidence Levels</option>
                @foreach(['high','medium','low'] as $c)
                <option value="{{ $c }}"
                    {{ $confidence === $c ? 'selected' : '' }}>
                    {{ ucfirst($c) }} Confidence
                </option>
                @endforeach
            </select>
        </div>

        {{-- Resolved Status --}}
        <div>
            <select name="resolved"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500">
                <option value="">All Status</option>
                <option value="0"
                    {{ $resolved === '0' ? 'selected' : '' }}>
                    Unresolved
                </option>
                <option value="1"
                    {{ $resolved === '1' ? 'selected' : '' }}>
                    Resolved
                </option>
            </select>
        </div>

        {{-- Filter Button --}}
        <div class="flex gap-2">
            <button type="submit"
                class="bg-green-700 text-white text-sm px-5 py-2
                       rounded-lg hover:bg-green-800 transition">
                Filter
            </button>
            <a href="{{ route('ai-duplicates.index') }}"
                class="bg-gray-100 text-gray-700 text-sm px-5 py-2
                       rounded-lg hover:bg-gray-200 transition">
                Clear
            </a>
        </div>

    </div>
</form>

{{-- ── TABLE ──────────────────────────────────────── --}}
<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">#</th>
                <th class="px-4 py-3 text-left">Flagged Farmer</th>
                <th class="px-4 py-3 text-left">Matched With</th>
                <th class="px-4 py-3 text-left">Confidence</th>
                <th class="px-4 py-3 text-left">AI Reason</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($logs as $log)
            <tr class="hover:bg-green-50 transition">

                <td class="px-4 py-3 text-gray-400">
                    {{ $logs->firstItem() + $loop->index }}
                </td>

                {{-- Flagged Farmer --}}
                <td class="px-4 py-3">
                    <a href="{{ route('farmers.show', $log->farmer) }}"
                       class="font-medium text-green-700 hover:underline">
                        {{ $log->farmer->full_name ?? '—' }}
                    </a>
                    <p class="text-xs text-gray-400">
                        {{ $log->farmer->barangay->name ?? '' }}
                    </p>
                </td>

                {{-- Matched Farmer --}}
                <td class="px-4 py-3">
                    @if($log->matchedFarmer)
                        <a href="{{ route('farmers.show',
                                     $log->matchedFarmer) }}"
                           class="text-blue-600 hover:underline text-xs">
                            {{ $log->matchedFarmer->full_name }}
                        </a>
                    @else
                        <span class="text-gray-400 text-xs">
                            No specific match
                        </span>
                    @endif
                </td>

                {{-- Confidence --}}
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs
                                 font-medium {{ $log->confidenceColor() }}">
                        {{ ucfirst($log->confidence) }}
                    </span>
                </td>

                {{-- AI Reason --}}
                <td class="px-4 py-3 text-gray-600 text-xs max-w-xs">
                    {{ $log->reason }}
                </td>

                {{-- Status --}}
                <td class="px-4 py-3">
                    @if($log->resolved)
                        <span class="px-2 py-1 rounded-full text-xs
                                     font-medium badge-synced">
                            ✓ Resolved
                        </span>
                        <p class="text-xs text-gray-400 mt-0.5">
                            by {{ $log->resolvedBy->name ?? '—' }}
                        </p>
                    @else
                        <span class="px-2 py-1 rounded-full text-xs
                                     font-medium badge-pending">
                            ⏳ Pending
                        </span>
                    @endif
                </td>

                {{-- Actions --}}
                <td class="px-4 py-3">
                    @if(!$log->resolved)
                    <div class="flex gap-1 justify-center">

                        {{-- Not a duplicate (false positive) --}}
                        <form method="POST"
                              action="{{ route('ai-duplicates.resolve',
                                          $log) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="text-xs bg-green-100 text-green-700
                                       px-2 py-1 rounded-lg
                                       hover:bg-green-200 transition"
                                title="Mark as NOT a duplicate">
                                ✅ Not Duplicate
                            </button>
                        </form>

                        {{-- Confirm duplicate (delete record) --}}
                        <form method="POST"
                              action="{{ route('ai-duplicates.confirm',
                                          $log) }}"
                              onsubmit="return confirm(
                                'Confirm as duplicate and DELETE this
                                 farmer record?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-xs bg-red-100 text-red-700
                                       px-2 py-1 rounded-lg
                                       hover:bg-red-200 transition"
                                title="Confirm duplicate and remove">
                                🗑 Confirm & Remove
                            </button>
                        </form>

                    </div>
                    @else
                        <span class="text-xs text-gray-400 text-center
                                     block">—</span>
                    @endif
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="7"
                    class="px-5 py-12 text-center text-gray-400 text-sm">
                    🎉 No AI-flagged duplicates found.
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
    of {{ $logs->total() }} flagged records
</p>

@endsection