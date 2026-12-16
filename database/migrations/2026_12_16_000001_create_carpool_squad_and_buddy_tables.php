<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buddies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('buddy_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('phone');
            $table->string('pickup_area');
            $table->string('neighborhood_building')->nullable();
            $table->boolean('is_trusted')->default(true);
            $table->timestamps();
        });

        Schema::create('carpool_squads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creator_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('neighborhood')->nullable();
            $table->string('pickup_area');
            $table->string('destination');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('squad_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('squad_id')->constrained('carpool_squads')->cascadeOnDelete();
            $table->foreignId('buddy_id')->nullable()->constrained('buddies')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('member_name');
            $table->string('member_phone')->nullable();
            $table->string('role')->default('member'); // leader, member
            $table->string('status')->default('invited'); // invited, accepted, removed
            $table->timestamp('invited_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('commute_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('squad_id')->constrained('carpool_squads')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('day_of_week');
            $table->time('departure_time');
            $table->time('return_time')->nullable();
            $table->string('pickup_point');
            $table->string('destination');
            $table->string('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commute_schedules');
        Schema::dropIfExists('squad_members');
        Schema::dropIfExists('carpool_squads');
        Schema::dropIfExists('buddies');
    }
};
