#!/bin/bash
# =============================================================
# BeritaAI — Laravel 13 First-Time Setup Script
# Run this AFTER installing PHP 8.3 + Composer + Node.js
# =============================================================

set -e

echo ""
echo "⚡ BeritaAI — Laravel 13 Setup Script"
echo "======================================="
echo ""

# --- Check prerequisites ---
echo "📋 Checking prerequisites..."
if ! command -v php &> /dev/null; then
    echo "❌ PHP not found! Install Laravel Herd from https://herd.laravel.com/windows"
    exit 1
fi
if ! command -v composer &> /dev/null; then
    echo "❌ Composer not found! Install from https://getcomposer.org/"
    exit 1
fi
if ! command -v node &> /dev/null; then
    echo "❌ Node.js not found! Install from https://nodejs.org/"
    exit 1
fi

PHP_VERSION=$(php -r "echo PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION;")
echo "✅ PHP $PHP_VERSION detected"
echo "✅ Composer $(composer --version --no-ansi | head -1)"
echo "✅ Node $(node --version)"
echo ""

# --- Install Composer dependencies ---
echo "📦 Installing Composer dependencies..."
composer install --no-interaction --optimize-autoloader
echo "✅ Composer dependencies installed"
echo ""

# --- Install npm dependencies ---
echo "📦 Installing npm dependencies..."
npm install
echo "✅ npm dependencies installed"
echo ""

# --- Setup .env ---
if [ ! -f ".env" ]; then
    echo "⚙️  Creating .env from .env.example..."
    cp .env.example .env
    php artisan key:generate
    echo "✅ .env created and APP_KEY generated"
else
    echo "ℹ️  .env already exists — skipping"
fi
echo ""

# --- Run migrations ---
echo "🗄️  Running database migrations..."
php artisan migrate --force
echo "✅ Migrations completed"
echo ""

# --- Seed database ---
echo "🌱 Seeding database with sample data..."
php artisan db:seed --force
echo "✅ Database seeded"
echo ""

# --- Create storage link ---
echo "🔗 Creating storage link..."
php artisan storage:link 2>/dev/null || true
echo "✅ Storage link created"
echo ""

# --- Build frontend assets ---
echo "🏗️  Building frontend assets with Vite..."
npm run build
echo "✅ Frontend assets built"
echo ""

# --- Clear caches ---
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
echo "✅ Caches cleared"
echo ""

# --- Filament setup ---
echo "⚙️  Setting up Filament admin panel..."
php artisan filament:upgrade 2>/dev/null || true
echo "✅ Filament ready"
echo ""

echo "======================================="
echo "🎉 Setup selesai! BeritaAI siap dijalankan!"
echo ""
echo "Untuk menjalankan server development:"
echo "  php artisan serve         → http://localhost:8000"
echo "  npm run dev               → Vite dev server (hot reload)"
echo "  php artisan queue:work    → Background job worker"
echo "  php artisan schedule:work → Cron scheduler (untuk auto-fetch berita)"
echo ""
echo "Akun demo (setelah seeding):"
echo "  Super Admin : superadmin@beritaai.id / password"
echo "  Admin       : admin@beritaai.id      / password"
echo "  Jurnalis    : jurnalis@beritaai.id   / password"
echo ""
echo "Admin Panel  : http://localhost:8000/admin"
echo "Portal       : http://localhost:8000"
echo "======================================="
