<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $invoice->number }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white p-8 text-gray-900">
    @php $res = $invoice->reservation; @endphp

    <div class="mx-auto max-w-3xl">
        <div class="mb-6 flex items-start justify-between">
            <div>
                <h1 class="text-2xl font-bold">{{ config('app.name') }}</h1>
                <p class="text-sm text-gray-500">Official Invoice</p>
            </div>
            <div class="text-right text-sm">
                <div class="text-lg font-semibold">{{ $invoice->number }}</div>
                <div>{{ $invoice->created_at->format('M d, Y') }}</div>
                <div class="uppercase">{{ $invoice->status }}</div>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-2 gap-4 text-sm">
            <div>
                <div class="text-gray-500">Billed to</div>
                <div class="font-medium">{{ $res->guest->full_name }}</div>
                <div>{{ $res->guest->email }}</div>
                <div>{{ $res->guest->phone }}</div>
            </div>
            <div>
                <div class="text-gray-500">Stay</div>
                <div class="font-medium">Room {{ $res->room->room_number }} ({{ $res->room->roomType->name }})</div>
                <div>{{ $res->check_in_date->format('M d, Y') }} – {{ $res->check_out_date->format('M d, Y') }}</div>
                <div>Ref: {{ $res->reference_no }}</div>
            </div>
        </div>

        <table class="mb-4 w-full text-sm">
            <thead class="border-b text-left">
                <tr><th class="py-2">Description</th><th class="py-2 text-right">Amount</th></tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                    <tr class="border-b"><td class="py-2">{{ $item->description }}</td>
                        <td class="py-2 text-right">₱{{ number_format($item->amount, 2) }}</td></tr>
                @endforeach
            </tbody>
        </table>

        <div class="mb-6 space-y-1 text-right text-sm">
            <div>Subtotal: ₱{{ number_format($invoice->subtotal, 2) }}</div>
            <div>Discount: −₱{{ number_format($invoice->discount, 2) }}</div>
            <div class="text-base font-bold">Total: ₱{{ number_format($invoice->total, 2) }}</div>
            <div>Paid: ₱{{ number_format($invoice->paid_amount, 2) }}</div>
            <div class="font-semibold">Balance: ₱{{ number_format($invoice->balance, 2) }}</div>
        </div>

        @if($invoice->payments->isNotEmpty())
            <h2 class="mb-2 text-sm font-semibold">Payments received</h2>
            <table class="mb-6 w-full text-sm">
                <tbody>
                    @foreach($invoice->payments as $p)
                        <tr class="border-b">
                            <td class="py-1">{{ $p->paid_at->format('M d, Y h:i A') }}</td>
                            <td class="py-1">{{ strtoupper($p->method) }}</td>
                            <td class="py-1 text-right">₱{{ number_format($p->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <p class="mt-10 text-center text-xs text-gray-500">Thank you for staying with us.</p>

        <div class="mt-6 flex justify-center gap-3 print:hidden">
            <button onclick="window.print()" class="rounded-md bg-gray-800 px-4 py-2 text-white">Print</button>
            @if(!empty($backUrl))
                <a href="{{ $backUrl }}" class="px-4 py-2 text-gray-600">Back</a>
            @elseif(!empty($portal))
                <a href="{{ route('portal.reservations') }}" class="px-4 py-2 text-gray-600">Back</a>
            @else
                <a href="{{ route('invoices.show', $invoice) }}" class="px-4 py-2 text-gray-600">Back</a>
            @endif
        </div>
    </div>
</body>
</html>