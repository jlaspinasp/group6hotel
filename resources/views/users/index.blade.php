<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Users</h2>
            <a href="{{ route('users.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-white">Add User</a>
        </div>
    </x-slot>

    @php
        $colors = ['admin' => 'bg-purple-100 text-purple-800', 'staff' => 'bg-blue-100 text-blue-800', 'guest' => 'bg-gray-200 text-gray-800'];
    @endphp

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name or email"
                       class="rounded-md border-gray-300 shadow-sm">
                <select name="role" class="rounded-md border-gray-300 shadow-sm">
                    <option value="">All roles</option>
                    @foreach(\App\Models\User::ROLES as $r)
                        <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button class="rounded-md bg-gray-800 px-4 py-2 text-white">Filter</button>
                    <a href="{{ route('users.index') }}" class="px-4 py-2 text-gray-600">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Created</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($users as $u)
                            <tr>
                                <td class="px-4 py-3 font-medium">
                                    {{ $u->name }}
                                    @if($u->id === auth()->id())<span class="ml-1 text-xs text-gray-400">(you)</span>@endif
                                </td>
                                <td class="px-4 py-3">{{ $u->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2 py-1 text-xs {{ $colors[$u->role] ?? '' }}">{{ ucfirst($u->role) }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $u->created_at->format('M d, Y') }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    <a href="{{ route('users.edit', $u) }}" class="text-indigo-600">Edit</a>
                                    @if($u->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $u) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Delete this user?')">
                                            @csrf @method('DELETE')
                                            <button class="ml-3 text-red-600">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No users found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>