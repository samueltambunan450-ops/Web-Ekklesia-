<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->unsignedBigInteger('view_count')->default(0);
        });

        Schema::table('board_members', function (Blueprint $table) {
            $table->string('unit')->nullable();
            $table->string('favorite_quote', 500)->nullable();
        });

        Schema::create('prayer_requests', function (Blueprint $table) {
            $table->id();
            $table->text('body');
            $table->string('name')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('is_approved')->default(false);
            $table->unsignedBigInteger('prayed_count')->default(0);
            $table->timestamps();
        });

        Schema::create('birthday_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('birth_date');
            $table->timestamps();
        });

        Schema::create('visitor_logs', function (Blueprint $table) {
            $table->id();
            $table->char('session_hash', 64);
            $table->date('visit_date');
            $table->timestamps();
            $table->unique(['session_hash', 'visit_date']);
        });

        Schema::create('join_clicks', function (Blueprint $table) {
            $table->id();
            $table->timestamp('clicked_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('join_clicks');
        Schema::dropIfExists('visitor_logs');
        Schema::dropIfExists('birthday_members');
        Schema::dropIfExists('prayer_requests');

        Schema::table('board_members', function (Blueprint $table) {
            $table->dropColumn(['unit', 'favorite_quote']);
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn('view_count');
        });
    }
};
