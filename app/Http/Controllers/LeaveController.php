<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use App\Models\Position;
use App\Models\Workflow;
use App\Models\WorkflowDetail;
use App\Models\ApprovalStep;
use App\Jobs\SendLeaveNotificationMail;
use App\Jobs\SendNotifyUserMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Mail\LeaveNotifyUserMail;
use App\Mail\NotifyUserMail;
use Illuminate\Support\Facades\Mail;
use App\Models\AuditLog;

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
        $leaveRequests = LeaveRequest::with('approver', 'leaveType')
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

        $leaveRequests->getCollection()->transform(function ($leaveRequest) {
            $leaveRequest->approvals = ApprovalStep::query()->with('approval.position')
                ->where('leave_request_id', $leaveRequest->id)
                ->orderBy('level')
                ->get()
                ->toArray();

            return $leaveRequest;
        });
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
            'leave_type_id' => 'required|exists:leave_types,id',
            'reason'        => 'required|string|max:1000',
        ]);
        
        $reason = $request->reason;

        $workflow = Workflow::query()->where('department_id', $user->department_id)->where('is_default', true)->first();
        if (!$workflow) {
            $workflow = Workflow::query()->where('department_id', $user->department_id)->first();
        }
        if (!$workflow) {
            $workflow = Workflow::query()->whereNull('department_id')->where('is_default', true)->first();
        }
        if (!$workflow) {
            $workflow = Workflow::query()->whereNull('department_id')->orderBy('created_at')->first();
        }
        if (!$workflow) {
            return response()->json(['message' => 'Chưa tạo quy trình để áp dụng nghỉ phép'], 400);
        }

        $workflowDetail = WorkflowDetail::query()->where('workflow_id', $workflow->id)->orderBy('order_by')->first();
        if (!$workflowDetail) {
            return response()->json(['message' => 'Chưa tạo quy trình chi tiết để áp dụng nghỉ phép'], 400);
        }
     
        $userApproval = User::query()
            ->where('department_id', $user->department_id)
            ->where('position_id', $workflowDetail->position_id)
        ->first();

        if (!$userApproval) {
            return response()->json(['message' => 'Không tìm thấy người phê duyệt'], 400);
        }

         // Tính số ngày nghỉ
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);

        // Tính số ngày chênh lệch
        $days = $start->diffInDays($end);

        // Tính nửa ngày đầu
        $startHalf = $request->start_period === 'PM' ? 0.5 : 1;
        $textStart = $request->start_period === 'PM' ? 'Chiều' : 'Sáng';

        // Tính nửa ngày cuối
        $endHalf = $request->end_period === 'AM' ? 0.5 : 1;
        $textEnd = $request->end_period === 'PM' ? 'Chiều' : 'Sáng';

        // Tổng ngày nghỉ
        $totalLeaveDays = 0;
        if ($start->equalTo($end)) {
            // Cùng ngày
            $totalLeaveDays = ($request->start_period === $request->end_period) ? 0.5 : 1;
        } else {
            $totalLeaveDays = ($days - 1) + $startHalf + $endHalf;
        }

        // Tạo đơn nghỉ phép
        $leave = LeaveRequest::create([
            'user_id'       => $user->id,
            'start_date'    => $request->start_date,
            'end_date'      => $request->end_date,
            'start_period'  => $request->start_period,
            'end_period'    => $request->end_period,
            'leave_type_id' => $request->leave_type_id, // nếu type là id từ bảng types, đổi tên cho rõ ràng
            'reason'        => $reason,
            'status'        => 'pending', // Mặc định trạng thái chờ duyệt
            'total_days'    => $totalLeaveDays,
            'submitted_at'  => now(),
        ]);

        $approvalStep = ApprovalStep::create([
            'leave_request_id'       => $leave->id,
            'level'    =>       $workflowDetail->order_by,
            'approved_by'      => $userApproval->id,
            'status'        => 'pending', // Mặc định trạng thái chờ duyệt
        ]);

                
        $position = Position::query()->where('id', $user->position_id)->first();
        $leaveType = LeaveType::findOrFail($request->leave_type_id);

        $dataSend = [
            'approverName' => $userApproval->name,
            'employeeName' => $user->name,
            'employeePosition' => $position->name,
            'leaveType' => $leaveType->name,
            'startDate' => sprintf('%s (%s)', $leave->start_date, $textStart),
            'endDate' => sprintf('%s (%s)', $leave->end_date, $textEnd),
            'totalDays' => $totalLeaveDays,
            'reason' => $reason,
            'approveUrl' => config('app.url') . '/leave/approval',
        ];

        SendNotifyUserMail::dispatch(
            $dataSend,
            $userApproval->email
        );

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'target_type' => 'LeaveRequest',
            'target_id' => $leave->id,
            'description' => 'Tạo đơn nghỉ phép',
            'old_values' => null,
            'new_values' => [
                'status' => $leave->status,
                'start_date' => $leave->start_date,
                'end_date' => $leave->end_date,
                'total_days' => $leave->total_days,
            ],
        ]);

        return response()->json([
            'message' => 'Created successfully'
        ], 201);
    }

    // Phê duyệt nghỉ phép
    public function getApprovalList(Request $request)
    {
        $user = Auth::user();
        // Lấy keyword và status từ query string
        $keyword = $request->input('keyword');
        $status = $request->input('status');
        $approvalStepIds = [];
        $approvalStepPendingIds = [];
        $approvalSteps = ApprovalStep::query()->where('approved_by', $user->id)->get();
        foreach ($approvalSteps as $approvalStep) {
            $approvalStepIds[] = $approvalStep->leave_request_id;
            if ($approvalStep->status === 'pending') {
                $approvalStepPendingIds[] = $approvalStep->leave_request_id;
            }
        }

        // Query đơn nghỉ phép theo user hiện tại + lọc theo keyword & status nếu có
        $leaveRequests = LeaveRequest::query()
        ->with('user', 'leaveType')
        ->whereIn('id', $approvalStepIds)

        ->when($keyword, function ($query, $keyword) {
            return $query->where(function ($q) use ($keyword) {

                // Search tên loại nghỉ phép
                $q->whereHas('leaveType', function ($leaveTypeQuery) use ($keyword) {
                    $leaveTypeQuery->where('name', 'like', "%{$keyword}%");
                })

                // Search tên user
                ->orWhereHas('user', function ($userQuery) use ($keyword) {
                    $userQuery->where('name', 'like', "%{$keyword}%");
                })

                // Search các field của leave_requests
                ->orWhere('start_date', 'like', "%{$keyword}%")
                ->orWhere('end_date', 'like', "%{$keyword}%")
                ->orWhere('reason', 'like', "%{$keyword}%");
            });
        })

        ->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })

        ->paginate(10);

        $leaveRequests->getCollection()->transform(function ($leaveRequest) use ($approvalStepPendingIds) {
            $leaveRequest->is_approval = in_array(
                $leaveRequest->id,
                $approvalStepPendingIds
            );

            $leaveRequest->approvals = ApprovalStep::query()->with('approval.position')
                ->where('leave_request_id', $leaveRequest->id)
                ->orderBy('level')
                ->get()
                ->toArray();

            return $leaveRequest;
        });
        return response()->json($leaveRequests);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $leaveRequest = LeaveRequest::findOrFail($id);

        if ($leaveRequest->user_id !== $user->id) {
            return response()->json(['message' => 'Không có quyền xóa'], 403);
        }

        if ($leaveRequest->status !== 'pending') {
            return response()->json(['message' => 'Không thể xóa nghỉ phép. Bời vì đang xử lý'], 400);
        }
        
        $oldValues = $leaveRequest->toArray();

        ApprovalStep::query()
            ->where('leave_request_id', $leaveRequest->id)
            ->delete();

        $leaveRequest->delete();

        // Audit log
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'target_type' => 'LeaveRequest',
            'target_id' => $id, 
            'description' => 'Xóa đơn nghỉ phép',
            'old_values' => $oldValues,
            'new_values' => null,
        ]);

        return response()->json([], 204);
    }

    public function updateStatus(Request $request, $id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $leaveType = LeaveType::findOrFail($leave->leave_type_id);
      
        if ($leave->status !== 'pending' && $leave->status !== 'processing') {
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

        $user = Auth::user();
        $approvalStep = ApprovalStep::query()
            ->where('leave_request_id', $id)
            ->where('approved_by', $user->id)
            ->first();
        
        if ($approvalStep->status !== 'pending') {
            return response()->json(['message' => 'Không thể phê duyệt, trạng thái không hợp lệ'], 400);
        }

        $userApproval = auth()->user();
        $totalLeaveDays = 0;
        if ($start->equalTo($end)) {
            // Cùng ngày
            $totalLeaveDays = ($leave->start_period === $leave->end_period) ? 0.5 : 1;
        } else {
            $totalLeaveDays = ($days - 1) + $startHalf + $endHalf;
        }
        if ($status === 'approved') {
            // Tính số ngày nghỉ
            $leaveBalance = LeaveBalance::where('user_id', $leave->user_id)->where('year', now()->year)->first();
            if ($leaveType->is_paid) {
                // Tổng ngày nghỉ
                if (!$leaveBalance || $leaveBalance->remaining_days < $totalLeaveDays) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Không đủ ngày phép'
                    ]);
                }
            }
            
            $workflow = Workflow::query()->where('department_id', $user->department_id)->where('is_default', true)->first();
            if (!$workflow) {
                $workflow = Workflow::query()->where('department_id', $user->department_id)->first();
            }
            if (!$workflow) {
                $workflow = Workflow::query()->whereNull('department_id')->where('is_default', true)->first();
            }
            if (!$workflow) {
                $workflow = Workflow::query()->whereNull('department_id')->orderBy('created_at')->first();
            }
            if (!$workflow) {
                return response()->json(['message' => 'Chưa tạo quy trình để áp dụng nghỉ phép'], 400);
            }
            
            $workflowDetail = WorkflowDetail::query()
                ->where('workflow_id', $workflow->id)
                ->where('order_by', '>', $approvalStep->level)
                ->first();

            $oldStatus = $leave->status;

            if ($workflowDetail) {
                $userNextApproval = User::query()
                    ->where('department_id', $user->department_id)
                    ->where('position_id', $workflowDetail->position_id)
                ->first();

                if (!$userNextApproval) {
                    return response()->json(['message' => 'Không tìm thấy người phê duyệt'], 400);
                }
            
                $exist = ApprovalStep::query()
                    ->where('leave_request_id', $leave->id)
                    ->where('level', $workflowDetail->order_by)
                    ->where('approved_by', $userNextApproval->id)
                    ->where('status', 'pending')
                    ->first();
                if ($exist) {
                    return response()->json(['message' => 'Phê duyệt cấp tiếp theo đã được tạo'], 400);
                }

                ApprovalStep::create([
                    'leave_request_id'       => $leave->id,
                    'level'    =>       $workflowDetail->order_by,
                    'approved_by'      => $userNextApproval->id,
                    'status'        => 'pending', // Mặc định trạng thái chờ duyệt
                ]);
                $leave->status = 'processing';
                $leave->save();
            } else {
                // Trừ ngày phép
                if ($leaveType->is_paid) {
                    // Tổng ngày nghỉ
                    $leaveBalance->remaining_days -= $totalLeaveDays;
                    $leaveBalance->save();
                }

                $leave->status = $status;
                $leave->save();
            }

            $approvalStep->status = $status;
            $approvalStep->action_at = now();
            $approvalStep->save();
            
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'approved',
                'target_type' => 'LeaveRequest',
                'target_id' => $leave->id,
                'description' => 'Phê duyệt đơn nghỉ phép',
                'old_values' => [
                    'status' => $oldStatus,
                ],
                'new_values' => [
                    'status' => 'approved',
                ],
            ]);

        } else {
            $leave->status = $status;
            $leave->save();

            $approvalStep->status = $status;
            $approvalStep->action_at = now();
            $approvalStep->save();

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'rejected',
                'target_type' => 'LeaveRequest',
                'target_id' => $leave->id,
                'description' => 'Từ chối đơn nghỉ phép',
                'old_values' => [
                    'status' => 'processing',
                ],
                'new_values' => [
                    'status' => 'rejected',
                ],
            ]);
        }

        $userRequest = User::findOrFail($leave->user_id);
        $position = Position::query()->where('id', $userRequest->position_id)->first();
        $leaveType = LeaveType::findOrFail($leave->leave_type_id);
        $dataSend = [
            'approverName' => $userApproval->name,
            'employeeName' => $userRequest->name,
            'employeePosition' => $position->name,
            'leaveType' => $leaveType->name,
            'startDate' => sprintf('%s (%s)', $leave->start_date, $textStart),
            'endDate' => sprintf('%s (%s)', $leave->end_date, $textEnd),
            'totalDays' => $totalLeaveDays,
            'reason' => $leave->reason,
            'approveUrl' => config('app.url') . '/leave',
            'status' => $status,
        ];

        SendLeaveNotificationMail::dispatch(
            $dataSend,
            $userRequest->email
        );

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }
}
