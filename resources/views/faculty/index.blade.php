@extends('layout.app')

@section('content')

    <style>
        .dropdown-container {
            position: relative;
            display: inline-block;
        }

        .dropdown-toggle {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background: none !important;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
        }

        .dropdown-toggle::after {
            content: none !important;
            display: none !important;
        }



        .dropdown-menu-actions {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #fff;
            min-width: 120px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 100;
            padding: 5px 0;
            border-radius: 6px;
        }

        .dropdown-container.show .dropdown-menu-actions {
            display: block;
        }

        .dropdown-menu-actions form,
        .dropdown-menu-actions a {
            display: block;
            padding: 6px 15px;
            text-decoration: none;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            font-size: 14px;
            color: #333;
        }

        .dropdown-menu-actions a:hover,
        .dropdown-menu-actions form:hover {
            background-color: #f1f1f1;
        }

        .dropdown-menu-actions i {
            margin-right: 8px;
        }

    </style>

    @if(session('success'))
        <div class="alert mt-4 alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Search Section --}}
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white border-bottom py-2 px-3">
            <h5 class="mb-0 text-primary fw-semibold">🔍 Search Faculty</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" value="{{ Request::get('name') }}" name="name" placeholder="Faculty name">
                    </div>

                    <div class="form-group col-md-3">
                        <button type="submit" style="margin-top: 23px;" class="btn btn-primary">Search</button>
                        <a href="{{ route('faculties.index')}}" style="margin-top: 23px;" class="btn btn-success">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- List Section --}}
    <div class="card mt-3 p-2 pb-0 mb-2">
        <div class="card-header bg-white" style="padding: 0;">
            <div class="row">
                <div class="col-md-10">
                    <h3>Faculties - {{$totalFaculties}}</h3>
                </div>

                <div class="col-md-2 text-end">
                    <a href="{{ route('faculties.create') }}" class="btn btn-primary">Add Faculty</a>
                </div>
            </div>
        </div>

        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>Faculty ID</th>
                    <th>Faculty Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($faculties as $faculty)
                    <tr>
                        <td>{{ $faculty->id }}</td>
                        <td>{{ $faculty->name }}</td>
                        {{-- Empty cell for action buttons to position absolutely --}}
                        <td>
                            <div class="dropdown-container">
                                <button type="button" class="dropdown-toggle" onclick="toggleDropdown(this)" title="Actions">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>

                                <div class="dropdown-menu-actions">
                                    <a href="{{ route('faculties.edit', $faculty->id) }}" title="Edit">
                                        <i class="fas fa-edit text-warning me-1"></i> Edit
                                    </a>
                                    {{-- <form action="{{ route('faculties.destroy', $faculty->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="all: unset; padding-right:29px;" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash-alt text-danger me-1"></i> Delete
                                        </button>
                                    </form> --}}
                                    <button type="button"
                                        class="dropdown-item ps-3 d-flex align-items-center text-danger open-delete-modal"
                                        data-url="{{ route('faculties.destroy', $faculty->id) }}"
                                        style="background: none; border: none; width: 100%; text-align: left;"
                                        title="Delete">
                                        <i class="fas fa-trash-alt me-2"></i>
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex mx-3 justify-content-center">
            {{$faculties->links()}}
        </div>
    </div>

<script>
    function toggleDropdown(button) {
        // Close other dropdowns
        document.querySelectorAll('.dropdown-container').forEach(container => {
            if (container !== button.parentElement) {
                container.classList.remove('show');
            }
        });

        // Toggle current
        const container = button.parentElement;
        container.classList.toggle('show');
    }

    // Optional: Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.dropdown-container')) {
            document.querySelectorAll('.dropdown-container').forEach(container => {
                container.classList.remove('show');
            });
        }
    });
</script>
@endsection

