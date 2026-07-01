<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>International Research</title>

     <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap icon --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Fontawesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body {
            background-color: rgb(224, 220, 220);
            font-family: "Poppins", sans-serif;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-11">
                    @if(session('success'))
                        <div class="alert mt-3 alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                {{-- Search Section --}}
                <div class="card mt-4 shadow-sm border-0">
                    <div class="card-header bg-white py-2 px-3">
                        <h5 class="mb-0">🔍 Search Research</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="">
                            <div class="row g-3">

                                {{-- Title --}}
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control" name="title" value="{{ Request::get('title') }}" placeholder="Research Title">
                                </div>

                                {{-- Type --}}
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label class="form-label">Research Type</label>
                                    <select name="type" class="form-select">
                                        <option value="">Select Type</option>
                                        @foreach($researchTypes as $type)
                                            <option value="{{ $type->type }}" {{ Request::get('type') == $type->type ? 'selected' : '' }}>
                                                {{ $type->type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Date --}}
                                {{-- <div class="col-12 col-md-6 col-lg-4">
                                    <label for="date" class="form-label">Date</label>
                                    <input type="date" class="form-control" name="date" value="{{ Request::get('date') }}">
                                </div> --}}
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

                                {{-- Faculty --}}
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

                                {{-- Department --}}
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label class="form-label">Department</label>
                                    <select name="department_id" id="department" class="form-select">
                                        <option value="">Select Department</option>
                                        {{-- Populated via JS --}}
                                    </select>
                                </div>

                                {{-- Search & Reset Buttons --}}
                                <div class="col-12 col-md-6 col-lg-4 d-flex align-items-end gap-2">
                                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Search</button>
                                    <a href="{{ route('public.international') }}" class="btn btn-success w-100"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                    {{-- Research List --}}
                    <div class="card mt-2">
                        <div class="card-header bg-white p-2" style="padding: 0; padding-left: 9px;">
                            <div class="row">
                                <div class="col-md-6"><h3>International Researches - {{ $totalResearch }}</h3></div>
                                <div class="col-md-6" style="text-align: right">
                                    <a href="{{ url('/') }}" class="btn btn-secondary">Back</a>
                                </div>
                            </div>
                        </div>

                        <div class="d-none d-lg-block">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Type</th>
                                            <th>Scope</th>
                                            <th>Language</th>
                                            {{-- <th>Public</th> --}}
                                            <th>Date</th>
                                            <th>DOI</th>
                                            <th>PDF</th>
                                            <th>Comments</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($researches as $research)
                                        <tr>
                                            <td>{{ Str::limit($research->title, 20) }}</td>
                                            <td>{{ $research->type->type }}</td>
                                            <td>{{ $research->scope->name }}</td>
                                            <td>{{ $research->language->name }}</td>
                                            {{-- <td>{{ $research->is_public ? 'Public' : 'Private' }}</td> --}}
                                            <td>{{ explode('-', $research->date)[0] ?? '' }}</td>
                                            <td>
                                                @if (!empty($research->doi))
                                                    <a href="">{{ Str::limit($research->doi, 20)}}</a>
                                                @else
                                                    N/F
                                                @endif
                                            </td>

                                            <td>
                                                @if (!empty($research->pdf))
                                                    <a href="{{ asset('storage/' . $research->pdf) }}" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #D32F2F; font-size:25px;"></i></a>
                                                @else
                                                    N/F
                                                @endif
                                            </td>

                                            <td class="text-center align-middle">
                                                    <a href="{{ route('comment.index', $research->id) }}" class="text-muted position-relative d-inline-block">
                                                        <i class="far fa-comment fa-lg" style="font-size: 28px;"></i>
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                            {{ $research->comments->count() }}
                                                        </span>
                                                    </a>
                                            </td>

                                            <td>
                                                <div class="d-flex">
                                                <a href="{{ route('public.research.show', $research->id) }}" class="btn mx-1 btn-sm btn-success">show</a>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Mobile Card View --}}
                        <div class="d-lg-none px-2">
                            @foreach($researches as $research)
                            <div class="card my-2 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $research->title }}</h5>
                                    <p class="card-text mb-1"><strong>Type:</strong> {{ $research->type->type }}</p>
                                    <p class="card-text mb-1"><strong>Scope:</strong> {{ $research->scope->name }}</p>
                                    <p class="card-text mb-1"><strong>Language:</strong> {{ $research->language->name }}</p>
                                    <p class="card-text mb-1"><strong>Date:</strong> {{ $research->date }}</p>
                                    <p class="card-text mb-1">
                                        <strong>DOI:</strong>
                                        @if (!empty($research->doi))
                                            <a href="#">{{ Str::limit($research->doi, 30) }}</a>
                                        @else
                                            N/F
                                        @endif
                                    </p>
                                    <p class="card-text mb-1">
                                        <strong>PDF:</strong>
                                        @if (!empty($research->pdf))
                                            <a href="{{ asset('storage/' . $research->pdf) }}" target="_blank">
                                                <i class="fa-solid fa-file-pdf text-danger" style="font-size: 20px;"></i>
                                            </a>
                                        @else
                                            N/F
                                        @endif
                                    </p>
                                    <p class="card-text mb-2">
                                        <strong>Comments:</strong>
                                        <a href="{{ route('comment.index', $research->id) }}" style="text-decoration: none; color:gray;">
                                            <i class="far fa-comment" style="font-size: 20px;"></i> {{ $research->comments->count() }}
                                        </a>
                                    </p>
                                    <a href="{{ route('public.research.show', $research->id) }}" class="btn btn-sm btn-success">Show</a>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="d-flex mx-3" style="justify-content: end">
                            {{$researches->links()}}
                        </div>
                    </div>
            </div>
        </div>
    </div>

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

</body>
</html>


