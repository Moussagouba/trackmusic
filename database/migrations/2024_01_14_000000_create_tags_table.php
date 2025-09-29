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
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type')->default('general'); // music, artist, genre, mood, instrument, etc.
            $table->string('color')->nullable(); // Pour l'affichage
            $table->text('description')->nullable();
            $table->integer('usage_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['type', 'is_featured']);
            $table->index('usage_count');
        });

        // Table pivot pour les œuvres
        Schema::create('taggable', function (Blueprint $table) {
            $table->id();
            $table->morphs('taggable'); // work, artist_profile, etc.
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['taggable_type', 'taggable_id', 'tag_id']);
            $table->index(['taggable_type', 'tag_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taggable');
        Schema::dropIfExists('tags');
    }
};