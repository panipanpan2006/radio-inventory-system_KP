<p>{{ app()->getLocale() === 'en' ? 'Hello Admin,' : 'Halo Admin,' }}</p>
<p>{{ app()->getLocale() === 'en' ? 'There is a new user registration that requires activation:' : 'Ada pendaftaran pengguna baru yang membutuhkan aktivasi:' }}</p>
<ul>
    <li>{{ app()->getLocale() === 'en' ? 'Name' : 'Nama' }}: {{ $user->name }}</li>
    <li>{{ app()->getLocale() === 'en' ? 'Email' : 'Email' }}: {{ $user->email }}</li>
    <li>NIK: {{ $user->nik }}</li>
</ul>
<p>{{ app()->getLocale() === 'en' ? 'Please activate it through User Management.' : 'Silakan aktifkan melalui Manajemen Pengguna.' }}</p>
