<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Guests</h2>
            <a href="{{ route('guests.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-white">Add Guest</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name, email or phone"
                       class="rounded-md border-gray-300 shadow-sm">
                <select name="id_type" class="rounded-md border-gray-300 shadow-sm">
                    <option value="">All ID types</option>
                    @foreach(\App\Models\Guest::ID_TYPES as $t)
                        <option value="{{ $t }}" @selected(request('id_type') === $t)>{{ $t }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button class="rounded-md bg-gray-800 px-4 py-2 text-white">Filter</button>
                    <a href="{{ route('guests.index') }}" class="px-4 py-2 text-gray-600">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Reservations</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($guests as $guest)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $guest->full_name }}</td>
                                <td class="px-4 py-3">{{ $guest->email ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $guest->phone ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    {{ $guest->id_type ?? '—' }}
                                    @if($guest->id_file)
                                        <a href="{{ Storage::disk('s3')->url($guest->id_file) }}" target="_blank" class="ml-1 text-indigo-600">View</a>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $guest->reservations_count }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('guests.edit', $guest) }}" class="text-indigo-600">Edit</a>
                                    <form action="{{ route('guests.destroy', $guest) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete this guest?')">
                                        @csrf @method('DELETE')
                                        <button class="ml-3 text-red-600">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No guests found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $guests->links() }}</div>
        </div>
    </div>
</x-app-layout>