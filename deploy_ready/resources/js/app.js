/**
 * ============================================================
 * RESOURCES — JavaScript App
 * Entry point JavaScript untuk Laravel + Vite.
 * Dikompilasi oleh Vite ke public/build/assets/
 *
 * Compile: npm run dev
 * ============================================================
 */

// Import CSS (Vite akan memproses ini)
import './bootstrap';
import '../css/app.css';

/**
 * Bootstrap file mengonfigurasi:
 * - Axios (HTTP client) dengan CSRF token header otomatis
 * - Lodash utilities
 */
