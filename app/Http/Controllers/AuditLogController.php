<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AuditLogController extends Controller
{
    // Constructor để đảm bảo chỉ người dùng có quyền mới truy cập
    public function __construct()
    {}

    public function index(Request $request)
    {
        $user = auth()->user();

        $query = AuditLog::with('user')
        ->latest();
       
        if ($user->role === 'staff') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                ->orWhere(function ($q) use ($user) {
                    $q->where('target_type', 'LeaveRequest')
                        ->whereIn('target_id', function ($sub) use ($user) {
                            $sub->select('id')
                                ->from('leave_requests')
                                ->where('user_id', $user->id);
                        });
                });
            });

        } elseif ($user->role === 'manager') {

            $query->where(function ($q) use ($user) {

                // Hoạt động của chính manager
                $q->where('user_id', $user->id)

                // Hoặc liên quan đến nhân viên cùng phòng ban
                ->orWhereIn('target_id', function ($sub) use ($user) {
                    $sub->select('id')
                        ->from('leave_requests')
                        ->whereIn('user_id', function ($users) use ($user) {
                            $users->select('id')
                                ->from('users')
                                ->where('department_id', $user->department_id);
                        });
                });

            });

        }

        // admin không filter

        return response()->json(
            $query->orderBy('created_at')->paginate(10)
        );
    }
}
