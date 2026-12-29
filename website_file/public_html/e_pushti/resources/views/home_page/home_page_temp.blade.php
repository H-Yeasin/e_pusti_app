<!DOCTYPE html>
<html lang="en">
{{-- @dd($chittagang->count()); --}}

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>E-PUSHTI @yield('title')</title>
    <meta content="" name="description">
    <meta content="" name="keywords">
    <!-- Favicons -->

    @include('backend.layouts.partials.cdn')
    {{-- animation file --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/scss/style-min.css') }}">
    @include('home_page.home_page_css')
    
</head>

<body class="cloud-bg mx-auto mx-auto">

        {{-- preload --}}
        <div class="preload" data-preaload>
            {{-- <div class="circle" id="circle"></div> --}}

            

        <div class="bouncing-loader d-flex">
            <div class="circle1 loader-div "></div>
            <div class="circle2 loader-div "></div>
            <div class="circle3 loader-div "></div>
        </div>

            <p class=""><img src="{{ asset(" assets/img/Screenshot_9_1.png") }}" alt=""></p>
        </div>

    <!-- ======= Header ======= -->
    @include('home_page.home_page_header')
    <!-- End Header -->

    {{-- main --}}
    <main class="main">
        {{-- banner --}}
        <section class="banner" id="home_section">
            <div class="banner-in position-relative w-100">
                <div class="svg position-absolute w-100">
                    <img src="{{ asset('assets/icon/wave2.svg') }}" class="w-100" alt="">
                </div>

                <div class="container pt-6">
                    <div class="row align-items-center">
                        {{-- start text --}}
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 pe-4">
                            <div class="text">
                                <h1 class="mb-3 header-font text-white">ই-পুষ্টি প্লাটফর্মে স্বাগতম</h1>
                                <p class="mb-3 header-font-p text-white">পুষ্টি ও স্বাস্থ্যসম্মত জীবনধারা বিষয়ে
                                    কিশোর কিশোরী ও তরুণদের সচেতনতা, জ্ঞান,
                                    দক্ষতা এবং নেতৃত্ব সৃষ্টির জন্য ই-পুষ্টি প্লাটফর্ম। ১০-১৯ বছর বয়সীদের জন্য প্রয়োজনীয়
                                    তথ্য,
                                    শিক্ষা উপকরণ, প্রশিক্ষণ, কর্মশালা, আলোচনা সভা এবং অনলাইন কোর্সে অংশ নিতে এখনই
                                    নিবন্ধন করুন।
                                </p>
                            </div>
                            <div class="course-video my-3">
                                <!-- Button trigger modal -->
                                <a href={{ route('register') }}
                                    class="btn btn-bg text-dark mb-3 d-flex align-items-center">
                                    <img src="{{ asset('assets/icon/reg.png') }}" class="me-2" style="width: 35px"
                                        alt="">
                                    <h5 class="m-0"> <b>নিবন্ধন করুন</b> </h5>
                                </a>
                            </div>
                        </div>

                        {{-- img --}}
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 ps-4">
                            <img src="{{ asset('images/home_content/home_top.png') }}" class="w-100" alt="">
                        </div>
                    </div>


                </div>
            </div>
        </section>

            {{-- platform --}}
            <section class="platform position-relative" style="margin-top: 25%" id="course_section">
                <div class="container">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 my-3" data-aos="fade-up"
                            data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-in-sine">
                            <h1 class="header-font">
                                ই-পুষ্টি প্লাটফর্মে কি আছে?
                            </h1>
                            <div class="d-flex justify-content-start">
                                <div class="mb-4 line-design d-grid text-center">
                                    <span class="line line-h1"></span>
                                    <span class="line line-h2"></span>
                                </div>
                            </div>
                            <ul class="header-font-p">
                                <li>অনলাইন কোর্স</li>
                                <li>লাইব্রেরী (তথ্য ও শিক্ষা উপকরণ)</li>
                                <li>ওয়েবিনার (বিষয়ভিত্তিক আলোচনা ও প্রশিক্ষণ)</li>
                                <li>ভ্লগ (ভিডিও)</li>
                                <li>নিউট্রিশন ক্লাব বিষয়ক তথ্য</li>
                            </ul>
                        </div>

                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 my-3 text-center" data-aos="fade-up"
                            data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-in-sine">

                            <img src="{{ asset("images/home_content/chapter_1.jpeg") }}"
                                class="card-img-top mb-3 w-100 rounded-4" alt="...">
                            <h3 class="mb-3 header-font">কৈশোরকালীন পুষ্টি ও সাস্থ্যসম্মত জীবনধারা</h3>

                            <a class="header-font-p" data-bs-toggle="collapse" href="#collapseExample" role="button"
                                aria-expanded="false" aria-controls="collapseExample">
                                বিস্তারিত
                            </a>
                        </div>

                    <div class="collapse" id="collapseExample">
                        <div class="col-12 my-3">
                            <p class="mb-3 header-font-p">
                                বিশ্ব সাস্থ্য সংস্থা এর সংজ্ঞা অনুযায়ী ১০-১৯ বছর বয়সসীমাকে কৈশরকাল বা বয়ঃসন্ধিকাল
                                বলা হয়। এ সময়ে ছেলে-মেয়ে উভয়েরই শারীরিক বৃদ্ধি ও মানসিক
                                পরিবর্তন হয় এবং তারা প্রজননক্ষম হয়। এই সময়ে কিশোর-কিশোরীদের সঠিক শারীরিক ও মানসিক
                                বিকাশের জন্য প্রয়োজনীয় পুষ্টিকর খাবার, শারীরিক কার্যক্রম,
                                ব্যক্তিগত পরিষ্কার পরিচ্ছন্নতা এবং সৃজনশীল কাজে অংশগ্রহণ করা অত্যন্ত জরুরী। এ
                                বিষয়গুলো সম্পর্কে সঠিক ধারণা প্রদানের লক্ষ্যে ১০-১৯ বছর বয়সীদের জন্য
                                পুষ্টি বিষয়ক "কৈশোরকালীন পুষ্টি ও সাস্থ্যসম্মত জীবনধারা" কোর্সটি প্রস্তুত করা হয়েছে,
                                এই কোর্সে অংশ নিতে এখনই নিবন্ধন করুন।
                            </p>
                            <button type="button" class="btn btn-lg w-auto header-font btn-bg mb-3">
                                <a href={{ route('register') }} class="text-dark">
                                    শুরু করুন
                                </a>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- chapter info --}}
        <section class="course position-relative pt-10 mt-3 w-100 h-100" data-aos="zoom-in-up" data-aos-duration="800"
            data-aos-delay="100" data-aos-easing="ease-in-sine">
            <div class="side-img-right position-absolute">
                <img src="{{ asset('assets/img/Characters/anime_1.gif') }}" class="w-100" alt="">
            </div>
            <div class="container px-5">
                <h1 class="text-center header-font pt-3">
                    অধ্যায়সমূহ
                </h1>
                <div class="d-flex justify-content-center pb-3">
                    <div class="mb-4 line-design d-grid text-center">
                        <span class="line line-h1"></span>
                        <span class="line line-h2"></span>
                    </div>
                </div>

                {{-- english to bangla converter --}}
                @php
                    $numto = new Rakibhstu\Banglanumber\NumberToBangla();
                @endphp

                <div class="row align-items-center justify-content-center">

                    @foreach ($chapters as $key => $chapter)
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 text-center d-flex justify-content-center ">
                            <div class="card">
                                <img src="{{ asset('storage/chapter/' . $chapter->image) }}" class="card-img-top"
                                    alt="{{ $chapter->name ?? '' }}">
                                <div class="card-body">
                                    <h5 class="card-title header-font">{{ $numto->bnNum(1 + $key) }}:
                                        {{ $chapter->name }}
                                    </h5>
                                    <a href="{{ route('courses') }}"
                                        class="btn btn-bg text-dark header-font">বিস্তারিত</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- vlogs --}}
        <section class="blogs position-relative pt-10 mt-3 w-100 h-100" data-aos="zoom-in-up" data-aos-duration="800"
            data-aos-delay="100" data-aos-easing="ease-in-sine" id="blog_section">
            <div class="side-img-right position-absolute">
                <img src="{{ asset('assets/img/Characters/ch_1.png') }}" class="w-100" alt="">
            </div>
            <div class="container-lg container-xl container-xxl">
                <h1 class="text-center pt-3 header-font">
                    ভ্লগ
                </h1>
                {{-- lines --}}
                <div class="d-flex justify-content-center pb-3">
                    <div class="mb-4 line-design d-grid text-center">
                        <span class="line line-h1"></span>
                        <span class="line line-h2"></span>
                    </div>
                </div>
                {{--  vlog carousel --}}
                <div class="carousel-wrap">
                    <div class="owl-carousel owl-theme px-5">
                        @foreach ($blogs as $blog)
                            <div class="item py-3 px-2 h-100">
                                <div class="card text-center h-100 m-0">
                                    <a href="{{ $blog->link }}">
                                        <div class="card-body p-0 position-relative">
                                            <img class="card-img-top"src="{{ asset('storage/blog/' . $blog->image) }}"
                                                alt="{{ $blog->name }}">
                                            <div class="overlay"></div>
                                            <div class="play-button">
                                                <i class="fas fa-play-circle fa-3x"></i>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <h5 class="header-font text-success">{{ $blog->name }}</h5>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

        {{-- webiner --}}
        <section class="webiner position-relative pt-10 mt-3 w-100 h-100" data-aos="zoom-in-up"
            data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-in-sine" id="webiner_section">
            <div class="side-img-left position-absolute">
                <img src="{{ asset('assets/img/Characters/anim-2.gif') }}" class="w-100" alt="">
            </div>
            <div class="container-lg container-xl container-xxl">
                <h1 class="text-center pt-3 header-font">
                    ওয়েবিনার
                </h1>
                <div class="d-flex justify-content-center pb-3">
                    <div class="mb-4 line-design d-grid text-center">
                        <span class="line line-h1"></span>
                        <span class="line line-h2"></span>
                    </div>
                </div>

                <div class="carousel-wrap">
                    <div class="owl-carousel owl-theme px-5">
                        @foreach ($webinars as $webinar)
                            <div class="item py-3 px-2 h-100">
                                <div class="card text-center h-100 m-0">
                                    <img src="{{ asset('storage/webinar/' . $webinar->image) }}"
                                        class="card-img-top mb-3" alt="{{ $webinar->name ?? '' }}">
                                    <div class="card-header">
                                        <h5 class="header-font text-success">{{ $webinar->name }}</h5>
                                    </div>
                                    <div class="card-body pt-3 pb-0">
                                        {{-- <p>{{ Str::limit($webinar->description, 76,'...') }}</p><br /> --}}
                                        <p>{{ 'Date & Time' }} : {{ $webinar->date }} ({{ $webinar->time }})</p>
                                        <p>{{ 'Registration' }}: <a
                                                href="{{ $webinar->location }}">{{ $webinar->location }}</a></p>
                                    </div>
                                    <div class="card-footer">
                                        <a href="{{ route('dashboard') }}" type="button"
                                            class="btn btn-bg text-dark header-font">শুরু করুন</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </section>

        {{-- adviser and team-members --}}
        <section class="adviser position-relative mt-10 bg-danger" id="adviser_team">

            <div class=" container-lg container-xl container-xxl">
                <h2 class="text-center text-white pt-5 header-font">
                    উপদেষ্টা
                </h2>
                <div class="d-flex justify-content-center pb-3">
                    <div class="line-design d-grid text-center">
                        <span class="line line-h1 bg-white"></span>
                        <span class="line line-h2 bg-white"></span>
                    </div>
                </div>

                {{-- slider start --}}
                <div class="carousel-wrap">
                    <div class="owl-carousel owl-theme px-5">

                        @foreach ($upodeshtas as $upodeshta)
                            <div class="item py-3 px-2 h-100">
                                <div class="card h-100 m-0 text-center">
                                    <div class="card-img">
                                        <img src="{{ asset('storage/team/' . $upodeshta->image) }}"
                                            class="rounded card-img-top w-100" alt="{{ $upodeshta->name }}">
                                    </div>

                                    <div class="card-body py-3 px-2">
                                        <h5 class="name header-font">{{ $upodeshta->name ?? '' }}</h5>
                                        <h6 class="title header-font">{{ $upodeshta->designation ?? '' }}</h6>
                                    </div>

                                    <div class="card-footer">
                                        <div class="row icon mb-3 mx-2">
                                            <span class="col"><a href="{{ $upodeshta->facebook_url ?? '' }}"><i
                                                        class="fa-brands fa-facebook"></i></a></span>
                                            <span class="col"><a href="{{ $upodeshta->instagram_url ?? '' }}"><i
                                                        class="fa-brands fa-instagram"></i></a></span>
                                            <span class="col"><a href="{{ $upodeshta->twitter_url ?? '' }}"><i
                                                        class="fa-brands fa-square-twitter"></i></a></span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- team --}}

            <div class=" container-lg container-xl container-xxl pb-5">
                <h2 class="text-center text-white pt-3 header-font">
                    টীম মেম্বার
                </h2>
                <div class="d-flex justify-content-center pb-3">
                    <div class="line-design d-grid text-center">
                        <span class="line line-h1 bg-white"></span>
                        <span class="line line-h2 bg-white"></span>
                    </div>
                </div>

                {{-- carousal team --}}
                <div class="carousel-wrap">
                    <div class="owl-carousel owl-theme team-carousel px-5">

                        @foreach ($teams as $team)
                            <div class="item h-100 py-3 px-2">
                                <div class="card m-0 h-100 text-center">
                                    <div class="card-img">
                                        <img src="{{ asset('storage/team/' . $team->image) }}"
                                            class="rounded card-img-top w-100" alt="{{ $team->name }}">
                                    </div>

                                    <div class="card-body pb-0 pt-2 px-2">
                                        <h5 class="name header-font my-2">{{ $team->name }}</h5>
                                        <h6 class="title header-font">{{ $team->designation }}</h6>
                                    </div>

                                    <div class="card-footer">
                                        <div class="row mx-1 icon">
                                            <span class="col"><a href="{{ $team->facebook_url ?? '' }}"><i
                                                        class="fa-brands fa-facebook"></i></a></span>
                                            <span class="col"><a href="{{ $team->instagram_url ?? '' }}"><i
                                                        class="fa-brands fa-instagram"></i></a></span>
                                            <span class="col"><a href="{{ $team->twitter_url ?? '' }}"><i
                                                        class="fa-brands fa-square-twitter"></i></a></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>


            </div>
        </section>


        {{-- about-us --}}
        <section class="about-us position-relative pt-10 mt-5" id="about_us">
            {{-- <div class="side-img-right position-absolute">
                <img src="{{ asset('images/home_content/anim_1.gif') }}" class="w-100" alt="">
            </div> --}}
            <div class="container">
                <div class="row align-items-center justify-content-center">

                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 my-3" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="100" data-aos-easing="ease-in-sine">
                        <h1 class="header-font">
                            আমাদের সম্পর্কে
                        </h1>
                        <div class="d-flex justify-content-start">
                            <div class="mb-4 line-design d-grid text-center">
                                <span class="line line-h1"></span>
                                <span class="line line-h2"></span>
                            </div>
                        </div>
                        <p class="header-font-p">
                            বিড ফাউন্ডেশন, ই-পুষ্টি দ্বারা প্রতিষ্ঠিত পুষ্টির জন্য একটি অনলাইন লার্নিং প্ল্যাটফর্ম
                            কেন্দ্রিক জ্ঞান, তথ্য, ভান্ডার, জাতীয় সংগঠন।
                        </p>
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 my-3" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="100" data-aos-easing="ease-in-sine">
                        <div class="card-img">
                            <img src="{{ asset('assets/img/Screenshot_9_1.png') }}"
                                class="card-img-top w-75 rounded-4" alt="...">
                        </div>

                    </div>
                </div>

            </div>
        </section>

        {{-- about-BIID --}}
        <section class="about-BIID position-relative pt-10 mt-3" id="about_biid">
            {{-- <div class="side-img-left position-absolute">
                <img src="{{ asset('images/home_content/anim_2.gif') }}" class="w-100" alt="">
            </div> --}}
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 my-3" data-aos="fade-up"
                        data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-in-sine">
                        <div class="card-img">
                            <img src="{{ asset('assets/img/partner/biid.png') }}" class="card-img-top w-75 rounded-4"
                                alt="...">
                        </div>

                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 my-3" data-aos="fade-up"
                        data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-in-sine">
                        <h1 class="header-font">
                            বিড ফাউন্ডেশন
                        </h1>
                        <div class="d-flex justify-content-start">
                            <div class="mb-4 line-design d-grid text-center">
                                <span class="line line-h1"></span>
                                <span class="line line-h2"></span>
                            </div>
                        </div>
                        <p class="header-font-p">
                            বিড ফাউন্ডেশন, একটি সামাজিক উদ্যোগ, যা টেকসই উন্নয়নের লক্ষ্যে সরকারী এবং বেসরকারি
                            প্রতিষ্ঠান ও উদ্যোগের সাথে যৌথভাবে কৃষি, পুষ্টি, ও উদ্যোক্তা উন্নয়ন সংক্রান্ত কার্যক্রম
                            পরিচালনা করছে। বিড তথ্য-প্রযুক্তি ভিত্তিক সেবা প্রদানের মাধ্যমে পুষ্টি খাতে
                            কিশোর-কিশোরী ও
                            তরুণদের সক্ষমতা বৃদ্ধি এবং নেতৃত্ব বিকাশ, তরুণ উদ্যোক্তাদের দক্ষতা বৃদ্ধি, কৃষি সম্প্রসারণ
                            কার্যক্রম আধুনিকায়নে বিভিন্ন কার্যক্রম পরিচালনা করে থাকে। বিড এর অন্যতম উদ্যোগ সমূহ
                            হল
                            <b>নিউট্রিশন ক্লাব, ইন্টারন্যাশনাল নিউট্রিশন অলিম্পিয়াড, ই-কৃষক, বি-ল্যাব, নির্ভয়া</b>।
                            বিড
                            ফাউন্ডেশন সকল কার্যক্রমে উদ্ভাবনী কৌশল অনুশীলনের জন্য নিয়মিতভাবে <b>উদ্ভাবন ল্যাব, হ্যাকাথন,
                                বুট ক্যাম্প,
                                ডিজাইন ক্যাম্প, আন্তর্জাতিক পুষ্টি অলিম্পিয়াড আয়োজন করে থাকে</b>।
                        </p>
                    </div>
                </div>

            </div>
        </section>

        {{-- Nutrition club --}}
        <section class="club position-relative pt-10 mt-3" id="club">

            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 my-3" data-aos="fade-up"
                        data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-in-sine">
                        <h1 class="header-font">
                            নিউট্রিশন ক্লাব
                        </h1>
                        <div class="d-flex justify-content-start">
                            <div class="mb-4 line-design d-grid text-center">
                                <span class="line line-h1"></span>
                                <span class="line line-h2"></span>
                            </div>
                        </div>
                        <p class="header-font-p">
                            পুষ্টি সমৃদ্ধ বাংলাদেশ গড়ার লক্ষ্যে <b>বাংলাদেশ ইনস্টিটিউট অব আইসিটি ইন ডেভেলপমেন্ট
                                (BIID)</b> ফাউন্ডেশনের
                            উদ্যোগে ২০১৫ সালে নিউট্রিশন ক্লাব কার্যক্রম শুরু করা হয়। পুষ্টি ও সাস্থ্যসম্মত জীবনধারা
                            নিশ্চিত করার
                            লক্ষ্যে কিশোরকিশোরী, এবং তরুণদের
                            অংশগ্রহণ,
                            নেতৃত্ব প্রদান, খাদ্য নিরাপত্তা, নিরাপদ খাদ্য এবং পুষ্টি বিষয়ক কার্যক্রম সঠিকভাবে পরিচালনার
                            জন্য
                            নিউট্রিশন ক্লাব কাজ
                            করে
                            । ২০১৭ সাল থেকে নিউট্রিশন ক্লাবের কার্যক্রমকে জাতীয় ও আন্তর্জাতিক পর্যায়ে উপস্থাপন করার
                            লক্ষ্যে BIID ফাউন্ডেশন
                            নিউট্রিশিন অলিম্পিয়াডের আয়োজন করে আসছে।
                        </p>
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 my-3" data-aos="fade-up"
                        data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-in-sine">
                        <div class="card-img">
                            <img src="{{ asset('assets/img/nutrition_club.png') }}"
                                class="card-img-top w-75 rounded-4" alt="...">
                        </div>

                    </div>
                </div>

            </div>
        </section>

        {{-- feed the future --}}
        <section class="feed position-relative pt-10 mt-3" id="feed">
            <div class="container text-center py-5" data-aos="flip-left" data-aos-duration="1000"
                data-aos-easing="ease-out-cubic">
                <h1 class="header-font">
                    ফিড দ্য ফিউচার বাংলাদেশ নিউট্রিশন অ্যাক্টিভিটি
                </h1>
                <p class="header-font-p">
                    <b>USAID</b> এর অর্থায়নে বাস্তবায়িত <b>“ফিড দ্য ফিউচার বাংলাদেশ নিউট্রিশন অ্যাক্টিভিটি”</b> কিশোর ও
                    কিশোরীদের
                    ক্ষমতায়নের মাধ্যমে পুষ্টি, নিরাপদ পানি, হোম হাইজিন বা পারিবারিক স্বাস্থ্যবিধি, মাসিক
                    ব্যবস্থাপনা,
                    লিঙ্গ ভিত্তিক সহিংসতা ও বাল্যবিবাহ প্রতিরোধ, খাদ্য নিরাপত্তা, খাদ্য ক্ষতি ও বর্জ্য রোধ, নেতৃত্ব
                    এ সকল
                    বিষয় সম্বন্ধে কিশোর-কিশোরীদের অবহিতকরণের মাধ্যমে বাস্তব জীবনে এসকল বিষয় সমূহ চর্চা করে
                    সার্বিক পারিবারিক ও সামাজিক উন্নয়নের জন্য কাজ করে যাচ্ছে।
                </p>
            </div>
        </section>

        {{-- gallery --}}
        <section class="gallery position-relative mt-10 pb-5 bg-danger">
            <div class="mx-auto" style="max-width: 90%">
                <h2 class="text-center text-white header-font pt-5">
                    গ্যালারী এবং কার্যপদক্ষেপ
                </h2>
                <div class="d-flex justify-content-center pb-3">
                    <div class="mb-4 line-design d-grid text-center">
                        <span class="line line-h1 bg-white"></span>
                        <span class="line line-h2 bg-white"></span>
                    </div>
                </div>

                {{-- slider --}}
                <div class="carousel-wrap">
                    <div class="gallery-carousel owl-carousel owl-theme px-5">
                        @foreach ($gallarys as $key => $gallary)
                            <div class="item p-2">
                                <div class="card text-center m-0">
                                    <img src="{{ asset('storage/gallery/' . $gallary->image) }}"
                                        class="card-img-top rounded" alt="{{ $gallary->name ?? '' }}"
                                        onclick="openModal(); currentSlide({{ $key + 1 }})" class="cursor">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>


                {{-- modal --}}
                {{-- slider modal --}}

                <div id="myModal" class="modal">
                    <div class="modal_inn">
                        <span class="close cursor" onclick="closeModal()">&times;</span>
                        <div class="modal-content" id="to_Img">
                            @foreach ($gallarys as $key => $gallary)
                                <div class="mySlides">
                                    <div class="numbertext"> {{ $key + 1 }} </div>
                                    <img src="{{ asset('storage/gallery/' . $gallary->image) }}"
                                        alt="{{ $gallary->name ?? '' }}" style="width:100%">
                                </div>
                            @endforeach
                            <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                            <a class="next" onclick="plusSlides(1)">&#10095;</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- certified acknowledgement --}}
        <section class="certified-ack pt-10 mt-3">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 mb-3 text-center" data-aos="fade-up"
                        data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-in-sine">
                        <h1 class="mb-3 header-font">কৃতজ্ঞতা স্বীকার</h1>

                        <p class="header-font-p"><b>BIID Foundation</b> টিম <b>'ই-পুষ্টি'</b> প্লাটফর্মটির তথ্য উপাত্ত,
                            গঠন কাঠামো
                            পর্যালোচনা ও সংস্করণ করেছেন। ই-পুষ্টি প্লাটফর্মটি আধুনিকায়ন, পরিমার্জন এবং অনলাইন কোর্স
                            প্রবর্তনে প্রয়োজনীয়
                            সহায়তা প্রদানের জন্য <b>BIID Foundation, USAID</b> এর অর্থায়নে বাস্তবায়িত
                            <b>'ফিড দ্য ফিউচার বাংলাদেশ নিউট্রিশন অ্যাক্টিভিটি'</b> প্রকল্পকে আন্তরিক কৃতজ্ঞতা প্রকাশ
                            করছে। এছাড়াও যারা এই
                            প্লাটফর্মের পর্যবেক্ষণ প্রক্রিয়া এবং সার্বিক সহযোগীতায় ছিলেন তাদের সকলের প্রতি <b>BIID
                                Foundation</b> আন্তরিকভাবে কৃতজ্ঞ।
                        </p>
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 mb-3 text-center" data-aos="fade-up"
                        data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-in-sine">
                        <h1 class="mb-3 header-font">স্বত্ব</h1>

                        <p class="header-font-p">এই প্লাটফর্মটির সকল তথ্য/বিষয়াদির দায়ভার <b>BIID Foundation</b>
                            এর। ব্যবহৃত তথ্য অনুমতি
                            সাপেক্ষে
                            ব্যবহারযোগ্য। এখানে প্রকাশিত মতামতের সাথে <b>বাংলাদেশ সরকার, ইউএসএআইডি বা
                                যুক্তরাষ্ট্রের সরকার এবং
                                অন্যান্য সহযোগী সংস্থার</b> মতামতের মিল নাও থাকতে পারে।
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- map --}}
        <section id="map" class="map pt-10 mt-3 position-relative w-100 h-100">
            <div class="side-img-right position-absolute">
                <img src="{{ asset('assets/img/Characters/veg_4.png') }}" class="w-100" alt="">
            </div>
            <div class="container">
                <div class="row position-relative align-items-center">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 mb-3 map-image" data-aos="zoom-in"
                        data-aos-duration="1000" data-aos-delay="100">
                        <img src="{{ asset('images/map/map.png') }}" class="w-100" alt="Division">
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 mb-3">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>বিভাগ</th>
                                    <th>মোট ব্যবহারকারী</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td>ঢাকা</td>
                                    <td>{{ $dhaka->count() }}</td>
                                </tr>

                                <tr>
                                    <td>চট্রগ্রাম</td>
                                    <td>{{ $chittagang->count() }}</td>
                                </tr>
                                <tr>
                                    <td>রাজশাহী</td>
                                    <td>{{ $rajshahi->count() }}</td>
                                </tr>
                                <tr>
                                    <td>খুলনা</td>
                                    <td>{{ $khulna->count() }}</td>
                                </tr>
                                <tr>
                                    <td>সিলেট</td>
                                    <td>{{ $sylhet->count() }}</td>
                                </tr>
                                <tr>
                                    <td>বরিশাল</td>
                                    <td>{{ $barisal->count() }}</td>
                                </tr>
                                <tr>
                                    <td>রংপুর</td>
                                    <td>{{ $rangpur->count() }}</td>
                                </tr>
                                <tr>
                                    <td>ময়মনসিংহ</td>
                                    <td>{{ $mymensingh->count() }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        {{-- contact --}}
        <section class="contact position-relative pt-10 mt-3 mb-5" id="contact">
            {{-- <div class="side-img position-absolute bottom-0 end-0">
                <img src="{{asset('assets/img/Characters/14.png')}}" class="w-10" alt="">
            </div> --}}
            <div class="container">
                <h1 class="header-font text-center">
                    যোগাযোগ
                </h1>
                <div class="row align-items-center justify-content-center">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 my-3 fadeInUp">
                        <form action="{{ route('message.store') }}" method="post">
                            @csrf
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label"> <b>Name</b> </label>
                                <input type="name" class="form-control w-100" name="name"
                                    id="exampleFormControlInput1" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlInput2" class="form-label"> <b>Email address</b>
                                </label>
                                <input type="email" class="form-control w-100" name="email"
                                    id="exampleFormControlInput2" placeholder="name@example.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label"> <b>Message</b> </label>
                                <textarea class="form-control w-100" name="message" placeholder="Your Message" id="exampleFormControlTextarea1"
                                    rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-color">Send Message</button>
                        </form>

                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 my-3 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/img/Characters/contact.png') }}"
                                class="card-img-top w-100 rounded-4" alt="...">
                        </div>

                    </div>
                </div>

            </div>
        </section>

    </main>

    <!-- ======= Footer ======= -->
    @include('home_page.home_footer')

    <a href={{ route('login') }} class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    @include('home_page.home_page_script_cdn')
    @include('home_page.home_page_script')
</body>

</html>
