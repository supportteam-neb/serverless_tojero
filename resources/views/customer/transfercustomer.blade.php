@extends('layouts.app')
@section('title', 'Transfer Boat to Customer')
@section('content')
    <div class="container edit-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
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
                    background-color: #46a546 !important;
                    border-color: #46a546 !important;
                    position: absolute;
                    float: right;
                    margin: -9px auto;
                    font-size: 14px;

                }

                .back_button {
                    color: #fff;
                    /*background-color: #4e73df !important;
                    border-color: #4e73df !important;*/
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
            </style>
            <div class="card">
                <div class="card-header">

    <span class="float-right">
                    <a class="btn green-btn" href="{{ route('customer.home') }}">Customers</a>
                </span>
                </div>
                <div class="card-body">

                            <div id="products">


                            </div>
                            <div class="row">
                                <div class="col-xl-8 col-lg-8">
                                    <div id="products-add">
                                        <p>
                                            Enter the Hull SN, then press the "Search" button to see if the boat is already in HullPlan.
                                            {{-- If the product is not found, you will be directed to the next page where you can select the Make, Year, and Model.--}}</p>
                                        <div class="form-group disabled-hull">

                                            <strong>Hull SN:</strong>
                                            <select id="hull_id" class="form-control" name=""></select>
                                        </div>
                                        <button type="button" class="btn green-btn" id="next-btn">Next
                                        </button>
                                    </div>
                                </div>

                            </div>

                            <div class="row" style="margin-top:20px;">

                                <div class="col-xl-8 col-lg-8">

                                    <div id="hulldetails"></div>
                                </div>


                            </div>


                            <div class="row" style="margin-top:20px;">

                                <div class="col-xl-8 col-lg-8">

                                    <div id="productdetails"></div>
                                </div>


                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    @push('style')
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
        <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
    @endpush


    @push('scripts')
        <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>

        <script>

            $('#hull_id').select2({
                ajax: {
                    url: '/customerapi/search-product-hull-id',
                    type: "post",
                    dataType: 'json',
                    delay: 250,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function (params) {
                        return {
                            searchTerm: params.term // search term
                        };
                    },
                    processResults: function (response) {

                        return {
                            results: response
                        };

                    },
                    cache: true
                }
            });


            $('#next-btn').on('click', function () {

                $(this).remove();
                $('#loading').show();

                $('#hull_id').attr('disabled', 'disabled');


                let prepare_hull_id = $('#hull_id').val();
                let hull_text = $('#hull_id').text();

                $.ajax({
                    type: 'POST',
                    url: '/customerapi/search-hull-order',
                    data: {
                        hull_id: prepare_hull_id,
                        hull_text: hull_text,

                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (result) {


                        $('#hulldetails').html(result);
                    }
                });
            });

            $('#schedule-tab').on('click', function () {

            })

            $(document).ready(function () {



                $('#hulldetails').on('click', '#product-transfer', function () {

                    var customer_id = $('#customer').val();
                    var oldcustomer_id = $('#custid').val();

                    if (customer_id == "") {

                        alert("Please select a Customer");
                        $('#customer').focus();
                        return false;
                    }

                    var hull_id = $('#hull_id').val();

                    $.ajax({
                        type: 'POST',
                        url: '/customerapi/search-product-order',
                        data: {
                            hull_id: hull_id,
                            customer_id: customer_id,
                            oldcustomer_id:oldcustomer_id,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {

                            $('#transfer-button').css('display', 'none');
                            $('#productdetails').html('<table id="Table3" cellspacing="0" cellpadding="0" width="100%" border="0" style="padding-left: 100px;padding-right: 100px;"><tbody><tr><td colspan="2"><span id="cDDPTCCW_lFin" style="font-weight:bold;">Please verify the below information.<br>Once you complete this wizard, the product will be available for you to edit in theProduct Editor, where you can add options, change the product status, etc...</span><br><br></td></tr><tr><td valign="top"></table>  {!! Form::open(array('route' => 'customer.transferproductscustomer','method'=>'POST')) !!}<div class="row"><div class="col-sm-4"><div class="form-group"><label for="mfg"><strong>Make:</strong></label><input type="text" class="form-control" id="mfg" required name="mfg"  value="' + result.mfg + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="year"><strong>Year:</strong></label><input type="text"  class="form-control" id="year" required name="year"  value="' + result.year + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="model"><strong>Model:</strong></label><input type="text"  class="form-control" id="model" required name="model"  value="' + result.model + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="hull_id"><strong>Unique ID:</strong></label><input type="text"  class="form-control" id="hull_id" required name="hull_id"  value="' + result.hull_id + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="customer"><strong>Customer:</strong></label><input type="text"  class="form-control" id="customer" required name="customer"  value="' + result.firstname + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="mfg_status"><strong>Mfg product status:</strong></label><input type="text"  class="form-control" id="mfg_status" required name="mfg_status"  value="' + result.mfg_status + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="product_status"><strong>Dealer product status:	</strong></label><input type="text"  class="form-control" id="product_status" required name="product_status"  value="Owned" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_deliver"><strong>Date Delivered:	</strong></label><input type="text"  class="form-control" id="date_deliver" required name="date_deliver"  value="' + result.date_delivered + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_owned"><strong>Date Owned:	</strong></label><input type="date"  class="form-control" id="date_owned"  name="date_owned" required  value="" max="<?php echo date("Y-m-d"); ?>" /></div></div> <button type="submit" class="btn green-btn" id="products_add">Submit</button> <button type="button" class="btn red-btn" id="products_cancel" style="margin-left: 20px;">Cancel</button></div><input type="hidden" class="form-control" id="order_id" name="order_id" value="' + result.order_id + '"> <input type="hidden" class="form-control" id="customer_id" name="customer_id" value="' + result.cust_id + '"> <input type="hidden" class="form-control" id="hull_id" name="hull_id" value="' + result.hull_id + '"><input type="hidden" class="form-control" id="oldcustomer_id" name="oldcustomer_id" value="' + oldcustomer_id + '">{!! Form::close() !!}');
                        }
                    });

                });
                $('#hulldetails').on('click', '#product-add-continue', function () {


                    $('#product-add-continue').css('display', 'none');
                     var ddcustomer = '<div class="form-group"><label class="col-form-label" for="modal-input-id"><strong>Customer Name</strong></label><select id="customer" class="form-control" name="customer" required><option value="">Select Customer</option>                          @foreach ($allcustomers as $data)
                    <option value="{{$data->id}}"> {{$data->firstname}} {{$data->lastname}}</option>                            @endforeach </select></div><br /><span id="transfer-button"><button type="button" class="btn green-btn" id="product-transfer" data-dismiss="modal">Tranfer</button><a href="/customer/createcustomer"> <button type="button" class="btn green-btn" id="product-add-new-customer" data-dismiss="modal">Add New Customer</button></a></span>';


                    $('#hulldetails').append(ddcustomer);
                    $('#customer').select2();

                });




                $('#hulldetails').on('click', '#product-next', function () {

                    $('#product-next').css('display', 'none');
                    var hull_id = $('#hull_id').val();

                    $.ajax({
                        type: 'POST',
                        url: '/customerapi/search-product-order',
                        data: {
                            hull_id: hull_id,

                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {


                            $('#productdetails').html('<table id="Table3" cellspacing="0" cellpadding="0" width="100%" border="0" style="padding-left: 100px;padding-right: 100px;"><tbody><tr><td colspan="2"><span id="cDDPTCCW_lFin" style="font-weight:bold;">Please verify the below information.<br>Once you complete this wizard, the product will be available for you to edit in theProduct Editor, where you can add options, change the product status, etc...</span><br><br></td></tr><tr><td valign="top"></table>  {!! Form::open(array('route' => 'customer.addproductscustomer','method'=>'POST')) !!}<div class="row"><div class="col-sm-4"><div class="form-group"><label for="mfg"><strong>Make:</strong></label><input type="text" class="form-control" id="mfg" required name="mfg"  value="' + result.mfg + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="year"><strong>Year:</strong></label><input type="text"  class="form-control" id="year" required name="year"  value="' + result.year + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="model"><strong>Model:</strong></label><input type="text"  class="form-control" id="model" required name="model"  value="' + result.model + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="hull_id"><strong>Unique ID:</strong></label><input type="text"  class="form-control" id="hull_id" required name="hull_id"  value="' + result.hull_id + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="customer"><strong>Customer:</strong></label><input type="text"  class="form-control" id="customer" required name="customer"  value="' + result.firstname + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="mfg_status"><strong>Mfg product status:</strong></label><input type="text"  class="form-control" id="mfg_status" required name="mfg_status"  value="' + result.mfg_status + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="product_status"><strong>Dealer product status:	</strong></label><input type="text"  class="form-control" id="product_status" required name="product_status"  value="Owned" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_deliver"><strong>Date Delivered:	</strong></label><input type="text"  class="form-control" id="date_deliver" required name="date_deliver"  value="' + result.date_delivered + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_owned"><strong>Date Owned:	</strong></label><input type="date"  class="form-control" id="date_owned"  name="date_owned" required  value="" max="<?php echo date("Y-m-d"); ?>" /></div></div> <button type="submit" class="btn green-btn" id="products_add">Submit</button> <button type="button" class="btn red-btn" id="products_cancel" style="margin-left: 20px;">Cancel</button></div><input type="hidden" class="form-control" id="order_id" name="order_id" value="' + result.order_id + '"> <input type="hidden" class="form-control" id="customer_id" name="customer_id" value="' + result.cust_id + '"> <input type="hidden" class="form-control" id="hull_id" name="hull_id" value="' + result.hull_id + '">{!! Form::close() !!}');
                        }
                    });
                });

                $('#productdetails').on('click', '#products_cancel', function () {

                    location.reload();
                });


                $('#deliver_product').on('click', function (event) {

                    $('#products').css('display', 'none');
                    $('#products-add').css('display', 'block');

                });


            });


        </script>
    @endpush

@endsection
