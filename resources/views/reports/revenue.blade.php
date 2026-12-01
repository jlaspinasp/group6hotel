<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Revenue Report</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            @include('reports._filter')

            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-semibold">{{ config('app.name') }} – Revenue</h3>
                <p class="mb-4 text-sm text-gray-500">{{ $from->format('M d, Y') }} to {{ $to->format('M d, Y') }}</p>

                <table class="mb-6 min-w-full text-sm">
                    <thead class="border-b text-left text-gray-600">
                        <tr><th class="py-2">Date</th><th class="py-2 text-right">Payments</th><th class="py-2 text-right">Total</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($daily as $d)
                            <tr>
                                <td class="py-2">{{ \Illuminate\Support\Carbon::parse($d->day)->format('M d, Y') }}</td>
                                <td class="py-2 text-right">{{ $d->payments }}</td>
                                <td class="py-2 text-right">₱{{ number_format($d->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-center text-gray-500">No payments in this period.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot class="border-t font-semibold">
                        <tr><td class="py-2" colspan="2">Grand total</td><td class="py-2 text-right">₱{{ number_format($grand, 2) }}</td></tr>
                    </tfoot>
                </table>

                <h4 class="mb-2 font-semibold">By payment method</h4>
                <table class="min-w-full text-sm">
                    <tbody class="divide-y divide-gray-100">
                        @foreach($byMethod as $m)
                            <tr>
                                <td class="py-2">{{ strtoupper($m->method) }}</td>
                                <td class="py-2 text-right">{{ $m->payments }} payment(s)</td>
                                <td class="py-2 text-right">₱{{ number_format($m->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>