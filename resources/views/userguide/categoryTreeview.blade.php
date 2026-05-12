@extends('layouts.app')
@section('title', 'Articles')
@section('content')
    <div class="container articles-tree">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="panel-body">
                <div class="row">

                    <div class="col-md-2">
                        <a style="float: right;" href="javascript:void(0)" class="closebtn"
                           onclick="closeNav()">&times;</a>

                        <h3>Category List</h3>
                        <input type="text" id="search">

                        <ul id="tree1">
                            <div id="collapsebutton"
                                 class="nodisp expandcollapse btn btn-small btn-success no-print enable-btn black-btn"
                                 style="margin: 10px 0px;display: none"><i class="fas fa-minus"></i> Collapse All
                            </div>
                            <div id="expandbutton"
                                 class="disp expandcollapse btn btn-small btn-success no-print green-btn"
                                 style="margin: 10px 0px;"><i class="fas fa-plus"></i> Expand All
                            </div>
                            @foreach($categories as $category)

                                <li>
                                    {{ $category->name }}

                                    @if(count($category->articleTojeros) > 0)
                                        <ul>
                                            @foreach($category->articleTojeros as $article)

                                                @if($article->archive == 0)
                                                    <li id="articlecontent">
                                                        <a id="artcontent" class="art_{{$article->id}}"
                                                           href="?view={{$article->id}}"
                                                           data-id="{{$article->id}}"> {{ $article->title }}</a>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    @endif
                                    @if(count($category->childs))
                                        @include('userguide/manageChild',['childs' => $category->childs])
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="col-md-10" id="showmaincontent">
                        <button class="openbtn" style="display: none;" onclick="openNav()"><abbr>☰</abbr></button>
                        <div id="showcontent"></div>
                    </div>

                </div>


            </div>
        </div>
    </div>

    <!-- FLOATING HELP BUTTON -->
    <div id="helpBtn" onclick="toggleHelp()">?</div>

    <!-- HELP POPUP -->
    <div id="helpPopup" class="help-popup">

        <div class="help-header">
            User Manual
            <div class="help-actions">
                <span class="expand-btn" onclick="toggleExpand()">⛶</span>
                <span class="close-btn" onclick="toggleHelp()">×</span>
                <span class="clear-btn" onclick="clearHelpChat()">
