<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Guest</label>
        <select name="guest_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            <option value="">Select guest</option>
            @foreach($guests as $g)
                <option value="{{ $g->id }}" @selected(old('guest_id', $reservation->guest_id ?? '') == $g->id)>
                    {{ $g->full_name }}{{ $g->phone ? ' – ' . $g->phone : '' }}
                </option>
            @endforeach
        </select>
        @error('guest_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        <p class="mt-1 text-xs text-gray-500">New guest? <a href="{{ route('guests.create') }}" class="text-indigo-600">Add them first</a>.</p>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Room</label>
        <select name="room_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            <option value="">Select room</option>
            @foreach($rooms as $room)
                <option value="{{ $room->id }}" @selected(old('room_id', $reservation->room_id ?? '') == $room->id)>
                    {{ $room->room_number }} – {{ $room->roomType->name }}
                    (₱{{ number_format($room->roomType->base_price, 2) }}/night, max {{ $room->roomType->capacity }})
                </option>
            @endforeach
        </select>
        @error('room_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-gray-700">Check-in date</label>
            <input type="date" name="check_in_date"
                   value="{{ old('check_in_date', isset($reservation) ? $reservation->check_in_date->format('Y-m-d') : '') }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('check_in_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Check-out date</label>
            <input type="date" name="check_out_date"
                   value="{{ old('check_out_date', isset($reservation) ? $reservation->check_out_date->format('Y-m-d') : '') }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('check_out_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-gray-700">Adults</label>
            <input type="number" name="adults" value="{{ old('adults', $reservation->adults ?? 1) }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('adults')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Children</label>
            <input type="number" name="children" value="{{ old('children', $reservation->children ?? 0) }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('children')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    @isset($reservation)
        <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                @foreach(['pending', 'confirmed', 'cancelled'] as $s)
                    <option value="{{ $s }}" @selected(old('status', $reservation->status) === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    @endisset
</div>