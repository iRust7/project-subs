<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('landing.about');
    }

    public function contact(): View
    {
        return view('landing.contact');
    }

    public function elements(): View
    {
        return view('landing.elements');
    }
}
