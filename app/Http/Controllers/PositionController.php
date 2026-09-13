<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PositionController extends Controller
{
    // Constructor để đảm bảo chỉ người dùng có quyền mới truy cập
    public function __construct()
    {}

    public function index(Request $request)
    {
        $query = Position::query();

        if ($request->keyword) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        $positions = $query->paginate(10);

        return response()->json($positions);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => ['nullable', 'string'],
        ]);

        $position = Position::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'target_type' => 'Position',
            'target_id' => $position->id,
            'description' => 'Tạo chức vụ: ' . $position->name,
            'old_values' => null,
            'new_values' => [
                'name' => $position->name,
                'description' => $position->description,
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

        $position = Position::findOrFail($id);

        $oldValues = [
            'name' => $position->name,
            'description' => $position->description,
        ];

        $position->name = $request->name;
        $position->description = $request->description;

        $position->save();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'target_type' => 'Position',
            'target_id' => $position->id,
            'description' => 'Cập nhật chức vụ: ' . $position->name,
            'old_values' => $oldValues,
            'new_values' => [
                'name' => $position->name,
                'description' => $position->description,
            ],
        ]);
        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }


    public function destroy($id)
    {
        $position = Position::findOrFail($id);
        $oldValues = [
            'name' => $position->name,
            'description' => $position->description,
        ];
        $position->delete();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'target_type' => 'Position',
            'target_id' => $id,
            'description' => 'Xóa chức vụ: ' . $position->name,
            'old_values' => $oldValues,
            'new_values' => null,
        ]);

        return response()->json([], 204);
    }
}
