<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniConnect</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }
        
        .navbar {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .navbar-brand, .nav-link {
            color: #fff !important;
            font-weight: 500;
        }
        
        .nav-link:hover {
            color: #e0e0e0 !important;
        }
        
        /* Premium Card Styles */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.12);
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 10px 24px;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.4);
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 172, 254, 0.6);
            color: white;
        }
        
        .form-control:focus {
            border-color: #4facfe;
            box-shadow: 0 0 0 0.25rem rgba(79, 172, 254, 0.25);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark mb-5 sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <i class="bi bi-mortarboard-fill me-2 fs-3"></i>
                <span class="fs-4 fw-bold">UniConnect</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('universities.*') ? 'active fw-bold' : '' }}" href="{{ route('universities.index') }}">Universities</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('scholarships.*') ? 'active fw-bold' : '' }}" href="{{ route('scholarships.index') }}">Scholarships</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('scholarships.eligibility') ? 'active fw-bold' : '' }}" href="{{ route('scholarships.eligibility') }}">Eligibility Checker</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('forum.*') ? 'active fw-bold' : '' }}" href="{{ route('forum.index') }}">Community Forum</a>
                        </li>
                    @endauth
                    @auth
                        @if(Auth::user()->role == 'Admin')
                        <li class="nav-item">
                            <a class="nav-link text-warning fw-bold" href="{{ route('admin.users.index') }}"><i class="bi bi-shield-lock me-1"></i> Admin Panel</a>
                        </li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav align-items-center">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="me-2">Welcome, <strong>{{ Auth::user()->name }}</strong></span>
                                <span class="badge {{ Auth::user()->role == 'Admin' ? 'bg-danger' : (Auth::user()->role == 'Alumni' ? 'bg-success' : 'bg-primary') }} rounded-pill">{{ Auth::user()->role }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-circle me-2"></i>Edit Profile</a></li>
                                @if(Auth::user()->role == 'Student')
                                <li><a class="dropdown-item" href="{{ route('applications.index') }}"><i class="bi bi-file-earmark-text me-2"></i>My Applications</a></li>
                                @endif
                                @if(Auth::user()->role == 'Admin')
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-primary" href="{{ route('shortlist.index') }}"><i class="bi bi-bookmark-heart me-2"></i>My Shortlist</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-sm btn-light rounded-pill px-4 fw-bold text-primary shadow-sm" href="{{ route('register') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-content">
        @yield('content')
    </div>

    <footer class="mt-auto py-4 w-100" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px); border-top: 1px solid rgba(0,0,0,0.05);">
        <div class="container text-center">
            <span class="text-muted small fw-semibold">&copy; 2026 UniConnect. Final Year Project, Sukkur IBA University.</span>
        </div>
    </footer>

    <!-- Global Chatbot Widget -->
    @include('components.chatbot')
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
