<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function index(): View
    {
        return view('admin.newsletter', ['subscribers' => NewsletterSubscriber::query()
            ->select(['id', 'email', 'created_at'])
            ->orderByDesc('id')->paginate(20)]);
    }
}
