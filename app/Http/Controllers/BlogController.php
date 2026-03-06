<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;

class BlogController extends Controller
{
    public function index()
    {
        $query = Post::where('is_active', true);

        if (request('category')) {
            $query->where('post_category_id', request('category'));
        }

        $posts = $query->latest()->paginate(6)->withQueryString();
        $categories = PostCategory::where('is_active', true)->get();

        return view('frontend.blog.index', compact('posts', 'categories'));
    }

    public function show(Post $post)
    {
        $post->increment('views');
        $post->load('category');

        $relatedPosts = Post::where('is_active', true)
            ->where('post_category_id', $post->post_category_id)
            ->where('id', '!=', $post->id)
            ->latest()
            ->take(3)
            ->get();

        return view('frontend.blog.show', compact('post', 'relatedPosts'));
    }
}
