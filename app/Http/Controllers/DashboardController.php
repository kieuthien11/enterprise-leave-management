<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // Check the user's role
        if (Auth::user()->role == 'admin') {
            // If admin, return the user management page
            return response()->json([
                'data' => []
            ]);
        }
        
        $user = Auth::user();

        // Lấy thông tin nghỉ phép của người dùng
        $leaveBlance = LeaveBalance::where('user_id', $user->id)
            ->first();
        $remainingLeave = $leaveBlance->remaining_days;

        $usedLeave = LeaveRequest::where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereYear('start_date', Carbon::now()->year)
            ->sum(DB::raw('DATEDIFF(end_date, start_date) + 1'));

        // Lấy số đơn nghỉ phép đang chờ duyệt và bị từ chối
        $pendingRequests = LeaveRequest::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processing'])
            ->count();

        $rejectedRequests = LeaveRequest::where('user_id', $user->id)
            ->where('status', 'rejected')
            ->count();
        
        // If the user is a manager or staff, return the dashboard
        return response()->json([
            'data' => [
                'used_leave' => (float) $usedLeave,
                'remaining_leave' => $remainingLeave,
                'pending_requests' => $pendingRequests,
                'rejected_requests' => $rejectedRequests
            ]
        ]);
    }
}
