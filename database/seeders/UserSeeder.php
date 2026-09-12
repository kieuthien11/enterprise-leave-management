<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department; 
use App\Models\Position; 
use App\Models\Workflow; 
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

        $positionNV = Position::create([
            'name' => 'Nhân viên',
        ]);

        $positionTP = Position::create([
            'name' => 'Trưởng phòng',
        ]);

        $positionGD = Position::create([
            'name' => 'Giám đốc',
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
            'name' => 'Đặng Thị Kim Mai',
            'email' => 'staff@example.com',
            'phone' => '0123456789',
            'password' => Hash::make('staff123'),
            'role' => 'staff',
            'department_id' => $departmentIT->id, 
            'position_id' => $positionNV->id,
            'hire_date' => '2026-09-01'
        ]);

        User::create([
            'name' => 'Bùi Ngọc Sơn',
            'email' => 'manager@example.com',
            'phone' => '0123456788',
            'password' => Hash::make('manager123'),
            'role' => 'manager',
            'department_id' => $departmentIT->id,
            'position_id' => $positionTP->id,
            'hire_date' => '2026-09-01'
        ]);

        User::create([
            'name' => 'Phạm Phương Dung',
            'email' => 'director@example.com',
            'phone' => '0123456777',
            'password' => Hash::make('director123'),
            'role' => 'manager',
            'department_id' => $departmentIT->id,
            'position_id' => $positionGD->id,
            'hire_date' => '2026-09-01'
        ]);

        $workflow = Workflow::create([
            'name' => 'Nghỉ phép công ty',
            'is_default' => true,
        ]);

        $workflowIT = Workflow::create([
            'name' => 'Nghỉ phép phòng IT',
            'department_id' => $departmentIT->id,
            'is_default' => true,
        ]);


    }
}
