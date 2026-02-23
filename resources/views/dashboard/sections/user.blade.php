<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- My Equipment -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-briefcase text-blue-600"></i>{{ session('locale') === 'en' ? 'My Borrowed Equipment' : 'Alat yang Saya Pinjam' }}
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment Code' : 'Kode Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment Type' : 'Tipe Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Borrowed At' : 'Tanggal Pinjam' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment Status' : 'Status Alat' }}</th>
                    </tr>
                </thead>
                <tbody id="my-equipment">
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td colspan="4" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Loading...' : 'Memuat...' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Info Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-clipboard-list text-blue-600"></i>{{ session('locale') === 'en' ? 'Your Info' : 'Info Anda' }}
        </h2>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'User' : 'Pengguna' }}:</span>
                <span class="font-semibold text-gray-900">{{ auth()->user()->name }}</span>
            </div>
            <div class="flex justify-between border-t pt-3">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'Email' : 'Email' }}:</span>
                <span class="font-semibold text-gray-900">{{ auth()->user()->email }}</span>
            </div>
            <div class="flex justify-between border-t pt-3">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'Role' : 'Peran' }}:</span>
                <span class="font-semibold text-gray-900">{{ auth()->user()->role->name }}</span>
            </div>
            <div class="flex justify-between border-t pt-3">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'Status' : 'Status' }}:</span>
                <span class="font-semibold {{ auth()->user()->is_active ? 'text-green-600' : 'text-red-600' }}">
                    {{ auth()->user()->is_active ? (session('locale') === 'en' ? 'Active' : 'Aktif') : (session('locale') === 'en' ? 'Inactive' : 'Nonaktif') }}
                </span>
            </div>
        </div>

        <div class="mt-6 pt-6 border-t space-y-2">
            <a href="{{ route('profile.edit') }}" class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                <i class="fas fa-edit mr-2"></i>{{ session('locale') === 'en' ? 'Edit Profile' : 'Edit Profil' }}
            </a>
            <a href="{{ route('worker.borrowings.history') }}" class="block w-full bg-gray-600 text-white text-center py-2 rounded-lg hover:bg-gray-700 transition text-sm font-medium">
                <i class="fas fa-history mr-2"></i>{{ session('locale') === 'en' ? 'Borrowing History' : 'Riwayat Peminjaman' }}
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const locale = "{{ session('locale') === 'en' ? 'en-US' : 'id-ID' }}";

        function formatBorrowDateTime(dateValue, timeValue) {
            if (!dateValue) return '-';

            const date = new Date(dateValue);
            const datePart = Number.isNaN(date.getTime())
                ? dateValue
                : date.toLocaleDateString(locale);

            const timePart = timeValue
                ? String(timeValue).slice(0, 8).replace(/:/g, '.')
                : '-';

            return `${datePart}, ${timePart}`;
        }

        axios.get('/web-api/dashboard')
            .then(response => {
                const data = response.data.data || {};
                const rows = data.worker_today_borrowings || [];
                const eqHtml = rows.map(eq => {
                    const statusText = eq.status === 'returned'
                        ? '{{ session('locale') === 'en' ? 'Returned' : 'Dikembalikan' }}'
                        : '{{ session('locale') === 'en' ? 'Borrowed' : 'Dipinjam' }}';
                    const statusClass = eq.status === 'returned'
                        ? 'bg-green-100 text-green-800'
                        : 'bg-yellow-100 text-yellow-800';
                    const dateText = formatBorrowDateTime(eq.borrow_date, eq.borrow_time);
                    return `
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-2 px-3 text-gray-900 font-medium">${eq.equipment_code || '-'}</td>
                            <td class="py-2 px-3 text-gray-600">${eq.equipment_type || '-'}</td>
                            <td class="py-2 px-3 text-gray-600">${dateText}</td>
                            <td class="py-2 px-3">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full ${statusClass}">${statusText}</span>
                            </td>
                        </tr>
                    `;
                }).join('');

                document.getElementById('my-equipment').innerHTML = eqHtml ||
                    '<tr class="border-b border-gray-100"><td colspan="4" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'No borrowings yet' : 'Belum melakukan peminjaman' }}</td></tr>';
            })
            .catch(error => {
                console.error('Failed to load dashboard data:', error);
            });
    });
</script>
