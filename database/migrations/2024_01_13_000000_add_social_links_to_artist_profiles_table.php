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
        Schema::table('artist_profiles', function (Blueprint $table) {
            $table->string('spotify_url')->nullable()->after('social_links');
            $table->string('soundcloud_url')->nullable()->after('spotify_url');
            $table->string('youtube_url')->nullable()->after('soundcloud_url');
            $table->string('instagram_handle')->nullable()->after('youtube_url');
            $table->string('twitter_handle')->nullable()->after('instagram_handle');
            $table->string('facebook_url')->nullable()->after('twitter_handle');
            $table->json('metadata')->nullable()->after('facebook_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('artist_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'spotify_url', 'soundcloud_url', 'youtube_url',
                'instagram_handle', 'twitter_handle', 'facebook_url', 'metadata'
            ]);
        });
    }
};