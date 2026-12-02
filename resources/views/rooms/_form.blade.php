<div class="space-y-4">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-gray-700">Room number</label>
            <input type="text" name="room_number" value="{{ old('room_number', $room->room_number ?? '') }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('room_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Floor</label>
            <input type="number" name="floor" value="{{ old('floor', $room->floor ?? 1) }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('floor')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-gray-700">Room type</label>
            <select name="room_type_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                <option value="">Select type</option>
                @foreach($roomTypes as $type)
                    <option value="{{ $type->id }}" @selected(old('room_type_id', $room->room_type_id ?? '') == $type->id)>
                        {{ $type->name }}
                    </option>
                @endforeach
            </select>
            @error('room_type_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                @foreach(\App\Models\Room::STATUSES as $s)
                    <option value="{{ $s }}" @selected(old('status', $room->status ?? 'available') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Room image (max 10 MB)</label>
        @if(!empty($room->image))
            <img src="{{ Storage::disk('s3')->url($room->image) }}" class="mt-2 h-24 rounded object-cover" alt="">
        @endif
        <input type="file" name="image" accept="image/*" class="mt-2 block w-full text-sm">
        @error('image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
</div>