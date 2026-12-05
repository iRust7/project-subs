@extends('admin.layout.app')

@section('content')
<div class="blogapp-wrap">
    <nav class="blogapp-sidebar"><div data-simplebar class="nicescroll-bar"><div class="menu-content-wrap">
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-rounded btn-block mb-4">Create Post</a>
        <div class="menu-group"><ul class="nav nav-light navbar-nav flex-column"><li class="nav-item active"><a class="nav-link" href="{{ route('admin.index') }}"><span class="nav-link-text">Posts</span></a></li></ul></div>
    </div></div></nav>
    <div class="blogapp-content"><div class="blogapp-detail-wrap">
        <header class="blog-header"><div class="d-flex align-items-center"><a class="blogapp-title link-dark" href="{{ route('admin.index') }}"><h1>{{ $post->exists ? 'Edit Post' : 'Add New Post' }}</h1></a></div><div class="hk-sidebar-togglable"></div></header>
        <div class="blog-body"><div data-simplebar class="nicescroll-bar"><div class="container-fluid"><div class="row">
            <div class="col-xxl-9 col-lg-8">
                <form id="post-form" class="edit-post-form" method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
                    @csrf
                    @if ($post->exists) @method('PUT') @endif
                    @if ($errors->any()) <div class="alert alert-danger" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
                    <div class="form-group"><label class="form-label" for="title">Post Title</label><input id="title" name="title" class="form-control" maxlength="255" required value="{{ old('title', $post->title) }}" placeholder="Post Title"></div>
                    <div class="form-group"><label class="form-label" for="slug">Permalink</label><input id="slug" name="slug" class="form-control" maxlength="255" pattern="[a-z0-9]+(-[a-z0-9]+)*" required value="{{ old('slug', $post->slug) }}" placeholder="Permalink"></div>
                    <div class="card card-border rounded-top-start-0"><div class="card-body"><div class="tinymce-wrap"><label class="form-label" for="body">Post Content (plain text)</label><textarea id="body" name="body" class="form-control" rows="15" required>{{ old('body', $post->body) }}</textarea></div></div></div>
                </form>
            </div>
            <div class="col-xxl-3 col-lg-4"><div class="content-aside">
                <button form="post-form" type="submit" class="btn btn-primary btn-block mb-3">Save Post</button>
                 <div class="card card-border"><div class="card-body"><div class="form-group"><label class="form-label" for="published">Status</label><select id="published" name="published" form="post-form" class="form-select"><option value="0" @if (! old('published', $post->published)) selected @endif>Draft</option><option value="1" @if (old('published', $post->published)) selected @endif>Published</option></select></div><div class="form-group"><label class="form-label" for="premium">Akses artikel</label><select id="premium" name="premium" form="post-form" class="form-select"><option value="0" @if (! old('premium', $post->premium)) selected @endif>Gratis</option><option value="1" @if (old('premium', $post->premium)) selected @endif>Premium (akses uji coba tanpa pembayaran)</option></select></div></div></div>
            </div></div>
        </div></div></div></div></div>
    </div></div>
</div>
@endsection
