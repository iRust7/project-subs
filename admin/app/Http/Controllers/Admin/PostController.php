<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function create(): View
    {
        return view('admin.form', ['post' => new Post]);
    }

    public function store(Request $request): RedirectResponse
    {
        Post::create($this->validated($request));

        return redirect()->route('admin.index');
    }

    public function edit(Post $post): View
    {
        return view('admin.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $post->update($this->validated($request, $post));

        return redirect()->route('admin.index');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.index');
    }

    private function validated(Request $request, ?Post $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('posts', 'slug')->ignore($post?->id)],
            'body' => ['required', 'string', 'max:100000'],
            'published' => ['required', 'boolean'],
            'premium' => ['sometimes', 'boolean'],
        ]);

        $data['premium'] = $data['premium'] ?? false;

        return $data;
    }
}
