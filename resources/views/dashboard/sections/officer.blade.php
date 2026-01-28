<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- My Recent Transactions -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-user-clock text-blue-600"></i>{{ session('locale') === 'en' ? 'My Recent Transactions' : 'Transaksi Terbaru Saya' }}
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment' : 'Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Type' : 'Tipe' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Status' : 'Status' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Date' : 'Tanggal' }}</th>
                    </tr>
                </thead>
                <tbody id="my-transactions">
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
            <a href="{{ route('borrowings.create') }}" class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                <i class="fas fa-plus mr-2"></i>{{ session('locale') === 'en' ? 'New Borrowing' : 'Peminjaman Baru' }}
            </a>
            <a href="{{ route('returns.create') }}" class="block w-full bg-green-600 text-white text-center py-2 rounded-lg hover:bg-green-700 transition text-sm font-medium">
                <i class="fas fa-check mr-2"></i>{{ session('locale') === 'en' ? 'Process Return' : 'Proses Pengembalian' }}
            </a>
            <a href="{{ route('borrowings.index') }}" class="block w-full bg-purple-600 text-white text-center py-2 rounded-lg hover:bg-purple-700 transition text-sm font-medium">
                <i class="fas fa-history mr-2"></i>{{ session('locale') === 'en' ? 'My Borrowings' : 'Peminjaman Saya' }}
            </a>
        </div>

        <!-- My Stats -->
        <div class="mt-6 pt-6 border-t space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'My Borrowings' : 'Peminjaman Saya' }}:</span>
                <span class="font-semibold text-gray-900" id="my-borrowings">-</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'Pending Returns' : 'Pengembalian Tertunda' }}:</span>
                <span class="font-semibold text-yellow-600" id="my-pending">-</span>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        axios.get('/web-api/dashboard')
            .then(response => {
                const data = response.data.data;

                document.getElementById('my-borrowings').textContent = data.officer_borrowings || 0;
                document.getElementById('my-pending').textContent = data.officer_pending || 0;

                const txHtml = (data.officer_transactions || []).map(tx => `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-2 px-3 text-gray-900 font-medium">${tx.equipment_name}</td>
                        <td class="py-2 px-3"><span class="px-2 py-1 text-xs font-semibold rounded-full
                            ${tx.type === 'borrowing' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'}">${tx.type === 'borrowing' ? '{{ session('locale') === 'en' ? 'Borrowing' : 'Peminjaman' }}' : '{{ session('locale') === 'en' ? 'Return' : 'Pengembalian' }}'}</span></td>
                        <td class="py-2 px-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                ${tx.status === 'returned' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}">${tx.status === 'returned' ? '{{ session('locale') === 'en' ? 'Returned' : 'Dikembalikan' }}' : '{{ session('locale') === 'en' ? 'Borrowed' : 'Dipinjam' }}'}</span>
                        </td>
                        <td class="py-2 px-3 text-gray-600">${new Date(tx.created_at).toLocaleDateString()}</td>
                    </tr>
                `).join('');

                document.getElementById('my-transactions').innerHTML = txHtml ||
                    '<tr class="border-b border-gray-100"><td colspan="4" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'No transactions yet' : 'Belum ada transaksi' }}</td></tr>';
            })
            .catch(error => {
                console.error('Failed to load dashboard data:', error);
            });
    });
</script>
