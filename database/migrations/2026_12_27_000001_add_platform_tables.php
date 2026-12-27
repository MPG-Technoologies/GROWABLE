<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscription_payments', function (Blueprint $table) {
            $table->string('gateway')->nullable()->after('gateway_ref');
            $table->string('provider_ref')->nullable()->after('gateway');
        });

        Schema::create('google_fetch_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('status', 20);
            $table->text('message')->nullable();
            $table->timestampTz('attempted_at');
            $table->timestampsTz();
        });

        Schema::create('admin_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->constrained('users')->cascadeOnDelete();
            $table->string('action_type');
            $table->string('target_type', 100)->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['target_type', 'target_id']);
            $table->index('action_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_actions');
        Schema::dropIfExists('google_fetch_logs');
        Schema::table('subscription_payments', function (Blueprint $table) {
            $table->dropColumn(['gateway', 'provider_ref']);
        });
    }
};
