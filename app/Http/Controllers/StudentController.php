<?php

// app/Http/Controllers/StudentController.php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\PendingRegistration;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{

    public function index(Request $request)
    {
        // Build the base query with joins
        $query = DB::table('students')
            ->join('faculties', 'students.faculty_id', '=', 'faculties.id')
            ->join('departments', 'students.department_id', '=', 'departments.id')
            ->select(
                'students.*',
                'faculties.name as faculty_name',
                'departments.name as department_name'
            );

        // Apply search filters
        if ($request->filled('student_name')) {
            $query->where('students.name', 'like', '%' . $request->student_name . '%');
        }

        if ($request->filled('faculty_id')) {
            $query->where('students.faculty_id', $request->faculty_id);
        }

        if ($request->filled('department_id')) {
            $query->where('students.department_id', $request->department_id);
        }

        // Paginate the filtered results
        $students = $query->paginate(15);

        // Get total count of currently listed students
        $totalStudent = $students->total(); // .total() for accurate count with pagination

        // Load faculties for search form
        $faculties = Faculty::all();

        // Load pending registrations
        $pendings = DB::table('pending_registrations')
            ->join('faculties', 'pending_registrations.faculty_id', '=', 'faculties.id')
            ->join('departments', 'pending_registrations.department_id', '=', 'departments.id')
            ->where('pending_registrations.role_id', 3)
            ->select(
                'pending_registrations.*',
                'faculties.name as faculty_name',
                'departments.name as department_name'
            )
            ->get();

        return view('admin.students.index', compact('students', 'pendings', 'totalStudent', 'faculties'));
    }

    public function create()
    {
        $departments = Department::all();
        $faculties = Faculty::all();
        return view('admin.students.create', compact('faculties', 'departments'));
    }

    public function store(Request $request)
    {
        // Validation rules
        $request->validate([
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'faculty_id' => 'required|exists:faculties,id',
            'department_id' => 'required|exists:departments,id',
            'is_graduated' => 'required|in:0,1',
            'graduation_year' => 'nullable|date|before_or_equal:today', // Graduation
            'current_semester' => 'nullable|in:1,2,3,4,5,6,7,8',
            'current_date' => 'nullable|date',
            'contact' => 'nullable|string|max:15',
            'email' => 'required|email|unique:users,email', // Change to users table validation
            'password' => 'required|string|min:6|confirmed', // 'confirmed' checks for password_confirmation
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Optional image file with size limit
        ]);


        $role = Role::where('id', 3)->firstOrfail();
        if(empty($role)){
            return redirect()->back()->with('warning', 'The role is invalide!');
        }
        // Handle picture upload if present
        $picturePath = null;
        if ($request->hasFile('picture')) {
            $picturePath = $request->file('picture')->store('students', 'public');
        }

        // Create the user (insert into users table)
        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash the password
            'role_id' => $role->id, // Set role_id
        ]);

        // Create the student record (insert into students table)
        Student::create([
            'user_id' => $user->id, // Associate user with student
            'name' => $request->name,
            'father_name' => $request->father_name,
            'faculty_id' => $request->faculty_id,
            'department_id' => $request->department_id,
            'is_graduated' => $request->is_graduated,
            'graduation_year' => $request->graduation_year, // Default to null if not set
            'current_semester' => $request->current_semester, // Default to null if not set
            'current_date' => $request->current_date, // Default to null if not set
            'contact' => $request->contact,
            'picture' => $picturePath, // Store picture path
        ]);

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }


    // show student
    public function show($id){
        $student = DB::table('students')
            ->join('faculties', 'students.faculty_id', '=', 'faculties.id')
            ->join('departments', 'students.department_id', '=', 'departments.id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->where('students.id', $id)
            ->select(
                'students.*',
                'faculties.name as faculty_name',
                'departments.name as department_name',
                'users.email as email',
            )
            ->first();
        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $departments = Department::all();
        $faculties = Faculty::all();
        return view('admin.students.edit', compact('student', 'departments', 'faculties'));
    }

    public function update(Request $request, Student $student)
    {
        // Validate incoming data
        $request->validate([
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'faculty_id' => 'required|exists:faculties,id',  // Ensure faculty_id is valid
            'is_graduated' => 'required|boolean',  // Graduated status should be a boolean (0 or 1)
            'graduation_year' => 'nullable|date',  // Graduation year should be a date, nullable
            'current_semester' => 'nullable|in:1,2,3,4,5,6,7,8',  // Valid semester number
            'current_date' => 'nullable|date',  // Current date should be a valid date
            'contact' => 'nullable|string|max:255',  // Validate contact (optional)
            'email' => 'required|email|unique:users,email,' . $student->user->id,  // Ensure email is unique except for the current user
            'password' => 'nullable|string|min:6|confirmed',  // Password validation (nullable)
        ]);

        // Update student data
        $student->update([
            'name' => $request->name,
            'father_name' => $request->father_name,
            'department_id' => $request->department_id,
            'faculty_id' => $request->faculty_id,
            'is_graduated' => $request->is_graduated,
            'graduation_year' => $request->is_graduated ? $request->graduation_year : null,
            'current_semester' => !$request->is_graduated ? $request->current_semester : null,
            'current_date' => !$request->is_graduated ? $request->current_date : null,
            'contact' => $request->contact,
        ]);

        // Update user details (email, password)
        if ($student->user) {
            $student->user->update([
                'email' => $request->email,
                'password' => $request->password ? bcrypt($request->password) : $student->user->password,  // Only update password if provided
            ]);
        }

        // Update Instructor Picture if uploaded
        if($request->hasFile('picture')){
            if($student->picture && Storage::disk('public')->exists($student->picture)){
                Storage::disk('public')->delete($student->picture);
            }

            $picturePath = $request->file('picture')->store('students', 'public');
            $student->update(['picture' => $picturePath]);
        }

        // Redirect to students list with success message
        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }


    public function destroy(Student $student)
    {
        if($student->picture && Storage::disk('public')->exists($student->picture)){
            Storage::disk('public')->delete($student->picture);
        }
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
