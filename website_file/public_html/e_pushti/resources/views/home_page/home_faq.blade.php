<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>E-PUSHTI | FAQ</title>
    <meta content="" name="description">
    <meta content="" name="keywords">
    <!-- Favicons -->

    @include('backend.layouts.partials.cdn')
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/scss/style-min.css') }}">
    @include('home_page.home_page_css')
    
</head>

<body class="cloud-bg mx-auto mx-auto">
    @include('home_page.home_page_header')

    <section class="home_faq">

        <header class="text-white text-center py-5">

            <h1 class="display-6 header-font">
                {{-- <span class="me-3"><i class="fa-solid fa-person-circle-question fa-bounce"></i></span> --}}
                <img class="img-fluid me-3" style="max-width: 50px" src="{{ asset('assets/icon/faq.png') }}"
                    alt="">
                সচরাচর জিজ্ঞাসিত প্রশ্ন
            </h1>
        </header>

        <div class="container my-5">

            <div class="accordion" id="faqAccordion">
                <!-- FAQ Item 1 -->
                <div class="accordion-item">
                    <div class="accordion-header header-font-p" id="faqHeading1">
                        <button class="accordion-button collapsed fw-semibold fs-5" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="false"
                            aria-controls="faqCollapse1">
                            ই-পুষ্টি কি?
                        </button>
                    </div>
                    <div id="faqCollapse1" class="accordion-collapse collapse" aria-labelledby="faqHeading1"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p class="header-font-p">
                                ই-পুষ্টি হল তথ্য ও প্রযুক্তি ভিত্তিক লার্নিং প্ল্যাটফর্ম যা বাংলাদেশের কিশোর কিশোরীদের
                                দক্ষতা বৃদ্ধির জন্য কাজ করে।
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 2 --}}
                <div class="accordion-item">
                    <div class="accordion-header header-font-p" id="faqHeading2">
                        <button class="accordion-button collapsed fw-semibold fs-5" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false"
                            aria-controls="faqCollapse2">
                            আমি কখন এবং কীভাবে কোর্সটি করতে পারব?
                        </button>
                    </div>
                    <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faqHeading2"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p class="header-font-p">
                                আপনি ই-পুষ্টিতে রেজিঃস্ট্রেশন করে যেকোন সময় যেকোন জায়গা থেকে আপনার স্মার্ট ফোন /
                                কম্পিউটার /
                                ল্যাপটপ / ট্যাবের সাহায্যে কোর্সটি করতে পারবেন। আপনার শিক্ষা প্রতিষ্ঠানটি শেখ রাসেল
                                ডিজিটাল ল্যাবের
                                আওতাধীন হলে কিংবা আপনার শিক্ষা প্রতিষ্ঠানে কম্পিউটার ল্যাব থাকলে আপনি ল্যাব থেকে এই
                                কোর্স এবং ই-পুষ্টি
                                ওয়েবসাইটের অন্যান্য কার্যক্রমেও অংশ নিতে পারবেন।

                            </p>
                        </div>
                    </div>
                </div>

                {{-- 3 --}}
                <div class="accordion-item">
                    <div class="accordion-header header-font-p" id="faqHeading3">
                        <button class="accordion-button collapsed fw-semibold fs-5" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false"
                            aria-controls="faqCollapse3">
                            রেজিস্ট্রেশন কীভাবে করব?
                        </button>
                    </div>
                    <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faqHeading3"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p class="header-font-p">
                                ই-পুষ্টি ওয়েবসাইটের উপরের ডানপাশের রেজিষ্ট্রেশন বাটনে ক্লিক করবেন এবং আপনার নাম,
                                প্রতিষ্ঠান এবং
                                অন্যান্য তথ্য দিয়ে ফর্মটি পূরণ করবেন। <br>
                                অনলাইন কোর্সে অংশগ্রহণ করার জন্য নিবন্ধন অত্যাবশ্যকীয় এবং অন্যান্য সেবা
                                গ্রহণের জন্য নিবন্ধন অত্যাবশ্যকীয় নয়।
                            </p>
                        </div>
                    </div>
                </div>

                

                {{-- ৫ --}}
                <div class="accordion-item">
                    <div class="accordion-header header-font-p" id="faqHeading5">
                        <button class="accordion-button collapsed fw-semibold fs-5" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faqCollapse5" aria-expanded="false"
                            aria-controls="faqCollapse5">
                            আমি পাসওয়ার্ডটি ভুলে গেছি। এটিকে কীভাবে রিসেট করতে পারি?
                        </button>
                    </div>
                    <div id="faqCollapse5" class="accordion-collapse collapse" aria-labelledby="faqHeading5"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p class="header-font-p"><b>Log In</b> পেইজে গিয়ে <b>পাসওয়ার্ড রিসেট এর জন্য আবেদন</b> লিংকে ক্লিক করবেন এবং আপনার রেজিস্ট্রেশন করা ইমেইলটি সাবমিট করবেন। পরবর্তীতে আপনার ইমেইলে আমাদের পক্ষ থেকে পাসওয়ার্ড রিসেট এর জন্য একটি লিংক পাবেন। উক্ত লিংকে ক্লিক করে আপনার অ্যাকাউন্ট এর রেজিস্টারকৃত ইমেইলটি এবং আপনার নতুন পাসওয়ার্ড প্রদান করবেন. আপনার পাসওয়ার্ড রিসেট হয়ে যাবে। কোন সমস্যার সম্মুখীন হলে 
                                <b>Contact Us</b> অপশনে গিয়ে আমাদের
                                সাথে যোগাযোগ করতে পারবেন।
