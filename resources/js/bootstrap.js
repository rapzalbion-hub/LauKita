import axios from 'axios';
window.axios = axios;

// Set default headers untuk semua request AJAX
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Tambahkan CSRF token otomatis ke semua request
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found. Add <meta name="csrf-token"> to your layout.');
}
