<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin — {{ config('app.name', 'Restaurant') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Ethiopic:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100" x-data="adminNotifications()" x-init="init()">

    <!-- Sidebar + Content Wrapper -->
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-ethio-dark text-white flex-shrink-0 flex flex-col">
            <div class="px-6 py-5 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold font-serif text-ethio-gold">
                    {{ config('app.name', 'Habesha') }}
                    <span class="block text-xs font-normal text-gray-400 mt-0.5">Admin Panel</span>
                </a>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto text-sm">
                @php
                    $navLink = fn($name, $route, $icon) => '<a href="' . route($route) . '" class="flex items-center gap-3 px-3 py-2.5 rounded-lg ' .
                        (request()->routeIs($route . '*') ? 'bg-ethio-maroon text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white') .
                        ' transition">' . $icon . ' ' . $name . '</a>';
                @endphp

                <p class="text-xs uppercase tracking-widest text-gray-500 px-3 mb-2">Overview</p>
                {!! $navLink('Dashboard', 'admin.dashboard', '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>') !!}

                <p class="text-xs uppercase tracking-widest text-gray-500 px-3 mt-5 mb-2">Reservations</p>
                {!! $navLink('Bookings', 'admin.bookings.index', '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>') !!}
                {!! $navLink('Time Slots', 'admin.time-slots.index', '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>') !!}
                {!! $navLink('Tables & Rooms', 'admin.rooms-tables.index', '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>') !!}

                <p class="text-xs uppercase tracking-widest text-gray-500 px-3 mt-5 mb-2">Menu</p>
                {!! $navLink('Menu Items', 'admin.menu.index', '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>') !!}

                <p class="text-xs uppercase tracking-widest text-gray-500 px-3 mt-5 mb-2">CMS</p>
                {!! $navLink('Site Settings', 'admin.settings.edit', '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>') !!}
                {!! $navLink('Homepage Layout', 'admin.landing-sections.index', '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>') !!}
                {!! $navLink('News & Events', 'admin.news.index', '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>') !!}
                {!! $navLink('Testimonials', 'admin.testimonials.index', '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>') !!}
                {!! $navLink('Email Templates', 'admin.email-templates.index', '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>') !!}

                <p class="text-xs uppercase tracking-widest text-gray-500 px-3 mt-5 mb-2">System</p>
                {!! $navLink('Users', 'admin.users.index', '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>') !!}
                {!! $navLink('Seating Areas', 'admin.areas.index', '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>') !!}
            </nav>

            <div class="px-4 py-4 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-2 w-full text-sm text-gray-400 hover:text-white transition px-3 py-2 rounded-lg hover:bg-white/5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm px-8 py-4 flex items-center justify-between z-20 relative">
                <h1 class="text-lg font-semibold text-gray-800">{{ $header ?? 'Admin' }}</h1>
                <div class="flex items-center gap-6">
                    <!-- Notifications Dropdown -->
                    <div class="relative" @click.away="showDropdown = false">
                        <button @click="showDropdown = !showDropdown; if(showDropdown) checkNotifications()"
                            class="relative text-gray-500 hover:text-ethio-dark transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span x-show="unreadCount > 0" x-text="unreadCount"
                                class="absolute -top-1 -right-1 bg-ethio-maroon text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full"
                                x-cloak></span>
                        </button>

                        <div x-show="showDropdown" x-transition x-cloak
                            class="absolute right-0 mt-3 w-80 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-50">
                            <div class="px-4 py-3 border-b flex justify-between items-center bg-gray-50">
                                <h3 class="font-semibold text-gray-800 text-sm">Notifications</h3>
                                <button @click="markAllAsRead" x-show="unreadCount > 0"
                                    class="text-xs text-ethio-maroon hover:underline">Mark all read</button>
                            </div>
                            <div class="max-h-80 overflow-y-auto">
                                <template x-if="recentNotifications.length === 0">
                                    <div class="p-6 text-center text-sm text-gray-500">No recent notifications.</div>
                                </template>
                                <template x-for="notif in recentNotifications" :key="notif.id">
                                    <div class="p-4 border-b hover:bg-gray-50 transition"
                                        :class="notif.is_read ? 'opacity-70' : 'bg-ethio-gold/5'">
                                        <div class="flex justify-between items-start gap-3">
                                            <div class="flex-1">
                                                <p class="text-sm text-gray-800" x-text="notif.message"></p>
                                                <p class="text-xs text-gray-500 mt-1"
                                                    x-text="new Date(notif.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})">
                                                </p>
                                            </div>
                                            <template x-if="!notif.is_read">
                                                <button @click="markAsRead(notif.id)"
                                                    class="text-ethio-green hover:text-green-700" title="Mark as read">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="text-sm text-gray-500 border-l pl-6">{{ Auth::user()->name ?? 'Admin' }}</div>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="px-8 pt-4">
                @if(session('success'))
                    <div
                        class="bg-green-50 border border-green-200 text-green-800 text-sm rounded-lg px-4 py-3 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div
                        class="bg-red-50 border border-red-200 text-red-800 text-sm rounded-lg px-4 py-3 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto px-8 pb-8">
                {{ $slot }}
            </main>

            <!-- Toasts Container -->
            <div class="fixed top-20 right-8 z-50 flex flex-col gap-3">
                <template x-for="toast in toasts" :key="toast.id">
                    <div x-show="true" x-transition:enter="transition ease-out duration-300 transform"
                        x-transition:enter-start="translate-x-full opacity-0"
                        x-transition:enter-end="translate-x-0 opacity-100"
                        x-transition:leave="transition ease-in duration-200 transform"
                        x-transition:leave-start="translate-x-0 opacity-100"
                        x-transition:leave-end="translate-x-full opacity-0"
                        class="bg-white border-l-4 border-ethio-gold shadow-lg rounded-lg p-4 w-80 flex items-start gap-3 pointer-events-auto">
                        <svg class="w-6 h-6 text-ethio-gold flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <div class="flex-1">
                            <h4 class="text-sm font-semibold text-gray-800">New Reservation</h4>
                            <p class="text-sm text-gray-600 mt-0.5" x-text="toast.msg"></p>
                        </div>
                        <button @click="dismissToast(toast.id)" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <script>
        function adminNotifications() {
            return {
                unreadCount: 0,
                recentNotifications: [],
                latestId: {{ \App\Models\Notification::max('id') ?? 0 }},
                showDropdown: false,
                toasts: [],
                init() {
                    this.checkNotifications(); // check immediately
                    setInterval(() => {
                        this.checkNotifications();
                    }, 20000);
                },
                async checkNotifications() {
                    try {
                        const url = `{{ route('admin.notifications.check') }}?last_id=${this.latestId}`;
                        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                        const data = await res.json();

                        this.unreadCount = data.unread_count;
                        this.recentNotifications = data.recent_notifications;

                        if (data.new_notifications && data.new_notifications.length > 0) {
                            data.new_notifications.forEach(n => {
                                this.addToast(n);
                            });
                            this.latestId = Math.max(...data.new_notifications.map(n => n.id));
                        }
                    } catch (e) { }
                },
                addToast(notification) {
                    const toast = { id: Date.now() + Math.random(), msg: notification.message };
                    this.toasts.push(toast);
                    setTimeout(() => {
                        this.dismissToast(toast.id);
                    }, 5000);
                },
                dismissToast(id) {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                },
                async markAsRead(id) {
                    try {
                        await fetch(`{{ url('admin/notifications') }}/${id}/read`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        this.checkNotifications();
                    } catch (e) { }
                },
                async markAllAsRead() {
                    try {
                        await fetch(`{{ route('admin.notifications.readAll') }}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        this.checkNotifications();
                    } catch (e) { }
                }
            }
        }
    </script>
</body>

</html>