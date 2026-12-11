<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-gray-900">{{ __('Login') }}</h2>
        <p class="mt-1 text-sm text-gray-500">{{ __('Enter your credentials to log in') }}</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember me + Forgot password -->
        <div class="mt-4 flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-black shadow-sm focus:ring-black" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-gray-600 underline hover:text-black" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <!-- Submit -->
        <x-primary-button class="mt-6 w-full justify-center py-3">
            {{ __('Log in') }}
        </x-primary-button>
    </form>

    <!-- Register -->
    <div class="mt-6 border-t border-gray-200 pt-5 text-center text-sm text-gray-600">
        New here?
        <a href="{{ route('register') }}" class="font-semibold text-black hover:underline">Create an account</a>
    </div>
</x-guest-layout>