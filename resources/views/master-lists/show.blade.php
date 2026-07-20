@extends('layouts.app')

@section('title', 'Master List Details')
@section('header', '📋 Master List Details')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    {{-- ── DETAILS CARD ───────────────────────────── --}}
    <div class="bg-white rounded-2xl shadow p-6">

        <div class="flex items-start justify-between mb-5">
            <div>
                <h2 class="text-lg font-bold text-green-800 font-mono">
                    {{ $masterList->file_name }}
                </h2>
                <p class="text-xs text-gray-400 mt-0.5">
                    Uploaded {{ $masterList->created_at
                        ->format('M d, Y h:i A') }}
                </p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-medium
                @if($masterList->status === 'Synced')   badge-synced
                @elseif($masterList->status === 'Pending') badge-pending
                @else badge-failed @endif">
                {{ $masterList->status }}
            </span>
        </div>

        {{-- Stats grid --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">

            <div class="bg-gray-50 rounded-xl p-4 text-center">
                <p class="text-2xl font-bold text-green-800">
                    {{ number_format($masterList->total_records) }}
                </p>
                <p class="text-xs text-gray-500 mt-1">Total Records</p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 text-center">
                <p class="text-2xl font-bold text-green-600">
                    {{ number_format(
                        $masterList->total_records -
                        $masterList->duplicates_found
                    ) }}
                </p>
                <p class="text-xs text-gray-500 mt-1">Clean Records</p>
            </div>

            <div class="bg-yellow-50 rounded-xl p-4 text-center">
                <p class="text-2xl font-bold text-yellow-600">
                    {{ number_format($masterList->duplicates_found) }}
                </p>
                <p class="text-xs text-gray-500 mt-1">Duplicates</p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 text-center">
                <p class="text-sm font-bold text-gray-700">
                    {{ $masterList->agency->abbreviation ?? '—' }}
                </p>
                <p class="text-xs text-gray-500 mt-1">Agency</p>
            </div>

        </div>

        {{-- More details --}}
        <div class="text-sm space-y-2 border-t pt-4">

            <div class="flex justify-between">
                <span class="text-gray-500">Uploaded By</span>
                <span class="font-medium text-gray-700">
                    {{ $masterList->uploader->name ?? '—' }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Agency</span>
                <span class="font-medium text-gray-700">
                    {{ $masterList->agency->name ?? '—' }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Synced At</span>
                <span class="font-medium text-gray-700">
                    {{ $masterList->synced_at
                        ? $masterList->synced_at->format('M d, Y h:i A')
                        : '—' }}
                </span>
            </div>

            @if($masterList->duplicates_found > 0)
            <div class="mt-4 bg-yellow-50 border border-yellow-200
                        rounded-xl p-4">
                <p class="text-xs text-yellow-800 font-medium">
                    ⚠ {{ number_format($masterList->duplicates_found) }}
                    duplicate records were flagged.
                </p>
                <a href="{{ route('farmers.index',
                             ['duplicate' => 1]) }}"
                    class="text-xs text-yellow-700 underline mt-1
                           inline-block">
                    View flagged duplicates →
                </a>
            </div>
            @endif

        </div>

        {{-- Actions --}}
        <div class="flex gap-3 mt-6 pt-5 border-t">
            <a href="{{ route('master-lists.index') }}"
                class="text-sm bg-gray-100 hover:bg-gray-200
                       text-gray-700 px-5 py-2 rounded-lg transition">
                ← Back to List
            </a>

            <form method="POST"
                  action="{{ route('master-lists.destroy',
                               $masterList) }}"
                  onsubmit="return confirm(
                    'Remove this master list record?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="text-sm bg-red-100 text-red-700 px-5 py-2
                           rounded-lg hover:bg-red-200 transition">
                    Remove Record
                </button>
            </form>
        </div>

    </div>

</div>
@endsection