@extends('layout.app')

@section('content')

    <div class="card mt-3">
        <table class="table text-center table-bordered">

            <div class="row py-3 px-2">
                <div class="col-md-6">
                    <h3>{{$instructor->first_name . ' ' . $instructor->last_name}} Profile</h3>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
            <tbody>
                <tr>
                    <td>ID</td>
                    <td>{{$instructor->id}}</td>
                </tr>

                <tr>
                    <td>Image</td>
                    <td>
                        @if (!empty($instructor->picture))
                            <img class="rounded" src="{{asset('storage/' . $instructor->picture)}}" alt="Instructor Picture" width="150">
                        @else
                            <p>No picture uploaded.</p>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td>Name</td>
                    <td>{{$instructor->first_name . ' ' . $instructor->last_name}}</td>
                </tr>

                <tr>
                    <td>Bio</td>
                    <td>{{$instructor->biography}}</td>
                </tr>

                <tr>
                    <td>Father`s Name</td>
                    <td>{{$instructor->father_name}}</td>
                </tr>

                <tr>
                    <td>Date Of Birth</td>
                    <td>{{$instructor->date_of_birth}}</td>
                </tr>

                <tr>
                    <td>Contact</td>
                    <td>{{$instructor->contact}}</td>
                </tr>

                <tr>
                    <td>Faculty</td>
                    <td>{{ $instructor->faculty->name ?? '' }}</td>
                </tr>

                <tr>
                    <td>Department</td>
                    <td>{{$instructor->department->name}}</td>
                </tr>

                <tr>
                    <td>Designation</td>
                    <td>{{ $instructor->designation->designation ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <td>Qualification</td>
                    <td>{{ $instructor->qualification->qualification ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <td>Email</td>
                    <td>{{$instructor->user->email}}</td>
                </tr>

                <tr>
                    <td>ORCID</td>
                    <td>{{$instructor->orcid}}</td>
                </tr>

                <tr>
                    <td>Google Scholar Profile</td>
                    <td>{{$instructor->google_scholar}}</td>
                </tr>

                <tr>
                    <td>Research Gate Profile</td>
                    <td>{{$instructor->researchgate}}</td>
                </tr>

                <tr>
                    <td>Issue Date</td>
                    <td>{{$instructor->created_at}}</td>
                </tr>

            </tbody>
        </table>

        <div class="row justify-content-end p-2">
            <div class="col-md-6">
                <a href="{{ route('instructors.edit', $instructor->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('instructors.destroy', $instructor->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete Permenetly</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Instructor researches -->
    <div class="card mt-4">
        <div class="card-header">
            <h4>{{$instructor->first_name . ' ' . $instructor->last_name}} Researches ({{ $instructor->authoredResearches->count() }})</h4>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th>Scope</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instructor->authoredResearches as $key => $research)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $research->title }}</td>
                            <td>{{ $research->name }}</td>
                            <td>{{ Str::limit($research->description, 40) }}</td>
                            <td>{{ $research->type->type ?? '' }}</td>
                            <td>{{ $research->scope->name ?? '' }}</td>
                            <td>{{ explode('-', $research->date)[0] ?? '' }}</td>
                            <td>
                                <div class="dropdown-container">
                                    <button type="button" class="dropdown-toggle" onclick="toggleDropdown(this)" title="Actions">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu-actions">
                                        <a href="{{ route('research.show', $research->id) }}" title="Show">
                                            <i class="fas fa-eye text-success"></i>Show
                                        </a>
                                        <a href="{{ route('research.edit', $research->id) }}" title="Edit">
                                            <i class="fas fa-edit text-warning me-1"></i> Edit
                                        </a>
                                        <form action="{{ route('research.destroy', $research->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="all: unset; padding-right:29px;" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash-alt text-danger me-1"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                No research found for this instructor
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
