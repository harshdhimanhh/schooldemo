@extends('admin.layouts.app')

@section('page_title', 'Dashboard')

@section('content')
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3>{{ $totalAdmissions ?? 0 }}</h3>
        <p>New Admissions</p>
      </div>
      <div class="icon">
        <i class="fas fa-users"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3>{{ $totalFacilities ?? 0 }}</h3>
        <p>Facilities</p>
      </div>
      <div class="icon">
        <i class="fas fa-building"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3>{{ $totalBlogs ?? 0 }}</h3>
        <p>News & Blogs</p>
      </div>
      <div class="icon">
        <i class="fas fa-newspaper"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-danger">
      <div class="inner">
        <h3>{{ $totalGalleries ?? 0 }}</h3>
        <p>Gallery Images</p>
      </div>
      <div class="icon">
        <i class="fas fa-images"></i>
      </div>
      <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Welcome to the CMS Dashboard</h3>
            </div>
            <div class="card-body">
                <p>Welcome, <b>{{ Auth::user()->name ?? 'Admin' }}</b>! Use the sidebar menu to manage your school's website content.</p>
                <p>You can manage Banners, Facilities, Galleries, and view Admission Enquiries directly from here.</p>
            </div>
        </div>
    </div>
</div>
@endsection
