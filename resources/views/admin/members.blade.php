@extends('admin.layout.app')

@section('content')
<div class="contactapp-wrap"><div class="contactapp-content"><div class="contactapp-detail-wrap">
    <header class="contact-header"><div class="d-flex align-items-center"><span class="contactapp-title link-dark"><h1>Members</h1></span></div><div class="hk-sidebar-togglable"></div></header>
    <div class="contact-body"><div data-simplebar class="nicescroll-bar"><div class="contact-list-view">
        <table class="table nowrap w-100 mb-5"><thead><tr><th>Name</th><th>Email Address</th><th>TEST access</th><th>Paid active access</th></tr></thead><tbody>
            @forelse ($members as $member)
                <tr><td><span class="d-block text-high-em">{{ $member->name }}</span></td><td class="text-truncate">{{ $member->email }}</td>
                    <td><span class="badge {{ $member->demo_access_expires_at?->isFuture() ? 'badge-soft-warning' : 'badge-light' }}">{{ $member->demo_access_expires_at?->isFuture() ? 'Active TEST' : 'Inactive' }}</span></td>
                    <td><span class="badge {{ $member->has_paid_access ? 'badge-soft-success' : 'badge-light' }}">{{ $member->has_paid_access ? 'Active paid' : 'Inactive' }}</span></td></tr>
            @empty
                <tr><td colspan="4">No members yet.</td></tr>
            @endforelse
        </tbody></table>
        {{ $members->links() }}
    </div></div></div>
</div></div></div>
@endsection
