<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->text('synopsis')->nullable();
            $table->string('author', 150);
            $table->string('publisher', 150);
            $table->unsignedSmallInteger('publish_year');
            $table->timestamps();
            $table->softDeletes();

            $table->fullText(['title', 'author']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
