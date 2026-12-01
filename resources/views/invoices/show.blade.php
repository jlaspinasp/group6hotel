<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">{{ $invoice->number }}</h2>
            <div class="flex gap-3">
                <a href="{{ route('invoices.print', $invoice) }}" target="_blank" class="rounded-md bg-gray-800 px-4 py-2 text-white">Print</a>
                <a href="{{ route('invoices.index') }}" class="px-4 py-2 text-gray-600">Back</a>
            </div>
        </div>
    </x-slot>

    @php
        $res = $invoice->reservation;
        $editable = ! in_array($res->status, ['checked_out', 'cancelled']);
        $balance = $invoice->balance;
        $colors = ['unpaid' => 'bg-red-100 text-red-800', 'partial' => 'bg-yellow-100 text-yellow-800', 'paid' => 'bg-green-100 text-green-800'];
    @endphp

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-flash />

            @if($errors->any())
                <div class="rounded-md bg-red-100 px-4 py-3 text-red-800">
                    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
            @endif

            {{-- Summary --}}
            <div class="grid grid-cols-1 gap-4 rounded-lg bg-white p-6 shadow sm:grid-cols-2">
                <div>
                    <div class="text-sm text-gray-500">Guest</div>
                    <div class="font-medium">{{ $res->guest->full_name }}</div>
                    <div class="mt-3 text-sm text-gray-500">Reservation</div>
                    <div class="font-medium">{{ $res->reference_no }}</div>
                </div>
                <div>
                    <div class="text-sm text-gray-500">Room</div>
                    <div class="font-medium">{{ $res->room->room_number }} ({{ $res->room->roomType->name }})</div>
                    <div class="mt-3 text-sm text-gray-500">Stay</div>
                    <div class="font-medium">{{ $res->check_in_date->format('M d, Y') }} – {{ $res->check_out_date->format('M d, Y') }}</div>
                </div>
            </div>

            {{-- Items --}}
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="mb-3 text-lg font-semibold text-gray-800">Charges</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="text-left text-gray-600">
                            <tr>
                                <th class="py-2">Description</th>
                                <th class="py-2 text-right">Amount</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($invoice->items as $item)
                                <tr>
                                    <td class="py-2">{{ $item->description }}</td>
                                    <td class="py-2 text-right">₱{{ number_format($item->amount, 2) }}</td>
                                    <td class="py-2 text-right">
                                        @if($editable && ! $loop->first)
                                            <form action="{{ route('invoices.items.destroy', [$invoice, $item]) }}" method="POST"
                                                  onsubmit="return confirm('Remove this charge?')">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600">Remove</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 space-y-1 text-right text-sm">
                    <div>Subtotal: ₱{{ number_format($invoice->subtotal, 2) }}</div>
                    <div>Discount: −₱{{ number_format($invoice->discount, 2) }}</div>
                    <div class="text-base font-semibold">Total: ₱{{ number_format($invoice->total, 2) }}</div>
                    <div>Paid: ₱{{ number_format($invoice->paid_amount, 2) }}</div>
                    <div class="font-semibold">Balance: ₱{{ number_format($balance, 2) }}
                        <span class="ml-2 rounded-full px-2 py-1 text-xs {{ $colors[$invoice->status] ?? '' }}">{{ ucfirst($invoice->status) }}</span>
                    </div>
                </div>

                @if($editable)
                    <div class="mt-6 grid grid-cols-1 gap-6 border-t pt-6 sm:grid-cols-2">
                        <form method="POST" action="{{ route('invoices.items.store', $invoice) }}" class="space-y-2">
                            @csrf
                            <div class="text-sm font-medium text-gray-700">Add extra charge</div>
                            <input type="text" name="description" placeholder="e.g. Room service" value="{{ old('description') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm">
                            <input type="number" step="0.01" name="amount" placeholder="Amount" value="{{ old('amount') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm">
                            <button class="rounded-md bg-indigo-600 px-4 py-2 text-white">Add charge</button>
                        </form>

                        <form method="POST" action="{{ route('invoices.discount', $invoice) }}" class="space-y-2">
                            @csrf @method('PATCH')
                            <div class="text-sm font-medium text-gray-700">Discount (₱)</div>
                            <input type="number" step="0.01" name="discount" value="{{ old('discount', $invoice->discount) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm">
                            <button class="rounded-md bg-gray-800 px-4 py-2 text-white">Apply discount</button>
                        </form>
                    </div>
                @endif
            </div>

            {{-- Payments --}}
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="mb-3 text-lg font-semibold text-gray-800">Payments</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="text-left text-gray-600">
                            <tr>
                                <th class="py-2">Date</th>
                                <th class="py-2">Method</th>
                                <th class="py-2">Received by</th>
                                <th class="py-2 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($invoice->payments as $p)
                                <tr>
                                    <td class="py-2">{{ $p->paid_at->format('M d, Y h:i A') }}</td>
                                    <td class="py-2">{{ strtoupper($p->method) }}</td>
                                    <td class="py-2">{{ $p->receiver->name ?? '—' }}</td>
                                    <td class="py-2 text-right">₱{{ number_format($p->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-4 text-center text-gray-500">No payments yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($balance > 0)
                    <form method="POST" action="{{ route('invoices.payments.store', $invoice) }}"
                          class="mt-6 grid grid-cols-1 gap-3 border-t pt-6 sm:grid-cols-4">
                        @csrf
                        <input type="number" step="0.01" name="amount" placeholder="Amount" value="{{ old('amount', $balance) }}"
                               class="rounded-md border-gray-300 shadow-sm">
                        <select name="method" class="rounded-md border-gray-300 shadow-sm">
                            @foreach(\App\Models\Invoice::PAYMENT_METHODS as $m)
                                <option value="{{ $m }}" @selected(old('method') === $m)>{{ strtoupper($m) }}</option>
                            @endforeach
                        </select>
                        <button class="rounded-md bg-green-600 px-4 py-2 text-white sm:col-span-2">Record payment</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>