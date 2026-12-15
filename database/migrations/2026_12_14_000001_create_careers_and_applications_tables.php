<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('careers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('department', 120);
            $table->string('employment_type', 80)->default('Full-Time');
            $table->string('location', 150)->default('Timika, Papua Tengah');
            $table->string('experience_level', 100)->nullable();
            $table->text('summary')->nullable();
            $table->json('responsibilities')->nullable();
            $table->json('requirements')->nullable();
            $table->date('closing_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('career_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('career_id')->nullable()->constrained('careers')->nullOnDelete();
            $table->string('position_title');
            $table->string('full_name', 150);
            $table->string('phone', 40);
            $table->string('email', 150);
            $table->string('domicile', 150)->nullable();
            $table->text('experience_summary');
            $table->string('cv_path')->nullable();
            $table->string('cv_original_name')->nullable();
            $table->string('status', 30)->default('new');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_applications');
        Schema::dropIfExists('careers');
    }
};
