# syntax=docker/dockerfile:1
# ══════════════════════════════════════════════════════════════════
# Stage 1: builder — cài Composer dependencies
# ══════════════════════════════════════════════════════════════════
FROM php:8.2-apache AS builder

RUN apt-get update \
 && apt-get install -y --no-install-recommends \
        libpq-dev \
        libcurl4-openssl-dev \
        git \
        unzip \
 && docker-php-ext-install -j"$(nproc)" pdo pdo_pgsql curl \
 && rm -rf /var/lib/apt/lists/*

# Lấy Composer từ image chính thức
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Đặt WORKDIR tại /var/www để vendor nằm tại /var/www/vendor
WORKDIR /var/www

# Copy file quản lý gói trước → tận dụng Docker layer cache
COPY composer.json composer.lock* ./

RUN composer install \
        --no-dev \
        --optimize-autoloader \
        --no-interaction \
        --prefer-dist \
        --no-scripts \
        --ignore-platform-reqs

# ══════════════════════════════════════════════════════════════════
# Stage 2: runtime — image chạy thực tế, không có Composer/git
# ══════════════════════════════════════════════════════════════════
FROM php:8.2-apache AS runtime

# Cài extension cần thiết cho production
RUN apt-get update \
 && apt-get install -y --no-install-recommends \
        libpq-dev \
        libcurl4-openssl-dev \
 && docker-php-ext-install -j"$(nproc)" pdo pdo_pgsql curl \
 && a2enmod rewrite headers \
 && rm -rf /var/lib/apt/lists/*

# ── Apache config ─────────────────────────────────────────────────
# DocumentRoot → /var/www/html/public  (src/public/ được copy vào đây)
COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf

# ── Copy source code ──────────────────────────────────────────────
# vendor/ ở /var/www/vendor  (1 cấp trên DocumentRoot html/)
# index.php tìm: dirname(__DIR__, 2) . '/vendor'
#   = /var/www/html/public → /var/www/html → /var/www → /var/www/vendor ✓
COPY --from=builder /var/www/vendor /var/www/vendor

# src/ → /var/www/html/
#   src/public/index.php   → /var/www/html/public/index.php  (DocumentRoot)
#   src/config/            → /var/www/html/config/
#   src/routes/            → /var/www/html/routes/
#   src/app/               → /var/www/html/app/
COPY src/ /var/www/html/

# ── Permissions ───────────────────────────────────────────────────
RUN chown -R www-data:www-data /var/www/html \
 && chmod -R 755 /var/www/html

WORKDIR /var/www/html

# ── Port ──────────────────────────────────────────────────────────
# Render gán PORT động qua biến môi trường.
# Apache mặc định lắng nghe 80; script entrypoint bên dưới override nếu PORT != 80.
EXPOSE 80

# ── Health check (dùng cho Docker Compose local, Render dùng HTTP check riêng) ──
HEALTHCHECK --interval=30s --timeout=5s --start-period=15s --retries=3 \
  CMD sh -c 'curl -f http://localhost:${PORT:-80}/api/health || exit 1'

# ── Entrypoint: hỗ trợ PORT động của Render ───────────────────────
# Render có thể cấp PORT khác 80. Apache cần được cấu hình lại port đó.
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

CMD ["/entrypoint.sh"]
