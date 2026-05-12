@extends('layouts.app')
@section('title', 'Edit '.($orgsettings->warranty ?? 'Warranty').' Claim')
@section('content')
    @php
        $userTz = auth()->user()->timezone ?? config('app.timezone');
    @endphp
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
                    /*background: #000;*/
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

                .text-right {
                    float: right !important;
                }


                /************@media only End****************/
            </style>
            <div class="card">


                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ empty(old('tab')) || old('tab') == 'warranty-tab' ? 'active' : '' }}"
                           id="warranty-tab" data-toggle="tab" href="#warranty" role="tab"
                           aria-controls="warranty" aria-selected="true">Edit {{ $orgsettings->warranty ?? 'Warranty' }}
                            : WC{{$warranty->id}} {{$parent->name}}</a>
                    </li>

                    <li class="nav-item back">
                        <a class="btn btn-primary back_button btn-main black-btn"
                           href="{{ route('warrantyclaims.index') }}">Back</a>
                    </li>

                </ul>


            </div>
            <div class="card-body" style="border:lightgray solid 1px;">
                <button class="scroll1" onclick="tobottom()"><i class="fa fa-angle-down"></i></button>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane active"
                         id="warranty" role="tabpanel" aria-labelledby="warranty-tab">

                        {!! Form::model($warranty, ['route' => ['warrantyclaims.update', $warranty->id], 'method'=>'PATCH','id'=>'editorder'],array('class' => 'form-inline')) !!}
                        <input type="hidden" name="user_id" value="{{ $warranty->user_id }}">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="card">
                                    <div class="card-body">

                                        <table class="table" style="color: black;">
                                            <tbody>
                                            <tr>
                                                <td colspan="2" style="font-size: 20px;"><b>Customer
                                                        Information @if(@$customer->id)
                                                            <a
                                                                href="/customer/{{@$customer->id}}/edit/"
                                                                target="_blank">(View/Edit)</a>
                                                        @endif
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
                                                <input type="hidden" disabled name="boat_manufacturer_id"
                                                       id="boat_manufacturer_id"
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
                                                    <span>
    {{ !empty($mapoptionmodel) ? $mapoptionmodel : ($boat->year . ' ' . $boat->model) }}
</span></td>

                                            </tr>
                                            @php

                                                $warmapValue = $boatmapping[$boat_manufacturer_id] ?? null;

                                                if (is_array($warmapValue)) {
                                                    $warmapValue = $warmapValue[0];
                                                }

                                               $label = str_replace('_', ' ', $warmapValue);

