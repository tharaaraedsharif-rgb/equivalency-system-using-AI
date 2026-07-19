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
        Schema::table('equivalency_requests', function (Blueprint $table) {

            $table->foreignId('target_college_id')
                ->after('previous_major')
                ->constrained('colleges');

            $table->foreignId('target_major_id')
                ->after('target_college_id')
                ->constrained('majors');

            $table->dropColumn([
                'target_college',
                'target_major',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
