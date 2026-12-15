<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('certifications', 'show_in_hero_strip')) {
            Schema::table('certifications', function (Blueprint $table) {
                $table->dropColumn('show_in_hero_strip');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('certifications', 'show_in_hero_strip')) {
            Schema::table('certifications', function (Blueprint $table) {
                $table->boolean('show_in_hero_strip')->default(true)->after('valid_until');
            });
        }
    }
};
