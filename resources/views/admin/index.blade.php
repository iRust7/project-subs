@extends('admin.layout.app')

@section('page-title', 'Dashboard Redaksi')

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card"><div class="card-body"><div class="row align-items-center">
                <div class="col"><h2 class="text-uppercase font-size-12 text-muted mb-3">Artikel terbit</h2><p class="h3 mb-0">{{ $publishedCount }}</p></div>
                <div class="col-auto"><span class="badge badge-soft-primary p-2"><i class="feather-file-text" aria-hidden="true"></i></span></div>
            </div></div></div>
        </div>
        <div class="col-md-4">
            <div class="card"><div class="card-body"><div class="row align-items-center">
                <div class="col"><h2 class="text-uppercase font-size-12 mb-3"><a class="text-muted" href="{{ route('admin.members') }}">Pembaca terdaftar</a></h2><p class="h3 mb-0">{{ $readerCount }}</p></div>
                <div class="col-auto"><span class="badge badge-soft-success p-2"><i class="feather-users" aria-hidden="true"></i></span></div>
            </div></div></div>
        </div>
        <div class="col-md-4">
            <div class="card"><div class="card-body"><div class="row align-items-center">
                <div class="col"><h2 class="text-uppercase font-size-12 mb-3"><a class="text-muted" href="{{ route('admin.payments') }}">Pesanan</a></h2><p class="h3 mb-0">{{ $orderCount }}</p></div>
                <div class="col-auto"><span class="badge badge-soft-info p-2"><i class="feather-credit-card" aria-hidden="true"></i></span></div>
            </div></div></div>
        </div>
    </div>

    <div class="row">
    <div class="col-xl-6">
    <section class="card" aria-labelledby="popular-heading">
        <div class="card-body">
            <h2 class="card-title" id="popular-heading">Artikel paling banyak dibuka</h2>
            <p class="card-subtitle text-muted mb-4">Jumlah pembukaan artikel, termasuk pratinjau. Bukan jumlah pembaca unik.</p>
            @if ($popularPosts->isEmpty())
                <p class="text-muted mb-0">Belum ada pembukaan artikel yang tercatat.</p>
            @else
                <canvas id="popular-articles-chart" height="175" role="img" aria-label="Grafik pembukaan artikel"></canvas>
                <details class="mt-3"><summary>Rincian pembukaan</summary>
                @foreach ($popularPosts as $popular)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1"><a class="text-dark mr-3" href="{{ route('admin.posts.edit', $popular) }}">{{ $popular->title }}</a><strong>{{ number_format($popular->view_count, 0, ',', '.') }}</strong></div>
                        <progress class="w-100" aria-label="Pembukaan: {{ $popular->title }}" value="{{ $popular->view_count }}" max="{{ $maxViews }}"></progress>
                    </div>
                @endforeach
                </details>
            @endif
        </div>
    </section>
    </div>
    <div class="col-xl-6">
        <section class="card" aria-labelledby="activity-heading"><div class="card-body">
            <h2 class="card-title" id="activity-heading">Aktivitas 7 Hari Terakhir</h2>
            <p class="card-subtitle text-muted mb-4">Pembaca baru dan pesanan dibuat per hari.</p>
            <canvas id="reader-activity-chart" height="175" role="img" aria-label="Grafik pembaca baru dan pesanan harian"></canvas>
        </div></section>
    </div>
    </div>

    <section class="card" aria-labelledby="reports-heading"><div class="card-body">
        <h2 class="card-title" id="reports-heading">Komentar Dilaporkan</h2>
        @if ($flaggedComments->isEmpty())<p class="text-muted mb-0">Belum ada laporan komentar.</p>@endif
        @foreach ($flaggedComments as $flagged)
            <div class="border-bottom pb-2 mb-2">
                <span class="badge badge-soft-warning">{{ $flagged->report_count }} laporan</span>
                <a href="{{ route('articles.show', ['slug' => $flagged->slug, 'comment' => $flagged->id]) }}#komentar-{{ $flagged->id }}">{{ $flagged->title }}</a>
                <p class="text-truncate mb-0">{{ $flagged->body }}</p>
            </div>
        @endforeach
    </div></section>

    <section class="card" aria-labelledby="articles-heading">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                <h2 class="card-title mb-2" id="articles-heading">Daftar Artikel</h2>
                <a href="{{ route('admin.posts.create') }}" class="btn btn-primary mb-2"><i class="feather-plus" aria-hidden="true"></i> Tulis Artikel</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light"><tr><th scope="col">Judul</th><th scope="col">Status</th><th scope="col">Diperbarui</th><th scope="col">Tindakan</th></tr></thead>
                    <tbody>
                        @if ($posts->isEmpty())<tr><td colspan="4" class="text-muted">Belum ada artikel.</td></tr>@endif
                        @foreach ($posts as $post)
                            <tr>
                                <th scope="row">{{ $post->title }}</th>
                                <td><span class="badge {{ $post->published ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $post->published ? 'Terbit' : 'Draf' }}</span></td>
                                <td class="text-nowrap">{{ $post->updated_at->format('d M Y') }}</td>
                                <td class="text-nowrap">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                                    <form class="d-inline" method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Hapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $posts->links('pagination::bootstrap-4') }}</div>
        </div>
    </section>
    <script src="{{ asset('drezoc-assets/js/chart.min.js') }}"></script>
    <script>
        const popularChart = document.getElementById('popular-articles-chart');
        if (popularChart) {
            new Chart(popularChart, {
                type: 'horizontalBar',
                data: {labels: @json($popularLabels), datasets: [{label: 'Pembukaan', data: @json($popularValues), backgroundColor: '#5369f8'}]},
                options: {responsive: true, legend: {display: false}, scales: {xAxes: [{ticks: {beginAtZero: true, precision: 0}}]}}
            });
        }
        new Chart(document.getElementById('reader-activity-chart'), {
            type: 'line',
            data: {labels: @json($activity['labels']), datasets: [
                {label: 'Pembaca baru', data: @json($activity['readers']), borderColor: '#5369f8', fill: false},
                {label: 'Pesanan', data: @json($activity['orders']), borderColor: '#1ca881', fill: false}
            ]},
            options: {responsive: true, scales: {yAxes: [{ticks: {beginAtZero: true, precision: 0}}]}}
        });
    </script>
@endsection
