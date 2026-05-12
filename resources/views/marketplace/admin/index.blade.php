@extends('layouts.app')
@section('title', 'Admin '.($orgsettings->marketplace ?? 'Marketplace').' Dashboard')
@section('content')

    <div class="container inner-main main-admindash">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">Admin {{ $orgsettings->marketplace ?? 'Marketplace' }} Dashboard
                    <!--                    @can('marketplace-admin')
                        <span class="float-right">
                        <a class="btn btn-primary" href="{{ route('library.create') }}">New Library</a>
                    </span>
                    @endcan-->
                </div>
                @can('marketplace-admin')
                    <div class="card-body">
                        <div id="additional">
                            <h6>
                            <span id="filtersCollapseIcon"> Additional Filters
                                    <i class="fa fa-minus"></i></span>
                            </h6>
                        </div>
                        <div class="row" id="advance_filter">
                            <div class="col-md-1"></div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="name"><strong>Country</strong></label>
                                    <select name="filter_country" id="filter_country" class="form-control"
                                            multiple="multiple" required>
                                        <!--                                            <option value="">Select Brands</option>-->
                                        @foreach ($countries as $key => $boat)
                                            <option value="{{$boat->id}}">
                                                {{$boat->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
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
                            <div class="col-md-1">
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
                            <div class="col-md-2">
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

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="name"><strong>Type</strong></label>
                                    <select name="filter_type" id="filter_type" class="form-control" required
                                            multiple="multiple">
                                        <option value="Bowrider">Bowrider</option>
                                        <option value="Pontoon">Pontoon</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1">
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

                            <div class="col-md-1" >

                                <div class="form-group">

                                    <button type="button" name="reset" id="reset" class="btn red-btn" >Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="lay_column">
                            <div class="row">
                                <div class="col-md-4">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="search-panel">
                                            <p><input type="hidden" id="price_range" value="{{$filterprices[0]->fromprice}},{{$filterprices[0]->toprice}}"></p>


                                        </div>
                                    </div></div>

                                <div class="col-md-2">

                                    <div class="form-group">

                                        <button onclick="filterProducts()" class="btn green-btn">Filter
                                        </button>
                                    </div>
                                </div>

                                <div class="col-md-2">

                                    <div class="form-group">
                                        <select name="filter_more" id="filter_more" class="form-control" required>
                                            <option value="0">Sort by: Newest</option>
                                            <option value="1">Price: Low to High</option>
                                            <option value="2">Price: High to Low</option>
                                            <option value="3">Newest Arrivals</option>


                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-1">

                                    <div class="form-group">
                                        <b>DP</b> <input type="checkbox"  value=""  name="dealer_cost" id="dealer_cost">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <section class="marketplace-inner">
                        <div class="container py-5">
                            <div class="row" id="searchresults">

                                    <?php $j = 1 ?>
                                @foreach($marketplaceboats as  $value => $option)
                                    <div class="col-md-6 col-lg-4 mb-4 mb-lg-0" id="marketplace-box">
                                        <div class="card">
                                            <div class="d-flex justify-content-between p-3">
                                                <p class="lead mb-0">{{$option->mfg}} {{$option->year}}  {{$option->model}} @if($option->verified == 1) <span class="verifiedlabel">Verified</span> @endif</p>
                                            </div>


                                            <!--slider-->
                                            <div id="demo{{$j}}" class="carousel slide" data-ride="carousel">

                                                <!-- Indicators -->
                                                <ul class="carousel-indicators">
                                                        <?php $imagecount = count($option->image); if ($imagecount > 0){
                                                    for ($k = 0;
                                                         $k < $imagecount;
                                                         $k++){ ?>
                                                    <li data-target="#demo{{$j}}" data-slide-to=""
                                                        class="<?php  if($k==0){ ?>active<?php } ?>"></li>

                                                    <?php }
                                                    } ?>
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
                                                    <h5 class="mb-0">Order ID</h5>
                                                    <h5 class="text-dark mb-0"><a href="/admindashboard/{{$option->order_id}}/edit" target="_blank" > BO{{$option->order_id}}</a></h5>
                                                </div>
                                                <div class="d-flex justify-content-between mb-3  marketplace-text">
                                                    <h5 class="mb-0">User</h5>
                                                    <h5 class="text-dark mb-0"><a href="/users/{{$option->user_id}}/edit?page=dealer" target="_blank" >{{$option->username}}</a></h5>
                                                </div>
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
                                                    <h5 class="mb-0">Country</h5>
                                                    <h5 class="text-dark mb-0">{{$option->country}}</h5>
                                                </div>

                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">{{ $orgsettings->marketplace ?? 'Marketplace' }} Price</h5>
                                                    <h5 class="text-dark mb-0">${{number_format((float)$option->market_retailprice,2,'.',',')}}</h5>
                                                </div>
                                                <div id="dealer_priceshow" class="d-flex justify-content-between mb-3 marketplace-text" style="display: none !important;">
                                                    <h5 class="mb-0">Dealer Price</h5>
                                                    <h5 class="text-dark mb-0">${{number_format((float)$option->market_price,2,'.',',')}}</h5>
                                                </div>

                                                <div class="d-flex justify-content-between mb-3 marketplace-text">
                                                    <h5 class="mb-0">Eligible Customer</h5>
                                                    <h5 data-item-id="<?php foreach($option->allcustomers as $cutomers){?>{{$cutomers->id}},<?php } ?>" class="text-dark mb-0" id="eligible_customers">({{count($option->allcustomers)}}){{--<?php foreach($option->allcustomers as $cutomers){?><a href="/customer/{{$cutomers->id}}/edit" >{{$cutomers->firstname}} {{$cutomers->lastname}}</a> ,  <?php } ?>--}}</h5>
                                                </div>


                                                <div class="d-flex justify-content-between mb-3">
                                                    <a type="button" href="/marketplaceadmin/{{$option->order_id}}"
                                                       class="btn btn-success green-btn">View more
                                                    </a>


                                                    <a data-item-id="{{$option->order_id}}" type="button"
                                                       class="btn btn-success green-btn"
                                                       id="interested"> Interested ({{$option->interested}})
                                                    </a>


                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        <?php $j++; ?>
                                @endforeach

                            </div>
                        </div>
                    </section>
                @endcan
            </div>
        </div>
    </div>
    <div id="overlay">
        <div class="cv-spinner">
            <span class="spinner"></span>
        </div>
    </div>


    <!-- Attachment Modal -->
    <div class="modal fade" id="show-image-modal" tabindex="-1" role="dialog" aria-labelledby="show-image-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="show-image-modal-label">Intrested Users</h5>
                    <button  type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="card text-white marketplace-pop mb-0 white-bg">
                    <div class="card-body">


                        <div id="attachment"></div>


                    </div>
                </div>


                <div class="modal-footer">
                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>


    <!-- Attachment Modal -->
    <div class="modal fade" id="show-customer-modal" tabindex="-1" role="dialog" aria-labelledby="show-customer-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="show-image-modal-label">Eligible Customers</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="card text-white bg-dark mb-0 white-bg">
                    <div class="card-body">


                        <div id="customersdata"></div>


                    </div>
                </div>


                <div class="modal-footer">
                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <link rel="stylesheet" type="text/css"
          href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>
    <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
    <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/range.css') }}">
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
                var country = $('#filter_country').val();

                $.ajax({

                    url: "{{url('MarkeplaceAdmin/Search')}}",
                    type: "POST",
                    data: {
                        country: country,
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
                    format: '$%s ',
                    width: 400,
                    showLabels: true,
                    isRange : true
                });
            });

            function SearchMarkeplace(country = '', brand = '', year = '', model = '', type = '', seating = '',price_range = '',filter_option='') {


                $.ajax({

                    url: "{{url('MarkeplaceAdmin/Search')}}",
                    type: "POST",
                    data: {
                        country: country,
                        brand: brand,
                        year: year,
                        model: model,
                        type: type,
                        seating: seating,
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

                $('#filter_country').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Country",
                    width: "resolve",
                }).on('change', function (e) {

                    // var mfg= $(this).val();

                    var country = $('#filter_country').val();
                    var brand = $('#filter_mfg').val();
                    var year = $('#filter_year').val();
                    var model = $('#filter_model').val();
                    var type = $('#filter_type').val();
                    var seating = $('#filter_seating').val();
                    var price_range = $('#price_range').val();
                    var filter_option = $('#filter_more').val();
                    SearchMarkeplace(country, brand, year, model, type, seating,price_range,filter_option);

                });
                $('#filter_mfg').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Brand",
                    width: "resolve",
                }).on('change', function (e) {

                    // var mfg= $(this).val();

                    var country = $('#filter_country').val();
                    var brand = $('#filter_mfg').val();
                    var year = $('#filter_year').val();
                    var model = $('#filter_model').val();
                    var type = $('#filter_type').val();
                    var seating = $('#filter_seating').val();
                    var price_range = $('#price_range').val();
                    var filter_option = $('#filter_more').val();
                    SearchMarkeplace(country, brand, year, model, type, seating,price_range,filter_option);

                });
                $('#filter_year').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Year",
                    width: "resolve",
                }).on('change', function (e) {

                    var country = $('#filter_country').val();
                    var brand = $('#filter_mfg').val();
                    var year = $('#filter_year').val();
                    var model = $('#filter_model').val();
                    var type = $('#filter_type').val();
                    var seating = $('#filter_seating').val();
                    var price_range = $('#price_range').val();
                    var filter_option = $('#filter_more').val();
                    SearchMarkeplace(country, brand, year, model, type, seating,price_range,filter_option);
                });
                $('#filter_model').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Model",
                    width: "resolve",
                }).on('change', function (e) {


                    var country = $('#filter_country').val();
                    var brand = $('#filter_mfg').val();
                    var year = $('#filter_year').val();
                    var model = $('#filter_model').val();
                    var type = $('#filter_type').val();
                    var seating = $('#filter_seating').val();
                    var price_range = $('#price_range').val();
                    var filter_option = $('#filter_more').val();
                    SearchMarkeplace(country, brand, year, model, type, seating,price_range,filter_option);

                });
                $('#filter_type').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Type",
                    width: "resolve",
                }).on('change', function (e) {


                    var country = $('#filter_country').val();
                    var brand = $('#filter_mfg').val();
                    var year = $('#filter_year').val();
                    var model = $('#filter_model').val();
                    var type = $('#filter_type').val();
                    var seating = $('#filter_seating').val();
                    var price_range = $('#price_range').val();
                    var filter_option = $('#filter_more').val();
                    SearchMarkeplace(country, brand, year, model, type, seating,price_range,filter_option);

                });

                $('#filter_seating').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Seating",
                    width: "resolve",
                }).on('change', function (e) {


                    var country = $('#filter_country').val();
                    var brand = $('#filter_mfg').val();
                    var year = $('#filter_year').val();
                    var model = $('#filter_model').val();
                    var type = $('#filter_type').val();
                    var seating = $('#filter_seating').val();
                    var price_range = $('#price_range').val();
                    var filter_option = $('#filter_more').val();

                    SearchMarkeplace(country, brand, year, model, type, seating,price_range,filter_option);

                });

                $('#filter_more').select2({
                    multiple: false,
                    closeOnSelect: true,
                    placeholder: "Sort by: Newest",
                    width: "resolve",
                }).on('change', function (e) {


                    var country = $('#filter_country').val();
                    var brand = $('#filter_mfg').val();
                    var year = $('#filter_year').val();
                    var model = $('#filter_model').val();
                    var type = $('#filter_type').val();
                    var seating = $('#filter_seating').val();
                    var price_range = $('#price_range').val();
                    var filter_option = $('#filter_more').val();

                    SearchMarkeplace(country, brand, year, model, type, seating,price_range,filter_option);

                });

                $('#reset').click(function () {
                    $('#filter_country').val(null).trigger("change");
                    $('#filter_mfg').val(null).trigger("change");
                    $('#filter_year').val(null).trigger("change");
                    $('#filter_model').val(null).trigger("change");
                    $('#filter_type').val(null).trigger("change");
                    $('#filter_seating').val(null).trigger("change");
                    $('#price_range').val(null).trigger("change");
                    $('#filter_more').val(null).trigger("change");

                    location.reload(true);
                });


                $('#show-image-modal').on('hide.bs.modal', function () {
                    $('#attachment').html('');
                })

                $(document).on('click', "#interested", function (e) {

                    var order_id = $(this).data('item-id');
                    $.ajax({
                        url: "{{url('/marketplaceadmin/interested')}}",
                        type: "POST",
                        data: {
                            order_id: order_id,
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

                            var options = {
                                'backdrop': 'static'
                            };
                            $('#attachment').html(res);
                            $('#show-image-modal').modal(options)
                        }
                    });

                    e.preventDefault();
                })





            })

            $('#show-customer-modal').on('hide.bs.modal', function () {
                $('#customersdata').html('');
            })
            $(document).on('click', "#eligible_customers", function (e) {

                var customers = $(this).data('item-id');

                $.ajax({
                    url: "{{url('/marketplaceadmin/eligiblecustomers')}}",
                    type: "POST",
                    data: {
                        customers: customers,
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

                        var options = {
                            'backdrop': 'static'
                        };


                        $('#customersdata').html(res);
                        $('#show-customer-modal').modal(options)
                        e.preventDefault();
                    }
                });

            })

        </script>

    @endpush
@endsection
