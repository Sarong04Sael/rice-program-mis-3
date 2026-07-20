@extends('layouts.app')

@section('title', 'Master Lists')
@section('header', '📋 Master Lists')

@section('content')

{{-- ── TOOLBAR ─────────────────────────────────────── --}}
<div class="flex justify-between items-center mb-5">
    <p class="text-sm text-gray-500">
        Upload and sync farmer CSV files from DA, OPA, LGU, or RCEF.
    </p>
    <a href="{{ route('master-lists.create') }}"
        class="bg-green-700 hover:bg-green-800 text-white text-sm
               font-medium px-5 py-2 rounded-lg transition">
        + Upload CSV
    </a>
</div>

{{-- ── TABLE ──────────────────────────────────────── --}}
<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-5 py-3 text-left">#</th>
                <th class="px-5 py-3 text-left">File Name</th>
                <th class="px-5 py-3 text-left">Agency</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-left">Total</th>
                <th class="px-5 py-3 text-left">Duplicates</th>
                <th class="px-5 py-3 text-left">Uploaded By</th>
                <th class="px-5 py-3 text-left">Date</th>
                <th class="px-5 py-3 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($masterLists as $list)
            <tr class="hover:bg-green-50 transition">

                <td class="px-5 py-3 text-gray-400">
                    {{ $loop->iteration }}
                </td>

                <td class="px-5 py-3 text-gray-700 font-medium text-xs
                           font-mono">
                    {{ $list->file_name }}
                </td>

                <td class="px-5 py-3 text-gray-600">
                    {{ $list->agency->abbreviation ?? '—' }}
                </td>

                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        @if($list->status === 'Synced')   badge-synced
                        @elseif($list->status === 'Pending') badge-pending
                        @else badge-failed @endif">
                        {{ $list->status }}
                    </span>
                </td>

                <td class="px-5 py-3 text-gray-700 font-medium">
                    {{ number_format($list->total_records) }}
                </td>

                <td class="px-5 py-3">
                    @if($list->duplicates_found > 0)
                        <span class="text-yellow-600 font-medium">
                            ⚠ {{ number_format($list->duplicates_found) }}
                        </span>
                    @else
                        <span class="text-green-600">0</span>
                    @endif
                </td>

                <td class="px-5 py-3 text-gray-600 text-xs">
                    {{ $list->uploader->name ?? '—' }}
                </td>

                <td class="px-5 py-3 text-gray-400 text-xs">
                    {{ $list->created_at->format('M d, Y') }}
                </td>

                <td class="px-5 py-3 text-center">
                    <div class="flex items-center justify-center gap-2">

                        {{-- View --}}
                        <a href="{{ route('master-lists.show', $list) }}"
                            class="text-xs bg-green-100 text-green-700
                                   px-3 py-1 rounded-lg
                                   hover:bg-green-200 transition">
                            View
                        </a>

                        {{-- Delete --}}
                        <form method="POST"
                              action="{{ route('master-lists.destroy',
                                          $list) }}"
                              onsubmit="return confirm(
                                'Remove this master list record?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-xs bg-red-100 text-red-700
                                       px-3 py-1 rounded-lg
                                       hover:bg-red-200 transition">
                                Remove
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9"
                    class="px-5 py-12 text-center text-gray-400 text-sm">
                    No master lists uploaded yet.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($masterLists->hasPages())
    <div class="px-5 py-4 border-t">
        {{ $masterLists->links() }}
    </div>
    @endif
</div>

@endsection