@extends('layouts.app')
@section('title', 'Admin Print '.$product_name.' Order')
@section('content')
    <style type="text/css">

        #dealer_cost  {
            height: auto !important;
            width: auto !important;
            margin: 10px 0;
        }
        #dealer_cost:focus {
            box-shadow: none !important;
        }
        #onlydealer_cost  {
            height: auto !important;
            width: auto !important;
            margin: 10px 0;
        }
        #onlydealer_cost:focus {
            box-shadow: none !important;
        }
        /*.table-responsive table tr th:nth-child(2) {
            width: 100px !important;
            max-width: 100px !important;
            min-width: 100px !important;
        }
        .table-responsive table tr th:nth-child(3) {
            width: 100px !important;
            max-width: 100px !important;
            min-width: 100px !important;
        }
        .table-responsive table tr th:nth-child(4) {
            width: 180px !important;
            max-width: 180px !important;
            min-width: 180px !important;
        }*/
    </style>
    <div class="container print">
        <div class="justify-content-center print-admin">
            <div class="card">
                <div class="card-header">
                    <span class="float-left">

                    </span>
                    <span class="float-right">
{{--                        <a class="btn btn-primary" href="{{ route('admindashboard')  }}">Back</a>--}}
                    </span>
                    <span class="float-right">

                            <a target="_blank" class="btn green-btn" id="pdf_download"
                               href="{{ route('admindashboard.pdf', $boat->order_id)  }}">Download PDF</a>
                        @if (@$_GET['target'] == 'print')
                            <a class="btn black-btn" href="{{ route('admindashboard')  }}">Back</a>
                        @elseif(@$_GET['target'] == 'admindashboard')
                            <a class="btn black-btn" href="{{ url('admindashboard/'.$boat->order_id.'/edit')  }}">Back</a>
                        @else
                            <a class="btn black-btn" href="{{ route('admindashboard')  }}">Back</a>
                        @endif
                    </span>
                </div>
                <div class="card-body">
                    <?php
                    if (!empty($schedule->req_ship) ) {
                        $reqShipDate = \DateTime::createFromFormat('Y-m-d h:i:s', $schedule->req_ship);
                    }
                    if ( !empty($schedule->planned_pre_prod)) {
                        $plannedPre = \DateTime::createFromFormat('Y-m-d h:i:s', $schedule->planned_pre_prod);
                    }
                    if ( !empty($schedule->est_ship)) {
                        $estBuildDate = \DateTime::createFromFormat('Y-m-d h:i:s', $schedule->est_ship);
                    }
                    if ( !empty($schedule->est_completion_date)) {
                        $estCompletionDate = \DateTime::createFromFormat('Y-m-d h:i:s', $schedule->est_completion_date);
                    }
                    if ( !empty($schedule->cutoff_date)) {
                        $boatCutOffDate = \DateTime::createFromFormat('Y-m-d h:i:s', $schedule->cutoff_date);
                    }
                    if ( !empty($schedule->shipment_date)) {
                        $shipmentDate = \DateTime::createFromFormat('Y-m-d h:i:s', $schedule->shipment_date);
                    }
                    if (!empty($schedule->arrival_date) ) {
                        $arrivalDate = \DateTime::createFromFormat('Y-m-d h:i:s', $schedule->arrival_date);
                    }
                    if (!empty($schedule->planned_post_prod) ) {
                        $plannedPostProd = \DateTime::createFromFormat('Y-m-d h:i:s', $schedule->planned_post_prod);
                    }
                    //$orderBy = \DateTime::createFromFormat('Y-m-d h:i:s', $boat->created_at);
                    $orderBy = strtotime($boat->created_at);
                    //dd($dateOfArrival);
                    ?>
                    <p class="h3 text-center"><u>{{ $boat->mfg . ' ' . $boat->year.' '. $boat->model}}</u></p>
                    <br/>
                    <div class="row">
                        <div class="col-sm-6">
                            <p class="h3">Order Summary</p>
                        </div>
                        <div class="col-sm-6">
                            <strong>DC</strong> <input  style="display: inline" type="checkbox" class="form-control" value="" name="dealer_cost" id="dealer_cost">


                            <strong>Only DC</strong> <input  style="display: inline" type="checkbox" class="form-control" value="" name="onlydealer_cost" id="onlydealer_cost">
                            {{--                            <p class="h3">Dealer Cost | Retail Price</p>--}}
                        </div>

                        {{--                        <div class="col-sm-8">--}}
                        {{--                            <p class="h3">Dealer Cost | Retail Price</p>--}}
                        {{--                        </div>--}}
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <p class="h5">Tax Invoice: <b>{{ @$invoice->invoice_reference }}</b></p>

                                @if($boat->dc_id !=null)
                                <p class="h5">DC ID:
                                    <b style="margin-top: -15px">
                                        <span id="dc_id_copy">{{ $boat->dc_id }}</span>
                                        <a class="copy-text btn btn-outline-secondary btn-sm" data-clipboard-target="#dc_id_copy"
                                           href="javascript:;">Copy
                                            <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                               aria-hidden="true"></i>
                                        </a>
                                    </b>
                                </p>
                                @endif


                                @if($boat->hull_id !=null)
                                <p class="h5">{{config('labels.hull_label')}}
                                    <b style="margin-top: -15px">
                                        <span id="hull_id_copy">{{ $boat->hull_id }}</span>
                                        <a class="copy-text btn btn-outline-secondary btn-sm" data-clipboard-target="#hull_id_copy"
                                           href="javascript:;">Copy
                                            <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                               aria-hidden="true"></i>
                                        </a>
                                    </b>
                                </p>
                                @endif


                                @if($boat->color !=null)
                                <p id="show_color" style="display: none" class="h5">Color:
                                    <b style="margin-top: -15px">
                                        <span id="color_copy">{{ $boat->color }}</span>
                                        <a class="copy-text btn btn-outline-secondary btn-sm" data-clipboard-target="#color_copy"
                                           href="javascript:;">Copy
                                            <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                               aria-hidden="true"></i>
                                        </a>
                                    </b>
                                </p>
                                @endif


                                @if($boat->engine !=null)
                                <p id="show_engine" class="h5">Engine(s):
                                    <b style="margin-top: -15px">
                                        <span id="engine_copy">{{ $boat->engine }}</span>
                                        <a class="copy-text btn btn-outline-secondary btn-sm" data-clipboard-target="#engine_copy"
                                           href="javascript:;">Copy
                                            <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                               aria-hidden="true"></i>
                                        </a>
                                    </b>
                                </p>
                                @endif

                            {{--                            <p class="h5">Length: _</p>--}}

                                @if($boat->engine_no != null)
                                <p id="show_engine_no" class="h5">{{config('labels.engine_label')}}:
                                    <b style="margin-top: -15px">
                                        <span id="engine_no">{{ $boat->engine_no }}</span>
                                        <a class="copy-text btn btn-outline-secondary btn-sm" data-clipboard-target="#engine_no"
                                           href="javascript:;">Copy
                                            <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                               aria-hidden="true"></i>
                                        </a>
                                    </b>
                                </p>
                                @endif



                                @if($boat->trailer_id != null)
                                <p id="show_trailer" class="h5">{{config('labels.trailer_label')}}:
                                    <b style="margin-top: -15px">
                                        <span id="trailer_id">{{ $boat->trailer_id }}</span>
                                        <a class="copy-text btn btn-outline-secondary btn-sm" data-clipboard-target="#trailer_id"
                                           href="javascript:;">Copy
                                            <i title="Copy" style="color: #BEBEBE" class="fa fa-clipboard"
                                               aria-hidden="true"></i>
                                        </a>
                                    </b>
                                </p>
                                @endif

                            <p id="show_order" class="h5">Order #: <b>{{$boat->order_id}}</b></p>
                            {{--                            <p class="h4">Dealer Stock #: {{$boat->}}</p>--}}
                            {{--                            <p class="h4">PO #: {{$boat->}}</p>--}}
                            <p id="show_req_ship" class="h5">
                                @if(isset($reqShipDate))
                                    Req Ship:  <b>{{ $reqShipDate->format('Y-m-d') }}</b>
                                @else
                                    Req Ship: <b>-</b>
                                @endif
                            </p>
                            <p id="show_order_date" class="h5">Order Date: <b>{{ date('Y-m-d', $orderBy) }}</b></p>
                            {{--                                                        <p class="h5">Quote Date:</p>--}}
                            {{--                                                        <p class="h5">PreProd(U) Date:</p>--}}
                            @if(isset($reqShipDate))
                                <p id="show_req_ship" class="h5">
                                    Req Ship:  <b>{{ $reqShipDate->format('Y-m-d') }}</b>
                                </p>
                            @else
                                {{-- Req Ship: <b>-</b>--}}
                            @endif

                            <p id="show_order_date" class="h5">Order Date: <b>{{ date('Y-m-d', $orderBy) }}</b></p>

                            @if(isset($plannedPre))
                                <p id="show_planned_pre" class="h5">
                                    Pre Prod Conf: <b>{{ $plannedPre->format('Y-m-d') }}</b>
                                </p>
                            @else
                                {{--Pre Prod Conf: <b>-</b>--}}
                            @endif


                            @if(isset($estBuildDate))
                                <p id="show_est_completion" class="h5">
                                    Est Build Date: <b>{{ $estBuildDate->format('Y-m-d') }}</b>
                                </p>
                            @else
                                {{--Est Build Date: <b>-</b>--}}
                            @endif


                            @if(isset($estCompletionDate))
                                <p id="show_est_build" class="h5">
                                    Est Completion Date: <b>{{ $estCompletionDate->format('Y-m-d') }}</b>
                                </p>
                            @else
                                {{-- Est Completion Date: <b>-</b>--}}
                            @endif


                            @if(isset($boatCutOffDate))
                                <p id="show_boat_cut" class="h5">
                                    Boat Cut-Off Date: <b>{{ $boatCutOffDate->format('Y-m-d') }}</b>
                                </p>
                            @else
                                {{-- Boat Cut-Off Date: <b>-</b>--}}
                            @endif


                            @if(isset($shipmentDate))
                                <p id="show_shipment" class="h5">
                                    Date of Shipment: <b>{{ $shipmentDate->format('Y-m-d') }}</b>
                                </p>
                            @else
                                {{--Date of Shipment: <b>-</b>--}}
                            @endif


                            @if(isset($arrivalDate))
                                <p id="show_arrival" class="h5">
                                    Date of Arrival: <b>{{ $arrivalDate->format('Y-m-d') }}</b>
                                </p>
                            @else
                                {{--Date of Arrival: <b>-</b>--}}
                            @endif


                            @if(isset($plannedPostProd))
                                <p id="show_planned" class="h5">
                                    Planned Pre-Prod: <b>{{ $plannedPostProd->format('Y-m-d') }}</b>
                                </p>
                            @else
                                {{-- Planned Pre-Prod: <b>-</b>--}}
                            @endif
                            <p class="h5" id="retail_show">Retail Base Price MFG OPT : <b>${{number_format((float)$total_final_retail_price,2,'.',',')}}</b></p>

                            <div id="dealer_show" style="display: none;">
                                <?php $c = @$invoice->exchange_rate > 0 ? "USD" : "" ?>
                                <p class="h5">{{$c}} Dealer Base Price MFG OPT : <b>${{number_format((float)$total_amount,2,'.',',')}}</b></p>
                                <p class="h5">{{$c}} Sub Total : <b>${{number_format((float)$sum,2,'.',',')}}</b></p>
                                <p class="h5">{{$c}} Total : <b>${{number_format((float)$total_due,2,'.',',')}}</b></p>
                                <?php if(@$invoice->exchange_rate == ""){ ?>
                                <p class="h5">{{$c}} Deposit : <b>${{number_format((float)$usd_deposit,2,'.',',')}}</b></p>
                                <p class="h5">{{$c}} Balance : <b>${{number_format((float)$balance_amount,2,'.',',')}}</b></p>

                                <?php } if(@$invoice->exchange_rate > 0){ ?>
                                <p class="h5">Exchange Rate : <b>{{$invoice->exchange_rate}}</b></p>

                                <p class="h5">AUD Conversion : <b><?php

                                                                      $aud_con = (($total_due) / $invoice->exchange_rate);
                                                                      if(@$preferences->showtax == 2)
                                                                      {
                                                                          $aud_con = ($aud_con*100)/(100+10);
                                                                          // $aud_con = $aud_con;
                                                                      }else{

                                                                          $aud_con = $aud_con;
                                                                      }
                                                                      ?>${{number_format((float)$aud_con,2,'.',',')}}</b></p>
                                <p class="h5">AUD Sub Total : <b>${{$audinvoiceitems}}</b></p>
                                <p class="h5">AUD GST : <b>   <?php $aud_gst = ($aud_con + $aud_gstamount) * 0.1; ?>
                                        ${{number_format((float)$aud_gst,2,'.',',')}}</b></p>
                                <p class="h5">AUD Total : <b><?php //$aud_con = ($total_due/$invoice->exchange_rate + $audinvoiceitems);
                                        // $aud_gst = ($total_due/$invoice->exchange_rate + $audinvoiceitems) * 0.1;
                                        $aud_f = $aud_con + $aud_gst +  $audinvoiceitems;
                                        ?> ${{number_format((float)$aud_f,2,'.',',')}}</b></p>
                                <p class="h5">AUD Deposit : <b>${{number_format((float)$aud_diposit,2,'.','',)}}</b></p>
                                <p class="h5">AUD Balance : <b> <?php //$aud_con = ($total_due/$invoice->exchange_rate + $audinvoiceitems);
                                        // $aud_gst = ($total_due/$invoice->exchange_rate + $audinvoiceitems) * 0.1;
                                        $aud_total = $aud_con + $aud_gst +  $audinvoiceitems - $aud_diposit;
                                        ?>
                                        ${{number_format((float)$aud_total,2,'.',',')}}</b></p>


                                <?php } ?>



                            <!--                            <p class="h5">Price: <b>${{ $boat->total_amount }}</b></p>-->

                                {{--                            <p class="h5">Shipped Date:</p>--}}
                                {{--                            <p class="h5">Received Date:</p>--}}
                                {{--                            <p class="h5">Delivered Date:</p>--}}
                                {{--                            <p class="h5">Owned Date: {{ $address->name }}</p>--}}
                            </div>
                        </div>
                        {{--                        <div class="col-sm-8">--}}
                        {{--                            <p class="h5">Product Price: <b>${{ $model->retail_price }}</b></p>--}}
                        {{--                            <p class="h5">Dealer Discount %:</p>--}}
                        {{--                            <p class="h5">Dealer COD Discount %:</p>--}}
                        {{--                            <p class="h5">Dealer Flat Discount:</p>--}}
                        {{--                            <p class="h5">Dealer Base Price: <b>${{ $model->dealer_price }}</b></p>--}}
                        {{--                            <p class="h5">Mfg OPT. Total (minus base option):</p>--}}
                        {{--                            <p class="h5">Dealer OPT. Total:</p>--}}
                        {{--                            <p class="h5">Custom OPT. Price (taxable):</p>--}}
                        {{--                            <p class="h5">Trailer Price*:</p>--}}
                        {{--                            <p class="h5">Trade-In Value:</p>--}}
                        {{--                            <p class="h5">Total Taxable SRP Price:</p>--}}
                        {{--                            <p class="h5">Custom OPT. Price (non-taxable):</p>--}}
                        {{--                            <p class="h5">Dealer Overall Discount % (excl. *):</p>--}}
                        {{--                            <p class="h5">Total SRP Price:</p>--}}
                        {{--                            <p class="h5">Product Retail Price:</p>--}}
                        {{--                            <p class="h5">Freight (Not Taxed):</p>--}}
                        {{--                            <p class="h5">Prep (Not Taxed):</p>--}}
                        {{--                            <p class="h5">Sales Taxed (0%):</p>--}}
                        {{--                            <p class="h5">Total Retail Price: <b>${{ $boat->total_amount }}</b></p>--}}
                        {{--                        </div>--}}
                    </div>

                        <br>

                    <br/>
                    <p class="h4">Manufacturer Options</p>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th class="" width="70%">Description</th>
                                    <th class="dealer_column" width="12%">Part Number</th>
                                    <th class="dealer_column" width="9%"  id="dealer_column" style="display: none;">Dealer Price</th>
                                    <th class="dealer_column" width="9%"  id="oldretail_column">Retail Price</th>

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
                                    <td class="text-right" id="oldretail_column">${{ number_format((float)$Finalretailprice,2,'.',',') }}</td>

                                </tr>
                                </tbody>
                                <thead>
                                <tr>
                                    <th colspan="4" style="background-color: transparent !important; color: #ffffff;height: 15px;border: 0px solid !important;" height="15px"></th>
                                </tr>
                                </thead>
                                <tr>
                                    <th width="75%">Description</th>
                                    <th class="" width="11%">Part Number</th>
                                    <td width="7%" class="dealer_column" style="display: none; text-align: left !important;"
                                        id="olddealer_column">Dealer  Price
                                    </td>
                                    <!--                                <th width="15%" class="text-right" id="dealer_column" style="display: none;">Current Dealer Price</th>-->
                                    <th width="7%" id="oldretail_column" class="text-left">Retail Price</th>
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
                                            <tr>
                                                <td style="border: 1px solid #2d2e33"
                                                    content="{{ $bottom2['id'] }}">{{ $bottom2['description'] }}</td>
                                                <td style="border: 1px solid #2d2e33;"
                                                    class="">{{ $bottom2['part_number'] }}</td>
                                                <td class="text-right" id="olddealer_column"
                                                    style="display: none;">
                                                    @if($bottom2['oldprice'] != "")
                                                        ${{number_format((float)$bottom2['oldprice'],2,'.',',')}}
                                                    @endif</td>
                                            <!--                                                        <td style="border: 1px solid #2d2e33;display: none;" class="text-right" id="dealer_column" >${{ number_format((float)$bottom2['price'],2,'.',',') }}</td>-->
                                                <td class="text-right" id="oldretail_column"
                                                >@if($bottom2['oldretail_price'] != "")
                                                        ${{number_format((float)$bottom2['oldretail_price'],2,'.',',')}}
                                                    @endif</td>

                                            <!--                                                        <td style="border: 1px solid #2d2e33;" class="text-right" >${{ number_format((float)$bottom2['retail_price'],2,'.',',') }}</td>-->

                                            </tr>
                                            <?php if($boattrailerid == $bottom2[ 'id' ]) { ?>

                                            @foreach($boatarts as $top)
                                                <thead class="thead-dark spacing">
                                                <tr><th colspan="8">{{ $key1 }}</th></tr>
                                                @foreach($top as $key => $bottom1)
                                                    <?php
                                                    $key1 = str_replace('Manufacturer Options for', '', $key);
                                                    $key1 = str_replace('(Must Select 1)', '', $key1);
                                                    $key1 = str_replace('(Select 0 or more)', '', $key1);
                                                    $key1 = str_replace('(Select 0 or 1)', '', $key1);
                                                    $key1 = str_replace('(Must Select at least 1)', '', $key1);
                                                    $key1 = str_replace('(Must Select All)', '', $key1);
                                                    ?>

                                                {{--    <tr class="thead-dark">
                                                        <th colspan="4">{{ $key1 }}</th>
                                                    </tr>--}}

                                                    @foreach($bottom1 as $bottom2)
                                                        <tr>
                                                            <td style="border: 1px solid #2d2e33"
                                                                content="{{ $bottom2['id'] }}">{{ $bottom2['description'] }}</td>
                                                            <td style="border: 1px solid #2d2e33;">{{ $bottom2['part_number'] }}</td>
                                                            <td class="text-right" id="olddealer_column"
                                                                style="display: none;">
                                                                @if($bottom2['oldprice'] != "")
                                                                    ${{number_format((float)$bottom2['oldprice'],2,'.',',')}}
                                                                @endif</td>
                                                        <!--                                            <td style="border: 1px solid #2d2e33;display: none;" class="text-right" id="dealer_column" >${{ number_format((float)$bottom2['price'],2,'.','') }}</td>-->
                                                            <td class="text-right" id="oldretail_column"
                                                            >@if($bottom2['oldretail_price'] != "")
                                                                    ${{number_format((float)$bottom2['oldretail_price'],2,'.',',')}}
                                                                @endif</td>
                                                        <!--                                            <td style="border: 1px solid #2d2e33;" class="text-right" >${{ number_format((float)$bottom2['retail_price'],2,'.','') }}</td>-->

                                                        </tr>
                                                        <?php if ($boattrailerid == $bottom2[ 'id' ]) { ?>


                                                <?php } ?>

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
                                        <th colspan="4" style="background-color: transparent !important; color: #ffffff;height: 15px;border: 0px solid !important;" height="15px"></th>
                                    </tr>
                                </thead>
                                <tr class="thead-dark">
                                    <th colspan="4">Miscellaneous Items</th>
                                </tr>
                                <tr>
                                    <th width="75%">Description</th>
                                    <th width="11%" class="dealer_column">Part Number</th>
                                    <th width="7%" class="dealer_column" id="dealer_column" style="display: none;">Dealer
                                        Price
                                    </th>
                                    <th width="7%" class="dealer_column" id="oldretail_column">Retail Price</th>

                                </tr>
                                @foreach($customboatitems as $customboatitems)
                                    <tr>
                                        <td style="border: 1px solid #2d2e33"
                                            content="{{ $customboatitems->id }}">{{$customboatitems->description}}</td>
                                        <td style="border: 1px solid #2d2e33;"
                                            class="">{{$customboatitems->part_number}}</td>
                                        <td style="border: 1px solid #2d2e33;display: none;" class=""
                                            id="dealer_column"></td>
                                        <td style="border: 1px solid #2d2e33;" class="text-right" id="oldretail_column">
                                            ${{number_format((float)$customboatitems->price,2,'.',',')}}</td>

                                    </tr>
                                @endforeach
                            </table>
                        </div>
                        {{--<div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th class="" width="75%">Description</th>
                                    <th class="dealer_column" width="7%"  id="dealer_column" style="display: none;">Dealer Price</th>
                                    <th class="dealer_column" width="7%" >Retail Price</th>
                                    <th class="dealer_column" width="11%">Part Number</th>
                                </tr>
                                <tr>
                                    <th colspan="4" style="background-color: #1a4d80 !important; color: #ffffff;">
                                        Base Price
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>{{ $boat->mfg  }} {{ $boat->year  }} {{ $boat->model  }}</td>
                                    <td class="text-right" id="dealer_column" style="display: none;">
                                        ${{ number_format((float)$price,2,'.',',') }}</td>
                                    <td class="text-right">${{ number_format((float)$Finalretailprice,2,'.',',') }}</td>
                                    <td></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th width="75%">Description</th>
                                    <th width="7%" class="dealer_column" style="display: none; text-align: left !important;"
                                        id="olddealer_column">Dealer
                                        Price
                                    </th>
                                    <!--                                <th width="15%" class="text-right" id="dealer_column" style="display: none;">Current Dealer Price</th>-->
                                    <th width="7%" class="text-left dealer_column">Retail Price</th>
                                    <!--                                <th width="15%"  class="text-right">Current Retail Price</th>-->
                                    <th class="dealer_column" width="11%">Part Number</th>
                                </tr>
                                </thead>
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
                                            <tr>
                                                <td style="border: 1px solid #2d2e33"
                                                    content="{{ $bottom2['id'] }}">{{ $bottom2['description'] }}</td>
                                                <td class="text-right" id="olddealer_column"
                                                    style="display: none;">
                                                    @if($bottom2['oldprice'] != "")
                                                        ${{number_format((float)$bottom2['oldprice'],2,'.',',')}}
                                                    @endif</td>
                                            <!--                                                        <td style="border: 1px solid #2d2e33;display: none;" class="text-right" id="dealer_column" >${{ number_format((float)$bottom2['price'],2,'.',',') }}</td>-->
                                                <td class="text-right"
                                                >@if($bottom2['oldretail_price'] != "")
                                                        ${{number_format((float)$bottom2['oldretail_price'],2,'.',',')}}
                                                    @endif</td>

                                            <!--                                                        <td style="border: 1px solid #2d2e33;" class="text-right" >${{ number_format((float)$bottom2['retail_price'],2,'.',',') }}</td>-->
                                                <td style="border: 1px solid #2d2e33;"
                                                    class="">{{ $bottom2['part_number'] }}</td>
                                            </tr>
                                            <?php if($boattrailerid == $bottom2[ 'id' ]) { ?>

                                            @foreach($boatarts as $top)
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
                                                        <tr>
                                                            <td style="border: 1px solid #2d2e33"
                                                                content="{{ $bottom2['id'] }}">{{ $bottom2['description'] }}</td>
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
                                                            <td style="border: 1px solid #2d2e33;">{{ $bottom2['part_number'] }}</td>
                                                        </tr>
                                                        <?php if ($boattrailerid == $bottom2[ 'id' ]) { ?>


                                                <?php } ?>

                                                    @endforeach
                                                @endforeach

                                            @endforeach


                                            <?php } ?>
                                        @endforeach
                                    @endforeach

                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                <tr class="thead-dark">
                                    <th colspan="4">Miscellaneous Items</th>
                                </tr>
                                </thead>
                                <tr>
                                    <th width="75%">Description</th>
                                    <th width="7%" class="text-right dealer_column" id="dealer_column" style="display: none;">Dealer
                                        Price
                                    </th>
                                    <th width="7%" class="text-right dealer_column">Retail Price</th>
                                    <th width="11%" class="dealer_column">Part Number</th>
                                </tr>
                                </thead>
--}}{{--                                @foreach($customboatitems as $customboatitems)--}}{{--

--}}{{--                                    <tr>--}}{{--
--}}{{--                                        <td style="border: 1px solid #2d2e33"--}}{{--
--}}{{--                                            content="{{ $customboatitems->id }}">{{$customboatitems->description}}</td>--}}{{--
--}}{{--                                        <td style="border: 1px solid #2d2e33;display: none;" class=""--}}{{--
--}}{{--                                            id="dealer_column"></td>--}}{{--
--}}{{--                                        <td style="border: 1px solid #2d2e33;" class="text-right">--}}{{--
--}}{{--                                            ${{number_format((float)$customboatitems->price,2,'.',',')}}</td>--}}{{--
--}}{{--                                        <td style="border: 1px solid #2d2e33;"--}}{{--
--}}{{--                                            class="">{{$customboatitems->part_number}}</td>--}}{{--
--}}{{--                                    </tr>--}}{{--

--}}{{--                                    </tr>--}}{{--


--}}{{--                                @endforeach--}}{{--

                            </table>
                        </div>--}}
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/clipboard.js/1.5.12/clipboard.min.js"></script>
    <script>
        $(document).ready(function () {

            new Clipboard('.copy-text');
            let freight_service = $('#freight_service').text();

            //Hide
            //Hide
            $('#show_color').css('display', 'none');
            $('#show_engine').css('display', 'none');
            $('#show_engine_no').css('display', 'none');
            $('#show_trailer').css('display', 'none');
            $('#show_order').css('display', 'none');
            $('#show_req_ship').css('display', 'none');
            $('#show_order_date').css('display', 'none');
            $('#show_planned_pre').css('display', 'none');
            $('#show_est_build').css('display', 'none');
            $('#show_est_completion').css('display', 'none');
            $('#show_boat_cut').css('display', 'none');
            $('#show_shipment').css('display', 'none');
            $('#show_arrival').css('display', 'none');
            $('#show_planned').css('display', 'none');

            $(document).on('change', "#dealer_cost", function (){


                if($("#onlydealer_cost").is(":checked"))
                {
                    $("#onlydealer_cost").trigger('click');
                    $("#dealer_cost").trigger('click');
                }
                var isChecked = $("#dealer_cost").is(":checked");
                if (isChecked) {

                    var allElements= document.querySelectorAll('[id="dealer_column"]');
                    new_display_value = "table-cell";
                    for(i=0;i<allElements.length;i++){
                        allElements[i].style.display=new_display_value;
                    }

                    var allElements = document.querySelectorAll('[id="olddealer_column"]');

                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.display = new_display_value;
                    }

                    $("#dealer_show").css({"display": "block"});

                    $("#pdf_download").attr("href", "/admindashboard/{{$boat->order_id}}/pdf?showdealer=1");

                    //Show
                    $('#show_color').css('display', 'block');
                    $('#show_engine').css('display', 'block');
                    $('#show_engine_no').css('display', 'block');
                    $('#show_trailer').css('display', 'block');
                    $('#show_order').css('display', 'block');
                    $('#show_req_ship').css('display', 'block');
                    $('#show_order_date').css('display', 'block');
                    $('#show_planned_pre').css('display', 'block');
                    $('#show_est_build').css('display', 'block');
                    $('#show_est_completion').css('display', 'block');
                    $('#show_boat_cut').css('display', 'block');
                    $('#show_shipment').css('display', 'block');
                    $('#show_arrival').css('display', 'block');
                    $('#show_planned').css('display', 'block');
                } else {

                    var allElements= document.querySelectorAll('[id="dealer_column"]');
                    new_display_value = "none";
                    for(i=0;i<allElements.length;i++){
                        allElements[i].style.display=new_display_value;
                    }

                    var allElements = document.querySelectorAll('[id="olddealer_column"]');
                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.display = new_display_value;
                    }
                    $("#dealer_show").css({"display": "none"});
                    $("#pdf_download").attr("href", "/admindashboard/{{$boat->order_id}}/pdf?showdealer=0");

                    //Hide
                    $('#show_color').css('display', 'none');
                    $('#show_engine').css('display', 'none');
                    $('#show_engine_no').css('display', 'none');
                    $('#show_trailer').css('display', 'none');
                    $('#show_order').css('display', 'none');
                    $('#show_req_ship').css('display', 'none');
                    $('#show_order_date').css('display', 'none');
                    $('#show_planned_pre').css('display', 'none');
                    $('#show_est_build').css('display', 'none');
                    $('#show_est_completion').css('display', 'none');
                    $('#show_boat_cut').css('display', 'none');
                    $('#show_shipment').css('display', 'none');
                    $('#show_arrival').css('display', 'none');
                    $('#show_planned').css('display', 'none');
                }

            })


            $(document).on('change', "#onlydealer_cost", function (){

                if($("#dealer_cost").is(":checked"))
                {
                    $("#dealer_cost").trigger('click');
                    $("#onlydealer_cost").trigger('click');
                }
                var isChecked = $("#onlydealer_cost").is(":checked");
                if (isChecked) {

                    var allElements= document.querySelectorAll('[id="dealer_column"]');
                    new_display_value = "table-cell";
                    for(i=0;i<allElements.length;i++){
                        allElements[i].style.display=new_display_value;
                    }

                    var allElements= document.querySelectorAll('[id="olddealer_column"]');
                    new_display_value = "table-cell";
                    for(i=0;i<allElements.length;i++){
                        allElements[i].style.display=new_display_value;
                    }


                    var allElements = document.querySelectorAll('[id="oldretail_column"]');
                    new_display_value = "none";
                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.display = new_display_value;
                    }

                    $("#dealer_show").css({"display": "block"});
                    $("#retail_show").css({"display": "none"});

                    $("#pdf_download").attr("href", "/admindashboard/{{$boat->order_id}}/pdf?showdealer=2");

                    //Show
                    $('#show_color').css('display', 'block');
                    $('#show_engine').css('display', 'block');
                    $('#show_engine_no').css('display', 'block');
                    $('#show_trailer').css('display', 'block');
                    $('#show_order').css('display', 'block');
                    $('#show_req_ship').css('display', 'block');
                    $('#show_order_date').css('display', 'block');
                    $('#show_planned_pre').css('display', 'block');
                    $('#show_est_build').css('display', 'block');
                    $('#show_est_completion').css('display', 'block');
                    $('#show_boat_cut').css('display', 'block');
                    $('#show_shipment').css('display', 'block');
                    $('#show_arrival').css('display', 'block');
                    $('#show_planned').css('display', 'block');
                } else {

                    var allElements= document.querySelectorAll('[id="dealer_column"]');
                    new_display_value = "none";
                    for(i=0;i<allElements.length;i++){
                        allElements[i].style.display=new_display_value;
                    }

                    var allElements= document.querySelectorAll('[id="olddealer_column"]');
                    new_display_value = "none";
                    for(i=0;i<allElements.length;i++){
                        allElements[i].style.display=new_display_value;
                    }

                    var allElements = document.querySelectorAll('[id="oldretail_column"]');
                    new_display_value = "table-cell";
                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.display = new_display_value;
                    }
                    $("#dealer_show").css({"display": "none"});
                    $("#retail_show").css({"display": "block"});

                    $("#pdf_download").attr("href", "/admindashboard/{{$boat->order_id}}/pdf?showdealer=0");

                    //Hide
                    $('#show_color').css('display', 'none');
                    $('#show_engine').css('display', 'none');
                    $('#show_engine_no').css('display', 'none');
                    $('#show_trailer').css('display', 'none');
                    $('#show_order').css('display', 'none');
                    $('#show_req_ship').css('display', 'none');
                    $('#show_order_date').css('display', 'none');
                    $('#show_planned_pre').css('display', 'none');
                    $('#show_est_build').css('display', 'none');
                    $('#show_est_completion').css('display', 'none');
                    $('#show_boat_cut').css('display', 'none');
                    $('#show_shipment').css('display', 'none');
                    $('#show_arrival').css('display', 'none');
                    $('#show_planned').css('display', 'none');
                }

            })
        });
    </script>
    @endpush
@endsection
