<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $blogs = Blog::published()->paginate(9);

        return view('pages.blog-index', compact('blogs'));
    }

    public function show(string $slug): View
    {
        $blog = Blog::published()->where('slug', $slug)->firstOrFail();
        $related = Blog::published()->where('id', '!=', $blog->id)->take(2)->get();

        return view('pages.blog-show', compact('blog', 'related'));
    }
}
