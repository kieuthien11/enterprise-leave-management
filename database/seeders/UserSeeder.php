<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department; 
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo phong ban
        $departmentIT = Department::create([
            'name' => 'IT',
        ]);

        $departmentSale = Department::create([
            'name' => 'Sale',
        ]);

        // Tạo người dùng
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'department_id' => null,  // Admin không cần department_id
        ]);

        User::create([
            'name' => 'Nhân viên A',
            'email' => 'staff@example.com',
            'phone' => '0123456789',
            'password' => Hash::make('staff123'),
            'role' => 'staff',
            'department_id' => $departmentSale->id, 
            'hire_date' => '2025-10-01'
        ]);

        User::create([
            'name' => 'Quản lý B',
            'email' => 'manager@example.com',
            'password' => Hash::make('manager123'),
            'role' => 'manager',
            'department_id' => $departmentIT->id,
            'hire_date' => '2025-10-01'
        ]);
    }
}
