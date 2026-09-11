<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use Illuminate\Http\Request;

class LeaveTypeController extends Controller
{
    // Constructor để đảm bảo chỉ người dùng có quyền mới truy cập
    public function __construct()
    {}

    public function index(Request $request)
    {
        $query = LeaveType::query();
        if ($request->keyword) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        $isActive = $request->is_active;

        if ($isActive === 'true') {
            $leaveTypes = $query
                ->where('is_active', true)
                ->get();
            return response()->json([
                'data' => $leaveTypes
            ]);
            
        } else {
            $leaveTypes = $query->paginate(10);
            return response()->json($leaveTypes);
        }

    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_paid' => ['required', 'boolean'],
            'max_days' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        LeaveType::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_paid' => $data['is_paid'],
            'max_days' => $data['max_days'] ?? null,
            'is_active' => $data['is_active'],
        ]);

        return response()->json([], 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_paid' => ['required', 'boolean'],
            'max_days' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        $leaveType = LeaveType::findOrFail($id);
        $leaveType->name = $request->name;
        $leaveType->description = $request->description;
        $leaveType->is_paid = $request->is_paid;
        $leaveType->max_days = $request->max_days;
        $leaveType->is_active = $request->is_active;

        $leaveType->save();

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }


    public function destroy($id)
    {
        $leaveType = LeaveType::findOrFail($id);

        $leaveType->delete();

        return response()->json([], 204);
    }
}
