<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} — @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex">
@if(session('warning'))
<div id="flash-message"
    class="mx-6 mt-4 bg-yellow-100 border border-yellow-300
           text-yellow-800 text-sm px-4 py-3 rounded-lg">
    {{ session('warning') }}
</div>
@endif
    {{-- =============================== --}}
    {{-- SIDEBAR                         --}}
    {{-- =============================== --}}
    <aside id="sidebar"
        class="sidebar fixed z-40 top-0 left-0 h-full w-64 bg-green-900 text-white
               flex flex-col -translate-x-full md:translate-x-0">

        {{-- Brand --}}
        <div class="px-6 py-5 border-b border-green-800 flex flex-col items-center">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('images/log.png') }}" alt="DA Carmen Logo" class="h-16 w-16 object-contain mb-2">
            </a>
            <p class="text-[10px] text-green-300 uppercase tracking-widest text-center mt-2">
                Rice Program MIS
            </p>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg
                      hover:bg-green-800 transition
                      {{ request()->routeIs('dashboard') ? 'nav-active' : 'text-green-100' }}">
                📊 Dashboard
            </a>

            {{-- Farmer Records --}}
            <a href="{{ route('farmers.index') }}"
               class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg
                      hover:bg-green-800 transition
                      {{ request()->routeIs('farmers.*') ? 'nav-active' : 'text-green-100' }}">
                🗂️ Farmer Records
            </a>

            {{-- Interventions --}}
            <a href="{{ route('interventions.index') }}"
               class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg
                      hover:bg-green-800 transition
                      {{ request()->routeIs('interventions.*') ? 'nav-active' : 'text-green-100' }}">
                📍 Interventions
            </a>

            {{-- Master Lists --}}
            <a href="{{ route('master-lists.index') }}"
               class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg
                      hover:bg-green-800 transition
                      {{ request()->routeIs('master-lists.*') ? 'nav-active' : 'text-green-100' }}">
                📑 Master Lists
            </a>

            {{-- AI Duplicate Detection --}}
            <a href="{{ route('ai-duplicates.index') }}"
               class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg
                      hover:bg-green-800 transition
                      {{ request()->routeIs('ai-duplicates.*') ? 'nav-active' : 'text-green-100' }}">
                ⚖️ AI Duplicates
            </a>

            {{-- AI Assistant --}}
            <a href="{{ route('ai-assistant.index') }}"
               class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg
                      hover:bg-green-800 transition
                      {{ request()->routeIs('ai-assistant.*')
                          ? 'nav-active' : 'text-green-100' }}">
                ✨ AI Assistant
            </a>

            {{-- Notifications --}}
            <a href="{{ route('notifications.index') }}"
               class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg
                      hover:bg-green-800 transition
                      {{ request()->routeIs('notifications.*') ? 'nav-active' : 'text-green-100' }}">
                🔔 Notifications
                @php
                    $sidebarUnread = \App\Models\FarmerNotification
                        ::where('user_id', auth()->id())
                        ->where('is_read', false)
                        ->count();
                @endphp
                @if($sidebarUnread > 0)
                <span class="ml-auto bg-red-500 text-white text-xs font-bold
                             rounded-full px-1.5 py-0.5 leading-none">
                    {{ $sidebarUnread }}
                </span>
                @endif
            </a>

            {{-- Reports --}}
            <a href="{{ route('reports.index') }}"
               class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg
                      hover:bg-green-800 transition
                      {{ request()->routeIs('reports.*') ? 'nav-active' : 'text-green-100' }}">
                📈 Reports
            </a>

            {{-- Divider --}}
            <div class="border-t border-green-800 my-3"></div>

            {{-- Accounts (Admin only) --}}
            @if(auth()->user()->isAdmin())
            <a href="{{ route('accounts.index') }}"
               class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg
                      hover:bg-green-800 transition
                      {{ request()->routeIs('accounts.*') ? 'nav-active' : 'text-green-100' }}">
                👥 User Accounts
            </a>
            @endif

            {{-- System Logs (Admin only) --}}
            @if(auth()->user()->isAdmin())
            <a href="{{ route('system-logs.index') }}"
               class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg
                      hover:bg-green-800 transition
                      {{ request()->routeIs('system-logs.*') ? 'nav-active' : 'text-green-100' }}">
                ⚙️ System Logs
            </a>
            @endif

        </nav>

        {{-- User Info & Logout --}}
        <div class="px-4 py-4 border-t border-green-800">
            <p class="text-xs text-green-300 truncate">{{ auth()->user()->name }}</p>
            <span class="text-xs px-2 py-0.5 rounded-full font-medium
                {{ auth()->user()->isAdmin() ? 'badge-admin' : 'badge-staff' }}">
                {{ strtoupper(auth()->user()->role) }}
            </span>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit"
                    class="w-full text-xs text-center bg-red-600 hover:bg-red-700
                           text-white py-1.5 rounded-lg transition">
                    Log Out
                </button>
            </form>
        </div>

    </aside>

    {{-- Sidebar Overlay (mobile) --}}
    <div id="sidebar-overlay"
        class="hidden fixed inset-0 z-30 bg-black bg-opacity-50 md:hidden">
    </div>

    {{-- =============================== --}}
    {{-- MAIN CONTENT                    --}}
    {{-- =============================== --}}
    <div class="flex-1 flex flex-col md:ml-64 min-h-screen">

        {{-- Top Navbar --}}
        <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between sticky top-0 z-20">

            {{-- Mobile Sidebar Toggle --}}
            <button id="sidebar-toggle" class="md:hidden text-green-800 text-xl">
                ☰
            </button>

            {{-- Page Title --}}
            <h2 class="text-base font-semibold text-green-900">
                @yield('header', 'Dashboard')
            </h2>

            {{-- Right: Bell + User name --}}
            <div class="flex items-center gap-4">

                {{-- 🔔 Bell Icon --}}
                <a href="{{ route('notifications.index') }}"
                   class="relative text-gray-500 hover:text-green-700 transition">
                    <span class="text-xl">🔔</span>

                    {{-- Unread badge --}}
                    @php
                        $unreadCount = \App\Models\FarmerNotification
                            ::where('user_id', auth()->id())
                            ->where('is_read', false)
                            ->count();
                    @endphp

                    @if($unreadCount > 0)
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white
                                 text-xs font-bold rounded-full w-4 h-4
                                 flex items-center justify-center leading-none">
                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                    </span>
                    @endif
                </a>

                {{-- User name --}}
                <div class="text-sm text-gray-500 hidden md:block">
                    Hello, <span class="font-medium text-green-800">{{ auth()->user()->name }}</span>
                </div>

            </div>

        </header>

        {{-- Flash Messages --}}
        @if(session('success'))
        <div id="flash-message"
            class="mx-6 mt-4 bg-green-100 border border-green-300 text-green-800
                   text-sm px-4 py-3 rounded-lg">
            ✅ {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div id="flash-message"
            class="mx-6 mt-4 bg-red-100 border border-red-300 text-red-800
                   text-sm px-4 py-3 rounded-lg">
            ❌ {{ session('error') }}
        </div>
        @endif

        {{-- Page Content --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="text-center text-xs text-gray-400 py-4 border-t">
            &copy; {{ date('Y') }} Department of Agriculture — Carmen, Bohol
        </footer>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@stack('scripts')
</body>
</html>
