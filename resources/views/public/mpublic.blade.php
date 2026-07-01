<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta
      name="description"
      content="University Research Department - Leading innovative research solutions"
    />
    <meta
      name="keywords"
      content="research, university, innovation, science, academia"
    />
    <title>NURD</title>

    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
      rel="stylesheet">
    <!-- Google Fonts -->
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
      rel="stylesheet">

    {{-- Fontawsome link --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <style>
        :root {
          --primary-blue: #003366;
          --accent-orange: #fcaf45;
          --dark-bg: #111;
        }

        body {
          font-family: "Poppins", sans-serif;
          scroll-behavior: smooth;
          padding-top: 80px; /* Header height compensation */
        }

        /* Header Styles */
        .navbar {
          background: var(--primary-blue) !important;
          padding: 0.8rem 0;
          box-shadow: 0 2px 15px rgba(0, 0, 0, 0.2);
          position: fixed;
          top: 0;
          width: 100%;
          z-index: 1000;
        }

        .navbar-brand {
          font-weight: 700;
          font-size: 1.5rem;
          color: white !important;
        }

        .nav-link {
          color: white !important;
          font-weight: 500;
          margin: 0 1rem;
          transition: all 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
          color: var(--accent-orange) !important;
        }

        /* Carousel Adjustments */
        #home .carousel-item {
          height: calc(100vh - 80px); /* Full viewport minus header height */
          min-height: 600px;
        }

        .carousel-image {
          object-fit: cover;
          height: 100%;
          width: 100%;
          filter: brightness(0.7);
        }

        .carousel-caption {
          top: 50%;
          transform: translateY(-50%);
        }

        /* Research Cards */
        .research-card {
          border: none;
          border-radius: 15px;
          box-shadow: 0 3px 4px rgba(0, 0, 0, 0.15);
          overflow: hidden;
          transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
          height: 100%;
        }

        .research-card:hover {
          transform: translateY(-10px);
          box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .card-badge {
          background: var(--accent-orange);
          color: white;
          padding: 5px 15px;
          border-radius: 20px;
          font-size: 0.9rem;
          margin-left: auto;
          margin-right: 5px;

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

        /* Responsive Adjustments */
        @media (max-width: 768px) {
          .navbar-nav {
            margin-top: 1rem;
          }

          .carousel-caption h1 {
            font-size: 1.8rem;
          }

          .carousel-caption .btn {
            margin-bottom: 0.5rem;
          }
        }
  </style>

  </head>
  <body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">ResearchHub</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#mainNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" href="#home">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#research">Research</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#about">About</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#contact">Contact</a>
            </li>
            <li class="nav-item ms-2 mt-2 mb-3 m-lg-0">
              <a href="{{route('login')}}" class="btn btn-outline-light">Sign In</a>
            </li>
            <li class="nav-item ms-2">
              <a href="{{route('register')}}" class="btn btn-outline-light">Sign Up</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    @if (session('account_deleted'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('account_deleted') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Hero Carousel -->
    <section id="home">
      <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img
              src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d"
              class="carousel-image"
              alt="Research lab"
            />
            <div class="carousel-caption text-center">
              <h1 class="display-4 mb-4 fw-bold">
                Nangarhar University ResearchHub
              </h1>
              <p class="lead mb-5">
                Advancing Knowledge Through Interdisciplinary Collaboration
              </p>
              <div class="d-grid gap-2 d-md-block">
                <a href="{{route('public.research')}}" class="btn btn-warning btn-lg px-5">
                  Explore
                </a>

                <a
                  href="{{route('register')}}"
                  class="btn btn-outline-light btn-lg px-5 ms-md-2">
                  Get Start
                </a>
              </div>
            </div>
          </div>
          <!-- Add more carousel items -->
        </div>
      </div>
    </section>

    <!-- Research Section -->
    <section id="research" class="py-5 my-2" style="background-color: rgb(224, 220, 220);">
          <div class="container">
            <h2 class="text-center mb-3 fw-bold">Featured Research</h2>
            <hr class="gray">
          {{-- Domestic research --}}
        <div class="row g-3">
            <h3><b>National Research</b></h3>
            @foreach ($domesticResearch as $research)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card research-card h-100 shadow-sm border-0 rounded-4 position-relative">
                        <!-- New Badge -->
                        <span class="position-absolute top-0 end-0 badge bg-warning rounded-start px-3 py-2 mt-2 me-2 z-2">
                            New
                        </span>

                        <!-- Card Body with padding to push content down -->
                        <div class="card-body d-flex flex-column pt-5 pe-4">
                            <!-- Title -->
                            <h5 class="card-title fw-semibold text-primary">
                                {{ Str::limit($research->title, 60) }}
                            </h5>

                            <!-- Description -->
                            <p class="card-text text-muted small mb-3">
                                {{ Str::limit($research->description, 100) }}
                            </p>

                            <!-- Type -->
                            <p class="mb-2">
                                <span class="badge bg-info text-dark">{{ $research->type->type }}</span>
                            </p>

                            <!-- Authors -->
                            <div class="mb-3">
                                <small class="text-muted fw-bold">Authors:</small><br>
                                @foreach($research->authors as $author)
                                    @if($author->student_id && $author->student)
                                        <span class="text-muted small">{{ $author->student->name }}</span>,
                                    @endif
                                    @if($author->instructor_id && $author->instructor)
                                        <span class="text-muted small">{{ $author->instructor->first_name }} {{ $author->instructor->last_name }}</span>,
                                    @endif
                                @endforeach
                            </div>

                            <!-- Action Buttons -->
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <a href="{{ route('public.research.show', $research->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="fas fa-eye me-1"></i> View
                                    <span class="badge bg-primary ms-2">{{ $research->views }}</span>
                                </a>

                                <a href="{{ route('comment.index', $research->id) }}" class="text-muted position-relative">
                                    <i class="far fa-comment fa-lg" style="font-size: 28px;"></i>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $research->comments->count() }}
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

              <!-- Add more research cards -->
        </div>
        <div class="mt-2" style="text-align: end"><a href="{{route('public.domestic')}}" class="btn btn-warning">See More</a></div>

            {{-- International research --}}
          <hr class="my-4" style="background-color: white;">
          <div class="row g-3">
                <h3><b>International Research</b></h3>
                @foreach ($internationalResearch as $research)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card research-card h-100 shadow-sm border-0 rounded-4 position-relative">

                            <!-- New Badge -->
                            <span class="position-absolute top-0 end-0 badge bg-warning rounded-start px-3 py-2 mt-2 me-2 z-2">
                                New
                            </span>

                            <!-- Card Body with padding to push content down -->
                            <div class="card-body d-flex flex-column pt-5 pe-4">
                                <!-- Title -->
                                <h5 class="card-title fw-semibold text-primary">
                                    {{ Str::limit($research->title, 60) }}
                                </h5>

                                <!-- Description -->
                                <p class="card-text text-muted small mb-3">
                                    {{ Str::limit($research->description, 100) }}
                                </p>

                                <!-- Type -->
                                <p class="mb-2">
                                    <span class="badge bg-info text-dark">{{ $research->type->type }}</span>
                                </p>

                                <!-- Authors -->
                                <div class="mb-3">
                                    <small class="text-muted fw-bold">Authors:</small><br>
                                    @foreach($research->authors as $author)
                                        @if($author->student_id && $author->student)
                                            <span class="text-muted small">{{ $author->student->name }}</span>,
                                        @endif
                                        @if($author->instructor_id && $author->instructor)
                                            <span class="text-muted small">{{ $author->instructor->first_name }} {{ $author->instructor->last_name }}</span>,
                                        @endif
                                    @endforeach
                                </div>

                                <!-- Action Buttons -->
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <a href="{{ route('public.research.show', $research->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                        <i class="fas fa-eye me-1"></i> View
                                        <span class="badge bg-primary ms-2">{{ $research->views }}</span>
                                    </a>

                                    <a href="{{ route('comment.index', $research->id) }}" class="text-muted position-relative">
                                        <i class="far fa-comment fa-lg" style="font-size: 28px;"></i>
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $research->comments->count() }}
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
              <!-- Add more research cards -->
          </div>
          <div class="mt-2" style="text-align: end"><a href="{{route('public.international')}}" class="btn btn-warning">See More</a></div>
          </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5 bg-light">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <h2 class="fw-bold mb-4">About Our Department</h2>
            <p class="lead">
              Driving innovation through collaborative research since 1995
            </p>
            <p>
              We foster interdisciplinary collaboration between researchers,
              industry partners, and academic institutions to solve global
              challenges.
            </p>
            <ul class="list-unstyled">
              <li class="mb-3">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                150+ Published Papers
              </li>
              <li class="mb-3">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                $10M+ Research Funding
              </li>
              <li class="mb-3">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                50+ International Collaborations
              </li>
            </ul>
          </div>
          <div class="col-lg-6">
            <img
              src="https://images.unsplash.com/photo-1531058020387-3be344556be6"
              class="img-fluid rounded-3"
              alt="Research team"
            />
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <h2 class="text-center fw-bold mb-5">Contact Our Team</h2>
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            <form class="contact-form" action="{{ route('contact.send') }}" method="POST">
              @csrf

              <div class="row g-3">
                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Name" required>
                </div>
                <div class="col-md-6">
                  <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>

                <div class="col-12">
                  <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
                </div>
                <div class="col-12 text-center">
                  <button type="submit" class="btn btn-primary btn-lg px-5">
                    Send Message
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
      <div class="container">
        <div class="row g-4">
          <div class="col-md-4">
            <a href="{{url('/')}}" style="text-decoration: none; color:white;"><h5>ResearchHub</h5></a>
            <p class="text-white">
              Advancing knowledge through innovative research solutions.
            </p>
          </div>
          <div class="col-md-4">
            <h5>Quick Links</h5>
            <ul class="list-unstyled">
              <li>
                <a href="#home" class="text-white text-decoration-none">Home</a>
              </li>
              <li>
                <a href="#research" class="text-white text-decoration-none"
                  >Research</a
                >
              </li>
              <li>
                <a href="#about" class="text-white text-decoration-none"
                  >About</a
                >
              </li>
            </ul>
          </div>
          <div class="col-md-4">
            <h5>Connect</h5>
            <div class="social-links" style="font-size: 19px;">
              <a href="#" class="text-white me-3"
                ><i class="bi bi-twitter"></i
              ></a>
              <a href="#" class="text-white me-3"
                ><i class="bi bi-linkedin"></i
              ></a>
              <a href="#" class="text-white"><i class="bi bi-facebook"></i></a>
            </div>
          </div>
          <div class="col-md-12 text-center">
            <button type="button" class="btn btn-light orange-gradient-btn fs--1" data-bs-toggle="modal" data-bs-target="#developerModal">
                Developer
            </button>
          </div>
        </div>
        <hr class="my-4">
        <p class="text-center mb-0">
          &copy; 2025 NUResearchHub. All rights reserved.
        </p>
      </div>
    </footer>

    <!-- About the developer Modal -->
    <div class="modal fade" id="developerModal" tabindex="-1" aria-labelledby="developerModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 36px;">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title" id="developerModalLabel">About the Developer</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
            <!-- Developer Image -->
            <img src="{{ asset('/images/developer.jpeg') }}" alt="Rafiq Danish" class="img-fluid mb-3" style="width: 150px; height: 150px; object-fit: cover;">

            <!-- Developer Details -->
            <p><strong>Rafiq Danish</strong></p>
            <p>Web Developer</p>
            <p><strong><i class="fa-solid fa-envelope"></i></strong>
              <a href="mailto:rafiqd404@gmail.com" class="text-danger"> rafiqd404@gmail.com</a>
            </p>
            <p><strong><i class="fa-solid fa-phone"></i></strong>
              <a href="tel:+93772899871">+93772899871</a>
            </p>
            <p class="text-success"><strong><i class="fa-brands fa-square-whatsapp"></i></strong>
              <a href="https://wa.me/93772899871" target="_blank">
                 +93772899871
              </a>
            </p>
            <p><strong>About:</strong> Graduated from Nangarhar Computer Sience, Passionate about building modern, responsive websites and digital solutions for businesses.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Smooth Scroll & Active Link Management -->
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
          anchor.addEventListener("click", function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute("href"));
            if (target) {
              target.scrollIntoView({
                behavior: "smooth",
                block: "start",
              });
            }
          });
        });

        // Active link update on scroll
        window.addEventListener("scroll", function () {
          const sections = document.querySelectorAll("section");
          const navLinks = document.querySelectorAll(".nav-link");

          sections.forEach((section) => {
            const sectionTop = section.offsetTop - 100;
            const sectionHeight = section.clientHeight;
            if (
              window.pageYOffset >= sectionTop &&
              window.pageYOffset < sectionTop + sectionHeight
            ) {
              const id = section.getAttribute("id");
              navLinks.forEach((link) => {
                link.classList.remove("active");
                if (link.getAttribute("href") === `#${id}`) {
                  link.classList.add("active");
                }
              });
            }
          });
        });
      });
    </script>
  </body>
</html>
