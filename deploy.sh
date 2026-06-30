#!/bin/bash
# ============================================================
# DEPLOY SCRIPT - CloveraStudio to cPanel
# ============================================================

echo "=========================================="
echo "CloveraStudio Deploy Script"
echo "=========================================="

# Server details - GANTI DENGAN DETAILS KAMU
REMOTE_USER="your_cpanel_username"
REMOTE_HOST="your-server.com"
REMOTE_PATH="/home/$REMOTE_USER/public_html"

echo ""
echo "⚠️  Pastikan kamu sudah:"
echo "   1. Buat database MySQL di cPanel"
echo "   2. Import database_export.sql ke phpMyAdmin"
echo ""

read -p "Tekan ENTER untuk mulai upload..."

echo ""
echo "📦 Step 1: Creating deployment package..."

# Create deployment directory
mkdir -p deploy_temp
cd deploy_temp

# Copy essential files
cp -r ../app .
cp -r ../bootstrap .
cp -r ../config .
cp -r ../database .
cp -r ../public/build ./public/ 2>/dev/null || mkdir -p public/build
cp -r ../resources/views ./resources/ 2>/dev/null || true
cp -r ../routes .
cp -r ../storage/app/public ./storage/ 2>/dev/null || true
cp -r ../storage/framework ./storage/ 2>/dev/null || true

# Copy essential files
cp ../.env.production .env
cp ../artisan .
cp ../composer.json .
cp ../composer.lock .
cp ../package.json .
cp ../package-lock.json .
cp ../vite.config.js .
cp ../tailwind.config.js .
cp ../postcss.config.js .
cp ../phpunit.xml . 2>/dev/null || true
cp ../README.md .

# Remove unnecessary files
rm -rf app/Http/Controllers/Auth/RegisterController.php 2>/dev/null
rm -rf app/Http/Requests/UserRequest.php 2>/dev/null
rm -rf app/Services/UserService.php 2>/dev/null
rm -rf resources/views/auth/register.blade.php 2>/dev/null
rm -rf resources/views/auth/login.blade.php 2>/dev/null
rm -rf resources/views/layouts/guest.blade.php 2>/dev/null
rm -rf resources/views/layouts/app.blade.php 2>/dev/null
rm -rf resources/views/dashboard 2>/dev/null
rm -rf resources/views/users 2>/dev/null
rm -rf tests 2>/dev/null
rm -rf .git 2>/dev/null
rm -rf .gitignore 2>/dev/null

# Create .gitignore for production
cat > .gitignore << 'EOF'
/vendor/
/node_modules/
.env
*.log
storage/*.key
storage/app/*
!storage/app/public/.gitignore
storage/app/public/.gitignore
EOF

echo "   ✓ Package created in deploy_temp/"
echo ""
echo "📁 Step 2: Upload files to cPanel..."
echo "   Command to run manually:"
echo ""
echo "   rsync -avz --progress ./ $REMOTE_USER@$REMOTE_HOST:$REMOTE_PATH/"
echo ""
echo "   Atau gunakan File Manager cPanel untuk upload folder deploy_temp/"
echo ""
echo "🌐 Step 3: Setup di cPanel Terminal..."
echo "   Jalankan perintah berikut:"
echo ""
cat << 'EOF'
# 1. Install dependencies
cd ~/public_html
composer install --no-dev --optimize-autoloader
npm install --production
npm run build

# 2. Set permissions
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# 3. Generate app key
php artisan key:generate

# 4. Edit .env dengan credentials database
nano .env

# 5. Run migrations
php artisan migrate --force

# 6. Create storage link
php artisan storage:link

# 7. Clear caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 8. Set correct permissions for public storage
chmod -R 775 storage/app/public
EOF

echo ""
echo "=========================================="
echo "Deploy package ready!"
echo "=========================================="
