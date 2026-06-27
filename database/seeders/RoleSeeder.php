<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::insert([
            [
                'name' => 'super_admin',
                'display_name' => 'Super Admin',
                'description' => 'System Super Administrator',
            ],
            [
                'name' => 'admin',
                'display_name' => 'Admin',
                'description' => 'School Administrator',
            ],
            [
                'name' => 'teacher',
                'display_name' => 'Teacher',
                'description' => 'Teacher',
            ],
            [
                'name' => 'parent',
                'display_name' => 'Parent',
                'description' => 'Parent / Guardian',
            ],
            [
                'name' => 'student',
                'display_name' => 'Student',
                'description' => 'Student',
            ],
        ]);
    }
}