<svg width="20" height="20" viewBox="0 0 24 24" fill="#fff">
    <path d="M3 6h18v2H3V6zm2 3h14l-1 13H6L5 9zm5-5h4v2h-4V4z"></path>
  </svg>
                </span>
            </div>
        </div>

        <div class="help-body">

            <!-- CHAT AREA -->
            <div id="helpChat" class="help-chat"></div>

            <!-- INPUT -->
            <div class="help-input">
                <input
                    type="text"
                    id="helpQuestion"
                    placeholder="Ask a question..."
                />
                <button id="helpSendBtn" onclick="askHelp()">Send</button>
            </div>

        </div>

    </div>

    <style type="text/css">

        .openbtn {
            position: fixed !important;
            left: -1px !important;
            background: #d0d0d0 !important;
            height: 100vh !important;
            top: 0;
            width: 53px;
            border: 1px solid #e2e2e2;
        }

        .openbtn abbr {
            color: #00 !important;
            position: fixed;
            top: 80px;
            left: 14px;
            font-size: 18px;
        }

        .navbar.navbar-expand-md {
            z-index: 999;
        }

        .closebtn {
            font-size: 28px;
        }

        @media only screen and (max-width: 450px) {
            .container.articles-tree .col-md-2 {
                height: auto;
                max-width: 100% !important;
            }
        }


        .tree, .tree ul {
            margin: 0;
            padding: 0;
            list-style: none
        }

        .tree ul {
            margin-left: 1em;
            position: relative
        }

        .tree ul ul {
            margin-left: .5em
        }

        .tree ul:before {
            content: "";
            display: block;
            width: 0;
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            border-left: 1px solid
        }

        .tree li {
            margin: 0;
            padding: 0 1em;
            line-height: 2em;
            color: #369;
            font-weight: 700;
            position: relative
        }

        .tree ul li:before {
            content: "";
            display: block;
            width: 10px;
            height: 0;
            border-top: 1px solid;
            margin-top: -1px;
            position: absolute;
            top: 1em;
            left: 0
        }

        .tree ul li:last-child:before {
            background: #fff;
            height: auto;
            top: 1em;
            bottom: 0
        }

        .indicator {
            margin-right: 5px;
        }

        .tree li a {
            text-decoration: none;
            color: #369;
        }

        .tree li button, .tree li button:active, .tree li button:focus {
            text-decoration: none;
            color: #369;
            border: none;
            background: transparent;
            margin: 0px 0px 0px 0px;
            padding: 0px 0px 0px 0px;
            outline: 0;
        }

        .tree li {
            margin: 0;
            padding: 0 1em;
            line-height: 2em;
            color: #858796;
            font-weight: normal;
            position: relative;
            /*border-bottom: 1px dashed #ccc;*/
        }

        #articlecontent {
            border-bottom: none !important;
        }

        .container.articles-tree .col-md-4 {
            border-right: 1px solid #ccc;
            height: 1000px;
            overflow-y: scroll;
            padding: 20px 10px;
        }

        .container.articles-tree .col-md-8 {
            height: 1000px;
            overflow-y: scroll;
        }

        #tree1 .branch ul li {
            /*border-bottom: 1px dashed#ccc;
            border-top: 1px dashed #ccc;*/
        }

        #tree1 .branch {
            /*border-bottom: 1px dashed #ccc;*/
            padding-right: 0 !important;
        }

        #articlecontent {
            border-bottom: none !important;
        }

        .container.articles-tree h1 {
            font-size: 25px;
            color: #2162a3;
        }

        .container.articles-tree .col-md-8 p {
            margin-bottom: 5px !important;
        }

        @media only screen and (max-width: 450px) {
            .container.articles-tree .col-md-4 {
                border-right: 1px solid #ccc;
                height: auto;
            }

            .tree li {
                margin: 0;
                padding: 0 1em;
                line-height: 2em;
                color: #858796;
                font-weight: normal;
                position: relative;
                border-bottom: 1px dashed #ccc;
            }

            #tree1 .branch {
                border-bottom: 1px dashed #ccc;
                padding-right: 0 !important;
            }

            #tree1 .branch ul li {
                border-bottom: 1px dashed #ccc;
                border-top: 1px dashed #ccc;
            }

            #showcontent {
                padding-top: 30px;
            }

            #showcontent br {
                display: none;
            }
        }

        .container.articles-tree .col-md-2 {
            border-right: 1px solid #ccc;
            height: 845px;
            overflow-y: scroll;
            padding: 20px 10px;
            overflow-x: scroll;
        }

        .container.articles-tree .col-md-10 {
            height: 845px;
            overflow-y: scroll;
        }

        var lightbox

        =
        GLightbox
        (
        )
        ;
        lightbox.

        on
        (
        'open'
        ,
        (
        target

        )
        =
        > {
            console.

        log('lightbox opened');
        }

        )
        ;
        var lightboxDescription

        =
        GLightbox
        (
        {
            selector: '.glightbox2'
        }
        )
        ;
        var lightboxVideo

        =
        GLightbox
        (
        {
            selector: '.glightbox3'
        }
        )
        ;
        lightboxVideo.

        on
        (
        'slide_changed'
        ,
        (
        {
            prev, current
        }
        )
        =
        > {
            console.

        log('Prev slide', prev);

            console.

        log('Current slide', current);

            const {
                slideIndex, slideNode, slideConfig, player
            }

        = current;

            if (player) {
            if (! player . ready) {
        / / If player is not ready player . on('ready', (event) = > {
        / / Do something when video is ready
        });
        }

            player.

        on('play', (event) = > {
            console.

        log('Started play');
        });

            player.

        on('volumechange', (event) = > {
            console.

        log('Volume change');
        });

            player.

        on('ended', (event) = > {
            console.

        log('Video ended');
        });
        }
        }

        )
        ;

        var lightboxInlineIframe

        =
        GLightbox
        (
        {
            selector: '.glightbox4'
        }
        )
        ;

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
        <
        /
        script >

        -->
        <
        style >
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

    <link rel="stylesheet" href="{{ asset('css/glightbox.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style-popup.css') }}">
    @push('scripts')

        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/glightbox.js') }}"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/site.js') }}"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/valde.min.js') }}"></script>

        <script type="application/javascript">
            /* Set the width of the sidebar to 0 and the left margin of the page content to 0 */
            function closeNav() {

                $('.col-md-2').css('max-width', '0');
                var $elem = $('.col-md-10');
                $elem.attr('style', $elem.attr('style') + 'width: 97%; flex: 0 0 98.33%; margin-left: 34px; max-width: 97%');
                $('.openbtn').show();
                $('.closebtn').hide();
            }

            function openNav() {

                $('.col-md-10').css('margin-left', '');
                var $elem = $('.col-md-10');
                $elem.attr('style', $elem.attr('style') + 'flex: 0 0 83.33333%; max-width: 83.33333%%;');
                $('.col-md-2').css('max-width', '280px');

                $('.openbtn').hide();
                $('.closebtn').show();
            }

            $(function () {

                jQuery.expr[":"].Contains = jQuery.expr.createPseudo(function (arg) {
                    return function (elem) {
                        return jQuery(elem).text().toUpperCase().indexOf(arg.toUpperCase()) >= 0;
                    };
                });

                $('#search').keyup(function () {
                    var matches = $('ul#tree1').find('li:Contains(' + $(this).val() + ') ');
                    $('li', 'ul#tree1').not(matches).slideUp();
                    matches.slideDown();
                });
            });

            $.fn.extend({
                treed: function (o) {

                    var openedClass = 'fa fa-minus';
                    var closedClass = 'fa fa-plus';

                    if (typeof o != 'undefined') {
                        if (typeof o.openedClass != 'undefined') {
                            openedClass = o.openedClass;
                        }
                        if (typeof o.closedClass != 'undefined') {
                            closedClass = o.closedClass;
                        }
                    }
                    ;

                    //initialize each of the top levels
                    var tree = $(this);
                    tree.addClass("tree");
                    tree.find('li').has("ul").each(function () {
                        var branch = $(this); //li with children ul
                        branch.prepend("<i class='indicator glyphicon " + closedClass + "'></i>");
                        branch.addClass('branch');
                        branch.on('click', function (e) {
                            if (this == e.target) {
                                var icon = $(this).children('i:first');
                                icon.toggleClass(openedClass + " " + closedClass);
                                $(this).children().children().toggle();
                            }
                        })
                        branch.children().children().toggle();
                    });
                    //fire event from the dynamically added icon
                    tree.find('.branch .indicator').each(function () {
                        $(this).on('click', function () {
                            $(this).closest('li').click();
                        });
                    });
                    //fire event to open branch if the li contains an anchor instead of text
                    tree.find('.branch>a').each(function () {
                        $(this).on('click', function (e) {
                            $(this).closest('li').click();
                            e.preventDefault();
                        });
                    });
                    //fire event to open branch if the li contains a button instead of text
                    tree.find('.branch>button').each(function () {
                        $(this).on('click', function (e) {
                            $(this).closest('li').click();
                            e.preventDefault();
                        });
                    });

                    @if($article_idtoshow > 0)


                    // var texttosearch = $('.art_{{$article_idtoshow}}').text();
                    // var matches = $( 'ul#tree1' ).find( 'li:Contains('+ texttosearch +') ' );
                    // $( 'li', 'ul#tree1' ).not( matches ).slideUp();
                    // matches.slideDown();
                    $('.art_{{$article_idtoshow}}').attr('style', 'color: #4FAE4F !important;font-weight: 900;');
                    //fire event to open branch if the li contains an anchor instead of text
                    //$('.art_{{$article_idtoshow}}').parents().slideDown();

                    var obj = $('.art_{{$article_idtoshow}}').parents('li');
                    obj.each(function () {

                         $(this).closest('li').click();

                    });
                    $.ajax({
                        url: "{{url('Show/Article')}}",
                        type: "POST",
                        data: {
                            article_id: {{$article_idtoshow}},
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            $("#showcontent").html(res);

                        }
                    });


                    @endif
                }
            });


            /* Initialization of treeviews */
            $('#tree1').treed();

            $('#tree2').treed({openedClass: 'glyphicon-folder-open', closedClass: 'glyphicon-folder-close'});

            $('#tree3').treed({openedClass: 'glyphicon-chevron-right', closedClass: 'glyphicon-chevron-down'});
            $(document).ready(function () {


                $(document).on('click', '#expandbutton', function (e) {

                    $('.indicator').click();
                    $("#expandbutton").hide();
                    $("#collapsebutton").show();

                });
                $(document).on('click', '#collapsebutton', function (e) {

                    $('.indicator').click();
                    $("#expandbutton").show();
                    $("#collapsebutton").hide();

                });

                $(document).on('click', '#artcontent', function (e) {
                    e.preventDefault(); // This is to prevent the execution of your links!

                    var article_id = $(this).attr("data-id");
                    $("li #articlecontent a").attr("style", "");
                    $(this).attr('style', 'color: #4FAE4F !important;font-weight: 900;');

                    $.ajax({
                        url: "{{url('Show/Article')}}",
                        type: "POST",
                        data: {
                            article_id: article_id,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            $("#showcontent").html(res);
                            window.history.replaceState(null, null, "?view="+article_id);
                        }
                    });
                });


            });

        </script>

        <script>
            let isMaximized = false;

            const chatPopup = document.getElementById('chat-popup');
            const chatMessages = document.getElementById('chat-messages');

            document.getElementById('chat-max').onclick = function () {

                if (!isMaximized) {
                    // 🔲 MAXIMIZE
                    chatPopup.style.width = '90%';
                    chatPopup.style.height = '90%';
                    chatPopup.style.bottom = '5%';
                    chatPopup.style.right = '5%';

                    chatMessages.style.height = 'calc(100% - 120px)';

                    this.innerText = '🗗'; // restore icon
                    isMaximized = true;

                } else {
                    // 🔽 RESTORE (your "minimize")
                    chatPopup.style.width = '350px';
                    chatPopup.style.height = '450px';
                    chatPopup.style.bottom = '80px';
                    chatPopup.style.right = '20px';

                    chatMessages.style.height = '330px';

                    this.innerText = '⬜';
                    isMaximized = false;
                }
            };

            // ❌ CLOSE
            document.getElementById('chat-close').onclick = function () {
                chatPopup.style.display = 'none';
            };
        </script>

    @endpush
@endsection
