<x-guest-layout>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Email Address
            </label>
            <input type="email" name="email" value="{{ old('email') }}"
                required autofocus
                class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm
                       focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="you@da.gov.ph" />
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Password
            </label>
            <input type="password" name="password" required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm
                       focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="••••••••" />
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center mb-6">
            <input id="remember_me" type="checkbox" name="remember"
                class="h-4 w-4 text-green-600 border-gray-300 rounded">
            <label for="remember_me" class="ml-2 text-sm text-gray-600">
                Remember me
            </label>
        </div>

        {{-- Submit --}}
        <button type="submit"
            class="w-full bg-green-700 hover:bg-green-800 text-white
                   font-semibold py-2 px-4 rounded-lg transition duration-200">
            Log In
        </button>

    </form>

</x-guest-layout>