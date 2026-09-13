<?php

namespace App\Http\Controllers;

use App\Models\Workflow;
use App\Models\WorkflowDetail;
use App\Models\Position;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class WorkflowDetailController extends Controller
{
    // Constructor để đảm bảo chỉ người dùng có quyền mới truy cập
    public function __construct()
    {}

    public function index(int $workflowId, Request $request)
    {
        $workflow = Workflow::findOrFail($workflowId);
        
        $query = WorkflowDetail::query()->with('position')
                ->where('workflow_id',  $workflowId);

        $details = $query->orderBy('order_by')->paginate(100);

        return response()->json($details);
    }

    public function store(int $workflowId, Request $request)
    {
        $data = $request->validate([
            'position_id' => ['required', 'integer'],
            'order_by' => ['required', 'integer'],
        ]);

        $workflow = Workflow::findOrFail($workflowId);

        $position = Position::findOrFail($request->position_id);

        WorkflowDetail::create([
            'workflow_id' => $workflow->id,
            'position_id' => $position->id,
            'order_by' => $request->order_by,
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'target_type' => 'WorkflowDetail',
            'target_id' => $workflow->id,
            'description' => 'Tạo chi tiết quy trình với chức vụ: ' . $position->name,
            'old_values' => null,
            'new_values' => [
                'workflow_id' => $workflow->id,
                'position_id' => $position->id,
                'order_by' => $request->order_by,
            ],
        ]);

        return response()->json([], 201);
    }

    public function update(Request $request, int $workflowId, int $id)
    {
        $workflow = Workflow::findOrFail($workflowId);
        $request->validate([
            'position_id' => ['required', 'integer'],
            'order_by' => ['required', 'integer'],
        ]);

        $position = Position::findOrFail($request->position_id);

        $workflowDetail = WorkflowDetail::findOrFail($id);

        $oldValues = [
            'position_id' => $workflowDetail->position_id,
            'order_by' => $workflowDetail->order_by,
        ];

        $workflowDetail->position_id = $request->position_id;
        $workflowDetail->order_by = $request->order_by;

        $workflowDetail->save();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'target_type' => 'WorkflowDetail',
            'target_id' => $workflow->id,
            'description' => 'Cập nhật chi tiết quy trình với chức vụ: ' . $position->name,
            'old_values' => $oldValues,
            'new_values' => [
                'workflow_id' => $workflow->id,
                'position_id' => $position->id,
                'order_by' => $request->order_by,
            ],
        ]);
        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }


    public function destroy(int $workflowId, int $id)
    {
        $workflow = Workflow::findOrFail($workflowId);

        $workflowDetail = WorkflowDetail::findOrFail($id);
        $position = Position::findOrFail($workflowDetail->position_id);
        $oldValues = [
            'position_id' => $workflowDetail->position_id,
            'order_by' => $workflowDetail->order_by,
        ];

        $workflowDetail->delete();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'target_type' => 'WorkflowDetail',
            'target_id' => $id,
            'description' => 'Xóa chi tiết quy trình với chức vụ: ' . $position->name,
            'old_values' => $oldValues,
            'new_values' => null,
        ]);
        return response()->json([], 204);
    }
}
