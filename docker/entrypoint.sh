#!/bin/sh
# entrypoint.sh — Khởi động Apache với PORT động từ Render.
#
# Render truyền biến PORT (thường là 10000).
# Apache mặc định lắng nghe 80 → cần override.

PORT="${PORT:-80}"

# Cập nhật cấu hình Apache để lắng nghe đúng port
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" \
    /etc/apache2/sites-available/000-default.conf

# Đảm bảo Apache bind vào 0.0.0.0 (không chỉ localhost)
echo "ServerName 0.0.0.0" >> /etc/apache2/apache2.conf

# Start with a full calendar, retry a transient failure after five minutes.
# Each PHP process exits after one run and releases its PostgreSQL connection.
(
    while true; do
        if php /var/www/html/bin/sync-weekly.php; then
            sleep 86400
        else
            sleep 300
        fi
    done
) &

echo "[entrypoint] Starting Apache on port ${PORT}"
exec apache2-foreground
