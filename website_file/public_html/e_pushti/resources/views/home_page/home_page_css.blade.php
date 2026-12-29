<style>
body {font-family: Arial, Helvetica, sans-serif;}


/* modal Start */

/* The modal0 (background) */
.modal0 {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 10001; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* modal0 Content */
.modal0-content {
  position: relative;
  background-color: #fefefe;
  margin: auto;
  padding: 0;
  border: 1px solid #888;
  width: 50%;
  box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2),0 6px 20px 0 rgba(0,0,0,0.19);
  -webkit-animation-name: animatetop;
  -webkit-animation-duration: 0.4s;
  animation-name: animatetop;
  animation-duration: 0.4s
}

@media screen and (max-width: 768px) {
    .modal0-content{
        width: 85%;
    }
}

/* Add Animation */
@-webkit-keyframes animatetop {
  from {top:-300px; opacity:0} 
  to {top:0; opacity:1}
}

@keyframes animatetop {
  from {top:-300px; opacity:0}
  to {top:0; opacity:1}
}

/* The Close Button */
.close {
	margin-top: -30px;
    margin-right: -40px;
    border: 2px solid white;
    border-radius: 50px;
    padding: 1px 7px;
    background-color:purple;
  color: white;
  float: right;
  font-size: 14px;
}

.close:hover,
.close:focus {
  color: #000;
  border-color: black;
  text-decoration: none;
  cursor: pointer;
}

.modal0-header {
  padding: 2px 16px;
  background-color: transparent;
  color: white;
}

.modal0-body {padding: 2px 16px;}

