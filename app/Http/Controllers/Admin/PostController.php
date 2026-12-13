<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PostController extends Controller
{
    public function create(): View
    {
        return view('admin.form', ['post' => new Post, 'categories' => Post::CATEGORIES, 'authorRoles' => Post::AUTHOR_ROLES]);
    }

    public function store(Request $request): RedirectResponse
    {
        Post::create($this->validated($request));

        return redirect()->route('admin.index');
    }

    public function edit(Post $post): View
    {
        return view('admin.form', ['post' => $post, 'categories' => Post::CATEGORIES, 'authorRoles' => Post::AUTHOR_ROLES]);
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
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('posts', 'slug')->ignore($post?->id)],
            'body' => ['required', 'string', 'max:100000'],
            'published' => ['required', 'boolean'],
            'premium' => ['sometimes', 'boolean'],
            'category' => ['nullable', 'string', Rule::in(array_keys(Post::CATEGORIES))],
            'author_name' => ['nullable', 'string', 'max:120'],
            'author_role' => ['nullable', Rule::in(array_keys(Post::AUTHOR_ROLES))],
            'cover_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'body_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'inline_uploads' => ['sometimes', 'array', 'list', 'max:6'],
            'inline_uploads.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_cover' => ['sometimes', 'boolean'],
            'remove_body_image' => ['sometimes', 'boolean'],
        ]);

        $data['premium'] = $data['premium'] ?? false;
        $data['slug'] = $data['slug'] ?? $post?->slug ?? $this->availableSlug($data['title']);
        if (array_key_exists('author_name', $data) && $data['author_name'] === null) {
            $data['author_role'] = null;
        }

        preg_match_all('/\[\[foto-baru:(\d+)\]\]/', $data['body'], $markers);
        $uploads = $data['inline_uploads'] ?? [];
        $positions = array_unique($markers[1]);
        foreach ($positions as $position) {
            if (! isset($uploads[$position])) {
                throw ValidationException::withMessages(['body' => 'Tempel ulang gambar dalam artikel sebelum menyimpan.']);
            }
        }
        foreach ($positions as $position) {
            $path = $uploads[$position]->store('article-uploads', 'public');
            abort_if($path === false, 500, 'Gambar gagal disimpan.');
            $data['body'] = str_replace('[[foto-baru:'.$position.']]', '[[foto:'.basename($path).']]', $data['body']);
        }
        unset($data['inline_uploads']);

        foreach (['cover_upload' => ['image', 'remove_cover'], 'body_upload' => ['body_image', 'remove_body_image']] as $input => [$column, $remove]) {
            if ($request->hasFile($input)) {
                $path = $request->file($input)->store('article-uploads', 'public');
                abort_if($path === false, 500, 'Gambar gagal disimpan.');
                $data[$column] = 'storage/'.$path;
            } elseif ($request->boolean($remove)) {
                $data[$column] = null;
            }
            unset($data[$input], $data[$remove]);
        }

        return $data;
    }

    private function availableSlug(string $title): string
    {
        $base = rtrim(substr(Str::slug($title), 0, 230), '-') ?: 'artikel';
        $slug = $base;
        for ($suffix = 2; Post::where('slug', $slug)->exists(); $suffix++) {
            $slug = $base.'-'.$suffix;
        }

        return $slug;
    }
}
