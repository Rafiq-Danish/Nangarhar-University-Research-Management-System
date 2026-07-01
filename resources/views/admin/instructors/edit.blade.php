@extends('layout.app')

@section('content')

<div class="container mt-4">
    <div class="card p-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <h3>Edit Instructor</h3>
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>

        <form method="POST" action="{{ route('instructors.update', $instructor->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>First Name</label>
                    <input name="first_name" value="{{ old('first_name', $instructor->first_name) }}" class="form-control" required>
                    @error('first_name')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group">
                    <label>Last Name</label>
                    <input name="last_name" value="{{ old('last_name', $instructor->last_name) }}" class="form-control" required>
                    @error('last_name')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Father's Name</label>
                    <input name="father_name" value="{{ old('father_name', $instructor->father_name) }}" class="form-control" required>
                    @error('father_name')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $instructor->date_of_birth) }}" class="form-control">
                    @error('date_of_birth')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Faculty</label>
                    <select name="faculty_id" id="faculty" class="form-select" required>
                        <option value="">-- Select Faculty --</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}"{{ $faculty->id == $instructor->faculty_id ? 'selected' : '' }}>
                                {{ $faculty->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('faculty_id')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Department</label>
                    <select name="department_id" id="department" class="form-select" required>
                        <option value="">-- Select Department --</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"{{ $department->id == $instructor->department_id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Qualification</label>
                    <select name="qualification_id" class="form-select" required>
                        <option value="">-- Select Qualification --</option>
                        @foreach($qualifications as $qualification)
                            <option value="{{ $qualification->id }}" {{ $qualification->id == $instructor->qualification_id ? 'selected' : '' }}>
                                {{ $qualification->qualification }}
                            </option>
                        @endforeach
                    </select>
                    @error('qualification_id')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Designation</label>
                    <select name="designation_id" class="form-select" required>
                        <option value="">-- Select Designation --</option>
                        @foreach($designations as $designation)
                            <option value="{{ $designation->id }}" {{ $designation->id == $instructor->designation_id ? 'selected' : '' }}>
                                {{ $designation->designation }}
                            </option>
                        @endforeach
                    </select>
                    @error('designation_id')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <!-- Contact Number -->
                <div class="col-md-6 form-group mt-2">
                    <label>Contact Number</label>
                    <input type="text" name="contact" value="{{ old('contact', $instructor->contact) }}" class="form-control" placeholder="+93 77 289 9871">
                    @error('contact')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 form-group mt-2">
                    <label>@if (!empty($instructor->picture))Change @endif Picture (Optional)</label>
                    <input type="file" name="picture" class="form-control" accept="image/*">
                    @error('picture')<div class="text-danger small">{{ $message }}</div>@enderror
                    @if ($instructor->picture)
                        <img src="{{ asset('storage/'. $instructor->picture) }}" alt="Instructor Picture" width="80" class="img-thumbnail">
                    @else
                        <p>No picture uploaded.</p>
                    @endif
                </div>

                <!-- ORCID -->
                <div class="col-md-6 form-group mt-2">
                    <label>ORCID (Optional)</label>
                    <input type="text" name="orcid" value="{{ old('orcid', $instructor->orcid) }}" class="form-control">
                    @error('orcid')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <!-- Google Scholar -->
                <div class="col-md-6 form-group mt-2">
                    <label>Google Scholar Profile (Optional)</label>
                    <input type="text" name="google_scholar" value="{{ old('google_scholar', $instructor->google_scholar) }}" class="form-control">
                    @error('google_scholar')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <!-- Research Gate -->
                <div class="col-md-12 form-group mt-2">
                    <label>Research Gate Profile (Optional)</label>
                    <input type="text" name="researchgate" value="{{ old('researchgate', $instructor->researchgate) }}" class="form-control">
                    @error('researchgate')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 form-group mt-2">
                    <label>Biography</label>
                    <textarea name="biography" class="form-control" rows="4" placeholder="Write a short bio...">{{ old('biography', $instructor->biography) }}</textarea>
                    @error('biography')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-12 form-group mt-2">
                    <label>Email</label>
                    <input name="email" type="email" value="{{ old('email', isset($instructor->user) ? $instructor->user->email : '') }}" class="form-control" required>
                    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                {{-- Password fields --}}
                <div class="col-md-6 form-group mt-2">
                    <label>New Password (Leave blank if not changing)</label>
                    <input name="password" type="password" class="form-control" placeholder="Enter new password">
                    @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Confirm New Password</label>
                    <input name="password_confirmation" type="password" class="form-control" placeholder="Confirm new password">
                    @error('password_confirmation')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>
            <button class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</div>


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
        const selectedDepartmentId = "{{ $instructor->department_id ?? '' }}"; // For edit page

        if (selectedFacultyId) {
            loadDepartments(selectedFacultyId, selectedDepartmentId);
        }
    });
</script>




{{-- <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const facultyDropdown = document.getElementById('faculty');
        const departmentDropdown = document.getElementById('department');

        facultyDropdown.addEventListener('change', function () {
            const facultyId = this.value;
            departmentDropdown.innerHTML = '<option value="">Loading...</option>';

            if (facultyId) {
                axios.get('/faculties/' + facultyId + '/departments')
                    .then(function (response) {
                        departmentDropdown.innerHTML = '<option value="">-- Select Department --</option>';
                        response.data.forEach(function (department) {
                            const option = document.createElement('option');
                            option.value = department.id;
                            option.text = department.name;
                            departmentDropdown.appendChild(option);
                        });
                    })
                    .catch(function (error) {
                        console.error(error);
                        departmentDropdown.innerHTML = '<option value="">Error loading departments</option>';
                    });
            } else {
                departmentDropdown.innerHTML = '<option value="">-- Select Department --</option>';
            }
        });

        // Optional: Auto-trigger if already selected Faculty
        const selectedFaculty = facultyDropdown.value;
        const selectedDepartmentId = "{{ $instructor->department_id }}"; // current department id
        if (selectedFaculty) {
            axios.get('/api/faculties/' + selectedFaculty + '/departments')
                .then(function (response) {
                    departmentDropdown.innerHTML = '<option value="">-- Select Department --</option>';
                    response.data.forEach(function (department) {
                        const option = document.createElement('option');
                        option.value = department.id;
                        option.text = department.name;
                        if (department.id == selectedDepartmentId) {
                            option.selected = true;
                        }
                        departmentDropdown.appendChild(option);
                    });
                })
                .catch(function (error) {
                    console.error(error);
                });
        }
    });
</script> --}}

@endsection

{{-- @section('scripts')

@endsection --}}

