<nav x-data="{ open: false }" class="border-b border-gray-100 bg-white">
    <!-- Primary Navigation Menu -->
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex">
                <!-- Brand -->
                <div class="flex shrink-0 items-center">
                    <a href="{{ route('home') }}" class="font-display text-3xl text-gray-900">
                        {{ config('app.name') }}
                    </a>
                </div>

                <!-- Navigation Links (staff and admin only; guests use the link beside the bell) -->
                @unless(auth()->user()->hasRole('guest'))
                    <div class="hidden space-x-6 lg:-my-px lg:ms-10 lg:flex">
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>

                        @if(auth()->user()->hasRole('admin', 'staff'))
                            <x-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.*')">
                                Rooms
                            </x-nav-link>
                            <x-nav-link :href="route('guests.index')" :active="request()->routeIs('guests.*')">
                                Guests
                            </x-nav-link>
                            <x-nav-link :href="route('reservations.index')" :active="request()->routeIs('reservations.*')">
                                Reservations
                            </x-nav-link>
                            <x-nav-link :href="route('front-desk.index')" :active="request()->routeIs('front-desk.*')">
                                Front Desk
                            </x-nav-link>
                            <x-nav-link :href="route('invoices.index')" :active="request()->routeIs('invoices.*')">
                                Billing
                            </x-nav-link>
                        @endif

                        @if(auth()->user()->hasRole('admin'))
                            <!-- Admin dropdown -->
                            <div class="flex items-center">
                                <x-dropdown align="left" width="48">
                                    <x-slot name="trigger">
                                        <button class="inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium leading-5 text-gray-500 transition duration-150 ease-in-out hover:border-gray-300 hover:text-gray-900 focus:outline-none {{ request()->routeIs('room-types.*', 'reports.*', 'users.*', 'settings.*') ? '!border-black !text-gray-900' : '' }}">
                                            Admin
                                            <svg class="ms-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        <x-dropdown-link :href="route('room-types.index')">Room Types</x-dropdown-link>
                                        <x-dropdown-link :href="route('reports.index')">Reports</x-dropdown-link>
                                        <x-dropdown-link :href="route('users.index')">Users</x-dropdown-link>
                                        <x-dropdown-link :href="route('settings.edit')">Site Settings</x-dropdown-link>
                                    </x-slot>
                                </x-dropdown>
                            </div>
                        @endif
                    </div>
                @endunless
            </div>

            <!-- Right side: swap link + bell + user menu -->
            <div class="hidden lg:ms-6 lg:flex lg:items-center">

                @if(auth()->user()->hasRole('guest'))
                    {{-- Swaps with the page you are on --}}
                    @if(request()->routeIs('booking.*'))
                        <a href="{{ route('portal.reservations') }}" class="me-4 text-sm font-medium text-gray-600 hover:text-black">My bookings</a>
                    @else
                        <a href="{{ route('booking.search') }}" class="me-4 text-sm font-medium text-gray-600 hover:text-black">Book a room</a>
                    @endif
                @endif

                <!-- Notification bell (live) -->
                <div x-data="notificationBell({{ auth()->user()->unreadNotifications()->count() }})" x-init="start()">
                    <x-dropdown align="right" width="w-80">
                        <x-slot name="trigger">
                            <button class="relative me-3 rounded-full p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700 focus:outline-none" aria-label="Notifications">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                                </svg>
                                <span x-show="unread > 0" x-cloak
                                      x-text="unread > 9 ? '9+' : unread"
                                      data-testid="notification-badge"
                                      class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-600 px-1 text-xs font-medium text-white"></span>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="flex items-center justify-between border-b px-4 py-2">
                                <span class="text-sm font-semibold text-gray-800">Notifications</span>
                                <button x-show="unread > 0" x-cloak @click.stop="markAll()" class="text-xs text-gray-600 hover:text-black hover:underline">
                                    Mark all as read
                                </button>
                            </div>

                            <div class="max-h-96 divide-y divide-gray-100 overflow-y-auto">
                                <template x-for="n in items" :key="n.id">
                                    <button @click="openItem(n)" class="block w-full px-4 py-3 text-left hover:bg-gray-50"
                                            :class="n.read ? '' : 'bg-gray-100'">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-sm font-medium text-gray-800">
                                                <span x-show="!n.read" class="mr-1 inline-block h-2 w-2 rounded-full bg-black"></span>
                                                <span x-text="n.title"></span>
                                            </span>
                                            <span class="shrink-0 text-xs text-gray-500" x-text="n.time"></span>
                                        </div>
                                        <div class="mt-0.5 text-xs text-gray-600" x-text="n.message"></div>
                                    </button>
                                </template>
                                <p x-show="items.length === 0" x-cloak class="px-4 py-6 text-center text-sm text-gray-500">
                                    No notifications yet.
                                </p>
                            </div>

                            <a href="{{ route('notifications.index') }}" class="block border-t px-4 py-2 text-center text-sm text-gray-700 hover:bg-gray-50 hover:text-black">
                                View all
                            </a>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- User dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center lg:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden">
        <div class="space-y-1 pb-3 pt-2">
            @if(auth()->user()->hasRole('guest'))
                <x-responsive-nav-link :href="route('booking.search')" :active="request()->routeIs('booking.search', 'booking.details')">
                    Book a Room
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('portal.reservations')" :active="request()->routeIs('portal.*')">
                    My Bookings
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endif

            @if(auth()->user()->hasRole('admin', 'staff'))
                <x-responsive-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.*')">
                    Rooms
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('guests.index')" :active="request()->routeIs('guests.*')">
                    Guests
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('reservations.index')" :active="request()->routeIs('reservations.*')">
                    Reservations
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('front-desk.index')" :active="request()->routeIs('front-desk.*')">
                    Front Desk
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('invoices.index')" :active="request()->routeIs('invoices.*')">
                    Billing
                </x-responsive-nav-link>
            @endif

            @if(auth()->user()->hasRole('admin'))
                <x-responsive-nav-link :href="route('room-types.index')" :active="request()->routeIs('room-types.*')">
                    Room Types
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">
                    Reports
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                    Users
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('settings.edit')" :active="request()->routeIs('settings.*')">
                    Site Settings
                </x-responsive-nav-link>
            @endif

            <x-responsive-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')">
                Notifications
                @if(auth()->user()->unreadNotifications()->count() > 0)
                    ({{ auth()->user()->unreadNotifications()->count() }})
                @endif
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="border-t border-gray-200 pb-1 pt-4">
            <div class="px-4">
                <div class="text-base font-medium text-gray-800">{{ Auth::user()->name }}</div>
                <div class="text-sm font-medium text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

