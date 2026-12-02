<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@400;500;600;700&family=Yellowtail&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800 antialiased">

    {{-- Top bar --}}
    <header class="absolute inset-x-0 top-0 z-10">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-2 px-4 py-5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="font-display text-2xl text-white sm:text-3xl">{{ config('app.name') }}</a>
            <nav class="flex items-center gap-1 text-xs sm:gap-3 sm:text-sm">
                @auth
                    @if(auth()->user()->hasRole('guest'))
                        <a href="{{ route('portal.reservations') }}" class="rounded-md px-4 py-2 font-medium text-white transition hover:bg-white hover:text-black">My bookings</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="rounded-md px-4 py-2 font-medium text-white transition hover:bg-white hover:text-black">Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('booking.lookup') }}" class="rounded-md px-4 py-2 font-medium text-white transition hover:bg-white hover:text-black">Find my booking</a>
                    <a href="{{ route('login') }}" class="rounded-md px-4 py-2 font-medium text-white transition hover:bg-white hover:text-black">Log in</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Hero --}}
    @php $heroImage = \App\Models\Setting::imageUrl('hero_image', 'images/hero.jpg'); @endphp
    <section class="sunset relative isolate overflow-hidden">
        @if($heroImage)
            <img src="{{ $heroImage }}" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover">
            <div class="absolute inset-0 -z-10 bg-gradient-to-r from-black/70 via-black/45 to-black/10"></div>
        @endif

        <div class="mx-auto max-w-7xl px-4 pb-28 pt-40 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="font-script sky-script text-3xl sm:text-4xl">Welcome to {{ config('app.name') }}</p>
                <h1 class="font-display mt-2 text-5xl uppercase leading-none text-white sm:text-7xl">
                    {{ \App\Models\Setting::get('hero_title', \App\Models\Setting::DEFAULT_TITLE) }}
                </h1>
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-gray-100 sm:text-base">
                    {{ \App\Models\Setting::get('hero_subtitle', \App\Models\Setting::DEFAULT_SUBTITLE) }}
                </p>
                <div class="mt-6">
                    @if(auth()->check() && auth()->user()->hasRole('admin', 'staff'))
                        <a href="{{ route('dashboard') }}"
                        class="group -ms-3 inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-semibold text-white transition hover:bg-white hover:text-black">
                            Go to dashboard
                            <span aria-hidden="true" class="transition group-hover:translate-x-1">&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('booking.search') }}"
                        class="group -ms-3 inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-semibold text-white transition hover:bg-white hover:text-black">
                            Book a room
                            <span aria-hidden="true" class="transition group-hover:translate-x-1">&rarr;</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Highlights --}}
    <section class="border-b bg-gray-50">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-4 py-10 sm:grid-cols-3 sm:px-6 lg:px-8">
            <div>
                <div class="font-display text-2xl text-black">Instant confirmation</div>
                <p class="mt-1 text-sm text-gray-600">Your booking is confirmed as soon as you reserve, with a reference number.</p>
            </div>
            <div>
                <div class="font-display text-2xl text-black">Clear pricing</div>
                <p class="mt-1 text-sm text-gray-600">See the price per night and your full total before you book.</p>
            </div>
            <div>
                <div class="font-display text-2xl text-black">No account needed</div>
                <p class="mt-1 text-sm text-gray-600">Book in a minute with just your name and contact details.</p>
            </div>
        </div>
    </section>

    {{-- Rooms --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mb-8 text-center">
            <p class="font-script text-3xl text-black">Pick your paradise</p>
            <h2 class="font-display text-5xl text-gray-900">Our rooms</h2>
            <p class="mt-2 text-gray-600">Pick the room that fits your trip.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($roomTypes as $type)
                @php $image = $type->rooms->first()?->image; @endphp
                <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
                    @if($image)
                        <img src="{{ Storage::disk('s3')->url($image) }}" alt="{{ $type->name }}" class="h-48 w-full object-cover">
                    @else
                        <div class="sunset flex h-48 items-center justify-center">
                            <span class="font-display text-4xl text-white">{{ $type->name }}</span>
                        </div>
                    @endif
                    <div class="p-5">
                        <h3 class="font-display text-3xl text-gray-900">{{ $type->name }}</h3>
                        <p class="mt-1 min-h-[2.5rem] text-sm text-gray-600">{{ $type->description }}</p>
                        <div class="mt-3 text-sm text-gray-500">Up to {{ $type->capacity }} guests</div>
                        <div class="mt-4 flex items-end justify-between">
                            <div>
                                <span class="font-display text-4xl text-black">₱{{ number_format($type->base_price, 0) }}</span>
                                <span class="text-sm text-gray-500">/ night</span>
                            </div>
                            @if(! auth()->check() || auth()->user()->hasRole('guest'))
                                <a href="{{ route('booking.search', ['guests' => min(2, $type->capacity)]) }}"
                                   class="rounded-md bg-black px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">Book</a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500 sm:col-span-2 lg:col-span-3">Rooms will be listed here soon.</p>
            @endforelse
        </div>
    </section>

    {{-- How it works --}}
    <section class="bg-gray-50">
        <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
            <h2 class="font-display mb-10 text-center text-5xl text-gray-900">How it works</h2>
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-3">
                @foreach([
                    ['1', 'Choose your dates', 'Search available rooms by check-in, check-out and number of guests.'],
                    ['2', 'Enter your details', 'Add your name, email and phone. An account is optional.'],
                    ['3', 'Arrive and check in', 'Show your reference number at the front desk on your arrival day.'],
                ] as [$n, $title, $text])
                    <div class="text-center">
                        <div class="font-display mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-gray-900 to-gray-600 text-2xl text-white shadow-md">{{ $n }}</div>                        <h3 class="font-display mt-4 text-2xl text-gray-900">{{ $title }}</h3>
                        <p class="mt-1 text-sm text-gray-600">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="border-t">
        <div class="mx-auto max-w-7xl px-4 py-6 text-center text-sm text-gray-500 sm:px-6 lg:px-8">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </footer>
</body>
</html>