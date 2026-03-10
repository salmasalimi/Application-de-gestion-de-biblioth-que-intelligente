<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'site')) {
                $table->string('site')->nullable();
            }

            if (!Schema::hasColumn('users', 'niveau')) {
                $table->string('niveau')->nullable();
            }

            if (!Schema::hasColumn('users', 'photo')) {
                $table->string('photo')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'site')) {
                $table->dropColumn('site');
            }

            if (Schema::hasColumn('users', 'niveau')) {
                $table->dropColumn('niveau');
            }

            if (Schema::hasColumn('users', 'photo')) {
                $table->dropColumn('photo');
            }
        });
    }
};
