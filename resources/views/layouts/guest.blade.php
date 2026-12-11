<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@400;500;600;700&family=Yellowtail&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        @php $loginImage = \App\Models\Setting::imageUrl('login_image', 'images/login.jpg'); @endphp
        <div class="auth-bg flex min-h-screen items-center justify-center p-3 sm:p-6">

            {{-- Floating rounded card: image on the left, form on the right --}}
            <div class="flex w-full max-w-6xl overflow-hidden rounded-[2rem] bg-white p-3 border border-gray-200 shadow-[0_20px_60px_-15px_rgba(0,0,0,0.25)] lg:min-h-[640px]">

                {{-- Image panel (hidden on small screens) --}}
                <div class="sunset relative isolate hidden w-1/2 flex-col justify-between overflow-hidden rounded-3xl p-10 lg:flex">
                    @if($loginImage)
                        <img src="{{ $loginImage }}" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover">
                        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/75 via-black/20 to-black/25"></div>
                    @endif

                    <a href="{{ route('home') }}" class="font-display text-3xl text-white">{{ config('app.name') }}</a>

                    <div>
                        <p class="font-script sky-script text-3xl">Welcome to {{ config('app.name') }}</p>
                        <h1 class="font-display mt-2 text-4xl uppercase leading-none text-white xl:text-5xl">
                            {{ \App\Models\Setting::get('hero_title', \App\Models\Setting::DEFAULT_TITLE) }}
                        </h1>
                        <p class="mt-4 max-w-sm text-sm text-gray-100">
                            {{ \App\Models\Setting::get('hero_subtitle', \App\Models\Setting::DEFAULT_SUBTITLE) }}
                        </p>
                        <p class="mt-8 text-xs text-gray-300">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
                    </div>
                </div>

                {{-- Form panel --}}
                <div class="auth-form flex w-full flex-col justify-center px-5 py-10 sm:px-12 lg:w-1/2 lg:px-14">
                    <a href="{{ route('home') }}" class="font-display mb-8 text-4xl text-black lg:hidden">
                        {{ config('app.name') }}
                    </a>

                    <div class="mx-auto w-full max-w-sm">
                        {{ $slot }}
                    </div>

                    <a href="{{ route('home') }}" class="mt-10 text-center text-sm text-gray-500 hover:text-gray-700">&larr; Back to home</a>
                </div>
            </div>
        </div>
    </body>
</html>