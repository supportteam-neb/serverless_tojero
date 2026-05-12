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
            text-align: left;
        }

        .top-header td:nth-child(3) {
            text-align: left;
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
            margin-bottom: 10px;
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
            width: 150px;
        }
        .site-logos {
            margin: 0 auto;
            text-align: center;
        }
        .text-right {
            text-align: right!important;
        }
        .row.part-order-main h6 {
            font-weight: bold;
            font-size: 14px;
            color: #1a4d80 !important;
            padding: 4px 4px 0;
        }
        .row.part-order-main .col-md-3 div {
            background: #fff;
            font-size: 9px;
            padding: 0px 10px;
            border-bottom: 1px solid #fff;
            color: #000;
            font-weight: normal;
            font-size: 12px;
        }

        .row.part-order-main.bill div  { background: transparent !important; }
        .row.part-order-main.bill th   { font-size: 13px !important; font-style: italic; padding: 2px; }
        .row.part-order-main.bill td, th {
            border: 1px solid #000;
        }
        .row.part-order-main.bill table {
            border-collapse: collapse;
        }
        .top-header.header-one .site-logos td {
            border: none !important;
        }
        .col-p.header-two .main-top td {
            border: none !important;
        }
        .top-header.header-two td {
            border: none !important;
        }
        .top-header.header-two th {

        }
        .invoice-main th { font-size: 12px; font-style: italic; border-bottom: 1px solid #000;  }
        .invoice-main td { font-size: 12px;  border-bottom: 1px solid #000;  }
        table, th, td {
            border: 1px solid #2d2e33
        }
        .transaction-amt {
            text-align: right !important;
        }

        .text-left.description {

        }
        /*.row.part-order-main.bill div strong {
            float: right !important;
            position: relative;
            top: 8px;
            width: 260px !important;
            text-align: left !important;
        }*/
        .row.part-order-main.bill div strong {

        }
        .order-td-one {
            border: none !important;
            border-bottom: 1px solid #000 !important;
        }
        .col-p.header-two .main-top td.order-line {
            border-bottom: 0.2px solid #adadad !important;
        }
        .col-p.header-two .main-top td.order-text b {
            padding-left: 10px !important;
        }

        .col-p.header-two .main-top td.order-line  {
            vertical-align: middle;
            padding:3px 5px ;
        }

        .col-p.header-two .main-top td.order-line.first {
            padding:4px 5px 3px !important;
            vertical-align: middle;
            border-top: 0.2px solid #000 !important;
            margin-top: 5px;
        }
        .col-p.header-two .main-top td.order-line.last {
            vertical-align: middle;
            border-bottom: 1px solid #000;
            padding:4px 6px 0px !important;

        }
        .main-top td.order-text.last {
            padding-bottom: 5px !important;


        }

        .order-line b:nth-child(1) {
            font-weight: normal;
            vertical-align: middle;
            position: relative;
            top: -4px;
        }
        .order-line b:nth-child(2) {
            font-weight: bold;
            vertical-align: middle;
            text-align: right;
            float: right;
            top: 3px;
            position: relative;

        }
        .col-p.header-two table {
            border-collapse: collapse;
        }
        .col-p.header-two th, td {
            padding: 3px 5px;
        }

        /*--------Table billing and shipping css--------------*/

        .row.part-order-main.bill .bill-table td {
            border: none !important;
            line-height: 1em !important;
        }

        .bill-table {
            border: none !important;
        }

        .textb { font-weight:bold; vertical-align: bottom }

        .bill-table th, td {
            padding: 0px 5px;
        }

        /*------------------------------------------------*/
    </style>
</head>
<body>

<?php $dealer_price = @$_GET['showdealer'];

if($dealer_price == ""){

    $dealer_price = 0;
}

?>
<div class="top-header header-one">
    <div class="site-logos">
        @if($bucketimagelogo)
            <p style="text-align: center"><img src="{{ $bucketimagelogo }}" class="" alt="Hullplan"></p>
        @else
            <p style="text-align: center"><img src="{{ public_path('img/img_1.png') }}" class="" alt="Hullplan" height="35px" width="80px"></p>
        @endif
        <table style="width: 100%; margin-bottom:20px;" >
            <tr>
                <td>
                    <span>{{ $parentusercheck->name }}</span><br>
                    <span>Printed By: {{ $user->name }}</span><br>
                    <span>{{ $parentusercheck->phone }}</span>
                </td>
                <td></td>
                <td class="text-right">
                    <span>{{ $parentusercheck->address }}</span><br>
                    <span>{{ $parentusercheck->state }} <?php echo "$country->name($country->sortname)"; ?></span><br>
                    <span>{{ $parentusercheck->city }} {{ $parentusercheck->zip }}</span><br>


                </td>

            </tr>
        </table>
    </div>

    <!--<h1 style=" text-align: center;" ;>{{ $order->manufacturer_name. ' ' . $order->year.' '. $order->model}}</h1>-->

    <div class="col-p header-two">
        <div class="main-top invoice-top1">
            <table style="width: 100%">
                <thead>
                <tr>
                    <th class="order-td-one" style="text-align: left; border: none;background: #d8d8d8; border-bottom: 1px solid #000; padding: 3px 5px;">Order Summary </th>
                    <th style="text-align: left; border: none;background: #d8d8d8; border-bottom: 1px solid #000; padding: 3px 5px;">&nbsp;</th>

                    {{--                <th class="order-td-one" style="text-align: right;">Dealer Cost</th>--}}
                    {{--                <th class="order-td-one" style="text-align: right;">Retail Price</th>--}}
                </tr>
                </thead>
                <tbody>
                @if(@$order->dc_order != "")
                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">DC ID: </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ @$order->dc_order }}</td>
                    </tr>
                @endif
                @if(@$order->mfg_order != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Mfg's Order: </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ @$order->mfg_order }}</td>
                    </tr>
                @endif
                @if(@$order->unique_id != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Unique ID: </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ @$order->unique_id }}</td>
                    </tr>
                @endif
                @if(@$order->oem_unique_id != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">OEM Unique ID: </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ @$order->oem_unique_id }}</td>
                    </tr>
                @endif
                @if(@$order->order_id != "")
                    <tr><td  style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Order #: </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">PO{{ @$order->order_id }}</td>
                    </tr>
                @endif
                @if(@$order->first_submitted != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" >First Submitted: </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ @$order->first_submitted }}</td>
                    </tr>
                @endif
                @if(@$order->last_submitted != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Last Submitted: </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ @$order->last_submitted }}</td>
                    </tr>
                @endif
                <?php if (@$invoice->exchange_rate == ""){ ?>

                @if(@$totalretailparts != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">{{ $orgsettings->part ?? 'Part' }} Retail Total : </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">${{ number_format((float)(@$totalretailparts ), 2, '.', '') }}</td>
                    </tr>
                @endif

                @if(@$total_parts != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">{{ $orgsettings->part ?? 'Part' }} Total : </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">${{ number_format((float)(@$total_parts ), 2, '.', '') }}</td>
                    </tr>
                @endif
                @if(@$total_shipping_cost != "")
                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Shipping Total : </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">${{ number_format((float)(@$total_shipping_cost ), 2, '.', '') }}</td>
                    </tr>
                @endif
                @if(@$total_parts != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Order Total : </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">${{ number_format((float)(@$total_parts + @$total_shipping_cost ), 2, '.', '') }}</td>
                    </tr>
                @endif
                @if(@$deposit != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Deposit Total :</td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">${{ number_format((float)(@$deposit ), 2, '.', '') }}</td>
                    </tr>
                @endif
                @if(@$balance_amount != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Balance : </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">${{ number_format((float)(@$balance_amount ), 2, '.', '') }}</td>
                    </tr>
                @endif

                <?php } else{ ?>

                <tr>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Exchange Rate :</td>
                    <td  style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;"
                         class="text-right">
                        {{number_format((float)$invoice->exchange_rate,2,'.',',')}}
                    </td>
                </tr>

                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Total {{ $orgsettings->part ?? 'Parts' }} :</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                                                                   <span id="usd_invoice">

                                                              <?php $aud_parts = (($total_parts) / $invoice->exchange_rate); ?>
                                                                       ${{number_format((float)$aud_parts,2,'.',',')}}
                                                                   </span>
                    </td>

                </tr>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Shipping :</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                                                                   <span id="usd_total">

                                                                     <?php $aud_shipping = (($total_shipping_cost) / $invoice->exchange_rate); ?>
                                                                       ${{number_format((float)$aud_shipping,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                    </td>

                </tr>

                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD GST :</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                                                                   <span id="aud_gst">
                                                                       <?php $aud_gst = ($aud_parts+$aud_shipping) * 0.1; ?>
                                                                       ${{number_format((float)$aud_gst,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                    </td>

                </tr>

                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Total :</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                                                                   <span id="aud_deposit"
                                                                         style="font-weight: 600;">

                                                                        <?php //$aud_gst = (($total_due+$audinvoiceitems)/$invoice->exchange_rate) * 0.1;
                                                                           $aud_final = $aud_parts+$aud_shipping + $aud_gst; ?>
                                                                      <b> ${{number_format((float)$aud_final,2,'.',',')}}</b>
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                    </td>

                </tr>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Deposit :</td>
                    <td id="aud_sub_total"
                         style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                        ${{number_format((float)$aud_diposit,2,'.',',')}}
                        {{--                                                            ${{$invoice->amount}}--}}
                    </td>

                </tr>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Balance :</td>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;" class="text-right">
                                                                   <span id="aud_gst">
                                                                       <?php $aud_balance = ($aud_parts + $aud_shipping - $aud_diposit + $aud_gst); ?>
                                                                       ${{number_format((float)$aud_balance,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                    </td>

                </tr>




                <?php } ?>


                </tbody>
            </table>
        </div>
    </div>

    <!------------->

    <div class="row part-order-main bill">
        <table style="width: 100%">
            <thead>
            <tr>
                <th style="text-align: left;">Billing Address</th>
                <th style="text-align: left;">Shipping Address</th>
            </tr>
            </thead>

            <tr><td width="50%" style="padding-bottom:0px; padding:0px !important;" lass="bill-table">
                    <div class="col-md-3" style="top:-13px; position: relative;">
                        <table style="width: 100%; "class="bill-table" >
                            <tbody>
                            <tr><td>Name:</td><td  class="textb">{{ $billing->shipping_name }}</td> </tr>
                            <tr><td>Address:</td><td class="textb">{{ $billing->address }} </td> </tr>
                            <tr><td>City:</td><td class="textb">{{ $billing->city }}</td> </tr>
                            <tr><td>State:</td><td class="textb">{{ $billing->state }}</td> </tr>
                            <tr><td>Country:</td><td class="textb">{{ $billing->country }}</td> </tr>
                            <tr><td>Zip:</td><td class="textb">{{ $billing->zip }}</td> </tr>
                            <tr><td>Phone:</td><td class="textb">{{ $billing->phone }}</td> </tr>
                            </tbody>
                        </table>

                    </div>
                </td>
                <td width="50%" style="">
                    <div class="col-md-3" style="top:0px; position: relative;">

                        @if($order->shipping == 0)

                            <table style="width: 100%;" class="bill-table">
                                <tbody>
                                <tr><td>Name:</td><td class="textb">{{ $shipping->shipping_name }}</td> </tr>
                                <tr><td>Address:</td><td class="textb">{{ $shipping->address }}</td> </tr>
                                <tr><td>City:</td><td class="textb">{{ $shipping->city }}</td> </tr>
                                <tr><td>State:</td><td class="textb">{{ $shipping->state }}</td> </tr>
                                <tr><td>Country:</td><td class="textb">{{ $shipping->country }}</td> </tr>
                                <tr><td>Zip:</td><td class="textb">{{ $shipping->zip }}</td> </tr>
                                <tr><td>Phone:</td><td class="textb">{{ $shipping->phone }}</td> </tr>
                                <tr><td> Method:</td><td class="textb">UPS</td> </tr>
                                </tbody>
                            </table>
                        @else
                            <table style="width: 100%;" class="bill-table">
                                <tbody>
                                <tr><td>Name:</td><td class="textb">{{ $shipping->shipping_name }}</td> </tr>
                                <tr><td>Address:</td><td class="textb">{{ $shipping->address }}</td> </tr>
                                <tr><td>City:</td><td class="textb">{{ $shipping->city }}</td> </tr>
                                <tr><td>State:</td><td class="textb">{{ $shipping->state }}</td> </tr>
                                <tr><td>Country:</td><td class="textb">{{ $shipping->country }}</td> </tr>
                                <tr><td>Zip:</td><td class="textb">{{ $shipping->zip }}</td> </tr>
                                <tr><td>Phone:</td><td class="textb">{{ $shipping->phone }}</td> </tr>
                                {{--<tr><td>Comment:</td><td class="textb">{{ $shipping->comment }}</td> </tr>--}}
                                </tbody>
                            </table>

                        @endif
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!--------->


    <style type="text/css">
        .row.part-order-main.bill strong {
            margin-top: -15px !important; display: inline-block !important;

        }
    </style>

    <div class="breakNow"></div>
    @if(count($part_option) > 0)
        <div class="tagline"> <p style="font-size: 20px; margin-bottom: 20px">Invoice Items</p></div>

        <div class="main-top invoice-main">
            <table style="width: 100%" width="1000%">
                <thead>

                <tr class="dealer-price" style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
                    <th scope="col" width="5%">#</th>
                    <th scope="col" width="25%">Description</th>
                    <th scope="col" width="15%">Mfg {{ $orgsettings->part ?? 'Part' }} #</th>
                    <th scope="col" width="10%">Qty Req</th>
                    <th scope="col" width="10%">UOM</th>
                    <th scope="col" width="15%">Mfg Comment</th>

                @if(@$dealer_price == 1)

                        <th width="10%" style="">Dealer Price</th>
                        <th width="10%" style="">Retail Price</th>

                @elseif(@$dealer_price == 2)


                        <th width="10%" style="">Dealer Price</th>


                @else

                        <th width="10%" style="">Retail Price</th>

                @endif
<!--                    <th scope="col" width="10%">Price</th>-->
                    <th scope="col" style="" width="10%">Sub-Total</th>

                </tr>
                </thead>
                <tbody>
                    <?php $i = 1 ?>
                    <?php //dump($part_option);exit(); ?>
                @foreach($part_option as $key => $part)
                    <tr>
                        <td class="text-left">{{ $i++ }}</td>
                        <td class="text-left description">{{ $part->part_description }}</td>
                        <td style="text-left: left !important;">{{ $part->mfg_part }}</td>
                        <td class="text-left">{{ $part->qty }}</td>
                        <td class="text-left"> {{ $part->uom }}</td>
                        <td class="text-left">{{ $part->note }}</td>

                        @if(@$dealer_price == 1)

                            <td class="text-right">
                                ${{ number_format((float)$part->price, 2, '.', '') }}
                            </td>
                            <td class="text-right">
                                ${{ number_format((float)$part->retail_price, 2, '.', '') }}
                            </td>

                        @elseif(@$dealer_price == 2)


                            <td class="text-right">
                                ${{ number_format((float)$part->price, 2, '.', '') }}
                            </td>


                        @else

                            <td class="text-right">
                                ${{ number_format((float)$part->retail_price, 2, '.', '') }}
                            </td>

                        @endif

                        <td class="text-right">
                            ${{ number_format((float)$part->sub_total, 2, '.', '') }}
                        </td>
                    </tr>
                @endforeach

                    @foreach($customparts as $key => $part)
                        <tr>
                            <td class="text-left">{{ $i++ }}</td>
                            <td class="text-left description">{{ $part->part_description }}</td>
                            <td style="text-left: left !important;">{{ $part->mfg_part }}</td>
                            <td class="text-left">{{ $part->qty }}</td>
                            <td class="text-left"> {{ $part->uom }}</td>
                            <td class="text-left">{{ $part->mfg_comment }}</td>

                            @if(@$dealer_price == 1)

                                <td class="text-right">
                                    ${{ number_format((float)$part->price, 2, '.', '') }}
                                </td>
                                <td class="text-right">
                                    ${{ number_format((float)$part->retail_price, 2, '.', '') }}
                                </td>

                            @elseif(@$dealer_price == 2)


                                <td class="text-right">
                                    ${{ number_format((float)$part->price, 2, '.', '') }}
                                </td>


                            @else

                                <td class="text-right">
                                    ${{ number_format((float)$part->retail_price, 2, '.', '') }}
                                </td>

                            @endif

                            <td class="text-right">
                                ${{ number_format((float)$part->sub_total, 2, '.', '') }}
                            </td>
                        </tr>
                    @endforeach
                <tr class="dealer-price" style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
                    @if(@$dealer_price == 1)

                        <td colspan="8" class="text-right">Total Amount</td>

                    @elseif(@$dealer_price == 2)


                        <td colspan="7" class="text-right">Total Amount</td>


                    @else

                        <td colspan="7" class="text-right">Total Amount</td>

                    @endif

                    <td class="text-right font-weight-bold" >${{ number_format((float)$total_parts, 2, '.', '') }}
                    </td>
                </tr>
                </tbody>

            </table>

        </div>
    @endif

    @if(count($shipping_costs) > 0)
        <div class="tagline"><p style="font-size: 20px; margin-bottom: 20px">Shipping Costs</p></div>

        <div class="main-top">
            <table style="width: 100%" width="1000%">
                <thead>
                <tr class="dealer-price" style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">

                    <th scope="col">ID</th>
                    <th scope="col">Created By</th>
                    <th scope="col">Description</th>
                    <th scope="col">Include in Total</th>
                    <th scope="col">Cost</th>

                </tr>
                </thead>
                    <?php $count = 1;?>
                @foreach($shipping_costs as $value => $option)
                    {{--  {{ dump($data[$value]) }}--}}
                    <tr class="data-row" id="tr_{{$count}}">
                            <?php //dd($data); ?>

                        <td class="c">{{ $count }}</td>
                        <td style="display: none;"
                            class="result_id">{{ $option->id}}</td>
                        <td class="created_by">{{$option->name}}</td>
                        <td class="shipping_desc">{{$option->description}}</td>
                        <td id="include_in_total" class="include_in_total"><input
                                type="checkbox" id="includeintotal"
                                <?php if ($option->include_in_total == 1) echo "checked"; ?> disabled>
                        </td>
                        <td class="text-right" data-value="{{ $option->cost }}"
                            id="cost_{{ $count }}">${{number_format((float)$option->cost,2,'.',',')}}</td>



                            <?php $count++; ?>
                    </tr>
                @endforeach
                <tr class="dealer-price" style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
                    <td colspan="4" class="text-right">Total Amount</td>
                    <td class="text-right font-weight-bold" >${{ number_format((float)$total_shipping_cost, 2, '.', '') }}
                        </td>
                </tr>
            </table>
        </div>
    @endif

    @if(count($transactions) > 0 || count($refundtransactions) > 0)
        <div class="tagline"><p style="font-size: 20px; margin-bottom: 20px">Transactions</p></div>

        <div class="main-top">
            <table style="width: 100%" width="1000%">
                <thead>
                <tr class="dealer-price" style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
                    <th scope="col">Date</th>
                    <th scope="col">Payment Method</th>
                    <th scope="col">Transaction ID</th>
                    <th scope="col">Amount</th>
                    <th scope="col">Currency</th>
                    <!--
                                        <th scope="col">Transaction Fees</th>
                    -->

                </tr>
                </thead>
                @foreach($transactions as $transaction)
                    <tr id="trans{{$transaction->id}}">
                        <td>{{$transaction->created_at}}</td>
                        <td>@if($transaction->payment_method == "add")
                                Credit Added
                            @else
                                {{$transaction->payment_method}}
                            @endif</td>
                        <td>{{$transaction->transaction_id}}</td>
                        <td class="transaction-amt">${{number_format((float)$transaction->amount,2,'.',',')}}</td>
                        <!--                        <td>{{$transaction->transaction_fees}}</td>-->
                        <td>@if($transaction->payment_method == "add")
                                USD
                            @else
                                {{strtoupper($transaction->currency)}}
                            @endif</td>

                    </tr>
                @endforeach

                @foreach($refundtransactions as $transaction)
                    <tr id="transrefund{{$transaction->id}}">
                        <td>{{$transaction->created_at}}</td>
                        <td>@if($transaction->refund_type == "remove")
                                Credit Removed
                            @else
                                {{$transaction->refund_type}}
                            @endif</td>
                        <td>{{$transaction->refundtransaction_id}}</td>
                        <td class="transaction-amt">-${{number_format((float)$transaction->amount,2,'.',',')}}</td>
                        <!--                        <td>{{$transaction->transaction_fees}}</td>-->

                        <td>@if($transaction->refund_type == "remove")
                                USD
                            @else
                                {{strtoupper($transaction->currency)}}
                            @endif</td>

                    </tr>
                @endforeach

            </table>
        </div>
    @endif
    <?php
//dd('ss');
    ?>
    <br>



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
</body>

</html>
