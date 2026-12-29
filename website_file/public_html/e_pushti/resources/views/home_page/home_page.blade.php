<!DOCTYPE html>
<html lang="en">
    
<style>
/* Remove INO Poster*/
.modal0,
.modal0 *,
#popupImage,
img[src*="inoposter.png"] {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    pointer-events: none !important;
}
</style>


<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>E-PUSHTI | Home</title>
    <meta content="" name="description">
    <meta content="" name="keywords">
    <!-- Favicons -->

    {{-- Header & Footer ad style --}}
    <style>
        #advertisement-header-banner, #advertisement-footer-banner {
            position: relative;
        }
    
        #advertisement-header-banner img, #advertisement-footer-banner img {
            max-height: 120px; /* Adjust height as needed */
            object-fit: cover; /* Ensure the image scales well */
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        #popup {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100vw; height: 100vh;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .popup-content {
            text-align: center;
        }

        .popup-content img {
            max-width: 90vw;
            max-height: 80vh;
            border-radius: 10px;
        }

        .popup-content button {
            margin-top: 15px;
            padding: 8px 16px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            background-color: #fff;
            border-radius: 5px;
        }
    </style>

    @include('backend.layouts.partials.cdn')
    {{-- animation file --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    @include('home_page.home_page_css')
    <link rel="stylesheet" href="{{ asset('assets/css/scss/style-min.css') }}">
</head>

<body class="cloud-bg mx-auto mx-auto">
    
    {{-- Modal Start --}}
    
  {{-- Modal End --}}



    {{-- preload --}}
    {{-- <div class="preload" data-preaload>
        <img src="{{ asset('assets/img/Screenshot_9_1.png') }}" alt="" class="preload-img">
        <div class="bouncing-loader d-flex">
            <div class="circle1 loader-div "></div>
            <div class="circle2 loader-div "></div>
            <div class="circle3 loader-div "></div>
        </div>
    </div> --}}
    
<!--Popup Start
//<div id="popup" style="display:none;">
  <div class="popup-content" style="text-align:center;">
    <img id="popupImage"
         src=""
         style="max-width:90vw; max-height:80vh; border-radius:10px;"
         alt="popup poster" />

    <div style="margin-top:12px;">
      <button id="closePopup" style="padding:6px 14px;">Close</button>
    </div>
  </div>
</div>

<script>
$(document).ready(function () {
  // Only one poster now
  const posters = [
    "https://e-pushti.net/assets/img/inoposter.png"
  ];

  let index = 0;

  function showPoster() {
    $("#popupImage").attr("src", posters[index]);
  }

  // Show the only poster
  showPoster();

  // Show popup shortly after page load
  setTimeout(function () { 
    $("#popup").fadeIn(120); 
  }, 80);

  // Close button
  $("#closePopup").click(function () {
    $("#popup").fadeOut();
  });

  // Click on dark background to close
  $("#popup").click(function (e) {
    if ($(e.target).is("#popup")) {
      $("#popup").fadeOut();
    }
  });
});
</script>//
 PopUp end-->




    <!-- ======= Header ======= -->
    @if (Auth::user())
        {{-- bootstrap v4.3 --}}
        @include('frontend.layouts.new_header')
    @else
        {{-- bootstrap v5.3 --}}
        @include('home_page.home_page_header')
    @endif
    <!-- End Header -->

    {{-- main --}}
    <main class="main position-relative">
        
        <!-- Back to top button -->
        <button type="button" class="btn btn-bg btn-floating btn-lg" id="btn-back-to-top">
            <i class="fas fa-arrow-up"></i>
        </button>
        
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
                                <p class="mb-3 header-font-p text-white">
                                        পুষ্টি ও স্বাস্থ্যসম্মত জীবনধারা বিষয়ে
                                        কিশোর-কিশোরী ও তরুণদের সচেতনতা, জ্ঞান, দক্ষতা এবং নেতৃত্ব সৃষ্টির
                                        জন্য তথ্যপ্রযুক্তি ভিত্তিক উদ্যোগ হল ই-পুষ্টি।
                                    <span id="dots">......</span>
                                    <span id="more">
                                        এই প্ল্যাটফর্মে পুষ্টি ও
                                        স্বাস্থ্যসম্মত জীবনধারা বিষয়ক তথ্য,
                                        শিক্ষা কার্যক্রম এবং বিভিন্ন উপকরণের ব্যবহারে বিড ফাউন্ডেশন বিভিন্ন সরকারি
                                        প্রতিষ্ঠান, উন্নয়ন সংস্থা,
                                        এবং বেসরকারি খাতের সহায়তায় নিউট্রিশন ক্লাবের মাধ্যমে ই-পুষ্টি কার্যক্রম
                                        পরিচালনা
                                        করবে। শিক্ষার্থীরা বিভিন্ন শিক্ষা প্রতিষ্ঠানে স্থাপিত ডিজিটাল ল্যাব সমূহে এবং
                                        মোবাইল
                                        ফোনের মাধ্যমে এই কার্যক্রমে অংশ নিতে পারবে। নিয়মিত শিক্ষা কার্যক্রমের পাশাপাশি
                                        শিক্ষার্থীদের পুষ্টি ও স্বাস্থ্যসম্মত জীবনধারা সম্পর্কে প্রয়োজনীয় তথ্য ও এবং
                                        প্রশিক্ষণের উদ্দেশ্যে অনলাইন ভিত্তিক বিভিন্ন কার্যক্রম ই-পুষ্টিতে পরিচালিত হবে।
                                    </span>
                                    <a class="text-dark cursor-pointer" onclick="readMoreFunc()" id="read_more">
                                        <b>আরো পড়ুন</b>
                                    </a>
                                </p>
                            </div>
                            <div class="course-video my-3">
                                @if (!Auth::user())
                                   <a href={{ route('register') }} class="btn btn-bg text-dark mb-3 d-flex align-items-center">
                                        <img src="{{ asset('assets/icon/reg.png') }}" class="me-2" style="width: 35px"
                                            alt="">
                                        <h5 class="m-0"> <b>নিবন্ধন করুন</b> </h5>
                                    </a>
                                @else 
                                    <a href={{ route('dashboard') }} class="btn btn-bg text-dark mb-3 d-flex align-items-center">
                                        <img src="{{ asset('assets/icon/dashboard.png') }}" class="me-2" style="width: 35px"
                                            alt="">
                                        <h5 class="m-0"> <b>ড্যাশবোর্ড</b> </h5>
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- img --}}
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 ps-4">
                            <img src="{{ asset('images/home_content/home_top_e_pushti.png') }}" class="w-100" alt="">
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- about-us --}}
        <section class="about-us position-relative" style="margin-top: 15%" id="about_us">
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
                        <!--<h1 class="header-font">-->
                        <!--    প্লাটফর্ম সম্পর্কে-->
                        <!--</h1>-->
                        <div class="d-flex justify-content-start">
                            <div class="mb-4 line-design d-grid text-center">
                                <span class="line line-h1"></span>
                                <span class="line line-h2"></span>
                            </div>
                        </div>
                        <p class="header-font-p">
                            ই- পুষ্টি বিড দ্বারা প্রতিষ্ঠিত পুষ্টি সংক্রান্ত জ্ঞান ও তথ্য সমৃদ্ধ একটি অনলাইন
                            লার্নিং প্ল্যাটফর্ম।
                        </p>
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 my-3" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="100" data-aos-easing="ease-in-sine">

                        <div class="single-team cursor-pointer">
                            <div class="card-img">
                                <img src="{{ asset('assets/img/E-pushti-1.png') }}" alt=""
                                    class="h-100 rounded card-img-top w-100">
                            </div>
                            <div class="team-text">
                                <p>
                                    <a href="https://www.facebook.com/epushti/"><i class="fa-brands fa-facebook"></i></a>
                                    <a href="https://www.linkedin.com/company/e-pushti/"><i
                                            class="fa-brands fa-linkedin"></i></a>
                                    <a class="d-flex align-content-center flex-wrap" href="https://www.youtube.com/@E-Pushti"><i class="lni lni-youtube"></i></a>
                                </p>
                            </div>
                        </div>

                        {{-- <div class="card-img"> <img src="{{ asset('assets/img/Screenshot_9_1.png') }}"
                                class="card-img-top w-75 rounded-4" alt="...">
                            </div> --}}

                    </div>
                </div>

            </div>
        </section>

        {{-- platform --}}
        <section class="platform position-relative pt-4" id="platform">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 my-3" data-aos="fade-up" data-aos-duration="800"
                        data-aos-delay="100" data-aos-easing="ease-in-sine">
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
                            <li>লাইব্রেরি (তথ্য ও শিক্ষা উপকরণ)</li>
                            <li>ওয়েবিনার (বিষয়ভিত্তিক আলোচনা ও প্রশিক্ষণ)</li>
                            <li>ভ্লগ (ভিডিও)</li>
                            <li>নিউট্রিশন ক্লাব বিষয়ক তথ্য</li>
                        </ul>
                    </div>

                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 my-3 text-center" data-aos="fade-up"
                        data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-in-sine">

                        <img src="{{ asset('assets/img/Home-page_laptop_girl-1.jpg') }}"
                            class="card-img-top mb-3 w-90 rounded-4" alt="...">
                        @if (!Auth::user())
                        <h3 class="mb-3 header-font">কৈশোরকালীন পুষ্টি ও স্বাস্থ্যসম্মত জীবনধারা</h3>

                        <a class="header-font-p" data-bs-toggle="collapse" href="#collapseExample" role="button"
                            aria-expanded="false" aria-controls="collapseExample">
                            বিস্তারিত
                        </a>
                        @endif
                        
                    </div>

                    <div class="collapse" id="collapseExample">
                        <div class="col-12 my-3">
                            <p class="mb-3 header-font-p">
                                বিশ্ব স্বাস্থ্য সংস্থা এর সংজ্ঞা অনুযায়ী ১০-১৯ বছর বয়সসীমাকে কৈশোরকাল বা বয়ঃসন্ধিকাল
                                বলা হয়। এ সময়ে ছেলে-মেয়ে উভয়েরই শারীরিক বৃদ্ধি ও মানসিক
                                পরিবর্তন হয় এবং তারা প্রজননক্ষম হয়। এই সময়ে কিশোর-কিশোরীদের সঠিক শারীরিক ও মানসিক
                                বিকাশের জন্য প্রয়োজনীয় পুষ্টিকর খাবার, শারীরিক কার্যক্রম,
                                ব্যক্তিগত পরিষ্কার পরিচ্ছন্নতা এবং সৃজনশীল কাজে অংশগ্রহণ করা অত্যন্ত জরুরী। এ
                                বিষয়গুলো সম্পর্কে সঠিক ধারণা প্রদানের লক্ষ্যে ১০-১৯ বছর বয়সীদের জন্য
                                পুষ্টি বিষয়ক "কৈশোরকালীন পুষ্টি ও স্বাস্থ্যসম্মত জীবনধারা" কোর্সটি প্রস্তুত করা
                                হয়েছে,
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
        <section id="course_section" class="course position-relative pt-10 mt-3 w-100 h-100" data-aos="zoom-in-up"
            data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-in-sine">
            <!--<div class="side-img-right position-absolute">-->
            <!--    <img src="{{ asset('assets/img/Characters/anime_1.gif') }}" class="w-100" alt="">-->
            <!--</div>-->
            <div class="container-lg container-xl container-xxl">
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

                <div class="carousel-wrap">
                    <div class="owl-carousel owl-theme px-5">
                        @foreach ($chapters as $key => $chapter)
                            <div class="item py-3 px-2 h-100">
                                <div class="card text-center h-100 m-0">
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
                    <div class="blogs-carousel owl-carousel owl-theme px-5">
                        @foreach ($blogs as $blog)
                            <div class="item py-3 px-2 h-100">
                                <div class="card text-center h-100 m-0">
                                    <div class="card-body position-relative">
                                        <iframe class="IframeVideo" id="video{{ $blog->id }}" width="100%"
                                            height="100%" src="{{ $blog->link .= '?enablejsapi=1' }}"
                                            title="YouTube video player" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                    <div class="card-footer text-center">
                                        <h5 class="header-font text-success">{{ $blog->name }}</h5>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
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
                        @php
                            $toDay = date('Y-m-d');
                        @endphp
                        @foreach ($webinars as $webinar)
                            <div class="item py-3 px-2 h-100">
                                <div class="card text-center h-100 m-0">
                                    <img src="{{ asset('storage/webinar/' . $webinar->image) }}"
                                        class="card-img-top mb-3" alt="{{ $webinar->name ?? '' }}" style="height:400px !important;">
                                    <div class="card-header">
                                        <h5 class="header-font text-success">{{ $webinar->name }}</h5>
                                        <p class="h5">
                                            @if($webinar->date > $toDay)
                                                আসন্ন ইভেন্ট
                                            @else
                                                বিগত ইভেন্ট
                                            @endif
                                        </p>
                                    </div>
                                    <div class="card-body pt-3 pb-0" style="overflow-y: scroll; height:200px;">
                                        {{ $webinar->description }}
                                        <br><br>
                                        <p>{{ 'তারিখ' }} : {{ $webinar->date }}<br>{{ 'সময়' }} : {{ $webinar->time }}</p>
                                        
                                            @if($webinar->location != "#")
                                                <p>{{ 'বিস্তারিত' }}:
                                                    <a
                                                        href="{{ $webinar->location }}">{{ Str::limit($webinar->location, 17,'...') }}
                                                    </a>
                                                </p>
                                            @elseif($webinar->date > $toDay)
                                                ইভেন্টে অংশগ্রহণ করতে নিচের রেজিস্ট্রেশন বাটনে ক্লিক করুন
                                            @endif
                                            
                                            
                                            
                                    </div>
                                    <div class="card-footer">
                                        {{-- <a  href="{{ route('dashboard') }}" type="button"
                                            class="btn btn-bg text-dark header-font">শুরু করুন</a> --}}
                                        @if($webinar->date > $toDay)
                                            @if (Auth::user())
                                                <button data-toggle="modal"
                                                    data-target="#webinarRegistrationModal_{{ $webinar->id }}"
                                                    class="btn btn-bg text-dark header-font">রেজিস্ট্রেশন </button>
                                            @else
                                                <button data-bs-toggle="modal"
                                                    data-bs-target="#webinarRegistrationModal_{{ $webinar->id }}"
                                                    class="btn btn-bg text-dark header-font">রেজিস্ট্রেশন </button>
                                            @endif
                                        @endif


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
                <div class="carousel-wrap adviser-carousel mx-auto">
                    <div class="owl-carousel owl-theme px-5">

                        @foreach ($upodeshtas as $upodeshta)
                            <div class="item py-3 px-2 h-100">
                                <div class="card h-100 m-0 text-center">
                                    <div class="card-img">
                                        <img src="{{ asset('storage/team/' . $upodeshta->image) }}"
                                            class="rounded card-img-top" alt="{{ $upodeshta->name }}">
                                    </div>

                                    <div class="card-body py-3 px-2">
                                        <h5 class="name header-font">
                                            @php
                                                $name = $upodeshta->name;
                                                $adviser_name = '';
                                                for ($i = 0; $i < strlen($name); $i++) {
                                                    if ($name[$i] == ',') {
                                                        break;
                                                    }
                                                    $adviser_name .= $name[$i];
                                                }

                                                echo $adviser_name;
                                            @endphp
                                        </h5>
                                        <p class="text-secondary fw-bold" style="font-size: 14px">
                                            @php
                                                $sign_pos = (int) stripos($upodeshta->name, ',');
                                                $adviser_designation = '';

                                                if ($sign_pos > 1) {
                                                    for ($i = $sign_pos + 1; $i < strlen($name); $i++) {
                                                        $adviser_designation .= $name[$i];
                                                    }
                                                }
                                                echo $adviser_designation;
                                            @endphp
                                        </p>
                                    </div>

                                    <div class="card-footer">
                                        <div class="row icon">
                                            <span class="col"><a href="{{ $upodeshta->facebook_url ?? '' }}"><i
                                                        class="fa-brands fa-facebook"></i></a></span>
                                            <span class="col"><a href="{{ $upodeshta->instagram_url ?? '' }}"><i
                                                        class="fa-brands fa-linkedin"></i></a></span>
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
            {{-- <div class=" container-lg container-xl container-xxl pb-5">
                <h2 class="text-center text-white pt-3 header-font">
                    টীম মেম্বার
                </h2>
                <div class="d-flex justify-content-center pb-3">
                    <div class="line-design d-grid text-center">
                        <span class="line line-h1 bg-white"></span>
                        <span class="line line-h2 bg-white"></span>
                    </div>
                </div>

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

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div> --}}
        </section>

        {{-- cases & stories --}}
        <section id="case_story" class="course position-relative pt-10 mt-3 w-100 h-100" data-aos="zoom-in-up"
            data-aos-duration="800" data-aos-delay="100" data-aos-easing="ease-in-sine">
            <!--<div class="side-img-right position-absolute">-->
            <!--    <img src="{{ asset('assets/img/Characters/anime_1.gif') }}" class="w-100" alt="">-->
            <!--</div>-->
            <div class="container-lg container-xl container-xxl">
                <h1 class="text-center header-font pt-3">
                    কেস ও স্টোরি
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

                <div class="carousel-wrap">
                    <div class="owl-carousel owl-theme px-5">
                        @foreach ($case_stories as $key => $case)
                            <div class="item py-3 px-2 h-100">
                                <div class="card text-center h-100 m-0">
                                    <div class="card-body">
                                        <h5 class="card-title header-font">{{ $numto->bnNum(1 + $key) }}:
                                            {{ $case->name }}
                                        </h5>
                                        <div class="card-text" style="text-align: justify;">
                                            {!! Str::limit($case->description, 500, '...') !!}
                                        </div>
                                        <a href="{{ route('case-story.frontend.details', $case->id) }}"
                                            class="btn btn-bg text-dark header-font">বিস্তারিত</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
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

                        <div class="single-team cursor-pointer">
                            <div class="card-img">
                                <img src="{{ asset('assets/img/partner/BIID-Foundation.png') }}" alt=""
                                    class="h-100 rounded card-img-top w-100">
                            </div>
                            <div class="team-text">
                                <p>
                                    <a href="https://www.facebook.com/BIID.BD"><i
                                            class="fa-brands fa-facebook"></i></a>
                                    <a href="https://www.linkedin.com/company/biid646/"><i
                                            class="fa-brands fa-linkedin"></i></a>
                                    <a class="d-flex align-content-center flex-wrap" href="https://www.youtube.com/@biid-bangladeshinstituteof2335"><i class="lni lni-youtube"></i></a>
                                </p>
                            </div>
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
                            বিড ফাউন্ডেশন একটি সামাজিক ব্যবসায় উদ্যোগ, যা টেকসই উন্নয়নের লক্ষ্যে সরকারী এবং
                            বেসরকারি
                            প্রতিষ্ঠান ও উদ্যোগের সাথে যৌথভাবে কৃষি, পুষ্টি, ও উদ্যোক্তা উন্নয়ন সংক্রান্ত কার্যক্রম
                            পরিচালনা করছে। বিড তথ্য-প্রযুক্তি ভিত্তিক সেবা প্রদানের মাধ্যমে পুষ্টি খাতে
                            কিশোর-কিশোরী ও
                            তরুণদের সক্ষমতা বৃদ্ধি এবং নেতৃত্ব বিকাশ, তরুণ উদ্যোক্তাদের দক্ষতা বৃদ্ধি, কৃষি
                            সম্প্রসারণ
                            কার্যক্রম আধুনিকায়নে বিভিন্ন কার্যক্রম পরিচালনা করে থাকে। বিড এর অন্যতম উদ্যোগ
                            সমূহ
                            হল
                            <b>নিউট্রিশন ক্লাব, ইন্টারন্যাশনাল নিউট্রিশন অলিম্পিয়াড, ই-কৃষক, বি-ল্যাব,
                                নির্ভয়া</b>।
                            বিড
                            ফাউন্ডেশন সকল কার্যক্রমে উদ্ভাবনী কৌশল অনুশীলনের জন্য নিয়মিতভাবে <b>উদ্ভাবন ল্যাব,
                                হ্যাকাথন,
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
                            উদ্যোগে ২০১৫ সালে নিউট্রিশন ক্লাব কার্যক্রম শুরু করা হয়। পুষ্টি ও স্বাস্থ্যসম্মত
                            জীবনধারা
                            নিশ্চিত করার
                            লক্ষ্যে কিশোরকিশোরী এবং তরুণদের
                            অংশগ্রহণ,
                            নেতৃত্ব প্রদান, খাদ্য নিরাপত্তা, নিরাপদ খাদ্য এবং পুষ্টি বিষয়ক কার্যক্রম সঠিকভাবে
                            পরিচালনার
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

                        <div class="single-team cursor-pointer">
                            <div class="card-img">
                                <img src="{{ asset('assets/img/nutrition_club.png') }}" alt=""
                                    class="h-100 rounded card-img-top w-100">
                            </div>
                            <div class="team-text">
                                <p>
                                    <a href="https://www.facebook.com/NutritionClub.NC/"><i
                                            class="fa-brands fa-facebook"></i></a>
                                    <a href="https://www.linkedin.com/company/nutrition-club121/"><i
                                            class="fa-brands fa-linkedin"></i></a>
                                    <a class="d-flex align-content-center flex-wrap" href="https://www.youtube.com/@NutritionClub-rw2ce"><i class="lni lni-youtube"></i></a>
                                </p>
                            </div>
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
                    <b>USAID</b> এর অর্থায়নে বাস্তবায়িত <b>“ফিড দ্য ফিউচার বাংলাদেশ নিউট্রিশন অ্যাক্টিভিটি”</b>
                    কিশোর ও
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
                                <div class="card cursor text-center m-0">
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

                <div id="myModal" class="modal gallery-modal">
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

                        <p class="header-font-p"><b>BIID Foundation</b> টিম <b>'ই-পুষ্টি'</b> প্লাটফর্মটির তথ্য
                            উপাত্ত,
                            গঠন কাঠামো
                            পর্যালোচনা ও সংস্করণ করেছেন। ই-পুষ্টি প্লাটফর্মটির আধুনিকায়ন, পরিমার্জন এবং অনলাইন কোর্স
                            প্রবর্তনে প্রয়োজনীয়
                            সহায়তা প্রদানের জন্য <b>BIID Foundation, USAID</b> এর অর্থায়নে বাস্তবায়িত
                            <b>'ফিড দ্য ফিউচার বাংলাদেশ নিউট্রিশন অ্যাক্টিভিটি'</b> প্রকল্পকে আন্তরিক কৃতজ্ঞতা
                            প্রকাশ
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
        <section id="map" class="map pt-10 mt-3 position-relative w-100 h-100 header-font-p">
            <div class="side-img-right position-absolute">
                <img src="{{ asset('assets/img/Characters/veg_4.png') }}" class="w-100" alt="">
            </div>
            <div class="container">
                <div class="row position-relative align-items-center">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 mb-3 map-image" data-aos="zoom-in"
                        data-aos-duration="1000" data-aos-delay="100">
                        <img src="{{ asset('images/map/map_png.png') }}" class="w-100" alt="Division">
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
                                    <td>{{  $numto->bnNum($dhaka) }}</td>
                                </tr>

                                <tr>
                                    <td>চট্টগ্রাম</td>
                                    <td>{{ $numto->bnNum($chittagang) }}</td>
                                </tr>
                                <tr>
                                    <td>রাজশাহী</td>
                                    <td>{{ $numto->bnNum($rajshahi) }}</td>
                                </tr>
                                <tr>
                                    <td>খুলনা</td>
                                    <td>{{ $numto->bnNum($khulna) }}</td>
                                </tr>
                                <tr>
                                    <td>সিলেট</td>
                                    <td>{{ $numto->bnNum($sylhet) }}</td>
                                </tr>
                                <tr>
                                    <td>বরিশাল</td>
                                    <td>{{ $numto->bnNum($barisal) }}</td>
                                </tr>
                                <tr>
                                    <td>রংপুর</td>
                                    <td>{{ $numto->bnNum($rangpur) }}</td>
                                </tr>
                                <tr>
                                    <td>ময়মনসিংহ</td>
                                    <td>{{ $numto->bnNum($mymensingh) }}</td>
                                </tr>
                                <tr>
                                    <td>সর্বমোট</td>
                                    <td>{{ $numto->bnNum($dhaka+$mymensingh+$rangpur+$barisal+$sylhet+$khulna+$rajshahi+$chittagang) }}</td>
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
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 header-font-p my-3 fadeInUp">
                        <form action="{{ route('message.store') }}" method="post">
                            @csrf
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label"> <b>নাম</b> </label>
                                <input type="name" class="form-control w-100" name="name"
                                    id="exampleFormControlInput1" placeholder="আপনার নাম ( English / বাংলা ) "
                                    required>
                            </div>
                             <input type="text" name="message_type" id="message_type" value="contact_us" hidden>
                            <div class="mb-3">
                                <label for="exampleFormControlInput2" class="form-label"> <b>ইমেইল (Email)</b>
                                </label>
                                <input type="email" class="form-control w-100" name="email"
                                    id="exampleFormControlInput2" placeholder="name@example.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label"> <b>মতামত / বার্তা</b>
                                </label>
                                <textarea class="form-control w-100" name="message" placeholder="Message/Suggestion"
                                    id="exampleFormControlTextarea1" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-color">মেসেজ পাঠান</button>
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

        @php
            $footer_ad = \App\Models\Advertisement::where('status', true)->where('position', 'Footer')->first();
        @endphp
        @if($footer_ad)
            <div id="advertisement-footer-banner" class="bg-light text-center">
                <a href="{{ $footer_ad->link }}" target="_blank">
                    <img src="{{asset('storage/advertisement/' . $footer_ad->image)}}" alt="{{ $footer_ad->name }}" class="img-fluid w-80">
                </a>
                <button type="button" class="btn-close position-absolute top-0 end-0 me-2 mt-2" aria-label="Close" onclick="removeFooterBanner()"></button>
            </div>
        @endif

    </main>

    <!-- ======= Footer ======= -->
    @include('home_page.home_footer')

    <!-- Vendor JS Files -->
    @if (Auth::user())
        @include('frontend.layouts.header_script')
    @else
        @include('home_page.home_page_script_cdn')
    @endif

    @include('home_page.home_page_script')
    @include('carousal_script')
    {{-- @include('frontend.layouts.youTube_stop_play_script') --}}
    @include('frontend.webinar_registration.webinar_registration_modal')

    <script>
        // {{-- Header ad script --}}
        function removeHeaderBanner() {
            const banner = document.getElementById("advertisement-header-banner");
            if (banner) {
                banner.style.display = "none";
            }
        }
        // {{-- Footer ad script --}}
        function removeFooterBanner() {
            const banner = document.getElementById("advertisement-footer-banner");
            if (banner) {
                banner.style.display = "none";
            }
        }
    </script>

</body>

</html>
