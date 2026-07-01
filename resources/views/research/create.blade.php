@extends('layout.app')

@section('content')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <div class="card mt-4 p-3">
            <div class="row mb-3">
                <div class="col-md-6"><h2>Create Research</h2></div>
                <div class="col-md-6" style="text-align: right">
                    <a href="{{ route('research.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>

        <form @if (Auth::user()->role_id == 1) action="{{ route('research.store') }}" @else action="{{ route('research-pending.store') }}" @endif method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <!-- Title -->
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <!-- Title -->
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" required></textarea>
                </div>

                <!-- Public / Private -->
                <div class="mb-3 col-md-6">
                    <label>Visibility</label><br>
                    <label><input type="radio" name="is_public" value="1" checked> Public</label>
                    <label><input type="radio" name="is_public" value="0"> Private</label>
                </div>

                <!-- Language -->
                <div class="mb-3 col-md-6">
                    <label>Language</label>
                    <select name="language_id" class="form-control" required>
                        <option value="" selected>Select Lanuage</option>
                        @foreach($languages as $lang)
                            <option value="{{ $lang->id }}">{{ $lang->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Type and Scope -->
                <div class="mb-3 col-md-6">
                    <label>Research Type</label>
                    <select name="research_type_id" class="form-control" required>
                        <option value="" selected>Select Type</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}">{{ $type->type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3 col-md-6">
                    <label>Research Scope</label>
                    <select name="research_scope_id" class="form-control" required>
                        <option value="" selected>Select Scope</option>
                        @foreach($scopes as $scope)
                            <option value="{{ $scope->id }}">{{ $scope->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- DOI / PDF Toggle -->
                <div class="mb-0">
                    <label>Upload Research as:</label><br>
                    <label><input type="radio" name="file_option" value="doi" checked> DOI</label>
                    <label><input type="radio" name="file_option" value="pdf"> PDF</label>
                    <label><input type="radio" name="file_option" value="both"> Both</label>
                </div>

                <div class="row">
                    <div class="mb-3 col-12" id="doi-field">
                        <label>DOI</label>
                        <input type="text" name="doi" class="form-control">
                    </div>

                    <div class="mb-3 col-12" id="pdf-field" style="display:none;">
                        <label>PDF</label>
                        <input type="file" name="pdf" class="form-control">
                    </div>
                </div>


                <!-- Authors -->
                {{-- <div class="mb-3">
                    <label>Authors</label><br>
                    <div id="author-fields" class="row mx-2"></div>
                    <button type="button" class="btn btn-primary btn-sm" id="load-student">Add Student</button>
                    <button type="button" class="btn btn-secondary btn-sm" id="load-instructor">Add Instructor</button>
                </div> --}}
                <div class="mb-3">
                    <label>Authors</label><br>
                    <div id="author-fields" class="row mx-2"></div>
                    <button type="button" class="btn btn-primary btn-sm" id="load-student">Add Student</button>
                    <button type="button" class="btn btn-secondary btn-sm" id="load-instructor">Add Instructor</button>
                </div>

                <!-- Date -->
                <div class="col-12 mb-3">
                    <label for="">Publication Date</label>
                    <div class="row">
                        <div class="col-4">
                            <select name="day" class="form-select form-select-sm" required>
                                <option disabled selected>Day</option>
                                <option value="01">01</option>
                                <option value="02">02</option>
                                <option value="03">03</option>
                                <option value="04">04</option>
                                <option value="05">05</option>
                                <option value="06">06</option>
                                <option value="07">07</option>
                                <option value="08">08</option>
                                <option value="09">09</option>
                                <option value="10">10</option>
                                <option value="11">11</option>
                                <option value="12">12</option>
                                <option value="13">13</option>
                                <option value="14">14</option>
                                <option value="15">15</option>
                                <option value="16">16</option>
                                <option value="17">17</option>
                                <option value="18">18</option>
                                <option value="19">19</option>
                                <option value="20">20</option>
                                <option value="21">21</option>
                                <option value="22">22</option>
                                <option value="23">23</option>
                                <option value="24">24</option>
                                <option value="25">25</option>
                                <option value="26">26</option>
                                <option value="27">27</option>
                                <option value="28">28</option>
                                <option value="29">29</option>
                                <option value="30">30</option>
                                <option value="31">31</option>
                            </select>
                        </div>

                        <div class="col-4" style="direction: rtl">
                            <select name="month" class="form-select form-select-sm" required>
                                <option disabled selected>Month</option>
                                <option value="1">حمل</option>
                                <option value="2">ثور</option>
                                <option value="3">جوزا</option>
                                <option value="4">سرطان</option>
                                <option value="5">اسد</option>
                                <option value="6">سنمبله</option>
                                <option value="7">میزان</option>
                                <option value="8">عقرب</option>
                                <option value="9">قوس</option>
                                <option value="10">جدې</option>
                                <option value="11">دلوه</option>
                                <option value="12">حوت</option>
                            </select>
                        </div>

                        <div class="col-4">
                            <input type="text" name="year" class="form-control form-control-sm" placeholder="Year" required>
                        </div>
                    </div>
                </div>
                <!--<div class="mb-3">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>-->

            </div>
        <button class="btn btn-success">Submit</button>
        </form>
    </div>


<!-- jQuery (تر ټولو مخکې) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    const faculties = @json($faculties);
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // ✅ Handle file_option (DOI / PDF / Both)
        document.querySelectorAll('input[name="file_option"]').forEach(el => {
            el.addEventListener('change', () => {
                const val = el.value;

                const doiField = document.getElementById('doi-field');
                const pdfField = document.getElementById('pdf-field');

                if (val === 'both') {
                    doiField.style.display = 'block';
                    pdfField.style.display = 'block';

                    doiField.classList.remove('col-12');
                    doiField.classList.add('col-md-6');

                    pdfField.classList.remove('col-12');
                    pdfField.classList.add('col-md-6');
                } else if (val === 'doi') {
                    doiField.style.display = 'block';
                    pdfField.style.display = 'none';

                    doiField.classList.remove('col-md-6');
                    doiField.classList.add('col-12');

                    pdfField.classList.remove('col-md-6', 'col-12');
                } else if (val === 'pdf') {
                    doiField.style.display = 'none';
                    pdfField.style.display = 'block';

                    pdfField.classList.remove('col-md-6');
                    pdfField.classList.add('col-12');

                    doiField.classList.remove('col-md-6', 'col-12');
                }
            });
        });
    });


</script>

{{-- <script>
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

    // Load departments dynamically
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
        }
    });

    // Load users dynamically
    $(document).on('change', '.department-select', function () {
        const departmentId = $(this).val();
        const targetId = $(this).data('target');
        const parentBlock = $(this).closest('[data-type]');
        const type = parentBlock.data('type');
        const userSelect = parentBlock.find('.user-select');

        // if (departmentId) {
        //     axios.get(`/${type}s/by-department/${departmentId}`).then(res => {
        //         userSelect.empty().append(`<option value="">Select ${type}</option>`);
        //         res.data.forEach(user => {
        //             userSelect.append(`<option value="${type}_${user.id}">${user.name}</option>`);// user name in field
        //         });
        //     });
        // }

        if (departmentId) {
            axios.get(`/${type}s/by-department/${departmentId}`).then(res => {
                userSelect.empty().append(`<option value="">Select ${type}</option>`);
                res.data.forEach(user => {
                    let displayName = type === 'instructor'
                        ? `${user.first_name} ${user.last_name}`
                        : user.name;

                    userSelect.append(`<option value="${type}_${user.id}">${displayName}</option>`);
                });
            });
        }

    });
</script> --}}

<script>
    function createAuthorBlock(type) {
        const uniqueId = Date.now();
        const label = type === 'student' ? 'Student' : 'Instructor';

        let facultyOptions = `<option value="">Select Faculty</option>`;
        faculties.forEach(faculty => {
            facultyOptions += `<option value="${faculty.id}">${faculty.name}</option>`;
        });

        const block = `
            <div class="border rounded p-2 mb-2 position-relative" data-type="${type}" data-id="${uniqueId}">

                <!-- ✅ Remove Button -->
                <button type="button" class="btn btn-danger btn-sm remove-author"
                        style="position:absolute; top:5px; right:5px;">
                    X
                </button>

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

    // Load departments dynamically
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
        }
    });

    // Load users dynamically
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
                    let displayName = type === 'instructor'
                        ? `${user.first_name} ${user.last_name}`
                        : user.name;

                    userSelect.append(`<option value="${type}_${user.id}">${displayName}</option>`);
                });
            });
        }

    });
</script>

@endsection
