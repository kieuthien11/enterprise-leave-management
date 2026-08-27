<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\LeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Enums\LeaveType;
use Carbon\Carbon;
use App\Mail\LeaveNotifyUserMail;
use App\Mail\NotifyUserMail;
use Illuminate\Support\Facades\Mail;

class LeaveController extends Controller
{
    // Constructor để đảm bảo chỉ người dùng có quyền mới truy cập
    public function __construct()
    {
    }

    // Hiển thị trang Dashboard
    public function index(Request $request)
    {
        $user = Auth::user();

        // Lấy keyword và status từ query string
        $keyword = $request->input('keyword');
        $status = $request->input('status');

        // Query đơn nghỉ phép theo user hiện tại + lọc theo keyword & status nếu có
        $leaveRequests = LeaveRequest::with('approver')
            ->where('user_id', $user->id)
            ->when($keyword, function ($query, $keyword) {
                return $query->where(function ($q) use ($keyword) {
                    $q->where('type', 'like', "%{$keyword}%")
                      ->orWhere('start_date', 'like', "%{$keyword}%")
                      ->orWhere('end_date', 'like', "%{$keyword}%")
                      ->orWhere('reason', 'like', "%{$keyword}%")
                      ->orWhereHas('approver', function ($subQuery) use ($keyword) {
                          $subQuery->where('name', 'like', "%{$keyword}%");
                      });
                });
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->paginate(10); // Hiển thị 10 bản ghi mỗi trang

        $managers = User::where('role', 'manager')->where('department_id', $user->department_id)->get();

        return response()->json($leaveRequests);
    }

    // Lưu đơn nghỉ phép
    public function store(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'start_date'    => 'required|date',
            'start_period'  => 'required|in:AM,PM',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'end_period'    => 'required|in:AM,PM',
            'type'          => 'required|string|max:50',
            'reason'        => 'required|string|max:1000',
            'approved_by'   => 'required|exists:users,id',
        ]);
        
        $reason = $request->reason;

        // Tạo đơn nghỉ phép
        $leave = LeaveRequest::create([
            'user_id'       => $user->id,
            'start_date'    => $request->start_date,
            'end_date'      => $request->end_date,
            'start_period'  => $request->start_period,
            'end_period'    => $request->end_period,
            'type'          => $request->type, // nếu type là id từ bảng types, đổi tên cho rõ ràng
            'reason'        => $reason,
            'status'        => 'pending', // Mặc định trạng thái chờ duyệt
            'submitted_at'  => now(),
            'approved_by'   => $request->approved_by,
        ]);

        $userApproval = User::query()->where('id', $request->approved_by)->first();
        
         // Tính số ngày nghỉ
        $start = Carbon::parse($leave->start_date);
        $end = Carbon::parse($leave->end_date);

        // Tính số ngày chênh lệch
        $days = $start->diffInDays($end);

        // Tính nửa ngày đầu
        $startHalf = $leave->start_period === 'PM' ? 0.5 : 1;
        $textStart = $leave->start_period === 'PM' ? 'Chiều' : 'Sáng';

        // Tính nửa ngày cuối
        $endHalf = $leave->end_period === 'AM' ? 0.5 : 1;
        $textEnd = $leave->end_period === 'PM' ? 'Chiều' : 'Sáng';

        // Tổng ngày nghỉ
        $totalLeaveDays = 0;
        if ($start->equalTo($end)) {
            // Cùng ngày
            $totalLeaveDays = ($leave->start_period === $leave->end_period) ? 0.5 : 1;
        } else {
            $totalLeaveDays = ($days - 1) + $startHalf + $endHalf;
        }
        
        $dataSend = [
            'approverName' => $userApproval->name,
            'employeeName' => $user->name,
            'employeePosition' => $user->position,
            'leaveType' => LeaveType::STATUS[$leave->type],
            'startDate' => sprintf('%s (%s)', $leave->start_date, $textStart),
            'endDate' => sprintf('%s (%s)', $leave->end_date, $textEnd),
            'totalDays' => $totalLeaveDays,
            'reason' => $reason,
            'approveUrl' => 'http://localhost:8000/leave/approval',
        ];

        try {
            Mail::to($userApproval->email)->send(new NotifyUserMail($dataSend));
        } catch (Throwable $e) {
            report($e);
        }

        return response()->json([
            'message' => 'Created successfully'
        ], 201);
    }

