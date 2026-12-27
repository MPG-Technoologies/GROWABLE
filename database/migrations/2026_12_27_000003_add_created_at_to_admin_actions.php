<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('admin_actions', 'created_at')) {
            Schema::table('admin_actions', function (Blueprint $table) {
                $table->timestampTz('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('admin_actions', function (Blueprint $table) {
            $table->dropColumn('created_at');
        });
    }
};
