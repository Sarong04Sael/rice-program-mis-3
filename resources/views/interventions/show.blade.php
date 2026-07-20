@extends('layouts.app')

@section('title', 'Intervention Details')
@section('header', '🌱 Intervention Details')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    {{-- ── DETAILS CARD ───────────────────────────── --}}
    <div class="bg-white rounded-2xl shadow p-6">

        <div class="flex items-start justify-between mb-5">
            <div>
                <h2 class="text-lg font-bold text-green-800">
                    {{ $intervention->type }} Intervention
                </h2>
                <p class="text-xs text-gray-400 mt-0.5">
                    Recorded {{ $intervention->created_at->format('M d, Y') }}
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('interventions.edit', $intervention) }}"
                    class="text-sm bg-blue-100 text-blue-700 px-4 py-1.5
                           rounded-lg hover:bg-blue-200 transition">
                    Edit
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">

            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">
                    Farmer
                </p>
                <a href="{{ route('farmers.show', $intervention->farmer) }}"
                   class="font-medium text-green-700 hover:underline mt-0.5
                          block">
                    {{ $intervention->farmer->full_name }}
                </a>
            </div>

            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">
                    Barangay
                </p>
                <p class="font-medium text-gray-700 mt-0.5">
                    {{ $intervention->farmer->barangay->name ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">
                    RSBSA No.
                </p>
                <p class="font-medium text-gray-700 mt-0.5 font-mono text-xs">
                    {{ $intervention->farmer->rsbsa_number ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">
                    Agency
                </p>
                <p class="font-medium text-gray-700 mt-0.5">
                    {{ $intervention->agency->abbreviation ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">
                    Type
                </p>
                <span class="inline-block mt-0.5 px-2 py-1 rounded-full
                             text-xs font-medium
                    @switch($intervention->type)
                        @case('Seeds') bg-green-100 text-green-700 @break
                        @case('Fertilizer') bg-blue-100 text-blue-700 @break
                        @case('Machinery') bg-yellow-100 text-yellow-700 @break
                        @case('Training') bg-purple-100 text-purple-700 @break
                    @endswitch">
                    {{ $intervention->type }}
                </span>
            </div>

            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">
                    Funding Source
                </p>
                <p class="font-medium text-gray-700 mt-0.5">
                    {{ $intervention->funding_source }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">
                    Season
                </p>
                <p class="font-medium text-gray-700 mt-0.5">
                    {{ $intervention->season ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">
                    Distribution Date
                </p>
                <p class="font-medium text-gray-700 mt-0.5">
                    {{ $intervention->distribution_date->format('M d, Y') }}
                </p>
            </div>

            @if($intervention->description)
            <div class="col-span-2 md:col-span-3">
                <p class="text-xs text-gray-400 uppercase tracking-wide">
                    Description / Notes
                </p>
                <p class="font-medium text-gray-700 mt-0.5">
                    {{ $intervention->description }}
                </p>
            </div>
            @endif

        </div>

        {{-- Delete --}}
        <div class="mt-6 pt-5 border-t flex gap-3">
            <a href="{{ route('farmers.show', $intervention->farmer) }}"
                class="text-sm bg-green-100 text-green-700 px-5 py-2
                       rounded-lg hover:bg-green-200 transition">
                ← Back to Farmer Profile
            </a>

            <form method="POST"
                  action="{{ route('interventions.destroy', $intervention) }}"
                  onsubmit="return confirm('Delete this intervention?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="text-sm bg-red-100 text-red-700 px-5 py-2
                           rounded-lg hover:bg-red-200 transition">
                    Delete
                </button>
            </form>
        </div>

    </div>

</div>
@endsection