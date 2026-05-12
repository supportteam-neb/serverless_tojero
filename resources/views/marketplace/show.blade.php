@extends('layouts.app')
@section('title', 'Market Place')
@section('content')


    <style type="text/css">
        #main-faq h2 {
            color: #000;
            font-size: 22px;
            font-weight: 600;
            margin: 10px 0;
        }
        button.accordion {
            background-color: #eee;
            color: #444;
            cursor: pointer;
            padding: 15px;
            width: 100%;
            border: none;
            text-align: left;
            outline: none;
            font-size: 16px;
            transition: 0.4s;
            margin: 2px 0;
        }
        button.accordion::after {
            content: '\002B';
            font-size: 18px;
            color: #777;
            font-weight: bold;
            float: right;
            margin-left: 5px;
        }

        button.accordion.active, button.accordion:hover {
            background-color: #ddd;
        }
        #main-faq {
            margin: 30px 0;
        }
        div.panel {
            padding: 0 18px;
            display: none;
            background-color: white;
        }
        button.accordion.active::after {
            content: "\2212";
        }
        .panel p {
            padding: 20px 0;
            font-size: 16px;
            line-height: 1.8em;
        }
        .panel {
            border: 1px solid #ccc !important;
        }


        #main {
            margin-top: 50px;
        }
        .mySlides {
            display: none;
        }

        / Add a pointer when hovering over the thumbnail images /
        .cursor {
            cursor: pointer;
        }

        / Next & previous buttons /
        .prev,
        .next {
            cursor: pointer;
            position: absolute;
            top: 40%;
            width: auto;
            padding: 16px;
            margin-top: -50px;
            color: white;
            font-weight: bold;
            font-size: 20px;
            border-radius: 0 3px 3px 0;
            user-select: none;
            -webkit-user-select: none;
        }

        / Position the "next button" to the right /
        .next {
            right: 0;
            border-radius: 3px 0 0 3px;
        }

        / On hover, add a black background color with a little bit see-through /
        .prev:hover,
        .next:hover {
            background-color: rgba(0, 0, 0, 0.8);
        }

        / Number text (1/3 etc) /
        .numbertext {
            color: #f2f2f2;
            font-size: 12px;
            padding: 8px 12px;
            position: absolute;
            top: 0;
        }

        / Container for image text /
        .caption-container {
            text-align: center;
            background-color:transparent;
            padding: 2px 16px;
            color: white;
        }

        .row:after {
            content: "";
            display: table;
            clear: both;
        }

        / Six columns side by side /
        .column {
            float: left;
            width: 16%;
            margin: 0 1px;
        }

        / Add a transparency effect for thumnbail images /
        .demo {
            opacity: 0.6;
        }

        .active,
        .demo:hover {
            opacity: 1;
        }

        #myImg {
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        #myImg:hover {opacity: 0.7;}

        / The Modal (background) /
        .modal {
            display: none; / Hidden by default /
        position: fixed; / Stay in place /
        z-index: 1; / Sit on top /
        padding-top: 100px; / Location of the box /
        left: 0;
            top: 0;
            width: 100%; / Full width /
        height: 100%; / Full height /
        overflow: auto; / Enable scroll if needed /
        background-color: rgb(0,0,0); / Fallback color /
        background-color: rgba(0,0,0,0.9); / Black w/ opacity /
        }

        / Modal Content (image) /
        .modal-content {
            margin: auto;
            display: block;
            width: auto !important;
            max-width: 100% !important;
        }

        / Caption of Modal Image /
        #caption {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
            text-align: center;
            color: #ccc;
            padding: 10px 0;
            height:0px;
        }

        / Add Animation /
        .modal-content, #caption {
            -webkit-animation-name: zoom;
            -webkit-animation-duration: 0.6s;
            animation-name: zoom;
            animation-duration: 0.6s;
        }

        @-webkit-keyframes zoom {
            from {-webkit-transform:scale(0)}
            to {-webkit-transform:scale(1)}
        }

        @keyframes    zoom {
            from {transform:scale(0)}
            to {transform:scale(1)}
        }

        / The Close Button /
        .close {
            position: absolute;
            top: 54px;
            right: 250px;
            color: #fff !important;
            font-size: 40px!important;
            font-weight: bold;
            transition: 0.3s;
            opacity: 10 !important;
        }

        .close:hover,
        .close:focus {
            color: #bbb;
            text-decoration: none;
            cursor: pointer;
        }

        .d-flex.justify-content-between.mb-3.marketplace-text h5 {
            font-size: 17px;
            color: #000 !important;
            padding: 10px 10px;
        }
        #marketplace-box .marketplace-text:nth-child(2n+1) {
            background: #ccc;
            padding: 5px 0px;
        }
        .right-content h2 {
            color: #000;
            font-weight: 600;
            margin-left: 20px;
        }


        @media    only screen and (max-width: 700px){
            .modal-content {
                width: 100%;
            }
            .close {
                position: absolute;
                top: 50px;
                right: 32px;
                color: #fff;
                font-size: 40px;
                font-weight: bold;
                transition: 0.3s;
                opacity: 10 !important;
            }
            .right-content {
                margin-top: 50px;
            }

        }


        /*--------------------------------------------------------------
                # Gallery Section
        --------------------------------------------------------------*/

        #gallery h2 {
            margin: 30px 0 !important;
        }
        .specialize-section-two {
            position: relative;
            padding: 0px 0 50px !important;
        }
        .owl-carousel {
            display: none;
            width: 100%;
            -webkit-tap-highlight-color: transparent;
            position: relative;
            z-index: 1;
            max-width: 1000px;
        }

        .fancybox-slide video {
            width: 100%;
            max-width: 1000px;
        }
        .specialize-section-two .thumbs-carousel {
            transform: rotate(0deg) !important;
            position: relative !important;
            margin-top: 30px !important;
            top: 0px !important;
        }
        .specialize-section-two .thumbs-carousel {
            position: absolute;
            left: 0;
            top: -64px;
            transform: rotate(90deg);
            transform-origin: left;
            max-width: 100%;
            margin: 0 0 !important;
        }

        .specialize-section-two.alternate .carousel-outer .thumbs-carousel .owl-nav {
            position: absolute;
            left: 146px !important;
            bottom: auto !important;
            top: 120px !important;
            transform: rotate(0deg) !important;
        }
        .image-carousel.owl-carousel.owl-theme.owl-loaded.owl-drag {
            margin-bottom: 30px;
        }
        .owl-item img {
            text-align: center !important;
            margin: 0 auto !important;
        }
        .thumbs-carousel.owl-carousel.owl-theme.owl-loaded.owl-drag .owl-stage .owl-item {
            margin: 0 !important;
            border: 1px solid transparent!important;
            padding: 5px !important;
            margin: 0 5px !important;
        }
        .thumbs-carousel.owl-carousel.owl-theme.owl-loaded.owl-drag .owl-item {
            margin:0 !important;
        }
        .thumbs-carousel.owl-carousel.owl-theme.owl-loaded.owl-drag .owl-stage .owl-item figure {
            margin:0 !important;


        }
        .thumbs-carousel.owl-carousel.owl-theme.owl-loaded.owl-drag .owl-stage .owl-item figure #video {

        }


        .specialize-section-two .carousel-outer .thumbs-carousel img {
            transform: rotate(0deg) !important;
            width: auto !important;
            height: auto !important;
            max-height: inherit; !important;
            max-width: 100% !important;
        }
        .thumbs-carousel.owl-carousel.owl-theme.owl-loaded.owl-drag .owl-stage .owl-item figure {
            margin: 0 auto !important;
            width: 150px !important;
            height: 85px !important;
        }
        .specialize-section-two .thumbs-carousel .thumb-box .overlay .icon {
            color: #fff!important;

        }
        .specialize-section-two .thumbs-carousel .thumb-box .overlay::before {
            color: #fff !important;
            background: #000 !important;
        }
        .specialize-section-two .thumbs-carousel .thumb-box .overlay {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 100% !important;
        }
        .specialize-section-two .thumbs-carousel .thumb-box {
            display: flex !important;
        }
        .fa-arrows-alt::before {
            content: '\002B'!important;
            z-index: 99999999 !important;
            color: #fff !important;
        }
        .fancybox-slide > * {
            padding: 0px;
        }



        .owl-carousel .owl-item img {
            display: block;
            width: inherit !important;
            -webkit-transform-style: preserve-3d;
            max-height: 400px;
            height:auto !important;
            max-width: 100% !important;
        }


        .fa-long-arrow-left::before {
            content: '\002B';
        }
        .fa-long-arrow-right::before {
            content: '\002B';
        }
        .fa-arrows-alt::before {
            content: '\002B';
        }
        .carousel-outer .thumbs-carousel .owl-next:hover::before, .carousel-outer .thumbs-carousel .owl-prev:hover::before {
            border-color: #1a4d80 !important;
        }
        .carousel-outer .thumbs-carousel .owl-next:hover, .carousel-outer .thumbs-carousel .owl-prev:hover {
            color: #1a4d80 !important;
        }
        .fancybox-button.fancybox-button--thumbs {
            display: none !important;
        }
        .fancybox-button.fancybox-button--share {
            display: none !important;
        }

        /*--------------------------------------*/
        .thumbs-carousel.owl-carousel.owl-theme.owl-loaded.owl-drag {
            transform: translate(-50%, -50%) !important;
            left: 50% !important;
            right: 50% !important;
            top: 30px !important;
        }
        .owl-carousel .owl-stage-outer {
            position: relative;
            overflow: hidden;
            -webkit-transform: translate3d(0px, 0px, 0px);
            margin: 0 auto !important;
            display: block ruby !important;
            text-align: center !important;
        }
        .image-carousel.owl-carousel.owl-theme.owl-loaded.owl-drag img {
            width: auto !important;
        }
        /*--------------------------------------*/
        @media    only screen and (max-width: 450px) {
            .owl-carousel .owl-item img {
                display: block;
                width: 100% !important;
                -webkit-transform-style: preserve-3d;
                max-height: auto !important;
                height: 200px !important;
            }
            .carousel-outer .thumbs-carousel .owl-nav {
                display: block;
            }
            /*--------------------------------------*/
            .specialize-section-two .carousel-column .carousel-outer {
                position: relative;
                padding-left: 0 !important;
            }
            .specialize-section-two .thumbs-carousel {
                left: 0px !important;
            }
            .carousel-outer .thumbs-carousel .owl-nav {
                display: block !important;
            }
            .specialize-section-two.alternate .carousel-outer .thumbs-carousel .owl-nav {
                position: absolute;
                left: 0px !important;
                bottom: auto !important;
                top: 120px !important;
                transform: rotate(0deg) !important;
                margin: 0 auto !important;
                text-align: center;
                right: 0 !important;
            }
            .specialize-section-two.alternate .carousel-column .inner-column {
                padding-left: 0;
                padding-right: 0 !important;
                display: list-item !important;
                list-style: none !important;
            }
            #gallery h2 {
                margin: 30px 0 !important;
                font-size: 1.5rem;
            }
            /*--------------------------------------*/
        }

        .btn.btn-success.green-btn {
            background: #46a546 !important;
            border: none;
            width: 250px;
        }

        .btn.btn-danger.red-btn {
            background: #a44646 !important;
            border: none;
            width: 250px;
        }

        .btn.btn-success.blue-btn {
            background: #1a4d80 !important;
            border: none;
            width: 250px;
        }

        #overlay{
            position: fixed;
            top: 0;
            z-index: 999;
            width: 100%;
            height:100%;
            display: none;
            background: black;
        }
        .cv-spinner {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .spinner {
            width: 80px;
            height: 80px;
            border: 4px #ddd solid;
            border-top: 4px #2e93e6 solid;
            border-radius: 50%;
            animation: sp-anime 0.8s infinite linear;
        }
    </style>



    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">Marketplace


                                     @can('marketplace-boat')
                        <span class="float-right">

                            <?php if ( !in_array($order->user_id, $userids)){ ?>

                            @can('marketplace-boat-interest')

                                    <?php if ( in_array($order->order_id, $marketplaceinterests)){ ?>
                                <button type="button" class="btn btn-danger red-btn"
                                        id="notinterested" value="{{$order->order_id}}">Not Interested
                        </button>
                                <?php } else { ?>

                                <button type="button" class="btn green-btn"
                                        id="interested" value="{{$order->order_id}}">I am Interested
                        </button>
                                <?php }  ?>
                            @endcan
                                <?php } ?>


                             <a target="_blank" class="btn green-btn" id="pdf_download"
                                href="{{ route('marketplace.pdf', $order->order_id)  }}">Download PDF</a>
                            <a class="btn black-btn" href="{{ route('marketplace.index') }}">Back</a>
                    </span>
                    @endcan
                </div>

            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-12">

                        <section id="gallery" class="specialize-section-two alternate">
                            <div class="auto-container" data-aos="fade-up">

                                <h2>{{$order->mfg}} {{$order->year}}  {{$order->model}}</h2>
                                <div class="carousel-column col-lg-12 col-md-12 col-sm-12">
                                    <div class="inner-column">
                                        <div class="carousel-outer">
                                            <ul class="image-carousel owl-carousel owl-theme">

                                        @foreach($imagesslider as $images)

                                            @if($images['type'] == "image")


                                                        <li><a href="{{$images['image']}}" class="lightbox-image" data-fancybox="video" title="{{$images['image']}}"><img src="{{$images['image']}}" alt=""></a></li>


                                            @endif
                                            @if($images['type'] == "video")

                                                    <li><a href="{{$images['image']}}" class="lightbox-image" data-fancybox="video" title="{{$images['image']}}"  width="100%" height="400px">
                                                            <video autoplay="" loop="" class="img-fluid" muted="" width="100%" height="400px" id="video" >
                                                                <source src="{{$images['image']}}" type="video/mp4" >
                                                            </video>
                                                        </a></li>

                                            @endif

                                        @endforeach
                                            </ul>


                                            <ul class="thumbs-carousel owl-carousel owl-theme">

                                                @foreach($imagesslider as $images)

                                                    @if($images['type'] == "image")

                                                        <li class="thumb-box">
                                                            <figure><img src="{{$images['image']}}" alt=""></figure>
                                                            <div class="overlay"><span class="icon fa fa-arrows-alt"></span></div>
                                                        </li>




                                                    @endif
                                                    @if($images['type'] == "video")


                                                            <li class="thumb-box">
                                                                <figure><video autoplay="" loop="" class="img-fluid" muted="" width="100%" height="400px" id="video">
                                                                        <source src="{{$images['image']}}" type="video/mp4" >
                                                                    </video></figure>
                                                                <div class="overlay"><span class="icon fa fa-arrows-alt"></span></div>
                                                            </li>


                                                    @endif

                                                @endforeach
                                            </ul>

                                        </div>
                                        </div>
                                    </div>
                                </div>

                        </section><!-- End Gallery Section -->


                    </div>


                </div>
            </div>
        </div>
    </div>



    <div class="container boat-faq">
        <div class="justify-content-center">
            <div class="card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="right-content">


                            <div class="card-body" id="marketplace-box">

                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                    <h5 class="mb-0">Type</h5>
                                    <h5 class="text-dark mb-0">{{$seatingtype->type}}</h5>
                                </div>

                                <div class="d-flex justify-content-between mb-3  marketplace-text">
                                    <h5 class="mb-0">Engine</h5>
                                    <h5 class="text-dark mb-0">{{$order->engine}}</h5>
                                </div>

                            </div>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="right-content">


                            <div class="card-body" id="marketplace-box">

                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                    <h5 class="mb-0">Color</h5>
                                    <h5 class="text-dark mb-0">{{$order->color}}</h5>
                                </div>

                                <div class="d-flex justify-content-between mb-3  marketplace-text">
                                    <h5 class="mb-0">Seating</h5>
                                    <h5 class="text-dark mb-0">{{$seatingtype->seating}}</h5>
                                </div>


                            </div>

                        </div>
                    </div>


                    <div class="col-md-6">
                        <div class="right-content">


                            <div class="card-body" id="marketplace-box">

                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                    <h5 class="mb-0">Price</h5>
                                    <h5 class="text-dark mb-0">${{number_format((float)$total_final_retail_price,2,'.',',')}}</h5>
                                </div>



                            </div>

                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>




    <section id="main-faq" class="">
        <div class="container">
@if($order->market_notes != "")
            <h2>Notes</h2>
            <p>{{$order->market_notes}}</p>
            <br />
            @endif

            <h2> Overview</h2>

                <?php foreach ($boatdetails as $boatdetail) { ?>

                <?php foreach ($boatdetail as $key => $value) {
                $key = preg_replace("/\([^)]+\)/", "", $key); ?>

            <button class="accordion active">{{$key}}</button>
            <div class="panel" style="display: block;">
                <p>{{$value[0]['description']}} <span style="float: right;color: #555555">${{number_format((float)@$value[0]['retail_price'],2,'.',',')}}</span></p>
            </div>
            <?php } ?>
            <?php } ?>

            {{--  <button class="accordion">Section 1</button>
              <div class="panel">
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
              </div>

              <button class="accordion">Section 2</button>
              <div class="panel">
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
              </div>

              <button class="accordion">Section 3</button>
              <div class="panel">
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
              </div>--}}
        </div>
    </section>

    <div id="overlay">
        <div class="cv-spinner">
            <span class="spinner"></span>
        </div>
    </div>


    <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/jquery.fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/owl.css') }}">
    <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/style.css') }}">

    @push('scripts')

        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/jquery.fancybox.js') }}"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/owl.js') }}"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/script.js') }}"></script>



        <script>
            var acc = document.getElementsByClassName("accordion");
            var i;

            for (i = 0; i < acc.length; i++) {
                acc[i].onclick = function () {
                    this.classList.toggle("active");
                    var panel = this.nextElementSibling;
                    if (panel.style.display === "block") {
                        panel.style.display = "none";
                    } else {
                        panel.style.display = "block";
                    }
                }
            }

            $(document).ready(function () {

            $(document).on('click', "#interested", function () {

                var order_id = $(this).val();
                $.ajax({
                    url: "{{url('/marketplace/interested')}}",
                    type: "POST",
                    data: {
                        order_id:order_id,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    beforeSend: function () {
                        $("#overlay").fadeIn();
                    },
                    complete: function () {
                        $("#overlay").fadeOut();
                    },
                    success: function (res) {

                        // console.log(res);
                        location.reload();
                    }
                });
            })

            $(document).on('click', "#notinterested", function () {

                var order_id = $(this).val();
                $.ajax({
                    url: "{{url('/marketplace/notinterested')}}",
                    type: "POST",
                    data: {
                        order_id:order_id,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    beforeSend: function () {
                        $("#overlay").fadeIn();
                    },
                    complete: function () {
                        $("#overlay").fadeOut();
                    },
                    success: function (res) {

                        // console.log(res);
                        location.reload();
                    }
                });
            })
            })
        </script>

    @endpush

@endsection
