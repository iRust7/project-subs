@extends('admin.layout.app')

@section('page-title', 'Buletin')

@section('content')
    <section class="card"><div class="card-body">
        <h2 class="card-title">Daftar Pelanggan Buletin</h2>
        <p class="text-muted">Alamat disimpan untuk daftar pelanggan. Halaman ini tidak mengirim email.</p>
        <div class="table-responsive"><table class="table table-hover mb-0"><thead class="thead-light"><tr><th>Email</th><th>Terdaftar</th></tr></thead><tbody>
            @forelse ($subscribers as $subscriber)
                <tr><td class="text-truncate">{{ $subscriber->email }}</td><td>{{ $subscriber->created_at?->format('d M Y H:i') }}</td></tr>
            @empty
                <tr><td colspan="2">Belum ada pelanggan buletin.</td></tr>
            @endforelse
        </tbody></table></div>
        <div class="mt-3">{{ $subscribers->links('pagination::bootstrap-4') }}</div>
    </div></section>
@endsection
