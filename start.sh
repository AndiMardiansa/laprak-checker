#!/bin/bash

# ==============================================================================
# LAPRAK Checker — Startup Script
# ==============================================================================

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_DIR"

echo "========================================================"
echo " 🚀 Menjalankan Server LAPRAK Checker..."
echo " Basis Data : MySQL phpMyAdmin (127.0.0.1:3306)"
echo " Batas Upload: Maks 30 MB (upload_max_filesize & post_max_size)"
echo " Aplikasi   : http://127.0.0.1:8000"
echo " phpMyAdmin : http://127.0.0.1/phpmyadmin"
echo "========================================================"

php -d upload_max_filesize=30M -d post_max_size=35M artisan serve --port=8000
