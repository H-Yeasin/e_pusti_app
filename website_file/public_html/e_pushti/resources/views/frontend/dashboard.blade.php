@php
    $numto = new Rakibhstu\Banglanumber\NumberToBangla();

@endphp
@extends("main_master")

@section('title', '| Dashboard')

@section("page_content")
    {{-- @dd(App\Models\Result::where('id', auth()->user()->id)->get('correct_ans')) --}}
    <script>
        var a = {{ auth()->user()->id }};
    </script>
    <div class="m-lg-5 m-2 header-font-p dasboard">

        <div class="d-header d-md-flex text-white shadow-1">
            <div class="d_board_img p-3 text-center">
                @if (auth()->user()->image)
                    <img src="{{ asset("storage/student/" . auth()->user()->image ?? "") }} " alt="{{ auth()->user()->name }}" class="rounded-circle">
                @else
                    <img src="{{ asset("images/no_user.gif") }}" alt="Profile" class="rounded-circle">
                @endif
            </div>
            <div class="f-s-4 m-auto p-2">
                <div class="font-weight-bold" style="line-height: 1.4; text-shadow: 2px 2px #F45662;"> অভিনন্দন,
                    {{ auth()->user()->name }} !!!</div>
                <div class="f-s-3 font-weight-bold">ই-পুষ্টি প্লাটফর্মে আপনাকে স্বাগতম</div>
                <div class="f-s-1">পুষ্টি ও স্বাস্থ্যসম্মত জীবনধারা বিষয়ে কিশোরকিশোরী ও তরুণদের
                    সচেতনতা, জ্ঞান, দক্ষতা
                    এবং নেতৃত্ব সৃষ্টির জন্য তথ্য-প্রযুক্তি ভিত্তিক একটি উদ্যোগ হল ই-পুষ্টি।</div>
            </div>
        </div>

        <div class="row my-3 my-md-5 mx-auto">
            <div class="col-md-12 mb-md-5 mb-3 d_board_star" style="text-shadow: 1px 1px 1px blue;">
                <div class="row m-auto bg_light_blue rounded-16 shadow-1">
                    <div class="col-sm-6 m-auto text-right mid-img">
                        <img src="{{ asset("assets/img/Characters/Dashboard-girl.png") }}" style="width: 65%;" alt="">
                    </div>
                    <div class="col-sm-6 m-auto text-center text-md-left">
                        <div class="f-s-4 my-1 font-weight-bold">
                            গড় 
                            <img src="{{ asset("assets/img/Characters/star.png") }}" class="mr-3" alt="">
                            সংখ্যা: {{ $numto->bnNum($avg_star) }}/{{ $numto->bnNum(5) }}
                        </div>
                        <div class="f-s-4 my-1 font-weight-bold">
                            মোট 
                            <img src="{{ asset("assets/img/Characters/star.png") }}" class="mr-3" alt="">
                            সংখ্যা: {{ $numto->bnNum($acheived_star) }}/{{ $numto->bnNum($total_star) }}
                        </div>
                        <div class="f-s-4 my-1 font-weight-bold">
                            সম্পন্ন অধ্যায়:
                            {{ $numto->bnNum($completed_chapters) }}/{{ $numto->bnNum($total_chapters) }}
                        </div>
                        <div class="f-s-4 my-1 font-weight-bold">
                            সম্পন্ন পাঠ:
                            {{ $numto->bnNum($completed_lessons) }}/{{ $numto->bnNum($total_lessons) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-md-5 mb-3">
                <div class="chartCard bg_light_blue rounded-16 shadow-1 m-md-auto w-100 h-100">
                    <div class="chartBox w-100">
                        <canvas id="pieChart" style="height: 400px !important; padding-block: 10px;"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-md-5 mb-3 ">
                <div class="bar-chartCard p-lg-3 bg_light_blue rounded-16 shadow-1 m-md-auto w-100 h-100">
                    <div class="bar-chartBox w-100 h-100">
                        <canvas id="barChart" style="padding-block: 10px;"></canvas>
                    </div>
                </div>
            </div>

            @if ($completed_lessons == $total_lessons)
                <div class="col-3 mb-3 text-left">
                    @if (Auth::user()->overview == null)
                        <a href="{{ route("courses") }}" class="btn btn-bg mt-2 f-s-2 font-weight-bold">কোর্স শুরু করতে প্রবেশ করুন</a>
                    @else
                        <a href="{{ route("courses.view", Auth::user()->overview->current_lesson_id) }}" class="btn btn-bg mt-2 f-s-2 font-weight-bold">
                            চলমান কোর্স</a>
                    @endif
                </div>
                <div class="col-3 mb-3 text-left">

                    <a href=" {{ route("student.certificate") }} " class="btn btn-bg mt-2 f-s-2 font-weight-bold">
                        সার্টিফিকেট</a>

                </div>
            @else
                <div class="col-6 mb-3 text-left">
                    @if (Auth::user()->overview == null)
                        <a href="{{ route("courses") }}" class="btn btn-bg mt-2 f-s-2 font-weight-bold">কোর্স শুরু করতে প্রবেশ করুন</a>
                    @else
                        <a href="{{ route("courses.view", Auth::user()->overview->current_lesson_id) }}" class="btn btn-bg mt-2 f-s-2 font-weight-bold">
                            চলমান কোর্স</a>
                    @endif
                </div>
            @endif
            <div class="col-6 mb-3 text-right">
                <a href="{{ route("blog.frontend.index") }}" class="btn btn-bg mt-2 f-s-2 font-weight-bold">
                    ভ্লগ লিস্ট</a>
            </div>
        </div>
    </div>
@endsection

@section("page_js")
    <script>
        $(document).ready(function() {
            $('body').addClass('cloud-bg');
        });
    </script>
    {{-- graph bar --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.0/dist/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>

    {{-- <script src="{{ asset("assets/js/ChartJs.js") }}"></script> --}}
    @include("frontend.layouts.partials.chart")
@endsection
