<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Job Board') - Find Your Dream Job</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --accent-color: #3b82f6;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1f2937;
            --light-color: #f8fafc;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f8fafc;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .hero-section {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 4rem 0;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .job-card {
            border-left: 4px solid var(--primary-color);
        }

        .status-badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
        }

        .status-pending {
            background-color: var(--warning-color);
            color: white;
        }

        .status-approved {
            background-color: var(--success-color);
            color: white;
        }

        .status-rejected {
            background-color: var(--danger-color);
            color: white;
        }

        .footer {
            background-color: var(--primary-color);
            color: white;
            padding: 3rem 0 1rem;
        }

        .search-box {
            background: white;
            border-radius: 50px;
            padding: 1rem 2rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .search-input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 1.1rem;
        }

        .search-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
        }
    </style>
    @yield('styles')
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark"
        style="background: linear-gradient(90deg, #2563eb 0%, #1e40af 100%); box-shadow: 0 2px 8px rgba(37,99,235,0.15);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('jobs.index') }}">
                {{-- <img src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png" alt="Logo" width="36" height="36" --}}
                    {{-- class="me-2"> --}}
                <span style="font-weight:900; font-size:1.7rem; letter-spacing:2px; color:#fff;">Wazifaty</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white fw-bold" href="{{ route('jobs.index') }}"><i
                                class="fas fa-search me-1"></i> Jobs</a>
                    </li>
                    @auth
                        @if(auth()->user()->isEmployer())
                            <li class="nav-item">
                                <a class="nav-link text-white fw-bold" href="{{ route('jobs.create') }}"><i
                                        class="fas fa-plus me-1"></i>Post Job</a>
                            </li>
                        @endif
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link text-warning fw-bold" href="{{ route('admin.dashboard') }}"><i
                                        class="fas fa-crown me-1"></i> Dashboard </a>
                            </li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('login') }}"><i
                                    class="fas fa-sign-in-alt me-1"></i> Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('register') }}"><i
                                    class="fas fa-user-plus me-1"></i> Register</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white fw-bold" href="#" id="navbarDropdown"
                                role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i>{{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i
                                            class="fas fa-tachometer-alt me-1"></i> Dashboard </a></li>
                                @if(auth()->user()->isCandidate())
                                    <li><a class="dropdown-item" href="{{ route('applications.index') }}"><i
                                                class="fas fa-file-alt me-1"></i> Applications</a></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('messages.index') }}"><i
                                            class="fas fa-envelope me-1"></i>Messages</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer mt-5"
        style="background: linear-gradient(90deg, #2563eb 0%, #1e40af 100%); color: #fff; position: relative; overflow: hidden;">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-md-4 mb-3 mb-md-0 text-center text-md-start">
                    <h4 class="fw-bold mb-2 d-flex align-items-center">
                        {{-- <img src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png" alt="Logo" width="38"
                            height="38" class="me-2"
                            style="filter: drop-shadow(0 2px 8px rgba(37,99,235,0.25)); border-radius: 12px; background: #fff; padding: 3px;"> --}}
                        <span style="letter-spacing:2px; font-size:1.5rem; font-weight:900; color:#fff;">Wazifaty</span>
                    </h4>
                    <p class="mb-0" style="opacity:0.85;">Smart job platform for job seekers and employers.</p>
                </div>
                <div class="col-md-4 mb-3 mb-md-0 text-center">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <a href="{{ route('jobs.index') }}" class="btn btn-outline-light btn-sm rounded-pill mx-1 mb-2"><i
                            class="fas fa-search me-1"></i> Browse Jobs</a>
                    <a href="{{ route('jobs.create') }}" class="btn btn-outline-light btn-sm rounded-pill mx-1 mb-2"><i
                            class="fas fa-plus me-1"></i> Post a Job</a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-pill mx-1 mb-2"><i
                            class="fas fa-info-circle me-1"></i> About Us</a>
                </div>
                <div class="col-md-4 text-center text-md-end">
                    <h6 class="fw-bold mb-3">Contact Us</h6>
                    <a href="mailto:contact@jobboard.com" class="text-white text-decoration-none d-block mb-2"><i
                            class="fas fa-envelope me-2"></i>esamtaman11@gmail.com</a>
                    <a href="tel:+15551234567" class="text-white text-decoration-none d-block mb-2"><i
                            class="fas fa-phone me-2"></i>01015097255</a>
                    <div class="mt-2">
                        <a target="_blank" href="https://www.facebook.com/esam.taman.39" class="text-white me-2"><i
                                class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="https://www.linkedin.com/in/esam-taman-54a8692a2
" class="text-white"><i class="fab fa-linkedin fa-lg"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4" style="border-color:rgba(255,255,255,0.2);">
            <div class="text-center" style="opacity:0.8;">
                <small>&copy; 2026 Wazifaty. All rights reserved.</small>
            </div>
        </div>
        <svg viewBox="0 0 1440 120" style="position:absolute;bottom:0;left:0;width:100%;height:60px;"
            xmlns="http://www.w3.org/2000/svg">
            <path fill="#fff" fill-opacity="0.1"
                d="M0,32L80,58.7C160,85,320,139,480,154.7C640,171,800,149,960,122.7C1120,96,1280,64,1360,48L1440,32L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z">
            </path>
        </svg>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>

</html>
