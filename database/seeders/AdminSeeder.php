<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('admin')->insert([
            [
                'name' => 'smit',
                'email' => 'smit@gmail.com',
                'password' => 'smit@123',
                'role' => 'creator',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => 'admin@123',
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
