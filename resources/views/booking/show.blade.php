<x-public-layout title="Your Booking">
    @php
        $colors = ['pending' => 'bg-yellow-100 text-yellow-800', 'confirmed' => 'bg-blue-100 text-blue-800',
                   'checked_in' => 'bg-green-100 text-green-800', 'checked_out' => 'bg-gray-200 text-gray-800',
                   'cancelled' => 'bg-red-100 text-red-800'];
    @endphp

    <div class="rounded-lg bg-white p-6 shadow">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="text-sm text-gray-500">Reference number</div>
                <div class="font-display text-4xl tracking-wider text-gray-900">{{ $reservation->reference_no }}</div>
            </div>
            <span class="rounded-full px-3 py-1 text-sm {{ $colors[$reservation->status] ?? '' }}">
                {{ ucwords(str_replace('_', ' ', $reservation->status)) }}
            </span>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <div class="text-sm text-gray-500">Guest</div>
                <div class="font-medium">{{ $reservation->guest->full_name }}</div>
                <div class="text-sm text-gray-600">{{ $reservation->guest->email }}</div>
                <div class="text-sm text-gray-600">{{ $reservation->guest->phone }}</div>
            </div>
            <div>
                <div class="text-sm text-gray-500">Room</div>
                <div class="font-medium">{{ $reservation->room->room_number }} ({{ $reservation->room->roomType->name }})</div>
                <div class="text-sm text-gray-600">
                    {{ $reservation->check_in_date->format('M d, Y') }} – {{ $reservation->check_out_date->format('M d, Y') }}
                    ({{ $reservation->nights }} night(s))
                </div>
                <div class="text-sm text-gray-600">{{ $reservation->adults }} guest(s)</div>
            </div>
        </div>

        <div class="mt-6 flex items-end justify-between border-t pt-4">
            <span class="text-gray-600">Total</span>
            <span class="font-display text-3xl text-black">₱{{ number_format($reservation->total_amount, 2) }}</span>
        </div>
        <p class="mt-1 text-xs text-gray-500">Payment is made at the hotel.</p>

        <div class="mt-6 flex flex-wrap gap-3 print:hidden">
            <button onclick="window.print()" class="rounded-md bg-black px-4 py-2 text-white hover:bg-gray-800">Print this page</button>

            @if($reservation->invoice)
                <a href="{{ route('booking.bill', $reservation) }}" target="_blank" class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">View bill</a>
            @endif

            @if(in_array($reservation->status, ['pending', 'confirmed']))
                <form action="{{ route('booking.cancel', $reservation) }}" method="POST"
                      onsubmit="return confirm('Cancel this booking?')">
                    @csrf @method('PATCH')
                    <button class="rounded-md border border-red-300 px-4 py-2 text-red-600 hover:bg-red-50">Cancel booking</button>
                </form>
            @endif
        </div>
    </div>

    <div class="mt-6 rounded-lg border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm text-yellow-900 print:hidden">
        Save your reference number. To view or cancel this booking later, go to
        <a href="{{ route('booking.lookup') }}" class="font-medium underline">Find my booking</a>
        and enter the reference number with the email you used.
    </div>

    @guest
        <div class="mt-4 text-sm text-gray-600 print:hidden">
            Want to manage future stays in one place?
            <a href="{{ route('register') }}" class="font-medium text-[#e6197f] underline">Create a free account</a>.
        </div>
    @endguest
</x-public-layout>