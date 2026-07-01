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

    @if($pendings->count())
        <div class="card mb-3 mt-4 shadow-sm">
            <div class="card-header p-3 bg-white d-flex justify-content-between align-items-center">
                <strong style="color: #003366; font-size:1.5rem;">
                    {{ $pendings->count() }} instructor {{ $pendings->count() > 1 ? 's have' : '' }} requested your approval to join the system.
                </strong>
                    <span class="badge bg-warning text-dark">{{ $pendings->count() }} Pending</span>
            </div>

                <table class="table table-sm table-hover text-center table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Faculty</th>
                            <th>Department</th>
                            <th>Qulification</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendings as $pending)
                            <tr>
                                <td>
                                    @if (!empty($pending->picture))
                                        <img class="rounded" src="{{asset('storage/'. $pending->picture)}}" alt="User Picture" width="60">
                                    @else
                                        <p>No picture uploaded.</p>
                                    @endif
                                </td>
                                <td>{{ ($pending->first_name . ' ' . $pending->last_name) }}</td>
                                <td>{{ $pending->faculty_name ?? 'N/A' }}</td>
                                <td>{{ $pending->department_name ?? 'N/A' }}</td>
                                <td>{{ $pending->qualification ?? 'N/A' }}</td>
                                <td>
                                    <div class="dropdown-container">
                                        <button type="button" class="dropdown-toggle" onclick="toggleDropdown(this)" title="Actions">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <div class="dropdown-menu-actions">
                                            <a href="{{ route('instructor.show', $pending->id) }}" title="Show">
                                                <i class="fas fa-eye text-success"></i> Show
                                            </a>
                                            <form action="{{ route('admin.approve', $pending->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" style="all: unset; padding-right:10px;" title="Approve">
                                                    <i class="fas fa-check text-primary"></i> Approve
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.reject', $pending->id) }}" method="POST">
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


            <div class="row">
                <div class="col-12 text-end px-4 py-2">
                    <a href="{{ route('instructors.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </div>
    @endif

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
