<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscription_payments', function (Blueprint $table) {
            $table->text('notes')->nullable();
            $table->unsignedTinyInteger('months')->nullable()->change();
            $table->foreignId('plan_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('subscription_payments', function (Blueprint $table) {
            $table->foreignId('plan_id')->nullable(false)->change();
            $table->unsignedTinyInteger('months')->nullable(false)->change();
            $table->dropColumn('notes');
        });
    }
};
