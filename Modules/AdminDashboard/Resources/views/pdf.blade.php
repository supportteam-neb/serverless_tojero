<!doctype html>
<html>
<head>
    <title>PDF</title>
    <meta http-equiv="Content-Type" content="charset=utf-8"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style type="text/css">
        @font-face {
            font-family: 'yourfont'; /
        src: url({{ storage_path('fonts/Roboto-Regular.ttf') }}) format('truetype');
            font-weight: 400;
            font-style: normal;

        }

        body {
            font-family: 'Poppins', sans-serif;

        }
        .main-top.invoice-top1 table {
            border-collapse: collapse;
        }
        .main-top.invoice-top1 table th, td {
            padding: 3px 5px;
        }


        .row.part-order-main.bill strong {
            margin-top: -15px !important;
            display: inline-block !important;

        }

        .main-top {
            margin: 0 0 30px;
        }

        h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            color: #000;
            text-decoration: none;
            font-style: italic;

        }

        .main-top th {
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            text-align: left;
            font-style: italic;
            border-bottom: 1px solid #000;
        }

        .main-top td {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            line-height: 1em;
        }

        .main-top td:nth-child(n) {
            text-align: left;
        }

        .main-top td:nth-child(2) {
            text-align: right;
        }

        .main-top td:nth-child(3) {
            text-align: right;
        }

        .main-top td:nth-child(4) {
            text-align: right;
        }

        .top-header td {
            text-align: left;
            font-size: 12px;
        }

        .top-header td:nth-child(1) {
            text-align: left;
        }

        .top-header td:nth-child(2) {
            text-align: center;
        }

        .top-header td:nth-child(3) {
            text-align: right;
        }

        .top-header p {
            line-height: 1em;
        }

        .top-header span {
            line-height: 1em;
            font-size: 12px;
        }

        .top-header table {
            border: 1px solid #000;
            margin-bottom: 0px;
        }

        .main-top2 table {
            width: 100%;
            border-collapse: collapse;
        }

        .main-top2 td, .main-top2 th {
            border: 1px solid #ddd;
            padding: 0px;
        }

        .main-top2 th {
            font-family: 'Poppins', sans-serif;
            text-align: left;
            font-size: 12px;

        }


        .main-top2 td:nth-child(n) {
            text-align: left;
        }

        .main-top2 td:nth-child(2) {
            text-align: right;
        }

        .main-top2 td:nth-child(3) {
            text-align: right;
        }

        .main-top2 td:nth-child(4) {
            text-align: right;
        }

        .manuf-1 th {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            text-align: left;


        }

        .main-top2 td {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            line-height: 1em;
        }

        .manufacturer-tagline {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            text-align: left;
            font-style: italic;
            text-decoration: none;
            font-weight: bold;


        }
        div.breakNow {
            page-break-inside:avoid;  page-break-after:always;
        }
        footer {
            text-align: right !important;
            font-size: 10px;
            position: fixed;
            bottom: -60px;
            left: 0px;
            right: 0px;
            height: 50px;

        }
        .site-logos img {
            width: 170px;
        }
        .site-logos {
            margin: 0 auto;
            text-align: center;
        }
        .text-right {
            text-align: right!important;
        }

    </style>

    <style type="text/css">
        .order-text b {
            padding-left: 0px !important;
        }
        .order-text abbr {
            width: 150px;
            display: inline-block;
        }
        .order-text.last {
            padding-bottom: 5px !important;
        }
        }
        .order-line {
            border-bottom: 0.2px solid #adadad !important;
        }
        .order-text b {
            padding-left: 10px !important;
        }

        .order-line  {
            vertical-align: middle;
            padding:3px 5px ;
        }

        .order-line.first {
            padding:4px 5px 3px !important;
            vertical-align: middle;
            border-top: 0.2px solid #000 !important;
            margin-top: 5px;
        }
        .order-line.last {
            vertical-align: middle;
            border-bottom: 1px solid #000;
            padding:4px 6px 0px !important;

        }
        .text-right.order-top {
            border-top: 0.2px solid #000 !important;
            position: relative;
            top: -2px;
        }
        .text-right.order-line {

        }
        .order-line {
            border-bottom: 0.2px solid #adadad !important;
        }
        .text-right.order-line.one {
            border-top: 0.2px solid #000 !important;

        }
        .order-line.one {
            border-top: 0.2px solid #000 !important;

        }
        .main-top .order-text b:nth-child(1) {
            font-weight: normal;
            vertical-align: middle;
            position: relative;
            top: -8px;
        }

        .main-top .order-text b {
            position: relative !important;
            top: -4.5px !important;
        }
    </style>

