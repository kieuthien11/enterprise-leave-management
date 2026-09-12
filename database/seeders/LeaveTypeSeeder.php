<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LeaveType;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        LeaveType::create([
            'name' => "Nghỉ phép có lương",
            'is_paid' => true,
            'max_days' => 1, 
            'is_active' => true
        ]);

        LeaveType::create([
            'name' => "Nghỉ phép không lương",
            'is_paid' => false,
            'max_days' => 1, 
            'is_active' => true
        ]);

        LeaveType::create([
            'name' => "Nghỉ phép sinh nhật",
            'is_paid' => false,
            'max_days' => 1, 
            'is_active' => true
        ]);
    }
}
