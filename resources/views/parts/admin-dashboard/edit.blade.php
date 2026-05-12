@extends('layouts.app')
@section('title', 'Admin Edit '.($orgsettings->part ?? 'Part').' Order')
@section('content')
<style>
    .is-invalid {
        border-color: #dc3545 !important;
    }
    .is-valid {
        border-color: #28a745 !important;
    }
    #ship_option_error{
        font-weight:600;
        background:#fff3f3;
        padding:6px 10px;
        border-left:4px solid red;
    }
</style>
@php
    $userTz = auth()->user()->timezone ?? config('app.timezone');
@endphp
    <div class="container edit-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">

                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ (old('tabpart') ?? session('tabpart')) == 'home-tab' ? 'active' : '' }}"
                           id="home-tab" data-toggle="tab" data-tab-group="tabpart" href="#home" role="tab"
                           aria-controls="home" aria-selected="true">Edit {{ $orgsettings->part ?? 'Part' }} Order : PO{{$orders[0]->order_id}}
                            : <span
                                id="usereditredirect">{{$orders[0]->name}}</span> {{$orders[0]->mfg_order}} {{$orders[0]->year}} {{$orders[0]->model}}
                            {{ $orders[0]->dc_order == null ? '' : ' : '.$orders[0]->dc_order }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ (old('tabpart') ?? session('tabpart')) == 'profile-tab' ? 'active' : '' }}"
                           id="profile-tab" data-toggle="tab" data-tab-group="tabpart" href="#profile" role="tab"
                           aria-controls="profile" aria-selected="false">Invoice</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ (old('tabpart') ?? session('tabpart')) == 'history-tab' ? 'active' : '' }}"
                           id="history-tab" data-toggle="tab" data-tab-group="tabpart" href="#history" role="tab"
                           aria-controls="history" aria-selected="false">History</a>
                    </li>
                    <!--                    <li class="nav-item">
                        <a class="nav-link {{ !empty(old('tabpart')) && old('tabpart') == 'partnotes-tab' ? 'active' : '' }}"
                           id="partnotes-tab" data-toggle="tab" href="#partnotes" role="tab"
                           aria-controls="partnotes" aria-selected="false">Part Notes</a>
                    </li>-->
                    <li class="nav-item">
                        <a class="nav-link {{ (old('tabpart') ?? session('tabpart')) == 'xero-tab' ? 'active' : '' }}"
                           id="xero-tab" data-toggle="tab" data-tab-group="tabpart" href="#xero" role="tab"
                           aria-controls="xero" aria-selected="false">Xero</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ (old('tabpart') ?? session('tabpart')) == 'adminnotes-tab' ? 'active' : '' }}"
                           id="adminnotes-tab" data-toggle="tab" data-tab-group="tabpart" href="#adminnotes" role="tab"
                           aria-controls="adminnotes" aria-selected="false">Admin
                            Notes <?php echo "<span id='adminnotescount'>(" . count(@$adminnotes) . ")</span>"; ?></a>
                    </li>


                    <li class="nav-item back">
                        <button class="btn btn-primary back_button btn-main black-btn" onclick="history.go(-1);">Back
                        </button>
                    </li>
                </ul>

            </div>

            <div class="card-body" id="part-order-inner">
                <button class="scroll1" onclick="tobottom()"><i class="fa fa-angle-down"></i></button>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade {{ (old('tabpart') ?? session('tabpart')) == 'home-tab' ? 'show active' : '' }}"
                         id="home" role="tabpanel" aria-labelledby="home-tab">

                        <div class="card-body">

                            @foreach($orders as $order)
                                {!! Form::model($order, ['route' => ['part-admin-dashboard.update', $order->order_id], 'method'=>'PATCH','id'=>'editorder'],array('class' => 'form-inline')) !!}
                                <div class='col-sm-12 row'>
                                    <div class='col-sm-4'>
                                        <div class="form-group">
                                            <label for="name"><strong>Status</strong></label>
                                            <select name="mfg_status"
                                                    class="form-control"
                                                    id="sel1"
                                                    required>

                                                <option value="">Select Status</option>

                                                @foreach($partsStatuses as $label)
                                                    <option value="{{ $label }}"
                                                            @if($order->mfg_status === $label) selected @endif>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach

                                            </select>

                                        </div>
                                    </div>
                                    <div class='col-sm-4'>
                                        <div class="form-group">
                                            <label for="name"><strong>Mfg</strong></label>
                                            <select name="filter_mfg" id="filter_mfg" class="form-control" required
                                                    disabled>
                                                <option value="">Select Manufacturer</option>
                                                @foreach ($manufacturer as $key => $boat)
                                                    <option value="{{$boat->name}}"
                                                            @if($order->manufacturer_name === $boat->name)  selected @endif >
                                                        {{$boat->name}}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class='col-sm-4'>

                                        <div class="form-group">
                                            <label for="name"><strong>Description</strong></label>
                                            {!! Form::text('description', null, array('placeholder' => 'Description','class' => 'form-control', 'id' => 'description')) !!}


                                        </div>

                                    </div>
                                </div>
                                <div class='col-sm-12 row'>

                                    <div class='col-sm-4'>
                                        <div class="form-group">
                                            <label for="name"><strong>Year</strong></label>
                                            {{--{!! Form::text('year', null, array('placeholder' => 'Year','class' => 'form-control', 'id' => 'year' ,'disabled')) !!}--}}
                                            <input type="hidden" disabled name="year_idnew" id="year_idnew"
                                                   value="{{$year_model['year_id']}}">

                                            <input type="text" class="form-control" disabled name="year_name"
                                                   id="year_name" value="{{$year_model['year_name']}}">
                                        </div>
                                    </div>
                                    <div class='col-sm-4'>
                                        <div class="form-group">
                                            <label for="name"><strong>Model</strong></label>
                                            {{-- {!! Form::text('modal', null, array('placeholder' => 'Model','class' => 'form-control', 'id' => 'model' ,'disabled')) !!}--}}
                                            <input type="text" class="form-control" disabled name="model_name"
                                                   id="model_name" value="{{$year_model['model_name']}}">
                                            <input type="hidden" disabled name="model_idnew" id="model_idnew"
                                                   value="{{$year_model['model_id']}}">
                                        </div>
                                    </div>

                                    <div class='col-sm-4'>
                                        <div class="form-group">
                                            <label for="name"><strong>Product</strong></label>
                                            {!! Form::text('product', null, array('placeholder' => 'Product','class' => 'form-control', 'id' => 'mfg' ,'disabled')) !!}
                                        </div>
                                    </div>
                                </div>

                                <div class='col-sm-12 row'>

                                    <div class='col-sm-4'>
                                        <div class="form-group position-relative">
                                            <label for="name"><strong>Unique ID</strong></label>

                                            {!! Form::text(
                                                'unique_id',
                                                null,
                                                [
                                                    'placeholder' => 'Unique ID',
                                                    'class' => 'form-control pr-5',
                                                    'id' => 'unique_id',
                                                    'disabled'
                                                ]
                                            ) !!}

                                            @if(!empty($orders[0]->unique_id))
                                                <a href="javascript:void(0)" class="copy-row copy-input-icon">
                                                    <i class="fas fa-copy"></i>
                                                    <span class="copy-tooltip">Copied!</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    <div class='col-sm-4'>
                                        <div class="form-group position-relative">
                                            <label for="name"><strong>OEM Unique ID</strong></label>

                                            {!! Form::text(
                                                'oem_unique_id',
                                                null,
                                                [
                                                    'placeholder' => 'OEM Unique ID',
                                                    'class' => 'form-control pr-5',
                                                    'id' => 'oem_unique_id'
                                                ]
                                            ) !!}

                                            @if(!empty($orders[0]->oem_unique_id))
                                                <a href="javascript:void(0)" class="copy-row copy-input-icon">
                                                    <i class="fas fa-copy"></i>
                                                    <span class="copy-tooltip">Copied!</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>


                                    <div class='col-sm-4'>
                                        <div class="form-group">
                                            <label for="name"><strong>Total Amount($)</strong></label>
                                            {{--{!! Form::text('total', null, array('placeholder' => 'Total Amount','class' => 'form-control', 'id' => 'total' ,'disabled')) !!}--}}
                                            <input
                                                value="{{ is_numeric(str_replace(',', '', $orders[0]->total)) ? number_format((float)str_replace(',', '', $orders[0]->total), 2, '.', '') : '00' }}"
                                                type="number" class="form-control"
                                                id="total"
                                                readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class='col-sm-12 row'>

                                    <div class='col-sm-4'>
                                        <div class="form-group">
                                            <label for="name"><strong>Balance($)</strong></label>
                                            {{--{!! Form::text('fulfilled', null, array('placeholder' => 'Fullfilled','class' => 'form-control', 'id' => 'fulfilled')) !!}--}}

                                            <input
                                                value="{{ is_numeric(str_replace(',', '', $balance_amount)) ? number_format((float)str_replace(',', '', $balance_amount), 2, '.', '') : '00' }}"
                                                type="number" class="form-control"
                                                id="read_only_balance"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class='col-sm-4'>
                                        <div class="form-group">
                                            <label for="name"><strong>First Submitted</strong></label>
                                            {{-- {!! Form::text('first_submitted', null, array('placeholder' => 'First Submitted','class' => 'form-control', 'id' => 'first_submitted','disabled')) !!}--}}
                                            <div class='input-group date' id="first_submitted">
                                                    <?php
                                                    $userTz = auth()->user()->timezone ?? config('app.timezone');

                                                    $first_submitted = \Carbon\Carbon::parse($order->first_submitted, 'UTC')
                                                                               ->setTimezone($userTz)
                                                                               ->format('Y-m-d H:i:s');

                                                    $last_submitted = \Carbon\Carbon::parse($order->last_submitted, 'UTC')
                                                                               ->setTimezone($userTz)
                                                                               ->format('Y-m-d H:i:s');
                                                    ?>
                                                <input type="text" class="form-control" disabled value="<?php echo $first_submitted; ?>" />

                                                <span class="input-group-addon"><span
                                                        class="glyphicon glyphicon-calendar"
                                                        id='planned_pre_prod'></span></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class='col-sm-4'>
                                        <div class="form-group">
                                            <label for="name"><strong>Last Submitted</strong></label>
                                            <div class='input-group date' id="last_submitted">
                                                <input type='date' name="last_submitted" id='last_submitted'
                                                       class="form-control"
                                                       value="<?php echo $last_submitted; ?>" disabled/>
                                                <span class="input-group-addon"><span
                                                        class="glyphicon glyphicon-calendar"
                                                        id='planned_pre_prod'></span></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-12 row">
                                        <?php //dd($orders); ?>
                                    <div class="col-sm-4">
                                        <div class="form-group position-relative">
                                            <label for="mfg_order"><strong>Mfg's Order #</strong></label>

                                            <input class="form-control form-control-sm pr-5"
                                                   type="text"
                                                   name="mfg_order"
                                                   id="mfg_order"
                                                   value="{{ $orders[0]->mfg_order }}">

                                            @if(!empty($orders[0]->mfg_order))
                                                <a href="javascript:void(0)" class="copy-row copy-input-icon">
                                                    <i class="fas fa-copy"></i>
                                                    <span class="copy-tooltip">Copied!</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-group position-relative">
                                            <label for="dc_order_id"><strong>DC Order ID</strong></label>

                                            <input class="form-control form-control-sm pr-5"
                                                   type="text"
                                                   id="dc_order"
                                                   name="dc_order"
                                                   value="{{ $orders[0]->dc_order }}">

                                            @if(!empty($orders[0]->dc_order))
                                                <a href="javascript:void(0)" class="copy-row copy-input-icon">
                                                    <i class="fas fa-copy"></i>
                                                    <span class="copy-tooltip">Copied!</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>


                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <b>Send Email</b> <br><input type="checkbox" value="1"
                                                                         name="statusupdateemail" id="statusupdateemail"
                                                                         checked="">
                                        </div>

                                    </div>
                                </div>

                            @endforeach

                            <div class="col-sm-12">
                                <div class="row part-order-main">

                                    <div class="col-md-6">
                                        <h6>Manufacturer Details</h6>
                                        <div>Manufacturer: <strong>{{ $orders[0]->manufacturer_name }}</strong></div>
                                        <div>Product({{ getProductName() }} SN): <strong>{{ $orders[0]->unique_id }}</strong></div>
                                        <div>Product(Model):
                                            <strong>{{ $orders[0]->year.' '.$orders[0]->manufacturer_name.' '. $orders[0]->model }}</strong>
                                        </div>
                                        <div>Dealer's Order #: <input class="" type="text" placeholder="Dealer's Order"
                                                                      id="dir_order" name="dir_order"
                                                                      value="{{$orders[0]->dir_order}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Order Details</h6>
                                        <div>First Submitted:
                                            <strong>{{ $first_submitted }}</strong>
                                        </div>
                                        <div>Last Submitted:
                                            <strong>{{ $last_submitted }}</strong>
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


                                        <div>Total Shiping: <strong><span id="total_shipping">
                                                ${{ number_format((float)$total_shipping_cost, 2, '.', ',') }}
                                            </span></strong></div>

                                        <div>Total Discount: <strong><span id="total_discount">  ${{ number_format((float)$total_discount, 2, '.', ',') }}</span></strong></div>
                                        <div>Total Cost: <strong><span id="total_cost">
                                                ${{ number_format(((float)$total_parts + (float)$total_shipping_cost), 2, '.', ',') }}
                                            </span></strong></div>
                                        {{--<div>Total fulfilled dealer price: $<span id="tfdp">0.00</span></div>--}}

                                        <div>Total Retail Parts: <strong><span id="total_retail_parts">
                                                ${{ number_format((float)$totalretailparts, 2, '.', ',') }}
                                            </span></strong></div>
                                    </div>

                                </div>


                            </div>

                                <div class="col-sm-12 row mt-3">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label><strong>Shipping Preference <span style="color:red">*</span></strong></label><br>

                                            <label class="mr-3">
                                                <input type="radio" name="ship_option" value="together"
                                                    {{ @$orders[0]->ship_option == 'together' ? 'checked' : '' }}>
                                                Ship all parts together
                                            </label>

                                            <label>
                                                <input type="radio" name="ship_option" value="backorder"
                                                    {{ @$orders[0]->ship_option == 'backorder' ? 'checked' : '' }}>
                                                Ship parts in stock now and accept backorders
                                            </label>

                                            <div id="ship_option_error" style="color:red; display:none; margin-top:5px;">
                                                You must select 'Ship Parts Together' or 'Ship parts in stock now and accept backorders' on the Parts tab
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <div class="col-sm-12 ">
                                <button name="redirect" type="submit" class="btn green-btn" id="update-form1"
                                        value="on">Save
                                </button>
                                <button name="redirect" type="submit" class="btn green-btn" value="off">Save and Close
                                </button>
                                <button name="redirect" type="submit" class="btn btn-secondary red-btn" id="cancel"
                                        value="cancel">Cancel
                                </button>
                                <button name="tracking_id" id="tracking_id" type="button" class="btn green-btn"
                                        value="off">Add Tracking
                                </button>

                            </div>

                            </form>

                        </div>
                        <br/>

                        <ul class="nav nav-tabs" id="myTab2" role="tablist">

                            <li class="nav-item">
                                <a class="nav-link {{ (old('subtabpart_home') ?? session('subtabpart_home')) == 'partsinner-tab' ? 'active' : '' }}"
                                   id="partsinner-tab" data-toggle="tab" data-tab-group="subtabpart_home"
                                   href="#partsinner" role="tab"
                                   aria-controls="partsinner"
                                   aria-selected="false">Parts <?php if (@$partOption || @$customparts) {
                                        $tparts = count(@$partOption) + count(@$customparts);
                                        echo "<span id='partscount'>(" . $tparts . ")</span>";
                                    } ?></a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ (old('subtabpart_home') ?? session('subtabpart_home')) == 'notes-tab' ? 'active' : '' }}"
                                   id="notes-tab" data-toggle="tab" data-tab-group="subtabpart_home" href="#notes"
                                   role="tab"
                                   aria-controls="notes" aria-selected="false">Notes <?php if (@$notes) {
                                        $ncount = count(@$notes);
                                        echo "<span id='notescount'>(" . $ncount . ")</span>";
                                    } ?></a>
                            </li>


                            <li class="nav-item">
                                <a class="nav-link {{ (old('subtabpart_home') ?? session('subtabpart_home')) == 'shipping-tab' ? 'active' : '' }}"
                                   id="shipping-tab" data-toggle="tab" data-tab-group="subtabpart_home" href="#shipping"
                                   role="tab"
                                   aria-controls="shipping" aria-selected="false">Shipping <?php if (@$shipping_costs) {
                                        $scount = count(@$shipping_costs);
                                        echo "<span id='shipcount'>(" . $scount . ")</span>";
                                    } ?></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ (old('subtabpart_home') ?? session('subtabpart_home')) == 'attachment-tab' ? 'active' : '' }}"
                                   id="attachment-tab" data-toggle="tab" data-tab-group="subtabpart_home"
                                   href="#attachment" role="tab"
                                   aria-controls="attachment"
                                   aria-selected="false">Attachments <?php if (@$attachments) {
                                        $acount = count(@$attachments);
                                        echo "<span id='attachmentcount'>(" . $acount . ")</span>";
                                    } ?></a>
                            </li>

                        </ul>
                        <div class="tab-content" id="myTabContent2">
                            <div
                                class="tab-pane {{ (old('subtabpart_home') ?? session('subtabpart_home')) == 'partsinner-tab' ? 'active' : '' }}"
                                id="partsinner" role="tabpanel" aria-labelledby="partsinner-tab">
                                <div class="card-body">


                                    <div class="col-sm-12">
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

                                                    <select id="model_id" class="form-control" name="">Select
                                                        Model</select>
                                                    {{-- <input type="text" class="form-control" disabled name="model_name" id="model_name"
                                                            value="{{$year_model['model_name']}}">
                                                     <input type="hidden" disabled name="model_id" id="model_id"
                                                            value="{{$year_model['model_id']}}">--}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group" id="part-select">
                                            <strong>Part</strong>
                                            <?php //dd($parts); ?>
                                            <select id="part" class="form-control" name="part" required>
                                                {{--   <option value="" disabled selected value>Select Part</option>
                                                   @foreach ($parts as $key => $part)
                                                       <option value="{{$part->id}}" name="">
                                                           {{$part->mfg_part.' - '.$part->part_description.' ('.$part->uom.')'}}
                                                       </option>
                                                   @endforeach--}}
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="qty"><strong>Qty Ship</strong></label>
                                            <input type="number" class="form-control qty" id="qty" value="1">
                                        </div>

                                        <button type="button" class="btn green-btn"
                                                id="part-searching">
                                            Advanced Search
                                        </button>
                                        <button type="button" class="btn black-btn"
                                                id="update-form"
                                                data-add-id="{{ $orders[0]->manufacturer_id }}">Add
                                        </button>
                                        <span id="showdd-image"></span>
                                        <button type="button" class="btn green-btn"
                                                id="custom-part">Custom Parts
                                        </button>
                                        <br><br>
                                    </div>
                                    <div id="part_details" class="col-sm-12">
                                        <div class="table-responsive">
                                            <table class="table table-on-create" id="part-table">
                                                <thead class="thead-dark table-bordered">
                                                <tr class="">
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
                                                    <th></th>
                                                </tr>
                                                </thead>

                                                <?php $count = 1; ?>

                                                {{-- ======================== PART ORDER OPTION ======================== --}}
                                                @foreach($partOption as $value => $option)
                                                        <?php
                                                        $image = "";
                                                        $imagename = $option->image;
                                                        if ($imagename != "") {
                                                            $image = '<a id="show-image" data-item-id="' . $option->part_option_id . '" title="' . $option->part_description . '" ><i class="fa fa-paperclip"></i></a>';
                                                        }

                                                        $color = (trim(strtolower($option->back_ordered)) === "yes")
                                                            ? "#b15353; color:#fff;"
                                                            : "white";

                                                        // Apply discount display logic
                                                        $discount = $option->discount ?? '';
                                                        $finalPrice = $option->final_price ?? $option->price;
                                                        ?>
                                                    <tr class="data-row" id="tr_{{ $count }}">
                                                        <td class="c">{{ $count }}</td>
                                                        <td style="display: none;" class="result_id">{{ $option->part_option_id }}</td>
                                                        <td class="image">{!! $image !!}</td>
                                                        <td class="desc">{{$option->part_description}}</td>
                                                        <td class="track_id">
                                                            @if(@$partstracking[$option->id] != "")
                                                                    <?php
                                                                    if (filter_var(@$partstracking[$option->id], FILTER_VALIDATE_URL)) {
                                                                        echo '<a class="tracking-text" href="' . @$partstracking[$option->id] . '" target="_blank">'
                                                                            . @$partstracking[$option->id] . '</a>';
                                                                    } else {
                                                                        echo '<span class="tracking-text">' . @$partstracking[$option->id] . '</span>';
                                                                    }
                                                                    ?>

                                                                    <!-- COPY ICON -->
                                                                <a href="javascript:void(0)" class="copy-tracking" title="Copy Tracking ID">
                                                                    <i class="fas fa-copy"></i>
                                                                    <span class="copy-tooltip">Copied!</span>
                                                                </a>

                                                                <!-- DELETE ICON -->
                                                                <a title="Delete" href="javascript:;" onclick="return deletePartTracking($(this), {{@$option->id}}, 'parts')">
                                                                    <i class="fas fa-trash"></i>
                                                                </a>
                                                            @endif
                                                        </td>

                                                        <td class="mfg_part">{{$option->mfg_part}}</td>
                                                        <td class="qty" id="qty_{{ $count }}" style="background: {{$color}}">{{$option->qty}}</td>
                                                        <td class="uom">{{$option->uom}}</td>
                                                        <td class="note">{{$option->note}}</td>

                                                        <td class="price text-right" id="price_{{ $option->part_option_id }}">
                                                            ${{ number_format((float)$option->price, 2, '.', '') }}
                                                        </td>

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




                                                        <td class="retailprice text-right" id="retailprice_{{ $option->part_option_id }}">
                                                            ${{ number_format((float)$option->retail_price, 2, '.', '') }}
                                                        </td>

                                                        <td class="sub text-right" id="sub_{{ $count }}">
                                                            ${{ number_format((float)$option->sub_total, 2, '.', '') }}
                                                        </td>

                                                        <td>
                                                            <a id="edit-item" href="javascript:;" data-item-id="{{ $option->part_option_id }}" title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            &nbsp;
                                                            <a title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this), {{ $option->id }}, 'part', {{ $option->part_option_id }})">
                                                                <i class="far fa-trash-alt"></i>
                                                            </a>
                                                        </td>

                                                        <td style="display:none;" class="part_type">part</td>
                                                        <td style="display:none;" class="edit_id">{{ $option->id }}</td>
                                                    </tr>
                                                        <?php $count++; ?>
                                                @endforeach


                                                {{-- ======================== CUSTOM PARTS ======================== --}}
                                                @foreach($customparts as $value => $option)
                                                        <?php
                                                        $discount = $option->discount ?? '';
                                                        $finalPrice = $option->final_price ?? $option->price;
                                                        ?>
                                                    <tr class="data-row" id="tr_{{ $count }}">
                                                        <td class="c">{{ $count }}</td>
                                                        <td style="display:none;" class="result_id">{{ $option->id }}</td>
                                                        <td class="image"></td>
                                                        <td class="desc">{{$option->part_description}}</td>
                                                        <td class="track_id">
                                                            @if(@$partscustomtracking[$option->id] != "")
                                                                    <?php
                                                                    if (filter_var(@$partscustomtracking[$option->id], FILTER_VALIDATE_URL)) {
                                                                        echo '<a class="tracking-text" href="' . @$partscustomtracking[$option->id] . '" target="_blank">'
                                                                            . @$partscustomtracking[$option->id] . '</a>';
                                                                    } else {
                                                                        echo '<span class="tracking-text">' . @$partscustomtracking[$option->id] . '</span>';
                                                                    }
                                                                    ?>

                                                                    <!-- COPY ICON -->
                                                                <a href="javascript:void(0)" class="copy-tracking" title="Copy Tracking ID">
                                                                    <i class="fas fa-copy"></i>
                                                                    <span class="copy-tooltip">Copied!</span>
                                                                </a>

                                                                <!-- DELETE ICON -->
                                                                <a title="Delete" href="javascript:;" onclick="return deletePartTracking($(this), {{@$option->id}}, 'custom_parts')">
                                                                    <i class="fas fa-trash"></i>
                                                                </a>
                                                            @endif
                                                        </td>

                                                        <td class="mfg_part">{{$option->mfg_part}}</td>
                                                        <td class="qty">{{$option->qty}}</td>
                                                        <td class="uom">{{$option->uom}}</td>
                                                        <td class="note">{{$option->mfg_comment}}</td>

                                                        <td class="price text-right">${{ number_format((float)$option->price, 2, '.', '') }}</td>

                                                        {{-- 🆕 Discount --}}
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




                                                        <td class="retailprice text-right">
                                                            ${{ number_format((float)$option->retail_price, 2, '.', '') }}
                                                        </td>

                                                        <td class="sub text-right">
                                                            ${{ number_format((float)$option->sub_total, 2, '.', '') }}
                                                        </td>

                                                        <td>
                                                            <a id="edit-item" href="javascript:;" data-item-id="{{ $option->id }}" title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            &nbsp;
                                                            <a title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this), {{ $option->id }}, 'custom')">
                                                                <i class="far fa-trash-alt"></i>
                                                            </a>
                                                        </td>

                                                        <td style="display:none;" class="part_type">custom</td>
                                                        <td style="display:none;" class="edit_id">{{ $option->id }}</td>
                                                    </tr>
                                                        <?php $count++; ?>
                                                @endforeach
                                            </table>

                                        </div>
                                    </div>

                                    <br>

                                    {{-- <div class="" id="btn-show">
                                         <button style="margin-left: 10px;" type="button" class="btn green-btn"
                                                 id="edit-save-submit"
                                                 data-manufacturer-id="{{ $orders[0]->manufacturer_id }}" data-status="0"
                                                 data-part-id-save-submit="{{ $orders[0]->manufacturer_id }}"
                                                 data-submit="{{ $orders[0]->order_id }}">Update
                                         </button>
                                         <button style="margin-left: 10px;" type="button" class="btn green-btn"
                                                 id="edit-save-submit-close"
                                                 data-manufacturer-id="{{ $orders[0]->manufacturer_id }}" data-status="1"
                                                 data-part-id-save-submit="{{ $orders[0]->manufacturer_id }}"
                                                 data-submit="{{ $orders[0]->order_id }}">Update and Close
                                         </button>
                                         <button type="button" class="btn btn-secondary btn-lg-gap red-btn" id="cancel2">
                                             Cancel
                                         </button>
                                     </div>--}}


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
                                                            <label class="col-form-label"
                                                                   for="modal-input-id">Qty</label>
                                                            <input type="number" name="" class="form-control"
                                                                   id="modal-qty"
                                                                   required min="1"
                                                                   data-qty="">
                                                        </div>
                                                        <!-- /desc -->
                                                        <input type="hidden" name="part-id" class="form-control"
                                                               id="part-id"
                                                               required>

                                                        <input type="hidden" name="part-type" class="form-control"
                                                               id="part-type" required>
                                                        <input type="hidden" name="edit-id" class="form-control"
                                                               id="edit-id" required>

                                                        <input type="hidden" name="counter-id" class="form-control"
                                                               id="counter-id"
                                                               required>
                                                        <input type="hidden" name="sub_total_hidden"
                                                               class="form-control"
                                                               id="sub_total_hidden"
                                                               required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn green-btn" id="edit-submit"
                                                            data-dismiss="modal">
                                                        Update
                                                    </button>
                                                    <button type="button" class="btn red-btn" data-dismiss="modal">Close
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="new-part-modal" tabindex="-1" role="dialog"
                                         aria-labelledby="add-modal-label"
                                         aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="edit-modal-label">Add New Parts</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close"><span
                                                            aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form id="add-form" class="form-horizontal" method="POST" action="">
                                                    <div class="modal-body" id="attachment-body-content">

                                                        <div class="card text-white bg-dark mb-0">
                                                            <div class="card-body">
                                                                <!-- desc -->
                                                                <div class="form-group">
                                                                    <label class="col-form-label"
                                                                           for="modal-input-desc-new">Part
                                                                        Description:</label>
                                                                    <input type="text" name="modal-input-desc-new"
                                                                           class="form-control"
                                                                           id="modal-input-desc-new" required>
                                                                </div>
                                                                <!-- /desc -->

                                                                <!-- MFG -->
                                                                <div class="form-group">
                                                                    <label class="col-form-label"
                                                                           for="modal-input-mfg-new">Mfg Part:</label>
                                                                    <input type="text" name="modal-input-mfg-new"
                                                                           class="form-control"
                                                                           id="modal-input-mfg">
                                                                </div>
                                                                <!-- /MFG -->
                                                                <div class="form-group">
                                                                    <label class="col-form-label"
                                                                           for="modal-input-mfg-comment-new">Mfg
                                                                        Comment</label>
                                                                    <input type="text"
                                                                           name="modal-input-mfg-comment-new"
                                                                           class="form-control"
                                                                           id="modal-input-mfg-comment-new" required>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label class="col-form-label"
                                                                           for="modal-input-uom-new">UOM</label>
                                                                    <input type="text" name="modal-input-uom-new"
                                                                           class="form-control"
                                                                           id="modal-input-uom-new" required
                                                                           value="Each">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label class="col-form-label"
                                                                           for="modal-input-qty-new">Qty Req:</label>
                                                                    <input type="number" name="modal-input-qty-new"
                                                                           class="form-control"
                                                                           id="modal-input-mfg" value="1">
                                                                </div>

                                                                <!-- dealer_price -->
                                                                <div class="form-group">
                                                                    <label class="col-form-label"
                                                                           for="modal-input-dealer_price-new">Dealer
                                                                        Price</label>
                                                                    <input type="number"
                                                                           name="modal-input-dealer_price-new"
                                                                           class="form-control"
                                                                           id="modal-input-dealer_price-new" required>
                                                                </div>
                                                                <!-- /dealer_price -->
                                                                <!-- retail_price -->
                                                                <div class="form-group">
                                                                    <label class="col-form-label"
                                                                           for="modal-input-retail_price-new">Retail
                                                                        Price</label>
                                                                    <input type="number"
                                                                           name="modal-input-retail_price-new"
                                                                           class="form-control"
                                                                           id="modal-input-retail_price-new" required>
                                                                </div>
                                                                <!-- /retail_price -->
                                                                <!-- part_number -->
                                                                <div class="form-group">
                                                                    <label class="col-form-label" for="modal-input-discount-new">Discount</label>
                                                                    <input
                                                                        type="text"
                                                                        name="modal-input-discount-new"
                                                                        class="form-control"
                                                                        id="modal-input-discount-new"
                                                                        placeholder="e.g. 50 or 10%"
                                                                    >
                                                                    <small class="form-text text-muted">
                                                                        Enter a number for flat discount (e.g. 50) or add % for percentage discount (e.g. 10%).
                                                                    </small>
                                                                </div>



                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn green-btn" id="new-submit"
                                                                data-dismiss="modal">Submit
                                                        </button>
                                                        <button type="button" class="btn red-btn" data-dismiss="modal">
                                                            Close
                                                        </button>
                                                    </div>

                                                </form>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="tab-pane {{ (old('subtabpart_home') ?? session('subtabpart_home')) == 'notes-tab' ? 'active' : '' }}"
                                id="notes" role="tabpanel" aria-labelledby="notes-tab">
                                <div id="notes_details" class="col-md-12">
                                    <div class="">
                                        <span><strong>Notes</strong></span>
                                        {{-- <button class="btn btn-primary" href="#"
                                                 id="add_new_notes"
                                                 style="background: #46a546 !important;color: #fff !important;border: 1px solid #46a546 !important;float: right">
                                             Add Note
                                         </button>--}}
                                    </div>
                                    <div class="table-responsive">

                                        <br>
                                        <table class="table table-on-create" id="notes-table">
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
                                                    <td> <?php if ($orders[ 0 ]->mfg_status == 'Drafted' || $orders[ 0 ]->mfg_status == 'Info Required'){ ?>{{--<a id="edit-notes" href="javascript:;"
                                                       data-item-id="{{ $option->id}}"
                                                       title="Edit"><i class="fas fa-edit"></i></a>--}}
                                                        &nbsp;
                                                        <a title="Delete" href="javascript:;"
                                                           onclick="return  deleteNotesRow($(this))"
                                                           id="notes-delete">
                                                            <i class="fas fa-trash"></i>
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

                                        <div class="text-center">
                                            <button class="btn green-btn" href="#"
                                                    id="add_new_notes">Add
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
                                class="tab-pane fade {{ (old('subtabpart_home') ?? session('subtabpart_home')) == 'shipping-tab' ? 'active' : '' }}"
                                id="shipping" role="tabpanel" aria-labelledby="shipping-tab">

                                <div class="row">


                                    <div class="col-sm-12">


                                        <span><strong>Shipping Costs</strong></span>

                                        <button class="btn green-btn back_button btn-main " href="#"
                                                id="add_shipping_new">
                                            Add Shipping
                                        </button>


                                        <table class="table table-on-create" id="shipping-table">
                                            <thead class="thead-dark table-bordered">
                                            <tr class="">
                                                <th></th>
                                                <th>ID</th>
                                                <th>Created By</th>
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
                                                        &nbsp; <?php //if ($orders[ 0 ]->mfg_status == "Drafted" || $orders[ 0 ]->mfg_status == "Info Required"){ ?>
                                                        <a title="Delete" href="javascript:;"
                                                           onclick="return  deleteShippingCostRow($(this), {{ $option->cost }}, {{ $count }})"
                                                           id="shipping-cost-delete"
                                                           data-part_option_price="{{ $option->cost }}">
                                                            <i class="fas fa-trash"></i>
                                                        </a><?php // } ?></td>
                                                    <td class="c">{{ $count }}</td>
                                                    <td style="display: none;"
                                                        class="result_id">{{ $option->id}}</td>
                                                    <td class="created_by">{{$option->name}}</td>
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
                                </div>
                                <div class="row part-order-main">
                                    <div class="col-md-6">
                                        <h6>Billing Address</h6>
                                        <div>Company Name: <strong>{{ $billing->shipping_name }}</strong></div>
                                        <div>Address: <strong>{{ $billing->address }}</strong></div>
                                        <div>City: <strong>{{ $billing->city }}</strong></div>
                                        <div>State/Province/Region: <strong>{{ $billing->state }}</strong></div>
                                        <div>Country: <strong>{{ $billing->country }}</strong></div>
                                        <div>Zip/Postal Code: <strong>{{ $billing->zip }}</strong></div>
                                        <div>Phone Number: <strong>{{ $billing->phone }}</strong></div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Shipping Address</h6>
                                        <?php //dd($address);  ?>
                                        <input type="hidden" name="hidden_order_id" id="hidden_order_id"
                                               data-order="{{ $orders[0]->order_id }}"></input>
                                        <select name="shipping_location" id="shipping_location" class="form-control ">
                                            <option value="0">Default</option>
                                            @foreach ($address as $show)
                                                <option value="{{$show->id}}"
                                                    {{ $show->id == $orders[0]->shipping ? 'selected' : '' }}>
                                                    {{ $show->shipping_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <?php //dd($shipping);  ?>
                                        <div class="" id="switch_on_off">
                                            @if($orders[0]->shipping == 0)
                                                <div>Shipping Name: <strong>{{ @$shipping->name }}</strong></div>
                                                <div>Shipping Name: <strong>{{ @$shipping->name }}</strong></div>
                                                <div>Address: <strong>{{ @$shipping->address }}</strong></div>
                                                <div>City: <strong>{{ @$shipping->city }}</strong></div>
                                                <div>State: <strong>{{ @$shipping->state }}</strong></div>
                                                <div>Country: <strong>{{ @$shipping->ci }}</strong></div>
                                                <div>Zip: <strong>{{ @$shipping->zip }}</strong></div>
                                                <div>Phone: <strong>{{ @$shipping->phone }}</strong></div>
                                                <div>Method: <strong>UPS</strong></div>
                                            @else
                                                <div class="show-shipping-address" id="">
                                                    <div>Shipping Name: <strong>{{ @$shipping->shipping_name }}</strong>
                                                    </div>
                                                    <div>Address: <strong>{{ @$shipping->address }}</strong></div>
                                                    <div>City: <strong>{{ @$shipping->city }}</strong></div>
                                                    <div>State: <strong>{{ @$shipping->state }}</strong></div>
                                                    <div>Country: <strong>{{ @$shipping->ct }}</strong></div>
                                                    <div>Zip: <strong>{{ @$shipping->zip }}</strong></div>
                                                    <div>Phone: <strong>{{ @$shipping->phone }}</strong></div>
                                                    <div>Method: <strong>{{ @$shipping->carrier }}</strong></div>
                                                    <div>Comment: <strong>{{ @$shipping->comment }}</strong></div>
                                                </div>
                                            @endif
                                        </div>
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


                                <div class="col-sm-12">
                                    <div class="row part-order-main">


                                    </div>

                                </div>

                            </div>
                            <div
                                class="tab-pane fade  {{ (old('subtabpart_home') ?? session('subtabpart_home')) == 'attachment-tab' ? 'active' : '' }}"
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
                                           value="{{$orders[0]->order_id}}">
                                </form>
                                <br/>
                                <div>

                                    <!-- Buttons to choose list or grid view -->
                                    <a class="btnwar btnwar2 active" onclick="listView()">
                                        <i class="fa fa-bars"></i> List
                                    </a>
                                    <a class="btnwar btnwar3" onclick="gridView()"><i
                                            class="fa fa-th-large"></i> Grid
                                    </a>
                                </div>

                                <div>
                                    <a href="/Partapi/downloadall/{{$orders[0]->order_id}}" id="downloadall_attachment">
                                        <button type="button" class="btn green-btn" id="image-submit">Download All
                                        </button>
                                    </a>
                                </div>
                                <br/>
                                <div id="attachment-list">
                                    <table class="table table-on-create" id="attachment-table">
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

                                        <?php $count = 1; if (@$attachments) { ?>
                                        @foreach(@$attachments as  $value => $option)

                                            <tr class="data-row" id="tr_{{$count}}">
                                                    <?php //dd($data); ?>
                                                <td><a title="Delete" href="javascript:;"
                                                       onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ $count }})"
                                                       id="attachment-delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a><a title="Edit" href="javascript:;"
                                                           id="edit_attachmentlist" data-id="{{$option->id}}"><i
                                                            class="fas fa-edit"></i></a></td>
                                                <td class="c">{{ $count }}</td>
                                                <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                                <td class="created_by">{{$option->name}}</td>
                                                <td class="created_from">{{ \Carbon\Carbon::parse($option->updated_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s') }}</td>

                                               <td class="image_name"><a id="show-attachment-part"
                                                                         data-item-id="{{ $option->id }}"
                                                                          title="{{ $option->filename }}"
                                                    >{{$option->filename}} </a>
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
                                                /*       $.ajax({
                                                           url: '/Partapi/getAttachments/' + {{$orders[0]->order_id}},
                                                    type: 'GET',
                                                    dataType: 'json',
                                                    success: function (data) {
                                                        //console.log(data);
                                                        $.each(data, function (key, value) {

                                                            /!* var file = {name: value.name, size: value.size};
                                                             myDropzone.options.addedfile.call(myDropzone, file);
                                                             myDropzone.options.thumbnail.call(myDropzone, file, value.path);
                                                             myDropzone.emit("complete", file);*!/
                                                        });
                                                    }
                                                });*/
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
                                                            url: '/partsapi/DeleteAttachments/' + {{$orders[0]->order_id}},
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
                                                    '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),' + response.lastinsert.id + ',' + table_counter + ')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash"></i></a></td>' +
                                                    '<td class="c">' + table_counter + '</td>' +
                                                    '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                                                    '<td class="created_by">' + finalDate + '</td>' +
                                                    '<td class="created_from">' + response.lastinsert.name + '</td>' +
                                                    '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-part" data-item-id="' + response.lastinsert.id + '" title="' + response.lastinsert.filename + '" >' + response.lastinsert.filename + '</a></td>' +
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


                        <div class="modal fade" id="partstracking" role="dialog">
                            <div class="modal-dialog modal-lg">
                                <!-- Modal content-->
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="edit-modal-label">Add Tracking ID</h5>
                                        <button type="button" class="close close_part-search" data-dismiss="modal"
                                                aria-label="Close"><span
                                                aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">


                                        {!! Form::model($orders, ['route' => ['warrantyclaimsadmin.updatepartstrack', $orders[0]->order_id], 'method'=>'POST','id'=>'partstrackform','name'=>'partstrackform'],array('class' => 'form-inline')) !!}
                                        <div id="partmodal_details" class="col-md-12">
                                            <div class="table-responsive">

                                                <input type="checkbox" class="partschecktrack" id="select_allpartstrack"
                                                       @if((count($partOption) + count($customparts)) == (count($partstracking) + count($partscustomtracking))) checked @endif />
                                                Select all Parts<br/>
                                                <table class="table table-on-create" id="partmodaltrack-table">
                                                    <thead class="thead-dark table-bordered">
                                                    <tr class="">
                                                        <th>ID</th>
                                                        <th></th>
                                                        <th>Desc</th>
                                                        <th>Tracking ID</th>
                                                        <th>Mfg {{ $orgsettings->part ?? 'Part' }} #</th>
                                                        <th>Qty Req</th>
                                                        <th>UOM</th>
                                                        <th>Mfg Comment</th>
                                                        <th class="price text-right">Dealer Price</th>
                                                        <th class="retailprice text-right">Retail Price</th>
                                                        {{--<th>Dealer Price</th>--}}
                                                        <th class="text-right">Sub-Total</th>
                                                        <th></th>
                                                    </tr>
                                                    </thead>
                                                    <?php $count = 1; ?>
                                                    @foreach($partOption as $value => $option)

                                                        <tr class="data-row" id="tr_{{$count}}">
                                                            <td class="c">{{ $count }}</td>
                                                            <td style="display: none;"
                                                                class="result_id">{{ $option->part_option_id }}</td>
                                                            <td><input type="checkbox" class="partschecktrack"
                                                                       value="{{$option->id}}"
                                                                       name="partscheckboxtrack[]"
                                                                       @if((is_array($partstracking) && isset($partstracking[@$option->id]))) checked
                                                                       disabled @endif>
                                                            </td>
                                                            <td class="desc">{{$option->part_description}}</td>
                                                            <td class="track_id">@if(@$partstracking[$option->id] != "")
                                                                        <?php
                                                                        if (filter_var(@$partstracking[ $option->id ],
                                                                            FILTER_VALIDATE_URL)) {
                                                                            echo '<a href="' . @$partstracking[ $option->id ] . '" target="_blank">' . @$partstracking[ $option->id ] . '</a>';
                                                                        } else {
                                                                            echo @$partstracking[ $option->id ];
                                                                            // my else codes goes
                                                                        }
                                                                        ?>

                                                                @endif</td>
                                                            <td class="mfg_part">{{$option->mfg_part}}</td>

                                                                <?php if ($option->back_ordered == "Yes") {
                                                                $color = "#b15353; color:#fff;";
                                                            } else {
                                                                $color = "white";
                                                            } ?>
                                                            <td class="qty" data-value="{{ $option->qty }}"
                                                                id="qty_{{ $count }}"
                                                                style="background: <?=$color?>">{{$option->qty}}</td>
                                                            <td class="uom">{{$option->uom}}</td>
                                                            <td class="note">{{$option->note}}</td>
                                                            <td class="price text-right"
                                                                id="price_{{ $option->part_option_id }}">
                                                                ${{ number_format((float)$option->price, 2, '.', '') }}
                                                            </td>
                                                            <td class="retailprice text-right"
                                                                id="retailprice_{{ $option->part_option_id }}">
                                                                ${{ number_format((float)$option->retail_price, 2, '.', '') }}
                                                            </td>
                                                            <td class="sub text-right" id="sub_{{ $count }}"
                                                                data-value="{{ $option->qty }}">
                                                                ${{ number_format((float)$option->sub_total, 2, '.', '') }}
                                                            </td>

                                                                <?php $count++; ?>
                                                        </tr>
                                                    @endforeach

                                                    @foreach($customparts as $value => $option)
                                                        {{--  {{ dump($data[$value]) }}--}}


                                                        <tr class="data-row" id="tr_{{$count}}">
                                                            <td class="c">{{ $count }}</td>
                                                            <td style="display: none;"
                                                                class="result_id">{{ $option->id }}</td>
                                                            <td><input type="checkbox" class="partschecktrack"
                                                                       value="{{$option->id}}_custom"
                                                                       name="partscheckboxtrack[]"
                                                                       @if((is_array($partscustomtracking) && isset($partscustomtracking[@$option->id]))) checked
                                                                       disabled @endif>
                                                            </td>
                                                            <td class="desc">{{$option->part_description}}</td>
                                                            <td class="track_id">
                                                                @if(@$partscustomtracking[$option->id] != "")

                                                                        <?php
                                                                        if (filter_var(@$partscustomtracking[ $option->id ],
                                                                            FILTER_VALIDATE_URL)) {
                                                                            echo '<a href="' . @$partscustomtracking[ $option->id ] . '" target="_blank">' . @$partscustomtracking[ $option->id ] . '</a>';
                                                                        } else {
                                                                            echo @$partscustomtracking[ $option->id ];
                                                                            // my else codes goes
                                                                        }
                                                                        ?>

                                                                @endif</td>
                                                            <td class="mfg_part">{{$option->mfg_part}}</td>
                                                            <td class="qty" data-value="{{ $option->qty }}"
                                                                id="qty_{{ $count }}">{{$option->qty}}</td>
                                                            <td class="uom">{{$option->uom}}</td>
                                                            <td class="note">{{$option->mfg_comment}}</td>
                                                            <td class="price text-right" id="price_{{ $option->id }}">
                                                                ${{ number_format((float)$option->price, 2, '.', '') }}
                                                            </td>
                                                            <td class="retailprice text-right"
                                                                id="retailprice_{{ $option->id }}">
                                                                ${{ number_format((float)$option->retail_price, 2, '.', '') }}
                                                            </td>
                                                            <td class="sub text-right" id="sub_{{ $count }}"
                                                                data-value="{{ $option->qty }}">
                                                                ${{ number_format((float)$option->sub_total, 2, '.', '') }}
                                                            </td>

                                                                <?php $count++; ?>
                                                        </tr>
                                                    @endforeach
                                                </table>
                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="trackparts_id" class="col-form-label"><strong>Tracking
                                                    ID</strong></label>
                                            <input type="text" class="form-control" id="trackparts_id"
                                                   name="trackparts_id"
                                                   value=""
                                                   placeholder="Tracking ID">

                                        </div>

                                        <input type="hidden" name="user_id" value="{{$orders[0]->user_id}}">
                                    </div>

                                    <div class="modal-footer">
                                        @if((count($partOption) + count($customparts)) != (count($partstracking) + count($partscustomtracking)))

                                            <input type="checkbox" placeholder="Name"
                                                   id="trackingemail" name="trackingemail" value="1" checked> <label
                                                for="company_owned"><strong>Send Email</strong></label>
                                            <button type="submit" class="btn green-btn" id="tracking-submit">
                                                Save
                                            </button>
                                        @endif

                                        <button type="button" class="btn red-btn" data-dismiss="modal">Close
                                        </button>
                                    </div>
                                    {{ Form::close() }}
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="tab-pane fade {{ (old('tabpart') ?? session('tabpart')) == 'profile-tab' ? 'show active' : '' }}"
                         id="profile" role="tabpanel" aria-labelledby="profile-tab">

                        <ul class="nav nav-tabs" id="myTab2" role="tablist">

                            <li class="nav-item">
                                <a class="nav-link {{ (old('subtabpart_invoice') ?? session('subtabpart_invoice')) == 'summary-tab' ? 'active' : '' }}" id="summary-tab" data-toggle="tab" data-tab-group="subtabpart_invoice" href="#summary" role="tab"
                                   aria-controls="summary" aria-selected="true">Summary</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ (old('subtabpart_invoice') ?? session('subtabpart_invoice')) == 'payments-tab' ? 'active' : '' }}" id="payments-tab" data-toggle="tab" data-tab-group="subtabpart_invoice" href="#payments" role="tab"
                                   aria-controls="payments" aria-selected="true">Add Payments</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ (old('subtabpart_invoice') ?? session('subtabpart_invoice')) == 'refund-tab' ? 'active' : '' }}" id="refund-tab" data-toggle="tab" data-tab-group="subtabpart_invoice" href="#refund" role="tab"
                                   aria-controls="refund" aria-selected="false">Refund</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ (old('subtabpart_invoice') ?? session('subtabpart_invoice')) == 'credits-tab' ? 'active' : '' }}" id="credits-tab" data-toggle="tab" data-tab-group="subtabpart_invoice" href="#credits" role="tab"
                                   aria-controls="credits" aria-selected="false">Credits</a>
                            </li>
                            {{--<li class="nav-item">
                                <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab"
                                   aria-controls="notes" aria-selected="false">Notes</a>
                            </li>--}}
                        </ul>


                        <div class="tab-content" id="myTabContent2">
                            <div class="tab-pane fade {{ (old('subtabpart_invoice') ?? session('subtabpart_invoice')) == 'summary-tab' ? 'show active' : '' }}" id="summary" role="tabpanel"
                                 aria-labelledby="summary-tab">

                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="card">
                                            <div class="card-body">

                                                <table class="table">
                                                    <tbody>
                                                    <tr>

                                                        <td>Client Name :</td>
                                                        <td>
                                                            <span>{{$clientname}}</span></td>

                                                    </tr>
                                                    <tr>

                                                        <td>Invoice Date :</td>
                                                        <td>

                                                            <input type='date' name="view_invoice_date"
                                                                   id='view_invoice_date'
                                                                   class="form-control"
                                                                   value="<?php if (preg_match("/[1-9]/",
                                                                   @$invoice->created_at)) {
                                                                   echo date("Y-m-d", strtotime(@$invoice->created_at));
                                                               } ?>"/>
                                                        {{-- <span><?php echo date('d/m/Y');?></span></td>--}}

                                                    </tr>
                                                    <tr>

                                                        <td>Due Date :</td>
                                                        <td>
                                                            <input type='date' name="view_invoice_due"
                                                                   id='view_invoice_due'
                                                                   class="form-control"
                                                                   value="<?php if (preg_match("/[1-9]/",
                                                                   @$invoice->due_at)) {
                                                                   echo date("Y-m-d", strtotime(@$invoice->due_at));
                                                               } ?>"/>
                                                        {{-- <span><?php echo date('d/m/Y');?></span></td>--}}

                                                    </tr>

                                                    <tr>
                                                        <td>Invoice Ref :</td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{ @$invoice->invoice_reference }}"
                                                                   id="invoice_reference"
                                                                   placeholder="Invoice Reference">
                                                        </td>
                                                    </tr>

                                                    <tr>

                                                        <td>Total Parts :</td>
                                                        <td>
                                                            <span>${{ number_format((float)$total_parts, 2, '.', ',')  }}</span>
                                                        </td>

                                                    </tr>
                                                    <tr>

                                                        <td>Total Shipping :</td>
                                                        <td>
                                                            <span>${{ number_format((float)$total_shipping_cost, 2, '.', ',')  }}</span>
                                                        </td>

                                                    </tr>
                                                    @if(@$invoice->exchange_rate != "" && @$invoice->exchange_rate > 0)

                                                        <tr>

                                                            <td>Total Order :</td>
                                                            <td id="upper_total_due">
                                                                <span>${{ number_format((float)($total_parts + $total_shipping_cost), 2, '.', ',')  }}</span>
                                                            </td>

                                                        </tr>

                                                        <tr>

                                                            <td>Total Deposit :</td>
                                                            <td>
                                                                <span id="balance_amount">${{ number_format((float)$deposit, 2, '.', ',')  }}</span>
                                                            </td>

                                                        </tr>


                                                        <tr>

                                                            <td>Balance :</td>
                                                            <td>
                                                        <span id="balance_amount">
                                                            ${{ number_format((float)$balance_amount, 2, '.', ',') }}
                                                        </span>
                                                            </td>

                                                        </tr>


                                                    @else
                                                        <tr>

                                                            <td>Total Order :</td>
                                                            <td id="upper_total_due">
                                                                <b>${{ number_format((float)($total_parts + $total_shipping_cost), 2, '.', ',')  }}</b>
                                                            </td>

                                                        </tr>

                                                        <tr>

                                                            <td>Total Deposit :</td>
                                                            <td>
                                                                <span id="balance_amount"><b>${{ number_format((float)$deposit, 2, '.', ',')  }}</b></span>
                                                            </td>

                                                        </tr>


                                                        <tr>

                                                            <td>Balance :</td>
                                                            <td>
                                                        <span id="balance_amount">
                                                            <b>${{ number_format((float)$balance_amount, 2, '.', ',') }}</b>
                                                        </span>
                                                            </td>

                                                        </tr>

                                                        <tr>



                                                    @endif

                                                    <tr>

                                                        <td>Total Retail Order :</td>
                                                        <td>
                                                            <span>${{ number_format((float)($totalretailparts), 2, '.', ',')  }}</span>
                                                        </td>

                                                    </tr>

                                                    <tr>
                                                        <td>Exchange Rate :</td>
                                                        <td><input type="number" class="form-control"
                                                                   value="{{ @$invoice->exchange_rate }}"
                                                                   id="exchange_rate"
                                                                   placeholder="Exchange Rate">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td>
                                                            <button type="submit" class="btn green-btn mb-2"
                                                                    id="invoice_update">Update
                                                            </button>
                                                            <div id="add_invoice"></div>
                                                        </td>

                                                    </tr>

                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    </div>
                                    <?php if (@$invoice->exchange_rate > 0){ ?>
                                    <div class="col-sm-3">
                                        <div class="card">
                                            <div class="card-body">

                                                <table class="table">
                                                    <tbody>

                                                    <tr>
                                                        <td>Exchange Rate :</td>
                                                        <td class="text-right">
                                                            {{number_format((float)$invoice->exchange_rate,2,'.',',')}}
                                                        </td>
                                                    </tr>

                                                    <tr>

                                                        <td>AUD Total Parts :</td>
                                                        <td>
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
                                                        <td>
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
                                                        <td>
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
                                                        <td>
                                                                   <span id="aud_conversion">

                                                                       <b>  ${{number_format((float)($aud_parts+$aud_shipping+$aud_gst),2,'.',',')}}</b>
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                        </td>

                                                    </tr>
                                                    <tr>

                                                        <td>AUD Deposit :</td>
                                                        <td id="aud_sub_total" style="font-weight: bold;color: #e02d1b;">
                                                            ${{number_format((float)$aud_diposit,2,'.',',')}}
                                                            {{--                                                            ${{$invoice->amount}}--}}
                                                        </td>

                                                    </tr>
                                                    <tr>

                                                        <td>AUD Balance :</td>
                                                        <td>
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

                                    <div class="col-sm-2 ipedit">
                                        <p><b>Invoice Preference</b></p>
                                        <form id="invoice_preferences" method="post">
                                            <div class="form-group">
                                                <label for="name"><strong>Select Currency</strong></label>

                                                <select name="selectcurrency[]" class="form-control" id="selectcurrency"
                                                        multiple="multiple" required>

                                                    <option value="">Select</option>
                                                    <option
                                                        value="USD" {{@$preferences->selectcurrency[0] == "USD" ? "selected" : ""}} {{@$preferences->selectcurrency[1] == "USD" ? "selected" : ""}}>
                                                        USD
                                                    </option>
                                                    <?php if (@$invoice->exchange_rate > 0){ ?>
                                                    <option
                                                        value="AUD" {{@$preferences->selectcurrency[0] == "AUD" ? "selected" : ""}} {{@$preferences->selectcurrency[1] == "AUD" ? "selected" : ""}}>
                                                        AUD
                                                    </option>
                                                    <?php } ?>

                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="name"><strong>Select Banking</strong></label>

                                                <select name="selectinvoice" class="form-control" id="selectinvoice"
                                                        required>

                                                    <option value="">Select</option>
                                                    <option
                                                        value="SWIFT" {{@$preferences->selectinvoice == "SWIFT" ? "selected" : ""}}>
                                                        USD
                                                    </option>
                                                    <option
                                                        value="BSB" {{@$preferences->selectinvoice == "BSB" ? "selected" : ""}}>
                                                        AUD
                                                    </option>
                                                </select>
                                            </div>


                                            {{--@if(@$preferences->selectinvoice != "")--}}
                                                <div class="form-group">
                                                    <input type="checkbox" name="other_banking_enabled"
                                                           id="other_banking_enabled"
                                                        {{ !empty(@$preferences->other_banking_enabled) && $preferences->other_banking_enabled == 1 ? 'checked' : '' }}>
                                                    <label for="other_banking_enabled"><strong>Enable Branding</strong></label>
                                                </div>

                                                <div class="form-group" id="other_banking_section"
                                                     style="display: none;">
                                                    <label for="other_banking_account"><strong>Select
                                                            Brand</strong></label>
                                                    <select name="other_banking_account" class="form-control"
                                                            id="other_banking_account">

                                                        <option value="">Select</option>
                                                        @foreach($brandings as $account)
                                                            <option value="{{ $account->id }}"
                                                                {{ @$preferences->other_banking_account == $account->id ? 'selected' : '' }}>
                                                                {{ $account->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                           {{-- @endif--}}

                                            @if( @$invoice->exchange_rate != "" && @$invoice->exchange_rate > 0)

                                                <div class="form-group">
                                                    <label for="name"><strong>Show Exchange Rate</strong></label>

                                                    <select name="selectexchange" class="form-control"
                                                            id="selectexchange" required>

                                                        <option value="">Select</option>
                                                        <option
                                                            value="1" {{@$preferences->selectexchange == "1" ? "selected" : ""}}>
                                                            Yes
                                                        </option>
                                                        <option
                                                            value="0" {{@$preferences->selectexchange == "0" ? "selected" : ""}}>
                                                            No
                                                        </option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="name"><strong>Show Currency</strong></label>

                                                    <select name="showcurrency" class="form-control" id="showcurrency"
                                                            required>

                                                        <option value="">Select</option>
                                                        <option
                                                            value="1" {{@$preferences->showcurrency == "1" ? "selected" : ""}}>
                                                            Yes
                                                        </option>
                                                        <option
                                                            value="0" {{@$preferences->showcurrency == "0" ? "selected" : ""}}>
                                                            No
                                                        </option>
                                                    </select>
                                                </div>

                                                <div class="form-group">

                                                    <input type="checkbox" name="aud_tax"
                                                           <?php if (@$preferences->aud_tax == "on") {
                                                               echo "checked";
                                                           } ?> id="aud_tax">Tax (Represents Text Only)
                                                </div>

                                                    <?php if (@$preferences->showtax == "") {
                                                    @$preferences->showtax == 1;
                                                } ?>
                                                <div class="form-group">
                                                    <label for="name"><strong>Tax</strong></label>

                                                    <select name="showtax" class="form-control" id="showtax"
                                                            required>

                                                        <option
                                                            value="1" {{@$preferences->showtax == "1"    ? "selected" : ""}}>
                                                            Tax Exclusive
                                                        </option>
                                                        <option
                                                            value="2" {{@$preferences->showtax == "2" ? "selected" : ""}}>
                                                            Tax Inclusive
                                                        </option>

                                                    </select>
                                                </div>

                                            @endif
                                            <br/>
                                            <div>*For using AUD options please put in Exchange
                                                Rate first.
                                            </div>
                                            <br/>
                                            <input type="hidden" name="order_id" value="{{$orders[0]->order_id}}"/>
                                            <input type="hidden" name="ordertype" value="part"/>
                                            <div class="form-group">
                                                <button type="submit" class="btn green-btn mb-2 invoice-main"
                                                        id="dc_invoice_update">Update
                                                </button>
                                                <button type="button"
                                                        class="btn btn-secondary red-btn mb-2 invoice-main"
                                                        id="reset_invoice_prefernces">Reset
                                                </button>
                                            </div>

                                        </form>
                                    </div>


                                    <div class="col-sm-2 paidtab">
                                        <div class="card">
                                            <div class="card-body">
                                                <p><?php $statuspaid = $balance_amount == "0" ? "PAID" : "UNPAID" ?>
                                                   <?php if ($statuspaid == "PAID"){ ?>
                                                    <span class="paid">{{$statuspaid}}</span>
                                                    <?php } if ($statuspaid == "UNPAID"){ ?>
                                                    <span class="unpaid">{{$statuspaid}}</span>
                                                    <?php } ?>
                                                    <br/>
                                                    Last Capture Attempt:
                                                    <b><?php $lasttransaction = end($transactions);

                                                       if ($lasttransaction != "") {
                                                           $userTz = auth()->user()->timezone ?? config('app.timezone');

                                                           echo \Carbon\Carbon::parse($lasttransaction->created_at, 'UTC')
                                                                              ->setTimezone($userTz)
                                                                              ->format('Y/m/d H:i:s');
                                                       } ?></b>
                                                    <br/>Last Payment Method: <b><?php if ($lasttransaction != "") {
                                                            echo $lasttransaction->payment_method;
                                                        } ?></b>
                                                </p>

                                                <div class="form-group">

                                                    <select name="invoice_email" class="form-control" id="invoiceemail">

                                                        <option value="0"></option>
                                                        <option value="1">Invoice Created</option>

                                                        <option value="2">Invoice Payment Reminder</option>

                                                    </select>

                                                    <button name="sendinvoice" id="sendinvoice" type="button"
                                                            class="btn green-btn" value="off">
                                                        Send Email
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <?php if (@$preferences->selectcurrency[ 0 ] != "") { ?>

                                            <!--                                        <a class="btn green-btn" id="invoicepdfshow"
                                           style="border: 1px solid #46a546 !important"
                                           href="{{ url('part-admin-dashboard/'.$orders[0]->order_id.'/invoicepdf') }}">DC  Invoice</a>-->
                                        <a class="btn green-btn" id="invoicepdfshow"
                                           href="#">DC Invoice</a>
                                        @if(@$dcinvoicepref->id > 0 && $preferences != "")
                                            <br/><br/>
                                            Share
                                            <label class="switch" title="Share DC Invoice">
                                                <input type="checkbox" id="share_dc"
                                                       data-value="{{ @$dcinvoicepref->id }}"
                                                       class="share_invoice" {{ @$dcinvoicepref->share_dc === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        @endif
                                            <?php if (@$projectname != "") { ?>

                                        <br/><br/>
                                        <a class="btn green-btn" id="sendtoxero"
                                           href="#">Send to Xero</a>


                                        <?php }
                                        } ?>
                                    </div>

                                </div>

                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-body">

                                        </div>
                                    </div>
                                </div>

                                <!--                                <div class="modal fade" id="ShowInvoiceSelect" tabindex="-1"
                                     aria-labelledby="ShowInvoiceSelect" aria-hidden="true" data-backdrop="static"
                                     data-keyboard="false">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Invoice PDF</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">


                                                <div class="form-group">
                                                    <label for="name"><strong>Select Options</strong></label>

                                                    <select name="selectcurrency" class="form-control" id="selectcurrency"
                                                            multiple="multiple" required>

                                                        <option value="">Select</option>
                                                        <option value="USD">USD</option>
                                                        <option value="AUD">AUD</option>

                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="name"><strong>Select Banking</strong></label>

                                                    <select name="selectinvoice" class="form-control" id="selectinvoice" required>

                                                        <option value="">Select</option>
                                                        <option value="SWIFT">USD</option>
                                                        <option value="BSB">AUD</option>
                                                    </select>
                                                </div>

                                                @if( @$invoice->exchange_rate != "" && @$invoice->exchange_rate > 0)

                                    <div class="form-group">
                                        <label for="name"><strong>Select Exchange Rate</strong></label>

                                        <select name="selectexchange" class="form-control" id="selectexchange" required>

                                            <option value="">Select</option>
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="name"><strong>Show Currency</strong></label>

                                        <select name="showcurrency" class="form-control" id="showcurrency" required>

                                            <option value="">Select</option>
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                    </div>



                                @endif

                                <div class="modal-footer">
                                    <button type="button" class="btn green-btn" id="invoicedcsubmit">Submit
                                    </button>
                                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>-->

                            </div>

                            <div class="tab-pane fade {{ (old('subtabpart_invoice') ?? session('subtabpart_invoice')) == 'payments-tab' ? 'show active' : '' }} " id="payments" role="tabpanel"
                                 aria-labelledby="payments-tab">

                                <div class="card">
                                    <div class="card-body">
                                        <form name="add_payment" id="add_payment">
                                            <div class="form-group row">
                                                <label for="date" class="col-sm-2 col-form-label">Date</label>
                                                <div class="col-sm-10">
                                                    <input type="date" class="form-control" id="date"
                                                           placeholder="Date"
                                                           name="date_added" value="<?php echo date("Y-m-d"); ?>">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="paymentmethod" class="col-sm-2 col-form-label">Payment
                                                    Method</label>
                                                <div class="col-sm-10">
                                                    <select class="form-control" name="paymentmethod" id="sel2"
                                                            name="payment_method" required>
                                                        <option value="">None</option>
                                                        <option value="Direct Bank Account Payment">Bank Account
                                                            Payment
                                                        </option>
                                                        <option value="Direct Credit Cad Payment">Credit/Debit Card
                                                            Payment

                                                        </option>
                                                        {{-- <option value="One-Off Payment">One-Off Payment</option>--}}
                                                    </select></div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="currency" class="col-sm-2 col-form-label">Currency</label>
                                                <div class="col-sm-10">
                                                    <select class="form-control" name="currency" id="currency"
                                                            name="currency" required>
                                                        <option value=""></option>
                                                        <option
                                                            {{@$invoice->exchange_rate > 0 && isset($preferences) ? "" : "selected"}} value="usd">
                                                            USD
                                                        </option>
                                                        <option
                                                            {{@$invoice->exchange_rate > 0 && isset($preferences) ? "selected" : ""}} value="aud">
                                                            AUD
                                                        </option>

                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="amount" class="col-sm-2 col-form-label">Amount</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="amount"
                                                           name="amount" placeholder="Amount"
                                                           value="{{@$invoice->exchange_rate > 0 && isset($preferences) ? @$aud_balance : number_format((float)@$balance_amount, 2, '.', ',') }}"
                                                           required>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="date" class="col-sm-2 col-form-label">Transaction
                                                    ID</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="tid" name="tid"
                                                           placeholder="Transaction ID" required>
                                                </div>
                                            </div>
                                            <!--                                            <div class="form-group row">
                                                                                            <label for="transaction" class="col-sm-2 col-form-label">Transaction
                                                                                                Fees</label>
                                                                                            <div class="col-sm-10">
                                                                                                <input type="text" class="form-control" id="transactionfees"
                                                                                                       name="transactionfees" placeholder="Transaction Fees"
                                                                                                       value="0.0">
                                                                                            </div>
                                                                                        </div>-->
                                            <div class="form-group row">
                                                <label for="currency" class="col-sm-2 col-form-label">Bank
                                                    Account</label>
                                                <div class="col-sm-10">
                                                    <select class="form-control" id="bank_account"
                                                            name="bank_account" required>

                                                        <option value="">Select Bank Account</option>
                                                        @foreach ($bankaccounts as $data)
                                                            <option
                                                                value="{{$data->id}}">
                                                                {{$data->account_name}} - {{$data->currency}}
                                                                - {{substr($data->account_number, -4)}}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row">

                                                <label for="date" class="col-sm-2 col-form-label">Internal Invoice
                                                    Reference</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control"
                                                           id="internal_invoice_reference"
                                                           name="internal_invoice_reference"
                                                           placeholder="Internal Invoice Reference" required>
                                                </div>
                                            </div>

                                            <input type="hidden" name="order_id" value="{{$orders[0]->order_id}}">
                                            <input type="hidden" name="invoice_id" value="{{@$invoice->id}}">
                                            <input type="hidden" name="user_id" value="{{$orders[0]->user_id}}">
                                            <button type="submit" class="btn green-btn mb-2" id="payment_submit">
                                                Add Payment
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>

                            <div class="tab-pane fade {{ (old('subtabpart_invoice') ?? session('subtabpart_invoice')) == 'refund-tab' ? 'show active' : '' }}" id="refund" role="tabpanel"
                                 aria-labelledby="refund-tab">

                                <div class="card">
                                    <div class="card-body">

                                        <form name="add_refund" id="add_refund">
                                            <div class="form-group row">
                                                <label for="transactions"
                                                       class="col-sm-2 col-form-label">Transactions</label>
                                                <div class="col-sm-10">
                                                    <select id="transactions" class="form-control"
                                                            name="transactions"
                                                            required>
                                                        <option value="">Select Transactions</option>

                                                        @foreach ($transactions as $transaction)
                                                            @if($transaction->payment_method != "add")
                                                                <option data-id="{{ $transaction->amount }}"
                                                                        value="{{$transaction->id}}">
                                                                        <?php $optionname = date("Y-m-d",
                                                                            strtotime($transaction->date_added)) . " | " . $transaction->transaction_id . " | $" . $transaction->amount;
                                                                        echo $optionname;
                                                                        ?>
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>

                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="amountrefund"
                                                       class="col-sm-2 col-form-label">Amount</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="amountrefund"
                                                           name="amountrefund"
                                                           placeholder="0.0 Leave blank for full refund">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="amounttype" class="col-sm-2 col-form-label">Refund
                                                    Type</label>
                                                <div class="col-sm-10">
                                                    <select id="refundtype" class="form-control" name="refundtype"
                                                            required>
                                                        <option value="">Select Type</option>
                                                        {{-- <option value="senttogateway">Refund through Gateway (If
                                                             supported by module)
                                                         </option>--}}
                                                        <option value="manual">Manual Refund Processed Externally
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row" id="transactionidbox">

                                            </div>

                                            <input type="hidden" name="order_id" value="{{$orders[0]->order_id}}">
                                            <input type="hidden" name="invoice_id" value="{{@$invoice->id ?? $orders[ 0 ]->order_id}}">
                                            <input type="hidden" name="user_id" value="{{$orders[0]->user_id}}">
                                            <button type="submit" class="btn green-btn mb-2" id="payment_refund">
                                                Refund
                                            </button>

                                        </form>
                                    </div>
                                </div>


                            </div>
                            <!--                            <div class="tab-pane fade show " id="notes" role="tabpanel" aria-labelledby="notes-tab">

                                                            Notes
                                                        </div>-->
                            <div class="tab-pane fade {{ (old('subtabpart_invoice') ?? session('subtabpart_invoice')) == 'credits-tab' ? 'show active' : '' }}" id="credits" role="tabpanel" aria-labelledby="credits-tab">

                                <table width="75%" align="center">
                                    <tbody>
                                    <tr>
                                        <td width="50%" align="center"><b>Add Credit to Invoice</b></td>
                                        <td align="center"><b>Remove Credit from Invoice</b></td>
                                    </tr>
                                    <tr>
                                        <td align="center" class="text-green">$<span
                                                    id="tcredit_aud">{{number_format($total_usdcredit,2)}}</span> USD
                                                Available |
                                            $<span id="tcredit_aud">{{number_format($total_audcredit,2)}}</span> AUD
                                                Available</td>
                                        <td align="center" class="text-red">$<span
                                                    id="rcredit_usd">{{$creditaddedusd}}</span> USD Available |
                                           $<span
                                                    id="rcredit_aud">{{$creditaddedaud}}</span> AUD Available</td>
                                    </tr>
                                    <tr>
                                        <td align="center">
                                            <form name="add_credit_trans" id="add_credit_trans">

                                                <input
                                                    type="text" name="amount" id="amount" value="0.00"
                                                    class="form-control input-100 input-inline">
                                                <input type="hidden" name="order_id" value="{{$orders[0]->order_id}}">
                                                <input type="hidden" name="invoice_id" value="{{@$invoice->id ?? $orders[ 0 ]->order_id}}">
                                                <input type="hidden" name="tid" value="{{@$invoice->id ?? $orders[ 0 ]->order_id}}">
                                                <input type="hidden" name="user_id" value="{{$orders[0]->user_id}}">
                                                <input type="hidden" name="paymentmethod" value="add">

                                                <select class="form-control"
                                                        id="currency" name="currency" required="">
                                                    <option value="">Select Currency</option>
                                                    <option value="usd">USD</option>
                                                    <option value="aud">AUD</option>

                                                </select>
                                                {{--  <input type="hidden" name="currency" value="{{@$preferences->selectcurrency[0]}}">--}}
                                                <input type="hidden" name="transactionfees" value="0.00">
                                                <input type="hidden" name="date_added"
                                                       value="<?php echo date('Y-m-d');?>">

                                                <input id="add_credit" type="submit"
                                                       value="Go"
                                                       class="btn green-btn">
                                            </form>
                                        </td>

                                        <td align="center">
                                            <form name="remove_credit_trans" id="remove_credit_trans">
                                                <input
                                                    type="text" name="amountrefund" id="amountrefund" value="0.00"
                                                    class="form-control input-100 input-inline">
                                                <input type="hidden" name="order_id" value="{{$orders[0]->order_id}}">
                                                <input type="hidden" name="invoice_id" value="{{@$invoice->id ?? $orders[ 0 ]->order_id}}">
                                                <input type="hidden" name="transactions" value="{{@$invoice->id ?? $orders[ 0 ]->order_id}}">
                                                <input type="hidden" name="refundid" value="{{@$invoice->id ?? $orders[ 0 ]->order_id}}">

                                                <input type="hidden" name="user_id" value="{{$orders[0]->user_id}}">
                                                <input type="hidden" name="refundtype" value="remove">
                                                <input type="hidden" name="date_added"
                                                       value="<?php echo date('Y-m-d');?>">
                                                <select class="form-control"
                                                        id="currency" name="currency" required="">
                                                    <option value="">Select Currency</option>
                                                    <option value="usd">USD</option>
                                                    <option value="aud">AUD</option>

                                                </select>
                                                <input id="remove_credit" type="submit"
                                                       value="Go"
                                                       class="btn green-btn">
                                            </form>
                                        </td>
                                    </tr>

                                    </tbody>
                                </table>


                            </div>


                            @if(count($transactions) > 0 || count($refundtransactions) > 0)
                                <h3>Transactions</h3>
                                <table class="table" width="100%" id="transaction_details">
                                    <thead>
                                    <tr>
                                        <th scope="col">Date</th>
                                        <th scope="col">Payment Method</th>
                                        <th scope="col">Transaction ID</th>
                                        <th scope="col" class="text-right">Amount</th>
                                        <th>Currency</th>
                                        <th>Bank Account</th>
                                        <th>Internal Invoice Reference</th>
                                        <th scope="col">Action</th>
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
                                            <td>
                                                {{strtoupper($transaction->currency)}}
                                            </td>
                                            <td class="bank_account">{{$transaction->account_name ." - ". $transaction->bankcurrency." - ".substr($transaction->account_number, -4)}}</td>

                                            <td style="display: none;"
                                                class="bankaccountid">{{$transaction->bank_account}}</td>
                                            <td class="internal_reference">{{$transaction->internal_invoice_reference}}</td>
                                            <td>
                                                @if($transaction->payment_method != "add")
                                                    <a id="edit-transaction-item" data-item-id="{{$transaction->id}}"
                                                       title="Edit"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;
                                                @endif
                                                <button class="btn btn-sm delete-invoice-item delete_transaction"
                                                        type="submit" value="Delete"
                                                        id="del_{{$transaction->id}}"><i class="fas fa-trash"></i>
                                                </button>
                                            </td>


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
                                            <td>{{strtoupper($transaction->currency)}}
                                            </td>
                                            <td></td>
                                            <td>
                                                <button class="btn btn-sm delete-invoice-item refund_transaction"
                                                        type="submit" value="Delete"
                                                        id="refunddelete_{{$transaction->id}}"><i class="fas fa-trash"></i>
                                                </button>
                                            </td>

                                        </tr>
                                    @endforeach


                                    </tbody>
                                </table>
                            @endif
                            @if(count($partOption) > 0 || count($customparts) > 0)
                                <h3>Invoice Items</h3>
                                    <?php //dd($partOption) ?>
                                <table class="table table-on-create">
                                    <thead class="thead-dark table-bordered">
                                    <tr>
                                        <th>#</th>
                                        <th>Desc</th>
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
                                    @foreach($partOption as $key => $part)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ @$part->part_description }}</td>
                                            <td>{{ @$part->mfg_part }}</td>
                                            <td>{{ @$part->qty }}</td>
                                            <td>{{ @$part->uom }}</td>
                                            <td>{{ @$part->note }}</td>
                                            <td class="text-right">
                                                ${{ number_format((float)@$part->price, 2, '.', '') }}
                                            </td>
                                            <td class="text-right">
                                                ${{ number_format((float)@$part->sub_total, 2, '.', '') }}
                                            </td>
                                        </tr>
                                    @endforeach


                                    @foreach($customparts as $key => $part)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ @$part->part_description }}</td>
                                            <td>{{ @$part->mfg_part }}</td>
                                            <td>{{ @$part->qty }}</td>
                                            <td>{{ @$part->uom }}</td>
                                            <td>{{ @$part->note }}</td>
                                            <td class="text-right">
                                                ${{ number_format((float)@$part->price, 2, '.', '') }}
                                            </td>
                                            <td class="text-right">
                                                ${{ number_format((float)@$part->sub_total, 2, '.', '') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="7" class="text-right">Total Amount</td>
                                        <td class="text-right font-weight-bold">
                                            ${{ number_format((float)$total_parts, 2, '.', '') }}</td>
                                    </tr>
                                    </tbody>
                                </table>
                            @endif

                            @if(count($shipping_costs) > 0)
                                <h3>Shipping Cost</h3>
                                <table class="table table-on-create" id="shipping-table">
                                    <thead class="thead-dark table-bordered">
                                    <tr class="">
                                        <th></th>
                                        <th>ID</th>
                                        <th>Created By</th>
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
                                                &nbsp; <?php if ($orders[ 0 ]->mfg_status == "Drafted" || $orders[ 0 ]->mfg_status == "Info Required"){ ?>
                                                <a title="Delete" href="javascript:;"
                                                   onclick="return  deleteShippingCostRow($(this), {{ $option->cost }}, {{ $count }})"
                                                   id="shipping-cost-delete"
                                                   data-part_option_price="{{ $option->cost }}">
                                                    <i class="fas fa-trash"></i>
                                                </a><?php } ?></td>
                                            <td class="c">{{ $count }}</td>
                                            <td style="display: none;"
                                                class="result_id">{{ $option->id}}</td>
                                            <td class="created_by">{{$option->name}}</td>
                                            <td class="shipping_desc">{{$option->description}}</td>

                                            <td id="include_in_total" class="include_in_total"><input
                                                    type="checkbox" id="includeintotal"
                                                    <?php if ($option->include_in_total == 1) echo "checked"; ?> disabled>
                                            </td>
                                            <td class="cost text-right" data-value="{{ $option->cost }}"
                                                id="cost_{{ $count }}">${{$option->cost}}</td>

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



                            <!-- Attachment Modal -->
                            <div class="modal fade" id="edit-modal-transaction" tabindex="-1" role="dialog"
                                 aria-labelledby="edit-modal-label"
                                 aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="edit-modal-label">Edit Transaction</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                                    aria-hidden="true">&times;</span>
                                            </button>
                                        </div>

                                        <form method='post' action='' enctype="multipart/form-data"
                                              id="edittransactionoptions">
                                            <div class="modal-body" id="attachment-body-content">

                                                <div class="card text-white bg-dark mb-0">
                                                    <div class="card-body">
                                                        <!-- desc -->
                                                        <div class="form-group">
                                                            <label class="col-form-label"
                                                                   for="modal-input-id">Date</label>
                                                            <input type="date" name="modal-input-date"
                                                                   class="form-control"
                                                                   id="modal-input-date" required>
                                                        </div>
                                                        <!-- /desc -->
                                                        <!-- Take -->
                                                        <div class="form-group">

                                                            <label for="paymentmethod" class="col-form-label">Payment
                                                                Method</label>

                                                            <select class="form-control"
                                                                    name="modal-input-paymentmethod"
                                                                    id="modal-input-paymentmethod"
                                                                    required>
                                                                <option value="">None</option>
                                                                <option value="Direct Bank Account Payment">Bank Account
                                                                    Payment
                                                                </option>
                                                                <option value="Direct Credit Cad Payment">Credit/Debit
                                                                    Card
                                                                    Payment

                                                                </option>
                                                                {{-- <option value="One-Off Payment">One-Off Payment</option>--}}
                                                            </select>
                                                        </div>
                                                        <!-- /Take -->
                                                        <!-- dealer_price -->
                                                        <div class="form-group">
                                                            <label class="col-form-label"
                                                                   for="modal-input-transactionid">Transaction ID
                                                            </label>
                                                            <input type="text" name="modal-input-transactionid"
                                                                   class="form-control"
                                                                   id="modal-input-transactionid" required>
                                                        </div>

                                                        <div class="form-group">

                                                            <label for="paymentmethod" class="col-form-label">Bank
                                                                Account
                                                            </label>

                                                            <select class="form-control" id="bank_account_modal"
                                                                    name="bank_account_modal" required>

                                                                <option value="">Select Bank Account</option>
                                                                @foreach ($bankaccounts as $data)
                                                                    <option
                                                                        value="{{$data->id}}">
                                                                        {{$data->account_name}} - {{$data->currency}}
                                                                        - {{substr($data->account_number, -4)}}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>


                                                        <div class="form-group">
                                                            <label class="col-form-label"
                                                                   for="modal-input-internalreference">Internal Invoice
                                                                Reference
                                                            </label>
                                                            <input type="text" name="modal-internalreference"
                                                                   class="form-control"
                                                                   id="modal-internalreference" required>
                                                        </div>


                                                    </div>
                                                </div>
                                                <input type="hidden" name="modal-transaction_id" class="form-control"
                                                       id="modal-transaction_id"
                                                       required>
                                                <input type="hidden" name="_token" class="form-control" id="_token"
                                                       value="{{csrf_token()}}"/>

                                                <input type="hidden" name="order_id" class="form-control" id="order_id"
                                                       value="{{$orders[0]->order_id}}"/>

                                            </div>
                                        </form>

                                        <div class="modal-footer">
                                            <button type="button" class="btn green-btn" id="edit-submit-transaction"
                                                    data-dismiss="modal">Update
                                            </button>
                                            <button type="button" class="btn red-btn" data-dismiss="modal">Close
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Attachment Modal -->
                        </div>
                    </div>
                    <div class="tab-pane fade {{ (old('tabpart') ?? session('tabpart')) == 'history-tab' ? 'show active' : '' }}"
                         id="history" role="tabpanel" aria-labelledby="history-tab">
                        <h3>{{ $orgsettings->part ?? 'Part' }} Logs</h3>
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Description</th>
                                <th scope="col">User</th>
                                <th scope="col">Agent</th>
                                <th scope="col">IP</th>
                                <th scope="col">DateTime</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($orderLogs as $key => $log)
                                <tr>
                                    <td>{{$log->id}}</td>
                                    <td><?php echo html_entity_decode($log->subject); ?></td>
                                    <td>{{ $log->user_id }}</td>
                                    <td class="text-danger">{{ $log->agent }}</td>
                                    <td class="text-warning">{{ $log->ip }}</td>
                                    <td>

                                        {{ \Carbon\Carbon::parse($log->created_at,'UTC')->timezone($userTz)->format('F j, Y, g:i a') }}

                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="tab-pane fade {{ (old('tabpart') ?? session('tabpart')) == 'xero-tab' ? 'show active' : '' }}"
                         id="xero"
                         role="tabpanel" aria-labelledby="xero-tab">
                        <?php //if ($orders[ 0 ]->dc_order != "" ) { ?>
                        {!! Form::model($orders[0], ['route' => ['xeroapi.updateparts', $orders[0]->order_id], 'method'=>'POST', 'id' => 'xeropart-edit-form']) !!}

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="ProjectName">Project Name</label>
                                <input type="text" class="form-control" id="project_name" name="project_name"
                                       value="{{ $projectname }}"
                                       placeholder="Project Name" disabled>
                            </div>
                        </div>

                        <?php if ($xerocontacts){ ?>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="xerocontact">Contact</label>
                                <select id="xerocontact" class="form-control"
                                        name="xerocontact" <?php if ($projectname != "") {
                                    echo "disabled";
                                } ?>>
                                    <option value="">Select Contact</option>
                                    @foreach ($xerocontacts as $data)
                                        <option
                                            value="{{$data['contact_id']}}" {{ ($data['contact_id'] == @$contact_id) ?'selected':'' }}>
                                            {{$data['name']}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                            <?php //} ?>
                        <input type="hidden" name="xero_id" id="xero_id" value="{{@$xero_id}}">

                        <br/>

                        <div class="form-group">
                                <?php if ($projectname == "") { ?>
                            <button name="todo" type="submit" class="btn green-btn" value="createxero">Create Project
                            </button>
                            <?php } else{ ?>
                            <button name="todo" type="submit" class="btn green-btn" value="updatexero">Update Project
                            </button>
                            <?php } ?>
                        </div>
                        {!! Form::close() !!}
                        <?php } ?>

                    </div>

                    <div class="tab-pane fade {{ (old('tabpart') ?? session('tabpart')) == 'adminnotes-tab' ? 'show active' : '' }}"
                         id="adminnotes" role="tabpanel" aria-labelledby="adminnotes-tab">
                        <div id="adminnotes_details" class="col-md-12">
                            <div class="table-responsive">
                                <div class="">
                                    <span><strong>Notes</strong></span>
                                    <button class="btn green-btn btn-main" href="#"
                                            id="add_admin_notes">Add
                                        Note
                                    </button>
                                </div>
                                <br>
                                <table class="table table-on-create" id="adminotes-table">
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

                                    @foreach($adminnotes as $value => $option)
                                        {{--  {{ dump($data[$value]) }}--}}
                                        <tr class="data-row" id="tr_{{$count}}">
                                                <?php //dd($data); ?>
                                            <td>{{--<a id="edit-notes" href="javascript:;"
                                                       data-item-id="{{ $option->id}}"
                                                       title="Edit"><i class="fas fa-edit"></i></a>--}}
                                                &nbsp;
                                                <a title="Delete" href="javascript:;"
                                                   onclick="return  deleteAdminNotesRow($(this), {{ $count }})"
                                                   id="notes-delete">
                                                    <i class="fas fa-trash"></i>
                                                </a></td>
                                            <td class="c">{{ $count }}</td>
                                            <td style="display: none;"
                                                class="result_id">{{ $option->id}}</td>
                                            <td class="created_from">

                                                {{ \Carbon\Carbon::parse($option->created_at,'UTC')->timezone($userTz)->format('m/d/Y') }}
                                                   </td>
                                            <td class="created_by">{{$option->name}}</td>
                                            <td class="notes_desc preserveLines">{{$option->notes}}</td>

                                                <?php $count++; ?>
                                        </tr>
                                    @endforeach

                                </table>
                            </div>
                        </div>

                        <div class="modal fade" id="addadmin_notes" tabindex="-1" role="dialog"
                             aria-labelledby="addadmin_notes-label"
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
                                                       for="modal-input-admin-id">Note:</label>
                                                <textarea class="form-control rounded-0 preserveLines"
                                                          name="adminnote-description"
                                                          id="adminnote-description" rows="10"></textarea>
                                            </div><!-- /desc -->

                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn green-btn" id="adminnote-submit"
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
                                    <button type="button" class="btn green-btn" id="image-submit">Download All</button>
                                </a>
                                <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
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
                                <h5 class="modal-title" id="edit-modal-label">Parts Search</h5>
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
                                                <label for="parts"><strong>Manufacturer</strong></label>
                                                <select id="parts" class="form-control" name="parts">
                                                    <option value="" disabled selected value>Select Manufacturer
                                                    </option>

                                                    <option value="{{$orders[0]->manufacturer_id }}"
                                                            name="{{$orders[0]->manufacturer_name}}">
                                                        {{$orders[0]->manufacturer_name}}
                                                    </option>
                                                    {{--@foreach ($user_parts as $key => $parts)
                                                        <option value="{{$parts->id}}" name="{{$parts->name}}">
                                                            {{$parts->name}}
                                                        </option>
                                                    @endforeach--}}
                                                </select>
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="years"><strong>Years</strong></label>
                                                <select id="partyears" class="form-control" name="partyears">
                                                </select>
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="models"><strong>Model</strong></label>
                                                <select id="partmodels" class="form-control" name="partmodels">
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="models-options"><strong>Model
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
                                                        <th>Mfg Part#</th>
                                                        <th>Category</th>
                                                        <th>{{ $orgsettings->part ?? 'Part' }} Description</th>
                                                        <th>Note</th>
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
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}"
              defer>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
    @endpush

    @push('scripts')
        {{--<script src="//code.jquery.com/jquery-1.12.4.js"></script>
        <script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>--}}
        {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>--}}
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>

        @php
            $tabGroups = [
                'tabpart' => session()->get('tabpart', 'home-tab'),
                'subtabpart' => session()->get('subtabpart_home', 'notes-tab'),
                'subtabprofile' => session()->get('subtabpart_invoice', 'summary-tab'),
            ];
        @endphp

        <script>
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.copy-row');
                if (!btn) return;

                const group = btn.closest('.form-group');
                const input = group.querySelector('input.form-control');
                if (!input || !input.value.trim()) return;

                const textarea = document.createElement('textarea');
                textarea.value = input.value.trim();
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);

                btn.classList.add('show-tooltip');
                setTimeout(() => btn.classList.remove('show-tooltip'), 1000);
            });


            document.getElementById('update-form1').addEventListener('click', function(e) {

                let selected = document.querySelector('input[name="ship_option"]:checked');

                if (!selected) {
                    e.preventDefault();
                    document.getElementById('ship_option_error').style.display = 'block';

                    // Scroll to error
                    document.getElementById('ship_option_error').scrollIntoView({behavior:'smooth'});
                }
            });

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
        </script>


        <script>
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.copy-tracking');
                if (!btn) return;

                const td = btn.closest('.track_id');
                const textEl = td.querySelector('.tracking-text');
                if (!textEl) return;

                const value = textEl.innerText.trim();

                const textarea = document.createElement('textarea');
                textarea.value = value;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);

                // Show tooltip
                btn.classList.add('show-tooltip');

                setTimeout(() => {
                    btn.classList.remove('show-tooltip');
                }, 1200);
            });
        </script>


        <script>

            // Double click to edit discount
            $(document).on('dblclick', '.discount', function () {
                let $cell = $(this);
                let currentValue = $cell.text().trim() === '-' ? '' : $cell.text().trim();

                // Prevent multiple inputs
                if ($cell.find('input').length) return;

                // Create input element
                let $input = $('<input type="text" class="form-control form-control-sm" style="width:80px;text-align:right;">')
                    .val(currentValue)
                    .appendTo($cell.empty())
                    .focus();

                // Allow only digits, ., and %
                $input.on('input', function () {
                    let val = $(this).val().replace(/[^0-9.%]/g, '');
                    val = val.replace(/(\..*?)\..*/g, '$1');
                    val = val.replace(/%+/g, '%');
                    if (val.includes('%') && val.indexOf('%') !== val.length - 1) {
                        val = val.replace('%', '') + '%';
                    }
                    $(this).val(val);
                });

                // Handle Enter / blur (save change)
                $input.on('blur keydown', function (e) {
                    if (e.type === 'blur' || e.key === 'Enter') {
                        let newVal = $input.val().trim();
                        if (newVal === '') newVal = '-';

                        $cell.text(newVal);

                        // 🧮 Recalculate final price & subtotal for that row
                        updateRowAfterDiscount($cell.closest('tr'), newVal);

                        // Send AJAX update to backend
                        saveDiscountToServer($cell.data('id'), newVal, $cell.data('type'));
                    }
                });
            });


            // Function to recalc row subtotal when discount changes
            function updateRowAfterDiscount($row, discount) {
                let qty = parseFloat($row.find('.qty').text().trim()) || 0;
                let dealerPrice = parseFloat($row.find('.price').text().replace(/[$,]/g, '')) || 0;

                let finalPrice = dealerPrice;
                let subTotal = dealerPrice * qty;

                // 🧮 Apply discount (match backend logic)
                if (discount && discount !== '-') {
                    if (discount.includes('%')) {
                        // Percentage discount per unit
                        let percent = parseFloat(discount.replace('%', '')) || 0;
                        if (percent > 100) percent = 100; // cap
                        finalPrice = dealerPrice - (dealerPrice * percent / 100);
                        subTotal = finalPrice * qty;
                    } else if (!isNaN(parseFloat(discount))) {
                        // Flat discount applies to total, not per unit
                        let flat = parseFloat(discount);
                        if (flat > subTotal) flat = subTotal; // prevent negative totals
                        subTotal = subTotal - flat;
                        finalPrice = subTotal / qty;
                    }
                }

                // ✅ Update values in table
               // $row.find('.finalprice').text('$' + finalPrice.toFixed(2));
                $row.find('.sub').text('$' + subTotal.toFixed(2));

                // 🧾 Recalculate all totals
                recalcTotals();
            }


            // Update global totals after any row changes
            function recalcTotals() {
                let totalParts = 0;
                let retailTotal = 0;

                // 🧮 Sum up subtotal and retail totals for each row
                $('#part-table tbody tr').each(function () {
                    let sub = parseFloat($(this).find('.sub').text().replace(/[$,]/g, '')) || 0;
                    let retail = parseFloat($(this).find('.retailprice').text().replace(/[$,]/g, '')) || 0;
                    let qty = parseFloat($(this).find('.qty').text().trim()) || 0;

                    totalParts += sub;
                    retailTotal += retail * qty;
                });

                // 🧾 Update total parts
                $('#todp').text(formatNumber(totalParts));

                // 🚚 Get shipping and calculate total cost
                let shipping = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) || 0;
                let totalCost = totalParts + shipping;

                // 💰 Update total cost and retail parts
                $('#total_cost').text(formatNumber(totalCost));
                $('#total_retail_parts').text(formatNumber(retailTotal));
            }


            // Save discount via AJAX to DB
            function saveDiscountToServer(id, discount, type) {
                $.ajax({
                    url: '/parts/update-discount',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        id: id,
                        type: type, // "part" or "custom"
                        discount: discount
                    },
                    success: function (res) {
                        console.log('Discount updated:', res);
                    },
                    error: function (xhr) {
                        let msg = 'An unexpected error occurred.';
                        if (xhr.status === 422 && xhr.responseJSON?.message) {
                            msg = xhr.responseJSON.message;
                        } else if (xhr.responseJSON?.message) {
                            msg = xhr.responseJSON.message;
                        }
                        alert('❌ ' + msg);
                    }
                });
            }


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

            $(document).ready(function () {
                // Save tab to session on click
                $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                    const tabId = $(e.target).attr('id');
                    const group = $(e.target).data('tab-group') || 'tab';

                    $.post('/set-tab-session', {
                        _token: '{{ csrf_token() }}',
                        group: group,
                        tab: tabId
                    });
                });

                // Restore tabs from session
                const tabGroups = @json($tabGroups);

                Object.values(tabGroups).forEach(function (tabId) {

                    const $tabTrigger = $('#' + tabId);
                    const tabPaneId = $tabTrigger.attr('href');
                    if ($tabTrigger.length && tabPaneId) {
                        // Activate tab via Bootstrap (preferred)
                        // $tabTrigger.tab('show');

                        // Fallback: ensure classes are added manually
                        $tabTrigger.addClass('active');
                        $(tabPaneId).addClass('show active');
                    }
                });
            });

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
                    url: '/part/grid-attachments',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'order_id': {{$orders[0]->order_id}},
                        'type': 'part',

                    },
                    success: function (result) {

                        $('#attachment-grid').html(result);
                    }
                });


            }

            // import {trim} from "lodash/string";

            function deleteAttachmentRow(_this, options, count) {

                var conf = confirm("Are you sure you want to Delete Attachment ID: " + count + '?');

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var attachment_id = row.children(".result_id").text();

                    var part_id = {{$orders[0]->order_id}};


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

                    var part_id = {{$orders[0]->order_id}};


                    $(_this).closest('tr').remove();

                    let rowCount = $('#notes-table tr').length;
                    if (rowCount > 1) {
                        $('#btn-show').css('display', 'block');
                    } else {
                        $('#btn-show').css('display', 'none');
                    }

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

            function deleteAdminNotesRow(_this, count) {

                var conf = confirm("Are you sure you want to Delete Notes ID: " + count + '?');

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var note_id = row.children(".result_id").text();


                    $(_this).closest('tr').remove();


                    $.ajax({
                        url: '/adminnotes/delete-notes',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'note_id': note_id,
                            'order_id': {{$orders[0]->order_id}},
                            'type': 'part',
                        },
                        success: function (result) {

                            alert('Note Deleted');

                            var ncount = $('#adminnotescount').text().replace('(', '');

                            ncount = ncount.replace(')', '');

                            var ncounttotal = parseInt(ncount) - parseInt(1);

                            $('#adminnotescount').text('(' + ncounttotal + ')');
                        }
                    });

                }
            }

            function deletePartTracking(_this, part_id, part_type) {

                var conf = confirm("Are you sure you want to Parts Tracking ID: ?");

                if (conf == true) {

                    var row = $(_this).closest(".data-row");


                    row.children(".track_id").text('');

                    $.ajax({
                        url: '/parts/delete-trackingid',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'part_id': part_id,
                            'order_id': {{$orders[0]->order_id}},
                            'type': 'part',
                            'part_type': part_type,
                        },
                        success: function (result) {

                            alert('Tracking ID Deleted');

                            location.reload(true);

                        }
                    });

                }
            }

            $(document).on('click', '#select_allpartstrack', function () {

                var partstotal = 0;

                if (this.checked) {
                    $('.partschecktrack').each(function () {
                        this.checked = true;

                        var eVal = isNaN(parseFloat($(this).closest('tr').find('td:last-child').text().replace(/[$,]/g, '').trim())) ? parseFloat(0) : parseFloat($(this).closest('tr').find('td:last-child').text().replace(/[$,]/g, '').trim());
                        partstotal = parseFloat(partstotal) + eVal;
                    });
                } else {
                    $('.partschecktrack').each(function () {
                        this.checked = false;


                    });
                    partstotal = parseFloat(0);
                }
            });

            $(document).on('click', '.partschecktrack', function () {


                var numberOfCheckboxes = $(".partschecktrack").length;
                var numberOfCheckboxesChecked = $('.partschecktrack:checked').length;
                if (numberOfCheckboxes == numberOfCheckboxesChecked) {
                    $("#select_allpartstrack").prop("checked", true);
                } else {
                    $("#select_allpartstrack").prop("checked", false);
                }
            });
            @if(@$xero_id > 0)
            $(document).on('click', "#sendtoxero", function () {

                if (confirm("Are you sure you want to Send to Xero?")) {
                    $.ajax({
                        url: "{{url('/xero/invoicepartsendtoxero')}}",
                        type: "POST",
                        data: {

                            order_id: {{$orders[0]->order_id}},
                            xero_id: {{@$xero_id}},
                            currency: "{{@$preferences->selectcurrency[0]}}",
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            location.reload(true);
                        },
                        error: function (jqXHR, exception) {

                        },
                    });
                }


            });
            @endif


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
                        'order_id': {{$orders[0]->order_id}},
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
            $(document).on('click', "#add_admin_notes", function () {

                $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#addadmin_notes').modal(options);
            });

            $('#add_admin_notes').on('hide.bs.modal', function () {
                $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                $("#edit-form").trigger("reset");
            })

            $('#adminnote-submit').on('click', function () {

                var note_desc = $("#adminnote-description").val();

                if (note_desc == "") {
                    alert('Please enter description');
                    return false;
                }

                $.ajax({
                    url: '/adminnotes/add-new-note',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'order_id': {{$orders[0]->order_id}},
                        'note_desc': note_desc,
                        'type': 'part',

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
                        yr = dteSplit[0]; //special yr format, take last 2 digits
                        month = dteSplit[1];
                        day = dteSplit[2];

                        finalDate = month + "/" + day + "/" + yr;

                        let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                            '<td><!-- <a id="edit-notes" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> --> &nbsp;' +
                            '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAdminNotesRow($(this), ' + table_counter + ')" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash"></i></a></td>' +
                            '<td class="c">' + table_counter + '</td>' +
                            '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                            '<td class="created_date">' + finalDate + '</td>' +
                            '<td class="created_by">' + result.name + '</td>' +
                            '<td id="notes_desc" class="notes_desc preserveLines" data-value="' + result + '">' + result.notes + '</td>' +
                            '</tr>';

                        $("#adminnote-description").val('');
                        $('#adminotes-table').append(html);

                        var ncount = $('#adminnotescount').text().replace('(', '');

                        ncount = ncount.replace(')', '');

                        var ncounttotal = parseInt(ncount) + parseInt(1);

                        $('#adminnotescount').text('(' + ncounttotal + ')');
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

                        order_id: {{$orders[0]->order_id}},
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

                            window.open('/part-admin-dashboard/{{$orders[0]->order_id}}/invoicepdf?show=1&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                        } else if (data == "BSB" && currency.length == 2) {

                            window.open('/part-admin-dashboard/{{$orders[0]->order_id}}/invoicepdf?show=2&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                        } else if (data == "SWIFT" && (currency[0] == "USD")) {

                            window.open('/part-admin-dashboard/{{$orders[0]->order_id}}/invoicepdf?show=3&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                        } else if (data == "BSB" && (currency[0] == "AUD")) {

                            window.open('/part-admin-dashboard/{{$orders[0]->order_id}}/invoicepdf?show=4&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                        } else if (data == "SWIFT" && (currency[0] == "AUD")) {

                            window.open('/part-admin-dashboard/{{$orders[0]->order_id}}/invoicepdf?show=5&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                        } else if (data == "BSB" && (currency[0] == "USD")) {

                            window.open('/part-admin-dashboard/{{$orders[0]->order_id}}/invoicepdf?show=6&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                        }
                    },
                    error: function (jqXHR, exception) {

                    },
                });
            });

            $('#selectcurrency').select2({
                placeholder: "Select",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                }
            });

            $(document).on('click', "#invoicedcsubmit", function (e) {

                var data = $("#selectinvoice").val();

                var currency = $("#selectcurrency").val();


                if (currency == "") {
                    alert('Please select one  option');
                    return false;
                    e.preventDefault();
                }

                if (data == "") {
                    alert('Please select one Bank option');
                    return false;
                    e.preventDefault();
                }
                var showexchange = 0;
                var showcurrency = 1;
                @if( @$invoice->exchange_rate != "")


                var exchange = $("#selectexchange").val();
                if (exchange == "") {
                    alert('Please select Exchange Rate');
                    return false;
                    e.preventDefault();

                }
                showexchange = exchange;


                if (showcurrency == "") {
                    alert('Please select Currency');
                    return false;
                    e.preventDefault();

                }
                showcurrency = $("#showcurrency").val();
                @endif


                if (data == "SWIFT" && currency.length == 2) {

                    window.open('/part-admin-dashboard/{{$orders[0]->order_id}}/invoicepdf?show=1&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                } else if (data == "BSB" && currency.length == 2) {

                    window.open('/part-admin-dashboard/{{$orders[0]->order_id}}/invoicepdf?show=2&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                } else if (data == "SWIFT" && (currency[0] == "USD")) {

                    window.open('/part-admin-dashboard/{{$orders[0]->order_id}}/invoicepdf?show=3&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                } else if (data == "BSB" && (currency[0] == "AUD")) {

                    window.open('/part-admin-dashboard/{{$orders[0]->order_id}}/invoicepdf?show=4&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                } else if (data == "SWIFT" && (currency[0] == "AUD")) {

                    window.open('/part-admin-dashboard/{{$orders[0]->order_id}}/invoicepdf?show=5&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                } else if (data == "BSB" && (currency[0] == "USD")) {

                    window.open('/part-admin-dashboard/{{$orders[0]->order_id}}/invoicepdf?show=6&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                }


                // $('#selectinvoice').val([]).trigger('change');
                $('#ShowInvoiceSelect').modal('hide');


            });


            $(document).on('click', "#usereditredirect", function () {
                window.open("{{env('APP_URL')}}/users/{{$orders[0]->userid}}/edit?page=dealer", "_blank");
            });
            /**
             * for showing edit item popup
             */
            $(document).on('click', "#edit-transaction-item", function () {
                $(this).addClass('edit-transaction-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#edit-modal-transaction').modal(options)
            });

            $(document).on('click', "#part-searching", function () {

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
                /*$('#parts').val('');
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
                    url: '/PartsAdmin/fetchChild',
                    type: 'POST',
                    async: false,
                    data: {
                        part_id: parent_id,
                        user_id: <?= $orders[ 0 ]->user_id ?>,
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

            $('#currency').on('change', function () {
                var currency = this.value;
                if (currency == "") {
                    alert("Please Select Currency");
                    $('#amount').val('');
                }
                if (currency == "usd") {
                    $('#amount').val({{@$balance_amount}});
                }
                if (currency == "aud") {
                    @if(@$aud_balance > 0)

                    $('#amount').val({{$aud_balance}});
                    @else

                    $('#amount').val(0);
                    @endif


                }

            });
            $('#parts').on('change', function () {
                var idBoat = this.value;
                // $("#partyears").html('');
                // $("#partmodels").html('');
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
                        let user_id = <?= $orders[ 0 ]->user_id ?>;
                        var table = $('#part_desc').DataTable({
                            "order": [[1, "asc"]],
                            "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                            processing: true,
                            serverSide: false,
                            ajax: {
                                url: "{{ route('partssearch.searchuser') }}",
                                method: 'POST',
                                data: function (d) {
                                    d.partmanufacture = {{ $orders[0]->manufacturer_id }},
                                        d.user_id = user_id,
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
                var manufacture_id = $('#parts').val();

                //  $("#partmodels").html('');
                //  $("#part-models-options").html('');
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

                        $("#parts").prop("disabled", true);

                        $('#part_desc').DataTable().destroy();

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });
                        let user_id = <?= $orders[ 0 ]->user_id ?>;
                        var table = $('#part_desc').DataTable({
                            "order": [[1, "asc"]],
                            "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                            processing: true,
                            serverSide: false,
                            ajax: {
                                url: "{{ route('partssearch.searchuser') }}",
                                method: 'POST',
                                data: function (d) {
                                    d.partmanufacture = {{ $orders[0]->manufacturer_id }},
                                        d.user_id = user_id,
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
                var manufacture_id = {{ $orders[0]->manufacturer_id }};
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
                            let user_id = <?= $orders[ 0 ]->user_id ?>;
                            var table = $('#part_desc').DataTable({
                                "order": [[1, "asc"]],
                                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                processing: true,
                                serverSide: false,
                                ajax: {
                                    url: "{{ route('partssearch.searchuser') }}",
                                    method: 'POST',
                                    data: function (d) {
                                        d.partmanufacture = {{ $orders[0]->manufacturer_id }},
                                            d.user_id = user_id,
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

                //   $("#partmodels").prop("disabled", true);

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                let user_id = <?= $orders[ 0 ]->user_id ?>;
                var table = $('#part_desc').DataTable({
                    "order": [[1, "asc"]],
                    "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                    processing: true,
                    serverSide: false,
                    ajax: {
                        url: "{{ route('partssearch.searchuser') }}",
                        method: 'POST',
                        data: function (d) {
                            d.partmanufacture = {{ $orders[0]->manufacturer_id }},
                                d.user_id = user_id,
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

                const el = $(".parts-item-trigger-clicked");
                const row = el.closest(".data-row");

                const mfgpart = row.children(".mfg_part").text();
                const backorder = row.children(".back_ordered").text();
                const desc = row.children(".description").text();
                const part_id = $(this).attr('data-item-id');
                const manufacturer_id = {{ $orders[0]->manufacturer_id }};
                const user_id = {{ $orders[0]->user_id }};
                const order_id = {{ $orders[0]->order_id }};
                const qty = 1;

                // warn if back ordered
                if (backorder === "Yes") {
                    alert("The {{ $orgsettings->part ?? 'Part' }} " + desc + " is Back Ordered");
                    return;
                }

                // find next table row index
                let last_counter = $('#part-table tr').last().attr('id');
                let table_counter = (last_counter && last_counter.includes("_"))
                    ? parseInt(last_counter.split("_")[1]) + 1
                    : 1;

                const year_id = $('#partyears').val();
                const model_id = $('#partmodels').val();
                const year_name = $('#year_name').val();
                const model_name = $('#model_name').val();
                const final_amount = parseFloat($('#todp').text().replace(/[$,]/g, ''));

                $.ajax({
                    url: '/parts/supersedcheck',
                    type: 'POST',
                    dataType: 'json',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: { part_id: part_id },
                    success: function (response) {
                        let res = response.part;

                        // 🟢 CASE 1: Superseded part
                        if (res && res.supersed == 0) {
                            if (confirm("{{ $orgsettings->part ?? 'Part' }} " + mfgpart + " has been superseded by {{ $orgsettings->part ?? 'Part' }} " + res.mfg_part + ". Would you like to add the superseding part?")) {
                                addPartToTable(res.id, user_id, year_id, model_id, year_name, model_name, order_id, qty, table_counter);
                            }
                        }
                        // 🟢 CASE 2: Normal part
                        else {
                            addPartToTable(part_id, user_id, year_id, model_id, year_name, model_name, order_id, qty, table_counter);
                        }
                    },
                    error: function (xhr) {
                        console.error("❌ Supersed check failed:", xhr.responseText);
                    }
                });
            });


            // 🧩 helper to insert new row
            function addPartToTable(part_id, user_id, year_id, model_id, year_name, model_name, order_id, qty, table_counter) {
                $.ajax({
                    url: '/parts/api-edit-update-table/' + part_id + '/' + user_id,
                    type: 'POST',
                    dataType: 'json',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: {
                        quantity: qty,
                        year_id: year_id,
                        model_id: model_id,
                        year: year_name,
                        model: model_name,
                        order_id: order_id,
                    },
                    success: function (result) {
                        let dealer_price = '$' + (result.dealer_price).toFixed(2);
                        let sub_total = '$' + (qty * result.dealer_price).toFixed(2);
                        let retail_price = '$' + (result.retail_price).toFixed(2);
                        let imagename = result.image;
                        let image = imagename
                            ? `<a id="show-image" data-item-id="${result.part_option_id}" title="${result.part_description}"><i class="fas fa-paperclip"></i></a>`
                            : "";
                        let back_order = result.back_ordered;
                        let color = (back_order === "Yes") ? "red" : "white";

                        // 🔹 Build table row HTML (includes discount column)
                        let html = `
                <tr class="data-row" id="tr_${table_counter}" data-counter="${table_counter}">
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

                    <!-- 🆕 Discount Column -->
                    <td class="discount text-right" data-id="${result.id}" data-type="part">-</td>

                    <td class="retailprice text-right" id="retailprice_${result.id}">${retail_price}</td>
                    <td class="sub text-right" id="sub_${table_counter}">${sub_total}</td>

                    <td>
                        <a id="edit-item" href="javascript:;" data-item-id="${result.id}" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a> &nbsp;
                        <a class="fid" title="Delete" href="javascript:;"
                           onclick="return deletePartTableRow($(this), ${result.id}, 'part', ${result.part_option_id})"
                           id="part-table-delete" data-id="${result.id}">
                            <i class="far fa-trash-alt"></i>
                        </a>
                    </td>

                    <td style="display:none;" class="part_type">part</td>
                    <td style="display:none;" class="edit_id">${result.id}</td>
                </tr>`;

                        $('#part-table').append(html);

                        // 🧮 Update totals
                        let price = parseFloat(result.dealer_price) * qty;
                        let retailprice = parseFloat(result.retail_price) * qty;

                        let final_price = parseFloat($('#todp').text().replace(/[$,]/g, '')) + price;
                        let total_cost = parseFloat($('#total_cost').text().replace(/[$,]/g, '')) + price;
                        let total_retail_parts = parseFloat($('#total_retail_parts').text().replace(/[$,]/g, '')) + retailprice;

                        $('#todp').text(formatNumber(final_price));
                        $('#total_cost').text(formatNumber(total_cost));
                        $('#total_retail_parts').text(formatNumber(total_retail_parts));
                        $('#btn-show').css('display', 'block');
                    },
                    error: function (xhr) {
                        console.error("❌ Error adding part:", xhr.responseText);
                    }
                });
            }



            $('#xerocontact').select2({
                placeholder: "Select",
                width: "resolve",
                dropdownPosition: 'below',
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                }
            });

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
                        let manufacture = {{$orders[0]->manufacturer_id}};
                        let manufacture_text = "{{$orders[0]->manufacturer_name}}";
                        //let order_id = $('#hull_id').val();
                        // let year_id = $('#year_id').val();
                        //let model_id = $('#model_id').val();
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
                    tags: true,

                    cache: true
                },
                // templateResult: formatRepo,
                // templateSelection: formatRepoSelection
            });
            $('#bank_account').select2();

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
                                $('#showdd-image').html('<a id="show-image" data-item-id="'+res.id+'" title=""><i class="fas fa-paperclip"></i></a>')
                            }else {
                                $('#showdd-image').html('');
                            }
                        }else {

                            if(result.catalog_image || result.model_image)
                            {
                                $('#showdd-image').html('<a id="show-image" data-item-id="'+part_id+'" title=""><i class="fas fa-paperclip"></i></a>')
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

            $('#year_id').on('change', function () {
                let year_id = $('#year_id option:selected').val();
                let manufacture_id = {{$orders[0]->manufacturer_id}};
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

            let date = new Date();
            let strDate = date.getFullYear() + '/' + (date.getMonth() + 1) + '/' + date.getDate();
            let strDateTime = date.getFullYear() + '/' + (date.getMonth() + 1) + '/' + date.getDate() + ' ' + date.getHours() + ':' + date.getMinutes() + ':' + date.getSeconds();
            //console.log(strDate)
            //console.log(strDateTime)

            function deletePartTableRow(_this, pid, type, part_option_id) {

                var row = $(_this).closest(".data-row");
                var desc = row.children(".desc").text();
                var conf = confirm("Are you sure you want to Delete {{ $orgsettings->part ?? 'Part' }} " + desc + '?');


                if (conf == true) {
                    //  let existing_total = $('#todp').text().replace(/[$,]/g, '');
                    let existing_total = parseFloat($("#todp").text().replace(/[$,]/g, ''));

                    var quantity = row.children(".qty").text();
                    var price = row.children(".price").text().replace(/[$,]/g, '');

                    var p = parseFloat(price) * parseInt(quantity);

                    var final_toal = existing_total - p;

                    if (final_toal < 0) {
                        $('#todp').text(0);
                    } else {
                        // $('#todp').text(('$' + final_toal.toFixed(2)));
                        $("#todp").text(formatNumber(final_toal));
                    }


                    $(_this).closest('tr').remove();

                    let rowCount = $('#part-table tr').length;
                    if (rowCount > 1) {
                        $('#btn-show').css('display', 'block');
                    } else {
                        $('#btn-show').css('display', 'none');
                    }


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
                            order_id: {{$orders[0]->order_id}},
                            part_option_id: part_option_id,
                            final_amount: final_toal,
                        },
                        success: function (result) {

                            // alert('Part Deleted');


                        }
                    });
                }

            }

            $('#sel1').select2();
            $('#year_id').select2();
            $('#model_id').select2();

            $('#tracking_id').on('click', function (e) {

                var options = {
                    'backdrop': 'static'
                };
                $('#partstracking').modal(options)
            });
            $('#partstrackform').on('submit', function (e) {
                e.preventDefault(); // Prevent default form submission


                //$(document).on('click', '#tracking-submit', function () {
                var tracking_id = $("#trackparts_id").val();
                if (tracking_id == "") {
                    alert('Tracking ID Cannot be Empty');
                    //$("#trackparts_id").focus();
                    return false;
                }

                $.ajax({
                    url: "{{ route('warrantyclaimsadmin.updatepartstrack') }}",
                    type: "POST",
                    dataType: 'json',
                    data: {
                        order_id: {{$orders[0]->order_id}},
                        form_data: $('#partstrackform').serialize(),
                        type: "part",
                        email_type: "part_tracking_email",
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        location.reload(true);
                    }
                });

            });

            $('#other_banking_account').select2({
                placeholder: "Select",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                }
            });
            $(document).ready(function () {


                $(document).on('change', '#share_dc', function () {
                    let shareStatus = $(this).is(':checked') ? 1 : 0;
                    let prefId = $(this).data('value');

                    $.ajax({
                        url: '/update-share-invoice/' + prefId,
                        method: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            share_dc: shareStatus,
                            type: 'part',
                        },
                        success: function (response) {
                            alert('Share status updated');
                        },
                        error: function () {
                            alert('Something went wrong');
                        }
                    });
                });

                // Show/hide based on checkbox on load
                if ($('#other_banking_enabled').is(':checked')) {
                    $('#other_banking_section').show();
                }

                // Toggle on checkbox change
                $('#other_banking_enabled').on('change', function () {
                    if ($(this).is(':checked')) {
                        $('#other_banking_section').slideDown();
                    } else {
                        $('#other_banking_section').slideUp();
                        $('#other_banking_account').val('');
                    }
                });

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

                $('#modal-input-discount-new').on('input blur', function () {
                    let value = $(this).val().trim();
                    let $input = $(this);

                    if (value === "") {
                        $input.removeClass('is-invalid is-valid');
                        return;
                    }

                    const discountPattern = /^(\d+(\.\d+)?%?)$/;

                    if (!discountPattern.test(value)) {
                        $input.addClass('is-invalid').removeClass('is-valid');
                        return;
                    }

                    let num = parseFloat(value.replace('%', ''));
                    if (value.includes('%')) {
                        if (num > 100) {
                            $input.addClass('is-invalid').removeClass('is-valid');
                            return;
                        }
                    } else if (num < 0) {
                        $input.addClass('is-invalid').removeClass('is-valid');
                        return;
                    } else {
                        $input.removeClass('is-invalid').addClass('is-valid');
                    }
                });


                $('#new-submit').on('click', function (event) {
                    event.preventDefault();

                    var partdesc = $('input[name="modal-input-desc-new"]').val().trim();
                    var mfgpart = $('input[name="modal-input-mfg-new"]').val().trim();
                    var quantity = parseFloat($('input[name="modal-input-qty-new"]').val()) || 1;
                    var uom = $('input[name="modal-input-uom-new"]').val().trim();
                    var mfgcommnt = $('input[name="modal-input-mfg-comment-new"]').val().trim();
                    var dealerprice = parseFloat($('input[name="modal-input-dealer_price-new"]').val());
                    var retailprice = parseFloat($('input[name="modal-input-retail_price-new"]').val());
                    var discountInput = $('#modal-input-discount-new').val().trim(); // 🆕 Discount field
                    var order_id = {{ $order->order_id }};

                    if (partdesc === "") {
                        alert("Please enter {{ $orgsettings->part ?? 'Part' }} Description");
                        return false;
                    }
                    if (isNaN(dealerprice) || dealerprice <= 0) {
                        alert("Please enter a valid Dealer Price");
                        return false;
                    }
                    if (isNaN(retailprice) || retailprice <= 0) {
                        alert("Please enter a valid Retail Price");
                        return false;
                    }

                    if (discountInput !== "") {
                        const discountPattern = /^(\d+(\.\d+)?%?)$/;
                        if (!discountPattern.test(discountInput)) {
                            alert("Invalid discount format. Enter a number for flat discount or add % for percentage discount (e.g. 50 or 10%).");
                            return false;
                        }
                        let discountValue = parseFloat(discountInput.replace('%', ''));
                        if (discountInput.includes('%')) {
                            if (discountValue > 100) {
                                alert("Percentage discount cannot exceed 100%.");
                                return false;
                            }
                        }
                    }


                    // Step 1️⃣ Base subtotal before discount
                    let baseSubtotal = dealerprice * quantity;

                    // Step 2️⃣ Apply discount AFTER multiplying
                    let discountValue = 0;
                    let discountType = null;
                    let finalSubtotal = baseSubtotal;

                    if (discountInput !== "") {
                        if (discountInput.includes('%')) {
                            discountType = 'percent';
                            discountValue = parseFloat(discountInput.replace('%', '')) || 0;
                            if (discountValue > 100) {
                                alert("Percentage discount cannot exceed 100%");
                                return false;
                            }
                            finalSubtotal = baseSubtotal - (baseSubtotal * (discountValue / 100));
                        } else if (!isNaN(discountInput)) {
                            discountType = 'flat';
                            discountValue = parseFloat(discountInput);
                            if (discountValue > baseSubtotal) {
                                alert("Flat discount cannot exceed total price");
                                return false;
                            }
                            finalSubtotal = baseSubtotal - discountValue;
                        }
                    }

                    if (finalSubtotal < 0) finalSubtotal = 0;

                    // Step 3️⃣ Calculate final price per unit (for display)
                    let finalPricePerUnit = finalSubtotal / quantity;

                    // Step 4️⃣ Determine next row index
                    var table_counter = 0;
                    var lastcounter = $('#part-table tr').last().attr('id');
                    if (typeof lastcounter !== "undefined" && lastcounter !== "") {
                        let last = lastcounter.split("_")[1];
                        table_counter = parseInt(last) + 1;
                    } else {
                        table_counter = 1;
                    }

                    // Step 5️⃣ AJAX: Save to DB
                    $.ajax({
                        url: "{{ url('PartsModelSpecs/add-specs-custom') }}",
                        type: "POST",
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            order_id: order_id,
                            partdesc: partdesc,
                            mfgpart: mfgpart,
                            mfgcommnt: mfgcommnt,
                            quantity: quantity,
                            uom: uom,
                            dealerprice: dealerprice,
                            retailprice: retailprice,
                            discount: discountValue + (discountType === 'percent' ? '%' : ''),
                            finalprice: finalPricePerUnit,
                        },
                        success: function (result) {
                            let type = "custom";
                            let discountText = result.discount || (discountValue ? (discountType === 'percent' ? discountValue + '%' : '$' + discountValue) : '-');

                            let html = `
                <tr class="data-row" id="tr_${table_counter}" data-counter="${table_counter}">
                    <td class="c">${table_counter}</td>
                    <td class="result_id" style="display:none;">${result.id}</td>
                    <td class="image"></td>
                    <td class="desc">${result.part_description}</td>
                    <td class="track_id"></td>
                    <td class="mfg_part">${result.mfg_part}</td>
                    <td id="qty_${table_counter}" class="qty" data-value="${quantity}">${quantity}</td>
                    <td class="uom">${result.uom}</td>
                    <td class="note">${result.mfg_comment}</td>
                    <td class="price text-right" id="price_${result.id}">$${dealerprice.toFixed(2)}</td>
                    <td class="discount text-right">${discountText}</td>
                    <td class="retailprice text-right" id="retailprice_${result.id}">$${retailprice.toFixed(2)}</td>
                    <td class="sub text-right" id="sub_${table_counter}">$${finalSubtotal.toFixed(2)}</td>
                    <td>
                        <a id="edit-item" href="javascript:;" data-item-id="${result.id}" title="Edit"><i class="fas fa-edit"></i></a>
                        &nbsp;
                        <a class="fid" title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this), ${result.id}, '${type}')" id="part-table-delete" data-id="${result.id}">
                            <i class="far fa-trash-alt"></i>
                        </a>
                    </td>
                    <td style="display:none;" class="part_type">${type}</td>
                    <td style="display:none;" class="edit_id">${result.id}</td>
                </tr>
            `;

                            $('#part-table').append(html);

                            // Step 6️⃣: Update totals
                            let currentTotalParts = parseFloat($('#todp').text().replace(/[$,]/g, '')) || 0;
                            let newTotalParts = currentTotalParts + finalSubtotal;
                            $('#todp').text(formatNumber(newTotalParts));

                            let shipping_total = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) || 0;
                            let total_cost = newTotalParts + shipping_total;
                            $('#total_cost').text(formatNumber(total_cost));

                            alert('✅ New Part Added');
                        },
                        error: function (xhr) {
                            let msg = xhr.responseJSON?.message || 'Error adding part.';
                            alert('❌ ' + msg);
                        }
                    });
                });




                $("#reset_invoice_prefernces").on("click", function (e) {

                    $.ajax({
                        url: "{{url('invoice/dcpreferencesreset')}}",
                        type: "POST",
                        data: {
                            data: "reset",
                            order_id: {{$orders[0]->order_id}},
                            ordertype: "part",
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            alert('Preferences Reset');
                            location.reload(true);

                        },
                        error: function (jqXHR, exception) {

                        },
                    });

                    e.preventDefault();

                });

                $("#invoice_preferences").on("submit", function (e) {


                    var dataString = $(this).serialize();


                    $.ajax({
                        url: "{{url('invoice/dcpreferences')}}",
                        type: "POST",
                        data: {
                            data: dataString,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            alert('Preferences Updated');
                            location.reload(true);

                        },
                        error: function (jqXHR, exception) {

                        },
                    });

                    e.preventDefault();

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


                $('#edit-modal-transaction').on('hide.bs.modal', function () {
                    $('.edit-transaction-trigger-clicked').removeClass('edit-transaction-trigger-clicked')
                    $("#edittransactionoptions").trigger("reset");
                });

                // on modal show
                $('#edit-modal-transaction').on('show.bs.modal', function () {
                    var el = $(".edit-transaction-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");
                    // get the data

                    var transaction_id = el.data('item-id');
                    var dateadded = row.children(".date_added").text();
                    var paymenthod = $.trim(row.children(".paymentmethod").text());
                    var transactionid = row.children(".transactionid").text();

                    var bankaccountid = row.children(".bankaccountid").text();
                    var internal_reference = row.children(".internal_reference").text();

                    // fill the data in the input fields
                    $("#modal-input-date").val(dateadded);
                    $("#modal-input-paymentmethod").val(paymenthod);
                    $("#modal-input-transactionid").val(transactionid);
                    $("#modal-transaction_id").val(transaction_id);
                    $("#modal-internalreference").val(internal_reference);
                    $("#bank_account_modal").val(bankaccountid);

                });

                $('#edit-submit-transaction').on('click', function (event) {

                    var el = $(".edit-transaction-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");
                    var date_added = $("#modal-input-date").val();
                    var paymentmethod = $("#modal-input-paymentmethod").val();
                    var transaction_id = $("#modal-input-transactionid").val();

                    var transactionid = $("#modal-transaction_id").val();

                    var bankaccountid = $("#bank_account_modal").val();
                    var internal_reference = $("#modal-internalreference").val();

                    var datanew = new FormData(document.getElementById("edittransactionoptions"));
                    datanew.append('transactionid', transactionid);
                    datanew.append('date_added', date_added);
                    datanew.append('paymentmethod', paymentmethod);
                    datanew.append('transaction_id', transaction_id);
                    datanew.append('bankaccountid', bankaccountid);
                    datanew.append('internal_reference', internal_reference);

                    $.ajax({
                        url: "{{url('TransactionsPart/edit')}}",
                        type: "POST",
                        data: datanew,
                        enctype: 'multipart/form-data',
                        processData: false,  // tell jQuery not to process the data
                        contentType: false,   // tell jQuery not to set contentType
                        dataType: 'json',
                        success: function (res) {

                            row.children(".date_added").text(date_added);
                            row.children(".paymentmethod").text(paymentmethod);
                            row.children(".transactionid").text(transaction_id);
                            row.children(".internal_reference").text(internal_reference);

                        }
                    });
                    event.preventDefault();
                });


                $(document).on('click', "#sendinvoice", function (e) {
                    var selected_action = $('#invoiceemail option:selected').val();

                    <?php if (@$preferences->selectinvoice == "") { ?>
                    alert('Please add DC Invoice Preferences');
                    return false;
                    <?php } ?>


                    if (selected_action == 0) {
                        alert('Please Select any one');
                        return false;

                    }


                    $.ajax({
                        url: "{{url('sendpart/invoiceemail')}}",
                        type: "POST",
                        data: {
                            order_id: {{$orders[0]->order_id}},
                            user_id: {{$orders[0]->user_id}},
                            selected: selected_action,
                            total_due: {{$orders[0]->total}},
                            balance_due: {{$balance_amount}},
                            created_on: '{{$orders[0]->created_at}}',
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            alert("Email Sent");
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
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'order_id': $('#hidden_order_id').data('order'),
                            },
                            success: function (result) {
                                console.log(result)
                                var method = typeof result.carrier == 'undefined' ? '-' : result.carrier;
                                var comment = typeof result.comment == 'undefined' ? '-' : result.comment;
                                let values = '<div>Shipping Name: <strong>' + result.shipping_name + '</strong></div>' +
                                    '<div>Address: <strong>' + (result.address) + '</strong></div>' +
                                    '<div>City: <strong>' + result.city + '</strong></div>' +
                                    '<div>State: <strong>' + result.state + '</strong></div>' +
                                    '<div>Country: <strong>' + result.co + '</strong></div>' +
                                    '<div>Zip: <strong>' + result.zip + '</strong></div>' +
                                    '<div>Phone: <strong>' + result.phone + '</strong></div>' +
                                    '<div>Method: <strong>' + method + '</strong></div>';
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
                    let qty = $('#qty').val();

                    if (!qty || qty <= 0) {
                        alert('Please enter a valid quantity');
                        return false;
                    }

                    // 🆕 Discount support
                    let discount = $('#discount').val() || ''; // Add a <input id="discount"> field in your modal if not present
                    let part_type = 'part';

                    let table_counter = 0;
                    let lastcounter = $('#part-table tr').last().attr('id');
                    if (lastcounter) {
                        const parts = lastcounter.split("_");
                        table_counter = parseInt(parts[1]) + 1;
                    } else {
                        table_counter = 1;
                    }

                    let user_id = <?= $orders[0]->user_id ?>;
                    let year_id = $('#year_id').val();
                    let model_id = $('#model_id').val();
                    let year_name = $('#year_name').val();
                    let model_name = $('#model_name').val();
                    let final_amount = parseFloat($('#todp').text().replace(/[$,]/g, ''));

                    $.ajax({
                        url: '/parts/api-edit-update-table/' + part_id + '/' + user_id,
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
                            order_id: {{$orders[0]->order_id}},
                            final_amount: final_amount,
                            discount: discount // 🆕 include discount in request
                        },
                        success: function (result) {
                            let dealer_price = parseFloat(result.dealer_price);
                            let retail_price = parseFloat(result.retail_price);
                            let qty = parseFloat($('#qty').val());

                            // 🧮 Apply discount logic
                            let final_price = dealer_price;
                            if (discount.includes('%')) {
                                let percent = parseFloat(discount.replace('%', ''));
                                final_price = dealer_price - (dealer_price * percent / 100);
                            } else if (!isNaN(parseFloat(discount))) {
                                final_price = dealer_price - parseFloat(discount);
                            }

                            if (final_price < 0) final_price = 0;

                            let sub_total = qty * final_price;

                            let image = "";
                            if (result.image) {
                                image = '<a id="show-image" data-item-id="' + result.part_option_id + '" title="' + result.part_description + '"><i class="fa fa-paperclip"></i></a>';
                            }

                            let color = (result.back_ordered === "Yes") ? "red" : "white";

                            // ✅ Row HTML (with Discount + Final Price)
                            let html = `
                <tr class="data-row" id="tr_${table_counter}" data-counter="${table_counter}">
                    <td class="c">${table_counter}</td>
                    <td class="result_id" style="display:none;">${result.id}</td>
                    <td class="image">${image}</td>
                    <td class="desc">${result.part_description}</td>
                    <td class="track_id"></td>
                    <td class="mfg_part">${result.mfg_part}</td>
                    <td id="qty_${table_counter}" class="qty" data-value="${qty}" style="background:${color}">${qty}</td>
                    <td class="uom">${result.uom}</td>
                    <td class="note">${result.note}</td>
                    <td class="price text-right" id="price_${result.id}">$${dealer_price.toFixed(2)}</td>
                    <td class="discount text-right">${discount || '-'}</td>

                    <td class="retailprice text-right" id="retailprice_${result.id}">$${retail_price.toFixed(2)}</td>
                    <td class="sub text-right" id="sub_${table_counter}">$${sub_total.toFixed(2)}</td>
                    <td>
                        <a id="edit-item" href="javascript:;" data-item-id="${result.id}" title="Edit"><i class="fas fa-edit"></i></a> &nbsp;
                        <a class="fid" title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this), ${result.id}, '${part_type}', ${result.part_option_id})" id="part-table-delete" data-id="${result.id}">
                            <i class="far fa-trash-alt"></i>
                        </a>
                    </td>
                    <td style="display:none;" class="part_type">${part_type}</td>
                    <td style="display:none;" class="edit_id">${result.id}</td>
                </tr>
            `;

                            $('#part-table').append(html);

                            // 🧾 Update Totals
                            let old_total = parseFloat($('#todp').text().replace(/[$,]/g, '')) || 0;
                            let old_cost = parseFloat($('#total_cost').text().replace(/[$,]/g, '')) || 0;
                            let old_retail = parseFloat($('#total_retail_parts').text().replace(/[$,]/g, '')) || 0;

                            let new_total = old_total + sub_total;
                            let new_cost = old_cost + sub_total;
                            let new_retail = old_retail + (retail_price * qty);

                            $('#todp').text(formatNumber(new_total));
                            $('#total_cost').text(formatNumber(new_cost));
                            $('#total_retail_parts').text(formatNumber(new_retail));
                            $('#btn-show').css('display', 'block');
                        }
                    });
                });


                $('#edit-save-submit').on('click', function () {
                    let data = [];
                    let final_amount = [];
                    //let update = $(this).data('manufacturer-id');
                    let submit = $(this).data('submit');
                    let manufacturer_id = $(this).data('part-id-save-submit');
                    let status = $(this).data('status');
                    let mfg_status_check = 0;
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

                        // final_amount = parseFloat($('#todp').text().replace(/[$,]/g, ''));
                        final_amount = parseFloat($("#todp").text().replace(/[$,]/g, ''));
                    });
                    //
                    //console.log(data)
                    //console.log(manufacturer_id);


                    $.ajax({
                        url: '/parts/edit-save-submit/' + submit,
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            data: data,
                            final_amount: final_amount,
                            dir_order: $('#dir_order').val(),
                            mfg_order: $('#mfg_order').val(),
                            last_submitted: strDateTime,
                            status_check: mfg_status_check,
                            order_id: submit,
                            manufacturer_name: $('#manufacturer-name').text(),
                            manufacturer_id: manufacturer_id,
                            shipping_location: $('#shipping_location :selected').val(),
                            year_id: year_id,
                            model_id: model_id,
                            year: year_name,
                            model: model_name,

                        },
                        success: function (result) {
                            // location.href = '/part-admin-dashboard'
                            location.href = '/part-admin-dashboard/' + result + '/edit';
                        }
                    });

                });
                $('#edit-save-submit-close').on('click', function () {
                    let data = [];
                    let final_amount = [];
                    //let update = $(this).data('manufacturer-id');
                    let submit = $(this).data('submit');
                    let manufacturer_id = $(this).data('part-id-save-submit');
                    let status = $(this).data('status');
                    let mfg_status_check = 0;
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

                        //   final_amount = parseFloat($('#todp').text().replace(/[$,]/g, ''));
                        final_amount = parseFloat($("#todp").text().replace(/[$,]/g, ''));
                    });
                    //
                    //console.log(data)
                    //console.log(manufacturer_id);


                    $.ajax({
                        url: '/product/edit-save-submit/' + submit,
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            data: data,
                            final_amount: final_amount,
                            dir_order: $('#dir_order').val(),
                            mfg_order: $('#mfg_order').val(),
                            last_submitted: strDateTime,
                            status_check: mfg_status_check,
                            order_id: submit,
                            manufacturer_name: $('#manufacturer-name').text(),
                            manufacturer_id: manufacturer_id,
                            shipping_location: $('#shipping_location :selected').val(),
                            year_id: year_id,
                            model_id: model_id,
                            year: year_name,
                            model: model_name,

                        },
                        success: function (result) {
                            location.href = '/part-admin-dashboard'
                            // location.href = '/part-admin-dashboard/' + result + '/edit';
                        }
                    });

                });

                $('#cancel').on('click', function () {
                    //location.reload();
                    location.href = '/part-admin-dashboard';
                });


                $('#cancel2').on('click', function () {
                    //location.reload();
                    location.href = '/part-admin-dashboard';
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

                    // Update visible qty in table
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
                        if (flat > baseSubtotal) flat = baseSubtotal; // prevent negative total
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

                    $('#todp').text(formatNumber(final_total));

                    // Step 5️⃣: Calculate total_cost = todp + total_shipping
                    let shipping_total = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) || 0;
                    let total_cost = final_total + shipping_total;
                    $('#total_cost').text(formatNumber(total_cost));

                    // Step 5️⃣: Save to DB
                    $.ajax({
                        url: '/parts/updateparts',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            quantity: quantity_value,
                            order_id: {{$orders[0]->order_id}},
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


                $(document).on('click', "#invoice_update", function (e) {
                    // $('#invoice_update').on('click', function (e) {

                    var view_invoice_date = $('#view_invoice_date').val();
                    var view_invoice_due = $('#view_invoice_due').val();
                    var invoice_reference = $('#invoice_reference').val();
                    var exchange_rate = $('#exchange_rate').val();

                    $.ajax({
                        url: "{{url('invoice/SummaryPartUpdate')}}",
                        type: "POST",
                        data: {
                            order_id: <?= $orders[ 0 ]->order_id ?>,
                            invoice_id: <?= @$invoice->id ?? 0 ?>,
                            us_id: <?= $orders[ 0 ]->user_id ?>,
                            view_invoice_date: view_invoice_date,
                            view_invoice_due: view_invoice_due,
                            invoice_reference: invoice_reference,
                            exchange_rate: exchange_rate,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            //$("#add_invoice").html("<div style='color: red;''>Invoice Details are Updated!</div>").delay(4000).fadeOut();
                            $("#add_invoice").html("<div style='color: green;''>Invoice Details are Updated!</div>").delay(4000).fadeOut();
                            location.reload();
                        }
                    });


                    //$("#add_invoice").html("<div style='color: red;''>Invoice Details are Updated!</div>").delay(4000).fadeOut();
                    e.preventDefault();


                });


                $("#add_credit_trans").on("submit", function (e) {

                    e.preventDefault();

                    let amount = parseFloat($('form#add_credit_trans input[name="amount"]').val()) || 0;
                    let currency = $('form#add_credit_trans #currency :selected').val();

                    let creditUSD = @json($total_usdcredit ?? 0);
                    let creditAUD = @json($total_audcredit ?? 0);

                    let total_credit = 0;

                    if (currency === "usd") total_credit = parseFloat(creditUSD) || 0;
                    if (currency === "aud") total_credit = parseFloat(creditAUD) || 0;

                    if (total_credit < amount || amount <= 0) {
                        alert("Amount should be less than or equal to Credit");
                        return false;
                    }

                    $.ajax({
                        url: "{{url('invoice/parttransactions')}}",
                        type: "POST",
                        data: {
                            data: $(this).serialize(),
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            $('<div style="color: red;">Transaction Added Successfully!</div>')
                                .insertBefore('#add_credit_trans')
                                .delay(4000)
                                .fadeOut();

                            $('#transaction_details > tbody:first').append(res.trtoappend);

                            let amount = parseFloat(res.fulfilled) || 0;

                            $('#read_only_balance').val(amount.toFixed(2));
                            $('#balance_amount').html('$' + amount.toFixed(2));

                            $('#add_credit_trans')[0].reset();

                            location.reload(true);
                        },
                        error: function () {
                            $('<div style="color: red;">Transaction Cannot be more than Balance.</div>')
                                .insertBefore('#add_credit_trans')
                                .delay(4000)
                                .fadeOut();

                            $('#add_credit_trans')[0].reset();
                        }
                    });

                });

                $("#remove_credit_trans").on("submit", function (e) {

                    e.preventDefault();

                    let amount = parseFloat($('form#remove_credit_trans input[name="amountrefund"]').val()) || 0;
                    let currency = $('form#remove_credit_trans #currency :selected').val();

                    let creditUSD = @json($creditaddedusd ?? 0);
                    let creditAUD = @json($creditaddedaud ?? 0);

                    let total_credit = 0;

                    if (currency === "usd") total_credit = parseFloat(creditUSD) || 0;
                    if (currency === "aud") total_credit = parseFloat(creditAUD) || 0;

                    if (total_credit < amount || amount <= 0) {
                        alert("Amount should be less than or equal to Credit Available");
                        return false;
                    }

                    $.ajax({
                        url: "{{url('invoice/PartRefund')}}",
                        type: "POST",
                        data: {
                            data: $(this).serialize(),
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            $('<div style="color: red;">Refund Added Successfully!</div>')
                                .insertBefore('#remove_credit_trans')
                                .delay(4000)
                                .fadeOut();

                            $('#transaction_details > tbody:first').append(res.trtoappend);

                            location.reload(true);
                            refundTransaction();
                        },
                        error: function () {
                            $('<div style="color: red;">Refund Cannot be more than Balance.</div>')
                                .insertBefore('#remove_credit_trans')
                                .delay(4000)
                                .fadeOut();

                            $('#add_refund')[0].reset();
                        }
                    });

                });


                $("#add_payment").on("submit", function (e) {
                    var tid = $('#tid').val();
                    var amount = $('#amount').val();
                    var transactionfees = $('#transactionfees').val();
                    var paymentmethod = $('#paymentmethod').val();
                    var date_added = $('#date_added').val();
                    var dataString = $(this).serialize();

                    $.ajax({
                        url: "{{url('invoice/parttransactions')}}",
                        type: "POST",
                        data: {
                            data: dataString,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            // alert(JSON.stringify(res));
                            //console.log(res);
                            $('<div style="color: red;">Transaction Added Successfully!</div>').insertBefore('#add_payment').delay(4000).fadeOut();
                            $('#transaction_details > tbody:first').append(res.trtoappend);
                            let amount = res.fulfilled;
                            $('#read_only_balance').val(amount.toFixed(2));
                            $('#balance_amount').html('$' + amount.toFixed(2))
                            $('#add_payment')[0].reset();
                            location.reload(true);
                        },
                        error: function (jqXHR, exception) {
                            $('<div style="color: red;">Transaction Cannot be more than Balance.</div>').insertBefore('#add_payment').delay(4000).fadeOut();
                            $('#add_payment')[0].reset();
                        },
                    });
                    e.preventDefault();


                });


                $('#refund-tab').on('click', function () {
                    refundTransaction();
                });

                $('#add_refund').on('change', '#refundtype', function () {

                    var selected_option = $('#refundtype').val();

                    if (selected_option == "manual") {
                        $('#transactionidbox').html(' <label for="refundid" class="col-sm-2 col-form-label">Transaction ID</label><div class="col-sm-10"><input type="text" class="form-control" id="refundid" name="refundid" placeholder="Transaction ID" required></div>');
                    } else {

                        $('#transactionidbox').html('<input type="hidden" class="form-control" id="refundid" name="refundid" value="">');
                    }
                });

                $("#add_refund").on("submit", function (e) {
                    var dataString = $(this).serialize();

                    $.ajax({
                        url: "{{url('invoice/PartRefund')}}",
                        type: "POST",
                        data: {
                            data: dataString,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            $('<div style="color: red;">Refund Added Successfully!</div>').insertBefore('#add_refund').delay(4000).fadeOut();
                            $('#transaction_details > tbody:first').append(res.trtoappend);
                            let amount = res.fulfilled;
                            $('#read_only_balance').val(amount.toFixed(2));
                            $('#balance_amount').html('$' + amount.toFixed(2));
                            $('#add_refund')[0].reset();
                            refundTransaction();


                        },
                        error: function (jqXHR, exception) {
                            $('<div style="color: red;">Refund Cannot be more than Balance.</div>').insertBefore('#add_refund').delay(4000).fadeOut();
                            $('#add_refund')[0].reset();
                        },
                    });
                    e.preventDefault();


                });


                //    $('#transaction_details').on("click", "input[id^='del_']", function (e) {
                $('.delete_transaction').on('click', function (e) {
                    var bid = this.id;

                    var result = bid.split('_');

                    if (confirm("Are you sure you want to Delete {{ $orgsettings->part ?? 'Part' }} Admin ID: " + result[1] + '?')) {
                        $.ajax({
                            url: "{{url('parttransactions/delete')}}",
                            type: "POST",
                            data: {
                                data: bid,
                                order_id: <?= $orders[ 0 ]->order_id ?>,
                                invoice_id: <?= @$invoice->id ?? $orders[ 0 ]->order_id?>,
                                us_id: <?= $orders[ 0 ]->user_id ?>,
                                tamount: <?= $orders[ 0 ]->total ?>,
                                balance: <?= $orders[ 0 ]->fulfilled ?>,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {

                                if (res === "no") {
                                    alert("Please Delete Refund Transaction First");
                                    //return false;
                                    location.reload();
                                }
                                // alert(JSON.stringify(res))
                                $('#trans' + result[1]).remove();
                                let amount = res.toFixed(2);
                                $('#read_only_balance').val(amount);
                                $('#balance_amount').html('$' + amount);
                                location.reload(true);

                            }
                        });

                        //$("#transaction_details tr:eq(2)").remove();

                        e.preventDefault();
                    }
                });


                //  $('#transaction_details').on("click", "input[id^='refunddelete_']", function (e) {
                $('.refund_transaction').on("click", function (e) {
                    var bid = this.id;

                    var result = bid.split('_');

                    if (confirm("Are you sure you want to Delete {{ $orgsettings->part ?? 'Part' }} Admin ID: " + result[1] + '?')) {
                        $.ajax({
                            url: "{{url('parttransactions/refund')}}",
                            type: "POST",
                            data: {
                                data: bid,
                                order_id: <?= $orders[ 0 ]->order_id ?>,
                                invoice_id: <?= @$invoice->id ?? $orders[ 0 ]->order_id ?>,
                                us_id: <?= $orders[ 0 ]->user_id ?>,
                                tamount: <?= $orders[ 0 ]->total ?>,
                                balance: <?= $orders[ 0 ]->fulfilled ?>,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                // alert(JSON.stringify(res))
                                //console.log(res);
                                $('#transrefund' + result[1]).remove();
                                let amount = res.toFixed(2);
                                $('#read_only_balance').val(amount);
                                $('#balance_amount').html('$' + amount);
                                refundTransaction();
                                location.reload(true);
                            }
                        });

                        //$("#transaction_details tr:eq(2)").remove();

                        e.preventDefault();
                    }
                });

                $('#show-image-modal').on('hide.bs.modal', function () {
                    $('.show-image-trigger-clicked').removeClass('show-image-trigger-clicked')
                    //  $("#modelformoptions").trigger("reset");
                    $('#attachmentimages').html('');
                })

                $(document).on('click', "#show-image", function (e) {

                    $(this).addClass('show-image-trigger-clicked');
                    var dl = $(".show-image-trigger-clicked");
                    var row = dl.closest(".data-row");
                    var parts_id = dl.data('item-id');
                    console.log(parts_id);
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
                        url: '/partnotes/add-new-note',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'note_desc': note_desc,
                            'part_id': {{$orders[0]->order_id}},
                            'user_id': {{$orders[0]->user_id}},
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
                                '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteNotesRow($(this))" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash"></i></a></td>' +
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
                                url: '/partnotes/note-mail',
                                type: 'POST',
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    'note_id': result.id,
                                    'part_id': {{$orders[0]->order_id}},
                                    'user_id': {{$orders[0]->user_id}},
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
                            'parts_id': {{$orders[0]->order_id}},
                            'user_id': {{$orders[0]->user_id}},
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
                                '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteShippingCostRow($(this),' + result.cost + ',' + table_counter + ')" id="shipping-cost-delet" data-id=' + result.id + '><i class="fas fa-trash"></i></a></td>' +
                                '<td class="c">' + table_counter + '</td>' +
                                '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                                '<td class="created_by"> <?= \Illuminate\Support\Facades\Auth::user()->name ?></td>' +
                                '<td id="shipping_desc" class="shipping_desc" data-value="' + result + '">' + result.description + '</td>' +

                                '<td id="include_in_total" class="do_not_ship" ><input type="checkbox" id="donotship" ' + include_in_total + ' disabled></td>' +
                                '<td class="cost" id="cost_' + result.id + '">' + result.cost + '</td>' +
                                '</tr>';

                            $("#shipping-description").val('');
                            $("#shipping-cost").val(0);
                            $('#shipping-table').append(html);

                            let cost = parseFloat(result.cost);
                            // let final_total_price = parseFloat($('#todp').text().replace(/[$,]/g, '')) + parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) + parseFloat(cost);

                            let final_total_price = parseFloat($("#todp").text().replace(/[$,]/g, '')) + parseFloat($("#total_shipping").text().replace(/[$,]/g, '')) + parseFloat(cost);

                            //  let final_shipping_price = parseFloat($('#total_shipping').text().replace(/[$,]/g, '')) + parseFloat(cost);

                            let final_shipping_price = parseFloat($("#total_shipping").text().replace(/[$,]/g, '')) + parseFloat(cost);


                            /*     $("#total_shipping").text(formatNumber(final_shipping_price));
                                 $("#total_cost").text(formatNumber(final_total_price));*/

                            $("#total_shipping").text(formatNumber(final_shipping_price));
                            $("#total_cost").text(formatNumber(final_total_price));

                            /*  $('#total_cost').text('$' + final_total_price.toFixed(2));
                              $('#total_shipping').text('$' + final_shipping_price.toFixed(2));
      */

                        }
                    });

                });

            });

            function refundTransaction() {
                $.ajax({
                    url: "{{url('product/PartRefundDD')}}",
                    type: "POST",
                    data: {
                        order_id: <?= $orders[ 0 ]->order_id ?>,
                        invoice_id: <?= @$invoice->id ?? $orders[ 0 ]->order_id ?>,
                        us_id: <?= $orders[ 0 ]->user_id ?>,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    success: function (res) {

                        // alert(JSON.stringify(res))
                        $('#transactions').html(res);

                    }
                });
            }

            function deleteShippingCostRow(_this, cost, count) {

                var conf = confirm("Are you sure you want to Delete Shipping Cost ID: " + count + '?');

                if (conf == true) {


                    // let existing_total = $('#total_shipping').text().replace(/[$,]/g, '');
                    let existing_total = parseFloat($("#total_shipping").text().replace(/[$,]/g, ''));

                    // let total_claim = $('#total_cost').text().replace(/[$,]/g, '');
                    let total_claim = parseFloat($("#total_cost").text().replace(/[$,]/g, ''));

                    var row = $(_this).closest(".data-row");

                    var shipping_id = row.children(".result_id").text();

                    var part_id = {{$orders[0]->order_id}};

                    var price = row.children(".cost").text().replace(/[$,]/g, '');

                    var p = parseFloat(price);

                    var final_toal = existing_total - p;

                    var final_total_claim = total_claim - p;

                    if (final_toal < 0) {
                        $('#total_shipping').text(0);
                        $('#total_cost').text(0);
                    } else {
                        /* $('#total_shipping').text(('$' + final_toal.toFixed(2)));
                         $('#total_cost').text(('$' + final_total_claim.toFixed(2)));*/

                        $("#total_shipping").text(formatNumber(final_toal));
                        $("#total_cost").text(formatNumber(final_total_claim));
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
                    // var total_shipping = $('#total_shipping').text().replace(/[$,]/g, '');
                    var total_shipping = parseFloat($("#total_shipping").text().replace(/[$,]/g, ''));

                    $.ajax({
                        url: '/parts/delete-shipping-cost',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'shipping_id': shipping_id,
                            'part_id': part_id,
                            total_shipping: total_shipping,
                        },
                        success: function (result) {

                        }
                    });

                }
            }

            function formatNumber(num) {
                return '$' + num.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            }


        </script>
    @endpush
@endsection
