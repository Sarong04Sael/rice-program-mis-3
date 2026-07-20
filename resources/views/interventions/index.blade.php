@extends('layouts.app')

@section('title', 'Interventions')
@section('header', '🌱 Interventions')

@section('content')

{{-- ── FILTERS ─────────────────────────────────────── --}}
<form method="GET" action="{{ route('interventions.index') }}"
      class="bg-white rounded-2xl shadow p-4 mb-5">

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

        {{-- Search Farmer --}}
        <div class="col-span-2 md:col-span-1">
            <input type="text" name="search" value="{{ $search }}"
                placeholder="Search farmer name / RSBSA..."
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500" />
        </div>

        {{-- Type --}}
        <div>
            <select name="type"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500">
                <option value="">All Types</option>
                @foreach(['Seeds','Fertilizer','Machinery','Training']
                         as $t)
                <option value="{{ $t }}"
                    {{ $type === $t ? 'selected' : '' }}>
                    {{ $t }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Agency --}}
        <div>
            <select name="agency_id"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500">
                <option value="">All Agencies</option>
                @foreach($agencies as $a)
                <option value="{{ $a->id }}"
                    {{ $agency == $a->id ? 'selected' : '' }}>
                    {{ $a->abbreviation }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Funding Source --}}
        <div>
            <select name="funding_source"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500">
                <option value="">All Funding</option>
                <option value="National"
                    {{ $funding === 'National' ? 'selected' : '' }}>
                    National
                </option>
                <option value="Provincial"
                    {{ $funding === 'Provincial' ? 'selected' : '' }}>
                    Provincial
                </option>
            </select>
        </div>

    </div>

    {{-- Season + Buttons --}}
    <div class="flex flex-wrap gap-2 mt-3 items-center">
        <input type="text" name="season" value="{{ $season }}"
            placeholder="Season (e.g. Wet 2024)"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm
                   focus:outline-none focus:ring-2 focus:ring-green-500
                   w-48" />

        <button type="submit"
            class="bg-green-700 hover:bg-green-800 text-white
                   text-sm px-5 py-2 rounded-lg transition">
            Filter
        </button>

        <a href="{{ route('interventions.index') }}"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700
                   text-sm px-5 py-2 rounded-lg transition">
            Clear
        </a>

        <div class="flex-1"></div>

        <a href="{{ route('interventions.create') }}"
            class="bg-green-700 hover:bg-green-800 text-white
                   text-sm font-medium px-5 py-2 rounded-lg transition">
            + Add Intervention
        </a>
    </div>

</form>

{{-- ── TABLE ──────────────────────────────────────── --}}
<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">#</th>
                <th class="px-4 py-3 text-left">Farmer</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Agency</th>
                <th class="px-4 py-3 text-left">Funding</th>
                <th class="px-4 py-3 text-left">Season</th>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($interventions as $intervention)
            <tr class="hover:bg-green-50 transition">

                <td class="px-4 py-3 text-gray-400">
                    {{ $interventions->firstItem() + $loop->index }}
                </td>

                <td class="px-4 py-3">
                    <a href="{{ route('farmers.show',
                                 $intervention->farmer) }}"
                       class="font-medium text-green-700
                              hover:underline">
                        {{ $intervention->farmer->full_name }}
                    </a>
                    <p class="text-xs text-gray-400 font-mono">
                        {{ $intervention->farmer->rsbsa_number ?? '' }}
                    </p>
                </td>

                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        @switch($intervention->type)
                            @case('Seeds')
                                bg-green-100 text-green-700 @break
                            @case('Fertilizer')
                                bg-blue-100 text-blue-700 @break
                            @case('Machinery')
                                bg-yellow-100 text-yellow-700 @break
                            @case('Training')
                                bg-purple-100 text-purple-700 @break
                        @endswitch">
                        {{ $intervention->type }}
                    </span>
                </td>

                <td class="px-4 py-3 text-gray-600">
                    {{ $intervention->agency->abbreviation ?? '—' }}
                </td>

                <td class="px-4 py-3 text-gray-600">
                    {{ $intervention->funding_source }}
                </td>

                <td class="px-4 py-3 text-gray-600 text-xs">
                    {{ $intervention->season ?? '—' }}
                </td>

                <td class="px-4 py-3 text-gray-500 text-xs">
                    {{ $intervention->distribution_date->format('M d, Y') }}
                </td>

                <td class="px-4 py-3">
                    <div class="flex items-center justify-center gap-1">

                        {{-- View --}}
                        <a href="{{ route('interventions.show',
                                     $intervention) }}"
                            class="text-xs bg-green-100 text-green-700
                                   px-3 py-1 rounded-lg hover:bg-green-200
                                   transition">
                            View
                        </a>

                        {{-- Edit --}}
                        <a href="{{ route('interventions.edit',
                                     $intervention) }}"
                            class="text-xs bg-blue-100 text-blue-700
                                   px-3 py-1 rounded-lg hover:bg-blue-200
                                   transition">
                            Edit
                        </a>

                        {{-- Delete --}}
                        <form method="POST"
                              action="{{ route('interventions.destroy',
                                          $intervention) }}"
                              onsubmit="return confirm(
                                'Delete this intervention?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-xs bg-red-100 text-red-700
                                       px-3 py-1 rounded-lg
                                       hover:bg-red-200 transition">
                                Delete
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8"
                    class="px-5 py-12 text-center text-gray-400 text-sm">
                    No interventions recorded yet.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($interventions->hasPages())
    <div class="px-5 py-4 border-t">
        {{ $interventions->links() }}
    </div>
    @endif
</div>

<p class="text-xs text-gray-400 mt-3">
    Showing {{ $interventions->firstItem() }}–{{ $interventions->lastItem() }}
    of {{ $interventions->total() }} records
</p>

@endsection