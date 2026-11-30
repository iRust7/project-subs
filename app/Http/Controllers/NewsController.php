<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function category(): View
    {
        return view('landing.categori', ['posts' => Post::where('published', true)->latest()->take(12)->get()]);
    }

    public function latest(): View
    {
        return view('landing.latest_news', ['posts' => Post::where('published', true)->latest()->take(12)->get()]);
    }

    public function details(): View
    {
        return view('landing.details');
    }

    public function article(Request $request, string $slug): View
    {
        $post = Post::where('slug', $slug)->where('published', true)->firstOrFail();

        if ($post->premium && ! $request->user()?->demo_access_expires_at?->isFuture()) {
            return view('landing.details', [
                'post' => (object) $post->only(['title', 'image', 'premium']),
                'preview' => mb_substr($post->body, 0, min(180, max(0, mb_strlen($post->body) - 1))),
            ]);
        }

        return view('landing.details', compact('post'));
    }
}
