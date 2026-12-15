<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('career_applications', function (Blueprint $table) {
            $table->string('drive_file_id')->nullable()->after('cv_original_name');
            $table->string('drive_file_url', 500)->nullable()->after('drive_file_id');
        });
    }

    public function down(): void
    {
        Schema::table('career_applications', function (Blueprint $table) {
            $table->dropColumn(['drive_file_id', 'drive_file_url']);
        });
    }
};
