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
        Schema::create('equivalencies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('equivalency_request_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('extracted_course_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('study_plan_course_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('similarity', 5, 2);

            $table->text('ai_reason');

            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equivalencies');
    }
};
