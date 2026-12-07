-- Migration 003: Bảng ca viên + liên kết tài khoản

CREATE TABLE IF NOT EXISTS public.choir_members (
    id            UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    roster_no     INTEGER CHECK (roster_no BETWEEN 1 AND 999999),
    saint_name    TEXT NOT NULL DEFAULT '' CHECK (char_length(saint_name) <= 100),
    name          TEXT NOT NULL CHECK (length(trim(name)) BETWEEN 1 AND 160),
    birth_date    TEXT NOT NULL DEFAULT ''
                      CHECK (birth_date = '' OR birth_date ~ '^[0-9]{4}(-[0-9]{2}-[0-9]{2})?$'),
    phone         TEXT NOT NULL DEFAULT '',
    email         TEXT NOT NULL DEFAULT '',
    photo         TEXT NOT NULL DEFAULT '',
    member_class  TEXT NOT NULL DEFAULT '' CHECK (char_length(member_class) <= 60),
    duty          TEXT NOT NULL DEFAULT '' CHECK (char_length(duty) <= 100),
    roster_status TEXT NOT NULL DEFAULT '' CHECK (char_length(roster_status) <= 60),
    voice_part    TEXT NOT NULL DEFAULT 'Chưa xếp'
                      CHECK (voice_part IN ('Soprano', 'Alto', 'Tenor', 'Bass', 'Chưa xếp')),
    notes         TEXT NOT NULL DEFAULT '' CHECK (char_length(notes) <= 5000),
    archived_at   TIMESTAMPTZ
);

CREATE INDEX IF NOT EXISTS choir_members_name_idx        ON public.choir_members(name);
CREATE INDEX IF NOT EXISTS choir_members_voice_part_idx  ON public.choir_members(voice_part);
CREATE INDEX IF NOT EXISTS choir_members_archived_idx    ON public.choir_members(archived_at);

CREATE TABLE IF NOT EXISTS choir_private.member_accounts (
    member_id UUID PRIMARY KEY REFERENCES public.choir_members(id) ON DELETE CASCADE,
    user_id   UUID UNIQUE NOT NULL REFERENCES public.users(id) ON DELETE CASCADE
);
