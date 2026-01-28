<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Radio Inventory - Management System')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 font-sans antialiased">
        <div class="min-h-screen flex flex-col">
            <!-- Navigation -->
            @auth
                <nav class="bg-white border-b border-gray-200 shadow-sm">
                    <div class="px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between items-center h-16">
                            <!-- Logo -->
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-microphone text-white font-bold text-lg"></i>
                                </div>
                                <span class="text-xl font-bold text-gray-900">RIM System</span>
                            </div>

                            <!-- Navigation Links -->
                            <div class="hidden md:flex items-center gap-8">
                                @if(auth()->user()->role->name === 'Admin')
                                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900 transition">
                                        {{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}
                                    </a>
                                    <a href="{{ route('equipment.index') }}" class="text-gray-600 hover:text-gray-900 transition">
                                        {{ session('locale') === 'en' ? 'Equipment' : 'Alat' }}
                                    </a>
                                    <a href="{{ route('users.index') }}" class="text-gray-600 hover:text-gray-900 transition">
                                        {{ session('locale') === 'en' ? 'Users' : 'Pengguna' }}
                                    </a>
                                @elseif(auth()->user()->role->name === 'Manager')
                                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900 transition">
                                        {{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}
                                    </a>
                                    <a href="{{ route('borrowings.index') }}" class="text-gray-600 hover:text-gray-900 transition">
                                        {{ session('locale') === 'en' ? 'Borrowings' : 'Peminjaman' }}
                                    </a>
                                    <a href="{{ route('reports.index') }}" class="text-gray-600 hover:text-gray-900 transition">
                                        {{ session('locale') === 'en' ? 'Reports' : 'Laporan' }}
                                    </a>
                                @elseif(auth()->user()->role->name === 'Petugas')
                                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900 transition">
                                        {{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}
                                    </a>
                                    <a href="{{ route('borrowings.create') }}" class="text-gray-600 hover:text-gray-900 transition">
                                        {{ session('locale') === 'en' ? 'New Borrowing' : 'Peminjaman Baru' }}
                                    </a>
                                    <a href="{{ route('returns.create') }}" class="text-gray-600 hover:text-gray-900 transition">
                                        {{ session('locale') === 'en' ? 'Process Return' : 'Proses Pengembalian' }}
                                    </a>
                                @else
                                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900 transition">
                                        {{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}
                                    </a>
                                @endif
                                <a href="{{ route('reports.index') }}" class="text-gray-600 hover:text-gray-900 transition">
                                    {{ session('locale') === 'en' ? 'Reports' : 'Laporan' }}
                                </a>
                            </div>

                            <!-- User Menu -->
                            <div class="flex items-center gap-4">
                                <div class="relative" id="user-dropdown">
                                    <button class="flex items-center gap-2 px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition" id="user-menu-btn">
                                        <i class="fas fa-user-circle text-xl"></i>
                                        <span class="text-sm font-medium">{{ auth()->user()->name }}</span>
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </button>
                                    <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg hidden transition z-50" id="user-menu">
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 first:rounded-t-lg">
                                            <i class="fas fa-edit mr-2"></i>{{ session('locale') === 'en' ? 'Edit Profile' : 'Edit Profil' }}
                                        </a>
                                        <a href="{{ route('profile.password') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                            <i class="fas fa-key mr-2"></i>{{ session('locale') === 'en' ? 'Change Password' : 'Ganti Password' }}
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

                            <!-- Mobile Menu Button -->
                            <button class="md:hidden text-gray-600 hover:text-gray-900" id="mobile-menu-btn">
                                <i class="fas fa-bars text-xl"></i>
                            </button>
                        </div>

                        <!-- Mobile Menu -->
                        <div class="md:hidden hidden pb-4" id="mobile-menu">
                            @if(auth()->user()->role->name === 'Admin')
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">{{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}</a>
                                <a href="{{ route('equipment.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">{{ session('locale') === 'en' ? 'Equipment' : 'Alat' }}</a>
                                <a href="{{ route('users.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">{{ session('locale') === 'en' ? 'Users' : 'Pengguna' }}</a>
                            @elseif(auth()->user()->role->name === 'Manager')
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">{{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}</a>
                                <a href="{{ route('borrowings.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">{{ session('locale') === 'en' ? 'Borrowings' : 'Peminjaman' }}</a>
                                <a href="{{ route('reports.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">{{ session('locale') === 'en' ? 'Reports' : 'Laporan' }}</a>
                            @elseif(auth()->user()->role->name === 'Petugas')
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">{{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}</a>
                                <a href="{{ route('borrowings.create') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">{{ session('locale') === 'en' ? 'New Borrowing' : 'Peminjaman Baru' }}</a>
                                <a href="{{ route('returns.create') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">{{ session('locale') === 'en' ? 'Process Return' : 'Proses Pengembalian' }}</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">{{ session('locale') === 'en' ? 'Dashboard' : 'Dasbor' }}</a>
                            @endif
                            <a href="{{ route('reports.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">{{ session('locale') === 'en' ? 'Reports' : 'Laporan' }}</a>
                        </div>
                    </div>
                </nav>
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

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
        <script>
            // Setup CSRF token for axios
            axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Mobile menu toggle
            document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
                const menu = document.getElementById('mobile-menu');
                menu?.classList.toggle('hidden');
            });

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
        </script>

        @stack('scripts')
    </body>
</html>
