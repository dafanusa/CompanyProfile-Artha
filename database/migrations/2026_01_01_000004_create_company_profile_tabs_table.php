<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_profile_tabs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // sejarah, visi-misi, struktur
            $table->string('tab_label', 100);
            $table->string('highlight_metric', 100)->nullable();
            $table->string('highlight_subtitle', 150)->nullable();
            $table->string('title');
            $table->longText('narrative');
            $table->json('achievements')->nullable();
            $table->enum('media_type', ['image', 'video'])->default('image');
            $table->string('media_path')->nullable();
            $table->string('video_url')->nullable();
            $table->text('quote_caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profile_tabs');
    }
};
