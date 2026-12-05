@extends('admin.layout.app')

@section('content')
<div class="invoiceapp-wrap"><div class="invoiceapp-content"><div class="invoiceapp-detail-wrap">
    <header class="invoice-header"><div class="d-flex align-items-center"><span class="invoiceapp-title link-dark"><h1>Payments <span class="badge badge-soft-warning">SANDBOX</span></h1></span></div><div class="hk-sidebar-togglable"></div></header>
    <div class="invoice-body"><div data-simplebar class="nicescroll-bar"><div class="invoice-list-view">
        <table class="table nowrap w-100 mb-5"><thead><tr><th>Owner email</th><th>Order ID</th><th>Amount (IDR)</th><th>Status</th><th>Created at</th><th>Paid at</th></tr></thead><tbody>
            @forelse ($payments as $payment)
                <tr><td class="text-truncate">{{ $payment->owner_email }}</td><td>{{ $payment->order_id }}</td><td>{{ number_format($payment->amount) }}</td>
                    <td><span class="badge {{ $payment->status === 'paid' ? 'badge-soft-success' : 'badge-light' }}">{{ $payment->status }}</span></td>
                    <td>{{ $payment->created_at?->format('d M Y H:i') }}</td><td>{{ $payment->paid_at?->format('d M Y H:i') ?? '—' }}</td></tr>
            @empty
                <tr><td colspan="6">No payments yet.</td></tr>
            @endforelse
        </tbody></table>
        {{ $payments->links() }}
    </div></div></div>
</div></div></div>
@endsection
