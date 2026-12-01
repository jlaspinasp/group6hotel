<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Reservations Report</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @include('reports._filter', ['withStatus' => true])

            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-semibold">{{ config('app.name') }} – Reservations</h3>
                <p class="mb-4 text-sm text-gray-500">Check-in from {{ $from->format('M d, Y') }} to {{ $to->format('M d, Y') }}</p>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="border-b text-left text-gray-600">
                            <tr>
                                <th class="py-2">Reference</th><th class="py-2">Guest</th><th class="py-2">Room</th>
                                <th class="py-2">Check-in</th><th class="py-2">Check-out</th>
                                <th class="py-2">Status</th><th class="py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($reservations as $r)
                                <tr>
                                    <td class="py-2 font-medium">{{ $r->reference_no }}</td>
                                    <td class="py-2">{{ $r->guest->full_name }}</td>
                                    <td class="py-2">{{ $r->room->room_number }}</td>
                                    <td class="py-2">{{ $r->check_in_date->format('M d, Y') }}</td>
                                    <td class="py-2">{{ $r->check_out_date->format('M d, Y') }}</td>
                                    <td class="py-2">{{ ucwords(str_replace('_', ' ', $r->status)) }}</td>
                                    <td class="py-2 text-right">₱{{ number_format($r->total_amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-4 text-center text-gray-500">No reservations in this period.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot class="border-t font-semibold">
                            <tr>
                                <td class="py-2" colspan="6">{{ $reservations->count() }} reservation(s), total excluding cancelled</td>
                                <td class="py-2 text-right">₱{{ number_format($totalAmount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>