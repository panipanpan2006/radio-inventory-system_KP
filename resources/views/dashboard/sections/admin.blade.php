<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Peminjaman Terbaru -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-history text-blue-600"></i>{{ session('locale') === 'en' ? 'Recent Borrowings' : 'Peminjaman Terbaru' }}
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment' : 'Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Borrower' : 'Peminjam' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Status' : 'Status' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Date' : 'Tanggal' }}</th>
                    </tr>
                </thead>
                <tbody id="recent-borrowings">
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td colspan="4" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Loading...' : 'Memuat...' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Info Sistem -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-info-circle text-blue-600"></i>{{ session('locale') === 'en' ? 'System Info' : 'Info Sistem' }}
        </h2>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'Active Users' : 'Pengguna Aktif' }}:</span>
                <span class="font-semibold text-gray-900" id="active-users">-</span>
            </div>
            <div class="flex justify-between border-t pt-3">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'Inactive Users' : 'Pengguna Nonaktif' }}:</span>
                <span class="font-semibold text-gray-900" id="inactive-users">-</span>
            </div>
            <div class="flex justify-between border-t pt-3">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'Last Access' : 'Akses Terakhir' }}:</span>
                <span class="font-semibold text-gray-900" id="last-access">-</span>
            </div>
            <div class="flex justify-between border-t pt-3">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'Damaged Equipment' : 'Jumlah Alat Rusak' }}:</span>
                <span class="font-semibold text-gray-900" id="damaged-equipment">-</span>
            </div>
        </div>

        <div class="mt-6 pt-6 border-t space-y-2">
            <a href="{{ route('equipment.index') }}" class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                <i class="fas fa-cog mr-2"></i>{{ session('locale') === 'en' ? 'Manage Equipment' : 'Kelola Alat' }}
            </a>
            <a href="{{ route('users.index') }}" class="block w-full bg-gray-600 text-white text-center py-2 rounded-lg hover:bg-gray-700 transition text-sm font-medium">
                <i class="fas fa-users mr-2"></i>{{ session('locale') === 'en' ? 'Manage Users' : 'Kelola Pengguna' }}
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        axios.get('/web-api/dashboard')
            .then(response => {
                const data = response.data.data;

                // Update system info
                document.getElementById('active-users').textContent = data.active_users || 0;
                document.getElementById('inactive-users').textContent = data.inactive_users || 0;
                const lastAccess = data.last_access_at ? new Date(data.last_access_at).toLocaleString() : '-';
                document.getElementById('last-access').textContent = lastAccess;
                document.getElementById('damaged-equipment').textContent = data.damaged_equipment || 0;

                // Update recent borrowings
                const borrowingsHtml = (data.recent_borrowings || []).map(b => {
                    const statusLabel = b.status === 'returned'
                        ? "{{ session('locale') === 'en' ? 'Returned' : 'Dikembalikan' }}"
                        : "{{ session('locale') === 'en' ? 'Borrowed' : 'Dipinjam' }}";
                    return `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-2 px-3 text-gray-900 font-medium">${b.equipment_name}</td>
                        <td class="py-2 px-3 text-gray-600">${b.borrower_name}</td>
                        <td class="py-2 px-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                ${b.status === 'returned' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}">
                                ${statusLabel}
                            </span>
                        </td>
                        <td class="py-2 px-3 text-gray-600">${new Date(b.created_at).toLocaleDateString()}</td>
                    </tr>
                `}).join('');

                document.getElementById('recent-borrowings').innerHTML = borrowingsHtml ||
                    '<tr class="border-b border-gray-100"><td colspan="4" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'No borrowings yet' : 'Belum ada peminjaman' }}</td></tr>';
            })
            .catch(error => {
                console.error('Failed to load dashboard data:', error);
            });
    });
</script>
