#!/bin/sh
# ══════════════════════════════════════════════════════════════════
# migrate.sh — Chạy database migrations theo thứ tự
#
# Cách dùng:
#   ./scripts/migrate.sh              # chạy tất cả migration chưa áp dụng
#   ./scripts/migrate.sh --fresh      # xóa và tạo lại toàn bộ (dùng schema.sql)
#   ./scripts/migrate.sh --status     # xem các migration đã/chưa chạy
#
# Yêu cầu: psql đã cài sẵn
# ══════════════════════════════════════════════════════════════════
set -e

# ── Load .env nếu có ──────────────────────────────────────────────
if [ -f .env ]; then
    export $(grep -v '^#' .env | grep -v '^$' | xargs)
fi

# ── Build connection string ───────────────────────────────────────
if [ -n "$DATABASE_URL" ]; then
    CONN="$DATABASE_URL"
else
    CONN="postgresql://${DB_USERNAME:-postgres}:${DB_PASSWORD:-postgres}@${DB_HOST:-localhost}:${DB_PORT:-5432}/${DB_NAME:-choirdb}?sslmode=${DB_SSLMODE:-disable}"
fi

MIGRATION_DIR="database/migrations"
SCHEMA_FILE="database/schema.sql"

# ── Màu cho terminal ──────────────────────────────────────────────
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

echo ""
echo "╔══════════════════════════════════════════╗"
echo "║   Ca Đoàn Thiên Thần — DB Migration      ║"
echo "╚══════════════════════════════════════════╝"
echo ""

# ── Test kết nối ──────────────────────────────────────────────────
echo "→ Kiểm tra kết nối database..."
if ! psql "$CONN" -c "SELECT 1" > /dev/null 2>&1; then
    echo "${RED}✗ Không thể kết nối database. Kiểm tra lại DATABASE_URL hoặc DB_* trong .env${NC}"
    exit 1
fi
echo "${GREEN}✓ Kết nối thành công${NC}"
echo ""

# ═══════════════════════════════════════
# --fresh: xóa sạch và tạo lại từ đầu
# ═══════════════════════════════════════
if [ "$1" = "--fresh" ]; then
    echo "${YELLOW}⚠ CẢNH BÁO: --fresh sẽ XÓA TOÀN BỘ DỮ LIỆU và tạo lại từ đầu!${NC}"
    printf "Nhập YES để xác nhận: "
    read confirm
    if [ "$confirm" != "YES" ]; then
        echo "Hủy."
        exit 0
    fi

    echo "→ Xóa và tạo lại schema..."
    psql "$CONN" <<'DROPSQL'
        DROP SCHEMA IF EXISTS choir_private CASCADE;
        DROP TABLE IF EXISTS public.choir_interviews     CASCADE;
        DROP TABLE IF EXISTS public.choir_applications   CASCADE;
        DROP TABLE IF EXISTS public.choir_reads          CASCADE;
        DROP TABLE IF EXISTS public.choir_announcements  CASCADE;
        DROP TABLE IF EXISTS public.choir_attendance     CASCADE;
        DROP TABLE IF EXISTS public.choir_events         CASCADE;
        DROP TABLE IF EXISTS public.choir_members        CASCADE;
        DROP TABLE IF EXISTS public.users                CASCADE;
DROPSQL

    psql "$CONN" -f "$SCHEMA_FILE"
    echo "${GREEN}✓ Fresh schema áp dụng thành công!${NC}"
    exit 0
fi

# ═══════════════════════════════════════
# --status: xem trạng thái migrations
# ═══════════════════════════════════════
if [ "$1" = "--status" ]; then
    # Đảm bảo bảng schema_migrations tồn tại
    psql "$CONN" -c "
        CREATE SCHEMA IF NOT EXISTS choir_private;
        CREATE TABLE IF NOT EXISTS choir_private.schema_migrations (
            version TEXT PRIMARY KEY, applied_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
        );
    " > /dev/null 2>&1

    echo "Trạng thái migrations:"
    echo "────────────────────────────────────"
    for f in "$MIGRATION_DIR"/[0-9]*.sql; do
        version=$(basename "$f" .sql)
        applied=$(psql "$CONN" -t -c "SELECT COUNT(*) FROM choir_private.schema_migrations WHERE version='$version';" 2>/dev/null | tr -d ' ')
        if [ "$applied" = "1" ]; then
            echo "  ${GREEN}✓${NC} $version"
        else
            echo "  ${YELLOW}○${NC} $version  (chưa chạy)"
        fi
    done
    echo ""
    exit 0
fi

# ═══════════════════════════════════════
# Chạy migrations chưa áp dụng
# ═══════════════════════════════════════

# Tạo bảng tracking nếu chưa có
psql "$CONN" -c "
    CREATE SCHEMA IF NOT EXISTS choir_private;
    CREATE TABLE IF NOT EXISTS choir_private.schema_migrations (
        version    TEXT PRIMARY KEY,
        applied_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    );
" > /dev/null 2>&1

if [ ! -d "$MIGRATION_DIR" ]; then
    echo "${RED}✗ Không tìm thấy thư mục $MIGRATION_DIR${NC}"
    exit 1
fi

applied=0
skipped=0

for f in "$MIGRATION_DIR"/[0-9]*.sql; do
    [ -f "$f" ] || continue
    version=$(basename "$f" .sql)

    # Kiểm tra đã chạy chưa
    already=$(psql "$CONN" -t -c \
        "SELECT COUNT(*) FROM choir_private.schema_migrations WHERE version='$version';" \
        2>/dev/null | tr -d ' ')

    if [ "$already" = "1" ]; then
        echo "  ${GREEN}✓${NC} $version  (đã áp dụng)"
        skipped=$((skipped+1))
        continue
    fi

    echo "  → Đang chạy: $version ..."
    if psql "$CONN" -f "$f" > /dev/null 2>&1; then
        psql "$CONN" -c \
            "INSERT INTO choir_private.schema_migrations(version) VALUES('$version') ON CONFLICT DO NOTHING;" \
            > /dev/null 2>&1
        echo "  ${GREEN}✓${NC} $version  OK"
        applied=$((applied+1))
    else
        echo "  ${RED}✗ $version  THẤT BẠI${NC}"
        echo "  Chạy lại với log:"
        psql "$CONN" -f "$f"
        exit 1
    fi
done

echo ""
echo "────────────────────────────────────"
echo "${GREEN}✓ Hoàn tất: $applied migration mới, $skipped đã có sẵn.${NC}"
echo ""
