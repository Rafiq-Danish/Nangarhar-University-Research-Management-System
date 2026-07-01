<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University ResearchHub - Sign Up</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-papJfF9tJvG9n3+0q+3+jhEulZ8gDmqTqjx6XvZz+7nJkEEa0X6RJXzP1nS2U+pO5nDdUKYf4jWrf6A3JDZxXg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        body {
            background-color: #eef2f7;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: linear-gradient(135deg, #003366, #005599);
            color: #fff;
            text-align: center;
            font-weight: bold;
            font-size: 26px;
            padding: 20px 0;
            letter-spacing: 1px;
        }

        .card-body {
            background-color: #ffffff;
            padding: 30px;
        }

        label {
            font-weight: 500;
            font-size: 14px;
            color: #333;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            box-shadow: none;
            transition: all 0.3s ease-in-out;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #005599;
            box-shadow: 0 0 0 4px rgba(0, 85, 153, 0.1);
        }

        .btn-custom {
            background-color: #003366;
            color: #fff;
            font-weight: 500;
            font-size: 16px;
            padding: 10px;
            border-radius: 12px;
            transition: background-color 0.3s ease-in-out;
        }

        .btn-custom:hover {
            background-color: #002244;
            color: #fff;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-select option:disabled {
            color: #aaa;
        }

        a {
            color: #003366;
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            transition: color 0.2s;
        }

        a:hover {
            color: #001d44;
            text-decoration: underline;
        }

        .alert {
            border-radius: 12px;
        }

        /* Responsive padding */
        @media (max-width: 768px) {
            .card-body {
                padding: 20px;
            }
        }
    </style>

</head>

