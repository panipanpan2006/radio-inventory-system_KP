<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Peminjaman Hari Ini -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-history text-blue-600"></i>{{ session('locale') === 'en' ? 'Today Borrowings' : 'Peminjaman Hari Ini' }}
        </h2>
        <div class="overflow-x-auto max-h-80 overflow-y-auto pr-2">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment Codes' : 'Kode Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Borrower' : 'Peminjam' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Equipment Condition' : 'Kondisi Alat' }}</th>
                        <th class="text-left py-2 px-3 text-gray-600 font-medium">{{ session('locale') === 'en' ? 'Time' : 'Waktu' }}</th>
                    </tr>
                </thead>
                <tbody id="today-borrowings">
                    @php
                        $todayBorrowings = $dashboardData['today_borrowings'] ?? [];
                    @endphp
                    @if(!empty($todayBorrowings))
                        @foreach($todayBorrowings as $row)
                            @php
                                $borrowTime = !empty($row['borrow_time'])
                                    ? substr((string) $row['borrow_time'], 0, 8)
                                    : (!empty($row['borrow_date']) ? \Carbon\Carbon::parse($row['borrow_date'])->format('H:i:s') : '-');
                                $conditionMap = [
                                    'borrowed' => 'Dipinjam',
                                    'returned' => 'Dikembalikan',
                                    'damaged' => 'Rusak',
                                    'lost' => 'Hilang',
                                    'not_returned' => 'Belum Dikembalikan',
                                ];
                                $conditionKey = strtolower((string) ($row['equipment_condition'] ?? ''));
                                $conditionLabel = $conditionMap[$conditionKey] ?? ($row['equipment_condition'] ?? '-');
                            @endphp
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-2 px-3 text-gray-900 font-medium">{{ $row['equipment_codes'] ?? '-' }}</td>
                                <td class="py-2 px-3 text-gray-600">{{ $row['borrower_name'] ?? '-' }}</td>
                                <td class="py-2 px-3 text-gray-600">{{ $conditionLabel }}</td>
                                <td class="py-2 px-3 text-gray-600">{{ $borrowTime }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td colspan="4" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'No borrowings today' : 'Belum ada peminjaman hari ini' }}</td>
                        </tr>
                    @endif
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
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'Active Workers' : 'Pekerja Aktif' }}:</span>
                <span class="font-semibold text-gray-900" id="active-workers">{{ $dashboardData['active_worker_borrowers'] ?? 0 }}</span>
            </div>
            <div class="flex justify-between border-t pt-3">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'All Officers' : 'Jumlah Petugas' }}:</span>
                <span class="font-semibold text-gray-900" id="active-officers">{{ $dashboardData['active_officers_online'] ?? 0 }}</span>
            </div>
            <div class="flex justify-between border-t pt-3">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'Maintenance Equipment' : 'Jumlah Alat Perawatan' }}:</span>
                <span class="font-semibold text-gray-900" id="maintenance-equipment-count">{{ $dashboardData['maintenance_equipment'] ?? ($dashboardData['summary']['maintenance_equipment'] ?? 0) }}</span>
            </div>
            <div class="flex justify-between border-t pt-3">
                <span class="text-gray-600">{{ session('locale') === 'en' ? 'Lost Equipment' : 'Jumlah Alat Hilang' }}:</span>
                <span class="font-semibold text-gray-900" id="lost-equipment-count">{{ $dashboardData['lost_equipment'] ?? ($dashboardData['summary']['lost_equipment'] ?? 0) }}</span>
            </div>
        </div>

        <div class="mt-6 pt-6 border-t space-y-2">
            <a href="{{ route('equipment.index') }}" class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                <i class="fas fa-cog mr-2"></i>{{ session('locale') === 'en' ? 'Manage Equipment' : 'Kelola Alat' }}
            </a>
            <a href="{{ route('users.activity') }}" class="block w-full bg-gray-600 text-white text-center py-2 rounded-lg hover:bg-gray-700 transition text-sm font-medium">
                <i class="fas fa-users mr-2"></i>{{ session('locale') === 'en' ? 'User Activity' : 'Aktivitas Pengguna' }}
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const locale = "{{ session('locale') === 'en' ? 'en-US' : 'id-ID' }}";
        const refreshIntervalMs = 30000;
        const renderDashboard = (data = {}) => {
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

            // Update system info
            document.getElementById('active-workers').textContent = data.active_worker_borrowers ?? 0;
            document.getElementById('active-officers').textContent = data.active_officers_online ?? 0;
            document.getElementById('maintenance-equipment-count').textContent = data.maintenance_equipment ?? data.summary?.maintenance_equipment ?? 0;
            document.getElementById('lost-equipment-count').textContent = data.lost_equipment ?? data.summary?.lost_equipment ?? 0;

            // Update today borrowings
            const borrowingsHtml = (data.today_borrowings || []).map(b => {
                const timeText = b.borrow_time
                    ? String(b.borrow_time).slice(0, 8)
                    : (b.borrow_date ? new Date(b.borrow_date).toLocaleTimeString(locale, { hour: '2-digit', minute: '2-digit', second: '2-digit' }) : '-');

                return `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-2 px-3 text-gray-900 font-medium">${b.equipment_codes || '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${b.borrower_name || '-'}</td>
                        <td class="py-2 px-3 text-gray-600">${mapConditionLabel(b.equipment_condition)}</td>
                        <td class="py-2 px-3 text-gray-600">${timeText}</td>
                    </tr>
                `;
            }).join('');

            document.getElementById('today-borrowings').innerHTML = borrowingsHtml ||
                '<tr class="border-b border-gray-100"><td colspan="4" class="py-4 px-3 text-center text-gray-500">{{ session('locale') === 'en' ? 'No borrowings today' : 'Belum ada peminjaman hari ini' }}</td></tr>';
        };

        const fetchDashboard = () => {
            axios.get('/web-api/dashboard')
                .then(response => {
                    renderDashboard(response.data.data || {});
                })
                .catch(error => {
                    console.error('Failed to load dashboard data:', error);
                });
        };

        fetchDashboard();
        setInterval(fetchDashboard, refreshIntervalMs);
    });
</script>
