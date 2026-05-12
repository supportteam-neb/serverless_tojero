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
            <td style="text-align: left;line-height: 4px;"><h1 style=" text-align: left;"
                                                               ;>{{ $boat->mfg. ' ' . $boat->year.' '. $boat->model}}</h1></td>
            @if(@$invoice->invoice_reference !=null)
                <td style="text-align: right;"><span style="text-align: right;line-height: 4px;"><strong><?php if(@$preferences->aud_tax == "on") { echo "Tax"; }?>
                            Invoice: {{ @$invoice->invoice_reference }}</strong></span></td>
            @else
                <td style="text-align: right;"><span style="text-align: right;line-height: 4px;"><strong><?php if(@$preferences->aud_tax == "on") { echo "Tax"; }?>
                            Invoice: BO{{ @$boat->order_id }}</strong></span></td>
            @endif
        </tr>
        <tr>
            <td style="text-align: left"></td>
            @if(@$invoice->invoice_reference !=null)
                <td style="text-align: right;line-height: 4px;">
                    <span class="font-small">   Date: <?php echo date("d/m/Y", strtotime(@$invoice->created_at)); ?>  Due: <?php echo date("d/m/Y", strtotime(@$invoice->due_at)); ?> </span>
                </td>
            @else
                <td style="text-align: right;line-height: 4px;">
                    <span class="font-small"> Date: <?php echo date("d/m/Y", strtotime(@$invoice->created_at)); ?>  Due: <?php echo date("d/m/Y", strtotime(@$invoice->due_at)); ?> </span>
                </td>
            @endif
        </tr>
        </thead>
    </table>
</div>
<!--  <p style="text-align: right"><strong>Tax Invoice: {{ @$invoice->invoice_reference }}</strong></p -->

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
                            <td class="textb">{{ $billing->business_name }}</td>
                        </tr>
                        <tr>
                            <td>ATTN:</td>
                            <td class="textb">{{ $billing->first_name }} {{ $billing->last_name }}</td>
                        </tr>
                        <tr>
                            <td>Address:</td>
                            <td class="textb">{{ $billing->address }} </td>
                        </tr>
                        <tr>
                            <td>City:</td>
                            <td class="textb">{{ $billing->city }}</td>
                        </tr>
                        <tr>
                            <td>State:</td>
                            <td class="textb">{{ $billing->state }}</td>
                        </tr>
                        <tr>
                            <td>Country:</td>
                            <td class="textb">{{ $billing->country }}</td>
                        </tr>
                        <tr>
                            <td>Zip:</td>
                            <td class="textb">{{ $billing->zip }}</td>
                        </tr>
                        <tr>
                            <td>Phone:</td>
                            <td class="textb">{{ $billing->phone }}</td>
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
                            <td class="textb">{{ $shipping->business_name }}</td>
                        </tr>
                        <tr>
                            <td>ATTN:</td>
                            <td class="textb">{{ $shipping->first_name }} {{ $shipping->last_name }}</td>
                        </tr>
                        <tr>
                            <td>Address:</td>
                            <td class="textb">{{ $shipping->address }}</td>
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

<!--------->


<!-- <h1 style=" text-align: center;" ;>{{ $boat->mfg. ' ' . $boat->year.' '. $boat->model}}</h1> -->
<h1 style=" text-align: center;" ;>&nbsp;</h1>

