<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class DepartmentController extends Controller
{
    // Constructor để đảm bảo chỉ người dùng có quyền mới truy cập
    public function __construct()
    {}

    public function index(Request $request)
    {
        $query = Department::query();

        if ($request->keyword) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        $departments = $query->paginate(10);

        return response()->json($departments);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => ['nullable', 'string'],
        ]);

        $department = Department::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        // Audit log
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'target_type' => 'Department',
            'target_id' => $department->id,
            'description' => 'Tạo phòng ban: ' . $department->name,
            'old_values' => null,
            'new_values' => [
                'name' => $department->name,
                'description' => $department->description,
            ],
        ]);

        return response()->json([], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => ['nullable', 'string'],
        ]);

        $department = Department::findOrFail($id);

        $oldValues = [
            'name' => $department->name,
            'description' => $department->description,
        ];

        $department->name = $request->name;
        $department->description = $request->description;

        $department->save();

        // Audit log
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'target_type' => 'Department',
            'target_id' => $department->id,
            'description' => 'Cập nhật phòng ban: ' . $department->name,
            'old_values' => $oldValues,
            'new_values' => [
                'name' => $department->name,
                'description' => $department->description,
            ],
        ]);

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }


    public function destroy($id)
    {
        $department = Department::findOrFail($id);

        $oldValues = [
            'name' => $department->name,
            'description' => $department->description,
        ];
        
        $department->delete();

        // Audit log
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'target_type' => 'Department',
            'target_id' => $id,
            'description' => 'Xóa phòng ban: ' . $department->name,
            'old_values' => $oldValues,
            'new_values' => null,
        ]);

        return response()->json([], 204);
    }
}
