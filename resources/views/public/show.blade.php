<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Public Research Show</title>

    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
      rel="stylesheet">

    {{-- Fontawesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body {
            background-color: rgb(224, 220, 220);
            font-family: "Poppins", sans-serif;
        }
    </style>

</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm mt-4 border-0 rounded-4">
                    <div class="card-header bg-white border-0 py-4 px-3 px-md-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                            <h3 class="text-primary fw-semibold mb-0">{{ $research->title }}</h3>
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary rounded-pill">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </div>

                    <div class="card-body px-3 px-md-4 py-4">
                        <dl class="row gy-2">
                            <dt class="col-12 col-md-3 fw-semibold">Name</dt>
                            <dd class="col-12 col-md-9 text-muted">{{ $research->name }}</dd>

                            <dt class="col-12 col-md-3 fw-semibold">Description</dt>
                            <dd class="col-12 col-md-9 text-muted">{{ $research->description }}</dd>

                            <dt class="col-12 col-md-3 fw-semibold">Type</dt>
                            <dd class="col-12 col-md-9">
                                <span class="badge bg-info text-dark">{{ $research->type->type }}</span>
                            </dd>

                            <dt class="col-12 col-md-3 fw-semibold">Scope</dt>
                            <dd class="col-12 col-md-9">{{ $research->scope->name }}</dd>

                            <dt class="col-12 col-md-3 fw-semibold">Language</dt>
                            <dd class="col-12 col-md-9">{{ $research->language->name }}</dd>

                            <dt class="col-12 col-md-3 fw-semibold">Status</dt>
                            <dd class="col-12 col-md-9">
                                <span class="badge {{ $research->is_public ? 'bg-success' : 'bg-danger' }}">
                                    {{ $research->is_public ? 'Public' : 'Private' }}
                                </span>
                            </dd>

                            <dt class="col-12 col-md-3 fw-semibold">Publication Date</dt>

                            <dd class="col-12 col-md-9">{{ str_replace('-', ' / ', substr($research->date, 0, 10)) }}</dd>

                            <dt class="col-12 col-md-3 fw-semibold">Viewers</dt>
                            <dd class="col-12 col-md-9">
                                <i class="fas fa-eye text-primary"></i> {{ $research->views ?? 0 }} {{ Str::plural('view', $research->views ?? 0) }}
                            </dd>

                            <dt class="col-12 col-md-3 fw-semibold">DOI</dt>
                            <dd class="col-12 col-md-9">
                                @if ($research->doi)
                                    <a href="{{ $research->doi }}" target="_blank" class="text-decoration-underline">{{ $research->doi }}</a>
                                @else
                                    <span class="text-muted">N/F</span>
                                @endif
                            </dd>

                            <dt class="col-12 col-md-3 fw-semibold">PDF</dt>
                            <dd class="col-12 col-md-9">
                                @if ($research->pdf)
                                    <a href="{{ asset('storage/'.$research->pdf) }}" target="_blank" class="text-danger">
                                        <i class="fas fa-file-pdf fa-2x"></i>
                                    </a>
                                @else
                                    <span class="text-muted">N/F</span>
                                @endif
                            </dd>

                            <dt class="col-12 col-md-3 fw-semibold">Authors</dt>
                            <dd class="col-12 col-md-9">
                                <ul class="mb-0 ps-3">
                                    @foreach($research->authors as $author)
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
            </div>
        </div>
    </div>
</body>
</html>




