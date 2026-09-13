<?php

namespace App\Http\Controllers;

use App\Models\Workflow;
use App\Models\Department;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class WorkflowController extends Controller
{
    // Constructor để đảm bảo chỉ người dùng có quyền mới truy cập
    public function __construct()
    {}

    public function index(Request $request)
    {
        $query = Workflow::query()->with('department');

        if ($request->keyword) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        $workflows = $query->paginate(10);

        return response()->json($workflows);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => ['nullable', 'string'],
            'is_default' => ['nullable', 'boolean'],
            'department_id' => ['nullable', 'string'],
        ]);

        $departmentId = data_get($request, 'department_id');
        if ($departmentId) {
            $department = Department::findOrFail($departmentId);
        }

        $isDefault = data_get($data, 'is_default', false);
        if ($isDefault == true) {
            if ($departmentId) {
                Workflow::query()
                    ->where('department_id', $departmentId)
                    ->update([
                        'is_default' => false
                    ]);
            } else {
                Workflow::query()
                    ->whereNull('department_id')
                    ->update([
                        'is_default' => false
                    ]);
            }
        }

        $workflow = Workflow::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_default' => $isDefault,
            'department_id' => $departmentId
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'target_type' => 'Workflow',
            'target_id' => $workflow->id,
            'description' => 'Tạo quy trình: ' . $workflow->name,
            'old_values' => null,
            'new_values' => [
                'name' => $workflow->name,
                'description' => $workflow->description,
                'is_default' => $workflow->is_default,
                'department_id' => $workflow->department_id
            ],
        ]);

        return response()->json([], 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => ['nullable', 'string'],
            'is_default' => ['nullable', 'boolean'],
            'department_id' => ['nullable', 'string'],
        ]);

        $departmentId = data_get($request, 'department_id');
        if ($departmentId) {
            $department = Department::findOrFail($departmentId);
        }

        $isDefault = data_get($data, 'is_default', false);
        if ($isDefault == true) {
            if ($departmentId) {
                Workflow::query()
                    ->where('department_id', $departmentId)
                    ->update([
                        'is_default' => false
                    ]);
            } else {
                Workflow::query()
                    ->whereNull('department_id')
                    ->update([
                        'is_default' => false
                    ]);
            }
        }

        $workflow = Workflow::findOrFail($id);
        $oldValues = [
            'name' => $workflow->name,
            'description' => $workflow->description,
            'is_default' => $workflow->is_default,
            'department_id' => $workflow->department_id
        ];
        $workflow->name = $request->name;
        $workflow->description = $request->description;
        $workflow->is_default = $isDefault;
        $workflow->department_id = $request->department_id;

        $workflow->save();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'target_type' => 'Workflow',
            'target_id' => $workflow->id,
            'description' => 'Cập nhật quy trình: ' . $workflow->name,
            'old_values' => $oldValues,
            'new_values' => [
                'name' => $workflow->name,
                'description' => $workflow->description,
                'is_default' => $workflow->is_default,
                'department_id' => $workflow->department_id
            ],
        ]);

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }

    public function detail($id)
    {
        $workflow = Workflow::findOrFail($id);
        
        return response()->json($workflow->toArray());
    }

    public function destroy($id)
    {
        $workflow = Workflow::findOrFail($id);
        $oldValues = [
            'name' => $workflow->name,
                'description' => $workflow->description,
                'is_default' => $workflow->is_default,
                'department_id' => $workflow->department_id
        ];
        $workflow->delete();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'target_type' => 'Workflow',
            'target_id' => $id,
            'description' => 'Xóa quy trình: ' . $workflow->name,
            'old_values' => $oldValues,
            'new_values' => null,
        ]);
        return response()->json([], 204);
    }
}
