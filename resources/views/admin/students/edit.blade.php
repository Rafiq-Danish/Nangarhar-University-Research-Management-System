
@extends('layout.app')

@section('content')

<div class="container mt-4">
    @if(session('warning'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card p-4">
        <div class="row mb-2">
            <div class="col-md-6">
                <h3>Edit Student</h3>
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>

        <form method="POST" action="{{ route('students.update', $student->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-2">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}" required>
                    @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-2">
                    <label>Father's Name</label>
                    <input type="text" name="father_name" class="form-control" value="{{ old('father_name', $student->father_name) }}" required>
                    @error('father_name')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 form-group mb-2">
                    <label>Faculty</label>
                    <select name="faculty_id" id="faculty" class="form-select" required>
                        <option value="">-- Select Faculty --</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}"{{ $faculty->id == $student->faculty_id ? 'selected' : '' }}>
                                {{ $faculty->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('faculty_id')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group mb-2">
                    <label>Department</label>
                    <select name="department_id" id="department" class="form-select" required>
                        <option value="">-- Select Department --</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"{{ $department->id == $student->department_id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>




                <div class="col-12 mb-2">
                    <label>Are you graduated?</label><br>
                    <label><input type="radio" name="is_graduated" value="1" {{ old('is_graduated', $student->is_graduated) == '1' ? 'checked' : '' }}> Yes</label>
                    <label class="ms-3"><input type="radio" name="is_graduated" value="0" {{ old('is_graduated', $student->is_graduated) == '0' || old('is_graduated') == null ? 'checked' : '' }}> No</label>
                    @error('is_graduated')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 mb-2" id="graduationYearField" style="{{ old('is_graduated', $student->is_graduated) == '1' ? 'display: block;' : 'display: none;' }}">
                    <label>Graduation Year</label>
                    <input type="date" name="graduation_year" class="form-control" value="{{ old('graduation_year', $student->graduation_year) }}">
                    @error('graduation_year')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-2" id="currentSemesterField" style="{{ old('is_graduated', $student->is_graduated) == '0' ? 'display: block;' : 'display: none;' }}">
                    <label>Current Semester</label>
                    <select name="current_semester" class="form-control">
                        <option value="">Select Semester</option>
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ old('current_semester', $student->current_semester) == $i ? 'selected' : '' }}>{{ $i }} semester</option>
                        @endfor
                    </select>
                    @error('current_semester')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-2" id="currentDateField" style="{{ old('is_graduated', $student->is_graduated) == '0' ? 'display: block;' : 'display: none;' }}">
                    <label>Current Date</label>
                    <input type="date" name="current_date" class="form-control" value="{{ old('current_date', $student->current_date) }}">
                    @error('current_date')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-2">
                    <label>Contact Number</label>
                    <input type="text" name="contact" class="form-control" value="{{ old('contact', $student->contact) }}" placeholder="+93 70 123 4567">
                    @error('contact')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 form-group mt-2">
                    <label>@if (!empty($student->picture))Change @endif Picture (Optional)</label>
                    <input type="file" name="picture" class="form-control mb-1" accept="image/*">
                    @error('picture')<div class="text-danger small">{{ $message }}</div>@enderror
                    @if ($student->picture)
                        <img src="{{ asset('storage/'. $student->picture) }}" alt="Student Picture" width="80" class="img-thumbnail">
                    @else
                        <p>No picture uploaded.</p>
                    @endif
                </div>

                <div class="col-12 mb-2">
                    <label>Email</label>
                    <input name="email" type="email" value="{{ old('email', isset($student->user) ? $student->user->email : '') }}" class="form-control" required>
                    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                {{-- Password fields --}}
                <div class="col-md-6 form-group mb-2">
                    <label>New Password (Leave blank if not changing)</label>
                    <input name="password" type="password" class="form-control" placeholder="Enter new password">
                    @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group mb-2">
                    <label>Confirm New Password</label>
                    <input name="password_confirmation" type="password" class="form-control" placeholder="Confirm new password">
                    @error('password_confirmation')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>

            <button class="btn btn-primary">Update</button>

        </form>
    </div>
</div>

{{-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        // ======== Load Departments when Faculty Changes =========
        document.getElementById('facultySelect').addEventListener('change', function() {
            var facultyId = this.value;
            var departmentSelect = document.getElementById('departmentSelect');

            // Show Loading... message while loading departments
            departmentSelect.innerHTML = '<option>Loading...</option>';

            if (facultyId) {
                fetch('/faculties/' + facultyId + '/departments')
                    .then(response => response.json())
                    .then(data => {
                        // Clear the loading message
                        departmentSelect.innerHTML = '<option value="">Select Department</option>';

                        // Populate department options
                        data.forEach(function(department) {
                            var option = document.createElement('option');
                            option.value = department.id;
                            option.textContent = department.name;
                            departmentSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        // Handle errors (if any)
                        departmentSelect.innerHTML = '<option>Error loading departments</option>';
                    });
            } else {
                departmentSelect.innerHTML = '<option value="">Select Department</option>';
            }
        });

        // ======== Show/Hide Graduation Year or Current Semester/Date =========
        function toggleFields() {
            var isGraduated = document.querySelector('input[name="is_graduated"]:checked')?.value;
            var graduationYearField = document.getElementById('graduationYearField');
            var currentSemesterField = document.getElementById('currentSemesterField');
            var currentDateField = document.getElementById('currentDateField');

            if (isGraduated === '1') {
                graduationYearField.style.display = 'block';
                currentSemesterField.style.display = 'none';
                currentDateField.style.display = 'none';
            } else if (isGraduated === '0') {
                graduationYearField.style.display = 'none';
                currentSemesterField.style.display = 'block';
                currentDateField.style.display = 'block';
            } else {
                graduationYearField.style.display = 'none';
                currentSemesterField.style.display = 'none';
                currentDateField.style.display = 'none';
            }
        }

        // Run on page load
        toggleFields();

        // Run on change
        document.querySelectorAll('input[name="is_graduated"]').forEach(function(radio) {
            radio.addEventListener('change', toggleFields);
        });
    });
</script> --}}

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const facultySelect = document.getElementById('faculty');
        const departmentSelect = document.getElementById('department');

        function loadDepartments(facultyId, selectedDepartmentId = null) {
            departmentSelect.innerHTML = '<option value="">Loading...</option>';

            if (facultyId) {
                axios.get(`/get-departments/${facultyId}`)
                    .then(response => {
                        departmentSelect.innerHTML = '<option value="">-- Select Department --</option>';
                        response.data.forEach(dept => {
                            departmentSelect.innerHTML += `<option value="${dept.id}" ${selectedDepartmentId == dept.id ? 'selected' : ''}>${dept.name}</option>`;
                        });
                    })
                    .catch(error => {
                        departmentSelect.innerHTML = '<option value="">-- Select Department --</option>';
                        console.error(error);
                    });
            } else {
                departmentSelect.innerHTML = '<option value="">-- Select Department --</option>';
            }
        }

        facultySelect.addEventListener('change', function () {
            loadDepartments(this.value);
        });

        // 🔥 Important: Auto-load departments if faculty already selected
        const selectedFacultyId = facultySelect.value;
        const selectedDepartmentId = "{{ $student->department_id ?? '' }}"; // For edit page

        if (selectedFacultyId) {
            loadDepartments(selectedFacultyId, selectedDepartmentId);
        }
    });
</script>

@endsection
