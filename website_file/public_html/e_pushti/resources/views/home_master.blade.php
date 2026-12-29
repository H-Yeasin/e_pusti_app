<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>E-PUSHTI @yield('title')</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    {{-- bootstrap v5.3 --}}
    @include('home_master_cdn')
    @include('home_page.home_page_css')

    @yield('page_css')
    @stack('custom_css')

</head>
{{-- cloud-bg-course --}}

<body class="antialiased">
    {{-- header --}}
    @include('home_page.home_page_header')

    @yield('page_content')

    <!-- ======= Footer ======= -->
    @include('home_page.home_footer')

    {{-- script --}}
    <!-- Vendor JS Files -->
    @include('home_page.home_page_script_cdn')
    @include('frontend.layouts.youTube_stop_play_script')
    @include('carousal_script')
    
    @yield('page_js')
    @stack('custom-scripts')
</body>

</html>
