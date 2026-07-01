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
        <div class="row mb-3">
            <div class="col-md-6">
                <h3>Add Student</h3>
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>

        <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('full_name', ) }}" required>
                    @error('full_name')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Father's Name</label>
                    <input type="text" name="father_name" class="form-control" value="{{ old('fname') }}" required>
                    @error('fname')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Faculty</label>
                    <select name="faculty_id" id="facultySelect" class="form-control" required>
                        <option value="">Select Faculty</option>
                        @foreach ($faculties as $faculty)
                            <option value="{{ $faculty->id }}" {{ old('faculty_id') == $faculty->id ? 'selected' : '' }}>{{ $faculty->name }}</option>
                        @endforeach
                    </select>
                    @error('faculty_id')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Department</label>
                    <select name="department_id" id="departmentSelect" class="form-control" required>
                        <option value="">Select Department</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 mb-3">
                    <label>Are you graduated?</label><br>
                    <label><input type="radio" name="is_graduated" value="1" {{ old('is_graduated') == '1' ? 'checked' : '' }}> Yes</label>
                    <label class="ms-3"><input type="radio" name="is_graduated" value="0" {{ old('is_graduated') == '0' || old('is_graduated') == null ? 'checked' : '' }}> No</label>
                    @error('is_graduated')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 mb-3" id="graduationYearField" style="display: none;">
                    <label>Graduation Year</label>
                    <input type="date" name="graduation_year" class="form-control" value="{{ old('graduation_year') }}">
                    @error('graduation_year')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3" id="currentSemesterField" style="display: none;">
                    <label>Current Semester</label>
                    <select name="current_semester" class="form-control">
                        <option value="">Select Semester</option>
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ old('current_semester') == $i ? 'selected' : '' }}>{{ $i }} semester</option>
                        @endfor
                    </select>
                    @error('current_semester')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3" id="currentDateField" style="display: none;">
                    <label>Current Date</label>
                    <input type="date" name="current_date" class="form-control" value="{{ old('current_date') }}">
                    @error('current_date')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Contact Number</label>
                    <input type="text" name="contact" class="form-control" value="{{ old('contact') }}" placeholder="+93 70 123 4567">
                    @error('contact')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Picture (Optional)</label>
                    <input type="file" name="picture" class="form-control" accept="image/*">
                    @error('picture')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 mb-3">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                    @error('password_confirmation')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>

            <button class="btn btn-primary">Create</button>

        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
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

</script>
@endsection




