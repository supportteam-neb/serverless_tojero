@extends('layouts.app')
@section('title', 'Edit '.($orgsettings->part ?? 'Part').' Order')
@section('content')
    @php
        $userTz = auth()->user()->timezone ?? config('app.timezone');
    @endphp
    <div class="container inner-main">
        <i class="fas fa-circle-notch fa-spin show-spinner"
           style="font-size:60px;position: absolute;left: 50%;top: 50%;z-index: 1000;color: #000000;display: none"></i>
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <style type="text/css">

                /**************NEW CSS 2022********************/
                show-shipping-address {
                    border: none !important;
                    padding: 0 !important;
                }

                #switch_on_off {
                    padding: 0 !important;
                }

                .add-parts-order {
                    padding: 0 !important;
                }

                label {
                    display: inline-block;
                    margin-bottom: .2rem;
                    font-size: 14px;
                }

                .form-control {
                    font-size: 14px;
                }

                .form-group {
                    margin-bottom: 5px;
                }

                .btn.btn-primary.back_button.btn-main {
                    /*background: #46a546 !important;*/
                    color: #fff !important;
                    margin-top: -10px;
                    /*border: 1px solid #46a546 !important;*/
                }

                .container.admin-edit-main td, .table th {
                    padding: .20rem .20rem;
                    vertical-align: top;
                    border: 1px solid #e3e6f0 !important;
                    font-size: 14px;
                }

                /***************** NAV TAB ********************/

                nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
                    color: #000;
                    background-color: #fff;
                    border-color: #dddfeb #dddfeb #fff;
                }

                .nav-tabs .nav-link {
                    margin-bottom: -1px;
                    border-top: 1px solid #ccc;
                    border-top-left-radius: .35rem;
                    border-top-right-radius: .35rem;
                    background: #f7f7f7;
                    margin-right: 1px;
                    border-right: 1px solid #ccc;
                    border-left: 1px solid #ccc;
                }

                .nav-link {
                    display: block;
                    padding: 4px 15px;
                    font-size: 15px;
                    color: #212121;
                    font-weight: 300 !important;
                }

                .container.admin-edit-main .nav-item.back a {
                    background: #2162a3;
                    border: #2162a3 1px solid;
                    color: #fff;
                }

                .invoice_items tr {
                    border-style: hidden;
                }

                .back_button {
                    color: #fff;
                    background-color: #4e73df;
                    border-color: #4e73df;
                    position: absolute;
                    right: 4px;
                    float: right;
                    margin: 2px auto;
                }

                li.nav-item.back {
                    /* display: block;
                    right: 140px;
                    /* width: 300px; */
                    position: absolute;
                }

                .nav-tabs {
                    border-bottom: 1px solid #dddfeb;
                    background: #dddfeb;
                    color: #fff;
                    background: #fff;
                }

                #cancel {
                    /*background: #000;*/
                }

                .table td {
                    padding: .75rem;
                    vertical-align: top;
                    border: 1px solid #e3e6f0 !important;
                    /*color: #585858;*/
                }

                .nav-tabs a {
                    color: #013273;
                    font-size: 15px;
                }

                .container.admin-edit-main .nav-item.pdf a {
                    background: #46a546;
                    border-color: #46a546;
                }

                .row {
                    display: flex;
                    flex-wrap: wrap;
                    margin-right: -.75rem;
                    margin-left: 0;
                }

                .btn-primary:not(:disabled):not(.disabled).active, .btn-primary:not(:disabled):not(.disabled):active, .show > .btn-primary.dropdown-toggle {
                    color: #fff;
                    background-color: #2162a3;
                    border-color: #2162a3;
                }

                .btn-primary.focus, .btn-primary:focus {
                    color: #fff;
                    background-color: #2162a3;
                    border-color: #2162a3;
                    box-shadow: 0 0 0 .2rem rgba(105, 136, 228, .5);
                }

                h3 {
                    padding-left: 10px;
                }

                #payment_submit {
                    margin-left: 10px;
                }

                #payment_refund {
                    margin-left: 10px;
                }

                #history td br {
                    margin-bottom: 5px !important;
                }

                .text-warning {
                    color: #2162a3 !important;
                    font-weight: bold;
                }

                #summary .form-control {
                    padding: .20rem 0 !important;
                }

                #summary .form-control {
                    display: block;
                    width: 100%;
                    height: auto;
                    padding: .15em 0rem;
                    font-size: 14px;
                    font-weight: 400;
                    line-height: 1.5;
                    /* color: #1a4d80 !important; */
                    background-color: transparent;
                    background-clip: padding-box;
                    border: none !important;
                    border-radius: 0rem;
                    transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
                }

                #summary .table td {
                    padding: .10rem .40rem !important;
                    vertical-align: top;
                    border: 1px solid #e3e6f0 !important;
                    color: #585858;
                    font-size: 14px;
                }

                #summary .table td:nth-of-type(1) {
                    text-align: right;
                }

                #summary .table td:nth-of-type(2) {
                    border-top: 2px solid #fff !important;
                }

                .invoice-main {
                    padding: 5px 30px;
                    font-size: 14px;
                }

                #profile #transaction_details td {
                    padding: .0rem .20rem;
                    vertical-align: top;
                    border: 1px solid #e3e6f0 !important;
                    color: #585858;
                    font-size: 14px;
                    line-height: 1.9;
                    margin: 5px !important;
                }

                #profile #transaction_details table td, #profile #transaction_details th {
                    padding: .15rem .20rem !important;
                    vertical-align: top;
                    border: 1px solid #e3e6f0 !important;
                }

                #profile .table thead th {
                    vertical-align: bottom;
                    border-bottom: 2px solid #e3e6f0;
                    padding: .20rem .75rem;
                }

                .table.invoice_items td {
                    padding: .0rem .20rem;
                    border: 1px solid #e3e6f0 !important;
                }

                #profile .table td, .table th {
                    padding: .20rem .20rem;
                    vertical-align: top;
                    border: 1px solid #e3e6f0 !important;
                }

                .btn.btn-danger {
                    /*background: #e02d1b;*/
                    /*color: #fff;*/
                    /*padding: .0rem .75rem;*/
                }

                .card.summery-text p {
                    font-size: 15px;
                    font-weight: normal;
                    color: #151515;
                }

                .card.summery-text b {
                    font-size: 15px;
                    color: #151515;
                }

                #profile .table.invoice_items {
                    padding: .0rem .20rem;
                    vertical-align: top;
                    border: 1px solid #e3e6f0 !important;
                    color: #585858;
                    font-size: 14px;
                    margin: 5px !important;
                }

                #documents hr {
                    margin-top: .30rem;
                    margin-bottom: .30rem;
                }

                /*****************Dashboard 2022 END*************/

                /************ @media only screen ****************/

                @media only screen and (max-width: 1320px) {
                    .container.admin-edit-main .nav-item {
                        width: 49%;
                        background: transparent;
                        color: #fff;
                        margin: 2px 2px;
                        color: #000;
                    }

                    .btn.btn-primary.back_button.btn-main {
                        background: #46a546 !important;
                        color: #fff !important;
                        margin-top: 14px;
                        border: 1px solid #46a546 !important;
                    }

                    .container.admin-edit-main .nav-tabs .nav-link {
                        margin-bottom: -1px;
                        border: 1px solid #eee;
                        border-top-left-radius: .35rem;
                        border-top-right-radius: .35rem;
                        color: #000;
                    }

                    .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
                        color: #2162a3 !important;
                        background-color: #fff;
                        border: 1px solid #c4c4c4;
                    }
                }

                @media only screen and (max-width: 400px) {
                    .container.admin-edit-main .nav-item {
                        width: 100%;
                        background: transparent;
                        color: #fff;
                        margin: 2px 2px;
                        color: #000;
                    }

                    .btn.btn-primary.back_button.btn-main {
                        background: #46a546 !important;
                        color: #fff !important;
                        margin-top: 5px;
                        border: 1px solid #46a546 !important;
                    }

                    .container.edit-main .nav-item {
                        width: 100%;
                        background: transparent !important;
                        color: #fff;
                        margin: 5px 0;
                        border-radius: 10px 10px 0 0;
                    }
                }

                .row.part-order-main .col-md-6 div {
                    background: #efefef;
                    font-size: 14px;
                    padding: 5px 10px;
                    border-bottom: 1px solid #fff;
                    color: #1a4d80;
                    font-weight: normal;
                }

                /************@media only End****************/
            </style>
            <div class="card">

                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ empty(old('tab')) || old('tab') == 'parts-tab' ? 'active' : '' }}"
                           id="parts-tab" data-toggle="tab" href="#parts" role="tab"
                           aria-controls="parts" aria-selected="true">{{ $orgsettings->part ?? 'Part' }} Order - Order
                            ID: PO{{$manufacturer->order_id}}</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" id="invoice-tab" data-toggle="tab" href="#invoice" role="tab"
                           aria-controls="invoice" aria-selected="false">Invoice</a>
                    </li>


                    <li class="nav-item back">
                        <a class="btn btn-primary back_button btn-main black-btn"
                           href="{{ route('add-parts-order.index') }}">Back</a>
                    </li>

                </ul>
                <!--                <div class="card-header">Parts Order - Order ID: {{ $manufacturer->order_id }}
                <span class="float-right">
                <a class="btn btn-primary" href="{{ route('add-parts-order.index') }}">Back</a>
                </span>
                </div>-->
            </div>
            <div class="card-body" id="part-order-inner">
                <button class="scroll1" onclick="tobottom()"><i class="fa fa-angle-down"></i></button>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="parts" role="tabpanel" aria-labelledby="parts-tab">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12">
                                <table class="table table-bordered">
                                    <tr>
                                        <td>
                                            <strong>
                                                Manufacturer: <span
                                                    id="manufacturer-name">{{ $manufacturer->manufacturer_name }}</span>
                                            </strong>
                                        </td>
                                        <td>
                                            <strong>
                                                {{ getProductName() }} SN: <?php echo $manufacturer->unique_id; ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <strong>
                                                Status:
                                                {{ $manufacturer->mfg_status }}
                                            </strong>
                                        </td>
                                    </tr>
                                </table>


                                <br>


                            </div>


                            <div class="col-md-12">
                                @if($manufacturer->mfg_status == 'Drafted' || $manufacturer->mfg_status == 'Info Required')
                                    <div class="row part-order-main">
                                        <div class="col-md-6">
                                            <h6>Manufacturer Details</h6>
                                            <div>Manufacturer: <strong>{{ $manufacturer->manufacturer_name }}</strong>
                                            </div>
                                            <div>Product(Hull SN): <strong>{{ $manufacturer->unique_id }}</strong></div>
                                            <div>Product(Model):
                                                <strong>{{ $manufacturer->year.' '.$manufacturer->manufacturer_name.' '. $manufacturer->model }}</strong>
                                            </div>
                                            <div>Dealer's Order #: <input class=" form-control-sm" type="text"
                                                                          id="dir_order"
                                                                          value="{{$manufacturer->dir_order}}"
                                                                          placeholder="Dealer's Order #"></div>
                                            {{--<div>Mfg's Order #:<input class="form-control form-control-sm" type="text"
                                                                      disabled="disabled"></div>--}}
                                            {{--<div>DC Order ID:</div>--}}
                                            <div>Status: <strong
                                                    id="currentStatus">{{ $manufacturer->mfg_status }}</strong></div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Order Details</h6>
                                            <div class="">

                                                    <?php


                                                    $first_submitted = \Carbon\Carbon::parse(@$manufacturer->first_submitted, 'UTC')
                                                                                     ->setTimezone($userTz)
                                                                                     ->format('Y-m-d H:i:s');

                                                    $last_submitted = \Carbon\Carbon::parse(@$manufacturer->last_submitted, 'UTC')
                                                                                    ->setTimezone($userTz)
                                                                                    ->format('Y-m-d H:i:s');
                                                    ?>
                                                <div>First Submitted:
                                                    <strong>{{ @$first_submitted }}</strong>
                                                </div>
                                                <div>Last Submitted:
                                                    <strong>{{ @$last_submitted }}</strong>
                                                </div>
                                                <div style="display: none">
                                                    <div>Mfg Viewed:</div>
                                                    <div>Mfg Pending:</div>
                                                    <div>Mfg Completed:</div>
                                                    <div>Cancelled:</div>
                                                </div>

                                                <div>Total Parts: <strong><span id="todp">
                                                ${{ number_format((float)$total_parts, 2, '.', ',') }}
                                            </span></strong></div>

                                                <div>Total Shipping: <strong><span id="total_shipping">
                                                ${{ number_format((float)$total_shipping_cost, 2, '.', ',') }}
                                            </span></strong></div>
                                                <div>Total Discount: <strong><span id="total_discount">  ${{ number_format((float)$total_discount, 2, '.', ',') }}</span></strong></div>
                                                <div>Total Cost: <strong><span id="total_cost">
                                                ${{ number_format(((float)$total_parts + (float)$total_shipping_cost), 2, '.', ',') }}
                                            </span></strong></div>

                                                <div>Total Retail Parts: <strong><span id="total_retail_cost">
                                                ${{ number_format((float)$totalretailparts, 2, '.', ',') }}
                                            </span></strong></div>
                                                {{--<div>Total fulfilled dealer price: $<span id="tfdp">0.00</span></div>--}}
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="row part-order-main">
                                        <div class="col-md-6">
                                            <h6>Manufacturer Details</h6>
                                            <div>Manufacturer:
                                                <strong>{{ $manufacturer->manufacturer_name }}</strong></div>
                                            <div>Product(Hull SN):
                                                <strong>{{ $manufacturer->unique_id }}</strong>
                                            </div>
                                            <div>Product(Model):
                                                <strong>{{ $manufacturer->year.' '.$manufacturer->manufacturer_name.' '. $manufacturer->model }}</strong>
                                            </div>
                                            <div>Dealer's Order #: <input class=" form-control-sm" type="text"
                                                                          disabled readonly
                                                                          id="dir_order"
                                                                          value="{{$manufacturer->dir_order}}"
                                                                          placeholder="Dealer's Order #"></div>
                                            {{--<div>Mfg's Order #:<input class="form-control form-control-sm" type="text"
                                                                      disabled="disabled"></div>--}}
                                            {{--<div>DC Order ID:</div>--}}
                                            <div>Status: <strong>{{ $manufacturer->mfg_status }}</strong></div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Order Details</h6>
                                            <div>First Submitted:
                                                <strong>{{ @$first_submitted }}</strong>
                                            </div>
                                            <div>Last Submitted:
                                                <strong>{{ @$last_submitted }}</strong>
                                            </div>
                                            <div style="display: none">
                                                <div>Mfg Viewed:</div>
                                                <div>Mfg Pending:</div>
                                                <div>Mfg Completed:</div>
                                                <div>Cancelled:</div>
                                            </div>

                                            <div>Total Ordered Price: <strong><span id="todp">
                                                ${{ number_format((float)$total_parts, 2, '.', ',') }}
                                            </span></strong></div>
                                            {{--<div>Total fulfilled dealer price: $<span id="tfdp">0.00</span></div>--}}

                                            <div>Total Shiping Cost: <strong><span id="total_shipping">
                                                ${{ number_format((float)$total_shipping_cost, 2, '.', ',') }}
                                            </span></strong></div>

                                            <div>Total Cost: <strong><span id="total_cost">
                                                ${{ number_format(((float)$total_parts + (float)$total_shipping_cost), 2, '.', ',') }}
                                            </span></strong></div>
                                        </div>

                                    </div>
                                @endif


                                <div class="" id="btn-show">
                                    @if($manufacturer->mfg_status == 'Info Required' || $manufacturer->mfg_status == 'Drafted')
                                        <button type="button" class="btn green-btn btn-lg-gap" id="edit-save-later"
                                                data-manufacturer-id="{{ $manufacturer->order_id }}" data-status="0"
                                                data-part-id-save-later="{{ $manufacturer->manufacturer_id }}"
                                                value="0">Save
                                        </button>
                                        <button type="button" class="btn green-btn btn-lg-gap"
                                                id="edit-save-later-close"
                                                data-manufacturer-id="{{ $manufacturer->order_id }}" data-status="0"
                                                data-part-id-save-later="{{ $manufacturer->manufacturer_id }}"
                                                value="1">Save and Close
                                        </button>
                                        @if($manufacturer->mfg_status == "Drafted")
                                            <button type="button" class="btn black-btn btn-lg-gap"
                                                    id="edit-save-submit"
                                                    data-manufacturer-id="{{ $manufacturer->manufacturer_id }}"
                                                    data-status="1"
                                                    data-part-id-save-submit="{{ $manufacturer->manufacturer_id }}"
                                                    data-submit="{{ $manufacturer->order_id }}"
                                                    data-mfg_status="Submitted">
                                                Submit
                                            </button>
                                        @elseif($manufacturer->mfg_status == "Info Required")
                                            <button type="button" class="btn black-btn btn-lg-gap"
                                                    id="edit-save-submit"
                                                    data-manufacturer-id="{{ $manufacturer->manufacturer_id }}"
                                                    data-status="1"
                                                    data-part-id-save-submit="{{ $manufacturer->manufacturer_id }}"
                                                    data-submit="{{ $manufacturer->order_id }}"
                                                    data-mfg_status="Info Required">
                                                Resubmit
                                            </button>
                                        @endif

                                        <button type="button" class="btn red-btn btn-lg-gap" id="cancel">
                                            Cancel
                                        </button>

                                    @endif
                                </div>

                            </div>

                            <ul class="nav nav-tabs" id="myTab2" role="tablist" style="margin-top: 30px;">

                                <li class="nav-item">
                                    <a class="nav-link {{ old('tab') == 'partsinner-tab' ? 'show active' : '' }}"
                                       id="partsinner-tab" data-toggle="tab" href="#partsinner" role="tab"
                                       aria-controls="partsinner"
                                       aria-selected="false">{{ $orgsettings->part ?? 'Part' }} <?php
                                                                                                $tparts = count(@$part_option) + count(@$customparts);

                                                                                                echo "<span id='partscount'>(" . $tparts . ")</span>";
                                                                                                ?></a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link active" id="notes-tab" data-toggle="tab" href="#notes" role="tab"
                                       aria-controls="notes" aria-selected="false">Notes <?php
                                                                                         $ncount = count(@$notes);
                                                                                         echo "<span id='notescount'>(" . $ncount . ")</span>";
                                                                                         ?></a>
                                </li>


                                <li class="nav-item">
                                    <a class="nav-link" id="shipping-tab" data-toggle="tab" href="#shipping" role="tab"
                                       aria-controls="shipping"
                                       aria-selected="false">Shipping <?php
                                                                      $scount = count(@$shipping_costs);
                                                                      echo "<span id='shipcount'>(" . $scount . ")</span>"; ?></a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ !empty(old('tab')) && old('tab') == 'attachment-tab' ? 'active' : '' }}"
                                       id="attachment-tab" data-toggle="tab" href="#attachment" role="tab"
                                       aria-controls="attachment"
                                       aria-selected="false">Attachments <?php
                                                                         $acount = count(@$attachments);
                                                                         echo "<span id='attcount'>(" . $acount . ")</span>";
                                                                         ?></a>
                                </li>


                            </ul>
                        </div>
                        <div class="tab-content" id="myTabContent2">
                            <div class="tab-pane {{ old('tab') == 'partsinner-tab' ? 'show active' : '' }}"
                                 id="partsinner" role="tabpanel" aria-labelledby="partsinner-tab">


                                @if($manufacturer->mfg_status == 'Drafted' || $manufacturer->mfg_status == 'Info Required')
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <div class="form-group" id="year-select">
                                                <strong>Year</strong>
                                                <select id="year_id" class="form-control" name="">
                                                    <option value="" selected value>Select Year</option>
                                                    @foreach ($years as $key => $value)
                                                        <option value="{{$value->id}}" name="{{$value->year}}">
                                                            {{$value->year}}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                {{--  <input type="hidden" disabled name="year_id" id="year_id"
                                                         value="{{$year_model['year_id']}}">

                                                  <input type="text" class="form-control" disabled name="year_name" id="year_name"
                                                         value="{{$year_model['year_name']}}">--}}
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group" id="model-select">
                                                <strong>Model</strong>

                                                <select id="model_id" class="form-control" name="">Select Model</select>
                                                {{-- <input type="text" class="form-control" disabled name="model_name" id="model_name"
                                                        value="{{$year_model['model_name']}}">
                                                 <input type="hidden" disabled name="model_id" id="model_id"
                                                        value="{{$year_model['model_id']}}">--}}
                                            </div>
                                        </div>

                                    </div>

                                @endif



                                @if($manufacturer->mfg_status == 'Drafted' || $manufacturer->mfg_status == 'Info Required')
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group" id="part-select">
                                                <strong>Part</strong>
                                                <select id="part" class="form-control" name="part" required>
                                                    {{-- <option value="" disabled selected value>Select Part</option>
                                                     @foreach ($parts as $key => $part)
                                                         <option value="{{$part->id}}" name="">
                                                             {{$part->mfg_part.' - '.$part->part_description.' ('.$part->uom.')'}}
                                                         </option>
                                                     @endforeach--}}
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label class="qty" style="display: block;"><strong>Qty
                                                        Ship</strong></label>
                                                <input type="number" class="form-control qty" id="qty" value="1"
                                                       style="display: block;">
                                            </div>
                                            <button type="button" class="btn green-btn"
                                                    style="float: right;margin:0px;"
                                                    id="part-searching">
                                                Advanced Search
                                            </button>
                                            <button type="button" class="btn  update-form-for-admin black-btn"
                                                    id="update-form"
                                                    data-add-id="{{ $manufacturer->manufacturer_id }}">Add
                                            </button>
                                            <span id="showdd-image" class="update-form-for-admin"></span>

                                            <button style="float: right;margin-right:5px;" type="button"
                                                    class="btn green-btn" id="custom-part">Custom Parts
                                            </button>
                                        </div>
                                        <div id="part_details" class="col-md-12">
                                            <div class="table-responsive">
                                                <div class="">

                                                </div>
                                                <br>
                                                <table class="table table-on-create" id="part-table" style="">
                                                    <thead class="thead-dark table-bordered">
                                                    <tr>
                                                        <th></th>
                                                        <th>ID</th>
                                                        <th></th>
                                                        <th>Desc</th>
                                                        <th>Tracking ID</th>
                                                        <th>Mfg {{ $orgsettings->part ?? 'Part' }} #</th>
                                                        <th>Qty Req</th>
                                                        <th>UOM</th>
                                                        <th>Mfg Comment</th>
                                                        <th class="price text-right">Dealer Price</th>
                                                        <th class="discount text-right">Discount</th> {{-- 🆕 --}}

                                                        <th class="retailprice text-right">Retail Price</th>
                                                        <th class="text-right">Sub-Total</th>
                                                    </tr>
                                                    </thead>

                                                        <?php $count = 1; ?>

                                                    {{-- ======================== PART ORDER OPTION ======================== --}}
                                                    @foreach($part_option as $option)
                                                            <?php
                                                            $image = '';
                                                            if (!empty($option->image)) {
                                                                $image = '<a id="show-image" data-item-id="' . $option->part_option_id . '" title="' . $option->part_description . '" style="margin: 0 auto;display: inline;cursor: pointer">
                        <i class="fas fa-paperclip"></i>
                      </a>';
                                                            }

                                                            $color = (trim(strtolower($option->back_ordered)) === "yes")
                                                                ? "#b15353; color:#fff;"
                                                                : "white";
                                                            $discountDisplay = '-';
                                                            $finalPrice = $option->final_price ?? $option->price;

                                                            if (!empty($option->discount) && (float)$option->discount > 0) {
                                                                $discountDisplay = $option->discount_type === 'percent'
                                                                    ? rtrim(rtrim(number_format($option->discount, 2), '0'), '.') . '%'
                                                                    : '$' . number_format((float)$option->discount, 2, '.', '');
                                                            }
                                                            ?>
                                                        <tr class="data-row" id="tr_{{ $count }}">
                                                            <td>
                                                                <a id="edit-item" href="javascript:;" data-item-id="{{ $option->part_option_id }}" title="Edit">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                &nbsp;
                                                                <a title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this), {{ $option->id }}, 'part', {{ $option->part_option_id }})"
                                                                   id="part-table-delete" data-part_option_price="{{ $option->price }}">
                                                                    <i class="far fa-trash-alt" style="color: #d52a1a"></i>
                                                                </a>
                                                            </td>

                                                            <td class="c">{{ $count }}</td>
                                                            <td style="display: none;" class="result_id">{{ $option->part_option_id }}</td>
                                                            <td class="image">{!! $image !!}</td>
                                                            <td class="desc">{{ $option->part_description }}</td>

                                                            <td class="track_id">
                                                                @if(!empty($partstracking[$option->id]))
                                                                    @php $track = $partstracking[$option->id]; @endphp
                                                                    @if(filter_var($track, FILTER_VALIDATE_URL))
                                                                        <a href="{{ $track }}" target="_blank" style="text-decoration:none;">{{ $track }}</a>
                                                                    @else
                                                                        {{ $track }}
                                                                    @endif
                                                                @endif
                                                            </td>

                                                            <td class="mfg_part">{{ $option->mfg_part }}</td>
                                                            <td class="qty" id="qty_{{ $count }}" style="background: {{ $color }}">{{ $option->qty }}</td>
                                                            <td class="uom">{{ $option->uom }}</td>
                                                            <td class="note">{{ $option->note }}</td>

                                                            <td class="price text-right">${{ number_format((float)$option->price, 2, '.', '') }}</td>
                                                            {{-- 🆕 Discount Field --}}
                                                            <td class="discount text-right" data-id="{{ $option->id }}" data-type="part">
                                                                @if(!empty($option->discount) && $option->discount > 0)
                                                                    @if($option->discount_type == 'percent')
                                                                        {{ rtrim(rtrim(number_format($option->discount, 2), '0'), '.') }}%
                                                                    @else
                                                                        ${{ number_format($option->discount, 2) }}
                                                                    @endif
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>

                                                            <td class="retailprice text-right">${{ number_format((float)$option->retail_price, 2, '.', '') }}</td>
                                                            <td class="sub text-right">${{ number_format((float)$option->sub_total, 2, '.', '') }}</td>

                                                            <td style="display:none;" class="part_type">part</td>
                                                            <td style="display:none;" class="edit_id">{{ $option->id }}</td>
                                                        </tr>
                                                            <?php $count++; ?>
                                                    @endforeach

                                                    {{-- ======================== CUSTOM PARTS ======================== --}}
                                                    @foreach($customparts as $option)
                                                            <?php
                                                            $discountDisplay = '-';
                                                            $finalPrice = $option->final_price ?? $option->price;
                                                            if (!empty($option->discount) && (float)$option->discount > 0) {
                                                                $discountDisplay = $option->discount_type === 'percent'
                                                                    ? rtrim(rtrim(number_format($option->discount, 2), '0'), '.') . '%'
                                                                    : '$' . number_format((float)$option->discount, 2, '.', '');
                                                            }
                                                            ?>
                                                        <tr class="data-row" id="tr_{{ $count }}">
                                                            <td>
                                                                <a id="edit-item" href="javascript:;" data-item-id="{{ $option->id }}" title="Edit">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                &nbsp;
                                                                <a title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this), {{ $option->id }}, 'custom')"
                                                                   id="part-table-delete" data-part_option_price="{{ $option->price }}">
                                                                    <i class="far fa-trash-alt" style="color: #d52a1a"></i>
                                                                </a>
                                                            </td>

                                                            <td class="c">{{ $count }}</td>
                                                            <td style="display:none;" class="result_id">{{ $option->id }}</td>
                                                            <td class="image"></td>
                                                            <td class="desc">{{ $option->part_description }}</td>

                                                            <td class="track_id">
                                                                @if(!empty($partscustomtracking[$option->id]))
                                                                    @php $track = $partscustomtracking[$option->id]; @endphp
                                                                    @if(filter_var($track, FILTER_VALIDATE_URL))
                                                                        <a href="{{ $track }}" target="_blank" style="text-decoration:none;">{{ $track }}</a>
                                                                    @else
                                                                        {{ $track }}
                                                                    @endif
                                                                @endif
                                                            </td>

                                                            <td class="mfg_part">{{ $option->mfg_part }}</td>
                                                            <td class="qty">{{ $option->qty }}</td>
                                                            <td class="uom">{{ $option->uom }}</td>
                                                            <td class="note">{{ $option->mfg_comment }}</td>

                                                            <td class="price text-right">${{ number_format((float)$option->price, 2, '.', '') }}</td>
                                                            <td class="discount text-right" data-id="{{ $option->id }}" data-type="custom">
                                                                @if(!empty($option->discount) && $option->discount > 0)
                                                                    @if($option->discount_type == 'percent')
                                                                        {{ rtrim(rtrim(number_format($option->discount, 2), '0'), '.') }}%
                                                                    @else
                                                                        ${{ number_format($option->discount, 2) }}
                                                                    @endif
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>

                                                            <td class="retailprice text-right">${{ number_format((float)$option->retail_price, 2, '.', '') }}</td>
                                                            <td class="sub text-right">${{ number_format((float)$option->sub_total, 2, '.', '') }}</td>

                                                            <td style="display:none;" class="part_type">custom</td>
                                                            <td style="display:none;" class="edit_id">{{ $option->id }}</td>
                                                        </tr>
                                                            <?php $count++; ?>
                                                    @endforeach
                                                </table>
                                            </div>
                                        </div>

                                    </div>
                                @else
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div id="part_details" class="col-md-12">
                                                <div class="table-responsive">
                                                    <table class="table table-on-create" id="part-table" style="">
                                                        <thead class="thead-dark table-bordered">
                                                        <tr>
                                                            <th>ID</th>
                                                            <th></th>
                                                            <th>Desc</th>
                                                            <th>Tracking ID</th>
                                                            <th>Mfg {{ $orgsettings->part ?? 'Part' }} #</th>
                                                            <th>Qty Req</th>
                                                            <th>UOM</th>
                                                            <th>Mfg Comment</th>
                                                            <th class="price text-right">Dealer Price</th>
                                                            <th class=" text-right">Discount</th> {{-- 🆕 --}}

                                                            <th class="retailprice text-right">Retail Price</th>
                                                            <th class="text-right">Sub-Total</th>
                                                        </tr>
                                                        </thead>

                                                            <?php $count = 1; ?>

                                                        {{-- ================== PART ORDER OPTION ================== --}}
                                                        @foreach($part_option as $option)
                                                                <?php
                                                                $image = '';
                                                                if (!empty($option->image)) {
                                                                    $image = '<a id="show-image" data-item-id="' . $option->part_option_id . '"
                        title="' . e($option->part_description) . '"
                        style="margin: 0 auto;display: inline;cursor: pointer">
                        <i class="fas fa-paperclip"></i></a>';

                                                                }

                                                                $color = (trim(strtolower($option->back_ordered)) === "yes")
                                                                    ? "#b15353; color:#fff;"
                                                                    : "white";
                                                                $finalPrice = $option->final_price ?? $option->price;

                                                                // 🧮 Format discount display
                                                                $discountDisplay = '-';
                                                                if (!empty($option->discount) && $option->discount > 0) {
                                                                    $discountDisplay = $option->discount_type === 'percent'
                                                                        ? rtrim(rtrim(number_format($option->discount, 2), '0'), '.') . '%'
                                                                        : '$' . number_format((float)$option->discount, 2, '.', '');
                                                                }
                                                                ?>
                                                            <tr class="data-row" id="tr_{{ $count }}">
                                                                <td class="c">{{ $count }}</td>
                                                                <td style="display:none;" class="result_id">{{ $option->part_option_id }}</td>
                                                                <td class="image">{!! $image !!}</td>
                                                                <td class="desc">{{ $option->part_description }}</td>
                                                                <td class="track_id">
                                                                    @if(!empty($partstracking[$option->id]))
                                                                        @php $track = $partstracking[$option->id]; @endphp
                                                                        @if(filter_var($track, FILTER_VALIDATE_URL))
                                                                            <a href="{{ $track }}" target="_blank" style="text-decoration:none;">{{ $track }}</a>
                                                                        @else
                                                                            {{ $track }}
                                                                        @endif
                                                                    @endif
                                                                </td>
                                                                <td class="mfg_part">{{ $option->mfg_part }}</td>
                                                                <td class="qty" id="qty_{{ $count }}" style="background: {{ $color }}">{{ $option->qty }}</td>
                                                                <td class="uom">{{ $option->uom }}</td>
                                                                <td class="note">{{ $option->note }}</td>

                                                                <td class="price text-right">${{ number_format((float)$option->price, 2, '.', '') }}</td>
                                                                <td class="text-right">{{ $discountDisplay }}</td> {{-- 🆕 --}}

                                                                <td class="retailprice text-right">${{ number_format((float)$option->retail_price, 2, '.', '') }}</td>
                                                                <td class="sub text-right">${{ number_format((float)$option->sub_total, 2, '.', '') }}</td>

                                                                    <?php $count++; ?>
                                                            </tr>
                                                        @endforeach

                                                        {{-- ================== CUSTOM PARTS ================== --}}
                                                        @foreach($customparts as $option)
                                                                <?php
                                                                $finalPrice = $option->final_price ?? $option->price;
                                                                $discountDisplay = '-';
                                                                if (!empty($option->discount) && $option->discount > 0) {
                                                                    $discountDisplay = $option->discount_type === 'percent'
                                                                        ? rtrim(rtrim(number_format($option->discount, 2), '0'), '.') . '%'
                                                                        : '$' . number_format((float)$option->discount, 2, '.', '');
                                                                }
                                                                ?>
                                                            <tr class="data-row" id="tr_{{ $count }}">
                                                                <td class="c">{{ $count }}</td>
                                                                <td style="display:none;" class="result_id">{{ $option->id }}</td>
                                                                <td class="image"></td>
                                                                <td class="desc">{{ $option->part_description }}</td>
                                                                <td class="track_id">
                                                                    @if(!empty($partscustomtracking[$option->id]))
                                                                        @php $track = $partscustomtracking[$option->id]; @endphp
                                                                        @if(filter_var($track, FILTER_VALIDATE_URL))
                                                                            <a href="{{ $track }}" target="_blank" style="text-decoration:none;">{{ $track }}</a>
                                                                        @else
                                                                            {{ $track }}
                                                                        @endif
                                                                    @endif
                                                                </td>
                                                                <td class="mfg_part">{{ $option->mfg_part }}</td>
                                                                <td class="qty">{{ $option->qty }}</td>
                                                                <td class="uom">{{ $option->uom }}</td>
                                                                <td class="note">{{ $option->mfg_comment }}</td>

                                                                <td class="price text-right">${{ number_format((float)$option->price, 2, '.', '') }}</td>
                                                                <td class="text-right">{{ $discountDisplay }}</td> {{-- 🆕 --}}

                                                                <td class="retailprice text-right">${{ number_format((float)$option->retail_price, 2, '.', '') }}</td>
                                                                <td class="sub text-right">${{ number_format((float)$option->sub_total, 2, '.', '') }}</td>

                                                                    <?php $count++; ?>
                                                            </tr>
                                                        @endforeach
                                                    </table>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                @endif


                            </div>


                            <div class="tab-pane active" id="notes" role="tabpanel" aria-labelledby="notes-tab">


                                <div id="notes_details" class="col-md-12">
                                    <div class="table-responsive">
                                        <div class="">
                                            <span><strong>Notes</strong></span>
                                            {{-- <button class="btn green-btn back_button btn-main" href="#"
                                                     id="add_new_notes" style="border: 1px solid #46a546 !important">Add
                                                 Note
                                             </button>--}}
                                        </div>
                                        <br>
                                        <table class="table table-on-create" id="notes-table"
                                               style="margin-top: 30px;">
                                            <thead class="thead-dark table-bordered">
                                            <tr class="">
                                                <th width="5%"></th>
                                                <th width="3%">ID</th>
                                                <th width="10%">Date</th>
                                                <th width="20%">From</th>
                                                <th>Note</th>

                                            </tr>
                                            </thead>
                                            <?php $count = 1; ?>

                                            @foreach($notes as $value => $option)
                                                {{--  {{ dump($data[$value]) }}--}}
                                                <tr class="data-row" id="tr_{{$count}}">
                                                        <?php //dd($data); ?>
                                                    <td> <?php if ($manufacturer->mfg_status == 'Drafted'){ ?>{{--<a id="edit-notes" href="javascript:;"
                                                       data-item-id="{{ $option->id}}"
                                                       title="Edit"><i class="fas fa-edit"></i></a>--}}
                                                        &nbsp;
                                                        {{--<a title="Delete" href="javascript:;"
                                                           onclick="return  deleteNotesRow($(this))"
                                                           id="notes-delete">
                                                            <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                        </a>--}} <?php } ?></td>
                                                    <td class="c">{{ $count }}</td>
                                                    <td style="display: none;"
                                                        class="result_id">{{ $option->id}}</td>
                                                    <td class="created_from">
                                                        {{ \Carbon\Carbon::parse($option->created_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s') }}
                                                    </td>
                                                    <td class="created_by">{{$option->name}}</td>
                                                    <td class="notes_desc preserveLines">{{$option->notes}}</td>

                                                        <?php $count++; ?>
                                                </tr>
                                            @endforeach

                                        </table>

                                        <div style="text-align: center;">
                                            <button class="btn green-btn" href="#"
                                                    id="add_new_notes" style="border: 1px solid #46a546 !important">Add
                                                Note
                                            </button>
                                        </div>
                                    </div>
                                </div>


                                <div class="modal fade" id="add_notes" tabindex="-1" role="dialog"
                                     aria-labelledby="add_notes-label"
                                     aria-hidden="true">
                                    <div class="modal-dialog modal-sm" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="add_notes-label">Add Note</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close"><span
                                                        aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body" id="attachment-body-content">
                                                <div class="card text-white bg-dark mb-0">
                                                    <!-- desc -->
                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Note:</label>
                                                        <textarea class="form-control rounded-0 preserveLines"
                                                                  name="note-description"
                                                                  id="note-description" rows="10"></textarea>
                                                    </div><!-- /desc -->

                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn green-btn" id="note-submit"
                                                        data-dismiss="modal">
                                                    Submit
                                                </button>
                                                <button type="button" class="btn red-btn"
                                                        data-dismiss="modal">Close
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div
                                class="tab-pane fade {{ !empty(old('tab')) && old('tab') == 'shipping-tab' ? 'show active' : '' }}"
                                id="shipping" role="tabpanel" aria-labelledby="shipping-tab">

                                <div class="row">


                                    <div class="col-sm-12">


                                        <span><strong>Shipping Costs</strong></span>
                                        <?php if ($manufacturer->mfg_status == "Drafted"){ ?>
                                        {{-- <button class="btn green-btn back_button btn-main " href="#"
                                                 id="add_shipping_new" style="border: 1px solid #46a546 !important">
                                             Add Shipping
                                         </button>--}}

                                        <?php } ?>
                                        <table class="table table-on-create" id="shipping-table"
                                               style="margin-top: 30px;">
                                            <thead class="thead-dark table-bordered">
                                            <tr class="">
                                                <th></th>
                                                <th>ID</th>
                                                {{--<th>Created By</th>--}}
                                                <th>Description</th>

                                                <th>Include in Total</th>
                                                <th>Cost</th>
                                            </tr>
                                            </thead>
                                            <?php $count = 1; ?>
                                            @foreach($shipping_costs as $value => $option)
                                                {{--  {{ dump($data[$value]) }}--}}
                                                <tr class="data-row" id="tr_{{$count}}">
                                                        <?php //dd($data); ?>
                                                    <td>{{--<a id="edit-shipping-cost" href="javascript:;"
                                                       data-item-id="{{ $option->id}}"
                                                       title="Edit"><i class="fas fa-edit"></i></a>--}}
                                                        &nbsp; <?php if ($manufacturer->mfg_status == "Drafted"){ ?>
                                                        {{--<a title="Delete" href="javascript:;"
                                                           onclick="return  deleteShippingCostRow($(this), {{ $option->cost }}, {{ $count }})"
                                                           id="shipping-cost-delete"
                                                           data-part_option_price="{{ $option->cost }}">
                                                            <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                        </a>--}}<?php } ?></td>
                                                    <td class="c">{{ $count }}</td>
                                                    <td style="display: none;"
                                                        class="result_id">{{ $option->id}}</td>
                                                    {{--  <td class="created_by">{{$option->name}}</td>--}}
                                                    <td class="shipping_desc">{{$option->description}}</td>

                                                    <td id="include_in_total" class="include_in_total"><input
                                                            type="checkbox" id="includeintotal"
                                                            <?php if ($option->include_in_total == 1) echo "checked"; ?> disabled>
                                                    </td>
                                                    <td class="cost" data-value="{{ $option->cost }}"
                                                        id="cost_{{ $count }}">{{$option->cost}}</td>


                                                        <?php $count++; ?>
                                                </tr>
                                            @endforeach

                                        </table>
                                    </div>


                                    <div class="col-md-12">
                                        @if($manufacturer->mfg_status == 'Drafted' || $manufacturer->mfg_status == 'Info Required')
                                            <div class="row part-order-main">
                                                <div class="col-md-6">
                                                    <h6>Billing Address</h6>
                                                    <div>Name:<strong>{{ $billing->shipping_name }}</strong></div>
                                                    <div>Address: <strong>{{ $billing->address }}</strong></div>
                                                    <div>City: <strong>{{ $billing->city }}</strong></div>
                                                    <div>State/Province/Region: <strong>{{ $billing->state }}</strong>
                                                    </div>
                                                    <div>Country: <strong>{{ $billing->country }}</strong></div>
                                                    <div>Zip/Postal Code: <strong>{{ $billing->zip }}</strong></div>
                                                    <div>Phone Number: <strong>{{ $billing->phone }}</strong></div>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Shipping Address</h6>
                                                    <select id="shipping_location" class="form-control ">
                                                        <option value="0">Default</option>
                                                        @foreach ($address as $show)
                                                            <option value="{{$show->id}}"
                                                                {{ $show->id == $manufacturer->shipping ? 'selected' : '' }}>
                                                                {{ $show->shipping_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    <div class="" id="switch_on_off">
                                                        @if($manufacturer->shipping == 0)
                                                            <div>Shipping Name:
                                                                <strong>{{ $shipping->shipping_name }}</strong></div>
                                                            <div>Address: <strong>{{ $shipping->address }}</strong>
                                                            </div>
                                                            <div>City: <strong>{{ $shipping->city }}</strong></div>
                                                            <div>State: <strong>{{ $shipping->state }}</strong></div>
                                                            <div>Country: <strong>{{ $shipping->country }}</strong>
                                                            </div>
                                                            <div>Zip: <strong>{{ $shipping->zip }}</strong></div>
                                                            <div>Phone: <strong>{{ $shipping->phone }}</strong></div>
                                                            <div>Method: <strong>UPS</strong></div>
                                                        @else
                                                            <div class="show-shipping-address" id="">
                                                                <div>Shipping Name:
                                                                    <strong>{{ $shipping->shipping_name }}</strong>
                                                                </div>
                                                                <div>Address: <strong>{{ $shipping->address }}</strong>
                                                                </div>
                                                                <div>City: <strong>{{ $shipping->city }}</strong></div>
                                                                <div>State: <strong>{{ $shipping->state }}</strong>
                                                                </div>
                                                                <div>Country: <strong>{{ $shipping->country}}</strong>
                                                                </div>
                                                                <div>Zip: <strong>{{ $shipping->zip }}</strong></div>
                                                                <div>Phone: <strong>{{ $shipping->phone }}</strong>
                                                                </div>
                                                                <div>Method:<strong> {{ $shipping->carrier }}</strong>
                                                                </div>
                                                                {{--<div>Comment: {{ $shipping->comment }}</div>--}}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="row part-order-main">

                                                <div class="col-md-6">
                                                    <h6>Billing Address</h6>
                                                    <div>Name:<strong>{{ $billing->shipping_name }}</strong></div>
                                                    <div>Address: <strong>{{ $billing->address }}</strong></div>
                                                    <div>City: <strong>{{ $billing->city }}</strong></div>
                                                    <div>State/Province/Region: <strong>{{ $billing->state }}</strong>
                                                    </div>
                                                    <div>Country: <strong>{{ $billing->country }}</strong></div>
                                                    <div>Zip/Postal Code: <strong>{{ $billing->zip }}</strong></div>
                                                    <div>Phone Number: <strong>{{ $billing->phone }}</strong></div>
                                                </div>

                                                <div class="col-md-6">
                                                    <h6>Shipping Address</h6>
                                                    @if($manufacturer->shipping == 0)
                                                        <div>Shipping Name:
                                                            <strong>{{ $shipping->shipping_name }}</strong>
                                                        </div>
                                                        <div>Address: <strong>{{ $shipping->address }}</strong></div>
                                                        <div>City: <strong>{{ $shipping->city }}</strong></div>
                                                        <div>State: <strong>{{ $shipping->state }}</strong></div>
                                                        <div>Country: <strong>{{ $shipping->country }}</strong></div>
                                                        <div>Zip: <strong>{{ $shipping->zip }}</strong></div>
                                                        <div>Phone: <strong>{{ $shipping->phone }}</strong></div>
                                                        <div>Method: <strong>UPS</strong></div>
                                                    @else
                                                        <div>Shipping Name:
                                                            <strong>{{ $shipping->shipping_name }}</strong>
                                                        </div>
                                                        <div>Address: <strong>{{ $shipping->address }}</strong></div>
                                                        <div>City: <strong>{{ $shipping->city }}</strong></div>
                                                        <div>State: <strong>{{ $shipping->state }}</strong></div>
                                                        <div>Country: <strong>{{ $shipping->country }}</strong></div>
                                                        <div>Zip: <strong>{{ $shipping->zip }}</strong></div>
                                                        <div>Phone: <strong>{{ $shipping->phone }}</strong></div>
                                                        <div>Method: <strong>{{ $shipping->carrier }}</strong></div>
                                                        {{--<div>Comment: <strong>{{ $shipping->comment }}</strong></div>--}}
                                                    @endif
                                                </div>
                                            </div>

                                        @endif
                                    </div>
                                </div>


                                <div class="modal fade" id="add_shipping_cost" tabindex="-1" role="dialog"
                                     aria-labelledby="add_shipping_cost-label"
                                     aria-hidden="true">
                                    <div class="modal-dialog modal-sm" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="add_shipping_cost-label">Shipping
                                                    Cost - New
                                                    Shipping Cost</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close"><span
                                                        aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body" id="attachment-body-content">
                                                <div class="card text-white bg-dark mb-0">
                                                    <!-- desc -->
                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Description</label>
                                                        <input type="text" name="" class="form-control"
                                                               id="shipping-description">
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Cost</label>
                                                        <input type="text" name="" class="form-control"
                                                               id="shipping-cost" value="0.00">
                                                    </div>

                                                    <div class="form-group">

                                                        <input type="checkbox" name="" class="form-control"
                                                               id="include-in-shipping" value="1" checked>Include
                                                        in
                                                        shipping total
                                                    </div>
                                                    <!-- /desc -->

                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn green-btn" id="add-shipping"
                                                        data-dismiss="modal">
                                                    Submit
                                                </button>
                                                <button type="button" class="btn red-btn"
                                                        data-dismiss="modal">
                                                    Close
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-12" style="margin-top: 30px;">
                                    <div class="row part-order-main">


                                    </div>

                                </div>
                            </div>

                            <div
                                class="tab-pane fade  {{ !empty(old('tab')) && old('tab') == 'attachment-tab' ? 'show active' : '' }}"
                                id="attachment" role="tabpanel" aria-labelledby="attachment-tab">


                                <link
                                    href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                                    rel="stylesheet">

                                <script
                                    src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>


                                <form action="{{ route('partsdropzone.storeDropzone') }}" method="post"
                                      enctype="multipart/form-data" id="dropzone" class="dropzone">
                                    @csrf
                                    <div>
                                        <h3>Upload Multiple Images and Videos By Click On Box</h3>
                                    </div>
                                    <input type="hidden" id="part_iddropzone" name="part_iddropzone"
                                           value="{{$manufacturer->order_id}}">
                                </form>
                                <br/>
                                <div style="float: left;margin-right: 10px;">

                                    <!-- Buttons to choose list or grid view -->
                                    <a class="btnwar btnwar2 active" onclick="listView()" style="cursor: pointer;">
                                        <i class="fa fa-bars"></i> List
                                    </a>
                                    <a class="btnwar btnwar3" onclick="gridView()" style="cursor: pointer;"><i
                                            class="fa fa-th-large"></i> Grid
                                    </a>
                                </div>
                                <div style="float: right;margin-right: 10px;">
                                    <a href="/Partapi/downloadall/{{$manufacturer->order_id}}"
                                       id="downloadall_attachment">
                                        <button type="button" class="btn green-btn" id="image-submit">Download All
                                        </button>
                                    </a>
                                </div>
                                <br/>
                                <div id="attachment-list">
                                    <table class="table table-on-create" id="attachment-table"
                                           style="margin-top: 30px;">
                                        <thead class="thead-dark table-bordered">
                                        <tr class="">
                                            <th></th>
                                            <th>ID</th>
                                            {{--<th>Created By</th>--}}
                                            <th>Date</th>
                                            <th>Name</th>
                                            <th>Description</th>

                                        </tr>
                                        </thead>

                                        <?php $count = 1; if (@$attachments) { ?>
                                        @foreach(@$attachments as  $value => $option)

                                            <tr class="data-row" id="tr_{{$count}}">
                                                    <?php //dd($data); ?>


                                                <td> <?php if ($manufacturer->mfg_status == "Drafted"){ ?><a
                                                        title="Delete"
                                                        href="javascript:;"
                                                        onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ $count }})"
                                                        id="attachment-delete">
                                                        <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                    </a> <a title="Edit" href="javascript:;"
                                                            id="edit_attachmentlist" data-id="{{$option->id}}"><i
                                                            class="fas fa-edit"></i></a> <?php } ?></td>
                                                <td class="c">{{ $count }}</td>
                                                <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                                {{--<td class="created_by">{{$option->name}}</td>--}}
                                                <td class="created_from">{{ \Carbon\Carbon::parse($option->updated_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s') }}</td>
                                                <td class="image_name"><a id="show-attachment-part"
                                                                          data-item-id="{{ $option->id }}"
                                                                          title="{{ $option->filename }}"
                                                                          style="margin: 0 auto;display: inline;cursor: pointer">{{$option->filename}} </a>
                                                </td>
                                                <td class="imagedesc_{{$option->id}}">{{$option->description }}</td>

                                                    <?php $count++; ?>
                                            </tr>
                                        @endforeach
                                        <?php } ?>
                                    </table>

                                </div>
                                <div id="attachment-grid">


                                </div>
                                <div class="modal fade" id="editwarranty_desc" tabindex="-1" role="dialog"
                                     aria-labelledby="editwarranty_desc-label"
                                     aria-hidden="true">
                                    <div class="modal-dialog modal-sm" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="add_notes-label">Edit Description</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close"><span
                                                        aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body" id="editwarranty_desc-body-content">
                                                <div class="card text-white bg-dark mb-0">
                                                    <!-- desc -->
                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Description:</label>
                                                        <textarea class="form-control rounded-0"
                                                                  name="editwarranty_description"
                                                                  id="editwarranty_description" rows="10"></textarea>
                                                    </div><!-- /desc -->
                                                    <input type="hidden" id="editwarrantydescmodal"
                                                           name="editwarrantydescmodal">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn green-btn" id="description-submit"
                                                        data-dismiss="modal">
                                                    Submit
                                                </button>
                                                <button type="button" class="btn red-btn"
                                                        data-dismiss="modal">Close
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <script type="text/javascript">
                                    /*  Dropzone.options.imageUpload = {
                                          maxFilesize         :       1,
                                          acceptedFiles: ".jpeg,.jpg,.png,.gif"
                                      };*/
                                    Dropzone.options.dropzone =
                                        {
                                            maxFiles: {{@$file_no}},
                                            maxFilesize: {{@$file_limit}},
                                            //~ renameFile: function(file) {
                                            //~ var dt = new Date();
                                            //~ var time = dt.getTime();
                                            //~ return time+"-"+file.name;    // to rename file name but i didn't use it. i renamed file with php in controller.
                                            //~ },
                                            acceptedFiles: "{{@$extns}}",
                                            addRemoveLinks: true,
                                            timeout: 50000,
                                            init: function () {

                                                // Get images
                                                var myDropzone = this;
                                                $.ajax({
                                                    url: '/Partapi/getAttachments/' + {{$manufacturer->order_id}},
                                                    type: 'GET',
                                                    dataType: 'json',
                                                    success: function (data) {
                                                        //console.log(data);
                                                        $.each(data, function (key, value) {

                                                            /* var file = {name: value.name, size: value.size};
                                                             myDropzone.options.addedfile.call(myDropzone, file);
                                                             myDropzone.options.thumbnail.call(myDropzone, file, value.path);
                                                             myDropzone.emit("complete", file);*/
                                                        });
                                                    }
                                                });
                                            },
                                            removedfile: function (file) {
                                                if (this.options.dictRemoveFile) {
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
                                                            url: '/partsapi/DeleteAttachments/' + {{$manufacturer->order_id}},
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
                                                }
                                            },

                                            success: function (file, response) {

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
                                                    '<td>&nbsp;' +
                                                    '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),' + response.lastinsert.id + ',' + table_counter + ')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                                                    '<td class="c">' + table_counter + '</td>' +
                                                    '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                                                    /* '<td class="created_by">' + finalDate + '</td>' +*/
                                                    '<td class="created_from">' + response.lastinsert.name + '</td>' +
                                                    '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-part" data-item-id="' + response.lastinsert.id + '" title="' + response.lastinsert.filename + '" style="margin: 0 auto;display: inline;cursor: pointer" >' + response.lastinsert.filename + '</a></td>' +
                                                    '<td class="imagedesc_' + response.lastinsert.id + '">' + response.lastinsert.description + '</td>' +
                                                    '</tr>';

                                                let partscount = $('#attachmentcount').text().replace('(', '');

                                                partscount = partscount.replace(')', '');


                                                if (partscount == "") {

                                                    partscount = 0;
                                                }

                                                let partsc = parseInt(partscount) + parseInt(1);

                                                $('#attachmentcount').text('(' + partsc + ')');

                                                $('#attachment-table').append(html);
                                                gridView();
                                                file.previewElement.id = response.success;
                                                //console.log(file);

                                                $('.dz-preview').remove()
                                                // set new images names in dropzone’s preview box.
                                                var olddatadzname = file.previewElement.querySelector("[data-dz-name]");
                                                file.previewElement.querySelector("img").alt = response.success;
                                                olddatadzname.innerHTML = response.success;

                                                $('.dz-preview').remove()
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

                    <div class="tab-pane fade" id="invoice" role="tabpanel" aria-labelledby="invoice-tab">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="card">
                                    <div class="card-body">

                                        <table class="table" style="color: black;">
                                            <tbody>
                                            <tr>

                                                <td>Client Name :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$clientname}}</span></td>

                                            </tr>
                                            <tr>

                                                <td>Invoice Date :</td>
                                                <td style="background-color: #efefef;">

                                                    <input type='date' name="view_invoice_date"
                                                           id='view_invoice_date'
                                                           class="form-control"
                                                           value="<?php if (preg_match("/[1-9]/",
                                                                   @$invoice->created_at)) {
                                                                   echo date("Y-m-d", strtotime(@$invoice->created_at));
                                                               } ?>" disabled/>
                                                {{-- <span><?php echo date('d/m/Y');?></span></td>--}}

                                            </tr>
                                            <tr>

                                                <td>Due Date :</td>
                                                <td style="background-color: #efefef;">
                                                    <input type='date' name="view_invoice_due"
                                                           id='view_invoice_due'
                                                           class="form-control"
                                                           value="<?php if (preg_match("/[1-9]/",
                                                                   @$invoice->due_at)) {
                                                                   echo date("Y-m-d", strtotime(@$invoice->due_at));
                                                               } ?>" disabled/>
                                                {{-- <span><?php echo date('d/m/Y');?></span></td>--}}

                                            </tr>
                                            @if(@$invoice->invoice_reference != "")
                                                <tr>
                                                    <td>Invoice Ref :</td>
                                                    <td><span>{{ @$invoice->invoice_reference }}</span>
                                                    </td>
                                                </tr>
                                            @endif
                                            <?php if (@$invoice->exchange_rate <= 0){ ?>
                                            <tr>

                                                <td>Total {{ $orgsettings->part ?? 'Parts' }} :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>${{ number_format((float)$total_parts, 2, '.', ',')  }}</span>
                                                </td>

                                            </tr>
                                            <tr>

                                                <td>Total Shipping :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>${{ number_format((float)$total_shipping_cost, 2, '.', ',')  }}</span>
                                                </td>

                                            </tr>
                                            <tr>

                                                <td>Total Order :</td>
                                                <td>
                                                    <span><b>${{ number_format((float)($total_parts + $total_shipping_cost), 2, '.', ',')  }}</b></span>
                                                </td>

                                            </tr>
                                            <tr>

                                                <td>Total Retail {{ $orgsettings->part ?? 'Parts' }} :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>${{ number_format((float)$totalretailparts, 2, '.', ',')  }}</span>
                                                </td>

                                            </tr>
                                            <tr>

                                                <td>Total Deposit :</td>
                                                <td style="font-weight: bold;color: #e02d1b;">
                                                    <span>${{ number_format((float)$deposit, 2, '.', '')  }}</span>
                                                </td>

                                            </tr>
                                            <tr>

                                                <td>Balance :</td>
                                                <td style="background-color: #efefef; color: #1a4d80;">
                                                        <span id="balance_amount"
                                                              style="color: #e02d1b; font-weight: 600;">
                                                            ${{ number_format((float)$balance_amount, 2, '.', '') }}
                                                        </span>
                                                </td>

                                            </tr>

                                            <?php } ?>

                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                            <?php if (@$invoice->exchange_rate > 0){ ?>
                            <div class="col-sm-3">
                                <div class="card">
                                    <div class="card-body">

                                        <table class="table" style="color: black;">
                                            <tbody>

                                            @if(@$preferences->selectexchange == "1")
                                                <tr>
                                                    <td>Exchange Rate :</td>
                                                    <td style="border: 1px solid #e3e6f0 !important;background-color: #efefef"
                                                        class="text-right">
                                                        {{number_format((float)$invoice->exchange_rate,2,'.',',')}}
                                                    </td>
                                                </tr>
                                            @endif

                                            <tr>

                                                <td>AUD Total {{ $orgsettings->part ?? 'Parts' }} :</td>
                                                <td style="background-color: #efefef;text-align: right">
                                                                   <span id="usd_invoice">

                                                              <?php $aud_parts = (($total_parts) / $invoice->exchange_rate);

                                                                           if (@$preferences->showtax == 2) {
                                                                               $aud_parts = ($aud_parts * 100) / (100 + 10);
                                                                               // $aud_con = $aud_con;
                                                                           } else {

                                                                               $aud_parts = $aud_parts;
                                                                           }

                                                                           ?>
                                                                       ${{number_format((float)$aud_parts,2,'.',',')}}
                                                                   </span>
                                                </td>

                                            </tr>
                                            <tr>

                                                <td>AUD Shipping :</td>
                                                <td style="background-color: #efefef;text-align: right">
                                                                   <span id="usd_total">

                                                                     <?php $aud_shipping = (($total_shipping_cost) / $invoice->exchange_rate);
                                                                           if (@$preferences->showtax == 2) {
                                                                               $aud_shipping = ($aud_shipping * 100) / (100 + 10);
                                                                               // $aud_con = $aud_con;
                                                                           } else {

                                                                               $aud_shipping = $aud_shipping;
                                                                           }

                                                                           ?>
                                                                       ${{number_format((float)$aud_shipping,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                </td>

                                            </tr>

                                            <tr>

                                                <td>AUD GST :</td>
                                                <td style="background-color: #efefef;text-align: right">
                                                                   <span id="aud_gst">
                                                                       <?php $aud_gst = ($aud_parts + $aud_shipping) * 0.1; ?>
                                                                       ${{number_format((float)$aud_gst,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                </td>

                                            </tr>

                                            <tr>

                                                <td>AUD Total :</td>
                                                <td style="background-color: #efefef;text-align: right">
                                                                   <span id="aud_deposit"
                                                                         style="font-weight: 600;">

                                                                        <?php //$aud_gst = (($total_due+$audinvoiceitems)/$invoice->exchange_rate) * 0.1;
                                                                           $aud_final = $aud_parts + $aud_shipping + $aud_gst; ?>
                                                                      <b> ${{number_format((float)$aud_final,2,'.',',')}}</b>
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                </td>

                                            </tr>
                                            <tr>

                                                <td>AUD Deposit :</td>
                                                <td id="aud_sub_total"
                                                    style="font-weight: bold;color: #e02d1b;">
                                                    ${{number_format((float)$aud_diposit,2,'.',',')}}
                                                    {{--                                                            ${{$invoice->amount}}--}}
                                                </td>

                                            </tr>
                                            <tr>

                                                <td>AUD Balance :</td>
                                                <td style="background-color: #efefef;text-align: right">
                                                                   <span id="aud_gst" style="font-weight: bold;color: #e02d1b;">
                                                                       <?php $aud_balance = ($aud_parts + $aud_shipping - $aud_diposit + $aud_gst); ?>
                                                                       ${{number_format((float)$aud_balance,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                </td>

                                            </tr>


                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>


                            <div class="col-sm-3" style="float: right">
                                <div class="card">
                                    <div class="card-body">
                                        <p style="text-align: center;"><?php $statuspaid = $balance_amount == "0" ? "PAID" : "UNPAID" ?>
                                                                       <?php if ($statuspaid == "PAID"){ ?>
                                            <span
                                                style="color: green;font-weight: bold;font-size: 18px;">{{$statuspaid}}</span>
                                            <?php } if ($statuspaid == "UNPAID"){ ?>
                                            <span
                                                style="color: red;font-weight: bold;font-size: 18px;">{{$statuspaid}}</span>
                                            <?php } ?>
                                            <br/>
                                            Last Capture Attempt:
                                            <b><?php if ($transactions) {
                                                   $lasttransaction = end($transactions);

                                                   if ($lasttransaction != "") {
                                                       $userTz = auth()->user()->timezone ?? config('app.timezone');

                                                       echo \Carbon\Carbon::parse($lasttransaction->created_at, 'UTC')
                                                                          ->setTimezone($userTz)
                                                                          ->format('Y/m/d H:i:s');
                                                   } ?></b>
                                            <br/>Last Payment Method: <b><?php if ($lasttransaction != "") {
                                                    echo $lasttransaction->payment_method;
                                                }
                                                                         } ?></b>
                                        </p>

                                    </div>
                                </div>
                            </div>

                            @if(isset($dcinvoicepref) && $preferences != "" && $dcinvoicepref->share_dc == 1)
                                <a class="btn green-btn" id="invoicepdfshow"
                                   style="border: 1px solid #46a546 !important"
                                   href="#">DC Invoice</a>

                            @endif
                        </div>
                        <div class="col-sm-6" style="float: right">
                            <div class="card">
                                <div class="card-body">

                                </div>
                            </div>
                        </div>


                        @if(count($transactions) > 0 || count($refundtransactions) > 0)
                            <h3>Transactions</h3>
                            <table class="table" width="100%" id="transaction_details">
                                <thead>
                                <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                    <th scope="col">Date</th>
                                    <th scope="col">Payment Method</th>
                                    <th scope="col">Transaction ID</th>
                                    <th scope="col" class="text-right">Amount</th>
                                    <th>Currency</th>
                                    {{--<th>Bank Account</th>
                                    <th>Internal Invoice Reference</th>
                                    <th scope="col">Action</th>--}}
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($transactions as $transaction)
                                    <tr id="trans{{$transaction->id}}" class="data-row">
                                        <td class="date_added">

                                            {{ \Carbon\Carbon::parse($transaction->date_added, 'UTC')->setTimezone($userTz)->format('Y-m-d') }}
                                        </td>

                                        <td class="paymentmethod">@if($transaction->payment_method == "add")
                                                Credit Added
                                            @else
                                                {{$transaction->payment_method}}
                                            @endif</td>
                                        <td class="transactionid">{{$transaction->transaction_id}}</td>
                                        <td class="text-right">
                                            ${{ number_format((float)$transaction->amount, 2, '.', '') }}</td>
                                        <!--                                <td>{{$transaction->transaction_fees}}</td>-->
                                        <td>@if($transaction->payment_method == "add")
                                                USD
                                            @else
                                                {{strtoupper($transaction->currency)}}
                                            @endif</td>


                                    </tr>
                                @endforeach

                                @foreach($refundtransactions as $transaction)
                                    <tr id="transrefund{{$transaction->id}}">
                                        <td>   {{ \Carbon\Carbon::parse($transaction->updated_at,'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}</td>
                                        <td>@if($transaction->refund_type == "remove")
                                                Credit Removed
                                            @else
                                                {{$transaction->refund_type}}
                                            @endif</td>
                                        <td>{{$transaction->refundtransaction_id}}</td>
                                        <td class="text-right">
                                            -${{ number_format((float)$transaction->amount, 2, '.', '') }}</td>
                                        <!--                                <td>{{$transaction->transaction_fees}}</td>-->
                                        <td>@if($transaction->refund_type == "remove")
                                                USD
                                            @else
                                                {{strtoupper($transaction->currency)}}
                                            @endif</td>
                                        <td></td>
                                        <td>
                                            <button class="btn btn-sm delete-invoice-item refund_transaction"
                                                    type="submit" value="Delete"
                                                    id="refunddelete_{{$transaction->id}}"><i class="fas fa-trash"
                                                                                              style="color: #e74a3b"></i>
                                            </button>
                                        </td>

                                    </tr>
                                @endforeach


                                </tbody>
                            </table>
                        @endif
                        @if(count($part_option) > 0)
                            <h3>Invoice Items</h3>
                                <?php //dd($part_option) ?>
                            <table class="table table-on-create">
                                <thead class="thead-dark table-bordered">
                                <tr>
                                    <th>#</th>
                                    <th>Desc</th>
                                    <th>Tracking ID</th>
                                    <th>Mfg {{ $orgsettings->part ?? 'Part' }} #</th>
                                    <th>Qty Req</th>
                                    <th>UOM</th>
                                    <th>Mfg Comment</th>
                                    <th class="text-right">Price</th>
                                    <th class="text-right">Sub-Total</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1 ?>
                                @foreach($part_option as $key => $part)

                                        <?php if ($part->back_ordered == "Yes") {
                                        $color = "red";
                                    } else {
                                        $color = "white";
                                    } ?>
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $part->part_description }}</td>
                                        <td class="track_id">@if(@$partstracking[$part->id] != "")
                                                {{@$partstracking[$part->id]}}
                                            @endif</td>
                                        <td>{{ $part->mfg_part }}</td>
                                        <td style="background: <?=$color?>">{{ $part->qty }}</td>
                                        <td>{{ $part->uom }}</td>
                                        <td>{{ $part->note }}</td>
                                        <td class="text-right">
                                            ${{ number_format((float)$part->price, 2, '.', '') }}
                                        </td>
                                        <td class="text-right">
                                            ${{ number_format((float)$part->sub_total, 2, '.', '') }}
                                        </td>
                                    </tr>
                                @endforeach

                                @foreach($customparts as $key => $part)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $part->part_description }}</td>
                                        <td class="track_id">
                                            @if(@$partscustomtracking[$part->id] != "")

                                                {{@$partscustomtracking[$part->id]}}
                                            @endif</td>
                                        <td>{{ $part->mfg_part }}</td>
                                        <td>{{ $part->qty }}</td>
                                        <td>{{ $part->uom }}</td>
                                        <td>{{ $part->mfg_comment }}</td>
                                        <td class="text-right">
                                            ${{ number_format((float)$part->price, 2, '.', '') }}
                                        </td>
                                        <td class="text-right">
                                            ${{ number_format((float)$part->sub_total, 2, '.', '') }}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="8" class="text-right">Total Amount</td>
                                    <td class="text-right font-weight-bold">
                                        ${{ number_format((float)$manufacturer->total, 2, '.', '') }}</td>
                                </tr>
                                </tbody>
                            </table>
                        @endif
                        @if(count($shipping_costs) > 0)
                            <h3>Shipping Cost</h3>
                            <table class="table table-on-create" id="shipping-table"
                                   style="margin-top: 30px;">
                                <thead class="thead-dark table-bordered">
                                <tr class="">
                                    <th></th>
                                    <th>ID</th>
                                    {{--<th>Created By</th>--}}
                                    <th>Description</th>

                                    <th>Include in Total</th>
                                    <th>Cost</th>
                                    <th></th>
                                </tr>
                                </thead>
                                    <?php $count = 1; ?>
                                @foreach($shipping_costs as $value => $option)
                                    {{--  {{ dump($data[$value]) }}--}}
                                    <tr class="data-row" id="tr_{{$count}}">
                                            <?php //dd($data); ?>
                                        <td></td>
                                        <td class="c">{{ $count }}</td>
                                        <td style="display: none;"
                                            class="result_id">{{ $option->id}}</td>
                                        {{--  <td class="created_by">{{$option->name}}</td>--}}
                                        <td class="shipping_desc">{{$option->description}}</td>

                                        <td id="include_in_total" class="include_in_total"><input
                                                type="checkbox" id="includeintotal"
                                                <?php if ($option->include_in_total == 1) echo "checked"; ?> disabled>
                                        </td>
                                        <td class="cost" data-value="{{ $option->cost }}"
                                            id="cost_{{ $count }}">{{$option->cost}}</td>


                                            <?php $count++; ?>
                                    </tr>
                                @endforeach

                                <tr>
                                    <td colspan="5" class="text-right">Total Shipping Amount</td>
                                    <td class="text-right font-weight-bold">
                                        ${{ number_format((float)$total_shipping_cost, 2, '.', '') }}</td>

                                </tr>

                            </table>
                        @endif
                    </div>
                </div>

                <div id="jsScroll" class="scroll" onclick="scrollToTop();">
                    <i class="fa fa-angle-up"></i>
                </div>
            </div>


            <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="edit-modal-label"
                 aria-hidden="true">
                <div class="modal-dialog modal-sm" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="edit-modal-label">Edit Qty</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" id="attachment-body-content">
                            <div class="card text-white bg-dark mb-0">
                                <!-- desc -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Qty</label>
                                    <input type="number" name="" class="form-control" id="modal-qty" required min="1"
                                           data-qty="">
                                </div>
                                <!-- /desc -->

                                <input type="hidden" name="part-id" class="form-control" id="part-id"
                                       required>
                                <input type="hidden" name="part-type" class="form-control"
                                       id="part-type" required>
                                <input type="hidden" name="edit-id" class="form-control"
                                       id="edit-id" required>
                                <input type="hidden" name="counter-id" class="form-control" id="counter-id"
                                       required>
                                <input type="hidden" name="sub_total_hidden" class="form-control" id="sub_total_hidden"
                                       required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn green-btn" id="edit-submit" data-dismiss="modal">
                                Update
                            </button>
                            <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="new-part-modal" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="edit-modal-label">Add New Parts</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form id="add-form" class="form-horizontal" method="POST" action="">
                            <div class="modal-body" id="attachment-body-content">

                                <div class="card text-white bg-dark mb-0">
                                    <div class="card-body">
                                        <!-- desc -->
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-desc-new">Part
                                                Description:</label>
                                            <input type="text" name="modal-input-desc-new" class="form-control"
                                                   id="modal-input-desc-new" required>
                                        </div>
                                        <!-- /desc -->

                                        <!-- MFG -->
                                        {{--<div class="form-group">
                                            <label class="col-form-label" for="modal-input-mfg-new">Mfg {{ $orgsettings->part ?? 'Part' }}:</label>
                                            <input type="text" name="modal-input-mfg-new" class="form-control"
                                                   id="modal-input-mfg-new" value="Custom" disabled>
                                        </div>--}}
                                        <!-- /MFG -->
                                      {{--  <div class="form-group">
                                            <label class="col-form-label" for="modal-input-mfg-comment-new">Mfg
                                                Comment</label>
                                            <input type="text" name="modal-input-mfg-comment-new" class="form-control"
                                                   id="modal-input-mfg-comment-new" disabled value="Custom">
                                        </div>--}}

                                     {{--   <div class="form-group">
                                            <label class="col-form-label" for="modal-input-uom-new">UOM</label>
                                            <input type="text" name="modal-input-uom-new" class="form-control"
                                                   id="modal-input-uom-new" required value="Each">
                                        </div>--}}

                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-qty-new">Qty Req:</label>
                                            <input type="number" name="modal-input-qty-new" class="form-control"
                                                   id="modal-input-mfg" value="1">
                                        </div>

                                        <!-- dealer_price -->
                                        {{--<div class="form-group">
                                            <label class="col-form-label" for="modal-input-dealer_price-new">Dealer
                                                Price</label>
                                            <input type="number" name="modal-input-dealer_price-new" class="form-control"
                                                   id="modal-input-dealer_price-new" required>
                                        </div>--}}
                                        <!-- /dealer_price -->
                                        <!-- retail_price -->
                                       {{-- <div class="form-group">
                                            <label class="col-form-label" for="modal-input-retail_price-new">Retail
                                                Price</label>
                                            <input type="number" name="modal-input-retail_price-new" class="form-control"
                                                   id="modal-input-retail_price-new" required>
                                        </div>--}}
                                        <!-- /retail_price -->
                                        <!-- part_number -->

                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn green-btn" id="new-submit" data-dismiss="modal">Submit
                                </button>
                                <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                            </div>

                        </form>
                    </div>


                </div>
            </div>


            <!-- Attachment Modal -->
            <div class="modal fade" id="show-image-modal" tabindex="-1" role="dialog"
                 aria-labelledby="show-image-modal-label"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="show-image-modal-label">Attachments</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="card text-white bg-dark mb-0">
                            <div class="card-body">


                                <div id="attachmentimages"></div>


                            </div>
                        </div>


                        <div class="modal-footer">
                            <a href="/partfile/download/" id="download_attachment">
                                <button type="button" class="btn btn-primary" id="image-submit">Download All</button>
                            </a>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>

                    </div>
                </div>
            </div>


            <!-- Attachment Modal -->
            <div class="modal fade" id="part-searching-modal" tabindex="-1" role="dialog"
                 aria-labelledby="part-searching-modal-label"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="edit-modal-label">{{ $orgsettings->part ?? 'Parts' }} Search</h5>
                            <button type="button" class="close close_part-search" data-dismiss="modal"
                                    aria-label="Close"><span
                                    aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body" id="attachment-body-content">

                            <div class="card text-white bg-dark mb-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label for="parts"><strong style="color: white;">Manufacturer</strong></label>
                                            <select id="advancedparts" class="form-control" name="advancedparts" required>
                                                <option value="" disabled selected value>Select Manufacturer</option>

                                                <option value="{{$manufacturer->manufacturer_id }}"
                                                        name="{{$manufacturer->manufacturer_name}}">
                                                    {{$manufacturer->manufacturer_name}}
                                                </option>
                                                {{--@foreach ($partsearching as $key => $parts)
                                                    <option value="{{$parts->id}}" name="{{$parts->name}}">
                                                        {{$parts->name}}
                                                    </option>
                                                @endforeach--}}
                                            </select>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="years"><strong style="color: white;">Years</strong></label>
                                            <select id="partyears" class="form-control" name="partyears" required>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="models"><strong style="color: white;">Model</strong></label>
                                            <select id="partmodels" class="form-control" name="partmodels" required>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="models-options"><strong style="color: white;">Model
                                                    Category</strong></label>
                                            <select id="part-models-options" class="form-control">
                                            </select>
                                        </div>
                                        <br/>
                                        <div class="form-group col-md-12">
                                            <table class="table" id="part_desc">
                                                <thead class="thead-dark">
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th>DC {{ $orgsettings->part ?? 'Part' }} ID</th>
                                                    <th>Mfg {{ $orgsettings->part ?? 'Part' }}#</th>
                                                    <th>Category</th>
                                                    <th>{{ $orgsettings->part ?? 'Part' }} Description</th>
                                                    <th style="width: 250px !important;">Note</th>
                                                    <th>UOM</th>
                                                    <th>BO</th>
                                                    <th>Qty</th>
                                                    <th>Price</th>
                                                    <!--                                                    <th>Dealer Price</th>-->
                                                    <th></th>
                                                </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>


                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <!-- /Attachment Modal -->


                <div class="modal fade" id="imageGalleryModal" tabindex="-1">
                    <div class="modal-dialog modal-xl modal-dialog-centered">
                        <div class="modal-content">

                            <div class="modal-body text-center position-relative">

                                <!-- PREV -->
                                <button id="prevImage"
                                        class="btn btn-dark"
                                        style="position:absolute;left:10px;top:50%;transform:translateY(-50%);z-index:10;">
                                    ‹
                                </button>

                                <!-- IMAGE -->
                                <div style="overflow:hidden">
                                    <img id="galleryImage"
                                         src=""
                                         style="max-width:100%;max-height:80vh;cursor:zoom-in;transition:transform .3s;">
                                </div>

                                <!-- NEXT -->
                                <button id="nextImage"
                                        class="btn btn-dark"
                                        style="position:absolute;right:10px;top:50%;transform:translateY(-50%);z-index:10;">
                                    ›
                                </button>

                                <!-- COUNTER -->
                                <div id="galleryCounter"
                                     style="position:absolute;bottom:10px;left:50%;transform:translateX(-50%);
                     background:rgba(0,0,0,0.6);color:#fff;padding:5px 12px;border-radius:20px;">
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
        </div>


        @push('style')
            <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
            <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
            <style>

                @media (min-width: 992px) {
                    .modal-lg, .modal-xl {
                        max-width: 1500px !important;
                    }
                }
            </style>
        @endpush

        @push('scripts')
            {{--<script src="//code.jquery.com/jquery-1.12.4.js"></script>
            <script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>--}}
            {{--  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>--}}
            <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
            <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>
            <script>

                let galleryImages = [];
                let currentIndex = 0;
                let zoomed = false;

                /* CLICK IMAGE (works with AJAX content) */
                $(document).on('click', '.gallery-image', function () {

                    galleryImages = [];

                    // collect all images in grid
                    $('#attachment-grid .gallery-image').each(function () {
                        galleryImages.push($(this).data('src'));
                    });

                    // find clicked index
                    currentIndex = galleryImages.indexOf($(this).data('src'));

                    showImage();

                    $('#imageGalleryModal').modal('show');
                });

                /* SHOW IMAGE */
                function showImage() {
                    $('#galleryImage').attr('src', galleryImages[currentIndex]);
                    $('#galleryCounter').text(
                        (currentIndex + 1) + " / " + galleryImages.length
                    );
                }

                /* NEXT */
                $('#nextImage').click(function () {
                    currentIndex = (currentIndex + 1) % galleryImages.length;
                    resetZoom();
                    showImage();
                });

                /* PREVIOUS */
                $('#prevImage').click(function () {
                    currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
                    resetZoom();
                    showImage();
                });

                /* ZOOM */
                $('#galleryImage').click(function () {
                    zoomed = !zoomed;
                    $(this).css('transform', zoomed ? 'scale(2)' : 'scale(1)');
                });

                /* RESET ZOOM */
                function resetZoom() {
                    zoomed = false;
                    $('#galleryImage').css('transform', 'scale(1)');
                }

                /* KEYBOARD SUPPORT */
                $(document).keydown(function (e) {
                    if (!$('#imageGalleryModal').hasClass('show')) return;

                    if (e.key === "ArrowRight") $('#nextImage').click();
                    if (e.key === "ArrowLeft") $('#prevImage').click();
                });


                // Put this after bootstrap.js and jquery
                $(function () {
                    // When showing a modal, increase its z-index based on how many modals are already visible
                    $(document).on('show.bs.modal', '.modal', function () {
                        var $visible = $('.modal:visible').not(this);
                        var zIndex = 1040 + (10 * $visible.length);
                        $(this).css('z-index', zIndex);
                        // Move the backdrop behind this modal (and mark it so we don't touch other backdrops)
                        setTimeout(function () {
                            $('.modal-backdrop').not('.modal-stack')
                                .css('z-index', zIndex - 1)
                                .addClass('modal-stack');
                        }, 0);
                    });

                    // When any modal is hidden, if another modal is still shown, re-add body.modal-open
                    $(document).on('hidden.bs.modal', '.modal', function () {
                        if ($('.modal.show').length) {
                            // allow bootstrap to finish its cleanup then re-add
                            setTimeout(function () {
                                $('body').addClass('modal-open');
                            }, 0);
                        }
                    });
                });

                /* $('#part').select2({
                     selectOnClose: true,
                 });*/
                $('#manufacturer').select2();
                $('#year_id').select2();
                $('#model_id').select2();

                // List View
                function listView() {
                    $('#attachment-list').css('display', 'block');
                    $('#attachment-grid').css('display', 'none');
                    $('.btnwar3').removeClass('active');
                    $('.btnwar2').addClass('active');
                }

                // Grid View
                function gridView() {
                    $('#attachment-list').css('display', 'none');
                    $('#attachment-grid').css('display', 'block');
                    $('.btnwar3').addClass('active');
                    $('.btnwar2').removeClass('active');
                    $.ajax({
                        url: '/part/grid-attachments-dealer',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'order_id': {{$manufacturer->order_id}},
                            'type': 'part',

                        },
                        success: function (result) {

                            $('#attachment-grid').html(result);
                        }
                    });


                }

                function deleteAttachmentRow(_this, options, count) {

                    var conf = confirm("Are you sure you want to Delete Attachment ID: " + count + '?');

                    if (conf == true) {


                        var row = $(_this).closest(".data-row");


                        var attachment_id = row.children(".result_id").text();

                        var part_id = {{$manufacturer->order_id}};


                        $(_this).closest('tr').remove();

                        let rowCount = $('#notes-table tr').length;
                        if (rowCount > 1) {
                            $('#btn-show').css('display', 'block');
                        } else {
                            $('#btn-show').css('display', 'none');
                        }

                        $.ajax({
                            url: '/partsapi/delete-attachment',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'attachment_id': attachment_id,
                                'part_id': part_id,
                            },
                            success: function (result) {

                                let partscount = $('#attachmentcount').text().replace('(', '');

                                partscount = partscount.replace(')', '');


                                let partsc = parseInt(partscount) - parseInt(1);

                                $('#attachmentcount').text('(' + partsc + ')');
                            }
                        });

                    }
                }

                function deleteNotesRow(_this) {

                    var conf = confirm("Are you sure You want to delete this item");

                    if (conf == true) {


                        var row = $(_this).closest(".data-row");


                        var note_id = row.children(".result_id").text();

                        var part_id = {{$manufacturer->order_id}};


                        $(_this).closest('tr').remove();

                        let rowCount = $('#notes-table tr').length;
                        /*  if (rowCount > 1) {
                              $('#btn-show').css('display', 'block');
                          } else {
                              $('#btn-show').css('display', 'none');
                          }*/

                        $.ajax({
                            url: '/partnotes/delete-notes',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'note_id': note_id,
                                'part_id': part_id,
                            },
                            success: function (result) {

                                alert('Note Deleted');

                                let partscount = $('#notescount').text().replace('(', '');

                                partscount = partscount.replace(')', '');

                                let partsc = parseInt(partscount) - parseInt(1);

                                $('#notescount').text('(' + partsc + ')');

                            }
                        });

                    }
                }

                $(document).on('click', "#part-searching", function () {
                    //  $('#parts').val('');
                    $('#partyears').val('');
                    $('#partmodels').empty();
                    $('#part-models-options').empty();
                    //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#part-searching-modal').modal(options)
                })

                $(document).on('click', ".close_part-search", function () {


                    $('#part_desc').html('');
                    $('#part_desc').DataTable().destroy();
                    /* $('#parts').val('');
                     $('#partyears').val('');
                     $('#partmodels').val('');
                     $('#part-models-options').val('');*/
                })

                function format(d) {
                    // `d` is the original data object for the row
                    //console.log(d);
                    var parent_id = d.id;
                    //  console.log(parent_id);
                    var childtable = '';

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        url: '/Parts/fetchChild',
                        type: 'POST',
                        async: false,
                        data: {
                            part_id: parent_id,
                        },
                        success: function (result) {

                            childtable = result;

                        }
                    });

                    return childtable;
                    /* return '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">'+
                         '<tr>'+
                         '<td>Full name:</td>'+
                         '<td>a</td>'+
                         '</tr>'+
                         '<tr>'+
                         '<td>Extension number:</td>'+
                         '<td>b</td>'+
                         '</tr>'+
                         '<tr>'+
                         '<td>Extra info:</td>'+
                         '<td>And any further details here (images etc)...</td>'+
                         '</tr>'+
                         '</table>';*/
                }

                // Add event listener for opening and closing details
                $('#part_desc tbody').on('click', 'td.details-control', function () {
                    var tr = $(this).closest('tr');
                    var table = $('#part_desc').DataTable();
                    var row = table.row(tr);

                    if (row.child.isShown()) {
                        // This row is already open - close it
                        row.child.hide();
                        tr.removeClass('shown');
                    } else {
                        table.rows().every(function () {
                            var row = this;
                            if (row.child.isShown()) {
                                row.child.hide();
                                $(this.node()).removeClass('shown');
                                // disable close child rows button
                                //   $(".close-child-rows").addClass("disable-button");
                            }
                        });
                        // Open this row
                        row.child(format(row.data())).show();
                        tr.addClass('shown');
                    }
                });

                $('#advancedparts').on('change', function () {
                    var idBoat = this.value;
                    //$("#partyears").html('');
                    //  $("#partmodels").html('');
                    // $("#part-models-options").html('');
                    $.ajax({
                        url: '/parts/fetch-part-years',
                        type: 'POST',
                        data: {
                            manufacturer_id: idBoat,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {
                            $('#part_description').DataTable().destroy();
                            //  $("#parts").prop("disabled", true);
                            $('#partyears').html('<option value="">Select Year</option>');
                            $.each(result, function (key, value) {
                                $("#partyears").append('<option value="' + value
                                    .id + '">' + value.year + '</option>');
                            });

                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            var table = $('#part_desc').DataTable({
                                "order": [[1, "asc"]],
                                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                processing: true,
                                serverSide: false,
                                "bDestroy": true,
                                ajax: {
                                    url: "{{ route('partssearch.search') }}",
                                    method: 'POST',
                                    data: function (d) {
                                        d.partmanufacture = {{$manufacturer->manufacturer_id }},
                                            d.search = $('input[type="search"]').val()
                                    }
                                },
                                columns: [
                                    {
                                        "className": 'details-control',
                                        "orderable": false,
                                        "searchable": false,
                                        "data": "parentchild",
                                        "defaultContent": ''
                                    },
                                    {data: 'id', name: 'id'},
                                    {data: 'image', name: 'image'},
                                    {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id"},
                                    {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                                    {data: 'category', name: 'category'},
                                    {data: 'part_description', className: "description"},
                                    {data: 'note', name: 'note', className: 'note'},
                                    {data: 'uom', name: 'uom', className: 'uom'},
                                    {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                    {data: 'qty', name: 'qty'},
                                    {data: 'price', name: 'price', className: 'price'},
                                    {data: 'action', name: 'action', orderable: false, searchable: false},

                                ],
                                createdRow: function (row, data, dataIndex) {
                                    $(row).addClass('data-row');
                                },
                            });


                        }
                    });
                });


                $('#partyears').on('change', function () {
                    var year_id = this.value;
                    //var manufacture_id = $('#parts').val();
                    var manufacture_id = {{$manufacturer->manufacturer_id }};

                    // $("#partmodels").html('');
                    // $("#part-models-options").html('');
                    $.ajax({
                        url: "{{url('/parts/fetch-models-parts')}}",
                        type: "POST",
                        data: {
                            year_id: year_id,
                            manufacture_id: manufacture_id,
                            _token: '{{csrf_token()}}'
                        },
                        dataType: 'json',
                        success: function (res) {
                            $('#partmodels').html('<option value="">Select Model</option>');
                            $.each(res, function (key, value) {
                                $("#partmodels").append('<option value="' + value
                                    .id + '">' + value.name + '</option>');
                            });

                            //    $("#parts").prop("disabled", true);

                            $('#part_desc').DataTable().destroy();

                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            var table = $('#part_desc').DataTable({
                                "order": [[1, "asc"]],
                                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                processing: true,
                                serverSide: false,
                                ajax: {
                                    url: "{{ route('partssearch.search') }}",
                                    method: 'POST',
                                    data: function (d) {
                                        d.partmanufacture = {{$manufacturer->manufacturer_id }},
                                            d.year_id = $('#partyears').val(),
                                            d.search = $('input[type="search"]').val()
                                    }
                                },
                                columns: [
                                    {
                                        "className": 'details-control',
                                        "orderable": false,
                                        "searchable": false,
                                        "data": "parentchild",
                                        "defaultContent": ''
                                    },
                                    {data: 'id', name: 'id'},
                                    {data: 'image', name: 'image'},
                                    {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id"},
                                    {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                                    {data: 'category', name: 'category'},
                                    {data: 'part_description', className: "description"},
                                    {data: 'note', name: 'note', className: 'note'},
                                    {data: 'uom', name: 'uom', className: 'uom'},
                                    {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                    {data: 'qty', name: 'qty'},
                                    {data: 'price', name: 'price', className: 'price'},
                                    {data: 'action', name: 'action', orderable: false, searchable: false},

                                ],
                                createdRow: function (row, data, dataIndex) {
                                    $(row).addClass('data-row');
                                },
                            });
                        }
                    });
                });

                $('#partmodels').on('change', function () {

                    var model_id = $('#partmodels').val();

                    var year_id = $('#partyears').val();
                    // var manufacture_id = $('#parts').val();
                    var manufacture_id = {{$manufacturer->manufacturer_id }};
                    $('#part_description').DataTable().destroy();
                    if (model_id != "") {
                        $.ajax({
                            url: "{{url('/product/fetch-models-parts-catalog')}}",
                            type: "POST",
                            data: {
                                year_id: year_id,
                                manufacture_id: manufacture_id,
                                model_id: model_id,
                                _token: '{{csrf_token()}}'
                            },
                            dataType: 'json',
                            success: function (res) {
                                $('#part-models-options').html('<option value="">Select Model Category</option>');
                                //  $('#models-options').append('<option value="newmodeloptions">Add New</option>');
                                $.each(res.modelsoptions, function (key, value) {
                                    $("#part-models-options").append('<option value="' + value
                                        .id + '">' + value.category + '</option>');
                                });
                                //  $("#partyears").prop("disabled", true);

                                $('#part_desc').DataTable().destroy();

                                $.ajaxSetup({
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    }
                                });

                                var table = $('#part_desc').DataTable({
                                    "order": [[1, "asc"]],
                                    "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                    processing: true,
                                    serverSide: false,
                                    ajax: {
                                        url: "{{ route('partssearch.search') }}",
                                        method: 'POST',
                                        data: function (d) {
                                            d.partmanufacture = {{$manufacturer->manufacturer_id }},
                                                d.year_id = $('#partyears').val(),
                                                d.model_id = $('#partmodels').val(),
                                                d.search = $('input[type="search"]').val()
                                        }
                                    },
                                    columns: [
                                        {
                                            "className": 'details-control',
                                            "orderable": false,
                                            "searchable": false,
                                            "data": "parentchild",
                                            "defaultContent": ''
                                        },
                                        {data: 'id', name: 'id'},
                                        {data: 'image', name: 'image'},
                                        {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id"},
                                        {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                                        {data: 'category', name: 'category'},
                                        {data: 'part_description', className: "description"},
                                        {data: 'note', name: 'note', className: 'note'},
                                        {data: 'uom', name: 'uom', className: 'uom'},
                                        {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                        {data: 'qty', name: 'qty'},
                                        {data: 'price', name: 'price', className: 'price'},
                                        {data: 'action', name: 'action', orderable: false, searchable: false},

                                    ],
                                    createdRow: function (row, data, dataIndex) {
                                        $(row).addClass('data-row');
                                    },
                                });
                            }
                        });
                    }
                });

                $('#part-models-options').on('change', function () {

                    $('#part_desc').DataTable().destroy();

                    //  $("#partmodels").prop("disabled", true);

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    var table = $('#part_desc').DataTable({
                        "order": [[1, "asc"]],
                        "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                        processing: true,
                        serverSide: false,
                        ajax: {
                            url: "{{ route('partssearch.search') }}",
                            method: 'POST',
                            data: function (d) {
                                // d.partmanufacture = $('#parts').val(),
                                d.partmanufacture = {{$manufacturer->manufacturer_id }},
                                    d.year_id = $('#partyears').val(),
                                    d.model_id = $('#partmodels').val(),
                                    d.category_id = $('#part-models-options').val(),
                                    d.search = $('input[type="search"]').val()
                            }
                        },
                        columns: [
                            {
                                "className": 'details-control',
                                "orderable": false,
                                "searchable": false,
                                "data": "parentchild",
                                "defaultContent": ''
                            },
                            {data: 'id', name: 'id'},
                            {data: 'image', name: 'image'},
                            {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id"},
                            {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                            {data: 'category', name: 'category'},
                            {data: 'part_description', className: "description"},
                            {data: 'note', name: 'note', className: 'note'},
                            {data: 'uom', name: 'uom', className: 'uom'},
                            {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                            {data: 'qty', name: 'qty'},
                            {data: 'price', name: 'price', className: 'price'},
                            {data: 'action', name: 'action', orderable: false, searchable: false},

                        ],
                        createdRow: function (row, data, dataIndex) {
                            $(row).addClass('data-row');
                        },
                    });
                });

                $(document).on('click', "#add-item-pc", function () {
                    $(this).addClass('parts-item-trigger-clicked');

                    var el = $(".parts-item-trigger-clicked");
                    var row = el.closest(".data-row");

                    var mfgpart = row.children(".mfg_part").text();
                    var backorder = row.children(".back_ordered").text();
                    var desc = row.children(".description").text();
                    var part_id = $(this).attr('data-item-id');
                    let manufacturer_id = {{ $manufacturer->manufacturer_id }};
                    let qty = 1;

                    if (backorder == "Yes") {
                        alert("The Part " + desc + " is Back Ordered");
                        return;
                    }

                    // Find next table row counter
                    let last_counter = $('#part-table tr').last().attr('id');
                    let table_counter = (last_counter && last_counter.includes("_"))
                        ? parseInt(last_counter.split("_")[1]) + 1
                        : 1;

                    let year_id = $('#partyears').val();
                    let model_id = $('#partmodels').val();
                    let year_name = $('#year_name').val();
                    let model_name = $('#model_name').val();
                    let final_amount = parseFloat($('#todp').text().replace(/[$,]/g, ''));

                    $.ajax({
                        url: '/parts/supersedcheck',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: { part_id: part_id },
                        success: function (result) {
                            let res = result.part;

                            // 🟢 Superseded part
                            if (res && res.supersed == 0) {
                                if (confirm("Part " + mfgpart + " has been superseded by Part " + res.mfg_part + ". Would you like to add the superseding part?")) {
                                    addUserPartRow(res.id, year_id, model_id, year_name, model_name, qty, table_counter);
                                }
                            } else {
                                // 🟢 Regular part
                                addUserPartRow(part_id, year_id, model_id, year_name, model_name, qty, table_counter);
                            }
                        }
                    });
                });


                // 🧩 Helper to add part row
                function addUserPartRow(part_id, year_id, model_id, year_name, model_name, qty, table_counter) {
                    $.ajax({
                        url: '/parts/api-edit-update-table/' + part_id,
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            quantity: qty,
                            year_id: year_id,
                            model_id: model_id,
                            year: year_name,
                            model: model_name,
                            order_id: {{ $manufacturer->order_id }},
                            final_amount: parseFloat($('#todp').text().replace(/[$,]/g, ''))
                        },
                        success: function (result) {
                            let dealer_price = '$' + result.dealer_price.toFixed(2);
                            let sub_total = '$' + (qty * result.dealer_price).toFixed(2);
                            let retail_price = '$' + result.retail_price.toFixed(2);

                            let image = "";
                            if (result.image) {
                                image = `<a id="show-image" data-item-id="${result.part_option_id}" title="${result.part_description}" style="margin:0 auto;display:inline;cursor:pointer">
                            <i class="fas fa-paperclip"></i>
                         </a>`;
                            }

                            let color = (result.back_ordered === "Yes") ? "red" : "white";

                            let html = `
                <tr class="data-row" id="tr_${table_counter}" data-counter="${table_counter}">
                    <td>
                        <a id="edit-item" href="javascript:;" data-item-id="${result.id}" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a> &nbsp;
                        <a class="fid" title="Delete" href="javascript:;"
                           onclick="return deletePartTableRow($(this), ${result.id}, 'part', ${result.part_option_id})"
                           id="part-table-delete" data-id="${result.id}">
                            <i class="fas fa-trash" style="color:#d52a1a"></i>
                        </a>
                    </td>
                    <td class="c">${table_counter}</td>
                    <td class="result_id" style="display:none;">${result.id}</td>
                    <td class="image">${image}</td>
                    <td class="desc">${result.part_description}</td>
                    <td class="track_id"></td>
                    <td class="mfg_part">${result.mfg_part}</td>
                    <td id="qty_${table_counter}" class="qty" data-value="${qty}" style="background:${color}">${qty}</td>
                    <td class="uom">${result.uom}</td>
                    <td class="note">${result.note}</td>
                    <td class="price text-right" id="price_${result.id}">${dealer_price}</td>
                    <td class="discount text-right" data-id="${result.id}" data-type="part">-</td>
                    <td class="retailprice text-right" id="retailprice_${result.id}">${retail_price}</td>
                    <td class="sub text-right" id="sub_${table_counter}">${sub_total}</td>
                    <td style="display:none;" class="part_type">part</td>
                    <td style="display:none;" class="edit_id">${result.id}</td>
                </tr>`;

                            $('#part-table').append(html);

                            // 🧮 Update totals
                            updateUserTotals(result.dealer_price, result.retail_price, qty);

                            $('#btn-show').css('display', 'block');
                        },
                        error: function (xhr) {
                            console.error("❌ Error adding part:", xhr.responseText);
                        }
                    });
                }


                // 🔢 Update total values
                function updateUserTotals(dealer_price, retail_price, qty) {
                    let totalParts = parseFloat($('#todp').text().replace(/[$,]/g, '')) || 0;
                    let totalCost = parseFloat($('#total_cost').text().replace(/[$,]/g, '')) || 0;
                    let totalRetail = parseFloat($('#total_retail_parts').text().replace(/[$,]/g, '')) || 0;

                    totalParts += dealer_price * qty;
                    totalCost += dealer_price * qty;
                    totalRetail += retail_price * qty;

                    $('#todp').text(formatNumber(totalParts));
                    $('#total_cost').text(formatNumber(totalCost));
                    $('#total_retail_parts').text(formatNumber(totalRetail));
                }


                $('#part').select2({
                    ajax: {
                        url: '/parts/search-product-parts',
                        type: "post",
                        dataType: 'json',
                        delay: 250,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: function (params) {
                            let manufacture = {{$manufacturer->manufacturer_id}};
                            let manufacture_text = "{{$manufacturer->manufacturer_name}}";
                            //let order_id = $('#hull_id').val();
                            let year_id = $('#year-select option:selected').val();
                            let model_id = $('#model-select option:selected').val();
                            return {
                                manufacturer_id: manufacture,
                                manufacture_text: manufacture_text.trim(),
                                //    order_id:order_id,
                                year_id: year_id,
                                model_id: model_id,
                                searchTerm: params.term // search term
                            };
                        },
                        processResults: function (response, params) {
                            var page = params.page || 1;
                            return {
                                results: response.results,
                                pagination: {
                                    more: (page * 30) < response.total_count,
                                }

                            };

                        },
                        cache: true
                    }
                });
                $('#part').on("change", function (e) {

                    //  $('#part').on('select2:close', function(e) {

                    //console.log($(this).val());
                    e.preventDefault();
                    //  var part_id = e.params.args.data.id;
                    var part_id = $(this).val();
                    var mf = $.trim($(this).text());
                    var mfg = mf.split(" ");
                    const lastItem = mfg.pop();
                    if (lastItem === "Yes") {
                        alert("The {{ $orgsettings->part ?? 'Part' }} " + mf + " is Back Ordered");
                    }
                    $.ajax({
                        url: '/parts/supersedcheck',
                        type: 'POST',
                        data: {
                            part_id: part_id,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {

                            let res = result.part;

                            e.preventDefault();
                            if(res && res.supersed === 0)
                            {

                                if (confirm("{{ $orgsettings->part ?? 'Part' }} "+mfg[0]+" has been superseded by {{ $orgsettings->part ?? 'Part' }} "+res.mfg_part+". Would you like to add the superseding {{ $orgsettings->part ?? 'Part' }}?")) {
                                    $("#part").append('<option value="'+res.id+'">'+res.mfg_part + ' ' + res.part_description + ' ('+ res.uom +')</option>');
                                    $('#part').val(res.id).trigger('change');

                                }
                                else {
                                    $('#part').empty().trigger("change");
                                    //$("#part").append('<option value="0"></option>');
                                    // $('#part').val(0).trigger('change');
                                }

                                if(result.catalog_image || result.model_image)
                                {
                                    $('#showdd-image').html('<a id="show-image" data-item-id="'+res.id+'" title="" style="margin: 0 auto;display: inline;cursor: pointer"><i class="fas fa-paperclip"></i></a>')
                                }else {
                                    $('#showdd-image').html('');
                                }
                            }else {

                                if(result.catalog_image || result.model_image)
                                {
                                    $('#showdd-image').html('<a id="show-image" data-item-id="'+part_id+'" title="" style="margin: 0 auto;display: inline;cursor: pointer"><i class="fas fa-paperclip"></i></a>')
                                }else {
                                    $('#showdd-image').html('');
                                }
                            }


                        }
                    });
                });
                $('#hull_id').select2({
                    selectOnClose: true,
                    minimumInputLength: 1,
                });

                let date = new Date();
                let strDate = date.getFullYear() + '/' + (date.getMonth() + 1) + '/' + date.getDate();
                let strDateTime = date.getFullYear() + '/' + (date.getMonth() + 1) + '/' + date.getDate() + ' ' + date.getHours() + ':' + date.getMinutes() + ':' + date.getSeconds();

                $('#edit-on-already-submit-page').on('click', function () {
                    let dir_order = $('#dir_order').val();
                    let part_id = $(this).data('submit');

                    $.ajax({
                        url: '/product/update-dealer-order-for-submitted-part',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            part_id: part_id,
                            dir_order: dir_order,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {
                            alert('Dealer\'s Order Number has been Updated Successfully');
                            location.href = '/add-parts-order'
                        }
                    });
                });

                function deletePartTableRow(_this, pid, type, part_option_id) {
                    var row = $(_this).closest(".data-row");
                    var desc = row.children(".desc").text();
                    var conf = confirm("Are you sure you want to delete {{ $orgsettings->part ?? 'Part' }} " + desc + '?');

                    if (!conf) return;

                    // 🧾 Get current totals
                    let totalParts = parseFloat($('#todp').text().replace(/[$,]/g, '')) || 0;
                    let totalCost = parseFloat($('#total_cost').text().replace(/[$,]/g, '')) || 0;
                    let totalRetail = parseFloat($('#total_retail_parts').text().replace(/[$,]/g, '')) || 0;
                    let totalShipping = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) || 0;

                    // 🧮 Extract row values
                    let quantity = parseFloat(row.find(".qty").text()) || 0;
                    let price = parseFloat(row.find(".price").text().replace(/[$,]/g, '')) || 0;
                    let retail = parseFloat(row.find(".retailprice").text().replace(/[$,]/g, '')) || 0;
                    let discountText = row.find(".discount").text().trim();

                    // Step 1️⃣: Calculate base subtotal
                    let baseSubtotal = price * quantity;
                    let subTotal = baseSubtotal;

                    // Step 2️⃣: Apply discount (if any)
                    if (discountText.includes('%')) {
                        let percent = parseFloat(discountText.replace('%', '')) || 0;
                        subTotal = baseSubtotal - (baseSubtotal * percent / 100);
                    } else if (discountText.startsWith('$')) {
                        let flat = parseFloat(discountText.replace(/[$,]/g, '')) || 0;
                        if (flat > baseSubtotal) flat = baseSubtotal;
                        subTotal = baseSubtotal - flat;
                    }

                    if (subTotal < 0) subTotal = 0;

                    // Step 3️⃣: Deduct deleted subtotal from totals
                    totalParts -= subTotal;
                    totalRetail -= retail * quantity;
                    if (totalParts < 0) totalParts = 0;
                    if (totalRetail < 0) totalRetail = 0;

                    totalCost = totalParts + totalShipping;

                    // Step 4️⃣: Update totals in DOM
                    $('#todp').text(formatNumber(totalParts));
                    $('#total_cost').text(formatNumber(totalCost));
                    $('#total_retail_parts').text(formatNumber(totalRetail));

                    // Step 5️⃣: Remove the row visually
                    row.remove();

                    // Step 6️⃣: Update backend
                    $.ajax({
                        url: '/partsadmin/delete-parts',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            part_id: pid,
                            type: type,
                            quantity: quantity,
                            order_id: {{$manufacturer->order_id}},
                            part_option_id: part_option_id,
                            final_amount: totalParts
                        },
                        success: function () {
                            alert('✅ {{ $orgsettings->part ?? 'Part' }} Deleted Successfully');
                        },
                        error: function (xhr) {
                            console.error('❌ Error deleting part:', xhr.responseText);
                        }
                    });
                }


                function deleteShippingCostRow(_this, cost, count) {
                    var conf = confirm("Are you sure you want to delete Shipping Cost ID: " + count + "?");
                    if (!conf) return;

                    // 🧾 Extract DOM values
                    let $row = $(_this).closest(".data-row");
                    let shipping_id = $row.children(".result_id").text();
                    let order_id = {{$manufacturer->order_id}};
                    let shipping_price = parseFloat($row.children(".cost").text().replace(/[$,]/g, '')) || 0;

                    // 🧮 Get current totals
                    let totalShipping = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) || 0;
                    let totalLabor = parseFloat($('#total_labor').text().replace(/[$,]/g, '')) || 0;
                    let totalParts = parseFloat($('#todp').text().replace(/[$,]/g, '')) || 0;

                    // 🧩 Calculate new totals
                    totalShipping -= shipping_price;
                    if (totalShipping < 0) totalShipping = 0;

                    // 🧮 Recalculate total cost = labor + parts + shipping
                    let totalCost = totalLabor + totalParts + totalShipping;

                    // 🧾 Update DOM totals
                    $('#total_shipping').text(formatNumber(totalShipping));
                    $('#total_cost').text(formatNumber(totalCost));

                    // 🧹 Remove row visually
                    $row.remove();

                    // 🧮 Row count (optional future use)
                    let rowCount = $('#shipping-table tr').length;

                    // 🧾 AJAX call to delete from backend
                    $.ajax({
                        url: '/parts/delete-shipping-cost',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            shipping_id: shipping_id,
                            part_id: order_id,
                            total_shipping: totalShipping,
                        },
                        success: function () {
                            alert('✅ Shipping cost deleted successfully.');
                        },
                        error: function (xhr) {
                            console.error('❌ Error deleting shipping:', xhr.responseText);
                        }
                    });
                }



                $('#year_id').on('change', function () {
                    let year_id = $('#year_id option:selected').val();
                    let manufacture_id = {{$manufacturer->manufacturer_id}};
                    $.ajax({
                        url: '/parts/fetch-models-parts',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            year_id: year_id,
                            manufacture_id: manufacture_id,
                        },
                        success: function (res) {

                            console.log(res);
                            $('#model-select').css('display', 'block');

                            $('#model_id').html('<option value="">Select Model</option>');
                            $.each(res, function (key, value) {
                                $("#model_id").append('<option value="' + value
                                    .id + '">' + value.name + '</option>');
                            });
                            $('#model-btn').css('display', 'block');
                        }
                    });
                });

                $('#shipping_location').on('change', function (e) {

                    let address_value = $('#shipping_location :selected').val();
                    var conf = confirm("Are you sure you want to Change Shipping Address");

                    e.preventDefault();
                    if (conf == true) {
                        $('#switch_on_off').empty();
                        $.ajax({
                            url: '/product/change-shipping-address/' + address_value,
                            type: 'GET',
                            dataType: 'json',
                            data: {
                                part_id: {{$manufacturer->order_id}},
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (result) {
                                var method = typeof result.carrier == 'undefined' ? 'UPS' : result.carrier;
                                var comment = typeof result.comment == 'undefined' ? '-' : result.comment;
                                let values = '<div>Shipping Name: <strong>' + result.shipping_name + '</strong></div>' +
                                    '<div>Address: <strong>' + (result.address) + '</strong></div>' +
                                    '<div>City: <strong>' + result.city + '</strong></div>' +
                                    '<div>State: <strong>' + result.state + '</strong></div>' +
                                    '<div>Country: <strong>' + result.co + '</strong></div>' +
                                    '<div>Zip: <strong>' + result.zip + '</strong></div>' +
                                    '<div>Phone: <strong>' + result.phone + '</strong></div>' +
                                    '<div>Method: <strong>' + method + '</strong></div>' +
                                    '';
                                $('#switch_on_off').append(values)
                            }
                        });
                    } else {

                        this.selectedIndex = 0; // if cancel the confirm window, option remains as unchanged.

                    }
                    return false;
                });

                //let table_counter = 1;
                $('#update-form').on('click', function () {
                    let part_id = $('#part').val();
                    if (part_id < 1) {
                        alert('Please select a Part');
                        return false;
                    }

                    let manufacturer_id = $(this).data('add-id');
                    let qty = parseFloat($('#qty').val()) || 1;

                    // ✅ Get current totals
                    let total_parts = parseFloat($('#todp').text().replace(/[$,]/g, '')) || 0;
                    let total_cost = parseFloat($('#total_cost').text().replace(/[$,]/g, '')) || 0;
                    let total_retail = parseFloat($('#total_retail_parts').text().replace(/[$,]/g, '')) || 0;
                    let shipping = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) || 0;

                    // ✅ Calculate new table row number
                    let last_counter = $('#part-table tr').last().attr('id');
                    let table_counter = (last_counter && last_counter.includes("_"))
                        ? parseInt(last_counter.split("_")[1]) + 1
                        : 1;

                    let year_id = $('#year_id').val();
                    let model_id = $('#model_id').val();
                    let year_name = $('#year_name').val();
                    let model_name = $('#model_name').val();

                    $.ajax({
                        url: '/parts/api-edit-update-table/' + part_id,
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            quantity: qty,
                            year_id: year_id,
                            model_id: model_id,
                            year: year_name,
                            model: model_name,
                            order_id: {{$manufacturer->order_id}},
                            final_amount: total_parts
                        },
                        success: function (result) {
                            let dealer_price = parseFloat(result.dealer_price);
                            let retail_price = parseFloat(result.retail_price);
                            let sub_total = dealer_price * qty;

                            let dealer_price_txt = '$' + dealer_price.toFixed(2);
                            let retail_price_txt = '$' + retail_price.toFixed(2);
                            let sub_total_txt = '$' + sub_total.toFixed(2);

                            // ✅ Image column
                            let image = "";
                            if (result.image) {
                                image = `<a id="show-image" data-item-id="${result.id}"
                            title="${result.part_description}"
                            style="margin:0 auto;display:inline;cursor:pointer">
                            <i class="fas fa-paperclip"></i>
                         </a>`;
                            }

                            let color = (result.back_ordered === "Yes") ? "red" : "white";

                            // ✅ Build table row (with Discount column)
                            let html = `
                <tr class="data-row" id="tr_${table_counter}" data-counter="${table_counter}">
                    <td>
                        <a id="edit-item" href="javascript:;" data-item-id="${result.id}" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a> &nbsp;
                        <a class="fid" title="Delete" href="javascript:;"
                           onclick="return deletePartTableRow($(this), ${result.id}, 'part', ${result.part_option_id})"
                           id="part-table-delete" data-id="${result.id}">
                            <i class="fas fa-trash" style="color:#d52a1a"></i>
                        </a>
                    </td>
                    <td class="c">${table_counter}</td>
                    <td class="result_id" style="display:none;">${result.id}</td>
                    <td class="image">${image}</td>
                    <td class="desc">${result.part_description}</td>
                    <td class="track_id"></td>
                    <td class="mfg_part">${result.mfg_part}</td>
                    <td id="qty_${table_counter}" class="qty" data-value="${qty}" style="background:${color}">${qty}</td>
                    <td class="uom">${result.uom}</td>
                    <td class="note">${result.note}</td>
                    <td class="price text-right" id="price_${result.id}">${dealer_price_txt}</td>
                    <td class="discount text-right" data-id="${result.id}" data-type="part">-</td>
                    <td class="retailprice text-right" id="retailprice_${result.id}">${retail_price_txt}</td>
                    <td class="sub text-right" id="sub_${table_counter}">${sub_total_txt}</td>
                    <td style="display:none;" class="part_type">part</td>
                    <td style="display:none;" class="edit_id">${result.id}</td>
                </tr>`;

                            $('#part-table').append(html);

                            // ✅ Recalculate totals
                            total_parts += sub_total;
                            total_cost = total_parts + shipping;
                            total_retail += retail_price * qty;

                            $('#todp').text(formatNumber(total_parts));
                            $('#total_cost').text(formatNumber(total_cost));
                            $('#total_retail_parts').text(formatNumber(total_retail));

                            $('#btn-show').css('display', 'block');
                            console.log('✅ Part added successfully.');
                        },
                        error: function (xhr) {
                            console.error('❌ Error adding part:', xhr.responseText);
                        }
                    });
                });


                $('#edit-save-later-close').on('click', function () {
                    let data = [];
                    let final_amount = [];
                    let update = $(this).data('manufacturer-id');
                    let manufacturer_id = $(this).data('part-id-save-later')
                    let status = $(this).data('status');
                    let year_id = $('#year_id').val();
                    let model_id = $('#model_id').val();
                    let year_name = $('#year_name').val();
                    let model_name = $('#model_name').val();

                    $('#part-table tr').each(function (index) {
                        data.push({
                            desc: $(this).find('.desc').text(),
                            mfg_part: $(this).find('.mfg_part').text(),
                            qty: $(this).find('.qty').text(),
                            uom: $(this).find('.uom').text(),
                            note: $(this).find('.note').text(),
                            dealer_price: ($(this).find('.price').text().replace(/[$,]/g, '')),
                            retail_price: ($(this).find('.retailprice').text().replace(/[$,]/g, '')),
                            id: $(this).find('.result_id').text(),
                            shipping: $(this).find('.shipping').text(),
                            inv: $(this).find('.inv').text(),
                        });

                        final_amount = parseFloat($('#todp').text().replace(/[$,]/g, ''));
                    });
                    //console.log(data);

                    //
                    //if (confirm('Are you sure you want to save the data for later?')) {
                    //location.href = '/add-parts-order';
                    $.ajax({
                        url: '/product/edit-save-submit/' + update,
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            data: data,
                            final_amount: final_amount,
                            dir_order: $('#dir_order').val(),
                            //mfg_order: $('#mfg_order').val(),
                            last_submitted: strDateTime,
                            status: status,
                            order_id: update,
                            manufacturer_name: $('#manufacturer-name').text(),
                            manufacturer_id: manufacturer_id,
                            year_id: year_id,
                            model_id: model_id,
                            year: year_name,
                            model: model_name,

                            /*shipping_name: $('#shipping_name').val(),
                            shipping_address: $('#shipping_address').val(),
                            shipping_city: $('#shipping_city').val(),
                            shipping_state: $('#shipping_state').val(),
                            shipping_countries: $('#shipping_countries').val(),
                            shipping_zip: $('#shipping_zip').val(),
                            shipping_phone: $('#shipping_phone').val(),
                            shipping_method: $('#shipping_method').val(),
                            shipping_comment: $('#shipping_comment').val(),*/

                            shipping_location: $('#shipping_location :selected').val(),
                            close: $(this).attr('value'),
                            manufacturer_status: $('#currentStatus').text(),
                        },
                        success: function (result) {
                            alert('{{ $orgsettings->part ?? 'Part' }} Order Updated successfully.');
                            location.href = '/add-parts-order'
                            //console.log(result);
                        }
                    });
                    //}
                });

                $('#edit-save-later').on('click', function () {
                    let data = [];
                    let final_amount = [];
                    let update = $(this).data('manufacturer-id');
                    let manufacturer_id = $(this).data('part-id-save-later')
                    let status = $(this).data('status');
                    let year_id = $('#year_id').val();
                    let model_id = $('#model_id').val();
                    let year_name = $('#year_name').val();
                    let model_name = $('#model_name').val();

                    $('#part-table tr').each(function (index) {
                        data.push({
                            desc: $(this).find('.desc').text(),
                            mfg_part: $(this).find('.mfg_part').text(),
                            qty: $(this).find('.qty').text(),
                            uom: $(this).find('.uom').text(),
                            note: $(this).find('.note').text(),
                            dealer_price: ($(this).find('.price').text().replace(/[$,]/g, '')),
                            retail_price: ($(this).find('.retailprice').text().replace(/[$,]/g, '')),
                            id: $(this).find('.result_id').text(),
                            shipping: $(this).find('.shipping').text(),
                            inv: $(this).find('.inv').text(),
                        });

                        final_amount = parseFloat($('#todp').text().replace(/[$,]/g, ''));
                    });
                    //console.log(data);

                    //
                    //if (confirm('Are you sure you want to save the data for later?')) {
                    //location.href = '/add-parts-order';
                    $.ajax({
                        url: '/product/edit-save-submit/' + update,
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            data: data,
                            final_amount: final_amount,
                            dir_order: $('#dir_order').val(),
                            //mfg_order: $('#mfg_order').val(),
                            last_submitted: strDateTime,
                            status: status,
                            order_id: update,
                            manufacturer_name: $('#manufacturer-name').text(),
                            manufacturer_id: manufacturer_id,
                            year_id: year_id,
                            model_id: model_id,
                            year: year_name,
                            model: model_name,

                            /*shipping_name: $('#shipping_name').val(),
                            shipping_address: $('#shipping_address').val(),
                            shipping_city: $('#shipping_city').val(),
                            shipping_state: $('#shipping_state').val(),
                            shipping_countries: $('#shipping_countries').val(),
                            shipping_zip: $('#shipping_zip').val(),
                            shipping_phone: $('#shipping_phone').val(),
                            shipping_method: $('#shipping_method').val(),
                            shipping_comment: $('#shipping_comment').val(),*/

                            shipping_location: $('#shipping_location :selected').val(),
                            close: $(this).attr('value'),
                            manufacturer_status: $('#currentStatus').text(),
                        },
                        success: function (result) {
                            alert('{{ $orgsettings->part ?? 'Part' }} Order Updated successfully.');
                            location.href = '/add-parts-order'
                            // location.href = '/add-parts-order/' + result + '/edit';
                            //console.log(result);
                        }
                    });
                    //}
                });

                $('#edit-save-submit').on('click', function () {
                    let data = [];
                    let final_amount = [];
                    //let update = $(this).data('manufacturer-id');
                    let submit = $(this).data('submit');
                    let manufacturer_id = $(this).data('part-id-save-submit');
                    let status = $(this).data('mfg_status');
                    //console.log(status)
                    let year_id = $('#year_id').val();
                    let model_id = $('#model_id').val();
                    let year_name = $('#year_name').val();
                    let model_name = $('#model_name').val();

                    $('#part-table tr').each(function (index) {
                        data.push({
                            desc: $(this).find('.desc').text(),
                            mfg_part: $(this).find('.mfg_part').text(),
                            qty: $(this).find('.qty').text(),
                            uom: $(this).find('.uom').text(),
                            note: $(this).find('.note').text(),
                            dealer_price: ($(this).find('.price').text().replace(/[$,]/g, '')),
                            retail_price: ($(this).find('.retailprice').text().replace(/[$,]/g, '')),
                            id: $(this).find('.result_id').text(),
                            shipping: $(this).find('.shipping').text(),
                            inv: $(this).find('.inv').text(),
                        });

                        final_amount = parseFloat($('#todp').text().replace(/[$,]/g, ''));
                    });
                    //
                    //console.log(data)
                    //console.log(manufacturer_id);

                    if (confirm('Are you sure you want to Submit {{ $orgsettings->part ?? 'Part' }} Order ID ' + submit + '?')) {
                        $("body").css("opacity", "0.5");
                        $(".show-spinner").css('display', 'block');
                        $("#edit-save-submit").attr("disabled", true);
                        $.ajax({
                            url: '/product/edit-submit/' + submit,
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                data: data,
                                final_amount: final_amount,
                                dir_order: $('#dir_order').val(),
                                //mfg_order: $('#mfg_order').val(),
                                last_submitted: strDateTime,
                                status: status,
                                order_id: submit,
                                manufacturer_name: $('#manufacturer-name').text(),
                                manufacturer_id: manufacturer_id,
                                year_id: year_id,
                                model_id: model_id,
                                year: year_name,
                                model: model_name,

                                /*shipping_name: $('#shipping_name').val(),
                                shipping_address: $('#shipping_address').val(),
                                shipping_city: $('#shipping_city').val(),
                                shipping_state: $('#shipping_state').val(),
                                shipping_countries: $('#shipping_countries').val(),
                                shipping_zip: $('#shipping_zip').val(),
                                shipping_phone: $('#shipping_phone').val(),
                                shipping_method: $('#shipping_method').val(),
                                shipping_comment: $('#shipping_comment').val(),*/

                                shipping_location: $('#shipping_location :selected').val(),
                            },
                            success: function (result) {
                                alert('{{ $orgsettings->part ?? 'Part' }} Order Submitted successfully.');
                                location.href = '/add-parts-order'
                                /*setTimeout(function () {
                                    window.location.href = '/add-parts-order';
                                }, 5000);*/

                            }
                        });
                    }
                });

                $('#cancel').on('click', function () {
                    //location.reload();
                    location.href = '/add-parts-order';
                });

                $('#edit-submit').on('click', function () {
                    var quantity_value = parseFloat($("#modal-qty").val());
                    if (quantity_value < 1) {
                        alert('Please enter a value greater than or equal to 1');
                        return false;
                    }

                    var part_id = $("#part-id").val();
                    var counter_id = $("#counter-id").val();
                    var part_type = $("#part-type").val();
                    var edit_id = $("#edit-id").val();

                    // Find the edited row
                    let $row = $("#qty_" + counter_id).closest('tr');

                    // Update visible quantity in table
                    $row.find('.qty').text(quantity_value);

                    // Get dealer price
                    let price = parseFloat($row.find('.price').text().replace(/[$,]/g, '')) || 0;

                    // Step 1️⃣: Base subtotal = price × qty
                    let baseSubtotal = price * quantity_value;

                    // Step 2️⃣: Apply discount AFTER multiplying
                    let discountText = $row.find('.discount').text().trim();
                    let finalSubtotal = baseSubtotal;

                    if (discountText.includes('%')) {
                        let percent = parseFloat(discountText.replace('%', '')) || 0;
                        finalSubtotal = baseSubtotal - (baseSubtotal * (percent / 100));
                    } else if (discountText.startsWith('$')) {
                        let flat = parseFloat(discountText.replace(/[$,]/g, '')) || 0;
                        if (flat > baseSubtotal) flat = baseSubtotal; // prevent negative
                        finalSubtotal = baseSubtotal - flat;
                    }

                    if (finalSubtotal < 0) finalSubtotal = 0;

                    // Step 3️⃣: Update subtotal in row
                    $row.find('.sub').text('$' + finalSubtotal.toFixed(2));

                    // Step 4️⃣: Recalculate total from all .sub cells
                    let final_total = 0;
                    $('#part-table .sub').each(function () {
                        let val = parseFloat($(this).text().replace(/[$,]/g, '')) || 0;
                        final_total += val;
                    });

                    // Step 5️⃣: Update total parts and total cost
                    $('#todp').text(formatNumber(final_total));
                    $('#total_cost').text(formatNumber(final_total));

                    // Step 6️⃣: Save to DB
                    $.ajax({
                        url: '/parts/updateparts',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            quantity: quantity_value,
                            order_id: {{ $manufacturer->order_id }},
                            final_amount: final_total,
                            part_type: part_type,
                            edit_id: edit_id
                        },
                        success: function () {
                            console.log('✅ Row updated successfully (Qty + Discount + Subtotal + Total)');
                        },
                        error: function (xhr) {
                            console.error('❌ Error updating part:', xhr.responseText);
                        }
                    });
                });


                $(document).on('click', "#invoicepdfshow", function () {
                    /*var options = {
                        'backdrop': 'static'
                    };
                    $('#ShowInvoiceSelect').modal(options)*/

                    $.ajax({
                        url: "{{url('invoice/Getdcpreferences')}}",
                        type: "POST",
                        data: {

                            order_id: {{$manufacturer->order_id}},
                            type: "part",
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            if (res == "0") {
                                alert("Please add DC Invoice Preferences");
                                return false;
                            }

                            var data = res.selectinvoice;
                            var currencyn = res.selectcurrency;
                            var currency = currencyn.toString().split(',');


                            var showexchange = 0;
                            var showcurrency = 1;
                            @if( @$invoice->exchange_rate != "")

                                showexchange = res.selectexchange;
                            ;

                            showcurrency = res.showcurrency;
                            @endif
                            if (data == "SWIFT" && currency.length == 2) {

                                window.open('/part-admin-dashboard/{{$manufacturer->order_id}}/invoicepdf?show=1&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                            } else if (data == "BSB" && currency.length == 2) {

                                window.open('/part-admin-dashboard/{{$manufacturer->order_id}}/invoicepdf?show=2&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                            } else if (data == "SWIFT" && (currency[0] == "USD")) {

                                window.open('/part-admin-dashboard/{{$manufacturer->order_id}}/invoicepdf?show=3&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                            } else if (data == "BSB" && (currency[0] == "AUD")) {

                                window.open('/part-admin-dashboard/{{$manufacturer->order_id}}/invoicepdf?show=4&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                            } else if (data == "SWIFT" && (currency[0] == "AUD")) {

                                window.open('/part-admin-dashboard/{{$manufacturer->order_id}}/invoicepdf?show=5&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                            } else if (data == "BSB" && (currency[0] == "USD")) {

                                window.open('/part-admin-dashboard/{{$manufacturer->order_id}}/invoicepdf?show=6&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                            }
                        },
                        error: function (jqXHR, exception) {

                        },
                    });
                });

                $(document).ready(function () {


                    $('#attachment-tab').on('click', function () {

                        gridView();

                    });

                    $(document).on('click', "#custom-part", function () {

                        $(this).addClass('new-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                        var options = {
                            'backdrop': 'static'
                        };
                        $('#new-part-modal').modal(options);
                    });

                    $('#new-part-modal').on('hide.bs.modal', function () {
                        $('.new-item-trigger-clicked').removeClass('new-item-trigger-clicked')
                        $("#new-part-modal-form").trigger("reset");

                    });

                    $('#new-submit').on('click', function (event) {
                        event.preventDefault();

                        let partdesc = $('input[name="modal-input-desc-new"]').val().trim();
                        let mfgpart = 'Custom';
                        let quantity = parseFloat($('input[name="modal-input-qty-new"]').val()) || 1;
                        let uom = 'Each';
                        let mfgcommnt = 'Custom';
                        let dealerprice = 0;
                        let retailprice = 0;
                        //   let discountInput = $('#modal-input-discount-new').val().trim(); // 🆕 Discount
                        let order_id = {{ $manufacturer->order_id }};

                        // 🧩 Validation
                        if (!partdesc) return alert("Please enter {{ $orgsettings->part ?? 'Part' }} Description");
                        if (!dealerprice || dealerprice <= 0) return alert("Please enter a valid Dealer Price");
                        if (!retailprice || retailprice <= 0) return alert("Please enter a valid Retail Price");


                        // 🧮 Discount Handling
                        let discountValue = 0;
                        let discountType = 'flat';
                        let discountDisplay = '-';
                        let finalPrice = dealerprice;
                        /*
                                         if (discountInput !== '') {
                                             if (discountInput.includes('%')) {
                                                 discountType = 'percent';
                                                 discountValue = parseFloat(discountInput.replace('%', '')) || 0;
                                                 if (discountValue > 100) return alert("Percentage discount cannot exceed 100%");
                                                 finalPrice = dealerprice - (dealerprice * discountValue / 100);
                                                 discountDisplay = discountValue.toFixed(2).replace(/\.00$/, '') + '%';
                                             } else if (!isNaN(parseFloat(discountInput))) {
                                                 discountType = 'flat';
                                                 discountValue = parseFloat(discountInput);
                                                 if (discountValue > dealerprice) return alert("Flat discount cannot exceed Dealer Price");
                                                 finalPrice = dealerprice - discountValue;
                                                 discountDisplay = '$' + discountValue.toFixed(2);
                                             }
                                         }*/

                        // ✅ Compute subtotal after discount × qty
                        let sub_total = finalPrice * quantity;

                        // 🧾 Determine next row index
                        let table_counter = 0;
                        let lastcounter = $('#part-table tr').last().attr('id');
                        if (lastcounter && lastcounter.includes("_")) {
                            table_counter = parseInt(lastcounter.split("_")[1]) + 1;
                        } else {
                            table_counter = 1;
                        }

                        // 🧩 AJAX — Save to DB
                        $.ajax({
                            url: "{{ url('PartsModelSpecs/add-specs-custom') }}",
                            type: "POST",
                            dataType: 'json',
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            data: {
                                order_id: order_id,
                                partdesc: partdesc,
                                mfgpart: mfgpart,
                                mfgcommnt: mfgcommnt,
                                quantity: quantity,
                                uom: uom,
                                dealerprice: dealerprice,
                                retailprice: retailprice,
                                discount: discountValue,
                                discount_type: discountType,
                                finalprice: finalPrice
                            },
                            success: function (result) {
                                let dealer_price_txt = '$' + parseFloat(result.price).toFixed(2);
                                let retail_price_txt = '$' + parseFloat(result.retail_price).toFixed(2);
                                let sub_total_txt = '$' + sub_total.toFixed(2);
                                let type = "custom";

                                let html = `
                <tr class="data-row" id="tr_${table_counter}" data-counter="${table_counter}">
                    <td>
                        <a id="edit-item" href="javascript:;" data-item-id="${result.id}" title="Edit"><i class="fas fa-edit"></i></a>
                        &nbsp;
                        <a class="fid" title="Delete" href="javascript:;"
                           onclick="return deletePartTableRow($(this), ${result.id}, '${type}')"
                           id="part-table-delete" data-id="${result.id}">
                            <i class="far fa-trash-alt" style="color:#d52a1a"></i>
                        </a>
                    </td>
                    <td class="c">${table_counter}</td>
                    <td class="result_id" style="display:none;">${result.id}</td>
                    <td class="image"></td>
                    <td class="desc">${result.part_description}</td>
<td></td>
                    <td class="mfg_part">${result.mfg_part}</td>
                    <td id="qty_${table_counter}" class="qty" data-value="${result.qty}">${result.qty}</td>
                    <td class="uom">${result.uom}</td>
                    <td class="note">${result.mfg_comment}</td>
                    <td class="price text-right" id="price_${result.id}">${dealer_price_txt}</td>
                    <td class="discount text-right" data-id="${result.id}" data-type="custom">${discountDisplay}</td>
                    <td class="retailprice text-right" id="retailprice_${result.id}">${retail_price_txt}</td>
                    <td class="sub text-right" id="sub_${table_counter}">${sub_total_txt}</td>
                    <td style="display:none;" class="part_type">${type}</td>
                    <td style="display:none;" class="edit_id">${result.id}</td>
                </tr>
            `;

                                $('#part-table').append(html);

                                // ✅ Update totals
                                let totalParts = parseFloat($('#todp').text().replace(/[$,]/g, '')) || 0;
                                let totalCost = parseFloat($('#total_cost').text().replace(/[$,]/g, '')) || 0;
                                let totalRetail = parseFloat($('#total_retail_parts').text().replace(/[$,]/g, '')) || 0;
                                let totalShipping = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) || 0;

                                totalParts += sub_total;
                                totalRetail += retailprice * quantity;
                                totalCost = totalParts + totalShipping;

                                $('#todp').text(formatNumber(totalParts));
                                $('#total_cost').text(formatNumber(totalCost));
                                $('#total_retail_parts').text(formatNumber(totalRetail));

                                alert('✅ {{ $orgsettings->part ?? 'Part' }} Added Successfully');
                            },
                            error: function (xhr) {
                                let msg = xhr.responseJSON?.message || 'Error adding part.';
                                alert('❌ ' + msg);
                            }
                        });
                    });


                    $(document).on('click', '#show-attachment-part', function () {


                        //console.log($(this).data('itemId'));
                        var part_attachment_id = $(this).data('itemId');
                        $.ajax({
                            url: "{{url('Partapi/GetAttachments')}}",
                            type: "POST",
                            data: {
                                part_attachment_id: part_attachment_id,
                                _token: '{{csrf_token()}}',
                            },
                            success: function (res) {

                                window.open(res, '_blank');
                            }
                        });
                    });

                    $(document).on('click', "#edit-item", function () {

                        $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                        var options = {
                            'backdrop': 'static'
                        };
                        $('#edit-modal').modal(options);
                    });

                    $('#edit-modal').on('show.bs.modal', function (event) {

                        var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                        var row = el.closest(".data-row");
                        var quantity = row.children(".qty").text();
                        var partid = row.children(".result_id").text();
                        var counter_id = row.children(".c").text();
                        var sub_total_count = row.children(".c").text();
                        var part_type = row.children(".part_type").text();
                        var edit_id = row.children(".edit_id").text();
                        //console.log(counter_id);
                        // fill the data in the input fields
                        $("#modal-qty").val(quantity);
                        $("#part-id").val(partid);
                        $("#counter-id").val(counter_id);
                        $("#sub_total_hidden").val(sub_total_count);
                        $("#part-type").val(part_type);
                        $("#edit-id").val(edit_id);


                    });

                    // on modal hide
                    $('#edit-modal').on('hide.bs.modal', function () {
                        $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                        $("#edit-form").trigger("reset");
                    })

                    $('#show-image-modal').on('hide.bs.modal', function () {
                        $('.show-image-trigger-clicked').removeClass('show-image-trigger-clicked')
                        //  $("#modelformoptions").trigger("reset");
                        $('#attachmentimages').html('');
                    })


                    $(document).on('click', "#edit_attachmentlist", function () {

                        var options = {
                            'backdrop': 'static'
                        };
                        var attachment_id = $(this).data("id");
                        $('#editwarrantydescmodal').val(attachment_id);
                        $('#editwarranty_description').val($('.imagedesc_' + attachment_id).text());


                        $('#editwarranty_desc').modal(options);

                    });

                    $(document).on('click', "#edit_attachment", function () {

                        var options = {
                            'backdrop': 'static'
                        };
                        var attachment_id = $(this).data("id");
                        $('#editwarrantydescmodal').val(attachment_id);
                        $('#editwarranty_description').val($('#imagedesc_' + attachment_id).text());


                        $('#editwarranty_desc').modal(options);

                    });

                    $('#description-submit').on('click', function () {

                        var attachment_desc = $("#editwarranty_description").val();
                        var attachment_id = $("#editwarrantydescmodal").val();

                        if (attachment_desc == "") {
                            alert('Please enter description');
                            return false;
                        }

                        $.ajax({
                            url: '/part/edit-part-description',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'order_id': {{$manufacturer->order_id}},
                                'attachment_desc': attachment_desc,
                                'attachment_id': attachment_id,
                                'type': 'warranty',

                            },
                            success: function (result) {

                                alert('Description Updated');
                                $('#imagedesc_' + attachment_id).text(result);
                                $('.imagedesc_' + attachment_id).text(result);


                            }
                        });

                    });

                    $(document).on('click', "#show-image", function (e) {

                        $(this).addClass('show-image-trigger-clicked');
                        var dl = $(".show-image-trigger-clicked");
                        var row = dl.closest(".data-row");
                        var parts_id = dl.data('item-id');
                        //console.log(parts_id);
                        $.ajax({
                            url: "{{url('product/GetImageProduct')}}",
                            type: "POST",
                            data: {
                                parts_id: parts_id,
                                _token: '{{csrf_token()}}',
                            },
                            success: function (res) {

                                //  alert(JSON.stringify(res))
                                //return false;
                                // console.log(res);
                                var options = {
                                    'backdrop': 'static'
                                };
                                $("#download_attachment").attr("href", "/partfile/download/" + parts_id);
                                $('#attachmentimages').html(res);
                                $('#show-image-modal').modal(options)

                            }
                        });
                        e.preventDefault();

                    });


                    $(document).on('click', '#add_new_notes', function () {

                        // Remove class from any previously clicked triggers (optional but cleaner)
                        $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked');

                        // Mark the current button as clicked
                        $(this).addClass('edit-item-trigger-clicked');

                        // Open modal with static backdrop (prevents closing on outside click)
                        $('#add_notes').modal({
                            backdrop: 'static',
                            keyboard: false   // prevents closing with ESC (optional)
                        });
                    });


                    $('#add_notes').on('hide.bs.modal', function () {
                        $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                        $("#edit-form").trigger("reset");
                    })

                    $('#note-submit').on('click', function () {

                        var note_desc = $("#note-description").val();

                        if (note_desc == "") {
                            alert('Please enter description');
                            return false;
                        }

                        $.ajax({
                            url: '/partnotes/add-new-note',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'note_desc': note_desc,
                                'part_id': {{$manufacturer->order_id}},
                                'user_id': {{$manufacturer->user_id}},
                            },
                            success: function (result) {


                                let table_counter = 0;
                                let last_counter = $('#notes-table tr').last().attr('id');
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

                                var datespl = result.created_at.split(" ");
                                dteSplit = datespl[0].split("-");
                                // dteSplit = datespl.split("-");
                                yr = dteSplit[0]; //special yr format, take last 2 digits
                                month = dteSplit[1];
                                day = dteSplit[2];

                                finalDate = month + "/" + day + "/" + yr;

                                let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                    '<td><!-- <a id="edit-notes" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> --> &nbsp;' +
                                    /*'<a class="fid" title="Delete" href="javascript:;" onclick="return deleteNotesRow($(this))" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +*/
                                    '<td class="c">' + table_counter + '</td>' +
                                    '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                                    '<td class="created_date">' + finalDate + '</td>' +
                                    '<td class="created_by">' + result.name + '</td>' +
                                    '<td id="notes_desc" class="notes_desc preserveLines" data-value="' + result + '">' + result.notes + '</td>' +
                                    '</tr>';

                                $('#notes-table').append(html);
                                $("#note-description").val('');

                                let partscountText = $('#notescount').text().trim();

// Remove parentheses and non-digits
                                let partscount = partscountText.replace(/[()]/g, '').trim();

// Convert to number safely, default to 0 if invalid
                                let partsc = (parseInt(partscount, 10) || 0) + 1;



                                $('#notescount').text('(' + partsc + ')');

                                $.ajax({
                                    url: '/partnotes/note-mail',
                                    type: 'POST',
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    data: {
                                        'note_id': result.id,
                                        'part_id': {{$manufacturer->order_id}},
                                        'user_id': {{$manufacturer->user_id}},
                                    },
                                    success: function (result) {


                                    }
                                });
                            }
                        });

                    });

                    $(document).on('click', "#add_shipping_new", function () {

                        $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                        var options = {
                            'backdrop': 'static'
                        };
                        $('#add_shipping_cost').modal(options);
                    });


                    $('#add_shipping_cost').on('hide.bs.modal', function () {
                        $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                        $("#edit-form").trigger("reset");
                    })

                    $('#add-shipping').on('click', function () {

                        var shipping_desc = $("#shipping-description").val();
                        var shipping_cost = $("#shipping-cost").val();
                        //  var include_in_total = $("#include-in-shipping").val();

                        if (shipping_desc == "") {
                            alert('Please enter description');
                            return false;
                        }

                        var include_in_total = '';
                        var dns = 0;

                        if ($('#include-in-shipping').is(':checked')) {

                            include_in_total = "checked";
                            dns = 1;
                        }


                        $.ajax({
                            url: '/parts/add-shipping-cost',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'cost': shipping_cost,
                                'shipping_desc': shipping_desc,
                                'parts_id': {{$manufacturer->order_id}},
                                'user_id': {{$manufacturer->user_id}},
                                'include_in_shipping': dns,

                            },
                            success: function (result) {


                                let table_counter = 0;
                                let last_counter = $('#shipping-table tr').last().attr('id');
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

                                let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                    '<td><!-- <a id="edit-shipping-cost" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> -->&nbsp;' +
                                    /*'<a class="fid" title="Delete" href="javascript:;" onclick="return deleteShippingCostRow($(this),' + result.cost + ',' + table_counter + ')" id="shipping-cost-delet" data-id=' + result.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +*/
                                    '<td class="c">' + table_counter + '</td>' +
                                    '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                                    /* '<td class="created_by"> <?= \Illuminate\Support\Facades\Auth::user()->name ?></td>' +*/
                                    '<td id="shipping_desc" class="shipping_desc" data-value="' + result + '">' + result.description + '</td>' +

                                    '<td id="include_in_total" class="do_not_ship" ><input type="checkbox" id="donotship" ' + include_in_total + ' disabled></td>' +
                                    '<td class="cost" id="cost_' + result.id + '">' + result.cost + '</td>' +
                                    '</tr>';

                                $("#shipping-description").val('');
                                $("#shipping-cost").val(0);
                                $('#shipping-table').append(html);

                                let cost = parseFloat(result.cost);
                                let final_total_price = parseFloat($('#todp').text().replace(/[$,]/g, '')) + parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) + parseFloat(cost);
                                let final_shipping_price = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) + parseFloat(cost);
                                /*  $('#total_cost').text('$' + final_total_price.toFixed(2));
                                  $('#total_shipping').text('$' + final_shipping_price.toFixed(2));*/

                                $('#total_cost').text(formatNumber(final_total_price));
                                $('#total_shipping').text(formatNumber(final_shipping_price));


                            }
                        });

                    });
                });
                function formatNumber(num) {
                    return '$' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                }

            </script>

    @endpush
@endsection
