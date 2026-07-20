@extends('layouts.app')

@section('title', 'Farmer Records')
@section('header', '👨‍🌾 Farmer Master List')

@section('content')

{{-- ── FILTERS ─────────────────────────────────────── --}}
<form method="GET" action="{{ route('farmers.index') }}"
      class="bg-white rounded-2xl shadow p-4 mb-5">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

        {{-- Search --}}
        <div class="col-span-2 md:col-span-1">
            <input type="text" name="search" value="{{ $search }}"
                placeholder="Search name or RSBSA..."
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500" />
        </div>

        {{-- Barangay --}}
        <div>
            <select name="barangay_id"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500">
                <option value="">All Barangays</option>
                @foreach($barangays as $b)
                <option value="{{ $b->id }}"
                    {{ $barangay == $b->id ? 'selected' : '' }}>
                    {{ $b->name }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Sex --}}
        <div>
            <select name="sex"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500">
                <option value="">All Sex</option>
                <option value="Male"
                    {{ $sex === 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female"
                    {{ $sex === 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        {{-- Duplicate filter --}}
        <div>
            <select name="duplicate"
                class="w-full border border-gray-300 rounded-lg px-3 py-2
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-green-500">
                <option value="">All Records</option>
                <option value="1"
                    {{ $duplicate === '1' ? 'selected' : '' }}>
                    Flagged Duplicates
                </option>
                <option value="0"
                    {{ $duplicate === '0' ? 'selected' : '' }}>
                    Clean Records
                </option>
            </select>
        </div>

    </div>

    {{-- Filter Buttons --}}
    <div class="flex gap-2 mt-3">
        <button type="submit"
            class="bg-green-700 hover:bg-green-800 text-white text-sm
                   px-5 py-2 rounded-lg transition">
            Filter
        </button>
        <a href="{{ route('farmers.index') }}"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm
                   px-5 py-2 rounded-lg transition">
            Clear
        </a>
        <div class="flex-1"></div>
        {{-- Add Farmer --}}
        <a href="{{ route('farmers.create') }}"
            class="bg-green-700 hover:bg-green-800 text-white text-sm
                   font-medium px-5 py-2 rounded-lg transition">
            + Add Farmer
        </a>
    </div>
</form>

{{-- ── TABLE ──────────────────────────────────────── --}}
<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">#</th>
                <th class="px-4 py-3 text-left">RSBSA No.</th>
                <th class="px-4 py-3 text-left">Full Name</th>
                <th class="px-4 py-3 text-left">Sex</th>
                <th class="px-4 py-3 text-left">Barangay</th>
                <th class="px-4 py-3 text-left">Farm Area</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($farmers as $farmer)
            <tr class="hover:bg-green-50 transition
                {{ $farmer->is_duplicate ? 'bg-yellow-50' : '' }}">

                <td class="px-4 py-3 text-gray-400">
                    {{ $farmers->firstItem() + $loop->index }}
                </td>

                <td class="px-4 py-3 text-gray-600 font-mono text-xs">
                    {{ $farmer->rsbsa_number ?? '—' }}
                </td>

                <td class="px-4 py-3 font-medium text-gray-800">
                    {{ $farmer->full_name }}
                </td>

                <td class="px-4 py-3 text-gray-600">
                    {{ $farmer->sex }}
                </td>

                <td class="px-4 py-3 text-gray-600">
                    {{ $farmer->barangay->name ?? '—' }}
                </td>

                <td class="px-4 py-3 text-gray-600">
                    {{ $farmer->farm_area
                        ? number_format($farmer->farm_area, 2) . ' ha'
                        : '—' }}
                </td>

                <td class="px-4 py-3">
                    @if($farmer->is_duplicate)
                        <span class="px-2 py-1 rounded-full text-xs
                                     font-medium badge-pending">
                            ⚠ Duplicate
                        </span>
                    @else
                        <span class="px-2 py-1 rounded-full text-xs
                                     font-medium badge-synced">
                            ✓ Clean
                        </span>
                    @endif
                </td>

                <td class="px-4 py-3">
                    <div class="flex items-center justify-center gap-1">

                        {{-- View --}}
                        <a href="{{ route('farmers.show', $farmer) }}"
                            class="text-xs bg-green-100 text-green-700
                                   px-3 py-1 rounded-lg hover:bg-green-200
                                   transition">
                            View
                        </a>

                        {{-- Edit --}}
                        <a href="{{ route('farmers.edit', $farmer) }}"
                            class="text-xs bg-blue-100 text-blue-700
                                   px-3 py-1 rounded-lg hover:bg-blue-200
                                   transition">
                            Edit
                        </a>

                        {{-- Delete --}}
                        <form method="POST"
                              action="{{ route('farmers.destroy', $farmer) }}"
                              onsubmit="return confirm(
                                'Delete this farmer record?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-xs bg-red-100 text-red-700
                                       px-3 py-1 rounded-lg hover:bg-red-200
                                       transition">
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
                    No farmer records found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($farmers->hasPages())
    <div class="px-5 py-4 border-t">
        {{ $farmers->links() }}
    </div>
    @endif
</div>

{{-- Record count --}}
<p class="text-xs text-gray-400 mt-3">
    Showing {{ $farmers->firstItem() }}–{{ $farmers->lastItem() }}
    of {{ $farmers->total() }} records
</p>

@endsection