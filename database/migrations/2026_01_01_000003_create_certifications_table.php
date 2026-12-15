<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 100)->nullable();
            $table->string('issuer')->nullable();
            $table->string('category', 50)->default('mutu'); // mutu, k3, kompetensi, badan_usaha
            $table->text('description')->nullable();
            $table->string('badge_image')->nullable();
            $table->date('valid_until')->nullable();
            $table->boolean('show_in_hero_strip')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};
