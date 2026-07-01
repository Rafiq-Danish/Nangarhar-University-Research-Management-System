<?php

namespace App\Exports;

use App\Models\Instructor;
use App\Models\Research;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

// class ResearchExport implements FromCollection
// {
//     /**
//     * @return \Illuminate\Support\Collection
//     */
//     public function collection()
//     {
//         return Research::all();
//     }
// }

class ResearchExport implements FromView
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function view(): View
    {
        $query = Research::with(['type', 'scope', 'language', 'authors']);

        if (!empty($this->filters['scope'])) {
            $query->whereHas('scope', function ($q) {
                $q->where('id', $this->filters['scope']);
            });
        }

        if (!empty($this->filters['type'])) {
            $query->whereHas('type', function ($q) {
                $q->where('type', 'like', '%' . $this->filters['type'] . '%');
            });
        }

        if (!empty($this->filters['date'])) {
            $query->whereYear('date', $this->filters['date']);
        }

        if (!empty($this->filters['designation'])) {
            $query->where(function ($q) {
                $q->whereHas('authors.instructor.designation', function ($q1) {
                    $q1->where('designation', 'like', '%' . $this->filters['designation'] . '%');
                });
            });
        }

        if (!empty($this->filters['faculty_id'])) {
            $query->where(function ($q) {
                $q->whereHas('authors.instructor.department.faculty', function ($q1) {
                    $q1->where('id', $this->filters['faculty_id']);
                })->orWhereHas('authors.student.department.faculty', function ($q2) {
                    $q2->where('id', $this->filters['faculty_id']);
                });
            });
        }

        if (!empty($this->filters['department_id'])) {
            $query->where(function ($q) {
                $q->whereHas('authors.instructor.department', function ($q1) {
                    $q1->where('id', $this->filters['department_id']);
                })->orWhereHas('authors.student.department', function ($q2) {
                    $q2->where('id', $this->filters['department_id']);
                });
            });
        }

        $researches = $query->get();

        $instructorsWithoutResearch = collect();

        // ---------------- Without Research Logic ----------------
        if (!empty($this->filters['without_research']) && $this->filters['without_research'] == 1 && !empty($this->filters['date'])) {

            $year = $this->filters['date'];

            $instructorsWithoutResearch = Instructor::whereDoesntHave('authoredResearches', function ($q) use ($year) {
                $q->whereYear('date', $year);
            })->with(['designation', 'department.faculty'])->get();
        }
        return view('admin.research_excel', compact('researches', 'instructorsWithoutResearch'));
    }
}
