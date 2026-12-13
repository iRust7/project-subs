<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function category(Request $request): View
    {
        $category = $request->query('category');
        abort_unless($category === null || (is_string($category) && isset(Post::CATEGORIES[$category])), 404);

        $posts = Post::where('published', true);
        if ($category !== null) {
            $posts->where('category', $category);
        }

        return view('landing.categori', [
            'posts' => $posts->latest()->orderByDesc('id')->paginate(12)->withQueryString(),
            'categories' => Post::CATEGORIES,
            'category' => $category,
        ]);
    }

    public function latest(): View
    {
        return view('landing.latest_news', [
            'posts' => Post::where('published', true)->latest()->orderByDesc('id')->paginate(12),
            'categories' => Post::CATEGORIES,
            'heading' => 'Berita Terbaru',
        ]);
    }

    public function details(): RedirectResponse
    {
        return redirect()->route('latest_news');
    }

    public function article(Request $request, string $slug): View
    {
        $post = Post::where('slug', $slug)->where('published', true)->firstOrFail();
        $categoryLabel = Post::CATEGORIES[$post->category] ?? null;
        if ($request->isMethod('GET') && ! $request->user()?->is_admin) {
            Post::whereKey($post->id)->toBase()->increment('view_count');
            $post->view_count++;
        }
        $bylineRole = Post::AUTHOR_ROLES[$post->author_role] ?? 'Penulis';
        $articleUrl = route('articles.show', $post->slug);
        $shareUrl = 'https://wa.me/?text='.rawurlencode($post->title.' '.$articleUrl);

        $commentQuery = DB::table('article_comments as comments')->join('users', 'users.id', '=', 'comments.user_id')
            ->where('comments.post_id', $post->id)->whereNull('users.deleted_at')->whereNull('users.banned_at')
            ->select('comments.id', 'comments.user_id', 'comments.body', 'users.name', 'users.profile_image');
        if ($request->user()?->is_admin && $request->integer('comment') > 0) {
            $commentQuery->orderByRaw('CASE WHEN comments.id = ? THEN 0 ELSE 1 END', [$request->integer('comment')]);
        }
        $comments = $commentQuery->orderByDesc('comments.id')->paginate(10, pageName: 'comments_page')->fragment('komentar');
        $postId = $post->id;

        if ($post->premium && ! $request->user()?->hasPremiumAccess()) {
            return view('landing.details', [
                'post' => (object) $post->only(['title', 'image', 'premium', 'category', 'author_name', 'view_count']),
                'categoryLabel' => $categoryLabel,
                'bylineRole' => $bylineRole,
                'articleUrl' => $articleUrl,
                'shareUrl' => $shareUrl,
                'comments' => $comments,
                'postId' => $postId,
                'preview' => mb_substr($post->body, 0, min(180, max(0, mb_strlen($post->body) - 1))),
            ]);
        }

        $content = [];
        foreach (preg_split('/\R\h*\R+/', $post->body) as $paragraph) {
            if (preg_match('~^!\[([^\r\n]*)\]\(assets/berita/([a-z0-9][a-z0-9-]*\.jpe?g)\)$~i', trim($paragraph), $image)) {
                $content[] = ['image' => Post::ARTICLE_IMAGE_DIRECTORY.$image[2], 'text' => $image[1]];
            } elseif (preg_match('/^\[\[foto:([a-zA-Z0-9]{40}\.(?:jpg|jpeg|png|webp))\]\]$/', trim($paragraph), $image)) {
                $content[] = ['image' => 'storage/article-uploads/'.$image[1], 'text' => ''];
            } elseif (preg_match('/^#{4,6} (.+)$/', trim($paragraph), $heading)) {
                $content[] = ['heading' => $heading[1]];
            } else {
                $content[] = ['text' => $this->editorialText($paragraph)];
            }
        }

        return view('landing.details', compact('post', 'categoryLabel', 'content', 'comments', 'postId', 'bylineRole', 'articleUrl', 'shareUrl'));
    }

    private function editorialText(string $paragraph): array
    {
        $parts = preg_split('~(\*\*[^*\r\n]+\*\*|\*[^*\r\n]+\*|\[[^\]\r\n]+\]\(https?://[^\s)]+\)|\[warna:(?:primary|danger|success)\][^\r\n]+?\[/warna\])~i', $paragraph, -1, PREG_SPLIT_DELIM_CAPTURE);
        $text = [];
        foreach ($parts as $index => $part) {
            if ($index % 2 === 0) {
                $text[] = ['value' => $part, 'format' => 'plain'];
            } elseif (str_starts_with($part, '**')) {
                $text[] = ['value' => substr($part, 2, -2), 'format' => 'bold'];
            } elseif (str_starts_with($part, '*')) {
                $text[] = ['value' => substr($part, 1, -1), 'format' => 'italic'];
            } elseif (preg_match('~^\[warna:(primary|danger|success)\](.+)\[/warna\]$~i', $part, $color)) {
                $text[] = ['value' => $color[2], 'format' => 'color', 'color' => 'text-'.strtolower($color[1])];
            } elseif (preg_match('~^\[([^\]]+)\]\((https?://[^\s)]+)\)$~i', $part, $link) && filter_var($link[2], FILTER_VALIDATE_URL)) {
                $text[] = ['value' => $link[1], 'format' => 'link', 'url' => $link[2]];
            } else {
                $text[] = ['value' => $part, 'format' => 'plain'];
            }
        }

        return $text;
    }
}
