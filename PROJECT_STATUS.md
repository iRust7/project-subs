# Status proyek — Indonesia News Special (INS)

Dokumen ini mencatat **implementasi yang ada sekarang**, bukan rencana fitur. Root aplikasi Laravel: `C:\laragon\www\framework2026\aznews\project-subs\`. Semua path di bawah relatif terhadap root tersebut. Slogan: **Berita Terkini Indonesia**. `PROJECT_HANDOVER.md` adalah handover awal; beberapa batas awalnya (misalnya larangan `@include` dan fokus hanya pada templat) telah diubah oleh instruksi pengguna berikutnya. Dokumen ini menjelaskan keadaan aktual tanpa mengubah handover awal.

## 1. Apa yang sudah dibuat

- Situs berita publik: HTML AZ News dikonversi ke halaman Blade; header, footer, head, dan script dipisah ke `landing/layout/`. Markup, class, aset, dan komentar sumber dipertahankan sebisa mungkin.
- Panel pengelolaan post: templat Venix sebelumnya diganti Jampack Classic. Ada daftar post, form buat/ubah, hapus, status draf/terbit, dan pilihan gratis/premium. Panel dilindungi login dan izin admin; **bukan seluruh fitur demo Jampack**.
- Pembaca: registrasi, login, logout, artikel dari database, serta newsletter yang menyimpan email. Post draf tidak muncul publik.
- Langganan: halaman paket menampilkan **harga ilustrasi Rp29.000/30 hari**, manfaat, dan pilihan QRIS/dompet digital/transfer bank **sebagai ilustrasi**, bukan kanal transaksi. Pengguna masuk dahulu untuk mengaktifkan **akses TEST sekali selama 30 hari**; akses artikel premium diperiksa server. **Tidak ada pembayaran sungguhan, tanda terima, perpanjangan, ataupun hak langganan berbayar.**
- Lima artikel dan lima gambar dari `templates/raw-resource/` diimpor ke post terbit melalui seeder khusus. Teks sumber yang terpotong/berulang tidak ditambahi fakta baru.
- Identitas INS menggantikan merek lama dalam tampilan aktif. Logo gambar publik asal templat dibatasi ukurannya melalui CSS; aksen utama diganti charcoal. Kredit/lisensi templat tidak dihapus.

## 2. Peta folder dan pemisahan file

```text
project-subs/
├── PROJECT_HANDOVER.md                 # instruksi/rencana awal; bukan status implementasi
├── PROJECT_STATUS.md                   # dokumen ini
├── app/
│   ├── Console/Commands/ProvisionAdministrator.php
│   ├── Http/Controllers/
│   │   ├── Admin/{DashboardController,PostController}.php
│   │   ├── Auth/{LoginController,RegisterController}.php
│   │   ├── {HomeController,NewsController,BlogController,PageController}.php
│   │   └── {NewsletterController,SubscriptionController}.php
│   ├── Models/{User,Post,NewsletterSubscriber}.php
│   └── Providers/AppServiceProvider.php # gate manage-posts
├── routes/{web,newsletter}.php
├── resources/views/
│   ├── landing/
│   │   ├── layout/{app,head,header,footer,scripts}.blade.php
│   │   ├── {home,categori,about,latest_news,contact,elements}.blade.php
│   │   ├── {blog,single-blog,details,subscribe,register}.blade.php
│   └── admin/
│       ├── layout/{app,head,topbar,sidebar,scripts}.blade.php
│       └── {index,form,login}.blade.php
├── database/
│   ├── migrations/                      # users, posts, newsletter, gambar, premium, akses TEST
│   ├── seeders/{DatabaseSeeder,RawNewsSeeder}.php
│   └── database.sqlite                  # bila menggunakan SQLite lokal
├── public/
│   ├── news-assets/assets/              # salinan aset situs publik AZ News
│   │   ├── css/charcoal.css             # override warna dan batas ukuran logo
│   │   └── img/articles/                # lima gambar hasil salin dari raw-resource/gambar
│   └── jampack-assets/                  # salinan dist/, vendors/, favicon Jampack
│       └── dist/css/charcoal.css        # override warna admin
├── templates/
│   ├── aznews-template/                 # sumber HTML/CSS/JS publik; jangan edit untuk runtime
│   ├── jampack_themeforest_pack/        # sumber HTML/CSS/JS admin/auth
│   ├── Venix-admin-template/            # templat lama; bukan admin aktif
│   └── raw-resource/{Konten_Berita.md,gambar/}
└── tests/{Feature,Unit}/
```

**Alur Blade:** halaman `landing/*.blade.php` memakai `@extends('landing.layout.app')`, mengisi `@section('content')`; layout menggabungkan file `landing/layout/` memakai `@include`, lalu `@yield('content')`. Admin menggunakan pola serupa di `admin/layout/`. Folder tersebut bernama **`layout`**, bukan `partials`. Halaman login dan register berdiri sendiri mengikuti halaman autentikasi Jampack. Isi post dioutput dengan `{{ }}` agar HTML dari database tidak dieksekusi. Pemisahan controller mengikuti tanggung jawab fitur, bukan satu controller besar.

## 3. Asal templat → halaman Blade

| Sumber di `templates/` | Halaman aplikasi | Keterangan |
|---|---|---|
| `aznews-template/index.html` | `landing/home.blade.php` | Beranda dan kartu post terbit; sisa konten contoh templat masih ada. |
| `aznews-template/categori.html` | `landing/categori.blade.php` | Tab “Semua” menampilkan post terbit; tab kategori lain masih contoh, bukan filter DB. |
| `aznews-template/latest_news.html` | `landing/latest_news.blade.php` | Post terbit terbaru dalam markup berita; fallback contoh saat kosong. |
| `aznews-template/about.html` | `landing/about.blade.php` | Halaman informasi templat. |
| `aznews-template/contact.html` | `landing/contact.blade.php` | Form kontak **tidak mengirim**; peta tidak aktif. |
| `aznews-template/elements.html` | `landing/elements.blade.php` | Galeri elemen UI templat. |
| `aznews-template/blog.html` | `landing/blog.blade.php` | Tampilan blog contoh, belum daftar post DB. |
| `aznews-template/single-blog.html` | `landing/single-blog.blade.php` | Blog detail contoh, bukan `/articles/{slug}`. |
| `aznews-template/details.html` | `landing/details.blade.php` | Dipakai untuk detail contoh dan artikel DB. |
| Komponen kartu/tombol AZ News yang sudah tersedia | `landing/subscribe.blade.php` | Halaman paket dan aktivasi TEST; **tidak ada** HTML sumber khusus paket. |
| `jampack_themeforest_pack/html/classic/posts.html` | `admin/index.blade.php` | Daftar post, bukan seluruh dashboard demo. |
| `jampack_themeforest_pack/html/classic/add-new-post.html` | `admin/form.blade.php` | Form buat/ubah post. |
| Halaman login/signup Jampack Classic | `admin/login.blade.php`, `landing/register.blade.php` | Form disesuaikan untuk autentikasi Laravel. |

File bersama berasal dari header/footer/head/script templat masing-masing. Aset di HTML sumber **tidak** dilayani langsung: Laravel mengakses salinan `public/...` melalui `asset('news-assets/...')` dan `asset('jampack-assets/...')`. CSS `charcoal.css` dimuat setelah CSS asal agar hanya warna/ukuran yang dioverride. Logo gambar `logo.png` (header/sticky) dan `logo2_footer.png` (footer) berukuran asli 2172×724 piksel; CSS membatasi ukuran tampilannya sambil mempertahankan file asal dan teks INS. Jangan hapus komentar dan tautan kredit Colorlib pada footer.

## 4. Alur data, autentikasi, dan akses

**Post:** `posts` menyimpan `title`, `slug` unik, `body` teks biasa, `published` (default `false`), `image` nullable, dan `premium` (default `false`). `Admin/PostController` memvalidasi dan menangani buat/ubah/hapus; dashboard menampilkan post terbaru dengan pagination. Form admin belum mendukung unggah gambar; gambar impor tetap dipakai. `/`, `/categori`, `/latest_news` mengambil maksimal 12 post terbit terbaru. `/articles/{slug}` hanya menerima slug post terbit (post draf/slug tidak dikenal: 404). `/details` adalah detail contoh statis, **bukan** jalan belakang ke post DB.

**Admin:** registrasi umum tidak membuat administrator (`is_admin` default `false`). `Gate::define('manage-posts', ...)` memeriksa flag itu. Seluruh route `/admin...` menggunakan `auth` + `can:manage-posts`; pembaca biasa mendapat 403. Login meregenerasi sesi; logout menginvalidasi sesi dan token CSRF. Command terminal `app:provision-administrator` membuat admin baru melalui password tersembunyi; tidak mempromosikan email yang sudah terdaftar.

**Newsletter:** form di `landing/layout/footer.blade.php` POST ke `/newsletter` dengan CSRF, validasi email, normalisasi huruf kecil, keunikan DB, pesan berhasil/gagal, dan pembatasan request. Email disimpan dalam `newsletter_subscribers`; **belum ada pengiriman email**, fitur unsubscribe, atau hak baca premium dari newsletter.

**Akses TEST premium:** pembaca mendaftar/masuk dahulu. POST `/subscribe/activate` mensyaratkan `auth`, CSRF web, throttle, dan **menolak seluruh input paket/harga/metode pembayaran**. Aktivasi melakukan update bersyarat satu kali pada `users.demo_access_activated_at`, dengan `demo_access_expires_at` 30 hari berikutnya. Pengulangan POST tidak memperpanjang akses; akses yang lewat tanggal kedaluwarsa tidak bisa diaktifkan ulang. Saat membaca artikel premium, controller hanya menyerahkan cuplikan terbatas ke Blade kecuali pengguna terautentikasi dan tanggal kedaluwarsa masih di masa depan. Admin dan pendaftar newsletter tidak mendapat pengecualian otomatis. Ini **simulasi akses**, bukan bukti transaksi: QRIS, e-wallet, dan transfer bank di halaman hanyalah teks ilustrasi, tanpa QR, rekening, gateway, penagihan, atau konfirmasi pembayaran.

## 5. Daftar rute aktif

| Metode | URL | Nama | Kegunaan |
|---|---|---|---|
| GET | `/` | `home` | Beranda. |
| GET | `/categori`, `/latest_news` | `categori`, `latest_news` | Halaman berita. |
| GET | `/articles/{slug}` | `articles.show` | Artikel terbit, dengan pembatasan premium server-side. |
| GET | `/about`, `/contact`, `/elements`, `/blog`, `/single-blog`, `/details` | Sesuai URL tanpa `/` | Halaman asal templat; sebagian konten statis. |
| GET | `/subscribe` | `subscribe.show` | Harga/manfaat ilustrasi, status akses TEST. |
| POST | `/subscribe/activate` | `subscribe.activate` | Aktivasi TEST sekali; wajib login; throttle. |
| GET/POST | `/register` | `register`, `register.store` | Registrasi pembaca; POST dibatasi; guest. |
| GET/POST | `/login` | `login`, `login.store` | Login pembaca/admin; POST dibatasi. |
| POST | `/logout` | `logout` | Logout pengguna login. |
| POST | `/newsletter` | `newsletter.store` | Simpan email newsletter; dibatasi. |
| GET | `/admin` | `admin.index` | Daftar post; admin saja. |
| GET/POST | `/admin/posts/create`, `/admin/posts` | `admin.posts.create`, `admin.posts.store` | Form/simpan post; admin saja. |
| GET/PUT/DELETE | `/admin/posts/{post}/edit`, `/admin/posts/{post}` | `admin.posts.edit`, `.update`, `.destroy` | Ubah/hapus post; admin saja. |

Definisi lengkap ada di `routes/web.php` dan `routes/newsletter.php`; nama route dalam Blade harus cocok. Route web memakai middleware web Laravel (termasuk perlindungan CSRF untuk form POST).

## 6. Sumber dan impor lima artikel

`templates/raw-resource/Konten_Berita.md` adalah teks sumber; `templates/raw-resource/gambar/` berisi `01-toko-ipul-brilink.jpg`, `02-pakistan-arab-saudi.jpg`, `03-mardani-pemilihan-cawapres.jpg`, `04-binance-tokenisasi-saham.jpg`, dan `05-kecelakaan-tol-jagorawi.jpg`. Salinannya sudah berada di `public/news-assets/assets/img/articles/` dengan nama yang sama. `database/seeders/RawNewsSeeder.php` membaca Markdown saat dijalankan, mengharapkan tepat lima artikel dan gambar publiknya, lalu menjalankan `firstOrCreate` berdasarkan slug: **seed ulang tidak menimpa edit post yang ada**. Post awal berstatus terbit dan gratis. Seeder tidak menyalin gambar secara otomatis. Artikel Toko Ipul dan kecelakaan terpotong dalam sumber; Binance mengandung paragraf berulang. Tampilkan sumber apa adanya; periksa hak penggunaan konten/gambar sebelum publikasi sebenarnya.

`DatabaseSeeder` default hanya membuat `Test User` dan **tidak menjalankan** `RawNewsSeeder`. Gunakan seeder khusus jika data berita diperlukan di database lain.

## 7. Menjalankan di Laragon

1. Set document root aplikasi ke `project-subs/public` (jangan arahkan web server ke `templates/` atau root proyek).
2. Gunakan PHP Laragon dengan driver database yang sesuai. Pada mesin pengembangan ini, `C:\php\php.exe` tidak mempunyai `pdo_sqlite`; `C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe` mempunyai `pdo_sqlite`. Default konfigurasi DB Laravel adalah SQLite kecuali `.env` memilih yang lain. Simpan `.env` dan `APP_KEY` lokal; jangan masukkan secret ke dokumentasi/repository.
3. Dari root `project-subs/`, jalankan perintah di bawah dengan PHP Laragon (ganti `php` dengan path executable lengkap bila PATH masih menunjuk `C:\php\php.exe`):

```bash
php artisan key:generate             # hanya jika APP_KEY masih kosong; jangan regenerasi key yang sudah dipakai
php artisan migrate --no-interaction
php artisan db:seed --class=RawNewsSeeder --no-interaction
php artisan app:provision-administrator admin@example.com "Nama Admin"
php artisan route:list --except-vendor
php artisan test --compact
```

`app:provision-administrator` **harus dari terminal interaktif**: password minimal 12 karakter dimasukkan lewat prompt tersembunyi dan dikonfirmasi. Jangan memasukkan password sebagai argumen command. Jangan gunakan `migrate:fresh` pada database berisi data penting: perintah itu menghapus tabel. Untuk mengubah user admin yang ada, jangan membuka registrasi atau memberi admin otomatis.

## 8. Status verifikasi dan batas pekerjaan

Pada verifikasi terakhir yang dijalankan dalam sesi pengembangan: `php artisan view:cache` berhasil, seluruh migrasi yang diperlukan berstatus **Ran**, dan **39 tes lulus (1.292 asersi)** memakai PHP Laragon. Angka ini adalah hasil saat itu, bukan janji untuk perubahan mendatang; ulangi tes sesudah perubahan kode. Tes mencakup otorisasi admin, CRUD dan validasi, draft, escape output, impor ulang artikel, newsletter, registrasi/login, aktivasi TEST sekali, akses kedaluwarsa, dan paywall di server.

**Belum selesai sebagai produk riil:** tidak ada gateway pembayaran atau status transaksi tervalidasi; kanal QRIS/e-wallet/bank bukan checkout; tidak ada penagihan/perpanjangan; newsletter tidak mengirim pesan; tidak ada unggah gambar; kontak dan komentar tidak memproses kiriman; pencarian, tanggal/cuaca, media sosial, beberapa kategori/blog/kartu, dan tautan `#` masih contoh. Bila hendak membangun pembayaran sungguhan, tentukan dahulu paket/harga sah, penyedia pembayaran, webhook/verifikasi transaksi di server, masa berlaku dan refund, serta aturan akses yang disetujui. Jangan mengubah “aktivasi TEST” menjadi label “pembayaran berhasil” tanpa transaksi yang diverifikasi.
