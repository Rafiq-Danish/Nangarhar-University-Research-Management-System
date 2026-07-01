<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Faculty;
use App\Models\Hmis;
use App\Models\PendingRegistration;
use App\Models\Qualification;
use App\Models\Role;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;


class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
    */
    public function create(): View
    {
        $faculties = Faculty::get();
        $departments = Department::all();
        $designations = Designation::all();
        $qualifications = Qualification::get();
        $roles = Role::where('type', 'instructor')->Orwhere('type', 'student')->get();
        return view('auth.register', compact('faculties', 'departments', 'roles', 'designations', 'qualifications'));
    }



    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */

     public function store(Request $request)
    {

        $request->validate([
            'role' => 'required',
            'fname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|unique:pending_registrations,email',
            'password' => 'required|confirmed|min:6',
            'faculty_id' => 'required',
            'department_id' => 'required|exists:departments,id',
            'contact' => 'required',
        ]);


        //Get the Role ID
        $role = Role::where('type', $request->role)->firstOrfail();

        if ($request->role === 'instructor') {

            $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'qualification_id' => 'required|exists:qualifications,id',
                'designation_id' => 'required|exists:designations,id',
                'biography' => 'nullable|string',
                'orcid' => 'nullable|string',
                'google_scholar' => 'nullable|string',
                'researchgate' => 'nullable|string',
            ]);

            // $hmis = Hmis::where('hmis', $request->hmis)->first();

            // if(empty($hmis)){
            //     return redirect()->back()->with('error', 'You are not teacher in Nangrahar University!');
            // }

            //Upload picture if available
            $picturePath = null;
            if($request->hasFile('picture')){
                $picturePath = $request->file('picture')->store('instructors', 'public');
            }
                // role first_name last_name fname age faculty_id department_id qualification_id designation_id email password
            PendingRegistration::create([
                'role_id' => $role->id,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'fname' => $request->fname,
                'date_of_birth' => $request->date_of_birth,
                'faculty_id' => $request->faculty_id,
                'department_id' => $request->department_id,
                'qualification_id' => $request->qualification_id,
                'designation_id' => $request->designation_id,
                'contact' => $request->contact,
                'picture' => $picturePath,
                'biography' => $request->biography,
                'email' => $request->email,
                'orcid' => $request->orcid,
                'google_scholar' => $request->google_scholar,
                'researchgate' => $request->researchgate,
                'password' => Hash::make($request->password),
            ]);

        } elseif ($request->role === 'student') {
            $request->validate([
                'full_name' => 'required|string|max:255',
                'is_graduated' => 'required|boolean',
                'graduation_year' => 'required_if:is_graduated,1|nullable|date',
                'current_semester' => 'required_if:is_graduated,0|nullable|string',
                'current_date' => 'required_if:is_graduated,0|nullable|date',
            ]);

            //Upload picture if available
            $picturePath = null;
            if($request->hasFile('picture')){
                $picturePath = $request->file('picture')->store('students', 'public');
            }

            PendingRegistration::create([
                'role_id' => $role->id,
                'full_name' => $request->full_name,
                'fname' => $request->fname,
                'is_graduated' => $request->is_graduated,
                'graduation_year' => $request->graduation_year,
                'current_semester' => $request->current_semester,
                'current_date' => $request->current_date,
                'faculty_id' => $request->faculty_id,
                'department_id' => $request->department_id,
                'contact' => $request->contact,
                'picture' => $picturePath,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->back()->with('success', 'Your registration is submitted and waiting for admin approval.');
    }

}
