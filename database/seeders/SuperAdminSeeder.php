<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('name', 'super_admin')->first();

        User::create([
            'role_id' => $role->id,
            'name' => 'Super Admin',
            'email' => 'admin@tamilschool.com',
            'password' => Hash::make('Admin@123'),
            'status' => true,
        ]);
    }
}