import './bootstrap';
import axios from 'axios';

// Setup axios
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Setup CSRF token
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
}

// Global error handling
axios.interceptors.response.use(
    response => response,
    error => {
        // Only redirect to login for actual authentication failures
        // Don't redirect if it's just a regular API error
        if (error.response?.status === 401 && error.response?.data?.message?.includes('Unauthenticated')) {
            console.warn('Session expired, redirecting to login...');
            setTimeout(() => {
                window.location.href = '/login';
            }, 500);
        }
        return Promise.reject(error);
    }
);

// Utility functions
window.showAlert = function(message, type = 'info') {
    const alertBox = document.createElement('div');
    alertBox.className = `alert alert-${type} fixed top-4 right-4 max-w-md z-50`;
    alertBox.innerHTML = `
        <i class="fas fa-${getAlertIcon(type)}"></i>
        <div>
            <p class="font-semibold">${message}</p>
        </div>
        <button onclick="this.parentElement.remove()" class="ml-auto">
            <i class="fas fa-times"></i>
        </button>
    `;
    document.body.appendChild(alertBox);

    setTimeout(() => alertBox.remove(), 5000);
};

function getAlertIcon(type) {
    const icons = {
        'success': 'check-circle',
        'error': 'times-circle',
        'warning': 'exclamation-circle',
        'info': 'info-circle'
    };
    return icons[type] || 'info-circle';
}

// Date formatting
window.formatDate = function(date) {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
};

// Currency formatting
window.formatCurrency = function(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
};

// Loading state
window.setLoading = function(element, loading = true) {
    if (loading) {
        element.disabled = true;
        element.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
    } else {
        element.disabled = false;
    }
};

// Form validation
window.validateForm = function(formId) {
    const form = document.getElementById(formId);
    return form?.checkValidity() === true;
};

// QR Code handling
window.generateQRCode = function(text, elementId) {
    const container = document.getElementById(elementId);
    if (container && typeof QRCode !== 'undefined') {
        new QRCode(container, {
            text: text,
            width: 200,
            height: 200,
            colorDark: '#1e3a8a',
            colorLight: '#ffffff'
        });
    }
};

console.log('App initialized successfully');
