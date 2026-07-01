@extends('layout.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    @php
    use Carbon\Carbon;

        $publicationDate = $research->date;
        $date = Carbon::parse($publicationDate);

    @endphp


    <div class="card mt-4 p-3">
        <div class="row mb-3">
            <div class="col-md-6"><h2>Edit Research</h2></div>
            <div class="col-md-6 text-end">
                <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>

        <form action="{{ route('research.update', $research->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $research->title }}" required>
                </div>

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $research->name }}">
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" required>{{ $research->description }}</textarea>
                </div>

                <div class="mb-3 col-md-6">
                    <label>Visibility</label><br>
                    <label><input type="radio" name="is_public" value="1" {{ $research->is_public ? 'checked' : '' }}> Public</label>
                    <label><input type="radio" name="is_public" value="0" {{ !$research->is_public ? 'checked' : '' }}> Private</label>
                </div>

                <div class="mb-3 col-md-6">
                    <label>Language</label>
                    <select name="language_id" class="form-control" required>
                        @foreach($languages as $lang)
                            <option value="{{ $lang->id }}" {{ $lang->id == $research->language_id ? 'selected' : '' }}>{{ $lang->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3 col-md-6">
                    <label>Research Type</label>
                    <select name="research_type_id" class="form-control" required>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ $type->id == $research->research_type_id ? 'selected' : '' }}>{{ $type->type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3 col-md-6">
                    <label>Research Scope</label>
                    <select name="research_scope_id" class="form-control" required>
                        @foreach($scopes as $scope)
                            <option value="{{ $scope->id }}" {{ $scope->id == $research->research_scope_id ? 'selected' : '' }}>{{ $scope->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-0">
                    <label>Upload Research as:</label><br>
                    <label><input type="radio" name="file_option" value="doi" {{ $research->doi && !$research->pdf ? 'checked' : '' }}> DOI</label>
                    <label><input type="radio" name="file_option" value="pdf" {{ $research->pdf && !$research->doi ? 'checked' : '' }}> PDF</label>
                    <label><input type="radio" name="file_option" value="both" {{ $research->doi && $research->pdf ? 'checked' : '' }}> Both</label>
                </div>

                <div class="row">
                    <div class="mb-3 col-12" id="doi-field" style="display: none;">
                        <label>DOI</label>
                        <input type="text" name="doi" class="form-control" value="{{ $research->doi }}">
                    </div>

                    <div class="mb-3 col-12" id="pdf-field" style="display:none;">
                        <label>PDF</label>
                        <input type="file" name="pdf" class="form-control">
                    </div>
                </div>

                <!--Authors -->
                <div class="mb-3">
                    <label>Authors</label><br>
                    <div id="author-fields" class="row mx-2">

                        @foreach($research->authors as $author)

                        {{-- Student Section --}}
                        @if ($author->student_id && $author->student)
                            @php
                                $user = $author->student;
                                $type = 'student';
                            @endphp
                            <div class="border rounded p-2 mb-2 position-relative" data-type="student" data-id="{{ $loop->index }}_student">

                                <!-- ✅ Remove Button -->
                                <button type="button" class="btn btn-danger btn-sm remove-author"
                                        style="position:absolute; top:5px; right:5px;">
                                    X
                                </button>

                                <h6>Student</h6>
                                <div class="row">
                                    <div class="col-md-3 mb-2">
                                        <label>Faculty</label>
                                        <select class="form-select faculty-select" data-target="{{ $loop->index }}_student">
                                            @foreach($faculties as $fac)
                                                <option value="{{ $fac->id }}" {{ $user->faculty_id == $fac->id ? 'selected' : '' }}>{{ $fac->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label>Department</label>
                                        <select class="form-select department-select" data-target="{{ $loop->index }}_student">
                                            <option value="{{ $user->department_id }}" selected>{{ $user->department->name }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label>Student</label>
                                        <select name="authors[]" class="form-select user-select" data-type="student">
                                            <option value="student_{{ $user->id }}" selected>{{ $user->name }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Instructor Section --}}
                        @if ($author->instructor_id && $author->instructor)
                            @php
                                $user = $author->instructor;
                                $type = 'instructor';
                            @endphp
                            <div class="border rounded p-2 mb-2 position-relative" data-type="instructor" data-id="{{ $loop->index }}_instructor">

                                <!-- ✅ Remove Button -->
                                <button type="button" class="btn btn-danger btn-sm remove-author"
                                        style="position:absolute; top:5px; right:5px;">
                                    X
                                </button>

                                <h6>Instructor</h6>
                                <div class="row">
                                    <div class="col-md-3 mb-2">
                                        <label>Faculty</label>
                                        <select class="form-select faculty-select" data-target="{{ $loop->index }}_instructor">
                                            @foreach($faculties as $fac)
                                                <option value="{{ $fac->id }}" {{ $user->faculty_id == $fac->id ? 'selected' : '' }}>{{ $fac->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label>Department</label>
                                        <select class="form-select department-select" data-target="{{ $loop->index }}_instructor">
                                            <option value="{{ $user->department_id }}" selected>{{ $user->department->name }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label>Instructor</label>
                                        <select name="authors[]" class="form-select user-select" data-type="instructor">
                                            <option value="instructor_{{ $user->id }}" selected>{{ $user->first_name }} {{ $user->last_name }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @endforeach

                    </div>

                    <button type="button" class="btn btn-primary btn-sm" id="load-student">Add Student</button>
                    <button type="button" class="btn btn-secondary btn-sm" id="load-instructor">Add Instructor</button>
                </div>

                <!-- Date -->
                <div class="col-12 mb-3">
                    <label for="">Publicatoin Date</label>
                    <div class="row">
                        <div class="col-4">
                            <select name="day" class="form-select form-select-sm" required>
                                <option disabled>Day</option>
                                <option {{($date->day == '01') ? 'selected' : ''}} value="01">01</option>
                                <option {{($date->day == '02') ? 'selected' : ''}} value="02">02</option>
                                <option {{($date->day == '03') ? 'selected' : ''}} value="03">03</option>
                                <option {{($date->day == '04') ? 'selected' : ''}} value="04">04</option>
                                <option {{($date->day == '05') ? 'selected' : ''}} value="05">05</option>
                                <option {{($date->day == '06') ? 'selected' : ''}} value="06">06</option>
                                <option {{($date->day == '07') ? 'selected' : ''}} value="07">07</option>
                                <option {{($date->day == '08') ? 'selected' : ''}} value="08">08</option>
                                <option {{($date->day == '09') ? 'selected' : ''}} value="09">09</option>
                                <option {{($date->day == '10') ? 'selected' : ''}} value="10">10</option>
                                <option {{($date->day == '11') ? 'selected' : ''}} value="11">11</option>
                                <option {{($date->day == '12') ? 'selected' : ''}} value="12">12</option>
                                <option {{($date->day == '13') ? 'selected' : ''}} value="13">13</option>
                                <option {{($date->day == '14') ? 'selected' : ''}} value="14">14</option>
                                <option {{($date->day == '15') ? 'selected' : ''}} value="15">15</option>
                                <option {{($date->day == '16') ? 'selected' : ''}} value="16">16</option>
                                <option {{($date->day == '17') ? 'selected' : ''}} value="17">17</option>
                                <option {{($date->day == '18') ? 'selected' : ''}} value="18">18</option>
                                <option {{($date->day == '19') ? 'selected' : ''}} value="19">19</option>
                                <option {{($date->day == '20') ? 'selected' : ''}} value="20">20</option>
                                <option {{($date->day == '21') ? 'selected' : ''}} value="21">21</option>
                                <option {{($date->day == '22') ? 'selected' : ''}} value="22">22</option>
                                <option {{($date->day == '23') ? 'selected' : ''}} value="23">23</option>
                                <option {{($date->day == '24') ? 'selected' : ''}} value="24">24</option>
                                <option {{($date->day == '25') ? 'selected' : ''}} value="25">25</option>
                                <option {{($date->day == '26') ? 'selected' : ''}} value="26">26</option>
                                <option {{($date->day == '27') ? 'selected' : ''}} value="27">27</option>
                                <option {{($date->day == '28') ? 'selected' : ''}} value="28">28</option>
                                <option {{($date->day == '29') ? 'selected' : ''}} value="29">29</option>
                                <option {{($date->day == '30') ? 'selected' : ''}} value="30">30</option>
                                <option {{($date->day == '31') ? 'selected' : ''}} value="31">31</option>
                            </select>
                        </div>

                        <div class="col-4" style="direction: rtl">
                            <select name="month" class="form-select form-select-sm" required>
                                <option disabled selected>Month</option>
                                <option {{($date->month == '1') ? 'selected' : ''}} value="1">حمل</option>
                                <option {{($date->month == '2') ? 'selected' : ''}} value="2">ثور</option>
                                <option {{($date->month == '3') ? 'selected' : ''}} value="3">جوزا</option>
                                <option {{($date->month == '4') ? 'selected' : ''}} value="4">سرطان</option>
                                <option {{($date->month == '5') ? 'selected' : ''}} value="5">اسد</option>
                                <option {{($date->month == '6') ? 'selected' : ''}} value="6">سنمبله</option>
                                <option {{($date->month == '7') ? 'selected' : ''}} value="7">میزان</option>
                                <option {{($date->month == '8') ? 'selected' : ''}} value="8">عقرب</option>
                                <option {{($date->month == '9') ? 'selected' : ''}} value="9">قوس</option>
                                <option {{($date->month == '10') ? 'selected' : ''}} value="10">جدې</option>
                                <option {{($date->month == '11') ? 'selected' : ''}} value="11">دلوه</option>
                                <option {{($date->month == '12') ? 'selected' : ''}} value="12">حوت</option>
                            </select>
                        </div>

                        <div class="col-4" style="direction: rtl">
                            <input type="text" name="year" value="{{ $date->year }}" class="form-control form-control-sm" placeholder="year" required>
                        </div>
                    </div>
                </div>
                <!--<div class="mb-3">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" value="{{ old('date', $research->date ? \Carbon\Carbon::parse($research->date)->format('Y-m-d') : '') }}">
                </div>-->
            </div>

            <button class="btn btn-success">Update</button>
        </form>
    </div>

<!-- js -->
<script>
    const faculties = @json($faculties);
    const authors = @json($research->authors);

    function toggleFields() {
        const selected = document.querySelector('input[name="file_option"]:checked').value;
        document.getElementById('doi-field').style.display = (selected === 'doi' || selected === 'both') ? 'block' : 'none';
        document.getElementById('pdf-field').style.display = (selected === 'pdf' || selected === 'both') ? 'block' : 'none';
    }

    document.querySelectorAll('input[name="file_option"]').forEach(el => {
        el.addEventListener('change', toggleFields);
    });

    toggleFields();

    function createAuthorBlock(type) {
        const uniqueId = Date.now();
        const label = type === 'student' ? 'Student' : 'Instructor';

        let facultyOptions = `<option value="">Select Faculty</option>`;
        faculties.forEach(faculty => {
            facultyOptions += `<option value="${faculty.id}">${faculty.name}</option>`;
        });

        const block = `
            <div class="border rounded p-2 mb-2" data-type="${type}" data-id="${uniqueId}">
                <h6>${label}</h6>
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <label>Faculty</label>
                        <select class="form-select faculty-select" data-target="${uniqueId}">
                            ${facultyOptions}
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label>Department</label>
                        <select class="form-select department-select" data-target="${uniqueId}">
                            <option value="">Select Department</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label>${label}</label>
                        <select name="authors[]" class="form-select user-select" data-type="${type}">
                            <option value="">Select ${label}</option>
                        </select>
                    </div>
                </div>
            </div>
        `;

        $('#author-fields').append(block);
    }

    $('#load-student').click(() => createAuthorBlock('student'));
    $('#load-instructor').click(() => createAuthorBlock('instructor'));

    // ✅ Remove author block
    $(document).on('click', '.remove-author', function () {
        $(this).closest('[data-id]').remove();
    });

    $(document).on('change', '.faculty-select', function () {
        const facultyId = $(this).val();
        const targetId = $(this).data('target');
        const departmentSelect = $(`.department-select[data-target="${targetId}"]`);

        if (facultyId) {
            axios.get(`/departments/${facultyId}`).then(res => {
                departmentSelect.empty().append('<option value="">Select Department</option>');
                res.data.forEach(dep => {
                    departmentSelect.append(`<option value="${dep.id}">${dep.name}</option>`);
                });
            });
        } else {
            departmentSelect.empty().append('<option value="">Select Department</option>');
        }
    });

    $(document).on('change', '.department-select', function () {
        const departmentId = $(this).val();
        const targetId = $(this).data('target');
        const parentBlock = $(this).closest('[data-type]');
        const type = parentBlock.data('type');
        const userSelect = parentBlock.find('.user-select');

        if (departmentId) {
            axios.get(`/${type}s/by-department/${departmentId}`).then(res => {
                userSelect.empty().append(`<option value="">Select ${type}</option>`);
                res.data.forEach(user => {
                    const displayName = type === 'instructor' ? `${user.first_name} ${user.last_name}` : user.name;
                    userSelect.append(`<option value="${type}_${user.id}">${displayName}</option>`);
                });
            });
        } else {
            userSelect.empty().append(`<option value="">Select ${type}</option>`);
        }
    });

    // 🔥 Auto load for existing blocks
    window.addEventListener('DOMContentLoaded', () => {
        $('[data-type]').each(function () {
            const block = $(this);
            const type = block.data('type');
            const targetId = block.data('id');
            const facultySelect = block.find(`.faculty-select`);
            const departmentSelect = block.find(`.department-select`);
            const userSelect = block.find(`.user-select`);

            const selectedFacultyId = facultySelect.val();
            const selectedDepartmentId = departmentSelect.find('option:selected').val();
            const selectedUserValue = userSelect.find('option:selected').val();

            if (selectedFacultyId) {
                axios.get(`/departments/${selectedFacultyId}`).then(res => {
                    departmentSelect.empty().append('<option value="">Select Department</option>');
                    res.data.forEach(dep => {
                        departmentSelect.append(`<option value="${dep.id}" ${dep.id == selectedDepartmentId ? 'selected' : ''}>${dep.name}</option>`);
                    });

                    // After departments are populated, populate users
                    if (selectedDepartmentId) {
                        axios.get(`/${type}s/by-department/${selectedDepartmentId}`).then(usersRes => {
                            userSelect.empty().append(`<option value="">Select ${type}</option>`);
                            usersRes.data.forEach(user => {
                                const id = `${type}_${user.id}`;
                                const displayName = type === 'instructor' ? `${user.first_name} ${user.last_name}` : user.name;
                                userSelect.append(`<option value="${id}" ${id == selectedUserValue ? 'selected' : ''}>${displayName}</option>`);
                            });
                        });
                    }
                });
            }
        });
    });
</script>

@endsection


