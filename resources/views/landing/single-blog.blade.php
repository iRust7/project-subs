@extends('landing.layout.app')

@section('content')
   <section class="blog_area single-post-area section-padding">
      <div class="container">
         <div class="row">
            <div class="col-lg-8 posts-list">
               <div class="single-post">
                  <div class="feature-img">
                      <img class="img-fluid" src="{{ asset('news-assets/assets/img/blog/single_blog_1.png') }}" alt="">
                  </div>
                  <div class="blog_details">
                     <h2>Teks demo tentang ikan, hewan, dan lautan
                        dengan kalimat yang tidak utuh
                     </h2>
                     <ul class="blog-info-link mt-3 mb-4">
                         <li><a href="#"><i class="fa fa-user"></i> Perjalanan, Gaya Hidup</a></li>
                         <li><a href="#"><i class="fa fa-comments"></i> 03 Komentar</a></li>
                     </ul>
                     <p class="excert">
                         Pelatihan intensif MCSE memiliki pendukung dan penentangnya. Sebagian orang tidak mengerti mengapa Anda
                         perlu mengeluarkan uang untuk pelatihan, padahal bahan belajar MCSE bisa didapat sendiri dengan
                         biaya jauh lebih rendah. Namun, siapa yang memiliki tekad
                     </p>
                     <p>
                         Pelatihan intensif MCSE memiliki pendukung dan penentangnya. Sebagian orang tidak mengerti mengapa Anda
                         perlu mengeluarkan uang untuk pelatihan, padahal bahan belajar MCSE bisa didapat sendiri dengan
                         biaya jauh lebih rendah. Namun, siapa yang memiliki tekad untuk benar-benar mengikuti
                         pelatihan MCSE secara mandiri? Siapa yang benar-benar memiliki tekad
                     </p>
                     <div class="quote-wrapper">
                        <div class="quotes">
                            Pelatihan intensif MCSE memiliki pendukung dan penentangnya. Sebagian orang tidak mengerti mengapa Anda
                            perlu mengeluarkan uang untuk pelatihan, padahal bahan belajar MCSE bisa didapat sendiri dengan
                            biaya jauh lebih rendah. Namun, siapa yang memiliki tekad untuk benar-benar mengikuti
                            pelatihan MCSE secara mandiri?
                        </div>
                     </div>
                     <p>
                         Pelatihan intensif MCSE memiliki pendukung dan penentangnya. Sebagian orang tidak mengerti mengapa Anda
                         perlu mengeluarkan uang untuk pelatihan, padahal bahan belajar MCSE bisa didapat sendiri dengan
                         biaya jauh lebih rendah. Namun, siapa yang memiliki tekad
                     </p>
                     <p>
                         Pelatihan intensif MCSE memiliki pendukung dan penentangnya. Sebagian orang tidak mengerti mengapa Anda
                         perlu mengeluarkan uang untuk pelatihan, padahal bahan belajar MCSE bisa didapat sendiri dengan
                         biaya jauh lebih rendah. Namun, siapa yang memiliki tekad untuk benar-benar mengikuti
                         pelatihan MCSE secara mandiri? Siapa yang benar-benar memiliki tekad
                     </p>
                  </div>
               </div>
               <div class="navigation-top">
                  <div class="d-sm-flex justify-content-between text-center">
                      <p class="like-info"><span class="align-middle"><i class="fa fa-heart"></i></span> Lily dan 4
                         orang menyukai ini</p>
                     <div class="col-sm-4 text-center my-2 my-sm-0">
                        <!-- <p class="comment-count"><span class="align-middle"><i class="fa fa-comment"></i></span> 06 Comments</p> -->
                     </div>
                     <ul class="social-icons">
                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fab fa-dribbble"></i></a></li>
                        <li><a href="#"><i class="fab fa-behance"></i></a></li>
                     </ul>
                  </div>
                  <div class="navigation-area">
                     <div class="row">
                        <div
                           class="col-lg-6 col-md-6 col-12 nav-left flex-row d-flex justify-content-start align-items-center">
                           <div class="thumb">
                              <a href="#">
                                  <img class="img-fluid" src="{{ asset('news-assets/assets/img/post/preview.png') }}" alt="">
                              </a>
                           </div>
                           <div class="arrow">
                              <a href="#">
                                 <span class="lnr text-white ti-arrow-left"></span>
                              </a>
                           </div>
                           <div class="detials">
                               <p>Tulisan Sebelumnya</p>
                              <a href="#">
                                  <h4>Luar Angkasa, Perbatasan Terakhir</h4>
                              </a>
                           </div>
                        </div>
                        <div
                           class="col-lg-6 col-md-6 col-12 nav-right flex-row d-flex justify-content-end align-items-center">
                           <div class="detials">
                               <p>Tulisan Berikutnya</p>
                              <a href="#">
                                  <h4>Dasar-Dasar Teleskop</h4>
                              </a>
                           </div>
                           <div class="arrow">
                              <a href="#">
                                 <span class="lnr text-white ti-arrow-right"></span>
                              </a>
                           </div>
                           <div class="thumb">
                              <a href="#">
                                  <img class="img-fluid" src="{{ asset('news-assets/assets/img/post/next.png') }}" alt="">
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="blog-author">
                  <div class="media align-items-center">
                      <img src="{{ asset('news-assets/assets/img/blog/author.png') }}" alt="">
                     <div class="media-body">
                        <a href="#">
                           <h4>Harvard milan</h4>
                        </a>
                         <p>Teks demo tentang ikan, hewan, dan lautan dalam kalimat yang tidak utuh.
                            Bagian kedua juga terpotong.</p>
                     </div>
                  </div>
               </div>
               <div class="comments-area">
                  <h4>05 Komentar</h4>
                  <div class="comment-list">
                     <div class="single-comment justify-content-between d-flex">
                        <div class="user justify-content-between d-flex">
                           <div class="thumb">
                               <img src="{{ asset('news-assets/assets/img/comment/comment_1.png') }}" alt="">
                           </div>
                           <div class="desc">
                              <p class="comment">
                                  Teks demo tentang laut, malam, rumput, dan hari keempat yang tidak membentuk kalimat utuh.
                                  Teks berlanjut tentang laut, malam, rumput, dan hari keempat.
                              </p>
                              <div class="d-flex justify-content-between">
                                 <div class="d-flex align-items-center">
                                    <h5>
                                       <a href="#">Emilly Blunt</a>
                                    </h5>
                                     <p class="date">4 Desember 2017 pukul 15.12 </p>
                                 </div>
                                 <div class="reply-btn">
                                     <a href="#" class="btn-reply text-uppercase">balas</a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="comment-list">
                     <div class="single-comment justify-content-between d-flex">
                        <div class="user justify-content-between d-flex">
                           <div class="thumb">
                               <img src="{{ asset('news-assets/assets/img/comment/comment_2.png') }}" alt="">
                           </div>
                           <div class="desc">
                              <p class="comment">
                                  Teks demo tentang laut, malam, rumput, dan hari keempat yang tidak membentuk kalimat utuh.
                                  Teks berlanjut tentang laut, malam, rumput, dan hari keempat.
                              </p>
                              <div class="d-flex justify-content-between">
                                 <div class="d-flex align-items-center">
                                    <h5>
                                       <a href="#">Emilly Blunt</a>
                                    </h5>
                                     <p class="date">4 Desember 2017 pukul 15.12 </p>
                                 </div>
                                 <div class="reply-btn">
                                     <a href="#" class="btn-reply text-uppercase">balas</a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="comment-list">
                     <div class="single-comment justify-content-between d-flex">
                        <div class="user justify-content-between d-flex">
                           <div class="thumb">
                               <img src="{{ asset('news-assets/assets/img/comment/comment_3.png') }}" alt="">
                           </div>
                           <div class="desc">
                              <p class="comment">
                                  Teks demo tentang laut, malam, rumput, dan hari keempat yang tidak membentuk kalimat utuh.
                                  Teks berlanjut tentang laut, malam, rumput, dan hari keempat.
                              </p>
                              <div class="d-flex justify-content-between">
                                 <div class="d-flex align-items-center">
                                    <h5>
                                       <a href="#">Emilly Blunt</a>
                                    </h5>
                                     <p class="date">4 Desember 2017 pukul 15.12 </p>
                                 </div>
                                 <div class="reply-btn">
                                     <a href="#" class="btn-reply text-uppercase">balas</a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="comment-form">
                   <h4>Tinggalkan Komentar</h4>
                  <form class="form-contact" onsubmit="return false" id="commentForm">
                     <div class="row">
                        <div class="col-12">
                           <div class="form-group">
                              <textarea class="form-control w-100" name="comment" id="comment" cols="30" rows="9"
                                  placeholder="Tulis komentar"></textarea>
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <div class="form-group">
                               <input class="form-control" name="name" id="name" type="text" placeholder="Nama">
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <div class="form-group">
                              <input class="form-control" name="email" id="email" type="email" placeholder="Email">
                           </div>
                        </div>
                        <div class="col-12">
                           <div class="form-group">
                               <input class="form-control" name="website" id="website" type="text" placeholder="Situs web">
                           </div>
                        </div>
                     </div>
                     <div class="form-group">
                         <button type="submit" class="button button-contactForm btn_1 boxed-btn" disabled title="Komentar tidak tersedia">Kirim Pesan</button>
                     </div>
                  </form>
               </div>
            </div>
            <div class="col-lg-4">
               <div class="blog_right_sidebar">
                  <aside class="single_sidebar_widget search_widget">
                     <form action="#">
                        <div class="form-group">
                           <div class="input-group mb-3">
                               <input type="text" class="form-control" placeholder='Cari kata kunci'
                                  onfocus="this.placeholder = ''" onblur="this.placeholder = 'Cari kata kunci'">
                              <div class="input-group-append">
                                 <button class="btns" type="button"><i class="ti-search"></i></button>
                              </div>
                           </div>
                        </div>
                        <button class="button rounded-0 primary-bg text-white w-100 btn_1 boxed-btn"
                            type="submit">Cari</button>
                     </form>
                  </aside>
                  <aside class="single_sidebar_widget post_category_widget">
                      <h4 class="widget_title">Kategori</h4>
                     <ul class="list cat-list">
                        <li>
                           <a href="#" class="d-flex">
                               <p>Kuliner</p>
                              <p>(37)</p>
                           </a>
                        </li>
                        <li>
                           <a href="#" class="d-flex">
                               <p>Berita Perjalanan</p>
                              <p>(10)</p>
                           </a>
                        </li>
                        <li>
                           <a href="#" class="d-flex">
                               <p>Teknologi Modern</p>
                              <p>(03)</p>
                           </a>
                        </li>
                        <li>
                           <a href="#" class="d-flex">
                               <p>Produk</p>
                              <p>(11)</p>
                           </a>
                        </li>
                        <li>
                           <a href="#" class="d-flex">
                               <p>Inspirasi</p>
                              <p>(21)</p>
                           </a>
                        </li>
                        <li>
                           <a href="#" class="d-flex">
                               <p>Kesehatan</p>
                              <p>(21)</p>
                           </a>
                        </li>
                     </ul>
                  </aside>
                  <aside class="single_sidebar_widget popular_post_widget">
                      <h3 class="widget_title">Tulisan Terbaru</h3>
                     <div class="media post_item">
                         <img src="{{ asset('news-assets/assets/img/post/post_1.png') }}" alt="post">
                        <div class="media-body">
                            <a href="{{ route('single-blog') }}">
                               <h3>Dari Kehidupan, Engkau Ikan...</h3>
                           </a>
                            <p>12 Januari 2019</p>
                        </div>
                     </div>
                     <div class="media post_item">
                         <img src="{{ asset('news-assets/assets/img/post/post_2.png') }}" alt="post">
                        <div class="media-body">
                            <a href="{{ route('single-blog') }}">
                               <h3>Hubble yang Menakjubkan</h3>
                           </a>
                            <p>02 jam lalu</p>
                        </div>
                     </div>
                     <div class="media post_item">
                         <img src="{{ asset('news-assets/assets/img/post/post_3.png') }}" alt="post">
                        <div class="media-body">
                            <a href="{{ route('single-blog') }}">
                               <h3>Astronomi atau Astrologi</h3>
                           </a>
                            <p>03 jam lalu</p>
                        </div>
                     </div>
                     <div class="media post_item">
                         <img src="{{ asset('news-assets/assets/img/post/post_4.png') }}" alt="post">
                        <div class="media-body">
                            <a href="{{ route('single-blog') }}">
                               <h3>Teleskop Asteroid</h3>
                           </a>
                            <p>01 jam lalu</p>
                        </div>
                     </div>
                  </aside>
                  <aside class="single_sidebar_widget tag_cloud_widget">
                      <h4 class="widget_title">Tag Populer</h4>
                     <ul class="list">
                        <li>
                            <a href="#">proyek</a>
                        </li>
                        <li>
                            <a href="#">cinta</a>
                        </li>
                        <li>
                            <a href="#">teknologi</a>
                        </li>
                        <li>
                            <a href="#">perjalanan</a>
                        </li>
                        <li>
                            <a href="#">restoran</a>
                        </li>
                        <li>
                            <a href="#">gaya hidup</a>
                        </li>
                        <li>
                            <a href="#">desain</a>
                        </li>
                        <li>
                            <a href="#">ilustrasi</a>
                        </li>
                     </ul>
                  </aside>
                  <aside class="single_sidebar_widget instagram_feeds">
                      <h4 class="widget_title">Galeri Instagram</h4>
                     <ul class="instagram_row flex-wrap">
                        <li>
                           <a href="#">
                              <img class="img-fluid" src="{{ asset('news-assets/assets/img/post/post_5.png') }}" alt="">
                           </a>
                        </li>
                        <li>
                           <a href="#">
                              <img class="img-fluid" src="{{ asset('news-assets/assets/img/post/post_6.png') }}" alt="">
                           </a>
                        </li>
                        <li>
                           <a href="#">
                              <img class="img-fluid" src="{{ asset('news-assets/assets/img/post/post_7.png') }}" alt="">
                           </a>
                        </li>
                        <li>
                           <a href="#">
                              <img class="img-fluid" src="{{ asset('news-assets/assets/img/post/post_8.png') }}" alt="">
                           </a>
                        </li>
                        <li>
                           <a href="#">
                              <img class="img-fluid" src="{{ asset('news-assets/assets/img/post/post_9.png') }}" alt="">
                           </a>
                        </li>
                        <li>
                           <a href="#">
                              <img class="img-fluid" src="{{ asset('news-assets/assets/img/post/post_10.png') }}" alt="">
                           </a>
                        </li>
                     </ul>
                  </aside>
                  <aside class="single_sidebar_widget newsletter_widget">
                      <h4 class="widget_title">Buletin</h4>
                      <form onsubmit="return false">
                         <div class="form-group">
                            <input type="email" class="form-control" onfocus="this.placeholder = ''"
                               onblur="this.placeholder = 'Masukkan email'" placeholder='Masukkan email' disabled>
                         </div>
                         <button class="button rounded-0 primary-bg text-white w-100 btn_1 boxed-btn"
                            type="submit" disabled title="Buletin tidak tersedia">Berlangganan</button>
                     </form>
                  </aside>
               </div>
            </div>
         </div>
      </div>
   </section>
@endsection
