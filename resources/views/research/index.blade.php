@extends('layout.app')

@section('content')

<style>
    @media print {
        .no-print {
            display: none !important;
            visibility: hidden !important;
        }
    }
</style>


    @if(session('success'))
        <div class="alert mt-3 alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Search Section --}}
    <div class="card shadow-sm border-0 rounded-4 mt-4">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-primary"><i class="bi bi-funnel-fill me-2"></i>Filter Research</h5>
            <button class="btn btn-outline-secondary d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                Toggle Filters
            </button>
        </div>

        <div id="filterCollapse" class="collapse show">
            <div class="card-body px-4 py-4">
                <form method="GET" action="">
                    <div class="row d-flex g-3">

                        <!-- Year -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Year</label>

                            <input
                                type="text"
                                name="date"
                                class="form-control"
                                list="yearOptions"
                                placeholder="Write or Select Year"
                                value="{{ Request::get('date') }}">

                            <datalist id="yearOptions">
                                @for ($year = 1390; $year <= 1430; $year++)
                                    <option value="{{ $year }}">
                                @endfor
                            </datalist>
                        </div>

                        @if (Auth::check())
                            @if (Auth::user()->role_id == 1)

                                <!-- scope -->
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label class="form-label">Scope</label>
                                    <select name="scope" class="form-select">
                                        <option value="">Select Scope</option>
                                        @foreach($scope as $scope)
                                            <option value="{{ $scope->id }}" {{ Request::get('scope') == $scope->id ? 'selected' : '' }}>
                                                {{ $scope->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Type -->
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label class="form-label">Type</label>
                                    <select name="type" class="form-select">
                                        <option value="">Research Type</option>
                                        @foreach($researchTypes as $type)
                                            <option value="{{ $type->type }}" {{ Request::get('type') == $type->type ? 'selected' : '' }}>
                                                {{ $type->type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Faculty -->
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label class="form-label">Faculty</label>
                                    <select name="faculty_id" id="faculty" class="form-select">
                                        <option value="">Select Faculty</option>
                                        @foreach($faculties as $faculty)
                                            <option value="{{ $faculty->id }}" {{ Request::get('faculty_id') == $faculty->id ? 'selected' : '' }}>
                                                {{ $faculty->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Department -->
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label class="form-label">Department</label>
                                    <select name="department_id" id="department" class="form-select">
                                        <option value="">Select Department</option>
                                    </select>
                                </div>

                                <!-- Designation -->
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label class="form-label">Designation</label>
                                    <select name="designation" class="form-select">
                                        <option value="">Select Designation</option>
                                        @foreach($designations as $designation)
                                            <option value="{{ $designation->designation }}" {{ Request::get('designation') == $designation->designation ? 'selected' : '' }}>
                                                {{ $designation->designation }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Instructor -->
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label class="form-label">Instructor</label>
                                    <input
                                        type="text"
                                        name="instructor"
                                        class="form-control"
                                        value="{{ Request::get('instructor') }}"
                                        placeholder="First or Last Name">
                                </div>

                                <!-- No Research Instructors -->
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label class="form-label">No Research Instructors</label>
                                    <select name="without_research" class="form-select">
                                        <option value="">Select Option</option>
                                        <option value="1" {{ Request::get('without_research') == '1' ? 'selected' : '' }}>
                                            Show Instructors Without Research
                                        </option>
                                    </select>
                                </div>

                            @endif
                        @endif


                        <!-- Buttons -->
                        <div class="col-12 col-md-6 col-lg-6 d-flex gap-2 align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> Search
                            </button>

                            <a href="{{ route('research.index') }}" class="btn btn-success w-100">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </a>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if (Auth::user()->role_id == 1)
        <div class="row justify-content-end mt-2">
            <div class="col-lg-1 col-md-2 col-xsm-2">
                <button class="btn btn-secondary" onclick="printResearchList()">Print</button>
            </div>
            <div class="col-lg-1 col-md-2 col-sm-2">
                <a
                    href="{{ route('generate.excel') }}?{{ http_build_query(request()->all()) }}"
                    class="btn btn-success w-100">
                    Excel
                </a>
            </div>
            <div class="col-lg-1 col-md-2 col-sm-2">
                    <a
                        href="{{ route('generate.pdf')}}?{{ http_build_query(request()->all()) }}"
                        class="btn btn-danger w-100">
                        PDF
                    </a>
            </div>
        </div>
    @endif

    {{-- Research List --}}
    @if(request('without_research') == "")
        <div class="card mt-2 p-2 pb-0 mb-2">
            <div class="card-header bg-white" style="padding: 0;">
                <div class="row">
                    <div class="col-md-6"><h3>Research List - {{ $totalResearch }}</h3></div>
                    <div class="col-md-6" style="text-align: right">
                        <a href="{{ route('research.create') }}" class="btn btn-primary">Upload Research</a>
                    </div>
                </div>
            </div>
            <div id="research-print-section">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Name</th>
                            <th>Author(s)</th>
                            <th>Designation</th>
                            <th>Faculty</th>
                            <th>Department</th>
                            {{-- <th>Type</th> --}}
                            {{-- <th>Scope</th> --}}
                            {{-- <th>Language</th> --}}
                            {{-- <th>Public</th> --}}
                            {{-- <th>DOI</th> --}}
                            {{-- <th>PDF</th> --}}
                            {{-- <th>Comments</th> --}}
                            <th>Date</th>
                            <th class="no-print">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($researches as $research)
                        <tr>
                            <td>{{ Str::limit($research->title, 30) }}</td>
                            <td>{{ Str::limit($research->name, 30) }}</td>
                            <!-- authors -->
                            <td>
                                @foreach($research->authors as $author)
                                    @if($author->student_id && $author->student)
                                        {{ $author->student->name }},
                                        @php
                                            $faculty = optional($author->student->department->faculty)->name;
                                        @endphp
                                    @endif

                                    @if($author->instructor_id && $author->instructor)
                                        {{ $author->instructor->first_name }} {{ $author->instructor->last_name }},
                                        @php
                                            $faculty = optional($author->instructor->department->faculty)->name;
                                        @endphp
                                    @endif
                                @endforeach
                            </td>
                            <!--Designation -->
                            <td style="width: 14%;">
                                @foreach($research->authors as $author)
                                    @if($author->student_id && $author->student)
                                        Student,
                                    @endif

                                    @if($author->instructor_id && $author->instructor)
                                        {{ $author->instructor->designation->designation }},
                                    @endif
                                @endforeach
                            </td>
                            <!-- faculty -->
                            <td>
                                @foreach($research->authors as $author)
                                    @if($author->student_id && $author->student)
                                        {{ $author->student->department->faculty->name }},
                                    @endif

                                    @if($author->instructor_id && $author->instructor)
                                        {{ $author->instructor->department->faculty->name }},
                                    @endif
                                @endforeach
                            </td>
                            <!-- department -->
                            <td>
                                @foreach($research->authors as $author)
                                    @if($author->student_id && $author->student)
                                        {{ $author->student->department->name }},
                                    @endif

                                    @if($author->instructor_id && $author->instructor)
                                        {{ $author->instructor->department->name }},
                                    @endif
                                @endforeach
                            </td>
                            {{-- <td>{{ $research->type->type }}</td> --}}
                            {{-- <td>{{ $research->scope->name }}</td> --}}
                            {{-- <td>{{ $research->language->name }}</td> --}}
                            {{-- <td>{{ $research->is_public ? 'Public' : 'Private' }}</td> --}}

                            {{-- DOI --}}
                            {{-- <td>
                                @if (!empty($research->doi))
                                    <a href="">{{ Str::limit($research->doi, 18) }}</a>
                                @else
                                    N/F
                                @endif
                            </td>  --}}

                            {{-- <td>
                                @if (!empty($research->pdf))
                                    <a href="{{ asset('storage/' . $research->pdf) }}" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #D32F2F; font-size:25px;"></i></a>
                                @else
                                    N/F
                                @endif
                            </td> --}}

                            {{-- <td class="text-center align-middle">
                                    <a href="{{ route('comment.index', $research->id) }}" class="text-muted position-relative d-inline-block">
                                        <i class="far fa-comment fa-lg" style="font-size: 28px;"></i>
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $research->comments->count() }}
                                        </span>
                                    </a>
                            </td> --}}

                            <td>{{ explode('-', $research->date)[0] ?? '' }}</td>

                            <td class="no-print">
                                <div class="dropdown-container">
                                    <button type="button" class="dropdown-toggle" onclick="toggleDropdown(this)" title="Actions">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu-actions">
                                        <a href="{{ route('research.show', $research->id) }}" title="Show">
                                            <i class="fas fa-eye text-success"></i>Show
                                        </a>
                                        <a href="{{ route('research.edit', $research->id) }}" title="Edit">
                                            <i class="fas fa-edit text-warning me-1"></i> Edit
                                        </a>
                                        <button type="button"
                                            class="dropdown-item ps-3 d-flex align-items-center text-danger open-delete-modal"
                                            data-url="{{ route('research.destroy', $research->id) }}"
                                            style="background: none; border: none; width: 100%; text-align: left;"
                                            title="Delete">
                                            <i class="fas fa-trash-alt me-2"></i>
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            <div>
            <div class="d-flex mx-3 no-print" style="justify-content: center">
                {{$researches->links()}}
            </div>
        </div>
    @endif

    {{-- Instructor without research --}}
    @if(request('without_research') == 1)
        <div class="card mt-4 p-2 pb-0 mb-2">
            <div class="card-header bg-white" style="padding: 0;">
                <div class="row">
                    <div class="col-md-12">
                        <h3>
                            Instructors Without Research in {{ request('date') }} - {{ $instructorsWithoutResearch->count() }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Instructor Name</th>
                            <th>Designation</th>
                            <th>Faculty</th>
                            <th>Department</th>
                            <th>Contact No</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($instructorsWithoutResearch as $key => $instructor)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $instructor->first_name }} {{ $instructor->last_name }}</td>
                                <td>{{ optional($instructor->designation)->designation ?? 'N/A' }}</td>
                                <td>{{ optional($instructor->faculty)->name ?? optional(optional($instructor->department)->faculty)->name ?? 'N/A' }}</td>
                                <td>{{ optional($instructor->department)->name ?? 'N/A' }}</td>
                                <td>{{ $instructor->contact  }}</td>
                                <td>
                                    <a class="btn btn-success btn-sm" href="{{ route('instructors.show', $instructor->id) }}" title="Show">
                                        <i class="fas fa-eye text-success"></i>Show
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    All instructors have research in {{ request('date') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

{{-- =======================Js Code====================== --}}
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const facultySelect = document.getElementById('faculty');
        const departmentSelect = document.getElementById('department');
        const selectedDepartmentId = '{{ Request::get('department_id') }}';

        function loadDepartments(facultyId, selectedId = null) {
            if (!facultyId) {
                departmentSelect.innerHTML = '<option value="">Select Department</option>';
                return;
            }

            fetch(`/get-departments/${facultyId}`)
                .then(response => response.json())
                .then(data => {
                    let options = '<option value="">Select Department</option>';
                    data.forEach(department => {
                        const selected = (selectedId && selectedId == department.id) ? 'selected' : '';
                        options += `<option value="${department.id}" ${selected}>${department.name}</option>`;
                    });
                    departmentSelect.innerHTML = options;
                });
        }

        // Load departments on page load if faculty and department are selected
        if (facultySelect.value) {
            loadDepartments(facultySelect.value, selectedDepartmentId);
        }

        facultySelect.addEventListener('change', function () {
            loadDepartments(this.value);
        });
    });
</script>

<script>
    function printResearchList() {
        const printContents = document.getElementById('research-print-section').innerHTML;
        const printWindow = window.open('', '_blank', 'height=800,width=1000');

        printWindow.document.write(`
            <html>
            <head>
                <title>Research List</title>
                <style>
                    @media print {
                        .no-print {
                            display: none !important;
                            visibility: hidden !important;
                        }
                    }

                    body {
                        font-family: Arial, sans-serif;
                        font-size: 13px;
                    }

                    table {
                        width: 100%;
                        border-collapse: collapse;
                    }

                    th, td {
                        border: 1px solid #ccc;
                        padding: 8px;
                        text-align: left;
                    }

                    th {
                        background-color: #f2f2f2;
                    }
                </style>
            </head>
            <body>
                <h3 style="text-align:center;">Research List</h3>
                ${printContents}
            </body>
            </html>
        `);

        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    }
</script>


@endsection
