-- Grant public Data API read access only to public catalog tables (protected by RLS)
-- Sensitive tables (users, sessions, passkeys, cache, jobs, shop_events, migrations) remain blocked.

grant usage on schema public to anon, authenticated;

grant select on
    public.shop_categories,
    public.shops,
    public.shop_photos,
    public.shop_items,
    public.offers,
    public.google_rating_snapshots,
    public.google_reviews
to anon, authenticated;

drop policy if exists "Public read shop categories" on public.shop_categories;
create policy "Public read shop categories"
    on public.shop_categories
    for select
    to anon, authenticated
    using (true);

drop policy if exists "Public read active shops" on public.shops;
create policy "Public read active shops"
    on public.shops
    for select
    to anon, authenticated
    using (status = 'active' and deleted_at is null);

drop policy if exists "Public read active shop photos" on public.shop_photos;
create policy "Public read active shop photos"
    on public.shop_photos
    for select
    to anon, authenticated
    using (
        exists (
            select 1
            from public.shops s
            where s.id = shop_id
              and s.status = 'active'
              and s.deleted_at is null
        )
    );

drop policy if exists "Public read active shop items" on public.shop_items;
create policy "Public read active shop items"
    on public.shop_items
    for select
    to anon, authenticated
    using (
        status = 'active'
        and exists (
            select 1
            from public.shops s
            where s.id = shop_id
              and s.status = 'active'
              and s.deleted_at is null
        )
    );

drop policy if exists "Public read active offers" on public.offers;
create policy "Public read active offers"
    on public.offers
    for select
    to anon, authenticated
    using (
        status = 'active'
        and exists (
            select 1
            from public.shops s
            where s.id = shop_id
              and s.status = 'active'
              and s.deleted_at is null
        )
    );

drop policy if exists "Public read active shop rating snapshots" on public.google_rating_snapshots;
create policy "Public read active shop rating snapshots"
    on public.google_rating_snapshots
    for select
    to anon, authenticated
    using (
        exists (
            select 1
            from public.shops s
            where s.id = shop_id
              and s.status = 'active'
              and s.deleted_at is null
        )
    );

drop policy if exists "Public read active shop google reviews" on public.google_reviews;
create policy "Public read active shop google reviews"
    on public.google_reviews
    for select
    to anon, authenticated
    using (
        exists (
            select 1
            from public.shops s
            where s.id = shop_id
              and s.status = 'active'
              and s.deleted_at is null
        )
    );
