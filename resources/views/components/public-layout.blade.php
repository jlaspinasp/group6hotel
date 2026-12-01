@props(['title' => null, 'subtitle' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title . ' – ' : '' }}{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@400;500;600;700&family=Yellowtail&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 font-sans antialiased">
    @auth
        <div class="print:hidden">
            @include('layouts.navigation')
        </div>
    @else
        <header class="border-b border-gray-200 bg-white print:hidden">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-2 px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="font-display text-3xl text-gray-900">{{ config('app.name') }}</a>
                <nav class="flex items-center gap-4 text-sm">
                    {{-- Swap with the page you are on --}}
                    @if(request()->routeIs('booking.lookup*'))
                        <a href="{{ route('booking.search') }}" class="font-medium text-gray-600 hover:text-black">Book a room</a>
                    @else
                        <a href="{{ route('booking.lookup') }}" class="font-medium text-gray-600 hover:text-black">Find my booking</a>
                    @endif
                    <a href="{{ route('login') }}" class="rounded-md bg-black px-4 py-2 font-medium text-white hover:bg-gray-800">Log in</a>
                </nav>
            </div>
        </header>
    @endauth

    <main class="py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            @if($title)
                <div class="mb-6 print:hidden">
                    <h1 class="font-display text-4xl text-gray-900 sm:text-5xl">{{ $title }}</h1>
                    @if($subtitle)
                        <p class="mt-1 text-gray-600">{{ $subtitle }}</p>
                    @endif
                </div>
            @endif

            <x-flash />
            {{ $slot }}
        </div>
    </main>
</body>
</html>