<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    <META NAME="robots" CONTENT="noindex,nofollow">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <title>{{ config('app.name', 'HullPlan') }}</title> --}}
    <title>@yield('title') - {{config('app.name')}}</title>

    <!-- google reCaptcha -->


    <link type="text/css" href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css"/>
    <link type="text/css" href="{{ secure_asset('css/app.css') }}" rel="stylesheet">
    <link type="text/css"  rel="stylesheet" href="{{ secure_asset('css/custom.css') }}">
    <link type="text/css"  rel="stylesheet" href="{{ secure_asset('css/mobile-view.css') }}">

    <link rel="apple-touch-icon" href="{{ secure_asset('favicon.ico') }}" sizes="180x180">
    <link rel="icon" type="image/png" href="{{ secure_asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" type="image/png" href="{{ secure_asset('favicon.ico') }}" sizes="16x16">
    <script src="https://unpkg.com/scroll-out@2.2.12/dist/scroll-out.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

    @stack('style')
</head>
<body>

<div id="loading-overlay">
    <div class="spinner-container">
        <div class="spinner"></div>
        <p>Loading, please wait...</p>
    </div>
</div>
@if($dbname != "")

    @php
        $userTz = auth()->user()->timezone ?? config('app.timezone');
    @endphp
    <nav
        class="navbar navbar-expand-md navbar-light bg-white shadow-sm d-none d-sm-block  @if( Session::has('orig_user') ) switchbacknew  @endif">
        @include('layouts.navigation')
    </nav>
    <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm d-sm-none d-md-none d-lg-none d-xl-none">
        @include('layouts.mobile-navigation')
    </nav>
    <main class="py-4">
        @yield('content')

    </main>

    @if(auth()->check() && auth()->user()->hasRole('Dealer'))
    <!-- Floating Button -->
    <button id="chat-toggle" style="
position:fixed;
bottom:20px;
right:20px;
background:#1a4d80;
color:#fff;
padding:12px 16px;
border-radius:50px;
border:none;
cursor:pointer;
z-index:9999;
">
        💬 Dealer Assistant
    </button>

    <!-- Popup -->
    <div id="chat-popup" style="
display:none;
position:fixed;
bottom:80px;
right:20px;
width:350px;
height:450px;
background:#fff;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.2);
z-index:9999;
overflow:hidden;
">

        <div style="background:#1a4d80;color:#fff;padding:10px;">
            Dealer Assistant


            <span id="chat-close" style="float:right;cursor:pointer;">✖</span>
            <span id="chat-max" style="float:right;cursor:pointer;margin-left:10px;">⬜</span>
        </div>

        <div id="chat-messages" style="
        height:330px;
        overflow:auto;
        padding:10px;
        font-size:14px;
    ">
        </div>
        <div id="chat-dropzone" style="display:none; padding:10px;">
            <form
                  id="warrantychatDropzone"
                  style="border:2px dashed #ccc; border-radius:10px; padding:20px;">
            </form>
        </div>

        <div id="chat-part-dropzone" style="display:none; padding:10px;">
            <form id="partChatDropzone"
                  class="dropzone"
                  style="border:2px dashed #ccc; border-radius:10px; padding:20px;">
            </form>
        </div>
        <div style="display:flex;border-top:1px solid #ddd;">
            <input id="chat-input" placeholder="Type message..."
                   style="flex:1;padding:10px;border:none;">
            <button id="dealerassistantbutton" onclick="sendMessage()" style="
            background:#38CC70;
            border:none;
            padding:10px;
            color:#fff;
        ">Send</button>
        </div>



    </div>
    @endif
@else
    <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm d-none d-sm-block">
        @include('layoutmaster.nav')
    </nav>

    <main class="py-4">
        @yield('content')


    </main>

@endif


<!-- Attachment Modal -->
<div class="modal fade" id="switch-modal" {{--tabindex="-1"--}} role="dialog" aria-labelledby="switch-modal-label"
     aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="switch-modal-label">Switch Account</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="attachment-body-content">

                <div class="card text-white bg-dark mb-0">
                    <div class="card-body">
                        <!-- desc -->
                        <div class="form-group">
                            <label class="col-form-label" for="modal-input-id">Account Name</label>
                            <select id="user" class="form-control" name="user" required>
                                <option value="">Select User</option>
                                @if($users)
                                    @foreach ($users as $data)
                                        <option value="{{$data['id']}}">
                                            {{$data['name']}}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <!-- /desc -->
                    </div>

                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn green-btn" id="switch-account-btn" data-dismiss="modal">Switch</button>
                <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- /Attachment Modal -->

<!-- Modal -->
<div class="modal fade" id="colorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content text-center p-3">
            <div id="colorPreview" style="width:100%; height:100px; border:1px solid #ccc;"></div>
            <p id="colorCode" class="mt-2 mb-0 fw-bold"></p>
        </div>
    </div>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
<!--<script src='https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.5/jquery-ui.min.js'></script>-->

