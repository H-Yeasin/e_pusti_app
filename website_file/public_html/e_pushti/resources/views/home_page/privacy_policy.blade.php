<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>E-PUSHTI | Privacy Policy</title>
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

    <section class="privacy">
        <header class="text-white text-center py-5">
            <h1 class="display-6 header-font">
                {{-- <span class="me-3"><i class="fa-solid fa-person-circle-question fa-bounce"></i></span> --}}
                <img class="img-fluid me-3" style="max-width: 50px" src="{{ asset('assets/icon/privacy.png') }}"
                    alt="">
                প্রাইভেসি পলিসি
            </h1>
        </header>

        <div class="container my-5">
            {!! $privacy_policy->description ?? '' !!}
        </div>
    </section>


    <!-- ======= Footer ======= -->
    @include('home_page.home_footer')
    <!-- Vendor JS Files -->
    @include('home_page.home_page_script_cdn')

</body>

</html>
