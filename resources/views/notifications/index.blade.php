<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Notifications</h2>
            @if(auth()->user()->unreadNotifications()->count() > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button class="rounded-md bg-gray-800 px-4 py-2 text-white">Mark all as read</button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <x-flash />

            <div class="divide-y divide-gray-100 overflow-hidden rounded-lg bg-white shadow">
                @forelse($notifications as $n)
                    <form method="POST" action="{{ route('notifications.read', $n->id) }}">
                        @csrf
                        <button class="block w-full px-5 py-4 text-left hover:bg-gray-50 {{ $n->read_at ? '' : 'bg-indigo-50' }}">
                            <div class="flex items-center justify-between">
                                <span class="font-medium text-gray-800">
                                    @unless($n->read_at)<span class="mr-1 inline-block h-2 w-2 rounded-full bg-indigo-600"></span>@endunless
                                    {{ $n->data['title'] ?? 'Notification' }}
                                </span>
                                <span class="text-xs text-gray-500">{{ $n->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="mt-1 text-sm text-gray-600">{{ $n->data['message'] ?? '' }}</div>
                        </button>
                    </form>
                @empty
                    <p class="px-5 py-8 text-center text-gray-500">No notifications yet.</p>
                @endforelse
            </div>

            <div class="mt-4">{{ $notifications->links() }}</div>
        </div>
    </div>
</x-app-layout>