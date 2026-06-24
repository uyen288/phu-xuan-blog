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
        User::create([
            'name' => 'Admin Blog',
            'email' => 'admin@phu-xuan-blog.test',
            'password' => bcrypt('password'),
        ]);
        
        User::factory()->count(9)->create();
    }
}
