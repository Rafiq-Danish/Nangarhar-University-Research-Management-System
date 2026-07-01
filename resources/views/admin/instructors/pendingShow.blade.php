@extends('layout.app')

@section('content')

    <div class="card my-3">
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
                    <td width="30%">ID</td>
                    <td>{{$instructor->id}}</td>
                </tr>

                <tr>
                    <td width="30%">Image</td>
                    <td>
                        @if (!empty($instructor->picture))
                            <img class="rounded" src="{{asset('storage/' . $instructor->picture)}}" alt="Instructor Picture" width="150">
                        @else
                            <p>No picture uploaded.</p>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td width="30%">Name</td>
                    <td>{{$instructor->first_name . ' ' . $instructor->last_name}}</td>
                </tr>

                <tr>
                    <td width="30%">Bio</td>
                    <td>{{$instructor->biography}}</td>
                </tr>

                <tr>
                    <td width="30%">Father`s Name</td>
                    <td>{{$instructor->fname}}</td>
                </tr>

                <tr>
                    <td width="30%">Date Of Birth</td>
                    <td>{{$instructor->date_of_birth}}</td>
                </tr>

                <tr>
                    <td width="30%">Contact</td>
                    <td>{{$instructor->contact}}</td>
                </tr>

                <tr>
                    <td width="30%">Faculty</td>
                    <td>{{$instructor->faculty_name}}</td>
                </tr>

                <tr>
                    <td width="30%">Department</td>
                    <td>{{$instructor->department_name}}</td>
                </tr>

                <tr>
                    <td width="30%">Designation</td>
                    <td>{{$instructor->designation}}</td>
                </tr>

                <tr>
                    <td width="30%">Qualification</td>
                    <td>{{$instructor->qualification}}</td>
                </tr>

                <tr>
                    <td width="30%">Email</td>
                    <td>{{$instructor->email}}</td>
                </tr>

                <tr>
                    <td width="30%">ORCID</td>
                    <td>{{$instructor->orcid}}</td>
                </tr>

                <tr>
                    <td width="30%">Google Scholar Profile</td>
                    <td>{{$instructor->google_scholar}}</td>
                </tr>

                <tr>
                    <td width="30%">ResearchGate Profile</td>
                    <td>{{$instructor->researchgate}}</td>
                </tr>

                <tr>
                    <td width="30%">Issue Date</td>
                    <td>{{$instructor->created_at}}</td>
                </tr>

            </tbody>
        </table>
        <div class="row pb-3">
            <div class="col-12 d-flex">
                <form class="ms-auto"  action="{{ route('admin.approve', $instructor->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">Approve</button>
                </form>

                <form class="px-3" action="{{ route('admin.reject', $instructor->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                </form>
            </div>
        </div>
    </div>

@endsection
