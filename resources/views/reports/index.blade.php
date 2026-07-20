@extends('layouts.app')

@section('title', 'Reports')
@section('header', '📄 Generate Reports')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">

    {{-- ── FARMER REPORT CARD ───────────────────────── --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="text-base font-semibold text-green-800 mb-4">
            👨‍🌾 Farmer Records Report
        </h3>

        <form method="GET" action="{{ route('reports.farmers.preview') }}"
              target="_blank" class="space-y-4">

            {{-- Barangay --}}
            <div>
                <label class="block text-xs font-medium
                              text-gray-600 mb-1">
                    Barangay
                </label>
                <select name="barangay_id"
                    class="w-full border border-gray-300 rounded-lg
                           px-3 py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500">
                    <option value="">All Barangays</option>
                    @foreach($barangays as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Sex --}}
            <div>
                <label class="block text-xs font-medium
                              text-gray-600 mb-1">
                    Sex
                </label>
                <select name="sex"
                    class="w-full border border-gray-300 rounded-lg
                           px-3 py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500">
                    <option value="">All</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            {{-- Duplicate Status --}}
            <div>
                <label class="block text-xs font-medium
                              text-gray-600 mb-1">
                    Record Status
                </label>
                <select name="duplicate"
                    class="w-full border border-gray-300 rounded-lg
                           px-3 py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500">
                    <option value="">All Records</option>
                    <option value="1">Flagged Duplicates Only</option>
                    <option value="0">Clean Records Only</option>
                </select>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-2 pt-2">
                <button type="submit"
                    class="flex-1 bg-blue-100 text-blue-700 text-sm
                           font-medium py-2 rounded-lg
                           hover:bg-blue-200 transition">
                    👁 Preview
                </button>
                <button type="submit"
                    formaction="{{ route('reports.farmers.pdf') }}"
                    formtarget="_self"
                    class="flex-1 bg-green-700 text-white text-sm
                           font-medium py-2 rounded-lg
                           hover:bg-green-800 transition">
                    📄 Export PDF
                </button>
            </div>
        </form>
    </div>

    {{-- ── INTERVENTION REPORT CARD ─────────────────── --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="text-base font-semibold text-green-800 mb-4">
            🌱 Intervention Report
        </h3>

        <form method="GET"
              action="{{ route('reports.interventions.preview') }}"
              target="_blank" class="space-y-4">

            {{-- Agency --}}
            <div>
                <label class="block text-xs font-medium
                              text-gray-600 mb-1">
                    Agency
                </label>
                <select name="agency_id"
                    class="w-full border border-gray-300 rounded-lg
                           px-3 py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500">
                    <option value="">All Agencies</option>
                    @foreach($agencies as $a)
                    <option value="{{ $a->id }}">
                        {{ $a->abbreviation }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Type --}}
            <div>
                <label class="block text-xs font-medium
                              text-gray-600 mb-1">
                    Intervention Type
                </label>
                <select name="type"
                    class="w-full border border-gray-300 rounded-lg
                           px-3 py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500">
                    <option value="">All Types</option>
                    @foreach(['Seeds','Fertilizer','Machinery','Training']
                             as $t)
                    <option value="{{ $t }}">{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Funding Source --}}
            <div>
                <label class="block text-xs font-medium
                              text-gray-600 mb-1">
                    Funding Source
                </label>
                <select name="funding_source"
                    class="w-full border border-gray-300 rounded-lg
                           px-3 py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500">
                    <option value="">All</option>
                    <option value="National">National</option>
                    <option value="Provincial">Provincial</option>
                </select>
            </div>

            {{-- Date Range --}}
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-medium
                                  text-gray-600 mb-1">
                        From
                    </label>
                    <input type="date" name="date_from"
                        class="w-full border border-gray-300 rounded-lg
                               px-3 py-2 text-sm focus:outline-none
                               focus:ring-2 focus:ring-green-500" />
                </div>
                <div>
                    <label class="block text-xs font-medium
                                  text-gray-600 mb-1">
                        To
                    </label>
                    <input type="date" name="date_to"
                        class="w-full border border-gray-300 rounded-lg
                               px-3 py-2 text-sm focus:outline-none
                               focus:ring-2 focus:ring-green-500" />
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-2 pt-2">
                <button type="submit"
                    class="flex-1 bg-blue-100 text-blue-700 text-sm
                           font-medium py-2 rounded-lg
                           hover:bg-blue-200 transition">
                    👁 Preview
                </button>
                <button type="submit"
                    formaction="{{ route('reports.interventions.pdf') }}"
                    formtarget="_self"
                    class="flex-1 bg-green-700 text-white text-sm
                           font-medium py-2 rounded-lg
                           hover:bg-green-800 transition">
                    📄 Export PDF
                </button>
            </div>
        </form>
    </div>

</div>

@endsection