<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Reports</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto grid max-w-5xl grid-cols-1 gap-6 px-4 sm:grid-cols-3 sm:px-6 lg:px-8">
            <a href="{{ route('reports.revenue') }}" class="rounded-lg bg-white p-6 shadow hover:bg-gray-50">
                <div class="font-semibold text-gray-800">Revenue report</div>
                <p class="mt-1 text-sm text-gray-500">Payments received by day and by method.</p>
            </a>
            <a href="{{ route('reports.reservations') }}" class="rounded-lg bg-white p-6 shadow hover:bg-gray-50">
                <div class="font-semibold text-gray-800">Reservations report</div>
                <p class="mt-1 text-sm text-gray-500">All bookings in a date range, with status.</p>
            </a>
            <a href="{{ route('reports.occupancy') }}" class="rounded-lg bg-white p-6 shadow hover:bg-gray-50">
                <div class="font-semibold text-gray-800">Occupancy report</div>
                <p class="mt-1 text-sm text-gray-500">Rooms occupied per day and occupancy rate.</p>
            </a>
        </div>
    </div>
</x-app-layout>