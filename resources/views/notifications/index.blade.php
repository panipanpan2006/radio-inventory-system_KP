@extends('app')

@section('title', session('locale') === 'en' ? 'Notifications - Radio Inventory' : 'Notifikasi - Radio Inventory')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-bell mr-3 text-blue-600"></i>{{ session('locale') === 'en' ? 'Notifications' : 'Notifikasi' }}
        </h1>
        <p class="text-gray-600 mt-2">{{ session('locale') === 'en' ? 'Real-time activity updates' : 'Pembaruan aktivitas secara real-time' }}</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div id="notification-list" class="space-y-4"></div>
        <div id="notification-pagination" class="mt-6 flex justify-center gap-2"></div>
    </div>
</div>

<script>
    const notificationList = document.getElementById('notification-list');
    const paginationContainer = document.getElementById('notification-pagination');
    const perPage = 10;
    let currentPage = 1;
    let allNotifications = [];
    const notificationLocale = "{{ session('locale') === 'en' ? 'en-US' : 'id-ID' }}";

    function formatDateTime(value) {
        if (!value) return '-';
        const date = new Date(value);
        return date.toLocaleString(notificationLocale);
    }

    function renderNotifications(items) {
        if (!items.length) {
            notificationList.innerHTML = `
                <div class="text-center text-gray-500 py-8">
                    <i class="fas fa-bell-slash text-3xl mb-3"></i>
                    <div>{{ session('locale') === 'en' ? 'No notifications yet' : 'Belum ada notifikasi' }}</div>
                </div>
            `;
            return;
        }

        const colorMap = {
            blue: 'bg-blue-100 text-blue-600',
            green: 'bg-green-100 text-green-600',
            red: 'bg-red-100 text-red-600',
            purple: 'bg-purple-100 text-purple-600',
            orange: 'bg-orange-100 text-orange-600'
        };

        notificationList.innerHTML = items.map(item => `
            <div class="border border-gray-200 rounded-lg p-4 flex items-start gap-4">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center ${colorMap[item.color] || 'bg-gray-100 text-gray-600'}">
                    <i class="fas ${item.icon}"></i>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="font-semibold text-gray-900">${item.title}</h3>
                        <span class="text-xs text-gray-500">${formatDateTime(item.created_at)}</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">${item.message}</p>
                </div>
            </div>
        `).join('');
    }

    function renderPagination() {
        const totalPages = Math.max(1, Math.ceil(allNotifications.length / perPage));
        if (totalPages <= 1) {
            paginationContainer.innerHTML = '';
            return;
        }

        let html = '';
        if (currentPage > 1) {
            html += `<button type="button" class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-blue-50" onclick="goToPage(1)">«</button>`;
            html += `<button type="button" class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-blue-50" onclick="goToPage(${currentPage - 1})">‹</button>`;
        }

        const start = Math.max(1, currentPage - 2);
        const end = Math.min(totalPages, currentPage + 2);
        for (let i = start; i <= end; i++) {
            html += `<button type="button" class="px-3 py-2 rounded-lg ${i === currentPage ? 'bg-blue-600 text-white' : 'border border-gray-300 hover:bg-blue-50'}" onclick="goToPage(${i})">${i}</button>`;
        }

        if (currentPage < totalPages) {
            html += `<button type="button" class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-blue-50" onclick="goToPage(${currentPage + 1})">›</button>`;
            html += `<button type="button" class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-blue-50" onclick="goToPage(${totalPages})">»</button>`;
        }

        paginationContainer.innerHTML = html;
    }

    function renderPage(page = 1) {
        currentPage = page;
        const start = (page - 1) * perPage;
        const pageItems = allNotifications.slice(start, start + perPage);
        renderNotifications(pageItems);
        renderPagination();
    }

    function goToPage(page) {
        renderPage(page);
    }

    function loadNotifications() {
        axios.get('/web-api/notifications')
            .then(response => {
                allNotifications = response.data.data || [];
                renderPage(1);
            })
            .catch(error => {
                console.error('Failed to load notifications:', error);
                notificationList.innerHTML = `
                    <div class="text-center text-red-500 py-6">
                        {{ session('locale') === 'en' ? 'Failed to load notifications' : 'Gagal memuat notifikasi' }}
                    </div>
                `;
            });
    }

    document.addEventListener('DOMContentLoaded', () => {
        loadNotifications();
    });
</script>
@endsection
