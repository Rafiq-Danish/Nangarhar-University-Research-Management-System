@extends('layout.app')

@section('content')

    <style>
        .dropdown-container {
            position: relative;
            display: inline-block;
        }

        .dropdown-toggle {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background: none !important;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
        }

        .dropdown-toggle::after {
            content: none !important;
            display: none !important;
        }



        .dropdown-menu-actions {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #fff;
            min-width: 120px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 100;
            padding: 5px 0;
            border-radius: 6px;
        }

        .dropdown-container.show .dropdown-menu-actions {
            display: block;
        }

        .dropdown-menu-actions form,
        .dropdown-menu-actions a {
            display: block;
            padding: 6px 15px;
            text-decoration: none;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            font-size: 14px;
            color: #333;
        }

        .dropdown-menu-actions a:hover,
        .dropdown-menu-actions form:hover {
            background-color: #f1f1f1;
        }

        .dropdown-menu-actions i {
            margin-right: 8px;
        }

    </style>

    @if(session('success'))
        <div class="alert mt-4 alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Pendings Section --}}
    @if($pendings->count())
        <div class="card mb-3 mt-4 shadow-sm" style="height: 150px; overflow-y:auto;">
            <a href="{{route('admin.pending.instructor')}}">
                <div class="card-header p-3 bg-white d-flex justify-content-between align-items-center">
                    <strong style="color: #003366;">
                        {{ $pendings->count() }} instructor {{ $pendings->count() > 1 ? 's have' : '' }} requested your approval to join the system.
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
                            <th>Faculty</th>
                            <th>Department</th>
                            <th>Qulification</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendings as $pending)
                        <tr>
                            <td>
                                @if (!empty($pending->picture))
                                    <img class="rounded" src="{{ asset('storage/' . $pending->picture) }}" alt="Instructor Picture" width="50" height="50">
                                @else
                                    <p>No picture uploaded.</p>
                                @endif
                            </td>
                            <td>{{ $pending->first_name . ' ' . $pending->last_name }}</td>
                            <td>{{ $pending->faculty_name ?? 'N/A' }}</td>
                            <td>{{ $pending->department_name ?? 'N/A' }}</td>
                            <td>{{ $pending->qualification ?? 'N/A' }}</td>
                            <td>
                                <div class="dropdown-container">
                                    <button type="button" class="dropdown-toggle" onclick="toggleDropdown(this)" title="Actions">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu-actions">
                                        <a href="{{ route('instructor.show', $pending->id) }}" title="Show">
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
            <h5 class="mb-0 text-primary fw-semibold">🔍 Search Instructor</h5>
        </div>

        <div class="card-body">
            <form method="GET" action="">
                <div class="row g-3">

                    <!-- Student Name -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="instructor_name" class="form-label">Instructor Name</label>
                        <input type="text" name="instructor_name" id="instructor_name" class="form-control" placeholder="e.g: Rafiq Danish" value="{{ request('instructor_name') }}">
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
    <div class="card mt-3 p-2 pb-0 mb-2">
        <div class="card-header bg-white" style="padding: 0;">
            <div class="row">
                <div class="col-md-6">
                    <h3>Instructors - {{$totalInstructor}}</h3>
                </div>

                <div class="col-md-6" style="text-align: right">
                    <a href="{{ route('instructors.create') }}" class="btn btn-primary">Add Instructor</a>
                </div>
            </div>
        </div>

        <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Father Name</th>
                        <th>Department</th>
                        <th>Designation</th>
                        {{-- <th>Qualification</th> --}}
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($instructors as $ins)
                        <tr>
                            <td>
                                @if (!empty($ins->picture))
                                    <img class="rounded" src="{{ asset('storage/' . $ins->picture) }}" alt="Instructor Picture" width="50" height="50">
                                @else
                                    <p>No picture uploaded.</p>
                                @endif
                            </td>
                            <td>{{ $ins->first_name }} {{ $ins->last_name }}</td>
                            <td>{{ $ins->father_name }}</td>
                            <td>{{ $ins->department->name }}</td>
                            <td>{{ $ins->qualification->qualification }}</td>
                            <td>
                                <div class="dropdown-container">
                                    <button type="button" class="dropdown-toggle" onclick="toggleDropdown(this)" title="Actions">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu-actions">
                                        <a href="{{ route('instructors.show', $ins->id) }}" title="Show">
                                            <i class="fas fa-eye text-success"></i>Show
                                        </a>
                                        <a href="{{ route('instructors.edit', $ins->id) }}" title="Edit">
                                            <i class="fas fa-edit text-warning me-1"></i> Edit
                                        </a>
                                        {{-- <form action="{{ route('instructors.destroy', $ins->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="all: unset; padding-right:29px;" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash-alt text-danger me-1"></i> Delete
                                            </button>
                                        </form> --}}
                                        <button type="button"
                                            class="dropdown-item ps-3 d-flex align-items-center text-danger open-delete-modal"
                                            data-url="{{ route('instructors.destroy', $ins->id) }}"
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
        <div class="d-flex mx-3" style="justify-content: center">
            {{$instructors->links()}}
        </div>

    </div>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmApprove(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to approve this instructor.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754', // Bootstrap success green
            cancelButtonColor: '#6c757d',  // Bootstrap secondary gray
            confirmButtonText: 'Yes, Approve'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('approve-form-' + id).submit();
            }
        });
    }

    function confirmReject(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This instructor's request will be rejected.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545', // Bootstrap danger red
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Reject'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('reject-form-' + id).submit();
            }
        });
    }

    // Optional success alert (after redirect with session flash)
    @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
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
</script>

@endsection
