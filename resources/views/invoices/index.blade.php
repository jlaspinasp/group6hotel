<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Billing</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Reservation ref or guest name"
                       class="rounded-md border-gray-300 shadow-sm">
                <select name="status" class="rounded-md border-gray-300 shadow-sm">
                    <option value="">All statuses</option>
                    @foreach(\App\Models\Invoice::STATUSES as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button class="rounded-md bg-gray-800 px-4 py-2 text-white">Filter</button>
                    <a href="{{ route('invoices.index') }}" class="px-4 py-2 text-gray-600">Reset</a>
                </div>
            </form>

            @php
                $colors = ['unpaid' => 'bg-red-100 text-red-800', 'partial' => 'bg-yellow-100 text-yellow-800', 'paid' => 'bg-green-100 text-green-800'];
            @endphp

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Invoice</th>
                            <th class="px-4 py-3">Reservation</th>
                            <th class="px-4 py-3">Guest</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Paid</th>
                            <th class="px-4 py-3">Balance</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($invoices as $inv)
                            @php $paid = (float) ($inv->payments_sum_amount ?? 0); @endphp
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $inv->number }}</td>
                                <td class="px-4 py-3">{{ $inv->reservation->reference_no }}</td>
                                <td class="px-4 py-3">{{ $inv->reservation->guest->full_name }}</td>
                                <td class="px-4 py-3">₱{{ number_format($inv->total, 2) }}</td>
                                <td class="px-4 py-3">₱{{ number_format($paid, 2) }}</td>
                                <td class="px-4 py-3">₱{{ number_format(max(0, $inv->total - $paid), 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2 py-1 text-xs {{ $colors[$inv->status] ?? '' }}">{{ ucfirst($inv->status) }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('invoices.show', $inv) }}" class="text-indigo-600">View</a>
                                    <a href="{{ route('invoices.print', $inv) }}" target="_blank" class="ml-3 text-gray-600">Print</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">No invoices yet. They are created at check-in.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $invoices->links() }}</div>
        </div>
    </div>
</x-app-layout>