<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->with('department', 'position');

        // ✅ Lấy user từ JWT
        $user = auth()->user();

        // ✅ keyword search
        if ($request->keyword) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->keyword . '%')
                ->orWhere('email', 'like', '%' . $request->keyword . '%');
            });
        }

        // ✅ đúng biến
        $isManager = $request->is_manager;

        if ($isManager === 'true') {
            $users = $query
                ->where('role', 'manager')
                ->where('department_id', $user->department_id) // 🔥 lấy từ JWT
                ->get();
            return response()->json([
                'data' => $users
            ]);
            
        } else {
            $users = $query->paginate(10);
            return response()->json($users);
        }

    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string',
            'role' => 'required|in:admin,manager,staff',
            'phone' => 'nullable|string',
            'department_id' => 'nullable|string',
            'position_id' => 'nullable|string',
            'hire_date' => 'nullable|date',
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        if (in_array($data['role'], ['staff', 'manager'])) {
            LeaveBalance::create([
                'user_id' => $user->id,
                'year' => now()->year,
                'remaining_days' => 2,
            ]);
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'target_type' => 'User',
            'target_id' => $user->id,
            'description' => 'Tạo người dùng: ' . $user->name,
            'old_values' => null,
            'new_values' => [
                'name' => $user->name,
                'email' => $user->name,
                'password' => '**************',
                'role' => $user->role,
                'phone' => $user->phone,
                'department_id' => $user->department_id,
                'position_id' => $user->position_id,
                'hire_date' => $user->hire_date,
            ],
        ]);

        return response()->json([], 201);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $oldValues = [
            'name' => $user->name,
            'email' => $user->name,
            'password' => '**************',
            'role' => $user->role,
            'phone' => $user->phone,
            'department_id' => $user->department_id,
            'position_id' => $user->position_id,
            'hire_date' => $user->hire_date,
        ];

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|string',
            'role' => 'required|in:admin,manager,staff',
            'phone' => 'nullable|string',
            'department_id' => 'nullable|string',
            'position_id' => 'nullable|string',
            'hire_date' => 'nullable|date',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'target_type' => 'User',
            'target_id' => $user->id,
            'description' => 'Cập nhật người dùng: ' . $user->name,
            'old_values' => $oldValues,
            'new_values' => [
                'name' => $user->name,
                'password' => '**************',
                'role' => $user->role,
                'phone' => $user->phone,
                'department_id' => $user->department_id,
                'position_id' => $user->position_id,
                'hire_date' => $user->hire_date,
            ],
        ]);
        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $oldValues = [
            'name' => $user->name,
            'email' => $user->name,
            'password' => '**************',
            'role' => $user->role,
            'phone' => $user->phone,
            'department_id' => $user->department_id,
            'position_id' => $user->position_id,
            'hire_date' => $user->hire_date,
        ];
        $user->delete();
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'target_type' => 'User',
            'target_id' => $user->id,
            'description' => 'Xóa người dùng: ' . $user->name,
            'old_values' => $oldValues,
            'new_values' => null,
        ]);
        return response()->json([], 204);
    }

    public function getFollowUsers(Request $request)
    {
        $currentUser = auth()->user();
        $currentYear = Carbon::now()->year;

        $query = User::query()
            ->with('position')
            ->where('department_id', $currentUser->department_id)

            // Remaining leave
            ->addSelect([
                'remaining_leave' => LeaveBalance::select('remaining_days')
                    ->whereColumn('leave_balances.user_id', 'users.id')
                    ->limit(1)
            ])

            // Used leave
            ->addSelect([
                'used_leave' => LeaveRequest::selectRaw(
                    'COALESCE(SUM(total_days), 0)'
                )
                    ->whereColumn('leave_requests.user_id', 'users.id')
                    ->where('status', 'approved')
                    ->whereYear('start_date', $currentYear)
            ])

            // Pending + Processing
            ->addSelect([
                'pending_requests' => LeaveRequest::selectRaw('COUNT(*)')
                    ->whereColumn('leave_requests.user_id', 'users.id')
                    ->whereIn('status', ['pending', 'processing'])
            ])

            // Rejected
            ->addSelect([
                'rejected_requests' => LeaveRequest::selectRaw('COUNT(*)')
                    ->whereColumn('leave_requests.user_id', 'users.id')
                    ->where('status', 'rejected')
            ]);

        // Keyword search
        $query->when($request->filled('keyword'), function ($query) use ($request) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                ->orWhere('email', 'like', "%{$keyword}%");
            });
        });

        $users = $query->paginate(10);

        return response()->json($users);
    }
}