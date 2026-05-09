# CloveraStudio

> 🎨 Aplikasi web berbasis **Laravel 12** — dibangun dengan arsitektur MVC yang bersih dan terstruktur.

---

## 📋 Informasi Proyek

| Atribut | Nilai |
|---|---|
| Framework | Laravel 12 |
| PHP | >= 8.2 |
| Database | MySQL 8.0+ |
| Auth | Session-based (built-in) |

---

## 🏗️ Alur Request Laravel (Lifecycle)

```
Browser/User
    │
    ▼
public/index.php          ← Entry point tunggal (web server mengarah ke sini)
    │
    ▼
bootstrap/app.php         ← Inisialisasi Application, Middleware, Exception Handler
    │
    ▼
HTTP Kernel               ← Global middleware dijalankan (EncryptCookies, StartSession, dll.)
    │
    ▼
routes/web.php            ← URL dicocokkan dengan route yang terdaftar
    │
    ▼
Middleware Group          ← auth / guest / throttle dll.
    │
    ▼
Controller                ← Business logic, memanggil Model dan Service
    │
    ├── Model (Eloquent)  ← Query database, kembalikan data
    ├── Service Layer     ← Logic kompleks dipisah dari controller
    │
    ▼
Blade View                ← Render HTML template
    │
    ▼
HTTP Response             ← Dikirim kembali ke browser
```

---

## 📁 Struktur Direktori

```
CloveraStudio/
├── app/
│   ├── Exceptions/Handler.php          ← Error handling
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                   ← Login, Register, Logout
│   │   │   ├── DashboardController.php
│   │   │   └── UserController.php      ← CRUD User (RESTful)
│   │   ├── Middleware/                 ← Auth, Guest middleware
│   │   └── Requests/                  ← Form validation
│   ├── Models/User.php                 ← Eloquent ORM
│   ├── Providers/                      ← Service providers
│   └── Services/UserService.php       ← Business logic layer
├── bootstrap/app.php                   ← App bootstrap
├── config/                             ← Semua konfigurasi
├── database/
│   ├── factories/                      ← Fake data generator
│   ├── migrations/                     ← Schema database
│   └── seeders/                        ← Data awal
├── public/index.php                    ← Entry point HTTP
├── resources/views/                    ← Blade templates
├── routes/
│   ├── web.php                         ← Route browser
│   └── api.php                         ← Route API
├── tests/                              ← Automated tests
├── .env                                ← Environment config (PRIVATE)
└── .env.example                        ← Template env (PUBLIC)
```

---

## 🚀 Cara Menjalankan

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi Database
Edit `.env`:
```env
DB_DATABASE=clovera_studio
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Jalankan Migration & Seeder
```bash
php artisan migrate
php artisan db:seed
```

### 5. Jalankan Dev Server
```bash
php artisan serve
npm run dev
```

Buka: **http://localhost:8000**

---

## 👤 Akun Default (Seeder)

| Role | Email | Password |
|---|---|---|
| Admin | admin@clovera.studio | Admin@12345 |
| Demo  | demo@clovera.studio  | Demo@12345  |

---

## 🧪 Menjalankan Test

```bash
php artisan test
php artisan test --filter AuthTest
php artisan test --filter UserTest
```

---

## 📌 Perintah Artisan Berguna

```bash
php artisan route:list          # Lihat semua route
php artisan make:controller     # Buat controller baru
php artisan make:model          # Buat model baru
php artisan make:migration      # Buat migration baru
php artisan migrate:fresh --seed # Reset DB + seed ulang
php artisan tinker              # REPL interaktif
```
