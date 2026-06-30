# CloveraStudio - Website Portofolio Jasa Konsultasi

Website portofolio jasa konsultasi dengan panel admin untuk mengelola konten.

## Fitur

### Halaman Publik
- **Home** - Hero section, tentang kami, portofolio terbaru, tim
- **Portfolio** - Grid/list semua proyek dengan filter kategori
- **Team** - Profil 4 konsultan
- **Contact** - Form kontak

### Panel Admin (`/admin`)
- **Dashboard** - Ringkasan statistik
- **Portfolio CRUD** - Tambah, edit, hapus proyek dengan upload gambar
- **Team CRUD** - Kelola anggota tim
- **Messages** - Kelola pesan kontak

## Requirements

- PHP 8.2+
- Composer 2.x
- Node.js 18+
- MySQL 5.7+ / MariaDB 10.3+

## Instalasi Lokal

```bash
# 1. Clone / download project
git clone <repository-url>
cd CloveraStudio

# 2. Install dependencies
composer install
npm install

# 3. Copy environment file
cp .env.example .env

# 4. Configure database (.env)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clovera_studio
DB_USERNAME=root
DB_PASSWORD=

# 5. Generate app key
php artisan key:generate

# 6. Create database
mysql -u root -p
CREATE DATABASE clovera_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# 7. Run migrations & seeders
php artisan migrate --seed

# 8. Build assets
npm run build

# 9. Create storage link
php artisan storage:link

# 10. Start server
php artisan serve
```

Akses: http://localhost:8000
Admin: http://localhost:8000/admin
Login: `admin@clovera.studio` / `password`

## Deploy ke cPanel

### Langkah 1: Persiapan

1. Buat database MySQL di cPanel
   - Buka **MySQL Databases** di cPanel
   - Buat database baru (misal: `username_clovera`)
   - Buat user database
   - Assign user ke database dengan privileges

2. Export database lokal (optional, jika ada data)
   ```bash
   mysqldump -u root -p clovera_studio > clovera_studio.sql
   ```
   Upload file `.sql` ke cPanel via **phpMyAdmin**

### Langkah 2: Upload File

1. Compress semua file project ke `.zip`
   ```bash
   zip -r cloverastudio.zip . -x "vendor/*" -x "node_modules/*" -x ".git/*"
   ```
   **CATATAN**: Jangan include `vendor/` dan `node_modules/` karena akan diinstall ulang di server.

2. Upload via **File Manager** cPanel atau FTP ke:
   ```
   /home/username/public_html/
   ```

3. Extract file di File Manager

### Langkah 3: Setup di cPanel

1. Buka **Terminal** atau SSH ke server

2. Install Composer dependencies:
   ```bash
   cd ~/public_html
   composer install --no-dev --optimize-autoloader
   ```

3. Install npm dependencies (jika ada):
   ```bash
   npm install --production
   npm run build
   ```

4. Set permissions:
   ```bash
   chmod -R 755 storage bootstrap/cache
   chmod -R 775 storage bootstrap/cache
   ```

5. Edit `.env` file:
   ```bash
   nano .env
   ```
   Update configuration:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=username_clovera
   DB_USERNAME=username_clovera
   DB_PASSWORD=your_db_password

   SESSION_DRIVER=file
   CACHE_STORE=file
   ```

6. Generate key:
   ```bash
   php artisan key:generate
   ```

7. Run migrations:
   ```bash
   php artisan migrate --force
   ```

8. Clear caches:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   php artisan view:clear
   ```

### Langkah 4: Storage Link (Alternatif jika symlink gagal)

Jika shared hosting tidak mendukung symlink, gunakan metode ini:

```bash
# Edit config/filesystems.php - ubah ke URL-based
# Atau copy storage ke public:
cp -r storage/app/public/* public/storage/
```

Atau gunakan cron job:
```bash
* * * * * php ~/public_html/artisan storage:link --force
```

### Langkah 5: Set Document Root

1. Di cPanel, buka **Domains** → **Aliases**
2. Atau di **Advanced** → **MultiPHP INI Editor**
3. Set document root ke `public_html` folder

Atau via `.htaccess` di `public_html/.htaccess`:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    RewriteCond %{REQUEST_URI} ^/admin/ [NC]
    RewriteRule ^admin/(.*)$ /admin/$1 [L]
</IfModule>
```

## Troubleshooting

### Error 500 setelah deploy
- Set `APP_DEBUG=true` di `.env` untuk melihat error
- Check permission: `chmod -R 775 storage bootstrap/cache`
- Check file ownership: `chown -R username:username ~/public_html`

### CSS/JS tidak load
- Run `npm run build`
- Clear cache: `php artisan view:clear && php artisan cache:clear`
- Check symlink: `ls -la public/storage`

### Database connection error
- Verify credentials di `.env`
- Check if MySQL user has correct privileges
- Try `127.0.0.1` instead of `localhost` for DB_HOST

## Struktur Project

```
CloveraStudio/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/
│   │   ├── PortfolioController.php
│   │   ├── PublicController.php
│   │   ├── TeamMemberController.php
│   │   └── ContactController.php
│   └── Models/
│       ├── Portfolio.php
│       ├── TeamMember.php
│       └── ContactMessage.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── layouts/
│   │   ├── admin.blade.php
│   │   └── public.blade.php
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   ├── portfolio/
│   │   ├── team/
│   │   └── contact/
│   └── public/
│       ├── home.blade.php
│       ├── portfolio.blade.php
│       ├── team.blade.php
│       └── contact.blade.php
├── routes/
│   └── web.php
├── storage/
│   └── app/public/       (uploaded images)
└── public/
    └── storage/          (symlink ke storage/app/public)
```

## License

MIT License
