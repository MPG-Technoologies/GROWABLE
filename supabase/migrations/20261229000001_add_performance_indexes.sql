-- Performance indexes matching database/migrations/2026_12_29_000001_add_performance_indexes.php

create index if not exists "users_role_idx" on "users" ("role");

create index if not exists "shops_user_id_idx" on "shops" ("user_id");
create index if not exists "shops_category_id_idx" on "shops" ("category_id");
create index if not exists "shops_active_listing_idx" on "shops" ("status", "deleted_at", "created_at");

create index if not exists "shop_photos_shop_order_idx" on "shop_photos" ("shop_id", "order");
create index if not exists "shop_items_shop_order_idx" on "shop_items" ("shop_id", "order");
create index if not exists "offers_shop_status_idx" on "offers" ("shop_id", "status");

create index if not exists "shop_events_dedup_idx" on "shop_events" ("shop_id", "session_id", "event_type", "created_at");
create index if not exists "shop_events_event_type_idx" on "shop_events" ("event_type");

create index if not exists "google_rating_snapshots_shop_fetched_idx" on "google_rating_snapshots" ("shop_id", "fetched_at");
create index if not exists "google_reviews_shop_reviewed_idx" on "google_reviews" ("shop_id", "reviewed_at");

create index if not exists "shop_customers_shop_created_idx" on "shop_customers" ("shop_id", "created_at");
create index if not exists "shop_customers_email_idx" on "shop_customers" ("email");

create index if not exists "notifications_user_read_idx" on "notifications" ("user_id", "is_read", "created_at");

create index if not exists "sub_payments_status_created_idx" on "subscription_payments" ("status", "created_at");
create index if not exists "sub_payments_shop_created_idx" on "subscription_payments" ("shop_id", "created_at");

create index if not exists "subscriptions_trial_ends_idx" on "subscriptions" ("trial_ends_at");
create index if not exists "subscriptions_paid_until_idx" on "subscriptions" ("paid_until");

insert into "migrations" ("migration", "batch")
select '2026_12_29_000001_add_performance_indexes', 4
where not exists (
    select 1 from "migrations" where "migration" = '2026_12_29_000001_add_performance_indexes'
);
