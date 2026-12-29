@extends('main_master')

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
            <section id="blog" class="blog position-relative w-100 h-100">
                <div class="container-lg container-xl container-xxl">

                    <div class="carousel-wrap">
                        <div class="owl-carousel owl-theme px-5">
                            @foreach ($blogs as $key => $blog)
                                <div class="item py-3 px-2 h-100">
                                    <div class="card text-center h-100 m-0">
                                        @if (!$blog->video)
                                            <a href="{{ $blog->link }}" class="h-100">
                                                <div class="card-body p-0 position-relative">
                                                    <img class="card-img-top"src="{{ asset('storage/blog/' . $blog->image) }}"
                                                        alt="{{ $blog->name }}">
                                                    <div class="overlay"></div>
                                                    <div class="play-button">
                                                        <i class="fas fa-play-circle fa-3x"></i>
                                                    </div>
                                                </div>
                                                <div class="card-footer text-center h-100">
                                                    <h5 class="header-font text-success">{{ $blog->name }}</h5>
                                                </div>
                                            </a>
                                        @else
                                            <a href="#" data-toggle="modal" data-target="#video{{ $blog->id }}">
                                                <div class="card-body p-0 position-relative">
                                                    <img class="card-img-top"src="{{ asset('storage/blog/' . $blog->image) }}"
                                                        alt="{{ $blog->name }}">
                                                    <div class="overlay"></div>
                                                    <div class="play-button">
                                                        <i class="fas fa-play-circle fa-3x"></i>
                                                    </div>
                                                </div>
                                                <div class="card-footer text-center">
                                                    <h5 class="header-font text-success">{{ $blog->name }}</h5>
                                                </div>
                                            </a>
                                        @endif

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @foreach ($blogs as $key => $blog)
                        @if ($blog->video)
                            <!-- Modal -->
                            <div class="modal fade" id="video{{ $blog->id }}" tabindex="-1"
                                aria-labelledby="videoLabel{{ $blog->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="videoLabel{{ $blog->id }}">
                                                {{ $blog->name }}
                                            </h1>
                                        </div>
                                        <div class="modal-body" style="height: 70vh;">
                                            <video class="video" id="video{{ $blog->id }}" width="100%" height="100%" controls>
                                                <source src="{{ asset('storage/blog/' . $blog->video) }}" type="video/mp4">
                                                <source src="{{ asset('storage/blog/' . $blog->video) }}" type="video/avi">
                                                <source src="{{ asset('storage/blog/' . $blog->video) }}" type="video/mov">
                                                <source src="{{ asset('storage/blog/' . $blog->video) }}"
                                                    type="video/webm">
                                                <source src="{{ asset('storage/blog/' . $blog->video) }}" type="video/ogg">
                                            </video>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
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
        $('.modal').on('hidden.bs.modal', function() {
            console.log('hi');
            var videoElement = $(this).find('.video')[0];
            if (videoElement) {
                videoElement.pause();
            }
        });
    </script>
@endsection
