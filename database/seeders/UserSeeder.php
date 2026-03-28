<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'sh4rlec',
            'email' => 'sh4rlec@forzaferrari.com',
            'role' => 'admin',
            'status' => 'active',
            'password' => 'bel1655',
        ]);

        User::create([
            'name' => 'Gwen Stacy',
            'email' => 'gwen.stacy@ghostspider.com',
            'role' => 'user',
            'status' => 'active',
            'password' => 'stacy123',
        ]);
    }
}
