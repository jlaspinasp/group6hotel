<x-app-layout>
    <x-slot name="header">
        <h2>My Bookings</h2>
    </x-slot>

    @php
        $colors = ['pending' => 'bg-yellow-100 text-yellow-800', 'confirmed' => 'bg-blue-100 text-blue-800',
                   'checked_in' => 'bg-green-100 text-green-800', 'checked_out' => 'bg-gray-200 text-gray-800',
                   'cancelled' => 'bg-red-100 text-red-800'];
    @endphp

    <div class="pb-10 pt-6">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <x-flash />
            <x-profile-banner />

            @if($reservations->isEmpty())
                <div class="rounded-lg bg-white px-6 py-14 text-center shadow">
                    <h3 class="font-display text-3xl text-gray-900">No bookings yet</h3>
                    <p class="mt-2 text-gray-600">When you book a room, your stay will show up here.</p>
                    <a href="{{ route('booking.search') }}" class="mt-6 inline-block rounded-md bg-black px-6 py-3 font-medium text-white hover:bg-gray-800">Book a room</a>
                </div>
            @else
                <div class="overflow-x-auto rounded-lg bg-white shadow">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="px-4 py-3">Reference</th>
                                <th class="px-4 py-3">Room</th>
                                <th class="px-4 py-3">Check-in</th>
                                <th class="px-4 py-3">Check-out</th>
                                <th class="px-4 py-3">Total</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($reservations as $r)
                                <tr>
                                    <td class="px-4 py-3 font-medium">{{ $r->reference_no }}</td>
                                    <td class="px-4 py-3">{{ $r->room->room_number }} ({{ $r->room->roomType->name }})</td>
                                    <td class="px-4 py-3">{{ $r->check_in_date->format('M d, Y') }}</td>
                                    <td class="px-4 py-3">{{ $r->check_out_date->format('M d, Y') }}</td>
                                    <td class="px-4 py-3">₱{{ number_format($r->total_amount, 2) }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full px-2 py-1 text-xs {{ $colors[$r->status] ?? '' }}">
                                            {{ ucwords(str_replace('_', ' ', $r->status)) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right">
                                        @if($r->invoice)
                                            <a href="{{ route('portal.bill', $r->invoice) }}" target="_blank" class="text-gray-900 hover:underline">View bill</a>
                                        @endif
                                        @if(in_array($r->status, ['pending', 'confirmed']))
                                            <form action="{{ route('portal.cancel', $r) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Cancel this reservation?')">
                                                @csrf @method('PATCH')
                                                <button class="ml-3 text-red-600 hover:underline">Cancel</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $reservations->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>