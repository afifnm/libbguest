<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->date('visit_date');
            $table->dateTime('visited_at');

            $table->unique(['student_id', 'visit_date'], 'uq_visit_per_day');
            $table->index('visit_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