<script>

    window.userTimezone = "{{ auth()->check() ? auth()->user()->timezone : config('app.timezone') }}";


    function convertUTCToUserTimezone(utcDate) {
        if (!utcDate) return "";

        try {

            // Remove HTML tags
            let clean = value.replace(/<[^>]*>/g, "").trim();
            // Convert MySQL datetime → ISO UTC
            let isoDate = clean.replace(" ", "T") + "Z";
            // Convert to JS date with timezone
            let local = new Date(utcDate).toLocaleString("en-CA", {
                timeZone: window.userTimezone,
                year: "numeric",
                month: "2-digit",
                day: "2-digit",
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit",
                hour12: false
            });

            // en-CA format = yyyy-mm-dd hh:mm:ss  → EXACT database format
            return local.replace(',', '');
        } catch (e) {
            return utcDate;
        }
    }

    // ✅ Ensure Spinner is Immediately Visible
    document.getElementById("loading-overlay").style.display = "flex";
    document.addEventListener("click", function (event) {
        const target = event.target.closest('a');
        if (
            target &&
            target.tagName === "A" &&
            target.href &&
            !target.href.includes('#') &&
            !target.href.includes('javascript:') &&
            !target.getAttribute('href')?.startsWith('javascript') &&
            !event.ctrlKey &&
            !event.metaKey &&
            !event.shiftKey &&
            !target.hasAttribute('target') &&
            !target.getAttribute('href')?.startsWith('files') &&
            !target && target.classList.contains('glightbox3')
        ) {
            document.getElementById("loading-overlay").style.display = "flex";

        }
    });


    window.addEventListener("load", function () {
        const overlay = document.getElementById("loading-overlay");
        overlay.classList.add("fade-out");
        setTimeout(() => overlay.style.display = "none", 300);
    });


    window.addEventListener('scroll', e => {
        var el = document.getElementById('jsScroll');
        if (el !== null) {
            if (window.scrollY > 200) {
                el.classList.add('visible');
            } else {

                el.classList.remove('visible');
            }
        }
    });

    window.addEventListener("pageshow", function (event) {
        document.getElementById("loading-overlay").style.display = "none";
    });

    $(window).on('blur', function () {
        document.getElementById("loading-overlay").style.display = "none";
    });

    $(window).on('beforeunload', function () {
        document.getElementById("loading-overlay").style.display = "none";
    });


    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    function tobottom() {
        $('html,body').animate({scrollTop: ($('html').height()) - ($(window).height())}, 2000, 'easeInOutQuad')
    }

    function clickableDropdownLink() {

        if (window.matchMedia("(max-width: 992px)").matches) {
            const dropdownToggle = $('.navbar .dropdown > a');
            dropdownToggle.append('<span class="dropdown-icon fas fa-angle-right"></span>');
            dropdownToggle.removeAttr('data-toggle');

            $('.navbar .dropdown > a').click(function (e) {
                e.preventDefault();
                if ((e.target.tagName == 'A')) {
                    const route = $(this).attr("href");
                    window.location.href = route == '/' || route == '#' ? window.location.href : route;
                    return;
                }
            })

            const dropdownIcon = $('.navbar .dropdown > a > span.dropdown-icon');
            dropdownIcon.click(function () {
                const parentLink = $(this).parent("a.nav-link");
                parentLink.parent(".nav-item").toggleClass("show");
                parentLink.next(".dropdown-menu").toggle();
            })

        }
    }

    // JavaScript code to avoid dropdown
    // menu close

    // Clicking dropdown button will toggle display
    function btnToggle() {

        document.getElementById("DROP").classList.toggle("show");
        document.getElementById("notify").classList.toggle("show");
        document.getElementById("notify2").classList.toggle("show");
        // $("#notify").show();
    }

    $(document).on('click', function (e) {
        if ($(e.target).closest("#DROP").length === 0) {

            const parentLink = $(this).parent("#DROP");
            //$("#notify").hide();
            $("#DROP").removeClass("show");
            $("#notify").removeClass("show");
            $("#notify2").removeClass("show");
            parentLink.next(".dropdown-menu").toggle();
            e.stopPropagation();
        }
    });


    $(document).on('click', "#anchorread", function (e) {
        //   $('#anchorread').on('click', function (e) {
        e.preventDefault();
        var redirect = $(this).attr('data-item');

        let id = $(this).attr("data-id");
        e.preventDefault();
        e.stopPropagation();
        $.ajax({
            url: '/notify/notification-message-center/read/' + id,
            type: 'POST',
            data: {
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            cache: false,
            success: function (result) {
                location.href = "{{env('APP_URL')}}" + redirect; // goes to link
            },
        });


    });
    @if(\Illuminate\Support\Facades\Auth::id()> 0)
    $(document).ready(function () {

        function showSpinner() {
            $('#loading-overlay').fadeIn();
        }

        function hideSpinner() {
            setTimeout(function () {
                $('#loading-overlay').fadeOut();
            }, 500);
        }


        // Show spinner for form submissions with method="post"
        $(document).on('submit', 'form', function (e) {
            if (
                $(this).attr('method')?.toLowerCase() === 'post' &&
                !$(this).data('noshowspinner')
            ) {
                showSpinner();
            }
        });

        // Show spinner on form POST submission
        /*     $(document).on('submit', 'form', function (e) {
                 if ($(this).attr('method').toLowerCase() === 'post') {
                     showSpinner();
                 }
             });*/

        // Show spinner on AJAX POST requests
        $(document).ajaxSend(function (event, jqxhr, settings) {
            if (settings.type.toLowerCase() === 'post') {
                showSpinner();
            }
        });

        // Hide spinner when AJAX request completes
        $(document).ajaxComplete(function (event, xhr, settings) {
            if (xhr.status === 200) { // Ensuring success response
                hideSpinner();
            }
        });

        // Hide spinner on AJAX error
        $(document).ajaxError(function () {
            hideSpinner();
        });

        clickableDropdownLink();

        $(window).resize(function () {
            clickableDropdownLink();
        })
        if (window.matchMedia("(min-width: 992px)").matches) {
            $('.navbar .dropdown > a').click(function () {
                location.href = this.href;
            });
        }
        //Menu
        $('.dropdown-menu a.dropdown-toggle').on('click', function (e) {
            var $el = $(this);
            $el.toggleClass('active-dropdown');
            var $parent = $(this).offsetParent(".dropdown-menu");
            if (!$(this).next().hasClass('show')) {
                //$( this ).parents( '.dropdown-menu' ).first().find( '.show' ).removeClass( "show" );
            }
            var $subMenu = $(this).next(".dropdown-menu");
            $subMenu.toggleClass('show');

            $(this).parent("li").toggleClass('show');

            $(this).parents('li.nav-item.dropdown.show').on('hidden.bs.dropdown', function (e) {
                //$( '.dropdown-menu .show' ).removeClass( "show" );
                //$el.removeClass('active-dropdown');
            });

            if (!$parent.parent().hasClass('navbar-nav')) {
                //$el.next().css( { "top": $el[0].offsetTop, "left": $parent.outerWidth() - 4 } );
            }

            return false;
        });

        $(document).on("click", "#dropdownMenuButton2", function (e) {
            // $('#dropdownMenuButton2').on('click', function (e) {


            getMenuitems();

        });

        //End Menu
        $.ajax({
            url: "{{url('/notify/notification-message-center/count')}}",
            type: 'POST',
            data: {
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function (result) {
                if (result > 99) {

                    $('#badge_value').css('display', 'block');
                    $('#badge_value').text(99 + '+');
                    $('#badge_value2').css('display', 'block');
                    $('#badge_value2').text(99 + '+');
                } else if (result < 1) {
                    $('#badge_value').css('display', 'none');
                    $('#badge_value2').css('display', 'none');
                } else {
                    $('#badge_value').css('display', 'block');
                    $('#badge_value').text(result);
                    $('#badge_value2').css('display', 'block');
                    $('#badge_value2').text(result);
                }
            }
        });
        /* $.ajax({
             url: "{{url('/notify/notification-message-center/more-menu-center')}}",
            type: 'GET',
            data: {
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function (result) {
                let menu_title;
                let title;
                $.each(result, function (key, value) {
                    let href = (value.type).toLowerCase().replace(/\b[a-z]/g, function (letter) {
                        return letter.toUpperCase();
                    });
                    if (value.type == 'news-user') {
                        //console.log(value)
                        // if (value.extra == '#schedule') {
                        //     value.type = '/news/#schedule/';
                        // } else {
                        //     value.type = '/news/';
                        // }
                        value.type = '/notification-user/' + value.order_id;
                        menu_title = 'News';
                    } else if (value.type == 'news-admin') {
                        menu_title = 'News';
                        value.type = '/notification-admin/' + value.order_id;
                    } else if (value.type == 'customer-delivered') {
                        value.type = '/customer/' + value.order_id + '/edit';
                    } else if (value.type == 'boat-new' || value.type == 'boat-updated') {
                        value.type = '/admindashboard/' + value.order_id + '/edit';
                    }else {
                        menu_title = "Update";
                    }
                    let file_ext = value.title.substring(value.title.lastIndexOf('.') + 1);
                    if (value.title.length > 30) {
                        //value.title = value.title.substring(0, 10) + '...';
                        title = value.title.substring(0, 100) + '...';

                    } else {
                        title = value.title
                    }
                    let time = new Date(value.updated_at);
                    let shortMonth = time.toLocaleString('en-us', {month: 'short'});
                    let text_status_color;
                    if (value.status === 1) {
                        text_status_color = '#9e9fae';
                    }
                    $('<a/>', {
                        //title: href.replaceAll('-', ' ').trim(),
                        title: value.title,
                        href: value.type,
                        class: 'dropdown-item d-flex align-items-center checked',
                        id: value.id,
                    }).css({'color': text_status_color})
                        .appendTo('.notification-menu')
                        .append(
                            '<div class="font-weight-bold">' +
                            '<div class="text-truncate">' + menu_title + ' - ' + title + '</div>' +
                            '<div class="small text-gray-500">' + shortMonth + ' ' + time.getDate() + ', ' + time.getFullYear() + '</div>' +
                            '</div>');
                });
            }
        });*/

        $(document).on("click", "#markasread", function (e) {
            let id = $(this).attr("data-id");
            e.preventDefault();
            e.stopPropagation();
            $.ajax({
                url: '/notify/notification-message-center/read/' + id,
                type: 'POST',
                data: {
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                cache: false,
                success: function (result) {
                    $('#read_' + id).remove();
                    getMenuitems();

                },
            });
        });

        $(document).on("click", "#markasunreadnew", function () {
            let id = $(this).attr("data-id");
            $.ajax({
                url: '/notify/notification-message-center/unread/' + id,
                type: 'POST',
                data: {
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                cache: false,
                success: function (result) {
                    $('#read_' + id).remove();
                    getMenuitems();
                },
            });
        });

        $(document).on('click', "#markasreaddeal", function () {
            let id = $(this).attr("data-id");
            $.ajax({
                url: '/notify/notification-message-center/readUser/' + id,
                type: 'POST',
                data: {
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                cache: false,
                success: function (result) {
                    $('#read_' + id).remove();
                    getMenuitems();
                },
            });
        });

        $(document).on("click", "#markasunreadnewdealer", function () {
            let id = $(this).attr("data-id");
            $.ajax({
                url: '/notify/notification-message-center/unreadUser/' + id,
                type: 'POST',
                data: {
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                cache: false,
                success: function (result) {
                    $('#read_' + id).remove();
                    getMenuitems();
                },
            });
        });
        $(document).on("click", ".checked", function () {
            let id = $(this).attr("id");
            $.ajax({
                url: "{{url('/notify/notification-message-center/checked')}}",
                type: 'POST',
                data: {
                    _token: '{{csrf_token()}}',
                    id: id,
                },
                dataType: 'json',
                success: function (result) {
                }
            });
        });
        $.ajax({
            url: "{{url('/notify/get-hullplan-help')}}",
            type: 'POST',
            data: {
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function (result) {
                $.each(result, function (key, value) {
                    let title;
                    if (value.title.length > 100) {
                        title = value.title.substring(0, 120) + '...';
                    } else {
                        title = value.title;
                    }

                    let time = new Date(value.updated_at);
                    let shortMonth = time.toLocaleString('en-us', {month: 'short'});
                    $('<a/>', {
                        title: title,
                        href: '/posts/hullplan/' + value.id,
                        class: 'dropdown-item d-flex align-items-center checked',
                        id: value.id,
                    }).appendTo('.notification-help-menu')
                        .append(
                            '<div class="font-weight-bold">' +
                            '<div class="text-truncate">' + title + '</div>' +
                            '<div class="small text-gray-500">' + shortMonth + ' ' + time.getDate() + ', ' + time.getFullYear() + '</div>' +
                            '</div>');
                });
            }
        });

        function getMenuitems() {
            $.ajax({
                url: "{{url('/notify/notification-message-center/more-menu-center')}}",
                type: 'GET',
                data: {
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function (result) {
                    let menu_title;
                    let title;
                    // console.log(result);
                    $('#notify').html('');
                    $('#notify2').html('');
                    if (result != "1") {
                        $.each(result, function (key, value) {
                            let href = (value.type).toLowerCase().replace(/\b[a-z]/g, function (letter) {
                                return letter.toUpperCase();
                            });

                            var checkquotetitle = value.title.replace(/<[^>]*>/g, '').trim();


                            if (value.type == 'news-user') {
                                //console.log(value)
                                // if (value.extra == '#schedule') {
                                //     value.type = '/news/#schedule/';
                                // } else {
                                //     value.type = '/news/';
                                // }
                                value.type = '/notification-user/' + value.order_id;
                                menu_title = 'News';
                            } else if (value.type == 'news-admin') {
                                menu_title = 'News';
                                value.type = '/notification-admin/' + value.order_id;
                            } else if (value.type == 'customer') {
                                menu_title = "Customer";
                                if (value.admin == 1) {
                                    value.type = '/customer/' + value.order_id + '/edit';
                                } else {
                                    value.type = '/customer/' + value.order_id + '/editcustomer';
                                }
                            } else if (value.type == 'boat') {
                                menu_title = "BO" + value.order_id;
                                if (value.admin == 1) {
                                    if (checkquotetitle.toLowerCase().includes("boat quote".toLowerCase())) {
                                        menu_title = "QO" + value.order_id;
                                        value.type = '/admindashboard/' + value.order_id + '/editquote';
                                    } else {
                                        value.type = '/admindashboard/' + value.order_id + '/edit';
                                    }
                                } else {
                                    value.type = '/product-orders/' + value.order_id + '/edit';
                                }

                            } else if (value.type == 'part') {
                                menu_title = "PO" + value.order_id;
                                if (value.admin == 1) {
                                    value.type = '/part-admin-dashboard/' + value.order_id + '/edit';
                                } else {
                                    value.type = '/add-parts-order/' + value.order_id + '/edit';
                                }

                            } else if (value.type == 'warranty') {
                                menu_title = "WC" + value.order_id;
                                if (value.admin == 1) {
                                    value.type = '/warrantyclaimsadmin/' + value.order_id + '/edit';
                                } else {
                                    value.type = '/warrantyclaims/' + value.order_id + '/edit';
                                }


                            } else {
                                menu_title = "Update";
                            }
                            let file_ext = value.title.substring(value.title.lastIndexOf('.') + 1);

                            let title = value.title;


                            //title = value.title
                            let time = new Date(value.updated_at);
                            let shortMonth = time.toLocaleString('en-us', {month: 'short'});
                            let text_status_color;
                            let readclass;
                            let unreadlass;
                            if (value.admin == 0) {
                                readclass = "markasreaddeal";
                                unreadlass = "markasunreadnewdealer";
                            } else {

                                readclass = "markasread";
                                unreadlass = "markasunreadnew";
                            }
                            if (value.status === 0) {
                                text_status_color = '#9e9fae';

                                // Strip HTML tags from title
                                title = title.replace(/<[^>]*>/g, '');

// Escape any characters to prevent injection (optional, based on your data)
                                title = $('<div>').text(title).html();
                                menu_title = $('<div>').text(menu_title).html();

// Create the HTML string only once
                                let html = `
    <div id="read_${value.id}" class="unreadprev">
        <a id="anchorread" class="dropdown-item btn btn-outline-dark"
           href="${value.type}"
           data-item="${value.type}"
           data-id="${value.id}">
           <h3 class="truncated-title">${menu_title} - ${title}</h3>
           <small style="font-size: 60%">${convertUTCToUserTimezone(value.created_at)}</small>
        </a>
        <span style="cursor:pointer;-webkit-text-fill-color:#a44646;"
              id="${readclass}"
              data-id="${value.id}"
              title="Mark as read"></span>
    </div>
`;

// Append to both containers
                                $('#notify').append(html);
                                $('#notify2').append(html);

                            } else {
                                title = title.replace(/<[^>]*>/g, ''); // Remove HTML tags

// Safely escape HTML in title and menu_title to prevent XSS
                                let safeTitle = $('<div>').text(title).html();
                                let safeMenuTitle = $('<div>').text(menu_title).html();

// Build HTML once
                                let html = `
    <div id="read_${value.id}" class="readprev">
        <a id="anchorread" class="dropdown-item btn btn-outline-dark"
           href="${value.type}"
           data-item="${value.type}"
           data-id="${value.id}">
            <h3 class="truncated-title">${safeMenuTitle} - ${safeTitle}</h3>
            <small style="font-size: 60%">${value.created_at}</small>
        </a>
        <span style="cursor:pointer; -webkit-text-fill-color:#a44646;"
              id="${unreadlass}"
              data-id="${value.id}"
              title="Mark as Unread"></span>
    </div>
`;

// Append to both
                                $('#notify').append(html);
                                $('#notify2').append(html);


                            }

                        });

                        $('#notify').append('<a class="dropdown-item text-center small text-gray-500" title="View all Briefs" href="{{ route("brief.index") }}">See all your previous Catch Up!</a>');

                        $('#notify br').after(' ').remove();

                        $('#notify2').append('<a class="dropdown-item text-center small text-gray-500" title="View all Briefs" href="{{ route("brief.index") }}">See all your previous Catch Up!</a>');

                        $('#notify2 br').after(' ').remove();

                        $.ajax({
                            url: "{{url('/notify/notification-message-center/count')}}",
                            type: 'POST',
                            data: {
                                _token: '{{csrf_token()}}'
                            },
                            dataType: 'json',
                            success: function (result) {

                                if (result > 99) {

                                    $('#badge_value').css('display', 'block');
                                    $('#badge_value').text(99 + '+');
                                    $('#badge_value2').css('display', 'block');
                                    $('#badge_value2').text(99 + '+');
                                } else if (result < 1) {
                                    $('#badge_value').css('display', 'none');
                                    $('#badge_value2').css('display', 'none');
                                } else {
                                    $('#badge_value').css('display', 'block');
                                    $('#badge_value').text(result);
                                    $('#badge_value2').css('display', 'block');
                                    $('#badge_value2').text(result);
                                }
                            }
                        });
                    } else {
                        $('#notify').append('<a class="dropdown-item text-center small text-gray-500" title="View all Briefs" href="#">No items found</a>');
                        $('#notify2').append('<a class="dropdown-item text-center small text-gray-500" title="View all Briefs" href="#">No items found</a>');

                    }
                }
            });
        }


        // When a key is pressed in the "Search box" of "search.php", this function will be called.
        //$("#search").keyup(function() {

        // On click: Show search history (if input is empty)
        $(document).on("click", "#searchd", function () {
            var name = $(this).val().trim();

            if (name === "") {
                $.ajax({
                    url: "{{ url('/search/getserachhistory') }}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        search: name
                    },
                    dataType: 'html',
                    success: function (result) {
                        $("#display2").html(result).show();
                        $("#display").html(result).show();
                    },
                    error: function (xhr) {
                        console.error("History fetch error:", xhr.responseText);
                    }
                });
            }
        });

// On keyup: Perform search if input has 3+ characters
        $(document).on("keyup", "#searchd", function () {
            var name = $(this).val().trim();

            if (name === "") {
                $("#display2").hide().empty();
                $("#display").hide().empty();
            } else if (name.length >= 3) {
                $.ajax({
                    url: "{{ url('/search/serachall') }}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        search: name
                    },
                    dataType: 'html',
                    success: function (result) {
                        $("#display2").html(result).show();
                        $("#display").html(result).show();
                    },
                    error: function (xhr) {
                        console.error("Search error:", xhr.responseText);
                    }
                });
            }
        });

        $(document).on("click", function (e) {
            if (!$(e.target).closest('#searchd').length) {
                $("#display2").hide();
                $("#display").hide();
            }
        });

        $(document).ajaxError(function (event, xhr) {

            if (xhr.status === 419 || xhr.status === 401) {
                window.location.href = "{{ url('/login') }}";
            }

        });

        function fill(Value) {

            $('#searchd').val(Value);
            $('#display').hide();
            $('#display2').hide();
        }
    });

    $(document).on("click", "#searchredirect", function (e) {
        e.preventDefault();

        const searchterm = $('#searchd').val();
        const href = $(this).attr("href");

        $.ajax({
            url: "{{ url('/search/serachhistory') }}", // FIX: correct typo here
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                search: searchterm,
                href: href,
            },
            dataType: 'json',
            success: function () {
                // Delay is sometimes necessary for Firefox to complete the request
                setTimeout(function () {
                    window.location.href = href;
                }, 5); // slight delay to avoid interruption
            },
            error: function (xhr) {
                console.error("Error saving search history", xhr);
                // Still redirect to href even on failure
                setTimeout(function () {
                    window.location.href = href;
                }, 5);
            }
        });
    });


    $(document).on("click", "#stxt", function (e) {

        e.preventDefault();
        $('#searchd').val($(this).text());
        $('#searchd').trigger('keyup');
        $("#display").css("display", 'none');
        $("#display").css("display2", 'none');
    });
    @endif

    ScrollOut({
        cssProps: true,
        threshold: 0.2
    });
</script>
<script src="//cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.1/js/bootstrap.min.js" async></script>
<link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>

<script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/dropzone@5/dist/min/dropzone.min.css">
<script src="https://cdn.jsdelivr.net/npm/dropzone@5/dist/min/dropzone.min.js"></script>
<script>

    $(document).ready(function () {
        $(document).on('click', "#switch-account", function (e) {
            e.preventDefault();

            $(this).addClass('edit-item-trigger-clicked');

            // Collapse the mobile navbar manually
            $('.navbar-collapse').removeClass('show'); // Hides the menu

            // Update the actual navbar toggler button, not the collapse div
            $('.navbar-toggler').addClass('collapsed');
            $('.navbar-toggler').attr('aria-expanded', 'false');

            // Wait a moment for UI transition before showing modal
            setTimeout(function () {
                $('#switch-modal').modal({
                    backdrop: 'static'
                });
            }, 200);
        });


        $('#switch-modal').on('hide.bs.modal', function () {
            $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
            $("#edit-form").trigger("reset");
        })

        $('#switch-account-btn').on('click', function (event) {
            var userid = $('#user option:selected').val();

            if (userid > 0) {
                window.location.href = '/admin/user/switch/start/' + userid;
                return false;
            } else {
                alert("Please Select User To Switch");
                return false;
            }
        });

//Add select2 to Switch Account
        $('#user').select2({
            placeholder: "Select Status",
            dropdownParent: $('#switch-modal'),
            templateResult: function (data) {
                return data.text;
            },
            sorter: function (data) {
                return data.sort(function (a, b) {
                    return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                });
            }
        });


        function sortDivs(order) {
            const $container = $('#attachment-grid');
            //const $divs = $container.children('.datetime').detach(); // Detach to avoid duplication
            // const $divs = $container.children('.datetime');


            /*  $divs.sort(function (a, b) {
                  const dateA = new Date($(a).data('datetime')).getTime();
                  const dateB = new Date($(b).data('datetime')).getTime();
                  return order === 'asc' ? dateA - dateB : dateB - dateA;
              });*/

            const sortedDivs = $container.children('.datetime').get().sort(function (a, b) {
                const dateA = new Date($(a).data('datetime')).getTime();
                const dateB = new Date($(b).data('datetime')).getTime();
                return order === 'asc' ? dateA - dateB : dateB - dateA;
            });
            $container.empty();
            $container.append('<div  class="gridsort"><button id="sortAsc">Sort Old</button><button id="sortDesc">Sort New</button></div>');
            $container.append(sortedDivs);
            $container.append('<div class="clear"></div>');
        }

        // Event listeners for sorting buttons
        $(document).on('click', "#sortAsc", function () {
            //$('#sortAsc').click(function () {
            sortDivs('asc');
        });
        $(document).on('click', "#sortDesc", function () {
            // $('#sortDesc').click(function () {
            sortDivs('desc');
        });
        $(document).on('click', "#attachment-table th", function () {

            const $table = $('#attachment-table');
            const $tbody = $table.find('tbody');
            const columnIndex = $(this).index();

            const dataType = $(this).data('type');
            const rows = $tbody.find('tr').get();

            // Determine the current sort order
            const isAscending = $(this).hasClass('asc');
            $table.find('th').removeClass('asc desc'); // Remove existing sort classes

            // Function to convert 'YYYY-MM-DD HH:mm:ss' to a sortable timestamp
            const parseDateTime = (datetime) => {
                const [date, time] = datetime.split(' ');

                if (!date || !time) {
                    //console.error("Invalid datetime format:", datetime);
                    return NaN;
                }

                const [year, month, day] = date.split('-').map(num => parseInt(num, 10));
                const [hour, minute, second] = time.split(':').map(num => parseInt(num, 10));

                // Debugging the split result
                //console.log(`Parsed date: ${year}-${month}-${day}, time: ${hour}:${minute}:${second}`);

                // Check if components are valid
                if (isNaN(year) || isNaN(month) || isNaN(day) || isNaN(hour) || isNaN(minute) || isNaN(second)) {
                    // console.error("Invalid date or time components:", datetime);
                    return NaN;
                }

                // Return a new Date object using the parsed components
                return new Date(year, month - 1, day, hour, minute, second).getTime();
            };

            // Sort rows
            rows.sort(function (a, b) {


                const cellA = $(a).children('td').eq(4).text().trim();
                const cellB = $(b).children('td').eq(4).text().trim();

                switch (dataType) {
                    case 'number':
                        return isAscending
                            ? parseFloat(cellB) - parseFloat(cellA)
                            : parseFloat(cellA) - parseFloat(cellB);
                    case 'datetime':
                        const dateA = parseDateTime(cellA);
                        const dateB = parseDateTime(cellB);
                        //  console.log(`Comparing dates: ${cellA} -> ${dateA}, ${cellB} -> ${dateB}`);
                        return isAscending ? dateB - dateA : dateA - dateB;
                    case 'string':
                    default:
                        return isAscending
                            ? cellB.localeCompare(cellA)
                            : cellA.localeCompare(cellB);
                }
            });

            // Update sort order class
            $(this).toggleClass('asc', !isAscending);
            $(this).toggleClass('desc', isAscending);

            // Rebuild the table body by appending sorted rows back to the tbody
            $tbody.empty(); // Clear the current rows
            $.each(rows, function (index, row) {
                $tbody.append(row); // Append each sorted row back to tbody
            });
        });


        function numberFormat(amount) {
            if (amount == null || isNaN(amount)) return '$0.00';
            return '$' + Number(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        }


    });


    $(document).on('click', '.colorsolid', function () {
        var color = $(this).css('background-color');   // get background color
        var hex = $(this).data('color');            // optional: if you store hex in data attribute

        $('#colorPreview').css('background-color', color);
        $('#colorCode').text(hex ?? color); // show hex if available, else rgb

        $('#colorModal').modal('show');
    });

    $(document).on('click', "#show-image-slider", function () {

        $(this).addClass('image-item-trigger-clicked');
        var dl = $(".image-item-trigger-clicked");
        var row = dl.closest(".data-row");
        var model_option_id = dl.data('item-id');

        $.ajax({
            url: '/productmodels/getAllSilder',
            type: 'POST',
            dataType: 'html',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                'option_id': model_option_id,
                'is_child': 'N',
            },
            success: function (result) {

                //   $('#beforemodal').html(result.beforemodal);
                $('#demoslider').html(result);
                $('#lightbox4').modal('show');
                $('#demoslider').carousel({interval: 5000});
            }
        });


    });

    $(document).on('click', "#show-child-image-slider", function () {

        $(this).addClass('image-item-trigger-clicked');
        var dl = $(".image-item-trigger-clicked");
        var row = dl.closest(".data-row");
        var model_option_id = dl.data('item-id');

        $.ajax({
            url: '/productmodels/getAllSilder',
            type: 'POST',
            dataType: 'html',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                'option_id': model_option_id,
                'is_child': 'Y',
            },
            success: function (result) {

                //   $('#beforemodal').html(result.beforemodal);
                $('#demoslider').html(result);
                $('#lightbox4').modal('show');
                $('#demoslider').carousel({interval: 5000});
            }
        });


    });

    $(document).on('click', "#show-image-model-slider", function () {

        $(this).addClass('image-item-trigger-clicked');
        var dl = $(".image-item-trigger-clicked");
        var row = dl.closest(".data-row");
        var model_option_id = dl.data('item-id');

        $.ajax({
            url: '/productmodels/getAllSilderCategory',
            type: 'POST',
            dataType: 'html', // expect HTML
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                'option_id': model_option_id,
                'is_child': 'N',
            },
            success: function (result) {
                $('#demoslider').html(result);      // inject carousel HTML
                $('#lightbox4').modal('show');      // show modal
                $('#demoslider').carousel({interval: 5000});
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });


    });

    $(document).on('click', "#show-image-model-child-slider", function () {

        $(this).addClass('image-item-trigger-clicked');
        var dl = $(".image-item-trigger-clicked");
        var row = dl.closest(".data-row");
        var model_option_id = dl.data('item-id');

        $.ajax({
            url: '/productmodels/getAllSilderCategory',
            type: 'POST',
            dataType: 'html',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                'option_id': model_option_id,
                'is_child': 'Y',
            },
            success: function (result) {

                //   $('#beforemodal').html(result.beforemodal);
                $('#demoslider').html(result);      // inject carousel HTML
                $('#lightbox4').modal('show');      // show modal
                $('#demoslider').carousel({interval: 5000});
            }
        });


    });

    $(document).on('mouseenter', '.carousel-image-link', function () {
        $(this).attr('title', 'Click to open in new tab');
    });
</script>
<!-- Hide for Sub Menus -->
{{--<script src="{{ asset('js/custom-navigation.js') }}"></script>--}}

<script>

    let helpHistory = [];

    function toggleHelp() {

        const popup = document.getElementById('helpPopup');
        const helpChat = getHelpChat();

        if (popup.style.display === 'flex') {

            popup.style.display = 'none';

        } else {

            popup.style.display = 'flex';

            // ✅ restore expanded state
            const isExpanded = localStorage.getItem('helpExpanded') === '1';
            popup.classList.toggle('expanded', isExpanded);

            // ✅ restore chat (ONLY once)
            if (helpChat.innerHTML.trim() === '') {

                const savedChat = JSON.parse(sessionStorage.getItem('helpChat')) || [];

                if (savedChat.length) {
                    savedChat.forEach(msg => {
                        const div = document.createElement('div');
                        div.className = 'help-msg ' + (msg.type === 'user' ? 'help-user' : 'help-bot');
                        div.innerHTML = marked.parse(msg.text);
                        helpChat.appendChild(div);
                    });
                } else {
                    addHelpMsg("Hi 👋<br>Ask me anything about user guides.", 'bot');
                }

                helpChat.scrollTop = helpChat.scrollHeight;
            }

            // ✅ restore history (IMPORTANT)
            helpHistory = JSON.parse(sessionStorage.getItem('helpHistory')) || [];
        }
    }

    function toggleExpand() {
        const popup = document.getElementById('helpPopup');
        const btn = document.querySelector('.expand-btn');

        popup.classList.toggle('expanded');

        const isExpanded = popup.classList.contains('expanded');

        btn.innerText = isExpanded ? '🗗' : '⛶';

        localStorage.setItem('helpExpanded', isExpanded ? '1' : '0');
    }

    function clearHelpChat() {

        const helpChat = getHelpChat();

        // prevent duplicate confirm boxes
        if (helpChat.querySelector('.confirm-box')) return;

        const div = document.createElement('div');
        div.className = 'help-msg help-bot confirm-box';

        div.innerHTML = `
        Are you sure you want to clear chat?<br><br>
        <button onclick="confirmClear(true)">Yes</button>
        <button onclick="confirmClear(false)">No</button>
    `;

        helpChat.appendChild(div);
        helpChat.scrollTop = helpChat.scrollHeight;
    }

    function confirmClear(choice) {

        const helpChat = getHelpChat();

        // ✅ remove ONLY confirm box (safe)
        const confirmBox = helpChat.querySelector('.confirm-box');
        if (confirmBox) confirmBox.remove();

        if (!choice) return; // user clicked NO → just remove confirm UI

        // ✅ user clicked YES → clear everything
        helpChat.innerHTML = '';

        sessionStorage.removeItem('helpChat');
        sessionStorage.removeItem('helpHistory');

        helpHistory = [];

        addHelpMsg("Hi 👋<br>Ask me anything about user guides.", 'bot');
    }

    /* LOAD DEFAULT */
    async function loadHelp() {
        const res = await fetch('/help/articles');
        const data = await res.json();
        renderHelp(data);
    }

    /* SEARCH */
    async function searchHelp() {
        let q = document.getElementById('helpSearch').value;

        const res = await fetch('/help/search?q=' + q);
        const data = await res.json();

        renderHelp(data);
    }

    /* RENDER */
    function renderHelp(items) {
        const box = document.getElementById('helpResults');
        box.innerHTML = '';

        items.forEach(item => {
            const div = document.createElement('div');
            div.className = 'help-item';

            div.innerHTML = `
            <strong>${item.title}</strong><br>
            <small>${item.description ?? ''}</small>
        `;

            div.onclick = () => {
                box.innerHTML = `
                <h4>${item.title}</h4>
                <div>${item.content}</div>
            `;
            };

            box.appendChild(div);
        });
    }


    function getHelpChat() {
        return document.getElementById('helpChat');
    }

    function addHelpMsg(text, type) {

        const helpChat = getHelpChat();

        const div = document.createElement('div');
        div.className = 'help-msg ' + (type === 'user' ? 'help-user' : 'help-bot');
        div.innerHTML = marked.parse(text);

        helpChat.appendChild(div);
        helpChat.scrollTop = helpChat.scrollHeight;

        // ✅ Save to session
        let chat = JSON.parse(sessionStorage.getItem('helpChat')) || [];

        chat.push({ text, type });

        sessionStorage.setItem('helpChat', JSON.stringify(chat));
    }

    /* MAIN FUNCTION */
    async function askHelp() {

        const input = document.getElementById('helpQuestion');
        const btn = document.getElementById('helpSendBtn');

        const q = input.value.trim();

        if (!q || q.length < 2) return;

        // 🔒 DISABLE input + button
        input.disabled = true;
        btn.disabled = true;

        input.value = '';

        addHelpMsg(q, 'user');

        // typing indicator
        const typingDiv = document.createElement('div');
        typingDiv.className = 'help-msg help-bot typing';
        typingDiv.innerHTML = 'Typing...';
        getHelpChat().appendChild(typingDiv);

        try {

            helpHistory.push({ role: 'user', content: q });
            sessionStorage.setItem('helpHistory', JSON.stringify(helpHistory));
            const res = await fetch('/help/ask', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .content
                },
                body: JSON.stringify({
                    question: q,
                    history: helpHistory
                })
            });

            const data = await res.json();

            typingDiv.remove();

            typeMessage(data.answer, data.articles || []);

            helpHistory.push({ role: 'assistant', content: data.answer });
            sessionStorage.setItem('helpHistory', JSON.stringify(helpHistory));
        } catch (e) {
            typingDiv.remove();
            addHelpMsg('Error fetching answer', 'bot');
        } finally {
            // 🔓 ENABLE back
            input.disabled = false;
            btn.disabled = false;
            input.focus();
        }
    }

    function typeMessage(text, articles = []) {

        const div = document.createElement('div');
        div.className = 'help-msg help-bot';
        getHelpChat().appendChild(div);

        let i = 0;
        const speed = 10;

        function typing() {
            if (i < text.length) {

                let partial = text.substring(0, i);
                partial = partial.replace(/\n/g, '<br>');
                div.innerHTML = partial;

                i++;
                setTimeout(typing, speed);

            } else {

                // ✅ final markdown render
                div.innerHTML = marked.parse(text);

                // ✅ ADD ARTICLE BUTTONS (NEW)
                if (articles.length) {

                    const container = document.createElement('div');
                    container.className = 'help-articles';

                    articles.slice(0, 3).forEach(a => {

                        const btn = document.createElement('a');
                        btn.className = 'help-article-btn';

                        // detect admin vs dealer from URL (same logic as backend)
                        const isAdmin = data.isAdmin;

                        btn.href = isAdmin
                            ? `/userguide/category-tree-view?view=${a.id}`
                            : `/userguide?view=${a.id}`;

                        btn.target = "_blank";
                        btn.innerText = a.title;

                        container.appendChild(btn);
                    });

                    div.appendChild(container);
                }

                // ✅ save message
                let chat = JSON.parse(sessionStorage.getItem('helpChat')) || [];
                chat.push({ text, type: 'bot' });
                sessionStorage.setItem('helpChat', JSON.stringify(chat));
            }
        }

        typing();
    }
    /* ENTER KEY */
    document.addEventListener('keydown', function (e) {
        const input = document.getElementById('helpQuestion');

        if (
            e.key === 'Enter' &&
            document.activeElement.id === 'helpQuestion' &&
            !input.disabled
        ) {
            askHelp();
        }
    });


</script>



<script>
    window.partDropzoneUrl = "{{ route('partsdropzone.storeDropzone') }}";
</script>
<script>

    let isProcessing = false;
    Dropzone.autoDiscover = false;
    // ================= CSRF =================
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });



    let dz;

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function initDropzone(warranty_id) {

        $('#chat-dropzone').show();

        if (window.dz) {
            window.dz.removeAllFiles(true);
            window.dz.destroy();
            window.dz = null;
        }

        window.dz = new Dropzone("#warrantychatDropzone", {

            url: "/dealerassistance/dropzone-store",
            paramName: "file",
            maxFilesize: 10,
            parallelUploads: 3,
            addRemoveLinks: true,

            // 🔥 MOST IMPORTANT
            withCredentials: true,

            headers: {
                'X-CSRF-TOKEN': csrfToken
            },

            params: {
                warranty_iddropzone: warranty_id,
                _token: csrfToken
            },

            init: function () {

                this.on("addedfile", function(file) {

                    let id = 'progress_' + Date.now();
                    file._progressId = id;

                    $('#chat-messages').append(`
                    <div id="${id}">
                        📤 ${file.name}
                        <div style="height:6px;background:#eee;border-radius:5px;">
                            <div class="progress-bar" style="width:0%;height:100%;background:#38CC70;"></div>
                        </div>
                        <small class="progress-text">0%</small>
                    </div>
                `);
                });

                this.on("uploadprogress", function(file, progress) {
                    let el = $('#' + file._progressId);
                    el.find('.progress-bar').css('width', progress + '%');
                    el.find('.progress-text').text(Math.round(progress) + '%');
                });

                this.on("success", function(file, response) {

                    let el = $('#' + file._progressId);
                    el.find('.progress-text').text('✅ Uploaded');

                    $('#chat-messages').append(`
                    <div>📎 ${response.success}</div>
                `);
                });

                this.on("error", function(file, xhr) {

                    let el = $('#' + file._progressId);
                    el.find('.progress-text').text('❌ Failed');

                    console.log("DROPZONE ERROR:", xhr);
                });

            }
        });
    }

    function initPartDropzone(part_id) {

        $('#chat-part-dropzone').show();

        let el = document.querySelector("#partChatDropzone");

        // ✅ FULL CLEANUP
        if (el.dropzone) {
            el.dropzone.destroy();
        }

        el.innerHTML = ""; // reset DOM

        window.partDz = new Dropzone("#partChatDropzone", {
            url: window.partDropzoneUrl, // make sure correct route
            paramName: "file",
            maxFilesize: 10,
            parallelUploads: 3,
            addRemoveLinks: true,
            withCredentials: true,

            headers: {
                'X-CSRF-TOKEN': csrfToken
            },

            params: {
                part_iddropzone: part_id,
                _token: csrfToken
            },

            init: function () {

                this.on("addedfile", function(file) {

                    let id = 'part_progress_' + Date.now();
                    file._progressId = id;

                    $('#chat-messages').append(`
                    <div id="${id}">
                        📎 ${file.name}
                        <div style="height:6px;background:#eee;border-radius:5px;">
                            <div class="progress-bar" style="width:0%;height:100%;background:#38CC70;"></div>
                        </div>
                        <small class="progress-text">0%</small>
                    </div>
                `);
                });

                this.on("uploadprogress", function(file, progress) {
                    let el = $('#' + file._progressId);
                    el.find('.progress-bar').css('width', progress + '%');
                    el.find('.progress-text').text(Math.round(progress) + '%');
                });

                this.on("success", function(file, response) {
                    let el = $('#' + file._progressId);
                    el.find('.progress-text').text('✅ Uploaded');
                });

                this.on("error", function(file, xhr) {
                    let el = $('#' + file._progressId);
                    el.find('.progress-text').text('❌ Failed');
                    console.log("PART DROPZONE ERROR:", xhr);
                });
            }
        });
    }

    // ================= TRIGGER FROM CHAT =================
    // when user clicks "Attachments"
    function openAttachment(warranty_id) {

        $('#chat-messages').append(`
        <div><b>AI:</b> Upload files below</div>
    `);

        initDropzone(warranty_id);
    }



    // ================= ADD MESSAGE =================
    function addMessage(type, text) {

        if (typeof text !== 'string') {
            text = JSON.stringify(text ?? '');
        }

        let isUser = type === 'user';

        let align = isUser ? 'right' : 'left';
        let bg = isUser ? '#1a4d80' : '#f1f1f1';
        let color = isUser ? '#fff' : '#333';

        $('#chat-messages').append(`
        <div style="text-align:${align}; margin:10px 0;">
            <div style="
                display:inline-block;
                background:${bg};
                color:${color};
                padding:10px 14px;
                border-radius:12px;
                max-width:75%;
                font-size:14px;
                line-height:1.4;
            ">
                ${text.replace(/\n/g, '<br>')}
            </div>
        </div>
    `);
    }

    // ================= OPTIONS =================
    function addOptions(options) {

        $('.chat-options').remove();

        if (!options || !Array.isArray(options)) return;

        let html = `<div class="chat-options" style="margin-top:10px;">`;

        options.forEach(o => {

            let value = (o.value !== undefined && o.value !== null)
                ? String(o.value)   // ✅ FORCE STRING (fix 0 issue)
                : '';

            html += `
        <div class="chat-option-btn"
             data-value="${value}"
             style="
                background:#fff;
                border:1px solid #ddd;
                padding:10px;
                margin:6px 0;
                border-radius:8px;
                cursor:pointer;
                transition:0.2s;
                font-size:13px;
             ">
            ${o.label}
        </div>`;
        });

        html += `</div>`;

        $('#chat-messages').append(html);

        isProcessing = false;
    }

    // ================= OPEN CHAT =================
    $('#chat-toggle').click(function () {

        $('#chat-popup').show();

        if (!window.chatStarted) {
            startChat();
            window.chatStarted = true;
        }
    });
    // ================= START CHAT =================
    function startChat() {

        $('#chat-messages').html('');
        $('#chat-dropzone').hide();
        $('#chat-part-dropzone').hide();
        // direct init call (no race condition)
        $.post('/dealerassistance/chat', { message: 'init' }, function(res) {

            $('#typing').remove();
// ✅ ALWAYS RESET FIRST
            $('#chat-dropzone').hide();
            $('#chat-part-dropzone').hide();
            let reply = (typeof res.reply === 'string') ? res.reply : '...';

            addMessage('ai', reply);

            if (res.options) {
                addOptions(Array.isArray(res.options) ? res.options : Object.values(res.options));
            }

            // ✅ ADD HERE (CORRECT PLACE)
            if (res.show_dropzone) {
                initDropzone(res.warranty_id);
            }

            if (res.show_part_dropzone) {
                initPartDropzone(res.part_id);
            }

            if (res.redirect) {
                window.location.href = res.redirect;
            }

        });
    }

    // ================= CLOSE =================
    $('#chat-close').click(function () {
        $('#chat-popup').hide();
    });

    // ================= CLICK OPTION =================
    $(document).on('click', '.chat-option-btn', function (e) {

        e.preventDefault();
        e.stopPropagation();

        if (isProcessing) return;

        let value = $(this).data('value');

        if (value === undefined || value === null) return;

        sendMessage(String(value)); // ✅ FIX: always string
    });

    // ================= SEND MESSAGE =================
    function sendMessage(msg = null) {


        if (isProcessing) return;

        let message;

        // ✅ FIX: DO NOT use msg || input (breaks "0")
        if (msg !== null && msg !== undefined) {
            message = String(msg);
        } else {
            message = $('#chat-input').val();
        }

        if (!message) return;

        isProcessing = true;

        // remove options
        $('.chat-options').remove();

        // user message
        if (msg !== 'init') {
            addMessage('user', message);
        }

        // typing indicator
        let loading = `
        <div id="typing" style="margin:10px 0;">
            <div style="
                display:inline-block;
                background:#eee;
                padding:8px 12px;
                border-radius:10px;
                font-size:12px;
            ">
                typing...
            </div>
        </div>`;

        $('#chat-messages').append(loading);

        // DEBUG (optional)
        // console.log("Sending:", message, typeof message);

        $.post('/dealerassistance/chat', { message: message }, function(res) {

            $('#typing').remove();

            let reply = (typeof res.reply === 'string') ? res.reply : '...';

            addMessage('ai', reply);

            if (res.options) {
                addOptions(Array.isArray(res.options) ? res.options : Object.values(res.options));
            }

            if (res.redirect) {
                window.location.href = res.redirect;
            }

            // WARRANTY
            if (res.show_dropzone) {
                $('#chat-part-dropzone').hide();
                initDropzone(res.warranty_id);
            }

// PART
            if (res.show_part_dropzone) {
                $('#chat-dropzone').hide();
                initPartDropzone(res.part_id);
            }

// HIDE BOTH
            if (res.hide_dropzone) {
                $('#chat-dropzone').hide();
            }

            if (res.hide_part_dropzone) {
                $('#chat-part-dropzone').hide();
            }

        }).fail(function() {

            $('#typing').remove();
            addMessage('ai', 'Something went wrong');

        }).always(function() {

            isProcessing = false;
        });

        $('#chat-input').val('');
        $('#chat-messages').scrollTop($('#chat-messages')[0].scrollHeight);
    }

    // ================= ENTER KEY =================
    $('#chat-input').keypress(function(e) {
        if (e.which === 13) {
            sendMessage();
            return false;
        }
    });

</script>
@stack('scripts')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>


</body>
</html>
