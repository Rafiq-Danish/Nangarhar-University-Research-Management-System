<?php

// app/Http/Controllers/ResearchController.php

namespace App\Http\Controllers;

use App\Exports\ResearchExport;
use App\Models\Author;
use App\Models\Research;
use App\Models\ResearchType;
use App\Models\Category;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Faculty;
use App\Models\Instructor;
use App\Models\Language;
use App\Models\pendingAuthor;
use App\Models\pendingResearch;
use App\Models\ResearchScope;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ResearchController extends Controller
{

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Research::with(['type', 'scope', 'language', 'authors.instructor.designation', 'authors.instructor.department.faculty', 'authors.student.department.faculty']);
        $filtersValid = true;
        $instructorsWithoutResearch = collect();

        // ----------------------- ADMIN -----------------------
        if ($user->role_id == 1) {

            // Scope
            if ($request->filled('scope')) {
                $query->whereHas('scope', function ($q) use ($request) {
                    $q->where('id', $request->scope);
                });
            }

            // Type
            if ($request->filled('type')) {
                $query->whereHas('type', function ($q) use ($request) {
                    $q->where('type', 'like', '%' . $request->type . '%');
                });
            }

            // Year
            if ($request->filled('date')) {
                try {
                    $query->whereYear('date', $request->date);
                } catch (\Exception $e) {
                    $filtersValid = false;
                }
            }

            // Designation
            if ($request->filled('designation')) {
                $query->where(function ($q) use ($request) {
                    $q->whereHas('authors.instructor.designation', function ($q1) use ($request) {
                        $q1->where('designation', 'like', '%' . $request->designation . '%');
                    });
                });
            }

            // Faculty
            if ($request->filled('faculty_id')) {
                $query->where(function ($q) use ($request) {
                    $q->whereHas('authors.instructor.department.faculty', function ($q1) use ($request) {
                        $q1->where('id', $request->faculty_id);
                    })->orWhereHas('authors.student.department.faculty', function ($q2) use ($request) {
                        $q2->where('id', $request->faculty_id);
                    });
                });
            }

            // Department
            if ($request->filled('department_id')) {
                $query->where(function ($q) use ($request) {
                    $q->whereHas('authors.instructor.department', function ($q1) use ($request) {
                        $q1->where('id', $request->department_id);
                    })->orWhereHas('authors.student.department', function ($q2) use ($request) {
                        $q2->where('id', $request->department_id);
                    });
                });
            }

            // Instructor name
            if ($request->filled('instructor')) {
                $search = $request->instructor;

                $query->whereHas('authors.instructor', function ($q) use ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('first_name', 'like', '%' . $search . '%')
                            ->orWhere('last_name', 'like', '%' . $search . '%')
                            ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
                    });
                });
            }

            // =========================================
            // Instructors Without Research in selected year
            // =========================================
            if ($request->filled('without_research') && $request->without_research == 1 && $request->filled('date')) {

                $year = $request->date;

                $instructorsWithoutResearch = Instructor::with(['department.faculty', 'designation'])

                    ->when($request->filled('faculty_id'), function ($q) use ($request) {
                        $q->where('faculty_id', $request->faculty_id);
                    })

                    ->when($request->filled('department_id'), function ($q) use ($request) {
                        $q->where('department_id', $request->department_id);
                    })

                    ->when($request->filled('designation'), function ($q) use ($request) {
                        $q->whereHas('designation', function ($q1) use ($request) {
                            $q1->where('designation', 'like', '%' . $request->designation . '%');
                        });
                    })

                    ->when($request->filled('instructor'), function ($q) use ($request) {
                        $search = $request->instructor;
                        $q->where(function ($sub) use ($search) {
                            $sub->where('first_name', 'like', '%' . $search . '%')
                                ->orWhere('last_name', 'like', '%' . $search . '%')
                                ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
                        });
                    })

                    ->whereDoesntHave('authors.research', function ($q) use ($year) {
                        $q->whereYear('date', $year);
                    })

                    ->get();
            }
        }

        // ----------------------- INSTRUCTOR -----------------------
        elseif ($user->role_id == 2) {

            $instructor = $user->instructor;

            if (!$instructor) {
                return redirect()->back()->with('error', 'Instructor profile not found!');
            }

            $query->whereHas('authors', function ($q) use ($instructor) {
                $q->where('instructor_id', $instructor->id);
            });

            if ($request->filled('date')) {
                try {
                    $query->whereYear('date', $request->date);
                } catch (\Exception $e) {
                    $filtersValid = false;
                }
            }
        }

        // ----------------------- STUDENT -----------------------
        elseif ($user->role_id == 3) {

            $student = $user->student;

            if (!$student) {
                return redirect()->back()->with('error', 'Student profile not found!');
            }

            $query->whereHas('authors', function ($q) use ($student) {
                $q->where('student_id', $student->id);
            });

            if ($request->filled('faculty_id')) {
                $query->whereHas('authors.student.department.faculty', function ($q) use ($request) {
                    $q->where('id', $request->faculty_id);
                });
            }

            if ($request->filled('department_id')) {
                $query->whereHas('authors.student.department', function ($q) use ($request) {
                    $q->where('id', $request->department_id);
                });
            }
        }

        // ----------------------- INVALID ROLE -----------------------
        else {
            return redirect()->back()->with('error', 'Invalid Role!');
        }

        // ----------------------- Final Result -----------------------
        $researches = $filtersValid ? $query->paginate(15) : collect();
        $totalResearch = $filtersValid ? $researches->total() : 0;

        $researchTypes = ResearchType::all();
        $scope = ResearchScope::all();
        $designations = Designation::all();
        $faculties = Faculty::all();
        $departments = Department::all();

        return view('research.index', compact(
            'researches',
            'totalResearch',
            'researchTypes',
            'designations',
            'faculties',
            'scope',
            'departments',
            'instructorsWithoutResearch'
        ));
    }

    // Generate pdf
    public function pdf(Request $request){
        $query = Research::with(['type', 'scope', 'language', 'authors']);
                $filtersValid = true;

            if ($request->filled('scope')) {
                $query->whereHas('scope', function ($q) use ($request) {
                    $q->where('id', $request->scope);
                });
            }

            //Type
            if ($request->filled('type')) {
                $query->whereHas('type', function ($q) use ($request) {
                    $q->where('type', 'like', '%' . $request->type . '%');
                });
            }

            // Year
            if ($request->filled('date')) {
                try {
                    // $year = date('Y', strtotime($request->date));
                    $query->whereYear('created_at', $request->date);
                } catch (\Exception $e) {
                    $filtersValid = false;
                }
            }

            // designation
            if ($request->filled('designation')) {
                $query->where(function ($q) use ($request) {
                    // Check designation of instructor authors
                    $q->whereHas('authors.instructor.designation', function ($q1) use ($request) {
                        $q1->where('designation', 'like', '%' . $request->designation . '%');
                    });
                });
            }
            // Faculty
            if ($request->filled('faculty_id')) {
                $query->where(function ($q) use ($request) {
                    $q->whereHas('authors.instructor.department.faculty', function ($q1) use ($request) {
                        $q1->where('id', $request->faculty_id);
                    })->orWhereHas('authors.student.department.faculty', function ($q2) use ($request) {
                        $q2->where('id', $request->faculty_id);
                    });
                });
            }

            // Department
            if ($request->filled('department_id')) {
                $query->where(function ($q) use ($request) {
                    $q->whereHas('authors.instructor.department', function ($q1) use ($request) {
                        $q1->where('id', $request->department_id);
                    })->orWhereHas('authors.student.department', function ($q2) use ($request) {
                        $q2->where('id', $request->department_id);
                    });
                });
            }

        $researches = $query->get();

        // Generate PDF
        $pdf = FacadePdf::loadView('admin.report_pdf', compact('researches'))->setPaper('A4', 'portrait');

        return $pdf->download('research_report.pdf');
    }

    //Generate Excel
    public function exportExcel(Request $request)
    {

        return Excel::download(new ResearchExport($request->all()), 'research_list.xlsx');
    }

    public function excel(Request $request){

        return Excel::download(new ResearchExport($request->all()), 'research_list.xlsx');
    }

    public function create()
    {
        $types = ResearchType::all();
        $instructors = Instructor::with('faculty', 'department')->get();
        $students = Student::with('faculty', 'department')->get();
        $faculties = Faculty::all();
        $languages = Language::all();
        $types = ResearchType::all();
        $scopes = ResearchScope::all();
        return view('research.create', compact('types', 'scopes','languages', 'instructors', 'students','faculties'));
    }

    public function departmentsByFaculty($facultyId) {
        $departments = Department::where('faculty_id', $facultyId)->get();
        return response()->json($departments);
    }

    public function studentsByDepartment($deptId) {
        return Student::where('department_id', $deptId)->get();
    }

    public function instructorsByDepartment($deptId) {
        return Instructor::where('department_id', $deptId)->get();
    }

    // Pending Research system
    public function pending(Request $request){

        $request->validate([
            'title' => 'required|string|max:255',
            'name' => 'nullable|string|max:255',
            'description' => 'required|string',
            'is_public' => 'required|boolean',
            'language_id' => 'required|exists:languages,id',
            'research_type_id' => 'required|exists:research_types,id',
            'research_scope_id' => 'required|exists:research_scopes,id',
            'file_option' => 'required|in:doi,pdf,both',
            'doi' => 'nullable|string|max:255',
            'pdf' => 'nullable|file|mimes:pdf|max:10000',
            // 'date' => 'required|date',
            'day' => 'required|string',
            'month' => 'required|string',
            'year' => 'required|string',
            'authors' => 'required|array',
            'authors.*' => ['required', 'string', 'regex:/^(student|instructor)_[0-9]+$/'],
        ]);

        // Handle file upload if PDF is selected
        $pdfPath = null;
        if (in_array($request->file_option, ['pdf', 'both']) && $request->hasFile('pdf')) {
            $pdfPath = $request->file('pdf')->store('research_pdfs', 'public');
        }

        // Create Research
        $pending_research = pendingResearch::create([
            'title' => $request->title,
            'name' => $request->name,
            'description' => $request->description,
            'is_public' => $request->is_public,
            'language_id' => $request->language_id,
            'research_type_id' => $request->research_type_id,
            'research_scope_id' => $request->research_scope_id,
            'doi' => in_array($request->file_option, ['doi', 'both']) ? $request->doi : null,
            'pdf' => $pdfPath,
            'date' => $request->year . '-' . $request->month . '-' . $request->day,
        ]);

        // Prepare authors data
        $students = [];
        $instructors = [];

        foreach ($request->authors as $entry) {
            [$type, $id] = explode('_', $entry);
            if ($type === 'student') {
                $students[] = $id;
            } elseif ($type === 'instructor') {
                $instructors[] = $id;
            }
        }

        // Save authors
        $max = max(count($students), count($instructors));

        for ($i = 0; $i < $max; $i++) {
            $author = [
                'student_id' => $students[$i] ?? null,
                'instructor_id' => $instructors[$i] ?? null,
                'research_id' => $pending_research->id,
            ];
            pendingAuthor::create($author);
        }


        return redirect()->route('research.index')->with('success', 'Research created successfully.');
    }

    public function view(){
        $pendingResearch = pendingResearch::with(['type', 'scope', 'language'])->get();
        $totalResearch = pendingResearch::count();
        return view('research.pendingview', compact('pendingResearch', 'totalResearch'));
    }

    // pending research show
    public function pending_show($id){
        $research = pendingResearch::with(['type', 'scope', 'language', 'pending_authors.student.department.faculty', 'pending_authors.instructor.department.faculty'])
        ->findOrFail($id);
        return view('research.pending_show', compact('research'));
    }

    public function approve($id)
    {
        // Get pending research
        $pending = pendingResearch::findOrFail($id);

        // Copy to real research table
        $research = Research::create([
            'title' => $pending->title,
            'name' => $pending->name,
            'description' => $pending->description,
            'is_public' => $pending->is_public,
            'language_id' => $pending->language_id,
            'research_type_id' => $pending->research_type_id,
            'research_scope_id' => $pending->research_scope_id,
            'doi' => $pending->doi,
            'pdf' => $pending->pdf,
            'date' => $pending->date,
        ]);

        // Get all authors for this pending research
        $pendingAuthors = pendingAuthor::where('research_id', $pending->id)->get();

        foreach ($pendingAuthors as $pAuthor) {
            Author::create([
                'student_id' => $pAuthor->student_id,
                'instructor_id' => $pAuthor->instructor_id,
                'research_id' => $research->id,
            ]);
        }

        // Delete pending data
        $pendingAuthors->each->delete();
        $pending->delete();

        return redirect()->route('pending-research.view')->with('success', 'Research approved and published.');
    }

    public function reject($id)
    {
        $pending = pendingResearch::findOrFail($id);

        // Delete authors first to respect foreign key constraints
        pendingAuthor::where('research_id', $pending->id)->delete();

        // Delete research
        $pending->delete();

        return redirect()->back()->with('success', 'Research has been rejected and removed.');
    }


    // store research in system
    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'name' => 'nullable|string|max:255',
            'description' => 'required|string',
            'is_public' => 'required|boolean',
            'language_id' => 'required|exists:languages,id',
            'research_type_id' => 'required|exists:research_types,id',
            'research_scope_id' => 'required|exists:research_scopes,id',
            'file_option' => 'required|in:doi,pdf,both',
            'doi' => 'nullable|string|max:255',
            'pdf' => 'nullable|file|mimes:pdf|max:10000',
            // 'date' => 'required|date',
            'day' => 'required|string',
            'month' => 'required|string',
            'year' => 'required|string',
            'authors' => 'required|array',
            'authors.*' => ['required', 'string', 'regex:/^(student|instructor)_[0-9]+$/'],
        ]);

        // Handle file upload if PDF is selected
        $pdfPath = null;
        if (in_array($request->file_option, ['pdf', 'both']) && $request->hasFile('pdf')) {
            $pdfPath = $request->file('pdf')->store('research_pdfs', 'public');
        }

        // Create Research
        $research = Research::create([
            'title' => $request->title,
            'name' => $request->name,
            'description' => $request->description,
            'is_public' => $request->is_public,
            'language_id' => $request->language_id,
            'research_type_id' => $request->research_type_id,
            'research_scope_id' => $request->research_scope_id,
            'doi' => in_array($request->file_option, ['doi', 'both']) ? $request->doi : null,
            'pdf' => $pdfPath,
            'date' => $request->year . '-' . $request->month . '-' . $request->day,
        ]);

        // Prepare authors data
        $students = [];
        $instructors = [];

        foreach ($request->authors as $entry) {
            [$type, $id] = explode('_', $entry);
            if ($type === 'student') {
                $students[] = $id;
            } elseif ($type === 'instructor') {
                $instructors[] = $id;
            }
        }

        // Save authors
        $max = max(count($students), count($instructors));
        for ($i = 0; $i < $max; $i++) {
            $author = [
                'student_id' => $students[$i] ?? null,
                'instructor_id' => $instructors[$i] ?? null,
                'research_id' => $research->id,
            ];
            Author::create($author);
        }


        return redirect()->route('research.index')->with('success', 'Research created successfully.');
    }

    public function show($id){
        $research = Research::with(['type', 'scope', 'language', 'authors.student.department.faculty', 'authors.instructor.department.faculty'])
        ->findOrFail($id);
        $research->increment('views');
        return view('research.show', compact('research'));
    }

    public function edit($id)
    {
        $research = Research::with([
            'authors.student.department.faculty',
            'authors.instructor.department.faculty'
        ])->findOrFail($id);

        $languages = Language::all();
        $types = ResearchType::all();
        $scopes = ResearchScope::all();
        $faculties = Faculty::with('departments')->get();

        return view('research.edit', compact(
            'research',
            'languages',
            'types',
            'scopes',
            'faculties'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'name' => 'nullable|string|max:255',
            'description' => 'required|string',
            'is_public' => 'required|boolean',
            'language_id' => 'required|exists:languages,id',
            'research_type_id' => 'required|exists:research_types,id',
            'research_scope_id' => 'required|exists:research_scopes,id',
            'file_option' => 'required|in:doi,pdf,both',
            'doi' => 'nullable|string|max:255',
            'pdf' => 'nullable|file|mimes:pdf|max:10000',
            // 'date' => 'required|date',
            'day' => 'required|string',
            'month' => 'required|string',
            'year' => 'required|string',
            'authors' => 'required|array',
            'authors.*' => ['required', 'string', 'regex:/^(student|instructor)_[0-9]+$/'],
        ]);

        $research = Research::findOrFail($id);

        // Handle PDF
        if (in_array($request->file_option, ['pdf', 'both'])) {
            if ($request->hasFile('pdf')) {
                // نوی فایل راغلی → زوړ delete او نوی save
                if ($research->pdf && Storage::exists($research->pdf)) {
                    Storage::delete($research->pdf);
                }
                $pdfPath = $request->file('pdf')->store('research_pdfs', 'public');
                $research->pdf = $pdfPath;
            }
            // که فایل ونه اپلوډ شي، زوړ فایل همداسې پاتې شي
        } else {
            // که file_option نه وي pdf یا both → زوړ فایل delete شي
            if ($research->pdf && Storage::exists($research->pdf)) {
                Storage::delete($research->pdf);
            }
            $research->pdf = null;
        }

        // Handle DOI
        if (in_array($request->file_option, ['doi', 'both'])) {
            if ($request->filled('doi')) {
                // نوی DOI راغلی → set یې کړه
                $research->doi = $request->doi;
            }
            // که نوی DOI نه وي، زوړ همداسې پاتې شي
        } else {
            // که file_option نه وي doi یا both → زوړ DOI پاک کړه
            $research->doi = null;
        }


        // Basic fields
        $research->title = $request->title;
        $research->name = $request->name;
        $research->description = $request->description;
        $research->is_public = $request->is_public;
        $research->language_id = $request->language_id;
        $research->research_type_id = $request->research_type_id;
        $research->research_scope_id = $request->research_scope_id;
        $research->date = $request->year . '-' . $request->month . '-' . $request->day;

        $research->save();

        // Sync authors (clear old ones and add new)
        $research->authors()->delete();

        // Prepare authors data
        $students = [];
        $instructors = [];

        foreach ($request->authors as $entry) {
            [$type, $id] = explode('_', $entry);
            if ($type === 'student') {
                $students[] = $id;
            } elseif ($type === 'instructor') {
                $instructors[] = $id;
            }
        }

        // Save authors by pairing students and instructors
        $max = max(count($students), count($instructors));

        for ($i = 0; $i < $max; $i++) {
            $research->authors()->create([
                'student_id' => $students[$i] ?? null,
                'instructor_id' => $instructors[$i] ?? null,
            ]);
        }

        return redirect()->route('research.index')->with('success', 'Research updated successfully.');
    }

    public function destroy(Research $research)
    {
        if($research->pdf && Storage::disk('public')->exists($research->pdf)){
            Storage::disk('public')->delete($research->pdf);
        }
        $research->delete();
        return redirect()->route('research.index')->with('success', 'Research deleted successfully.');
    }
}
