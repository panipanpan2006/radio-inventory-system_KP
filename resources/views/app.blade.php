<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#2563eb">

        <link rel="manifest" href="/manifest.json">
        <link rel="icon" href="/icons/icon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/icons/icon.svg">

        <title>@yield('title', 'Radio Inventory - Management System')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        @php
            $isEn = session('locale') === 'en';
        @endphp
        <div id="app-shell" class="min-h-screen flex flex-col transition-transform duration-300 ease-in-out">
            <!-- Navigation -->
            @auth
                <nav class="app-nav border-b border-gray-200 shadow-sm">
                    <div class="px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between items-center h-16">
                            <!-- Logo -->
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-microphone text-white font-bold text-lg"></i>
                                </div>
                                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-gray-900">
                                    {{ $isEn ? 'Radio Inventory Monitoring System' : 'Sistem Monitoring Inventaris Radio' }}
                                </a>
                            </div>

                            <div class="flex items-center">
                                <button class="text-gray-600 hover:text-gray-900 transition active:scale-95 rounded-lg p-2" id="sidebar-toggle" aria-label="{{ $isEn ? 'Open navigation' : 'Buka navigasi' }}">
                                    <i class="fas fa-bars text-xl"></i>
                                </button>
                            </div>

                        </div>
                    </div>
                </nav>

                <div id="sidebar-overlay" class="fixed inset-0 bg-black/40 opacity-0 pointer-events-none transition-opacity duration-300 z-40"></div>
                <aside id="sidebar" class="app-sidebar fixed inset-y-0 right-0 w-64 shadow-xl translate-x-full transition-transform duration-300 z-50 flex flex-col h-screen">
                    <div class="h-16 px-4 flex items-center gap-3 border-b border-gray-200">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-microphone text-white font-bold text-lg"></i>
                        </div>
                        <span class="text-lg font-bold text-gray-900">{{ $isEn ? 'RIM System' : 'Sistem RIM' }}</span>
                    </div>
                    <div class="p-4 space-y-2 flex-1">
                        @if(auth()->user()->role->name === 'Admin')
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-chart-line"></i>{{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}
                            </a>
                            <a href="{{ route('equipment.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('equipment.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-microphone"></i>{{ session('locale') === 'en' ? 'Equipment' : 'Alat' }}
                            </a>
                            <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-users"></i>{{ session('locale') === 'en' ? 'Users' : 'Pengguna' }}
                            </a>
                            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('reports.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-file-alt"></i>{{ $isEn ? 'History & Reports' : 'Riwayat & Laporan' }}
                            </a>
                            <a href="{{ route('notifications.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('notifications.index') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-bell"></i>{{ session('locale') === 'en' ? 'Notifications' : 'Notifikasi' }}
                            </a>
                        @elseif(auth()->user()->role->name === 'Manager')
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-chart-line"></i>{{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}
                            </a>
                            <a href="{{ route('equipment.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('equipment.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-microphone"></i>{{ session('locale') === 'en' ? 'Equipment' : 'Alat' }}
                            </a>
                            <a href="{{ route('users.activity') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('users.activity') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-users"></i>{{ session('locale') === 'en' ? 'Users' : 'Pengguna' }}
                            </a>
                            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('reports.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-file-alt"></i>{{ $isEn ? 'History & Reports' : 'Riwayat & Laporan' }}
                            </a>
                            <a href="{{ route('notifications.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('notifications.index') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-bell"></i>{{ session('locale') === 'en' ? 'Notifications' : 'Notifikasi' }}
                            </a>
                        @elseif(auth()->user()->role->name === 'Petugas')
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-chart-line"></i>{{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}
                            </a>
                            <details class="group">
                                <summary class="flex items-center gap-3 px-3 py-2 rounded-lg transition cursor-pointer text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-hand-holding"></i>{{ $isEn ? 'Borrowings' : 'Peminjaman' }}
                                    <i class="fas fa-chevron-down ml-auto text-xs group-open:rotate-180 transition"></i>
                                </summary>
                                <div class="ml-7 mt-1 space-y-1">
                                    <a href="{{ route('borrowings.scan') }}" class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('borrowings.scan') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                        <i class="fas fa-qrcode mr-2"></i>{{ $isEn ? 'Scan QR' : 'Scan QR' }}
                                    </a>
                                    <a href="{{ route('borrowings.manual') }}" class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('borrowings.manual') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                        <i class="fas fa-pen-to-square mr-2"></i>{{ $isEn ? 'Manual' : 'Manual' }}
                                    </a>
                                </div>
                            </details>
                            <details class="group">
                                <summary class="flex items-center gap-3 px-3 py-2 rounded-lg transition cursor-pointer text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-check"></i>{{ session('locale') === 'en' ? 'Returns' : 'Pengembalian' }}
                                    <i class="fas fa-chevron-down ml-auto text-xs group-open:rotate-180 transition"></i>
                                </summary>
                                <div class="ml-7 mt-1 space-y-1">
                                    <a href="{{ route('returns.create') }}" class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('returns.create') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                        <i class="fas fa-qrcode mr-2"></i>{{ $isEn ? 'Scan QR' : 'Scan QR' }}
                                    </a>
                                    <a href="{{ route('returns.manual') }}" class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('returns.manual') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                        <i class="fas fa-pen-to-square mr-2"></i>{{ $isEn ? 'Manual' : 'Manual' }}
                                    </a>
                                </div>
                            </details>
                            <a href="{{ route('equipment.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('equipment.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-boxes"></i>{{ $isEn ? 'Equipment Data' : 'Data Alat' }}
                            </a>
                            <a href="{{ route('workers.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('workers.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-users"></i>{{ $isEn ? 'Workers Data' : 'Data Pekerja' }}
                            </a>
                            <a href="{{ route('notifications.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('notifications.index') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-bell"></i>{{ session('locale') === 'en' ? 'Notifications' : 'Notifikasi' }}
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-chart-line"></i>{{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}
                            </a>
                            <a href="{{ route('worker.qr') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('worker.qr') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-qrcode"></i>{{ session('locale') === 'en' ? 'My QR Code' : 'QR Code' }}
                            </a>
                            <a href="{{ route('worker.borrowings.history') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('worker.borrowings.history') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-history"></i>{{ session('locale') === 'en' ? 'Borrowing History' : 'Riwayat Peminjaman' }}
                            </a>
                            <a href="{{ route('notifications.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ request()->routeIs('notifications.index') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                                <i class="fas fa-bell"></i>{{ session('locale') === 'en' ? 'Notifications' : 'Notifikasi' }}
                            </a>
                        @endif
                    </div>
                    <div class="border-t border-gray-200 p-4 bg-white mt-auto sticky bottom-0">
                        <div class="relative" id="user-dropdown">
                            @php
                                $userName = auth()->user()->name ?? 'User';
                                $userInitial = strtoupper(mb_substr($userName, 0, 1));
                            @endphp
                            <button class="flex items-center justify-between w-full gap-2 px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition" id="user-menu-btn">
                                <span class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-full bg-blue-100 overflow-hidden flex items-center justify-center">
                                        @if(auth()->user()->profile_photo_url)
                                            <img src="{{ auth()->user()->profile_photo_url }}" alt="Profile" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-sm font-bold text-blue-600">{{ $userInitial }}</span>
                                        @endif
                                    </span>
                                    <span class="text-sm font-medium">{{ auth()->user()->name }}</span>
                                </span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute left-0 bottom-12 w-full bg-white border border-gray-200 rounded-lg shadow-lg hidden transition z-50" id="user-menu">
                                <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 first:rounded-t-lg">
                                    <i class="fas fa-user mr-2"></i>{{ session('locale') === 'en' ? 'My Profile' : 'Profil Saya' }}
                                </a>
                                <div class="border-t border-gray-200">
                                    <div class="px-4 py-2 text-xs text-gray-500 font-semibold">
                                        <i class="fas fa-language mr-2"></i>{{ session('locale') === 'en' ? 'Language' : 'Bahasa' }}
                                    </div>
                                    <a href="{{ route('change.language', 'id') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 {{ session('locale', 'id') === 'id' ? 'bg-blue-50 text-blue-600' : '' }}">
                                        <i class="fas fa-check mr-2 {{ session('locale', 'id') === 'id' ? '' : 'invisible' }}"></i>Bahasa Indonesia
                                    </a>
                                    <a href="{{ route('change.language', 'en') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 {{ session('locale') === 'en' ? 'bg-blue-50 text-blue-600' : '' }}">
                                        <i class="fas fa-check mr-2 {{ session('locale') === 'en' ? '' : 'invisible' }}"></i>English
                                    </a>
                                </div>
                                <form method="POST" action="{{ route('logout') }}" class="block border-t border-gray-200">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 last:rounded-b-lg">
                                        <i class="fas fa-sign-out-alt mr-2"></i>{{ session('locale') === 'en' ? 'Logout' : 'Keluar' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </aside>
            @endauth

            <!-- Main Content -->
            <main class="flex-1">
                <!-- Flash Messages -->
                @if ($errors->any())
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="flex gap-3">
                                <i class="fas fa-exclamation-circle text-red-600 mt-0.5 flex-shrink-0"></i>
                                <div>
                                    <h3 class="font-semibold text-red-800">Ada Kesalahan</h3>
                                    <ul class="mt-2 text-sm text-red-700">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (session('success'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex gap-3">
                                <i class="fas fa-check-circle text-green-600 mt-0.5 flex-shrink-0"></i>
                                <div>
                                    <p class="font-medium text-green-800">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="flex gap-3">
                                <i class="fas fa-times-circle text-red-600 mt-0.5 flex-shrink-0"></i>
                                <div>
                                    <p class="font-medium text-red-800">{{ session('error') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Page Content -->
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 mt-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <div class="text-center text-gray-600 text-sm">
                        <p>&copy; {{ date('Y') }} Radio Inventory Management System. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </div>

        <div id="realtime-toast-container" class="fixed top-4 right-4 space-y-3 z-50"></div>

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
        <script>
            // Setup CSRF token for axios
            axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Sidebar toggle
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            const appShell = document.getElementById('app-shell');

            function closeSidebar() {
                sidebar?.classList.add('translate-x-full');
                sidebar?.classList.remove('translate-x-0');
                sidebarOverlay?.classList.add('opacity-0', 'pointer-events-none');
                sidebarOverlay?.classList.remove('opacity-100');
                appShell?.classList.remove('translate-x-64');
                sidebarToggle?.classList.remove('text-blue-600', 'bg-blue-50');
            }

            function openSidebar() {
                sidebar?.classList.remove('translate-x-full');
                sidebar?.classList.add('translate-x-0');
                sidebarOverlay?.classList.remove('opacity-0', 'pointer-events-none');
                sidebarOverlay?.classList.add('opacity-100');
                appShell?.classList.remove('translate-x-64');
                sidebarToggle?.classList.add('text-blue-600', 'bg-blue-50');
            }

            sidebarToggle?.addEventListener('click', function() {
                if (sidebar?.classList.contains('translate-x-full')) {
                    openSidebar();
                } else {
                    closeSidebar();
                }
            });

            sidebarOverlay?.addEventListener('click', closeSidebar);

            // User dropdown menu with proper timing
            const userDropdown = document.getElementById('user-dropdown');
            const userMenuBtn = document.getElementById('user-menu-btn');
            const userMenu = document.getElementById('user-menu');
            let dropdownTimeout;

            if (userMenuBtn && userMenu) {
                // Show dropdown on click
                userMenuBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userMenu.classList.toggle('hidden');
                });

                // Keep dropdown open when hovering over it
                userMenu.addEventListener('mouseenter', function() {
                    clearTimeout(dropdownTimeout);
                });

                userMenu.addEventListener('mouseleave', function() {
                    dropdownTimeout = setTimeout(() => {
                        userMenu.classList.add('hidden');
                    }, 300);
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!userDropdown.contains(e.target)) {
                        userMenu.classList.add('hidden');
                    }
                });
            }

            // Auto-hide flash messages after 5 seconds
            setTimeout(() => {
                const alerts = document.querySelectorAll('[role="alert"]');
                alerts.forEach(alert => {
                    alert.style.transition = 'opacity 0.3s ease';
                    setTimeout(() => {
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 300);
                    }, 5000);
                });
            }, 100);

            // Real-time notifications (Admin & Manager)
            const canRealtime = "{{ auth()->check() && in_array(auth()->user()->role->name, ['Admin', 'Manager']) ? '1' : '0' }}" === '1';
            const toastContainer = document.getElementById('realtime-toast-container');
            const seenNotifications = new Set();
            const seenKey = 'realtime_seen_notifications';
            const lastSeenKey = 'realtime_last_seen';
            const pollIntervalMs = 30000;
            let lastSeen = sessionStorage.getItem(lastSeenKey) || '';

            try {
                const stored = JSON.parse(sessionStorage.getItem(seenKey) || '[]');
                stored.forEach(item => seenNotifications.add(item));
            } catch (e) {
                sessionStorage.removeItem(seenKey);
            }

            function showRealtimeToast(item) {
                if (!toastContainer) return;
                const colors = {
                    blue: 'bg-blue-600',
                    green: 'bg-green-600',
                    red: 'bg-red-600',
                    purple: 'bg-purple-600',
                    orange: 'bg-orange-600'
                };
                const toast = document.createElement('div');
                toast.className = `text-white ${colors[item.color] || 'bg-gray-700'} shadow-lg rounded-lg px-4 py-3 flex items-start gap-3 min-w-[260px] max-w-sm cursor-pointer`;
                toast.innerHTML = `
                    <div class="mt-0.5"><i class="fas ${item.icon}"></i></div>
                    <div class="flex-1">
                        <div class="font-semibold">${item.title}</div>
                        <div class="text-sm opacity-90">${item.message}</div>
                    </div>
                    <button type="button" class="ml-2 text-white/80 hover:text-white" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                toastContainer.appendChild(toast);

                const closeToast = () => {
                    toast.style.opacity = '0';
                    toast.style.transition = 'opacity 0.3s ease';
                    setTimeout(() => toast.remove(), 300);
                };

                toast.addEventListener('click', closeToast);
                toast.querySelector('button')?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    closeToast();
                });
                setTimeout(closeToast, 5000);

                if ('Notification' in window && Notification.permission === 'granted') {
                    try {
                        new Notification(item.title || 'Notifikasi', {
                            body: item.message || '',
                            icon: '/icons/icon.svg'
                        });
                    } catch (e) {}
                }
            }

            function normalizeTimestamp(value) {
                if (!value) return null;
                const date = new Date(value);
                if (Number.isNaN(date.getTime())) return null;
                return date.toISOString();
            }

            function updateLastSeen(items) {
                const newest = items
                    .map(item => normalizeTimestamp(item.created_at))
                    .filter(Boolean)
                    .sort()
                    .pop();
                if (newest) {
                    lastSeen = newest;
                    sessionStorage.setItem(lastSeenKey, newest);
                }
            }

            function fetchRealtimeNotifications() {
                if (!canRealtime) return;
                const params = {};
                if (lastSeen) {
                    params.since = lastSeen;
                }
                axios.get('/web-api/notifications', { params })
                    .then(response => {
                        const items = response.data.data || [];
                        if (!lastSeen) {
                            if (items.length) {
                                updateLastSeen(items);
                            } else {
                                lastSeen = new Date().toISOString();
                                sessionStorage.setItem(lastSeenKey, lastSeen);
                            }
                            return;
                        }

                        const freshItems = items.filter(item => {
                            const created = normalizeTimestamp(item.created_at);
                            return created && created > lastSeen;
                        });

                        freshItems.forEach(item => {
                            const key = `${item.type}|${item.created_at}|${item.message}`;
                            if (!seenNotifications.has(key)) {
                                seenNotifications.add(key);
                                showRealtimeToast(item);
                            }
                        });

                        sessionStorage.setItem(seenKey, JSON.stringify(Array.from(seenNotifications)));

                        if (seenNotifications.size > 100) {
                            const keep = Array.from(seenNotifications).slice(-50);
                            seenNotifications.clear();
                            keep.forEach(k => seenNotifications.add(k));
                            sessionStorage.setItem(seenKey, JSON.stringify(Array.from(seenNotifications)));
                        }

                        updateLastSeen(items);
                    })
                    .catch(() => {});
            }

            if (canRealtime) {
                fetchRealtimeNotifications();
                setInterval(fetchRealtimeNotifications, pollIntervalMs);
            }

            if (canRealtime && 'Notification' in window) {
                const permKey = 'notification_permission_requested';
                if (Notification.permission === 'default' && !sessionStorage.getItem(permKey)) {
                    sessionStorage.setItem(permKey, '1');
                    Notification.requestPermission().catch(() => {});
                }
            }

            // Swipe gestures for sidebar (mobile)
            let touchStartX = 0;
            let touchEndX = 0;
            document.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });
            document.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                const diff = touchStartX - touchEndX;
                if (diff > 60 && touchStartX > (window.innerWidth - 40)) {
                    openSidebar();
                }
                if (diff < -60) {
                    closeSidebar();
                }
            }, { passive: true });

            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js').catch(() => {});
                });
            }
        </script>

        @stack('scripts')
    </body>
</html>
