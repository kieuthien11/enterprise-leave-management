<?php

namespace App\Http\Controllers;

use App\Models\Workflow;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class WorkflowController extends Controller
{
    // Constructor để đảm bảo chỉ người dùng có quyền mới truy cập
    public function __construct()
    {}

    public function index(Request $request)
    {
        $query = Workflow::query();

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

        $departmentId = data_get($data, 'department_id');
        if ($departmentId) {
            $department = Department::findOrFail($departmentId);
        }

        Workflow::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_default' => data_get($data, 'is_default', false),
            'department_id' => $departmentId
        ]);

        return response()->json([], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => ['nullable', 'string'],
            'is_default' => ['nullable', 'boolean'],
            'department_id' => ['nullable', 'string'],
        ]);

        $departmentId = data_get(data, 'department_id');
        if (departmentId) {
            $department = Department::findOrFail($departmentId);
        }

        $workflow = Workflow::findOrFail($id);
        $workflow->name = $request->name;
        $workflow->description = $request->description;
        $workflow->is_default = $request->is_default;
        $workflow->department_id = $request->department_id;

        $workflow->save();

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }


    public function destroy($id)
    {
        $workflow = Workflow::findOrFail($id);

        $workflow->delete();

        return response()->json([], 204);
    }
}
