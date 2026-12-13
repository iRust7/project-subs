<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('landing.latest_news', [
            'posts' => Post::where('published', true)->latest()->orderByDesc('id')->paginate(12),
            'categories' => Post::CATEGORIES,
            'heading' => 'Blog INS',
        ]);
    }

    public function show(): RedirectResponse
    {
        return redirect()->route('blog');
    }
}
