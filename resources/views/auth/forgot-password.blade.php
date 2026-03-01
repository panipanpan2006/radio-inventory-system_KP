<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ session('locale') === 'en' ? 'Forgot Password' : 'Lupa Kata Sandi' }} - Radio Inventory</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-linear-to-br from-blue-600 to-blue-800 min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">
            {{ session('locale') === 'en' ? 'Forgot Password' : 'Lupa Kata Sandi' }}
        </h1>
        <p class="text-gray-600 text-sm mb-6">
            {{ session('locale') === 'en' ? 'Enter your email to receive a reset code.' : 'Masukkan email untuk menerima kode reset.' }}
        </p>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <ul class="text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.forgot.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition flex items-center justify-center gap-2">
                <i class="fas fa-walkie-talkie text-sm shrink-0"></i>
                {{ session('locale') === 'en' ? 'Send Code' : 'Kirim Kode' }}
            </button>
        </form>

        <div class="text-sm text-center text-gray-600 mt-4">
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium inline-flex items-center gap-1.5">
                <i class="fas fa-walkie-talkie text-[11px] shrink-0"></i>
                {{ session('locale') === 'en' ? 'Back to Login' : 'Kembali ke Login' }}
            </a>
        </div>
    </div>
</body>
</html>
