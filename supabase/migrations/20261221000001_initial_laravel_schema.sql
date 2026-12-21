-- Initial Laravel 13 + ReviewBoost/Growable PostgreSQL schema
-- Mirrors database/migrations/*.php for Supabase PostgreSQL

create table if not exists "migrations" (
    "id" serial not null primary key,
    "migration" varchar(255) not null,
    "batch" integer not null
);

-- 0001_01_01_000000_create_users_table
create table if not exists "users" (
    "id" bigserial not null primary key,
    "name" varchar(255) not null,
    "email" varchar(255) not null,
    "email_verified_at" timestamp(0) without time zone null,
    "password" varchar(255) not null,
    "two_factor_secret" text null,
    "two_factor_recovery_codes" text null,
    "two_factor_confirmed_at" timestamp(0) without time zone null,
    "role" varchar(20) not null default 'client',
    "phone" varchar(20) null,
    "status" varchar(20) not null default 'active',
    "remember_token" varchar(100) null,
    "created_at" timestamp(0) without time zone null,
    "updated_at" timestamp(0) without time zone null,
    "deleted_at" timestamp(0) without time zone null,
    constraint "users_email_unique" unique ("email")
);

create table if not exists "password_reset_tokens" (
    "email" varchar(255) not null primary key,
    "token" varchar(255) not null,
    "created_at" timestamp(0) without time zone null
);

create table if not exists "sessions" (
    "id" varchar(255) not null primary key,
    "user_id" bigint null,
    "ip_address" varchar(45) null,
    "user_agent" text null,
    "payload" text not null,
    "last_activity" integer not null
);

create index if not exists "sessions_user_id_index" on "sessions" ("user_id");
create index if not exists "sessions_last_activity_index" on "sessions" ("last_activity");

-- 0001_01_01_000001_create_cache_table
create table if not exists "cache" (
    "key" varchar(255) not null primary key,
    "value" text not null,
    "expiration" bigint not null
);

create index if not exists "cache_expiration_index" on "cache" ("expiration");

create table if not exists "cache_locks" (
    "key" varchar(255) not null primary key,
    "owner" varchar(255) not null,
    "expiration" bigint not null
);

create index if not exists "cache_locks_expiration_index" on "cache_locks" ("expiration");

-- 0001_01_01_000002_create_jobs_table
create table if not exists "jobs" (
    "id" bigserial not null primary key,
    "queue" varchar(255) not null,
    "payload" text not null,
    "attempts" smallint not null,
    "reserved_at" integer null,
    "available_at" integer not null,
    "created_at" integer not null
);

create index if not exists "jobs_queue_index" on "jobs" ("queue");

create table if not exists "job_batches" (
    "id" varchar(255) not null primary key,
    "name" varchar(255) not null,
    "total_jobs" integer not null,
    "pending_jobs" integer not null,
    "failed_jobs" integer not null,
    "failed_job_ids" text not null,
    "options" text null,
    "cancelled_at" integer null,
    "created_at" integer not null,
    "finished_at" integer null
);

create table if not exists "failed_jobs" (
    "id" bigserial not null primary key,
    "uuid" varchar(255) not null,
    "connection" varchar(255) not null,
    "queue" varchar(255) not null,
    "payload" text not null,
    "exception" text not null,
    "failed_at" timestamp(0) without time zone not null default CURRENT_TIMESTAMP,
    constraint "failed_jobs_uuid_unique" unique ("uuid")
);

create index if not exists "failed_jobs_connection_queue_failed_at_index" on "failed_jobs" ("connection", "queue", "failed_at");

-- 2024_01_01_000000_create_passkeys_table
create table if not exists "passkeys" (
    "id" bigserial not null primary key,
    "user_id" bigint not null,
    "name" varchar(255) not null,
    "credential_id" varchar(255) not null,
    "credential" json not null,
    "last_used_at" timestamp(0) without time zone null,
    "created_at" timestamp(0) without time zone null,
    "updated_at" timestamp(0) without time zone null,
    constraint "passkeys_user_id_foreign" foreign key ("user_id") references "users" ("id") on delete cascade,
    constraint "passkeys_credential_id_unique" unique ("credential_id")
);

create index if not exists "passkeys_user_id_index" on "passkeys" ("user_id");

-- 2026_12_07_000001_create_reviewboost_core_tables
create table if not exists "shop_categories" (
    "id" bigserial not null primary key,
    "name" varchar(100) not null,
    "slug" varchar(100) not null,
    "created_at" timestamp(0) without time zone null,
    "updated_at" timestamp(0) without time zone null,
    constraint "shop_categories_slug_unique" unique ("slug")
);

create table if not exists "shops" (
    "id" bigserial not null primary key,
    "user_id" bigint not null,
    "category_id" bigint not null,
    "name" varchar(255) not null,
    "slug" varchar(255) not null,
    "description" text null,
    "overview" text null,
    "about" text null,
    "address" varchar(255) null,
    "google_maps_url" varchar(500) null,
    "website_url" varchar(500) null,
    "cover_photo" varchar(500) null,
    "qr_token" varchar(100) not null,
    "google_review_url" varchar(500) null,
    "google_place_id" varchar(255) null,
    "status" varchar(20) not null default 'draft',
    "created_at" timestamp(0) without time zone null,
    "updated_at" timestamp(0) without time zone null,
    "deleted_at" timestamp(0) without time zone null,
    constraint "shops_user_id_foreign" foreign key ("user_id") references "users" ("id") on delete cascade,
    constraint "shops_category_id_foreign" foreign key ("category_id") references "shop_categories" ("id"),
    constraint "shops_slug_unique" unique ("slug"),
    constraint "shops_qr_token_unique" unique ("qr_token"),
    constraint "shops_google_place_id_unique" unique ("google_place_id")
);

create index if not exists "shops_user_id_index" on "shops" ("user_id");
create index if not exists "shops_category_id_index" on "shops" ("category_id");

create table if not exists "shop_photos" (
    "id" bigserial not null primary key,
    "shop_id" bigint not null,
    "url" varchar(500) not null,
    "order" integer not null default 0,
    "created_at" timestamp(0) without time zone null,
    "updated_at" timestamp(0) without time zone null,
    constraint "shop_photos_shop_id_foreign" foreign key ("shop_id") references "shops" ("id") on delete cascade
);

create index if not exists "shop_photos_shop_id_index" on "shop_photos" ("shop_id");

create table if not exists "shop_items" (
    "id" bigserial not null primary key,
    "shop_id" bigint not null,
    "type" varchar(20) not null,
    "name" varchar(255) not null,
    "description" text null,
    "price" decimal(10, 2) null,
    "price_label" varchar(100) null,
    "photo_url" varchar(500) null,
    "order" integer not null default 0,
    "status" varchar(20) not null default 'active',
    "created_at" timestamp(0) without time zone null,
    "updated_at" timestamp(0) without time zone null,
    constraint "shop_items_shop_id_foreign" foreign key ("shop_id") references "shops" ("id") on delete cascade
);

create index if not exists "shop_items_shop_id_index" on "shop_items" ("shop_id");

create table if not exists "offers" (
    "id" bigserial not null primary key,
    "shop_id" bigint not null,
    "title" varchar(255) not null,
    "description" text null,
    "valid_from" timestamp(0) without time zone null,
    "valid_until" timestamp(0) without time zone null,
    "status" varchar(20) not null default 'active',
    "created_at" timestamp(0) without time zone null,
    "updated_at" timestamp(0) without time zone null,
    constraint "offers_shop_id_foreign" foreign key ("shop_id") references "shops" ("id") on delete cascade
);

create index if not exists "offers_shop_id_index" on "offers" ("shop_id");

create table if not exists "shop_events" (
    "id" bigserial not null primary key,
    "shop_id" bigint not null,
    "event_type" varchar(30) not null,
    "source" varchar(30) not null,
    "medium" varchar(50) null,
    "session_id" varchar(255) not null,
    "ip_address" varchar(255) not null,
    "user_agent" text null,
    "created_at" timestamp(0) without time zone not null default CURRENT_TIMESTAMP,
    constraint "shop_events_shop_id_foreign" foreign key ("shop_id") references "shops" ("id") on delete cascade
);

create index if not exists "shop_events_shop_id_event_type_created_at_index" on "shop_events" ("shop_id", "event_type", "created_at");

create table if not exists "google_rating_snapshots" (
    "id" bigserial not null primary key,
    "shop_id" bigint not null,
    "rating" decimal(2, 1) not null,
    "review_count" integer not null default 0,
    "fetched_at" timestamp(0) without time zone not null,
    constraint "google_rating_snapshots_shop_id_foreign" foreign key ("shop_id") references "shops" ("id") on delete cascade
);

create index if not exists "google_rating_snapshots_shop_id_index" on "google_rating_snapshots" ("shop_id");

create table if not exists "google_reviews" (
    "id" bigserial not null primary key,
    "shop_id" bigint not null,
    "google_review_id" varchar(255) not null,
    "author_name" varchar(255) not null,
    "rating" smallint not null,
    "body" text null,
    "reviewed_at" timestamp(0) without time zone not null,
    "fetched_at" timestamp(0) without time zone not null,
    "created_at" timestamp(0) without time zone null,
    "updated_at" timestamp(0) without time zone null,
    constraint "google_reviews_shop_id_foreign" foreign key ("shop_id") references "shops" ("id") on delete cascade,
    constraint "google_reviews_google_review_id_unique" unique ("google_review_id")
);

create index if not exists "google_reviews_shop_id_index" on "google_reviews" ("shop_id");

-- Record Laravel migrations as applied so php artisan migrate stays in sync
insert into "migrations" ("migration", "batch")
select v.migration, 1
from (values
    ('0001_01_01_000000_create_users_table'),
    ('0001_01_01_000001_create_cache_table'),
    ('0001_01_01_000002_create_jobs_table'),
    ('2024_01_01_000000_create_passkeys_table'),
    ('2025_08_14_170933_add_two_factor_columns_to_users_table'),
    ('2026_12_07_000001_create_reviewboost_core_tables')
) as v(migration)
where not exists (
    select 1 from "migrations" m where m."migration" = v.migration
);

-- Seed default shop categories needed when creating shops
insert into "shop_categories" ("name", "slug", "created_at", "updated_at")
values
    ('Restaurants', 'restaurants', now(), now()),
    ('Beauty & Wellness', 'beauty-wellness', now(), now()),
    ('Retail', 'retail', now(), now())
on conflict ("slug") do nothing;
