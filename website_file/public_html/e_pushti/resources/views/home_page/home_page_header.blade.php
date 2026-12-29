{{-- bootstrap v5.3 --}}
@php
    $header_ad = \App\Models\Advertisement::where('status', true)->where('position', 'Header')->first();
@endphp
@if($header_ad)
    <div id="advertisement-header-banner" class="bg-light text-center position-relative">
        <a href="{{ $header_ad->link }}" target="_blank">
            <img src="{{asset('storage/advertisement/' . $header_ad->image)}}" alt="{{ $header_ad->name }}" class="img-fluid w-80">
        </a>
        <button type="button" class="btn-close position-absolute top-0 end-0 me-2 mt-2" aria-label="Close" onclick="removeHeaderBanner()"></button>
    </div>
@endif

<nav class="navbar navbar-expand-lg bg-white navbar_top sticky-top">

    <div class="container-fluid">

        <a class="navbar-brand" href="{{ Route('home_page') }}">
            <img src="{{ asset('assets/img/Screenshot_9_1.png') }}" alt="Logo" width="100">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 header-font-p">

                {{-- @if (!Auth::user()) --}}
                <li class="nav-item">
                    <a class="nav-link " href="{{ Route('home_page') }}">
                        <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/house.png') }}" alt="">
                        হোম</a>
                </li>
                {{-- @else --}}
                {{-- <li class="nav-item">
                        <a class="nav-link " href="{{ Route('dashboard') }}">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/dashboard.png') }}"
                                alt="">
                            ড্যাশবোর্ড </a>
                    </li> --}}
                {{-- @endif --}}

                {{-- if the route is on home page --}}
                @if (Route::is('home_page'))
                    <li class="nav-item">
                        <a class="nav-link " href="#course_section">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/course.png') }}"
                                alt="">
                            কোর্স</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="#blog_section">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/blogging.png') }}"
                                alt="">
                            ভ্লগ </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="#webiner_section">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/webinar.png') }}"
                                alt="">
                            ওয়েবিনার</a>
                    </li>

                    {{-- for for other pages --}}
                @else
                    <li class="nav-item">
                        <a class="nav-link " href="{{ Route('home_page') }}/#course_section">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/course.png') }}"
                                alt="">
                            কোর্স</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="{{ Route('home_page') }}/#blog_section">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/blogging.png') }}"
                                alt="">
                            ভ্লগ </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="{{ Route('home_page') }}/#webiner_section">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/webinar.png') }}"
                                alt="">
                            ওয়েবিনার</a>
                    </li>
                @endif

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/help.png') }}" alt="">
                        লাইব্রেরি
                    </a>

                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ Route('library.index') }}/#activity">Activity
                            Sheet</a>
                        <hr class="dropdown-divider m-0">
                        <a class="dropdown-item" href="{{ Route('library.index') }}/#sbcc">SBCC</a>
                        <hr class="dropdown-divider m-0">
                        <a class="dropdown-item" href="{{ Route('library.index') }}/#policy">Policy</a>
                        <hr class="dropdown-divider m-0">
                        <a class="dropdown-item" href="{{ Route('library.index') }}/#report">Report</a>
                        <hr class="dropdown-divider m-0">
                        <a class="dropdown-item" href="{{ Route('library.index') }}/#newsletter">Newsletter</a>
                        <hr class="dropdown-divider m-0">
                        <a class="dropdown-item" href="{{ Route('library.index') }}/#other">Others</a>
                    </div>
                </li>

                {{-- if the route is on home page --}}
                @if (Route::is('home_page'))
                    <li class="nav-item">
                        <a class="nav-link " href="#case_story">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/privacy.png') }}"
                                alt="">
                            কেস ও স্টোরি</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="#about_biid">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/teamwork.png') }}"
                                alt="">
                            আমাদের সম্পর্কে</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="#contact">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/contact.png') }}"
                                alt="">
                            যোগাযোগ</a>
                    </li>

                    {{-- for other pages --}}
                @else
                    <li class="nav-item">
                        <a class="nav-link " href="{{ Route('home_page') }}/#case_story">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/privacy.png') }}"
                                alt="">
                            কেস ও স্টোরি</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="{{ Route('home_page') }}/#about_biid">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/teamwork.png') }}"
                                alt="">
                            আমাদের সম্পর্কে</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="{{ Route('home_page') }}/#contact">
                            <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/contact.png') }}"
                                alt="">
                            যোগাযোগ</a>
                    </li>
                @endif

                {{-- <li class="nav-item dropdown lang">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <img class="img-fluid mx-lg-auto" src="{{ asset('assets/icon/languages.png') }}" alt="">
                        ভাষা
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">বাংলা</a></li>
                    </ul>
                </li> --}}
            </ul>

            @if (!Auth::user())
                <div class="text-center" id="header-btn">
                    <a href="{{ route('login') }}" class="btn btn-lg btn-color header-font">লগইন</a>
                    <a href="{{ route('register') }}" class="btn btn-lg btn-color header-font">নিবন্ধন</a>
                </div>
            @else
                <div class="navbar-nav">

                    <div class="nav-item dropdown dropdown-profile lang">
                        <a class="nav-link dropdown-toggle btn btn-sm" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            @php
                                $name = Auth::user()->name;
                                $words = explode(' ', $name);
                                $firstName = $words[0];
                                echo $firstName;
                            @endphp
                        </a>

                        <ul class="dropdown-menu">
                            <li class="dropdown-header dropdown-header-profile text-center">
                                <img src="{{ asset('storage/student/' . auth()->user()->image ?? '') }} "
                                    alt="{{ auth()->user()->name }}" class="rounded-circle mb-2">
                                <div class="text-center">
                                    <h3 class="header-font">{{ Auth::user()->name }}</h3>
                                    <span>
                                        <h4 class="header-font">{{ Auth::user()->profession }}</h4>
                                    </span>
                                </div>
                            </li>
                            <li>
                                <hr class="dropdown-divider m-0 m-0">
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2 "
                                    href="{{ route('student.profile') }}">
                                    <i class="bi bi-person"></i>
                                    <span>আমার প্রোফাইল</span>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider m-0">
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2"
                                    href=" {{ route('student.certificate') }} ">
                                    <i class="bi bi-gear"></i>
                                    <span>সার্টিফিকেট</span>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider m-0">
                            </li>
                            <li>
                                <hr class="dropdown-divider m-0">
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('logout') }}">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>লগ আউট</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            @endif

        </div>
    </div>
    <div class="navbar-bottom-img">
        <img src="{{ asset('assets/icon/nav-bg.png') }}" class="position-absolute w-100" alt="">
    </div>
</nav>