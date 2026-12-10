<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'id' => 1,
            'name' => 'Admin',
            'email' => 'admin234@yopmail.com',
            'password' => '$2y$12$9YUrBSlnB8D9yEaQJG0CpeZQcQ9tPOAJp481rI9sS9KnzpY00YCQS',
            'remember_token' => '7K8iYSLfgWP02BWvIagjl0qINRJTcb8e0RVbmdkgxQVnI7pOzi9q1UsKleei',
        ]);
    }
}
