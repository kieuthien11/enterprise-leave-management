<?php

namespace App\Http\Controllers;

use App\Enums\LeaveType;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User;
use App\Models\LeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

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
            'position' => 'nullable|string',
            'hire_date' => 'nullable|date',
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        if (in_array($data['role'], ['staff', 'manager'])) {
            LeaveBalance::create([
                'user_id' => $user->id,
                'type' => LeaveType::ANNUAL,
                'year' => now()->year,
                'remaining_days' => 2,
            ]);
        }

        return response()->json([], 201);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|string',
            'role' => 'required|in:admin,manager,staff',
            'phone' => 'nullable|string',
            'department_id' => 'nullable|string',
            'position' => 'nullable|string',
            'hire_date' => 'nullable|date',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([], 204);
    }
}