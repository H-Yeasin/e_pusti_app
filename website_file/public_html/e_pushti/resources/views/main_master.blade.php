<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>E-PUSHTI @yield('title')</title>

    {{-- bootstrap v4.3 --}}
    @include('frontend.layouts.header_link')
    @yield('page_css')
    @stack('custom_css')

</head>
{{-- cloud-bg-course --}}

<body class="antialiased" onresize="responsive()">
    {{-- header --}}
    {{-- @include('frontend.layouts.header_design') --}}
    @include('frontend.layouts.new_header')

    @yield('page_content')

    {{-- script --}}
    @include('frontend.layouts.header_script')
    {{-- @include('frontend.layouts.youTube_stop_play_script') --}}
    @include('carousal_script')
    
    @yield('page_js')
    @stack('custom-scripts')
</body>

</html>
