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
        Schema::create('course_comparisons', function (Blueprint $table) {

            $table->id();

            $table->foreignId('equivalency_request_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('extracted_course_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('matched_course_id')
                ->nullable()
                ->constrained('study_plan_courses')
                ->nullOnDelete();

            $table->decimal('similarity_percentage', 5, 2)
                ->nullable();

            $table->enum('decision', [
                'accepted',
                'rejected',
                'manual_review'
            ])
                ->nullable();

            $table->text('reason')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_comparisons');
    }
};
