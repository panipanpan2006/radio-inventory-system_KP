<p>{{ app()->getLocale() === 'en' ? 'Hello,' : 'Halo,' }}</p>
<p>{{ app()->getLocale() === 'en' ? 'Here is your password reset code:' : 'Berikut kode reset password Anda:' }}</p>
<h2 style="letter-spacing: 2px;">{{ $code }}</h2>
<p>{{ app()->getLocale() === 'en' ? 'This code is valid for 10 minutes.' : 'Kode berlaku selama 10 menit.' }}</p>
<p>{{ app()->getLocale() === 'en' ? 'If you did not request a password reset, please ignore this email.' : 'Jika Anda tidak meminta reset password, abaikan email ini.' }}</p>
