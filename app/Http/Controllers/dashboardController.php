<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\pendingResearch;
use App\Models\Research;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class dashboardController extends Controller
{
    public function dashboard(){

        $user = Auth::user();

        if($user->role_id == 1){
            // Total research count
            $totalResearch = Research::count();

            $getAllResearch = Research::all();

            // International and Domestic research counts
            $internationalResearch = Research::whereHas('scope', function($query) {
                $query->where('name', 'International');
            })->count();

            $domesticResearch = Research::whereHas('scope', function($query) {
                $query->where('name', 'National');
            })->count();

            // Latest 5 research contributions
            $latestResearch = Research::with(['type', 'scope'])
                ->latest()
                ->take(5)
                ->get();

            // $topContributors = DB::table('authors')
            //     ->leftJoin('instructors', 'authors.instructor_id', '=', 'instructors.id')
            //     ->leftJoin('students', 'authors.student_id', '=', 'students.id')
            //     ->selectRaw("
            //         COALESCE(instructors.id, students.id) as id,

            //         CASE
            //             WHEN instructors.id IS NOT NULL THEN CONCAT(instructors.first_name, ' ', instructors.last_name)
            //             WHEN students.id IS NOT NULL THEN students.name
            //             ELSE 'Unknown'
            //         END as name,

            //         CASE
            //             WHEN instructors.id IS NOT NULL THEN 'Instructor'
            //             WHEN students.id IS NOT NULL THEN 'Student'
            //             ELSE 'Unknown'
            //         END as role,

            //         COUNT(DISTINCT CASE
            //             WHEN authors.instructor_id IS NOT NULL THEN authors.research_id
            //             ELSE NULL
            //         END) as instructor_contributions,

            //         COUNT(DISTINCT CASE
            //             WHEN authors.student_id IS NOT NULL THEN authors.research_id
            //             ELSE NULL
            //         END) as student_contributions,

            //         COUNT(DISTINCT authors.research_id) as total_contributions
            //     ")
            //     ->where(function ($query) {
            //         $query->whereNotNull('authors.instructor_id')
            //             ->orWhereNotNull('authors.student_id');
            //     })
            //     ->groupByRaw("
            //         COALESCE(instructors.id, students.id),
            //         instructors.first_name,
            //         instructors.last_name,
            //         students.name,
            //         instructors.id,
            //         students.id
            //     ")
            //     ->orderByDesc('total_contributions')
            //     ->limit(4)
            // ->get();

            $topContributors = DB::table('authors')
                ->leftJoin('instructors', 'authors.instructor_id', '=', 'instructors.id')
                ->leftJoin('students', 'authors.student_id', '=', 'students.id')
                ->selectRaw("
                    CASE
                        WHEN authors.instructor_id IS NOT NULL THEN authors.instructor_id
                        ELSE authors.student_id
                    END as id,

                    CASE
                        WHEN authors.instructor_id IS NOT NULL THEN CONCAT(instructors.first_name, ' ', instructors.last_name)
                        ELSE students.name
                    END as name,

                    CASE
                        WHEN authors.instructor_id IS NOT NULL THEN 'Instructor'
                        ELSE 'Student'
                    END as role,

                    COUNT(DISTINCT authors.research_id) as total_contributions
                ")
                ->where(function ($query) {
                    $query->whereNotNull('authors.instructor_id')
                        ->orWhereNotNull('authors.student_id');
                })
                ->groupByRaw("
                    CASE
                        WHEN authors.instructor_id IS NOT NULL THEN authors.instructor_id
                        ELSE authors.student_id
                    END,

                    CASE
                        WHEN authors.instructor_id IS NOT NULL THEN CONCAT(instructors.first_name, ' ', instructors.last_name)
                        ELSE students.name
                    END,

                    CASE
                        WHEN authors.instructor_id IS NOT NULL THEN 'Instructor'
                        ELSE 'Student'
                    END
                ")
                ->orderByDesc('total_contributions')
                ->limit(4)
            ->get();

                    return view('admin.dashboard', compact(
                        'totalResearch',
                        'internationalResearch',
                        'domesticResearch',
                        'latestResearch',
                        'topContributors',
                        'getAllResearch'
                    ));
                }

        else if($user->role_id == 2){

                    $instructor = $user->instructor;
                    $researches = $instructor
                        ? Research::whereHas('instructors', function ($query) use ($instructor) {
                            $query->where('instructor_id', $instructor->id);
                        })->with(['type', 'scope', 'language'])->get()
                        : [];

                    $pending_research = $instructor
                        ? pendingResearch::whereHas('instructors', function ($query) use ($instructor) {
                            $query->where('instructor_id', $instructor->id);
                        })->with(['type', 'scope', 'language'])->get()
                        : [];

                    $getAllResearch = $instructor
                        ? Research::whereHas('instructors', function ($query) use ($instructor) {
                            $query->where('instructor_id', $instructor->id);
                        })->with(['type', 'scope', 'language'])->get()
                        : [];

                    return view('instructor.dashboard', compact('researches', 'getAllResearch', 'pending_research'));
                }
                else if($user->role_id == 3){

                    $student = $user->student;
                    // $totalResearch = $student->Research::count();
                    $researches = $student
                        ? Research::whereHas('students', function ($query) use ($student) {
                            $query->where('student_id', $student->id);
                        })->with(['type', 'scope', 'language'])->get()
                        : [];

                    $pending_research = $student
                        ? pendingResearch::whereHas('students', function ($query) use ($student) {
                            $query->where('student_id', $student->id);
                        })->with(['type', 'scope', 'language'])->get()
                        : [];

                    $getAllResearch = $student
                        ? Research::whereHas('students', function ($query) use ($student) {
                            $query->where('student_id', $student->id);
                        })->with(['type', 'scope', 'language'])->get()
                        : [];

                    return view('student.dashboard', compact('researches', 'getAllResearch', 'pending_research'));
                }
    }

    public function international(Request $request){

                    $query = Research::with(['type', 'scope', 'language']);
                    // Filter by research title
                    if ($request->filled('title')) {
                        $query->where('title', 'like', '%' . $request->title . '%');
                    }

                    // Filter by researcher (both instructors and students)
                    if ($request->filled('researcher_name')) {
                        $query->whereHas('authors', function ($q) use ($request) {
                            $q->whereHas('instructor', function ($subQuery) use ($request) {
                                $subQuery->where(function ($nameQuery) use ($request) {
                                    $nameQuery->where('first_name', 'like', '%' . $request->researcher_name . '%')
                                            ->orWhere('last_name', 'like', '%' . $request->researcher_name . '%')
                                            ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', '%' . $request->researcher_name . '%');
                                });
                            })->orWhereHas('student', function ($subQuery) use ($request) {
                                $subQuery->where('name', 'like', '%' . $request->researcher_name . '%');
                            });
                        });
                    }

                    // Filter by faculty
                    if ($request->filled('faculty_name')) {
                        $query->whereHas('authors.instructor.department.faculty', function ($q) use ($request) {
                            $q->where('name', 'like', '%' . $request->faculty_name . '%');
                        })->orWhereHas('authors.student.department.faculty', function ($q) use ($request) {
                            $q->where('name', 'like', '%' . $request->faculty_name . '%');
                        });
                    }

                    // Filter by department
                    if ($request->filled('department_name')) {
                        $query->whereHas('authors.instructor.department', function ($q) use ($request) {
                            $q->where('name', 'like', '%' . $request->department_name . '%');
                        })->orWhereHas('authors.student.department', function ($q) use ($request) {
                            $q->where('name', 'like', '%' . $request->department_name . '%');
                        });
                    }

                // Filter for only international research
                $query->where('research_scope_id', 1);

                if ($request->filled('type')) {
                    $query->whereHas('type', function ($q) use ($request) {
                        $q->where('type', 'like', '%' . $request->type . '%');
                    });
                }

                $researches = $query->paginate(10);
                $totalResearch = $query->count();

                return view('research.international', compact('researches', 'totalResearch'));
    }

    public function domestic(Request $request){

                    $query = Research::with(['type', 'scope', 'language']);
                    // Filter by research title
                    if ($request->filled('title')) {
                        $query->where('title', 'like', '%' . $request->title . '%');
                    }

                    // Filter by researcher (both instructors and students)
                    if ($request->filled('researcher_name')) {
                        $query->whereHas('authors', function ($q) use ($request) {
                            $q->whereHas('instructor', function ($subQuery) use ($request) {
                                $subQuery->where(function ($nameQuery) use ($request) {
                                    $nameQuery->where('first_name', 'like', '%' . $request->researcher_name . '%')
                                            ->orWhere('last_name', 'like', '%' . $request->researcher_name . '%')
                                            ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', '%' . $request->researcher_name . '%');
                                });
                            })->orWhereHas('student', function ($subQuery) use ($request) {
                                $subQuery->where('name', 'like', '%' . $request->researcher_name . '%');
                            });
                        });
                    }

                    // Filter by faculty
                    if ($request->filled('faculty_name')) {
                        $query->whereHas('authors.instructor.department.faculty', function ($q) use ($request) {
                            $q->where('name', 'like', '%' . $request->faculty_name . '%');
                        })->orWhereHas('authors.student.department.faculty', function ($q) use ($request) {
                            $q->where('name', 'like', '%' . $request->faculty_name . '%');
                        });
                    }

                    // Filter by department
                    if ($request->filled('department_name')) {
                        $query->whereHas('authors.instructor.department', function ($q) use ($request) {
                            $q->where('name', 'like', '%' . $request->department_name . '%');
                        })->orWhereHas('authors.student.department', function ($q) use ($request) {
                            $q->where('name', 'like', '%' . $request->department_name . '%');
                        });
                    }

                // Filter for only international research
                $query->where('research_scope_id', 2);

                if ($request->filled('type')) {
                $query->whereHas('type', function ($q) use ($request) {
                        $q->where('type', 'like', '%' . $request->type . '%');
                    });
                }

                $researches = $query->paginate(5);
                $totalResearch = $query->count();

                return view('research.domestic', compact('researches', 'totalResearch'));
    }

}
