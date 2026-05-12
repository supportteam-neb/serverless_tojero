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
            page-break-inside: avoid;
            page-break-after: always;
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
            text-align: right !important;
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

        .row.part-order-main.bill div {
            background: transparent !important;
        }

        .row.part-order-main.bill th {
            font-size: 13px !important;
            font-style: italic;
            padding: 2px;
        }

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

        .invoice-main th {
            font-size: 12px;
            font-style: italic;
            border-bottom: 1px solid #000;
        }

        .invoice-main td {
            font-size: 12px;
            border-bottom: 1px solid #000;
        }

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

        .col-p.header-two .main-top td.order-line {
            vertical-align: middle;
            padding: 3px 5px;
        }

        .col-p.header-two .main-top td.order-line.first {
            padding: 4px 5px 3px !important;
            vertical-align: middle;
            border-top: 0.2px solid #000 !important;
            margin-top: 5px;
        }

        .col-p.header-two .main-top td.order-line.last {
            vertical-align: middle;
            border-bottom: 1px solid #000;
            padding: 4px 6px 0px !important;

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

        }

        .bill-table {
            border: none !important;
        }

        .textb {
            font-weight: normal;
            vertical-align: bottom
        }

        .bill-table th, td {
            padding: 1px 5px;
        }

        .top-header.invoice-top span {
            line-height: 10px;
            text-align: right;
        }

        .top-header.invoice-top td {
            border: none;
        }

        .top-header.invoice-top span {
            display: block;
            line-height: 10px
        }

        .bill-table td {
            font-size: 10px;
            line-height: 8px !important;
        }

        .font-big1 {
            font-size: 15px !important;

        }

        .font-small {
            font-size: 10px !important;
        }

        .row.tax-box td {
            border: none;
        }

        .main-top.invoice-top1 table {
            border-collapse: collapse;
        }

        .row.part-order-main.bill strong {
            margin-top: -15px !important;
            display: inline-block !important;

        }


        .bankdetails td {
            font-size: 11px;
            line-height: 9px;
            border: 1px solid #fff;
            color: #565555;
        }

        .bankdetails table {
            border-collapse: collapse;
        }

        .bank-bold {
            font-weight: bold;
        }

        /*------------------------------------------------*/
        .main-top.invoice-line th, td {

        }

        .main-top.invoice-line table {

            border: none;
        }

        .main-top.invoice-top1 td {
            border: none;
        }

        /*------------------------------------------------*/
    </style>

</head>
<body>
<?php
$toshow = @$_GET['show'];
$exchange = @$_GET['exchange'];
$currency = @$_GET['currency'];

if($toshow == "" && $exchange == "" && $currency == "")
{

    if ($preferences->selectinvoice == "SWIFT" && count($preferences->selectcurrency) == 2) {

        $toshow=1;
        $exchange= @$preferences->selectexchange;
        $currency=@$preferences->showcurrency;
    } else if ($preferences->selectinvoice == "BSB" && count($preferences->selectcurrency) == 2) {

        $toshow=2;
        $exchange= @$preferences->selectexchange;
        $currency=@$preferences->showcurrency;

    } else if ($preferences->selectinvoice == "SWIFT" && ($preferences->selectcurrency[0] == "USD")) {

        $toshow=3;
        $exchange= @$preferences->selectexchange;
        $currency=@$preferences->showcurrency;

    } else if ($preferences->selectinvoice == "BSB" && ($preferences->selectcurrency[0] == "AUD")) {

        $toshow=4;
        $exchange= @$preferences->selectexchange;
        $currency=@$preferences->showcurrency;
    } else if ($preferences->selectinvoice == "SWIFT" && ($preferences->selectcurrency[0] == "AUD")) {

        $toshow=5;
        $exchange= @$preferences->selectexchange;
        $currency=@$preferences->showcurrency;

    } else if ($preferences->selectinvoice == "BSB" && ($preferences->selectcurrency[0] == "USD")) {

        $toshow=6;
        $exchange= @$preferences->selectexchange;
        $currency=@$preferences->showcurrency;

    }
}
?>
<div class="top-header invoice-top">
    <div class="site-logos">
        <table style="width: 100%;border: none; ">
            @if($brandings)

                <tr>
                    <td>
                        @if($bucketimagelogo)

                            <p style="text-align: left;"><img src="{{ $bucketimagelogo }}" class="" alt="Tojero"></p>

                        @else
                            <p style="text-align: left"><img src="{{ public_path('img/img_1.png') }}" class=""
                                                             alt="Tojero" height="35px" width="80px"></p>
                        @endif
                    </td>
                    <td>
                        <span class="font-big1">{{ $brandings->fullcompany }} </span>
                        <span class="font-big1">{{$brandings->phone}}</span>
                        <span class="font-small">Remittance Address:</span>
                        <span class="font-small">{{ $brandings->company }}</span>
                        <span class="font-small">{{ $brandings->address }}</span>
                        <span class="font-small">{{ $brandings->abn_label ?? 'ABN' }} {{ $brandings->abn }}</span>
                    </td>

                </tr>


            @else
                <tr>
                    <td>
                        @if($bucketimagelogo)

                            <p style="text-align: left;"><img src="{{ $bucketimagelogo }}" class="" alt="Tojero"></p>

                        @else
                            <p style="text-align: left"><img src="{{ public_path('img/img_1.png') }}" class=""
                                                             alt="Tojero" height="35px" width="80px"></p>
                        @endif
                    </td>
                    <td>
                        <span class="font-big1">{{ $brand->fullcompany }} </span>
                        <span class="font-big1">{{$brand->phone}}</span>
                        <span class="font-small">Remittance Address:</span>
                        <span class="font-small">{{ $brand->company }}</span>
                        <span class="font-small">{{ $brand->address }}</span>
                        <span class="font-small">ABN {{ $brand->abn }}</span>
                    </td>
                </tr>

            @endif
        </table>
    </div>
