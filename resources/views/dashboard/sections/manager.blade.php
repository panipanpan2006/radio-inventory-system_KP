<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Recent Transactions -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-exchange-alt text-blue-600"></i>{{ session('locale') === 'en' ? 'Recent Transactions' : 'Transaksi Terbaru' }}
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Type' : 'Tipe' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment' : 'Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'User' : 'Pengguna' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Date' : 'Tanggal' }}</th>
                    </tr>
                </thead>
                <tbody id="recent-transactions">
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td colspan="4" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'Loading...' : 'Memuat...' }}</td>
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
            <a href="{{ route('borrowings.index') }}" class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                <i class="fas fa-eye mr-2"></i>{{ session('locale') === 'en' ? 'View All Borrowings' : 'Lihat Semua Peminjaman' }}
            </a>
            <a href="{{ route('returns.index') }}" class="block w-full bg-green-600 text-white text-center py-2 rounded-lg hover:bg-green-700 transition text-sm font-medium">
                <i class="fas fa-undo mr-2"></i>{{ session('locale') === 'en' ? 'View Returns' : 'Lihat Pengembalian' }}
            </a>
            <a href="{{ route('reports.index') }}" class="block w-full bg-purple-600 text-white text-center py-2 rounded-lg hover:bg-purple-700 transition text-sm font-medium">
                <i class="fas fa-file-alt mr-2"></i>{{ session('locale') === 'en' ? 'View Reports' : 'Lihat Laporan' }}
            </a>
            <a href="{{ route('audit-logs.index') }}" class="block w-full bg-gray-600 text-white text-center py-2 rounded-lg hover:bg-gray-700 transition text-sm font-medium">
                <i class="fas fa-history mr-2"></i>{{ session('locale') === 'en' ? 'Audit Logs' : 'Log Audit' }}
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

                const txHtml = (data.recent_transactions || []).map(tx => `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-2 px-3"><span class="px-2 py-1 text-xs font-semibold rounded-full
                            ${tx.type === 'borrowing' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'}">${tx.type === 'borrowing' ? '{{ session('locale') === 'en' ? 'Borrowing' : 'Peminjaman' }}' : '{{ session('locale') === 'en' ? 'Return' : 'Pengembalian' }}'}</span></td>
                        <td class="py-2 px-3 text-gray-900 font-medium">${tx.equipment_name}</td>
                        <td class="py-2 px-3 text-gray-600">${tx.user_name}</td>
                        <td class="py-2 px-3 text-gray-600">${new Date(tx.created_at).toLocaleDateString()}</td>
                    </tr>
                `).join('');

                document.getElementById('recent-transactions').innerHTML = txHtml ||
                    '<tr class="border-b border-gray-100"><td colspan="4" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'No transactions yet' : 'Belum ada transaksi' }}</td></tr>';
            })
            .catch(error => {
                console.error('Failed to load dashboard data:', error);
            });
    });
</script>
