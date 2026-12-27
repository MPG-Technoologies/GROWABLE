-- Sync PR #2 (locations: countries, cities, shops location columns) to Supabase PostgreSQL

create table if not exists "countries" (
    "id" bigserial not null primary key,
    "name" varchar(100) not null,
    "iso_code" varchar(2) not null,
    "created_at" timestamp(0) without time zone null,
    "updated_at" timestamp(0) without time zone null,
    constraint "countries_iso_code_unique" unique ("iso_code")
);

create table if not exists "cities" (
    "id" bigserial not null primary key,
    "country_id" bigint not null,
    "name" varchar(100) not null,
    "created_at" timestamp(0) without time zone null,
    "updated_at" timestamp(0) without time zone null,
    constraint "cities_country_id_foreign" foreign key ("country_id") references "countries" ("id") on delete cascade,
    constraint "cities_country_id_name_unique" unique ("country_id", "name")
);

create index if not exists "cities_country_id_index" on "cities" ("country_id");

alter table "shops"
    add column if not exists "country_id" bigint null,
    add column if not exists "city_id" bigint null,
    add column if not exists "formatted_address" varchar(500) null,
    add column if not exists "latitude" decimal(10, 7) null,
    add column if not exists "longitude" decimal(10, 7) null;

do $$
begin
    if not exists (
        select 1 from pg_constraint where conname = 'shops_country_id_foreign'
    ) then
        alter table "shops"
            add constraint "shops_country_id_foreign"
            foreign key ("country_id") references "countries" ("id") on delete set null;
    end if;

    if not exists (
        select 1 from pg_constraint where conname = 'shops_city_id_foreign'
    ) then
        alter table "shops"
            add constraint "shops_city_id_foreign"
            foreign key ("city_id") references "cities" ("id") on delete set null;
    end if;
end $$;

create index if not exists "shops_country_id_category_id_index" on "shops" ("country_id", "category_id");
create index if not exists "shops_country_id_city_id_index" on "shops" ("country_id", "city_id");
create index if not exists "shops_city_id_index" on "shops" ("city_id");

alter table public.countries enable row level security;
alter table public.cities enable row level security;

grant select on public.countries, public.cities to anon, authenticated;

drop policy if exists "Public read countries" on public.countries;
create policy "Public read countries"
    on public.countries
    for select
    to anon, authenticated
    using (true);

drop policy if exists "Public read cities" on public.cities;
create policy "Public read cities"
    on public.cities
    for select
    to anon, authenticated
    using (true);

insert into "migrations" ("migration", "batch")
select v.migration, 2
from (values
    ('2026_12_21_180012_create_countries_table'),
    ('2026_12_21_180013_create_cities_table'),
    ('2026_12_21_180014_add_location_to_shops_table')
) as v(migration)
where not exists (
    select 1 from "migrations" m where m."migration" = v.migration
);
