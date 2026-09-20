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

        $keyword = $request->input('keyword');
        $role = $request->input('role');
        $action = $request->input('action');
        $targetType = $request->input('target_type');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $query = AuditLog::with('user')
            ->latest();

        /*
        |--------------------------------------------------------------------------
        | Phân quyền xem Audit Log
        |--------------------------------------------------------------------------
        */

        // User chỉ xem hoạt động của chính mình
        // hoặc hoạt động liên quan đến đơn nghỉ phép của mình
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

        }

        // Manager xem:
        // - hoạt động của chính mình
        // - hoạt động liên quan đến nhân viên cùng phòng ban
        elseif ($user->role === 'manager') {

            $query->where(function ($q) use ($user) {

                // Hoạt động của chính manager
                $q->where('user_id', $user->id)

                    // Hoặc liên quan đến đơn nghỉ phép
                    // của nhân viên cùng phòng ban
                    ->orWhere(function ($q) use ($user) {

                        $q->where('target_type', 'LeaveRequest')
                            ->whereIn('target_id', function ($sub) use ($user) {

                                $sub->select('id')
                                    ->from('leave_requests')
                                    ->whereIn('user_id', function ($users) use ($user) {

                                        $users->select('id')
                                            ->from('users')
                                            ->where('department_id', $user->department_id);

                                    });

                            });

                    });

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        $query->when($keyword, function ($query, $keyword) {

            $query->where(function ($q) use ($keyword) {

                $q->where('description', 'like', "%{$keyword}%")
                    ->orWhere('action', 'like', "%{$keyword}%")
                    ->orWhere('target_type', 'like', "%{$keyword}%")

                    ->orWhereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery->where('name', 'like', "%{$keyword}%");
                    });

            });

        });

        /*
        |--------------------------------------------------------------------------
        | Filter vai trò
        |--------------------------------------------------------------------------
        */

        $query->when($role, function ($query, $role) {

            $query->whereHas('user', function ($q) use ($role) {
                $q->where('role', $role);
            });

        });

        /*
        |--------------------------------------------------------------------------
        | Filter hành động
        |--------------------------------------------------------------------------
        */

        $query->when($action, function ($query, $action) {

            $query->where('action', $action);

        });

        /*
        |--------------------------------------------------------------------------
        | Filter đối tượng
        |--------------------------------------------------------------------------
        */

        $query->when($targetType, function ($query, $targetType) {

            $query->where('target_type', $targetType);

        });

        /*
        |--------------------------------------------------------------------------
        | Filter từ ngày
        |--------------------------------------------------------------------------
        */

        $query->when($fromDate, function ($query, $fromDate) {

            $query->whereDate('created_at', '>=', $fromDate);

        });

        /*
        |--------------------------------------------------------------------------
        | Filter đến ngày
        |--------------------------------------------------------------------------
        */

        $query->when($toDate, function ($query, $toDate) {

            $query->whereDate('created_at', '<=', $toDate);

        });

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $logs = $query
            ->orderByDesc('created_at')
            ->paginate(10);

        return response()->json($logs);
    }
}
