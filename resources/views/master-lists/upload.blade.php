@extends('layouts.app')

@section('title', 'Upload Master List')
@section('header', '📋 Upload Master List CSV')

@section('content')
<div class="max-w-xl mx-auto space-y-5">

    {{-- ── FORMAT GUIDE ───────────────────────────── --}}
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5">
        <h4 class="text-sm font-semibold text-blue-800 mb-2">
            📌 Required CSV Format
        </h4>
        <p class="text-xs text-blue-700 mb-3">
            First row must be the header. Columns must be in this order:
        </p>
        <div class="bg-white rounded-lg p-3 font-mono text-xs
                    text-gray-600 overflow-x-auto border border-blue-100">
            rsbsa_number, first_name, middle_name, last_name,
            suffix, sex, birthdate, contact_number, barangay,
            farm_location, farm_area
        </div>
        <p class="text-xs text-blue-600 mt-3">
            ⚠ <strong>barangay</strong> must match exactly a barangay
            name in the system (e.g. "Cogon", "Poblacion").
        </p>
        <p class="text-xs text-blue-600 mt-1">
            ⚠ <strong>sex</strong> must be "Male" or "Female".
        </p>
        <p class="text-xs text-blue-600 mt-1">
            ⚠ <strong>birthdate</strong> format: YYYY-MM-DD
            (e.g. 1990-05-21).
        </p>
    </div>

    {{-- ── SAMPLE CSV DOWNLOAD ────────────────────── --}}
    <div class="bg-white rounded-2xl shadow p-5">
        <p class="text-sm font-medium text-gray-700 mb-1">
            📥 Sample CSV Template
        </p>
        <p class="text-xs text-gray-400 mb-3">
            Download this and fill in the farmer data before uploading.
        </p>
        <a href="{{ route('master-lists.sample') }}"
            class="inline-block text-xs bg-gray-100 hover:bg-gray-200
                   text-gray-700 px-4 py-2 rounded-lg transition">
            ⬇ Download sample_masterlist.csv
        </a>
    </div>

    {{-- ── UPLOAD FORM ─────────────────────────────── --}}
    <div class="bg-white rounded-2xl shadow p-8">

        <form method="POST"
              action="{{ route('master-lists.store') }}"
              enctype="multipart/form-data">
            @csrf

            {{-- Agency --}}
            <div class="mb-5">
                <label class="block text-sm font-medium
                              text-gray-700 mb-1">
                    Agency / Source <span class="text-red-500">*</span>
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

            {{-- CSV File --}}
            <div class="mb-8">
                <label class="block text-sm font-medium
                              text-gray-700 mb-1">
                    CSV File <span class="text-red-500">*</span>
                </label>

                {{-- Drop zone UI --}}
                <label for="csv_file"
                    class="flex flex-col items-center justify-center
                           w-full h-36 border-2 border-dashed
                           border-gray-300 rounded-xl cursor-pointer
                           bg-gray-50 hover:bg-green-50
                           hover:border-green-400 transition">
                    <div class="text-center">
                        <p class="text-3xl mb-1">📂</p>
                        <p class="text-sm text-gray-500">
                            Click to browse CSV file
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            .csv only · max 5MB
                        </p>
                    </div>
                    <input id="csv_file" type="file"
                           name="csv_file" accept=".csv,.txt"
                           class="hidden"
                           onchange="updateFileName(this)" />
                </label>

                {{-- Selected file name --}}
                <p id="file-name-display"
                   class="text-xs text-green-700 mt-2 hidden">
                </p>

                @error('csv_file')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="flex gap-3">
                <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white
                           text-sm font-medium px-6 py-2 rounded-lg
                           transition">
                    Upload & Sync
                </button>
                <a href="{{ route('master-lists.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700
                           text-sm font-medium px-6 py-2 rounded-lg
                           transition">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
function updateFileName(input) {
    const display = document.getElementById('file-name-display');
    if (input.files && input.files[0]) {
        display.textContent = '✅ Selected: ' + input.files[0].name;
        display.classList.remove('hidden');
    }
}
</script>
@endpush