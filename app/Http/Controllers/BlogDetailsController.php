<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogDetailsController extends Controller
{
    public function index($id){
        $blog = Blog::findOrFail($id);
        // Get 5 recent posts excluding the current one
        $recentPosts = Blog::where('id', '!=', $id)
                          ->orderBy('created_at', 'desc')
                          ->take(5)
                          ->get();
        return view('blogDetails', compact('blog', 'recentPosts'));
    }
}