<script>
    function notificationBell(initialUnread) {
        const token = @js(csrf_token());
        const feedUrl = @js(route('notifications.feed'));
        const readUrl = (id) => @js(url('/notifications')) + '/' + id + '/read';
        const readAllUrl = @js(route('notifications.read-all'));
        const headers = {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token,
            'X-Requested-With': 'XMLHttpRequest',
        };

        return {
            unread: initialUnread,
            items: [],

            start() {
                this.load();
                setInterval(() => { if (!document.hidden) this.load(); }, 15000);
                document.addEventListener('visibilitychange', () => { if (!document.hidden) this.load(); });
            },

            async load() {
                try {
                    const res = await fetch(feedUrl, { headers, credentials: 'same-origin' });
                    if (!res.ok) return;
                    const data = await res.json();
                    this.unread = data.unread;
                    this.items = data.items;
                } catch (e) { /* offline: try again next tick */ }
            },

            async openItem(n) {
                try {
                    const res = await fetch(readUrl(n.id), { method: 'POST', headers, credentials: 'same-origin' });
                    const data = await res.json();
                    window.location.href = data.url;
                } catch (e) {
                    window.location.href = n.url;
                }
            },

            async markAll() {
                try {
                    await fetch(readAllUrl, { method: 'POST', headers, credentials: 'same-origin' });
                    await this.load();
                } catch (e) {}
            },
        };
    }
</script>