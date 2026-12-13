<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 20)->index(); // news, tutorial, guide or page
            $table->string('slug', 180)->unique();
            $table->json('title');
            $table->json('excerpt')->nullable();
            $table->json('body'); // Markdown, per language
            $table->string('cover_path')->nullable();
            $table->string('series', 120)->nullable()->index();
            $table->unsignedInteger('series_position')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
