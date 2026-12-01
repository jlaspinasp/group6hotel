<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Dashboard</h2></x-slot>

    @php
        $cards = [
            ['Total rooms', $totalRooms],
            ['Available', $roomCounts['available'] ?? 0],
            ['Occupied', $occupied],
            ['Occupancy', $occupancyRate . '%'],
            ['Arrivals today', $arrivalsToday],
            ['Departures today', $departuresToday],
            ['Revenue this month', '₱' . number_format($monthRevenue, 2)],
            ['Outstanding balances', '₱' . number_format($outstanding, 2)],
        ];
        $colors = ['pending' => 'bg-yellow-100 text-yellow-800', 'confirmed' => 'bg-blue-100 text-blue-800',
                   'checked_in' => 'bg-green-100 text-green-800', 'checked_out' => 'bg-gray-200 text-gray-800',
                   'cancelled' => 'bg-red-100 text-red-800'];
    @endphp

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach($cards as [$label, $value])
                    <div class="rounded-lg bg-white p-5 shadow">
                        <div class="text-sm text-gray-500">{{ $label }}</div>
                        <div class="mt-1 text-2xl font-semibold text-gray-800">{{ $value }}</div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div class="rounded-lg bg-white p-5 shadow">
                    <h3 class="mb-3 font-semibold text-gray-800">Today's arrivals</h3>
                    @forelse($arrivals as $r)
                        <div class="flex justify-between border-b py-2 text-sm last:border-0">
                            <span>{{ $r->guest->full_name }}</span>
                            <span class="text-gray-500">Room {{ $r->room->room_number }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No arrivals today.</p>
                    @endforelse
                </div>
                <div class="rounded-lg bg-white p-5 shadow">
                    <h3 class="mb-3 font-semibold text-gray-800">Today's departures</h3>
                    @forelse($departures as $r)
                        <div class="flex justify-between border-b py-2 text-sm last:border-0">
                            <span>{{ $r->guest->full_name }}</span>
                            <span class="text-gray-500">Room {{ $r->room->room_number }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No departures today.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-lg bg-white p-5 shadow">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Recent reservations</h3>
                    <a href="{{ route('reservations.index') }}" class="text-sm text-indigo-600">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-600">
                            <tr>
                                <th class="py-2">Reference</th><th class="py-2">Guest</th><th class="py-2">Room</th>
                                <th class="py-2">Check-in</th><th class="py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recent as $r)
                                <tr>
                                    <td class="py-2 font-medium">{{ $r->reference_no }}</td>
                                    <td class="py-2">{{ $r->guest->full_name }}</td>
                                    <td class="py-2">{{ $r->room->room_number }}</td>
                                    <td class="py-2">{{ $r->check_in_date->format('M d, Y') }}</td>
                                    <td class="py-2">
                                        <span class="rounded-full px-2 py-1 text-xs {{ $colors[$r->status] ?? '' }}">
                                            {{ ucwords(str_replace('_', ' ', $r->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-4 text-center text-gray-500">No reservations yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>