// Replace specific terms (case-insensitive)
$label = preg_replace('/trailer id/i', config('labels.trailer_label'), $label);
$label = preg_replace('/engine no/i', config('labels.engine_label'), $label);
$label = preg_replace('/hull id/i', config('labels.hull_label'), $label);
// Convert to Title Case
//$label = ucwords(strtolower($label));
//$label = str_replace(['Sn', 'sn'], 'SN', $label);
                                            @endphp
                                            @if(\Illuminate\Support\Facades\Auth::id() == $boat->user_id)

                                                <tr>


                                                    <td>{{ $label != "" ? $label : config('labels.hull_label') }} :</td>
                                                    <td style="background-color: #efefef;">
                                                        <span><a title="Edit Order"
                                                                 href="/product-orders/{{@$warranty->order_id}}/edit"
                                                                 target="_blank">{{@$warranty->hull_id}}</a></span></td>

                                                </tr>

                                            @else
                                                <tr>

                                                    <td>{{ $label != "" ? $label : config('labels.hull_label') }} :</td>
                                                    <td style="background-color: #efefef;">
                                                        <span>{{$warranty->hull_id}}</span></td>

                                                </tr>

                                            @endif
                                            {{--  <tr>

                                                  <td>Hull SN: :</td>
                                                  <td style="background-color: #efefef;">
                                                      <span>{{$warranty->hull_id}}</span></td>

                                              </tr>--}}
                                            <tr>

                                                <td>Delivered Date :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$boat->date_delivered}}</span></td>


                                            </tr>
                                            <tr>

                                                <td>Engine Hours :</td>
                                                <td style="background-color: #efefef;">
                                                    <span><input type="text" id="engine_hours" name="engine_hours"
                                                                 value="{{$warranty->engine_hours}}" required></span>
                                                </td>


                                            </tr>
                                            <tr>

                                                <td>Failure Date :</td>
                                                <td style="background-color: #efefef;">
                                                    <span><input type="date" name="failure_date" id="failure_date"
                                                                 max="<?php echo date('Y-m-d')?>"
                                                                 class="form-control" value="<?php if (preg_match("/[1-9]/", $warranty->failure)) {
                                                       echo date("Y-m-d", strtotime($warranty->failure));
                                                   }?>" required></span></td>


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
                                                    @php


                                                        $firstSubmitted = $warranty->first_submitted
                                                            ? \Carbon\Carbon::parse($warranty->first_submitted, 'UTC')
                                                                ->setTimezone($userTz)
                                                                ->format('Y-m-d H:i:s')
                                                            : '';

                                                        $lastSubmitted = $warranty->last_submitted
                                                            ? \Carbon\Carbon::parse($warranty->last_submitted, 'UTC')
                                                                ->setTimezone($userTz)
                                                                ->format('Y-m-d H:i:s')
                                                            : '';
                                                    @endphp
                                                    <span>{{$firstSubmitted}} </span></td>

                                            </tr>

                                            <tr>

                                                <td>Last Submitted :</td>
                                                <td style="background-color: #efefef;">
                                                    <span>{{$lastSubmitted}}</span></td>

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
                                           value="{{$warranty->dealer_claim}}"/>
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
                                                        id="total_labor"
                                                        class="text-right">$<?php echo $total_labor_cost != 0 ? number_format((float)$total_labor_cost,
                                                            2, '.', ',') : "0.00"; ?></span>
                                                </td>

                                            </tr>

                                            <tr>

                                                <td>Total Parts :</td>
                                                <td style="background-color: #efefef;">
                                                        <span id="total_parts" class="text-right">
                                                            $<?php echo $total_parts != 0 ? number_format((float)$total_parts,
                                                                2, '.', ',') : "0.00"; ?>
                                                        </span></td>

                                            </tr>
                                            <tr>

                                                <td>Total Shipping :</td>
                                                <td style="background-color: #efefef;">
                                                    <span
                                                        id="total_shipping"
                                                        class="text-right">$<?php echo $total_shipping_cost != "" ? number_format((float)$total_shipping_cost,
                                                            2, '.', ',') : "0.00"; ?></span>
                                                </td>

                                            </tr>
                                            <tr>

                                                <td>Total Claim :</td>
                                                <td style="background-color: #efefef;">
                                                    <span
                                                        id="total_claim"
                                                        class="text-right">$<?php echo $total_claim != "" ? number_format((float)$total_claim,
                                                            2, '.', ',') : "0.00"; ?></span>
                                                </td>


                                            </tr>

                                            @if($warranty->status == "Paid")
                                                <tr>

                                                    <td>Total Reimbursement :</td>
                                                    <td style="background-color: #efefef;">
                                                    <span
                                                        id="total_reclaim"
                                                        class="text-right">$<?php echo $total_reimbursement != "" ? number_format((float)$total_reimbursement,
                                                            2, '.', ',') : "0.00"; ?></span>
                                                    </td>


                                                </tr>
                                            @endif

                                            </tbody>

                                        </table>


                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-4">

                                <?php if ($warranty->status == "Info Required") { ?>
                                <button type="submit" class="btn green-btn" name="save" id="save" value="save">Save
                                </button>
                                <button type="submit" class="btn green-btn" name="save_close" id="" value="save_close">
                                    Save and Close
                                </button>
                                <button type="submit" class="btn black-btn" name="submit" id=" submit" value="Resubmit">
                                    Resubmit
                                </button>
                                <a class="btn red-btn" href="{{ route('warrantyclaims.index') }}">Cancel</a>
                                <?php }elseif ($warranty->status == "New (HOLD)") { ?>
                                <button type="submit" class="btn green-btn" name="save" id="" value="save">Save</button>
                                <button type="submit" class="btn green-btn" name="save_close" id="" value="save_close">
                                    Save and Close
                                </button>
                                <button type="submit" class="btn black-btn" name="submit" id="submit" value="Submit">
                                    Submit
                                </button>
                                <a class="btn red-btn" href="{{ route('warrantyclaims.index') }}">Cancel</a>
                                <?php }else { ?>
                                {{--  <button name="redirect" type="submit" class="btn green-btn" id="update-warranty" value="off">Save</button>
                                  <button name="redirect" type="submit" class="btn green-btn" id="update-warranty" value="on">Save and Close</button>
                                  <a class="btn red-btn" href="{{ route('warrantyclaims.index') }}">Cancel</a>--}}
                                <?php } ?>
                            </div>
                        </div>


                        </form>
                        <ul class="nav nav-tabs" id="myTab2" role="tablist" style="margin-top: 30px;">

                            <li class="nav-item">
                                <a class="nav-link {{ old('tab') == 'parts-tab' ? 'show active' : '' }}"
                                   id="parts-tab" data-toggle="tab" href="#parts" role="tab"
                                   aria-controls="parts"
                                   aria-selected="false">Parts <?php if (@$parts || @$custom_parts) {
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
                        <div class="tab-pane {{ old('tab') == 'parts-tab' ? 'show active' : '' }}" id="parts"
                             role="tabpanel" aria-labelledby="parts-tab">


                            <div class="row">


                                <?php if ($warranty->status == "New (HOLD)" || $warranty->status == "Info Required") { ?>
                                <div class="col-sm-3">
                                    <div class="form-group" id="part-select">
                                        <strong>Part</strong>
                                        <select id="part" class="form-control" name="part" required>
                                            <option value="" disabled selected value>Select Part</option>
                                            {{-- @foreach ($parts as $key => $part)
                                                 <option value="{{$part->id}}" name="">
                                                     {{$part->mfg_part.' - '.$part->part_description.' ('.$part->uom.')'}}
                                                 </option>
                                             @endforeach--}}
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label class="qty" style="display: block;"><strong>Qty Ship</strong></label>
                                        <input type="number" class="form-control qty" id="qty" value="1"
                                               style="display: block;">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <label class="qty" style="display: block;"><strong>Do Not Ship</strong></label>
                                    <input type="checkbox" class="btn btn-primary" id="do-not-ship" value="1">
                                    </input>
                                </div>
                                <div class="col-sm-3">
                                    <button type="button" class="btn green-btn" id="update-form"
                                            data-add-id="{{ $part_manufacturer_id }}"
                                            style="position:relative;float:left;right: 0px !important;">Add Parts
                                    </button>

                                    <button type="button" class="btn btn-primary"
                                            style="float:left;position:absolute;background: #46a546 !important;border: 1px solid #46a546 !important;left: 125px !important;"
                                            id="custom-part">Custom Parts
                                    </button>

                                </div>


                                <?php } ?>
                                <div id="part_details" class="col-md-12">
                                    <div class="table-responsive">
                                        <div class="">

                                        </div>
                                        <br>
                                        <table class="table table-on-create" id="part-table" style="">
                                            <thead class="thead-dark table-bordered">
                                            <tr class="">
                                                <th></th>
                                                <th>ID</th>
                                                <th></th>
                                                {{--  <th>Created By</th>--}}
                                                <th>Qty</th>
                                                <th>Do Not Ship</th>
                                                <th>Return</th>
                                                <th>Rec'd</th>
                                                <th>Mfg Part #</th>
                                                <th>Part Description</th>
                                                <th>Tracking ID</th>
                                                <th class="price">Price</th>
                                                <th>UOM</th>
                                                <th>Total</th>
                                                <th style="display: none;">Shipping</th>
                                            </tr>
                                            </thead>
                                            <?php $count = 1; ?>
                                            @foreach($parts as $value => $option)
                                                {{--  {{ dump($data[$value]) }}--}}

                                                    <?php $image = "";
                                                    $imagename = $option->image;
                                                    if ($imagename) {
                                                        //   $image = '<a title="' . $option->part_description . '" target="_blank"                                                href="/partfile/download/' . $option->part_option_id . '"><i class="fas fa-image"></i></a>';

                                                        $image = '<a id="show-image" data-item-id="' . $option->id . '" title="' . $option->part_description . '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                                                    } ?>
                                                <tr class="data-row" id="tr_{{$count}}">
                                                        <?php //dd($data); ?>
                                                    <td> <?php if ($warranty->status == "New (HOLD)" || $warranty->status == "Info Required"){ ?>
                                                        <a id="edit-item" href="javascript:;"
                                                           data-item-id="{{ $option->id}}"
                                                           title="Edit"><i class="fas fa-edit"></i></a>
                                                        &nbsp;
                                                        <a title="Delete" href="javascript:;"
                                                           onclick="return  deletePartTableRow($(this), {{ $option->price }}, {{ $option->quantity }}, {{ $count }}, 'parts')"
                                                           id="part-table-delete"
                                                           data-part_option_price="{{ $option->price }}">
                                                            <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                        </a><?php } ?></td>

                                                    <td class="c">{{ $count }}</td>
                                                    <td style="display: none;"
                                                        class="result_id">c_{{ $option->warranty_parts_id}}</td>
                                                    <td class="image"><?= $image ?></td>
                                                    {{-- <td class="created_by">{{$option->name}}</td>--}}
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
                                                    <td class="track_id">@if(@$partstracking[$option->id] != "")
                                                                <?php
                                                                if (filter_var(@$partstracking[ $option->id ],
                                                                    FILTER_VALIDATE_URL)) {
                                                                    echo '<a href="' . @$partstracking[ $option->id ] . '" target="_blank" style="text-decoration:none;">' . @$partstracking[ $option->id ] . '</a>';
                                                                } else {
                                                                    echo @$partstracking[ $option->id ];
                                                                    // my else codes goes
                                                                }
                                                                ?>
                                                        @endif</td>
                                                    <td class="price"
                                                        id="price_c_{{ $option->warranty_parts_id}}">
                                                            <?php $partprice = ($partpercentage / 100) * $option->price;

                                                            $final = $option->price + $partprice; ?>
                                                            <!-- Don't add $ sign--><span
                                                            class="text-right">${{ number_format((float)$final, 2, '.', '') }}</span>
                                                    </td>

                                                    <td class="uom">{{$option->uom}}</td>

                                                        <?php $finalAmount = $option->price * $option->quantity; ?>
                                                    <td class="sub" id="sub_{{ $count }}" align="right"
                                                        data-value="{{ $option->quantity }}">
                                                        <span
                                                            class="text-right">${{ number_format((float)$finalAmount, 2, '.', ',') }}</span>
                                                    </td>
                                                    <td></td>
                                                    <td id="type_c_{{ $option->warranty_parts_id}}"
                                                        style="display: none;">part
                                                    </td>
                                                        <?php $count++; ?>
                                                </tr>
                                            @endforeach

                                            @foreach($custom_parts as $value => $option)
                                                {{--  {{ dump($data[$value]) }}--}}


                                                <tr class="data-row" id="tr_{{$count}}">
                                                        <?php //dd($data); ?>
                                                    <td> <?php if ($warranty->status == "New (HOLD)"){ ?><a
                                                            id="edit-item" href="javascript:;"
                                                            data-item-id="{{ $option->id}}"
                                                            title="Edit"><i class="fas fa-edit"></i></a>
                                                        &nbsp;
                                                        <a title="Delete" href="javascript:;"
                                                           onclick="return  deletePartTableRow($(this), {{ $option->unit_price }}, {{ $option->quantity }}, {{ $count }}, 'custom_parts')"
                                                           id="part-table-delete"
                                                           data-part_option_price="{{ $option->unit_price }}">
                                                            <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                        </a><?php } ?></td>

                                                    <td class="c">{{ $count }}</td>
                                                    <td style="display: none;"
                                                        class="result_id">c_{{ $option->id}}</td>
                                                    <td class="image"></td>
                                                    {{-- <td class="created_by">{{$option->name}}</td>--}}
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
                                                    <td class="track_id">
                                                        @if(@$partscustomtracking[$option->id] != "")

                                                                <?php
                                                                if (filter_var(@$partscustomtracking[ $option->id ],
                                                                    FILTER_VALIDATE_URL)) {
                                                                    echo '<a href="' . @$partscustomtracking[ $option->id ] . '" target="_blank" style="text-decoration:none;">' . @$partscustomtracking[ $option->id ] . '</a>';
                                                                } else {
                                                                    echo @$partscustomtracking[ $option->id ];
                                                                    // my else codes goes
                                                                }
                                                                ?>
                                                        @endif</td>
                                                    <td class="price"
                                                        id="price_c_{{ $option->id}}">

                                                        <!-- Don't add $ sign--><span
                                                            class="text-right"> ${{ number_format((float)$option->unit_price, 2, '.', '') }}</span>
                                                    </td>

                                                    <td class="uom"></td>


                                                    <td class="sub" id="sub_{{ $count }}" align="right"
                                                        data-value="{{ $option->quantity }}">
                                                        <span
                                                            class="text-right"> ${{ number_format((float)$option->sub_total, 2, '.', '') }}</span>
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

                            <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog"
                                 aria-labelledby="edit-modal-label"
                                 aria-hidden="true">
                                <div class="modal-dialog modal-sm" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="edit-modal-label">Edit Qty</h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close"><span
                                                    aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body" id="attachment-body-content">
                                            <div class="card text-white bg-dark mb-0">
                                                <!-- desc -->
                                                <div class="form-group">
                                                    <label class="col-form-label" for="modal-input-id">Qty</label>
                                                    <input type="number" name="" class="form-control" id="modal-qty"
                                                           required min="1"
                                                           data-qty="">
                                                </div>
                                                <!-- /desc -->
                                                <input type="hidden" name="part-id" class="form-control" id="part-id"
                                                       required>

                                                <input type="hidden" name="counter-id" class="form-control"
                                                       id="counter-id"
                                                       required>
                                                <input type="hidden" name="sub_total_hidden" class="form-control"
                                                       id="sub_total_hidden"
                                                       required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-primary" id="edit-submit"
                                                    data-dismiss="modal">
                                                Update
                                            </button>
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close
                                            </button>
                                        </div>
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

                            <div class="modal fade" id="new-part-modal" tabindex="-1" role="dialog"
                                 aria-labelledby="edit-modal-label"
                                 aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="edit-modal-label">Claim Part - New Part</h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close"><span
                                                    aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body" id="attachment-body-content">
                                            <div class="card text-white bg-dark mb-0">
                                                <form id="new-part-modal-form">
                                                    <!-- desc -->
                                                    <div class="form-group">
                                                        <label class="col-form-label" for="modal-part-desc">Part
                                                            Description:</label>
                                                        <input type="text" name="" class="form-control"
                                                               id="modal-part-desc" required>
                                                    </div>
                                                    <!-- /desc -->
                                                    <!-- Qty -->
                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-part-qty">Quantity:</label>
                                                        <input type="number" name="" class="form-control"
                                                               id="modal-part-qty" required min="1" data-qty="">
                                                    </div>
                                                    <!-- /Qty -->

                                                  {{--  <div class="form-group">
                                                        <input type="checkbox" class="btn btn-primary"
                                                               id="new-do-not-ship" value="1">
                                                        <label class="col-form-label" for="new-do-not-ship">Do Not
                                                            Ship</label>

                                                    </div>--}}

                                                    <!-- Unit price -->
                                                   {{-- <div class="form-group">
                                                        <label class="col-form-label" for="modal-input-unit_price-new">Unit
                                                            Price:</label>
                                                        <input type="number" name="modal-input-unit_price-new"
                                                               class="form-control"
                                                               id="modal-input-unit_price-new" value="1" disabled>
                                                    </div>--}}
                                                    <!-- /Unit price -->

                                                    <!-- /Comment -->
                                                    <div class="form-group">
                                                        <label class="col-form-label" for="modal-input-mfg-comment-new">Comment</label>
                                                        <input type="text" name="modal-input-mfg-comment-new"
                                                               class="form-control"
                                                               id="modal-input-mfg-comment-new" required>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn green-btn" id="new-submit"
                                                    data-dismiss="modal">
                                                Save
                                            </button>
                                            <button type="button" class="btn red-btn" data-dismiss="modal">Close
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
                                <?php if ($warranty->status == "New (HOLD)" || $warranty->status == "Info Required"){ ?>


                                <button class="btn green-btn back_button" href="#"
                                        id="add_new_labor">Add Labor
                                </button>
                                <?php } ?>
                                <div class="modal fade" id="add_labors" tabindex="-1" role="dialog"
                                     aria-labelledby="add_labors-label"
                                     aria-hidden="true">
                                    <div class="modal-dialog modal-sm" role="document">
                                        <div class="modal-content" style="width: 600px;">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="add_labors-label">Labor Item - New Labor
                                                    Item</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close"><span
                                                        aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body" id="attachment-body-content">
                                                <div class="card text-white bg-dark mb-0">
                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Group:</label>
                                                        <select id="modal_group" class="form-control" name="modal_group"
                                                                required>
                                                            <option value="">Select Group</option>
                                                            <option value="all">All Items</option>
                                                            @foreach ($laboroptions as $data)
                                                                <option value="{{$data->id}}">
                                                                    {{$data->group}}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-form-label" for="modal-input-id">Labor
                                                            Item:</label>

                                                        <select id="modal_labor_item" class="form-control"
                                                                name="modal_labor_item"
                                                                required>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Comment:</label>
                                                        <textarea class="form-control rounded-0" name="labor-comment"
                                                                  id="labor-comment" rows="10"></textarea>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-form-label" for="modal-input-id">Hourly
                                                            Rate:</label>

                                                        <input type="text" name="modal_hour_rate" class="form-control"
                                                               id="modal_hour_rate" disabled readonly
                                                               value="{{$hourrate}}">
                                                        {{--<select id="modal_hour_rate" class="form-control"
                                                                name="modal_hour_rate"
                                                                readonly="">
                                                            <option value="">Enter or Select an Hourly Rate</option>
                                                            <option value="1">None</option>
                                                            <option value="2">$95.00 - Default Rate</option>
                                                        </select>--}}
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Hours:</label>
                                                        <input type="text" name="modal_labor_hours" class="form-control"
                                                               id="modal_labor_hours" disabled readonly>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-form-label" disabled for="modal-input-id">Flat
                                                            Fee:</label>
                                                        <input type="text" name="modal_labor_flatfee"
                                                               class="form-control"
                                                               id="modal_labor_flatfee" disabled>
                                                    </div>


                                                    <div class=" modal-footer">
                                                        <button type="button" class="btn green-btn" id="labor-submit"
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
                                </div>

                                <div class="modal fade" id="add_custom_labor" tabindex="-1" role="dialog"
                                     aria-labelledby="add_custom_labor-label" aria-hidden="true">
                                    <div class="modal-dialog modal-sm" role="document">
                                        <div class="modal-content" style="width: 600px;">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="add_custom_labor-label">Add Custom
                                                    Labor</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body bg-dark text-white">

                                                <div class="form-group">
                                                    <label for="custom_labor_name">Labor Name:</label>
                                                    <input type="text" id="custom_labor_name" class="form-control"
                                                           placeholder="Enter Labor Name" required>
                                                </div>

                                                <div class="form-group">
                                                    <label for="custom_labor_comment">Comment:</label>
                                                    <textarea id="custom_labor_comment" class="form-control"
                                                              rows="5"
                                                              placeholder="Enter Comment (optional)"></textarea>
                                                </div>

                                                <div class="form-group">
                                                    <label for="custom_labor_rate">Hourly Rate:</label>
                                                    <input type="text" id="custom_labor_rate" class="form-control"
                                                           value="{{$hourrate}}" placeholder="Enter Rate">
                                                </div>

                                                <div class="form-group">
                                                    <label for="custom_labor_hours">Hours:</label>
                                                    <input type="text" id="custom_labor_hours" class="form-control"
                                                           placeholder="Enter Hours">
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn green-btn"
                                                        id="custom_labor_submit">Submit
                                                </button>
                                                <button type="button" class="btn red-btn" data-dismiss="modal">
                                                    Close
                                                </button>
                                            </div>
                                            <input type="hidden" id="custom_labor_id">
                                        </div>
                                    </div>
                                </div>


                                <div class="modal fade" id="edit_labors" tabindex="-1" role="dialog"
                                     aria-labelledby="edit_labors-label"
                                     aria-hidden="true">
                                    <div class="modal-dialog modal-sm" role="document">
                                        <div class="modal-content" style="width: 600px;">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="add_labors-label">Labor Item - Edit Labor
                                                    Item</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close"><span
                                                        aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body" id="attachment-body-content">
                                                <div class="card text-white bg-dark mb-0">
                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Group:</label>
                                                        <select id="modal_edit_group" class="form-control"
                                                                name="modal_edit_group"
                                                                required>
                                                            <option value="">Select Group</option>
                                                            <option value="all">All Items</option>
                                                            @foreach ($laboroptions as $data)
                                                                <option value="{{$data->id}}">
                                                                    {{$data->group}}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-form-label" for="modal-input-id">Labor
                                                            Item:</label>

                                                        <select id="modal_edit_labor_item" class="form-control"
                                                                name="modal_edit_labor_item"
                                                                required>

                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Comment:</label>
                                                        <textarea class="form-control rounded-0"
                                                                  name="labor-edit-comment"
                                                                  id="labor-edit-comment" rows="10"></textarea>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-form-label" for="modal-input-id">Hourly
                                                            Rate:</label>

                                                        <input type="text" name="modal_edit_hour_rate"
                                                               class="form-control"
                                                               id="modal_edit_hour_rate" disabled readonly
                                                               value="{{$hourrate}}">
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Hours:</label>
                                                        <input type="text" name="modal_edit_labor_hours"
                                                               class="form-control"
                                                               id="modal_edit_labor_hours" disabled readonly>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-form-label" for="modal-input-id">Flat
                                                            Fee:</label>
                                                        <input disabled type="text" name="modal_edit_labor_flatfee"
                                                               class="form-control"
                                                               id="modal_edit_labor_flatfee" disabled readonly>
                                                    </div>

                                                    <input type="hidden" name="modal_counter_id"
                                                           class="form-control"
                                                           id="modal_counter_id">
                                                    <div class=" modal-footer">
                                                        <button type="button" class="btn green-btn" id="labor-edit"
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
                                </div>


                                <table class="table table-on-create" id="labor-table" style="margin-top: 30px;">
                                    <thead class="thead-dark table-bordered">
                                    <tr class="">
                                        <th></th>
                                        <th>ID</th>
                                        {{--<th>Created By</th>--}}
                                        <th>Group</th>
                                        <th>Labor Item</th>
                                        <th>Comment</th>
                                        <th>Hours</th>
                                        <th>Rate</th>
                                        <th>Total</th>

                                    </tr>
                                    </thead>

                                    <?php $count = 1; ?>
                                    @foreach($allLabors as  $value => $option)

                                            <?php
                                            if ($option->type == 'custom') {
                                                $labor_total = (float)$option->laborhours * (float)$option->hourrate;
                                                $group = 'Custom';
                                                $labor_item = 'Custom';
                                                $rate = $option->hourrate;
                                            } else {
                                                $labor_total = $option->flatfee != "" ? $option->flatfee : $option->sub_total;
                                                $group = $option->group;
                                                $labor_item = $option->labor_item;
                                                $rate = $hourrate;
                                            }
                                            ?>

                                        <tr class="data-row {{ $option->type == 'custom' ? 'custom-labor-row' : '' }}"
                                            id="tr_{{$count}}">
                                                <?php //dd($data); ?>
                                            <td> <?php if ($warranty->status == "New (HOLD)" || $warranty->status == "Info Required"){ ?>

                                                @if($option->type == 'custom')
                                                    <!-- Custom Labor -->
                                                    <a class="edit-custom-labor" href="javascript:;"
                                                       data-type="custom" data-item-id="{{ $option->id }}" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a title="Delete" href="javascript:;" data-type="custom"
                                                       onclick="return deleteLaborRowCustom($(this), {{ $option->id }}, {{ $count }})">
                                                        <i class="fas fa-trash" style="color:#d52a1a"></i>
                                                    </a>
                                                @else
                                                    <!-- Normal Labor -->
                                                    <a id="edit-labor" href="javascript:;"
                                                       data-type="normal" data-item-id="{{ $option->id }}" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a title="Delete" href="javascript:;" data-type="normal"
                                                       onclick="return deleteLaborRow($(this), {{ $option->id }}, {{ $count }})">
                                                        <i class="fas fa-trash" style="color:#d52a1a"></i>
                                                    </a>
                                                @endif


                                                <?php } ?>


                                            </td>
                                            <td class="c">{{ $count }}</td>
                                            <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                            {{-- <td class="created_by">{{$option->name}}</td>--}}

                                            <td class="group">{{$option->group}}</td>
                                            <td class="labor_item">{{$option->labor_item}}</td>
                                            <td class="labor_comments">{{$option->comments}}</td>
                                            <td class="labor_hours">{{$option->laborhours}}</td>
                                            <td class="labor_rate"><span class="text-right">${{$option->hourrate}}</span></td>
                                            <td class="labor_total" id="labor_total"><span
                                                    class="text-right">${{ number_format((float)$labor_total, 2, '.', ',')}}</span>
                                            </td>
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

                        <div
                            class="tab-pane fade {{ !empty(old('tab')) && old('tab') == 'service-tab' ? 'show active' : '' }}"
                            id="service" role="tabpanel" aria-labelledby="service-tab">

                            <div class="row">


                                <div class="col-sm-12">

                                    <table class="table table-on-create" id="service-table"
                                           style="margin-top: 30px;">
                                        <thead class="thead-dark table-bordered">
                                        <tr class="">
                                            <th></th>
                                            {{--<th>DC ID</th>--}}
                                            <th>Name</th>
                                            {{--<th>Svc Comm #</th>--}}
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

                            <?php if ($warranty->status == "New (HOLD)" || $warranty->status == "Info Required"){ ?>
                            <form action="{{ route('warrantyclaimdropzone.storeDropzone') }}" method="post"
                                  enctype="multipart/form-data" id="dropzone" class="dropzone">
                                @csrf
                                <div>
                                    <h3>Upload Multiple Images and Videos By Click On Box</h3>
                                </div>
                                <input type="hidden" id="warranty_iddropzone" name="warranty_iddropzone"
                                       value="{{$warranty->id}}">
                            </form>
                            <?php } ?>
                            <br/>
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
                                <a href="/warrantyapi/downloadall/{{$warranty->id}}" id="download_attachment">
                                    <button type="button" class="btn green-btn" id="image-submit">Download All</button>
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
                                        {{-- <th>Created By</th>--}}
                                        <th>Date</th>
                                        <th>Name</th>
                                        <th>Description</th>

                                    </tr>
                                    </thead>

                                    <?php $count = 1; ?>
                                    @foreach($attachments as  $value => $option)

                                        <tr class="data-row" id="tr_{{$count}}">
                                                <?php //dd($data); ?>
                                            <td> <?php if ($warranty->status == "New (HOLD)"){ ?><a title="Delete"
                                                                                                    href="javascript:;"
                                                                                                    onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ @$counter }})"
                                                                                                    id="attachment-delete">
                                                    <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                </a><a title="Edit" href="javascript:;"
                                                       id="edit_attachmentlist" data-id="{{$option->id}}"><i
                                                        class="fas fa-edit"></i></a><?php } ?></td>
                                            <td class="c">{{ $count }}</td>
                                            <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                            {{--<td class="created_by">{{$option->name}}</td>--}}
                                            <td class="created_from">{{ \Carbon\Carbon::parse($option->updated_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s') }}</td>
                                            <td class="image_name"><a id="show-attachment-warranty"
                                                                      data-item-id="{{ $option->id }}"
                                                                      title="{{ $option->filename }}"
                                                                      style="margin: 0 auto;display: inline;cursor: pointer">{{$option->filename}}</a>
                                            </td>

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
                                                url: '/warrantyclaim/getAttachments/' + {{$warranty->id}},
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
                                                        url: '/warrantyclaim/DeleteAttachments/' + {{$warranty->id}},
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
                                                '<td>&nbsp;</td>' +
                                                /* '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),'+response.lastinsert.id+','+table_counter+')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +*/
                                                '<td class="c">' + table_counter + '</td>' +
                                                '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                                                /*'<td class="created_by">' + finalDate + '</td>' +*/
                                                '<td class="created_from">' + response.lastinsert.name + '</td>' +
                                                '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-warranty" data-item-id="' + response.lastinsert.id + '" title="' + response.lastinsert.filename + '" style="margin: 0 auto;display: inline;cursor: pointer" >' + response.lastinsert.filename + '</a></td>' +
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


                        <div class="tab-pane fade show active" id="notes" role="tabpanel" aria-labelledby="notes-tab">


                            <div id="notes_details" class="col-md-12">
                                <div class="table-responsive">
                                    <div class="">
                                        <span><strong>Notes</strong></span>
                                        {{--<button class="btn green-btn back_button btn-main" href="#"
                                                id="add_new_notes" style="border: 1px solid #46a546 !important">Add Note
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
                                                <td> <?php if ($warranty->status == "New (HOLD)"){ ?>{{--<a id="edit-notes" href="javascript:;"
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
                                                id="add_new_notes" style="border: 1px solid #46a546 !important">Add Note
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
                                    <?php if ($warranty->status == "New (HOLD)" || $warranty->status == "Info Required"){ ?>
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
                                            <th>Cost</th>
                                            <th>Include in Total</th>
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
                                                    &nbsp; <?php if ($warranty->status == "New (HOLD)" || $warranty->status == "Info Required"){ ?>
                                                    {{-- <a title="Delete" href="javascript:;"
                                                        onclick="return  deleteShippingCostRow($(this), {{ $option->cost }}, {{ $count }})"
                                                        id="shipping-cost-delete"
                                                        data-part_option_price="{{ $option->cost }}">
                                                         <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                     </a>--}}<?php } ?></td>
                                                <td class="c">{{ $count }}</td>
                                                <td style="display: none;"
                                                    class="result_id">{{ $option->id}}</td>
                                                {{--<td class="created_by">{{$option->name}}</td>--}}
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


                                        <div class="col-md-3">
                                            <h6>Billing Address</h6>
                                            @if($billing)
                                                <div>Company Name: <strong>{{ $billing->shipping_name }}</strong>
                                                </div>
                                                <div>Address: <strong>{{ $billing->address }}</strong></div>
                                                <div>City: <strong>{{ $billing->city }}</strong></div>
                                                <div>State/Province/Region: <strong>{{ $billing->sn }}</strong>
                                                </div>
                                                <div>Country: <strong>{{ $billing->country }}</strong></div>
                                                <div>Zip/Postal Code: <strong>{{ $billing->zip }}</strong></div>
                                                <div>Phone Number: <strong>{{ $billing->phone }}</strong></div>
                                            @endif
                                        </div>


                                        <div class="col-md-3">
                                            <h6 class="hide_shipping_address">Shipping Address</h6>
                                            <div id="show_shipping">
                                                <div class="form-group">
                                                    <select id="shipping_locations"
                                                            class="form-control form-control-sm" required>
                                                        <option value="0">Default</option>
                                                        @foreach ($address as $show)
                                                            <option value="{{$show->method}}"
                                                                {{--{{ $show->method == $orders[0]->shipping ? 'selected' : '' }}--}}>
                                                                {{ $show->shipping_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div id="switch_on_off" style="border: none;">
                                                        @if($warranty->req_shipping == 0)
                                                            @if($shipping)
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
                                                            @endif
                                                        @else
                                                            <div class="show-shipping-address" id="">
                                                                @if($shipping)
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
                                                                    <div>Zip: <strong>{{ @$shipping->zip }}</strong>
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


                <div id="jsScroll" class="scroll" onclick="scrollToTop();">
                    <i class="fa fa-angle-up"></i>
                </div>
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
        </div>


    </div>


    @push('style')
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
    @endpush
    @push('scripts')
        {{--  <script src="//code.jquery.com/jquery-1.12.4.js"></script>
          <script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
          <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>--}}
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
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
            /* $('#part').select2({
                 selectOnClose: true,
             });*/
            //$('#modal_group').select2();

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
                        let manufacture = {{$part_manufacturer_id}};
                        let manufacture_text = "{{$boat->mfg}}";
                        //let order_id = $('#hull_id').val();
                        let year_id = $('#year_id').val();
                        let model_id = $('#model_id').val();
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

            // $("#modal_group").select2({
            //
            //     dropdownParent: $('#add_labors')
            // });
            $("#modal_labor_item").select2({

                dropdownParent: $('#add_labors')
            });

            $("#modal_edit_labor_item").select2({

                dropdownParent: $('#edit_labors')
            });

            $('#modal_edit_labor_item').on('select2:select', function (e) {
                var data = e.params.data;
                //console.log(data.id);
                let labor_item_id = data.id;
                $("#modal_labor_hours").val('');

                $("#modal_edit_labor_hours").val('');
                $.ajax({
                    url: '/warrantyapi/fetch-labor-hours',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        labor_item_id: labor_item_id,
                    },
                    success: function (result) {
                        //console.log(result);
                        let hours = result.hours;
                        let flatfee = result.flatfee;

                        if (hours != "") {
                            $('#modal_edit_labor_hours').val(hours);
                        }
                        if (flatfee != "") {
                            //  $('#modal_edit_labor_hours').val('');
                            $('#modal_edit_labor_flatfee').val(flatfee);

                        }
                    }
                });
            });

            $('#modal_labor_item').on('select2:select', function (e) {
                var data = e.params.data;
                //console.log(data.id);
                let labor_item_id = data.id;
                $("#modal_labor_hours").val('');
                $.ajax({
                    url: '/warrantyapi/fetch-labor-hours',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        labor_item_id: labor_item_id,
                    },
                    success: function (result) {
                        //console.log(result);
                        let hours = result.hours;
                        let flatfee = result.flatfee;

                        if (hours != "") {
                            $('#modal_labor_hours').val(hours);
                        }
                        if (flatfee != "") {
                            //$('#modal_labor_hours').val('');
                            $('#modal_labor_flatfee').val(flatfee);

                        }
                    }
                });
            });

            function deletePartTableRow(_this, price, qty, count, type) {

                var conf = confirm("Are you sure you want to Delete Part ID " + count + '?');

                if (conf == true) {


                    let existing_total = $('#total_parts').text().replace(/[$,]/g, '');

                    let total_claim = $('#total_claim').text().replace(/[$,]/g, '');
                    var row = $(_this).closest(".data-row");
                    var quantity = row.children(".qty").text();

                    var part_id = row.children(".result_id").text();

                    var warranty_id = {{$warranty->id}};

                    var price = row.children(".price").text().replace(/[$,]/g, '');

                    var p = parseFloat(price) * parseInt(quantity);

                    var final_toal = existing_total - p;

                    var final_total_claim = total_claim - p;

                    if (final_toal < 0) {
                        $('#total_parts').text(0);
                    } else {
                        /*$('#total_parts').text(('$' + final_toal.toFixed(2)));
                        $('#total_claim').text(('$' + final_total_claim.toFixed(2)));*/

                        $('#total_parts').text(formatNumber(final_toal));
                        $('#total_claim').text(formatNumber(final_total_claim));
                    }


                    $(_this).closest('tr').remove();

                    let rowCount = $('#part-table tr').length;
                    if (rowCount > 1) {
                        $('#btn-show').css('display', 'block');
                    } else {
                        $('#btn-show').css('display', 'none');
                    }

                    var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
                    var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
                    var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');

                    $.ajax({
                        url: '/warrantyapi/delete-parts',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'part_id': part_id,
                            'warranty_id': warranty_id,
                            'user_id': {{$warranty->user_id}},
                            'partpercentage': {{$partpercentage}},
                            total_labor: total_labor,
                            total_parts: total_parts,
                            total_shipping: total_shipping,
                            type: type,
                        },
                        success: function (result) {


                            alert('Part Deleted');

                            let partscount = $('#partscount').text().replace('(', '');

                            partscount = partscount.replace(')', '');

                            let partsc = parseInt(partscount) - parseInt(1);

                            $('#partscount').text('(' + partsc + ')');

                        }
                    });

                }
            }

            function deleteShippingCostRow(_this, cost, count) {

                var conf = confirm("Are you sure you want to Delete Shipping Cost ID: " + count + '?');

                if (conf == true) {


                    let existing_total = $('#total_shipping').text().replace(/[$,]/g, '');

                    let total_claim = $('#total_claim').text().replace(/[$,]/g, '');

                    var row = $(_this).closest(".data-row");

                    var shipping_id = row.children(".result_id").text();

                    var warranty_id = {{$warranty->id}};

                    var price = row.children(".cost").text().replace(/[$,]/g, '');

                    var p = parseFloat(price);

                    var final_toal = existing_total - p;

                    var final_total_claim = total_claim - p;

                    if (final_toal < 0) {
                        $('#total_shipping').text(0);
                        $('#total_claim').text(0);
                    } else {
                        /* $('#total_shipping').text(('$' + final_toal.toFixed(2)));
                         $('#total_claim').text(('$' + final_total_claim.toFixed(2)));*/

                        $('#total_shipping').text(formatNumber(final_toal));
                        $('#total_claim').text(formatNumber(final_total_claim));
                    }


                    $(_this).closest('tr').remove();

                    let rowCount = $('#shipping-table tr').length;
                    if (rowCount > 1) {
                        $('#btn-show').css('display', 'block');
                    } else {
                        $('#btn-show').css('display', 'none');
                    }

                    var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
                    var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
                    var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');
                    $.ajax({
                        url: '/warrantyapi/delete-shipping-cost',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'shipping_id': shipping_id,
                            'warranty_id': warranty_id,
                            total_labor: total_labor,
                            total_parts: total_parts,
                            total_shipping: total_shipping,
                        },
                        success: function (result) {

                        }
                    });

                }
            }

            function deleteNotesRow(_this, count) {

                var conf = confirm("Are you sure you want to Delete Notes ID: " + count + '?');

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

                            $('#notescount').text('(' + partsc + ')');

                        }
                    });

                }
            }

            function deleteAttachmentRow(_this, options, count) {

                var conf = confirm("Are you sure you want to Delete Attachment ID: " + count + '?');

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var attachment_id = row.children(".result_id").text();

                    var warranty_id = {{$warranty->id}};


                    $(_this).closest('tr').remove();

                    let rowCount = $('#notes-table tr').length;
                    if (rowCount > 1) {
                        $('#btn-show').css('display', 'block');
                    } else {
                        $('#btn-show').css('display', 'none');
                    }

                    $.ajax({
                        url: '/warrantyapi/delete-attachment',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'attachment_id': attachment_id,
                            'warranty_id': warranty_id,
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

            function deleteLaborRow(_this, option, count) {

                var conf = confirm("Are you sure you want to Delete Labor ID: " + count + '?');

                if (conf == true) {


                    let existing_total = $('#total_labor').text().replace(/[$,]/g, '');
                    let total_claim = $('#total_claim').text().replace(/[$,]/g, '');

                    var row = $(_this).closest(".data-row");
                    var quantity = row.children(".qty").text();

                    var labor_id = row.children(".result_id").text();

                    var warranty_id = {{$warranty->id}};

                    var price = row.children(".labor_total").text().replace(/[$,]/g, '');


                    var final_toal = existing_total - price;
                    var final_total_claim = total_claim - price;
                    if (final_toal < 0) {
                        $('#total_labor').text(0);
                    } else {
                        /*  $('#total_labor').text(('$' + final_toal.toFixed(2)));
                          $('#total_claim').text(('$' + final_total_claim.toFixed(2)));*/

                        $('#total_claim').text(formatNumber(final_total_claim));
                        $('#total_labor').text(formatNumber(final_toal));
                    }


                    $(_this).closest('tr').remove();

                    let rowCount = $('#labor-table tr').length;
                    if (rowCount > 1) {
                        $('#btn-show').css('display', 'block');
                    } else {
                        $('#btn-show').css('display', 'none');
                    }

                    var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
                    var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
                    var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');

                    $.ajax({
                        url: '/warrantyapi/delete-labor',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'labor_id': labor_id,
                            'warranty_id': warranty_id,
                            'hourrate': {{$hourrate}},
                            total_labor: total_labor,
                            total_parts: total_parts,
                            total_shipping: total_shipping,

                        },
                        success: function (result) {

                            let partscount = $('#laborcount').text().replace('(', '');

                            partscount = partscount.replace(')', '');


                            let partsc = parseInt(partscount) - parseInt(1);

                            $('#laborcount').text('(' + partsc + ')');
                        }
                    });

                }
            }

            function deleteLaborRowCustom(el, id, counter) {
                const row = el.closest('tr');

                // Check if it's a custom labor row
                const isCustom = row.hasClass('custom-labor-row');

                if (!confirm('Are you sure you want to delete this labor item?')) {
                    return false;
                }

                if (isCustom) {
                    // Get current totals
                    let existing_total = $('#total_labor').text().replace(/[$,]/g, '');
                    let total_claim = $('#total_claim').text().replace(/[$,]/g, '');

                    // Get price from row
                    let price = row.find('.labor_total').text().replace(/[$,]/g, '');

                    // Custom labor delete via AJAX
                    $.ajax({
                        url: '/warranty/custom-labor/delete/' + id,
                        type: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (res) {
                            if (res.success) {
                                // Calculate updated totals
                                let final_total = existing_total - price;
                                let final_total_claim = total_claim - price;

                                if (final_total < 0) {
                                    $('#total_labor').text(0);
                                } else {
                                    $('#total_labor').text(formatNumber(final_total));
                                    $('#total_claim').text(formatNumber(final_total_claim));
                                }
                            } else {
                                alert('Failed to delete custom labor');
                            }
                        }
                    });
                } else {
                    // Normal labor delete via normal delete function
                    return deleteLaborRow(el, id, counter);
                }

                return false;
            }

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

                $(document).on('click', '#show-attachment-warranty', function () {


                    //console.log($(this).data('itemId'));
                    var warranty_attachment_id = $(this).data('itemId');
                    $.ajax({
                        url: "{{url('warrantyapi/GetAttachments')}}",
                        type: "POST",
                        data: {
                            warranty_attachment_id: warranty_attachment_id,
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            window.open(res, '_blank');
                        }
                    });
                });


                $('#shipping_locations').on('change', function () {

                    var success = confirm('Are you sure you want to change the Shipping Address?');
                    if (success == true) {


                        $('#switch_on_off').empty();
                        let address_value = $('#shipping_locations :selected').val();
                        //console.log(address_value);
                        if (address_value == '') {
                            address_value = -1;
                        }
                        let v = $('#shipping_locations').data('carrier');
                        //console.log(v)
                        //console.log($(this).data('carrier'));

                        $.ajax({
                            url: '/warrantyapi/change-shipping-address/' + address_value + '/' + {{$warranty->user_id}},
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                warranty_id: {{$warranty->id}},
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (result) {
                                //console.log(result)
                                var method = typeof result.carrier == 'undefined' ? 'UPS' : result.carrier;
                                var comment = typeof result.comment == 'undefined' ? '-' : result.comment;
                                let values = '<div>Shipping Name: <strong>' + result.shipping_name + '</strong></div>' +
                                    '<div>Address: <strong>' + (result.address) + '</strong></div>' +
                                    '<div>City: <strong>' + result.ci + '</strong></div>' +
                                    '<div>State: <strong>' + result.sn + '</strong></div>' +
                                    '<div>Country: <strong>' + result.co + '</strong></div>' +
                                    '<div>Zip: <strong>' + result.zip + '</strong></div>' +
                                    '<div>Phone: <strong>' + result.phone + '</strong></div>' +
                                    '<div>Method: <strong>' + method + '</strong></div>';
                                $('#switch_on_off').append(values)
                            }
                        });
                    } else {

                        return false;

                    }
                });


                $('#update-form').on('click', function () {


                    let part_id = $('#part').val();
                    if (part_id < 1) {
                        alert('Please select a Part');
                        return false;
                    }

                    let manufacturer_id = $(this).data('add-id');
                    let qty = $('#qty').val();

                    let table_counter = 0;
                    let last_counter = $('#part-table tr').last().attr('id');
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


                    var donotshipchecked = '';
                    var dns = 0;
                    var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
                    var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
                    var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');

                    if ($('#do-not-ship').is(':checked')) {

                        donotshipchecked = "checked";
                        dns = 1;
                    }
                    let user_id = <?= $warranty->user_id ?>;
                    $.ajax({
                        url: '/warrantyapi/add-part-warranty',
                        type: 'POST',
                        data: {
                            part_id: part_id,
                            user_id: user_id,
                            qty: qty,
                            dns: dns,
                            manufacturer_id: {{$part_manufacturer_id}},
                            warranty_id: {{$warranty->id}},
                            partpercentage: {{$partpercentage}},
                            total_labor: total_labor,
                            total_parts: total_parts,
                            total_shipping: total_shipping,


                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {
                            var newprice = (<?= $partpercentage ?> / 100) * result.price;

                            var nprice = parseFloat(newprice) + parseFloat(result.price);


                            let sub_price = '$' + (nprice).toFixed(2);
                            let sub_total = $('#qty').val() * parseFloat(nprice);
                            sub_total = '$' + sub_total.toFixed(2);

                            let imagename = result.image;
                            let image = "";
                            if (imagename) {
                                image = '<a id="show-image" data-item-id="' + result.id + '" title="' + result.part_description + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                            }

                            let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                '<td><a id="edit-item" href="javascript:;" data-item-id="' + result.warranty_parts_id + '" title="Edit"><i class="fas fa-edit"></i></a> &nbsp;</td>' +
                                /* '<a class="fid" title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this),' + result.warranty_parts_id + ',' + qty + ',' + table_counter + ',\'parts\')" id="part-table-delete" data-id=' + result.warranty_parts_id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +*/
                                '<td class="c">' + table_counter + '</td>' +
                                '<td class="result_id" style="display: none;">c_' + result.warranty_parts_id + '</td>' +
                                '<td class="image"> ' + image + '</td>' +
                                /* '<td class="created_by"> <?= \Illuminate\Support\Facades\Auth::user()->name ?></td>' +*/
                                '<td id="qty_' + table_counter + '" class="qty" data-value="' + qty + '">' + qty + '</td>' +
                                '<td id="do_not_ship" class="do_not_ship" ><input type="checkbox" id="donotship" ' + donotshipchecked + '></td>' +
                                '<td id="returned" class="returned" ><input type="checkbox" id="returned" disabled="disabled"></td>' +
                                '<td id="recieved" class="recieved" ><input type="checkbox" id="recieved" disabled="disabled"></td>' +
                                '<td class="mfg_part">' + result.mfg_part + '</td>' +
                                '<td class="desc">' + result.part_description + '</td>' +
                                '<td class="track_id"></td>' +
                                '<td align="right" class="price" id="price_c_' + result.warranty_parts_id + '">' + sub_price + '</td>' +
                                '<td class="uom">' + result.uom + '</td>' +
                                '<td align="right" class="sub" id="sub_' + table_counter + '">' + sub_total + '</td>' +
                                '<td class="shipping"></td>' +
                                '</tr>';

                            $('#part-table').append(html);

                            //Updating final price
                            $('#modal-qty').val(qty);
                            let price = parseFloat(nprice) * qty;
                            let final_price = parseFloat($('#total_parts').text().replace(/[$,]/g, '')) + parseFloat(price);

                            let final_total_price = parseFloat($('#total_claim').text().replace(/[$,]/g, '')) + parseFloat(price);
                            /*$('#total_parts').text('$' + final_price.toFixed(2));
                            $('#total_claim').text('$' + final_total_price.toFixed(2));*/

                            $('#total_parts').text(formatNumber(final_price));
                            $('#total_claim').text(formatNumber(final_total_price));

                            let partscount = $('#partscount').text().replace('(', '');

                            partscount = partscount.replace(')', '');


                            if (partscount == "") {

                                partscount = 0;
                            }

                            let partsc = parseInt(partscount) + parseInt(1);

                            $('#partscount').text('(' + partsc + ')');

                            $('#btn-show').css('display', 'block');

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

                $(document).on('click', "#custom-part", function () {

                    $(this).addClass('new-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#new-part-modal').modal(options);
                });

                $(document).on('click', "#edit-labor", function () {

                    $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#edit_labors').modal(options);
                });


                $(document).on('click', "#add_new_labor", function () {

                    $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#add_labors').modal(options);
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

                $('#add_labors').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')

                    $("#modal_group").val("");
                    $("#modal_labor_item").empty();
                    $("#modal_labor_item").val("");
                    $("#labor-comment").val("");
                    $("#modal_labor_hours").val("");
                    $("#modal_labor_flatfee").val("");
                })

                $('#edit_labors').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                    $("#edit_labors").trigger("reset");

                })

                $('#new-part-modal').on('hide.bs.modal', function () {
                    $('.new-item-trigger-clicked').removeClass('new-item-trigger-clicked')
                    $("#new-part-modal-form").trigger("reset");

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
                    var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
                    var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
                    var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');

                    $.ajax({
                        url: '/warrantyapi/add-shipping-cost',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'cost': shipping_cost,
                            'shipping_desc': shipping_desc,
                            'warranty_id': {{$warranty->id}},
                            'user_id': {{$warranty->user_id}},
                            'include_in_shipping': dns,
                            total_labor: total_labor,
                            total_parts: total_parts,
                            total_shipping: total_shipping,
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
                                /**'<td><!-- <a id="edit-shipping-cost" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> -->&nbsp;' +
                                 /*'<a class="fid" title="Delete" href="javascript:;" onclick="return deleteShippingCostRow($(this),'+result.cost+','+table_counter+')" id="shipping-cost-delet" data-id=' + result.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +*/
                                '<td></td>' +
                                '<td class="c">' + table_counter + '</td>' +
                                '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                                /*'<td class="created_by"> <?= \Illuminate\Support\Facades\Auth::user()->name ?></td>' +*/
                                '<td id="shipping_desc" class="shipping_desc" data-value="' + result + '">' + result.description + '</td>' +
                                '<td class="cost" id="cost_' + result.id + '">' + result.cost + '</td>' +
                                '<td id="include_in_total" class="do_not_ship" ><input type="checkbox" id="donotship" ' + include_in_total + ' disabled></td>' +
                                '</tr>';

                            $("#shipping-description").val('');
                            $("#shipping-cost").val(0);
                            $('#shipping-table').append(html);


                            let cost = parseFloat(result.cost);
                            let final_price = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) + parseFloat(cost);
                            let final_total_price = parseFloat($('#total_claim').text().replace(/[$,]/g, '')) + parseFloat(cost);
                            /*  $('#total_shipping').text('$' + final_price.toFixed(2));
                              $('#total_claim').text('$' + final_total_price.toFixed(2));*/

                            $('#total_shipping').text(formatNumber(final_price));
                            $('#total_claim').text(formatNumber(final_total_price));

                        }
                    });

                });

                $('#edit-modal').on('show.bs.modal', function (event) {

                    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");
                    var quantity = row.children(".qty").text();
                    var partid = row.children(".result_id").text();
                    var counter_id = row.children(".c").text();
                    var sub_total_count = row.children(".c").text();

                    // fill the data in the input fields
                    $("#modal-qty").val(quantity);
                    $("#part-id").val(partid);
                    $("#counter-id").val(counter_id);
                    $("#sub_total_hidden").val(sub_total_count);


                });

                $('#edit_labors').on('show.bs.modal', function () {
                    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");

                    // get the data
                    var labor_id = el.data('item-id');

                    var modal_edit_group = row.children(".group").text();
                    var labor_item = row.children(".labor_item").text();
                    var labor_comments = row.children(".labor_comments").text();
                    var labor_hours = row.children(".labor_hours").text();
                    var flat_fee = row.children(".flat_fee").text();
                    var labor_groupid = row.children(".labor_groupid").text();
                    var labor_laboritemid = row.children(".labor_laboritemid").text();
                    var warranty_id = row.children(".warranty_id").text();
                    var user_id = row.children(".user_id").text();

                    var labor_total = row.children(".labor_total").text();
                    var counter_id = row.children(".c").text();


                    if (labor_groupid) {
                        $.ajax({
                            url: '/warrantyapi/fetch-labor-items',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                group_name: labor_groupid,
                            },
                            success: function (result) {
                                // console.log(result);
                                $('#modal_edit_labor_item').html('<option value="">Select Labor Item description</option>');
                                $.each(result, function (key, value) {
                                    $("#modal_edit_labor_item").append('<option value="' + value
                                        .id + '">' + value.labor_item + '</option>');
                                });

                                $("#modal_edit_labor_item").val(labor_laboritemid)
                            }
                        });
                    }

                    // fill the data in the input fields
                    $("#modal_edit_group").val(labor_groupid);
                    // $("#modal_edit_labor_item").val(labor_item);
                    $("#labor-edit-comment").val(labor_comments);
                    $("#modal_edit_labor_hours").val(labor_hours);
                    $("#modal_edit_labor_flatfee").val(flat_fee);
                    $("#modal_counter_id").val(counter_id);


                    $('#labor-edit').on('click', function (e) {
                        e.preventDefault();
                        var groupid = $("#modal_edit_group option:selected").val();
                        var laboritemid = $("#modal_edit_labor_item option:selected").val();
                        var laborcomment = $("#labor-edit-comment").val();
                        var hourrate = $("#modal_edit_hour_rate").val();

                        var laborhours = $("#modal_edit_labor_hours").val();
                        var flatfee = $("#modal_edit_labor_flatfee").val();

                        var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
                        var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
                        var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');
                        var counter_id = $("#modal_counter_id").val();

                        if (groupid == "") {
                            alert('Please Select Group');
                            return false;
                        }
                        if (laboritemid == "") {
                            alert('Please Select Labor Item');
                            return false;
                        }

                        $.ajax({
                            url: '/warrantyapi/edit-labor-item',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'labor_id': labor_id,
                                'warranty_id': warranty_id,
                                'user_id': user_id,
                                'groupid': groupid,
                                'laboritemid': laboritemid,
                                'laborcomment': laborcomment,
                                'hourrate': hourrate,
                                'laborhours': laborhours,
                                'flatfee': flatfee,
                                total_labor: total_labor,
                                total_parts: total_parts,
                                total_shipping: total_shipping,

                            },
                            success: function (result) {

                                $('#labor-table #tr_' + counter_id).html('' +
                                    '<td><a id="edit-labor" href="javascript:;" data-item-id="' + laboritemid + '" title="Edit"><i class="fas fa-edit"></i></a>' +
                                    '<a title="Delete" href="javascript:;" onclick="return deleteLaborRow($(this),' + result.id + ',' + counter_id + ')" id="attachment-delete"> <i class="fas fa-trash" style="color: #d52a1a"></i> </a></td>' +
                                    '<td class="c">' + counter_id + '</td>' +
                                    '<td style="display: none;" class="result_id">' + labor_id + '</td>' +
                                    /* '<td class="created_by">' + result.name + '</td>' +*/
                                    '<td class="group">' + result.group + '</td>' +
                                    '<td class="labor_item">' + result.labor_item + '</td>' +
                                    '<td class="labor_comments">' + result.comments + '</td>' +
                                    '<td class="labor_hours">' + result.laborhours + '</td>' +
                                    '<td class="labor_rate"><span class="text-right">$' + result.hourrate + '</span></td>' +
                                    '<td class="labor_total" id="labor_total"><span class="text-right">$' + result.flatfee + '</span></td>' +
                                    '<td class="flat_fee" style="display: none;">' + result.flatfee + '</td>' +
                                    '<td class="labor_groupid" style="display: none;">' + result.groupid + '</td>' +
                                    '<td class="labor_laboritemid" style="display: none;">' + result.laboritemid + '</td>' +
                                    '<td class="warranty_id" style="display: none;">' + result.warranty_id + '</td>' +
                                    '<td class="user_id" style="display: none;">' + result.user_id + '</td>'
                                );

                                let price = "";

                                // if (result.flatfee) {
                                //
                                //     price = result.flatfee;
                                //     let final_price = parseFloat($('#total_labor').text().replace(/[$,]/g, '')) + parseFloat(price) - parseFloat(labor_total.replace(/[$,]/g, ''));
                                //
                                //     let final_total_price = parseFloat($('#total_claim').text().replace(/[$,]/g, '')) + parseFloat(price) - parseFloat(labor_total.replace(/[$,]/g, ''));
                                //     $('#labor_total').text('$' + final_price.toFixed(2));
                                //     $('#total_claim').text('$' + final_total_price.toFixed(2));
                                //
                                //
                                // } else {
                                //
                                //     price = result.sub_total;
                                //     let final_price = parseFloat($('#total_labor').text().replace(/[$,]/g, '')) + parseFloat(price) - parseFloat(labor_total.replace(/[$,]/g, ''));
                                //
                                //     let final_total_price = parseFloat($('#total_claim').text().replace(/[$,]/g, '')) + parseFloat(price) - parseFloat(labor_total.replace(/[$,]/g, ''));
                                //     $('#total_labor').text('$' + final_price.toFixed(2));
                                //     $('#total_claim').text('$' + final_total_price.toFixed(2));
                                //
                                // }

                                //location.reload();
                                //alert('Labor Item Edited');


                                event.preventDefault();

                            }
                        });

                    });


                });

                // on modal hide
                $('#edit-modal').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                    $("#edit-form").trigger("reset");
                })

                $('#new-submit').on('click', function () {

                    var quanity_value = $("#modal-part-qty").val();
                    var part_desc = $("#modal-part-desc").val();
                //   var unit_price = $("#modal-input-unit_price-new").val();
                    var unit_price = 1;
                    var comments = $("#modal-input-mfg-comment-new").val();

                    if (part_desc == "") {
                        alert('Part Description cannot be empty');
                        $("#modal-part-desc").focus();
                        return false;
                    }

                    if (quanity_value < 1) {
                        alert('Please enter quantity value greater than or equals to Zero(0)');
                        $("#modal-part-qty").focus();
                        return false;
                    }


                    if (unit_price < 1 && unit_price == 0) {
                        alert('Please enter quantity value greater than Zero(0)');
                        $("#modal-input-unit_price-new").focus();
                        return false;
                    }

                    let table_counter = 0;
                    let last_counter = $('#part-table tr').last().attr('id');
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

                    var donotshipchecked = '';
                    var dns = 0;
                    var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
                    var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
                    var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');

                    var total_claim = $('#total_claim').text().replace(/[$,]/g, '');
                    if ($('#do-not-ship').is(':checked')) {

                        donotshipchecked = "checked";
                        dns = 1;
                    }

                    $.ajax({
                        url: '/warrantyapi/add-new-custom-part',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            warranty_id: {{$warranty->id}},
                            manufacturer_id: {{$part_manufacturer_id}},
                            user_id: {{$warranty->user_id}},
                            part_desc: part_desc,
                            quanity_value: quanity_value,
                            dns: 0,
                            unit_price: unit_price,
                            comments: comments,
                            total_claim: total_claim,
                            total_labor: total_labor,
                            total_parts: total_parts,
                            total_shipping: total_shipping,

                        },
                        success: function (result) {

                            var pid = "c_" + result.id;

                            console.log(pid);

                            let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                '<td><a id="edit-item" href="javascript:;" data-item-id="' + pid + '" title="Edit"><i class="fas fa-edit"></i></a> &nbsp;' +
                                '<a class="fid" title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this),' + result.unit_price + ',' + result.quantity + ',' + table_counter + ',\'custom_parts\')" id="part-table-delete" data-id=' + pid + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                                '<td class="c">' + table_counter + '</td>' +
                                '<td class="result_id" style="display: none;">' + pid + '</td>' +
                                '<td class="image"></td>' +
                                /* '<td class="created_by">'+ result.name +'</td>' +*/
                                '<td id="qty_' + table_counter + '" class="qty" data-value="' + result.quantity + '">' + result.quantity + '</td>' +
                                '<td id="do_not_ship" class="do_not_ship" ><input type="checkbox" id="donotship" ' + donotshipchecked + '></td>' +
                                '<td id="returned" class="returned" ><input type="checkbox" id="returned" disabled="disabled"></td>' +
                                '<td id="recieved" class="recieved" ><input type="checkbox" id="recieved" disabled="disabled"></td>' +
                                '<td class="mfg_part"></td>' +
                                '<td class="desc">' + result.part_description + '</td>' +
                                '<td class="track_id"></td>' +
                                '<td align="right" class="price" id="price_' + pid + '">' + formatNumber(result.unit_price) + '</td>' +
                                '<td class="uom"></td>' +
                                '<td align="right" class="sub" id="sub_' + table_counter + '">' + formatNumber(result.sub_total) + '</td>' +
                                '<td class="shipping"></td>' +
                                '</tr>';

                            $('#part-table').append(html);

                            var price = result.sub_total;

                            let final_price = parseFloat($('#total_parts').text().replace(/[$,]/g, '')) + parseFloat(price);

                            let final_total_price = parseFloat($('#total_claim').text().replace(/[$,]/g, '')) + parseFloat(price);
                            /*  $('#total_parts').text('$' + final_price.toFixed(2));
                              $('#total_claim').text('$' + final_total_price.toFixed(2));*/


                            $('#total_parts').text(formatNumber(final_price));
                            $('#total_claim').text(formatNumber(final_total_price));

                            let partscount = $('#partscount').text().replace('(', '');

                            partscount = partscount.replace(')', '');


                            if (partscount == "") {

                                partscount = 0;
                            }

                            let partsc = parseInt(partscount) + parseInt(1);

                            $('#partscount').text('(' + partsc + ')');

                            $('#btn-show').css('display', 'block');


                        }
                    });


                });


                $('#edit-submit').on('click', function () {

                    var quanity_value = $("#modal-qty").val();
                    if (quanity_value < 1) {
                        alert('Please enter value greater than or equals to Zero(0)');
                        return false;
                    }

                    var old_quantity = $("#part-old-qty").val();
                    var part_id = $("#part-id").val();
                    var counter_id = $("#counter-id").val();

                    $("#qty_" + counter_id).html(quanity_value);

                    let data = [];

                    var sub_total_count = $("#sub_total_hidden").val();
                    let final_amount = "0";
                    let sub_price = "0";

                    $('#part-table tr').each(function (index) {


                        var qty = $(this).find('.qty').text();

                        if (qty != "") {

                            var price = ($(this).find('.price').text().replace(/[$,]/g, ''));

                            var p = parseFloat(price) * parseInt(qty);

                            final_amount = parseFloat(final_amount) + parseFloat(p);

                        }
                    });

                    var price_sub = $("#price_" + part_id).text().replace(/[$,]/g, '');

                    sub_price = parseFloat(price_sub) * parseInt(quanity_value);
                    sub_price = parseFloat(sub_price).toFixed(2);
                    $("#sub_" + sub_total_count).html('$' + sub_price);

                    $('#total_parts').text('$' + final_amount.toFixed(2));

                    var total_final_claim = parseFloat($('#total_labor').text().replace(/[$,]/g, '')) + parseFloat($('#total_parts').text().replace(/[$,]/g, '')) + parseFloat($('#total_shipping').text().replace(/[$,]/g, ''));

                    // $('#total_claim').text('$' + total_final_claim.toFixed(2));

                    $('#total_claim').text(formatNumber(total_final_claim));

                    var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
                    var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
                    var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');
                    var partType = $('#type_' + part_id).text();
                    $.ajax({
                        url: '/warrantyapi/edit-parts',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'quantity': quanity_value,
                            'part_id': part_id,
                            'warranty_id': {{$warranty->id}},
                            'user_id': {{$warranty->user_id}},
                            'partpercentage': {{$partpercentage}},
                            total_labor: total_labor,
                            total_parts: total_parts,
                            total_shipping: total_shipping,
                            type: partType,
                        },
                        success: function (result) {
                            console.log(result)
                        }
                    });


                });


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

                            var datespl = result.created_at.split(" ");
                            dteSplit = datespl[0].split("-");
                            // dteSplit = datespl.split("-");
                            yr = dteSplit[0]; //special yr format, take last 2 digits
                            month = dteSplit[1];
                            day = dteSplit[2];

                            finalDate = month + "/" + day + "/" + yr;

                            let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                '<td><!-- <a id="edit-notes" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> --> &nbsp;' +
                                '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteNotesRow($(this), ' + table_counter + ')" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                                '<td class="c">' + table_counter + '</td>' +
                                '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                                '<td class="created_date">' + finalDate + '</td>' +
                                '<td class="created_by">' + result.name + '</td>' +
                                '<td id="notes_desc" class="notes_desc preserveLines" data-value="' + result + '">' + result.notes + '</td>' +
                                '</tr>';

                            $('#notes-table').append(html);
                            $("#note-description").val('');

                            let partscount = $('#notescount').text().replace('(', '');

                            partscount = partscount.replace(')', '');

                            let partsc = parseInt(partscount) + parseInt(1);

                            $('#notescount').text('(' + partsc + ')');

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


                $('#labor-submit').on('click', function () {

                    var groupid = $("#modal_group option:selected").val();
                    var laboritemid = $("#modal_labor_item option:selected").val();
                    var laborcomment = $("#labor-comment").val();
                    var hourrate = $("#modal_hour_rate").val();

                    var laborhours = $("#modal_labor_hours").val();
                    var flatfee = $("#modal_labor_flatfee").val();

                    if (groupid == "") {
                        alert('Please Select Group');
                        return false;
                    }
                    if (laboritemid == "") {
                        alert('Please Select Labor Item');
                        return false;
                    }

                    var total_labor = $('#total_labor').text().replace(/[$,]/g, '');
                    var total_parts = $('#total_parts').text().replace(/[$,]/g, '');
                    var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');
                    $.ajax({
                        url: '/warrantyapi/add-new-labor',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'warranty_id': {{$warranty->id}},
                            'user_id': {{$warranty->user_id}},
                            'groupid': groupid,
                            'laboritemid': laboritemid,
                            'laborcomment': laborcomment,
                            'hourrate': hourrate,
                            'laborhours': laborhours,
                            'flatfee': flatfee,
                            total_labor: total_labor,
                            total_parts: total_parts,
                            total_shipping: total_shipping,

                        },
                        success: function (result) {


                            let table_counter = 0;
                            let last_counter = $('#labor-table tr').last().attr('id');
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

                            let price = "";


                            if (result.flatfee) {

                                price = result.flatfee;
                                let final_price = parseFloat($('#total_labor').text().replace(/[$,]/g, '')) + parseFloat(price);

                                let final_total_price = parseFloat($('#total_claim').text().replace(/[$,]/g, '')) + parseFloat(price);
                                /*   $('#total_labor').text('$' + final_price.toFixed(2));
                                   $('#total_claim').text('$' + final_total_price.toFixed(2));*/

                                $('#total_claim').text(formatNumber(final_total_price));
                                $('#total_labor').text(formatNumber(final_price));

                            } else {

                                price = result.sub_total;
                                let final_price = parseFloat($('#total_labor').text().replace(/[$,]/g, '')) + parseFloat(price);

                                let final_total_price = parseFloat($('#total_claim').text().replace(/[$,]/g, '')) + parseFloat(price);
                                /*$('#total_labor').text('$' + final_price.toFixed(2));
                                $('#total_claim').text('$' + final_total_price.toFixed(2));*/

                                $('#total_claim').text(formatNumber(final_total_price));
                                $('#total_labor').text(formatNumber(final_price));

                            }

                            if (result.comments == null) {

                                result.comments = '';
                            }

                            let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                '<td> <a id="edit-labor" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a>  &nbsp;' +
                                '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteLaborRow($(this),' + result.id + ',' + table_counter + ')" id="labor-delet" data-id=' + result.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                                '<td class="c">' + table_counter + '</td>' +
                                '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                                /*  '<td class="created_by">' + result.name + '</td>' +*/
                                '<td class="group">' + result.group + '</td>' +
                                '<td class="labor_item">' + result.labor_item + '</td>' +
                                '<td id="labor_comments" class="labor_comments" data-value="' + result + '">' + result.comments + '</td>' +
                                '<td class="labor_hours">' + result.laborhours + '</td>' +
                                '<td class="labor_rate" style="text-align: right">$' + result.hourrate + '</td>' +
                                '<td class="labor_total" style="text-align: right">$' + price + '</td>' +
                                '<td class="flat_fee" style="display: none;">' + result.flatfee + '</td>' +
                                '<td class="labor_groupid" style="display: none;">' + result.groupid + '</td>' +
                                '<td class="labor_laboritemid" style="display: none;">' + result.laboritemid + '</td>' +
                                '<td class="warranty_id" style="display: none;">' + result.warranty_id + '</td>' +
                                '<td class="user_id" style="display: none;">' + result.user_id + '</td>' +
                                '</tr>';

                            $("#modal_group").val("");
                            $("#modal_labor_item").val("");
                            $("#labor-comment").val("");
                            $("#modal_labor_hours").val("");
                            $("#modal_labor_flatfee").val("");

                            let partscount = $('#laborcount').text().replace('(', '');

                            partscount = partscount.replace(')', '');


                            if (partscount == "") {

                                partscount = 0;
                            }

                            let partsc = parseInt(partscount) + parseInt(1);

                            $('#laborcount').text('(' + partsc + ')');
                            $('#labor-table').append(html);

                        }
                    });

                });


                //Get Labour Item
                $('#modal_group').on('change', function () {
                    let groupname = this.value;
                    let manufacture_id = '';
                    if (groupname == "all") {
                        manufacture_id = {{$boat_manufacturer_id}};
                    }
                    $("#modal_labor_item").html('');
                    $.ajax({
                        url: '/warrantyapi/fetch-labor-items',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            group_name: groupname,
                            manufacture_id, manufacture_id
                        },
                        success: function (result) {
                            // console.log(result);
                            $('#modal_labor_item').html('<option value="">Select Labor Item description</option>');
                            $.each(result, function (key, value) {
                                $("#modal_labor_item").append('<option value="' + value
                                    .id + '">' + value.labor_item + '</option>');
                            });
                        }
                    });
                });

                /*  $('#modal_labor_item').on('change', function () {
                      let labor_item_id = this.value;
                      $("#modal_labor_hours").val('');
                      $.ajax({
                          url: '/warrantyapi/fetch-labor-hours',
                          type: 'POST',
                          dataType: 'json',
                          headers: {
                              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          },
                          data: {
                              labor_item_id: labor_item_id,
                          },
                          success: function (result) {
                              //console.log(result);
                              let hours = result.hours;
                              let flatfee = result.flatfee;

                              if (hours != "") {
                                  $('#modal_labor_hours').val(hours);
                              }
                              if (flatfee != "") {
                                  $('#modal_labor_hours').val('');
                                  $('#modal_labor_flatfee').val(flatfee);

                              }
                          }
                      });
                  });*/

                $('#modal_edit_group').on('change', function () {
                    let groupname = this.value;
                    let manufacture_id = '';
                    if (groupname == "all") {
                        manufacture_id = {{$boat_manufacturer_id}};
                    }
                    $("#modal_edit_labor_item").html('');
                    $.ajax({
                        url: '/warrantyapi/fetch-labor-items',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            group_name: groupname,
                            manufacture_id, manufacture_id
                        },
                        success: function (result) {
                            // console.log(result);
                            $('#modal_edit_labor_item').html('<option value="">Select Labor Item description</option>');
                            $.each(result, function (key, value) {
                                $("#modal_edit_labor_item").append('<option value="' + value
                                    .id + '">' + value.labor_item + '</option>');
                            });
                        }
                    });
                });

                /*  $('#modal_edit_labor_item').on('change', function () {
                      let labor_item_id = this.value;
                      $("#modal_edit_labor_hours").val('');
                      $.ajax({
                          url: '/warrantyapi/fetch-labor-hours',
                          type: 'POST',
                          dataType: 'json',
                          headers: {
                              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          },
                          data: {
                              labor_item_id: labor_item_id,
                          },
                          success: function (result) {
                              //console.log(result);
                              let hours = result.hours;
                              let flatfee = result.flatfee;

                              if (hours != "") {
                                  $('#modal_edit_labor_hours').val(hours);
                              }
                              if (flatfee != "") {
                                  $('#modal_edit_labor_hours').val('');
                                  $('#modal_edit_labor_flatfee').val(flatfee);

                              }
                          }
                      });
                  });*/


                $('#show-image-modal').on('hide.bs.modal', function () {
                    $('.show-image-trigger-clicked').removeClass('show-image-trigger-clicked')
                    //  $("#modelformoptions").trigger("reset");
                    $('#attachmentimage').html('');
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

            $('#cancel').on('click', function () {
                //location.reload();
                location.href = '/warrantyclaims';
            });

        });
        function formatNumber(num) {
            return '$' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

    </script>
    @endpush
@endsection
