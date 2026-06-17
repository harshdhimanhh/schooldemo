@extends('frontend.layouts.app')

@section('title', 'Contact Us - School Demo')

@section('content')
<section class="py-5 bg-primary text-white text-center position-relative">
    <div class="container py-4">
        <h1 class="display-4 fw-bold text-uppercase" data-aos="fade-down">Contact Us</h1>
        <p class="lead" data-aos="fade-up" data-aos-delay="100">Get in touch with us for any queries.</p>
    </div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row gy-5">
            <!-- Contact Info -->
            <div class="col-lg-5" data-aos="fade-right">
                <div class="card border-0 shadow-lg rounded-4 p-5 h-100 bg-primary text-white">
                    <h3 class="fw-bold mb-4 text-warning">Get in Touch</h3>
                    <p class="text-light-50 mb-5">We are always ready to help you. Reach out to us via phone or email, or drop by our campus.</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box bg-white text-primary me-3 flex-shrink-0" style="width: 50px; height: 50px; font-size: 20px;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold m-0">Campus Address</h6>
                            <p class="text-light-50 small m-0">123 Education Lane, Knowledge City, State, 12345</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box bg-white text-primary me-3 flex-shrink-0" style="width: 50px; height: 50px; font-size: 20px;">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold m-0">Phone Number</h6>
                            <p class="text-light-50 small m-0">+1 234 567 8900<br>+1 987 654 3210</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-white text-primary me-3 flex-shrink-0" style="width: 50px; height: 50px; font-size: 20px;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold m-0">Email Address</h6>
                            <p class="text-light-50 small m-0">info@schooldemo.com<br>admissions@schooldemo.com</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="col-lg-7" data-aos="fade-left">
                <div class="card border-0 shadow-sm rounded-4 p-5 h-100">
                    <h3 class="fw-bold mb-4 text-primary">Send us a Message</h3>
                    <form>
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Your Name</label>
                                <input type="text" class="form-control form-control-lg bg-light" placeholder="John Doe">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" class="form-control form-control-lg bg-light" placeholder="john@example.com">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Subject</label>
                                <input type="text" class="form-control form-control-lg bg-light" placeholder="How can we help?">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Message</label>
                                <textarea class="form-control form-control-lg bg-light" rows="5" placeholder="Write your message here..."></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="button" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold text-white shadow-sm w-100">Send Message <i class="fas fa-paper-plane ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Map (Demo) -->
<div class="container-fluid p-0">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.83543450937!2d144.95373531550415!3d-37.817209742021234!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad65d4c2b349649%3A0xb6899234e561db11!2sEnvato!5e0!3m2!1sen!2sin!4v1628148911520!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</div>
@endsection
