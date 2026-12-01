<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Edit Room Type</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('room-types.update', $roomType) }}" class="rounded-lg bg-white p-6 shadow">
                @csrf @method('PUT')
                @include('room-types._form')
                <div class="mt-6 flex gap-3">
                    <button class="rounded-md bg-indigo-600 px-4 py-2 text-white">Update</button>
                    <a href="{{ route('room-types.index') }}" class="px-4 py-2 text-gray-600">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>