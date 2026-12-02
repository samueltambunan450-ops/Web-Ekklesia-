<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('board_members', function (Blueprint $table) {
            $table->text('vision')->nullable()->after('period');
            $table->text('mission')->nullable()->after('vision');
            $table->text('programs')->nullable()->after('mission');
            $table->string('slug')->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('board_members', function (Blueprint $table) {
            $table->dropColumn(['vision', 'mission', 'programs', 'slug']);
        });
    }
};
