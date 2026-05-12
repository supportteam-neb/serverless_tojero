@extends('layouts.app')
@section('title', 'Libraries')

@section('content')
    <div class="container">
        <style>


            @charset "utf-8";


            /*-------------------------
                Simple reset
            --------------------------*/

            * {
                margin: 0;
                padding: 0;
            }


            /*-------------------------
                Demo page
            -------------------------*/


            /*-------------------------
                File manager
            -------------------------*/

            .list-view-button a {
                color: #1a4d80 !important;
                font-size: 1rem !important;
            }
            .list-view-button i {
                font-size: 1rem !important;
                margin-right: 2px;
            }
            .grid-view-button a {
                color: #1a4d80 !important;
                font-size: 1rem !important;
            }
            .grid-view-button i {
                font-size: 1rem !important;
                margin-right: 2px;
            }
            .filemanager .search input {
                display: block !important;
                outline-offset: -2px;
                -webkit-appearance: none;
                border: 2px solid #232f3e !important;
                box-shadow: 3px 3px 5px #ccc;
                border-radius: 5px;
                padding: 5px;
                outline: none !important;
                font-size: 1rem;
            }
            .list-view-button a:hover{ text-decoration: none; }
            .grid-view-button a:hover{ text-decoration: none; }



            .filemanager {
                width: 95%;
                max-width: 95%;
                position: relative;
                margin: 10px auto 50px;
            }

            @media all and (max-width: 965px) {
                .filemanager {
                    margin: 30px auto 0;
                    padding: 1px;
                }
            }


            /*-------------------------
                Breadcrumps
            -------------------------*/

            .filemanager .breadcrumbs {
                color: black;
                margin-left: 20px;
                font-size: 18px;
                font-weight: 700;
                line-height: 35px;
            }

            .filemanager .breadcrumbs a:link, .breadcrumbs a:visited {
                color: black;
                text-decoration: none;
            }

            .filemanager .breadcrumbs a:hover {
                text-decoration: underline;
            }

            .filemanager .breadcrumbs .arrow {
                color: #6a6a72;
                font-size: 24px;
                font-weight: 700;
                line-height: 20px;
                top: 3px;
                position: relative;
            }


            /*-------------------------
                Search box
            -------------------------*/


            .filemanager .search {
                position: absolute;
                padding-right: 30px;
                cursor: pointer;
                right: 5%;
                font-size: 17px;
                color: #ffffff;
                display: block;
                width: 250px;
                height: 40px;
            }

            .filemanager .search:before {
                content: '';
                position: absolute;
                margin-top: 12px;
                width: 14px;
                height: 14px;
                border-radius: 50%;
                border: 2px solid #000;
                right: 11px;
                font-size: 20px !important;
                display: none;
            }

            .filemanager .search:after {
                content: '';
                width: 3px;
                height: 10px;
                background-color: #000;
                border-radius: 2px;
                position: absolute;
                top: 23px;
                right: 6px;
                -webkit-transform: rotate(-45deg);
                transform: rotate(-45deg);
                display: none;
            }


            ::-webkit-input-placeholder { /* WebKit browsers */
                color: #4d535e;
            }

            :-moz-placeholder { /* Mozilla Firefox 4 to 18 */
                color: #4d535e;
                opacity: 1;
            }

            ::-moz-placeholder { /* Mozilla Firefox 19+ */
                color: #4d535e;
                opacity: 1;
            }

            :-ms-input-placeholder { /* Internet Explorer 10+ */
                color: #4d535e;
            }


            /*-------------------------
                Content area
            -------------------------*/

            .filemanager .data {
                margin-top: 10px;
                z-index: -3;
            }

            .filemanager .data.animated {
                animation: none; /* Standard syntax */

                /*-webkit-animation: showSlowlyElement 700ms; /* Chrome, Safari, Opera */
                /* animation: showSlowlyElement 700ms;  Standard syntax */
            }

            .filemanager .data li {
                border-radius: 3px;
                background-color: #fff;
                width: 307px;
                height: 118px;
                list-style-type: none;
                margin: 10px;
                display: inline-block;
                position: relative;
                overflow: hidden;
                padding: 0.3em;
                z-index: 1;
                cursor: pointer;
                box-sizing: border-box;
                transition: 0.3s background-color;
            }

            .filemanager .data li:hover {
                background-color: #fff;

            }

            .filemanager .data li a {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
            }

            .filemanager .data li .name {
                color: #000;
                font-size: 15px;
                font-weight: 700;
                line-height: 20px;
                width: 198px;
                white-space: nowrap;
                display: inline-block;
                position: absolute;
                overflow: hidden;
                text-overflow: ellipsis;
                top: 40px;
            }

            .filemanager .data li .details {
                color: #000;
                font-size: 13px;
                font-weight: 400;
                width: 55px;
                height: 10px;
                top: 64px;
                white-space: nowrap;
                position: absolute;
                display: inline-block;
            }

            .filemanager .nothingfound {
                background-color: #373743;
                width: 23em;
                height: 21em;
                margin: 0 auto;
                display: none;
                font-family: Arial;
                -webkit-animation: showSlowlyElement 700ms; /* Chrome, Safari, Opera */
                animation: showSlowlyElement 700ms; /* Standard syntax */
            }

            .filemanager .nothingfound .nofiles {
                margin: 30px auto;
                top: 3em;
                border-radius: 50%;
                position: relative;
                background-color: #d72f6e;
                width: 11em;
                height: 11em;
                line-height: 11.4em;
            }

            .filemanager .nothingfound .nofiles:after {
                content: '×';
                position: absolute;
                color: #ffffff;
                font-size: 14em;
                margin-right: 0.092em;
                right: 0;
            }

            .filemanager .nothingfound span {
                margin: 0 auto auto 6.8em;
                color: #ffffff;
                font-size: 16px;
                font-weight: 700;
                line-height: 20px;
                height: 13px;
                position: relative;
                top: 2em;
            }

            @media all and (max-width: 965px) {

                .filemanager .data li {
                    width: 100%;
                    margin: 5px 0;
                }

            }

            /* Chrome, Safari, Opera */
            @-webkit-keyframes showSlowlyElement {
                100% {
                    transform: scale(1);
                    opacity: 1;
                }
                0% {
                    transform: scale(1.2);
                    opacity: 0;
                }
            }

            /* Standard syntax */
            @keyframes showSlowlyElement {
                100% {
                    transform: scale(1);
                    opacity: 1;
                }
                0% {
                    transform: scale(1.2);
                    opacity: 0;
                }
            }


            /*-------------------------
                    Icons
            -------------------------*/

            .icon {
                font-size: 23px;
            }

            .icon.folder {
                display: inline-block;
                margin: 1em;
                background-color: transparent;
                overflow: hidden;
            }

            .icon.folder:before {
                content: '';
                float: left;
                background-color: #e0c88d;

                width: 1.5em;
                height: 0.45em;

                margin-left: 0.07em;
                margin-bottom: -0.07em;

                border-top-left-radius: 0.1em;
                border-top-right-radius: 0.1em;

                box-shadow: 1.25em 0.25em 0 0em #e0c88d;
            }

            .icon.folder:after {
                content: '';
                float: left;
                clear: left;

                background-color: #e0c88d;
                width: 3em;
                height: 2.25em;

                border-radius: 0.1em;
            }

            .icon.folder.full:before {
                height: 0.55em;
            }

            .icon.folder.full:after {
                height: 2.15em;
                box-shadow: 0 -0.12em 0 0 #ffffff;
            }

            .icon.file {
                width: 2.5em;
                height: 3em;
                line-height: 3em;
                text-align: center;
                border-radius: 0.25em;
                color: #FFF;
                display: inline-block;
                margin: 0.9em 1.2em 0.8em 1.3em;
                position: relative;
                overflow: hidden;
                box-shadow: 1.74em -2.1em 0 0 #A4A7AC inset;
            }

            .icon.file:first-line {
                font-size: 13px;
                font-weight: 700;
            }

            .icon.file:after {
                content: '';
                position: absolute;
                z-index: -1;
                border-width: 0;
                border-bottom: 2.6em solid #DADDE1;
                border-right: 2.22em solid rgba(0, 0, 0, 0);
                top: -34.5px;
                right: -4px;
            }

            .icon.file.f-avi,
            .icon.file.f-flv,
            .icon.file.f-mkv,
            .icon.file.f-mov,
            .icon.file.f-mpeg,
            .icon.file.f-mpg,
            .icon.file.f-mp4,
            .icon.file.f-m4v,
            .icon.file.f-wmv {
                box-shadow: 1.74em -2.1em 0 0 #7e70ee inset;
            }

            .icon.file.f-avi:after,
            .icon.file.f-flv:after,
            .icon.file.f-mkv:after,
            .icon.file.f-mov:after,
            .icon.file.f-mpeg:after,
            .icon.file.f-mpg:after,
            .icon.file.f-mp4:after,
            .icon.file.f-m4v:after,
            .icon.file.f-wmv:after {
                border-bottom-color: #5649c1;
            }

            .icon.file.f-mp2,
            .icon.file.f-mp3,
            .icon.file.f-m3u,
            .icon.file.f-wma,
            .icon.file.f-xls,
            .icon.file.f-xlsx {
                box-shadow: 1.74em -2.1em 0 0 #5bab6e inset;
            }

            .icon.file.f-mp2:after,
            .icon.file.f-mp3:after,
            .icon.file.f-m3u:after,
            .icon.file.f-wma:after,
            .icon.file.f-xls:after,
            .icon.file.f-xlsx:after {
                border-bottom-color: #448353;
            }

            .icon.file.f-doc,
            .icon.file.f-docx,
            .icon.file.f-psd {
                box-shadow: 1.74em -2.1em 0 0 #03689b inset;
            }

            .icon.file.f-na {
                box-shadow: 1.74em -2.1em 0 0 #03689b inset;
            }

            .icon.file.f-na:after {
                border-bottom-color: #2980b9;
            }

            .icon.file.f-doc:after,
            .icon.file.f-docx:after,
            .icon.file.f-psd:after {
                border-bottom-color: #2980b9;
            }

            .icon.file.f-gif,
            .icon.file.f-jpg,
            .icon.file.f-jpeg,
            .icon.file.f-pdf,
            .icon.file.f-png {
                box-shadow: 1.74em -2.1em 0 0 #e15955 inset;
            }

            .icon.file.f-gif:after,
            .icon.file.f-jpg:after,
            .icon.file.f-jpeg:after,
            .icon.file.f-pdf:after,
            .icon.file.f-png:after {
                border-bottom-color: #c6393f;
            }

            .icon.file.f-deb,
            .icon.file.f-dmg,
            .icon.file.f-gz,
            .icon.file.f-rar,
            .icon.file.f-zip,
            .icon.file.f-7z {
                box-shadow: 1.74em -2.1em 0 0 #867c75 inset;
            }

            .icon.file.f-deb:after,
            .icon.file.f-dmg:after,
            .icon.file.f-gz:after,
            .icon.file.f-rar:after,
            .icon.file.f-zip:after,
            .icon.file.f-7z:after {
                border-bottom-color: #685f58;
            }

            .icon.file.f-html,
            .icon.file.f-rtf,
            .icon.file.f-xml,
            .icon.file.f-xhtml {
                box-shadow: 1.74em -2.1em 0 0 #a94bb7 inset;
            }

            .icon.file.f-html:after,
            .icon.file.f-rtf:after,
            .icon.file.f-xml:after,
            .icon.file.f-xhtml:after {
                border-bottom-color: #d65de8;
            }

            .icon.file.f-js {
                box-shadow: 1.74em -2.1em 0 0 #d0c54d inset;
            }

            .icon.file.f-js:after {
                border-bottom-color: #a69f4e;
            }

            .icon.file.f-css,
            .icon.file.f-saas,
            .icon.file.f-scss {
                box-shadow: 1.74em -2.1em 0 0 #44afa6 inset;
            }

            .icon.file.f-css:after,
            .icon.file.f-saas:after,
            .icon.file.f-scss:after {
                border-bottom-color: #30837c;
            }


            /*----------------------------
                The Demo Footer
            -----------------------------*/


            footer {

                width: 770px;
                font: normal 16px Arial, Helvetica, sans-serif;
                padding: 15px 35px;
                position: fixed;
                bottom: 0;
                left: 50%;
                margin-left: -420px;

                background-color: #1f1f1f;
                background-image: linear-gradient(to bottom, #1f1f1f, #101010);

                border-radius: 2px 2px 0 0;
                box-shadow: 0 -1px 4px rgba(0, 0, 0, 0.4);
                z-index: 1;
            }

            footer a.tz {
                font-weight: normal;
                font-size: 16px !important;
                text-decoration: none !important;
                display: block;
                margin-right: 300px;
                text-overflow: ellipsis;
                white-space: nowrap;
                color: #bfbfbf !important;
                z-index: 1;
            }

            footer a.tz:before {
                content: '';
                background: url('http://cdn.tutorialzine.com/misc/enhance/v2_footer_bg.png') no-repeat 0 -53px;
                width: 138px;
                height: 20px;
                display: inline-block;
                position: relative;
                bottom: -3px;
            }

            footer .close {
                position: absolute;
                cursor: pointer;
                width: 8px;
                height: 8px;
                background: url('http://cdn.tutorialzine.com/misc/enhance/v2_footer_bg.png') no-repeat 0 0px;
                top: 10px;
                right: 10px;
                z-index: 3;
            }

            footer #tzine-actions {
                position: absolute;
                top: 8px;
                width: 500px;
                right: 50%;
                margin-right: -650px;
                text-align: right;
                z-index: 2;
            }

            footer #tzine-actions iframe {
                display: inline-block;
                height: 21px;
                width: 95px;
                position: relative;
                float: left;
                margin-top: 11px;
            }

            @media (max-width: 1024px) {
                #bsaHolder, footer {
                    display: none;
                }
            }

            .filter-buttons {
                display: flex;
                margin-bottom: 20px;
            }

            .list-view-button,
            .grid-view-button {
                color: white;
                border: 1px solid white;
                padding: 5px;
                font-size: 14px;
                cursor: pointer;
                border-radius: 3px;
            }

            .list-view-button:hover,
            .grid-view-button:hover {
                background: white;
                color: #0e2439;
            }

            .list-view-button {
                margin-right: 10px;
            }

            @media all and (max-width:450px) {
                .filemanager .breadcrumbs {
                    color: black;
                    margin-left: 20px;
                    font-size: 18px;
                    font-weight: 700;
                    line-height: 35px;
                    position: relative;
                    top: 20px;
                }
                .filemanager .search {
                    position: absolute;
                    padding-right: 30px;
                    cursor: pointer;
                    left: 0;
                    font-size: 17px;
                    color: #ffffff;
                    display: block;
                    width: 250px;
                    height: 40px;
                    top: 42px;
                    margin: 0px;
                }
                .filemanager .data {
                    margin-top: 25px;
                    z-index: -3;
                }
                .filter-buttons {
                    display: flex;
                    margin-bottom: 30px;
                }

            }

            @media only screen and (max-width: 450px) {
                .filemanager .data li .mainfolder{
                    text-align: center;
                }
            }

            .btn-outline-primary:hover {
                color: #fff !important;
                background-color: #1a4d80 !important;
                border-color: #1a4d80 !important;
            }
            .btn-outline-danger:hover {
                color: #fff !important;
                background-color: #a44646 !important;
                border-color: #a44646 !important;
            }

            #custom-tooltip {
                position: absolute;
                display: none;
                background-color: rgba(0, 0, 0, 0.85);
                color: #fff;
                padding: 6px 12px;
                border-radius: 6px;
                font-size: 13px;
                white-space: nowrap;
                box-shadow: 0 2px 8px rgba(0,0,0,0.3);
                z-index: 9999;
                pointer-events: none;
            }
            .ai-btn {
                background: linear-gradient(135deg,#4f46e5,#06b6d4);
                color: white;
                border: none;
                font-weight: 600;
                padding: 8px 18px;
                border-radius: 25px;
                transition: all 0.3s ease;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            }

            .ai-btn i{
                margin-right:6px;
            }

            .ai-btn:hover{
                background: linear-gradient(135deg,#4338ca,#0891b2);
                transform: translateY(-2px);
                box-shadow: 0 8px 18px rgba(0,0,0,0.25);
            }

        </style>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.2.1/themes/default/style.min.css"/>
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="filemanager">

                    <div class="search">
                        <input type="search" id="searchBox" placeholder="Search.."/>
                    </div>
                    <?php $users = Auth::user(); ?>
                    @if($users->hasRole('Dealer'))
                        <div class="filter-buttons">
                            <div class="list-view-button"><a href="{{ route('library.view') }}"><i class="fa fa-bars" aria-hidden="true"></i> List view</a></div>
                            <div class="grid-view-button"><a href="{{ route('library.treegridview') }}"><i class="fa fa-th-large" aria-hidden="true"></i> Grid view</a></div>
                        </div>

                        <!-- Sorting Buttons -->
                        <div class="d-flex justify-content-center mb-3">

                            <button id="asc-sort" class="btn btn-outline-primary mx-2">
                                <i class="fas fa-sort-alpha-up-alt"></i> Sort Ascending
                            </button>

                            <button id="desc-sort" class="btn btn-outline-danger mx-2">
                                <i class="fas fa-sort-alpha-down-alt"></i> Sort Descending
                            </button>

                            @can('ai-assist-search')
                                <button id="ai-assist-search" class="btn mx-2 ai-btn">
                                    <i class="fas fa-robot"></i> AI Assist Search
                                </button>
                            @endcan

                        </div>
                    @endif
                    <div class="breadcrumbs"></div>

                    <ul class="data"></ul>

                    <div class="nothingfound">
                        <div class="nofiles"></div>
                        <span>No files here.</span>
                    </div>

                </div>

            </div>
        </div>
    </div>
    <div id="custom-tooltip" style="display: none;"></div>






    @push('scripts')
        <script src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script>



            document.addEventListener('DOMContentLoaded', function() {
                let searchValue = '';

                // existing search extraction (kept)
                const params = new URLSearchParams(window.location.search);
                if (params.has('search')) searchValue = params.get('search');

                if (!searchValue && window.location.hash) {
                    const hash = window.location.hash.substring(1);
                    const hashParts = hash.split('?');
                    if (hashParts.length > 1) {
                        const hashQuery = new URLSearchParams(hashParts[1]);
                        if (hashQuery.has('search')) searchValue = hashQuery.get('search');
                    }
                }

                if (!searchValue && window.location.hash.startsWith('#search=')) {
                    searchValue = window.location.hash.substring(8);
                }

                searchValue = decodeURIComponent(searchValue || '').trim();

                const input = document.getElementById('searchBox');
                if (input && searchValue) {
                    input.value = searchValue;
                    setTimeout(() => {
                        if (typeof SearchFiles === 'function') {
                            SearchFiles(searchValue);
                        } else {
                            console.warn('⚠️ SearchFiles() function not found.');
                        }
                    }, 300);
                }

                // ➤ NEW: handle #files/full/path
                if (window.location.hash && window.location.hash.startsWith('#files/')) {

                    // remove #files/
                    const raw = decodeURIComponent(window.location.hash.substring(7));

                    // If jsTree exists → expand
                    if (document.querySelector('#jsTree')) {
                        if (typeof ExpandFullPath === 'function') {
                            ExpandFullPath(raw);
                        } else {
                            console.warn('ExpandFullPath not found.');
                        }
                    }
                    else {
                        // LIST/GRID VIEW:
                        // Encode each segment but KEEP "files/".
                        const encoded = raw
                            .split('/')
                            .map(s => encodeURIComponent(s))
                            .join('/');

                        // THIS IS THE FIX → keep "files/"
                        window.location.hash = 'files/' + encoded;
                    }
                }
            });




            var fileList;
            $(function () {




            });

            $(document).ready(function () {
                $('#ai-assist-search').click(function(){
                    window.location.href = "/chat";
                });

                $(document).on('mouseenter', '.tooltip-target', function (e) {
                    const tooltipText = $(this).data('tooltip') || $(this).text();

                    $('#custom-tooltip')
                        .text(tooltipText)
                        .css({
                            top: e.pageY + 12 + 'px',
                            left: e.pageX + 12 + 'px'
                        })
                        .fadeIn(150);
                });

                $(document).on('mousemove', '.tooltip-target', function (e) {
                    $('#custom-tooltip').css({
                        top: e.pageY + 12 + 'px',
                        left: e.pageX + 12 + 'px'
                    });
                });

                $(document).on('mouseleave', '.tooltip-target', function () {
                    $('#custom-tooltip').fadeOut(100);
                });


                var filemanager = $('.filemanager'),
                    breadcrumbs = $('.breadcrumbs'),
                    fileList = filemanager.find('.data');


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });


                $.ajax({
                    type: "POST",
                    url: "{{ route('library.treegridscan') }}",
                    async: false,
                    success: function (data) {

                        var response = [data],
                            currentPath = '',
                            breadcrumbsUrls = [];

                        var folders = [],
                            files = [];
// This event listener monitors changes on the URL. We use it to
                        // capture back/forward navigation in the browser.

                        $(window).on('hashchange', function () {
                            const normalized = normalizeHash();
                            goto(normalized);
                        }).trigger('hashchange');

                        // Hiding and showing the search box

                        filemanager.find('.search').click(function () {

                            var search = $(this);

                            search.find('span').hide();
                            search.find('input[type=search]').show().focus();

                        });

                        // Listening for keyboard input on the search field.
                        // We are using the "input" event which detects cut and paste
                        // in addition to keyboard input.

                        filemanager.find('input').on('input', function (e) {

                            folders = [];
                            files = [];

                            var value = this.value.trim();

                            if (value.length) {

                                filemanager.addClass('searching');

                                // Update the hash on every key stroke
                                window.location.hash = 'search=' + value.trim();

                            } else {

                                filemanager.removeClass('searching');
                                window.location.hash = encodeURIComponent(currentPath);

                            }

                        }).on('keyup', function (e) {

                            // Clicking 'ESC' button triggers focusout and cancels the search

                            var search = $(this);

                            if (e.keyCode == 27) {

                                search.trigger('focusout');

                            }

                        }).focusout(function (e) {

                            // Cancel the search

                            var search = $(this);

                            if (!search.val().trim().length) {

                                window.location.hash = encodeURIComponent(currentPath);
                                search.hide();
                                search.parent().find('span').show();

                            }

                        });

                        // Clicking on folders

                        fileList.on('click', 'li.folders', function (e) {
                            e.preventDefault();

                            var nextDir = $(this).find('a.folders').attr('href');

                            if (filemanager.hasClass('searching')) {

                                // Building the breadcrumbs

                                breadcrumbsUrls = generateBreadcrumbs(nextDir);

                                filemanager.removeClass('searching');
                                filemanager.find('input[type=search]').val('').hide();
                                filemanager.find('span').show();
                            } else {
                                breadcrumbsUrls.push(nextDir);
                            }

                            window.location.hash = encodeURIComponent(nextDir);
                            currentPath = nextDir;
                        });


                        // Clicking on breadcrumbs

                        breadcrumbs.on('click', 'a', function (e) {
                            e.preventDefault();

                            var index = breadcrumbs.find('a').index($(this)),
                                nextDir = breadcrumbsUrls[index];

                            breadcrumbsUrls.length = Number(index);

                            window.location.hash = encodeURIComponent(nextDir);

                        });


                        // Normalize hash: handle both %2F encoded and regular slashes
                        function normalizeHash() {
                            let h = window.location.hash;

                            // If hash starts with "#files%2F", decode it completely
                            if (h.startsWith("#files%2F") || h.startsWith("#files%2f")) {
                                const decoded = decodeURIComponent(h);
                                window.location.hash = decoded; // becomes #files/Tige/Service...
                                return decoded;
                            }

                            // If hash already looks normal (#files/path)
                            return h;
                        }


                        // Navigates to the given hash (path)

                        function goto(hash) {

                            // Normalize hash (decode %2F etc.)
                            hash = decodeURIComponent(hash).slice(1).split('=');

                            if (!hash.length) return;

                            // ------------------------------------------------------
                            // CASE 1 → Search mode (#search=query)
                            // ------------------------------------------------------
                            if (hash[0] === 'search') {

                                filemanager.addClass('searching');
                                const rendered = searchData(response, hash[1].toLowerCase());

                                currentPath = hash[0];
                                render(rendered);
                                return;
                            }

                            // ------------------------------------------------------
                            // CASE 2 → Folder path OR File path
                            // ------------------------------------------------------
                            if (hash[0].trim().length) {

                                let fullPath = hash[0];        // full path as shown in URL (files/.../.../file.ext)
                                let parts = fullPath.split('/');
                                let last = parts[parts.length - 1];

                                // 🔥 REMOVE files/ prefix for DB comparison
                                let dbPath = fullPath.replace(/^files\//, "");

                                // --------------------------------------------------
                                // CASE 2A → FILE (contains extension)
                                // --------------------------------------------------
                                if (last.includes('.')) {

                                    // ⭐ Recursive finder that matches DB paths
                                    function findFileByPath(tree, targetPath) {
                                        for (const item of tree) {

                                            if (item.type === "file" && item.path === targetPath) {
                                                return item;
                                            }

                                            if (item.type === "folder" && item.items) {
                                                const found = findFileByPath(item.items, targetPath);
                                                if (found) return found;
                                            }
                                        }
                                        return null;
                                    }

                                    // Search using DB path (WITHOUT "files/")
                                    const fileData = findFileByPath(response, dbPath);

                                    // Build proper result object
                                    const fileObj = {
                                        folders: [],
                                        files: fileData ? [fileData] : [{
                                            name: last,
                                            path: fullPath,
                                            size: 0,          // ← only happens when file REALLY missing
                                            type: 'file'
                                        }]
                                    };

                                    // Breadcrumbs for folder only
                                    const folderPath = parts.slice(0, -1).join('/');

                                    currentPath = fullPath;
                                    breadcrumbsUrls = generateBreadcrumbs(folderPath);

                                    render(fileObj);
                                    return;
                                }

                                // --------------------------------------------------
                                // CASE 2B → FOLDER PATH
                                // --------------------------------------------------
                                const rendered = searchByPath(fullPath);

                                currentPath = fullPath;
                                breadcrumbsUrls = generateBreadcrumbs(fullPath);
                                render(rendered);
                                return;
                            }

                            // ------------------------------------------------------
                            // CASE 3 → No hash → load root folder
                            // ------------------------------------------------------
                            currentPath = data.path;
                            breadcrumbsUrls.push(data.path);
                            render(searchByPath(data.path));
                        }




                        // Splits a file path and turns it into clickable breadcrumbs

                        function generateBreadcrumbs(nextDir) {
                            var path = nextDir.split('/').slice(0);
                            for (var i = 1; i < path.length; i++) {
                                path[i] = path[i - 1] + '/' + path[i];
                            }
                            return path;
                        }


                        // Locates a file by path

                        function searchByPath(dir) {
                            var path = dir.split('/'),
                                demo = response,
                                flag = 0;

                            for (var i = 0; i < path.length; i++) {
                                for (var j = 0; j < demo.length; j++) {
                                    if (demo[j].name === path[i]) {
                                        flag = 1;
                                        demo = demo[j].items;
                                        break;
                                    }
                                }
                            }

                            demo = flag ? demo : [];
                            console.log(demo);
                            return demo;
                        }


                        // Recursively search through the file tree

                        function searchData(data, searchTerms) {

                            data.forEach(function (d) {
                                if (d.type === 'folder') {

                                    searchData(d.items, searchTerms);

                                    if (d.name.toLowerCase().match(searchTerms)) {
                                        folders.push(d);
                                    }
                                } else if (d.type === 'file') {
                                    if (d.name.toLowerCase().match(searchTerms)) {
                                        files.push(d);
                                    }
                                }
                            });
                            return {folders: folders, files: files};
                        }


                        // Render the HTML for the file manager

                        function render(data) {

                            var scannedFolders = [],
                                scannedFiles = [];

                            if (Array.isArray(data)) {
                                console.log(data);
                                data.forEach(function (d) {

                                    if (d.type === 'folder') {
                                        scannedFolders.push(d);
                                    } else if (d.type === 'file') {
                                        scannedFiles.push(d);
                                    }

                                });

                            } else if (typeof data === 'object') {

                                scannedFolders = data.folders;
                                scannedFiles = data.files;

                            }


                            // Empty the old result and make the new one

                            fileList.empty().hide();

                            if (!scannedFolders.length && !scannedFiles.length) {
                                filemanager.find('.nothingfound').show();
                            } else {
                                filemanager.find('.nothingfound').hide();
                            }

                            if (scannedFolders.length) {

                                scannedFolders.forEach(function (f) {

                                    var itemsLength = f.items.length,
                                        name = escapeHTML(f.name),
                                        icon = '<span class="icon folder"></span>';

                                    if (itemsLength) {
                                        icon = '<span class="icon folder full"></span>';
                                    }

                                    if (itemsLength == 1) {
                                        itemsLength += ' item';
                                    } else if (itemsLength > 1) {
                                        itemsLength += ' items';
                                    } else {
                                        itemsLength = 'Empty';
                                    }

                                    if (name == 'Supra') {


                                        var folder = $('<li class="folders mainfolder"><a href="' + f.path + '" title="' + name + '" class="folders"><image src="{{ url('img/supragrid.jpeg')}}" style="height: 69px;"></a></li>');
                                    } else if (name == 'Moomba') {


                                        var folder = $('<li class="folders mainfolder"><a href="' + f.path + '" title="' +name + '" class="folders"><image src="{{ url('img/moombagrid.jpeg')}}" style="height: 69px;"></a></li>');
                                    } else if (name == 'Tige') {


                                        var folder = $('<li class="folders mainfolder"><a href="' + f.path + '" title="' + name + '" class="folders"><image src="{{ url('img/tigegrid.jpeg')}}" style="height: 69px;"></a></li>');
                                    } else if (name == 'ATX') {


                                        var folder = $('<li class="folders mainfolder"><a href="' + f.path + '" title="' + name + '" class="folders"><image src="{{ url('img/atxgrid.jpeg')}}" style="height: 69px;"></a></li>');
                                    } else if (name == 'Indmar') {


                                        var folder = $('<li class="folders mainfolder"><a href="' + f.path + '" title="' +name + '" class="folders"><image src="{{ url('img/indmargrid.jpeg')}}" style="height: 69px;"></a></li>');
                                    } else if (name == 'Barletta') {


                                        var folder = $('<li class="folders mainfolder"><a href="' + f.path + '" title="' + name + '" class="folders"><image src="{{ url('img/barlettagrid.jpeg')}}" style="height: 69px;"></a></li>');
                                    } else if (name == 'Boatmate') {

                                        var folder = $('<li class="folders mainfolder"><a href="' + f.path + '" title="' + name + '" class="folders"><image src="{{ url('img/boatmategrid.jpeg')}}" style="height: 69px;"></a></li>');
                                    } else if (name == 'PCM') {


                                        var folder = $('<li class="folders mainfolder"><a href="' + f.path + '" title="' + name + '" class="folders"><image src="{{ url('img/pcmgrid.jpeg')}}" style="height: 69px;"></a></li>');
                                    } else {
                                        var tooltipText = name + ' - ' + itemsLength;

                                        var folder = $('<li class="folders">' +
                                            '<a href="' + f.path + '" class="folders tooltip-target" ' +
                                            'data-tooltip="' + tooltipText + '">' +
                                            icon +
                                            '<span class="name">' + name + '</span>' +
                                            '<span class="details">' + itemsLength + '</span>' +
                                            '</a>' +
                                            '</li>');
                                        //var folder = $('<li class="folders"><a href="' + f.path + '" class="folders ">' + icon + '<span class="name tooltip-target">' + name + '</span><span class="details">' + itemsLength + '</span></a></li>');
                                    }


                                    folder.appendTo(fileList);
                                });

                            }

                            if (scannedFiles.length) {

                                scannedFiles.forEach(function (f) {

                                    var fileSize = bytesToSize(f.size),
                                        name = escapeHTML(f.name),
                                        fileType = name.split('.'),
                                        icon = '<span class="icon file"></span>';

                                    fileType = fileType[fileType.length - 1];

                                    if(fileType) {
                                        icon = '<span class="icon file f-' + fileType + '">.' + fileType + '</span>';
                                    }else {
                                        icon = '<span class="icon file f-na">NA</span>';

                                    }
                                    var tooltipText = f.type === 'folder'
                                        ? name + ' - ' + (f.items?.length || 0) + ' items'
                                        : name + ' - ' + fileSize;

                                    var file = $('<li class="files">' +
                                        '<a href="javascript:void(0)" class="files tooltip-target" ' +
                                        'data-tooltip="' + tooltipText + '" id="' + f.path + '">' +
                                        icon +
                                        '<span class="name">' + name + '</span>' +
                                        '<span class="details">' + fileSize + '</span>' +
                                        '</a></li>');

                                    //var file = $('<li class="files"><a href="javascript:void(0)" class="files " id="' + f.path + '" >' + icon + '<span class="name tooltip-target">' + name + '</span> <span class="details">' + fileSize + '</span></a></li>');
                                    file.appendTo(fileList);
                                });

                            }


                            // Generate the breadcrumbs

                            var url = '';

                            if (filemanager.hasClass('searching')) {

                                url = '<span>Search results: </span>';
                                fileList.removeClass('animated');

                            } else {

                                fileList.addClass('animated');

                                breadcrumbsUrls.forEach(function (u, i) {

                                    var name = u.split('/');

                                    if (i !== breadcrumbsUrls.length - 1) {
                                        url += '<a href="' + u + '"><span class="folderName">' + name[name.length - 1] + '</span></a> <span class="arrow">→</span> ';
                                    } else {
                                        url += '<span class="folderName">' + name[name.length - 1] + '</span>';
                                    }

                                });

                            }

                            breadcrumbs.text('').append(url);


                            // Show the generated elements

                            fileList.animate({'display': 'inline-block'});

                        }


                        // This function escapes special html characters in names

                        function escapeHTML(text) {
                            return text.replace(/\&/g, '&amp;').replace(/\</g, '&lt;').replace(/\>/g, '&gt;');
                        }


                        // Convert file sizes from bytes to human readable units

                        function bytesToSize(bytes) {
                            var sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
                            if (bytes == 0) return '0 Bytes';
                            var i = parseInt(Math.floor(Math.log(bytes) / Math.log(1024)));
                            return Math.round(bytes / Math.pow(1024, i), 2) + ' ' + sizes[i];
                        }

                    }
                });




                function getFolderName(li) {
                    // Try span.name first
                    var name = $(li).find('span.name').text().trim();

                    // Fallback to image-based folder name from href
                    if (!name) {
                        name = $(li).find('a.folders').attr('href') || '';
                        name = name.split('/').pop(); // just the last part of path
                    }

                    return name.toLowerCase();
                }

                function sortFileList(order = 'asc') {
                    const items = fileList.children('li.folders').get();

                    items.sort(function (a, b) {
                        const nameA = getFolderName(a);
                        const nameB = getFolderName(b);

                        if (nameA < nameB) return order === 'asc' ? -1 : 1;
                        if (nameA > nameB) return order === 'asc' ? 1 : -1;
                        return 0;
                    });

                    // Append sorted items
                    $.each(items, function (idx, li) {
                        fileList.append(li);
                    });
                }

                //sortFileList('asc');

// Attach buttons
                $('#asc-sort').on('click', function () {
                    sortFileList('asc');
                });

                $('#desc-sort').on('click', function () {
                    sortFileList('desc');
                });


                $(document).on("dblclick", "a.files", function (e) {

                    var id = $(this).attr('id');
                    ShowFiles(id);
                    e.preventDefault();
                });

                $(document).on("click", "a.files", function (e) {

                    e.preventDefault();
                });

            });

            function ShowFiles(node) {

                var filenametoshow = "libraries/shares/" + node;


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "/library/tree/ShowFiles",
                    type: "POST",
                    data: {
                        filenametoshow: filenametoshow,
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        // console.log(res);
                        window.open(res, '_blank');
                    }
                });
            }

        </script>
    @endpush
@endsection
