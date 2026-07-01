@extends('layout.app')

@section('content')


    @if(session('success'))
    <div class="alert mt-3 alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    {{-- Search Section --}}
    <div class="card card-primary mt-3">
        <div class="card-header bg-white p-1" style="padding: 0; padding-left: 9px;">
            <h4 class="card-title">Search Research</h4>
        </div>
            <div class="card-body">
                <form method="GET" action="">
                    <div class="row">

                        <div class="form-group col-md-2">
                            <label for="name">Title</label>
                            <input type="text" class="form-control" value="{{ Request::get('title') }}" name="title" placeholder="Research Title">
                        </div>

                        <div class="form-group col-md-2">
                            <label for="name">Type</label>
                            <input type="text" class="form-control" value="{{ Request::get('type') }}" name="type" placeholder="Research Type">
                        </div>

                        <div class="form-group col-md-2">
                            <label for="name">Researcher</label>
                            <input type="text" class="form-control" value="{{ Request::get('researcher_name') }}" name="researcher_name" placeholder="Researcher Name">
                        </div>

                        <div class="form-group col-md-2">
                            <label for="name">Faculty</label>
                            <input type="text" class="form-control" value="{{ Request::get('faculty_name') }}" name="faculty_name" placeholder="Faculty name">
                        </div>

                        <div class="form-group col-md-2">
                            <label for="name">Department</label>
                            <input type="text" class="form-control" value="{{ Request::get('department_name') }}" name="department_name" placeholder="Department name">
                        </div>

                        <div class="form-groupt col-md-3">
                            <button type="submit" style="margin-top: 23px;" class="btn btn-primary">Search</button>
                            <a href="{{ route('domestic') }}" style="margin-top: 23px;" class="btn btn-success">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
    </div>

    {{-- Research List --}}
    <div class="card mt-2">

        <div class="card-header bg-white p-2" style="padding: 0; padding-left: 9px;">
            <div class="row">
                <div class="col-md-6"><h3>National Researches - {{ $totalResearch }}</h3></div>
                <div class="col-md-6" style="text-align: right">
                    <a href="{{ url('/admin/dashboard') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author(s)</th>
                    <th>Faculty</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Date</th>
                    <th>DOI</th>
                    <th>PDF</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($researches as $research)
                <tr>
                    <td>{{ $research->title }}</td>
                    <!-- authors -->
                    <td>
                        @foreach($research->authors as $author)
                            @if($author->student_id && $author->student)
                                {{ $author->student->name }},
                                @php
                                    $faculty = optional($author->student->department->faculty)->name;
                                @endphp
                            @endif

                            @if($author->instructor_id && $author->instructor)
                                {{ $author->instructor->first_name }} {{ $author->instructor->last_name }},
                                @php
                                    $faculty = optional($author->instructor->department->faculty)->name;
                                @endphp
                            @endif
                        @endforeach
                    </td>
                    <!-- faculty -->
                    <td>
                        @foreach($research->authors as $author)
                            @if($author->student_id && $author->student)
                                {{ $author->student->department->faculty->name }},
                            @endif

                            @if($author->instructor_id && $author->instructor)
                                {{ $author->instructor->department->faculty->name }},
                            @endif
                        @endforeach
                    </td>
                    <!-- department -->
                    <td>
                        @foreach($research->authors as $author)
                            @if($author->student_id && $author->student)
                                {{ $author->student->department->name }},
                            @endif

                            @if($author->instructor_id && $author->instructor)
                                {{ $author->instructor->department->name }},
                            @endif
                        @endforeach
                    </td>
                    {{-- <td>{{ $research->type->type }}</td>
                    <td>{{ $research->scope->name }}</td>
                    <td>{{ $research->language->name }}</td> --}}
                    {{-- <td>{{ $research->is_public ? 'Public' : 'Private' }}</td> --}}
                    <td>
                        @foreach($research->authors as $author)
                            @if($author->student_id && $author->student)
                                Student,
                            @endif

                            @if($author->instructor_id && $author->instructor)
                                {{ $author->instructor->designation->designation }},
                            @endif
                        @endforeach
                    </td>
                    <td>{{ explode('-', $research->date)[0] ?? '' }}</td>
                    <td style="width: 10%;">
                        @if (!empty($research->doi))
                            <a href="">{{ $research->doi}}</a>
                        @else
                            N/F
                        @endif
                    </td>

                    <td>
                        @if (!empty($research->pdf))
                            <a href="{{ asset('storage/' . $research->pdf) }}" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #D32F2F; font-size:22px;"></i></a>
                        @else
                            N/F
                        @endif
                    </td>
                    <td>
                        <div class="d-flex">
                        <a href="{{ route('research.show', $research->id) }}" class="btn mx-1 btn-sm btn-success">show</a>
                        <a href="{{ route('research.edit', $research->id) }}" class="btn mx-1 btn-sm btn-warning">Edit</a>
                        <form action="{{ route('research.destroy', $research->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="d-flex mx-3" style="justify-content: center">
            {{$researches->links()}}
        </div>
    </div>

@endsection
