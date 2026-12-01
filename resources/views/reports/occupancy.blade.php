<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Occupancy Report</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            @include('reports._filter')

            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-semibold">{{ config('app.name') }} – Occupancy</h3>
                <p class="mb-4 text-sm text-gray-500">
                    {{ $from->format('M d, Y') }} to {{ $to->format('M d, Y') }} · {{ $totalRooms }} rooms ·
                    Average occupancy: <strong>{{ $average }}%</strong>
                </p>

                <table class="min-w-full text-sm">
                    <thead class="border-b text-left text-gray-600">
                        <tr>
                            <th class="py-2">Date</th><th class="py-2 text-right">Occupied</th>
                            <th class="py-2 text-right">Rate</th><th class="py-2 w-1/3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($rows as $row)
                            <tr>
                                <td class="py-2">{{ \Illuminate\Support\Carbon::parse($row['date'])->format('D, M d, Y') }}</td>
                                <td class="py-2 text-right">{{ $row['occupied'] }} / {{ $row['total'] }}</td>
                                <td class="py-2 text-right">{{ $row['rate'] }}%</td>
                                <td class="py-2">
                                    <div class="h-2 rounded bg-gray-100">
                                        <div class="h-2 rounded bg-indigo-600" style="width: {{ min(100, $row['rate']) }}%"></div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>