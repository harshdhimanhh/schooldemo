@extends('frontend.layouts.app')

@section('title', 'About Us - School Demo')

@section('content')
<!-- Page Header -->
<section class="py-5 bg-primary text-white text-center position-relative" style="background: linear-gradient(rgba(11, 45, 102, 0.9), rgba(11, 45, 102, 0.9)), url('https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=2000&auto=format&fit=crop') center/cover;">
    <div class="container py-4">
        <h1 class="display-4 fw-bold text-uppercase" data-aos="fade-down">About Our School</h1>
        <p class="lead" data-aos="fade-up" data-aos-delay="100">A legacy of excellence, shaping the leaders of tomorrow.</p>
    </div>
</section>

<!-- Overview -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=1000&auto=format&fit=crop" class="img-fluid rounded-4 shadow-lg" alt="School Building">
            </div>
            <div class="col-lg-6 ps-lg-5" data-aos="fade-left">
                <span class="text-warning fw-bold text-uppercase">Overview</span>
                <h2 class="section-title mt-2">Nurturing Potential Since 1998</h2>
                <p class="text-muted text-justify">School Demo is a premier educational institution committed to providing holistic education. We believe that every child is unique and has the potential to excel given the right environment and guidance. Our curriculum blends rigorous academic standards with a rich array of extracurricular activities.</p>
                <p class="text-muted text-justify">We focus on intellectual, emotional, and social development, ensuring that our students step out into the world as confident, responsible, and compassionate citizens.</p>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="section-padding">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 shadow-sm h-100 feature-card p-4">
                    <div class="card-body text-center">
                        <i class="fas fa-eye fa-3x text-primary mb-4"></i>
                        <h3 class="fw-bold mb-3">Our Vision</h3>
                        <p class="text-muted">To be a globally recognized center of educational excellence that empowers students to reach their full potential and make a positive impact on society.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card border-0 shadow-sm h-100 feature-card p-4">
                    <div class="card-body text-center">
                        <i class="fas fa-bullseye fa-3x text-warning mb-4"></i>
                        <h3 class="fw-bold mb-3">Our Mission</h3>
                        <p class="text-muted">To provide a stimulating, safe, and supportive learning environment that fosters critical thinking, creativity, and lifelong learning through innovative teaching methodologies.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Principal Message -->
<section class="section-padding bg-primary text-white">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-4 text-center" data-aos="fade-right">
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=600&auto=format&fit=crop" class="img-fluid rounded-circle border border-5 border-warning shadow" alt="Principal" style="width: 250px; height: 250px; object-fit: cover;">
            </div>
            <div class="col-lg-8" data-aos="fade-left">
                <i class="fas fa-quote-left fa-3x text-warning mb-3 opacity-50"></i>
                <h3 class="fw-bold mb-4">Message from the Principal</h3>
                <p class="lead font-italic mb-4">"Education is not just about academic brilliance; it is about awakening a passion for learning and a spirit of inquiry. At School Demo, we strive to ignite this spark in every student, guiding them to discover their true purpose."</p>
                <h5 class="text-warning m-0 fw-bold">Dr. Robert Wilson</h5>
                <p class="small text-light-50 m-0">Principal, School Demo</p>
            </div>
        </div>
    </div>
</section>
@endsection
