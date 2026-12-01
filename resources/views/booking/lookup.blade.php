<x-public-layout title="Find My Booking" subtitle="Enter the reference number from your confirmation and the email you booked with.">
    <form method="POST" action="{{ route('booking.lookup.submit') }}" class="max-w-lg space-y-4 rounded-lg bg-white p-6 shadow">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700">Reference number</label>
            <input type="text" name="reference_no" value="{{ old('reference_no') }}" placeholder="RES-261201-AB12"
                   class="mt-1 w-full rounded-md border-gray-300 uppercase shadow-sm focus:border-black focus:ring-black">
            @error('reference_no')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="text" name="email" value="{{ old('email') }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-black focus:ring-black">
            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <button class="rounded-md bg-black px-5 py-2 font-medium text-white hover:bg-gray-800">Find booking</button>
    </form>
</x-public-layout>