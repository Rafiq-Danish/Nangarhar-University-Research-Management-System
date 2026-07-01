{{-- Nabar section --}}
<nav>
  <div class="dashboard-header">
      <!-- Hamburger Menu Button -->
      <button class="hamburger bg-white nav-item" onclick="toggleSidebar()">☰</button>
      @if (Auth::user()->role_id == 1)
        Welcome to Admin Dashboard
      @elseif (Auth::user()->role_id == 2)
        Welcome to Instructor Dashboard
      @elseif (Auth::user()->role_id == 3)
        Welcome to Student Dashboard
      @endif
  </div>
</nav>

<nav class="sidebar">
    <div class="mx-2 mb-2">
        @if (Auth::check())
            @php $user = Auth::user(); @endphp

            @if ($user->role_id == 1)
                <img src="{{ asset('images/admin-picture.jpg') }}" alt="Admin" class="rounded-circle mx-1" width="50" height="50">
                <b class="mt-1">Admin</b>
            @elseif ($user->role_id == 2 && $user->instructor)
                <a href="{{ route('instructors.show', $user->instructor->id) }}">
                    <img src="{{ $user->instructor->picture ? asset('storage/' . $user->instructor->picture) : asset('images/default-instructor.jpg') }}" alt="{{ $user->instructor->first_name . ' ' . $user->instructor->last_name }}" class="rounded-circle mx-1" width="50" height="50">
                </a>
                <b class="mt-1">{{ $user->instructor->first_name . ' ' . $user->instructor->last_name }}</b>
            @elseif ($user->role_id == 3 && $user->student)
                <a href="{{ route('students.show', $user->student->id) }}">
                    <img src="{{ $user->student->picture ? asset('storage/' . $user->student->picture) : asset('images/default-student.jpg') }}" alt="{{ $user->student->name }}" class="rounded-circle mx-1" width="50" height="50">
                </a>
                <b class="mt-1">{{ $user->student->name }}</b>
            @endif
        @endif
    </div>

    <span class="sidebar-content">

    @if (Auth::check())
        @if ($user->role_id == 1)
            <a href="/admin/dashboard"><i class="bi bi-house-door me-2"></i>Home</a>
            <a href="/admin/contact-messages" class="d-flex justify-content-between align-items-center">
                <span><i class="bi bi-envelope me-2"></i>Message</span>
                @if ($newcount > 0)
                    <span class="badge bg-danger rounded-pill">{{ $newcount }}</span>
                @endif
            </a>
            <a href="{{ route('faculties.index') }}"><i class="bi bi-building me-2"></i>Faculties</a>
            <a href="{{ route('departments.index') }}"><i class="bi bi-diagram-3 me-2"></i>Departments</a>
            {{-- <a href="{{ route('hmis.index') }}"><i class="bi bi-upc-scan me-2"></i> HMIS
            </a> --}}
            <a href="{{ route('instructors.index') }}" class="d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-badge me-2"></i>Instructor</span>
                @if ($pendingInstructorCount > 0)
                    <span class="badge bg-danger rounded-pill">{{ $pendingInstructorCount }}</span>
                @endif
            </a>
            <a href="{{ route('students.index') }}" class="d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people me-2"></i>Student</span>
                @if ($pendingStudentCount > 0)
                    <span class="badge bg-danger rounded-pill">{{ $pendingStudentCount }}</span>
                @endif
            </a>
            <a href="{{ url('/admin/settings') }}"><i class="bi bi-gear me-2"></i>Setting</a>

            <a href="{{ route('pending-research.view') }}" class="d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people me-2"></i>Pending</span>
                @if ($pendingResearchCount > 0)
                    <span class="badge bg-danger rounded-pill">{{ $pendingResearchCount }}</span>
                @endif
            </a>

        @elseif ($user->role_id == 2)
            <a href="/instructor/dashboard"><i class="bi bi-house-door me-2"></i>Home</a>
            <a href="{{ url('/instructor/settings') }}"><i class="bi bi-gear me-2"></i>Setting</a>
        @elseif ($user->role_id == 3)
            <a href="/student/dashboard"><i class="bi bi-house-door me-2"></i>Home</a>
            <a href="{{ url('/student/settings') }}"><i class="bi bi-gear me-2"></i>Setting</a>
        @endif
    @endif

    <a href="{{ route('research.index') }}"><i class="bi bi-journal-text me-2"></i>@if (Auth::user()->role_id == 1)Report @else Research @endif</a>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn d-flex align-items-center">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </button>
    </form>
  </span>
</nav>
