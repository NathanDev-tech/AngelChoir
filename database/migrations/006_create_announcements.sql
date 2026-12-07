-- Migration 006: Thông báo + trạng thái đọc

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

CREATE TABLE IF NOT EXISTS public.choir_reads (
    user_id         UUID NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    announcement_id UUID NOT NULL REFERENCES public.choir_announcements(id) ON DELETE CASCADE,
    read_at         TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    PRIMARY KEY (user_id, announcement_id)
);
