@extends('layout.app')

@section('content')

    {{-- <div class="card mt-4">
            <div class="card-header bg-white">
                <div class="row">
                    <div class="col-md-6"><h2>{{ $research->title }}</h2></div>
                    <div class="col-md-6" style="text-align: right">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <dl class="row">
                    <dt class="col-md-3">Description</dt>
                    <dd class="col-md-9">{{ $research->description }}</dd>

                    <dt class="col-md-3">Type</dt>
                    <dd class="col-md-9">{{ $research->type->type }}</dd>

                    <dt class="col-md-3">Scope</dt>
                    <dd class="col-md-9">{{ $research->scope->name }}</dd>

                    <dt class="col-md-3">Language</dt>
                    <dd class="col-md-9">{{ $research->language->name }}</dd>

                    <dt class="col-md-3">Status</dt>
                    <dd class="col-md-9">{{ $research->is_public ? 'Public' : 'Private' }}</dd>

                    <dt class="col-md-3">Date</dt>
                    <dd class="col-md-9">{{ $research->date }}</dd>

                    <dt class="col-md-3">DOI</dt>
                    <dd class="col-md-9">
                        @if (!empty($research->doi))
                            <a href="{{ $research->doi }}" target="_blank">{{ $research->doi }}</a>
                        @else
                            N/F
                        @endif
                    </dd>

                    <dt class="col-md-3">PDF</dt>
                    <dd class="col-md-9">
                        @if (!empty($research->pdf))
                            <a href="{{ asset('storage/' . $research->pdf) }}" target="_blank">
                                <i class="fa-solid fa-file-pdf" style="color: #D32F2F; font-size:25px;"></i>
                            </a>
                        @else
                            N/F
                        @endif
                    </dd>

                    <dt class="col-md-3">Authors</dt>
                    <dd class="col-md-9">
                        <ul>
                            @foreach($research->authors as $author)
                                @if($author->student_id && $author->student)
                                    <li>
                                        {{ $author->student->name }} (Student - {{ $author->student->department->name }} / {{ $author->student->department->faculty->name }})
                                    </li>
                                @endif

                                @if($author->instructor_id && $author->instructor)
                                    <li>
                                        {{ $author->instructor->first_name }} {{ $author->instructor->last_name }} (Instructor - {{ $author->instructor->department->name }} / {{ $author->instructor->department->faculty->name }})
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </dd>
                </dl>
                <div style="text-align: right">
                    <a href="{{ route('research.edit', $research->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('research.destroy', $research->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
    </div> --}}

    <div class="card shadow-sm mt-4 border-0 rounded-4">
    <div class="card-header bg-white border-0 py-4 px-4">
        <div class="row d-flex justify-content-between">
            <div class="col-9">
              <h3 class="text-primary fw-semibold mb-0">{{ $research->title }}</h3>
            </div>
            <div class="col-3" style="text-align: end">
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary rounded-pill">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>

        </div>
    </div>

    <div class="card-body px-4 py-4">
        <dl class="row gy-2">
            <dt class="col-md-3 fw-semibold">Name</dt>
            <dd class="col-md-9 text-muted">{{ $research->name }}</dd>

            <dt class="col-md-3 fw-semibold">Description</dt>
            <dd class="col-md-9 text-muted">{{ $research->description }}</dd>

            <dt class="col-md-3 fw-semibold">Type</dt>
            <dd class="col-md-9">
                <span class="badge bg-info text-dark">{{ $research->type->type }}</span>
            </dd>

            <dt class="col-md-3 fw-semibold">Scope</dt>
            <dd class="col-md-9">{{ $research->scope->name }}</dd>

            <dt class="col-md-3 fw-semibold">Language</dt>
            <dd class="col-md-9">{{ $research->language->name }}</dd>

            <dt class="col-md-3 fw-semibold">Status</dt>
            <dd class="col-md-9">
                <span class="badge {{ $research->is_public ? 'bg-success' : 'bg-danger' }}">
                    {{ $research->is_public ? 'Public' : 'Private' }}
                </span>
            </dd>

            <dt class="col-md-3 fw-semibold">Publication Date</dt>
            <dd class="col-md-9">{{ str_replace('-', ' / ', substr($research->date, 0, 10)) }}</dd>

            <dt class="col-md-3 fw-semibold">Viewers</dt>
            <dd class="col-md-9">
                <i class="fas fa-eye text-primary"></i> {{ $research->views ?? 0 }} {{ Str::plural('view', $research->views ?? 0) }}
            </dd>

            <dt class="col-md-3 fw-semibold">DOI</dt>
            <dd class="col-md-9">
                @if ($research->doi)
                    <a href="{{ $research->doi }}" target="_blank" class="text-decoration-underline">{{ $research->doi }}</a>
                @else
                    <span class="text-muted">N/F</span>
                @endif
            </dd>

            <dt class="col-md-3 fw-semibold">PDF</dt>
            <dd class="col-md-9">
                @if ($research->pdf)
                    <a href="{{ asset('storage/'.$research->pdf) }}" target="_blank" class="text-danger">
                        <i class="fas fa-file-pdf fa-2x"></i>
                    </a>
                @else
                    <span class="text-muted">N/F</span>
                @endif
            </dd>

            <dt class="col-md-3 fw-semibold">Authors</dt>
            <dd class="col-md-9">
                <ul class="mb-0">
                    @foreach($research->pending_authors as $author)
                        @if($author->student_id && $author->student)
                            <li>
                                <i class="fas fa-user-graduate text-primary me-1" style="font-size: 18px"></i>
                                {{ $author->student->name }}
                                <small class="text-muted">(Student - {{ $author->student->department->name }} / {{ $author->student->department->faculty->name }})</small>
                            </li>
                        @endif
                        @if($author->instructor_id && $author->instructor)
                            <li>
                                <i class="fas fa-chalkboard-teacher text-info me-1" style="font-size: 18px"></i>
                                {{ $author->instructor->first_name }} {{ $author->instructor->last_name }}
                                <small class="text-muted">(Instructor - {{ $author->instructor->department->name }} / {{ $author->instructor->department->faculty->name }})</small>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </dd>
        </dl>
    </div>
</div>


@endsection
