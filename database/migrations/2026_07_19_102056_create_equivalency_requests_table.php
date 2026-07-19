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
        Schema::create('equivalency_requests', function (Blueprint $table) {

            $table->id();

            // المحرر الذي أنشأ الطلب
            $table->foreignId('editor_id')
                ->constrained('users')
                ->cascadeOnDelete();


            // بيانات الطالب
            $table->string('student_name');
            $table->string('national_id');
            $table->string('previous_student_number')->nullable();


            // الدراسة السابقة
            $table->string('previous_university');
            $table->string('previous_college');
            $table->string('previous_major');


            // الدراسة المطلوبة
            $table->string('target_college');
            $table->string('target_major');


            // كشف الدرجات
            $table->string('transcript')->nullable();


            // حالة الطلب
            $table->enum('status', [
                'pending',
                'processing',
                'completed',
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
        Schema::dropIfExists('equivalency_requests');
    }
};
