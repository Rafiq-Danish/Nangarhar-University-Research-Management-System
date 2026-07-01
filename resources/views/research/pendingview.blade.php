@extends('layout.app')

@section('content')

    @if(session('success'))
        <div class="alert mt-3 alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Research List --}}
    <div class="card mt-3 p-2 pb-0 mb-2">
        <div class="card-header bg-white" style="padding: 0;">
            <div class="row">
                <div class="col-md-6"><h3>Pending Research - {{ $totalResearch }}</h3></div>
                <div class="col-md-6" style="text-align: right">
                    {{-- <a href="{{ route('research.create') }}" class="btn btn-primary">Upload Research</a> --}}
                </div>
            </div>
        </div>
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Name</th>
                    <th>Author</th>
                    <th>Faculty</th>
                    <th>Type</th>
                    <th>Scope</th>
                    {{-- <th>Language</th> --}}
                    {{-- <th>Public</th> --}}
                    <th>DOI</th>
                    {{-- <th>PDF</th> --}}
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingResearch as $research)
                    <tr>
                        <td>{{ Str::limit($research->title, 30) }}</td>
                        <td>{{ Str::limit($research->name, 30) }}</td>
                        <td style="width: 15%;">
                            @foreach($research->pending_authors as $author)
                                @if($author->student_id && $author->student)
                                    {{ $author->student->name }} (student),
                                    @php
                                        $faculty = optional($author->student->department->faculty)->name;
                                    @endphp
                                @endif

                                @if($author->instructor_id && $author->instructor)
                                    {{ $author->instructor->first_name }} {{ $author->instructor->last_name }} (instructor),
                                    @php
                                        $faculty = optional($author->instructor->department->faculty)->name;
                                    @endphp
                                @endif
                            @endforeach
                        </td>
                        <td>{{$faculty}}</td>

                        <td>{{ $research->type->type }}</td>
                        <td>{{$research->scope->name}}</td>
                        {{-- <td>{{ $research->language->name }}</td> --}}
                        <td>
                            @if (!empty($research->doi))
                                <a href="">{{ Str::limit($research->doi, 18) }}</a>
                            @else
                                N/F
                            @endif
                        </td>

                        {{-- <td>
                            @if (!empty($research->pdf))
                                <a href="{{ asset('storage/' . $research->pdf) }}" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #D32F2F; font-size:25px;"></i></a>
                            @else
                                N/F
                            @endif
                        </td> --}}


                        <td>{{ str_replace('-', '/', substr($research->date, 0, 10)) }}</td>
                        <td>
                            <div class="dropdown-container">
                                <button type="button" class="dropdown-toggle" onclick="toggleDropdown(this)" title="Actions">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <div class="dropdown-menu-actions">
                                    <a href="{{ route('pending-research.show', $research->id) }}" title="Show">
                                        <i class="fas fa-eye text-success"></i>Show
                                    </a>
                                    <form action="{{ route('research.approve', $research->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" style="all: unset; padding-right:10px;" title="Approve">
                                            <i class="fas fa-check text-primary"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('research.reject', $research->id) }}" method="POST">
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
        <div class="d-flex mx-3" style="justify-content: center">
            {{-- {{$researches->links()}}  --}}
        </div>
    </div>

@endsection
