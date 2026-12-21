-- Enable Row Level Security on all public tables (default-deny for anon/authenticated Data API)
-- Laravel server-side connections using the postgres/service role bypass RLS automatically.

alter table public.migrations enable row level security;
alter table public.users enable row level security;
alter table public.password_reset_tokens enable row level security;
alter table public.sessions enable row level security;
alter table public.cache enable row level security;
alter table public.cache_locks enable row level security;
alter table public.jobs enable row level security;
alter table public.job_batches enable row level security;
alter table public.failed_jobs enable row level security;
alter table public.passkeys enable row level security;
alter table public.shop_categories enable row level security;
alter table public.shops enable row level security;
alter table public.shop_photos enable row level security;
alter table public.shop_items enable row level security;
alter table public.offers enable row level security;
alter table public.shop_events enable row level security;
alter table public.google_rating_snapshots enable row level security;
alter table public.google_reviews enable row level security;

-- Create public media storage bucket for shop covers, gallery photos, and item photos
insert into storage.buckets (id, name, public, file_size_limit, allowed_mime_types)
values (
    'growable',
    'growable',
    true,
    5242880,
    array['image/jpeg', 'image/png', 'image/webp', 'image/gif']
)
on conflict (id) do nothing;

-- Allow public read access to objects in the growable bucket
do $$
begin
    if not exists (
        select 1
        from pg_policies
        where schemaname = 'storage'
          and tablename = 'objects'
          and policyname = 'Public read access for growable media'
    ) then
        create policy "Public read access for growable media"
            on storage.objects
            for select
            to public
            using (bucket_id = 'growable');
    end if;
end $$;
