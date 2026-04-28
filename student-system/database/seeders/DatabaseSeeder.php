<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'username' => 'admin',
        ], [
            'name'       => 'Admin',
            'username'   => 'admin',
            'password'   => '@admin143',
            'role'       => 'admin',
            'student_id' => null,
        ]);
    }
}
