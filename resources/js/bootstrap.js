/**
 * ============================================================
 * RESOURCES — JavaScript Bootstrap
 * File ini dikonfigurasi oleh Laravel untuk setup Axios
 * dengan CSRF token secara otomatis di setiap request.
 * ============================================================
 */

import axios from 'axios';

// Buat Axios tersedia secara global
window.axios = axios;

// Set header default — otomatis kirim CSRF token di setiap request
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Token CSRF diambil dari meta tag di layout Blade:
// <meta name="csrf-token" content="{{ csrf_token() }}">
let token = document.head.querySelector('meta[name="csrf-token"]');

if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token tidak ditemukan. Tambahkan meta tag csrf-token di layout.');
}
