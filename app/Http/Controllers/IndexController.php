<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Testimonial;
use App\Models\Course;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index(){
        // Get latest 6 blogs for the homepage
        $blogs = Blog::orderBy('created_at', 'desc')->take(6)->get();
        // Get all testimonials for the homepage (newest first)
        $testimonials = Testimonial::orderBy('created_at', 'desc')->get();
        // Get all courses for the homepage (newest first)
        $courses = Course::orderBy('created_at', 'asc')->get();
        return view('index', compact('blogs', 'testimonials', 'courses'));
    }
}
