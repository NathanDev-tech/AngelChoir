#!/bin/sh
# setup.sh — Cài đặt môi trường dev lần đầu
set -e

echo "=== Angel Choir API — Setup ==="

# 1. Cài Composer dependencies
echo "[1/3] Cài Composer dependencies..."
composer install

# 2. Tạo file .env từ example nếu chưa có
if [ ! -f .env ]; then
  echo "[2/3] Tạo file .env từ .env.example..."
  cp .env.example .env
  echo "      ✓ Đã tạo .env — hãy điền giá trị thật trước khi chạy."
else
  echo "[2/3] File .env đã tồn tại, bỏ qua."
fi

# 3. Hướng dẫn chạy
echo "[3/3] Hướng dẫn chạy local:"
echo ""
echo "  # Chạy với PHP built-in server:"
echo "  php -S localhost:8000 -t src/public"
echo ""
echo "  # Hoặc chạy với Docker Compose:"
echo "  docker compose up --build"
echo ""
echo "  Swagger UI: http://localhost:8000/swagger"
echo "  Health:     http://localhost:8000/api/health"
echo ""
echo "=== Setup hoàn tất ==="
