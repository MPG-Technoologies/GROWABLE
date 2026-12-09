<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('client')->after('password');
            $table->string('phone', 20)->nullable()->after('role');
            $table->string('status', 20)->default('active')->after('phone');
            $table->softDeletes();
        });

        Schema::create('shop_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->timestamps();
        });

        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('shop_categories');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('overview')->nullable();
            $table->text('about')->nullable();
            $table->string('address')->nullable();
            $table->string('google_maps_url', 500)->nullable();
            $table->string('website_url', 500)->nullable();
            $table->string('cover_photo', 500)->nullable();
            $table->string('qr_token', 100)->unique();
            $table->string('google_review_url', 500)->nullable();
            $table->string('google_place_id', 255)->nullable()->unique();
            $table->string('status', 20)->default('draft');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('shop_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->string('url', 500);
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });

        Schema::create('shop_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->string('price_label', 100)->nullable();
            $table->string('photo_url', 500)->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        Schema::create('shop_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->string('event_type', 30);
            $table->string('source', 30);
            $table->string('medium', 50)->nullable();
            $table->string('session_id', 255);
            $table->string('ip_address', 255);
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['shop_id', 'event_type', 'created_at']);
        });

        Schema::create('google_rating_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->decimal('rating', 2, 1);
            $table->unsignedInteger('review_count')->default(0);
            $table->timestamp('fetched_at');
        });

        Schema::create('google_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->string('google_review_id', 255)->unique();
            $table->string('author_name');
            $table->unsignedTinyInteger('rating');
            $table->text('body')->nullable();
            $table->timestamp('reviewed_at');
            $table->timestamp('fetched_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('google_reviews');
        Schema::dropIfExists('google_rating_snapshots');
        Schema::dropIfExists('shop_events');
        Schema::dropIfExists('offers');
        Schema::dropIfExists('shop_items');
        Schema::dropIfExists('shop_photos');
        Schema::dropIfExists('shops');
        Schema::dropIfExists('shop_categories');
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['role', 'phone', 'status']);
        });
    }
};
