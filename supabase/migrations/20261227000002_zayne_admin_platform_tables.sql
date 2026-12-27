-- Sync ZayneAdminBranch (b973c04) platform, billing, notifications, customers, and admin audit tables to Supabase PostgreSQL

alter table "users"
    add column if not exists "trial_used_at" timestamp with time zone null;

create table if not exists "plans" (
    "id" bigserial not null primary key,
    "name" varchar(255) not null,
    "monthly_price_centavos" integer not null,
    "yearly_discount_percent" smallint not null default 0,
    "features" json not null default '[]',
    "is_active" boolean not null default true,
    "created_at" timestamp with time zone null,
    "updated_at" timestamp with time zone null
);

create table if not exists "subscriptions" (
    "id" bigserial not null primary key,
    "shop_id" bigint not null,
    "plan_id" bigint null,
    "trial_ends_at" timestamp with time zone null,
    "paid_until" timestamp with time zone null,
    "created_at" timestamp with time zone null,
    "updated_at" timestamp with time zone null,
    constraint "subscriptions_shop_id_unique" unique ("shop_id"),
    constraint "subscriptions_shop_id_foreign" foreign key ("shop_id") references "shops" ("id") on delete cascade,
    constraint "subscriptions_plan_id_foreign" foreign key ("plan_id") references "plans" ("id") on delete set null
);

create index if not exists "subscriptions_plan_id_index" on "subscriptions" ("plan_id");

create table if not exists "subscription_payments" (
    "id" bigserial not null primary key,
    "shop_id" bigint not null,
    "plan_id" bigint null,
    "amount_centavos" integer not null,
    "months" smallint null,
    "gateway_ref" varchar(255) not null,
    "gateway" varchar(255) null,
    "provider_ref" varchar(255) null,
    "status" varchar(20) not null default 'pending',
    "notes" text null,
    "paid_at" timestamp with time zone null,
    "created_at" timestamp with time zone null,
    "updated_at" timestamp with time zone null,
    constraint "subscription_payments_gateway_ref_unique" unique ("gateway_ref"),
    constraint "subscription_payments_shop_id_foreign" foreign key ("shop_id") references "shops" ("id") on delete cascade,
    constraint "subscription_payments_plan_id_foreign" foreign key ("plan_id") references "plans" ("id")
);

create index if not exists "subscription_payments_shop_id_index" on "subscription_payments" ("shop_id");
create index if not exists "subscription_payments_plan_id_index" on "subscription_payments" ("plan_id");

create table if not exists "system_settings" (
    "id" bigserial not null primary key,
    "key" varchar(255) not null,
    "value" text null,
    "updated_by" bigint null,
    "created_at" timestamp with time zone null,
    "updated_at" timestamp with time zone null,
    constraint "system_settings_key_unique" unique ("key"),
    constraint "system_settings_updated_by_foreign" foreign key ("updated_by") references "users" ("id") on delete set null
);

create index if not exists "system_settings_updated_by_index" on "system_settings" ("updated_by");

create table if not exists "shop_reminders" (
    "id" bigserial not null primary key,
    "shop_id" bigint not null,
    "type" varchar(20) not null,
    "period_ends_at" timestamp with time zone not null,
    "created_at" timestamp with time zone null,
    "updated_at" timestamp with time zone null,
    constraint "shop_reminders_shop_id_foreign" foreign key ("shop_id") references "shops" ("id") on delete cascade,
    constraint "shop_reminders_shop_id_type_period_ends_at_unique" unique ("shop_id", "type", "period_ends_at")
);

create table if not exists "notifications" (
    "id" bigserial not null primary key,
    "user_id" bigint not null,
    "shop_id" bigint null,
    "type" varchar(50) not null,
    "title" varchar(255) not null,
    "message" text not null,
    "tab" varchar(30) null,
    "is_read" boolean not null default false,
    "read_at" timestamp with time zone null,
    "created_at" timestamp with time zone null,
    "updated_at" timestamp with time zone null,
    constraint "notifications_user_id_foreign" foreign key ("user_id") references "users" ("id") on delete cascade,
    constraint "notifications_shop_id_foreign" foreign key ("shop_id") references "shops" ("id") on delete set null
);

