@extends('admin.layout.app')

@section('content')
<div class="blogapp-wrap">
    <nav class="blogapp-sidebar"><div data-simplebar class="nicescroll-bar"><div class="menu-content-wrap">
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-rounded btn-block mb-4">Create Post</a>
        <div class="menu-group"><ul class="nav nav-light navbar-nav flex-column"><li class="nav-item active"><a class="nav-link" href="{{ route('admin.index') }}"><span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="users"></i></span></span><span class="nav-link-text">Posts</span></a></li></ul></div>
    </div></div></nav>
    <div class="blogapp-content"><div class="blogapp-detail-wrap">
        <header class="blog-header"><div class="d-flex align-items-center"><a class="blogapp-title link-dark" href="{{ route('admin.index') }}"><h1>Posts</h1></a></div><div class="hk-sidebar-togglable"></div></header>
        <div class="blog-body"><div data-simplebar class="nicescroll-bar"><div class="post-list">
            <ul class="nav nav-tabs nav-line nav-icon nav-light"><li class="nav-item"><span class="nav-link active"><span class="nav-link-text">All Posts</span></span></li></ul>
            <div class="tab-content"><div class="tab-pane fade show active" id="all_post">
                <table id="datable_1" class="table nowrap w-100 mb-5"><thead><tr><th>ID</th><th>Title</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>
                    @foreach ($posts as $post)
                    <tr><td>{{ $post->id }}</td><td class="mw-250p text-truncate text-high-em">{{ $post->title }}</td><td>{{ $post->published ? 'Published' : 'Draft' }}</td><td>{{ $post->updated_at->format('d M Y') }}</td><td>
                        <a href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}">@csrf @method('DELETE')<button type="submit" class="btn btn-link">Delete</button></form>
                    </td></tr>
                    @endforeach
                </tbody></table>
                {{ $posts->links() }}
            </div></div>
        </div></div></div>
    </div></div>
</div>
@endsection
