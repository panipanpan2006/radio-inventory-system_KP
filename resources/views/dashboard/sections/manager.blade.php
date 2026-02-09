<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Return History -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-undo text-blue-600"></i>{{ session('locale') === 'en' ? 'Return History' : 'Riwayat Pengembalian' }}
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Name' : 'Nama' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment Code' : 'Kode Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Type' : 'Tipe Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Status' : 'Status Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Date' : 'Tanggal' }}</th>
                    </tr>
                </thead>
                <tbody id="recent-returns">
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td colspan="5" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Loading...' : 'Memuat...' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Manager Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-tasks text-blue-600"></i>{{ session('locale') === 'en' ? 'Quick Actions' : 'Aksi Cepat' }}
        </h2>
        <div class="space-y-2">
            <a href="{{ route('equipment.index') }}" class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                <i class="fas fa-cogs mr-2"></i>{{ session('locale') === 'en' ? 'Equipment Management' : 'Manajemen Alat' }}
            </a>
            <a href="{{ route('users.activity') }}" class="block w-full bg-emerald-600 text-white text-center py-2 rounded-lg hover:bg-emerald-700 transition text-sm font-medium">
                <i class="fas fa-users mr-2"></i>{{ session('locale') === 'en' ? 'User Activity' : 'Aktivitas Pengguna' }}
            </a>
            <a href="{{ route('reports.index') }}" class="block w-full bg-purple-600 text-white text-center py-2 rounded-lg hover:bg-purple-700 transition text-sm font-medium">
                <i class="fas fa-file-alt mr-2"></i>{{ session('locale') === 'en' ? 'Create Report' : 'Membuat Laporan' }}
            </a>
        </div>

        <!-- Summary Stats -->
        <div class="mt-6 pt-6 border-t space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'Pending Returns' : 'Pengembalian Tertunda' }}:</span>
                <span class="font-semibold text-red-600" id="pending-returns">-</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'This Month' : 'Bulan Ini' }}:</span>
                <span class="font-semibold text-gray-900" id="this-month-transactions">-</span>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        axios.get('/web-api/dashboard')
            .then(response => {
                const data = response.data.data;

                document.getElementById('pending-returns').textContent = data.pending_returns || 0;
                document.getElementById('this-month-transactions').textContent = data.this_month_transactions || 0;

                const returnHtml = (data.recent_returns || []).map(item => `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-2 px-3 text-gray-900 font-medium">${item.borrower_name || '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${item.equipment_codes || '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${item.equipment_types || '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${item.equipment_conditions || '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${item.return_date ? new Date(item.return_date).toLocaleDateString() : '-'}</td>
                    </tr>
                `).join('');

                document.getElementById('recent-returns').innerHTML = returnHtml ||
                    '<tr class="border-b border-gray-100"><td colspan="5" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'No returns yet' : 'Belum ada pengembalian' }}</td></tr>';
            })
            .catch(error => {
                console.error('Failed to load dashboard data:', error);
            });
    });
</script>
