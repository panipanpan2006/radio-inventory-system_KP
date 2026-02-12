<p>{{ app()->getLocale() === 'en' ? 'Hello' : 'Halo' }} {{ $user->name }},</p>
<p>{{ app()->getLocale() === 'en' ? 'We are sorry, your account registration could not be approved.' : 'Mohon maaf, pendaftaran akun Anda tidak dapat disetujui.' }}</p>
<p><strong>{{ app()->getLocale() === 'en' ? 'Reason' : 'Alasan' }}:</strong> {{ $reason }}</p>
<p>{{ app()->getLocale() === 'en' ? 'Please register again with the correct information.' : 'Silakan melakukan pendaftaran ulang dengan data yang sesuai.' }}</p>
<p>{{ app()->getLocale() === 'en' ? 'Thank you.' : 'Terima kasih.' }}</p>
