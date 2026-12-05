@extends('admin.layout.app')

@section('content')
<div class="contactapp-wrap"><div class="contactapp-content"><div class="contactapp-detail-wrap">
    <header class="contact-header"><div class="d-flex align-items-center"><span class="contactapp-title link-dark"><h1>Newsletter</h1></span></div><div class="hk-sidebar-togglable"></div></header>
    <div class="contact-body"><div data-simplebar class="nicescroll-bar"><div class="contact-list-view">
        <p>Addresses are stored only; no emails are sent.</p>
        <table class="table nowrap w-100 mb-5"><thead><tr><th>Normalized email</th><th>Created at</th></tr></thead><tbody>
            @forelse ($subscribers as $subscriber)
                <tr><td class="text-truncate">{{ $subscriber->email }}</td><td>{{ $subscriber->created_at?->format('d M Y H:i') }}</td></tr>
            @empty
                <tr><td colspan="2">No subscribers yet.</td></tr>
            @endforelse
        </tbody></table>
        {{ $subscribers->links() }}
    </div></div></div>
</div></div></div>
@endsection
