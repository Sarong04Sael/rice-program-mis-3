@extends('layouts.app')

@section('title', 'Edit Farmer')
@section('header', '👨‍🌾 Edit Farmer Record')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow p-8">

    <form method="POST" action="{{ route('farmers.update', $farmer) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- RSBSA Number --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    RSBSA Number
                </label>
                <input type="text" name="rsbsa_number"
                    value="{{ old('rsbsa_number', $farmer->rsbsa_number) }}"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500" />
                @error('rsbsa_number')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- First Name --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    First Name <span class="text-red-500">*</span>
                </label>
                <input type="text" name="first_name"
                    value="{{ old('first_name', $farmer->first_name) }}"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500" />
                @error('first_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Middle Name --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Middle Name
                </label>
                <input type="text" name="middle_name"
                    value="{{ old('middle_name', $farmer->middle_name) }}"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500" />
            </div>

            {{-- Last Name --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Last Name <span class="text-red-500">*</span>
                </label>
                <input type="text" name="last_name"
                    value="{{ old('last_name', $farmer->last_name) }}"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500" />
                @error('last_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Suffix --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Suffix
                </label>
                <input type="text" name="suffix"
                    value="{{ old('suffix', $farmer->suffix) }}"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500"
                    placeholder="Jr., Sr., III" />
            </div>

            {{-- Sex --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Sex <span class="text-red-500">*</span>
                </label>
                <select name="sex"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500">
                    <option value="Male"
                        {{ old('sex', $farmer->sex) === 'Male'
                            ? 'selected' : '' }}>Male</option>
                    <option value="Female"
                        {{ old('sex', $farmer->sex) === 'Female'
                            ? 'selected' : '' }}>Female</option>
                </select>
                @error('sex')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Birthdate --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Birthdate
                </label>
                <input type="date" name="birthdate"
                    value="{{ old('birthdate',
                        $farmer->birthdate?->format('Y-m-d')) }}"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500" />
            </div>

            {{-- Contact Number --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Contact Number
                </label>
                <input type="text" name="contact_number"
                    value="{{ old('contact_number',
                        $farmer->contact_number) }}"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500" />
            </div>

            {{-- Barangay --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Barangay <span class="text-red-500">*</span>
                </label>
                <select name="barangay_id"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500">
                    <option value="">-- Select Barangay --</option>
                    @foreach($barangays as $b)
                    <option value="{{ $b->id }}"
                        {{ old('barangay_id', $farmer->barangay_id)
                            == $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                    @endforeach
                </select>
                @error('barangay_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Farm Location --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Farm Location
                </label>
                <input type="text" name="farm_location"
                    value="{{ old('farm_location', $farmer->farm_location) }}"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500" />
            </div>

            {{-- Farm Area --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Farm Area (hectares)
                </label>
                <input type="number" name="farm_area"
                    value="{{ old('farm_area', $farmer->farm_area) }}"
                    step="0.01" min="0"
                    class="w-full border border-gray-300 rounded-lg px-4
                           py-2 text-sm focus:outline-none
                           focus:ring-2 focus:ring-green-500" />
                @error('farm_area')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Buttons --}}
        <div class="flex gap-3 mt-8">
            <button type="submit"
                class="bg-green-700 hover:bg-green-800 text-white
                       text-sm font-medium px-6 py-2 rounded-lg transition">
                Save Changes
            </button>
            <a href="{{ route('farmers.show', $farmer) }}"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700
                       text-sm font-medium px-6 py-2 rounded-lg transition">
                Cancel
            </a>
        </div>

    </form>
</div>
@endsection