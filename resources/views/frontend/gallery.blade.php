@extends('frontend.layouts.app')

@section('title', 'Gallery - School Demo')

@section('content')
<section class="py-5 bg-primary text-white text-center position-relative">
    <div class="container py-4">
        <h1 class="display-4 fw-bold text-uppercase" data-aos="fade-down">Photo Gallery</h1>
        <p class="lead" data-aos="fade-up" data-aos-delay="100">Glimpses of life at School Demo</p>
    </div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <!-- Filters (Static for demo) -->
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="btn-group shadow-sm">
                <button type="button" class="btn btn-primary active">All</button>
                <button type="button" class="btn btn-outline-primary bg-white">Campus</button>
                <button type="button" class="btn btn-outline-primary bg-white">Events</button>
                <button type="button" class="btn btn-outline-primary bg-white">Sports</button>
            </div>
        </div>

        <div class="row gy-4">
            @for($i=1; $i<=6; $i++)
            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="{{ $i * 100 }}">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden group-hover-zoom">
                    <!-- Random Unsplash Images for demo -->
                    <img src="https://source.unsplash.com/random/800x600?school,education,students,{{ $i }}" class="img-fluid" style="height: 300px; object-fit: cover; transition: transform 0.5s ease;" alt="Gallery Image">
                    <div class="card-body p-3 text-center">
                        <h6 class="fw-bold m-0 text-primary">Annual Function 2025</h6>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<style>
.group-hover-zoom img:hover {
    transform: scale(1.1);
}
</style>
@endsection
