<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\LeaveBalance;
use App\Enums\LeaveType; 

class LeaveBalanceSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy tất cả các nhân viên
        $users = User::all();

        foreach ($users as $user) {
            // Chỉ tạo leave balance cho loại nghỉ phép Annual
            LeaveBalance::create([
                'user_id' => $user->id,
                'type' => LeaveType::ANNUAL, // Dùng loại nghỉ phép Annual
                'year' => now()->year, // Gán năm hiện tại
                'remaining_days' => 2, // Số ngày nghỉ còn lại cho loại Annual
            ]);
        }
    }
}
