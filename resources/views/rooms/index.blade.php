<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Rooms</h2>
            <a href="{{ route('rooms.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-white">Add Room</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-4">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search room number"
                       class="rounded-md border-gray-300 shadow-sm">
                <select name="status" class="rounded-md border-gray-300 shadow-sm">
                    <option value="">All statuses</option>
                    @foreach(\App\Models\Room::STATUSES as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <select name="room_type_id" class="rounded-md border-gray-300 shadow-sm">
                    <option value="">All types</option>
                    @foreach($roomTypes as $type)
                        <option value="{{ $type->id }}" @selected(request('room_type_id') == $type->id)>{{ $type->name }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button class="rounded-md bg-gray-800 px-4 py-2 text-white">Filter</button>
                    <a href="{{ route('rooms.index') }}" class="px-4 py-2 text-gray-600">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Image</th>
                            <th class="px-4 py-3">Room #</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Floor</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($rooms as $room)
                            <tr>
                                <td class="px-4 py-3">
                                    @if($room->image)
                                        <img src="{{ Storage::disk('s3')->url($room->image) }}" class="h-12 w-16 rounded object-cover" alt="">
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium">{{ $room->room_number }}</td>
                                <td class="px-4 py-3">{{ $room->roomType->name }}</td>
                                <td class="px-4 py-3">{{ $room->floor }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $colors = ['available' => 'bg-green-100 text-green-800', 'occupied' => 'bg-red-100 text-red-800',
                                                   'cleaning' => 'bg-yellow-100 text-yellow-800', 'maintenance' => 'bg-gray-200 text-gray-800'];
                                    @endphp
                                    <span class="rounded-full px-2 py-1 text-xs {{ $colors[$room->status] ?? '' }}">{{ ucfirst($room->status) }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('rooms.edit', $room) }}" class="text-indigo-600">Edit</a>
                                    <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete this room?')">
                                        @csrf @method('DELETE')
                                        <button class="ml-3 text-red-600">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No rooms found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $rooms->links() }}</div>
        </div>
    </div>
</x-app-layout>