    // Phê duyệt nghỉ phép
    public function approval(Request $request)
    {
        $user = Auth::user();
        // Lấy keyword và status từ query string
        $keyword = $request->input('keyword');
        $status = $request->input('status');
                
        // Query đơn nghỉ phép theo user hiện tại + lọc theo keyword & status nếu có
        $leaveRequests = LeaveRequest::with('approver')
            ->where('approved_by', $user->id)
            ->when($keyword, function ($query, $keyword) {
                return $query->where(function ($q) use ($keyword) {
                    $q->where('type', 'like', "%{$keyword}%")
                      ->orWhere('start_date', 'like', "%{$keyword}%")
                      ->orWhere('end_date', 'like', "%{$keyword}%")
                      ->orWhere('reason', 'like', "%{$keyword}%")
                      ->orWhere('name', 'like', "%{$keyword}%");
                });
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->paginate(10); // Hiển thị 10 bản ghi mỗi trang

        
        return response()->json($leaveRequests);
    }

    public function destroy($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        $leaveRequest->delete();

        return response()->json([], 204);
    }

    public function updateStatus(Request $request, $id)
    {
        $leave = LeaveRequest::findOrFail($id);

        if ($leave->status !== 'pending') {
            return response()->json(['message' => 'Không thể cập nhật trạng thái này'], 400);
        }

        $status = $request->input('status');
        if (!in_array($status, ['approved', 'rejected'])) {
            return response()->json(['message' => 'Trạng thái không hợp lệ'], 422);
        }

        $start = Carbon::parse($leave->start_date);
        $end = Carbon::parse($leave->end_date);

        // Tính số ngày chênh lệch
        $days = $start->diffInDays($end);

        // Tính nửa ngày đầu
        $startHalf = $leave->start_period === 'PM' ? 0.5 : 1;
        $textStart = $leave->start_period === 'PM' ? 'Chiều' : 'Sáng';

        // Tính nửa ngày cuối
        $endHalf = $leave->end_period === 'AM' ? 0.5 : 1;
        $textEnd = $leave->end_period === 'PM' ? 'Chiều' : 'Sáng';

        // Tổng ngày nghỉ
        $totalLeaveDays = 0;
        if ($start->equalTo($end)) {
            // Cùng ngày
            $totalLeaveDays = ($leave->start_period === $leave->end_period) ? 0.5 : 1;
        } else {
            $totalLeaveDays = ($days - 1) + $startHalf + $endHalf;
        }


        if ($status === 'approved' && $leave->type === LeaveType::ANNUAL) {
             // Tính số ngày nghỉ
            $leaveBalance = LeaveBalance::where('user_id', $leave->user_id)->first();

            if (!$leaveBalance || $leaveBalance->remaining_days < $totalLeaveDays) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không đủ ngày phép'
                ]);
            }

            // Trừ ngày phép
            $leaveBalance->remaining_days -= $totalLeaveDays;
            $leaveBalance->save();
        }

        $userApproval = auth()->user();
        $leave->status = $status;
        $leave->approved_by = $userApproval->id;

        $leave->save();
        
        $userRequest = User::findOrFail($leave->user_id);

        $dataSend = [
            'approverName' => $userApproval->name,
            'employeeName' => $userRequest->name,
            'employeePosition' => $userRequest->position,
            'leaveType' => LeaveType::STATUS[$leave->type],
            'startDate' => sprintf('%s (%s)', $leave->start_date, $textStart),
            'endDate' => sprintf('%s (%s)', $leave->end_date, $textEnd),
            'totalDays' => $totalLeaveDays,
            'reason' => $leave->reason,
            'approveUrl' => 'http://localhost:8000/leave',
            'status' => $status
        ];

        try {
            Mail::to($userRequest->email)->send(new LeaveNotifyUserMail($dataSend));
        } catch (Throwable $e) {
            report($e);
        }

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }
}
