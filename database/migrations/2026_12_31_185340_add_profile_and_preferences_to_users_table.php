<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar_path')->nullable()->after('email');
            $table->string('theme')->default('system')->after('avatar_path');
            $table->string('week_starts_on')->default('monday')->after('theme');
            $table->string('time_format')->default('24h')->after('week_starts_on');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar_path', 'theme', 'week_starts_on', 'time_format']);
        });
    }
};