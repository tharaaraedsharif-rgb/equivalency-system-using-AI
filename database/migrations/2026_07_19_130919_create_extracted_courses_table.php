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
        Schema::create('extracted_courses', function (Blueprint $table) {
            $table->id();
 // الطلب المرتبط
            $table->foreignId('equivalency_request_id')
                ->constrained()
                ->cascadeOnDelete();
// بيانات المادة المستخرجة
            $table->string('course_code')->nullable();

            $table->string('course_name');

            $table->unsignedTinyInteger('credit_hours')->nullable();

            $table->string('grade')->nullable();

            $table->string('semester')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extracted_courses');
    }
};
