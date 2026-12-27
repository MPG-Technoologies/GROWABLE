<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_actions', function (Blueprint $table) {
            $table->foreignId('actor_id')->nullable(false)->change();
            $table->string('action_type')->change();
        });

        if (! Schema::hasIndex('admin_actions', 'admin_actions_target_type_target_id_index')) {
            Schema::table('admin_actions', fn (Blueprint $table) => $table->index(['target_type', 'target_id']));
        }
        if (! Schema::hasIndex('admin_actions', 'admin_actions_action_type_index')) {
            Schema::table('admin_actions', fn (Blueprint $table) => $table->index('action_type'));
        }
    }

    public function down(): void
    {
        Schema::table('admin_actions', function (Blueprint $table) {
            $table->dropIndex(['target_type', 'target_id']);
            $table->dropIndex(['action_type']);
        });
    }
};
