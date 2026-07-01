@extends('layout.app')


@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
        <div class="alert alert-success alert-dismissible fade show mt-3">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mt-4 p-2">
        <div class="card-header bg-white" style="padding: 0;">
            <div class="row">
                <div class="col-md-6">
                    <h3>Contact Messages</h3>
                </div>
            </div>
        </div>
        @if($messages->count())
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Sent At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $index => $message)
                        <tr>
                            <td>{{ $messages->firstItem() + $index }}</td>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ Str::limit($message->message, 20) }}</td>
                            <td>
                                @if ($message->is_read)
                                    Read
                                @else
                                    <span class="card-badge col-3 mt-2" style="background: #fcaf45; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem;">Unread</span>
                                @endif
                            </td>
                            <td>{{ $message->created_at->format('Y-m-d H:i') }}</td>

                            <td>
                                <div class="dropdown-container">
                                    <button type="button" class="dropdown-toggle" onclick="toggleDropdown(this)" title="Actions">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu-actions">
                                        <a href="{{ route('message.read', $message->id) }}">
                                            <i class="fas fa-eye text-success"></i> Read
                                        </a>
                                        <form action="{{ route('message.delete', $message->id) }}" method="GET" onsubmit="return confirm('Are you sure?')" style="cursor: pointer;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="all: unset; padding-right:25px;">
                                                <i class="fas fa-trash-alt text-danger"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>

                            {{-- Or you can remove this <td> and place the action buttons inside the <tr> with absolute positioning --}}
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex mx-3" style="justify-content: center">
                {{ $messages->links() }} {{-- pagination --}}
            </div>
        @else
            <p>No messages found.</p>
        @endif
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


