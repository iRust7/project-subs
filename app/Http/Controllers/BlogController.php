<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('landing.blog');
    }

    public function show(): View
    {
        return view('landing.single-blog');
    }
}
