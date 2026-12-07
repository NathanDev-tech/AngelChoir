-- Migration 004: Lịch tập hát & phụng vụ

CREATE TABLE IF NOT EXISTS public.choir_events (
    id                 UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    kind               TEXT NOT NULL CHECK (kind IN ('rehearsal', 'liturgy')),
    title              TEXT NOT NULL CHECK (length(trim(title)) BETWEEN 1 AND 160),
    starts_at          TIMESTAMPTZ NOT NULL,
    location           TEXT NOT NULL DEFAULT '',
    notes              TEXT NOT NULL DEFAULT '',
    entrance           TEXT NOT NULL DEFAULT '',
    psalm              TEXT NOT NULL DEFAULT '',
    alleluia           TEXT NOT NULL DEFAULT '',
    offertory          TEXT NOT NULL DEFAULT '',
    communion          TEXT NOT NULL DEFAULT '',
    recessional        TEXT NOT NULL DEFAULT '',
    attendance_version INTEGER NOT NULL DEFAULT 0,
    archived_at        TIMESTAMPTZ
);

CREATE INDEX IF NOT EXISTS choir_events_starts_at_idx ON public.choir_events(starts_at);
CREATE INDEX IF NOT EXISTS choir_events_kind_idx      ON public.choir_events(kind);
CREATE INDEX IF NOT EXISTS choir_events_archived_idx  ON public.choir_events(archived_at);
