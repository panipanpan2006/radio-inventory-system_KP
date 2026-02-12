<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Status Alat (Hari Ini) -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-clipboard-list text-blue-600"></i>{{ session('locale') === 'en' ? 'Equipment Status (Today)' : 'Status Alat (hari ini)' }}
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment Code' : 'Kode Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment Type' : 'Tipe Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment Status' : 'Status Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Time' : 'Waktu' }}</th>
                    </tr>
                </thead>
                <tbody id="officer-status-today">
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td colspan="4" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Loading...' : 'Memuat...' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Officer Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-arrow-right text-blue-600"></i>{{ session('locale') === 'en' ? 'Quick Actions' : 'Aksi Cepat' }}
        </h2>
        <div class="space-y-2">
            <a href="{{ route('borrowings.scan') }}" class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                <i class="fas fa-plus mr-2"></i>{{ session('locale') === 'en' ? 'New Borrowing' : 'Peminjaman Baru' }}
            </a>
            <a href="{{ route('returns.create') }}" class="block w-full bg-green-600 text-white text-center py-2 rounded-lg hover:bg-green-700 transition text-sm font-medium">
                <i class="fas fa-check mr-2"></i>{{ session('locale') === 'en' ? 'Process Return' : 'Proses Pengembalian' }}
            </a>
            <a href="{{ route('equipment.index') }}" class="block w-full bg-purple-600 text-white text-center py-2 rounded-lg hover:bg-purple-700 transition text-sm font-medium">
                <i class="fas fa-boxes mr-2"></i>{{ session('locale') === 'en' ? 'Equipment Data' : 'Data Alat' }}
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const locale = "{{ session('locale') === 'en' ? 'en-US' : 'id-ID' }}";
        axios.get('/web-api/dashboard')
            .then(response => {
                const data = response.data.data;

                const rows = (data.officer_today_status || []).map(row => {
                    const timeText = row.borrow_time ? new Date(row.borrow_time).toLocaleTimeString(locale) : '-';
                    return `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-2 px-3 text-gray-900 font-medium">${row.equipment_code || '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${row.equipment_type || '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${row.status || '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${timeText}</td>
                    </tr>
                `;
                }).join('');

                document.getElementById('officer-status-today').innerHTML = rows ||
                    '<tr class="border-b border-gray-100"><td colspan="4" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'No data yet today' : 'Belum ada data hari ini' }}</td></tr>';
            })
            .catch(error => {
                console.error('Failed to load dashboard data:', error);
            });
    });
</script>
