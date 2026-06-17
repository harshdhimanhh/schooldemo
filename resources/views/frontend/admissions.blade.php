@extends('frontend.layouts.app')

@section('title', 'Admissions - School Demo')

@section('content')
<section class="py-5 bg-primary text-white text-center position-relative">
    <div class="container py-4">
        <h1 class="display-4 fw-bold text-uppercase" data-aos="fade-down">Admissions</h1>
        <p class="lead" data-aos="fade-up" data-aos-delay="100">Begin your child's journey to excellence.</p>
    </div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <div class="row gy-5">
            <!-- Admission Process -->
            <div class="col-lg-6" data-aos="fade-right">
                <span class="text-warning fw-bold text-uppercase">How to Apply</span>
                <h2 class="section-title mt-2">Admission Process</h2>
                <p class="text-muted mb-4">We welcome students from all backgrounds. Our admission process is designed to be transparent, fair, and straightforward.</p>
                
                <div class="d-flex mb-4">
                    <div class="icon-box bg-primary text-white rounded-circle me-3 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-weight: bold;">1</div>
                    <div>
                        <h5 class="fw-bold text-primary">Submit Enquiry Form</h5>
                        <p class="text-muted small">Fill out the online enquiry form on this page with accurate details.</p>
                    </div>
                </div>
                
                <div class="d-flex mb-4">
                    <div class="icon-box bg-primary text-white rounded-circle me-3 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-weight: bold;">2</div>
                    <div>
                        <h5 class="fw-bold text-primary">Campus Visit & Interaction</h5>
                        <p class="text-muted small">Our admission counselor will contact you to schedule a campus tour and a brief interaction.</p>
                    </div>
                </div>
                
                <div class="d-flex mb-4">
                    <div class="icon-box bg-primary text-white rounded-circle me-3 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-weight: bold;">3</div>
                    <div>
                        <h5 class="fw-bold text-primary">Document Submission</h5>
                        <p class="text-muted small">Submit the required documents including birth certificate, previous academic records, and photographs.</p>
                    </div>
                </div>
                
                <div class="d-flex">
                    <div class="icon-box bg-warning text-white rounded-circle me-3 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-weight: bold;">4</div>
                    <div>
                        <h5 class="fw-bold text-warning">Fee Payment & Confirmation</h5>
                        <p class="text-muted small">Pay the admission fees to secure the seat and complete the enrollment process.</p>
                    </div>
                </div>
            </div>
            
            <!-- Enquiry Form -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-primary text-white p-4 text-center">
                        <h4 class="fw-bold m-0 text-warning">Admission Enquiry Form</h4>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form>
                            <div class="row gy-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Student Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control bg-light" placeholder="Enter student's full name">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Parent/Guardian Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control bg-light" placeholder="Enter parent's name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control bg-light" placeholder="Mobile number">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Email Address</label>
                                    <input type="email" class="form-control bg-light" placeholder="Optional">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Class Applying For <span class="text-danger">*</span></label>
                                    <select class="form-select bg-light">
                                        <option value="">Select Class</option>
                                        <option>Nursery</option>
                                        <option>LKG</option>
                                        <option>UKG</option>
                                        <option>Class 1</option>
                                        <option>Class 2</option>
                                        <option>Class 3</option>
                                        <option>Class 4</option>
                                        <option>Class 5</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Message / Queries</label>
                                    <textarea class="form-control bg-light" rows="3" placeholder="Any specific questions?"></textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="button" class="btn btn-warning btn-lg rounded-pill fw-bold text-white shadow-sm w-100">Submit Enquiry</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
