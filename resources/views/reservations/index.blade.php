<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Reservations</h2>
            <a href="{{ route('reservations.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-white">New Reservation</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-5">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Reference or guest name"
                       class="rounded-md border-gray-300 shadow-sm">
                <select name="status" class="rounded-md border-gray-300 shadow-sm">
                    <option value="">All statuses</option>
                    @foreach(\App\Models\Reservation::STATUSES as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucwords(str_replace('_', ' ', $s)) }}</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ request('from') }}" class="rounded-md border-gray-300 shadow-sm" title="Check-in from">
                <input type="date" name="to" value="{{ request('to') }}" class="rounded-md border-gray-300 shadow-sm" title="Check-in to">
                <div class="flex gap-2">
                    <button class="rounded-md bg-gray-800 px-4 py-2 text-white">Filter</button>
                    <a href="{{ route('reservations.index') }}" class="px-4 py-2 text-gray-600">Reset</a>
                </div>
            </form>

            @php
                $colors = [
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'confirmed' => 'bg-blue-100 text-blue-800',
                    'checked_in' => 'bg-green-100 text-green-800',
                    'checked_out' => 'bg-gray-200 text-gray-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                ];
            @endphp

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Reference</th>
                            <th class="px-4 py-3">Guest</th>
                            <th class="px-4 py-3">Room</th>
                            <th class="px-4 py-3">Check-in</th>
                            <th class="px-4 py-3">Check-out</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($reservations as $r)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $r->reference_no }}</td>
                                <td class="px-4 py-3">{{ $r->guest->full_name }}</td>
                                <td class="px-4 py-3">{{ $r->room->room_number }} ({{ $r->room->roomType->name }})</td>
                                <td class="px-4 py-3">{{ $r->check_in_date->format('M d, Y') }}</td>
                                <td class="px-4 py-3">{{ $r->check_out_date->format('M d, Y') }}</td>
                                <td class="px-4 py-3">₱{{ number_format($r->total_amount, 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2 py-1 text-xs {{ $colors[$r->status] ?? '' }}">
                                        {{ ucwords(str_replace('_', ' ', $r->status)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    @if(in_array($r->status, ['pending', 'confirmed']))
                                        <a href="{{ route('reservations.edit', $r) }}" class="text-indigo-600">Edit</a>
                                        <form action="{{ route('reservations.cancel', $r) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Cancel this reservation?')">
                                            @csrf @method('PATCH')
                                            <button class="ml-3 text-orange-600">Cancel</button>
                                        </form>
                                    @endif
                                    @if(in_array($r->status, ['pending', 'cancelled']))
                                        <form action="{{ route('reservations.destroy', $r) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Delete this reservation?')">
                                            @csrf @method('DELETE')
                                            <button class="ml-3 text-red-600">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">No reservations found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $reservations->links() }}</div>
        </div>
    </div>
</x-app-layout>