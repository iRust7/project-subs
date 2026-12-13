<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $posts = Post::where('published', true)->latest()->orderByDesc('id')->take(8)->get();
        $shownIds = $posts->modelKeys();
        $categoryPosts = [];

        foreach (Post::CATEGORIES as $category => $label) {
            $post = Post::where('published', true)->where('category', $category)
                ->whereNotIn('id', $shownIds)->latest()->orderByDesc('id')->first();

            if ($post !== null) {
                $categoryPosts[$category] = $post;
                $shownIds[] = $post->id;
            }
        }

        $premiumPosts = Post::where('published', true)->where('premium', true)
            ->whereNotIn('id', $shownIds)->latest()->orderByDesc('id')->take(3)->get();

        $socialUrls = config('services.ins_social');

        return view('landing.home', [
            'leadPost' => $posts->first(),
            'headlines' => $posts->slice(1, 3),
            'latestPosts' => $posts->slice(4),
            'categoryPosts' => $categoryPosts,
            'premiumPosts' => $premiumPosts,
            'categories' => Post::CATEGORIES,
            'socialChannels' => [
                ['name' => 'Facebook', 'icon' => 'icon-fb.png', 'url' => $socialUrls['facebook']],
                ['name' => 'X', 'icon' => 'icon-tw.png', 'url' => $socialUrls['x']],
                ['name' => 'Instagram', 'icon' => 'icon-ins.png', 'url' => $socialUrls['instagram']],
                ['name' => 'YouTube', 'icon' => 'icon-yo.png', 'url' => $socialUrls['youtube']],
            ],
            'hasSocialLinks' => (bool) array_filter($socialUrls),
        ]);
    }
}
