@extends('admin.layout.app')

@section('page-title', $post->exists ? 'Edit Artikel' : 'Tulis Artikel')

@section('content')
    <a class="btn btn-sm btn-light mb-3" href="{{ route('admin.index') }}">&larr; Kembali ke dashboard</a>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
        @csrf
        @if ($post->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-lg-8">
                <div class="card"><div class="card-body">
                    <h2 class="card-title">Naskah Artikel</h2>
                    <div class="form-group">
                        <label for="title">Judul artikel</label>
                        <input id="title" name="title" class="form-control" maxlength="255" required value="{{ old('title', $post->title) }}">
                    </div>
                    <div class="form-group">
                        <label for="slug">Permalink</label>
                        <input id="slug" name="slug" class="form-control" maxlength="255" pattern="[a-z0-9]+(-[a-z0-9]+)*" aria-describedby="slug-help" value="{{ old('slug', $post->slug) }}">
                        <small id="slug-help" class="form-text text-muted">Kosongkan pada artikel baru untuk membuat permalink dari judul secara otomatis. Permalink artikel lama tetap sama jika kolom dikosongkan.</small>
                    </div>
                    <div class="form-group mb-0">
                        <label class="d-block font-weight-bold" for="body">Isi artikel</label>
                        <div class="btn-toolbar mb-2" role="group" aria-label="Format teks">
                            <button type="button" class="btn btn-outline-secondary" data-format="**"><strong>Tebal</strong></button>
                            <button type="button" class="btn btn-outline-secondary" data-format="*"><em>Miring</em></button>
                            <button type="button" class="btn btn-outline-secondary" data-format="heading">Subjudul</button>
                            <select id="article-color" class="custom-select custom-select-sm w-auto ml-2" aria-label="Warna teks">
                                <option value="primary">Biru</option><option value="danger">Merah</option><option value="success">Hijau</option>
                            </select>
                            <button type="button" class="btn btn-outline-secondary" data-format="color">Warna</button>
                        </div>
                        <div class="input-group input-group-sm mb-3">
                            <input id="editor-link" class="form-control" type="text" inputmode="url" aria-label="URL sumber" placeholder="https://alamat-sumber.com">
                            <div class="input-group-append"><button type="button" class="btn btn-outline-secondary" data-format="link">Sisipkan tautan</button></div>
                        </div>
                        <textarea id="body" name="body" class="form-control" rows="18" required>{{ old('body', $post->body) }}</textarea>
                        <p class="small text-muted mt-2">Pilih teks untuk memformatnya. Tempel gambar dari clipboard ke naskah, atau pilih file untuk menyisipkan di posisi kursor. Sisakan satu baris kosong antarparagraf.</p>
                        <input type="file" name="inline_uploads[]" id="inline-uploads" multiple hidden>
                        <label for="inline-picker" class="small">Sisipkan gambar ke naskah (maks. 6 gambar baru, 2 MB per gambar)</label>
                        <input type="file" class="form-control-file" id="inline-picker" accept="image/jpeg,image/png,image/webp" multiple>
                        <p id="editor-status" class="small text-info mt-2 mb-0" role="status"></p>
                    </div>
                </div></div>
            </div>
            <div class="col-lg-4">
                <div class="card"><div class="card-body">
                    <h2 class="card-title">Publikasi</h2>
                    <div class="form-group">
                        <label for="category">Kategori</label>
                        <select id="category" name="category" class="custom-select">
                            <option value="">Tanpa kategori</option>
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}" @if (old('category', $post->category) === $value) selected @endif>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="published">Status</label>
                        <select id="published" name="published" class="custom-select">
                            <option value="0" @if (! old('published', $post->published)) selected @endif>Draf</option>
                            <option value="1" @if (old('published', $post->published)) selected @endif>Terbit</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label for="premium">Akses artikel</label>
                        <select id="premium" name="premium" class="custom-select">
                            <option value="0" @if (! old('premium', $post->premium)) selected @endif>Gratis</option>
                            <option value="1" @if (old('premium', $post->premium)) selected @endif>Premium</option>
                        </select>
                    </div>
                </div></div>
                <div class="card"><div class="card-body">
                    <h2 class="card-title">Kredit Redaksi</h2>
                    <div class="form-group">
                        <label for="author-name">Nama yang ditampilkan</label>
                        <input id="author-name" name="author_name" class="form-control" maxlength="120" value="{{ old('author_name', $post->author_name) }}">
                    </div>
                    <div class="form-group mb-0">
                        <label for="author-role">Peran</label>
                        <select id="author-role" name="author_role" class="custom-select">
                            @foreach ($authorRoles as $role => $label)
                                <option value="{{ $role }}" @if (old('author_role', $post->author_role) === $role) selected @endif>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div></div>
                <div class="card"><div class="card-body">
                    <h2 class="card-title">Gambar Artikel</h2>
                    <div class="form-group border rounded p-3" data-drop-zone>
                        @if ($post->image)
                            <img class="img-fluid rounded mb-2" src="{{ asset($post->image) }}" alt="Sampul saat ini">
                            <div class="form-check mb-2"><input class="form-check-input" id="remove-cover" name="remove_cover" value="1" type="checkbox"><label class="form-check-label" for="remove-cover">Hapus sampul</label></div>
                        @endif
                        <label for="cover-upload">Gambar sampul</label>
                        <input class="form-control-file" id="cover-upload" type="file" name="cover_upload" accept="image/jpeg,image/png,image/webp">
                        <small class="form-text text-muted" role="status">Seret gambar sampul ke kotak ini atau pilih file.</small>
                    </div>
                    <div class="form-group border rounded p-3 mb-0" data-drop-zone>
                        @if ($post->body_image)
                            <img class="img-fluid rounded mb-2" src="{{ asset($post->body_image) }}" alt="Gambar pendukung saat ini">
                            <div class="form-check mb-2"><input class="form-check-input" id="remove-body-image" name="remove_body_image" value="1" type="checkbox"><label class="form-check-label" for="remove-body-image">Hapus gambar pendukung</label></div>
                        @endif
                        <label for="body-upload">Gambar pendukung di akhir artikel</label>
                        <input class="form-control-file" id="body-upload" type="file" name="body_upload" accept="image/jpeg,image/png,image/webp">
                        <small class="form-text text-muted" role="status">Seret gambar penutup ke kotak ini atau pilih file.</small>
                    </div>
                    <p class="small text-muted mt-2 mb-0">JPG, PNG, atau WebP, maksimal 4 MB per gambar.</p>
                </div></div>
                <button type="submit" class="btn btn-primary btn-block mb-4">Simpan Artikel</button>
            </div>
        </div>
    </form>
    <script>
        const articleBody = document.getElementById('body');
        const editorStatus = document.getElementById('editor-status');
        const permalink = document.getElementById('slug');
        document.getElementById('title').addEventListener('input', function () {
            if (!permalink.value) {
                permalink.placeholder = this.value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
            }
        });
        document.querySelectorAll('[data-format]').forEach(function (button) {
            button.addEventListener('click', function () {
                const start = articleBody.selectionStart;
                const end = articleBody.selectionEnd;
                const selected = articleBody.value.slice(start, end);
                const format = button.dataset.format;
                let replacement = format + (selected || 'teks') + format;
                if (format === 'heading') {
                    replacement = '\n\n#### ' + (selected || 'Subjudul') + '\n\n';
                } else if (format === 'color') {
                    replacement = '[warna:' + document.getElementById('article-color').value + ']' + (selected || 'teks') + '[/warna]';
                } else if (format === 'link') {
                    const input = document.getElementById('editor-link');
                    try {
                        const link = new URL(input.value.trim());
                        if (link.protocol !== 'https:' && link.protocol !== 'http:') throw new Error();
                        replacement = '[' + (selected.replace(/[\]\r\n]/g, ' ') || 'Tautan') + '](' + link.href.replace(/\)/g, '%29') + ')';
                        editorStatus.textContent = '';
                    } catch (error) {
                        editorStatus.textContent = 'Masukkan alamat yang diawali https:// atau http://.';
                        input.focus();
                        return;
                    }
                }
                articleBody.setRangeText(replacement, start, end, 'end');
                articleBody.focus();
            });
        });

        const permittedImages = ['image/jpeg', 'image/png', 'image/webp'];
        const inlineInput = document.getElementById('inline-uploads');
        const addInlineImages = function (images) {
            const files = new DataTransfer();
            for (const file of inlineInput.files) files.items.add(file);
            const markers = [];
            for (const file of images) {
                if (!permittedImages.includes(file.type) || file.size > 2 * 1024 * 1024 || files.items.length >= 6) {
                    editorStatus.textContent = 'Gunakan hingga 6 gambar JPG, PNG, atau WebP, maksimal 2 MB per gambar.';
                    return;
                }
                markers.push('[[foto-baru:' + files.items.length + ']]');
                files.items.add(file);
            }
            inlineInput.files = files.files;
            articleBody.setRangeText('\n\n' + markers.join('\n\n') + '\n\n', articleBody.selectionStart, articleBody.selectionEnd, 'end');
            editorStatus.textContent = markers.length + ' gambar ditambahkan. Gambar tampil pada artikel setelah disimpan.';
            articleBody.focus();
        };
        articleBody.addEventListener('paste', function (event) {
            const images = Array.from(event.clipboardData.files).filter(file => file.type.startsWith('image/'));
            if (images.length) {
                event.preventDefault();
                addInlineImages(images);
            }
        });
        document.getElementById('inline-picker').addEventListener('change', function () {
            if (this.files.length) addInlineImages(this.files);
            this.value = '';
        });

        document.querySelectorAll('[data-drop-zone]').forEach(function (zone) {
            const input = zone.querySelector('input[type="file"]');
            const status = zone.querySelector('[role="status"]');
            zone.addEventListener('dragover', function (event) { event.preventDefault(); });
            zone.addEventListener('drop', function (event) {
                event.preventDefault();
                const file = event.dataTransfer.files[0];
                if (!file || !permittedImages.includes(file.type) || file.size > 4 * 1024 * 1024) {
                    status.textContent = 'Pilih satu gambar JPG, PNG, atau WebP (maks. 4 MB).';
                    return;
                }
                const files = new DataTransfer();
                files.items.add(file);
                input.files = files.files;
                status.textContent = 'Dipilih: ' + file.name;
            });
            input.addEventListener('change', function () {
                if (input.files.length) status.textContent = 'Dipilih: ' + input.files[0].name;
            });
        });
    </script>
@endsection
