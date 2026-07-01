@extends('layout.app')

@section('content')

<div class="mt-3">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-4">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Penddding show --}}
    @if($pendings->count())
        <div class="card mb-3 shadow-sm" style="height: 150px; overflow-y:auto;">
            <a href="{{route('admin.pending.students')}}">
                <div class="card-header p-3 bg-white d-flex justify-content-between align-items-center">
                    <strong style="color: #003366;">
                        {{ $pendings->count() }} student{{ $pendings->count() > 1 ? 's have' : ' has' }} requested your approval to join the system.
                    </strong>
                    <span class="badge bg-warning text-dark">{{ $pendings->count() }} Pending</span>
                </div>
            </a>
            <div>
                <table class="table table-sm table-hover table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Faculty</th>
                            <th>Department</th>
                            <th>
                                @if($pendings->first() && isset($pendings->first()->graduated))
                                    Graduation Info
                                @else
                                    Semester
                                @endif
                            </th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendings as $pending)
                            <tr>
                                <td>
                                    @if (!empty($pending->picture))
                                        <img class="rounded" src="{{asset('storage/'. $pending->picture)}}" alt="User Picture" width="70">
                                    @else
                                        <p>No picture uploaded.</p>
                                    @endif
                                </td>
                                <td>{{ $pending->full_name}}</td>
                                <td>{{ $pending->email }}</td>
                                <td>{{ $pending->faculty_name ?? 'N/A' }}</td>
                                <td>{{ $pending->department_name ?? 'N/A' }}</td>
                                <td>
                                    @if($pending->graduation_year)
                                        {{ \Carbon\Carbon::parse($pending->graduated_date)->format('F Y') }}
                                    @else
                                        {{ $pending->current_semester ?? 'N/A' }}
                                    @endif
                                </td>
                                {{-- <div class="d-flex justify-content-center">
                                    <a href="{{route('student.show', $pending->id)}}" class="btn btn-success btn-sm">Show</a>
                                    <form class="px-2" action="{{ route('admin.approve', $pending->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-primary btn-sm">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.reject', $pending->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Reject</button>
                                    </form>
                                </div> --}}
                                {{-- <td class="action-cell">
                                    <div class="action-buttons">
                                        <a href="{{ route('student.show', $pending->id) }}" class="btn btn-success btn-sm" title="Show">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.approve', $pending->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm" title="Approve">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.reject', $pending->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm me-4" title="Reject">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td> --}}
                                <td>
                                    <div class="dropdown-container">
                                        <button type="button" class="dropdown-toggle" onclick="toggleDropdown(this)" title="Actions">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <div class="dropdown-menu-actions">
                                            <a href="{{ route('student.show', $pending->id) }}" title="Show">
                                                <i class="fas fa-eye text-success"></i> Show
                                            </a>
                                            <form action="{{ route('admin.approve', $pending->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" style="all: unset; padding-right:10px;" title="Approve">
                                                    <i class="fas fa-check text-primary"></i> Approve
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.reject', $pending->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="all: unset; padding-right:25px;" title="Reject">
                                                    <i class="fas fa-times text-danger"></i> Reject
                                                </button>
                                            </form>

                                        </div>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Search Section --}}
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white border-bottom py-2 px-3">
            <h5 class="mb-0 text-primary fw-semibold">🔍 Search Student</h5>
        </div>

        <div class="card-body">
            <form method="GET" action="">
                <div class="row g-3">

                    <!-- Student Name -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="student_name" class="form-label">Student Name</label>
                        <input type="text" name="student_name" id="student_name" class="form-control" placeholder="e.g: Rafiq Danish" value="{{ request('student_name') }}">
                    </div>

                        <div class="col-12 col-md-6 col-lg-3">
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
                        <div class="col-12 col-md-6 col-lg-3">
                            <label class="form-label">Department</label>
                            <select name="department_id" id="department" class="form-select">
                                <option value="">Select Department</option>
                                {{-- Populated via JS --}}
                            </select>
                        </div>

                    <!-- Buttons -->
                    <div class="col-12 col-md-6 col-lg-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Search
                        </button>
                        <a href="{{ route('students.index') }}" class="btn btn-success w-100">
                            <i class="bi bi-arrow-clockwise"></i> Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- List Section --}}
    <div class="card mt-2 p-2 pb-0 mb-2">
        <div class="card-header bg-white" style="padding: 0;">
            <div class="row">
                <div class="col-md-6">
                    <h3>Students - {{$totalStudent}}</h3>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('students.create') }}" class="btn btn-primary btn-md mb-2">Add Student</a>
                </div>
            </div>
        </div>
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Father Name</th>
                    <th>Faculty</th>
                    <th>Department</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>
                            @if (!empty($student->picture))
                                <img class="rounded" src="{{asset('storage/'. $student->picture)}}" alt="Student Picture" width="50" height="50">
                            @else
                                <p>No picture uploaded.</p>
                            @endif
                        </td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->father_name }}</td>
                        <td>{{ $student->faculty_name }}</td>
                        <td>{{ $student->department_name }}</td>
                        <td>
                            <div class="dropdown-container">
                                <button type="button" class="dropdown-toggle" onclick="toggleDropdown(this)" title="Actions">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <div class="dropdown-menu-actions">
                                    <a href="{{ route('students.show', $student->id) }}" title="Show">
                                        <i class="fas fa-eye text-success"></i>Show
                                    </a>
                                    <a href="{{ route('students.edit', $student->id) }}" title="Edit">
                                        <i class="fas fa-edit text-warning me-1"></i> Edit
                                    </a>
                                    {{-- <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="all: unset; padding-right:29px;" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash-alt text-danger me-1"></i> Delete
                                        </button>
                                    </form> --}}
                                    <button type="button"
                                        class="dropdown-item ps-3 d-flex align-items-center text-danger open-delete-modal"
                                        data-url="{{ route('students.destroy', $student->id) }}"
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
        <div class="d-flex mx-3" style="justify-content: end">
            {{$students->links()}}
        </div>
    </div>
</div>
<br>


{{-- JS + SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function confirmApprove(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to approve this user.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, approve!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('approve-form-' + id).submit();
            }
        });
    }

    function confirmReject(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to reject this user.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, reject!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('reject-form-' + id).submit();
            }
        });
    }

    @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    @endif

    @if(session('error'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: '{{ session('error') }}',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    @endif
</script>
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
{{-- // show three dots buttons
<script>
    function toggleDropdown(button) {
        // Close other dropdowns
        document.querySelectorAll('.dropdown-container').forEach(container => {
            if (container !== button.parentElement) {
                container.classList.remove('show');
            }
        });

        // Toggle current
        const container = button.parentElement;
        container.classList.toggle('show');
    }

    // Optional: Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.dropdown-container')) {
            document.querySelectorAll('.dropdown-container').forEach(container => {
                container.classList.remove('show');
            });
        }
    });
</script> --}}
@endsection
