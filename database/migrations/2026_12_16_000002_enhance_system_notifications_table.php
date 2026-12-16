<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('system_notifications', function (Blueprint $table) {
            $table->string('category')->default('general');
            $table->foreignId('ride_id')->nullable()->constrained('rides')->nullOnDelete();
            $table->boolean('is_disappearing')->default(true);
            $table->unsignedSmallInteger('auto_dismiss_seconds')->default(6);
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('dismissed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('system_notifications', function (Blueprint $table) {
            $table->dropForeign(['ride_id']);
            $table->dropColumn([
                'category',
                'ride_id',
                'is_disappearing',
                'auto_dismiss_seconds',
                'expires_at',
                'dismissed_at',
            ]);
        });
    }
};
