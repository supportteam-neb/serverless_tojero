<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Statement of Accounts</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        body { margin:0px; font-family: 'Poppins', sans-serif; font-size: 12px; color: #333; }
        strong {font-family: 'Poppins', sans-serif;}
        abbr {  font-family: Arial, sans-serif;}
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
            margin: 0 0 10px;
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


        table, th, td {
            border: 1px solid #2d2e33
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
        .main-top td.order-text.last {
            padding-bottom: 5px !important;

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

    </style>
</head>
<body>

{{-- ===== PAGE 1: SUMMARY ===== --}}

<div class="row part-order-main bill">
    <table style="width: 100%">
        <thead>
        <tr>
            <th style="text-align: left; background: #d8d8d8;">Billing Address</th>
            <th style="text-align: left; background: #d8d8d8;">Details</th>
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
                            <td>Period:</td>
                            <td class="textb">
                                @if(!empty($exportAll))
                                    All Records
                                @else
                                    {{ $from }} - {{ $to }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Date Generated:</td>
                            <td class="textb">{{ date('Y-m-d') }}</td>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td class="textb">&nbsp;</td>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td class="textb">&nbsp;</td>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td class="textb">&nbsp;</td>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td class="textb">&nbsp;</td>>
                        </tr>

                        <tr>
                            <td>&nbsp;</td>
                            <td class="textb">&nbsp;</td>>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td class="textb">&nbsp;</td>>
                        </tr>
                        </tbody>
                    </table>

                </div>
            </td>
        </tr>
    </table>
</div>


<!------------------------->

<div class="tagline"> <p style="font-size: 20px; margin-bottom: 20px">Statement of Accounts</p></div>

<!-- <h3 class="section-title">Statement of Accounts</h3> -->
<div class="main-top invoice-main">
    <table style="width: 100%" width="100%">
        <thead>
        <tr class="dealer-price" style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
            <th>#</th>
            <th>Type</th>
            <th>Issue Date</th>
            <th>Status</th>
            <th class="text-right">Balance</th>
        </tr>
        </thead>
        <tbody>
        @php $overall = $paid = $unpaid = 0; @endphp
        @foreach($invoices as $inv)
            @php
                $status = $inv['status'];
                $amount = $inv['total_amount'];
                $overall += $amount;
                if (strtolower($status) == 'paid') $paid += $amount; else $unpaid += $inv['balance_amount'];
            @endphp
            <tr>
                <td>PO{{ $inv['order']->order_id }}</td>
                <td>Invoice</td>
                <td>{{ date('m/d/Y', strtotime($inv['order']->updated_at)) }}</td>
                <td style="color: {{ strtolower($status) == 'paid' ? 'green' : 'red' }}">
                    {{ ucfirst($status) }}
                </td>
                <td class="text-right">${{ number_format($inv['balance_amount'], 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<p>
    <strong>Overall:</strong> ${{ number_format($overall, 2) }}<br>
    <strong>Paid:</strong> ${{ number_format($overall-$unpaid, 2) }}<br>
    <strong>Unpaid:</strong> ${{ number_format($unpaid, 2) }}
</p>

{{--<div class="main-top">
    <table style="width: 100%" width="100%">
        <thead>
        <tr class="dealer-price" style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
            <th>Name</th>
            <th>Address</th>
            <th>Bank Details:</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td width="33%">
                <strong>{{ @$billing->business_name }} </strong><br>
                --}}{{--   Reg No: {{ $company['reg_no'] }}<br>
                   Tax No: {{ $company['tax_no'] }}--}}{{--
            </td>
            <td width="33%">
                {{ @$billing->address }} <br>
                Phone: {{ @$billing->phone }}
            </td>
            <td width="33%" class="text-right">
                {{ @$billing->business_name }}<br>
                --}}{{--    BIC: {{ $company['bank']['bic'] }}<br>
                    IBAN: {{ $company['bank']['iban'] }}<br>
                    PayPal: {{ $company['bank']['paypal'] }}--}}{{--
            </td>
        </tr>
        </tbody>
    </table>
</div>--}}

<div class="page-break"></div>

<div class="tagline"> <p style="font-size: 20px; margin-bottom: 20px">Credits & Transactions Report</p></div>
{{--<p><strong>Period:</strong> {{ $from }} to {{ $to }}</p>
<p><strong>Generated:</strong> {{ date('Y-m-d H:i:s') }}</p>--}}

{{-- CREDITS --}}
<h3>Credits ({{ count($credits) }} items) — {{ strtoupper($credits[0]->currency) }} ${{ number_format(($total_usdcredit + $total_audcredit), 2) }}
</h3>

<div class="main-top">
    <table style="width: 100%" width="100%">
        <thead>
        <tr class="dealer-price" style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
            <th>ID</th>
            <th>Date</th>
            <th>Description</th>
            <th>Source</th>
            <th>Amount</th>
            <th>Currency</th>
        </tr>
        </thead>
        <tbody>
        @forelse($credits as $credit)
            <tr>
                <td>{{ $credit->id }}</td>
                <td>{{ date('Y-m-d', strtotime($credit->date_added)) }}</td>
                <td>{{ $credit->description }}</td>
                <td>{{ ucfirst($credit->source) }}</td>
                <td class="text-right {{ $credit->type == 'remove' ? 'negative' : '' }}">
                    {{ $credit->type == 'remove' ? '-' : '' }}${{ number_format($credit->amount, 2) }}
                </td>
                <td>{{ strtoupper($credit->currency) }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">No credits found for this period.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{-- TRANSACTIONS --}}
    <h3 style="margin-top: 30px;">
        Transactions
        <span>
        ({{ $totalTransactions }} items)
        — {{ strtoupper($transactions[0]->currency) }} ${{ number_format($totalTransactionAmount, 2) }}
    </span>
    </h3>
</div>

<div class="main-top">
    <table style="width: 100%" width="100%">
        <thead>
        <tr class="dealer-price" style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
            <th>Date</th>
            <th>Description</th>
            <th>Payment Method</th>
            <th>Transaction ID</th>
            <th class="text-right">Amount</th>
            <th>Currency</th>
        </tr>
        </thead>
        <tbody>
        @foreach($transactions as $transaction)
            <tr>
                <td>{{ date('Y-m-d H:i:s', strtotime($transaction->updated_at)) }}</td>
                <td>PO{{ $transaction->invoice_id }}</td>
                <td>{{ $transaction->payment_method == 'add' ? 'Credit Added' : ucfirst($transaction->payment_method) }}</td>
                <td>{{ $transaction->transaction_id }}</td>
                <td class="text-right">${{ number_format($transaction->amount, 2) }}</td>
                <td>{{ strtoupper($transaction->currency) }}</td>
            </tr>
        @endforeach

        @foreach($refundtransactions as $refund)
            <tr>
                <td>{{ date('Y-m-d H:i:s', strtotime($refund->updated_at)) }}</td>
                <td>PO{{ $refund->order_id }}</td>
                <td>{{ $refund->refund_type == 'remove' ? 'Credit Removed' : ucfirst($refund->refund_type) }}</td>
                <td>{{ $refund->refundtransaction_id }}</td>
                <td class="text-right negative">-${{ number_format($refund->amount, 2) }}</td>
                <td>{{ strtoupper($refund->currency) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<!---------------------->

{{--<div class="main-top">
    <div class="tagline"> <p style="font-size: 20px; margin-bottom: 10px">Summary</p></div>
    <table style="width: 100%" width="100%">
        <thead>
        <tr class="dealer-price" style="background-color: #d8d8d8 !important;color:#000;border-radius: 10px;">
            <th >Total Credits</th>
            <th class="text-right">Currency</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Total Transations</td>
            <td class="text-right">$1,178.10</td>
        </tr>
        <tr>
            <td>Outstanding Balance</td>
            <td class="text-right"> $4,265.85</td>
        </tr>
        </tbody>
    </table>
</div>--}}

</body>
</html>
