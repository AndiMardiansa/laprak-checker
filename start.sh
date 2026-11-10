#!/bin/bash

# ==============================================================================
# LAPRAK Checker — Auto Startup Script (MySQL + Laravel Web Server)
# ==============================================================================

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_DIR"

echo "========================================================"
echo " 🚀 Memulai Sistem LAPRAK Checker..."
echo "========================================================"

# 1. Periksa apakah daemon MySQL port 3307 sudah berjalan
if mysqladmin -u root --socket=/tmp/laprak_mysql.sock ping >/dev/null 2>&1; then
    echo " [OK] Server MySQL sudah aktif."
else
    echo " [*] Menyiapkan dan menyalakan Server MySQL port 3307..."

    # Inisialisasi atau pulihkan datadir dari backup permanen di home
    if [ ! -d "/tmp/laprak_mysql_data" ]; then
        if [ -d "$HOME/.laprak_mysql_data" ] && [ "$(ls -A "$HOME/.laprak_mysql_data" 2>/dev/null)" ]; then
            echo " [*] Memulihkan basis data dari penyimpanan permanen $HOME/.laprak_mysql_data..."
            mkdir -p /tmp/laprak_mysql_data
            cp -r "$HOME/.laprak_mysql_data"/* /tmp/laprak_mysql_data/
        else
            echo " [*] Menginisialisasi basis data MySQL di /tmp/laprak_mysql_data..."
            /usr/sbin/mysqld --no-defaults --initialize-insecure --datadir=/tmp/laprak_mysql_data >/dev/null 2>&1
        fi
    fi

    # Jalankan daemon MySQL di background
    /usr/sbin/mysqld --no-defaults \
        --datadir=/tmp/laprak_mysql_data \
        --port=3307 \
        --bind-address=127.0.0.1 \
        --socket=/tmp/laprak_mysql.sock \
        --mysqlx=0 \
        --log-error=/tmp/laprak_mysql.log >/dev/null 2>&1 &

    # Tunggu hingga MySQL siap menerima koneksi
    echo " [*] Menunggu MySQL siap..."
    for i in {1..15}; do
        if mysqladmin -u root --socket=/tmp/laprak_mysql.sock ping >/dev/null 2>&1; then
            break
        fi
        sleep 1
    done

    # Buat database laprak_checker jika belum ada
    mysql -u root --socket=/tmp/laprak_mysql.sock -e "CREATE DATABASE IF NOT EXISTS laprak_checker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" >/dev/null 2>&1

    # Jalankan migrasi dan seeder
    php artisan migrate --force --seed >/dev/null 2>&1

    # Sinkronisasi berkas laporan PDF yang tersimpan di storage ke database
    php artisan laprak:sync-reports >/dev/null 2>&1

    echo " [OK] Server MySQL berhasil dijalankan."
fi

# 2. Jalankan Laravel Development Server
echo "========================================================"
echo " 🌐 Menjalankan server aplikasi di: http://127.0.0.1:8000"
echo " Tekan Ctrl+C untuk menghentikan server."
echo "========================================================"

php artisan serve --port=8000

# Sinkronkan backup data ke home directory saat server dihentikan (Ctrl+C)
echo ""
echo " [*] Menyinkronkan cadangan basis data ke $HOME/.laprak_mysql_data..."
mkdir -p "$HOME/.laprak_mysql_data"
cp -r /tmp/laprak_mysql_data/* "$HOME/.laprak_mysql_data/" 2>/dev/null
echo " [OK] Basis data berhasil dicadangkan secara permanen."
