<p>{{ app()->getLocale() === 'en' ? 'Hello' : 'Halo' }} {{ $user->name }},</p>
<p>{{ app()->getLocale() === 'en' ? 'Your registration was successful.' : 'Pendaftaran Anda berhasil.' }}</p>
<p>{{ app()->getLocale() === 'en' ? 'Please wait for activation. You will be notified by email once your account is active.' : 'Silahkan menunggu aktivasi! Apabila sudah aktif maka akan diberikan notifikasi melalui email.' }}</p>
