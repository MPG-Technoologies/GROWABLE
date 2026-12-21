-- Explicitly revoke Data API privileges from anon and authenticated on private/internal tables
-- so they are completely inaccessible (401/403) and hidden from PostgREST schema introspection.

revoke all on
    public.migrations,
    public.users,
    public.password_reset_tokens,
    public.sessions,
    public.cache,
    public.cache_locks,
    public.jobs,
    public.job_batches,
    public.failed_jobs,
    public.passkeys,
    public.shop_events
from anon, authenticated;
