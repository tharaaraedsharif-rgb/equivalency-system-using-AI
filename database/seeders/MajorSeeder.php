<?php

namespace Database\Seeders;

use App\Models\College;
use App\Models\Major;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MajorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $college = College::first();

        Major::insert([
            [
                'college_id' => $college->id,
                'name' => 'Computer Science',
            ],
            [
                'college_id' => $college->id,
                'name' => 'Computer Networks',
            ],
            [
                'college_id' => $college->id,
                'name' => 'Applied Information Technology',
            ],
        ]);
    }
}
