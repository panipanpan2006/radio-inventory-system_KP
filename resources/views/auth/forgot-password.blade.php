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
<body
    class="relative min-h-screen flex items-center justify-center px-4 py-8 bg-center bg-cover bg-no-repeat bg-scroll md:bg-fixed"
    style="background-image: url('{{ asset('Background_JICT.jpg') }}');">
    <div class="absolute inset-0 bg-black/35 pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-md bg-white/95 backdrop-blur rounded-2xl shadow-2xl ring-1 ring-white/10 p-8">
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
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email <span class="text-red-500">*</span>
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <p id="email-required-note" class="mt-1 text-xs text-red-600 hidden">Kolom harus diisi</p>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition flex items-center justify-center">
                {{ session('locale') === 'en' ? 'Send Code' : 'Kirim Kode' }}
            </button>
        </form>
        <div class="mt-5">
            <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center bg-gray-200 text-gray-700 font-semibold py-3 rounded-lg hover:bg-gray-300 transition shadow-md shadow-gray-300/40">
                {{ session('locale') === 'en' ? 'Back to Login' : 'Kembali ke Login' }}
            </a>
        </div>
    </div>

    <script>
        const emailInput = document.getElementById('email');
        const emailRequiredNote = document.getElementById('email-required-note');

        if (emailInput && emailRequiredNote) {
            emailInput.addEventListener('invalid', function () {
                if (emailInput.validity.valueMissing) {
                    emailInput.setCustomValidity('Kolom harus diisi');
                    emailRequiredNote.classList.remove('hidden');
                    return;
                }

                emailInput.setCustomValidity('');
                emailRequiredNote.classList.add('hidden');
            });

            emailInput.addEventListener('input', function () {
                emailInput.setCustomValidity('');
                emailRequiredNote.classList.add('hidden');
            });
        }
    </script>
</body>
</html>
