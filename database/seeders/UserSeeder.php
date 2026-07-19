<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
        {
            User::factory()->admin()->create([
                'name'=> 'admin',
                'email'=> 'admin@example.com'
            ]);



            User::factory()
                ->editor()
                ->count(4)
                ->create();
        }
}