.modal0-footer {
  padding: 2px 16px;
  background-color: #5cb85c;
  color: white;
}
/* modal End */



    @font-face {
        font-family: HeaderFont;
        src: url("../font/kalpurush.ttf");
    }

    h1, h2, h3, h4, h5, h6{
        font-family: HeaderFont !important;
    }

    footer{
        font-family: HeaderFont !important;
    }

    p, a, span{
        font-family: HeaderFont !important;
    }
    
    .header-font {
        font-family: HeaderFont;
        font-weight: bold;
    }

    .header-font-p {
        font-family: HeaderFont;
        font-size: 20px;
        line-height: 2;
        word-spacing: 4px;
    }

    .pt-6 {
        padding-top: 6rem !important;
    }

    .mt-20 {
        margin-top: 20%;
    }

    .pt-10 {
        padding-top: 10%;
    }

    .mt-10 {
        margin-top: 10%;
    }

    .mb-10 {
        margin-bottom: 10%;
    }

    .my-10 {
        margin: 10% auto;
    }

    .w-10 {
        width: 10%;
    }

    .top-25 {
        top: 25% !important;
    }

    .start-25 {
        left: 25% !important;
    }

    .translate-middle-50 {
        transform: translate(-50%, -30%) !important;
    }

    .btn-bg {
        background-color: #ffbf00;
        box-shadow: 0 4px #d58f26;
    }

    .btn-bg:hover,
    .btn-bg:focus,
    .btn-bg:active,
    .lang .btn-check:checked+.btn,
    .lang .btn.active,
    .lang .btn.show,
    .lang .btn:first-child:active,
    .lang :not(.btn-check)+.btn:active {
        background-color: #ffbf00 !important;
        color: white !important;
        border-color: transparent !important;
        transform: scale(1.05);
    }

    .card {
        width: 100%;
    }

    .course .card:hover,
    .webiner .card:hover {
        transform: scale(1.02);
        border: 1px solid green;
    }

    .adviser .card {
        box-shadow: none;
    }

    .adviser .card:hover,
    .team-members .card:hover {
        transform: scale(1.04);
    }

    .card-img {
        display: flex;
        justify-content: center;
    }
    
    .card-img-top {
        object-fit: cover;
        /*object-position: top;*/
    }
    
    .adviser .card .card-img {
        height: 16rem;
    }
    
    .adviser .card .card-img-top {
      height: calc(100% - 16px);
      object-fit: cover;
      width: 100%;
    }
    
    @media (min-width: 1400px) {
        .adviser .card .card-img {
          height: 20rem;
        }
    }
    
    .team-members .card .card-img,
    /*.course .card .card-img-top,*/
    .blogs .card .card-img-top,
    .gallery .card .card-img-top {
        height: 14rem;
    }
    
    .gallery .card .card-img-top {
        object-fit: cover;
        object-position: top;
    }

    .card-border {
        border: 2px solid #3a6d23;
    }

    /* navbar */
    /* .navbar_top {
        z-index: 9999;
    } */

    .navbar-nav .lang .dropdown-menu {
        z-index: 10000;
    }

    .navbar_top .dropdown-profile .dropdown-menu {
        left: unset;
        right: 0;
    }

    .navbar_top .dropdown-profile .dropdown-menu .dropdown-header img {
        max-height: 100px;
    }

    .navbar_top .navbar-nav .nav-item a,
    .navbar_top .navbar-nav .nav-item button {
        color: #000;
        letter-spacing: 1px;
        display: block;
        padding: 10px 15px;
        border-radius: 4px;
        text-decoration: none;
    }

    .navbar_top .navbar-nav .nav-item .nav-link {
        font-size: 20px;
        font-weight: bold;
    }

    .navbar_top .navbar-nav .nav-item a:hover,
    .navbar_top .navbar-nav .nav-item button:hover {
        background-color: #ffbf00;
        color: white !important;
        border-color: transparent;
        transform: scale(1.05);
    }


    .navbar_top .navbar-nav .nav-item a img,
    .navbar_top .navbar-nav .nav-item button img {
        display: block;
        margin-bottom: 4px;
    }

    .navbar_top.navbar-expand-lg {
        box-shadow: 0px 0px 20px 0px hsla(0, 0%, 0%, 0.25);
    }


    .navbar_top .img-fluid {
        max-width: 25px;
        height: auto;
    }

    .course-video {
        width: fit-content;
    }

    .navbar-bottom-img {
        top: 100%;
        position: absolute;
        /* right: 0%; */
        z-index: 999;
        min-width: 100%;
    }
    
    #btn-back-to-top {
        position: fixed;
        bottom: 20px;
        right: 20px;
        display: none;
        z-index: 9999;
    }
    
    /* read more button */
    #more {
        display: none;
    } 

    .banner-in {
        background-color: #03ac13;
        height: 90%;
        z-index: 10;
    }

    .banner-in .svg {
        top: 100%;
        z-index: -2;
    }

    /* section banner */
    .banner-in::before {
        content: url("/assets/icon/wave1.svg");
        position: absolute;
        width: 100%;
        top: 99%;
        z-index: -1;
    }

    /* .banner::after {
        content: url("/assets/img/Characters/16.png");
        position: absolute;
        width: 100%;
        height: 50vh;
    } */

    /* img overlay */

    .single-team {
        display: block;
        margin: auto;
        width: 90%;
        height: 100%;
        padding-bottom: 6rem;
        position: relative;
        transition: .6s ease-out;
        /* border-radius: 0.375rem !important; */
        /* box-shadow: 0 10px 10px rgba(0, 0, 0, 0.5); */
    }

    .single-team:hover {
        transform: translateY(15px);
    }

    .single-team::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        display: block;
        width: 100%;
        height: 100%;
        border-radius: 0.375rem !important;
        /* background: linear-gradient(to top, #292929, transparent); */
        background: #29292980;
        z-index: 2;
        opacity: 0;
        transition: 0.5s;

    }

    .single-team:hover::before {
        opacity: 1;
    }

    .single-team .team-text {
        color: white;
        text-align: center;
        width: 100%;
        position: absolute;
        left: 50%;
        bottom: 0%;
        transform: translate(-50%, 0%);
        z-index: 3;
        opacity: 0;
        transition: 0.5s;
    }

    .single-team:hover .team-text {
        opacity: 1;
        transform: translate(-50%, -10%);
    }

    .team-text p {
        display: flex;
        gap: 32px;
        justify-content: center;
    }

    .team-text p a {
        font-size: 50px;
        color: white;
    }

    .team-text p a:hover i,
    .team-text p a:focus i {
        color: blue;
        /* box-shadow: 0 0 0 .25rem #45aeff6b; */
        filter: drop-shadow(0 0 0.75rem #45aeff6b);
    }

    /* line */
    .line {
        width: 150px;
        height: 2px;
        background-color: black;
        margin-block: 4px;
        transform-origin: left;
        animation: menuBtn 400ms ease-in-out alternate infinite;
    }

    /* side-img */
    .side-img-left,
    .side-img-right {
        width: 14rem;
        height: 20%;
        z-index: -1;
        -webkit-animation: mover 1s infinite alternate;
        animation: mover 1s infinite alternate;
    }

    @-webkit-keyframes mover {
        0% {
            transform: translateY(0);
        }

        100% {
            transform: translateY(-20px);
        }
    }

    @keyframes mover {
        0% {
            transform: translateY(0);
        }

        100% {
            transform: translateY(-20px);
        }
    }

    .side-img-left {
        top: -5%;
        left: 10%;
    }

    .side-img-right {

        top: 0;
        right: 10%;
    }

    .gallery .line {
        background-color: white;
    }

    .line.line-h2 {
        animation-delay: 150ms;
    }

    @keyframes menuBtn {
        0% {
            transform: scaleX(1);
        }

        100% {
            transform: scaleX(0.5);
        }
    }

    .fadeInUp {
        animation: fadeInUp 3s alternate both;
    }

    @keyframes fadeInUp {
        from {
            transform: translate3d(0, 80px, 0)
        }

        to {
            transform: translate3d(0, 0, 0);
            opacity: 10
        }
    }

    /* gallery */
    .translate3d {
        transform: translate3d(0px, 0px, 0px)
    }

    .gallery-item {
        transition: transform .8s ease-in-out;
    }

    .gallery-item:hover {
        transform: rotate(9deg);
    }

    .gallery .card {
        background: transparent;
        box-shadow: none;
    }

    /* map */
    .map .table thead tr th {
        background: var(--e-pushti-green);
        color: white;
    }

    .map .table tr:nth-child(odd) td {
        background: #effae9;
    }

    .map .table tr:nth-child(even) td {
        background: #abda91;
    }

    /* contact */
    .contact .form-label {
        color: green;
    }

    .contact .form-control {
        border: var(--bs-border-width) solid green;
    }

    .contact .form-control:focus {
        border-color: #d58f26;
        box-shadow: 0 0 0 .25rem #fbcd446b;
    }

    /* icon */
    .icon span a i {
        font-size: 2rem;
    }

    /* footer */
    .bg-img {

        background-image: url("/images/home_footer/1234.jpg");
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
        color: #fff;
        padding: 60px 0;
    }

    /* slider start */
    .adviser-carousel {
        width: 87%;
    }

    .owl-nav {
        display: block !important;
    }

    .owl-carousel .owl-stage {
        display: flex;
    }

    .owl-carousel .owl-nav button.owl-prev,
    .owl-carousel .owl-nav button.owl-next {
        font-size: 2rem !important;
        position: absolute;
        top: 0;
        bottom: 0;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        color: black;
        border: 0;
        opacity: .5;
        transition: opacity .15s ease;
        background-color: transparent;
        background-repeat: no-repeat;
    }

    .owl-theme .owl-nav [class*="owl-"]:hover {
        background-color: transparent;
        color: black;
        opacity: 1;
    }

    /* .owl-prev, .owl-next {
        background-color: transparent !important;
        background-repeat: no-repeat !important;
        border: none !important;
        cursor: pointer !important;
        overflow: hidden !important;
        outline: none !important;
    } */

    .owl-carousel .owl-nav button.owl-prev {
        left: 0;
    }

    .owl-carousel .owl-nav button.owl-next {
        right: 0;
    }

    /* slider end */

    /* modal start */
    /* The Modal (background) */
    .row:after {
        content: "";
        display: table;
        clear: both;
    }

    .gallery-modal {
        height: 100%;
        width: 100%;
        /* padding-top: 60px;
        padding-bottom: 20px;
        margin-top: 5rem; */
        background-color: #6f6c6ca3;
        background-opacity: 0.5;
    }

    .modal_inn {
        height: 100%;
        width: 100%;
        display: flex;
        justify-content: center;
    }


    /* Modal Content */
    .gallery-modal .modal-content {
        position: relative;
        margin: auto;
        height: inherit;
        /*width: auto;*/
        /* max-width: fit-content; */
        /*max-width: 90%;*/
        max-height: 76%;
        top: -18px;
        background-color: transparent;
        border: none;
    }

    /* The Close Button */
    .gallery-modal .close {
        font-size: 80px;
        font-weight: bold;
        color: white;
        position: absolute;
        top: 0;
        right: 25px;
        z-index: 1;
    }

    .gallery-modal .close:focus {
        color: #999;
        text-decoration: none;
        cursor: pointer;
    }

    .gallery-modal .mySlides {
        height: 100%;
        width: 100%;
    }

    .gallery-modal .mySlides img {
        height: 100%;
        object-fit: contain;
        margin: auto;
        /*
        object-position: top; */
    }

    .cursor {
        cursor: pointer;
    }

    /* Next & previous buttons */
    .gallery-modal .prev,
    .gallery-modal .next {
        cursor: pointer;
        position: absolute;
        top: 43%;
        /* margin-top: 15.5rem; */
        width: auto;
        padding: 16px;
        color: white;
        background-color: #cdcbcd;
        font-weight: bold;
        font-size: 20px;
        transition: 0.6s ease;
        border-radius: 0 3px 3px 0;
        user-select: none;
        -webkit-user-select: none;
    }

    /* Position the "next button" to the right */
    .gallery-modal .next {
        right: 0;
        border-radius: 3px 0 0 3px;
    }

    /* On hover, add a black background color with a little bit see-through */
    .gallery-modal .prev {
        left: 0;
    }

    /* Number text (1/3 etc) */
    .gallery-modal .numbertext {
        color: #f2f2f2;
        font-size: 20px;
        padding: 10px 18px;
        position: absolute;
        top: 0;
        left: 0;
        background-color: black;
    }

    @media screen and (max-width: 1200px) {
        .adviser-carousel {
            width: 100%;
        }
    }

    @media screen and (max-width: 991px) {
        .side-img-left {
            top: 0;
        }

        .navbar .navbar-collapse {
            max-height: 60vh;
            overflow: hidden auto;
        }

        .navbar_top .navbar-nav .nav-item,
        .top-navbar .navbar-nav .nav-item {
            border-bottom: 1px solid var(--e-pushti-orange-shadow);
        }

        .navbar_top .navbar-nav .nav-item a:hover,
        .navbar_top .navbar-nav .nav-item button:hover,
        .btn-bg:hover,
        .btn-bg:focus,
        .btn-bg:active,
        .lang .btn-check:checked+.btn,
        .lang .btn.active,
        .lang .btn.show,
        .lang .btn:first-child:active,
        .lang :not(.btn-check)+.btn:active {
            transform: none;
        }

        .navbar_top .lang .nav-link {
            text-align: left;
        }

        .gallery-modal .numbertext {
            font-size: 12px;
            padding: 8px 12px;
        }
    }

    @media screen and (max-width: 768px) {

        .side-img-left,
        .side-img-right {
            display: none; 
            width: 150px;
        }

        .icons-link {
            flex-direction: column;
        }

        .card {
            margin-bottom: 15px;
        }
        
        .adviser .card .card-img-top {
            object-fit: fill !important;
        }

        .adviser .adviser-content .card .card-text .header-font {
            /* font-size: 12px; */
        }
    }
</style>

