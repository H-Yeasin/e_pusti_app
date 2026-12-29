@php
    $numto = new Rakibhstu\Banglanumber\NumberToBangla();

@endphp

@extends('main_master')

@section('title', '| Certificate')

@push('custom_css')
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <style>
        .certificate-container .username {
            top: 52%;
            left: 52%;
            top: 52%;
            left: 52%;
            transform: translate(-50%, -50%);
        }

        .p-star img {
            width: 10%;
        }

        .p-star-content {
            width: 22rem;
            margin: auto;
        }

        .p-star img {
            width: 10%;
        }

        .p-star-content {
            width: 22rem;
            margin: auto;
        }

        .star {
            top: 24%;
            top: 24%;
            width: 100%;
        }

        .star img {
            width: 30px;
        }

        .star .star-right {
            position: absolute;
            right: 11%;
            right: 11%;
        }

        .star .star-left {
            left: 11%;
            left: 11%;
            position: absolute;
        }

        .star .star-right span,
        .star .star-left span {
            font-size: 1.6rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: black;
        }

        @media screen and (min-width: 1400px) {
            .star img {
                width: 50px;
            }
        }

        @media screen and (max-width: 1200px) {

            .star .star-right span,
            .star .star-left span {
                font-size: 22px;
            }
        }
    </style>
@endpush

@section('page_content')
    @php
        $total_stars = $avg_star;
    @endphp
    <div class="container certificate-container text-center py-5">
        <div class="position-relative mb-5" id="content"  style="min-width: 1080px !important;">
            <img src="{{ asset('images/Certificate/cerficate.png') }}" class="w-100" alt="Certificate" style="border: 30px ridge;">

            <div class="position-absolute bg-transparent username">
                <h1 class="username-text fw-bold text-uppercase fs-1">{{ auth()->user()->name ?? 'Your Name' }}</h1>
                <div class="p-star my-4 d-flex justify-content-center g-3">
                    <?php for ($i=0; $i < $total_stars ; $i++) { ?>
                    <img src="{{ asset('assets/img/Characters/star.png') }}" alt="{{ $i }}">
                    <?php } ?>
                </div>
                <div class="p-star-content my-4 fs-6 text-capitalize text-body-tertiary">
                    has successfully achieved {{ $total_stars }} @if($total_stars == 1) star @else stars @endif in N001(কৈশোরকালীন পুষ্টি ও স্বাস্থ্যসম্মত জীবনধারা) course of e-pushti
                </div>

            </div>


            <div class="position-absolute bg-transparent star">
                <div class="my-1 font-weight-bold star-right">
                    <span>
                        Total &nbsp;
                        <img src="{{ asset('assets/img/Characters/star.png') }}" alt="">
                    </span>
                    <span>
                        {{ $acheived_star }}/{{ $total_star }}
                    </span>
                </div>
            </div>

        </div>
        <div class="text-center my-3">
            <a id="downloadLink" target="_blank" download="certificate.jpg" href="certificate.jpg"
                class="btn btn-lg btn-success header-font mx-auto">
                সার্টিফিকেট ডাউনলোড করুন
            </a>
            <p><small class="h6 text-danger">Download the certificate for better view.</small></p>
        </div>
    </div>
@endsection

@section('page_js')
    <script>
        function downloadCertificate() {
            // Capture the certificate container using html2canvas
            html2canvas(document.querySelector("#content"), {
                useCORS: true
            }).then(canvas => {
                // Convert the canvas to a data URL
                var imageData = canvas.toDataURL("image/jpg");

                // Create a download link
                var downloadLink = document.createElement("a");
                console.log(downloadLink);
                downloadLink.href = imageData;
                downloadLink.download = "certificate.png";

                // Append the link to the document and trigger a click event to download
                document.body.appendChild(downloadLink);
                downloadLink.click();

                document.body.removeChild(downloadLink);
            });
        }

        document.getElementById("downloadLink").addEventListener("click", function() {
            downloadCertificate();
        });
    </script>
@endsection
