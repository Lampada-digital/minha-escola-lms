<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('course_modules')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->longText('content')->nullable();
            $table->string('video_provider', 30)->nullable();
            $table->text('video_url')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(0);
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_preview')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->unique(['module_id', 'slug']);
            $table->index(['module_id', 'position']);
        });
    }
    public function down(): void { Schema::dropIfExists('lessons'); }
};
