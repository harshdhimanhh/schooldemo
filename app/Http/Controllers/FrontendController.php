<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home() { return view('frontend.home'); }
    public function about() { return view('frontend.about'); }
    public function infrastructure() { return view('frontend.infrastructure'); }
    public function facilities() { return view('frontend.facilities'); }
    public function admissions() { return view('frontend.admissions'); }
    public function gallery() { return view('frontend.gallery'); }
    public function events() { return view('frontend.events'); }
    public function blogs() { return view('frontend.blogs'); }
    public function faculty() { return view('frontend.faculty'); }
    public function careers() { return view('frontend.careers'); }
    public function faq() { return view('frontend.faq'); }
    public function contact() { return view('frontend.contact'); }
}
