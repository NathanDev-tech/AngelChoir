-- ══════════════════════════════════════════════════════════════════
-- Ca Đoàn Thiên Thần — Database Schema
-- PostgreSQL 14+
--
-- Dùng được với:
--   1. Supabase (project đã có auth.users sẵn — chạy từng migration riêng)
--   2. Docker Compose local (postgres:16-alpine — chạy file này qua init)
--
-- Chạy lệnh:
--   psql "$DATABASE_URL" -f database/schema.sql
-- ══════════════════════════════════════════════════════════════════

-- ─────────────────────────────────────────────────────────────────
-- EXTENSION
-- ─────────────────────────────────────────────────────────────────
CREATE EXTENSION IF NOT EXISTS "pgcrypto";   -- gen_random_uuid()

-- ─────────────────────────────────────────────────────────────────
-- SCHEMA RIÊNG (thay cho choir_private trên Supabase)
-- Khi chạy local PostgreSQL không có auth.users → dùng bảng users
-- ─────────────────────────────────────────────────────────────────
CREATE SCHEMA IF NOT EXISTS choir_private;

-- ─────────────────────────────────────────────────────────────────
-- BẢNG USERS (thay thế auth.users khi chạy local)
-- Trên Supabase: bảng này KHÔNG tạo, dùng auth.users sẵn có
-- ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS public.users (
    id            UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    email         TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    full_name     TEXT NOT NULL DEFAULT '',
    created_at    TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at    TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS users_email_idx ON public.users(email);

-- ─────────────────────────────────────────────────────────────────
-- PHÂN QUYỀN ADMIN
-- ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS choir_private.admins (
    user_id UUID PRIMARY KEY REFERENCES public.users(id) ON DELETE CASCADE
);

-- ─────────────────────────────────────────────────────────────────
-- CA VIÊN
-- ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS public.choir_members (
    id            UUID PRIMARY KEY DEFAULT gen_random_uuid(),

    -- Thông tin cơ bản
    roster_no     INTEGER CHECK (roster_no BETWEEN 1 AND 999999),
    saint_name    TEXT NOT NULL DEFAULT '' CHECK (char_length(saint_name) <= 100),
    name          TEXT NOT NULL CHECK (length(trim(name)) BETWEEN 1 AND 160),
    birth_date    TEXT NOT NULL DEFAULT ''
                      CHECK (birth_date = '' OR birth_date ~ '^[0-9]{4}(-[0-9]{2}-[0-9]{2})?$'),

    -- Liên hệ
    phone         TEXT NOT NULL DEFAULT '',
    email         TEXT NOT NULL DEFAULT '',
    photo         TEXT NOT NULL DEFAULT '',  -- URL ảnh HTTPS

    -- Phân loại
    member_class  TEXT NOT NULL DEFAULT '' CHECK (char_length(member_class) <= 60),
    duty          TEXT NOT NULL DEFAULT '' CHECK (char_length(duty) <= 100),
    roster_status TEXT NOT NULL DEFAULT '' CHECK (char_length(roster_status) <= 60),

    -- Bè hát (thêm từ migration 202612030001)
    voice_part    TEXT NOT NULL DEFAULT 'Chưa xếp'
                      CHECK (voice_part IN ('Soprano', 'Alto', 'Tenor', 'Bass', 'Chưa xếp')),

    -- Ghi chú
    notes         TEXT NOT NULL DEFAULT '' CHECK (char_length(notes) <= 5000),

    -- Soft delete
    archived_at   TIMESTAMPTZ
);

CREATE INDEX IF NOT EXISTS choir_members_name_idx        ON public.choir_members(name);
CREATE INDEX IF NOT EXISTS choir_members_voice_part_idx  ON public.choir_members(voice_part);
CREATE INDEX IF NOT EXISTS choir_members_archived_idx    ON public.choir_members(archived_at);

-- ─────────────────────────────────────────────────────────────────
-- LIÊN KẾT TÀI KHOẢN ↔ HỒ SƠ CA VIÊN
-- ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS choir_private.member_accounts (
    member_id UUID PRIMARY KEY REFERENCES public.choir_members(id) ON DELETE CASCADE,
    user_id   UUID UNIQUE NOT NULL REFERENCES public.users(id) ON DELETE CASCADE
);

-- ─────────────────────────────────────────────────────────────────
-- LỊCH TẬP HÁT & PHỤNG VỤ
-- ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS public.choir_events (
    id          UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    kind        TEXT NOT NULL CHECK (kind IN ('rehearsal', 'liturgy')),
    title       TEXT NOT NULL CHECK (length(trim(title)) BETWEEN 1 AND 160),
    starts_at   TIMESTAMPTZ NOT NULL,
    location    TEXT NOT NULL DEFAULT '',
    notes       TEXT NOT NULL DEFAULT '',

    -- Phiếu bài hát (chỉ dùng cho liturgy)
    entrance    TEXT NOT NULL DEFAULT '',
    psalm       TEXT NOT NULL DEFAULT '',
    alleluia    TEXT NOT NULL DEFAULT '',
    offertory   TEXT NOT NULL DEFAULT '',
    communion   TEXT NOT NULL DEFAULT '',
    recessional TEXT NOT NULL DEFAULT '',

    -- Phiên bản điểm danh — tăng mỗi khi có batch điểm danh lưu
    attendance_version INTEGER NOT NULL DEFAULT 0,

    -- Soft delete
    archived_at TIMESTAMPTZ
);

CREATE INDEX IF NOT EXISTS choir_events_starts_at_idx  ON public.choir_events(starts_at);
CREATE INDEX IF NOT EXISTS choir_events_kind_idx       ON public.choir_events(kind);
CREATE INDEX IF NOT EXISTS choir_events_archived_idx   ON public.choir_events(archived_at);
CREATE UNIQUE INDEX IF NOT EXISTS choir_events_active_minute_uidx
    ON public.choir_events ((date_trunc('minute', starts_at AT TIME ZONE 'UTC')))
    WHERE archived_at IS NULL;

-- ─────────────────────────────────────────────────────────────────
-- ĐIỂM DANH
-- ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS public.choir_attendance (
    event_id    UUID NOT NULL REFERENCES public.choir_events(id) ON DELETE CASCADE,
    member_id   UUID NOT NULL REFERENCES public.choir_members(id) ON DELETE CASCADE,
    status      TEXT NOT NULL CHECK (status IN ('present', 'excused', 'absent')),
    note        TEXT NOT NULL DEFAULT '' CHECK (length(note) <= 1000),
    recorded_by UUID REFERENCES public.users(id) ON DELETE SET NULL,
    updated_at  TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    PRIMARY KEY (event_id, member_id)
);

CREATE INDEX IF NOT EXISTS choir_attendance_member_idx
    ON public.choir_attendance(member_id, event_id);

-- Idempotency log — ngăn lưu trùng khi client retry
CREATE TABLE IF NOT EXISTS choir_private.attendance_batches (
    request_id     UUID PRIMARY KEY,
    event_id       UUID NOT NULL REFERENCES public.choir_events(id) ON DELETE CASCADE,
    author_id      UUID NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    payload        JSONB NOT NULL,
    base_version   INTEGER NOT NULL,
    result_version INTEGER NOT NULL
);

-- ─────────────────────────────────────────────────────────────────
-- THÔNG BÁO
-- ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS public.choir_announcements (
    id           UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    author_id    UUID REFERENCES public.users(id) ON DELETE SET NULL,
    title        TEXT NOT NULL CHECK (length(trim(title)) BETWEEN 1 AND 160),
    body         TEXT NOT NULL CHECK (length(trim(body)) BETWEEN 1 AND 10000),
    pinned       BOOLEAN NOT NULL DEFAULT FALSE,
    published_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    archived_at  TIMESTAMPTZ,
    edited_at    TIMESTAMPTZ
);

CREATE INDEX IF NOT EXISTS choir_announcements_published_idx
    ON public.choir_announcements(published_at DESC, id);

-- Trạng thái đọc của từng user
CREATE TABLE IF NOT EXISTS public.choir_reads (
    user_id         UUID NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    announcement_id UUID NOT NULL REFERENCES public.choir_announcements(id) ON DELETE CASCADE,
    read_at         TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    PRIMARY KEY (user_id, announcement_id)
);

-- ─────────────────────────────────────────────────────────────────
-- ĐƠN THAM GIA CA ĐOÀN
-- ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS public.choir_applications (
    id          UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id     UUID NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    name        TEXT NOT NULL CHECK (length(trim(name)) BETWEEN 1 AND 160),
    phone       TEXT NOT NULL CHECK (length(trim(phone)) BETWEEN 1 AND 40),
    motivation  TEXT NOT NULL CHECK (length(trim(motivation)) BETWEEN 1 AND 5000),
    status      TEXT NOT NULL DEFAULT 'pending'
                    CHECK (status IN ('pending', 'approved', 'rejected', 'withdrawn')),
    created_at  TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    archived_at TIMESTAMPTZ
);

CREATE INDEX IF NOT EXISTS choir_applications_user_idx
    ON public.choir_applications(user_id);

-- Chỉ được có 1 đơn pending mỗi tài khoản
CREATE UNIQUE INDEX IF NOT EXISTS choir_one_pending_idx
    ON public.choir_applications(user_id)
    WHERE status = 'pending';

-- Ghi chú phỏng vấn
CREATE TABLE IF NOT EXISTS public.choir_interviews (
    application_id UUID PRIMARY KEY
                       REFERENCES public.choir_applications(id) ON DELETE CASCADE,
    notes          TEXT NOT NULL DEFAULT '' CHECK (length(notes) <= 10000)
);

-- ─────────────────────────────────────────────────────────────────
-- BẢNG MIGRATIONS (theo dõi script nào đã chạy)
-- ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS choir_private.schema_migrations (
    version    TEXT PRIMARY KEY,
    applied_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- Ghi nhận schema này đã được áp dụng
INSERT INTO choir_private.schema_migrations (version)
VALUES ('20260101000000_initial_schema')
ON CONFLICT (version) DO NOTHING;

-- ─────────────────────────────────────────────────────────────────
-- DỮ LIỆU MẪU (seed data) — TÙY CHỌN
-- Bỏ comment khối bên dưới nếu muốn có admin mặc định khi dev local
-- Password: Admin@1234  (bcrypt hash)
-- ─────────────────────────────────────────────────────────────────
-- INSERT INTO public.users (id, email, password_hash, full_name)
-- VALUES (
--     '00000000-0000-0000-0000-000000000001',
--     'admin@cadoan.local',
--     '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
--     'Admin Ca Đoàn'
-- )
-- ON CONFLICT (email) DO NOTHING;
--
-- INSERT INTO choir_private.admins (user_id)
-- VALUES ('00000000-0000-0000-0000-000000000001')
-- ON CONFLICT DO NOTHING;
