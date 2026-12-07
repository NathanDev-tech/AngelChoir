-- Migration 007: Đơn tham gia ca đoàn + ghi chú phỏng vấn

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

-- Chỉ 1 đơn pending mỗi tài khoản
CREATE UNIQUE INDEX IF NOT EXISTS choir_one_pending_idx
    ON public.choir_applications(user_id)
    WHERE status = 'pending';

CREATE TABLE IF NOT EXISTS public.choir_interviews (
    application_id UUID PRIMARY KEY
                       REFERENCES public.choir_applications(id) ON DELETE CASCADE,
    notes          TEXT NOT NULL DEFAULT '' CHECK (length(notes) <= 10000)
);
