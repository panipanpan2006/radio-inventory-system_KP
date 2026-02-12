<p>{{ app()->getLocale() === 'en' ? 'Hello' : 'Halo' }} {{ $user->name }},</p>
<p>{{ app()->getLocale() === 'en' ? 'Your account is now active. Please log in to use the system.' : 'Akun Anda sudah aktif. Silakan login untuk menggunakan sistem.' }}</p>
<p>{{ app()->getLocale() === 'en' ? 'Thank you.' : 'Terima kasih.' }}</p>