create index if not exists "notifications_user_id_index" on "notifications" ("user_id");
create index if not exists "notifications_shop_id_index" on "notifications" ("shop_id");

create table if not exists "shop_customers" (
    "id" bigserial not null primary key,
    "shop_id" bigint not null,
    "name" varchar(255) not null,
    "phone" varchar(255) null,
    "email" varchar(255) null,
    "link_token" varchar(40) not null,
    "sent_at" timestamp with time zone null,
    "redirected_at" timestamp with time zone null,
    "created_at" timestamp with time zone null,
    "updated_at" timestamp with time zone null,
    constraint "shop_customers_link_token_unique" unique ("link_token"),
    constraint "shop_customers_shop_id_foreign" foreign key ("shop_id") references "shops" ("id") on delete cascade
);

create index if not exists "shop_customers_shop_id_index" on "shop_customers" ("shop_id");

create table if not exists "google_fetch_logs" (
    "id" bigserial not null primary key,
    "shop_id" bigint not null,
    "type" varchar(20) not null,
    "status" varchar(20) not null,
    "message" text null,
    "attempted_at" timestamp with time zone not null,
    "created_at" timestamp with time zone null,
    "updated_at" timestamp with time zone null,
    constraint "google_fetch_logs_shop_id_foreign" foreign key ("shop_id") references "shops" ("id") on delete cascade
);

create index if not exists "google_fetch_logs_shop_id_index" on "google_fetch_logs" ("shop_id");

create table if not exists "admin_actions" (
    "id" bigserial not null primary key,
    "actor_id" bigint not null,
    "action_type" varchar(255) not null,
    "target_type" varchar(100) null,
    "target_id" bigint null,
    "notes" text null,
    "metadata" json null,
    "created_at" timestamp with time zone not null default CURRENT_TIMESTAMP,
    constraint "admin_actions_actor_id_foreign" foreign key ("actor_id") references "users" ("id") on delete cascade
);

create index if not exists "admin_actions_actor_id_index" on "admin_actions" ("actor_id");
create index if not exists "admin_actions_target_type_target_id_index" on "admin_actions" ("target_type", "target_id");
create index if not exists "admin_actions_action_type_index" on "admin_actions" ("action_type");

-- Enable RLS on all new tables (internal/billing/admin tables stay default-deny for anon/authenticated)
alter table public.plans enable row level security;
alter table public.subscriptions enable row level security;
alter table public.subscription_payments enable row level security;
alter table public.system_settings enable row level security;
alter table public.shop_reminders enable row level security;
alter table public.notifications enable row level security;
alter table public.shop_customers enable row level security;
alter table public.google_fetch_logs enable row level security;
alter table public.admin_actions enable row level security;

-- Seed default Standard plan if none exists
insert into "plans" ("name", "monthly_price_centavos", "yearly_discount_percent", "features", "is_active", "created_at", "updated_at")
select 'Standard', 99900, 10, '["analytics","reviews","customers","offers","locations"]'::json, true, now(), now()
where not exists (select 1 from "plans" where "is_active" = true);

-- Record Laravel migrations so php artisan migrate stays in sync
insert into "migrations" ("migration", "batch")
select v.migration, 3
from (values
    ('2026_12_24_000001_create_billing_tables'),
    ('2026_12_25_000001_create_app_notifications_table'),
    ('2026_12_26_000001_create_shop_customers_table'),
    ('2026_12_26_000002_add_notes_to_subscription_payments'),
    ('2026_12_27_000001_add_platform_tables'),
    ('2026_12_27_000002_normalize_admin_actions_table'),
    ('2026_12_27_000003_add_created_at_to_admin_actions')
) as v(migration)
where not exists (
    select 1 from "migrations" m where m."migration" = v.migration
);