<body>

    <div class="container mt-md-4 mt-sm-2">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <a href="/" class="btn btn-light" style="text-decoration: none;">
                                    <i class="fas fa-arrow-left"></i> Back to Home
                                </a>
                            </div>
                            <div class="col-6">
                                Sign Up
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <!-- Role -->
                                <div class="mb-2 col-12">
                                    <label for="role" class="mb-1">Register as:</label>
                                    <select class="form-select" id="role" name="role" required>
                                        <option value="" {{old('role') == '' ? 'selected' : ''}}>Select Role</option>
                                        <option value="instructor" {{old('role') == 'instructor' ? 'selected' : ''}}>Instructor</option>
                                        <option value="student" {{old('role') == 'student' ? 'selected' : ''}}>Student</option>
                                    </select>
                                </div>
                            </div>
                            {{-- role first_name last_name fname age faculty_id department_id qualification_id designation_id email password --}}

                            <!-- Name instructor-->
                            <div id="instructorNameFields" style="display: none;">
                                <div class="row">
                                    <div class="mb-2 col-md-6">
                                        <label for="first_name" class="mb-1">First Name</label>
                                        <input type="text" value="{{old('first_name')}}" class="form-control" id="first_name" name="first_name">
                                        @error('first_name')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="mb-2 col-md-6">
                                        <label for="last_name" class="mb-1">Last Name</label>
                                        <input type="text" value="{{old('last_name')}}" class="form-control" id="last_name" name="last_name">
                                        @error('last_name')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            {{--Name Student --}}
                            <div class="row">
                                <div id="studentNameField" class="col-md-6" style="display: none;">
                                    <div class="mb-2">
                                        <label for="full_name" class="mb-1">Full Name</label>
                                        <input type="text" value="{{old('full_name')}}" class="form-control" id="full_name" name="full_name">
                                        @error('full_name')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>
                                </div>



                                <!-- Father's Name -->
                                <div class="mb-2 col-md-6">
                                    <label for="fname" class="mb-1">Father's Name</label>
                                    <input type="text" value="{{old('fname')}}" class="form-control" id="fname" name="fname" required>
                                    @error('fname')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                {{-- Instructor field --}}
                                <div id="instructorAgeField" class="col-md-6" style="display: none;">
                                    <div class="mb-2">
                                        <label for="age" class="mb-1">date of birth</label>
                                        <input type="date" value="{{old('date_of_birth')}}" class="form-control" id="date_of_birth" name="date_of_birth">
                                        @error('date_of_birth')<div class="text-danger small">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Graduation fields start--}}
                            <!-- This will only show for student -->
                            <div id="student-fields" style="display:none;">
                                <div class="form-group">
                                    <label>Are you graduated?</label><br>
                                    <label><input type="radio" name="is_graduated" value="1" onclick="toggleGraduation(true)" {{old('is_graduated') == '1' ? 'checked' : ''}}> Yes</label>
                                    <label><input type="radio" name="is_graduated" value="0" onclick="toggleGraduation(false)" {{old('is_graduated') == '0' ? 'checked' : ''}} checked> No</label>
                                </div>

                                <div class="form-group" id="graduation-year" style="display:none;">
                                    <label for="graduation_year">Graduation Year</label>
                                    <input type="date" value="{{old('graduation_year')}}" name="graduation_year" class="form-control">
                                    @error('graduation_year')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            <div class="row">
                                <div class="form-group col-md-6" id="current-semester">
                                    <label for="current_semester">Current Semester</label>
                                    <select name="current_semester" id="" class="form-select">
                                        <option value="">Select Semester</option>
                                        <option {{old('current_semester') == '1 semester' ? 'selected' : ''}} value="1 semester">1 semester</option>
                                        <option {{old('current_semester') == '2 semester' ? 'selected' : ''}} value="2 semester">2 semester</option>
                                        <option {{old('current_semester') == '3 semester' ? 'selected' : ''}} value="3 semester">3 semester</option>
                                        <option {{old('current_semester') == '4 semester' ? 'selected' : ''}} value="4 semester">4 semester</option>
                                        <option {{old('current_semester') == '5 semester' ? 'selected' : ''}} value="5 semester">5 semester</option>
                                        <option {{old('current_semester') == '6 semester' ? 'selected' : ''}} value="6 semester">6 semester</option>
                                        <option {{old('current_semester') == '7 semester' ? 'selected' : ''}} value="7 semester">7 semester</option>
                                        <option {{old('current_semester') == '8 semester' ? 'selected' : ''}} value="8 semester">8 semester</option>
                                    </select>
                                    @error('current_semester')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group col-md-6" id="current_date" style="display:none;">
                                    <label for="student_year">Current Date</label>
                                    <input type="date" value="{{old('current_date')}}" name="current_date" class="form-control">
                                    @error('date')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            </div>
                            {{-- Graduation fields end--}}

                            <div class="row">
                                <!-- Faculty -->
                                <div class="mb-2 col-md-6" id="facultyField" style="display: none;">
                                    <label for="faculty" class="mb-1">Faculty</label>
                                    <select class="form-select" id="faculty_id" name="faculty_id" required>
                                        <option value="">Select Faculty</option>
                                        @foreach ($faculties as $faculty)
                                            <option value="{{ $faculty->id }}" {{old('faculty_id') == $faculty->id ? 'selected' : ''}}>{{ $faculty->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('faculty_id')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- Department -->
                                <div class="mb-2 col-md-6">
                                    <label for="department" class="mb-1">Department</label>
                                    <select class="form-select" id="department_id" name="department_id" required>
                                        <option value="">Select Department</option>
                                    </select>
                                    @error('department_id')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <!--Instructor Fields Qualification & Designation Fields -->
                            <div id="instructorQualificationFields" style="display: none;">
                                <div class="row">
                                <div class="mb-2 col-md-6">
                                    <label for="qualification" class="mb-1">Qualification</label>
                                    <select class="form-select" id="qualification" name="qualification_id">
                                        <option value="">Select Qualification</option>
                                        @foreach ($qualifications as $qualification)
                                            <option value="{{ $qualification->id }}" {{old('qualification_id') == $qualification->id ? 'selected' : ''}}>{{ $qualification->qualification }}</option>
                                        @endforeach
                                    </select>
                                    @error('qualification_id')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-2 col-md-6">
                                    <label for="designation" class="mb-1">Designation</label>
                                    <select class="form-select" id="designation" name="designation_id">
                                        <option value="">Select Designation</option>
                                        @foreach ($designations as $designation)
                                            <option value="{{ $designation->id }}" {{old('designation_id') == $designation->id ? 'selected' : ''}}>{{ $designation->designation }}</option>
                                        @endforeach
                                    </select>
                                    @error('designation_id')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                </div>
                            </div>

                            <!-- Common Fields: Picture & Contact -->
                            <div class="row">
                                <div class="mb-2 col-md-6">
                                    <label for="contact" class="mb-1">Contact Number</label>
                                    <input type="text" value="{{old('contact')}}" class="form-control" id="contact" name="contact" placeholder="e.g: +93 77 289 9871">
                                    @error('contact')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-2 col-md-6">
                                    <label for="picture" class="mb-1">Picture (Optional)</label>
                                    <input type="file" {{old('picture')}} class="form-control" id="picture" name="picture" accept="image/*">
                                    @error('picture')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            </div>
                                <!-- Instructor Boi Field -->
                                <div id="instructorBoiField" style="display: none;">

                                    <!-- ORCID -->
                                    <div class="mb-2">
                                        <label for="orcid" class="mb-1">ORCID (Optional)</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="orcid"
                                            name="orcid"
                                            value="{{ old('orcid') }}"
                                            placeholder="0000-0002-1825-0097">
                                        @error('orcid')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Google Scholar -->
                                    <div class="mb-2">
                                        <label for="google_scholar" class="mb-1">Google Scholar Profile (Optional)</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="google_scholar"
                                            name="google_scholar"
                                            value="{{ old('google_scholar') }}"
                                            placeholder="google scholar profile">
                                        @error('google_scholar')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- ResearchGate -->
                                    <div class="mb-2">
                                        <label for="researchgate" class="mb-1">ResearchGate Profile (Optional)</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="researchgate"
                                            name="researchgate"
                                            value="{{ old('researchgate') }}"
                                            placeholder="researchGate profile">
                                        @error('researchgate')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Biography -->
                                    <div class="mb-2">
                                        <label for="biography" class="mb-1">Bio (Optional)</label>
                                        <textarea
                                            class="form-control"
                                            id="biography"
                                            name="biography"
                                            rows="4"
                                            placeholder="Write a short bio...">{{ old('biography') }}</textarea>
                                        @error('biography')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>

                                <!-- Email -->
                                <div class="mb-2">
                                    <label for="email" class="mb-1">Email address</label>
                                    <input type="email" value="{{old('email')}}" class="form-control" id="email" placeholder="e.g: rafiqd404@gmail.com" name="email" required>
                                    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- Password -->
                                <div class="mb-2">
                                    <label for="password" class="mb-1">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- Confirm Password -->
                                <div class="mb-3">
                                    <label for="password_confirmation" class="mb-1">Confirm Password</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                    @error('password_confirmation')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>



                            <button type="submit" class="btn btn-custom w-100">Sign Up</button>

                            <div class="text-center mt-3">
                                <a href="/login">Already have an account? Sign In</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Combined JS Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect                   = document.getElementById('role');
        const facultyField                = document.getElementById('facultyField');
        const instructorNameFields        = document.getElementById('instructorNameFields');
        const studentNameField            = document.getElementById('studentNameField');
        const instructorAgeField          = document.getElementById('instructorAgeField');
        const instructorQualificationFields = document.getElementById('instructorQualificationFields');
        const instructorBoiField          = document.getElementById('instructorBoiField');
        const facultySelect               = document.getElementById('faculty_id');
        const departmentSelect            = document.getElementById('department_id');

        const studentFields               = document.getElementById('student-fields');
        const graduationYear              = document.getElementById('graduation-year');
        const currentSemester             = document.getElementById('current-semester');
        const studentYear                 = document.getElementById('current_date');

        function updateFields() {
            const role = roleSelect.value;

            // Show/hide based on role
            facultyField.style.display          = role ? 'block' : 'none';
            instructorNameFields.style.display  = role === 'instructor' ? 'block' : 'none';
            instructorAgeField.style.display    = role === 'instructor' ? 'block' : 'none';
            instructorQualificationFields.style.display = role === 'instructor' ? 'block' : 'none';
            instructorBoiField.style.display    = role === 'instructor' ? 'block' : 'none';
            studentNameField.style.display      = role === 'student' ? 'block' : 'none';

            // Student-specific
            if (role === 'student') {
                studentFields.style.display     = 'block';
                // by default treat as “not graduated”
                graduationYear.style.display    = 'none';
                currentSemester.style.display   = 'block';
                studentYear.style.display       = 'block';
            } else {
                studentFields.style.display     = 'none';
                graduationYear.style.display    = 'none';
                currentSemester.style.display   = 'none';
                studentYear.style.display       = 'none';
            }
        }

        // Attach change handler
        roleSelect.addEventListener('change', updateFields);

        // Populate departments dropdown
        facultySelect.addEventListener('change', function () {
            const facultyId = this.value;
            departmentSelect.innerHTML = '<option value="">Loading...</option>';

            if (facultyId) {
                axios.get(`/get-departments/${facultyId}`)
                    .then(response => {
                        departmentSelect.innerHTML = '<option value="">Select Department</option>';
                        response.data.forEach(dept => {
                            departmentSelect.innerHTML += `<option value="${dept.id}">${dept.name}</option>`;
                        });
                    })
                    .catch(() => {
                        departmentSelect.innerHTML = '<option value="">Select Department</option>';
                    });
            } else {
                departmentSelect.innerHTML = '<option value="">Select Department</option>';
            }
        });

        // Expose toggleGraduation to global
        window.toggleGraduation = function(isGraduated) {
            if (isGraduated) {
                graduationYear.style.display  = 'block';
                currentSemester.style.display = 'none';
                studentYear.style.display     = 'none';
            } else {
                graduationYear.style.display  = 'none';
                currentSemester.style.display = 'block';
                studentYear.style.display     = 'block';
            }
        };

        // **Key addition**: initialize form to the old value
        updateFields();
    });
