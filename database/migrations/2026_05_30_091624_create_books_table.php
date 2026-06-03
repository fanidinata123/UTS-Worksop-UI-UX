<?php
// SIMPAN KE: database/migrations/2024_01_01_000002_create_books_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('genre');
            $table->integer('price');
            $table->integer('original_price')->nullable();
            $table->text('description')->nullable();
            $table->string('cover_color')->default('#C06888');
            $table->string('cover_image')->nullable();
            $table->decimal('rating', 3, 1)->default(4.5);
            $table->integer('sold')->default(0);
            $table->integer('stock')->default(100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('books'); }
};