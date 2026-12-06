   <footer>
       <!-- Footer Start-->
       <div class="footer-area footer-padding fix">
            <div class="container">
                <div class="row d-flex justify-content-between">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                        <div class="single-footer-caption">
                            <div class="single-footer-caption">
                                <!-- logo -->
                                <div class="footer-logo">
                                      <a href="{{ route('home') }}" title="Indonesia News Special"><img src="{{ asset('news-assets/assets/img/logo/logo2_footer.png') }}" alt="Indonesia News Special"> <span>INS</span></a>
                                </div>
                                <div class="footer-tittle">
                                    <div class="footer-pera">
                                           <p>Berita Terkini Indonesia. Pilihan berita dan bacaan untuk pembaca yang ingin mengikuti perkembangan penting.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                        <div class="single-footer-caption mt-60">
                            <div class="footer-tittle">
                                <h4>Navigasi</h4>
                                <ul>
                                    <li><a href="{{ route('home') }}">Beranda</a></li>
                                    <li><a href="{{ route('latest_news') }}">Berita Terbaru</a></li>
                                    <li><a href="{{ route('subscribe.show') }}">INS Premium</a></li>
                                    @auth
                                        <li><a href="{{ route('membership.account') }}">Membership Saya</a></li>
                                    @else
                                        <li><a href="{{ route('login') }}">Masuk</a></li>
                                    @endauth
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                        <div class="single-footer-caption mt-60">
                            <div class="footer-tittle">
                                <h4>Buletin</h4>
                                <p>Berlangganan kabar terbaru dari kami.</p>
                                <!-- Form -->
                                <div class="footer-form" >
                                    <div id="mc_embed_signup">
                                         <form class="subscribe_form relative mail_part" method="POST" action="{{ route('newsletter.store') }}">
                                             @csrf
                                             <input type="email" name="email" id="newsletter-form-email" placeholder="Alamat email" required maxlength="254" value="{{ old('email') }}"
                                            class="placeholder hide-on-focus" onfocus="this.placeholder = ''"
                                            onblur="this.placeholder = ' Alamat email '">
                                            <div class="form-icon">
                                              <button type="submit" name="submit" id="newsletter-submit"
                                            class="email_icon newsletter-submit button-contactForm"><img src="{{ asset('news-assets/assets/img/logo/form-iocn.png') }}" alt=""></button>
                                            </div>
                                             <div class="mt-10 info" role="status">{{ session('newsletter_success') ?? $errors->first('email') }}</div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                        <div class="single-footer-caption mb-50 mt-60">
                            <div class="footer-tittle">
                                        <h4>Galeri INS</h4>
                            </div>
                            <div class="instagram-gellay">
                                <ul class="insta-feed">
                                    <li><img src="{{ asset('news-assets/assets/img/post/instra1.jpg') }}" alt="Galeri INS 1"></li>
                                    <li><img src="{{ asset('news-assets/assets/img/post/instra2.jpg') }}" alt="Galeri INS 2"></li>
                                    <li><img src="{{ asset('news-assets/assets/img/post/instra3.jpg') }}" alt="Galeri INS 3"></li>
                                    <li><img src="{{ asset('news-assets/assets/img/post/instra4.jpg') }}" alt="Galeri INS 4"></li>
                                    <li><img src="{{ asset('news-assets/assets/img/post/instra5.jpg') }}" alt="Galeri INS 5"></li>
                                    <li><img src="{{ asset('news-assets/assets/img/post/instra6.jpg') }}" alt="Galeri INS 6"></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       <!-- footer-bottom aera -->
       <div class="footer-bottom-area">
           <div class="container">
               <div class="footer-border">
                    <div class="row d-flex align-items-center justify-content-between">
                        <div class="col-lg-6">
                            <div class="footer-copy-right">
                                <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
  Hak cipta &copy;<script>document.write(new Date().getFullYear());</script> Seluruh hak dilindungi | Templat ini dibuat dengan <i class="ti-heart" aria-hidden="true"></i> oleh <a href="https://colorlib.com" target="_blank">Colorlib</a>
  <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="footer-menu f-right">
                                 <ul><li><a href="{{ route('contact') }}">Kontak</a></li></ul>
                            </div>
                        </div>
                    </div>
               </div>
           </div>
       </div>
       <!-- Footer End-->
   </footer>
