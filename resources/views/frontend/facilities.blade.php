@extends('frontend.layouts.app')

@section('title', 'Facilities - School Demo')

@section('content')
<!-- Page Header -->
<section class="py-5 bg-primary text-white text-center position-relative" style="background: linear-gradient(rgba(11, 45, 102, 0.9), rgba(11, 45, 102, 0.9)), url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=2000&auto=format&fit=crop') center/cover;">
    <div class="container py-4">
        <h1 class="display-4 fw-bold text-uppercase" data-aos="fade-down">Our Facilities</h1>
        <p class="lead" data-aos="fade-up" data-aos-delay="100">World-class infrastructure to support dynamic learning.</p>
    </div>
</section>

<!-- Facilities Grid -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row gy-4">
            <!-- Item -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden feature-card">
                    <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?q=80&w=800&auto=format&fit=crop" class="card-img-top" alt="Science Lab" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3 text-primary"><i class="fas fa-flask text-warning me-2"></i> Science Labs</h4>
                        <p class="text-muted small">Our advanced Physics, Chemistry, and Biology laboratories provide hands-on experience, fostering a scientific temperament among students.</p>
                    </div>
                </div>
            </div>
            <!-- Item -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden feature-card">
                    <img src="https://images.unsplash.com/photo-1568667256549-094345857637?q=80&w=800&auto=format&fit=crop" class="card-img-top" alt="Library" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3 text-primary"><i class="fas fa-book-open text-warning me-2"></i> Digital Library</h4>
                        <p class="text-muted small">A vast repository of books, e-journals, and digital content. A quiet sanctuary for avid readers and researchers.</p>
                    </div>
                </div>
            </div>
            <!-- Item -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden feature-card">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=800&auto=format&fit=crop" class="card-img-top" alt="Smart Classrooms" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3 text-primary"><i class="fas fa-chalkboard-teacher text-warning me-2"></i> Smart Classes</h4>
                        <p class="text-muted small">Air-conditioned, digitally equipped classrooms with interactive boards to make learning visually appealing and highly interactive.</p>
                    </div>
                </div>
            </div>
            <!-- Item -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden feature-card">
                    <img src="https://images.unsplash.com/photo-1461896836934-ffe607ba8211?q=80&w=800&auto=format&fit=crop" class="card-img-top" alt="Sports" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3 text-primary"><i class="fas fa-running text-warning me-2"></i> Sports Ground</h4>
                        <p class="text-muted small">Expansive playgrounds, basketball courts, and indoor sports facilities to promote physical fitness and teamwork.</p>
                    </div>
                </div>
            </div>
            <!-- Item -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden feature-card">
                    <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=800&auto=format&fit=crop" class="card-img-top" alt="Transport" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3 text-primary"><i class="fas fa-bus text-warning me-2"></i> Transport</h4>
                        <p class="text-muted small">A fleet of well-maintained, GPS-enabled buses covering all major routes to ensure safe transit for our students.</p>
                    </div>
                </div>
            </div>
            <!-- Item -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden feature-card">
                    <img src="https://images.unsplash.com/photo-1538136125823-c9e1b2008ebf?q=80&w=800&auto=format&fit=crop" class="card-img-top" alt="Medical Room" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3 text-primary"><i class="fas fa-briefcase-medical text-warning me-2"></i> Medical Room</h4>
                        <p class="text-muted small">A fully equipped sick bay with a trained nurse available during school hours to attend to medical emergencies.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
