@extends('layouts.app')

@section('title', 'Notifications')
@section('header', '🔔 Notifications')

@section('content')

{{-- ── TOOLBAR ─────────────────────────────────────── --}}
<div class="flex justify-between items-center mb-5">
    <p class="text-sm text-gray-500">
        Your recent system notifications.
    </p>
    <div class="flex gap-2">

        {{-- Mark all read --}}
        <form method="POST"
              action="{{ route('notifications.mark-all-read') }}">
            @csrf
            <button type="submit"
                class="text-sm bg-gray-100 hover:bg-gray-200
                       text-gray-700 px-4 py-2 rounded-lg transition">
                ✓ Mark All Read
            </button>
        </form>

        {{-- Send notification (admin only) --}}
        @if(auth()->user()->isAdmin())
        <a href="{{ route('notifications.create') }}"
            class="text-sm bg-green-700 hover:bg-green-800
                   text-white px-4 py-2 rounded-lg transition">
            + Send Notification
        </a>
        @endif

    </div>
</div>

{{-- ── NOTIFICATIONS LIST ──────────────────────────── --}}
<div class="space-y-3">
    @forelse($notifications as $notif)

    <div class="bg-white rounded-2xl shadow border-l-4
                {{ $notif->colorClass() }}
                {{ !$notif->is_read ? 'ring-1 ring-green-200' : '' }}
                p-5 flex items-start justify-between gap-4">

        {{-- Left: Icon + Content --}}
        <div class="flex items-start gap-4">

            {{-- Icon --}}
            <div class="text-2xl mt-0.5">
                {{ $notif->icon() }}
            </div>

            {{-- Content --}}
            <div>
                <div class="flex items-center gap-2">
                    <p class="font-semibold text-gray-800 text-sm">
                        {{ $notif->title }}
                    </p>
                    @if(!$notif->is_read)
                    <span class="w-2 h-2 bg-green-500 rounded-full
                                 inline-block"></span>
                    @endif
                </div>
                <p class="text-gray-600 text-sm mt-1">
                    {{ $notif->message }}
                </p>
                <p class="text-gray-400 text-xs mt-1">
                    {{ $notif->created_at->diffForHumans() }}
                    @if($notif->is_read && $notif->read_at)
                        · Read {{ $notif->read_at->diffForHumans() }}
                    @endif
                </p>
            </div>

        </div>

        {{-- Right: Actions --}}
        <div class="flex items-center gap-2 shrink-0">

            {{-- View link --}}
            @if($notif->link)
            <a href="{{ route('notifications.read', $notif) }}"
                class="text-xs bg-green-100 text-green-700 px-3 py-1
                       rounded-lg hover:bg-green-200 transition">
                View
            </a>
            @endif

            {{-- Delete --}}
            <form method="POST"
                  action="{{ route('notifications.destroy', $notif) }}"
                  onsubmit="return confirm('Remove this notification?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="text-xs bg-red-100 text-red-700 px-3 py-1
                           rounded-lg hover:bg-red-200 transition">
                    ✕
                </button>
            </form>

        </div>
    </div>

    @empty
    <div class="bg-white rounded-2xl shadow p-12 text-center">
        <p class="text-4xl mb-3">🔔</p>
        <p class="text-gray-500 text-sm">
            No notifications yet.
        </p>
    </div>
    @endforelse
</div>

{{-- Pagination --}}
@if($notifications->hasPages())
<div class="mt-5">
    {{ $notifications->links() }}
</div>
@endif

@endsection