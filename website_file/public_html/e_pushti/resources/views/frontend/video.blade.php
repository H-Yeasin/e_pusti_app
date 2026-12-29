@extends('main_master')

@section('title', '| Vlog')

@section('page_content')
    <main class="videos">
        <div class="text-end">
            @include('frontend.full_instruction')
        </div>

        <header class="text-white text-center py-5">
            <h1 class="f-s-4 header-font">
                <img class="img-fluid me-3 mr-3" style="max-width: 50px" src="{{ asset('assets/icon/blogging.png') }}"
                    alt="">
                ভ্লগ
            </h1>
        </header>

        <div class="py-120">
            <section id="blogs" class="blogs position-relative w-100 h-100">
                <div class="container-lg container-xl container-xxl">

                    <div class="carousel-wrap">
                        <div class="owl-carousel blogs-carousel owl-theme px-5">
                            @foreach ($blogs as $key => $blog)
                                <div class="item py-3 px-2 h-100">

                                    <div class="card text-center h-100 m-0">

                                        <div class="card-body p-0 position-relative">
                                            <iframe class="IframeVideo" id="video{{ $blog->id }}" width="100%"
                                                height="100%" src="{{ $blog->link .= '?enablejsapi=1' }}" frameborder="0"
                                                {{-- allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" --}} allowfullscreen>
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
        </div>
        {{-- {{ $blogs->links('pagination::bootstrap-4') }} --}}
    </main>
@endsection

@section('page_js')
    <script>
        $(document).ready(function() {
            $("body").addClass('cloud-bg')
        })

        // pause video while cloase modal 
        // $('.modal').on('hidden.bs.modal', function() {
        //     console.log('hi');
        //     var videoElement = $(this).find('.video')[0];
        //     if (videoElement) {
        //         videoElement.pause();
        //     }
        // });
    </script>
@endsection
