@extends('layout.app')

@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background-color: #f4f4f4;
            font-family: "Poppins", sans-serif;
        }
        /* Contact Form */
        .contact-form .form-control {
          border-radius: 10px;
          padding: 1rem;
          border: 2px solid #e0e0e0;
        }

        .contact-form .form-control:focus {
          border-color: var(--primary-blue);
          box-shadow: 0 0 8px rgba(0, 51, 102, 0.2);
        }

    </style>

    {{-- Comment List --}}
    <div class="container  mt-4">
      <div class="row justify-content-center">
          <div class="col-lg-12">
                @if(session('success'))
                <div class="alert mt-3 alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
              <div class="row">
                  <div class="col-12">

                    <div class="card">
                      <div class="card-header bg-white">
                        <!-- Heading with comment icon -->
                        <div class="d-flex justify-content-between p-2">
                            <h2 class="fw-bold" style="margin: 0;">
                                <i class="fas fa-comment-dots text-info me-2"></i>
                                All Comments - {{ $commentsCount }}
                            </h2>
                            <a href="{{ back() }}" class="btn btn-secondary py-1">Back</a>
                            <a href="#contact" class="btn btn-outline-info">
                                <i class="fas fa-pen me-1 py-1"></i> Write Comment
                            </a>
                        </div>
                      </div>
                      <div class="card-body">
                        <!-- Comment list -->
                        {{-- @foreach ($research->comments as $comment)
                            <div class="card shadow-sm mb-3">
                                <div class="card-body d-flex">
                                    <div class="me-3">
                                        <i class="fa fa-user-circle fa-2x text-primary"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">
                                            <strong>{{ $comment->name }}</strong>
                                            <small class="text-muted ms-2">({{ $comment->email }})</small>
                                        </h6>
                                        <p class="mb-1">
                                            <i class="fas fa-comment text-secondary me-1"></i>
                                            {{ $comment->comment }}
                                        </p>
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i>
                                            Posted {{ $comment->created_at->diffForHumans() }}
                                        </small>
                                        @if (Auth::check())
                                          @if (Auth::user()->role_id == 1)
                                            <div style="text-align: end;">
                                              <a href="{{route('comment.edit', $comment->id)}}" class="btn btn-warning btn-sm mx-1">Edit</a>
                                              <form action="{{ route('comment.destroy', $comment->id) }}" method="POST" class="d-inline">
                                                  @csrf
                                                  <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                              </form>
                                            </div>
                                          @endif
                                        @endif
                                    </div>
                                </div>

                            </div>
                        @endforeach --}}

                          @foreach ($research->comments as $comment)
                              <div class="card shadow-sm mb-3">
                                  <div class="card-body d-flex">
                                      <div class="me-3">
                                          <i class="fa fa-user-circle fa-2x text-primary"></i>
                                      </div>
                                      <div class="flex-grow-1 d-flex flex-column">
                                          <div>
                                              <h6 class="mb-1">
                                                  <strong>{{ $comment->name }}</strong>
                                                  <small class="text-muted ms-2">({{ $comment->email }})</small>
                                              </h6>
                                              <p class="mb-1">
                                                  <i class="fas fa-comment text-secondary me-1"></i>
                                                  {{ $comment->comment }}
                                              </p>
                                              <small class="text-muted">
                                                  <i class="far fa-clock me-1"></i>
                                                  Posted {{ $comment->created_at->diffForHumans() }}
                                              </small>
                                          </div>

                                          @if (Auth::check() && Auth::user()->role_id == 1)
                                              <div class="mt-auto text-end">
                                                  <a href="{{ route('comment.edit', $comment->id) }}" class="btn btn-warning btn-sm mx-1">Edit</a>
                                                  <form action="{{ route('comment.destroy', $comment->id) }}" method="POST" class="d-inline">
                                                      @csrf
                                                      @method('DELETE')
                                                      <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                  </form>
                                              </div>
                                          @endif
                                      </div>
                                  </div>
                              </div>
                          @endforeach

                      </div>
                    </div>
                  </div>
              </div>
          </div>
      </div>

      {{-- Write commetn section --}}
        <div class="row justify-content-center  my-3">
          <div class="col-lg-12">
                @if(session('send'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('send') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            <div class="card">
              <div class="card-header bg-white">
                <h2 id="contact" class="text-center fw-bold">Your Comment</h2>
              </div>
              <div class="card-body">
                <form class="contact-form" action="{{ route('comment.store', $research->id) }}" method="POST">
                  @csrf

                  <div class="row g-3">
                    <div class="col-md-6">
                      <input type="text" name="name" class="form-control" placeholder="Name" required>
                    </div>
                    <div class="col-md-6">
                      <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>

                    <div class="col-12">
                      <textarea class="form-control" name="comment" rows="5" placeholder="Comment..." required></textarea>
                    </div>
                    <div class="col-12 text-center">
                      <button type="submit" class="btn btn-primary btn-lg px-5">
                        Post Comment
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>


          </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@endsection
