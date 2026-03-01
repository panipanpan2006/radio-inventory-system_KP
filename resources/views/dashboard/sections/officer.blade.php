<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Peminjaman Hari Ini -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-history text-blue-600"></i>{{ session('locale') === 'en' ? 'Today Borrowings' : 'Peminjaman Hari Ini' }}
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment Codes' : 'Kode Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Borrower Name' : 'Nama Peminjam' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment Condition' : 'Kondisi Alat' }}</th>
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
        const mapConditionLabel = (condition) => {
            const map = {
                borrowed: 'Dipinjam',
                returned: 'Dikembalikan',
                damaged: 'Rusak',
                lost: 'Hilang',
                not_returned: 'Belum Dikembalikan',
            };
            const normalized = String(condition || '').toLowerCase();
            return map[normalized] || condition || '-';
        };

        axios.get('/web-api/dashboard')
            .then(response => {
                const data = response.data.data;

                const rows = (data.officer_today_status || []).map(row => {
                    const timeText = row.borrow_time
                        ? String(row.borrow_time).slice(0, 8)
                        : (row.borrow_date ? new Date(row.borrow_date).toLocaleTimeString(locale, { hour: '2-digit', minute: '2-digit', second: '2-digit' }) : '-');
                    return `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-2 px-3 text-gray-900 font-medium">${row.equipment_codes || '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${row.borrower_name || '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${mapConditionLabel(row.equipment_condition)}</td>
                        <td class="py-2 px-3 text-gray-600">${timeText}</td>
                    </tr>
                `;
                }).join('');

                document.getElementById('officer-status-today').innerHTML = rows ||
                    '<tr class="border-b border-gray-100"><td colspan="4" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'No borrowings today' : 'Belum ada peminjaman hari ini' }}</td></tr>';
            })
            .catch(error => {
                console.error('Failed to load dashboard data:', error);
            });
    });
</script>
