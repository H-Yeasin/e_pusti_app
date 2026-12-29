<footer class="footer pt-5" id="footer_section">
    <div class="container">
        <div class="row">
            <div class="col-md-5 mb-3">
                <div class="info">
                    <h4 class="text-uppercase text-dark"> <b>যোগাযোগ</b></h4>
                    <p class="text-dark header-font-p"><b>ই-মেইলঃ </b><a href="info@biid.org.bd">info@biid.org.bd</a>
                        <br>
                        <b>ফোনঃ </b><a href="tel:+88028714169">(+৮৮০) ২৮৭১৪১৬৮</a>,
                        <a href="tel:+88028714169">(+৮৮০) ২৯৮৪৫৯০৯</a> <br>
                        <b>ফ্যাক্সঃ </b>(+৮৮০) ২৮৭১৪১৬৮
                        <br>
                        বাংলাদেশ ইনস্টিটিউট অব আইসিটি ইন ডেভেলপমেন্ট (বিড) ফাউন্ডেশন,
                        <br>
                        বাড়ি নং ১৭৪, লেভেল-২, সড়ক-২,
                        <br>
                        মহাখালী ডিওএইচএস, ঢাকা-১২০৬,
                        <br>
                        বাংলাদেশ ।
                        <br>
                    </p>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <h4 class="text-uppercase text-dark mb-3"> <b>পেইজ</b> </h4>
                <ul style="list-style: none" class="header-font-p p-0 text-black">
                    {{-- <li>
                        <a href="{{ Route('home_page') }}">
                            হোম
                        </a>
                    </li>
                    <li>
                        <a href="#course_section">
                            কোর্স
                        </a>
                    </li>
                    <li>
                        <a href="#blog_section">
                            ভ্লগ
                        </a>
                    </li>
                    <li>
                        <a href="#webiner_section">
                            ওয়েবিনার
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('activity.sheet.frontend.index') }}">
                            লাইব্রেরি
                        </a>
                    </li>
                    <li>
                        <a href="#about_us">
                            আমাদের সম্পর্কে
                        </a>
                    </li>
                    <li><a href="#contact">
                            যোগাযোগ
                        </a>
                    </li> --}}

                    <li><a href="{{ route('home_faq') }}">
                            সচরাচর জিজ্ঞাসিত প্রশ্ন
                        </a>
                    </li>
                    @if (Route::is('home_page'))
                        <li><a href="#contact">
                                মতামত প্রকাশ
                            </a>
                        </li>
                    @else
                        <li><a href="{{ Route('home_page') }}/#contact">
                                মতামত প্রকাশ
                            </a>
                        </li>
                    @endif
                    <li><a href="#footer_section">
                            পার্টনার
                        </a>
                    </li>
                    <li><a href="{{ route('privacy_policy') }}">
                            প্রাইভেসি পলিসি
                        </a>
                    </li>
                </ul>
            </div>

            <div class="col-md-4 mb-3 text-dark">
                <h4 class="text-uppercase text-dark"> <b>নিউট্রিশন ক্লাবের সদস্য হোন</b> </h4>
                <p class="header-font-p">আমরা সপ্তাহে একদিন আপনাকে নিউট্রিশন সম্পর্কিত আপডেট পাঠাবো</p> 
                <form action="{{ route('newsletter.subs') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" id="exampleFormControlInput1"
                            placeholder="name@example.com">
                        <input type="hidden" name="name">
                        <input type="hidden" name="message">
                          <input type="text" name="message_type" id="message_type" value="news_letter" hidden>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">সাবমিট</button>
                    </div>
                </form>
            </div>

            {{-- media --}}
            <div class="mb-3 text-center">
                <div class="media text-dark">
                    <h4 class="text-uppercase text-dark home-font mb-3"> <b>সামাজিক যোগাযোগ মাধ্যম</b> </h4>
                    <div class="mb-4 icon d-flex justify-content-center">
                        <span class="me-3"><a href="https://www.facebook.com/epushti/"><i class="fa-brands fa-facebook"></i></a></span>
                        <span class="me-3"><a href="https://www.linkedin.com/company/e-pushti/"><i
                                    class="fa-brands fa-linkedin"></i></a></span>
                        <span class="me-3"><a
                                href="https://www.youtube.com/channel/UCyImSR2z90xKkdf07R-HOyA?app=desktop"><i class="lni lni-youtube"></i></a></span>
                    </div>
                </div>
            </div>

            <div class="mb-3 text-center">
                <div class="partners">
                    <h4 class="text-uppercase text-dark"> <b>পার্টনার</b> </h4>
                    <div class="mb-4">
                        <img src="{{ asset('images/home_footer/footer-partner_2.png') }}" class="w-100 h-75"
                            alt="partners" style="background: rgba(168, 164, 164, 0.226);">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center p-3" style="background-color: white; color:black;">
        &copy; {{ date('Y') }}
        <a class="text-dark" href="https://www.biid.org.bd/"><b>BIID Foundation</b></a>
        <p class="m-0 px-3 pb-3">The contents of this website are the sole responsibility of BIID Foundation.</p>
    </div>

</footer>
