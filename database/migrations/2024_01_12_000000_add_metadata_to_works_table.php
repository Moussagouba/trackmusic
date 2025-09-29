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
        Schema::table('works', function (Blueprint $table) {
            // Ces colonnes existent déjà dans create_works_table.php
            // $table->json('metadata')->nullable()->after('cover_image');

            // Nouvelles colonnes à ajouter
            $table->json('tags')->nullable()->after('metadata');
            $table->text('lyrics')->nullable()->after('tags');
            $table->integer('bpm')->nullable()->after('lyrics');
            $table->string('key_signature')->nullable()->after('bpm');
            $table->json('technical_info')->nullable()->after('key_signature');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('works', function (Blueprint $table) {
            $table->dropColumn(['tags', 'lyrics', 'bpm', 'key_signature', 'technical_info']);
        });
    }
};