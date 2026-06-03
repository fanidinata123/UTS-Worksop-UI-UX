<?php
// SIMPAN KE: database/migrations/2024_01_01_000003_create_articles_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->text('excerpt');
            $table->longText('content');
            $table->string('cover_color')->default('#C06888');
            $table->string('cover_image')->nullable();
            $table->string('author')->default('Tim Novella');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('articles'); }
};