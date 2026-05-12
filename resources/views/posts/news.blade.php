@extends('layouts.app')
@section('title', 'Manufacturer News List')
@section('content')
    @php
        $userTz = auth()->user()->timezone ?? config('app.timezone');
    @endphp
    <div class="container edit-main news-main">
        <div class="justify-content-center">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Opps!</strong> Something went wrong, please check below errors.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <style type="text/css">
                .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
                    color: #333;
                    background-color: #fff;
                    border-color: #dddfeb #dddfeb #fff;
                }

                .back_button {
                    color: #fff;
                    background-color: #2162a3 !important;
                    border-color: #2162a3 !important;
                    position: absolute;
                    float: right;
                    margin: -9px auto;
                    font-size: 14px;
                }

                .back_button {
                    color: #fff;
                    background-color: #4e73df !important;
                    border-color: #4e73df !important;
                    position: absolute;
                    float: right;
                    margin: 2px auto;

                }

                li.nav-item.back {
                    /* display: block; */
                    right: 82px;
                    /* width: 300px; */
                    position: absolute;
                }

                /* Float four columns side by side */
                .column {
                    float: left;
                    width: 25%;
                    padding: 10px 10px;
                }

                /* Remove extra left and right margins, due to padding */
                .row {
                    margin: 0 -5px;
                }

                /* Clear floats after the columns */
                .row:after {
                    content: "";
                    display: table;
                    clear: both;
                }

                /* Responsive columns */
                @media screen and (max-width: 600px) {
                    .column {
                        width: 100%;
                        display: block;
                        margin-bottom: 20px;
                    }
                }

                /* Style the counter cards */
                .card {
                    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
                    padding: 16px;

                    background-color: white;
                }

                .container.edit-main.news-main #home {
                    text-align: center;
                }
                .container.edit-main.news-main #schedule {
                    text-align: center;
                }
                .container.edit-main.news-main #home h3 {
                    text-align: center;
                    width: 100%;
                    margin: 5px auto;
                    max-width: 750px;
                }
                .container.edit-main.news-main #schedule h3 {
                    text-align: center;
                    width: 100%;
                    margin: 5px auto;
                    max-width: 750px;
                }
                .container.edit-main.news-main .col-md-5.text-center.text-dark {
                    text-align: center !important;
                    max-width: 100% !important;
                    flex: 0 0 100% !important;
                }
                .container.edit-main.news-main #news-main .col-md-5.text-center.text-dark p {
                    padding: 0 0px;
                    max-width: 750px;
                    margin: 6px auto !important;
                }
                @media only screen and (max-width: 450px) {
                    .container.edit-main.news-main #home h3 {
                        text-align: left;
                        width: auto;
                        margin: auto;
                        max-width: inherit;
                    }
                    .container.edit-main.news-main #schedule h3 {
                        text-align: left;
                        width: auto;
                        margin: auto;
                        max-width: inherit;
                    }
                    .container.edit-main.news-main #home {
                        text-align: left;
                    }
                    .container.edit-main.news-main #schedule {
                        text-align: left;
                    }
                }
                var lightbox = GLightbox();
                lightbox.on('open', (target)
                => {
                     console.log('lightbox opened');
                 });
                var lightboxDescription = GLightbox({
                    selector: '.glightbox2'
                });
                var lightboxVideo = GLightbox({
                    selector: '.glightbox3'
                });
                lightboxVideo.on('slide_changed', ({ prev, current }) => {
                                                                           console.log('Prev slide', prev);
                                                                           console.log('Current slide', current);

                                                                           const { slideIndex, slideNode, slideConfig, player } = current;

                                                                           if (player) {
                                                                           if (!player.ready) {
                                                                       // If player is not ready
                                                                           player.on('ready', (event) => {
                                                                       // Do something when video is ready
                                                                       });
                                                                       }

                                                                           player.on('play', (event) => {
                                                                           console.log('Started play');
                                                                       });

                                                                           player.on('volumechange', (event) => {
                                                                           console.log('Volume change');
                                                                       });

                                                                           player.on('ended', (event) => {
                                                                           console.log('Video ended');
                                                                       });
                                                                       }
                                                                       });

                var lightboxInlineIframe = GLightbox({
                    selector: '.glightbox4'
                });

                /* var exampleApi = GLightbox({ selector: null });
                exampleApi.insertSlide({
                    href: 'https://picsum.photos/1200/800',
                });
                exampleApi.insertSlide({
                    width: '500px',
                    content: '<p>Example</p>'
                });
                exampleApi.insertSlide({
                    href: 'https://www.youtube.com/watch?v=WzqrwPhXmew',
                });
                exampleApi.insertSlide({
                    width: '200vw',
                    content: document.getElementById('inline-example')
                });
                exampleApi.open(); */
                </script> -->
                <style>
                 .container.articles-tree h1 {
                     font-size: 25px;
                     color: #2162a3;
                     padding: 31px 0px 0px 23px;
                 }
                #gvideo0 {
                    max-width: 100% !important;
                }
                .gslide-media.gslide-video {
                    max-width: 80% !important;
                }
            </style>
            <div class="card">
                <div class="card-header">

                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                               aria-controls="home" aria-selected="true">Manufacturer News</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="schedule-tab" data-toggle="tab" href="#schedule" role="tab"
                               aria-controls="schedule" aria-selected="false">Tojero News</a>
                        </li>

                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <table id="ctl00_c_cNV_dlstMfgNews" cellspacing="0"
                                   style="width:100%;border-collapse:collapse;">
                                <tbody>

                                @if(isset($posts))
                                    <?php foreach ($posts as $row) { ?>
                                    @if($row->name =='Manufacturer')
                                        <tr>
                                            <td>
                                                <h3 id="title" style="font-weight:bold;">{{$row->title}}</h3>
                                                <span id="published"
                                                      style="font-size:Smaller;">Published At : {{ \Carbon\Carbon::parse($row->created_at,'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}
                                                </span><br>
                                                <span id="category"
                                                      style="font-size:Smaller;">Category : {{$row->sub}}
                                                </span>
                                                <br>
                                                <span id="category" style="font-size:Smaller;">Tags :
{{--                                                    {{ $row->sub_category_name }}--}}
                                                    @foreach($row->modules as $value)
                                                        <label class="badge badge-dark">
                                                            {{ str_replace('Boats', '', $value->name) }}
                                                        </label>
                                                    @endforeach
                                                </span>
                                                <div
                                                    style="text-align: justify">    <?php echo html_entity_decode($row->body); ?></div>
                                                <hr>
                                            </td>
                                        </tr>
                                    @endif
                                    <?php }?>
                                @endif
                                </tbody>
                            </table>

                        </div>


                        <div class="tab-pane fade" id="schedule" role="tabpanel" aria-labelledby="schedule-tab">

                            <table id="ctl00_c_cNV_dlstMfgNews" cellspacing="0"
                                   style="width:100%;border-collapse:collapse;">
                                <tbody>
                                <?php foreach ($hullplan as $row) { ?>
                                @if($row->name =='Hullplan')
                                    <tr>
                                        <td>
                                            <h3 id="title" style="font-weight:bold;">{{$row->title}}</h3>
                                            <span id="published"
                                                  style="font-size:Smaller;">Published At : {{ \Carbon\Carbon::parse($row->created_at,'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}

                                            </span><br>
                                            <span id="category"
                                                  style="font-size:Smaller;">Category : {{$row->sub}}</span><br>
                                            <div
                                                style="text-align: justify">  <?php echo html_entity_decode($row->body); ?></div>
                                            <hr>
                                        </td>
                                    </tr>
                                @endif
                                <?php }?>
                                </tbody>

                            </table>
                        </div>


                    </div>


                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="{{ asset('css/glightbox.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style-popup.css') }}">
    @push('scripts')
    <script src="{{ \Illuminate\Support\Facades\URL::asset('js/glightbox.js') }}"></script>
    <script src="{{ \Illuminate\Support\Facades\URL::asset('js/valde.min.js') }}"></script>
    <script>
        $(document).ready(() => {
            let url = location.href.replace(/\/$/, "");

            if (location.hash) {
                const hash = url.split("#");
                $('#myTab a[href="#' + hash[1] + '"]').tab("show");
                url = location.href.replace(/\/#/, "#");
                history.replaceState(null, null, url);
                setTimeout(() => {
                    $(window).scrollTop(0);
                }, 400);
            }

            $('a[data-toggle="tab"]').on("click", function () {
                let newUrl;
                const hash = $(this).attr("href");
                if (hash == "#home") {
                    newUrl = url.split("#")[0];
                } else {
                    newUrl = url.split("#")[0] + hash;
                }
                newUrl += "/";
                history.replaceState(null, null, newUrl);
            });

            var lightbox = GLightbox();
            lightbox.on('open', (target) => {
                console.log('lightbox opened');
            });
            var lightboxDescription = GLightbox({
                selector: '.glightbox2'
            });
            var lightboxVideo = GLightbox({
                selector: '.glightbox3'
            });
            lightboxVideo.on('slide_changed', ({ prev, current }) => {
                console.log('Prev slide', prev);
                console.log('Current slide', current);

                const { slideIndex, slideNode, slideConfig, player } = current;

                if (player) {
                    if (!player.ready) {
                        // If player is not ready
                        player.on('ready', (event) => {
                            // Do something when video is ready
                        });
                    }

                    player.on('play', (event) => {
                        console.log('Started play');
                    });

                    player.on('volumechange', (event) => {
                        console.log('Volume change');
                    });

                    player.on('ended', (event) => {
                        console.log('Video ended');
                    });
                }
            });

            var lightboxInlineIframe = GLightbox({
                selector: '.glightbox4'
            });

        /* var exampleApi = GLightbox({ selector: null });
        exampleApi.insertSlide({
            href: 'https://picsum.photos/1200/800',
        });
        exampleApi.insertSlide({
            width: '500px',
            content: '<p>Example</p>'
        });
        exampleApi.insertSlide({
            href: 'https://www.youtube.com/watch?v=WzqrwPhXmew',
        });
        exampleApi.insertSlide({
            width: '200vw',
            content: document.getElementById('inline-example')
        });
        exampleApi.open(); */

    });
    </script>
    @endpush
@endsection
