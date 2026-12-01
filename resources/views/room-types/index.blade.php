<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Room Types</h2>
            <a href="{{ route('room-types.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-white">Add Room Type</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-flash />
            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Price / night</th>
                            <th class="px-4 py-3">Capacity</th>
                            <th class="px-4 py-3">Rooms</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($roomTypes as $type)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $type->name }}</td>
                                <td class="px-4 py-3">₱{{ number_format($type->base_price, 2) }}</td>
                                <td class="px-4 py-3">{{ $type->capacity }}</td>
                                <td class="px-4 py-3">{{ $type->rooms_count }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('room-types.edit', $type) }}" class="text-indigo-600">Edit</a>
                                    <form action="{{ route('room-types.destroy', $type) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete this room type?')">
                                        @csrf @method('DELETE')
                                        <button class="ml-3 text-red-600">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No room types yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $roomTypes->links() }}</div>
        </div>
    </div>
</x-app-layout>