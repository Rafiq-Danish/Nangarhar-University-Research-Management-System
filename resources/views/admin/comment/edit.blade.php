@extends('layout.app')

@section('content')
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
    <div class="container  mt-4">
      {{-- Write commetn section --}}
        <div class="row justify-content-center  my-4">
          <div class="col-lg-12">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            <div class="card">
              <div class="card-header bg-white">
                <div class="d-flex justify-content-between p-1">
                  <h2 id="contact" class="text-center fw-bold" style="margin: 0;">Edit Comment</h2>
                  <a href="{{url()->previous()}}" class="btn btn-secondary btn-sm">Cancel</a>
                </div>
              </div>
              <div class="card-body">
                <form class="contact-form" action="{{ route('comment.update', $comment->id) }}" method="POST">
                  @csrf

                  <div class="row g-3">
                    <div class="col-md-6">
                      <input type="text" name="name" value="{{ $comment->name }}" class="form-control" placeholder="Name" required>
                    </div>
                    <div class="col-md-6">
                      <input type="email" name="email" value="{{ $comment->email }}" class="form-control" placeholder="Email" required>
                    </div>

                    <div class="col-12">
                      <textarea class="form-control" name="comment" rows="5" placeholder="Comment..." required>{{$comment->comment}}</textarea>
                    </div>
                    <div class="col-12 text-center">
                      <button type="submit" class="btn btn-primary btn-lg px-5">
                        Update Comment
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            

          </div>
        </div>
    </div>

@endsection