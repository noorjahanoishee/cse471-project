<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('system_notifications', function (Blueprint $table) {
            $table->string('event_key', 64)->nullable()->index();
            $table->string('dedupe_key', 191)->nullable()->unique();
            $table->boolean('is_important')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamp('cleared_at')->nullable()->index();
        });

        DB::table('system_notifications')->where('is_read', true)->update(['read_at' => DB::raw('created_at')]);
        DB::statement("UPDATE system_notifications SET is_important = 1, expires_at = datetime(created_at, '+30 days') WHERE LOWER(title) LIKE '%cancel%' AND LOWER(title) LIKE '%ride%'");
        DB::statement("UPDATE system_notifications SET expires_at = datetime(created_at, '+7 days') WHERE expires_at IS NULL");
    }

    public function down(): void
    {
        Schema::table('system_notifications', function (Blueprint $table) {
            $table->dropUnique(['dedupe_key']);
            $table->dropIndex(['event_key']);
            $table->dropIndex(['expires_at']);
            $table->dropIndex(['cleared_at']);
            $table->dropColumn(['event_key', 'dedupe_key', 'is_important', 'read_at', 'expires_at', 'cleared_at']);
        });
    }
};