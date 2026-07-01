<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Instructor;
use App\Models\PendingRegistration;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Pending Instructors show
    public function showPendingInstructors()
    {

        $pendings = DB::table('pending_registrations')
                ->join('faculties', 'pending_registrations.faculty_id', '=', 'faculties.id')
                ->join('departments', 'pending_registrations.department_id', '=', 'departments.id')
                ->join('qualifications', 'pending_registrations.qualification_id', '=', 'qualifications.id')
                ->where('pending_registrations.role_id', 2)
                ->select(
                    'pending_registrations.*',
                    'faculties.name as faculty_name',
                    'departments.name as department_name',
                    'qualifications.qualification as qualification',
                )
                ->get();

        return view('admin.instructors.pendingInstructors', compact('pendings'));

    }
    // Single peding instructor
    public function instructorShow($id){
        $instructor = DB::table('pending_registrations')
                ->join('faculties', 'pending_registrations.faculty_id', '=', 'faculties.id')
                ->join('departments', 'pending_registrations.department_id', '=', 'departments.id')
                ->join('qualifications', 'pending_registrations.qualification_id', '=', 'qualifications.id')
                ->join('designations', 'pending_registrations.designation_id', '=', 'designations.id')
                ->where('pending_registrations.role_id', 2)
                ->where('pending_registrations.id', $id)
                ->select(
                    'pending_registrations.*',
                    'faculties.name as faculty_name',
                    'departments.name as department_name',
                    'qualifications.qualification as qualification',
                    'designations.designation as designation',
                )
                ->first();

        return view('admin.instructors.pendingShow', compact('instructor'));
    }

    // Pending Students show
    public function showPendingStudents(){
        $pendings = DB::table('pending_registrations')
                ->join('faculties', 'pending_registrations.faculty_id', '=', 'faculties.id')
                ->join('departments', 'pending_registrations.department_id', '=', 'departments.id')
                ->where('pending_registrations.role_id', 3)
                ->select(
                    'pending_registrations.*',
                    'faculties.name as faculty_name',
                    'departments.name as department_name',
                )
                ->get();

        return view('admin.students.pendingStudents', compact('pendings'));
    }
    // Single pending student show
    public function studentShow($id){
        $student = DB::table('pending_registrations')
                ->join('faculties', 'pending_registrations.faculty_id', '=', 'faculties.id')
                ->join('departments', 'pending_registrations.department_id', '=', 'departments.id')
                ->where('pending_registrations.role_id', 3)
                ->where('pending_registrations.id', $id)
                ->select(
                    'pending_registrations.*',
                    'faculties.name as faculty_name',
                    'departments.name as department_name',
                )
                ->first();

        return view('admin.students.pendingStudentShow', compact('student'));
    }

    // Approve both
    public function approve($id)
    {
        $pending = PendingRegistration::findOrFail($id);

        if ($pending->role_id == 3) {

            $user = User::create([
                'role_id' => $pending->role_id,
                'email' => $pending->email,
                'password' => $pending->password, // already hashed
            ]);

            Student::create([
                'name' => $pending->full_name,
                'father_name' => $pending->fname,
                'contact' => $pending->contact,
                'picture' => $pending->picture,
                'user_id' => $user->id,
                'faculty_id' => $pending->faculty_id,
                'department_id' => $pending->department_id,
                'is_graduated' => $pending->is_graduated,
                'graduation_year' => $pending->graduation_year,
                'current_semester' => $pending->current_semester,
                'current_date' => $pending->current_date,
            ]);
        } elseif ($pending->role_id == 2) {

            $user = User::create([
                'role_id' => $pending->role_id,
                'email' => $pending->email,
                'password' => $pending->password, // already hashed
            ]);

            Instructor::create([
                'user_id' => $user->id,
                'orcid' => $pending->orcid,
                'google_scholar' => $pending->google_scholar,
                'researchgate' => $pending->researchgate,
                'first_name' => $pending->first_name,
                'last_name' => $pending->last_name,
                'father_name' => $pending->fname,
                'date_of_birth' => $pending->date_of_birth,
                'faculty_id' => $pending->faculty_id,
                'department_id' => $pending->department_id,
                'qualification_id' => $pending->qualification_id,
                'designation_id' => $pending->designation_id,
                'contact' => $pending->contact,
                'picture' => $pending->picture,
                'biography' => $pending->biography,

            ]);
        }else{
            return redirect()->back()->with('error', 'Role is invailid and can not add to system.');
        }

        $pending->delete();

        return redirect()->route('instructors.index')->with('success', 'User approved successfully and added to system.');
    }

    public function reject($id)
    {
        $pending = PendingRegistration::findOrFail($id);
        if($pending->picture && Storage::disk('public')->exists($pending->picture)){
            Storage::disk('public')->delete($pending->picture);
        }
        $pending->delete();
        return redirect()->back()->with('error', 'User rejected successfully!');
        // return redirect()->back()->with('success', 'Request rejected and deleted successfully.');
    }

    // ===========================Contact function================================

    public function messages(){
        Contact::where('is_new', true)->update(['is_new' => false]);
        $messages = Contact::latest()->paginate(10); // pagination
        return view('emails.messages', compact('messages'));
    }

    public function read($id){
        Contact::where('is_read', false)->update(['is_read' => true]);
        $message = Contact::findOrFail($id);
        return view('emails.read', compact('message'));
    }

    public function delete($id){
        $message = Contact::findOrFail($id);
        $message->delete();

        return redirect()->route('admin.contact.messages')->with('success', 'Message deleted successfully.');
    }

}
