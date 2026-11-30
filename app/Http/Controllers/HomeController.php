<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('landing.home', ['posts' => Post::where('published', true)->latest()->take(12)->get()]);
    }
}
