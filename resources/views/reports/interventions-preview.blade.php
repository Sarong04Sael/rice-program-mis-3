@extends('layouts.app')

@section('title', 'Intervention Report Preview')
@section('header', '👁 Intervention Report Preview')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- Summary --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
        <div class="bg-white rounded-xl shadow p-4 text-center">
            <p class="text-2xl font-bold text-green-800">
                {{ $summary['total'] }}
            </p>
            <p class="text-xs text-gray-500">Total Interventions</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4 text-center">
            <p class="text-2xl font-bold text-blue-700">
                {{ $summary['unique_farmers'] }}
            </p>
            <p class="text-xs text-gray-500">Unique Farmers</p>
        </div>
        <div class="bg-white rounded-xl shadow p-4 text-center col-span-2">
            <p class="text-xs text-gray-500 mb-1">By Type</p>
            <p class="text-sm font-medium text-gray-700">
                @foreach($summary['by_type'] as $type => $count)
                    {{ $type }}: {{ $count }}
                    @if(!$loop->last) · @endif
                @endforeach
            </p>
        </div>
    </div>

    {{-- Export button --}}
    <div class="mb-4 text-right">
        <a href="{{ route('reports.interventions.pdf', $filters) }}"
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
                    <th class="px-4 py-3 text-left">Farmer</th>
                    <th class="px-4 py-3 text-left">Barangay</th>
                    <th class="px-4 py-3 text-left">Type</th>
                    <th class="px-4 py-3 text-left">Agency</th>
                    <th class="px-4 py-3 text-left">Funding</th>
                    <th class="px-4 py-3 text-left">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($interventions as $i)
                <tr>
                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2 font-medium">
                        {{ $i->farmer->full_name ?? '—' }}
                    </td>
                    <td class="px-4 py-2">
                        {{ $i->farmer->barangay->name ?? '—' }}
                    </td>
                    <td class="px-4 py-2">{{ $i->type }}</td>
                    <td class="px-4 py-2">
                        {{ $i->agency->abbreviation ?? '—' }}
                    </td>
                    <td class="px-4 py-2">{{ $i->funding_source }}</td>
                    <td class="px-4 py-2 text-xs">
                        {{ $i->distribution_date->format('M d, Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7"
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