@extends('frontend.layouts.app')

@section('title', 'Welcome to School Demo - Shaping The Future')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8" data-aos="fade-up">
                    <span class="hero-subtitle mb-3 text-white">ADMISSIONS OPEN FOR 2026-27</span>
                    <h1 class="display-3 fw-bold mb-4">Empowering Minds, <br><span class="text-warning">Shaping Futures.</span></h1>
                    <p class="lead mb-5 text-light" style="max-width: 600px;">We provide a nurturing environment where students are inspired to learn, innovate, and excel in every aspect of life.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="btn btn-warning btn-lg rounded-pill px-5 shadow-lg">Discover More</a>
                        <a href="#" class="btn btn-outline-light btn-lg rounded-pill px-5">Take a Tour <i class="fas fa-play-circle ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Banner -->
    <section class="py-4 bg-primary text-white position-relative shadow" style="z-index: 10; margin-top: -30px;">
        <div class="container">
            <div class="row text-center gy-3">
                <div class="col-md-4 border-end border-light border-opacity-25" data-aos="fade-right" data-aos-delay="100">
                    <i class="fas fa-book-reader fa-2x text-warning mb-2"></i>
                    <h5 class="fw-bold m-0">Excellence in Education</h5>
                </div>
                <div class="col-md-4 border-end border-light border-opacity-25" data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-chalkboard-teacher fa-2x text-warning mb-2"></i>
                    <h5 class="fw-bold m-0">Expert Faculty</h5>
                </div>
                <div class="col-md-4" data-aos="fade-left" data-aos-delay="300">
                    <i class="fas fa-laptop-house fa-2x text-warning mb-2"></i>
                    <h5 class="fw-bold m-0">Modern Facilities</h5>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=2070&auto=format&fit=crop" class="img-fluid rounded-4 shadow-lg" alt="About School">
                        <div class="position-absolute bottom-0 end-0 bg-warning text-white p-4 rounded-4 shadow-lg mb-n4 me-n4 text-center d-none d-md-block" style="transform: translate(-20px, 20px);">
                            <h2 class="display-5 fw-bold m-0">25+</h2>
                            <p class="m-0 fw-medium">Years of<br>Excellence</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5" data-aos="fade-left">
                    <span class="text-warning fw-bold text-uppercase tracking-wide">About Our School</span>
                    <h2 class="section-title mt-2">Welcome to School Demo, where learning meets passion.</h2>
                    <p class="text-muted mb-4 text-justify">At School Demo, we believe in holistic development. Our curriculum is designed to foster critical thinking, creativity, and character. We prepare our students not just for exams, but for life itself.</p>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> State-of-the-art Infrastructure</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Focus on Extracurricular Activities</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Safe & Secure Campus Environment</li>
                    </ul>
                    <a href="#" class="btn btn-primary rounded-pill px-4 py-2 mt-2">Read Our Story</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-warning fw-bold text-uppercase">World Class</span>
                <h2 class="section-title text-center mt-2">Our Facilities</h2>
            </div>
            
            <div class="row gy-4">
                <!-- Facility 1 -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card card h-100 p-4 text-center">
                        <div class="icon-box mx-auto">
                            <i class="fas fa-flask"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Science Labs</h5>
                        <p class="text-muted small">Fully equipped physics, chemistry, and biology laboratories for hands-on practical learning.</p>
                    </div>
                </div>
                <!-- Facility 2 -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card card h-100 p-4 text-center">
                        <div class="icon-box mx-auto">
                            <i class="fas fa-book"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Digital Library</h5>
                        <p class="text-muted small">Vast collection of books, journals, and digital resources to encourage reading habits.</p>
                    </div>
                </div>
                <!-- Facility 3 -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card card h-100 p-4 text-center">
                        <div class="icon-box mx-auto">
                            <i class="fas fa-desktop"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Smart Classrooms</h5>
                        <p class="text-muted small">Air-conditioned classrooms equipped with interactive smart boards and projectors.</p>
                    </div>
                </div>
                <!-- Facility 4 -->
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-card card h-100 p-4 text-center">
                        <div class="icon-box mx-auto">
                            <i class="fas fa-basketball-ball"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Sports Complex</h5>
                        <p class="text-muted small">Indoor and outdoor sports facilities including basketball, football, and swimming.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-primary text-white text-center">
        <div class="container" data-aos="zoom-in">
            <h2 class="fw-bold mb-3">Ready to join our community?</h2>
            <p class="lead mb-4 text-light-50">Admissions are now open for the upcoming academic year. Secure your child's future today.</p>
            <a href="#" class="btn btn-warning btn-lg rounded-pill px-5 shadow">Apply for Admission</a>
        </div>
    </section>

@endsection
