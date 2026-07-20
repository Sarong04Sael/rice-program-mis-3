@extends('layouts.app')

@section('title', 'Farmer Report Preview')
@section('header', '👁 Farmer Report Preview')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- Summary --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
        <div class="bg-white rounded-xl shadow p-4 text-center">
            <p class="text-2xl font-bold text-green-800">
                {{ $summary['total'] }}
            </p>
            <p class="text-xs text-gray-500">Total Farmers</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4 text-center">
            <p class="text-2xl font-bold text-blue-700">
                {{ $summary['male'] }} / {{ $summary['female'] }}
            </p>
            <p class="text-xs text-gray-500">Male / Female</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4 text-center">
            <p class="text-2xl font-bold text-yellow-600">
                {{ $summary['duplicates'] }}
            </p>
            <p class="text-xs text-gray-500">Duplicates</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4 text-center">
            <p class="text-2xl font-bold text-green-700">
                {{ number_format($summary['total_farm_area'], 2) }} ha
            </p>
            <p class="text-xs text-gray-500">Total Farm Area</p>
        </div>
    </div>

    {{-- Export button --}}
    <div class="mb-4 text-right">
        <a href="{{ route('reports.farmers.pdf', $filters) }}"
            class="bg-green-700 hover:bg-green-800 text-white text-sm
                   font-medium px-5 py-2 rounded-lg transition">
            📄 Export this as PDF
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-green-800 text-white">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">RSBSA</th>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Sex</th>
                    <th class="px-4 py-3 text-left">Barangay</th>
                    <th class="px-4 py-3 text-left">Farm Area</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($farmers as $farmer)
                <tr>
                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2 font-mono text-xs">
                        {{ $farmer->rsbsa_number ?? '—' }}
                    </td>
                    <td class="px-4 py-2 font-medium">
                        {{ $farmer->full_name }}
                    </td>
                    <td class="px-4 py-2">{{ $farmer->sex }}</td>
                    <td class="px-4 py-2">
                        {{ $farmer->barangay->name ?? '—' }}
                    </td>
                    <td class="px-4 py-2">
                        {{ $farmer->farm_area
                            ? number_format($farmer->farm_area, 2)
                            : '—' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6"
                        class="px-4 py-8 text-center text-gray-400">
                        No records match the selected filters.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection