<?php

namespace App\Http\Controllers;

use App\Mail\NotifyUserMail;
use App\Models\Department;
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
        ]);

        Department::create([
            'name' => $data['name'],
        ]);

        return response()->json([], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $department = Department::findOrFail($id);
        $department->name = $request->name;

        $department->save();

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }


    public function destroy($id)
    {
        $department = Department::findOrFail($id);

        $department->delete();

        return response()->json([], 204);
    }
}