</p>
                        </div>
                    </div>
                </div>

                {{-- 6 --}}
                <div class="accordion-item">
                    <div class="accordion-header header-font-p" id="faqHeading6">
                        <button class="accordion-button collapsed fw-semibold fs-5" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faqCollapse6" aria-expanded="false"
                            aria-controls="faqCollapse6">
                            আমি কী একসাথে একাধিক অধ্যায়(চ্যাপ্টার) শুরু করতে পারি?
                        </button>
                    </div>
                    <div id="faqCollapse6" class="accordion-collapse collapse" aria-labelledby="faqHeading6"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p class="header-font-p">
                                না। একটি অধ্যায় সফলভাবে সম্পন্ন করার পরই অন্য একটি চ্যাপ্টার শুরু করতে পারবেন।
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 7 --}}
                <div class="accordion-item">
                    <div class="accordion-header header-font-p" id="faqHeading7">
                        <button class="accordion-button collapsed fw-semibold fs-5" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faqCollapse7" aria-expanded="false"
                            aria-controls="faqCollapse7">
                            আমি কী কোর্সটি প্রিন্ট করতে পারি?
                        </button>
                    </div>
                    <div id="faqCollapse7" class="accordion-collapse collapse" aria-labelledby="faqHeading7"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p class="header-font-p">
                                না। এই কোর্সের অধ্যায় গুলো প্রিন্ট করা যাবে না।
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 8 --}}
                <div class="accordion-item">
                    <div class="accordion-header header-font-p" id="faqHeading8">
                        <button class="accordion-button collapsed fw-semibold fs-5" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faqCollapse8" aria-expanded="false"
                            aria-controls="faqCollapse8">
                            এই কোর্সটিতে কী কোনো সার্টিফিকেট দেয়া হবে?
                        </button>
                    </div>
                    <div id="faqCollapse8" class="accordion-collapse collapse" aria-labelledby="faqHeading8"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p class="header-font-p">
                                হ্যাঁ। সম্পূর্ণ কোর্সটি সফলভাবে সম্পন্ন করার পর সার্টিফিকেট দেয়া হবে।
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 9 --}}
                <div class="accordion-item">
                    <div class="accordion-header header-font-p" id="faqHeading9">
                        <button class="accordion-button collapsed fw-semibold fs-5" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faqCollapse9" aria-expanded="false"
                            aria-controls="faqCollapse9">
                            ডিজিটাল সার্টিফিকেটটি কিভাবে পাবো?
                        </button>
                    </div>
                    <div id="faqCollapse9" class="accordion-collapse collapse" aria-labelledby="faqHeading9"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p class="header-font-p">
                                সার্টিফিকেট পাওয়ার জন্য কোর্সে সর্বনিম্ন ৫০% মার্কস পেতে হবে, আপনি উত্তীর্ণ হলে একটি
                                ই-সার্টিফিকেট দৃশ্যমান হবে। এর নিচেই 'Download' বাটনে ক্লিক করলে আপনি সার্টিফিকেটটি
                                ডাউনলোড করতে পারবেন।
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 10 --}}
                <div class="accordion-item">
                    <div class="accordion-header header-font-p" id="faqHeading10">
                        <button class="accordion-button collapsed fw-semibold fs-5" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faqCollapse10" aria-expanded="false"
                            aria-controls="faqCollapse10">
                            আমি কী সার্টিফিকেটটি প্রিন্ট করতে পারব?
                        </button>
                    </div>
                    <div id="faqCollapse10" class="accordion-collapse collapse" aria-labelledby="faqHeading10"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p class="header-font-p">
                                হ্যাঁ। আপনি ডাউনলোড করা সার্টিফিকেট প্রিন্ট করতে পারবেন।
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 11 --}}
                <div class="accordion-item">
                    <div class="accordion-header header-font-p" id="faqHeading11">
                        <button class="accordion-button collapsed fw-semibold fs-5" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faqCollapse11" aria-expanded="false"
                            aria-controls="faqCollapse11">
                            ই-পুষ্টি ওয়েবসাইট এর কার্যক্রম সম্পর্কে জানতে কোথায় বা কিভাবে যোগাযোগ করব?
                        </button>
                    </div>
                    <div id="faqCollapse11" class="accordion-collapse collapse" aria-labelledby="faqHeading11"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p class="header-font-p">
                                আপনি ই-পুষ্টি ওয়েবসাইটের 'Contact us' অপশনে ক্লিক করে আমাদের সাথে যোগাযোগ করতে পারেন।
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ======= Footer ======= -->
    @include('home_page.home_footer')

    <!-- Vendor JS Files -->
    @include('home_page.home_page_script_cdn')
    <script>
        //................faq button start.....................//
        // Toggle arrow icon on accordion click
        document.querySelectorAll('.accordion-button').forEach(function(button) {
            button.addEventListener('click', function() {
                const arrow = this.querySelector('.arrow');
                if (arrow) {
                    arrow.classList.toggle('rotate');
                }
            });
        });
    </script>
</body>

</html>
