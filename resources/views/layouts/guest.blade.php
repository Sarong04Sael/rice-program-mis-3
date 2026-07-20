<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} — @yield('title', 'Login')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-green-50 min-h-screen flex items-center justify-center">

    <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-md">

        {{-- Logo & Title --}}
        <div class="text-center mb-8">
            <div class="text-5xl mb-3">🌾</div>
            <h1 class="text-2xl font-bold text-green-800">Rice Program MIS</h1>
            <p class="text-xs text-gray-400 mt-1">
                Department of Agriculture — Carmen, Bohol
            </p>
        </div>

        {{-- Slot for page content --}}
        {{ $slot }}

        <p class="text-center text-xs text-gray-300 mt-8">
            &copy; {{ date('Y') }} DA Carmen, Bohol
        </p>
    </div>

</body>
</html>