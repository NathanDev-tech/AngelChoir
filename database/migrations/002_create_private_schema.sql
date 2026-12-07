-- Migration 002: Schema private + bảng admins

CREATE SCHEMA IF NOT EXISTS choir_private;

CREATE TABLE IF NOT EXISTS choir_private.admins (
    user_id UUID PRIMARY KEY REFERENCES public.users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS choir_private.schema_migrations (
    version    TEXT PRIMARY KEY,
    applied_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
