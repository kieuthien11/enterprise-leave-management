<?php

namespace App\Http\Controllers;

use App\Models\Position;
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

        Position::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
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
        $position->name = $request->name;
        $position->description = $request->description;

        $position->save();

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }


    public function destroy($id)
    {
        $position = Position::findOrFail($id);

        $position->delete();

        return response()->json([], 204);
    }
}
