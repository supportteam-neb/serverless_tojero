@extends('layouts.app')
@section('title', 'View '.$product_name.' Order')
@section('content')

    <style type="text/css">
        #dealer_cost:focus {
            box-shadow: none !important;
        }


        #dealer_cost {
            height: auto !important;
            width: auto !important;
            margin: 10px 0;
        }

        .invoice_items tr {
            border-style: hidden;
        }

        .invoice_items tr {
            /*border-style: solid;*/
            border-left: 1px solid #e3e6f0 !important;
            border-right: 1px solid #e3e6f0 !important;
            /*border-top: none !important;*/
            /*border-bottom: none !important;*/
        }

        .back_button {
            color: #fff;
            background-color: #4e73df;
            border-color: #4e73df;
            position: absolute;
            /*right: 4px;*/
            float: right;
            margin: 2px auto;

        }

        li.nav-item.back {
            /* display: block; */
            right: 70px;
            /* width: 300px; */
            position: absolute;
        }

        #product-add-new-customer {
            margin-top: 27px;
            background: #2162a3 !important;
            border-color: #2162a3 !important;
        }

        #next-btn {
            margin-top: 27px;
            background: #2162a3;
            border-color: #2162a3;
        }

        #product-next {
            background: #2162a3 !important;
            border: #2162a3 !important;
            margin: 10px 0;
        }

        #products_add {
            background: #2162a3 !important;
            border: #2162a3 !important;
        }

        #products_cancel {
            background: #2162a3 !important;
            border: #2162a3 !important;
        }

        /*#invoice .invoice_items td:nth-of-type(1) {*/
        /*    border-left: 1px solid #e3e6f0 !important;*/
        /*    display: flow-root list-item;*/
        /*    width: 100% !important;*/
        /*    height: 31px !important;*/
        /*    list-style: none;*/
        /*    border-bottom: 1px solid #fff !important;*/
        /*    border-top: 1px solid #fff !important;*/
        /*    border-right: 1px solid #fff !important;*/
        /*}*/

        #overlay {
            position: fixed;
            top: 0;
            z-index: 999;
            width: 100%;
            height: 100%;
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

        .toggle-on {
            background: #a44646 !important;
        }

        .toggle-off {

            background: #46a546 !important;
        }

        #marketplacemedia strong {
            font-size: 18px;
            color: #2162a3;
        }

        #update-marketprice {
            margin-top: 0px;
            padding: 4px 20px;
            border: 1px solid #46a546 !important;
        }

        @media only screen and (max-width: 1200px) {
            li.nav-item.back {
                /* display: block; */
                right: -21px;
                /* width: 300px; */
                position: relative;
            }

            .btn.btn-primary.back_button.btn-main.black-btn {
                padding: .155rem .75rem;
                top: 9px;
            }
        }

        @media only screen and (max-width: 481px) {
            .btn.btn-primary.back_button.btn-main.black-btn {
                padding: .155rem .75rem;
                top: 17px;
            }
        }

        @media only screen and (max-width: 450px) {
            .btn.btn-primary.back_button.btn-main {
                display: none;
            }
        }

        .btn.btn-primary.back_button.btn-main {
            background: #000 !important;
            color: #fff !important;
            margin-top: -10px;
            border: 1px solid #000 !important;
        }

        .btn.btn-primary.back_button.btn-main.black-btn:hover {
            background: #616161 !important;
            border: 1px solid #616161 !important;
            color: #fff !important;
        }

        .overlaynew {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.7);
            transition: opacity 500ms;
            visibility: hidden;
            opacity: 0;
        }

        .overlaynew:target {
            visibility: visible;
            opacity: 1;
        }

        .popup {
            margin: 150px auto;
            padding: 20px;
            background: red;
            border-radius: 5px;
            width: 50%;
            height: 325px;
            position: relative;
            transition: all 5s ease-in-out;
        }

        .popup h2 {
            /*margin-top: 0;*/
            color: white;
            font-family: Tahoma, Arial, sans-serif;
        }

        .popup .close {
            position: absolute;
            top: 250px;
            left: 300px;
            transition: all 200ms;
            font-size: 30px;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }

        .popup .close:hover {
            color: #06D85F;
        }

        .popup .content {
            max-height: 30%;
            /*overflow: auto;*/
            color: white;
            text-decoration-color: red;
        }

        @media screen and (max-width: 700px) {

            .popup {
                width: 100%;
            }
        }
    </style>
    <div class="container print dark-blue tab-schedule">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                {{-- <div class="card-header">
                     <span class="float-right">
                         <a class="btn btn-primary" href="{{ url('boat-orders')  }}">Back</a>
                     </span>
                 </div>--}}

                <div class="card-header">
                    {{--Edit Boat Orders
                    <span class="float-right">
                        <a class="btn btn-primary" href="{{ route('boat-orders.index') }}">Back</a>
                     </span>--}}
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                               aria-controls="home" aria-selected="true">
                                Order Details: BO{{$boat->order_id}}
                                : {{ $boat->mfg. ' '.$boat->year.' '. $boat->model }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="schedule-tab" data-toggle="tab" href="#schedule" role="tab"
                               aria-controls="schedule" aria-selected="false">Schedule</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="invoice-tab" data-toggle="tab" href="#invoice" role="tab"
                               aria-controls="invoice" aria-selected="false">Invoice</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="documents-tab" data-toggle="tab" href="#documents" role="tab"
                               aria-controls="documents" aria-selected="false">Documents</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="received-tab" data-toggle="tab" href="#received" role="tab"
                               aria-controls="received" aria-selected="false">Received</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="customer-tab" data-toggle="tab" href="#customer" role="tab"
                               aria-controls="customer" aria-selected="false">Customer</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="marketplacemedia-tab" data-toggle="tab" href="#marketplacemedia"
                               role="tab"
                               aria-controls="marketplacemedia" aria-selected="false">Marketplace</a>
                        </li>
                        <!--                        <li class="nav-item back back float-right1">
                            <a target="_blank" class="btn btn-primary back_button" style="margin-left: -250px !important;"
                               href="{{ route('product-orders.invoicepdf', $boat->order_id)  }}">Download Invoice PDF</a>
                        </li>-->
                        <li class="nav-item back float-right1" style="margin-right: 10px;">
                            <?php
                            if (@$_GET[ 'target' ] == "marketplace")
                            {
                                $route = "marketplace.index";
                                ?>
                            <a class="btn btn-primary back_button black-btn" href="{{ route($route) }}">Back</a>
                                <?php
                            }
                            else{
                                ?>
                            <button class="btn btn-primary back_button btn-main black-btn"
                                    onclick="history.go(-1); return false;"> Back
                            </button>
                            <?php } ?>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <button class="scroll1" onclick="tobottom()"><i class="fa fa-angle-down"></i></button>
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <p class="h3 text-center"><u>{{ $boat->mfg  }} {{ $boat->year  }} {{ $boat->model  }}</u>
                            </p>
                            <br/>
                            <div class="row">
                                <div class="col-sm-6">
                                    <p class="h3">Order Summary </p>

                                </div>
                                @if(in_array('dealer-price',$allowedpermissions))
                                    <div class="col-sm-6">
                                        <strong>DC</strong> <input type="checkbox" class="form-control" value=""
                                                                   name="dealer_cost" id="dealer_cost">
                                        {{--                            <p class="h3">Dealer Cost | Retail Price</p>--}}
                                    </div>
                                @endif
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <?php
                                    if ( !empty($schedule->req_ship)) {
                                        $reqShipDate = \DateTime::createFromFormat('Y-m-d h:i:s',
                                            $schedule->req_ship);
                                    }
                                    if ( !empty($schedule->planned_pre_prod)) {
                                        $plannedPre = \DateTime::createFromFormat('Y-m-d h:i:s',
                                            $schedule->planned_pre_prod);
                                    }
                                    if ( !empty($schedule->est_ship)) {
                                        $estBuildDate = \DateTime::createFromFormat('Y-m-d h:i:s',
                                            $schedule->est_ship);
                                    }
                                    if ( !empty($schedule->est_completion_date)) {
                                        $estCompletionDate = \DateTime::createFromFormat('Y-m-d h:i:s',
                                            $schedule->est_completion_date);
                                    }
                                    if ( !empty($schedule->cutoff_date)) {
                                        $boatCutOffDate = \DateTime::createFromFormat('Y-m-d h:i:s',
                                            $schedule->cutoff_date);
                                    }
                                    if ( !empty($schedule->shipment_date)) {
                                        $shipmentDate = \DateTime::createFromFormat('Y-m-d h:i:s',
                                            $schedule->shipment_date);
                                    }
                                    if ( !empty($schedule->arrival_date)) {
                                        $arrivalDate = \DateTime::createFromFormat('Y-m-d h:i:s',
                                            $schedule->arrival_date);
                                    }
                                    if ( !empty($schedule->planned_post_prod)) {
                                        $plannedPostProd = \DateTime::createFromFormat('Y-m-d h:i:s',
                                            $schedule->planned_post_prod);
                                    }
                                    $orderBy = \DateTime::createFromFormat('Y-m-d h:i:s', $boat->created_at);
                                    ?>
                                    <p class="h5">Tax Invoice: <b>{{ @$invoice->invoice_reference }}</b></p>
                                    <p class="h5">DC ID:
                                        @if($boat->dc_id !=null)
                                            <b style="margin-top: -15px">
                                                <span id="dc_id_copy">{{ $boat->dc_id }}</span>
                                                <a class="copy-text btn btn-outline-secondary btn-sm"
                                                   data-clipboard-target="#dc_id_copy"
                                                   href="javascript:;">Copy
                                                    <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                                       aria-hidden="true"></i>
                                                </a>
                                            </b>
                                        @endif
                                    </p>
                                    <p class="h5">HULL SN:
                                        @if($boat->hull_id !=null)
                                            {{--                                            <b><span id="hull_id_copy">{{$boat->hull_id}}</span></b>--}}
                                            {{--                                            <a class="copy-text btn btn-outline-secondary btn-sm" data-clipboard-target="#hull_id_copy"--}}
                                            {{--                                               href="javascript:;">Copy--}}
                                            {{--                                                <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"--}}
                                            {{--                                                   aria-hidden="true"></i>--}}
                                            {{--                                            </a>--}}
                                            <b style="margin-top: -15px">
                                                <span id="hull_id_copy">{{ $boat->hull_id }}</span>
                                                <a class="copy-text btn btn-outline-secondary btn-sm"
                                                   data-clipboard-target="#hull_id_copy"
                                                   href="javascript:;">Copy
                                                    <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                                       aria-hidden="true"></i>
                                                </a>
                                            </b>
                                        @endif
                                    </p>
                                    <p id="show_color" class="h5">Color:
                                        @if($boat->color !=null)
                                            <b style="margin-top: -15px">
                                                <span id="color_copy">{{ $boat->color }}</span>
                                                <a class="copy-text btn btn-outline-secondary btn-sm"
                                                   data-clipboard-target="#color_copy"
                                                   href="javascript:;">Copy
                                                    <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                                       aria-hidden="true"></i>
                                                </a>
                                            </b>
                                        @endif
                                    </p>
                                    <p id="show_engine" class="h5">Engine(s):
                                        @if($boat->engine !=null)
                                            <b style="margin-top: -15px">
                                                <span id="engine_copy">{{ $boat->engine }}</span>
                                                <a class="copy-text btn btn-outline-secondary btn-sm"
                                                   data-clipboard-target="#engine_copy"
                                                   href="javascript:;">Copy
                                                    <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                                       aria-hidden="true"></i>
                                                </a>
                                            </b>
                                        @endif
                                    </p>
                                    {{--                            <p id="" class="h5">Length: _</p>--}}
                                    <p id="show_engine_no" class="h5">Eng. 1 SN:
                                        @if($boat->engine_no != null)
                                            <b style="margin-top: -15px">
                                                <span id="engine_no">{{ $boat->engine_no }}</span>
                                                <a class="copy-text btn btn-outline-secondary btn-sm"
                                                   data-clipboard-target="#engine_no"
                                                   href="javascript:;">Copy
                                                    <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                                       aria-hidden="true"></i>
                                                </a>
                                            </b>

                                        @endif
                                    </p>
                                    <p id="show_trailer" class="h5">Trailer SN:
                                        @if($boat->trailer_id != null)
                                            <b style="margin-top: -15px">
                                                <span id="trailer_id">{{ $boat->trailer_id }}</span>
                                                <a class="copy-text btn btn-outline-secondary btn-sm"
                                                   data-clipboard-target="#trailer_id"
                                                   href="javascript:;">Copy
                                                    <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                                       aria-hidden="true"></i>
                                                </a>
                                            </b>
                                        @endif
                                    </p>
                                    <p id="show_order" class="h5">Order #: <b>{{$boat->order_id}}</b></p>

                                    <p id="show_req_ship" class="h5">
                                        @if(isset($reqShipDate))
                                            Req Ship:  <b>{{ $reqShipDate->format('Y-m-d') }}</b>
                                        @else
                                            Req Ship: <b>-</b>
                                        @endif
                                    </p>
                                    <p id="show_order_date" class="h5">Order Date:
                                        <b>{{ date( "Y-m-d", strtotime($boat->created_at)) }}</b>
                                    </p>
                                    {{--<p id="" class="h5">Order Date: <b>{{ $orderBy->format('Y-m-d') }}</b></p>--}}
                                    <p id="show_planned_pre" class="h5">
                                        @if(isset($plannedPre))
                                            Pre Prod Conf: <b>{{ $plannedPre->format('Y-m-d') }}</b>
                                        @else
                                            Pre Prod Conf: <b>-</b>
                                        @endif
                                    </p>
                                    <p id="show_est_build" class="h5">
                                        @if(isset($estBuildDate))
                                            Est Build Date: <b>{{ $estBuildDate->format('Y-m-d') }}</b>
                                        @else
                                            Est Build Date: <b>-</b>
                                        @endif
                                    </p>
                                    <p id="show_est_completion" class="h5">
                                        @if(isset($estCompletionDate))
                                            Est Completion Date: <b>{{ $estCompletionDate->format('Y-m-d') }}</b>
                                        @else
                                            Est Completion Date: <b>-</b>
                                        @endif
                                    </p>
                                    <p id="show_boat_cut" class="h5">
                                        @if(isset($boatCutOffDate))
                                            {{$product_name}} Cut-Off Date: <b>{{ $boatCutOffDate->format('Y-m-d') }}</b>
                                        @else
                                            {{$product_name}} Cut-Off Date: <b>-</b>
                                        @endif
                                    </p>
                                    <p id="show_shipment" class="h5">
                                        @if(isset($shipmentDate))
                                            Date of Shipment: <b>{{ $shipmentDate->format('Y-m-d') }}</b>
                                        @else
                                            Date of Shipment: <b>-</b>
                                        @endif
                                    </p>
                                    <p id="show_arrival" class="h5">
                                        @if(isset($arrivalDate))
                                            Date of Arrival: <b>{{ $arrivalDate->format('Y-m-d') }}</b>
                                        @else
                                            Date of Arrival: <b>-</b>
                                        @endif
                                    </p>
                                    <p id="show_planned" class="h5">
                                        @if(isset($plannedPostProd))
                                            Planned Pre-Prod: <b>{{ $plannedPostProd->format('Y-m-d') }}</b>
                                        @else
                                            Planned Pre-Prod: <b>-</b>
                                        @endif
                                    </p>

                                    <p class="h5">Retail Base Price MFG OPT :
                                        <b>${{number_format((float)$total_final_retail_price,2,'.',',')}}</b></p>
                                    <!--                                    <p class="h5">Price: <b>${{ $total_amount }}</b></p>-->
                                    <?php $c = @$invoice->exchange_rate > 0 ? "USD" : "" ?>
                                    <div id="dealer_show" style="display: none;">
                                        <p class="h5">{{$c}} Dealer Base Price MFG OPT :
                                            <b>${{number_format((float)$total_amount,2,'.',',')}}</b></p>
                                        <p class="h5">{{$c}} Sub Total :
                                            <b>${{number_format((float)$sum,2,'.',',')}}</b>
                                        </p>
                                        <p class="h5">{{$c}} Total :
                                            <b>${{number_format((float)$total_due,2,'.',',')}}</b>
                                        </p>
                                        <?php if (@$invoice->exchange_rate == ""){ ?>
                                        <p class="h5">{{$c}} Deposit :
                                            <b>${{number_format((float)$usd_deposit,2,'.',',')}}</b></p>
                                        <p class="h5">{{$c}} Balance :
                                            <b>${{number_format((float)$balance_amount,2,'.',',')}}</b></p>

                                        <?php } if (@$invoice->exchange_rate > 0){ ?>
                                        <p class="h5">Exchange Rate :
                                            <b>{{number_format((float)$invoice->exchange_rate,2,'.',',')}}</b></p>
                                        <p class="h5">AUD Sub Total :
                                            <b>${{number_format((float)$audinvoiceitems,2,'.',',')}}</b></p>
                                        <p class="h5">AUD Conversion :
                                            <b><?php $aud_con = ($total_due / $invoice->exchange_rate + $audinvoiceitems); ?>
                                                ${{number_format((float)$aud_con,2,'.',',')}}</b></p>
                                        <p class="h5">AUD GST :
                                            <b>  <?php $aud_gst = ($total_due / $invoice->exchange_rate + $audinvoiceitems) * 0.1; ?>
                                                ${{number_format((float)$aud_gst,2,'.',',')}}</b></p>
                                        <p class="h5">AUD Deposit :
                                            <b>${{number_format((float)$aud_diposit,2,'.',',')}}</b></p>
                                        <p class="h5">AUD Total :
                                            <b> <?php $aud_con = ($total_due / $invoice->exchange_rate + $audinvoiceitems);
                                                    $aud_gst = ($total_due / $invoice->exchange_rate + $audinvoiceitems) * 0.1;
                                                    $aud_total = $aud_con + $aud_gst - $aud_diposit;
                                                    ?>
                                                ${{number_format((float)$aud_total,2,'.',',')}}</b></p>
                                        <!--                                    <p class="h5">Price: <b>${{ $boat->total_amount }}</b></p>-->

                                        <?php } ?>
                                    </div>
                                </div>

                            </div>
                            <?php


                            if (($boat->mfg_status == 'Drafted' || $boat->mfg_status == 'Ordered' || $boat->mfg_status == 'Ordered (A)' || $boat->mfg_status == 'PreProduction') && count($confirmation) == 0) {
                                ?>
                            <br/>
                            <p class="h4">Manufacturer Options</p>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                        <th class="" width="70%">Description</th>
                                        <th class="dealer_column" width="12%">Part Number</th>
                                        <th class="dealer_column" width="9%" id="dealer_column" style="display: none;">
                                            Dealer Price
                                        </th>
                                        <th class="dealer_column" width="9%">Retail Price</th>

                                    </tr>
                                    </thead>
                                    <tr>
                                        <th colspan="4" style="background-color: #1a4d80 !important; color: #ffffff;">
                                            Base Price
                                        </th>
                                    </tr>
                                    <tbody>
                                    <tr>
                                        <td>{{ $boat->mfg  }} {{ $boat->year  }} {{ $boat->model  }}</td>
                                        <td></td>
                                        <td class="text-right" id="dealer_column" style="display: none;">
                                            ${{ number_format((float)$price,2,'.',',') }}</td>
                                        <td class="text-right">
                                            ${{ number_format((float)$Finalretailprice,2,'.',',') }}</td>

                                    </tr>
                                    </tbody>
                                    <thead>
                                    <tr>
                                        <th colspan="4"
                                            style="background-color: transparent !important; color: #ffffff;height: 15px;border: 0px solid !important;"
                                            height="15px"></th>
                                    </tr>
                                    </thead>
                                    <tr>
                                        <th width="75%">Description</th>
                                        <th class="dealer_column" width="11%">Part Number</th>
                                        <td width="7%" class="dealer_column"
                                            style="display: none; text-align: left !important;"
                                            id="olddealer_column">Dealer
                                            Price
                                        </td>
                                        <!--                                <th width="15%" class="text-right" id="dealer_column" style="display: none;">Current Dealer Price</th>-->
                                        <th width="7%" class="text-left dealer_column">Retail Price</th>
                                        <!--                                <th width="15%"  class="text-right">Current Retail Price</th>-->

                                    </tr>
                                    <tbody>
                                    @foreach($bottom as $top)
                                        @foreach($top as $key => $bottom1)
                                                <?php
                                                $key1 = str_replace('Manufacturer Options for', '', $key);
                                                $key1 = str_replace('(Must Select 1)', '', $key1);
                                                $key1 = str_replace('(Select 0 or more)', '', $key1);
                                                $key1 = str_replace('(Select 0 or 1)', '', $key1);
                                                $key1 = str_replace('(Must Select at least 1)', '', $key1);
                                                $key1 = str_replace('(Must Select All)', '', $key1);


                                                ?>



                                            <tr class="thead-dark">
                                                <th colspan="4">{{ $key1 }}</th>
                                            </tr>

                                            @foreach($bottom1 as $bottom2)

                                                @php
                                                    $show_clip_images = '';
                                                  if($bottom2['imagescount'] > 0)
                                                  {
                                                      $show_clip_images = '<span style="float: right"><a id="show-image-slider" data-item-id="'.$bottom2['id'].'" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>';
                                                  }

                                                @endphp
                                                <tr>
                                                    <td style="border: 1px solid #2d2e33"
                                                        content="{{ $bottom2['id'] }}">{{ $bottom2['description'] }} <?php echo htmlspecialchars_decode($show_clip_images) ?></td>
                                                    <td style="border: 1px solid #2d2e33;"
                                                        class="">{{ $bottom2['part_number'] }}</td>
                                                    <td class="text-right" id="olddealer_column"
                                                        style="display: none;">
                                                        @if($bottom2['oldprice'] != "")
                                                            ${{number_format((float)$bottom2['oldprice'],2,'.',',')}}
                                                        @endif</td>

                                                    <td class="text-right"
                                                    >@if($bottom2['oldretail_price'] != "")
                                                            ${{number_format((float)$bottom2['oldretail_price'],2,'.',',')}}
                                                        @endif</td>


                                                </tr>
                                                    <?php if ($boattrailerid == $bottom2[ 'id' ]) { ?>

                                                @foreach($boatarts as $top)

                                                    <thead class="thead-dark spacing">
                                                    <tr>
                                                        <th colspan="8">{{ $key1 }}</th>
                                                    </tr>
                                                    @foreach($top as $key => $bottom1)
                                                            <?php
                                                            $key1 = str_replace('Manufacturer Options for', '', $key);
                                                            $key1 = str_replace('(Must Select 1)', '', $key1);
                                                            $key1 = str_replace('(Select 0 or more)', '', $key1);
                                                            $key1 = str_replace('(Select 0 or 1)', '', $key1);
                                                            $key1 = str_replace('(Must Select at least 1)', '', $key1);
                                                            $key1 = str_replace('(Must Select All)', '', $key1);
                                                            ?>




                                                        @foreach($bottom1 as $bottom2)

                                                            @php
                                                                $show_clip_child_images = '';
                                                              if($bottom2['imagescount'] > 0)
                                                              {
                                                                  $show_clip_child_images = '<span style="float: right"><a id="show-child-image-slider" data-item-id="'.$bottom2['id'].'" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>';
                                                              }

                                                            @endphp
                                                            <tr>
                                                                <td
                                                                    content="{{ $bottom2['id'] }}">{{ $bottom2['description'] }} <?php echo htmlspecialchars_decode($show_clip_child_images) ?></td>
                                                                <td style="border: 1px solid #2d2e33;">{{ $bottom2['part_number'] }}</td>
                                                                <td class="text-right" id="olddealer_column"
                                                                    style="display: none;">
                                                                    @if($bottom2['oldprice'] != "")
                                                                        ${{number_format((float)$bottom2['oldprice'],2,'.',',')}}
                                                                    @endif</td>
                                                                <!--                                            <td style="border: 1px solid #2d2e33;display: none;" class="text-right" id="dealer_column" >${{ number_format((float)$bottom2['price'],2,'.','') }}</td>-->
                                                                <td class="text-right"
                                                                >@if($bottom2['oldretail_price'] != "")
                                                                        ${{number_format((float)$bottom2['oldretail_price'],2,'.',',')}}
                                                                    @endif</td>
                                                                <!--                                            <td style="border: 1px solid #2d2e33;" class="text-right" >${{ number_format((float)$bottom2['retail_price'],2,'.','') }}</td>-->

                                                            </tr>

                                                        @endforeach

                                                    @endforeach
                                                    </thead>
                                                @endforeach


                                                <?php } ?>
                                            @endforeach
                                        @endforeach

                                    @endforeach
                                    </tbody>
                                    <thead>
                                    <tr>
                                        <th colspan="4"
                                            style="background-color: transparent !important; color: #ffffff;height: 15px;border: 0px solid !important;"
                                            height="15px"></th>
                                    </tr>
                                    </thead>
                                    <tr class="thead-dark">
                                        <th colspan="4">Miscellaneous Items</th>
                                    </tr>
                                    <tr>
                                        <th width="75%">Description</th>
                                        <th width="11%" class="dealer_column">Part Number</th>
                                        <th width="7%" class="text-right dealer_column" id="dealer_column"
                                            style="display: none;">Dealer
                                            Price
                                        </th>
                                        <th width="7%" class="text-right dealer_column">Retail Price</th>

                                    </tr>
                                    @foreach($customboatitems as $customboatitems)
                                        <tr>
                                            <td style="border: 1px solid #2d2e33"
                                                content="{{ $customboatitems->id }}">{{$customboatitems->description}}</td>
                                            <td style="border: 1px solid #2d2e33;display: none;" class=""
                                                id="dealer_column"></td>
                                            <td style="border: 1px solid #2d2e33;" class="text-right">
                                                ${{number_format((float)$customboatitems->price,2,'.',',')}}</td>
                                            <td style="border: 1px solid #2d2e33;"
                                                class="">{{$customboatitems->part_number}}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>

                            <?php } ?>
                        </div>

                        <div class="tab-pane fade" id="schedule" role="tabpanel" aria-labelledby="schedule-tab">

                            <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;">
                                <h1 class="tagline">{{$product_name}}</h1>

                                <p class="h5">Pre Prod Conf Date: <span id="confdate" style="color: red;font-style: italic;font-size: large;font-weight: 700;cursor: pointer;">&#9432;</span><b><?php if (preg_match("/[1-9]/",
                                            @$schedule->planned_pre_prod)) {
                                            echo date("Y-m-d", strtotime(@$schedule->planned_pre_prod));
                                        } ?></b></p>
                                <p class="h5">
                                    @if(isset($plannedPostProd))
                                        Planned Pre Prod Date: <b>{{ @$plannedPostProd->format('Y-m-d') }}</b>
                                    @else
                                        Planned Pre-Prod: <b>-</b>
                                    @endif
                                </p>

                                <p class="h5">Est Start Build Date: <b>
                                        <?php if (preg_match("/[1-9]/", @$schedule->est_ship)) {
                                            echo date("Y-m-d", strtotime(@$schedule->est_ship));
                                        } ?>
                                    </b></p>

                                <p class="h5"> Est Completion Date : <b>
                                        <?php if (preg_match("/[1-9]/", @$schedule->est_completion_date)) {
                                            echo date("Y-m-d", strtotime(@$schedule->est_completion_date));
                                        } ?>
                                    </b></p>


                            </div>

                            <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;">
                                <h1 class="tagline">Shipping</h1>

                                <p class="h5">Port Cut-Off Date: <b>
                                        <?php if (preg_match("/[1-9]/", @$schedule->cutoff_date)) {
                                            echo date("Y-m-d", strtotime(@$schedule->cutoff_date));
                                        } ?>
                                    </b></p>

                                <p class="h5">Date of Shipment : <b>
                                        <?php if (preg_match("/[1-9]/", @$schedule->shipment_date)) {
                                            echo date("Y-m-d", strtotime(@$schedule->shipment_date));
                                        } ?>
                                    </b></p>
                                <p class="h5">Date of Arrival: <b>
                                        <?php if (preg_match("/[1-9]/", @$schedule->arrival_date)) {
                                            echo date("Y-m-d", strtotime(@$schedule->arrival_date));
                                        } ?>
                                    </b></p>

                                <p class="h5">Vessel: <b>{{@$schedule->vessel}}</b></p>

                                <p class="h5">Port Of Loading: <b>{{@$schedule->loading_port}}</b></p>
                                <p class="h5">Port of Discharge: <b>{{@$schedule->discharge_port}}</b></p>

                            </div>

                            <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;">
                                <h1 class="tagline">Freight</h1>

                                <p class="h5">Booking/BOL Number:
                                    @if(@$schedule->bolnumber != null)
                                        <b style="margin-top: -15px">
                                            <span id="copy">{{ @$schedule->bolnumber }}</span>
                                            <a class="copy-text btn btn-outline-secondary btn-sm"
                                               data-clipboard-target="#copy"
                                               href="javascript:;">Copy
                                                <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                                   aria-hidden="true"></i>
                                            </a>
                                        </b>
                                    @endif
                                </p>

                                <p class="h5">Req Freight Service:
                                    <span class="freight-services">
                                        <b id="freight_service">{{@$schedule->freight_service}}</b>
                                            <a href="#" class="btn btn-outline-secondary btn-sm" id="track"
                                               style="padding: 3px 10px !important;line-height: 0 !important;display: inline;">
                                                Track
                                            </a>
                                            </span>

                                </p>

                            </div>
<!--                            <div class="row">
                                <div class="col-sm-4">
                                    <?php if ( !empty($schedule)) { ?>
                                    <p class="h5">Req Freight: <b>{{$schedule->freight}}</b></p>

                                    <p class="h5">Req Ship : <b> <?php if (preg_match("/[1-9]/", $schedule->req_ship)) {
                                                echo date("Y-m-d", strtotime($schedule->req_ship));
                                            } ?></b></p>


                                    <?php } ?>

                                </div>
                            </div>-->

                            <div id="popupconf" class="overlaynew">
                                <div class="popup">
                                    <h2>Warning:</h2>

                                    <div class="content">
                                        TITLE OF GOODS - Shall not pass to the dealer until payment is received
                                        in full.<br/>
                                        The {{$product_name}} model, trailer, and/or engine cannot be changed within 1 month
                                        of the spray date.<br/>
                                        Approved changes after confirmed will incur a $1250.00 charge per
                                        change.<br/>
                                        Balance payment is required<br/>
                                        All shipments of {{$product_name}} and/or Trailer are made EXW "Ex-Works" from USA
                                        Factory.<br/>
                                    </div>

                                    <!--                                        <button class="close" style="left: 400px !important;" id="closeconf">
                                                                                OK
                                                                            </button>-->
                                </div>
                            </div>

                        </div>

                        <div class="tab-pane fade" id="invoice" role="tabpanel" aria-labelledby="invoice-tab">

                            <div class="row">

                                <div class="col-sm-4">
                                    <div class="">
                                        <div class="">

                                            <table class="table" style="color: black;">
                                                <tbody>
                                                <tr>

                                                    <td>Client Name :</td>
                                                    <td style="background-color: #efefef;">
                                                        <span>{{{ isset(Auth::user()->name) ? Auth::user()->name : Auth::user()->email }}}</span>
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>Invoice Date :</td>
                                                    <td style="background-color: #efefef;">
                                                        <input type='date' name="invoice_date" id='invoice_date'
                                                               class="form-control"
                                                               value="<?php if (preg_match("/[1-9]/",
                                                                   @$invoice->created_at)) {
                                                                   echo date("Y-m-d", strtotime($invoice->created_at));
                                                               } ?>" disabled/>
                                                    {{-- <span><?php echo date('d/m/yy');?></span></td>--}}

                                                </tr>
                                                <tr>

                                                    <td>Due Date :</td>
                                                    <td style="background-color: #efefef;">

                                                        <input type='date' name="invoice_due" id='invoice_due'
                                                               class="form-control"
                                                               value="<?php if (preg_match("/[1-9]/",
                                                                   @$invoice->due_at)) {
                                                                   echo date("Y-m-d", strtotime($invoice->due_at));
                                                               } ?>" disabled/>
                                                    {{--  <span><?php echo date('d/m/yy');?></span></td>--}}

                                                </tr>
                                                <tr>

                                                    <td>USD Dealer Base Price MFG OPT :</td>
                                                    <td id="upper_total_due"
                                                        style="background-color: #efefef;text-align: right">
                                                        ${{number_format((float)$total_amount,2,'.',',')}}
                                                        {{--                                                            ${{$invoice->amount}}--}}
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>USD Sub Total :</td>
                                                    <td id="upper_total_due"
                                                        style="background-color: #efefef;text-align: right">
                                                        ${{number_format((float)$invoice_items['sum'],2,'.',',')}}
                                                        {{--                                                            ${{$invoice->amount}}--}}
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>USD Total :</td>
                                                    <td id="upper_total_due" style="background-color: #efefef;">
                                                        <b style="float: right;">${{number_format((float)$total_due,2,'.',',')}}</b>
                                                        {{--                                                            ${{$invoice->amount}}--}}
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>USD Deposit :</td>
                                                    <td style="background-color: #efefef;"><span id="balance_amount"> <b
                                                                style="color: #e02d1b;float: right;">${{number_format((float)$usd_deposit,2,'.',',')}}</b></span>
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>USD Balance :</td>
                                                    <td style="background-color: #efefef;"><span id="balance_amount"> <b
                                                                style="color: #e02d1b;float: right;">${{number_format((float)$balance_amount,2,'.',',')}}</b></span>
                                                    </td>

                                                </tr>
                                                </tbody>

                                            </table>


                                        </div>
                                    </div>
                                </div>
                                <?php if (@$invoice->exchange_rate > 0){ ?>
                                <div class="col-sm-4" style="display:table-cell;">
                                    <table class="table" style="color: black;">
                                        <tbody>

                                        <tr>
                                            <td>Exchange Rate :</td>
                                            <td class="text-right">{{number_format((float)$invoice->exchange_rate,2,'.',',')}}</td>
                                        </tr>


                                        <tr>

                                            <td>USD Dealer Base Price MFG OPT :</td>
                                            <td style="background-color: #efefef;text-align: right">
                                                            <span id="usd_base">

                                                                ${{number_format((float)$total_amount,2,'.',',')}}
                                                                {{--                                                                ${{ $totalDue }}--}}
                                                                {{--                                                                ${{$balance_amount}}--}}
                                                            </span>
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>USD Sub Total :</td>
                                            <td class="text-right" style="background-color: #efefef;">
                                                            <span id="usd_invoice">

                                                                ${{number_format((float)$invoice_items['sum'],2,'.',',')}}
                                                                {{--                                                                ${{ $totalDue }}--}}
                                                                {{--                                                                ${{$balance_amount}}--}}
                                                            </span>
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>USD Total :</td>
                                            <td class="text-right" style="background-color: #efefef;">
                                                            <span id="usd_total"
                                                                  style="font-weight: 600;">

                                                                <b style="">${{number_format((float)$total_due,2,'.',',')}}</b>
                                                                {{--                                                                ${{ $totalDue }}--}}
                                                                {{--                                                                ${{$balance_amount}}--}}
                                                            </span>
                                            </td>

                                        </tr>


                                        <tr>

                                            <td>AUD Conversion :</td>
                                            <td class="text-right" style="background-color: #efefef;">
                                                            <span id="aud_conversion">
                                                                <?php $aud_con = ($total_due / $invoice->exchange_rate); ?>
                                                                ${{number_format((float)$aud_con,2,'.',',')}}
                                                                {{--                                                                ${{ $totalDue }}--}}
                                                                {{--                                                                ${{$balance_amount}}--}}
                                                            </span>
                                            </td>

                                        </tr>

                                        <tr>
                                            <td>AUD Sub Total :</td>
                                            <td class="text-right">
                                                ${{number_format((float)$audinvoiceitems,2,'.',',')}}</td>
                                        </tr>
                                        <tr>

                                            <td>AUD GST :</td>
                                            <td class="text-right" style="background-color: #efefef;">
                                                            <span id="aud_gst">
                                                                <?php $aud_gst = ($aud_con + $audinvoiceitems) * 0.1; ?>
                                                                ${{number_format((float)$aud_gst,2,'.',',')}}
                                                                {{--                                                                ${{ $totalDue }}--}}
                                                                {{--                                                                ${{$balance_amount}}--}}
                                                            </span>
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>AUD Total :</td>
                                            <td class="text-right" style="background-color: #efefef;">
                                                            <span id="aud_gst">
                                                                <?php $aud_final = $aud_gst + $aud_con + $audinvoiceitems; ?>
                                                                <b style="">${{number_format((float)$aud_final,2,'.',',')}}</b>
                                                                {{--                                                                ${{ $totalDue }}--}}
                                                                {{--                                                                ${{$balance_amount}}--}}
                                                            </span>
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>AUD Deposit :</td>
                                            <td class="text-right" style="background-color: #efefef;">
                                                            <span id="aud_deposit" style="color: #e02d1b;">
                                                                <b style="color: #e02d1b;">${{number_format((float)$aud_diposit,2,'.',',')}}</b>
                                                                {{--                                                                ${{ $totalDue }}--}}
                                                                {{--                                                                ${{$balance_amount}}--}}
                                                            </span>
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>AUD Balance :</td>
                                            <td class="text-right" style="background-color: #efefef;">
                                                            <span id="aud_total"
                                                                  style="color: #e02d1b;">
                                                                <?php //$aud_con = ($total_due/$invoice->exchange_rate + $audinvoiceitems);
                                                                    //  $aud_gst = ($total_due/$invoice->exchange_rate + $audinvoiceitems) * 0.1;
                                                                    $aud_total = $aud_con + $aud_gst + $audinvoiceitems - $aud_diposit;
                                                                    ?>
                                                                <b style="color: #e02d1b;">${{number_format((float)$aud_total,2,'.',',')}}</b>
                                                                {{--                                                                ${{ $totalDue }}--}}
                                                                {{--                                                                ${{$balance_amount}}--}}
                                                            </span>
                                            </td>

                                        </tr>
                                        </tbody>

                                    </table>
                                </div>
                                <div class="col-sm-4">
                                    <div class="">
                                        <a target="_blank" class="btn green-btn"
                                           style="margin-top: 0 !important;margin-left: 0 !important;"
                                           href="{{ route('product-orders.invoicepdf', $boat->order_id)  }}">DC Invoice</a>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                            <div class="row">
                                <div class="col-sm-12" style="float: right">
                                    <div class="card">
                                        <div class="card-body">
                                            <p style="text-align: center;"><?php $statuspaid = $balance_amount == 0 ? "PAID" : "UNPAID" ?>
                                                <span
                                                    style="color: red;font-weight: bold;font-size: 18px;">{{$statuspaid}}</span>
                                            </p>


                                            <h3>Invoice Items</h3>
                                            <table class="table invoice_items" width="100%">
                                                <thead>
                                                <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                                    <th scope="col" width="3%">#</th>
                                                    <th scope="col" width="80%">Description</th>
                                                    <th scope="col" width="10%">Amount</th>
                                                    <th scope="col" width="7%">Currency</th>
                                                    {{--<th scope="col" width="10">Taxed</th>--}}
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td style="width: 20px">{{$boat->order_id}}</td>
                                                    <td style="width:80%">{{ $boat->mfg. ' '.$boat->year.' '. $boat->model }}</td>
                                                    {{-- <td>{{$orders[0]->amount}}</td>--}}
                                                    {{--                                                    <td style="width:30px">${{$invoice->original_amount}}</td>--}}
                                                    <td class="text-right" style="width:30px">
                                                        ${{number_format((float)$total_amount,2,'.',',')}}</td>
                                                    <td style="width:30px">USD</td>
                                                    {{--<td style="width:10px">
                                                        <input type="checkbox" checked name="tax" id="tax" disabled/>
                                                    </td>--}}
                                                </tr>
                                                @foreach($invoice_items['items'] as $invoice_item)
                                                    <tr>
                                                        <td></td>
                                                        <td>{{ $invoice_item->description }}</td>
                                                        <td class="text-right">
                                                            ${{number_format((float)$invoice_item->amount,2,'.',',')}}</td>
                                                        <td>{{ strtoupper($invoice_item->currency)}}</td>
                                                        {{--<td></td>--}}
                                                    </tr>
                                                @endforeach
                                                {{--                                                <tr>--}}
                                                {{--                                                    <td style="width: 20px"></td>--}}
                                                {{--                                                    <td style="width:80%;text-align: right">--}}{{--Sub Total--}}{{--</td>--}}
                                                {{--                                                    --}}{{-- <td>{{$orders[0]->amount}}</td>--}}
                                                {{--                                                    <?php $gst10 = (10 / 100) * $boat->total_amount;--}}
                                                {{--                                                    $totalwilgst = $boat->total_amount - $gst10;--}}

                                                {{--                                                    ?>--}}
                                                {{--                                                    <td style="width:30px">--}}{{--${{$totalwilgst}}--}}{{--</td>--}}
                                                {{--                                                    <td style="width:10px"></td>--}}
                                                {{--                                                </tr>--}}
                                                {{--                                                <tr>--}}
                                                {{--                                                    <td style="width: 20px"></td>--}}
                                                {{--                                                    <td style="width:80%;text-align: right">--}}{{--10.00% GST--}}{{--</td>--}}
                                                {{--                                                    --}}{{-- <td>{{$orders[0]->amount}}</td>--}}
                                                {{--                                                    <td style="width:30px">--}}{{--${{$gst10}}--}}{{--</td>--}}
                                                {{--                                                    <td style="width:10px"></td>--}}
                                                {{--                                                </tr>--}}
                                                {{--                                                <tr>--}}
                                                {{--                                                    <td style="width: 20px"></td>--}}
                                                {{--                                                    <td style="width:80%;text-align: right">--}}{{--Credit--}}{{--</td>--}}
                                                {{--                                                    --}}{{-- <td>{{$orders[0]->amount}}</td>--}}
                                                {{--                                                    <td style="width:30px">--}}{{--$0.00--}}{{--</td>--}}
                                                {{--                                                    <td style="width:10px"></td>--}}
                                                {{--                                                </tr>--}}
                                                <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                                    <th scope="col" width="20"></th>
                                                    <th scope="col" width="80%" style="text-align: right">Total Due</th>
                                                    <th class="text-right" scope="col`" width="30">
                                                        <!--                                                        ${{number_format((float)@$invoice->amount,2,'.','') + $invoice_items['sum']}}-->
                                                        ${{number_format((float)$total_amount,2,'.',',')}}
                                                    </th>
                                                    <th scope="col" width="10"></th>
                                                    {{--<th scope="col" width="10"></th>--}}
                                                </tr>
                                                </tbody>
                                            </table>

                                            <h3>Transactions</h3>
                                            <table class="table" width="100%" id="transaction_details">
                                                <thead>
                                                <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                                    <th width="23%" scope="col">Date</th>
                                                    <th width="30%" scope="col">Payment Method</th>
                                                    <th width="30%" scope="col">Transaction ID</th>
                                                    <th width="10%" scope="col">Amount</th>
                                                    <th width="7%" scope="col">Currency</th>

                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($transactions as $transaction)
                                                    <tr id="trans{{$transaction->id}}">
                                                        <td class="text-left">{{$transaction->date_added}}</td>
                                                        <td>{{$transaction->payment_method}}</td>
                                                        <td>{{$transaction->transaction_id}}</td>
                                                        <td class="text-right">
                                                            ${{number_format((float)$transaction->amount,2,'.',',')}}</td>
                                                        <td>{{strtoupper($transaction->currency)}}</td>

                                                    </tr>
                                                @endforeach

                                                @foreach($refundtransactions as $transaction)
                                                    <tr id="transrefund{{$transaction->id}}">
                                                        <td class="text-left">{{$transaction->created_at}}</td>
                                                        <td>{{$transaction->refund_type}}</td>
                                                        <td>{{$transaction->refundtransaction_id}}</td>
                                                        <td class="text-right">
                                                            -${{number_format((float)$transaction->amount,2,'.',',')}}</td>
                                                        <td>{{strtoupper($transaction->currency)}}</td>

                                                    </tr>
                                                @endforeach


                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="documents" role="tabpanel" aria-labelledby="documents">
                            <ul class="nav nav-tabs" id="myTabList" role="tablist">

                                <li class="nav-item active">
                                    <a class="nav-link active" id="documentation-tab" data-toggle="tab"
                                       href="#documentation" role="tab"
                                       aria-controls="documentation" aria-selected="true">Documentation</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="images-tab" data-toggle="tab" href="#images" role="tab"
                                       aria-controls="images" aria-selected="true">Images</a>
                                </li>
                            </ul>

                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="documentation" role="tabpanel"
                                     aria-labelledby="documentation-tab">
                                    <table class="table table-bordered">
                                        <thead class="thead-dark">
                                        <tr class="table-primary">
                                            <td>#</td>
                                            <td>Name</td>
                                            <td>Document</td>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($documentInAdmin as $document)
                                            <tr>
                                                <td>{{ $i }}</td>
                                                <td>{{ $document->type }}</td>
                                                <td><a target="_blank"
                                                       href="/product/download/{{ $document->id }}">{{ str_replace('_',' ',$document->document )}}</a>
                                                </td>
                                                    <?php $i++; ?>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="tab-pane fade show" id="images" role="tabpanel"
                                     aria-labelledby="images-tab">
                                    <table class="table table-bordered">
                                        <thead class="thead-dark">
                                        <tr class="table-primary">
                                            <td>#</td>
                                            <td>Image</td>
                                            <td>Download</td>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i = 1; ?>
                                        @foreach($imageInAdmin as $document)
                                            <tr>
                                                <td>{{ $i }}</td>
                                                <td>{{ $document->type }} - {{ $document->id }}</td>
                                                <td><a target="_blank"
                                                       href="/product/download/{{ $document->id }}">{{ str_replace('_',' ',$document->document )}}</a>
                                                </td>
                                                    <?php $i++; ?>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="customer" role="tabpanel" aria-labelledby="customer-tab">

                            @if($boat->mfg_status == 'Recieved' && $boat_order_received_form !=null)

                                @if($boat->hull_id != "")
                                    <div class="row">


                                        <div class="col-sm-4">
                                            <div class="form-group"><label class="col-form-label"
                                                                           for="modal-input-id"><strong>Customer
                                                        Name</strong></label>
                                                <select id="allcustomer" class="form-control" name="allcustomer"
                                                        required>
                                                    <option value="">Select Customer
                                                    </option> @foreach ($allcustomers as $data)
                                                        <option
                                                            value="{{$data->id}}"> {{$data->firstname}} {{$data->lastname}}</option>
                                                    @endforeach </select></div>
                                        </div>
                                        <div class="col-sm-3">

                                            <span id="transfer-button">{{--<button type="button" class="btn btn-primary" id="product-next" data-dismiss="modal">Next</button>--}}<a
                                                    href="/customer/createcustomer"> <button type="button"
                                                                                             class="btn btn-primary"
                                                                                             id="product-add-new-customer"
                                                                                             data-dismiss="modal">Add New Customer</button></a>
                                               <button type="button" class="btn btn-primary" id="next-btn">Assign
                                            </button>
                                            </span>


                                            <input type="hidden" id="hull_id" value="{{$boat->hull_id}}"/>

                                        </div>
                                        {{--  <select id="hull_id" class="form-control" name=""></select>--}}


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

                                @endif
                            @endif


                            @if(isset($customer_information) && !empty($customer_information))
                                <a href="{{ url('customerapi/transferproducts') }}" class="btn btn-sm btn-primary">Transfer</a>
                                <h3>Customer Information</h3>
                                    <?php
                                    //dump($customer_information);
                                    ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        @foreach($customer_information as $information)
                                            <div>
                                                Name: {{ $information->firstname.' '. $information->lastname }}
                                            </div>
                                            <div>
                                                Address1: {{ $information->address1 }}
                                            </div>
                                            <div>
                                                Address2: {{ $information->address2}}
                                            </div>
                                            <div>
                                                City/St/Zip:
                                                {{ $information->city.', '. $information->state.', '.$information->zip}}
                                            </div>
                                            <div>
                                                Phone: {{ $information->cellphone }}
                                            </div>
                                            <div>
                                                Email: {{ $information->email }}
                                            </div>
                                            <div>
                                                Original Owner:
                                                <strong>{{ $information->transfered_to == 'Yes' ? 'Yes' : 'No' }}</strong>
                                            </div>
                                            <div>
                                                Hull SN: {{ $information->hull_id }}
                                            </div>
                                            <div>
                                                Date Owned: {{ $information->date_owned }}
                                            </div>
                                            <hr>
                                        @endforeach
                                    </div>
                                </div>
                                {{-- @else
                                     @if($boat_order_received_form !=null)
                                         <a href="{{ url('customer/home') }}" class="btn btn-sm btn-primary">Delivered</a>
                                     @endif--}}
                            @endif
                        </div>
                        <div class="tab-pane fade" id="received" role="received" aria-labelledby="received-tab">
                            @if($boat->mfg_status == 'Shipped')
                                <h4>RECEIVED DETAILED {{$product_name}} INSPECTION REPORT</h4>
                                {{--                                @if(!isset($boat_order_received_form))--}}
                                {{--                                    <button class="btn btn-sm btn-primary" id="show_form">Received Form</button>--}}
                                {{--                                @endif--}}
                                <form id="customer_form" class="" style=""
                                      action="{{ url('product-order/customer/'. $boat->order_id) }}" method="post">
                                    <input type="hidden" name="order_id" value="{{ $boat->order_id }}">
                                    {{ method_field('POST') }}
                                    {!! Form::token() !!}

                                    <div class="form-group">
                                        <label for="dealership_name">*Dealership Name</label>
                                        <input name="dealership_name" type="text" class="form-control"
                                               id="dealership_name" readonly="readonly"
                                               value="<?php echo \Illuminate\Support\Facades\Auth::user()->name?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="hull_sn">*Hull SN</label>
                                        <input name="hull_sn" type="text" class="form-control" id="hull_sn"
                                               readonly="readonly" value="{{ $boat->hull_id }}">
                                        @if($boat->hull_id == null)
                                            <small id="emailHelp" class="form-text text-muted text-danger"
                                                   style="color: #e74a3b !important;">Hull SN not
                                                available.</small>
                                        @endif
                                    </div>
                                    <div class="form-group">
                                        <label for="model_year">*Model Year</label>
                                        <input name="model_year" type="text" class="form-control" id="model_year"
                                               readonly="readonly" value="{{ $boat->year }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="boat_model">*{{$product_name}} Model</label>
                                        <input name="boat_model" type="text" class="form-control" id="boat_model"
                                               readonly="readonly" value="{{ $boat->model }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="today_date">*Today's Date</label>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <input name="today_date" type="date" class="form-control"
                                                       id="today_date"
                                                       readonly="readonly" value="<?php echo date('Y-m-d'); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="dealer_rep">*Dealer Rep (Your Name)</label>
                                        <input name="dealer_rep" type="text" class="form-control" id="dealer_rep"
                                               placeholder="Dealer Rep"
                                               value="{{ isset($boat_order_received_form->dealer_rep)?$boat_order_received_form->dealer_rep:'' }}"
                                               required>
                                    </div>
                                    <div class="form-group">
                                        <label for="date_received_at_dealership">*Date Received at
                                            Dealership</label>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <input name="date_received_at_dealership" type="date"
                                                       class="form-control"
                                                       id="date_received_at_dealership"
                                                       placeholder="Date Received at Dealership"
                                                       value="{{ isset($boat_order_received_form->date_received_at_dealership)?$boat_order_received_form->date_received_at_dealership:''  }}"
                                                       required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="damage_during_transit">*Was there any damage caused during
                                            transit?</label>
                                        <select class="form-control" name="damage_during_transit"
                                                id="damage_during_transit" required>
                                            <option value="">Select</option>
                                            @if(($boat_order_received_form == null))
                                                <option class="Yes">Yes</option>
                                                <option class="No">No</option>
                                            @else
                                                <option
                                                    class="Yes" {{ ($boat_order_received_form->damage_during_transit == 'Yes') ? 'selected="selected"' : '' }}>
                                                    Yes
                                                </option>
                                                <option
                                                    clas="No" {{ ($boat_order_received_form->damage_during_transit == 'No') ? 'selected="selected"' : '' }}>
                                                    No
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="report_tige_logistics">If yes, did you report it to the
                                            Logistics?</label>
                                        <select class="form-control" name="report_tige_logistics"
                                                id="report_tige_logistics">
                                            <option value="">Select</option>
                                            @if(($boat_order_received_form == null))
                                                <option class="Yes">Yes</option>
                                                <option class="No">No</option>
                                            @else
                                                <option
                                                    class="Yes" {{ ($boat_order_received_form->report_tige_logistics == 'Yes') ? 'selected="selected"' : '' }}>
                                                    Yes
                                                </option>
                                                <option
                                                    clas="No" {{ ($boat_order_received_form->report_tige_logistics == 'No') ? 'selected="selected"' : '' }}>
                                                    No
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="describe_if_any">Describe, if any</label>
                                        <textarea class="form-control" name="describe_if_any" id="describe_if_any"
                                                  placeholder="Describe, If any"
                                                  cols="">{{ isset($boat_order_received_form->describe_if_any) ? $boat_order_received_form->describe_if_any : '' }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="boat_shipped_without">*Are there any parts missing that the {{$product_name}}
                                            was shipped without, that you were unaware of?</label>
                                        <select class="form-control" name="boat_shipped_without"
                                                id="boat_shipped_without" required>
                                            <option value="">Select</option>
                                            @if(($boat_order_received_form == null))
                                                <option class="Yes">Yes</option>
                                                <option class="No">No</option>
                                            @else
                                                <option
                                                    class="Yes" {{ ($boat_order_received_form->boat_shipped_without == 'Yes') ? 'selected="selected"' : '' }}>
                                                    Yes
                                                </option>
                                                <option
                                                    clas="No" {{ ($boat_order_received_form->boat_shipped_without == 'No') ? 'selected="selected"' : '' }}>
                                                    No
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="missing_parts">If yes, please provide which parts were
                                            missing</label>
                                        <textarea class="form-control" name="missing_parts" id="missing_parts"
                                                  placeholder="If yes, please provide which parts were missing">{{ isset($boat_order_received_form->missing_parts) ? $boat_order_received_form->missing_parts: '' }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="cosmetic_exterior">*Please list and describe any Cosmetic
                                            Exterior Discrepancies</label>
                                        <textarea class="form-control" name="cosmetic_exterior" id="cosmetic_exterior"
                                                  placeholder="Please list and describe any Cosmetic Exterior Discrepancies"
                                                  required>{{ isset($boat_order_received_form->cosmetic_exterior) ? $boat_order_received_form->cosmetic_exterior: '' }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="cosmetic_interior">*Please list and describe any Cosmetic
                                            Interior Discrepancies</label>
                                        <textarea class="form-control" name="cosmetic_interior" id="cosmetic_interior"
                                                  placeholder="Please list and describe any Cosmetic Interior Discrepancies"
                                                  required>{{ isset($boat_order_received_form->cosmetic_interior) ? $boat_order_received_form->cosmetic_interior: '' }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="component_discrepancies">*Please list and describe any
                                            Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo,
                                            etc.)</label>
                                        <textarea class="form-control" name="component_discrepancies" required
                                                  id="component_discrepancies"
                                                  placeholder="Please list and describe any Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo, etc.)">{{ isset($boat_order_received_form->component_discrepancies) ? $boat_order_received_form->component_discrepancies: '' }}</textarea>
                                    </div>
                                    <br>
                                    <button type="submit" class="btn btn-primary btn-sm">Received</button>
                                </form>
                            @else

                            @endif
                            @if(isset($boat_order_received_form))
                                <div class="form-group">
                                    <label for="dealership_name">*Dealership Name</label>
                                    <input name="dealership_name" type="text" class="form-control"
                                           id="dealership_name" readonly="readonly"
                                           value="<?php echo \Illuminate\Support\Facades\Auth::user()->name?>">
                                </div>
                                <div class="form-group">
                                    <label for="hull_sn">*Hull SN</label>
                                    <input name="hull_sn" type="text" class="form-control" id="hull_sn"
                                           readonly="readonly" value="{{ $boat->hull_id }}">
                                    @if($boat->hull_id == null)
                                        <small id="emailHelp" class="form-text text-muted text-danger"
                                               style="color: #e74a3b !important;">Hull SN not
                                            available.</small>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="model_year">*Model Year</label>
                                    <input name="model_year" type="text" class="form-control" id="model_year"
                                           readonly="readonly" value="{{ $boat->year }}">
                                </div>
                                <div class="form-group">
                                    <label for="boat_model">*Boat Model</label>
                                    <input name="boat_model" type="text" class="form-control" id="boat_model"
                                           readonly="readonly" value="{{ $boat->model }}">
                                </div>
                                <div class="form-group">
                                    <label for="today_date">*Today's Date</label>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <input name="today_date" type="date" class="form-control" disabled
                                                   id="today_date"
                                                   readonly="readonly" value="<?php echo date('Y-m-d'); ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="dealer_rep">*Dealer Rep (Your Name)</label>
                                    <input name="dealer_rep" type="text" class="form-control" id="dealer_rep" disabled
                                           placeholder="Dealer Rep"
                                           value="{{ isset($boat_order_received_form->dealer_rep)?$boat_order_received_form->dealer_rep:'' }}"
                                           required>
                                </div>
                                <div class="form-group">
                                    <label for="date_received_at_dealership">*Date Received at
                                        Dealership</label>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <input name="date_received_at_dealership" type="date" disabled
                                                   class="form-control"
                                                   id="date_received_at_dealership"
                                                   placeholder="Date Received at Dealership"
                                                   value="{{ isset($boat_order_received_form->date_received_at_dealership)?$boat_order_received_form->date_received_at_dealership:''  }}"
                                                   required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="damage_during_transit">*Was there any damage caused during
                                        transit?</label>
                                    <select class="form-control" name="damage_during_transit" disabled
                                            id="damage_during_transit" required>
                                        <option value="">Select</option>
                                        @if(($boat_order_received_form == null))
                                            <option class="Yes">Yes</option>
                                            <option class="No">No</option>
                                        @else
                                            <option
                                                class="Yes" {{ ($boat_order_received_form->damage_during_transit == 'Yes') ? 'selected="selected"' : '' }}>
                                                Yes
                                            </option>
                                            <option
                                                clas="No" {{ ($boat_order_received_form->damage_during_transit == 'No') ? 'selected="selected"' : '' }}>
                                                No
                                            </option>
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="report_tige_logistics">If yes, did you report it to the
                                        Logistics?</label>
                                    <select class="form-control" name="report_tige_logistics" disabled
                                            id="report_tige_logistics">
                                        <option value="">Select</option>
                                        @if(($boat_order_received_form == null))
                                            <option class="Yes">Yes</option>
                                            <option class="No">No</option>
                                        @else
                                            <option
                                                class="Yes" {{ ($boat_order_received_form->report_tige_logistics == 'Yes') ? 'selected="selected"' : '' }}>
                                                Yes
                                            </option>
                                            <option
                                                clas="No" {{ ($boat_order_received_form->report_tige_logistics == 'No') ? 'selected="selected"' : '' }}>
                                                No
                                            </option>
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="describe_if_any">Describe, if any</label>
                                    <textarea class="form-control" name="describe_if_any" id="describe_if_any" disabled
                                              placeholder="Describe, If any"
                                              cols="">{{ isset($boat_order_received_form->describe_if_any) ? $boat_order_received_form->describe_if_any : '' }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="boat_shipped_without">*Are there any parts missing that the {{$product_name}}
                                        was shipped without, that you were unaware of?</label>
                                    <select class="form-control" name="boat_shipped_without" disabled
                                            id="boat_shipped_without" required>
                                        <option value="">Select</option>
                                        @if(($boat_order_received_form == null))
                                            <option class="Yes">Yes</option>
                                            <option class="No">No</option>
                                        @else
                                            <option
                                                class="Yes" {{ ($boat_order_received_form->boat_shipped_without == 'Yes') ? 'selected="selected"' : '' }}>
                                                Yes
                                            </option>
                                            <option
                                                clas="No" {{ ($boat_order_received_form->boat_shipped_without == 'No') ? 'selected="selected"' : '' }}>
                                                No
                                            </option>
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="missing_parts">If yes, please provide which parts were
                                        missing</label>
                                    <textarea class="form-control" name="missing_parts" id="missing_parts" disabled
                                              placeholder="If yes, please provide which parts were missing">{{ isset($boat_order_received_form->missing_parts) ? $boat_order_received_form->missing_parts: '' }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="cosmetic_exterior">*Please list and describe any Cosmetic
                                        Exterior Discrepancies</label>
                                    <textarea class="form-control" name="cosmetic_exterior" id="cosmetic_exterior"
                                              disabled
                                              placeholder="Please list and describe any Cosmetic Exterior Discrepancies"
                                              required>{{ isset($boat_order_received_form->cosmetic_exterior) ? $boat_order_received_form->cosmetic_exterior: '' }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="cosmetic_interior">*Please list and describe any Cosmetic
                                        Interior Discrepancies</label>
                                    <textarea class="form-control" name="cosmetic_interior" id="cosmetic_interior"
                                              disabled
                                              placeholder="Please list and describe any Cosmetic Interior Discrepancies"
                                              required>{{ isset($boat_order_received_form->cosmetic_interior) ? $boat_order_received_form->cosmetic_interior: '' }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="component_discrepancies">*Please list and describe any
                                        Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo,
                                        etc.)</label>
                                    <textarea class="form-control" name="component_discrepancies" required disabled
                                              id="component_discrepancies"
                                              placeholder="Please list and describe any Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo, etc.)">{{ isset($boat_order_received_form->component_discrepancies) ? $boat_order_received_form->component_discrepancies: '' }}</textarea>
                                </div>

                            @endif
                        </div>


                        <div class="tab-pane fade" id="marketplacemedia" role="tabpanel"
                             aria-labelledby="marketplacemedia-tab">

                            <link
                                href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                                rel="stylesheet">

                            <script
                                src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>
                            @can('marketplace-boat')
                                    <?php if ($boat->mfg_status == "Shipped" || $boat->mfg_status == "Recieved" || $boat->mfg_status == "Delivered") { ?>
                                    <?php if ($inmarket == 1){ ?>
                                <input id="marketplace" type="checkbox" checked data-toggle="toggle"
                                       data-off="Add To Marketplace" data-on="Remove From Marketplace"
                                       data-offstyle="success" data-onstyle="danger" data-width="260" data-height="37"
                                       style="background: #46a546 !important;" class="">
                                <?php }else{ ?>
                                <input id="marketplace" type="checkbox" data-toggle="toggle"
                                       data-off="Add To Marketplace" data-on="Remove From Marketplace"
                                       data-offstyle="success" data-onstyle="danger" data-width="260" data-height="37"
                                       style="background: #a44646 !important;" class="">
                                <?php } ?>

                                <?php } ?>
                            @endcan
                            <br><br>

                            <div class="row">
                                <div class='col-sm-2'>
                                    <div class="form-group">
                                        <label for="dc_id"><strong>Marketplace Price</strong></label>

                                    </div>
                                </div>
                                <div class='col-sm-3'>
                                    <div class="form-group">
                                        <input type="text" id="marketplaceprice" name="marketplaceprice"
                                               placeholder="Marketplace Price" value="{{$market_price}}"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class='col-sm-3'>
                                    <div class="form-group">
                                        <button name="upd" value="close" type="button"
                                                class="btn btn-primary update-form-for-admin green-btn"
                                                id="update-marketprice">Update
                                        </button>

                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class='col-sm-2'>
                                    <div class="form-group">
                                        <label for="dc_id"><strong>Marketplace Notes</strong></label>

                                    </div>
                                </div>
                                <div class='col-sm-3'>
                                    <div class="form-group">
                                         <textarea type="text" id="marketplacenotes" name="marketplacenotes"
                                                   placeholder="Marketplace Notes"  class="form-control">{{$boat->market_notes}}</textarea>
                                    </div>
                                </div>
                                <div class='col-sm-3'>
                                    <div class="form-group">
                                        <button name="updnotes" value="close" type="button"
                                                class="btn update-form-for-admin green-btn"
                                                id="update-marketnotes">Update
                                        </button>
                                    </div>
                                </div>
                                <div class='col-sm-2'>
                                    <div class="form-group">


                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('marketplace.storeMediaFiles') }}" method="post"
                                  enctype="multipart/form-data" id="dropzone" class="dropzone">
                                @csrf
                                <div>
                                    <h3>Upload Multiple Images and Videos By Click On Box</h3>
                                </div>
                                <input type="hidden" id="order_id" name="order_id"
                                       value="{{$boat->order_id}}">

                            </form>

                            <table class="table table-on-create" id="attachment-table"
                                   style="margin-top: 30px;">
                                <thead class="thead-dark table-bordered">
                                <tr class="">
                                    <th><input type="checkbox" id="check_all"
                                               class="checkAll" {{ count($attachments) < 1 ? "disabled" : "" }}></th>
                                    <th></th>
                                    <th>ID</th>
                                    <th>Created By</th>
                                    <th>Date</th>
                                    <th>Name</th>

                                </tr>
                                </thead>

                                    <?php $count = 1; ?>
                                @foreach($attachments as  $value => $option)

                                    <tr class="data-row" id="tr_{{$count}}">
                                        <?php //dd($data); ?>
                                        <td><input type="checkbox" class="checkbox" data-id="{{ $option->id }}"></td>
                                        <td><a title="Delete" href="javascript:;"
                                               onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ @$count }})"
                                               id="attachment-delete">
                                                <i class="fas fa-trash" style="color: #d52a1a"></i>
                                            </a>
                                                <?php if ($option->default == '0') { ?>
                                            <a data-item-id="{{ $option->id }}" href="#"
                                               style="color:#337ab7;background: none !important;border: none;"
                                               name="default" id="default">Make default</a>
                                            <?php } ?>
                                                <?php if ($option->default == '1') { ?>
                                            default
                                            <?php } ?>

                                        </td>
                                        <td class="c">{{ $count }}</td>
                                        <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                        <td class="created_by">{{$option->name}}</td>
                                        <td class="created_from"><?php echo date('m/d/Y',
                                                strtotime($option->created_at)); ?></td>
                                        <td class="image_name"><a id="show-attachment-marketplace"
                                                                  data-item-id="{{ $option->id }}"
                                                                  title="{{ $option->filename }}"
                                                                  style="margin: 0 auto;display: inline;cursor: pointer">{{$option->filename}}</a>
                                        </td>


                                            <?php $count++; ?>
                                    </tr>
                                @endforeach
                            </table>

                            <div class="col text-center">
                                <a href="{{ url('product-orders/'.$boat->order_id.'/download-all') }}" target="_blank"
                                   class="btn black-btn"
                                   id="download_all" style="">Download All
                                </a>

                                <form method="post" action="" style="display: inline">
                                    <input type="hidden" name="_method" value="_DELETE">
                                    @csrf
                                    <button type="button" class="btn red-btn" id="delete_all_image"
                                            style="">
                                        Delete
                                    </button>
                                </form>
                            </div>

                            <script type="text/javascript">
                                /*  Dropzone.options.imageUpload = {
                                      maxFilesize         :       1,
                                      acceptedFiles: ".jpeg,.jpg,.png,.gif"
                                  };*/
                                Dropzone.options.dropzone =
                                    {
                                        maxFiles: 15,
                                        maxFilesize: 50,
                                        //~ renameFile: function(file) {
                                        //~ var dt = new Date();
                                        //~ var time = dt.getTime();
                                        //~ return time+"-"+file.name;    // to rename file name but i didn't use it. i renamed file with php in controller.
                                        //~ },
                                        acceptedFiles: ".jpeg,.jpg,.png,.gif,.mp4,.mkv,.avi",
                                        addRemoveLinks: true,
                                        timeout: 50000,
                                        init: function () {
                                            this.on('completemultiple', function () {
                                                location.reload(true);
                                            });

                                        },
                                        removedfile: function (file) {
                                            /*                  if (this.options.dictRemoveFile) {
                                                                  return Dropzone.confirm("Are You Sure to " + this.options.dictRemoveFile, function () {
                                                                      if (file.previewElement.id != "") {
                                                                          var name = file.previewElement.id;
                                                                      } else {
                                                                          var name = file.name;
                                                                      }
                                                                      //console.log(name);
                                                                      $.ajax({
                                                                          headers: {
                                                                              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                                          },
                                                                          type: 'POST',
                                                                          url: '/marketplace/DeleteMediaAttachments/',
                                                                          data: {filename: name},
                                                                          success: function (data) {
                                                                              alert(data.success + " File has been successfully removed!");
                                                                          },
                                                                          error: function (e) {
                                                                              //  console.log(e);
                                                                          }
                                                                      });
                                                                      var fileRef;
                                                                      return (fileRef = file.previewElement) != null ?
                                                                          fileRef.parentNode.removeChild(file.previewElement) : void 0;
                                                                  });
                                                              }*/
                                        },

                                        success: function (file, response) {

                                            $(".checkAll").attr("disabled", false);

                                            let table_counter = 0;
                                            let last_counter = $('#attachment-table tr').last().attr('id');
                                            if (typeof last_counter === "undefined") {
                                                last_counter = "";
                                            }
                                            if (last_counter !== "") {
                                                const myArray = last_counter.split("_");
                                                let last = myArray[1];
                                                table_counter = parseInt(last) + 1;
                                            } else {
                                                table_counter = parseInt(table_counter) + 1;
                                            }

                                            dteSplit = response.lastinsert.created_at.split("-");
                                            yr = dteSplit[0]; //special yr format, take last 2 digits
                                            month = dteSplit[1];
                                            day = dteSplit[2];

                                            finalDate = month + "/" + day + "/" + yr;

                                            let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                                '<td><input type="checkbox" class="checkbox" data-id="' + response.lastinsert.id + '"></td>' +
                                                '<td>&nbsp;' +
                                                '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),' + response.lastinsert.id + ',' + table_counter + ')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a> <a data-item-id="' + response.lastinsert.id + '"  title="Mark as Default" href="javascript:;"  id="default" >Make default</a> </td>' +
                                                '<td class="c">' + table_counter + '</td>' +
                                                '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                                                '<td class="created_by">' + response.lastinsert.name + '</td>' +
                                                '<td class="created_from">' + finalDate + '</td>' +
                                                '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-marketplace" data-item-id="' + response.lastinsert.id + '" title="' + response.lastinsert.filename + '" style="margin: 0 auto;display: inline;cursor: pointer" >' + response.lastinsert.filename + '</a></td>' +
                                                '</tr>';


                                            let partscount = $('#attachmentcount').text().replace('(', '');

                                            partscount = partscount.replace(')', '');


                                            if (partscount == "") {

                                                partscount = 0;
                                            }

                                            let partsc = parseInt(partscount) + parseInt(1);

                                            $('#attachmentcount').text('(' + partsc + ')');

                                            $('#attachment-table').append(html);
                                            //   console.log(response);
                                            file.previewElement.id = response.success;

                                            $('.dz-preview').remove()

                                            //console.log(file);
                                            // set new images names in dropzone’s preview box.
                                            var olddatadzname = file.previewElement.querySelector("[data-dz-name]");
                                            file.previewElement.querySelector("img").alt = response.success;
                                            olddatadzname.innerHTML = response.success;
                                        },
                                        error: function (file, response) {
                                            if ($.type(response) === "string")
                                                var message = response; //dropzone sends it's own error messages in string
                                            else
                                                var message = response.message;
                                            file.previewElement.classList.add("dz-error");
                                            _ref = file.previewElement.querySelectorAll("[data-dz-errormessage]");
                                            _results = [];
                                            for (_i = 0, _len = _ref.length; _i < _len; _i++) {
                                                node = _ref[_i];
                                                _results.push(node.textContent = message);
                                            }
                                            return _results;
                                        }

                                    };
                            </script>

                        </div>
                    </div>
                </div>
            </div>
                <div id="jsScroll" class="scroll" onclick="scrollToTop();">
                    <i class="fa fa-angle-up"></i>
                </div>
        </div>
    </div>

    <div id="overlay">
        <div class="cv-spinner">
            <span class="spinner"></span>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css"
          rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/clipboard.js/1.5.12/clipboard.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>

    <script>


        // $('#marketplace').change(function () {

        $(document).on('change', "#marketplace", function () {


            var isChecked = $("#marketplace").is(":checked");
            var marketprice = {{$market_price}};
            var attacount = {{ count($attachments) }};

            console.log(marketprice);


            if (isChecked) {
                var market_price = $('#marketplaceprice').val();


                if (marketprice > 0 && attacount > 0) {
                    $.ajax({
                        url: "{{url('marketplace/AddtoMarket')}}",
                        type: "POST",
                        data: {
                            order_id: {{$boat->order_id}},
                            user_id: {{$boat->user_id}},
                            market_price: marketprice,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        beforeSend: function () {
                            //$("#overlay").fadeIn();
                        },
                        complete: function () {
                            //$("#overlay").fadeOut();
                        },
                        success: function (res) {


                        }
                    });
                }
                else {

                    alert("Please add Marketplace Price and atleast one Image or Video in order to add {{$product_name}} on Marketplace")

                    $(".toggle").toggleClass('btn-success off');
                    $(".toggle").removeClass('btn-danger');
                    location.reload(true);

                    return false;
                }
            } else {
                //alert("CheckBox not checked.");
                var market_price = $('#marketplaceprice').val();

                $.ajax({
                    url: "{{url('marketplace/RemoveFromMarket')}}",
                    type: "POST",
                    data: {
                        order_id: {{$boat->order_id}},
                        user_id: {{$boat->user_id}},
                        market_price: market_price,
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

                    }
                });
            }

        })

        function deleteAttachmentRow(_this, options, count) {


            var attacount = {{ count($attachments) }};

            var inmarket = {{$inmarket}};

            if (attacount == 1 && inmarket == 1) {

                alert("Can't delete last media file as long as the {{$product_name}} is in Marketplace. ");
                return false;
            } else {
                var conf = confirm("Are you sure you want to Delete Media ID: " + count + '?');
                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var attachment_id = row.children(".result_id").text();

                    var order_id = {{$boat->order_id}};


                    $(_this).closest('tr').remove();


                    $.ajax({
                        url: '/marketplace/delete-attachment',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'attachment_id': options,
                            'order_id': order_id,
                        },
                        success: function (result) {

                            location.reload(true);
                        }
                    });

                }
            }
        }

        $("#allcustomer").select2();
        $(document).ready(function () {

            $('#confdate').on('click', function (e) {

                e.preventDefault();
                $('#popupconf').css('display','block');
                window.location = "#popupconf";

            });

            $('#popupconf').on('click', function (e) {

                e.preventDefault();
                $('#popupconf').css('display','none');
                window.location = "";

            });

            $('#closeconf').on('click', function (e) {

                window.location = "";
                e.preventDefault();
                return false;
            });
            $(document).keydown(function(e) {
                // ESCAPE key pressed
                if (e.keyCode == 27) {
                    $('#popupconf').css('display','none');
                    window.location = "";
                }
            });

            $('#check_all').on('click', function () {
                if ($(this).is(':checked', true)) {
                    $(".checkbox").prop('checked', true);
                } else {
                    $(".checkbox").prop('checked', false);
                }
            });
            $('.checkbox').on('click', function () {
                if ($('.checkbox:checked').length == $('.checkbox').length) {
                    $('#check_all').prop('checked', true);
                } else {
                    $('#check_all').prop('checked', false);
                }
            });

            $('#delete_all_image').on('click', function () {
                var idsArr = [];
                $(".checkbox:checked").each(function () {
                    idsArr.push($(this).attr('data-id'));
                });
                if (idsArr.length <= 0) {
                    alert("Please select at least one image or video to delete.");
                } else {
                    if (confirm("Are you sure you want to delete all the files?")) {
                        $.ajax({
                            url: "{{ url('/product/product-orders/marketplace/delete-all-except-last') }}",
                            type: "POST",
                            data: {
                                order_id: {{ $boat->order_id }},
                                inmarket: {{ $inmarket }},
                                marketplace_id: idsArr,
                                _token: '{{ csrf_token() }}',
                            },
                            dataType: 'json',
                            success: function (data) {
                                alert(data['message']);
                                location.reload();
                            },
                            error: function (jqXHR, exception) {
                                if (jqXHR.status === 500) {
                                    alert('Can\'t delete last media file as long as the {{$product_name}} is in Marketplace');
                                }
                            }
                        });
                    }
                }
            });

            //Hide Order Summary
            //Hide
            $('#show_color').css('display', 'none');
            $('#show_engine').css('display', 'none');
            $('#show_engine_no').css('display', 'none');
            $('#show_trailer').css('display', 'none');
            $('#show_order').css('display', 'none');
            $('#show_order_date').css('display', 'none');
            $('#show_req_ship').css('display', 'none');
            $('#show_planned_pre').css('display', 'none');
            $('#show_est_build').css('display', 'none');
            $('#show_est_completion').css('display', 'none');
            $('#show_boat_cut').css('display', 'none');
            $('#show_shipment').css('display', 'none');
            $('#show_arrival').css('display', 'none');
            $('#show_planned').css('display', 'none');

            $('#update-marketprice').on('click', function () {


                var market_price = $('#marketplaceprice').val();
                if (market_price > 0) {
                    $.ajax({
                        url: "{{url('marketplace/AddtoMarketprice')}}",
                        type: "POST",
                        data: {
                            order_id: {{$boat->order_id}},
                            market_price: market_price,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        beforeSend: function () {
                            $("#overlay").fadeIn();
                        },
                        complete: function () {
                            location.reload();
                            $("#overlay").fadeOut();
                        },
                        success: function (res) {

                            location.reload();

                        }
                    });
                } else {

                    alert("Marketplace price should be greater than 0");
                    return false;
                }
            });


            $('#update-marketnotes').on('click', function () {


                var market_notes = $('#marketplacenotes').val();

                $.ajax({
                    url: "{{url('marketplace/MarketplaceNotes')}}",
                    type: "POST",
                    data: {
                        order_id: {{$boat->order_id}},
                        market_notes: market_notes,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    beforeSend: function () {
                        $("#overlay").fadeIn();
                    },
                    complete: function () {
                        location.reload();
                        $("#overlay").fadeOut();
                    },
                    success: function (res) {

                        location.reload();

                    }
                });

            });


            $('a[data-toggle="tab"]').click(function (e) {
                e.preventDefault();
                $(this).tab('show');
            });

            /*    $('a[data-toggle="tab"]').on("shown.bs.tab", function (e) {
                    var id = $(e.target).attr("href");
                    //  var id = "#marketplacemedia";
                    localStorage.setItem('selectedTabMarket', id)
                });

                var selectedTab = localStorage.getItem('selectedTabMarket');
                if (selectedTab != null) {
                    $('a[data-toggle="tab"][href="' + selectedTab + '"]').tab('show');
                }*/


            $(document).on('change', "#dealer_cost", function () {
                var isChecked = $("#dealer_cost").is(":checked");
                if (isChecked) {

                    var allElements = document.querySelectorAll('[id="dealer_column"]');
                    new_display_value = "table-cell";
                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.display = new_display_value;
                    }

                    var allElements = document.querySelectorAll('[id="olddealer_column"]');

                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.display = new_display_value;
                    }
                    $("#dealer_show").css({"display": "block"});

                    //Show
                    $('#show_color').css('display', 'block');
                    $('#show_engine').css('display', 'block');
                    $('#show_engine_no').css('display', 'block');
                    $('#show_trailer').css('display', 'block');
                    $('#show_order').css('display', 'block');
                    $('#show_order_date').css('display', 'block');
                    $('#show_req_ship').css('display', 'block');
                    $('#show_planned_pre').css('display', 'block');
                    $('#show_est_build').css('display', 'block');
                    $('#show_est_completion').css('display', 'block');
                    $('#show_boat_cut').css('display', 'block');
                    $('#show_shipment').css('display', 'block');
                    $('#show_arrival').css('display', 'block');
                    $('#show_planned').css('display', 'block');
                } else {

                    var allElements = document.querySelectorAll('[id="dealer_column"]');
                    new_display_value = "none";
                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.display = new_display_value;
                    }

                    var allElements = document.querySelectorAll('[id="olddealer_column"]');
                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.display = new_display_value;
                    }
                    $("#dealer_show").css({"display": "none"});

                    //Hide
                    $('#show_color').css('display', 'none');
                    $('#show_engine').css('display', 'none');
                    $('#show_engine_no').css('display', 'none');
                    $('#show_trailer').css('display', 'none');
                    $('#show_order').css('display', 'none');
                    $('#show_order_date').css('display', 'none');
                    $('#show_req_ship').css('display', 'none');
                    $('#show_planned_pre').css('display', 'none');
                    $('#show_est_build').css('display', 'none');
                    $('#show_est_completion').css('display', 'none');
                    $('#show_boat_cut').css('display', 'none');
                    $('#show_shipment').css('display', 'none');
                    $('#show_arrival').css('display', 'none');
                    $('#show_planned').css('display', 'none');
                }

            })

            $(document).on('click', '#show-attachment-marketplace', function () {


                //console.log($(this).data('itemId'));
                var marketplace_attachment_id = $(this).data('itemId');
                $.ajax({
                    url: "{{url('marketplace/GetAttachments')}}",
                    type: "POST",
                    data: {
                        marketplace_attachment_id: marketplace_attachment_id,
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        window.open(res, '_blank');
                    }
                });
            });

            {{--            @if(!isset($boat_order_received_form))--}}
            {{--            $('#show_form').on('click', function () {--}}
            {{--                $('#customer_form').show();--}}
            {{--                $('#show_form').hide();--}}
            {{--            });--}}
            {{--            @else--}}
            {{--            $('#customer_form').show();--}}
            {{--            @endif--}}


            $('#next-btn').on('click', function () {


                var customer_id = $('#allcustomer').val();
                if (customer_id == "") {

                    alert("Please select a Customer");
                    $('#allcustomer').focus();
                    return false;
                }

                $('#loading').show();
                $(this).remove();
                $('#loading').show();


                $('#allcustomer').attr('disabled', 'disabled');

                let prepare_hull_id = $('#hull_id').val();
                // let hull_text = $('#hull_id').text();

                $.ajax({
                    type: 'POST',
                    url: '/customerapi/search-hull-order',
                    data: {
                        hull_id: {{$boat->order_id}},
                        hull_text: prepare_hull_id,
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

            $('#hulldetails').on('click', '#product-next', function () {

                $('#product-next').css('display', 'none');

                var customer_id = $('#allcustomer').val();

                var hull_id = {{$boat->order_id}};


                $.ajax({
                    type: 'POST',
                    url: '/customerapi/search-product-order',
                    data: {
                        hull_id: hull_id,
                        customer_id: customer_id,
                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (result) {


                        $('#productdetails').html('<table id="Table3" cellspacing="0" cellpadding="0" width="100%" border="0" style="padding-left: 100px;padding-right: 100px;"><tbody><tr><td colspan="2"><span id="cDDPTCCW_lFin" style="font-weight:bold;">Please verify the below information.<br>Once you complete this wizard, the product will be available for you to edit in theProduct Editor, where you can add options, change the product status, etc...</span><br><br></td></tr><tr><td valign="top"></table>  {!! Form::open(array('route' => 'customer.addproductscustomer','method'=>'POST')) !!}<div class="row"><div class="col-sm-4"><div class="form-group"><label for="mfg"><strong>Make:</strong></label><input type="text" class="form-control" id="mfg" required name="mfg"  value="' + result.mfg + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="year"><strong>Year:</strong></label><input type="text"  class="form-control" id="year" required name="year"  value="' + result.year + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="model"><strong>Model:</strong></label><input type="text"  class="form-control" id="model" required name="model"  value="' + result.model + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="hull_id"><strong>Unique ID:</strong></label><input type="text"  class="form-control" id="hull_id" required name="hull_id"  value="' + result.hull_id + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="customer"><strong>Customer:</strong></label><input type="text"  class="form-control" id="customer" required name="customer"  value="' + result.firstname + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="mfg_status"><strong>Mfg product status:</strong></label><input type="text"  class="form-control" id="mfg_status" required name="mfg_status"  value="' + result.mfg_status + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="product_status"><strong>Dealer product status:	</strong></label><input type="text"  class="form-control" id="product_status" required name="product_status"  value="Owned" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_deliver"><strong>Date Delivered:	</strong></label><input type="text"  class="form-control" id="date_deliver" required name="date_deliver"  value="' + result.date_delivered + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_owned"><strong>Date Owned:	</strong></label><input type="date"  class="form-control" id="date_owned"  name="date_owned" required  value="" max="<?php echo date("Y-m-d"); ?>" /></div></div> <button type="submit" class="btn btn-primary" id="products_add">Submit</button> <button type="button" class="btn btn-primary" id="products_cancel" style="margin-left: 20px;">Cancel</button></div><input type="hidden" class="form-control" id="order_id" name="order_id" value="' + result.order_id + '"> <input type="hidden" class="form-control" id="customer_id" name="customer_id" value="' + result.cust_id + '"> <input type="hidden" class="form-control" id="hull_id" name="hull_id" value="' + result.hull_id + '">{!! Form::close() !!}');
                    }
                });
            });

            new Clipboard('.copy-text');
            let freight_service = $('#freight_service').text();
            console.log(freight_service)

            if (freight_service == 'https://www.maersk.com/tracking/') {
                $('#freight_service').text('Maersk');
                $('#track').attr('href', freight_service).attr('target', '_blank')
            } else if (freight_service == 'https://www.walleniuswilhelmsen.com/track-trace') {
                $('#freight_service').text('Wallenius Wilhelmsen');
                $('#track').attr('href', freight_service).attr('target', '_blank');
            } else if (freight_service == 'https://www.oocl.com/eng/ourservices/eservices/cargotracking/Pages/cargotracking.aspx') {
                $('#freight_service').text('OOOCL');
                $('#track').attr('href', freight_service).attr('target', '_blank');
            } else if (freight_service == 'https://www.msc.com/en/track-a-shipment') {
                $('#freight_service').text('MSC');
                $('#track').attr('href', freight_service).attr('target', '_blank');
            } else if (freight_service == 'https://www.hoeghautoliners.com/my-cargo') {
                $('#freight_service').text(' Hoegh Autoliners').attr('target', '_blank');
                $('#track').attr('href', freight_service).attr('target', '_blank');
            } else if (freight_service == 'https://www.gocomet.com/online-container-tracking') {
                $('#freight_service').text('GoComet').attr('target', '_blank');
                $('#track').attr('href', freight_service).attr('target', '_blank');
            }

//On page refresh redirect to that tab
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
                console.log(hash)
                if (hash == "#home") {
                    newUrl = url.split("#")[0];
                } else {
                    newUrl = url.split("#")[0] + hash;
                }
                newUrl += "/";
                history.replaceState(null, null, newUrl);
            });

            $(document).on('click', "#show-image-slider", function () {

                $(this).addClass('image-item-trigger-clicked');
                var dl = $(".image-item-trigger-clicked");
                var row = dl.closest(".data-row");
                var model_option_id = dl.data('item-id');

                $.ajax({
                    url: '/productmodels/getAllSilder',
                    type: 'POST',
                    dataType: 'json',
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
                    dataType: 'json',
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
                    }
                });


            });
            // on modal hide
            $('#lightbox4').on('hide.bs.modal', function () {
                $('.image-item-trigger-clicked').removeClass('image-item-trigger-clicked')

            })

        });
    </script>


    <div id="lightbox4" class="modal fade" role="dialog" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg modalCenter" role="document">
            <!--modal-xl modal-lg-->
            <div class="modal-content">
                <div class="modal-body">
                    <div id="demoslider" class="carousel slide" data-ride="carousel">


                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
