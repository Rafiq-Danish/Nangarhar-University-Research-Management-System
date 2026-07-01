<?php

// app/Http/Controllers/InstructorController.php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Faculty;
use App\Models\PendingRegistration;
use App\Models\Qualification;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class InstructorController extends Controller
{
    // public function index(Request $request)
    // {
    //         $query = Instructor::with('department', 'designation', 'qualification');

    //         // Apply filters if search fields are provided
    //         if ($request->filled('instructor_name')) {
    //             $query->where(function ($q) use ($request) {
    //                 $q->where('first_name', 'like', '%' . $request->instructor_name . '%')
    //                 ->orWhere('last_name', 'like', '%' . $request->instructor_name . '%');
    //             });
    //         }

    //         if ($request->filled('faculty_name')) {
    //             $query->whereHas('department.faculty', function ($q) use ($request) {
    //                 $q->where('name', 'like', '%' . $request->faculty_name . '%');
    //             });
    //         }

    //         if ($request->filled('department_name')) {
    //             $query->whereHas('department', function ($q) use ($request) {
    //                 $q->where('name', 'like', '%' . $request->department_name . '%');
    //             });
    //         }

    //         // Fetch instructors and pass them to the view
    //         $instructors = $query->paginate(4);
    //         $totalInstructor = $instructors->count();
    //         $faculties = Faculty::all();

    //     $pendings = DB::table('pending_registrations')
    //             ->join('faculties', 'pending_registrations.faculty_id', '=', 'faculties.id')
    //             ->join('departments', 'pending_registrations.department_id', '=', 'departments.id')
    //             ->join('qualifications', 'pending_registrations.qualification_id', '=', 'qualifications.id')
    //             ->where('pending_registrations.role_id', 2)
    //             ->select(
    //                 'pending_registrations.*',
    //                 'faculties.name as faculty_name',
    //                 'departments.name as department_name',
    //                 'qualifications.qualification as qualification',
    //             )
    //             ->get();

    //     return view('admin.instructors.index', compact('instructors', 'pendings', 'totalInstructor', 'faculties'));
    // }

public function index(Request $request)
{
    $query = Instructor::with('department.faculty', 'designation', 'qualification');

    // Filter by instructor name (first or last)
    if ($request->filled('instructor_name')) {
        $query->where(function ($q) use ($request) {
            $q->where('first_name', 'like', '%' . $request->instructor_name . '%')
              ->orWhere('last_name', 'like', '%' . $request->instructor_name . '%');
        });
    }

    // Filter by faculty ID (via department relationship)
    if ($request->filled('faculty_id')) {
        $query->whereHas('department.faculty', function ($q) use ($request) {
            $q->where('id', $request->faculty_id);
        });
    }

    // Filter by department ID directly
    if ($request->filled('department_id')) {
        $query->where('department_id', $request->department_id);
    }

    // Get paginated instructors
    $instructors = $query->paginate(15);

    // Count total results (accurate count with pagination)
    $totalInstructor = $instructors->total();

    // Get faculties for the filter dropdown
    $faculties = Faculty::all();

    // Get pending instructors
    $pendings = DB::table('pending_registrations')
        ->join('faculties', 'pending_registrations.faculty_id', '=', 'faculties.id')
        ->join('departments', 'pending_registrations.department_id', '=', 'departments.id')
        ->join('qualifications', 'pending_registrations.qualification_id', '=', 'qualifications.id')
        ->where('pending_registrations.role_id', 2)
        ->select(
            'pending_registrations.*',
            'faculties.name as faculty_name',
            'departments.name as department_name',
            'qualifications.qualification as qualification'
        )
        ->get();

    return view('admin.instructors.index', compact('instructors', 'pendings', 'totalInstructor', 'faculties'));
}


    // public function show($id){

    //     $instructor = DB::table('instructors')
    //         ->join('faculties', 'instructors.faculty_id', '=', 'faculties.id')
    //         ->join('departments', 'instructors.department_id', '=', 'departments.id')
    //         ->join('qualifications', 'instructors.qualification_id', '=', 'qualifications.id')
    //         ->join('designations', 'instructors.designation_id', '=', 'designations.id')
    //         ->join('users', 'instructors.user_id', '=', 'users.id')
    //         ->where('instructors.id', $id)
    //         ->select(
    //             'instructors.*',
    //             'faculties.name as faculty_name',
    //             'departments.name as department_name',
    //             'qualifications.qualification as qualification',
    //             'designations.designation as designation',
    //             'users.email as email',
    //         )
    //         ->first();
    //     return view('admin.instructors.show', compact('instructor'));
    // }

    public function show($id)
    {
        $instructor = Instructor::with([
            'faculty',
            'department',
            'designation',
            'qualification',
            'user',
            'authoredResearches.type',
            'authoredResearches.scope'
        ])->findOrFail($id);

        return view('admin.instructors.show', compact('instructor'));
    }

    public function create()
    {
        $departments = Department::all();
        $faculties = Faculty::all();
        $qualifications = Qualification::all();
        $designations = Designation::all();
        return view('admin.instructors.create', compact('departments', 'faculties', 'qualifications', 'designations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'father_name' => 'required',
            'date_of_birth' => 'required',
            'faculty_id' => 'required|exists:faculties,id',
            'department_id' => 'required|exists:departments,id',
            'qualification_id' => 'required|exists:qualifications,id',
            'designation_id' => 'required|exists:designations,id',
            'contact' => 'required',
            'orcid' => 'nullable|string',
            'google_scholar' => 'nullable|string',
            'researchgate' => 'nullable|string',
            'biography' => 'nullable|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        // Picture Upload
        $picturePath = null;
        if($request->hasFile('picture')){
            $picturePath = $request->file('picture')->store('instructors', 'public');
        }

        // Step 1: Create User
        $user = User::create([
            'role_id' => 2, // Assuming 2 = Instructor. Change if needed.
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Step 2: Create Instructor
        Instructor::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'father_name' => $request->father_name,
            'date_of_birth' => $request->date_of_birth,
            'faculty_id' => $request->faculty_id,
            'department_id' => $request->department_id,
            'qualification_id' => $request->qualification_id,
            'designation_id' => $request->designation_id,
            'contact' => $request->contact,
            'picture' => $picturePath,
            'orcid' => $request->orcid,
            'google_scholar' => $request->google_scholar,
            'researchgate' => $request->researchgate,
            'biography' => $request->biography,
        ]);

        return redirect()->route('instructors.index')->with('success', 'Instructor created successfully.');
    }

    public function edit(Instructor $instructor)
    {
        $departments = Department::all();
        $faculties = Faculty::all();
        $qualifications = Qualification::all();
        $designations = Designation::all();
        return view('admin.instructors.edit', compact('instructor','departments', 'faculties', 'qualifications', 'designations'));
    }

    public function update(Request $request, Instructor $instructor)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'faculty_id' => 'required|exists:faculties,id',
            'department_id' => 'required|exists:departments,id',
            'qualification_id' => 'required|exists:qualifications,id',
            'designation_id' => 'required|exists:designations,id',
            'contact' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
            'orcid' => 'nullable|string',
            'google_scholar' => 'nullable|string',
            'researchgate' => 'nullable|string',
            'password' => 'nullable|confirmed|min:6',
            'picture' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'biography' => 'nullable|string',
        ]);

        // Update Instructor fields
        $instructor->update([
            'orcid' => $request->orcid,
            'google_scholar' => $request->google_scholar,
            'researchgate' => $request->researchgate,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'father_name' => $request->father_name,
            'date_of_birth' => $request->date_of_birth,
            'faculty_id' => $request->faculty_id,
            'department_id' => $request->department_id,
            'qualification_id' => $request->qualification_id,
            'designation_id' => $request->designation_id,
            'contact' => $request->contact,
            'biography' => $request->biography,
        ]);

        // Update Instructor Picture if uploaded
        if($request->hasFile('picture')){
            if($instructor->picture && Storage::disk('public')->exists($instructor->picture)){
                Storage::disk('public')->delete($instructor->picture);
            }

            $picturePath = $request->file('picture')->store('instructors', 'public');
            $instructor->update(['picture' => $picturePath]);
        }


        // Update associated User email and password if exists
        if ($instructor->user) {
            $instructor->user->email = $request->email;

            if ($request->filled('password')) {
                $instructor->user->password = bcrypt($request->password);
            }

            $instructor->user->save();
        }

        return redirect()->route('instructors.index')->with('success', 'Instructor updated successfully.');
    }


    public function destroy(Instructor $instructor)
    {
        if($instructor->picture && Storage::disk('public')->exists($instructor->picture)){
            Storage::disk('public')->delete($instructor->picture);
        }
        $instructor->delete();
        return redirect()->route('instructors.index')->with('success', 'Instructor deleted successfully');
    }
}