</head>
<body>
<?php $dealer_price = @$_GET['showdealer'];

if($dealer_price == ""){

    $dealer_price = 0;
}

?>
<div class="top-header">
    <div class="site-logos">
        @if($bucketimagelogo)

            <p style="text-align: center"><img src="{{ $bucketimagelogo }}" class="" alt="Hullplan"></p>

        @else
            <p style="text-align: center"><img src="{{ public_path('img/img_1.png') }}" class="" alt="Hullplan" height="35px" width="80px"></p>
        @endif


        <table style="width: 100%">
            <tr>
                <td>
                    <span>{{ $parentusercheck->name }}</span><br>
                    <span>Printed By: {{ $user->name }}</span><br>
                    <span>{{ $parentusercheck->phone }}</span>
                </td>
                <td></td>
                <td>
                    <span>{{ $parentusercheck->address }}</span><br>
                    <span>{{ $parentusercheck->state }} <?php echo "$country->name($country->sortname)"; ?></span><br>
                    <span>{{ $parentusercheck->city }} {{ $parentusercheck->zip }}</span><br>


                </td>

            </tr>
        </table>
    </div>
    @if($invoice->invoice_reference !="")
        <p style="text-align: right"><strong>Tax Invoice: {{ @$invoice->invoice_reference }}</strong></p>
    @endif

    <h1 style=" text-align: center;" ;>{{ $boat->mfg. ' ' . $boat->year.' '. $boat->model}}</h1>

    <br/>

    <div class="col-p">
        <div class="main-top invoice-top1">
            <table style="width: 100%">
                <thead>
                <tr>
                    <th style="text-align: left; border: none;background: #d8d8d8; border-bottom: 1px solid #000; padding: 3px 5px;">Order Summary </th>
                    <th style="text-align: left; border: none;background: #d8d8d8; border-bottom: 1px solid #000; padding: 3px 5px;">&nbsp;</th>
                    {{--                <th style="text-align: right;">Dealer Cost</th>--}}
                    {{--                <th style="text-align: right;">Retail Price</th>--}}
                </tr>
                </thead>
                <tbody>
                @if($boat->dc_id != "")
                    <tr>
                        <td class="order-text" style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important; "><abbr>DC ID: </abbr></td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{$boat->dc_id}}</td>
                        {{--                <td>Product Price:</td>--}}
                        {{--                <td>${{ $model->retail_price }}</b></td>--}}


                    </tr>
                @endif
                @if($boat->hull_id != "")
                    <tr>
                        <td class="order-text" style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;"><abbr>{{config('labels.hull_label')}}: </abbr><b></b></td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{$boat->hull_id}}</td>
                        {{--                <td>-</td>--}}
                        {{--                <td>-</td>--}}
                    </tr>
                @endif
                <?php
                $dealer_price = @$_GET['showdealer'];
                if($dealer_price == "1"){
                    ?>
                @if($boat->color != "")

                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;"><abbr>Color: </abbr><b></b></td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{$boat->color}}</td>
                        {{--                <td>-</td>--}}
                        {{--                <td>-</td>--}}
                    </tr>
                @endif
                @if($boat->engine != "")
                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;"><abbr>Engine(s):</abbr><b></b></td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{$boat->engine}}</td>
                        {{--                <td>-</td>--}}
                        {{--                <td>-</td>--}}
                    </tr>
                @endif
                @if($boat->engine_no != "")
                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">{{config('labels.engine_label')}}: <b><abbr></abbr></b></td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{$boat->engine_no}}</td>
                        {{--                <td>-</td>--}}
                        {{--                <td>-</td>--}}
                    </tr>
                @endif
                @if($boat->trailer_id != "")
                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;"><abbr>{{config('labels.trailer_label')}}: </abbr><b></b></td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{$boat->trailer_id}}</td>
                        {{--                <td>${{ $model->dealer_price }}</b></td>--}}
                        {{--                <td>-</td>--}}
                    </tr>
                @endif
                @if($boat->order_id != "")
                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;"><abbr>Order #: </abbr><b></b></td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{$boat->order_id}}</td>
                        {{--                <td>-</td>--}}
                        {{--                <td>-</td>--}}
                    </tr>
                @endif
                @if($boat->req_ship != "")
                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;"><abbr>Req. Ship Date:</abbr><b></b></td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->req_ship }}</td>
                        {{--                <td>-</td>--}}
                        {{--                <td>-</td>--}}
                    </tr>
                @endif
                @if($boat->ordered_by != "")
                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;"><abbr>Order Date:</abbr><b></b></td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->ordered_by }}</td>
                        {{--                <td>-</td>--}}
                        {{--                <td>-</td>--}}
                    </tr>
                @endif
                @if($boat->planned_pre_prod != "")
                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;"><abbr>Planned PreProd Date:</abbr><b></b></td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->planned_pre_prod }}</td>
                        {{--                <td>-</td>--}}
                        {{--                <td>-</td>--}}
                    </tr>
                @endif
                @if($boat->planned_pre_prod != "")
                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;"><abbr>Est. Ship. Date: </abbr><b></b></td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->planned_pre_prod }}</td>
                        {{--                <td>Total Retail Price:</td>--}}

                        {{--                <td>${{ $boat->total_amount }}</b></td>--}}
                    </tr>
                @endif
                    <?php
                }
                ?>

                <?php if(@$dealer_price != 2){ ?>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" >Retail Base Price MFG OPT :	</td>
                    <td id="upper_total_due" style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;" >
                        ${{number_format((float)$total_final_retail_price,2,'.',',')}}

                    </td>

                </tr>
                <?php } ?>

                <?php if(@$dealer_price == 1 || @$dealer_price == 2){ ?>
                    <?php $c = @$invoice->exchange_rate > 0 ? "USD" : "" ?>
                @if(@$invoice->exchange_rate == "")
                    <tr>

                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">{{$c}} Dealer Base Price MFG OPT :</td>
                        <td id="upper_total_due" class="text-right" style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;" >
                            ${{number_format((float)$total_amount,2,'.',',')}}

                        </td>

                    </tr>
                    <tr>

                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" >{{$c}} Sub Total :</td>
                        <td id="upper_total_due" class="text-right" style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">
                            ${{number_format((float)$sum,2,'.',',')}}

                        </td>

                    </tr>
                    <tr>

                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">{{$c}} Total :</td>
                        <td id="upper_total_due" class="text-right" style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">
                            ${{number_format((float)$total_due,2,'.',',')}}
                        </td>

                    </tr>
                @endif
                    <?php if(@$invoice->exchange_rate == ""){ ?>



                <tr class="order-line">

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">{{$c}} Deposit :</td>
                    <td id="upper_total_due" class="text-right" style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">
                        ${{number_format((float)$usd_deposit,2,'.',',')}}
                    </td>

                </tr>
                <tr >

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">{{$c}} Balance :</td>
                    <td id="upper_total_due" class="text-right" style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">
                        ${{number_format((float)$balance_amount,2,'.',',')}}
                    </td>

                </tr>

                <?php } if(@$invoice->exchange_rate > 0){ ?>

                @if(@$preferences->selectexchange == "1")

                    <tr >
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Exchange Rate :</td>
                        <td id="upper_total_due" class="text-right" style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{number_format((float)$invoice->exchange_rate,2,'.',',')}}</td>
                    </tr>

                @endif
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" >AUD Conversion</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                                                                   <span id="aud_conversion">
                                                                       <?php

                                                                           $aud_con = (($total_due) / $invoice->exchange_rate);
                                                                           if(@$preferences->showtax == 2)
                                                                           {
                                                                               $aud_con = ($aud_con*100)/(100+10);
                                                                               $aud_con = $aud_con + ($aud_con*0.1);
                                                                           }else{

                                                                               $aud_con = $aud_con;
                                                                           }
                                                                           ?>
                                                                       ${{number_format((float)$aud_con,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                    </td>

                </tr>

                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">{{--AUD {{ $order->mfg . ' ' . $order->year.' '. $order->model }} - --}}Base Price</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                                                            <span id="aud_conversion">
                                                                <?php
                                                                    $audbaseprice = ($basedealerprice/$invoice->exchange_rate);
                                                                    if(@$preferences->showtax == 2)
                                                                    {
                                                                        $audbaseprice = ($audbaseprice*100)/(100+10);
                                                                        $audbaseprice = $audbaseprice + ($audbaseprice*0.1);
                                                                    }else{

                                                                        $audbaseprice = $audbaseprice;
                                                                    }

                                                                    // $audbaseprice = ($total_due/$invoice->exchange_rate);


                                                                    ?>
                                                                ${{number_format((float)$audbaseprice,2,'.',',')}}

                                                            </span>
                    </td>

                </tr>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">{{--AUD {{ $order->mfg . ' ' . $order->year.' '. $order->model }} - --}}Manufacturer Options Total</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                                                            <span id="aud_conversion">
                                                                <?php //$aud_con = (($total_due - $price)/$invoice->exchange_rate);

                                                                    $audmanf = (($total_due - $basedealerprice)/$invoice->exchange_rate);
                                                                    if(@$preferences->showtax == 2)
                                                                    {
                                                                        $audmanf = ($audmanf*100)/(100+10);
                                                                        $audmanf = $audmanf + ($audmanf*0.1);
                                                                    }else{

                                                                        $audmanf = $audmanf;
                                                                    }

//$audmanf = (($total_due - $price)/$invoice->exchange_rate);
                                                                    ?>
                                                                ${{number_format((float)$audmanf,2,'.',',')}}

                                                            </span>
                    </td>

                </tr>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Additional Item Total</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">

                        ${{number_format((float)$audinvoiceitems,2,'.',',')}}
                        {{--                                                            ${{$invoice->amount}}--}}
                    </td>

                </tr>

                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Sub Total</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">

                            <?php

                            if(@$preferences->showtax == 2)
                            {
                                $basepricetotal  = ($audbaseprice*100)/(100+10);
                                $optionstotal = ($audmanf*100)/(100+10);
                            }else{

                                $basepricetotal  = $audbaseprice;
                                $optionstotal = $audmanf;
                            }



                            $sub_total = $basepricetotal+ $optionstotal+$audinvoiceitemgst;  ?>
                        ${{number_format((float)$sub_total,2,'.',',')}}
                        {{--                                                            ${{$invoice->amount}}--}}
                    </td>

                </tr>

                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD GST</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                                                                   <span id="aud_gst">
                                                                       <?php

                                                                           if(@$preferences->showtax == 2)
                                                                           {
                                                                               $audinvoiceitemgst = $audinvoiceitems -$audinvoiceitemgst;
                                                                           }else{

                                                                               $audinvoiceitemgst = $aud_gstamount;
                                                                           }

                                                                           $aud_gst = ($basepricetotal+ $optionstotal) * 0.1;

                                                                           $aud_gst = $aud_gst+$audinvoiceitemgst;
                                                                           ?>
                                                                       ${{number_format((float)($aud_gst),2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                    </td>

                </tr>

                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Total</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                                                                   <span id="aud_deposit"
                                                                         style="font-weight: 600;">

                                                                        <?php //$aud_gst = (($total_due+$audinvoiceitems)/$invoice->exchange_rate) * 0.1;
                                                                           $aud_final = $sub_total + $aud_gst; ?>
                                                                      <b> ${{number_format((float)$aud_final,2,'.',',')}}</b>
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                    </td>

                </tr>

                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Deposit</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                                                                   <span id="aud_deposit"
                                                                         style="color: #e02d1b; font-weight: 600;">
                                                                       ${{number_format((float)$aud_diposit,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                    </td>

                </tr>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Balance</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                                                                   <span id="aud_total"
                                                                         style="color: #e02d1b; font-weight: 600;">
                                                                       <?php //$aud_con = ($total_due/$invoice->exchange_rate) ;
                                                                           // $aud_gst = (($total_due+$audinvoiceitems)/$invoice->exchange_rate) * 0.1;
                                                                           $aud_total = $sub_total + $aud_gst - $aud_diposit;
                                                                           ?>
                                                                       ${{number_format((float)$aud_total,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                    </td>

                </tr>

                <?php } } ?>


                </tbody>
            </table>
        </div>
    </div>


    <!--    <footer>
        {{ date('l, F j, Y') }}  {{ date('h:i:s A') }}
    </footer>-->
    <div class="breakNow"></div>
    <p style="font-size: 20px; "><u>Manufacturer Options </u></p>
    <style type="text/css">
        .main-top.admin-css table { border: none important; }
    </style>
    <div class="main-top admin-css" >
        <table style="width: 100%" width="100%"  style="border: none !important;">
            <thead>

            <?php if(@$dealer_price == 1){ ?>
            <tr class="dealer-price" >
                <th width="50%" >Description</th>
                <th width="20%" style="text-align:left;">Part Number</th>
                <th width="15%" class="text-right" id="dealer_column">Dealer Price</th>
                <th width="15%" class="text-right">Retail Price</th>

            </tr>
            <?php } elseif(@$dealer_price == 2){ ?>
            <tr class="dealer-price">
                <th width="50%">Description</th>
                <th width="25%" style="text-align:left;">Part Number</th>
                <th width="25%" class="text-right" id="dealer_column">Dealer Price</th>

            </tr>

            <?php } else { ?>
            <tr>
                <th width="50%">Description</th>
                <th width="25%" style="text-align:left;">Part Number</th>
                <th width="25%" class="text-right">Retail Price</th>

            </tr>
            <?php } ?>
            <tr class="manuf-1" style="">
                @if(@$dealer_price == 1)
                    <th style="background: #d8d8d8; color: #000;"
                        colspan="10">Base Price
                    </th>
                @else
                    <th style="background: #d8d8d8; color: #000;"
                        colspan=10>Base Price
                    </th>
                @endif
            </tr>
            </thead>
            <tbody>
            <tr>
                @if(@$dealer_price == 1)
                    <td width="50%" style="border: 1px solid #2d2e33">{{ $boat->mfg . ' ' . $boat->year.' '. $boat->model }}</td>
                    <td width="20%" style="border: 1px solid #2d2e33"></td>
                    <td width="15%" style="border: 1px solid #2d2e33;" class="text-right" >${{number_format((float)$price,2,'.',',')}}</td>
                    <td width="15%" style="border: 1px solid #2d2e33" class="text-right">${{number_format((float)$Finalretailprice,2,'.',',')}}</td>

                @elseif(@$dealer_price == 2)
                    <td width="50%" style="border: 1px solid #2d2e33">{{ $boat->mfg . ' ' . $boat->year.' '. $boat->model }}</td>
                    <td width="25%" style="border: 1px solid #2d2e33"></td>
                    <td width="25%" style="border: 1px solid #2d2e33">${{number_format((float)$price,2,'.',',')}}</td>


                @else
                    <td width="50%" style="border: 1px solid #2d2e33">{{ $boat->mfg . ' ' . $boat->year.' '. $boat->model }}</td>
                    <td width="25%" style="border: 1px solid #2d2e33"></td>
                    <td width="25%" style="border: 1px solid #2d2e33">${{ $Finalretailprice }}</td>

                @endif
            </tr>
            </tbody>
        </table>
        <br>
        <table style="width: 100%">
            <thead>
            <tr>
                <th width="50%" style="text-align:left;">Description</th>
                <?php if(@$dealer_price == 1){ ?>

                <th width="20%" style="text-align:left;">Part Number</th>
                <th width="15%" width="15%" class="text-right" id="dealer_column">Dealer Price</th>
                <th width="15%" class="text-right">Retail Price</th>

                <?php }elseif ($dealer_price == 2) { ?>
                <th width="25%" style="text-align:left;">Part Number</th>
                <th width="25%" width="15%" class="text-right" id="dealer_column">Dealer Price</th>



                <?php } else { ?>
                <th width="25%" style="text-align:left;">Part Number</th>
                <th width="25%" class="text-right">Retail Price</th>

                {{--            <th></th>--}}
                <?php }  ?>

            </tr>
            </thead>
            <tbody>
            <?php $n =1; ?>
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
                    <tr class="manuf-1" style="">
                        <th style=" background: #d8d8d8; color: #000;"
                            colspan="10">{{ $key1 }}</th>
                    </tr>

                    @foreach($bottom1 as $bottom2)
                        <tr>
                            <td width="51%" style="border: 1px solid #2d2e33"
                                content="{{ $bottom2['id'] }}">{{ $bottom2['description'] }}</td>

                                <?php if(@$dealer_price == 1){ ?>
                            <td width="20%" style="border: 1px solid #2d2e33; text-align: left;">{{ $bottom2['part_number'] }}</td>
                            <td width="15%" style="border: 1px solid #2d2e33;" class="text-right" id="dealer_column" >${{ number_format((float)$bottom2['oldprice'],2,'.',',') }}</td>
                            <td width="15%" style="border: 1px solid #2d2e33;" class="text-right" >${{ number_format((float)$bottom2['oldretail_price'],2,'.',',') }}</td>

                            <?php }elseif ($dealer_price == 2) { ?>

                            <td width="25%" style="border: 1px solid #2d2e33; text-align: left;">{{ $bottom2['part_number'] }}</td>
                            <td width="25%" style="border: 1px solid #2d2e33;" class="text-right" id="dealer_column" >${{ number_format((float)$bottom2['oldprice'],2,'.',',') }}</td>

                            <?php } else { ?>

                            <td width="25%" style="border: 1px solid #2d2e33; text-align: left;">{{ $bottom2['part_number'] }}</td>
                            <td width="25%" style="border: 1px solid #2d2e33;" class="text-right" >${{ number_format((float)$bottom2['oldretail_price'],2,'.',',') }}</td>
                            {{--                        <td></td>--}}

                            <?php }  ?>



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
                                <tr><td>
                                        <table class="admin-table" style="width: 100%; min-width:700px;padding-left:5px; border-right: 0px solid #fff !important;border-left:0px solid #fff !important; position:relative; right:0px; top:0; bottom:0; ">
                                            <tr class="thead-dark">
                                                <th style=" background: #d8d8d8; color: #000;" colspan="10">{{ $key1 }}</th>
                                            </tr>

                                            @foreach($bottom1 as $bottom2)
                                                <tr>
                                                    <td width="50%" style="border: 1px solid #2d2e33"
                                                        content="{{ $bottom2['id'] }}">{{ $bottom2['description'] }}</td>

                                                        <?php if(@$dealer_price == 1){ ?>
                                                    <td width="20%" style="border: 1px solid #2d2e33; text-align: left;">{{ $bottom2['part_number'] }}</td>
                                                    <td width="15%" style="border: 1px solid #2d2e33;" class="text-right" id="dealer_column" >${{ number_format((float)$bottom2['oldprice'],2,'.',',') }}</td>
                                                    <td width="15%" style="border: 1px solid #2d2e33;" class="text-right" >${{ number_format((float)$bottom2['oldretail_price'],2,'.',',') }}</td>

                                                    <?php }elseif ($dealer_price == 2) { ?>
                                                    <td width="25%" style="border: 1px solid #2d2e33; text-align: left;">{{ $bottom2['part_number'] }}</td>
                                                    <td width="25%" style="border: 1px solid #2d2e33;" class="text-right" id="dealer_column" >${{ number_format((float)$bottom2['oldprice'],2,'.',',') }}</td>

                                                    <?php } else { ?>
                                                    <td width="25%" style="border: 1px solid #2d2e33; text-align: left;">{{ $bottom2['part_number'] }}</td>
                                                    <td width="25%" style="border: 1px solid #2d2e33;" class="text-right" >${{ number_format((float)$bottom2['oldretail_price'],2,'.',',') }}</td>

                                                    <?php }  ?>

                                                </tr>
                                                    <?php if ($boattrailerid == $bottom2[ 'id' ]) { ?>


                                                <?php } ?>
                                                {{--                                        <tr>--}}
                                                {{--                                            <td content="{{ $bottom2['id'] }}">{{ $bottom2['description'] }}</td>--}}
                                                {{--                                            <td>${{ $bottom2['dealer_cost'] }}</td>--}}
                                                {{--                                            <td>${{ $bottom2['retail_price'] }}</td>--}}
                                                {{--                                            <td>{{ $bottom2['part_number'] }}</td>--}}
                                                {{--                                        </tr>--}}
                                            @endforeach
                                            @endforeach
                                        </table>
                                    </td></tr>
                            @endforeach

                            <style>
                                .admin-table {border:1px solid #fff !important;}
                            </style>
                            <?php } ?>
                        @endforeach
                    @endforeach
                    {{-- @if ( $n % 10 == 0 )
                         <footer>
                             {{ date('l, F j, Y') }}  {{ date('h:i:s A') }}
                         </footer>
                         <div class="breakNow"></div>
                     @endif
                         <?php $n++ ?>--}}
                @endforeach

                @if(@$dealer_price != 2)
                    @if ($customboatitems)
                        <tr class="manuf-1" style="">
                            <th style=" background: #d8d8d8; color: #000;"
                                colspan="4">Miscellaneous Items
                            </th>
                        </tr>
                        @foreach($customboatitems as $customboatitems)
                            <tr>
                                @if(@$dealer_price == 1)
                                    <td width="50%" style="border: 1px solid #2d2e33" content="{{$customboatitems->id}}">{{$customboatitems->description}}</td>
                                    <td width="20%" style="border: 1px solid #2d2e33; text-align: left;">{{$customboatitems->part_number}}</td>
                                    <td width="15%" style="border: 1px solid #2d2e33;" class="text-right" id="dealer_column" ></td>
                                    <td width="15%" style="border: 1px solid #2d2e33;" class="text-right" >${{number_format((float)$customboatitems->price,2,'.',',')}}</td>

                                @elseif(@$dealer_price == 2)
                                    <td width="50%" style="border: 1px solid #2d2e33" content="{{$customboatitems->id}}">{{$customboatitems->description}}</td>
                                    <td width="25%" style="border: 1px solid #2d2e33; text-align: left;">{{$customboatitems->part_number}}</td>
                                    <td width="25%" style="border: 1px solid #2d2e33;" class="text-right" id="dealer_column" ></td>
                                @else
                                    <td width="50%" style="border: 1px solid #2d2e33" content="{{$customboatitems->id}}">{{$customboatitems->description}}</td>
                                    <td width="25%" style="border: 1px solid #2d2e33; text-align: left;">{{$customboatitems->part_number}}</td>
                                    <td width="25%" style="border: 1px solid #2d2e33;" class="text-right" >${{number_format((float)$customboatitems->price,2,'.',',')}}</td>

                                @endif
                            </tr>
                        @endforeach
                    @endif
                @endif
            </tbody>
        </table>
        <?php
        ?>
        {{--  <footer>
              {{ date('l, F j, Y') }}  {{ date('h:i:s A') }}
          </footer>--}}

    </div>

    <script type="text/php">
        if ( isset($pdf) ) {
            // OLD
            // $font = Font_Metrics::get_font("helvetica", "bold");
            // $pdf->page_text(72, 18, "{PAGE_NUM} of {PAGE_COUNT}", $font, 6, array(255,0,0));
            // v.0.7.0 and greater
            $x = 430;
            $y = 820;
            $text = date('l, F j, Y h:i:s A');
            $font = $fontMetrics->get_font("helvetica", "normal");
            $size = 8;
            $color = array('black',0,0);
            $word_space = 0.0;  //  default
            $char_space = 0.0;  //  default
            $angle = 0.0;   //  default
            $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
        }
    </script>

<?php
//dd();
?>
</body>

</html>