</script>

{{-- <script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('role');
        const facultyField = document.getElementById('facultyField');
        const instructorNameFields = document.getElementById('instructorNameFields');
        const studentNameField = document.getElementById('studentNameField');
        const instructorAgeField = document.getElementById('instructorAgeField');
        const instructorQualificationFields = document.getElementById('instructorQualificationFields');
        const instructorBoiField = document.getElementById('instructorBoiField');
        const facultySelect = document.getElementById('faculty_id');
        const departmentSelect = document.getElementById('department_id');

        const studentFields = document.getElementById('student-fields');
        const graduationYear = document.getElementById('graduation-year');
        const currentSemester = document.getElementById('current-semester');
        const studentYear = document.getElementById('current_date');

        roleSelect.addEventListener('change', function () {
            const role = this.value;

            // Show/hide fields based on role
            facultyField.style.display = role ? 'block' : 'none';
            instructorNameFields.style.display = role === 'instructor' ? 'block' : 'none';
            instructorAgeField.style.display = role === 'instructor' ? 'block' : 'none';
            instructorQualificationFields.style.display = role === 'instructor' ? 'block' : 'none';
            instructorBoiField.style.display = role === 'instructor' ? 'block' : 'none';
            studentNameField.style.display = role === 'student' ? 'block' : 'none';

            // Show/hide student-specific fields
            if (role === 'student') {
                studentFields.style.display = 'block';
                graduationYear.style.display = 'none';
                currentSemester.style.display = 'block';
                studentYear.style.display = 'block'; // ✅ د نه فارغ حالت لپاره
            } else {
                studentFields.style.display = 'none';
                graduationYear.style.display = 'none';
                currentSemester.style.display = 'none';
                studentYear.style.display = 'none';
            }
        });

        facultySelect.addEventListener('change', function () {
            const facultyId = this.value;
            departmentSelect.innerHTML = '<option value="">Loading...</option>';

            if (facultyId) {
                axios.get(`/get-departments/${facultyId}`)
                    .then(response => {
                        departmentSelect.innerHTML = '<option value="">Select Department</option>';
                        response.data.forEach(dept => {
                            departmentSelect.innerHTML += `<option value="${dept.id}">${dept.name}</option>`;
                        });
                    })
                    .catch(error => {
                        departmentSelect.innerHTML = '<option value="">Select Department</option>';
                        console.error(error);
                    });
            }
        });

        // Utility functions
        window.showStudentFields = function () {
            studentFields.style.display = 'block';
        }

        // window.hideStudentFields = function () {
        //     studentFields.style.display = 'none';
        //     graduationYear.style.display = 'none';
        //     currentSemester.style.display = 'none';
        //     studentYear.style.display = 'none';
        // }

        window.hideStudentFields = function () {
            studentFields.style.display = 'none';
            graduationYear.style.display = 'none';
            currentSemester.style.display = 'none';
            studentYear.style.display = 'none';
        }

        // ✅ اصلي برخه: د فارغ یا نه فارغ زده‌کوونکي لپاره کنټرول
        window.toggleGraduation = function (isGraduated) {
            if (isGraduated) {
                graduationYear.style.display = 'block';
                currentSemester.style.display = 'none';
                studentYear.style.display = 'none';
            } else {
                graduationYear.style.display = 'none';
                currentSemester.style.display = 'block';
                studentYear.style.display = 'block';
            }
        }
    });
</script> --}}
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
