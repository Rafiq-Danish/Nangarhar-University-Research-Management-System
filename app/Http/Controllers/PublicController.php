<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Faculty;
use App\Models\Research;
use App\Models\ResearchType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{
    public function index(){
        // Fetch domestic and international researches
        $domesticResearch = Research::with(['authors.instructor', 'authors.student', 'scope', 'type'])
            ->where('is_public', 1)
            ->whereHas('scope', function($query) {
                $query->where('name', 'National');
            })
            ->take(6)
            ->get();

        $internationalResearch = Research::with(['authors.instructor', 'authors.student', 'scope', 'type'])
            ->where('is_public', 1)
            ->whereHas('scope', function($query) {
                $query->where('name', 'international');
            })
            ->take(6)
            ->get();

        return view('public.mpublic', compact('domesticResearch', 'internationalResearch'));
    }

    // in hero section Explore research
    public function research(Request $request)
    {
        $user = Auth::user();

        $query = Research::with(['type', 'scope', 'language', 'comments'])
            ->where('is_public', 1);

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('type')) {
            $query->whereHas('type', function ($q) use ($request) {
                $q->where('type', 'like', '%' . $request->type . '%');
            });
        }

        if ($request->filled('date')) {
            $query->whereYear('date', $request->date);
        }

        if ($request->filled('faculty_id')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('authors.instructor.department.faculty', function ($q1) use ($request) {
                    $q1->where('id', $request->faculty_id);                })->orWhereHas('authors.student.department.faculty', function ($q2) use ($request) {
                    $q2->where('id', $request->faculty_id);
                });
            });
        }

        if ($request->filled('department_id')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('authors.instructor.department', function ($q1) use ($request) {
                    $q1->where('id', $request->department_id);                })->orWhereHas('authors.student.department', function ($q2) use ($request) {
                    $q2->where('id', $request->department_id);
                });
            });
        }

        $researches = $query->paginate(15);
        $totalResearch = $query->count(); // optional: total filtered results
        $researchTypes = ResearchType::all();
        $designations = Designation::all();
        $faculties = Faculty::all();
        $departments = Department::all();
        return view('public.research', compact('researches', 'totalResearch', 'researchTypes', 'designations', 'faculties', 'departments' ));
    }

    public function international(Request $request)
    {
        $query = Research::with([
            'type', 'scope', 'language',
            'authors.instructor.department.faculty',
            'authors.student.department.faculty'
        ])
        ->where('research_scope_id', 1)
        ->where('is_public', 1);

        // Filter by research title
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('type')) {
            $query->whereHas('type', function ($q) use ($request) {
                $q->where('type', 'like', '%' . $request->type . '%');
            });
        }

        // Filter by research creation year
        // if ($request->filled('date')) {
        //     $year = date('Y', strtotime($request->date));
        //     $query->whereYear('date', $year);
        // }

        if ($request->filled('date')) {
            $year = $request->date;

            $query->where(function ($q) use ($year) {
                $q->whereYear('date', $year)
                ->orWhere('date', 'like', $year . '%');
            });
        }

        // Filter by researcher (AND relationship for instructor OR student)
        if ($request->filled('researcher_name')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('authors.instructor', function ($subQuery) use ($request) {
                    $subQuery->where(function ($nameQuery) use ($request) {
                        $nameQuery->where('first_name', 'like', '%' . $request->researcher_name . '%')
                            ->orWhere('last_name', 'like', '%' . $request->researcher_name . '%')
                            ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', '%' . $request->researcher_name . '%');
                    });
                })->orWhereHas('authors.student', function ($subQuery) use ($request) {
                    $subQuery->where('name', 'like', '%' . $request->researcher_name . '%');
                });
            });
        }

        // Faculty search
        if ($request->filled('faculty_id')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('authors.instructor.department.faculty', function ($q1) use ($request) {
                    $q1->where('id', $request->faculty_id);
                })->orWhereHas('authors.student.department.faculty', function ($q2) use ($request) {
                    $q2->where('id', $request->faculty_id);
                });
            });
        }

        // Department search
        if ($request->filled('department_id')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('authors.instructor.department', function ($q1) use ($request) {
                    $q1->where('id', $request->department_id);
                })->orWhereHas('authors.student.department', function ($q2) use ($request) {
                    $q2->where('id', $request->department_id);
                });
            });
        }


        $researches = $query->paginate(15);
        $totalResearch = $researches->total();
        $researchTypes = ResearchType::all();
        $designations = Designation::all();
        $faculties = Faculty::all();
        $departments = Department::all();
        return view('public.international', compact('researches', 'totalResearch', 'researchTypes', 'designations', 'faculties', 'departments'));
    }

    public function domestic(Request $request)
    {
        $query = Research::with(['type', 'scope', 'language'])
            ->where('research_scope_id', 2)
            ->where('is_public', 1);

        // Filter by research title
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        // Filter by research type
        if ($request->filled('type')) {
            $query->whereHas('type', function ($q) use ($request) {
                $q->where('type', 'like', '%' . $request->type . '%');
            });
        }

        // Filter by research creation year
        // if ($request->filled('date')) {
        //     $year = date('Y', strtotime($request->date));
        //     $query->whereYear('date', $year);
        // }

        if ($request->filled('date')) {
            $year = $request->date;

            $query->where(function ($q) use ($year) {
                $q->whereYear('date', $year)
                ->orWhere('date', 'like', $year . '%');
            });
        }

        if ($request->filled('faculty_id')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('authors.instructor.department.faculty', function ($q1) use ($request) {
                    $q1->where('id', $request->faculty_id);                })->orWhereHas('authors.student.department.faculty', function ($q2) use ($request) {
                    $q2->where('id', $request->faculty_id);
                });
            });
        }

        if ($request->filled('department_id')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('authors.instructor.department', function ($q1) use ($request) {
                    $q1->where('id', $request->department_id);                })->orWhereHas('authors.student.department', function ($q2) use ($request) {
                    $q2->where('id', $request->department_id);
                });
            });
        }

        $researches = $query->paginate(15);
        $totalResearch = $query->count(); // use total() for correct pagination count
        $researchTypes = ResearchType::all();
        $designations = Designation::all();
        $faculties = Faculty::all();
        $departments = Department::all();

        return view('public.domestic', compact('researches', 'totalResearch', 'researchTypes', 'designations', 'faculties', 'departments'));
    }


    public function show($id){
        $research = Research::with([
            'type', 'scope', 'language',
            'authors.student.department.faculty',
            'authors.instructor.department.faculty'
        ])->findOrFail($id);

        // Get viewed research IDs from cookie
        $viewedResearch = json_decode(request()->cookie('viewed_research', '[]'), true);

        // If this research hasn't been viewed
        if (!in_array($id, $viewedResearch)) {
            $research->increment('views'); // Count the view

            // Add this ID to the array and store it back
            $viewedResearch[] = $id;

            // Set updated cookie (5 years = 60 * 24 * 365 * 5)
            return response()
                ->view('public.show', compact('research'))
                ->cookie('viewed_research', json_encode($viewedResearch), 60 * 24 * 365 * 5);
        }
        return view('public.show', compact('research'));
    }

    public function send(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // 1. Save to database
        $contact = Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ]);

        // // 2. Send email
        // Mail::to('rafiqd404@gmail.com')->send(new ContactMessageMail([
        //     'name' => $contact->name,
        //     'email' => $contact->email,
        //     'message' => $contact->message,
        // ]));

        return back()->with('success', 'Your message has been sent successfully!');
    }

}
