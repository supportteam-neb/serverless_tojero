<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    <META NAME="robots" CONTENT="noindex,nofollow">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <title>{{ config('app.name', 'HullPlan') }}</title> --}}
    <title>@yield('title') - HullPlan</title>

    <!-- google reCaptcha -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css"/>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    <link rel="apple-touch-icon" href="{{ asset('favicon-40x40.png') }}" sizes="180x180">
    <link rel="icon" type="image/png" href="{{ asset('favicon-40x40.png') }}" sizes="32x32">
    <link rel="icon" type="image/png" href="{{ asset('favicon-40x40.png') }}" sizes="16x16">
    <script src="https://unpkg.com/scroll-out@2.2.12/dist/scroll-out.min.js"></script>

    <style>
        .modal {
            position: fixed;
            top: 50px;
            left: 0;
            z-index: 1050;
            display: none;
            width: 100%;
            height: 100%;
            overflow: hidden;
            outline: 0;
        }
        #switchback {
            width: 100% !important;
            margin-bottom: 5px;
            position: relative;
            top: -8px;
        }
        .navbar.navbar-expand-md {
            margin-bottom: 74px;
        }
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            transition: transform 400ms cubic-bezier(.25,.37,.17,.96);
        }

        /* When header is not in viewport we hide it */
        .header[data-scroll="out"] {
            transform: translatey(-100%);
        }

        /* When moving up and header we show it */
        [data-scroll-dir-y="-1"] .header {
            transform: translatey(0);
        }

        /*
        * Base styles
        */
        :root {
            --color-bone: #f2f4fb;
            --color-pink: #d22780;
            --color-yellow: #f8b500;
            --color-purple: #5e227f;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            transition: transform 400ms cubic-bezier(.25,.37,.17,.96);
            padding: .3em 0 !important;
            color: #fff;
            background-color: #1a4d80;
            z-index: 9999;
        }
        .navbar-light .navbar-brand {
            color: rgba(0, 0, 0, .9);
            background: #fff;
            margin: 0 .5em !important;
        }
        #navbarDropdown {
            margin-right: .5em !important;
        }
        @media only screen and (max-width: 450px) {
            .navbar.navbar-expand-md {
                margin-bottom: 0 !important;
            }
        }
    </style>

    @stack('style')
</head>
<body>




<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm d-none d-sm-block">
    @include('layoutmaster.nav')
</nav>
{{--<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm d-sm-none d-md-none d-lg-none d-xl-none">
   --}}{{-- @include('layoutmaster.mobile-navigation')--}}{{--
</nav>--}}
<main class="py-4">
    @yield('contentmaster')

</main>




<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.0/jquery.min.js"></script>
<!--<script src='https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.5/jquery-ui.min.js'></script>-->

<script>



    $(document).ready(function () {



        //Menu
        $( '.dropdown-menu a.dropdown-toggle' ).on( 'click', function ( e ) {
            var $el = $( this );
            $el.toggleClass('active-dropdown');
            var $parent = $( this ).offsetParent( ".dropdown-menu" );
            if ( !$( this ).next().hasClass( 'show' ) ) {
                //$( this ).parents( '.dropdown-menu' ).first().find( '.show' ).removeClass( "show" );
            }
            var $subMenu = $( this ).next( ".dropdown-menu" );
            $subMenu.toggleClass( 'show' );

            $( this ).parent( "li" ).toggleClass( 'show' );

            $( this ).parents( 'li.nav-item.dropdown.show' ).on( 'hidden.bs.dropdown', function ( e ) {
                //$( '.dropdown-menu .show' ).removeClass( "show" );
                //$el.removeClass('active-dropdown');
            } );

            if ( !$parent.parent().hasClass( 'navbar-nav' ) ) {
                //$el.next().css( { "top": $el[0].offsetTop, "left": $parent.outerWidth() - 4 } );
            }

            return false;
        } );
        //End Menu


    });

</script>
<script src="//cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.1/js/bootstrap.min.js" async></script>
<link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>

<script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>

<!-- Hide for Sub Menus -->
{{--<script src="{{ asset('js/custom-navigation.js') }}"></script>--}}
@stack('scripts')
</body>
</html>
