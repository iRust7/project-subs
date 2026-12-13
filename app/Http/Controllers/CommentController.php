<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->published, 404);
        $data = $request->validate(['body' => ['required', 'string', 'max:1500']]);
        $comment = DB::table('article_comments')->insertGetId([
            'post_id' => $post->id, 'user_id' => $request->user()->id,
            'body' => $data['body'], 'created_at' => now(),
        ]);

        return redirect()->to(route('articles.show', $post->slug).'#komentar-'.$comment);
    }

    public function report(Request $request, Post $post, int $comment): RedirectResponse
    {
        abort_unless($post->published, 404);
        $created = DB::transaction(function () use ($request, $post, $comment): int {
            $entry = DB::table('article_comments')->where('post_id', $post->id)->where('id', $comment)->lockForUpdate()->first();
            abort_unless($entry, 404);
            abort_if((int) $entry->user_id === (int) $request->user()->id, 403);

            return DB::table('article_comment_reports')->insertOrIgnore([
                'comment_id' => $comment, 'user_id' => $request->user()->id, 'created_at' => now(),
            ]);
        });

        return redirect()->to(route('articles.show', $post->slug).'#komentar')
            ->with('comment_status', $created ? 'Komentar dilaporkan ke redaksi.' : 'Anda sudah melaporkan komentar ini.');
    }

    public function destroy(Post $post, int $comment): RedirectResponse
    {
        abort_unless($post->published, 404);
        $deleted = DB::table('article_comments')->where('post_id', $post->id)->where('id', $comment)->delete();
        abort_unless($deleted, 404);

        return redirect()->to(route('articles.show', $post->slug).'#komentar')->with('comment_status', 'Komentar dihapus.');
    }
}
