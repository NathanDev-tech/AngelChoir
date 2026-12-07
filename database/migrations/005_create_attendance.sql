-- Migration 005: Điểm danh + idempotency log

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

CREATE TABLE IF NOT EXISTS choir_private.attendance_batches (
    request_id     UUID PRIMARY KEY,
    event_id       UUID NOT NULL REFERENCES public.choir_events(id) ON DELETE CASCADE,
    author_id      UUID NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    payload        JSONB NOT NULL,
    base_version   INTEGER NOT NULL,
    result_version INTEGER NOT NULL
);
