@extends('layouts.app')
@section('title', 'Warranty Claim')
@section('content')
    <div class="container admin-edit-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <style type="text/css">

                /**************NEW CSS 2022********************/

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
                    margin-right: 5px;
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
                    /* display: block; */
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
                    background: #000;
                }

                .table td {
                    padding: .75rem;
                    vertical-align: top;
                    border: 1px solid #e3e6f0 !important;
                    color: #585858;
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
                    background: #e02d1b;
                    color: #fff;
                    padding: .0rem .75rem;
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
                        /*background: #46a546 !important;*/
                        color: #fff !important;
                        margin-top: 14px;
                        /*border: 1px solid #46a546 !important;*/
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

                /************@media only End****************/
            </style>
            <div class="card">


                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ empty(old('tab')) || old('tab') == 'warranty-tab' ? 'active' : '' }}"
                           id="warranty-tab" data-toggle="tab" href="#warranty" role="tab"
                           aria-controls="warranty" aria-selected="true">Warranty Claim: WC{{$warranty->id}}</a>
                    </li>

                    <li class="nav-item back">
                        <a class="btn btn-primary back_button btn-main black-btn"
                           href="{{ route('warrantyclaims.index') }}">Back</a>
                    </li>

                </ul>


            </div>
            <div class="card-body" style="border:lightgray solid 1px;">
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane active"
                         id="warranty" role="tabpanel" aria-labelledby="warranty-tab">

                        {!! Form::model($warranty, ['route' => ['warrantyclaims.update', $warranty->id], 'method'=>'PATCH','id'=>'editorder'],array('class' => 'form-inline')) !!}
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="card">
                                    <div class="card-body">

                                        <table class="table" style="color: black;">
                                            <tbody>
                                            <tr>
                                                <td colspan="2" style="font-size: 20px;"><b>Customer Information
                                                    </b></td>
                                            </tr>
                                            <tr>

                                                <td>Name :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{@$customer->firstname}} {{@$customer->lastname}}</span></td>

                                            </tr>

                                            <tr>

                                                <td>Address 1 :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{@$customer->address1}}</span></td>

                                            </tr>
                                            <tr>

                                                <td>Address 2 :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{@$customer->address2}}</span></td>

                                            </tr>
                                            <tr>

                                                <td>City/St/Zip :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{@$customer_location}}</span></td>


                                            </tr>
                                            <tr>

                                                <td>Phone :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{@$customer->phone}}</span></td>


                                            </tr>
                                            <tr>

                                                <td>Email :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{@$customer->email}}</span></td>


                                            </tr>

                                            </tbody>

                                        </table>


                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="card">
                                    <div class="card-body">

                                        <table class="table" style="color: black;">
                                            <tbody>
                                            <tr>
                                                <td colspan="2" style="font-size: 20px;"><b>Product is Owned</b></td>
                                            </tr>
                                            <tr>

                                                <td>Manufacturer :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$boat->mfg}} </span></td>
                                                <input type="hidden" disabled name="boat_manufacturer_id" id="boat_manufacturer_id"
                                                       value="{{$boat_manufacturer_id}}">
                                            </tr>

                                            <tr>

                                                <td>Model :</td>
                                                <td style="background-color: #efefef;">
                                                    <input type="hidden" disabled name="year_id" id="year_id"
                                                           value="{{$year_model['year_id']}}">

                                                    <input type="hidden" class="form-control" disabled name="year_name"
                                                           id="year_name" value="{{$year_model['year_name']}}">
                                                    <input type="hidden" disabled name="model_id" id="model_id"
                                                           value="{{$year_model['model_id']}}">
                                                    <span>{{$boat->year}} {{$boat->model}}</span></td>

                                            </tr>
                                            <tr>

                                                <td>Hull SN: :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$warranty->hull_id}}</span></td>

                                            </tr>
                                            <tr>

                                                <td>Delivered Date :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$boat->date_delivered}}</span></td>


                                            </tr>
                                            <tr>

                                                <td>Engine Hours :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$warranty->engine_hours}}</span></td>


                                            </tr>
                                            <tr>

                                                <td>Failure Date :</td>
                                                <td style="background-color: #efefef;">
                                                    <span><?php if (preg_match("/[1-9]/", $warranty->failure)) {
                                                            echo date("Y-m-d", strtotime($warranty->failure));
                                                        }?></span></td>


                                            </tr>

                                            </tbody>

                                        </table>


                                    </div>
                                </div>
                            </div>


                            <div class="col-sm-4">
                                <div class="card">
                                    <div class="card-body">

                                        <table class="table" style="color: black;">
                                            <tbody>
                                            <tr>
                                                <td colspan="2" style="font-size: 20px;"><b>Important Dates</b></td>
                                            </tr>
                                            <tr>

                                                <td>First Submitted :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$warranty->first_submitted}} </span></td>

                                            </tr>

                                            <tr>

                                                <td>Last Submitted :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$warranty->last_submitted}}</span></td>

                                            </tr>
                                            <tr>

                                                <td>Pending Approval: :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$warranty->pending_approval}}</span></td>

                                            </tr>
                                            <tr>

                                                <td>Accepted :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$warranty->accepted}}</span></td>


                                            </tr>
                                            <tr>

                                                <td>Declined :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$warranty->declined	}}</span></td>


                                            </tr>
                                            <tr>

                                                <td>Info Required :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$warranty->info_required}}</span></td>


                                            </tr>
                                            <tr>

                                                <td>Work Completed :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$warranty->work_completed}}</span></td>


                                            </tr>
                                            <tr>

                                                <td>Paid :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$warranty->paid}}</span></td>


                                            </tr>

                                            </tbody>

                                        </table>


                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row">

                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="name"><strong>Dealer Claim Number: </strong></label>
                                    <input type="text" id="dc_claim_number" name="dc_claim_number"
                                           value="{{$warranty->dealer_claim}}" disabled readonly/>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="name"><strong>Mfg Claim Number: </strong></label>
                                    <input type="text" id="dc_claim_number" name="dc_claim_number"
                                           value="{{$warranty->mfg_claim}}" disabled readonly/>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="name"><strong>Status: </strong></label><br/>
                                    <input type="text" id="warranty_status" name="warranty_status"
                                           value="{{$warranty->status}}" disabled readonly/>

                                </div>
                            </div>

                            <div class="col-sm-2">
                                <div class="form-group">
                                    {{--<label for="name"><strong>Mfg Claim Number: </strong></label>
                                    <input type="text" id="dc_claim_number" name="dc_claim_number"
                                           value="{{$warranty->mfg_claim}}" />--}}
                                </div>
                            </div>


                            <div class="col-sm-4">
                                <div class="card">
                                    <div class="card-body">

                                        <table class="table" style="color: black;">
                                            <tbody>

                                            <tr>

                                                <td>Total Labor :</td>
                                                <td style="background-color: #efefef;">
                                                    <span
                                                        id="total_labor">$<?php echo $total_labor_cost != 0 ? number_format((float)$total_labor_cost,
                                                            2, '.', '') : "0.00";?></span>
                                                </td>

                                            </tr>

                                            <tr>

                                                <td>Total Parts :</td>
                                                <td style="background-color: #efefef;">
                                                        <span id="total_parts">
                                                            $<?php echo $total_parts != 0 ? number_format((float)$total_parts,
                                                                2, '.', '') : "0.00";?>
                                                        </span></td>

                                            </tr>
                                            <tr>

                                                <td>Total Shipping :</td>
                                                <td style="background-color: #efefef;">
                                                    <span
                                                        id="total_shipping">$<?php echo $total_shipping_cost != "" ? $total_shipping_cost : "0.00";?></span>
                                                </td>

                                            </tr>
                                            <tr>

                                                <td>Total Claim :</td>
                                                <td style="background-color: #efefef;">
                                                    <span
                                                        id="total_claim">$<?php echo $total_claim != "" ? $total_claim : "0.00";?></span>
                                                </td>


                                            </tr>
                                            @if($warranty->status == "Paid")
                                                <tr>

                                                    <td>Total Reimbursement :</td>
                                                    <td style="background-color: #efefef;">
                                                    <span
                                                        id="total_reclaim"
                                                        class="text-right">$<?php echo $total_reimbursement != "" ? number_format((float)$total_reimbursement,
                                                            2, '.', '') : "0.00"; ?></span>
                                                    </td>


                                                </tr>
                                            @endif

                                            </tbody>

                                        </table>


                                    </div>
                                </div>
                            </div>


                        </div>


                        </form>
                        <ul class="nav nav-tabs" id="myTab2" role="tablist" style="margin-top: 30px;">

                            <li class="nav-item">
                                <a class="nav-link {{ old('tab') == 'parts-tab' ? 'show active' : '' }}"
                                   id="parts-tab" data-toggle="tab" href="#parts" role="tab"
                                   aria-controls="parts" aria-selected="false">Parts <?php if (@$parts || @$custom_parts) {
                                        $tparts = count($parts) + count($custom_parts);
                                        echo "<span id='partscount'>(" . $tparts . ")</span>";
                                    } ?></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ !empty(old('tab')) && old('tab') == 'labor-tab' ? 'active' : '' }}"
                                   id="labor-tab" data-toggle="tab" href="#labor" role="tab"
                                   aria-controls="labor" aria-selected="false">Labor <?php if ($labors) {
                                        echo "<span id='laborcount'>(" . count($labors) . ")</span>";
                                    } ?></a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="service-tab" data-toggle="tab" href="#service" role="tab"
                                   aria-controls="shipping" aria-selected="false">Svc Comm <?php if (@$servicecoms) {
                                        echo "<span id='servicecount'>(" . count(@$servicecoms) . ")</span>";
                                    } ?></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ !empty(old('tab')) && old('tab') == 'attachment-tab' ? 'active' : '' }}"
                                   id="attachment-tab" data-toggle="tab" href="#attachment" role="tab"
                                   aria-controls="attachment"
                                   aria-selected="false">Attachments <?php if ($attachments) {
                                        echo "<span id='attachmentcount'>(" . count($attachments) . ")</span>";
                                    } ?></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" id="notes-tab" data-toggle="tab" href="#notes" role="tab"
                                   aria-controls="notes" aria-selected="false">Notes <?php if ($notes) {
                                        echo "<span id='notescount'>(" . count($notes) . ")</span>";
                                    } ?></a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="shipping-tab" data-toggle="tab" href="#shipping" role="tab"
                                   aria-controls="shipping" aria-selected="false">Shipping</a>
                            </li>


                        </ul>


                    </div>

                    <div class="tab-content" id="myTabContent2">
                        <div class="tab-pane {{ old('tab') == 'parts-tab' ? 'show active' : '' }}" id="parts" role="tabpanel" aria-labelledby="parts-tab">


                            <div class="row">

                                <div id="part_details" class="col-md-12">
                                    <div class="table-responsive">
                                        <div class="">

                                        </div>
                                        <br>
                                        <table class="table table-on-create" id="part-table" style="">
                                            <thead class="thead-dark table-bordered">
                                            <tr class="">
                                                <th>ID</th>
                                                <th></th>
                                                <th>Created By</th>
                                                <th>Qty</th>
                                                <th>Do Not Ship</th>
                                                <th>Return</th>
                                                <th>Rec'd</th>
                                                <th>Mfg Part #</th>
                                                <th>Part Description</th>
                                                <th class="price text-right">Price</th>
                                                <th>UOM</th>
                                                <th class="text-right">Total</th>
                                                <th style="display: none;">Shipping</th>
                                                <th style="display: none;"></th>
                                            </tr>
                                            </thead>
                                            <?php $count = 1;?>
                                            @foreach($parts as $value => $option)
                                                {{--  {{ dump($data[$value]) }}--}}

                                                    <?php   $image = "";
                                                    $imagename = $option->image;
                                                    if ($imagename) {
                                                        //   $image = '<a title="' . $option->part_description . '" target="_blank"                                                href="/partfile/download/' . $option->part_option_id . '"><i class="fas fa-image"></i></a>';

                                                        $image = '<a id="show-image" data-item-id="' . $option->id . '" title="' . $option->part_description . '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                                                    } ?>
                                                <tr class="data-row" id="tr_{{$count}}">
                                                        <?php //dd($data); ?>
                                                    <td class="c">{{ $count }}</td>
                                                    <td style="display: none;"
                                                        class="result_id">{{ $option->warranty_parts_id}}</td>
                                                    <td class="image"><?=$image?></td>
                                                    <td class="created_by">{{$option->name}}</td>
                                                    <td class="qty" data-value="{{ $option->quantity }}"
                                                        id="qty_{{ $count }}">{{$option->quantity}}</td>
                                                    <td id="do_not_ship" class="do_not_ship"><input type="checkbox"
                                                                                                    id="donotship"
                                                                                                    <?php if ($option->do_not_ship == 1) echo "checked"; ?> disabled>
                                                    </td>
                                                    <td id="return" class="return"><input type="checkbox" id="return"
                                                                                          <?php if ($option->return == 1) echo "checked"; ?> disabled>
                                                    </td>
                                                    <td id="recieved" class="recieved"><input type="checkbox"
                                                                                              id="recieved"
                                                                                              <?php if ($option->recieved == 1) echo "checked"; ?> disabled>
                                                    </td>
                                                    <td class="mfg_part">{{$option->mfg_part}}</td>
                                                    <td class="desc">{{$option->part_description}}</td>

                                                    <td class="price text-right"
                                                        id="price_{{ $option->warranty_parts_id}}">
                                                            <?php   $partprice = ($partpercentage / 100) * $option->price;

                                                            $final = $option->price + $partprice; ?>
                                                            <!-- Don't add $ sign-->${{ number_format((float)$final, 2, '.', '') }}
                                                    </td>

                                                    <td class="uom">{{$option->uom}}</td>


                                                    <td class="sub text-right" id="sub_{{ $count }}"
                                                        data-value="{{ $option->quantity }}">
                                                        ${{ number_format((float)$final, 2, '.', '') }}
                                                    </td>

                                                        <?php $count++; ?>
                                                </tr>
                                            @endforeach

                                            @foreach($custom_parts as $value => $option)
                                                {{--  {{ dump($data[$value]) }}--}}


                                                <tr class="data-row" id="tr_{{$count}}">
                                                        <?php //dd($data); ?>

                                                    <td class="c">{{ $count }}</td>
                                                    <td style="display: none;"
                                                        class="result_id">c_{{ $option->id}}</td>
                                                    <td class="image"></td>
                                                    <td class="created_by">{{$option->name}}</td>
                                                    <td class="qty" data-value="{{ $option->quantity }}"
                                                        id="qty_{{ $count }}">{{$option->quantity}}</td>
                                                    <td id="do_not_ship" class="do_not_ship"><input type="checkbox"
                                                                                                    id="donotship"
                                                                                                    <?php if ($option->do_not_ship == 1) echo "checked"; ?> disabled>
                                                    </td>
                                                    <td id="return" class="return"><input type="checkbox" id="return"
                                                                                          <?php if ($option->return == 1) echo "checked"; ?> disabled>
                                                    </td>
                                                    <td id="recieved" class="recieved"><input type="checkbox"
                                                                                              id="recieved"
                                                                                              <?php if ($option->recieved == 1) echo "checked"; ?> disabled>
                                                    </td>
                                                    <td class="mfg_part"></td>
                                                    <td class="desc">{{$option->part_description}}</td>

                                                    <td class="price text-right"
                                                        id="price_c_{{ $option->id}}">

                                                        <!-- Don't add $ sign--><span class="text-right">${{ number_format((float)$option->unit_price, 2, '.', '') }}</span>
                                                    </td>

                                                    <td class="uom"></td>


                                                    <td class="sub " id="sub_{{ $count }}" align="right"
                                                        data-value="{{ $option->quantity }}">
                                                        <span class="text-right">${{ number_format((float)$option->sub_total, 2, '.', '') }}
                                                    </td>
                                                    <td></td>

                                                    <td id="type_c_{{ $option->id}}" style="display: none;">custom</td>

                                                        <?php $count++; ?>
                                                </tr>
                                            @endforeach
                                        </table>
                                    </div>
                                </div>
                            </div>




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


                                                <div id="attachmentimage"></div>


                                            </div>
                                        </div>


                                        <div class="modal-footer">
                                            <a href="/partfile/download/" id="download_attachment">
                                                <button type="button" class="btn btn-primary" id="image-submit">Download
                                                    All
                                                </button>
                                            </a>
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="tab-pane fade {{ old('tab') == 'labor-tab' ? 'show active' : '' }}" id="labor"
                             role="tabpanel" aria-labelledby="labor-tab">

                            <div class="">
                                <span><strong>Labor</strong></span>




                                <table class="table table-on-create" id="labor-table" style="margin-top: 30px;">
                                    <thead class="thead-dark table-bordered">
                                    <tr class="">
                                        <th></th>
                                        <th>ID</th>
                                        <th>Created By</th>
                                        <th>Group</th>
                                        <th>Labor Item</th>
                                        <th>Comment</th>
                                        <th>Hours</th>
                                        <th>Rate</th>
                                        <th>Total</th>

                                    </tr>
                                    </thead>

                                    <?php $count = 1;?>
                                    @foreach($labors as  $value => $option)

                                            <?php
                                            $labor_total = "";
                                            if($option->flatfee != ""){

                                                $labor_total = $option->flatfee;
                                            }else{

                                                $labor_total = $option->sub_total;

                                            }

                                            ?>

                                        <tr class="data-row" id="tr_{{$count}}">
                                                <?php //dd($data); ?>
                                            <td> </td>
                                            <td class="c">{{ $count }}</td>
                                            <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                            <td class="created_by">{{$option->name}}</td>

                                            <td class="group">{{$option->group}}</td>
                                            <td class="labor_item">{{$option->labor_item}}</td>
                                            <td class="labor_comments">{{$option->comments}}</td>
                                            <td class="labor_hours">{{$option->laborhours}}</td>
                                            <td class="labor_rate">${{$hourrate}}</td>
                                            <td class="labor_total">${{$labor_total}}</td>
                                            <td class="flat_fee" style="display: none;">{{$option->flatfee}}</td>
                                            <td class="labor_groupid" style="display: none;">{{$option->groupid}}</td>
                                            <td class="labor_laboritemid"
                                                style="display: none;">{{$option->laboritemid}}</td>
                                            <td class="warranty_id" style="display: none;">{{$option->warranty_id}}</td>
                                            <td class="user_id" style="display: none;">{{$option->user_id}}</td>


                                                <?php $count++; ?>
                                        </tr>
                                    @endforeach
                                </table>


                            </div>

                        </div>

                        <div class="tab-pane fade {{ !empty(old('tab')) && old('tab') == 'service-tab' ? 'show active' : '' }}"
                             id="service" role="tabpanel" aria-labelledby="service-tab">

                            <div class="row">


                                <div class="col-sm-12">

                                    <table class="table table-on-create" id="service-table"
                                           style="margin-top: 30px;">
                                        <thead class="thead-dark table-bordered">
                                        <tr class="">
                                            <th></th>

                                            <th>Name</th>

                                            <th>Level</th>
                                            <th>Coverage Type</th>
                                            <th>Must Be Corrected</th>
                                        </tr>
                                        </thead>
                                        <?php $count = 1; ?>
                                        @foreach(@$servicecoms as $value => $option)
                                            {{--  {{ dump($data[$value]) }}--}}
                                            <tr class="data-row" id="tr_{{$count}}">
                                                    <?php //dd($data); ?>
                                                <td><a href="/servicecommunications/{{$option->id}}">{{$count}}</a></td>

                                                <td>{{$option->name}}</td>

                                                <td>{{$option->level}}</td>
                                                <td>{{$option->coverage_type}}</td>
                                                <td>{{$option->must_be_corrected}}</td>

                                                    <?php $count++; ?>
                                            </tr>
                                        @endforeach
                                    </table>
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
                            <div id="attachment-list">

                            <table class="table table-on-create" id="attachment-table"
                                   style="margin-top: 30px;">
                                <thead class="thead-dark table-bordered">
                                <tr class="">
                                    <th></th>
                                    <th>ID</th>
                                    <th>Created By</th>
                                    <th>Date</th>
                                    <th>Name</th>
                                    <th>Description</th>

                                </tr>
                                </thead>

                                <?php $count = 1;?>
                                @foreach($attachments as  $value => $option)

                                    <tr class="data-row" id="tr_{{$count}}">
                                            <?php //dd($data); ?>
                                        <td> </td>
                                        <td class="c">{{ $count }}</td>
                                        <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                        <td class="created_by">{{$option->name}}</td>
                                        <td class="created_from"><?php echo date('m/d/Y',
                                                strtotime($option->created_at)); ?></td>
                                        <td class="image_name">{{$option->filename}}</td>
                                        <td class="imagedesc_{{$option->id}}">{{$option->description }}</td>


                                            <?php $count++; ?>
                                    </tr>
                                @endforeach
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
                                                <input type="hidden" id="editwarrantydescmodal" name="editwarrantydescmodal">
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
                        </div>


                        <div
                            class="tab-pane fade show active"
                            id="notes" role="tabpanel" aria-labelledby="notes-tab">


                            <div id="notes_details" class="col-md-12">
                                <div class="table-responsive">
                                    <div class="">
                                        <span><strong>Notes</strong></span>
                                        <button class="btn green-btn back_button btn-main" href="#"
                                                id="add_new_notes" style="border: 1px solid #46a546 !important">Add Note
                                        </button>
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
                                        <?php $count = 1;?>

                                        @foreach($notes as $value => $option)
                                            {{--  {{ dump($data[$value]) }}--}}
                                            <tr class="data-row" id="tr_{{$count}}">
                                                    <?php //dd($data); ?>
                                                <td> <?php if($warranty->status == "New (HOLD)" || $warranty->status == "Info Required" ){ ?>{{--<a id="edit-notes" href="javascript:;"
                                                       data-item-id="{{ $option->id}}"
                                                       title="Edit"><i class="fas fa-edit"></i></a>--}}
                                                    &nbsp;
                                                    <a title="Delete" href="javascript:;"
                                                       onclick="return  deleteNotesRow($(this), {{ $count }})"
                                                       id="notes-delete">
                                                        <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                    </a> <?php } ?></td>
                                                <td class="c">{{ $count }}</td>
                                                <td style="display: none;"
                                                    class="result_id">{{ $option->id}}</td>
                                                <td class="created_from"><?php echo date('m/d/Y',
                                                        strtotime($option->created_at)); ?></td>
                                                <td class="created_by">{{$option->name}}</td>
                                                <td class="notes_desc">{{$option->notes}}</td>

                                                    <?php $count++; ?>
                                            </tr>
                                        @endforeach

                                    </table>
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
                                                    <textarea class="form-control rounded-0"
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

                                    <table class="table table-on-create" id="shipping-table"
                                           style="margin-top: 30px;">
                                        <thead class="thead-dark table-bordered">
                                        <tr class="">
                                            <th></th>
                                            <th>ID</th>
                                            <th>Created By</th>
                                            <th>Description</th>
                                            <th>Cost</th>
                                            <th>Include in Total</th>
                                        </tr>
                                        </thead>
                                        <?php $count = 1;?>
                                        @foreach($shipping_costs as $value => $option)
                                            {{--  {{ dump($data[$value]) }}--}}
                                            <tr class="data-row" id="tr_{{$count}}">
                                                    <?php //dd($data); ?>
                                                <td></td>
                                                <td class="c">{{ $count }}</td>
                                                <td style="display: none;"
                                                    class="result_id">{{ $option->id}}</td>
                                                <td class="created_by">{{$option->name}}</td>
                                                <td class="shipping_desc">{{$option->description}}</td>
                                                <td class="cost" data-value="{{ $option->cost }}"
                                                    id="cost_{{ $count }}">{{$option->cost}}</td>
                                                <td id="include_in_total" class="include_in_total"><input
                                                        type="checkbox" id="includeintotal"
                                                        <?php if ($option->include_in_total == 1) echo "checked"; ?> disabled>
                                                </td>


                                                    <?php $count++; ?>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>





                                <div class="col-sm-12" style="margin-top: 30px;">
                                    <div class="row part-order-main">


                                        <div class="col-md-3">
                                            <h6>Billing Address</h6>
                                            <div>Company Name: <strong>{{ $billing->shipping_name }}</strong>
                                            </div>
                                            <div>Address: <strong>{{ $billing->address }}</strong></div>
                                            <div>City: <strong>{{ $billing->city }}</strong></div>
                                            <div>State/Province/Region: <strong>{{ $billing->sn }}</strong>
                                            </div>
                                            <div>Country: <strong>{{ $billing->country }}</strong></div>
                                            <div>Zip/Postal Code: <strong>{{ $billing->zip }}</strong></div>
                                            <div>Phone Number: <strong>{{ $billing->phone }}</strong></div>
                                        </div>


                                        <div class="col-md-3">
                                            <h6 class="hide_shipping_address">Shipping Address</h6>
                                            <div id="show_shipping">
                                                <div class="form-group">
                                                    {{--<select id="shipping_locations"
                                                            class="form-control form-control-sm" required>
                                                        <option value="0">Default</option>
                                                        @foreach ($address as $show)
                                                            <option value="{{$show->method}}"
                                                                    --}}{{--{{ $show->method == $orders[0]->shipping ? 'selected' : '' }}--}}{{-->
                                                                {{ $show->shipping_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>--}}
                                                    <div id="switch_on_off" style="border: none;">
                                                        @if($warranty->req_shipping == 0)
                                                            <div>Shipping Name:
                                                                <strong>{{ @$shipping->name }}</strong></div>
                                                            <div>Shipping Name:
                                                                <strong>{{ @$shipping->name }}</strong></div>
                                                            <div>Address:
                                                                <strong>{{ @$shipping->address }}</strong></div>
                                                            <div>City: <strong>{{ @$shipping->ci }}</strong>
                                                            </div>
                                                            <div>State: <strong>{{ @$shipping->sn }}</strong>
                                                            </div>
                                                            <div>Country: <strong>{{ @$shipping->co }}</strong>
                                                            </div>
                                                            <div>Zip: <strong>{{ @$shipping->zip }}</strong>
                                                            </div>
                                                            <div>Phone: <strong>{{ @$shipping->phone }}</strong>
                                                            </div>
                                                            <div>Method: <strong>UPS</strong></div>
                                                        @else
                                                            <div class="show-shipping-address" id="">
                                                                <div>Shipping Name:
                                                                    <strong>{{ @$shipping->shipping_name }}</strong>
                                                                </div>
                                                                <div>Address:
                                                                    <strong>{{ @$shipping->address }}</strong>
                                                                </div>
                                                                <div>City: <strong>{{ @$shipping->ci }}</strong>
                                                                </div>
                                                                <div>State: <strong>{{ @$shipping->sn }}</strong>
                                                                </div>
                                                                <div>Country:
                                                                    <strong>{{ @$shipping->co }}</strong></div>
                                                                <div>Zip: <strong>{{ $shipping->zip }}</strong>
                                                                </div>
                                                                <div>Phone:
                                                                    <strong>{{ @$shipping->phone }}</strong>
                                                                </div>
                                                                <div>Method:
                                                                    <strong>{{ @$shipping->carrier }}</strong>
                                                                </div>
                                                                <div>Comment:
                                                                    <strong>{{ @$shipping->comment }}</strong>
                                                                </div>
                                                            </div>
                                                        @endif


                                                    </div>
                                                </div>

                                            </div>
                                        </div>


                                    </div>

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
    @endpush

    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
    <script>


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
                url: '/warranty/grid-attachments-dealer',
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    'order_id': {{$warranty->id}},
                    'type': 'warranty',

                },
                success: function (result) {

                    $('#attachment-grid').html(result);
                }
            });


        }

        function deleteNotesRow(_this, count) {

            var conf = confirm("Are you sure you want to Delete Notes Row: " + count);

            if (conf == true) {


                var row = $(_this).closest(".data-row");


                var note_id = row.children(".result_id").text();

                var warranty_id = {{$warranty->id}};


                $(_this).closest('tr').remove();

                let rowCount = $('#notes-table tr').length;
                if (rowCount > 1) {
                    $('#btn-show').css('display', 'block');
                } else {
                    $('#btn-show').css('display', 'none');
                }

                $.ajax({
                    url: '/warrantyapi/delete-notes',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'note_id': note_id,
                        'warranty_id': warranty_id,
                    },
                    success: function (result) {

                        alert('Note Deleted');

                        let partscount = $('#notescount').text().replace('(', '');

                        partscount = partscount.replace(')', '');

                        let partsc = parseInt(partscount) - parseInt(1);

                        $('#notescount').text('('+partsc+')');

                    }
                });

            }
        }


        $(document).ready(function () {


            $('#attachment-tab').on('click', function () {

                gridView();

            });
            $(document).on('click', "#edit_attachmentlist", function () {

                var options = {
                    'backdrop': 'static'
                };
                var attachment_id = $(this).data("id");
                $('#editwarrantydescmodal').val(attachment_id);
                $('#editwarranty_description').val($('.imagedesc_'+attachment_id).text());


                $('#editwarranty_desc').modal(options);

            });

            $(document).on('click', "#edit_attachment", function () {

                var options = {
                    'backdrop': 'static'
                };
                var attachment_id = $(this).data("id");
                $('#editwarrantydescmodal').val(attachment_id);
                $('#editwarranty_description').val($('#imagedesc_'+attachment_id).text());


                $('#editwarranty_desc').modal(options);

            });

            $('#editwarranty_desc').on('hide.bs.modal', function () {
                $('#editwarrantydescmodal').val('');
                $('#editwarranty_description').val('');
            });

            $('#description-submit').on('click', function () {

                var attachment_desc = $("#editwarranty_description").val();
                var attachment_id = $("#editwarrantydescmodal").val();

                if (attachment_desc == "") {
                    alert('Please enter description');
                    return false;
                }

                $.ajax({
                    url: '/warrantyapi/edit-warranty-description',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'order_id': {{$warranty->id}},
                        'attachment_desc': attachment_desc,
                        'attachment_id':attachment_id,
                        'type': 'warranty',

                    },
                    success: function (result) {

                        alert('Description Updated');
                        $('#imagedesc_'+attachment_id).text(result);
                        $('.imagedesc_'+attachment_id).text(result);




                    }
                });

            });


            $(document).on('click', "#add_new_notes", function () {

                $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#add_notes').modal(options);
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
                    url: '/warrantyapi/add-new-note',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'note_desc': note_desc,
                        'warranty_id': {{$warranty->id}},
                        'user_id': {{$warranty->user_id}},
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


                        dteSplit = result.created_at.split("-");
                        yr = dteSplit[0]; //special yr format, take last 2 digits
                        month = dteSplit[1];
                        day = dteSplit[2];

                        finalDate = month + "/" + day + "/" + yr;

                        let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                            '<td><!-- <a id="edit-notes" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> --> &nbsp;' +
                            '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteNotesRow($(this),'+table_counter+' )" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                            '<td class="c">' + table_counter + '</td>' +
                            '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                            '<td class="created_date">' + finalDate + '</td>' +
                            '<td class="created_by">' + result.name + '</td>' +
                            '<td id="notes_desc" class="notes_desc" data-value="' + result + '">' + result.notes + '</td>' +
                            '</tr>';

                        $('#notes-table').append(html);
                        $("#note-description").val('');

                        let partscount = $('#notescount').text().replace('(', '');

                        partscount = partscount.replace(')', '');

                        let partsc = parseInt(partscount) + parseInt(1);

                        $('#notescount').text('('+partsc+')');


                        $.ajax({
                            url: '/warrantyapi/note-mail',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'note_id': result.id,
                                'warranty_id': {{$warranty->id}},
                                'user_id': {{$warranty->user_id}},
                            },
                            success: function (result) {


                            }
                        });

                    }
                });

            });













            $('#show-image-modal').on('hide.bs.modal', function () {
                $('.show-image-trigger-clicked').removeClass('show-image-trigger-clicked')
                //  $("#modelformoptions").trigger("reset");
                $('#attachment').html('');
            })

            $(document).on('click', "#show-image", function (e) {

                $(this).addClass('show-image-trigger-clicked');
                var dl = $(".show-image-trigger-clicked");
                var row = dl.closest(".data-row");
                var parts_id = dl.data('item-id');
                // console.log(parts_id);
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
                        $('#attachmentimage').html(res);
                        $('#show-image-modal').modal(options)

                    }
                });
                e.preventDefault();

            });

        });


    </script>

@endsection
