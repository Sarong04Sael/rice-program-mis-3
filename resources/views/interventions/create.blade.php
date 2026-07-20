@extends('layouts.app')

@section('title', 'Add Intervention')
@section('header', '🌱 Add Intervention')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow p-8">

    <form method="POST" action="{{ route('interventions.store') }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Farmer --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Farmer <span class="text-red-500">*</span>
                </label>
                <select name="farmer_id"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500">
                    <option value="">-- Select Farmer --</option>
                    @foreach($farmers as $farmer)
                    <option value="{{ $farmer->id }}"
                        {{ (old('farmer_id',
                            $selectedFarmer?->id) == $farmer->id)
                            ? 'selected' : '' }}>
                        {{ $farmer->full_name }}
                        {{ $farmer->rsbsa_number
                            ? '(' . $farmer->rsbsa_number . ')'
                            : '' }}
                    </option>
                    @endforeach
                </select>
                @error('farmer_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Agency --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Agency <span class="text-red-500">*</span>
                </label>
                <select name="agency_id"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500">
                    <option value="">-- Select Agency --</option>
                    @foreach($agencies as $agency)
                    <option value="{{ $agency->id }}"
                        {{ old('agency_id') == $agency->id
                            ? 'selected' : '' }}>
                        {{ $agency->abbreviation }} — {{ $agency->name }}
                    </option>
                    @endforeach
                </select>
                @error('agency_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Type --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Intervention Type <span class="text-red-500">*</span>
                </label>
                <select name="type"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500">
                    <option value="">-- Select Type --</option>
                    @foreach(['Seeds','Fertilizer','Machinery','Training']
                             as $t)
                    <option value="{{ $t }}"
                        {{ old('type') === $t ? 'selected' : '' }}>
                        {{ $t }}
                    </option>
                    @endforeach
                </select>
                @error('type')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Funding Source --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Funding Source <span class="text-red-500">*</span>
                </label>
                <select name="funding_source"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500">
                    <option value="">-- Select Source --</option>
                    <option value="National"
                        {{ old('funding_source') === 'National'
                            ? 'selected' : '' }}>
                        National
                    </option>
                    <option value="Provincial"
                        {{ old('funding_source') === 'Provincial'
                            ? 'selected' : '' }}>
                        Provincial
                    </option>
                </select>
                @error('funding_source')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Season --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Season
                </label>
                <input type="text" name="season"
                    value="{{ old('season') }}"
                    placeholder="e.g. Wet 2024 / Dry 2025"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500" />
            </div>

            {{-- Distribution Date --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Distribution Date <span class="text-red-500">*</span>
                </label>
                <input type="date" name="distribution_date"
                    value="{{ old('distribution_date') }}"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500" />
                @error('distribution_date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Description / Notes
                </label>
                <input type="text" name="description"
                    value="{{ old('description') }}"
                    placeholder="e.g. 10 bags inbred seeds, 2 sacks urea..."
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500" />
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Buttons --}}
        <div class="flex gap-3 mt-8">
            <button type="submit"
                class="bg-green-700 hover:bg-green-800 text-white
                       text-sm font-medium px-6 py-2 rounded-lg transition">
                Save Intervention
            </button>
            <a href="{{ route('interventions.index') }}"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700
                       text-sm font-medium px-6 py-2 rounded-lg transition">
                Cancel
            </a>
        </div>

    </form>
</div>
@endsection