</div>


<div class="row tax-box">
    <table style="width: 100%; border: none;">
        <thead>
        <tr>
            <td style="text-align: left;"></td>
            @if(@$invoice->invoice_reference !=null)
                <td style="text-align: right;line-height: 10px;"><span style="text-align: right"><strong><?php if(@$preferences->aud_tax == "on") { echo "Tax"; }?>
                            Invoice: {{ @$invoice->invoice_reference }}</strong>

                    </span></td>
            @else
                <td style="text-align: right;line-height: 10px;"><span style="text-align: right"><strong><?php if(@$preferences->aud_tax == "on") { echo "Tax"; }?>
                            Invoice: PO{{ @$order->order_id }}</strong>

                    </span></td>
            @endif
        </tr>
        <tr>
            <td style="text-align: left"></td>
            @if(@$invoice->invoice_reference !=null)
                <td style="text-align: right;line-height: 10px;">
                        <span class="font-small">   Date: <?php echo date("d/m/Y", strtotime(@$invoice->created_at)); ?>  Due: <?php echo date("d/m/Y", strtotime(@$invoice->due_at)); ?> </span>
                    </td>
            @else
                <td style="text-align: right;line-height: 10px;">
                        <span class="font-small"> Date: <?php echo date("d/m/Y", strtotime(@$invoice->created_at)); ?>  Due: <?php echo date("d/m/Y", strtotime(@$invoice->due_at)); ?> </span>
                    </td>
            @endif
        </tr>
        </thead>
    </table>
</div>


<div class="row part-order-main bill">
    <table style="width: 100%">
        <thead>
        <tr>
            <th style="text-align: left; background: #d8d8d8;">Billing Address</th>
            <th style="text-align: left; background: #d8d8d8;">Shipping Address</th>
        </tr>
        </thead>

        <tr>
            <td width="50%" style="padding-bottom:0px; padding:0px !important;" class="bill-table">

                <div class="col-md-3" style="top:0px; position: relative;">
                    <table style="width: 100%; " class="bill-table">
                        <tbody>
                        <tr>
                            <td>Name:</td>
                            <td class="textb">{{ @$billing->business_name }}</td>
                        </tr>
                        <tr>
                            <td>ATTN:</td>
                            <td class="textb">{{ @$billing->first_name }} {{ @$billing->last_name }}</td>
                        </tr>
                        <tr>
                            <td>Address:</td>
                            <td class="textb">{{ @$billing->address }} </td>
                        </tr>
                        <tr>
                            <td>City:</td>
                            <td class="textb">{{ @$billing->city }}</td>
                        </tr>
                        <tr>
                            <td>State:</td>
                            <td class="textb">{{ @$billing->state }}</td>
                        </tr>
                        <tr>
                            <td>Country:</td>
                            <td class="textb">{{ @$billing->country }}</td>
                        </tr>
                        <tr>
                            <td>Zip:</td>
                            <td class="textb">{{ @$billing->zip }}</td>
                        </tr>
                        <tr>
                            <td>Phone:</td>
                            <td class="textb">{{ @$billing->phone }}</td>
                        </tr>
                        </tbody>
                    </table>

                </div>
            </td>
            <td width="50%" style="">
                <div class="col-md-3" style="top:0px; position: relative;">


                    <table style="width: 100%;" class="bill-table">
                        <tbody>
                        <tr>
                            <td>Name:</td>
                            <td class="textb">{{ @$shipping->business_name }}</td>
                        </tr>
                        <tr>
                            <td>ATTN:</td>
                            <td class="textb">{{ @$shipping->first_name }} {{ @$shipping->last_name }}</td>
                        </tr>
                        <tr>
                            <td>Address:</td>
                            <td class="textb">{{ $shipping->address }} </td>
                        </tr>
                        <tr>
                            <td>City:</td>
                            <td class="textb">{{ $shipping->city }}</td>
                        </tr>
                        <tr>
                            <td>State:</td>
                            <td class="textb">{{ $shipping->state }}</td>
                        </tr>
                        <tr>
                            <td>Country:</td>
                            <td class="textb">{{ $shipping->country }}</td>
                        </tr>
                        <tr>
                            <td>Zip:</td>
                            <td class="textb">{{ $shipping->zip }}</td>
                        </tr>
                        <tr>
                            <td>Phone:</td>
                            <td class="textb">{{ $shipping->phone }}</td>
                        </tr>
                        </tbody>
                    </table>

                </div>
            </td>
        </tr>
    </table>
