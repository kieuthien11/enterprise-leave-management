<?php

namespace App\Http\Controllers;

use App\Models\Workflow;
use App\Models\WorkflowDetail;
use App\Models\Position;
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
        $workflowDetail->position_id = $request->position_id;
        $workflowDetail->order_by = $request->order_by;

        $workflowDetail->save();

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }


    public function destroy(int $workflowId, int $id)
    {
        $workflow = Workflow::findOrFail($workflowId);

        $workflowDetail = WorkflowDetail::findOrFail($id);

        $workflowDetail->delete();

        return response()->json([], 204);
    }
}
