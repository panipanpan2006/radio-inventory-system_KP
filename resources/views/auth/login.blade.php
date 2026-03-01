<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ session('locale') === 'en' ? 'Login - Radio Inventory System' : 'Masuk - Sistem Inventaris Radio' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="relative min-h-screen flex items-center justify-center px-4 py-8 bg-center bg-cover bg-no-repeat bg-scroll md:bg-fixed"
    style="background-image: url('{{ asset('Background_JICT.jpg') }}');"
>
    <div class="absolute inset-0 bg-black/35 pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-3xl bg-white/95 backdrop-blur rounded-2xl shadow-2xl ring-1 ring-white/10 overflow-hidden grid md:grid-cols-2">
        <!-- Left: Login -->
        <div class="p-6 md:p-8">
            <!-- Title Section -->
            <div class="text-center mb-6">
                <h1 class="text-xl font-bold text-gray-900 mb-1">{{ session('locale') === 'en' ? 'Radio Inventory' : 'Inventaris Radio' }}</h1>
                <p class="text-gray-600 text-sm">{{ session('locale') === 'en' ? 'Monitoring System' : 'Sistem Monitoring' }}</p>
            </div>

            <!-- Login Form -->
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
                    <div class="flex gap-3">
                        <i class="fas fa-check-circle text-green-600 mt-0.5 shrink-0"></i>
                        <div class="text-xs text-green-800">
                            {{ session('success') }}
                        </div>
                    </div>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
                    <div class="flex gap-3">
                        <i class="fas fa-exclamation-circle text-red-600 mt-0.5 shrink-0"></i>
                        <div>
                            <h3 class="font-semibold text-red-800 mb-1 text-sm">{{ session('locale') === 'en' ? 'Login Failed' : 'Login Gagal' }}</h3>
                            <ul class="text-xs text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-2"></i>{{ session('locale') === 'en' ? 'Email Address' : 'Alamat Email' }}
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full px-4 py-3 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"
                        placeholder="{{ session('locale') === 'en' ? 'you@example.com' : 'anda@email.com' }}"
                    >
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2"></i>{{ session('locale') === 'en' ? 'Password' : 'Kata Sandi' }}
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            class="auth-password-input w-full px-4 py-3 pr-12 border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"
                            placeholder="{{ session('locale') === 'en' ? 'Enter your password' : 'Masukkan kata sandi' }}"
                        >
                        <button type="button" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700" id="toggle-password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        class="w-4 h-4 text-indigo-600 rounded focus:ring-2 focus:ring-indigo-500"
                    >
                    <label for="remember" class="text-sm text-gray-600">
                        {{ session('locale') === 'en' ? 'Remember me' : 'Ingat saya' }}
                    </label>
                    </div>
                    <a href="{{ route('password.forgot') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium underline">
                        {{ session('locale') === 'en' ? 'Forgot your password?' : 'Lupa kata sandi anda?' }}
                    </a>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-linear-to-r from-indigo-600 to-sky-600 text-white font-semibold py-3 rounded-lg hover:from-indigo-700 hover:to-sky-700 transition flex items-center justify-center gap-2"
                >
                    <i class="fas fa-walkie-talkie text-sm shrink-0"></i>
                    {{ session('locale') === 'en' ? 'Login' : 'Masuk' }}
                </button>
            </form>

        </div>

        <!-- Right: Panel -->
        <div class="bg-linear-to-br from-indigo-600 via-sky-600 to-emerald-500 text-white p-8 flex flex-col justify-center items-center text-center">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center shadow-lg mb-4 ring-1 ring-white/20">
                <i class="fas fa-walkie-talkie text-white text-2xl"></i>
            </div>
            <h2 class="text-2xl font-bold mb-3">{{ session('locale') === 'en' ? 'Hello, Friend!' : 'Halo, Teman!' }}</h2>
            <p class="text-white/85 mb-6 text-sm">
                {{ session('locale') === 'en' ? 'Register now and start using the radio inventory service' : 'Daftarkan diri Anda dan mulai gunakan layanan inventaris radio' }}
            </p>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-6 py-2 bg-white text-indigo-700 rounded-lg font-semibold hover:bg-white/90 text-sm">
                <i class="fas fa-walkie-talkie text-sm shrink-0"></i>
                {{ session('locale') === 'en' ? 'Sign Up' : 'Daftar' }}
            </a>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('toggle-password').addEventListener('click', function() {
            const input = document.getElementById('password');
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>
