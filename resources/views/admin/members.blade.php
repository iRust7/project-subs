@extends('admin.layout.app')

@section('page-title', 'Pembaca')

@section('content')
    <section class="card"><div class="card-body">
        <h2 class="card-title">Akun Pembaca</h2>
        <p class="text-muted">Pantau akses dan kelola akun pembaca INS.</p>
        @if (session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
        <div class="table-responsive"><table class="table table-hover mb-0"><thead class="thead-light"><tr><th>Nama</th><th>Email</th><th>Akses pengenalan</th><th>Akses berlangganan</th><th>Status akun</th><th>Tindakan</th></tr></thead><tbody>
            @forelse ($members as $member)
                <tr><td><span class="d-block text-high-em">{{ $member->name }}</span></td><td class="text-truncate">{{ $member->email }}</td>
                    <td>{{ ! $member->banned_at && $member->demo_access_expires_at?->isFuture() ? 'Aktif' : 'Tidak aktif' }}</td>
                    <td>{{ ! $member->banned_at && $member->has_paid_access ? 'Aktif' : 'Tidak aktif' }}</td>
                    <td><span class="badge {{ $member->banned_at ? 'badge-soft-danger' : 'badge-soft-success' }}">{{ $member->banned_at ? 'Diblokir' : ($member->is_admin ? 'Administrator' : 'Aktif') }}</span></td>
                    <td>
                        @if (! $member->is_admin)
                            <div class="d-flex flex-wrap">
                                <form class="mr-2 mb-1" method="POST" action="{{ $member->banned_at ? route('admin.members.unban', $member) : route('admin.members.ban', $member) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">{{ $member->banned_at ? 'Buka blokir' : 'Blokir' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.members.destroy', $member) }}" onsubmit="return confirm('Hapus akun pembaca ini? Riwayat pesanan tetap disimpan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </td></tr>
            @empty
                <tr><td colspan="6">Belum ada pembaca.</td></tr>
            @endforelse
        </tbody></table></div>
        <div class="mt-3">{{ $members->links('pagination::bootstrap-4') }}</div>
    </div></section>
@endsection
