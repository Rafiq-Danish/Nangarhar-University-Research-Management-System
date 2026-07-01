@extends('layout.app')

@section('content')

<div class="container mt-4">
    <div class="card p-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <h3>Add Instructor</h3>
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ route('instructors.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>

        <form method="POST" action="{{ route('instructors.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>First Name</label>
                    <input name="first_name" placeholder="Enter First Name" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Last Name</label>
                    <input name="last_name" placeholder="Enter Last Name" class="form-control" required>
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Father's Name</label>
                    <input name="father_name" placeholder="Enter Father's Name" class="form-control" required>
                </div>
                {{-- editted --}}
                <div class="col-md-6 form-group mt-2">
                        <label for="date_of_birth" class="mb-1">date of birth</label>
                        <input type="date" name="date_of_birth" value="{{old('date_of_birth')}}" class="form-control" id="date_of_birth">
                        @error('date_of_birth')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Faculty</label>
                    <select name="faculty_id" id="faculty" class="form-select" required>
                        <option value="">-- Select Faculty --</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Department</label>
                    <select name="department_id" id="department" class="form-select" required>
                        <option value="">-- Select Department --</option>
                        <!-- Options will be populated dynamically -->
                    </select>
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Qualification</label>
                    <select name="qualification_id" class="form-select" required>
                        <option value="">-- Select Qualification --</option>
                        @foreach($qualifications as $qualification)
                            <option value="{{ $qualification->id }}">{{ $qualification->qualification }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Designation</label>
                    <select name="designation_id" class="form-select" required>
                        <option value="">-- Select Designation --</option>
                        @foreach($designations as $designation)
                            <option value="{{ $designation->id }}">{{ $designation->designation }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- Number field --}}
                <div class="mt-2 col-md-6">
                    <label for="contact">Contact Number</label>
                    <input type="text" value="{{old('contact')}}" class="form-control" id="contact" name="contact" placeholder="+93 70 123 4567">
                    @error('contact')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                {{-- Picture field --}}
                <div class="mt-2 col-md-6">
                    <label for="picture">Picture (Optional)</label>
                    <input type="file" {{old('picture')}} class="form-control" id="picture" name="picture" accept="image/*">
                    @error('picture')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <!-- ORCID -->
                <div class="mt-2 col-6">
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
                <div class="mt-2 col-6">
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
                <div class="mt-2">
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

                {{-- Bio field --}}
                <div class="mt-2 col-12">
                    <label for="biography">Bio</label>
                    <textarea class="form-control" id="biography" name="biography" rows="4" placeholder="Write a short bio...">{{old('biography')}}</textarea>
                    @error('biography')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 form-group mt-2">
                    <label>Email</label>
                    <input name="email" type="email" placeholder="Enter Email" class="form-control" required>
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Password</label>
                    <input name="password" type="password" placeholder="Enter Password" class="form-control" required>
                </div>
                <div class="col-md-6 form-group mt-2">
                    <label>Confirm Password</label>
                    <input name="password_confirmation" type="password" placeholder="Confirm Password" class="form-control" required>
                </div>
            </div>
            <button class="btn btn-primary mt-3">Create</button>
        </form>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const facultySelect = document.getElementById('faculty');
        const departmentSelect = document.getElementById('department');

        facultySelect.addEventListener('change', function () {
            const facultyId = this.value;
            departmentSelect.innerHTML = '<option value="">Loading...</option>';

            if (facultyId) {
                axios.get(`/get-departments/${facultyId}`)
                    .then(response => {
                        departmentSelect.innerHTML = '<option value="">-- Select Department --</option>';
                        response.data.forEach(dept => {
                            departmentSelect.innerHTML += `<option value="${dept.id}">${dept.name}</option>`;
                        });
                    })
                    .catch(error => {
                        departmentSelect.innerHTML = '<option value="">-- Select Department --</option>';
                        console.error(error);
                    });
            } else {
                departmentSelect.innerHTML = '<option value="">-- Select Department --</option>';
            }
        });
    });
</script>


@endsection
