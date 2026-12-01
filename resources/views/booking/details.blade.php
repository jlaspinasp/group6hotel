<x-public-layout title="Your Details">
    @if($errors->any())
        <div class="mb-4 rounded-md bg-red-100 px-4 py-3 text-red-800">
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Summary --}}
        <div class="rounded-lg bg-white p-6 shadow lg:order-2">
            <h3 class="font-display text-2xl text-gray-900">Your stay</h3>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Room</dt><dd class="font-medium">{{ $room->room_number }} ({{ $room->roomType->name }})</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Check-in</dt><dd class="font-medium">{{ $checkIn->format('M d, Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Check-out</dt><dd class="font-medium">{{ $checkOut->format('M d, Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Nights</dt><dd class="font-medium">{{ $nights }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Guests</dt><dd class="font-medium">{{ $sel['guests'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Rate</dt><dd class="font-medium">₱{{ number_format($room->roomType->base_price, 2) }} / night</dd></div>
            </dl>
            <div class="mt-4 flex items-end justify-between border-t pt-4">
                <span class="text-gray-600">Total</span>
                <span class="font-display text-3xl text-black">₱{{ number_format($total, 2) }}</span>
            </div>
            <p class="mt-2 text-xs text-gray-500">You pay at the hotel. Nothing is charged online.</p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('booking.store') }}" class="rounded-lg bg-white p-6 shadow lg:col-span-2 lg:order-1">
            @csrf
            <input type="hidden" name="room_id" value="{{ $sel['room_id'] }}">
            <input type="hidden" name="check_in_date" value="{{ $sel['check_in_date'] }}">
            <input type="hidden" name="check_out_date" value="{{ $sel['check_out_date'] }}">
            <input type="hidden" name="guests" value="{{ $sel['guests'] }}">

            @if($account)
                <h3 class="font-display text-2xl text-gray-900">Booking as</h3>
                <p class="mt-2 text-gray-700">{{ $account->full_name }}</p>
                <p class="text-sm text-gray-500">{{ $account->email }}</p>
            @else
                <h3 class="font-display text-2xl text-gray-900">Your details</h3>
                <p class="mt-1 text-sm text-gray-500">
                    No account needed. Already registered? <a href="{{ route('login') }}" class="text-[#e6197f] underline">Log in</a> for faster booking.
                </p>

                <div class="mt-4 space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">First name</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name"
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            @error('first_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Last name</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name"
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            @error('last_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="text" name="email" value="{{ old('email') }}" autocomplete="email"
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <p class="text-xs text-gray-500">You will need your email and reference number to view or cancel this booking later.</p>
                </div>
            @endif

            <div class="mt-6 flex gap-3">
                <button class="rounded-md bg-black px-5 py-2 font-medium text-white hover:bg-gray-800">Confirm booking</button>
                <a href="{{ route('booking.search', ['check_in_date' => $sel['check_in_date'], 'check_out_date' => $sel['check_out_date'], 'guests' => $sel['guests']]) }}"
                   class="px-4 py-2 text-gray-600">Back</a>
            </div>
        </form>
    </div>
</x-public-layout>