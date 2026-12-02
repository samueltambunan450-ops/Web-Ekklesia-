<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->boolean('requires_registration')->default(false)->after('is_featured');
            $table->integer('max_participants')->nullable()->after('requires_registration');
            $table->dateTime('registration_deadline')->nullable()->after('max_participants');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn(['requires_registration', 'max_participants', 'registration_deadline']);
        });
    }
};
