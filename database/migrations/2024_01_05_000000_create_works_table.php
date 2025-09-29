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
        Schema::create('works', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artist_id')->constrained('artist_profiles')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->enum('type', ['music', 'video', 'ebook']);
            $table->decimal('price', 10, 2);
            $table->string('preview_url')->nullable();
            $table->string('cover_image')->nullable();
            $table->json('metadata')->nullable();
            $table->enum('status', ['draft', 'published', 'suspended'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('downloads_count')->default(0);
            $table->unsignedInteger('purchases_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index('type');
            $table->index('artist_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('works');
    }
};