<div class="col-p">
    <div class="main-top invoice-top1">
        <table class="table" style="width: 100%">
            <thead>
            <tr>
                <th style="text-align: left; border: none;background: #d8d8d8; border-bottom: 1px solid #000; padding: 3px 5px;">
                    Product Information
                </th>
                <th style="text-align: left; border: none;background: #d8d8d8; border-bottom: 1px solid #000; padding: 3px 5px;">
                    &nbsp;
                </th>
            </tr>
            </thead>
            <tbody>
            @if($boat->dc_id != "")
                <tr>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important; ">
                        DC ID
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->dc_id }}</td>

                </tr>
            @endif
            @if($boat->hull_id != "")
                <tr>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important; ">
                        {{config('labels.hull_label')}}
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->hull_id }}</td>
                </tr>
            @endif
            @if($boat->color != "")
                <tr>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">
                        Color
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->color }}</td>
                </tr>
            @endif
            @if($boat->engine != "")
                <tr>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">
                        Engine(s)
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->engine }}</td>
                </tr>
            @endif
            @if($boat->engine_no != "")
                <tr>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">
                        {{config('labels.engine_label')}}
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->engine_no }}</td>
                </tr>
            @endif
            @if($boat->trailer_id != "")
                <tr>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">
                        {{config('labels.trailer_label')}}
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->trailer_id }}</td>
                </tr>
            @endif
            @if($boat->order_id != "")
                <tr>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">
                        Order #
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">
                        BO{{ $boat->order_id }}</td>
                </tr>
            @endif
            @if($boat->req_ship != "")
                <tr>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">
                        Req. Ship Date
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->req_ship }}</td>
                </tr>
            @endif
            @if($boat->ordered_by != "")
                <tr>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">
                        Order Date
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->ordered_by }}</td>
                </tr>
            @endif
            @if($boat->planned_pre_prod != "")
                <tr>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">
                        Planned PreProd Date
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->planned_pre_prod }}</td>
                </tr>
            @endif
            @if($boat->est_ship != "")
                <tr>
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">
                        Est. Ship. Date
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">{{ $boat->est_ship }}</td>
                </tr>
            @endif

            </tbody>
        </table>
    </div>
</div>

<div class="main-top invoice-line">


    <h3>Invoice Items</h3>
    <table class="table invoice_items" width="100%" id="invoice_table">
        <thead>
        <tr style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
            <th scope="col" width="20">#</th>
            <th scope="col" width="80%">Description</th>
            <th scope="col" width="30" style="text-align: right">Amount</th>
            @if($currency == 1)
                <th scope="col" width="30">Currency</th>
            @endif

        </tr>
        </thead>
        <tbody>
        <tr>
            <td style="width: 20px; text-align: left;">{{$boat->order_id}}</td>
            <td style="width:80%; text-align: left;">{{$boat->mfg}} {{$boat->year}} {{$boat->model}}</td>
            {{-- <td>{{$orders[0]->amount}}</td>--}}
            <td style="width:30px;text-align: right">${{number_format((float)$total_amount,2,'.',',')}}</td>
            @if($currency == 1)
                <td style="text-align: left;" class="form-control form-control-sm">USD</td>
            @endif
        </tr>
        @if(count($invoiceItems) > 0)
            @foreach($invoiceItems as $item)
                <tr class="data-row data-row-tbl-{{ $item->id }}" id="specs_{{ $item->id }}">
                    <td></td>
                    <td style="text-align: left;">{{ $item->description }}</td>
                    <td class="" style="text-align: right">${{number_format((float)$item->final_amount,2,'.',',')}}</td>
                    @if($currency == 1)
                        <td style="text-align: left">{{strtoupper($item->currency)}}</td>
                    @endif
                </tr>
            @endforeach
        @endif
        <tr id="model-option">

        </tr>


        </tbody>
    </table>



    @if(count($transactions) > 0 || count($refundtransactions) > 0)
        <h3>Transactions</h3>
        <table class="table" width="100%" id="transaction_details">
            <thead>
            <tr style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
                <th scope="col">Date</th>
                <th scope="col">Payment Method</th>
                <th scope="col">Transaction ID</th>
                <th scope="col" class="text-right">Amount</th>
                <th scope="col">Currency</th>

            </tr>
            </thead>
            <tbody>
            @foreach($transactions as $transaction)
                <tr id="trans{{$transaction->id}}">
                    <td>{{$transaction->date_added}}</td>
                    <td style="text-align:left;">{{$transaction->payment_method}}</td>
                    <td style="text-align:left;">{{$transaction->transaction_id}}</td>
                    <td class="" style="text-align: right">
                        ${{number_format((float)$transaction->amount,2,'.',',')}}</td>
                    <td>{{strtoupper($transaction->currency)}}</td>

                </tr>
            @endforeach

            @foreach($refundtransactions as $transaction)
                <tr id="transrefund{{$transaction->id}}">
                    <td>{{$transaction->created_at}}</td>
                    <td>{{$transaction->refund_type}}</td>
                    <td>{{$transaction->refundtransaction_id}}</td>
                    <td class="" style="text-align: right">
                        -${{number_format((float)$transaction->amount,2,'.',',')}}</td>
                    <td>{{strtoupper($transaction->currency)}}</td>

                </tr>
            @endforeach


            </tbody>
        </table>
    @endif
