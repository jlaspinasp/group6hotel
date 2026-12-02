<x-public-layout title="Book a Room" subtitle="Choose your dates and we will show the rooms that are free.">
    @if($errors->any())
        <div class="mb-4 rounded-md bg-red-100 px-4 py-3 text-red-800">
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('booking.search') }}" class="rounded-lg bg-white p-6 shadow">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
            <div>
                <label for="check_in_date" class="block text-sm font-medium text-gray-700">Check-in</label>
                <input id="check_in_date" type="date" name="check_in_date"
                       value="{{ request('check_in_date', today()->format('Y-m-d')) }}" min="{{ today()->format('Y-m-d') }}"
                       class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-black focus:ring-black">
            </div>
            <div>
                <label for="check_out_date" class="block text-sm font-medium text-gray-700">Check-out</label>
                <input id="check_out_date" type="date" name="check_out_date"
                       value="{{ request('check_out_date', today()->addDay()->format('Y-m-d')) }}" min="{{ today()->addDay()->format('Y-m-d') }}"
                       class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-black focus:ring-black">
            </div>
            <div>
                <label for="guests" class="block text-sm font-medium text-gray-700">Guests</label>
                <input id="guests" type="number" name="guests" value="{{ request('guests', 1) }}" min="1" max="20"
                       class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-black focus:ring-black">
            </div>
            <div class="flex items-end">
                <button class="w-full rounded-md bg-black px-4 py-2.5 font-medium text-white hover:bg-gray-800">Search rooms</button>
            </div>
        </div>
    </form>

    @unless($searched)
        <p class="mt-6 text-center text-sm text-gray-500">Rooms and prices appear here after you search.</p>
    @endunless

    @if($searched)
        <p class="mt-6 text-sm text-gray-600">{{ $rooms->count() }} room(s) available for {{ $nights }} night(s).</p>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            @forelse($rooms as $room)
                <div class="overflow-hidden rounded-lg bg-white shadow">
                    @if($room->image)
                        <img src="{{ Storage::disk('s3')->url($room->image) }}" class="h-40 w-full object-cover" alt="Room {{ $room->room_number }}">
                    @endif
                    <div class="p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-display text-2xl text-gray-900">{{ $room->roomType->name }} – Room {{ $room->room_number }}</h3>
                            <span class="text-sm text-gray-500">Floor {{ $room->floor }}</span>
                        </div>
                        <p class="mt-1 text-sm text-gray-600">{{ $room->roomType->description }}</p>
                        <p class="mt-1 text-sm text-gray-500">Up to {{ $room->roomType->capacity }} guests</p>
                        <div class="mt-3 flex items-center justify-between">
                            <div>
                                <div class="font-display text-3xl text-black">₱{{ number_format($room->roomType->base_price, 2) }}<span class="font-sans text-sm text-gray-500"> / night</span></div>
                                <div class="text-sm text-gray-600">Total: ₱{{ number_format($room->roomType->base_price * $nights, 2) }}</div>
                            </div>
                            <a href="{{ route('booking.details', ['room_id' => $room->id, 'check_in_date' => request('check_in_date'), 'check_out_date' => request('check_out_date'), 'guests' => request('guests', 1)]) }}"
                               class="rounded-md bg-black px-4 py-2 text-white hover:bg-gray-800">Book this room</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="rounded-lg bg-white p-6 text-gray-500 shadow sm:col-span-2">No rooms are available for those dates. Try different dates.</p>
            @endforelse
        </div>
    @endif

    <script>
        // Keep check-out at least one day after check-in
        (function () {
            const checkIn = document.getElementById('check_in_date');
            const checkOut = document.getElementById('check_out_date');
            if (!checkIn || !checkOut) return;

            const addDay = (value) => {
                const d = new Date(value + 'T00:00:00');
                d.setDate(d.getDate() + 1);
                return d.toISOString().slice(0, 10);
            };

            checkIn.addEventListener('change', () => {
                if (!checkIn.value) return;
                const minOut = addDay(checkIn.value);
                checkOut.min = minOut;
                if (!checkOut.value || checkOut.value < minOut) checkOut.value = minOut;
            });
        })();
    </script>
</x-public-layout>