</div>



<h1 style=" text-align: center;" ;>&nbsp;</h1>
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
            @if($toshow == "1" || $toshow == "3" || $toshow == "2" || $toshow == "6")
                @if(@$total_parts != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Part Total : </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">${{ number_format((float)(@$total_parts ), 2, '.', '') }}</td>
                    </tr>
                @endif
                @if(@$total_shipping_cost != "")
                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Shipping Total : </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">${{ number_format((float)(@$total_shipping_cost ), 2, '.', '') }}</td>
                    </tr>
                @endif
                    <?php $total_cost = @$total_parts + @$total_shipping_cost; ?>
                @if(@$total_cost != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Order Total : </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">${{ number_format((float)(@$total_cost ), 2, '.', '') }}</td>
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
            @endif
            @if($toshow == "1" || $toshow == "2" || $toshow == "4" || $toshow == "5")
                    <?php if (@$invoice->exchange_rate > 0){   ?>

                @if($exchange == 1)

                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Exchange Rate :</td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;" >{{number_format((float)$invoice->exchange_rate,2,'.',',')}}</td>
                    </tr>

                @endif


                @if(@$total_parts != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Part Total : </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">  <?php $aud_parts = (($total_parts) / $invoice->exchange_rate); if(@$preferences->showtax == 2)
                            {
                                $aud_parts = ($aud_parts*100)/(100+10);
                                // $aud_con = $aud_con;
                            }else{

                                $aud_parts = $aud_parts;
                            } ?>
                            ${{number_format((float)$aud_parts,2,'.',',')}}</td>
                    </tr>
                @endif
                @if(@$total_shipping_cost != "")
                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Shipping Total : </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;"><?php $aud_shipping = (($total_shipping_cost) / $invoice->exchange_rate); if(@$preferences->showtax == 2)
                            {
                                $aud_shipping = ($total_shipping_cost*100)/(100+10);
                                // $aud_con = $aud_con;
                            }else{

                                $aud_shipping = $aud_shipping;
                            } ?>
                            ${{number_format((float)$aud_shipping,2,'.',',')}}</td>
                    </tr>
                @endif
                    <?php $total_cost = @$aud_parts + @$aud_shipping; ?>
                @if(@$total_cost != "")

                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD GST : </td>
                            <?php $aud_gst = ($total_cost) * 0.1; ?>

                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">${{number_format((float)$aud_gst,2,'.',',')}}</td>
                    </tr>
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Order Total : </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">${{number_format((float)(@$total_cost + $aud_gst ),2,'.',',')}}</td>
                    </tr>
                @endif
                @if(@$deposit != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Deposit Total :</td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">${{number_format((float)$aud_diposit,2,'.',',')}}</td>
                    </tr>
                @endif
                @if(@$balance_amount != "")
                    <tr><td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Balance : </td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;"> <?php $aud_balance = ($aud_parts + $aud_shipping - $aud_diposit + $aud_gst); ?>
                            ${{number_format((float)$aud_balance,2,'.',',')}}</td>
                    </tr>
                @endif


                <?php } ?>

            @endif


            </tbody>
        </table>
    </div>
</div>


<style type="text/css">
    .row.part-order-main.bill strong {
        margin-top: -15px !important; display: inline-block !important;

    }
</style>


@if(isset($part_option) ||  isset($customparts))
    <div class="tagline"> <p style="font-size: 20px; margin-bottom: 20px">Invoice Items</p></div>

    <div class="main-top invoice-main">
        <table style="width: 100%" width="1000%">
            <thead>

            <tr class="dealer-price" style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
                <th scope="col" width="5%">#</th>
                <th scope="col" width="25%">Description</th>
                <th scope="col" width="15%">Mfg Part #</th>
                <th scope="col" width="10%">Qty Req</th>
                <th scope="col" width="10%">UOM</th>
                <th scope="col" width="15%">Mfg Comment</th>
                <th scope="col" width="10%">Price</th>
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
                    <td class="text-right">
                        ${{ number_format((float)$part->price, 2, '.', '') }}
                    </td>
                    <td class="text-right">
                        ${{ number_format((float)$part->sub_total, 2, '.', '') }}
                    </td>
                </tr>
            @endforeach
            @if(@$customparts)
                @foreach($customparts as $key => $part)
                    <tr>
                        <td class="text-left">{{ $i++ }}</td>
                        <td class="text-left description">{{ $part->part_description }}</td>
                        <td style="text-left: left !important;">{{ $part->mfg_part }}</td>
                        <td class="text-left">{{ $part->qty }}</td>
                        <td class="text-left"> {{ $part->uom }}</td>
                        <td class="text-left">{{ $part->mfg_comment }}</td>
                        <td class="text-right">
                            ${{ number_format((float)$part->price, 2, '.', '') }}
                        </td>
                        <td class="text-right">
                            ${{ number_format((float)$part->sub_total, 2, '.', '') }}
                        </td>
                    </tr>
                @endforeach
            @endif
            <tr class="dealer-price" style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
                <td colspan="7" class="text-right">Total Amount</td>
                <td class="text-right font-weight-bold" >${{ number_format((float)$total_parts, 2, '.', '') }}</td>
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
                <td class="text-right font-weight-bold" >${{ number_format((float)$total_shipping_cost, 2, '.', '') }}</td>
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
                @if($currency == 1)
                    <th scope="col">Currency</th>
                @endif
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

                    @if($currency == 1)
                        <td>@if($transaction->payment_method == "add")
                                USD
                            @else
                                {{strtoupper($transaction->currency)}}
                            @endif</td>
                    @endif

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
                    @if($currency == 1)
                        <td>@if($transaction->refund_type == "remove")
                                USD
                            @else
                                {{strtoupper($transaction->currency)}}
                            @endif</td>
                    @endif
                </tr>
            @endforeach

        </table>
    </div>
@endif

<div class="bankdetails">
    <table style="width: 100%; border: none;">
        <tr>
            <td class="bank-bold">Bank Details</td>
            <td class="bank-bold"></td>
        </tr>
        @if($toshow == "2" || $toshow == "4" || $toshow == "6")
            <tr>
                <td>Account Name</td>
                <td>{{ @$bankaccounts->account_name_aud }}</td>
            </tr>
            <tr>
                <td>Bank Name</td>
                <td>{{ @$bankaccounts->bank_name }}</td>
            </tr>



            <tr>
                <td>BSB</td>
                <td>{{ @$bankaccounts->bsb }}</td>
            </tr>

            <tr>
                <td>Account</td>
                <td>{{@$bankaccounts->account_number}}</td>
            </tr>
            <tr>
                <td>Beneficiary Address</td>
                <td>{{@$bankaccounts->beneficiary_aud}}</td>
            </tr>
        @endif

        @if($toshow == "1" || $toshow == "3" || $toshow == "5")
            <tr>
                <td>Account Name</td>
                <td>{{ @$bankaccounts->account_name_usd }}</td>
            </tr>
            <tr>
                <td>Bank Name</td>
                <td>{{ @$bankaccounts->bank_name }}</td>
            </tr>

            <tr>
                <td>Bank Address</td>
                <td>{{ @$bankaccounts->bank_address }}</td>
            </tr>

            <tr>
                <td>SWIFT Code</td>
                <td>{{ @$bankaccounts->swift_code }}</td>
            </tr>

            <tr>
                <td>Bank ABA or Routing</td>
                <td>{{ @$bankaccounts->bank_aba_routing }}</td>
            </tr>


            <tr>
                <td>Account</td>
                <td>{{@$bankaccounts->account_number}}</td>
            </tr>
            <tr>
                <td>Beneficiary Address</td>
                <td>{{@$bankaccounts->beneficiary}}</td>
            </tr>
        @endif

    </table>
</div>

<div class="pdf-footer">
    <?php

    $footer_text = "Please send through remittance advice to <a href='mailto:".$brand->email_address."'>".$brand->email_address."</a>  when payment is arranged. Kindly note, goods will not be released until payment is arranged and cleared to our bank account.";

    if($brandings)
    {
        $footer_text = str_replace("[EMAIL]","<a href='mailto:{$brandings->email_address}'>{$brandings->email_address}</a>",$brandings->footer_text);
    }

    ?>
    <p style="font-size: 10px; line-height: 0.9em; color: #565555;">{!! $footer_text !!}</p>
</div>

{{--<script type="text/php">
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
</script>--}}
</body>

</html>
