@extends('admin.layout.app')

@section('page-title', 'Riwayat Transaksi')

@section('content')
    <section class="card"><div class="card-body">
        <h2 class="card-title">Pesanan INS Premium</h2>
        <p class="text-muted">Filter pesanan dan periksa status pembayaran dari Midtrans.</p>
        @if (session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
        @error('payment')<div class="alert alert-danger" role="alert">{{ $message }}</div>@enderror
        <form action="{{ route('admin.payments') }}" method="GET" class="d-flex flex-wrap align-items-center mb-4">
            <label class="mr-2 mb-0" for="payment-status">Status</label>
            <select name="status" id="payment-status" class="custom-select w-auto mr-2">
                <option value="">Semua transaksi</option>
                @foreach ($statuses as $value => $label)<option value="{{ $value }}" @if ($selectedStatus === $value) selected @endif>{{ $label }}</option>@endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary">Filter</button>
        </form>
        <div class="table-responsive"><table class="table table-hover mb-0"><thead class="thead-light"><tr><th>Email</th><th>Pesanan</th><th>Jumlah</th><th>Status</th><th>Dibuat</th><th>Dikonfirmasi</th><th>Tindakan</th></tr></thead><tbody>
            @forelse ($payments as $payment)
                <tr><td>{{ $payment->owner_email }}</td><td>{{ $payment->order_id }}</td><td>Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $payment->status === 'paid' ? 'badge-soft-success' : 'badge-light' }}">{{ $statuses[$payment->status] ?? $payment->status }}</span></td>
                    <td>{{ $payment->created_at?->format('d M Y H:i') }}</td><td>{{ $payment->paid_at?->format('d M Y H:i') ?? '—' }}</td>
                    <td><form method="POST" action="{{ route('admin.payments.refresh', $payment) }}">@csrf<button type="submit" class="btn btn-outline-secondary btn-sm">Periksa di Midtrans</button></form></td></tr>
            @empty
                <tr><td colspan="7">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody></table></div>
        <div class="mt-3">{{ $payments->links('pagination::bootstrap-4') }}</div>
    </div></section>
@endsection
