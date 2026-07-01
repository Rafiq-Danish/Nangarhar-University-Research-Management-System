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

    {{-- Search Department --}}

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white border-bottom py-2 px-3">
                <h5 class="mb-0 text-primary fw-semibold">🔍 Search Department</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="">
                <div class="row">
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

                        <div class="col-12 col-md-6 col-lg-3 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="{{ route('departments.index') }}" class="btn btn-success w-100">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </a>
                        </div>
                </div>
            </form>
        </div>
    </div>

    {{-- List Department --}}
    <div class="card mt-3 p-2 pb-0 mb-2">
        <div class="card-header bg-white" style="padding: 0;">
            <div class="row">
                <div class="col-md-6">
                    <h3>Departments - {{$totalDepartments}}</h3>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ url('/department/create1') }}" class="btn btn-primary">Add Department</a>
                </div>
            </div>
        </div>

        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Faculty</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($departments as $department)
                    <tr>
                        <td>{{ $department->name }}</td>
                        <td>{{ $department->faculty->name }}</td>

                        <td>
                            <div class="dropdown-container">
                                <button type="button" class="dropdown-toggle" onclick="toggleDropdown(this)" title="Actions">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>

                                <div class="dropdown-menu-actions">
                                    <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit text-warning me-1"></i> Edit
                                    </a>
                                    {{-- <form action="{{ route('departments.destroy', $department->id) }}" method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button  style="all: unset; padding-right:29px;" onclick="return confirm('Are you sure?')" title="Delete">
                                            <i class="fas fa-trash-alt text-danger me-1"></i> Delete
                                        </button>
                                    </form> --}}
                                    <button type="button"
                                        class="dropdown-item ps-3 d-flex align-items-center text-danger open-delete-modal"
                                        data-url="{{ route('departments.destroy', $department->id) }}"
                                        style="background: none; border: none; width: 100%; text-align: left;"
                                        title="Delete">
                                        <i class="fas fa-trash-alt me-2"></i>
                                        Delete
                                    </button>
                                </div>
                            </div>
                            {{-- <div class="action-buttons">
                            </div> --}}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex mx-3 justify-content-center">
            {{$departments->links()}}
        </div>
    </div>

{{-- ===============Js code ==================== --}}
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
