@extends('layout.app')

@section('content')

    <div class="card my-3">
        <table class="table text-center table-bordered">

            <div class="row py-3 px-3">
                <div class="col-md-6">
                    <h3>{{$student->name}} Profile</h3>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
            <tbody>
                <tr>
                    <td width="30%">ID</td>
                    <td>{{$student->id}}</td>
                </tr>

                <tr>
                    <td width="30%">Image</td>
                    <td>
                        @if (!empty($student->picture))
                            <img class="rounded" src="{{asset('storage/' . $student->picture)}}" alt="Student Picture" width="150">
                        @else
                            <p>No picture uploaded.</p>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td width="30%">Name</td>
                    <td>{{$student->name}}</td>
                </tr>

                <tr>
                    <td width="30%">Father`s Name</td>
                    <td>{{$student->father_name}}</td>
                </tr>

                <tr>
                    <td width="30%">Contact</td>
                    <td>{{$student->contact}}</td>
                </tr>

                <tr>
                    <td width="30%">Faculty</td>
                    <td>{{$student->faculty_name}}</td>
                </tr>

                <tr>
                    <td width="30%">Department</td>
                    <td>{{$student->department_name}}</td>
                </tr>

                @if($student->is_graduated == 0)
                    <tr>
                        <td width="30%">Current Semester</td>
                        <td>{{ $student->current_semester }} Semester</td>
                    </tr>
                    <tr>
                        <td width="30%">Current Date</td>
                        <td>{{ \Carbon\Carbon::now()->format('Y-m-d') }}</td> {{-- Today's Date --}}
                    </tr>
                @else
                    <tr>
                        <td width="30%">Graduated Year</td>
                        <td>{{ $student->graduation_year }}</td>
                    </tr>
                @endif

                <tr>
                    <td width="30%">Email</td>
                    <td>{{$student->email}}</td>
                </tr>

                <tr>
                    <td width="30%">Issue Date</td>
                    <td>{{$student->created_at}}</td>
                </tr>

            </tbody>
        </table>

        <div class="row justify-content-end p-2">
            <div class="col-md-6">
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete Permenetly</button>
                </form>
            </div>
        </div>
    </div>

@endsection
