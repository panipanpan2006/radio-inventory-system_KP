<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Radio Inventory System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-600 to-blue-800 min-h-screen flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-3xl bg-white rounded-2xl shadow-2xl overflow-hidden grid md:grid-cols-2">
        <!-- Left: Login -->
        <div class="p-6 md:p-8">
            <!-- Title Section -->
            <div class="text-center mb-6">
                <h1 class="text-xl font-bold text-gray-900 mb-1">Radio Inventory</h1>
                <p class="text-gray-600 text-sm">{{ session('locale') === 'en' ? 'Monitoring System' : 'Sistem Monitoring' }}</p>
            </div>

            <!-- Login Form -->
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
                    <div class="flex gap-3">
                        <i class="fas fa-check-circle text-green-600 mt-0.5 flex-shrink-0"></i>
                        <div class="text-xs text-green-800">
                            {{ session('success') }}
                        </div>
                    </div>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
                    <div class="flex gap-3">
                        <i class="fas fa-exclamation-circle text-red-600 mt-0.5 flex-shrink-0"></i>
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
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('email') border-red-500 @enderror"
                        placeholder="your@email.com"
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
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('password') border-red-500 @enderror"
                            placeholder="{{ session('locale') === 'en' ? 'Enter your password' : 'Masukkan kata sandi' }}"
                        >
                        <button type="button" class="absolute right-3 top-3 text-gray-500 hover:text-gray-700" id="toggle-password">
                            <i class="fas fa-eye"></i>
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
                        class="w-4 h-4 text-blue-600 rounded focus:ring-2 focus:ring-blue-500"
                    >
                    <label for="remember" class="text-sm text-gray-600">
                        {{ session('locale') === 'en' ? 'Remember me' : 'Ingat saya' }}
                    </label>
                    </div>
                    <a href="{{ route('password.forgot') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium underline">
                        {{ session('locale') === 'en' ? 'Forgot your password?' : 'Lupa kata sandi anda?' }}
                    </a>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition flex items-center justify-center gap-2"
                >
                    <i class="fas fa-sign-in-alt"></i>
                    {{ session('locale') === 'en' ? 'Login' : 'Masuk' }}
                </button>
            </form>

        </div>

        <!-- Right: Panel -->
        <div class="bg-blue-600 text-white p-8 flex flex-col justify-center items-center text-center">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center shadow-lg mb-4">
                <i class="fas fa-microphone text-white text-2xl"></i>
            </div>
            <h2 class="text-2xl font-bold mb-3">{{ session('locale') === 'en' ? 'Hello, Friend!' : 'Halo, Teman!' }}</h2>
            <p class="text-blue-100 mb-6 text-sm">
                {{ session('locale') === 'en' ? 'Register now and start using the Radio storage service' : 'Daftarkan diri anda dan mulai gunakan layanan penyimpanan Radio segera' }}
            </p>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-2 bg-white text-blue-600 rounded-lg font-semibold hover:bg-blue-50 text-sm">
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
