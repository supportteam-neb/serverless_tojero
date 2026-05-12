@extends('layouts.app')
@section('title', ($orgsettings->marketplace ?? 'Marketplace').' Dashboard')
@section('content')

    <style>
        #marketplace-box {
        }

        #marketplace-box .lead {
            background: transparent;
            color: #000;
            font-size: 22px;
            font-weight: 700;
            text-align: center;
            border: none !important;
        }

        #marketplace-box .card img {
            text-align: center;
            margin: 0 auto;
            height: 300px;
            display: flex;
        }

        #marketplace-box .card {
            border-radius: 0px !important;
            margin-bottom: 20px !important;
        }

        #marketplace-box .card-body {
            padding: 20px 30px;
        }

        #marketplace-box .marketplace-text:nth-child(2n+1) {
            background: #ccc;
            padding: 10px 0;
        }
        .d-flex.justify-content-between.mb-3.marketplace-text h5 {
            font-size: 17px;
            color: #000 !important;
            padding: 0px 15px;
        }
        .container.boat-faq {
            margin-top: -31px;
        }
        .gallery .swiper-pagination {
            margin-top: 58px;
            position: relative;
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
        #advance_filter textarea {
            border: none !important;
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

        .carousel-control-next-icon::before {
            content: "\f35a" !important;
            position: absolute;
            font-size: 31px !important;
            font-family: "Font Awesome 5 Free" !important;
            color: #ebedee !important;
            opacity: 10 !important;
            text-shadow: 0 1px 1px rgba(0,0,0,.6);
            left: -10px;
        }

        .carousel-control-prev-icon::before {
            content: "\f359" !important;
            position: absolute;
            font-size: 31px !important;
            font-family: "Font Awesome 5 Free" !important;
            color: #ebedee !important;
            opacity: 10 !important;
            text-shadow: 0 1px 1px rgba(0,0,0,.6);
            left: -10px;
        }

        .carousel-control-prev-icon {
            position: relative;
            background-image: none !important;
        }
        .carousel-control-next-icon {
            position: relative;
            background-image: none !important;
        }

        #advance_filter .btn.btn-outline-primary {
            color: #fff;
            background: #46a546 !important;
            border: 1px solid #46a546 !important;
        }
        .theme-green .back-bar .selected-bar {
            border-radius: 2px;
            background-color: #fff !important;
            background-image: linear-gradient(to bottom, #46a546, #46a546) !important;
        }
        .search-panel {
            margin-top: 10px !important;
        }
        #marketplace-box {
            position: relative;
        }
        .d-flex .verifiedlabel {
            position: relative;
        }

        .d-flex .verifiedlabel {
            content: "Verified";
            position: absolute;
            top: 16px;
            right: 0px;
            font-family: Nunito, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            z-index: 9999;
            background: #46a546 !important;
            color: #fff !important;
            height: 38px;
            width: 103px;
            line-height: 23px;
            text-align: center;
            border-radius: 50px 0px 0px 50px !important;
            font-size: 16px;
            font-weight: normal;
            padding: 8px 0px;
        }
        .slider-container {
            border: 1px solid #fff !important;
        }

        .slider-container.theme-green {
            width: 100% !important;
        }
        .slider-container .back-bar .pointer-label {
            top: -25px;
        }
        @media only screen and (max-width: 750px) {

            #advance_filter .col-md-2 {
                height: auto !important;
                line-height: inherit !important;
            }
            .slider-container.theme-green {
                width: 100% !important;
            }
            .search-panel {
                margin-top: 0px !important;
            }
            #marketplace-box .lead {
                background: transparent;
                color: #000;
                font-size: 15px;
                font-weight: 700;
                text-align: center;
                border: none !important;

            }
            #marketplace-box::before {
                top: -17px;
            }
            #advance_filter .col-md-4 {
                height: 30px !important;
            }
        }
        @media only screen and (max-width: 450px){
            .search-panel {
                margin-top: 25px !important;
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
                <div class="card-header">{{ $orgsettings->marketplace ?? 'Marketplace' }} Dashboard
                    <!--                    @can('marketplace-boat')
                        <span class="float-right">
                        <a class="btn btn-primary" href="{{ route('library.create') }}">New Library</a>
                    </span>
                    @endcan-->
                </div>
                <div class="card-body">
                    <div style="float: right;cursor: pointer;" id="additional">
                        <h6>
                            <span id="filtersCollapseIcon"> Additional Filters
                                    <i class="fa fa-minus"></i></span>
                        </h6>
                    </div>
                    <div class="row" id="advance_filter">
                        <div class="col-md-1"></div>
                        <div class="col-md-2" style="display: inline;">
                            <div class="form-group">
                                <label for="name"><strong>Brand</strong></label>
                                <select name="filter_mfg" id="filter_mfg" class="form-control"
                                        multiple="multiple" required>
                                    <!--                                            <option value="">Select Brands</option>-->
                                    @foreach ($boats as $key => $boat)
                                        <option value="{{$boat->name}}">
                                            {{$boat->name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2" style="display: inline;">
                            <div class="form-group">
                                <label for="name"><strong>Year</strong></label>
                                <select name="filter_year" id="filter_year" class="form-control"
                                        multiple="multiple" required>
                                    <!--                                            <option value="">Select Year</option>-->
                                    @foreach ($years as $key => $year)
                                        <option value="{{$year->year}}">
                                            {{$year->year}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2" style="display: inline;border: none !important;height: 24px;">
                            <div class="form-group">
                                <label for="name"><strong>Model</strong></label>
                                <select name="filter_model" id="filter_model" class="form-control" required
                                        multiple="multiple">
                                    <!--                                            <option value="">Select Model</option>-->
                                    @foreach ($models as $key => $model)
                                        <option value="{{$model->name}}">
                                            {{$model->name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" style="display: inline;border: none !important;height: 24px;">
                            <div class="form-group">
                                <label for="name"><strong>Type</strong></label>
                                <select name="filter_type" id="filter_type" class="form-control" required
                                        multiple="multiple">
                                    <option value="Bowrider">Bowrider</option>
                                    <option value="Pontoon">Pontoon</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2" style="display: inline;border: none !important;height: 24px;">
                            <div class="form-group">
                                <label for="name"><strong>Seating</strong></label>
                                <select name="filter_seating" id="filter_seating" class="form-control" required
                                        multiple="multiple">
                                    @foreach ($seatings as $key => $seating)
                                        <option value="{{$seating->seating}}">
                                            {{$seating->seating}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1" style="display: inline;height: 96px;line-height: 86px">

                            <div class="form-group">

                                <button type="button" name="reset" id="reset" class="btn red-btn"
                                        style="background: #a44646 !important; border-color: #a44646 !important;">Reset
                                </button>
                            </div>
                        </div>


                        <div class='col-sm-12 row'>
                            <div class="col-md-3"
                                 style="display: inline;height: 70px;line-height: 96px;text-align: center;">
                            </div>
                            <div class="col-md-3"
                                 style="display: inline;height: 70px;line-height: 96px;text-align: center;">
                                <div class="form-group">
                                    <div class="search-panel">
                                        <p><input type="hidden" id="price_range"
                                                  value="{{$filterprices[0]->fromprice}},{{$filterprices[0]->toprice}}">
                                        </p>

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2" style="display: inline;">

                                <div class="form-group">

                                    <button onclick="filterProducts()" class="btn btn-outline-primary green-btn">
                                        Filter
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-2" style="display: inline;">

                                <div class="form-group">
                                    <select name="filter_more" id="filter_more" class="form-control" required>
                                        <option value="0">Sort by: Newest</option>
                                        <option value="1">Price: Low to High</option>
                                        <option value="2">Price: High to Low</option>
                                        <option value="3">Newest Arrivals</option>


                                    </select>
                                </div>
                            </div>


                            <div class="col-md-1" style="display: inline;">

                                <div class="form-group" style="display: inline;">
                                    <b>DP</b> <input type="checkbox"  value=""  name="dealer_cost" id="dealer_cost">
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
                <section style="background-color: #eee;">
                    <div class="container py-5">
                        <div class="row" id="searchresults">

                                <?php $j = 1 ?>
                            @foreach($marketplaceboats as  $value => $option)
                                <div class="col-md-6 col-lg-4 mb-4 mb-lg-0" id="marketplace-box">
                                    <div class="card">


                                        <div class="d-flex justify-content-between p-3">


                                            <p class="lead mb-0">{{$option->mfg}} {{$option->year}}  {{$option->model}}  @if($option->verified == 1) <span class="verifiedlabel">Verified</span> @endif</p>
                                        </div>


                                        <!--slider-->
                                        <div id="demo{{$j}}" class="carousel slide" data-ride="carousel">

                                            <!-- Indicators -->
                                            <ul class="carousel-indicators">
                                                    <?php $imagecount =  count($option->image); if($imagecount > 0){  for ($k=0;$k<$imagecount;$k++){?>
                                                <li data-target="#demo{{$j}}" data-slide-to="" class="<?php  if($k==0){ ?>active<?php } ?>"></li>

                                                <?php } } ?>
                                            </ul>
                                            <div class="carousel-inner">
                                                    <?php $i = 1; ?>
                                                @foreach($option->image as  $img)

                                                    <!-- The slideshow -->

                                                    <div class="carousel-item <?php  if($i==1){ ?>active<?php } ?>">
                                                        <img src="{{$img}}">
                                                    </div>
                                                        <?php $i++; ?>
                                                @endforeach

                                            </div>
                                            <!-- Left and right controls -->
                                            <a class="carousel-control-prev" href="#demo{{$j}}" data-slide="prev">
                                                <span class="carousel-control-prev-icon"></span>
                                            </a>
                                            <a class="carousel-control-next" href="#demo{{$j}}" data-slide="next">
                                                <span class="carousel-control-next-icon"></span>
                                            </a>
                                        </div>

                                        <!--slider-->


                                        <div class="card-body">

                                            <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                <h5 class="mb-0">Type</h5>
                                                <h5 class="text-dark mb-0">{{$option->type}}</h5>
                                            </div>

                                            <div class="d-flex justify-content-between mb-3  marketplace-text">
                                                <h5 class="mb-0">Engine</h5>
                                                <h5 class="text-dark mb-0">{{$option->engine}}</h5>
                                            </div>

                                            <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                <h5 class="mb-0">Color</h5>
                                                <h5 class="text-dark mb-0">{{$option->color}}</h5>
                                            </div>

                                            <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                <h5 class="mb-0">Seating</h5>
                                                <h5 class="text-dark mb-0">{{$option->seating}}</h5>
                                            </div>

                                            <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                <h5 class="mb-0">Price</h5>
                                                <h5 class="text-dark mb-0">${{number_format((float)$option->market_retailprice,2,'.',',')}}</h5>
                                            </div>

                                            <div id="dealer_priceshow" class="d-flex justify-content-between mb-3 marketplace-text" style="display: none !important;">
                                                <h5 class="mb-0">Dealer Price</h5>
                                                <h5 class="text-dark mb-0">${{number_format((float)$option->market_price,2,'.',',')}}</h5>
                                            </div>

                                            <div class="d-flex justify-content-between mb-3">
                                                <a type="button" href="/marketplace/{{$option->order_id}}" class="btn btn-success green-btn">View more
                                                </a>
                                                    <?php if ( !in_array($option->user_id, $userids)){ ?>

                                                @can('marketplace-boat-interest')

                                                        <?php if ( in_array($option->order_id, $marketplaceinterests)){ ?>
                                                    <button type="button" class="btn btn-danger red-btn"
                                                            id="notinterested" value="{{$option->order_id}}">Not Interested
                                                    </button>
                                                    <?php } else { ?>

                                                    <button type="button" class="btn btn-success green-btn"
                                                            id="interested" value="{{$option->order_id}}">I am Interested
                                                    </button>
                                                    <?php }  ?>
                                                @endcan
                                                    <?php } ?>

                                                    <?php if (in_array($option->user_id, $userids)){ ?>


                                                <a href="/product-orders/{{$option->order_id}}/?target=marketplace"   id="editmarket" value="{{$option->order_id}}"><i class="fas fa-edit"></i>
                                                </a>
                                                <?php } ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    <?php $j++; ?>
                            @endforeach

                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <div id="overlay">
        <div class="cv-spinner">
            <span class="spinner"></span>
        </div>
    </div>

    <link rel="stylesheet" type="text/css"
          href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>
    <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/range.css') }}">
    <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
    @push('scripts')
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/range.js') }}"></script>
        <script>

            function filterProducts() {
                var price_range = $('#price_range').val();
                var brand =  $('#filter_mfg').val();
                var year =  $('#filter_year').val();
                var model =  $('#filter_model').val();
                var type =  $('#filter_type').val();
                var seating =  $('#filter_seating').val();

                $.ajax({

                    url: "{{url('Markeplace/Search')}}",
                    type: "POST",
                    data: {
                        brand: brand,
                        year:year,
                        model:model,
                        type:type,
                        seating:seating,
                        price_range:price_range,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'html',
                    beforeSend: function () {
                        $("#overlay").fadeIn();
                    },
                    complete: function () {
                        $("#overlay").fadeOut();
                    },
                    success: function (res) {

                        // alert(res);
                        $('#searchresults').html(res);

                    }
                });
           /*     $.ajax({
                    type: 'POST',
                    url: 'fetchProducts.php',
                    data:'price_range='+price_range,
                    beforeSend: function () {
                        $('.wrapper').css("opacity", ".5");
                    },
                    success: function (html) {
                        $('#productContainer').html(html);
                        $('.wrapper').css("opacity", "");
                    }
                });*/
            }

            $(function(){
                $('#price_range').jRange({
                    from: {{$filterprices[0]->fromprice == "" ? 0 : $filterprices[0]->fromprice}},
                    to: {{$filterprices[0]->toprice == "" ? 0 : $filterprices[0]->toprice}},
                    step: 50,
                    format: '$%s',
                    width: 400,
                    showLabels: true,
                    isRange : true
                });
            });

           function SearchMarkeplace(brand='',year='',model='',type='',seating='',price_range = '',filter_option=''){


               $.ajax({

                   url: "{{url('Markeplace/Search')}}",
                   type: "POST",
                   data: {
                       brand: brand,
                       year:year,
                       model:model,
                       type:type,
                       seating:seating,
                       price_range:price_range,
                       filter_option:filter_option,
                       _token: '{{csrf_token()}}',
                   },
                   dataType: 'html',
                   beforeSend: function () {
                       $("#overlay").fadeIn();
                   },
                   complete: function () {
                       $("#overlay").fadeOut();
                   },
                   success: function (res) {

                      // alert(res);
                       $('#searchresults').html(res);

                   }
               });



            }
        $(document).ready(function () {


            $(document).on('change', "#dealer_cost", function () {
                var isChecked = $("#dealer_cost").is(":checked");
                if (isChecked) {

                    var allElements = document.querySelectorAll('[id="dealer_priceshow"]');

                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.cssText = 'display: !important';
                    }
                   //  $("#dealer_priceshow").css({"display": "block"});
                    //$('#dealer_priceshow').attr('style', 'display: block !important');
                } else {

                    var allElements = document.querySelectorAll('[id="dealer_priceshow"]');

                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.cssText = 'display:none !important';
                    }
                    //$('#dealer_priceshow').attr('style', 'display: none !important');

                }

            })

            $('#filtersCollapseIcon').on('click', function () {
                $("i", this).toggleClass("fa-plus");
            });
            $('#additional').on('click', function () {
                $('#advance_filter').toggle();
                $('#lay_column').toggle();
                $('#editable_filter').toggle();
                $('#editable_length').toggle();
                $('#hide_filter').toggle();
            });



          //  $('a[data-toggle="tab"]').on("shown.bs.tab", function (e) {
         //       var id = $(e.target).attr("href");
                var id = "#marketplacemedia";
                localStorage.setItem('selectedTabMarket', id)
         //   });




            $('#filter_mfg').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Brand",
                width: "resolve",
            }).on('change', function (e) {

               // var mfg= $(this).val();

                var brand =  $('#filter_mfg').val();
                var year =  $('#filter_year').val();
                var model =  $('#filter_model').val();
                var type =  $('#filter_type').val();
                var seating =  $('#filter_seating').val();
                var price_range = $('#price_range').val();
                var filter_option = $('#filter_more option:selected').val();
                SearchMarkeplace(brand,year,model,type,seating,price_range,filter_option);

            });
            $('#filter_year').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Year",
                width: "resolve",
            }).on('change', function (e) {

                var brand =  $('#filter_mfg').val();
                var year =  $('#filter_year').val();
                var model =  $('#filter_model').val();
                var type =  $('#filter_type').val();
                var seating =  $('#filter_seating').val();
                var price_range = $('#price_range').val();
                var filter_option = $('#filter_more').val();
                SearchMarkeplace(brand,year,model,type,seating,price_range,filter_option);
            });
            $('#filter_model').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Model",
                width: "resolve",
            }).on('change', function (e) {

                var brand =  $('#filter_mfg').val();
                var year =  $('#filter_year').val();
                var model =  $('#filter_model').val();
                var type =  $('#filter_type').val();
                var seating =  $('#filter_seating').val();
                var price_range = $('#price_range').val();
                var filter_option = $('#filter_more').val();
                SearchMarkeplace(brand,year,model,type,seating,price_range,filter_option);

            });
            $('#filter_type').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Type",
                width: "resolve",
            }).on('change', function (e) {

                var brand =  $('#filter_mfg').val();
                var year =  $('#filter_year').val();
                var model =  $('#filter_model').val();
                var type =  $('#filter_type').val();
                var seating =  $('#filter_seating').val();
                var price_range = $('#price_range').val();
                var filter_option = $('#filter_more').val();
                SearchMarkeplace(brand,year,model,type,seating,price_range,filter_option);

            });

            $('#filter_seating').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Seating",
                width: "resolve",
            }).on('change', function (e) {

                var brand =  $('#filter_mfg').val();
                var year =  $('#filter_year').val();
                var model =  $('#filter_model').val();
                var type =  $('#filter_type').val();
                var seating =  $('#filter_seating').val();
                var price_range = $('#price_range').val();
                var filter_option = $('#filter_more').val();
                SearchMarkeplace(brand,year,model,type,seating,price_range,filter_option);

            });

            $('#filter_more').select2({
                multiple: false,
                closeOnSelect: true,
                placeholder: "Sort by: Newest",
                width: "resolve",
            }).on('change', function (e) {


                var brand = $('#filter_mfg').val();
                var year = $('#filter_year').val();
                var model = $('#filter_model').val();
                var type = $('#filter_type').val();
                var seating = $('#filter_seating').val();
                var price_range = $('#price_range').val();
                var filter_option = $('#filter_more option:selected').val();

                SearchMarkeplace(brand, year, model, type, seating,price_range,filter_option);

            });

            $('#reset').click(function () {
                $('#filter_mfg').val(null).trigger("change");
                $('#filter_year').val(null).trigger("change");
                $('#filter_model').val(null).trigger("change");
                $('#filter_type').val(null).trigger("change");
                $('#filter_seating').val(null).trigger("change");
                $('#price_range').val(null).trigger("change");
                $('#filter_more').val(null).trigger("change");

                location.reload(true);
            });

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
