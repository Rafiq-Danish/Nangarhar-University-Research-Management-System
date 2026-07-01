<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{

    // public function index(Request $request)
    // {
    //     $query = Department::with('faculty');

    //     // Apply filters if present
    //     if ($request->filled('faculty_name')) {
    //         $query->whereHas('faculty', function ($q) use ($request) {
    //             $q->where('name', 'like', '%' . $request->faculty_name . '%');
    //         });
    //     }

    //     if ($request->filled('department_name')) {
    //         $query->where('name', 'like', '%' . $request->department_name . '%');
    //     }

    //     // Fetch the filtered or all departments
    //     $departments = $query->paginate(4);
    //     $totalDepartments = $departments->count();
    //     $faculties = Faculty::all();

    //     return view('departments.index', compact('departments', 'totalDepartments', 'faculties'));
    // }

public function index(Request $request)
{
    $query = Department::with('faculty');

    // Filter by faculty_id (exact match)
    if ($request->filled('faculty_id')) {
        $query->where('faculty_id', $request->faculty_id);
    }

    // Filter by department_id (exact match)
    if ($request->filled('department_id')) {
        $query->where('id', $request->department_id);
    }

    $departments = $query->paginate(15);
    $totalDepartments = $departments->total(); // Use total() for paginated results
    $faculties = Faculty::all();

    return view('departments.index', compact('departments', 'totalDepartments', 'faculties'));
}



    public function create()
    {
        $faculties = Faculty::all();
        return view('departments.create', compact('faculties'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'faculty_id' => 'required|exists:faculties,id',
        ]);

        Department::create($request->all());

        return redirect()->route('departments.index')->with('success', 'Department created successfully');
    }


    public function getDepartments($faculty)
    {
        $departments = Department::where('faculty_id', $faculty)->get(); // یا د فاکولتي آی‌ډی استعمال که
        return response()->json($departments);
    }


    public function edit(Department $department)
    {
        $faculties = Faculty::all();
        return view('departments.edit', compact('department', 'faculties'));
    }

    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'faculty_id' => 'required|exists:faculties,id',
        ]);

        $department->update($request->all());

        return redirect()->route('departments.index')->with('success', 'Department updated successfully');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Department deleted successfully');
    }
}
