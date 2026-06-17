<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAdmissions = \App\Models\AdmissionEnquiry::count();
        $totalFacilities = \App\Models\Facility::count();
        $totalBlogs = \App\Models\Blog::count();
        $totalGalleries = \App\Models\Gallery::count();

        return view('admin.dashboard', compact('totalAdmissions', 'totalFacilities', 'totalBlogs', 'totalGalleries'));
    }
}
