<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;

class HomeController extends Controller
{
    public function index()
    {
        $latestPosts = Post::where('is_active', true)->latest()->take(3)->get();
        $latestProjects = Project::where('is_active', true)->latest()->take(3)->get();

        return view('frontend.home', compact('latestPosts', 'latestProjects'));
    }
}
