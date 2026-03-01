<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ session('locale') === 'en' ? 'Register - Radio Inventory System' : 'Daftar - Radio Inventory System' }}</title>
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

    <div class="relative z-10 w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden grid md:grid-cols-2">
        <!-- Left: Form -->
        <div class="p-6 md:p-8">
            <div class="mb-4">
                <h1 class="text-xl font-bold text-gray-900">
                    {{ session('locale') === 'en' ? 'Sign Up' : 'Daftar Akun' }}
                </h1>
                <p class="text-gray-600 text-xs">
                    {{ session('locale') === 'en' ? 'Create your account to access the system' : 'Buat akun untuk mengakses sistem' }}
                </p>
            </div>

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
                            <h3 class="font-semibold text-red-800 mb-1 text-sm">
                                {{ session('locale') === 'en' ? 'Registration Failed' : 'Pendaftaran Gagal' }}
                            </h3>
                            <ul class="text-xs text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ session('locale') === 'en' ? 'Full Name' : 'Nama Lengkap' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        NIK <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nik" value="{{ old('nik') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ session('locale') === 'en' ? 'Email Address' : 'Alamat Email' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ session('locale') === 'en' ? 'Phone Number' : 'Nomor Telepon' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ session('locale') === 'en' ? 'Password' : 'Kata Sandi' }} <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                            class="w-full px-4 py-2 pr-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <button type="button" id="toggle-password"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700"
                            aria-label="Toggle password visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">{{ session('locale') === 'en' ? 'Minimum 8 characters' : 'Minimal 8 karakter' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ session('locale') === 'en' ? 'Confirm Password' : 'Konfirmasi Kata Sandi' }} <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="password-confirmation" name="password_confirmation" required
                            class="w-full px-4 py-2 pr-11 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <button type="button" id="toggle-password-confirmation"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700"
                            aria-label="Toggle password confirmation visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition flex items-center justify-center gap-2">
                    <i class="fas fa-walkie-talkie text-sm shrink-0"></i>
                    {{ session('locale') === 'en' ? 'Sign Up' : 'Daftar' }}
                </button>

                <div class="text-sm text-center text-gray-600">
                    {{ session('locale') === 'en' ? 'Already have an account?' : 'Sudah punya akun?' }}
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium inline-flex items-center gap-1.5">
                        <i class="fas fa-walkie-talkie text-[11px] shrink-0"></i>
                        {{ session('locale') === 'en' ? 'Login' : 'Masuk' }}
                    </a>
                </div>
            </form>
        </div>

        <!-- Right: Panel -->
        <div class="bg-linear-to-br from-indigo-600 via-sky-600 to-emerald-500 text-white p-8 flex flex-col justify-center items-center text-center">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center shadow-lg mb-4 ring-1 ring-white/20">
                <i class="fas fa-walkie-talkie text-white text-2xl"></i>
            </div>
            <h2 class="text-2xl font-bold mb-3">{{ session('locale') === 'en' ? 'Hello, Friend!' : 'Halo, Teman!' }}</h2>
            <p class="text-white/85 mb-6 text-sm">
                {{ session('locale') === 'en' ? 'Already have an account? Sign in to access the system' : 'Sudah punya akun? Masuk untuk mengakses sistem' }}
            </p>
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-6 py-2 bg-white text-indigo-700 rounded-lg font-semibold hover:bg-white/90 text-sm">
                <i class="fas fa-walkie-talkie text-sm shrink-0"></i>
                {{ session('locale') === 'en' ? 'Sign In' : 'Masuk' }}
            </a>
        </div>
    </div>

    <script>
        const setupPasswordToggle = (inputId, buttonId) => {
            const input = document.getElementById(inputId);
            const button = document.getElementById(buttonId);

            if (!input || !button) return;

            const icon = button.querySelector('i');

            button.addEventListener('click', () => {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';

                if (icon) {
                    icon.classList.toggle('fa-eye', !isPassword);
                    icon.classList.toggle('fa-eye-slash', isPassword);
                }
            });
        };

        setupPasswordToggle('password', 'toggle-password');
        setupPasswordToggle('password-confirmation', 'toggle-password-confirmation');
    </script>
</body>
</html>
