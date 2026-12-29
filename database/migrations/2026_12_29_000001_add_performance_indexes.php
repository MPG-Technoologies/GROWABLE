<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index('role', 'users_role_idx');
        });

        Schema::table('shops', function (Blueprint $table) {
            $table->index('user_id', 'shops_user_id_idx');
            $table->index('category_id', 'shops_category_id_idx');
            $table->index(['status', 'deleted_at', 'created_at'], 'shops_active_listing_idx');
        });

        Schema::table('shop_photos', function (Blueprint $table) {
            $table->index(['shop_id', 'order'], 'shop_photos_shop_order_idx');
        });

        Schema::table('shop_items', function (Blueprint $table) {
            $table->index(['shop_id', 'order'], 'shop_items_shop_order_idx');
        });

        Schema::table('offers', function (Blueprint $table) {
            $table->index(['shop_id', 'status'], 'offers_shop_status_idx');
        });

        Schema::table('shop_events', function (Blueprint $table) {
            $table->index(['shop_id', 'session_id', 'event_type', 'created_at'], 'shop_events_dedup_idx');
            $table->index('event_type', 'shop_events_event_type_idx');
        });

        Schema::table('google_rating_snapshots', function (Blueprint $table) {
            $table->index(['shop_id', 'fetched_at'], 'google_rating_snapshots_shop_fetched_idx');
        });

        Schema::table('google_reviews', function (Blueprint $table) {
            $table->index(['shop_id', 'reviewed_at'], 'google_reviews_shop_reviewed_idx');
        });

        Schema::table('shop_customers', function (Blueprint $table) {
            $table->index(['shop_id', 'created_at'], 'shop_customers_shop_created_idx');
            $table->index('email', 'shop_customers_email_idx');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['user_id', 'is_read', 'created_at'], 'notifications_user_read_idx');
        });

        Schema::table('subscription_payments', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'sub_payments_status_created_idx');
            $table->index(['shop_id', 'created_at'], 'sub_payments_shop_created_idx');
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->index('trial_ends_at', 'subscriptions_trial_ends_idx');
            $table->index('paid_until', 'subscriptions_paid_until_idx');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropIndex('subscriptions_trial_ends_idx');
            $table->dropIndex('subscriptions_paid_until_idx');
        });

        Schema::table('subscription_payments', function (Blueprint $table) {
            $table->dropIndex('sub_payments_status_created_idx');
            $table->dropIndex('sub_payments_shop_created_idx');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('notifications_user_read_idx');
        });

        Schema::table('shop_customers', function (Blueprint $table) {
            $table->dropIndex('shop_customers_shop_created_idx');
            $table->dropIndex('shop_customers_email_idx');
        });

        Schema::table('google_reviews', function (Blueprint $table) {
            $table->dropIndex('google_reviews_shop_reviewed_idx');
        });

        Schema::table('google_rating_snapshots', function (Blueprint $table) {
            $table->dropIndex('google_rating_snapshots_shop_fetched_idx');
        });

        Schema::table('shop_events', function (Blueprint $table) {
            $table->dropIndex('shop_events_dedup_idx');
            $table->dropIndex('shop_events_event_type_idx');
        });

        Schema::table('offers', function (Blueprint $table) {
            $table->dropIndex('offers_shop_status_idx');
        });

        Schema::table('shop_items', function (Blueprint $table) {
            $table->dropIndex('shop_items_shop_order_idx');
        });

        Schema::table('shop_photos', function (Blueprint $table) {
            $table->dropIndex('shop_photos_shop_order_idx');
        });

        Schema::table('shops', function (Blueprint $table) {
            $table->dropIndex('shops_user_id_idx');
            $table->dropIndex('shops_category_id_idx');
            $table->dropIndex('shops_active_listing_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_role_idx');
        });
    }
};
