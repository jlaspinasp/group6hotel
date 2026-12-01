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
        <div class="flex min-h-screen">

            {{-- Brand panel (hidden on small screens) --}}
            @php $loginImage = \App\Models\Setting::imageUrl('login_image', 'images/login.jpg'); @endphp
            <div class="sunset relative isolate hidden w-1/2 flex-col justify-between overflow-hidden p-12 lg:flex">
                @if($loginImage)
                    <img src="{{ $loginImage }}" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover">
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/80 via-black/40 to-black/30"></div>
                @endif

                <a href="{{ route('home') }}" class="font-display text-3xl text-white">{{ config('app.name') }}</a>

                <div>
                    <p class="font-script sky-script text-3xl">Welcome to {{ config('app.name') }}</p>
                    <h1 class="font-display mt-2 text-5xl uppercase leading-none text-white">
                        {{ \App\Models\Setting::get('hero_title', \App\Models\Setting::DEFAULT_TITLE) }}
                    </h1>
                    <p class="mt-4 max-w-md text-gray-100">
                        {{ \App\Models\Setting::get('hero_subtitle', \App\Models\Setting::DEFAULT_SUBTITLE) }}
                    </p>
                </div>

                <p class="text-sm text-gray-300">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
            </div>

            {{-- Form panel --}}
            <div class="flex w-full flex-col items-center justify-center bg-gray-50 px-6 py-10 lg:w-1/2">
                <a href="{{ route('home') }}" class="font-display mb-6 text-4xl text-black lg:hidden">
                    {{ config('app.name') }}
                </a>

                <div class="w-full max-w-md rounded-xl bg-white px-8 py-8 shadow-md">
                    {{ $slot }}
                </div>

                <a href="{{ route('home') }}" class="mt-6 text-sm text-gray-500 hover:text-gray-700">&larr; Back to home</a>
            </div>
        </div>
    </body>
</html>