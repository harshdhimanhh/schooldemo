<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'School Demo - Excellence in Education')</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>

    <!-- Topbar -->
    <div class="topbar text-white py-2">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="contact-info small">
                <span class="me-3"><i class="fas fa-phone-alt text-warning me-1"></i> +1 234 567 8900</span>
                <span><i class="fas fa-envelope text-warning me-1"></i> info@schooldemo.com</span>
            </div>
            <div class="social-links">
                <a href="#" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                <a href="/login" class="text-warning fw-bold ms-3"><i class="fas fa-user-shield me-1"></i> Admin Login</a>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="/">
                <i class="fas fa-graduation-cap fa-2x me-2 text-warning"></i>
                <span class="fs-4">School Demo</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-medium">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('frontend.home') ? 'active' : '' }}" href="{{ route('frontend.home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('frontend.about') ? 'active' : '' }}" href="{{ route('frontend.about') }}">About Us</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('frontend.admissions') ? 'active' : '' }}" href="{{ route('frontend.admissions') }}">Admissions</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('frontend.facilities') ? 'active' : '' }}" href="{{ route('frontend.facilities') }}">Facilities</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('frontend.gallery') ? 'active' : '' }}" href="{{ route('frontend.gallery') }}">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('frontend.contact') ? 'active' : '' }}" href="{{ route('frontend.contact') }}">Contact Us</a></li>
                </ul>
                <a href="{{ route('frontend.admissions') }}" class="btn btn-primary rounded-pill px-4 py-2 ms-lg-3 shadow-sm btn-admission">Apply Now <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer pt-5 pb-3 text-white">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <h4 class="fw-bold mb-4 text-warning"><i class="fas fa-graduation-cap me-2"></i>School Demo</h4>
                    <p class="text-light-50">Empowering students to achieve excellence through quality education, character building, and holistic development.</p>
                </div>
                <div class="col-lg-2">
                    <h5 class="mb-4">Quick Links</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Admissions</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="mb-4">Academics</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#">Curriculum</a></li>
                        <li><a href="#">Facilities</a></li>
                        <li><a href="#">Events Gallery</a></li>
                        <li><a href="#">Latest News</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="mb-4">Contact Info</h5>
                    <ul class="list-unstyled text-light-50">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2 text-warning"></i> 123 Education Lane, Knowledge City</li>
                        <li class="mb-2"><i class="fas fa-phone me-2 text-warning"></i> +1 234 567 8900</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2 text-warning"></i> info@schooldemo.com</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary mt-5 mb-4">
            <div class="text-center text-light-50 small">
                &copy; {{ date('Y') }} School Demo. All Rights Reserved. Built with <i class="fas fa-heart text-danger"></i>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.css"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
        });
    </script>
</body>
</html>
