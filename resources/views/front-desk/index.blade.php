<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Front Desk – {{ today()->format('M d, Y') }}</h2>
    </x-slot>

    <div class="space-y-8 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-flash />

            {{-- Arrivals --}}
            <h3 class="mb-2 text-lg font-semibold text-gray-800">Arrivals (ready for check-in)</h3>
            <div class="mb-8 overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Reference</th>
                            <th class="px-4 py-3">Guest</th>
                            <th class="px-4 py-3">Room</th>
                            <th class="px-4 py-3">Check-in</th>
                            <th class="px-4 py-3">Check-out</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($arrivals as $r)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $r->reference_no }}</td>
                                <td class="px-4 py-3">{{ $r->guest->full_name }}</td>
                                <td class="px-4 py-3">{{ $r->room->room_number }} ({{ $r->room->roomType->name }})</td>
                                <td class="px-4 py-3">
                                    {{ $r->check_in_date->format('M d, Y') }}
                                    @if($r->check_in_date->lt(today()))
                                        <span class="ml-1 rounded-full bg-orange-100 px-2 py-0.5 text-xs text-orange-800">Overdue</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $r->check_out_date->format('M d, Y') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('front-desk.check-in', $r) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Check in this guest?')">
                                        @csrf
                                        <button class="rounded-md bg-green-600 px-3 py-1 text-white">Check in</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No arrivals waiting.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- In-house --}}
            <h3 class="mb-2 text-lg font-semibold text-gray-800">In-house guests</h3>
            <div class="mb-8 overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Reference</th>
                            <th class="px-4 py-3">Guest</th>
                            <th class="px-4 py-3">Room</th>
                            <th class="px-4 py-3">Check-out due</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($inHouse as $r)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $r->reference_no }}</td>
                                <td class="px-4 py-3">{{ $r->guest->full_name }}</td>
                                <td class="px-4 py-3">{{ $r->room->room_number }} ({{ $r->room->roomType->name }})</td>
                                <td class="px-4 py-3">{{ $r->check_out_date->format('M d, Y') }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    @if($r->invoice)
                                        <a href="{{ route('invoices.show', $r->invoice) }}" class="mr-3 text-indigo-600">Bill</a>
                                    @endif
                                    <form action="{{ route('front-desk.check-out', $r) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Check out this guest?')">
                                        @csrf
                                        <button class="rounded-md bg-indigo-600 px-3 py-1 text-white">Check out</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No guests in house.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Cleaning --}}
            <h3 class="mb-2 text-lg font-semibold text-gray-800">Rooms needing cleaning</h3>
            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Room</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($cleaning as $room)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $room->room_number }}</td>
                                <td class="px-4 py-3">{{ $room->roomType->name }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('front-desk.clean', $room) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button class="rounded-md bg-gray-800 px-3 py-1 text-white">Mark clean</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">No rooms waiting for cleaning.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>