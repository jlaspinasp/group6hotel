<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Book a Room</h2></x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-flash />

            @if($errors->any())
                <div class="rounded-md bg-red-100 px-4 py-3 text-red-800">
                    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
            @endif

            <form method="GET" action="{{ route('portal.rooms') }}" class="grid grid-cols-1 gap-3 rounded-lg bg-white p-6 shadow sm:grid-cols-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Check-in</label>
                    <input type="date" name="check_in_date" value="{{ request('check_in_date') }}" min="{{ today()->format('Y-m-d') }}"
                           class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Check-out</label>
                    <input type="date" name="check_out_date" value="{{ request('check_out_date') }}"
                           class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Guests</label>
                    <input type="number" name="guests" value="{{ request('guests', 1) }}" min="1"
                           class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div class="flex items-end">
                    <button class="w-full rounded-md bg-indigo-600 px-4 py-2 text-white">Search rooms</button>
                </div>
            </form>

            @if($searched)
                <p class="text-sm text-pink-200">{{ $rooms->count() }} room(s) available for {{ $nights }} night(s).</p>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @forelse($rooms as $room)
                        <div class="overflow-hidden rounded-lg bg-white shadow">
                            @if($room->image)
                                <img src="{{ Storage::disk('s3')->url($room->image) }}" class="h-40 w-full object-cover" alt="Room {{ $room->room_number }}">
                            @endif
                            <div class="p-5">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-semibold text-gray-800">{{ $room->roomType->name }} – Room {{ $room->room_number }}</h3>
                                    <span class="text-sm text-gray-500">Floor {{ $room->floor }}</span>
                                </div>
                                <p class="mt-1 text-sm text-gray-600">{{ $room->roomType->description }}</p>
                                <p class="mt-1 text-sm text-gray-500">Up to {{ $room->roomType->capacity }} guests</p>
                                <div class="mt-3 flex items-center justify-between">
                                    <div>
                                        <div class="text-lg font-semibold">₱{{ number_format($room->roomType->base_price, 2) }}<span class="text-sm font-normal text-gray-500"> / night</span></div>
                                        <div class="text-sm text-gray-600">Total: ₱{{ number_format($room->roomType->base_price * $nights, 2) }}</div>
                                    </div>
                                    <form method="POST" action="{{ route('portal.book') }}"
                                          onsubmit="return confirm('Book Room {{ $room->room_number }} for {{ $nights }} night(s)?')">
                                        @csrf
                                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                                        <input type="hidden" name="check_in_date" value="{{ request('check_in_date') }}">
                                        <input type="hidden" name="check_out_date" value="{{ request('check_out_date') }}">
                                        <input type="hidden" name="guests" value="{{ request('guests', 1) }}">
                                        <button class="rounded-md bg-green-600 px-4 py-2 text-white">Book now</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="rounded-lg bg-white p-6 text-gray-500 shadow sm:col-span-2">No rooms are available for those dates. Try different dates.</p>
                    @endforelse
                </div>
            @endif
        </div>
    </div>
</x-app-layout>