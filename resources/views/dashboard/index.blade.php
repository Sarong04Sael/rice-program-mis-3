@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', '📊 Dashboard')

@section('content')
{{-- AI Pending Duplicates --}}
<div class="bg-white rounded-2xl shadow p-5 border-l-4 border-purple-500">
    <p class="text-xs text-gray-500 uppercase tracking-wide">
        AI Duplicates
    </p>
    <h3 class="text-3xl font-bold text-purple-700 mt-1">
        {{ number_format($aiPendingDuplicates) }}
    </h3>
    <p class="text-xs text-gray-400 mt-1">Pending AI review</p>
</div>
{{-- ── STAT CARDS ───────────────────────────────────── --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

    {{-- Total Farmers --}}
    <div class="bg-white rounded-2xl shadow p-5 border-l-4 border-green-600">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Total Farmers</p>
        <h3 class="text-3xl font-bold text-green-800 mt-1">
            {{ number_format($totalFarmers) }}
        </h3>
        <p class="text-xs text-gray-400 mt-1">Registered records</p>
    </div>

    {{-- Total Interventions --}}
    <div class="bg-white rounded-2xl shadow p-5 border-l-4 border-blue-500">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Interventions</p>
        <h3 class="text-3xl font-bold text-blue-700 mt-1">
            {{ number_format($totalInterventions) }}
        </h3>
        <p class="text-xs text-gray-400 mt-1">Distributed total</p>
    </div>

    {{-- Pending Duplicates --}}
    <div class="bg-white rounded-2xl shadow p-5 border-l-4 border-yellow-500">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Duplicates</p>
        <h3 class="text-3xl font-bold text-yellow-600 mt-1">
            {{ number_format($pendingDuplicates) }}
        </h3>
        <p class="text-xs text-gray-400 mt-1">Flagged for review</p>
    </div>

    {{-- Pending Master Lists --}}
    <div class="bg-white rounded-2xl shadow p-5 border-l-4 border-red-500">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Master Lists</p>
        <h3 class="text-3xl font-bold text-red-600 mt-1">
            {{ number_format($pendingMasterLists) }}
        </h3>
        <p class="text-xs text-gray-400 mt-1">Pending sync</p>
    </div>

</div>

{{-- ── CHARTS ROW ───────────────────────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    {{-- Bar Chart: Interventions by Type --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h4 class="text-sm font-semibold text-gray-700 mb-4">
            🌱 Interventions by Type
        </h4>
        <canvas id="interventionTypeChart" height="200"></canvas>
    </div>

    {{-- Pie Chart: Interventions by Funding Source --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h4 class="text-sm font-semibold text-gray-700 mb-4">
            💰 Interventions by Funding Source
        </h4>
        <canvas id="fundingSourceChart" height="200"></canvas>
    </div>

</div>

{{-- ── FARMERS BY BARANGAY + RECENT LOGS ──────────── --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Horizontal Bar: Farmers by Barangay --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h4 class="text-sm font-semibold text-gray-700 mb-4">
            🏘️ Farmers per Barangay
        </h4>
        @if($farmersByBarangay->isEmpty())
            <p class="text-xs text-gray-400 text-center py-8">
                No farmer data yet.
            </p>
        @else
            <canvas id="barangayChart" height="200"></canvas>
        @endif
    </div>

    {{-- Recent Activity Log --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h4 class="text-sm font-semibold text-gray-700 mb-4">
            🗂️ Recent Activity
        </h4>
        @if($recentLogs->isEmpty())
            <p class="text-xs text-gray-400 text-center py-8">
                No activity recorded yet.
            </p>
        @else
            <ul class="space-y-3">
                @foreach($recentLogs as $log)
                <li class="flex items-start gap-3 text-xs">
                    <span class="mt-0.5 text-green-600 text-base">📌</span>
                    <div>
                        <p class="font-medium text-gray-700">
                            {{ $log->user->name ?? 'Unknown' }}
                        </p>
                        <p class="text-gray-500">{{ $log->action }}</p>
                        <p class="text-gray-400">
                            {{ $log->created_at->diffForHumans() }}
                            · {{ $log->module }}
                        </p>
                    </div>
                </li>
                @endforeach
            </ul>
        @endif
    </div>

</div>

@endsection

{{-- ── CHART.JS SCRIPTS ─────────────────────────────── --}}
@push('scripts')
<script>
    // ── Bar Chart: Interventions by Type ──────────────
    const typeCtx = document
        .getElementById('interventionTypeChart')
        .getContext('2d');

    new Chart(typeCtx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'No. of Interventions',
                data: @json($chartData),
                backgroundColor: [
                    '#16a34a',
                    '#2563eb',
                    '#d97706',
                    '#9333ea',
                ],
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });

    // ── Pie Chart: Funding Source ─────────────────────
    const fundingCtx = document
        .getElementById('fundingSourceChart')
        .getContext('2d');

    new Chart(fundingCtx, {
        type: 'doughnut',
        data: {
            labels: @json($byFunding->keys()),
            datasets: [{
                data: @json($byFunding->values()),
                backgroundColor: ['#16a34a', '#2563eb'],
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { size: 11 } }
                }
            }
        }
    });

    // ── Horizontal Bar: Farmers by Barangay ──────────
    @if($farmersByBarangay->isNotEmpty())
    const barangayCtx = document
        .getElementById('barangayChart')
        .getContext('2d');

    new Chart(barangayCtx, {
        type: 'bar',
        data: {
            labels: @json($farmersByBarangay->pluck('barangay')),
            datasets: [{
                label: 'Farmers',
                data: @json($farmersByBarangay->pluck('count')),
                backgroundColor: '#15803d',
                borderRadius: 4,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
    @endif
</script>
@endpush