</div>

<!-- <p style="font-size: 20px; ">Manufacturer Options </p> -->
<h3>Manufacturer Options</h3>
<style type="text/css">
    .main-top.admin-css table {
        border: none important;
    }
</style>
<div class="main-top admin-css">
    <table style="width: 100%" width="100%" style="border: none !important;">
        <thead>

        <tr class="dealer-price">
            <th width="50%">Description</th>
            <th width="25%" style="text-align:left;">Part Number</th>
            <th width="25%" class="text-right" id="dealer_column">Dealer Price</th>

        </tr>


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
            <td width="50%"
                style="border: 1px solid #2d2e33">{{ $boat->mfg . ' ' . $boat->year.' '. $boat->model }}</td>
            <td width="25%" style="border: 1px solid #2d2e33"></td>
            <td width="25%" style="border: 1px solid #2d2e33">${{number_format((float)$price,2,'.',',')}}</td>

        </tr>
        </tbody>
    </table>
    <br>
    <table style="width: 100%">
        <thead>
        <tr>
            <th width="50%" style="text-align:left;">Description</th>

            <th width="25%" style="text-align:left;">Part Number</th>
            <th width="25%" width="15%" class="text-right" id="dealer_column">Dealer Price</th>

        </tr>
        </thead>
        <tbody>
        <?php $n = 1; ?>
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


                        <td width="25%"
                            style="border: 1px solid #2d2e33; text-align: left;">{{ $bottom2['part_number'] }}</td>
                        <td width="25%" style="border: 1px solid #2d2e33;" class="text-right" id="dealer_column">
                            ${{ number_format((float)$bottom2['oldprice'],2,'.',',') }}</td>


                    </tr>


                        <?php if ($boattrailerid == $bottom2[ 'id' ]) { ?>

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
                            <tr>
                                <td>
                                    <table class="admin-table"
                                           style="width: 100%; min-width:700px;padding-left:5px; border-right: 0px solid #fff !important;border-left:0px solid #fff !important; position:relative; right:0px; top:0; bottom:0; ">
                                        <tr class="thead-dark">
                                            <th style=" background: #d8d8d8; color: #000;" colspan="10">{{ $key1 }}</th>
                                        </tr>

                                        @foreach($bottom1 as $bottom2)
                                            <tr>
                                                <td width="50%" style="border: 1px solid #2d2e33"
                                                    content="{{ $bottom2['id'] }}">{{ $bottom2['description'] }}</td>


                                                <td width="25%"
                                                    style="border: 1px solid #2d2e33; text-align: left;">{{ $bottom2['part_number'] }}</td>
                                                <td width="25%" style="border: 1px solid #2d2e33;" class="text-right"
                                                    id="dealer_column">
                                                    ${{ number_format((float)$bottom2['oldprice'],2,'.',',') }}</td>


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
                                </td>
                            </tr>
                        @endforeach

                        <style>
                            .admin-table {
                                border: 1px solid #fff !important;
                            }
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

            @if ($customboatitems)
                <tr class="manuf-1" style="">
                    <th style=" background: #d8d8d8; color: #000;"
                        colspan="4">Miscellaneous Items
                    </th>
                </tr>
                @foreach($customboatitems as $customboatitems)
                    <tr>

                        <td width="50%" style="border: 1px solid #2d2e33"
                            content="{{$customboatitems->id}}">{{$customboatitems->description}}</td>
                        <td width="25%"
                            style="border: 1px solid #2d2e33; text-align: left;">{{$customboatitems->part_number}}</td>
                        <td width="25%" style="border: 1px solid #2d2e33;" class="text-right" id="dealer_column"></td>

                    </tr>
                @endforeach
            @endif

        </tbody>
    </table>
    <?php
    ?>
    {{--  <footer>
          {{ date('l, F j, Y') }}  {{ date('h:i:s A') }}
      </footer>--}}

</div>


<div class="col-p">
    <div class="main-top invoice-top1">
        <table class="table" style="width: 100%">
            <thead>
            <tr>
                <th style="text-align: left; border: none;background: #d8d8d8; border-bottom: 1px solid #000; padding: 3px 5px;">
                    Invoice Summary
                </th>
                <th style="text-align: left; border: none;background: #d8d8d8; border-bottom: 1px solid #000; padding: 3px 5px;">
                    &nbsp;
                </th>
            </tr>
            </thead>
            <tbody>
            <?php $c = @$invoice->exchange_rate > 0 ? "USD" : "" ?>
            @if($toshow == "1" || $toshow == "3" || $toshow == "2" || $toshow == "6")

                <tr>

                    <td style="border-bottom:1px solid #adadad !important;border-top:1px solid #000 !important; border-right: 0.2px solid #000 !important;font-size: 11px !important;">
                        {{ $boat->mfg . ' ' . $boat->year.' '. $boat->model }} - Base Price
                    </td>
                    <td style="text-align: right; border-bottom:1px solid #adadad !important;border-top:1px solid #000 !important;font-size: 11px !important; "
                        id="upper_total_due">
                        ${{number_format((float)$price,2,'.',',')}}

                    </td>

                </tr>
                <tr>

                    <td style="border-bottom:1px solid #adadad !important;border-top:1px solid #000 !important; border-right: 0.2px solid #000 !important;font-size: 11px !important;">
                        {{ $boat->mfg . ' ' . $boat->year.' '. $boat->model }} - Manufacturer Options Total
                    </td>
                    <td style="text-align: right; border-bottom:1px solid #adadad !important;border-top:1px solid #000 !important;font-size: 11px !important; "
                        id="upper_total_due">
                        ${{number_format((float)($total_amount - $price),2,'.',',')}}

                    </td>

                </tr>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;font-size: 11px !important;">
                        {{$c}} Additional Item Total
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;font-size: 11px !important;"
                        id="upper_total_due">
                        ${{number_format((float)$sum,2,'.',',')}}

                    </td>

                </tr>
                    <?php if (@$invoice->exchange_rate == ""){ ?>
                {{-- <tr>

                     <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">{{$c}} GST :</td>
                     <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">
                                                                 <span id="usd_gst">
                                                                     <?php $usd_gst = ($total_due) * 0.1; ?>
                                                                     ${{number_format((float)$usd_gst,2,'.',',')}}

                                                                 </span>
                     </td>

                 </tr>--}}
                <?php } ?>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">
                        {{$c}} Total
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;"
                        id="upper_total_due">
                        ${{number_format((float)$total_due,2,'.',',')}}
                    </td>

                </tr>
                    <?php if (@$invoice->exchange_rate == ""){ ?>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">
                        {{$c}} Deposit
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;"
                        id="upper_total_due">
                        ${{number_format((float)$usd_deposit,2,'.',',')}}
                    </td>

                </tr>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">
                        <b> {{$c}} Balance</b>
                    </td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;"
                        id="upper_total_due">
                        <b> ${{number_format((float)$balance_amount,2,'.',',')}}</b>
                    </td>

                </tr>
                <?php } ?>
            @endif
            @if($toshow == "1" || $toshow == "2" || $toshow == "4" || $toshow == "5")
                    <?php if (@$invoice->exchange_rate > 0){   ?>

                @if($exchange == 1)

                    <tr>
                        <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">Exchange Rate</td>
                        <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;" >{{number_format((float)$invoice->exchange_rate,2,'.',',')}}</td>
                    </tr>

                @endif

                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;font-size: 11px !important;">AUD {{ $boat->mfg . ' ' . $boat->year.' '. $boat->model }} - Base Price</td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;font-size: 11px !important;" >
                                                            <span id="aud_conversion">
                                                                <?php
                                                                    $audbaseprice = ($price/$invoice->exchange_rate);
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

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;font-size: 12px;font-size: 11px !important;">AUD {{ $boat->mfg . ' ' . $boat->year.' '. $boat->model }} - Manufacturer Options Total</td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;font-size: 11px !important;" >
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
                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;font-size: 12px;font-size: 11px !important;">AUD Additional Item Total</td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;font-size: 11px !important;">${{number_format((float)$audinvoiceitems,2,'.',',')}}</td>
                </tr>



                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Sub Total</td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">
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
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">
                                                            <span id="aud_gst">
                                                                <?php
                                                                    if(@$preferences->showtax == 2)
                                                                    {
                                                                        $audinvoiceitemgst = $audinvoiceitems -$audinvoiceitemgst;
                                                                    }else{

                                                                        $audinvoiceitemgst = $aud_gstamount;
                                                                    }

                                                                    $aud_gst = ($basepricetotal+ $optionstotal) * 0.1;

                                                                    $aud_gst = $aud_gst+$audinvoiceitemgst; ?>
                                                                ${{number_format((float)$aud_gst,2,'.',',')}}

                                                            </span>
                    </td>

                </tr>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Total</td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">
                                                            <span id="aud_total">
                                                                <?php
                                                                    //    $aud_f = $aud_con + $aud_gst + $audinvoiceitems;
                                                                    $aud_final = $sub_total + $aud_gst;
                                                                    ?>
                                                                ${{number_format((float)$aud_final,2,'.',',')}}

                                                            </span>
                    </td>

                </tr>

                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;">AUD Deposit</td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">
                                                            <span id="aud_deposit">
                                                                ${{number_format((float)$aud_diposit,2,'.',',')}}

                                                            </span>
                    </td>

                </tr>
                <tr>

                    <td style="border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important; border-right: 0.2px solid #000 !important;"><b>AUD Balance </b></td>
                    <td style="text-align: right; border-bottom:0.2px solid #adadad !important;border-top:0.2px solid #000 !important;">
                                                            <span id="aud_total">
                                                                <?php //$aud_con = ($total_due/$invoice->exchange_rate + $audinvoiceitems);
                                                                    // $aud_gst = ($total_due/$invoice->exchange_rate +$audinvoiceitems) * 0.1;
                                                                    //  $aud_total = $aud_con + $aud_gst + $audinvoiceitems - $aud_diposit;

                                                                    $aud_total = $sub_total + $aud_gst - $aud_diposit;
                                                                    ?>
                                                            <b>    ${{number_format((float)$aud_total,2,'.',',')}}</b>

                                                            </span>
                    </td>

                </tr>


                <?php } ?>
            @endif


            </tbody>
        </table>
    </div>
</div>



<div class="bankdetails">
    <table style="width: 70%; border: none;">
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
<br/>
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
        $font = $fontMetrics->get_font("Poppins", "normal");
        $size = 7;
        $color = array('black',0,0);
        $word_space = 0.0;  //  default
        $char_space = 0.0;  //  default
        $angle = 0.0;   //  default
        $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
    }
</script>--}}


</body>
</html>
