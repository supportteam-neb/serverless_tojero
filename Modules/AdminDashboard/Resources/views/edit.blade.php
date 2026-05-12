@extends('layouts.app')
@section('title', 'Admin Edit '.$product_name.' Order')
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
            @if (\Session::has('danger'))
                <div class="alert alert-danger">
                    <p>{{ \Session::get('danger') }}</p>
                </div>
            @endif
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Opps!</strong> Something went wrong, please check below errors.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ (old('tab') ?? session('tab')) == 'home-tab' ? 'active' : '' }}"
                           id="home-tab" data-toggle="tab" data-tab-group="tab" href="#home" role="tab"
                           aria-controls="home" aria-selected="true">Edit Order : BO{{$orders[0]->order_id}}
                            : <span id="usereditredirect">{{$orders[0]->name}}</span>
                            : {{$orders[0]->mfg}} {{$orders[0]->year}} {{$orders[0]->model}}
                            {{ $orders[0]->dc_id == null ? '' : ' : '.$orders[0]->dc_id }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ (old('tab') ?? session('tab')) == 'profile-tab' ? 'active' : '' }}"
                           id="profile-tab" data-toggle="tab" data-tab-group="tab" href="#profile" role="tab"
                           aria-controls="profile" aria-selected="false">Invoice</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ (old('tab') ?? session('tab')) == 'schedule-tab' ? 'active' : '' }}"
                           id="schedule-tab" data-toggle="tab" data-tab-group="tab" href="#schedule" role="tab"
                           aria-controls="schedule" aria-selected="false">Schedule</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ (old('tab') ?? session('tab')) == 'documents-tab' ? 'active' : '' }}"
                           id="documents-tab" data-toggle="tab" data-tab-group="tab" href="#documents" role="tab"
                           aria-controls="documents" aria-selected="false">Documents</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ (old('tab') ?? session('tab')) == 'transfer-tab' ? 'active' : '' }}"
                           id="transfer-tab" data-toggle="tab" data-tab-group="tab" href="#transfer" role="tab"
                           aria-controls="transfer" aria-selected="false">Transfer/Copy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                           {{ (old('tab') ?? session('tab')) == 'history-tab' ? 'active' : '' }} id="history-tab"
                           data-toggle="tab" data-tab-group="tab" href="#history" role="tab"
                           aria-controls="history" aria-selected="false">History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                           {{ (old('tab') ?? session('tab')) == 'received-tab' ? 'active' : '' }} id="received-tab"
                           data-toggle="tab" data-tab-group="tab" href="#received" role="tab"
                           aria-controls="received" aria-selected="false">Received</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                           {{ (old('tab') ?? session('tab')) == 'customer-tab' ? 'active' : '' }} id="customer-tab"
                           data-toggle="tab" data-tab-group="tab" href="#customer" role="tab"
                           aria-controls="customer" aria-selected="false">Customer</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           {{ (old('tab') ?? session('tab')) == 'marketplaceinterest-tab' ? 'active' : '' }} id="marketplaceinterest-tab"
                           data-toggle="tab" data-tab-group="tab" href="#marketplaceinterest"
                           role="tab"
                           aria-controls="marketplaceinterest" aria-selected="false">Marketplace</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           {{ (old('tab') ?? session('tab')) == 'xero-tab' ? 'active' : '' }} id="xero-tab"
                           data-toggle="tab" data-tab-group="tab" href="#xero"
                           role="tab"
                           aria-controls="xero" aria-selected="false">Xero</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                           {{ (old('tab') ?? session('tab')) == 'generalnotes-tab' ? 'active' : '' }} id="generalnotes-tab"
                           data-tab-group="tab" data-toggle="tab" href="#generalnotes" role="tab"
                           aria-controls="generalnotes" aria-selected="false">General Notes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                           {{ (old('tab') ?? session('tab')) == 'adminnotes-tab' ? 'active' : '' }} id="adminnotes-tab"
                           data-tab-group="tab" data-toggle="tab" href="#adminnotes" role="tab"
                           aria-controls="adminnotes" aria-selected="false">Admin
                            Notes <?php echo "<span id='adminnotescount'>(" . count(@$adminnotes) . ")</span>"; ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                           {{ (old('tab') ?? session('tab')) == 'warranty-tab' ? 'active' : '' }} id="warranty-tab"
                           data-toggle="tab" data-tab-group="tab" href="#warranty" role="tab"
                           aria-controls="warranty" aria-selected="false">Warranty (<?= count($allwarranty) ?>)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                           {{ (old('tab') ?? session('tab')) == 'service-tab' ? 'active' : '' }} id="service-tab"
                           data-toggle="tab" data-tab-group="tab" href="#service" role="tab"
                           aria-controls="shipping" aria-selected="false">Svc Comm <?php if (@$servicecoms) {
                                echo "<span id='servicecount'>(" . count(@$servicecoms) . ")</span>";
                            } ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ (old('tab') ?? session('tab')) == 'agreement-tab' ? 'active' : '' }}"
                           id="agreement-tab" data-toggle="tab" data-tab-group="tabuser" href="#agreement"
                           role="tab"
                           aria-controls="agreement" aria-selected="false">Boat Agreement</a>
                    </li>

                    <li class="nav-item back">

                        <!--                        <a class="btn btn-primary back_button btn-main" href="{{ route('admindashboard') }}">Back</a>-->

                        <button class="btn btn-primary back_button btn-main black-btn"
                                onclick="history.go(-1); return false;">
                            Back
                        </button>
                    </li>


                </ul>
            </div>

            <div class="card-body bordertab">
                <input type="hidden" name="tab" id="active-tab-input" value="{{ old('tab', session('tab')) }}">
                <input type="hidden" name="subtab_profile" id="active-subtab_profile-input"
                       value="{{ old('subtab_profile', session('subtab_profile')) }}">
                <input type="hidden" name="subtab_document" id="active-subtab_document-input"
                       value="{{ old('subtab_document', session('subtab_document')) }}">


                <button class="scroll1" onclick="tobottom()"><i class="fa fa-angle-down"></i></button>
                <div class="tab-content" id="myTabContent">

                    <div class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'home-tab' ? 'show active' : '' }}"
                         id="home" role="tabpanel" aria-labelledby="home-tab">

                        @foreach($orders as $order)

                            {!! Form::model($order, ['route' => ['admindashboard.updaterest', $order->order_id], 'method'=>'POST','id'=>'editorder'],array('class' => 'form-inline')) !!}
                            <div class="row">
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="dc_id"><strong>DC ID</strong></label>
                                        {{--                                        {!! Form::text('dc_id', null, array('placeholder' => 'DC ID','class' => 'form-control', 'id' => 'dc_id')) !!}--}}
                                        <div class="input-group">
                                            <input value="{{ $orders[0]->dc_id }}" id="dc_id"
                                                   class="form-control"
                                                   placeholder="DC ID" name="dc_id"
                                                   type="text" oninvalid="this.setCustomValidity('DC ID Invalid')"
                                                   oninput="this.setCustomValidity('')"
                                                   onkeyup="if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,'')">
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#dc_id">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="name"><strong>Invoice ID</strong></label>
                                        {!! Form::text('invoice', null, array('placeholder' => 'Invoice ID','class' => 'form-control', 'id' => 'invoice','disabled')) !!}
                                    </div>
                                </div>
                                <div class='col-sm-4'>

                                    <div class="form-group">
                                        <label for="name"><strong>Mfg Status</strong></label>
                                        {{-- {!! Form::text('mfg_status', null, array('placeholder' => 'DC ID','class' => 'form-control', 'id' => 'mfg_status')) !!}--}}

                                        <select name="mfg_status"
                                                class="form-control"
                                                id="sel1"
                                                required>

                                            <option value="">Select Status</option>

                                            @foreach($productStatuses as $label)
                                                <option value="{{ $label }}"
                                                        @if($orders[0]->mfg_status === $label) selected @endif>
                                                    {{ $label }}
                                                </option>
                                            @endforeach

                                        </select>

                                    </div>

                                </div>
                            </div>
                            <div class="row">
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="mfg"><strong>Brand</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('mfg', null, array('placeholder' => 'Brand','class' => 'form-control', 'id' => 'mfg' ,'readonly')) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#mfg">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="year"><strong>Year</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('year', null, array('placeholder' => 'Year','class' => 'form-control', 'id' => 'year' ,'readonly')) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#year">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="model"><strong>Model</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('model', null, array('placeholder' => 'Model','class' => 'form-control', 'id' => 'model' ,'readonly')) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#model">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="color"><strong>Color</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('color', null, array('placeholder' => 'Color','class' => 'form-control', 'id' => 'color' ,'readonly')) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#color">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="engine"><strong>Engine</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('engine', null, array('placeholder' => 'Engine','class' => 'form-control', 'id' => 'engine' ,'readonly')) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#engine">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="unique_id"><strong>Unique ID</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('unique_id', null, array('placeholder' => 'Unique ID','class' => 'form-control', 'id' => 'unique_id' )) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#unique_id">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label
                                            for="engine_no"><strong>{{ config('labels.engine_label') }}</strong></label>
                                        <div class="input-group">
                                            <input value="{{ $orders[0]->engine_no }}" id="engine_no"
                                                   class="form-control"
                                                   placeholder="{{config('labels.engine_label')}}" name="engine_no"
                                                   type="text"
                                                   oninvalid="this.setCustomValidity({{ config('labels.engine_label') . ' Invalid'}})"
                                                   oninput="this.setCustomValidity('')"
                                                   onkeyup="if (/\s/g.test(this.value)) this.value = this.value.replace(/\s/g,'')">
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#engine_no">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                        {{--{!! Form::number('engine_no', null, array('placeholder' => 'Engine SN','class' => 'form-control', 'id' => 'engine_no')) !!}--}}
                                    </div>

                                </div>

                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="hull_id"><strong>{{ config('labels.hull_label') }}</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('hull_id', null, array('placeholder' =>  config('labels.hull_label'),'class' => 'form-control', 'id' => 'hull_id')) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#hull_id">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label
                                            for="trailer_id"><strong>{{ config('labels.trailer_label') }}</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('trailer_id', null, array('placeholder' => config('labels.trailer_label'),'class' => 'form-control', 'id' => 'trailer_id')) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#trailer_id">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class='col-sm-4'>

                                    @php
                                        $userTz = auth()->user()->timezone ?? config('app.timezone');

                                        $convertedUpdatedAt = $order->updated_at
                                            ? \Carbon\Carbon::parse($order->updated_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s')
                                            : '';
                                    @endphp
                                    <div class="form-group">
                                        <label for="name"><strong>Ordered By</strong></label>
                                        {!! Form::text('updated_at', $convertedUpdatedAt, [
          'placeholder' => 'Ordered By ID',
          'class'       => 'form-control',
          'id'          => 'updated_at',
          'disabled'
      ]) !!}
                                    </div>
                                </div>

                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="mfg"><strong>MFG#</strong></label>
                                        {!! Form::text('mfg_no', null, ['placeholder' => 'MFG','class' => 'form-control', 'id' => 'mfg_no']) !!}

                                    </div>
                                </div>
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="date_delivered"><strong>Date Delivered</strong></label>
                                        <input type="date" id="date_delivered" name="date_delivered"
                                               placeholder="Date Delivered" value="{{ $order->date_delivered }}"
                                               class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="date_delivered"><strong>PO#</strong></label>
                                        <input type="text" id="po" name="po" placeholder="PO" value="{{ $order->po }}"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="date_delivered"><strong>Shipping Address</strong></label>
                                        <select name="shipping_location" id="shipping_location" class="form-control ">
                                            <option value="0">Default</option>
                                            @foreach ($address as $show)
                                                <option value="{{$show->id}}"
                                                    {{ $show->id == $orders[0]->shipping ? 'selected' : '' }}>
                                                    {{ $show->shipping_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-2">

                                    <div class="form-group">
                                        <b>DC</b> <input type="checkbox" class="form-control" value=""
                                                         name="dealer_cost" id="dealer_cost">
                                    </div>


                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <b>Send Email</b> <br><input type="checkbox" value="1"
                                                                     name="statusupdateemail" id="statusupdateemail"
                                                                     >
                                    </div>

                                </div>


                            </div>
                            <div class="row">
                                <div class='col-sm-12 text-center'>
                                    <div class="form-group">

                                        <div class="btn-group">
                                            <a class="btn green-btn update-form-for-admin"
                                               href="{{ url('admindashboard/'.$orders[0]->order_id.'/print?target=admindashboard') }}">Download
                                                PDF</a>
                                        </div>

                                        <div class="btn-group">

                                            <button name="up" value="close" type="submit"
                                                    class="btn green-btn update-form-for-admin"
                                                    id="update-form">Update and Close
                                            </button>


                                        </div>
                                        <div class="btn-group">

                                            <button name="up" value="stay" type="submit"
                                                    class="btn green-btn update-form-for-admin" id="update-form">
                                                Update
                                            </button>


                                        </div>
                                        <div class="btn-group">

                                            <button type="button" class="btn btn-secondary red-btn" id="cancel">Cancel
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{ Form::close() }}


                            {{--  <div class='col-sm-3'>

                                  <div class="form-group">
                                      <label for="name"><strong>Req Ship</strong></label>
                                      <div class='input-group date' id="req_ship">
                                          <div id="datepicker"></div>
                                          <input type='date' name="req_ship" id='req_ship' class="form-control"
                                                 value="<?php if (preg_match("/[1-9]/", $order->req_ship)) {
                                                     echo date("Y-m-d", strtotime($order->req_ship));
                                                 } ?>"/>
                                          <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                                                id='req_ship'></span></span>
                                      </div>


                                  </div>
                              </div>
                              <div class='col-sm-3'>
                                  <div class="form-group">
                                      <label for="name"><strong>Planned Pre-Prod</strong></label>
                                      <div class='input-group date' id="planned_pre_prod">
                                          <input type='date' name="planned_pre_prod" id='planned_pre_prod'
                                                 class="form-control"
                                                 value="<?php if (preg_match("/[1-9]/", $order->planned_pre_prod)) {
                                                     echo date("Y-m-d", strtotime($order->planned_pre_prod));
                                                 }?>"/>
                                          <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                                                id='planned_pre_prod'></span></span>
                                      </div>


                                  </div>
                              </div>
                              <div class='col-sm-3'>
                                  <div class="form-group">
                                      <label for="name"><strong>Est Ship</strong></label>
                                      <div class='input-group' id="est_ship">
                                          <input type='date' name="est_ship" id='est_ship' class="form-control"
                                                 value="<?php if (preg_match("/[1-9]/", $order->est_ship)) {
                                                     echo date("Y-m-d", strtotime($order->est_ship));
                                                 }?>"/>
                                          <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                                                id='est_ship'></span></span>
                                      </div>


                                  </div>
                              </div>--}}


                            <!--                            <form id="tbl-form">-->

                            {!! Form::model($order, ['route' => ['admindashboard.update', $order->order_id], 'method'=>'PATCH','id'=>'editorder'],array('class' => 'form-inline')) !!}
                            <table class="table table-bordered table-hove table-form" id="order">
                                @foreach($formoptions as $formoption)
                                    @php
                                        $show_model_clip_images = '';
                                           if($formoption['imagescount'] > 0)
                                           {
                                           $show_model_clip_images = '<span><a id="show-image-model-slider" data-item-id="'.$formoption['id'].'"><i class="fas fa-paperclip"></i></a></span>';
                                           }
                                    @endphp
                                    <thead class="thead-dark">
                                    <tr>
                                        <th colspan="10">{{ $formoption['name'] }} <?php echo htmlspecialchars_decode($show_model_clip_images) ?></th>
                                    </tr>
                                    </thead>


                                    <tr>
                                        <td width="5%" align="center"></td>
                                        <td><strong>Description</strong></td>
                                        <td><strong>Part Number</strong></td>
                                        <td><strong>Take%</strong></td>

                                        <td class="" style="display: none" id="dealer_column"><strong>Dealer
                                                Price</strong></td>
                                        <!--                                            <td class="text-right"><strong>Retail Price</strong></td>-->
                                        <td class=""><strong>Retail Price</strong></td>


                                    </tr><?php $specss = $formoption[ 'specs' ]; ?>

                                    @foreach($specss as $specs)

                                            <?php $mustselect1 = "Must Select 1";
                                            $mustselect1or0 = "Select 0 or 1";
                                            $mustselect0ormore = "Select 0 or more";
                                            $atleast1 = "Select at least 1";
                                            $selectAll = "Select All";
                                            $childtrailers = "Manufacturer Options for Trailer (Must Select 1)";
                                            $child_product = "";
                                            $viewchild = "";
                                            $model_option_id = $specs->id;
                                            $show_clip_images = '';
                                            if ($specs->imagescount > 0) {
                                                $show_clip_images = '<span ><a id="show-image-slider" data-item-id="' . $specs->id . '" ><i class="fas fa-paperclip"></i></a></span>';
                                            }
                                        if (strpos($formoption[ 'name' ], $atleast1) !== false){ ?>
                                        <tr>
                                            <td width="5%" align="center"><input name="userspecs[]"
                                                                                 class="checkoormore_{{$formoption['id']}}"
                                                                                 type="checkbox" id="{{$specs->id}}"
                                                                                 value="{{$specs->id}}"
                                                                                 @if(is_array($useroptionselected) && in_array($specs->id, $useroptionselected)) checked @endif>
                                            </td>
                                        <?php }
                                        if (strpos($formoption[ 'name' ], $mustselect1) !== false){

                                            if (strpos($formoption[ 'name' ], $childtrailers) !== false) {

                                                $child_product = '<a href="#" id="add-item-new" data-item-id="' . $specs->id . '" title="View/Edit Child Order"><i class="fa">&#xf013;</i></a>';

                                                if (strpos($specs->description, 'No Trailer') === false) {

                                                    $viewchild = '<span>' . $child_product . '</span>';
                                                }

                                            }
                                            ?>
                                        <tr>
                                            <td width="5%" align="center"><input name="userspecs[]"
                                                                                 class="check_{{$formoption['id']}}"
                                                                                 type="checkbox" id="{{$specs->id}}"
                                                                                 value="{{$specs->id}}"
                                                                                 @if((is_array($useroptionselected) && in_array($specs->id, $useroptionselected)) || $parent_model_options_id == $model_option_id) checked @endif>
                                            </td>
                                        <?php }
                                        if (strpos($formoption[ 'name' ], $mustselect1or0) !== false){
                                            ?>
                                        <tr>
                                            <td width="5%" align="center"><input name="userspecs[]"
                                                                                 class="check_{{$formoption['id']}}"
                                                                                 type="checkbox" id="{{$specs->id}}"
                                                                                 value="{{$specs->id}}"
                                                                                 @if(is_array($useroptionselected) && in_array($specs->id, $useroptionselected)) checked @endif >
                                            </td>
                                        <?php } if (strpos($formoption[ 'name' ],
                                                $mustselect0ormore) !== false){ ?>
                                        <tr>
                                            <td width="5%" align="center"><input name="userspecs[]"
                                                                                 class="checkoormore_{{$formoption['id']}}"
                                                                                 type="checkbox" id="{{$specs->id}}"
                                                                                 value="{{$specs->id}}"
                                                                                 @if(is_array($useroptionselected) && in_array($specs->id, $useroptionselected)) checked @endif >
                                            </td>
                                        <?php }  if (strpos($formoption[ 'name' ], $selectAll) !== false){ ?>
                                        <tr>
                                            <td><input name="userspecs[]"
                                                       class="checkall_{{$formoption['id']}}"
                                                       type="checkbox" id="{{$specs->id}}"
                                                       value="{{$specs->id}}"
                                                       @if(is_array($useroptionselected) && in_array($specs->id, $useroptionselected)) checked @endif>
                                            </td>
                                            <?php }
                                                $uselects = json_decode($order->data);

                                                $model_option_id = $specs->id;
                                                if ($parent_model_options_id == $model_option_id) {


                                                    $specs->dealer_cost = (float)$specs->dealer_cost;

                                                    $dealer = (float)($percentage / 100) * (float)$specs->dealer_cost;
                                                    $dealerPercent = (float)($dealer) + (float)($specs->dealer_cost) + (float)$child_price;


                                                    $retail = ($userretailpercentage / 100) * (float)$specs->retail_price;
                                                    $retailPercent = (float)($retail) + (float)($specs->retail_price) + $child_retail_price;
                                                } else {

                                                    $enchinecheck = strpos($formoption[ 'name' ], "Engine");
                                                    if ($enchinecheck == true) {

                                                        $dealer = (float)($engineper / 100) * (float)$specs->dealer_cost;
                                                        $dealerPercent = (float)($dealer) + (float)($specs->dealer_cost);

                                                        $retail = ((float)$retailengineper / 100) * (float)$specs->retail_price;
                                                        $retailPercent = (float)($retail) + (float)($specs->retail_price);
                                                    } else {

                                                        $dealer = ($percentage / 100) * (float)$specs->dealer_cost;
                                                        $dealerPercent = (float)($dealer) + (float)($specs->dealer_cost);

                                                        $retail = ($userretailpercentage / 100) * (float)$specs->retail_price;
                                                        $retailPercent = (float)($retail) + (float)($specs->retail_price);

                                                    }
                                                }

                                                $specstake_percent = ((float)$specs->take_percent * 100);

                                                $take_percent = number_format($specstake_percent, 2);
                                                ?>
                                            <td>{{$specs->description}} <?php echo htmlspecialchars_decode($show_clip_images) ?><?php echo htmlspecialchars_decode($viewchild) ?> @if(!empty($specs->solid_color))
                                                    <span class="colorsolid"
                                                          style="background-color:{{ $specs->solid_color }};"
                                                          data-color="{{ $specs->description }}"></span>
                                                @endif</td>
                                            <td>{{$specs->part_number}}</td>
                                            <td>{{ $take_percent}}</td>

                                            <td class="text-right" id="dealer_column"
                                                style="display: none;">
                                                ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                            <td class="text-right"
                                            >${{number_format((float)$retailPercent,2,'.',',')}}</td>

                                        </tr>

                                    @endforeach

                                @endforeach
                                <input type="hidden" name="percentage" id="percentage" value="{{$percentage}}"/>
                                <input type="hidden" name="userretailpercentage" id="userretailpercentage"
                                       value="{{$userretailpercentage}}"/>
                                <input type="hidden" name="user_ids" id="user_ids" value="{{$orders[0]->user_id}}"/>
                                <input type="hidden" name="model_name" id="model_name"
                                       value="{{$orders[0]->model}}"/>
                                <input type="hidden" name="model_id" id="model_id"
                                       value="{{$orders[0]->model_id}}"/>
                                <input type="hidden" name="dc_id" id="dc_id"
                                       value="{{$orders[0]->dc_id}}"/>
                                <input type="hidden" name="idBoats" id="idBoats"
                                       value="{{$orders[0]->mfg}}"/>

                                <thead class="thead-dark">
                                <tr>
                                    <th id="header_custom" colspan="6">Miscellaneous Items</th>
                                </tr>
                                <tr>
                                    <td width="5%" align="center"></td>
                                    <td><strong>Description</strong></td>
                                    <td><strong>Part Number</strong></td>
                                    <td><strong></strong></td>
                                    <td class=""><strong>Retail Price</strong></td>

                                </tr>
                                @foreach($customboatitems as $customboatitems)
                                    <tr class="data-row row1" data-id="{{$customboatitems->id}}"
                                        id="specs_{{$customboatitems->id}}">
                                        <td width="5%" align="center" class="align-middle">
                                            <a href="javascript:;"
                                               id="edit-miscellaneous-item"
                                               {{--data-toggle="modal" data-target=""--}}
                                               data-item-id="{{$customboatitems->id}}"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a
                                                id="delete-custom-item" data-item-id="{{$customboatitems->id}}"
                                                title="Delete"><i class="fas fa-trash"></i></a></td>

                                        <td class="align-middle description">{{$customboatitems->description}}</td>
                                        <td class="align-middle part">{{$customboatitems->part_number}}</td>
                                        <td><strong>&nbsp;</strong></td>
                                        <td style="display: none;" class=""
                                            id="dealer_column">&nbsp;
                                        </td>
                                        <td class="align-middle dealer text-right">
                                            ${{number_format((float)$customboatitems->price,2,'.',',')}}</td>


                                    </tr>


                                @endforeach

                            </table>
                            <div class="text-center">
                                       <span class="btn black-btn"
                                             id="add_custom">Add Custom</span>
                            </div><br>
                            <div class="text-center">
                                <button name="up" value="close" type="submit"
                                        class="btn green-btn update-form-for-admin"
                                        id="update-form">Update and Close
                                </button>
                                <button name="up" value="stay" type="submit"
                                        class="btn green-btn update-form-for-admin"
                                        id="update-form">Update
                                </button>
                                <button type="button" class="btn red-btn" id="cancel">Cancel</button>
                            </div>
                            </form>
                        @endforeach
                    </div>

                    <div
                        class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'profile-tab' ? 'show active' : '' }}"
                        id="profile" role="tabpanel" aria-labelledby="profile-tab">

                        <ul class="nav nav-tabs" id="myTab2" role="tablist">

                            <li class="nav-item">
                                <a class="nav-link {{ (old('subtab_profile') ?? session('subtab_profile')) == 'summary-tab' ? 'active' : '' }}"
                                   id="summary-tab" data-toggle="tab" data-tab-group="subtab_profile" href="#summary"
                                   role="tab"
                                   aria-controls="summary" aria-selected="true">Summary</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link"
                                   {{ (old('subtab_profile') ?? session('subtab_profile')) == 'payments-tab' ? 'active' : '' }} id="payments-tab"
                                   data-toggle="tab" data-tab-group="subtab_profile" href="#payments" role="tab"
                                   aria-controls="payments" aria-selected="true">Add Payments</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link"
                                   {{ (old('subtab_profile') ?? session('subtab_profile')) == 'refund-tab' ? 'active' : '' }} id="refund-tab"
                                   data-toggle="tab" data-tab-group="subtab_profile" href="#refund" role="tab"
                                   aria-controls="refund" aria-selected="false">Refund</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link"
                                   {{ (old('subtab_profile') ?? session('subtab_profile')) == 'adminaria-tab' ? 'active' : '' }} id="adminaria-tab"
                                   data-toggle="tab" data-tab-group="subtab_profile" href="#adminaria" role="tab"
                                   aria-controls="notes" aria-selected="false">Admin Area</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link"
                                   {{ (old('subtab_profile') ?? session('subtab_profile')) == 'admininvoice-tab' ? 'active' : '' }} id="admininvoice-tab"
                                   data-toggle="tab" data-tab-group="subtab_profile" href="#admininvoice"
                                   role="tab"
                                   aria-controls="admininvoice" aria-selected="false">Admin Invoice</a>
                            </li>
                        </ul>


                        <div class="tab-content" id="myTabContent2">
                            <div class="tab-pane fade show active" id="summary" role="tabpanel"
                                 aria-labelledby="summary-tab">
                                <br>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <table class="table">
                                            <tbody>
                                            <tr>

                                                <td>Client Name</td>
                                                <td>
                                                    <span>{{$clientname}}</span></td>
                                            </tr>
                                            <tr>

                                                <td>Invoice Date</td>
                                                <td>

                                                    <input type='date' name="invoice_date" id='invoice_date'
                                                           class="form-control"
                                                           value="<?php if (preg_match("/[1-9]/",
                                                               @$invoice->created_at)) {
                                                               echo date("Y-m-d",
                                                                   strtotime($invoice->created_at));
                                                           } ?>"/>
                                                {{-- <span><?php echo date('d/m/Y');?></span></td>--}}

                                            </tr>
                                            <tr>

                                                <td>Due Date</td>
                                                <td>
                                                    <input type='date' name="invoice_due" id='invoice_due'
                                                           class="form-control"
                                                           value="<?php if (preg_match("/[1-9]/",
                                                               @$invoice->due_at)) {
                                                               echo date("Y-m-d", strtotime($invoice->due_at));
                                                           } ?>"/>
                                                {{-- <span><?php echo date('d/m/Y');?></span></td>--}}

                                            </tr>
                                            <tr>
                                                <td>Invoice Ref</td>
                                                <td><input type="text" class="form-control"
                                                           value="{{ @$invoice->invoice_reference }}"
                                                           id="invoice_reference"
                                                           placeholder="Invoice Reference">
                                                </td>
                                            </tr>

                                            <tr>

                                                <td>USD Dealer Base Price MFG OPT</td>
                                                <td id="upper_total_due1">
                                                    ${{number_format((float)$original_total_amount,2,'.',',')}}
                                                    {{--                                                            ${{$invoice->amount}}--}}
                                                </td>

                                            </tr>

                                            <tr>
                                                <td>Master USD Dealer Override</td>
                                                <td><input type="number" class="form-control"
                                                           value="{{$invoice->master_dealer_price}}"
                                                           id="master_dealer_price"
                                                           placeholder="Master USD Dealer Override">
                                                </td>
                                            </tr>
                                            <tr>

                                                <td>USD Additional Item Total</td>
                                                <td id="upper_total_due2">
                                                    ${{number_format((float)$sum,2,'.',',')}}

                                                </td>

                                            </tr>
                                            @if(@$invoice->exchange_rate != "" && @$invoice->exchange_rate > 0)
                                                <tr>

                                                    <td>USD Total</td>
                                                    <td id="upper_total_due">
                                                        ${{number_format((float)$total_due,2,'.',',')}}

                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>USD Deposit</td>
                                                    <td><span
                                                            id="balance_amount">${{number_format((float)$usd_deposit,2,'.',',')}}</span>
                                                    </td>

                                                </tr>

                                                <tr>

                                                    <td>USD Balance</td>
                                                    <td>
                                                                   <span id="show_balance_amount"
                                                                         style="font-weight: normal;color: black;">
                                                                       ${{number_format((float)$balance_amount,2,'.',',')}}

                                                                   </span>
                                                    </td>

                                                </tr>

                                            @else

                                                <tr>

                                                    <td>USD Total</td>
                                                    <td id="upper_total_due">
                                                        <b> ${{number_format((float)$total_due,2,'.',',')}}</b>
                                                        {{--                                                            ${{$invoice->amount}}--}}
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>USD Deposit</td>
                                                    <td><span
                                                            id="balance_amount"> <b>${{number_format((float)$usd_deposit,2,'.',',')}}</b></span>
                                                    </td>

                                                </tr>

                                                <tr>

                                                    <td>USD Balance</td>
                                                    <td>
                                                                   <span id="show_balance_amount">
                                                                       ${{number_format((float)$balance_amount,2,'.',',')}}

                                                                   </span>
                                                    </td>

                                                </tr>

                                            @endif

                                            @if($multicurrency == "Yes")
                                                <tr>
                                                    <td>Exchange Rate</td>
                                                    <td><input type="number" class="form-control"
                                                               value="{{ @$invoice->exchange_rate }}"
                                                               id="exchange_rate"
                                                               placeholder="Exchange Rate">
                                                    </td>
                                                </tr>
                                            @endif

                                            <tr>

                                                <td></td>
                                                <td>
                                                    <button type="submit"
                                                            class="btn green-btn mb-2 invoice-main"
                                                            id="invoice_update">Update
                                                    </button>
                                                    <div id="add_invoice"></div>

                                                </td>

                                            </tr>


                                            </tbody>

                                        </table>
                                    </div>
                                    <?php if (@$invoice->exchange_rate > 0 && isset($preferences)){ ?>
                                    @if($multicurrency == "Yes")

                                        <div class="col-sm-3">
                                            <table class="table">
                                                <tbody>

                                                <tr>
                                                    <td>Exchange Rate</td>
                                                    <td class="text-right">
                                                        {{number_format((float)$invoice->exchange_rate,2,'.',',')}}
                                                    </td>
                                                </tr>


                                                <tr>

                                                    <td>AUD Conversion</td>
                                                    <td>
                                                                   <span id="aud_conversion">
                                                                       <?php

                                                                           $aud_con = (($total_due) / $invoice->exchange_rate);
                                                                           if (@$preferences->showtax == 2) {
                                                                               $aud_con = ($aud_con * 100) / (100 + 10);
                                                                               $aud_con = $aud_con + ($aud_con * 0.1);
                                                                           } else {

                                                                               $aud_con = $aud_con;
                                                                           }
                                                                           ?>
                                                                       ${{number_format((float)$aud_con,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                    </td>

                                                </tr>
                                                </tbody>
                                            </table>

                                            <table class="table">
                                                <tbody>
                                                <tr>

                                                    <td>{{--AUD {{ $order->mfg . ' ' . $order->year.' '. $order->model }} - --}}
                                                        Base Price
                                                    </td>
                                                    <td>
                                                            <span id="aud_conversion">
                                                                <?php
                                                                    $audbaseprice = ($basedealerprice / $invoice->exchange_rate);
                                                                    if (@$preferences->showtax == 2) {
                                                                        $audbaseprice = ($audbaseprice * 100) / (100 + 10);
                                                                        $audbaseprice = $audbaseprice + ($audbaseprice * 0.1);
                                                                    } else {

                                                                        $audbaseprice = $audbaseprice;
                                                                    }

                                                                    // $audbaseprice = ($total_due/$invoice->exchange_rate);


                                                                    ?>
                                                                ${{number_format((float)$audbaseprice,2,'.',',')}}

                                                            </span>
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>{{--AUD {{ $order->mfg . ' ' . $order->year.' '. $order->model }} - --}}
                                                        Manufacturer Options Total
                                                    </td>
                                                    <td>
                                                            <span id="aud_conversion">
                                                                <?php //$aud_con = (($total_due - $price)/$invoice->exchange_rate);

                                                                    $audmanf = (($total_due - $basedealerprice) / $invoice->exchange_rate);
                                                                    if (@$preferences->showtax == 2) {
                                                                        $audmanf = ($audmanf * 100) / (100 + 10);
                                                                        $audmanf = $audmanf + ($audmanf * 0.1);
                                                                    } else {

                                                                        $audmanf = $audmanf;
                                                                    }

//$audmanf = (($total_due - $price)/$invoice->exchange_rate);
                                                                    ?>
                                                                ${{number_format((float)$audmanf,2,'.',',')}}

                                                            </span>
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>AUD Additional Item Total</td>
                                                    <td id="aud_sub_total">
                                                        ${{number_format((float)$audinvoiceitems,2,'.',',')}}
                                                        {{--                                                            ${{$invoice->amount}}--}}
                                                    </td>

                                                </tr>
                                                </tbody>
                                            </table>

                                            <table class="table">
                                                <tbody>
                                                <tr>

                                                    <td>AUD Sub Total</td>
                                                    <td id="aud_sub_total">
                                                            <?php

                                                            if (@$preferences->showtax == 2) {
                                                                $basepricetotal = ($audbaseprice * 100) / (100 + 10);
                                                                $optionstotal = ($audmanf * 100) / (100 + 10);
                                                            } else {

                                                                $basepricetotal = $audbaseprice;
                                                                $optionstotal = $audmanf;
                                                            }



                                                            $sub_total = $basepricetotal + $optionstotal + $audinvoiceitemgst; ?>
                                                        ${{number_format((float)$sub_total,2,'.',',')}}
                                                        {{--                                                            ${{$invoice->amount}}--}}
                                                    </td>

                                                </tr>

                                                <tr>

                                                    <td>AUD GST</td>
                                                    <td>
                                                                   <span id="aud_gst">
                                                                       <?php

                                                                           if (@$preferences->showtax == 2) {
                                                                               $audinvoiceitemgst = $audinvoiceitems - $audinvoiceitemgst;
                                                                           } else {

                                                                               $audinvoiceitemgst = $aud_gstamount;
                                                                           }

                                                                           $aud_gst = ($basepricetotal + $optionstotal) * 0.1;

                                                                           $aud_gst = $aud_gst + $audinvoiceitemgst;
                                                                           ?>
                                                                       ${{number_format((float)($aud_gst),2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                    </td>

                                                </tr>

                                                <tr>

                                                    <td>AUD Total</td>
                                                    <td>
                                                                   <span id="aud_deposit">

                                                                        <?php //$aud_gst = (($total_due+$audinvoiceitems)/$invoice->exchange_rate) * 0.1;
                                                                           $aud_final = $sub_total + $aud_gst; ?>
                                                                      <b> ${{number_format((float)$aud_final,2,'.',',')}}</b>
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                    </td>

                                                </tr>

                                                <tr>

                                                    <td>AUD Deposit</td>
                                                    <td>
                                                                   <span id="aud_deposit"
                                                                         style="font-weight: bold;color: #e02d1b;">
                                                                       ${{number_format((float)$aud_diposit,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>AUD Balance</td>
                                                    <td>
                                                                   <span id="aud_total"
                                                                         style="font-weight: bold;color: #e02d1b;">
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
                                                </tbody>

                                            </table>
                                        </div>
                                    @endif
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
                                                    @if($multicurrency == "Yes")

                                                        <option
                                                            value="AUD" {{@$preferences->selectcurrency[0] == "AUD" ? "selected" : ""}} {{@$preferences->selectcurrency[1] == "AUD" ? "selected" : ""}}>
                                                            AUD
                                                        </option>
                                                    @endif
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
                                                    @if($multicurrency == "Yes")
                                                        <option
                                                            value="BSB" {{@$preferences->selectinvoice == "BSB" ? "selected" : ""}}>
                                                            AUD
                                                        </option>
                                                    @endif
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
                                                @if($multicurrency == "Yes")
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
                                                @endif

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
                                            @if($multicurrency == "Yes")
                                                <div>*For using AUD options please put in
                                                    Exchange
                                                    Rate first.
                                                </div>
                                            @endif
                                            <br/>
                                            <input type="hidden" name="order_id" value="{{$orders[0]->order_id}}"/>
                                            <input type="hidden" name="ordertype" value="boat"/>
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
                                        <p>

                                            <?php $statuspaid = $balance_amount <= "0" ? "PAID" : "UNPAID" ?>
                                            <?php if ($statuspaid == "PAID"){ ?>
                                            <span class="paid">{{$statuspaid}}</span>
                                            <?php } if ($statuspaid == "UNPAID"){ ?>
                                            <span class="unpaid">{{$statuspaid}}</span>
                                            <?php } ?>
                                            <br/>
                                            Last Payment Made:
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
                                                    class="btn green-btn" value="off">Send
                                                Email
                                            </button>
                                        </div>

                                    </div>
                                    <div class="col-sm-2">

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
                                        <?php if (@$preferences->selectcurrency[ 0 ] != "") { ?>
                                        <br/><br/>
                                            <?php if (@$projectname != "") { ?>
                                        <a class="btn green-btn" id="sendtoxero"
                                           href="#">Send to Xero</a>
                                        <?php }
                                        } ?>
                                    </div>
                                </div>

                            </div>


                            <div class="tab-pane fade show " id="payments" role="tabpanel"
                                 aria-labelledby="payments-tab">

                                <div class="card">
                                    <div class="card-body">
                                        <form name="add_payment" id="add_payment">
                                            <div class="form-group row">
                                                <label for="date" class="col-sm-1 col-form-label">Date</label>
                                                <div class="col-sm-4">
                                                    <input type="date" class="form-control" id="date" placeholder="Date"
                                                           name="date_added" value="<?php echo date("Y-m-d"); ?>">
                                                </div>
                                                <label for="currency" class="col-sm-1 col-form-label">Currency</label>
                                                <div class="col-sm-4">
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
                                                    <!--                                                <label for="transaction" class="col-sm-1 col-form-label">Transaction
                                                                                                               Fees</label>
                                                                                                           <div class="col-sm-4">
                                                                                                               <input type="text" class="form-control" id="transactionfees"
                                                                                                                      name="transactionfees" placeholder="Transaction Fees"
                                                                                                                      value="0.0">
                                                                                                           </div>-->
                                                </div>

                                            </div>

                                            <div class="form-group row">
                                                <label for="paymentmethod" class="col-sm-1 col-form-label">Payment
                                                    Method</label>
                                                <div class="col-sm-4">
                                                    <select class="form-control" name="paymentmethod" id="sel2"
                                                            name="payment_method" required>
                                                        <option value="">None</option>
                                                        <option value="Direct Bank Account Payment">Bank Account Payment
                                                        </option>
                                                        <option value="Direct Credit Cad Payment">Credit/Debit Card
                                                            Payment

                                                        </option>
                                                        {{-- <option value="One-Off Payment">One-Off Payment</option>--}}
                                                    </select></div>


                                                <label for="amount" class="col-sm-1 col-form-label">Amount</label>
                                                <div class="col-sm-4">
                                                    <input type="text" class="form-control" id="amount" name="amount"
                                                           placeholder="Amount"
                                                           value="{{@$invoice->exchange_rate > 0 && isset($preferences) ? @$aud_total : @$balance_amount}}"
                                                           required>
                                                </div>

                                            </div>

                                            <div class="form-group row">
                                                <label for="date" class="col-sm-1 col-form-label">Transaction ID</label>
                                                <div class="col-sm-4">
                                                    <input type="text" class="form-control" id="tid" name="tid"
                                                           placeholder="Transaction ID" required>
                                                </div>


                                                <label for="currency" class="col-sm-1 col-form-label">Bank
                                                    Account</label>
                                                <div class="col-sm-4">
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

                                                <label for="date" class="col-sm-1 col-form-label">Internal Invoice
                                                    Reference</label>
                                                <div class="col-sm-4">
                                                    <input type="text" class="form-control"
                                                           id="internal_invoice_reference"
                                                           name="internal_invoice_reference"
                                                           placeholder="Internal Invoice Reference" required>
                                                </div>
                                            </div>

                                            <input type="hidden" name="order_id" value="{{$orders[0]->order_id}}">
                                            <input type="hidden" name="invoice_id" value="{{$orders[0]->invoice}}">
                                            <input type="hidden" name="user_id" value="{{$user_id}}">
                                            <button type="submit" class="btn green-btn mb-2" id="payment_submit">Add
                                                Payment
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>


                            <div class="tab-pane fade show " id="refund" role="tabpanel" aria-labelledby="refund-tab">

                                <div class="card">
                                    <div class="card-body">
                                        <form name="add_refund" id="add_refund">
                                            <div class="form-group row">
                                                <label for="transactions"
                                                       class="col-sm-2 col-form-label">Transactions</label>
                                                <div class="col-sm-8">
                                                    <select id="transactions" class="form-control" name="transactions"
                                                            required>
                                                        <option value="">Select Transactions</option>
                                                        @foreach ($transactions as $transaction)
                                                            <option
                                                                value="{{$transaction->id}}"><?php $optionname = date("d/m/y",
                                                                        strtotime($transaction->date_added)) . " | " . $transaction->transaction_id . " | $" . $transaction->amount;
                                                                                                 echo $optionname; ?>
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="amountrefund" class="col-sm-2 col-form-label">Amount</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" id="amountrefund"
                                                           name="amountrefund"
                                                           placeholder="0.0 Leave blank for full refund">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="amounttype" class="col-sm-2 col-form-label">Refund
                                                    Type</label>
                                                <div class="col-sm-8">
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
                                            <input type="hidden" name="invoice_id" value="{{$orders[0]->invoice}}">
                                            <button type="submit" class="btn green-btn mb-2" id="payment_refund">
                                                Refund
                                            </button>

                                        </form>
                                    </div>
                                </div>


                            </div>
                            <div class="tab-pane fade show " id="adminaria" role="tabpanel"
                                 aria-labelledby="adminaria-tab">
                                <form method="post"
                                      action="{{ url('admindashboard/'.$orders[0]->order_id.'/adminarea')  }}">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="form-group row">
                                        <label for="mfg_supplier_invoice" class="col-sm-2 col-form-label"> MFG /
                                            Supplier Invoice</label>
                                        <div class="col-sm-2">
                                            <input type="text" class="form-control form-control-sm"
                                                   id="mfg_supplier_invoice"
                                                   placeholder="MFG / Supplier Invoice" name="mfg_supplier_invoice"
                                                   value="{{ isset($adminInvoice->mfg_supplier_invoice) ? $adminInvoice->mfg_supplier_invoice : null}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="mfg_supplier_remittance_1" class="col-sm-2 col-form-label"> MFG /
                                            Supplier Remittance 1</label>
                                        <div class="col-sm-2">
                                            <input type="text" class="form-control form-control-sm"
                                                   id="mfg_supplier_remittance_1"
                                                   placeholder="MFG / Supplier Remittance 1"
                                                   name="mfg_supplier_remittance_1"
                                                   value="{{ isset($adminInvoice->mfg_supplier_remittance_1)? $adminInvoice->mfg_supplier_remittance_1:null }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="mfg_supplier_remittance" class="col-sm-2 col-form-label"> MFG /
                                            Supplier Remittance Date</label>
                                        <div class="col-sm-2">
                                            <input type="date" class="form-control form-control-sm"
                                                   id="mfg_supplier_remittance"
                                                   placeholder="" name="mfg_supplier_remittance"
                                                   value="{{ isset($adminInvoice->mfg_supplier_remittance)?$adminInvoice->mfg_supplier_remittance:null }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="dealer_boat_invoice " class="col-sm-2 col-form-label">
                                            Dealer {{$product_name}}
                                            Invoice</label>
                                        <div class="col-sm-2">
                                            <input type="text" class="form-control form-control-sm"
                                                   id="dealer_boat_invoice"
                                                   placeholder="Dealer Boat Invoice" name="dealer_boat_invoice"
                                                   value="{{ isset($adminInvoice->dealer_boat_invoice)?$adminInvoice->dealer_boat_invoice:null }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="dealer_remittance_1 " class="col-sm-2 col-form-label"> Dealer
                                            Remittance 1</label>
                                        <div class="col-sm-2">
                                            <input type="text" class="form-control form-control-sm"
                                                   id="dealer_remittance_1"
                                                   placeholder="Dealer Remittance 1" name="dealer_remittance_1"
                                                   value="{{ isset($adminInvoice->dealer_remittance_1)?$adminInvoice->dealer_remittance_1:null }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="dealer_remittance " class="col-sm-2 col-form-label"> Dealer
                                            Remittance Date</label>
                                        <div class="col-sm-2">
                                            <input type="date" class="form-control form-control-sm"
                                                   id="dealer_remittance"
                                                   placeholder="Dealer Remittance" name="dealer_remittance"
                                                   value="{{ isset($adminInvoice->dealer_remittance)?$adminInvoice->dealer_remittance:'' }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="sea_freight_invoice" class="col-sm-2 col-form-label"> Sea Freight
                                            Invoice</label>
                                        <div class="col-sm-2">
                                            <input type="text" class="form-control form-control-sm"
                                                   id="sea_freight_invoice"
                                                   placeholder="Sea Freight Invoice" name="sea_freight_invoice"
                                                   value="{{ isset($adminInvoice->sea_freight_invoice)?$adminInvoice->sea_freight_invoice:'' }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="sea_freight_remittance" class="col-sm-2 col-form-label"> Sea Freight
                                            Remittance</label>
                                        <div class="col-sm-2">
                                            <input type="text" class="form-control form-control-sm"
                                                   id="sea_freight_remittance"
                                                   placeholder="Sea Freight Remittance" name="sea_freight_remittance"
                                                   value="{{ isset($adminInvoice->sea_freight_remittance)?$adminInvoice->sea_freight_remittance:'' }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="sea_freight" class="col-sm-2 col-form-label"> Sea Freight
                                            Date</label>
                                        <div class="col-sm-2">
                                            <input type="date" class="form-control form-control-sm" id="sea_freight"
                                                   placeholder="Sea Freight" name="sea_freight"
                                                   value="{{ isset($adminInvoice->sea_freight)?$adminInvoice->sea_freight:'' }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="shipping_history" class="col-sm-2 col-form-label"> Shipping
                                            History/Dock Receipt</label>
                                        <div class="col-sm-2">
                                            <input type="date" class="form-control form-control-sm"
                                                   id="shipping_history"
                                                   placeholder="Shipping History/Dock Receipt" name="shipping_history"
                                                   value="{{ isset($adminInvoice->shipping_history)?$adminInvoice->shipping_history:'' }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="custom_charges" class="col-sm-2 col-form-label">Custom
                                            Charges</label>
                                        <div class="col-sm-2">
                                            <input type="text" class="form-control form-control-sm"
                                                   id="custom_charges"
                                                   placeholder="Custom Charges" name="custom_charges"
                                                   value="{{ isset($adminInvoice->custom_charges)?$adminInvoice->custom_charges:'' }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade show " id="admininvoice" role="tabpanel"
                                 aria-labelledby="admininvoice-tab">

                                <div class="accordion">
                                    <dl>

                                        <!--end accordion tab 1 -->

                                        <dt>
                                            <!-- accordion tab 2 - Shipping Info -->
                                            <a href="#accordion2" aria-expanded="false" aria-controls="accordion2"
                                               class="accordion-title accordionTitle js-accordionTrigger">Add New</a>
                                        </dt>
                                        <dd class="accordion-content accordionItem is-collapsed" id="accordion2"
                                            aria-hidden="true">
                                            <div class="container-fluid">
                                                <p class="headings">New Upload</p>


                                                <form method="post"
                                                      action="{{ url('admindashboard/'.$orders[0]->order_id.'/admininvoice')  }}"
                                                      enctype="multipart/form-data" id="admin_invoice">
                                                    @csrf
                                                    <div class="row">
                                                        <div class='col-sm-4'>
                                                            <div class="form-group">
                                                                <label for="name"
                                                                       class="required"><strong>Category</strong></label>

                                                                <div class="input-group">
                                                                    <select name="invoice_category" class="form-control"
                                                                            id="invoice_category" required>
                                                                        <option value="">Select Category</option>
                                                                        <option value="Boat Invoice">{{$product_name}}
                                                                            Invoice
                                                                        </option>
                                                                        <option value="Trailer Invoice">Trailer
                                                                            Invoice
                                                                        </option>
                                                                        <option value="Freight Invoice">Freight
                                                                            Invoice
                                                                        </option>
                                                                        <option value="Sea Freight Invoice">Sea Freight
                                                                            Invoice
                                                                        </option>
                                                                        <option value="Inland Freight Invoice">Inland
                                                                            Freight Invoice
                                                                        </option>
                                                                        <option value="Custom Invoice">Custom Invoice
                                                                        </option>
                                                                        <option value="Dock Invoice">Dock Invoice
                                                                        </option>
                                                                        <option value="Free Floor Invoice">Free Floor
                                                                            Invoice
                                                                        </option>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class='col-sm-4'>
                                                            <div class="form-group">
                                                                <label for="name" class="required"><strong>Invoice
                                                                        Date</strong></label>

                                                                <div class="input-group">
                                                                    <input type="date" class="form-control"
                                                                           id="invoice_date" placeholder="Invoice Date"
                                                                           name="invoice_date" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class='col-sm-4'>
                                                            <div class="form-group">
                                                                <label for="name" class="required"><strong>Invoice
                                                                        Amount</strong></label>

                                                                <div class="input-group">
                                                                    <input type="text"
                                                                           class="form-control allow_decimal"
                                                                           id="invoice_amount"
                                                                           placeholder="Invoice Amount"
                                                                           name="invoice_amount" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class='col-sm-4'>
                                                            <div class="form-group">
                                                                <label for="name" class="required"><strong>Invoice
                                                                        Currency</strong></label>

                                                                <div class="input-group">

                                                                    <select name="invoice_currency"
                                                                            class="form-control" id="invoice_currency"
                                                                            required>
                                                                        <option value="">Select Currency</option>
                                                                        <option value="USD">USD</option>
                                                                        <option value="AUD">AUD</option>

                                                                    </select>
                                                                    <!--                                                                    <input type="text" class="form-control"
                                                                                  id="invoice_currency"
                                                                                  placeholder="Invoice Currency"
                                                                                  name="invoice_currency" required>-->
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class='col-sm-4'>
                                                            <div class="form-group">
                                                                <label for="name" class="required"><strong>Supplier
                                                                        Name</strong></label>

                                                                <div class="input-group">
                                                                    <select class="form-control" multiple="multiple"
                                                                            id="invoice_supplier_name"
                                                                            name="invoice_supplier_name[]" required>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class='col-sm-4'>
                                                            <div class="form-group">
                                                                <label for="name"><strong>Remittance
                                                                        Date</strong></label>

                                                                <div class="input-group">
                                                                    <input type="date" class="form-control"
                                                                           id="invoice_remittance_date"
                                                                           placeholder="Remittance Date"
                                                                           name="invoice_remittance_date">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class='col-sm-4'>
                                                            <div class="form-group">
                                                                <label for="name"><strong>Remittance Reference</strong></label>

                                                                <div class="input-group">
                                                                    <input type="text" class="form-control"
                                                                           id="invoice_remittance_reference"
                                                                           placeholder="Remittance Reference"
                                                                           name="invoice_remittance_reference">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class='col-sm-4'>
                                                            <div class="form-group">
                                                                <label for="currency"><strong>Remittance Bank
                                                                        Account</strong></label></div>
                                                            <div class="input-group">
                                                                <select class="form-control"
                                                                        id="invoice_remittance_bankaccount"
                                                                        name="invoice_remittance_bankaccount">

                                                                    <option value="">Select Bank Account</option>
                                                                    @foreach ($bankaccounts as $data)
                                                                        <option
                                                                            value="{{$data->id}}">
                                                                            {{$data->account_name}}- {{$data->currency}}
                                                                            - {{substr($data->account_number, -4)}}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class='col-sm-4'>
                                                            <div class="form-group">
                                                                <label for="name"><strong>Select Docs</strong></label>

                                                                <div class="input-group">
                                                                    <input name="invoice_doc" type="file" required="">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <input type="hidden" name="order_id"
                                                               value="{{$orders[0]->order_id}}">
                                                        <input type="hidden" name="invoice_id"
                                                               value="{{$orders[0]->invoice}}">
                                                        <input type="hidden" name="user_id" value="{{$user_id}}">
                                                    </div>
                                                    <div class='col-sm-12 text-center'>
                                                        <button type="submit" class="btn green-btn mb-2"
                                                                id="admin_invoice_submit">Submit
                                                        </button>
                                                    </div>

                                                </form>

                                            </div>
                                        </dd>
                                    </dl>

                                </div>

                                @if(count(@$admininvoiceattachments) > 0)

                                    <div class="modal fade" id="edit_admininvoice" tabindex="-1" role="dialog"
                                         aria-labelledby="edit_admininvoice-label"
                                         aria-hidden="true">
                                        <div class="modal-dialog modal-sm" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="add_labors-label">Edit Admin
                                                        Invoice</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close"><span
                                                            aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form method='post' action='' enctype="multipart/form-data"
                                                      id="editadmininvoice">
                                                    <div class="modal-body" id="attachment-body-content">
                                                        <div class="card text-white bg-dark mb-0">
                                                            <div class="form-group">
                                                                <label class="required"
                                                                       for="modal-input-id">Category:</label>
                                                                <select name="edit_invoice_category"
                                                                        class="form-control" id="edit_invoice_category"
                                                                        required>
                                                                    <option value="">Select Category</option>
                                                                    <option value="Boat Invoice">{{$product_name}}
                                                                        Invoice
                                                                    </option>
                                                                    <option value="Trailer Invoice">Trailer Invoice
                                                                    </option>
                                                                    <option value="Freight Invoice">Freight Invoice
                                                                    </option>
                                                                    <option value="Sea Freight Invoice">Sea Freight
                                                                        Invoice
                                                                    </option>
                                                                    <option value="Inland Freight Invoice">Inland
                                                                        Freight Invoice
                                                                    </option>
                                                                    <option value="Custom Invoice">Custom Invoice
                                                                    </option>
                                                                    <option value="Dock Invoice">Dock Invoice</option>
                                                                    <option value="Free Floor Invoice">Free Floor
                                                                        Invoice
                                                                    </option>

                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="modal-input-id" class="required"><strong>Invoice
                                                                        Date</strong></label>


                                                                <input type="date" class="form-control"
                                                                       id="edit_invoice_date" placeholder="Invoice Date"
                                                                       name="edit_invoice_date" required>

                                                            </div>

                                                            <div class="form-group">
                                                                <label for="modal-input-id" class="required"><strong>Invoice
                                                                        Amount</strong></label>

                                                                <div class="input-group">
                                                                    <input type="text"
                                                                           class="form-control allow_decimal"
                                                                           id="edit_invoice_amount"
                                                                           placeholder="Invoice Amount"
                                                                           name="edit_invoice_amount" required>
                                                                </div>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="modal-input-id" class="required"><strong>Invoice
                                                                        Currency</strong></label>

                                                                <div class="input-group">
                                                                    <select name="edit_invoice_currency"
                                                                            class="form-control"
                                                                            id="edit_invoice_currency"
                                                                            required>
                                                                        <option value="">Select Currency</option>
                                                                        <option value="USD">USD</option>
                                                                        <option value="AUD">AUD</option>

                                                                    </select>
                                                                    <!--                                                                    <input type="text" class="form-control"
                                                                                  id="edit_invoice_currency"
                                                                                  placeholder="Invoice Currency"
                                                                                  name="edit_invoice_currency" required>-->
                                                                </div>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="name" class="required"><strong>Supplier
                                                                        Name</strong></label>

                                                                <div class="input-group">
                                                                    <select class="form-control" multiple="multiple"
                                                                            id="edit_invoice_supplier_name"
                                                                            name="edit_invoice_supplier_name[]"
                                                                            required>

                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="name"><strong>Remittance
                                                                        Date</strong></label>

                                                                <div class="input-group">
                                                                    <input type="date" class="form-control"
                                                                           id="edit_invoice_remittance_date"
                                                                           placeholder="Remittance Date"
                                                                           name="edit_invoice_remittance_date">
                                                                </div>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="name"><strong>Remittance Reference</strong></label>

                                                                <div class="input-group">
                                                                    <input type="text" class="form-control"
                                                                           id="edit_invoice_remittance_reference"
                                                                           placeholder="Remittance Reference"
                                                                           name="edit_invoice_remittance_reference">
                                                                </div>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="currency"><strong>Remittance Bank
                                                                        Account</strong></label></div>
                                                            <div class="input-group">
                                                                <select class="form-control"
                                                                        id="edit_invoice_remittance_bankaccount"
                                                                        name="edit_invoice_remittance_bankaccount">

                                                                    <option value="">Select Bank Account</option>
                                                                    @foreach ($bankaccounts as $data)
                                                                        <option value="{{$data->id}}">
                                                                            {{$data->account_name}}- {{$data->currency}}
                                                                            - {{substr($data->account_number, -4)}}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>


                                                            <div class="form-group">
                                                                <label for="name"><strong>Select Docs</strong></label>

                                                                <div class="input-group">
                                                                    <input name="edit_invoice_doc" type="file"
                                                                           required="">
                                                                </div>
                                                            </div>

                                                            <input type="hidden" name="admininvoice_id"
                                                                   id="admininvoice_id" value="">
                                                            <input type="hidden" name="adminicounter_id"
                                                                   id="adminicounter_id" value="">
                                                            <input type="hidden" name="_token" class="form-control"
                                                                   id="_token" value="{{csrf_token()}}"/>
                                                            <div class=" modal-footer">
                                                                <button type="button" class="btn green-btn"
                                                                        id="admininvoice-edit" data-dismiss="modal">
                                                                    Submit
                                                                </button>
                                                                <button type="button" class="btn red-btn"
                                                                        data-dismiss="modal">Close
                                                                </button>

                                                            </div>
                                                        </div>
                                                    </div>

                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <table class="table table-on-create" id="attachment-table">
                                        <thead class="thead-dark table-bordered">
                                        <tr class="">
                                            <th></th>
                                            <th>ID</th>
                                            <!--                                            <th>Created By</th>-->
                                            <th>Category</th>
                                            <th>Invoice Date</th>
                                            <th>Invoice Amount</th>
                                            <th>Invoice Currency</th>
                                            <th>Supplier Name</th>
                                            <th>Remittance Date</th>
                                            <th>Remittance Reference</th>
                                            <th>Remittance Bank Account</th>
                                            <th>Document Name</th>

                                        </tr>
                                        </thead>

                                            <?php $count = 1; ?>
                                        @foreach($admininvoiceattachments as  $value => $option)

                                            <tr class="data-row" id="tradmininvoice_{{$count}}">
                                                    <?php //dd($data); ?>
                                                <td><a id="edit-admininvoice" href="javascript:;"
                                                       data-item-id=" {{ $option->id }}" title="Edit"><i
                                                            class="fas fa-edit"></i></a> <a title="Delete"
                                                                                            href="javascript:;"
                                                                                            onclick="return  deleteAttachmentInvoice($(this), {{ $option->id }}, {{ $count }})"
                                                                                            id="attachment-delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a></td>
                                                <td class="c">{{ $count }}</td>
                                                <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                                <!--                                                <td class="created_by">{{$option->name}}</td>-->
                                                <td class="admininvoice_category">{{$option->invoice_category}}</td>
                                                <td class="admininvoice_date">{{date('Y-m-d',
                                               strtotime($option->invoice_date))}}</td>
                                                <td class="admininvoice_amount">{{$option->invoice_amount}}</td>
                                                <td class="admininvoice_currency">{{$option->invoice_currency}}</td>
                                                <td class="admininvoice_supplier">{{implode(",",json_decode($option->invoice_supplier_name))}}</td>
                                                <td class="admininvoice_remitdate"> @if(strpos($option->invoice_remittance_date,"1970-01-01") === false)
                                                        {{date('Y-m-d',strtotime($option->invoice_remittance_date))}}
                                                    @endif
                                                </td>
                                                <td class="admininvoice_reference">{{$option->invoice_remittance_reference}}</td>
                                                <td class="admininvoice_bankaccount">{{--@foreach ($bankaccounts as $b)
                                                               @if($option->invoice_remittance_bankaccount == $b->id)
                                                                   {{$b->account_name}} - {{$b->currency}}
                                                                   - {{substr($b->account_number, -4)}}
                                                               @endif
                                                           @endforeach--}}{{$option->invoice_remittance_bankaccount}}</td>

                                                <!--                                            <td class="created_from"><?php echo date('m/d/Y',
                                                    strtotime($option->created_at)); ?></td>-->
                                                <td class="admininvoice_doc"><a id="show-attachment-invoiceadmin"
                                                                                data-item-id="{{ $option->id }}"
                                                                                title="{{ $option->invoice_doc_original }}">{{$option->invoice_doc_original}} </a>
                                                </td>


                                                    <?php $count++; ?>
                                            </tr>
                                        @endforeach
                                    </table>
                                @endif
                            </div>

                        </div>
                        {{--<br/><br/><br/><br/>--}}
                        <h3>Invoice Items</h3>
                        <table class="table invoice_items" width="100%" id="invoice_table">
                            <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Description</th>
                                <th scope="col">User Name</th>
                                <th scope="col">Date Time</th>
                                <th class="text-right" scope="col">Amount</th>
                                <th class="text-right" scope="col">Discount</th>
                                <th class="text-right" scope="col">Final Amount</th>
                                <th scope="col">Currency</th>
                                <th scope="col">Taxed</th>
                                <th scope="col"></th>
                            </tr>
                            </thead>

                            <tbody>
                            <tr>
                                <td>{{ $orders[0]->order_id }}</td>
                                <td>{{ $orders[0]->mfg }} {{ $orders[0]->year }} {{ $orders[0]->model }}</td>
                                <td></td>
                                <td></td>
                                <td class="text-right">${{ number_format((float)$total_amount, 2, '.', ',') }}</td>
                                <td class="text-right">-</td>
                                <td class="text-right">${{ number_format((float)$total_amount, 2, '.', ',') }}</td>
                                <td>USD</td>
                                <td></td>
                                <td>
                                    <a type="button" class="btn-info btn-sm" id="add-item" data-item-id="0"
                                       title="Add New">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                </td>
                            </tr>

                            @foreach($invoiceItems as $item)
                                <tr class="data-row data-row-tbl-{{ $item->id }}" id="specs_{{ $item->id }}">
                                    <td></td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" disabled
                                               value="{{ $item->description }}">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" disabled
                                               value="{{ @$item->creator->name ?? '' }}">
                                    </td>
                                    <td>
                                        @php
                                            $userTz = auth()->user()->timezone ?? config('app.timezone');

                                            $createdAt = $item->created_at
                                                ? \Carbon\Carbon::parse($item->created_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s')
                                                : '';
                                        @endphp
                                        <input type="text" class="form-control form-control-sm" disabled
                                               value="{{ $createdAt }}">
                                    </td>
                                    <td class="text-right">
                                        <input type="text" class="form-control form-control-sm text-right" disabled
                                               value="${{ number_format((float)$item->amount, 2, '.', ',') }}">
                                    </td>
                                    <td class="text-right">
                                        @if($item->discount > 0)
                                            <input type="text" class="form-control form-control-sm text-right" disabled
                                                   value="{{ $item->discount_type == 'percent' ? $item->discount.'%' : '$'.number_format($item->discount, 2) }}">
                                        @else
                                            <input type="text" class="form-control form-control-sm text-right" disabled
                                                   value="—">
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <input type="text" class="form-control form-control-sm text-right" disabled
                                               value="${{ number_format((float)$item->final_amount, 2, '.', ',') }}">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" disabled
                                               value="{{ strtoupper($item->currency) }}">
                                    </td>
                                    <td>
                                        <input type="checkbox" class="form-control form-control-sm" disabled
                                               @if($item->taxed == 1) checked @endif>
                                    </td>
                                    <td>
                                        <button data-item-id="{{ $item->id }}" type="button" title="Remove Item"
                                                id="delete_item" class="btn btn-sm delete-invoice-item">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                            @endforeach
                            </tbody>
                        </table>


                        <h3>Transactions</h3>
                        <table class="table" width="100%" id="transaction_details">
                            <thead>
                            <tr>
                                <th>Date</th>
                                <th>Payment Method</th>
                                <th>Transaction ID</th>
                                <th>Amount</th>
                                <th>Currency</th>
                                <th>Bank Account</th>
                                <th>Internal Invoice Reference</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($transactions as $transaction)
                                <tr id="trans{{$transaction->id}}" class="data-row">
                                    @php
                                        $userTz = auth()->user()->timezone ?? config('app.timezone');

                                        $dateAdded = $transaction->date_added
                                            ? \Carbon\Carbon::parse($transaction->date_added, 'UTC')->setTimezone($userTz)->format('Y-m-d')
                                            : '';
                                    @endphp

                                    <td class="date_added">{{ $dateAdded }}</td>

                                    <td class="paymentmethod">{{$transaction->payment_method}}</td>
                                    <td class="transactionid">{{$transaction->transaction_id}}</td>
                                    <td class="text-right">
                                        ${{number_format((float)$transaction->amount,2,'.',',')}}</td>
                                    <td>{{strtoupper($transaction->currency)}}</td>
                                    <td class="bank_account">{{$transaction->account_name ." - ". $transaction->bankcurrency." - ".substr($transaction->account_number, -4)}}</td>
                                    <td style="display: none;" class="bankaccountid">{{$transaction->bank_account}}</td>
                                    <td class="internal_reference">{{$transaction->internal_invoice_reference}}</td>
                                    <td>
                                        <a id="edit-transaction-item" data-item-id="{{$transaction->id}}"
                                           title="Edit"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;
                                        <button class="btn btn-sm delete-invoice-item delete_transaction" type="submit"
                                                value="Delete"
                                                id="del_{{$transaction->id}}"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach

                            @foreach($refundtransactions as $transaction)
                                <tr id="transrefund{{$transaction->id}}">
                                    <td>
                                        @php
                                            $userTz = auth()->user()->timezone ?? config('app.timezone');

                                            $createdAt = $transaction->created_at
                                                ? \Carbon\Carbon::parse($transaction->created_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s')
                                                : '';
                                        @endphp
                                        {{$createdAt}}</td>
                                    <td>{{$transaction->refund_type}}</td>
                                    <td>{{$transaction->refundtransaction_id}}</td>
                                    <td class="text-right">
                                        -${{number_format((float)$transaction->amount,2,'.',',')}}</td>
                                    <td>{{strtoupper($transaction->currency)}}</td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <button class="btn btn-sm delete-invoice-item refund_transaction" type="submit"
                                                value="Delete"
                                                id="refunddelete_{{$transaction->id}}"><i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach


                            </tbody>
                        </table>


                        <!-- Attachment Modal -->
                        <div class="modal fade" id="edit-modal-transaction" tabindex="-1" role="dialog"
                             aria-labelledby="edit-modal-label"
                             aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="edit-modal-label">Edit Transaction</h5>
                                        <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close"><span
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
                                                        <label class="col-form-label" for="modal-input-id">Date</label>
                                                        <input type="date" name="modal-input-date" class="form-control"
                                                               id="modal-input-date" required>
                                                    </div>
                                                    <!-- /desc -->
                                                    <!-- Take -->
                                                    <div class="form-group">

                                                        <label for="paymentmethod" class="col-form-label">Payment
                                                            Method</label>

                                                        <select class="form-control" name="modal-input-paymentmethod"
                                                                id="modal-input-paymentmethod"
                                                                required>
                                                            <option value="">None</option>
                                                            <option value="Direct Bank Account Payment">Bank Account
                                                                Payment
                                                            </option>
                                                            <option value="Direct Credit Cad Payment">Credit/Debit Card
                                                                Payment

                                                            </option>
                                                            {{-- <option value="One-Off Payment">One-Off Payment</option>--}}
                                                        </select>
                                                    </div>
                                                    <!-- /Take -->
                                                    <!-- dealer_price -->
                                                    <div class="form-group">
                                                        <label class="col-form-label" for="modal-input-transactionid">Transaction
                                                            ID
                                                        </label>
                                                        <input type="text" name="modal-input-transactionid"
                                                               class="form-control"
                                                               id="modal-input-transactionid" required>
                                                    </div>


                                                    <div class="form-group">

                                                        <label for="paymentmethod" class="col-form-label">Bank Account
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

                                        </div>
                                    </form>

                                    <div class="modal-footer">
                                        <button type="button" class="btn green-btn" id="edit-submit-transaction"
                                                data-dismiss="modal">Update
                                        </button>
                                        <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Attachment Modal -->

                    </div>

                    <div
                        class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'schedule-tab' ? 'show active' : '' }}"
                        id="schedule" role="tabpanel" aria-labelledby="schedule-tab">
                        <?php //dd($ordersh) ?>
                        {!! Form::model($order, ['route' => ['admindashboard.updateschedule', $order->order_id], 'method'=>'POST','id'=>'editschedule'],array('class' => 'form-inline')) !!}
                        @csrf
                        <div class="row">
                            <div class="col-sm-4">
                                <h1 class="tagline">{{$product_name}}</h1>

                                <div class="form-group">
                                    <label for="name"><strong>Pre Prod Conf Date
                                        </strong><span id="confdate">&#9432;</span></label>
                                    <div class='input-group date' id="planned_pre_prod">
                                        <input type='datetime-local' name="planned_pre_prod" id='planned_pre_prod'
                                               class="form-control"
                                               value="<?php if (preg_match("/[1-9]/", $ordersh[0]['planned_pre_prod'])) {
                                               echo date("Y-m-d\TH:i", strtotime($ordersh[0]['planned_pre_prod']));
                                           }?>"/>
                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                                              id='planned_pre_prod'></span></span>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label for="name"><strong>Planned Pre Prod Date</strong></label>
                                    <div class='input-group' id="planned_post_prod">
                                        <input type='date' name="planned_post_prod" id='planned_post_prod'
                                               class="form-control"
                                               value="<?php if (preg_match("/[1-9]/", $ordersh[0]['planned_post_prod'])) {
                                               echo date("Y-m-d", strtotime($ordersh[0]['planned_post_prod']));
                                           } ?>"/>
                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                                              id='planned_post_prod'></span></span>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label for="name"><strong>Est Start Build Date</strong></label>

                                    <div class='input-group' id="est_ship">
                                        <input type='date' name="est_ship" id='est_ship' class="form-control"
                                               value="<?php if (preg_match("/[1-9]/", $ordersh[0]['est_ship'])) {
                                               echo date("Y-m-d", strtotime($ordersh[0]['est_ship']));
                                           }?>"/>
                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                                              id='est_ship'></span></span>
                                    </div>

                                </div>


                                <div class="form-group">
                                    <label for="name"><strong>Est Completion Date</strong></label>
                                    <div class='input-group' id="est_completion_date">
                                        <input type='date' name="est_completion_date" id='est_completion_date'
                                               class="form-control"
                                               value="<?php if (preg_match("/[1-9]/", $ordersh[0]['est_completion_date'])) {
                                               echo date("Y-m-d", strtotime($ordersh[0]['est_completion_date']));
                                           }?>"/>
                                        <span class="input-group-addon">
                               <span class="glyphicon glyphicon-calendar" id='est_completion_date'></span></span>
                                    </div>
                                </div>


                            </div>

                            <div class="col-sm-4">
                                <h1 class="tagline">Shipping</h1>

                                <div class="form-group">
                                    <label for="name"><strong>Port Cut-Off Date
                                        </strong></label>

                                    <div class='input-group' id="cutoff">
                                        <input type='date' name="cutoff" id='cutoff' class="form-control"
                                               value="<?php if (preg_match("/[1-9]/", $ordersh[0]['cutoff_date'])) {
                                               echo date("Y-m-d", strtotime($ordersh[0]['cutoff_date']));
                                           } ?>"/>
                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                                              id='est_ship'></span></span>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label for="name"><strong>Shipment Date</strong></label>
                                    <div class='input-group' id="date_shipment">
                                        <input type='date' name="date_shipment" id='date_shipment' class="form-control"
                                               value="<?php if (preg_match("/[1-9]/", $ordersh[0]['shipment_date'])) {
                                               echo date("Y-m-d", strtotime($ordersh[0]['shipment_date']));
                                           } ?>"/>
                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                                              id='est_ship'></span></span>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label for="name"><strong>Arrival Date</strong></label>
                                    <div class='input-group' id="date_arrival">
                                        <input type='date' name="date_arrival" id='date_arrival' class="form-control"
                                               value="<?php if (preg_match("/[1-9]/", $ordersh[0]['arrival_date'])) {
                                               echo date("Y-m-d", strtotime($ordersh[0]['arrival_date']));
                                           } ?>"/>
                                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                                              id='est_ship'></span></span>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label for="name"><strong>Vessel</strong></label>
                                    {{--                                        {!! Form::text('vessel', null, array('placeholder' => 'Vessel','class' => 'form-control', 'id' => 'vessel')) !!}--}}
                                    <input type="text" value="{{ $ordersh[0]['vessel'] }}" class="form-control"
                                           id="vessel" name="vessel">
                                </div>


                                <div class="form-group">
                                    <label for="name"><strong>Port Of Loading</strong></label>
                                    {{--{!! Form::text('loading_port', null, array('placeholder' => 'Port of Loading','class' => 'form-control', 'id' => 'loading_port')) !!}--}}
                                    <input type="text" value="{{ $ordersh[0]['loading_port'] }}" class="form-control"
                                           id="loading_port" name="loading_port">
                                </div>


                                <div class="form-group">
                                    <label for="name"><strong>Port of Discharge</strong></label>
                                    {{--{!! Form::text('discharge_port', null, array('placeholder' => 'Port of Discharge','class' => 'form-control', 'id' => 'discharge_port')) !!}--}}
                                    <input type="text" value="{{ $ordersh[0]['discharge_port'] }}" class="form-control"
                                           id="discharge_port" name="discharge_port">
                                </div>

                            </div>

                            <div class="col-sm-4">
                                <h1 class="tagline">Freight</h1>


                                <div class="form-group">
                                    <label for="name"><strong>Booking/BOL Number
                                        </strong></label>
                                    <div class="input-group">
                                        {{--{!! Form::text('bolnumber', null, array('placeholder' => 'Booking/BOL Number','class' => 'form-control', 'id' => 'bolnumber')) !!}--}}
                                        <input type="text" value="{{ $ordersh[0]['bolnumber'] }}" class="form-control"
                                               id="bolnumber" name="bolnumber">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary" onclick="copyText()"
                                                    aria-expanded="false"
                                                    name="copy-text">
                                                Copy
                                            </button>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label for="name"><strong>Req Freight Service</strong></label>
                                    <div class="input-group">
                                        <select name="freight_service" class="form-control" id="freight_service">
                                            <option value="">Select</option>
                                            @foreach($freights as $freight)

                                                <option
                                                    value="{{@$freight['url']}}" {{ ($ordersh[ 0 ]['freight_service'] == @$freight['url'] ? 'selected' : '') }}>
                                                    {{@$freight['name']}}
                                                </option>

                                            @endforeach


                                        </select>
                                        <span class="input-group-addon" id="clear_addon">
                               <a href="#" class="btn btn-outline-secondary" target="_blank" id="track">Track</a>
                           </span>
                                    </div>
                                </div>


                                <input type="hidden" value="{{ $ordersh[0]['freight'] }}" class="form-control"
                                       id="freight" name="freight">

                                <input type='hidden' name="req_ship" id='req_ship' class="form-control"
                                       value=""/>

                            </div>

                            <input type="hidden" name="user_id" id="user_id" value="{{$order->user_id}}"/>
                            <input type="hidden" name="order_id" id="order_id" value="{{$order->order_id}}"/>

                            <div>
                                <label for="company_owned"><strong>Send Email</strong></label>
                                <input type="checkbox" placeholder="Name" class="form-control"
                                       id="schduleemail" name="schduleemail" value="1" checked>
                                <br/>
                                <br/>
                                <button name="redirect" value="off" type="submit" class="btn green-btn" id="">Save
                                </button>
                                <button name="redirect" value="on" type="submit" class="btn green-btn"
                                        id="update-form update-form-for-admin">Save and Close
                                </button>

                                <button type="button" class="btn btn-secondary red-btn" id="cancel">Cancel
                                </button>

                            </div>
                        </div>
                        </form>


                        <div id="popupconf" class="overlay">
                            <div class="popup">
                                <h2>Warning:</h2>

                                <div class="content">
                                    TITLE OF GOODS - Shall not pass to the dealer until payment is received
                                    in full.<br/>
                                    The {{$product_name}} model, trailer, and/or engine cannot be changed within 1 month
                                    of the spray date.<br/>
                                    Approved changes after confirmed will incur a $1250.00 charge per
                                    change.<br/>
                                    Balance payment is required<br/>
                                    All shipments of {{$product_name}} and/or Trailer are made EXW "Ex-Works" from USA
                                    Factory.<br/>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div
                        class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'documents-tab' ? 'show active' : '' }}"
                        id="documents" role="tabpanel" aria-labelledby="documents-tab">

                        <ul class="nav nav-tabs" id="myTabList" role="tablist">

                            <li class="nav-item active">
                                <a class="nav-link  {{ (old('subtab_document') ?? session('subtab_document')) == 'documentation-tab' ? 'active' : '' }}"
                                   id="documentation-tab" data-toggle="tab" data-tab-group="subtab_document"
                                   href="#documentation" role="tab"
                                   aria-controls="documentation" aria-selected="true">Documentation</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ (old('subtab_document') ?? session('subtab_document')) == 'images-tab' ? 'active' : '' }}"
                                   id="images-tab" data-toggle="tab" data-tab-group="subtab_document" href="#images"
                                   role="tab"
                                   aria-controls="images" aria-selected="true">Images</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ (old('subtab_document') ?? session('subtab_document')) == 'invoicedocument-tab' ? 'active' : '' }}"
                                   id="invoicedocument-tab" data-toggle="tab" data-tab-group="subtab_document"
                                   href="#invoicedocument"
                                   role="tab"
                                   aria-controls="invoicedocument" aria-selected="true">Admin Document</a>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="documentation" role="tabpanel"
                                 aria-labelledby="documentation-tab">
                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data" id="tvc">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            Confirmation:
                                        </div>
                                        <?php
                                        if (isset($doc[ 'Confirmation' ]) && !empty($doc[ 'Confirmation' ])) {
                                            ?>
                                        <div class="col-md-2">
                                            <a title="Confirmation" target="_blank"
                                               href="/file/download/{{ $doc['Confirmation']['id'] }}">Confirmation
                                                Certificate
                                            </a>
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/Confirmation/'.$orders[0]->order_id.'/delete') }}"
                                               onclick="return confirm('Are you sure you want to Delete Confirmation VIN Certificate?');"
                                               title="Delete Confirmation VIN Certificate"><i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the Confirmation">
                                                <input type="checkbox" id="confirmation"
                                                       data-value="{{ $doc['Confirmation']['id'] }}"
                                                       class="certificate_confirmation" {{ $doc['Confirmation']['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                            <?php
                                        } else {
                                            ?>
                                        <div class="col-md-2">
                                            <input name="file_10" type="file" required>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </form>
                                <hr>
                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data" id="tvc">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            Trailer VIN Certificate:
                                        </div>

                                        <?php
                                        if (isset($doc[ 'Trailer' ]) && !empty($doc[ 'Trailer' ])) {
                                            //dd($doc);
                                            ?>
                                        <div class="col-md-2">
                                            <a title="Trailer VIN Certificate" target="_blank"
                                               href="/file/download/{{ $doc['Trailer']['id'] }}">Trailer Certificate</a>
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/Trailer/'.$orders[0]->order_id.'/delete') }}"
                                               onclick="return confirm('Are you sure you want to Delete Trailer VIN Certificate?');"
                                               title="Delete Trailer VIN Certificate"><i
                                                    class="fas fa-trash"></i></a>
                                        </div>
                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the Trainer Certificate">
                                                <input type="checkbox" id="trailer"
                                                       data-value="{{ $doc['Trailer']['id'] }}"
                                                       class="certificate_trainer" {{ $doc['Trailer']['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                            <?php
                                        } else {
                                            ?>
                                        <div class="col-md-2">
                                            <input name="file_1" type="file" required>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                            <?php
                                        }
                                        ?>

                                    </div>
                                </form>
                                <hr>

                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            Vessel Certificate:
                                        </div>
                                        <?php
                                        if (isset($doc[ 'Vessel' ]) && !empty($doc[ 'Vessel' ])) {
                                            ?>
                                        <div class="col-md-2">
                                            <a target="_blank" href="/file/download/{{ $doc['Vessel']['id'] }}">Vessel
                                                Certificate</a>
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/Vessel/'.$orders[0]->order_id.'/delete') }}"
                                               onclick="return confirm('Are you sure you want to Delete Vessel Certificate?');"
                                               title="Delete Vessel Certificate"><i
                                                    class="fas fa-trash"></i></a>
                                        </div>
                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the Vessel Certificate">
                                                <input type="checkbox" id="vessel"
                                                       data-value="{{ $doc['Vessel']['id'] }}"
                                                       class="certificate_vessel" {{ $doc['Vessel']['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                            <?php
                                        } else {
                                            ?>
                                        <div class="col-md-2">
                                            <input name="file_2" type="file" required/>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </form>
                                <hr>
                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            Builders Certificate:
                                        </div>
                                        <?php
                                        if (isset($doc[ 'Builders' ]) && !empty($doc[ 'Builders' ])) {
                                            ?>
                                        <div class="col-md-2">
                                            <a title="Builders Certificate" target="_blank"
                                               href="/file/download/{{ $doc['Builders']['id'] }}">Builders
                                                Certificate</a>&nbsp;
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/Builders/'.$orders[0]->order_id.'/delete') }}"
                                               onclick="return confirm('Are you sure you want to Delete Builders Certificate?');"
                                               title="Delete Builders Certificate"><i
                                                    class="fas fa-trash"></i></a>
                                        </div>
                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the Builders Certificate">
                                                <input type="checkbox" id="builder"
                                                       data-value="{{ $doc['Builders']['id'] }}"
                                                       class="certificate_builder" {{ $doc['Builders']['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                            <?php
                                        } else {
                                            ?>
                                        <div class="col-md-2">
                                            <input name="file_3" type="file" required/>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </form>
                                <hr>
                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            House Bill of Lading:
                                        </div>
                                        <?php
                                        if (isset($doc[ 'House' ]) && !empty($doc[ 'House' ])) {
                                            ?>
                                        <div class="col-md-2">
                                            <a title="House Bill of Lading" target="_blank"
                                               href="/file/download/{{ $doc['House']['id'] }}">House Bill of Lading</a>
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/House/'.$orders[0]->order_id.'/delete') }}"
                                               onclick="return confirm('Are you sure you want to Delete House Bill of Lading?');"
                                               title="Delete House Bill of Lading"><i
                                                    class="fas fa-trash"></i></a>
                                        </div>
                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the House Bill of Lading">
                                                <input type="checkbox" id="housing"
                                                       data-value="{{ $doc['House']['id'] }}"
                                                       class="certificate_housing" {{ $doc['House']['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                            <?php
                                        } else {
                                            ?>
                                        <div class="col-md-2">
                                            <input name="file_4" type="file" required/>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </form>
                                <hr>
                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            Vehicle Import Permit:
                                        </div>
                                        <?php
                                        if (isset($doc[ 'Vehicle' ]) && !empty($doc[ 'Vehicle' ])) {
                                            ?>
                                        <div class="col-md-2">
                                            <a title="Vehicle Import Permit" target="_blank"
                                               href="/file/download/{{ $doc['Vehicle']['id'] }}">Vehicle Import
                                                Permit</a>
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/Vehicle/'.$orders[0]->order_id.'/delete') }}"
                                               onclick="return confirm('Are you sure you want to Delete Vehicle Import Permit?');"
                                               title="Delete Vehicle Import Permit"><i
                                                    class="fas fa-trash"></i></a>
                                        </div>
                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the Vehicle Import Permit">
                                                <input type="checkbox" id="vehicle"
                                                       data-value="{{ $doc['Vehicle']['id'] }}"
                                                       class="certificate_vehicle" {{ $doc['Vehicle']['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                            <?php
                                        } else {
                                            ?>
                                        <div class="col-md-2">
                                            <input name="file_5" type="file" required/>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </form>
                                <hr>
                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            Delivery Order:
                                        </div>
                                        <?php
                                        if (isset($doc[ 'Delivery' ]) && !empty($doc[ 'Delivery' ])) {
                                            ?>
                                        <div class="col-md-2">
                                            <a title="Delivery Order" target="_blank"
                                               href="/file/download/{{ $doc['Delivery']['id'] }}">Delivery Order</a>
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/Delivery/'.$orders[0]->order_id.'/delete') }}"
                                               onclick="return confirm('Are you sure you want to Delete Delivery Order?');"
                                               title="Delete Delivery Order"><i
                                                    class="fas fa-trash"></i></a>
                                        </div>
                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the Delivery Order">
                                                <input type="checkbox" id="delivery"
                                                       data-value="{{ $doc['Delivery']['id'] }}"
                                                       class="certificate_delivery" {{ $doc['Delivery']['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                            <?php
                                        } else {
                                            ?>
                                        <div class="col-md-2">
                                            <input name="file_6" type="file" required/>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </form>
                                <hr>
                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            Master Bill of Lading:
                                        </div>
                                        <?php
                                        if (isset($doc[ 'Master' ]) && !empty($doc[ 'Master' ])) {
                                            ?>
                                        <div class="col-md-2">
                                            <a title="Master Bill of Lading" target="_blank"
                                               href="/file/download/{{ $doc['Master']['id'] }}">Master Bill of
                                                Lading</a>
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/Master/'.$orders[0]->order_id.'/delete') }}"
                                               onclick="return confirm('Are you sure you want to Delete Master Bill of Lading?');"
                                               title="Delete Master Bill of Lading"><i
                                                    class="fas fa-trash"></i></a>
                                        </div>
                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the Master Bill of Lading">
                                                <input type="checkbox" id="master"
                                                       data-value="{{ $doc['Master']['id'] }}"
                                                       class="certificate_master" {{ $doc['Master']['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                            <?php
                                        } else {
                                            ?>
                                        <div class="col-md-2">
                                            <input name="file_7" type="file" required/>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </form>
                                <hr>
                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            Dock Receipt:
                                        </div>
                                        <?php
                                        if (isset($doc[ 'Receipt' ]) && !empty($doc[ 'Receipt' ])) {
                                            ?>
                                        <div class="col-md-2">
                                            <a title="Receipt" target="_blank"
                                               href="/file/download/{{ $doc['Receipt']['id'] }}">Dock Receipt</a>
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/Receipt/'.$orders[0]->order_id.'/delete') }}"
                                               onclick="return confirm('Are you sure you want to Delete Dock Receipt?');"
                                               title="Delete Dock Receipt"><i
                                                    class="fas fa-trash"></i></a>
                                        </div>
                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the Master Bill of Lading">
                                                <input type="checkbox" id="master"
                                                       data-value="{{ $doc['Receipt']['id'] }}"
                                                       class="certificate_master" {{ $doc['Receipt']['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                            <?php
                                        } else {
                                            ?>
                                        <div class="col-md-2">
                                            <input name="file_8" type="file" required/>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </form>
                                <hr>

                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            Delivery Invoice:
                                        </div>
                                        <?php
                                        if (isset($doc[ 'DeliveryInvoice' ]) && !empty($doc[ 'DeliveryInvoice' ])) {
                                            ?>
                                        <div class="col-md-2">
                                            <a title="Delivery Invoice" target="_blank"
                                               href="/file/download/{{ $doc['DeliveryInvoice']['id'] }}">Delivery
                                                Invoice</a>
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/DeliveryInvoice/'.$orders[0]->order_id.'/delete') }}"
                                               onclick="return confirm('Are you sure you want to Delete Delivery Invoice?');"
                                               title="Delete Delivery Invoice"><i
                                                    class="fas fa-trash"></i></a>
                                        </div>

                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the Delivery Invoice">
                                                <input type="checkbox" id="delivery"
                                                       data-value="{{ $doc['DeliveryInvoice']['id'] }}"
                                                       class="certificate_delivery_invoice" {{ $doc['DeliveryInvoice']['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                            <?php
                                        } else {
                                            ?>
                                        <div class="col-md-2">
                                            <input name="file_12" type="file" required/>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </form>
                                <hr>
                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <?php
                                    if (isset($multi) && !empty($multi)) {
                                    foreach ($multi as $other){
                                    if ($other[ 'type' ] == 'Invoices') {
                                        ?>
                                    <div class="row">
                                        <div class="col-md-2">
                                            Invoices:
                                        </div>
                                        <div class="col-md-2">
                                            <a title="Invoices" target="_blank"
                                               href="/file/download/{{ $other['id'] }}">{{ $other['document'] }}
                                            </a>
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/'.$other['id'].'/delOther') }}"
                                               onclick="return confirm('Are you sure you want to Delete Invoices?');"
                                               title="Delete Invoices">
                                                <i class="fas fa-trash"></i></a>
                                        </div>
                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the Invoices">
                                                <input type="checkbox" id="ce" data-value="{{ $other['id'] }}"
                                                       class="certificate_ce" {{ $other['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                    </div>
                                        <?php
                                    }
                                    }
                                    }
                                    if (count($multi) < 9) {
                                        ?>
                                    <div class="row">
                                        <div class="col-md-2">
                                            Invoices:
                                        </div>
                                        <div class="col-md-2 after-add-more">
                                            <input name="file_13" type="file" required>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                    </div>

                                        <?php

                                    }

                                    else {
                                        ?>

                                    <div class="row">
                                        <div class="col-md-2">
                                            Invoices:
                                        </div>
                                        <div class="col-md-2 after-add-more">
                                            <input name="file_13" type="file" required>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                    </div>
                                        <?php
                                    }
                                    ?>

                                </form>
                                <hr>
                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            Insurance Certificates:
                                        </div>
                                        <?php
                                        if ( !empty($doc[ 'InsuranceCertificate' ])) {
                                            ?>
                                        <div class="col-md-2">
                                            <a title="Insurance Certificate" target="_blank"
                                               href="/file/download/{{ $doc['InsuranceCertificate']['id'] }}">Insurance
                                                Certificate</a>
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/InsuranceCertificate/'.$orders[0]->order_id.'/delete') }}"
                                               onclick="return confirm('Are you sure you want to Delete Insurance Certificates?');"
                                               title="Delete Insurance Certificates"><i class="fas fa-trash"></i></a>
                                        </div>
                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the Insurance Certificates">
                                                <input type="checkbox" id="insurance_certificates"
                                                       data-value="{{ $doc['InsuranceCertificate']['id'] }}"
                                                       class="certificate_master" {{ $doc['InsuranceCertificate']['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                            <?php
                                        } else {
                                            ?>
                                        <div class="col-md-2">
                                            <input name="file_14" type="file" required/>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </form>
                                <hr>
                                <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <?php
                                    if (isset($multi) && !empty($multi)) {
                                    foreach ($multi as $other){
                                    if ($other[ 'type' ] == 'Others') {
                                        ?>
                                    <div class="row">
                                        <div class="col-md-2">
                                            Multiple Documents:
                                        </div>
                                        <div class="col-md-2">
                                            <a title="CE Documents" target="_blank"
                                               href="/file/download/{{ $other['id'] }}">{{ $other['document'] }}</a>
                                        </div>
                                        <div class="col-md-1">
                                            <a class="btn red-btn btn-sm"
                                               href="{{ url('admindashboard/'.$other['id'].'/delOther') }}"
                                               onclick="return confirm('Are you sure you want to Delete CE Documents?');"
                                               title="Delete CE Documents">
                                                <i class="fas fa-trash"></i></a>
                                        </div>
                                        <div class="col-md-1">
                                            Share
                                            <label class="switch" title="Enable/Disable the CE Document">
                                                <input type="checkbox" id="ce" data-value="{{ $other['id'] }}"
                                                       class="certificate_ce_{{ $other['id'] }}" {{ $other['access'] === 1 ? 'checked' : '' }}/>
                                                <div class="slider"></div>
                                            </label>
                                        </div>
                                    </div>
                                        <?php
                                        ?>
                                        <?php
                                    }

                                    }
                                    if (count($multi) < 5) {
                                        ?>
                                    <div class="row">
                                        <div class="col-md-2">
                                            Add more Documents:
                                        </div>
                                        <div class="col-md-2 after-add-more">
                                            <input name="file_9" type="file" required>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                    </div>

                                        <?php

                                    }
                                    }
                                    else {
                                        ?>

                                    <div class="row">
                                        <div class="col-md-2">
                                            Multiple Documents:
                                        </div>
                                        <div class="col-md-2 after-add-more">
                                            <input name="file_9" type="file" required>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn green-btn btn-sm">
                                                Submit
                                            </button>
                                        </div>
                                    </div>
                                        <?php
                                    }
                                    ?>

                                </form>


                            </div>

                            <div class="tab-pane fade show" id="images" role="tabpanel"
                                 aria-labelledby="images-tab">

                                <link
                                    href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                                    rel="stylesheet">

                                <script
                                    src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>
                                {{--   <form method="post" action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}"
                                         enctype="multipart/form-data">--}}
                                @csrf
                                <?php
                                //dump();
                                //dump();
                                if (isset($multiImage) && !empty($multiImage)) {

                                if (count($multiImage) < 6) {
                                    ?>

                                <form action="{{ route('imagesdropzone.storeimagesDropzone') }}" method="post"
                                      enctype="multipart/form-data" id="imagedropzone" class="dropzone">
                                    @csrf
                                    <div>
                                        <h3>Upload Multiple Images and Videos By Click On Box</h3>
                                    </div>
                                    <input type="hidden" id="image_iddropzone" name="image_iddropzone"
                                           value="{{$orders[0]->order_id}}">
                                </form>

                                {{--<div class="row">
                                    <div class="col-md-2">
                                        Add more Image:
                                    </div>
                                    <div class="col-md-2 after-add-more">
                                        <input name="file_11" type="file" required>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn green-btn btn-sm">
                                            Submit
                                        </button>
                                    </div>
                                </div>--}}
                                    <?php
                                }

                                }else {
                                    ?>

                                <form action="{{ route('imagesdropzone.storeimagesDropzone') }}" method="post"
                                      enctype="multipart/form-data" id="imagedropzone" class="dropzone">
                                    @csrf
                                    <div>
                                        <h3>Upload Multiple Images and Videos By Click On Box</h3>
                                    </div>
                                    <input type="hidden" id="image_iddropzone" name="image_iddropzone"
                                           value="{{$orders[0]->order_id}}">
                                </form>

                                {{-- <div class="row">
                                     <div class="col-md-2">
                                         Add an Image
                                     </div>
                                     <div class="col-md-2 after-add-more">
                                         <input name="file_11" type="file" required>
                                     </div>
                                     <div class="col-md-2">
                                         <button type="submit" class="btn green-btn btn-sm">
                                             Submit
                                         </button>
                                     </div>
                                 </div>--}}
                                    <?php
                                }
                                ?>
                                {{--</form>--}}
                                <br/>
                                <div>

                                    <!-- Buttons to choose list or grid view -->
                                    <a class="btnwar btnwarimage2 active" onclick="listImageView()">
                                        <i class="fa fa-bars"></i> List
                                    </a>
                                    <a class="btnwar btnwarimage3" onclick="gridImageView()"><i
                                            class="fa fa-th-large"></i> Grid
                                    </a>
                                </div>

                                <div id="attachmentimage-list">
                                    <table class="table table-on-create" id="attachmentimage-table">
                                        <thead class="thead-dark table-bordered">
                                        <tr class="">
                                            <th></th>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Share</th>
                                            <th>Description</th>

                                        </tr>
                                        </thead>

                                        <?php $count = 1;
                                        foreach ($multiImage as $other) { ?>

                                        <tr class="data-row" id="tr_{{$count}}">
                                                <?php //dd($data); ?>
                                            <td><a href="{{ url('admindashboard/'.$other['id'].'/delImages') }}"
                                                   onclick="return confirm('Are you sure you want to Delete Image_{{ $other['id'] }}?');"
                                                   title="Delete an Image_{{ $other['id'] }}">
                                                    <i class="fas fa-trash"></i></a><a
                                                    title="Edit" href="javascript:;"
                                                    id="edit_imageattachmentlist" data-id="{{ $other['id'] }}"><i
                                                        class="fas fa-edit"></i></a></td>
                                            <td class="c">{{ $count }}</td>
                                            <td style="display: none;" class="result_id">{{ $other['id'] }}</td>

                                            <td class="image_name"><a title="Download Image_{{ $other['id'] }}"
                                                                      target="_blank"
                                                                      href="/file/download/{{ $other['id'] }}">{{ $other['document'] }}</a>
                                            </td>
                                            <td class="share"> Share
                                                <label class="switch" title="Enable/Disable the CE Document">
                                                    <input type="checkbox" id="ce" data-value="{{ $other['id'] }}"
                                                           class="certificate_ce_{{$other['id']}}" {{ $other['access'] === 1 ? 'checked' : '' }}/>
                                                    <div class="slider"></div>
                                                </label></td>
                                            <td class="imagenewdesc_{{@$other['id']}}">{{@$other['description'] }}</td>

                                                <?php $count++; ?>
                                        </tr>

                                        <?php } ?>
                                    </table>

                                </div>
                                <div id="attachmentimage-grid">


                                </div>

                                <div class="modal fade" id="editimagetab_desc" tabindex="-1" role="dialog"
                                     aria-labelledby="editimagetab_desc-label"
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
                                            <div class="modal-body" id="editimagetab_desc-body-content">
                                                <div class="card text-white bg-dark mb-0">
                                                    <!-- desc -->
                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Description:</label>
                                                        <textarea class="form-control rounded-0"
                                                                  name="editimage_description"
                                                                  id="editimage_description" rows="10"></textarea>
                                                    </div><!-- /desc -->
                                                    <input type="hidden" id="editimagedescmodal"
                                                           name="editimagedescmodal">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn green-btn" id="descriptionimage-submit"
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
                                    Dropzone.options.imagedropzone =
                                        {
                                            maxFiles: 1,
                                            maxFilesize: 50000,
                                            //~ renameFile: function(file) {
                                            //~ var dt = new Date();
                                            //~ var time = dt.getTime();
                                            //~ return time+"-"+file.name;    // to rename file name but i didn't use it. i renamed file with php in controller.
                                            //~ },
                                            acceptedFiles: ".jpeg,.jpg,.png,.JPG",
                                            addRemoveLinks: true,
                                            timeout: 50000,
                                            init: function () {
                                            },
                                            removedfile: function (file) {
                                                if (this.options.dictRemoveFile) {
                                                    return Dropzone.confirm("Are You Sure to " + this.options.dictRemoveFile, function () {
                                                        if (file.previewElement.id != "") {
                                                            var name = file.previewElement.id;
                                                        } else {
                                                            var name = file.name;
                                                        }

                                                        var fileRef;
                                                        return (fileRef = file.previewElement) != null ?
                                                            fileRef.parentNode.removeChild(file.previewElement) : void 0;
                                                    });
                                                }
                                            },

                                            success: function (file, response) {


                                                console.log(response);
                                                let table_counter = 0;
                                                let last_counter = $('#attachmentimage-table tr').last().attr('id');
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
                                                    '<td>&nbsp;' +
                                                    '<a href="/admindashboard/' + response.lastinsert.id + '/delImages" onclick="return confirm("Are you sure you want to Delete Image_"' + response.lastinsert.id + '?");" title="Delete an Image_' + response.lastinsert.id + '"><i class="fas fa-trash" ></i></a><a title="Edit" href="javascript:;" id="edit_imageattachmentlist" data-id="' + response.lastinsert.id + '"><i class="fas fa-edit"></i></a>' +
                                                    '<td class="c">' + table_counter + '</td>' +
                                                    '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                                                    '<td id="image_name" class="image_name" data-value="' + response + '"><a title="Download Image_' + response.lastinsert.document + '" target="_blank" href="/file/download/' + response.lastinsert.id + '">' + response.lastinsert.document + '</a></td>' +
                                                    '<td class="share"> Share <label class="switch" title="Enable/Disable the CE Document"> <input type="checkbox" id="ce" data-value="' + response.lastinsert.id + '" class="certificate_ce_' + response.lastinsert.id + '"> <div class="slider"></div> </label></td>' +
                                                    '<td class="imagenewdesc_' + response.lastinsert.id + '">' + response.lastinsert.description + '</td>' +
                                                    '</tr>';


                                                $('#attachmentimage-table').append(html);
                                                gridImageView();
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

                            <div class="tab-pane fade show" id="invoicedocument" role="tabpanel"
                                 aria-labelledby="invoicedocument-tab">
                                <link
                                    href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                                    rel="stylesheet">

                                <script
                                    src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>

                                <form action="{{ url('admindashboard/'.$orders[0]->order_id.'/tvc')  }}" method="post"
                                      enctype="multipart/form-data" id="dropzone" class="dropzone">
                                    @csrf
                                    <div>
                                        <h3>Upload Multiple Images and Videos By Click On Box</h3>
                                    </div>
                                    <input type="hidden" id="admindocument_orderid" name="admindocument_orderid"
                                           value="{{$orders[0]->order_id}}">
                                </form>
                                <br/>

                                <table class="table table-on-create" id="admindocument-table">
                                    <thead class="thead-dark table-bordered">
                                    <tr class="">
                                        <th></th>
                                        <th>ID</th>
                                        <th>Created By</th>
                                        <th>Date</th>
                                        <th>Name</th>

                                    </tr>
                                    </thead>

                                    <?php $count = 1; ?>
                                    @foreach($admindocuments as  $value => $option)

                                        <tr class="data-row" id="tr_{{$count}}">
                                                <?php //dd($data); ?>
                                            <td><a title="Delete" href="javascript:;"
                                                   onclick="return  deleteAdmindocumentRow($(this), {{ $option->id }}, {{ $count }})"
                                                   id="admindocument-delete">
                                                    <i class="fas fa-trash"></i>
                                                </a></td>
                                            <td class="c">{{ $count }}</td>
                                            <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                            <td class="created_by">{{$option->name}}</td>
                                            <td class="created_from"><?php echo date('m/d/Y',
                                                    strtotime($option->created_at)); ?></td>
                                            <td class="image_name"><a id="show-attachment-admindocument"
                                                                      data-item-id="{{ $option->id }}"
                                                                      title="{{ $option->document }}"
                                                >{{$option->document}} </a>
                                            </td>


                                                <?php $count++; ?>
                                        </tr>
                                    @endforeach
                                </table>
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
                                                            url: '/admindocument/DeleteAttachments/' + {{$orders[0]->order_id}},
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
                                                let last_counter = $('#admindocument-table tr').last().attr('id');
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
                                                    '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAdmindocumentRow($(this),' + response.lastinsert.id + ',' + table_counter + ')" id="admindocument-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash"></i></a></td>' +
                                                    '<td class="c">' + table_counter + '</td>' +
                                                    '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                                                    '<td class="created_from">' + response.lastinsert.name + '</td>' +
                                                    '<td class="created_by">' + finalDate + '</td>' +
                                                    '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-admindocument" data-item-id="' + response.lastinsert.id + '" title="' + response.lastinsert.document + '" >' + response.lastinsert.document + '</a></td>' +
                                                    '</tr>';


                                                $('#admindocument-table').append(html);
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

                            <div id="popup1" class="overlay">
                                <div class="popup">
                                    <h2>Warning:</h2>

                                    <div class="content">
                                        Are you sure you want to share this document with the Dealer?
                                    </div>
                                    <input type="hidden" id="closeclass" value="">
                                    <button class="close" id="closeok" data-value="">OK</button>
                                    <button class="close" id="closecancel">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>


                    </div>

                    <div
                        class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'transfer-tab' ? 'show active' : '' }}"
                        id="transfer" role="tabpanel" aria-labelledby="transfer-tab">

                        <div class="justify-content-center">
                            <div id="tsucess" class="alert alert-success" style="display: none"></div>
                            <div class='col-sm-12 row'>
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="name"><strong>Current User :</strong></label>

                                        <input type="text" readonly for="name" class="form-control"
                                               value="{{$order->name}}"/>

                                    </div>
                                </div>

                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="name"><strong>Transfer/Copy : </strong></label>
                                        <select id="action" class="form-control" name="action" required>
                                            <option value="">Select</option>

                                            <option value="transfer">Transfer</option>

                                            <option value="copy">Copy</option>

                                        </select>
                                    </div>
                                </div>
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="name"><strong>To : </strong></label>
                                        <select id="users" class="form-control" name="users" required>
                                            <option value="">Select User</option>
                                            @foreach ($transfer as $key => $user)
                                                <option value="{{$user->id}}">
                                                    {{$user->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="text-center">
                                <div class="form-group">
                                    <button type="submit" class="btn green-btn" id="update-transfer">Update</button>
                                </div>
                            </div>


                        </div>

                    </div>

                    <div
                        class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'history-tab' ? 'show active' : '' }}"
                        id="history" role="tabpanel" aria-labelledby="history-tab">


                        <h3>Order Logs</h3>
                        <table class="table" width="100%">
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
                            @foreach($orderlogs as $key => $log)
                                <tr>
                                    <td>
                                        {{$log->id}}
                                    </td>
                                    <td><?php echo html_entity_decode($log->subject); ?></td>
                                    <td>{{ $log->user_id }}</td>
                                    <td class="text-danger">{{ $log->agent }}</td>
                                    <td class="text-warning">{{ $log->ip }}</td>


                                    <td>
                                            <?php
                                            $userTz = auth()->user()->timezone ?? config('app.timezone');

                                            echo \Carbon\Carbon::parse($log->created_at, 'UTC')
                                                               ->timezone($userTz)
                                                               ->format('F j, Y, g:i a');
                                            ?>
                                    </td>


                                </tr>

                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div
                        class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'received-tab' ? 'show active' : '' }}"
                        id="received" role="tabpanel" aria-labelledby="received-tab">
                        <?php //dump($orders); dump($boatOrderReceivedForm);//dump($orders) ?>
                        @if($boatOrderReceivedForm !=null)
                            <div class="row">
                                <div class="col-md-11">
                                    <h4>{!! $formContents['recieved_heading_label'] ?? "RECEIVED DETAILED $product_name INSPECTION REPORT" !!}</h4>
                                </div>
                                <div class="col-md-1">
                                    <a href="javascript:;" data-toggle="modal" data-target="#exampleModal"
                                       class="float-right btn green-btn">Edit</a>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="dealership_name">*{!! $formContents['dealership_name_label'] ?? 'Dealership Name' !!}</label>
                                        <input name="dealership_name" type="text" class="form-control"
                                               id="dealership_name" readonly="readonly"
                                               value="{{ $orders[0]->name }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="hull_sn">*{!! $formContents['hull_sn_label'] ?? config('labels.hull_label') !!}</label>
                                        <input name="hull_sn" type="text" class="form-control" id="hull_sn"
                                               readonly="readonly" value="{{ $orders[0]->hull_id }}">
                                        @if($orders[0]->hull_id == null)
                                            <small id="emailHelp"
                                                   class="form-text text-muted text-danger">{{ config('labels.hull_label') }}
                                                not
                                                available.</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="model_year">*{!! $formContents['model_year_label'] ?? 'Model Year' !!}</label>
                                        <input name="model_year" type="text" class="form-control" id="model_year"
                                               readonly="readonly" value="{{ $orders[0]->year }}">
                                    </div>
                                </div>

                                <div class="col-md-12">

                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="boat_model">*{!! $formContents['boat_model_label'] ?? $product_name .' Model' !!}</label>
                                        <input name="boat_model" type="text" class="form-control" id="boat_model"
                                               readonly="readonly" value="{{ $orders[0]->model }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label
                                            for="today_date">*{!! $formContents['today_date_label'] ?? "Today's Date" !!}</label>


                                        <input name="today_date" type="date" class="form-control"
                                               id="today_date"
                                               readonly="readonly" value="<?php echo date('Y-m-d'); ?>">


                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="dealer_rep">*{!! $formContents['dealer_rep_label'] ?? "Dealer Rep (Your Name)" !!}</label>
                                        <input name="dealer_rep" type="text" class="form-control" id="dealer_rep"
                                               disabled
                                               placeholder="Dealer Rep"
                                               value="{{ isset($boatOrderReceivedForm->dealer_rep)?$boatOrderReceivedForm->dealer_rep:'' }}"
                                               required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label
                                            for="date_received_at_dealership">*{!! $formContents['date_received_at_dealership_label'] ?? "Date Received at Dealership" !!}</label>
                                        <input name="date_received_at_dealership" type="date" disabled
                                               class="form-control"
                                               id="date_received_at_dealership"
                                               placeholder="Date Received at Dealership"
                                               value="{{ isset($boatOrderReceivedForm->date_received_at_dealership)?$boatOrderReceivedForm->date_received_at_dealership:''  }}"
                                               required>

                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="damage_during_transit">*{!! $formContents['damage_during_transit_label'] ?? "Was there any damage caused during transit?" !!}</label>
                                        <select class="form-control" name="damage_during_transit" disabled
                                                id="damage_during_transit" required>
                                            <option value="">Select</option>
                                            @if(($boatOrderReceivedForm == null))
                                                <option class="Yes">Yes</option>
                                                <option class="No">No</option>
                                            @else
                                                <option
                                                    class="Yes" {{ ($boatOrderReceivedForm->damage_during_transit == 'Yes') ? 'selected="selected"' : '' }}>
                                                    Yes
                                                </option>
                                                <option
                                                    clas="No" {{ ($boatOrderReceivedForm->damage_during_transit == 'No') ? 'selected="selected"' : '' }}>
                                                    No
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="report_tige_logistics">{!! $formContents['report_tige_logistics_label'] ?? "If yes, did you report it to Tige Logistics?" !!}</label>
                                        <select class="form-control" name="report_tige_logistics" disabled
                                                id="report_tige_logistics">
                                            <option value="">Select</option>
                                            @if(($boatOrderReceivedForm == null))
                                                <option class="Yes">Yes</option>
                                                <option class="No">No</option>
                                            @else
                                                <option
                                                    class="Yes" {{ ($boatOrderReceivedForm->report_tige_logistics == 'Yes') ? 'selected="selected"' : '' }}>
                                                    Yes
                                                </option>
                                                <option
                                                    clas="No" {{ ($boatOrderReceivedForm->report_tige_logistics == 'No') ? 'selected="selected"' : '' }}>
                                                    No
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="describe_if_any">{!! $formContents['describe_if_any_label'] ?? "Describe, if any" !!}</label>
                                        <textarea class="form-control" name="describe_if_any" id="describe_if_any"
                                                  disabled
                                                  placeholder="Describe, If any"
                                                  cols="">{{ isset($boatOrderReceivedForm->describe_if_any) ? $boatOrderReceivedForm->describe_if_any: '' }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="boat_shipped_without">*{!! $formContents['boat_shipped_without_label'] ?? "Are there any parts missing that the $product_name was shipped without, that you were unaware of?" !!}</label>
                                        <select class="form-control" name="boat_shipped_without" disabled
                                                id="boat_shipped_without" required>
                                            <option value="">Select</option>
                                            @if(($boatOrderReceivedForm == null))
                                                <option class="Yes">Yes</option>
                                                <option class="No">No</option>
                                            @else
                                                <option
                                                    class="Yes" {{ ($boatOrderReceivedForm->boat_shipped_without == 'Yes') ? 'selected="selected"' : '' }}>
                                                    Yes
                                                </option>
                                                <option
                                                    clas="No" {{ ($boatOrderReceivedForm->boat_shipped_without == 'No') ? 'selected="selected"' : '' }}>
                                                    No
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="missing_parts">{!! $formContents['missing_parts_label'] ?? "If yes, please provide which parts were missing" !!}</label>
                                        <textarea class="form-control" name="missing_parts" id="missing_parts" disabled
                                                  placeholder="If yes, please provide which parts were missing">{{ isset($boatOrderReceivedForm->missing_parts) ? $boatOrderReceivedForm->missing_parts: '' }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="cosmetic_exterior">*{!! $formContents['cosmetic_exterior_label'] ?? "Please list and describe any Cosmetic Exterior Discrepancies" !!}</label>
                                        <textarea class="form-control" name="cosmetic_exterior" id="cosmetic_exterior"
                                                  disabled
                                                  placeholder="Please list and describe any Cosmetic Exterior Discrepancies"
                                                  required>{{ isset($boatOrderReceivedForm->cosmetic_exterior) ? $boatOrderReceivedForm->cosmetic_exterior: '' }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="cosmetic_interior">*{!! $formContents['cosmetic_interior_label'] ?? "Please list and describe any Cosmetic Interior Discrepancies" !!}</label>
                                        <textarea class="form-control" name="cosmetic_interior" id="cosmetic_interior"
                                                  disabled
                                                  placeholder="Please list and describe any Cosmetic Interior Discrepancies"
                                                  required>{{ isset($boatOrderReceivedForm->cosmetic_interior) ? $boatOrderReceivedForm->cosmetic_interior: '' }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label
                                            for="component_discrepancies">*{!! $formContents['component_discrepancies_label'] ?? "Please list and describe any Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo, etc." !!}</label>
                                        <textarea class="form-control" name="component_discrepancies" required disabled
                                                  id="component_discrepancies"
                                                  placeholder="Please list and describe any Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo, etc.">{{ isset($boatOrderReceivedForm->component_discrepancies) ? $boatOrderReceivedForm->component_discrepancies: '' }}</textarea>
                                    </div>
                                </div>

                            </div>

                        @else
                            <h6>Data not Available</h6>
                        @endif
                    </div>

                    <div
                        class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'customer-tab' ? 'show active' : '' }}"
                        id="customer" role="tabpanel" aria-labelledby="customer-tab">
                        @if(isset($customer) && !empty($customer))
                            {{--  <a href="{{ url('customerapi/transferproductscustomer') }}" class="btn btn-sm btn-primary">Transfer</a>--}}
                            <h3>Customer Information</h3>
                                <?php
                                // dump($customer);
                                ?>
                            <div class="row">
                                <div class="col-md-12">
                                    @foreach($customer as $information)

                                        <div>
                                            Name: <a
                                                href="/customer/{{$information->id}}/edit">{{ $information->firstname.' '. $information->lastname }}</a>
                                        </div>
                                        <div>
                                            Address1: {{ $information->address1 }}
                                        </div>
                                        <div>
                                            Address2: {{ $information->address2}}
                                        </div>
                                        <div>
                                            City/St/Zip:
                                            {{ $information->city.', '. $information->state.', '.$information->zip}}
                                        </div>
                                        <div>
                                            Phone: {{ $information->cellphone }}
                                        </div>
                                        <div>
                                            Email: {{ $information->email }}
                                        </div>
                                        <div>
                                            Original Owner:
                                            <strong>{{ $information->transfered_to == 'Yes' ? 'Yes' : 'No' }}</strong>
                                        </div>
                                        <div>
                                            {{ config('labels.hull_label') }}: {{ $information->hull_id }}
                                        </div>
                                        <div>Date Owned: {{ $information->date_owned }}</div>

                                        <br>
                                    @endforeach
                                </div>
                            </div>

                        @else
                            @if($boatOrderReceivedForm !=null)
                                <a href="{{ url('customer') }}" class="btn green-btn">Delivered</a>
                            @endif
                        @endif
                    </div>


                    <div
                        class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'marketplaceinterest-tab' ? 'show active' : '' }}"
                        id="marketplaceinterest" role="tabpanel" aria-labelledby="marketplaceinterest-tab">


                        <div class="row">
                            <div class='col-sm-1'>
                                <div class="form-group">
                                    <label for="dc_id"><strong>Marketplace Price</strong></label>

                                </div>
                            </div>
                            <div class='col-sm-2'>
                                <div class="form-group">
                                    <input type="text" id="marketplaceprice" name="marketplaceprice"
                                           placeholder="Marketplace Price" value="{{$orders[0]->market_price}}"
                                           class="form-control">
                                </div>
                            </div>
                            <div class='col-sm-1'>
                                <div class="form-group">
                                    <button name="upd" value="close" type="button"
                                            class="btn green-btn update-form-for-admin"
                                            id="update-marketprice">Update
                                    </button>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-1'>
                                <div class="form-group">
                                    <label for="dc_id"><strong>Marketplace Retail Price</strong></label>

                                </div>
                            </div>
                            <div class='col-sm-2'>
                                <div class="form-group">
                                    <input type="text" id="marketplaceretailprice" name="marketplaceretailprice"
                                           placeholder="Marketplace Retail Price"
                                           value="{{@$orders[0]->market_retailprice}}"
                                           class="form-control">
                                </div>
                            </div>
                            <div class='col-sm-1'>
                                <div class="form-group">
                                    <button name="updretail" value="close" type="button"
                                            class="btn green-btn update-form-for-admin"
                                            id="update-marketretailprice">Update
                                    </button>

                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class='col-sm-1'>
                                <div class="form-group">
                                    <label for="dc_id"><strong>Marketplace Notes</strong></label>

                                </div>
                            </div>
                            <div class='col-sm-2'>
                                <div class="form-group">
                                           <textarea type="text" id="marketplacenotes" name="marketplacenotes"
                                                     placeholder="Marketplace Notes"
                                                     class="form-control">{{$orders[0]->market_notes}}</textarea>
                                </div>
                            </div>
                            <div class='col-sm-1'>
                                <div class="form-group">
                                    <button name="updnotes" value="close" type="button"
                                            class="btn green-btn update-form-for-admin"
                                            id="update-marketnotes">Update
                                    </button>

                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class='col-sm-1'>
                                <div class="form-group">
                                    <label for="dc_id"><strong>Verified</strong></label>

                                </div>
                            </div>
                            <div class='col-sm-1'>

                                <input type="checkbox" id="marketplaceverified" name="marketplaceverified"
                                       placeholder="Marketplace Verified" <?php echo ($verified == 1) ? "checked" : ""; ?> >

                            </div>
                        </div>

                        <br/>
                        <form action="{{ route('boatmarketplace.storeMediaFiles') }}" method="post"
                              enctype="multipart/form-data" id="dropzonemarketplace" class="dropzone">
                            @csrf
                            <div>
                                <h3>Upload Multiple Images and Videos By Click On Box</h3>
                            </div>
                            <input type="hidden" id="order_id" name="order_id"
                                   value="{{$orders[0]->order_id}}">
                            <input type="hidden" id="usermarket_id" name="usermarket_id"
                                   value="{{$orders[0]->user_id}}">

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
                        <br/>
                        <div id="attachment-list">
                            <table class="table table-on-create" id="marketplaceattachment-table">
                                <thead class="thead-dark table-bordered">
                                <tr class="">
                                    <th><input type="checkbox" id="check_all"
                                               class="checkAll" {{ count($marketattachments) < 1 ? "disabled" : "" }}>
                                    </th>
                                    <th></th>
                                    <th>ID</th>
                                    <th>Created By</th>
                                    <th>Date</th>
                                    <th>Name</th>
                                    <th>Description</th>

                                </tr>
                                </thead>

                                <?php $count = 1; ?>
                                @foreach($marketattachments as  $value => $option)

                                    <tr class="data-row" id="tr_{{$count}}">
                                            <?php //dd($data); ?>
                                        <td><input type="checkbox" class="checkbox" data-id="{{ $option->id }}"></td>

                                        <td><a title="Edit" href="javascript:;"
                                               id="edit_attachmentlist" data-id="{{$option->id}}"><i
                                                    class="fas fa-edit"></i></a><a title="Delete" href="javascript:;"
                                                                                   onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ @$count }})"
                                                                                   id="attachment-delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                                <?php if ($option->default == '0') { ?>
                                            <a data-item-id="{{ $option->id }}" href="#"
                                               name="default" id="default">Make default</a>
                                            <?php } ?>
                                                <?php if ($option->default == '1') { ?>
                                            default
                                            <?php } ?>

                                        </td>
                                        <td class="c">{{ $count }}</td>
                                        <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                        <td class="created_by">{{$option->name}}</td>
                                        <td class="created_from">{{$option->updated_at}}</td>
                                        <td class="image_name"><a id="show-attachment-marketplace"
                                                                  data-item-id="{{ $option->id }}"
                                                                  title="{{ $option->filename }}"
                                            >{{$option->filename}}</a>
                                        </td>
                                        <td class="imagedesc_{{$option->id}}">{{@$option->description }}</td>


                                            <?php $count++; ?>
                                    </tr>
                                @endforeach
                            </table>
                            <div class="col text-center">
                                <a href="{{ url('product-orders/'.$orders[0]->order_id.'/download-all') }}"
                                   target="_blank"
                                   class="btn black-btn"
                                   id="download_all">Download All
                                </a>

                                <form method="post" action="">
                                    <input type="hidden" name="_method" value="_DELETE">
                                    @csrf
                                    <button type="button" class="btn red-btn" id="delete_all_image">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div id="attachment-grid">


                        </div>

                        <div class="modal fade" id="editmarketplace_desc" tabindex="-1" role="dialog"
                             aria-labelledby="editmarketplace_desc-label"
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
                                    <div class="modal-body" id="editmarketplace_desc-body-content">
                                        <div class="card text-white bg-dark mb-0">
                                            <!-- desc -->
                                            <div class="form-group">
                                                <label class="col-form-label"
                                                       for="modal-input-id">Description:</label>
                                                <textarea class="form-control rounded-0"
                                                          name="editmarketplace_description"
                                                          id="editmarketplace_description" rows="10"></textarea>
                                            </div><!-- /desc -->
                                            <input type="hidden" id="editmarketplacedescmodal"
                                                   name="editmarketplacedescmodal">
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
                            Dropzone.options.dropzonemarketplace =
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

                                        this.on('completemultiple', function () {
                                            location.reload(true);
                                        });
                                    },
                                    removedfile: function (file) {
                                        /*                  if (this.options.dictRemoveFile) {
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
                                                                      url: '/marketplace/DeleteMediaAttachments/',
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
                                                          }*/
                                    },

                                    success: function (file, response) {

                                        //
                                        // $( '#delete_all_image' ).prop( "disabled", false );
                                        $(".checkAll").attr("disabled", false);

                                        let table_counter = 0;
                                        let last_counter = $('#marketplaceattachment-table tr').last().attr('id');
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
                                            '<td><input type="checkbox" class="checkbox" data-id="' + response.lastinsert.id + '"></td>' +
                                            '<td>&nbsp;' +
                                            '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),' + response.lastinsert.id + ',' + table_counter + ')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash" ></i></a> <a data-item-id="' + response.lastinsert.id + '"  title="Mark as Default" href="javascript:;"  id="default" >Make default</a> </td>' +
                                            '<td class="c">' + table_counter + '</td>' +
                                            '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                                            '<td class="created_by">' + response.lastinsert.name + '</td>' +
                                            '<td class="created_from">' + finalDate + '</td>' +
                                            '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-marketplace" data-item-id="' + response.lastinsert.id + '" title="' + response.lastinsert.filename + '"  >' + response.lastinsert.filename + '</a></td>' +
                                            '<td class="imagedesc_' + response.lastinsert.id + '">' + response.lastinsert.description + '</td>' +
                                            '</tr>';

                                        $('#marketplaceattachment-table').append(html);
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

                        <h3>Marketplace Interested</h3>

                        <div class="row">


                            <div class="col-md-12">

                                <table class="table" width="100%">
                                    <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">User Name</th>
                                        <th scope="col">Email ID</th>
                                        <th scope="col">Interested Date (UTC)</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($marketplaceinterests as $marketplaceinterest)

                                        <tr>
                                            <td>
                                                {{$marketplaceinterest->userid}}
                                            </td>
                                            <td class="text-danger">{{ $marketplaceinterest->name }}</td>
                                            <td>
                                                {{$marketplaceinterest->user_email}}
                                            </td>
                                            <td><?php
                                                    echo date("F j, Y, g:i a",
                                                        strtotime($marketplaceinterest->created_at));
                                                    ?></td>

                                    @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>

                    <div class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'xero-tab' ? 'show active' : '' }}"
                         id="xero" role="tabpanel" aria-labelledby="xero-tab">
                        <?php if ($orders[ 0 ]->hull_id != "" && $orders[ 0 ]->dc_id != "") { ?>
                        {!! Form::model($user, ['route' => ['xeroapi.update', $orders[0]->order_id], 'method'=>'PATCH', 'id' => 'xero-edit-form']) !!}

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
                        <?php } ?>
                        <input type="hidden" name="xero_id" id="xero_id" value="{{@$xero_id}}">

                        <br/>
                        <div class="form-group">
                                <?php if ($projectname == "") { ?>
                            <button name="todo" type="submit" class="btn green-btn" value="createxero">Create Project
                            </button>
                            <?php } else{ ?>
                            <input type="hidden" name="xerocontact" id="xerocontact" value="{{@$contact_id}}">

                            <button name="todo" type="submit" class="btn green-btn" value="updatexero">Update Project
                            </button>
                            <?php } ?>
                        </div>
                        {!! Form::close() !!}

                        <?php } ?>
                    </div>


                    <div
                        class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'adminnotes-tab' ? 'show active' : '' }}"
                        id="adminnotes" role="tabpanel" aria-labelledby="adminnotes-tab">
                        <div id="adminnotes_details" class="col-md-12">
                            <div class="table-responsive">
                                <div class="">
                                    <span><strong>Admin Notes</strong></span>
                                    <button class="btn green-btn btn-main" href="#"
                                            id="add_admin_notes">Add Note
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
                                            @php
                                                $userTz = auth()->user()->timezone ?? config('app.timezone');
                                            @endphp

                                            <td class="created_from">
                                                {{ \Carbon\Carbon::parse($option->created_at,'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}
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


                    <div class="tab-pane fade" id="generalnotes" role="tabpanel" aria-labelledby="generalnotes-tab">
                        <div id="generalnotes_details" class="col-md-12">
                            <div class="table-responsive">
                                <div class="">
                                    <span><strong>General Notes</strong></span>
                                    <button class="btn green-btn btn-main" href="#"
                                            id="add_general_notes">Add Note
                                    </button>
                                </div>
                                <br>
                                <table class="table table-on-create" id="generalnotes-table">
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

                                    @foreach($generalnotes as $value => $option)
                                        {{--  {{ dump($data[$value]) }}--}}
                                        <tr class="data-row" id="tr_{{$count}}">
                                                <?php //dd($data); ?>
                                            <td>{{--<a id="edit-notes" href="javascript:;"
                                                       data-item-id="{{ $option->id}}"
                                                       title="Edit"><i class="fas fa-edit"></i></a>--}}
                                                &nbsp;
                                                <a title="Delete" href="javascript:;"
                                                   onclick="return  deleteGeneralNotesRow($(this), {{ $count }})"
                                                   id="notes-delete">
                                                    <i class="fas fa-trash"></i>
                                                </a></td>
                                            <td class="c">{{ $count }}</td>
                                            <td style="display: none;"
                                                class="result_id">{{ $option->id}}</td>
                                            @php
                                                $userTz = auth()->user()->timezone ?? config('app.timezone');

                                            @endphp

                                            <td class="created_from">
                                                {{ \Carbon\Carbon::parse($option->created_at,'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}
                                            </td>
                                            <td class="created_by">{{$option->name}}</td>
                                            <td class="notes_desc preserveLines">{{$option->notes}}</td>

                                                <?php $count++; ?>
                                        </tr>
                                    @endforeach

                                </table>
                            </div>
                        </div>

                        <div class="modal fade" id="addgeneral_notes" tabindex="-1" role="dialog"
                             aria-labelledby="addgeneral_notes-label"
                             aria-hidden="true">
                            <div class="modal-dialog modal-sm" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="addgeneral_notes-label">Add Note</h5>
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
                                                       for="modal-input-general-id">Note:</label>
                                                <textarea class="form-control rounded-0 preserveLines"
                                                          name="generalnote-description"
                                                          id="generalnote-description" rows="10"></textarea>
                                            </div><!-- /desc -->

                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn green-btn" id="generalnote-submit"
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
                        class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'warranty-tab' ? 'show active' : '' }}"
                        id="warranty" role="tabpanel" aria-labelledby="warranty-tab">
                        <div id="warranty_details" class="col-md-12">
                            <div class="table-responsive">
                                <div class="">
                                    <span><strong>Warranty</strong></span>

                                </div>
                                <br>
                                <table class="table table-on-create" id="warranty-table">
                                    <thead class="thead-dark table-bordered">
                                    <tr class="">
                                        <th>Claim ID</th>
                                        <th>Status</th>
                                        <th>Lat Submitted</th>
                                        <th>First Submitted</th>
                                        <th>DC CLaim ID</th>
                                        <th>Dlr Claim #</th>
                                        <th>Mfg Claim #</th>
                                        <th>Customer</th>
                                        <th>Total Claim</th>
                                        <th>Year</th>
                                        <th>Model</th>
                                        <th>Total Labor</th>
                                        <th>Total Parts</th>

                                        <th>Total Reimbursement</th>

                                    </tr>
                                    </thead>

                                    <?php $count = 1; ?>

                                    @foreach($allwarranty as $war)
                                        {{--  {{ dump($data[$value]) }}--}}
                                        <tr class="data-row" id="tr_{{$count}}">
                                                <?php //dd($data); ?>
                                            <td><a title="Edit Order"
                                                   href="/warrantyclaimsadmin/{{$war->id}}/edit">WC{{$war->id}}</a></td>
                                            <td>{{$war->status}}</td>
                                            <td>{{$war->last_submitted}}</td>
                                            <td>{{$war->first_submitted}}</td>
                                            <td>{{$war->dcid_claim}}</td>
                                            <td>{{$war->dealer_claim}}</td>
                                            <td>{{$war->mfg_claim}}</td>
                                            <td>{{$war->firstname}} {{$war->lastname}}</td>
                                            <td>{{$war->total_claim}}</td>
                                            <td>{{$war->year}}</td>
                                            <td>{{$war->model}}</td>
                                            <td>{{$war->total_labor}}</td>
                                            <td>{{$war->total_parts}}</td>
                                            <td>{{$war->total_reimbursement}}</td>


                                                <?php $count++; ?>
                                        </tr>
                                    @endforeach

                                </table>
                            </div>
                        </div>

                    </div>

                    <div
                        class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'service-tab' ? 'show active' : '' }}"
                        id="service" role="tabpanel" aria-labelledby="service-tab">

                        <div class="row">


                            <div class="col-sm-12">

                                <table class="table table-on-create" id="service-table">
                                    <thead class="thead-dark table-bordered">
                                    <tr class="">
                                        <th></th>
                                        <th>DC ID</th>
                                        <th>Name</th>
                                        <th>Svc Comm #</th>
                                        <th>Level</th>
                                        <th>Coverage Type</th>
                                        <th>Must Be Corrected</th>
                                    </tr>
                                    </thead>
                                    <?php $count = 1; ?>
                                    @foreach($servicecoms as $value => $option)
                                        {{--  {{ dump($data[$value]) }}--}}
                                        <tr class="data-row" id="tr_{{$count}}">
                                                <?php //dd($data); ?>
                                            <td><a href="/servicecommunications/{{$option->id}}/edit">{{$count}}</a>
                                            </td>
                                            <td class="c">{{ $option->dc_id }}</td>
                                            <td>{{$option->name}}</td>
                                            <td>{{$option->communication}}</td>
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
                        class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'agreement-tab' ? 'show active' : '' }}"
                        id="agreement" role="tabpanel" aria-labelledby="agreement-tab">

                        <table id="productagreementsTable" class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                <th>Actions</th>
                                <th>ID</th>
                                <th>Agreement</th>
                                <th>Boat Order / Hull</th>
                                <th>Branding</th>
                                <th>User Type</th>
                                <th>User</th>
                                <th>Assigned By</th>
                                <th>Assigned At</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach($assignments as $assignment)
                                <tr>
                                    <td>
                                        <a target="_blank"
                                           href="{{ route('boat_order_agreement.edit', $assignment->id) }}"
                                           class="text-primary">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        {{-- <a href="#" class="text-info ml-2 preview-agreement" data-id="{{ $assignment->id }}">
                                             <i class="fa fa-eye"></i>
                                         </a>--}}
                                        <a href="{{ route('boat_order_agreement.download', $assignment->id) }}"
                                           class="text-danger ml-2" target="_blank">
                                            <i class="fa fa-file-pdf"></i>
                                        </a>
                                    </td>
                                    <td>{{ $assignment->id }}</td>
                                    <td>{{ $assignment->agreement_title ?? 'N/A' }}</td>
                                    <td>{{ $assignment->order_id }} - Hull: {{ $assignment->hull_id }}</td>
                                    <td>{{ $assignment->branding_name ?? 'N/A' }}</td>
                                    <td>{{ ucfirst($assignment->user_type) }}</td>
                                    <td>{{ $assignment->user_name ?? 'N/A' }}</td>
                                    <td>{{ $assignment->assigned_by_name ?? 'System' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($assignment->assigned_at,'UTC')->format('d M Y H:i') }}</td>


                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="modal fade" id="exampleModal" tabindex="-1"
                     aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static"
                     data-keyboard="false">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Edit Details</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="customer_form" class=""
                                      action="{{ url('admindashboard/received/'. $orders[0]->order_id) }}"
                                      method="post">
                                    <input type="hidden" name="order_id" value="{{ $orders[0]->order_id }}">
                                    {{ method_field('POST') }}
                                    {!! Form::token() !!}
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="dealership_name">*Dealership Name</label>
                                                <input name="dealership_name" type="text" class="form-control"
                                                       id="dealership_name" readonly="readonly"
                                                       value="{{ $orders[0]->name }}">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="hull_sn">*{{ config('labels.hull_label') }}</label>
                                                <input name="hull_sn" type="text" class="form-control" id="hull_sn"
                                                       readonly="readonly" value="{{ $orders[0]->hull_id }}">
                                                @if($orders[0]->hull_id == null)
                                                    <small id="emailHelp"
                                                           class="form-text text-muted text-danger">{{ config('labels.hull_label') }}
                                                        not available.</small>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="model_year">*Model Year</label>
                                                <input name="model_year" type="text" class="form-control"
                                                       id="model_year"
                                                       readonly="readonly" value="{{ $orders[0]->year }}">
                                            </div>
                                        </div>

                                        <div class="col-md-12">

                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="boat_model">*{{$product_name}} Model</label>
                                                <input name="boat_model" type="text" class="form-control"
                                                       id="boat_model"
                                                       readonly="readonly" value="{{ $orders[0]->model }}">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="today_date">*Today's Date</label>


                                                <input name="today_date" type="date" class="form-control"
                                                       id="today_date"
                                                       readonly="readonly" value="<?php echo date('Y-m-d'); ?>">


                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="dealer_rep">*Dealer Rep (Your Name)</label>
                                                <input name="dealer_rep" type="text" class="form-control"
                                                       id="dealer_rep"
                                                       placeholder="Dealer Rep"
                                                       value="{{ isset($boatOrderReceivedForm->dealer_rep)?$boatOrderReceivedForm->dealer_rep:'' }}"
                                                       required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="date_received_at_dealership">*Date Received at
                                                    Dealership</label>
                                                <input name="date_received_at_dealership" type="date"
                                                       class="form-control"
                                                       id="date_received_at_dealership"
                                                       placeholder="Date Received at Dealership"
                                                       value="{{ isset($boatOrderReceivedForm->date_received_at_dealership)?$boatOrderReceivedForm->date_received_at_dealership:''  }}"
                                                       required>

                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="damage_during_transit">*Was there any damage caused during
                                                    transit?</label>
                                                <select class="form-control" name="damage_during_transit"
                                                        id="damage_during_transit" required>
                                                    <option value="">Select</option>
                                                    @if(($boatOrderReceivedForm == null))
                                                        <option class="Yes">Yes</option>
                                                        <option class="No">No</option>
                                                    @else
                                                        <option
                                                            class="Yes" {{ ($boatOrderReceivedForm->damage_during_transit == 'Yes') ? 'selected="selected"' : '' }}>
                                                            Yes
                                                        </option>
                                                        <option
                                                            clas="No" {{ ($boatOrderReceivedForm->damage_during_transit == 'No') ? 'selected="selected"' : '' }}>
                                                            No
                                                        </option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="report_tige_logistics">If yes, did you report it to Tige
                                                    Logistics?</label>
                                                <select class="form-control" name="report_tige_logistics"
                                                        id="report_tige_logistics">
                                                    <option value="">Select</option>
                                                    @if(($boatOrderReceivedForm == null))
                                                        <option class="Yes">Yes</option>
                                                        <option class="No">No</option>
                                                    @else
                                                        <option
                                                            class="Yes" {{ ($boatOrderReceivedForm->report_tige_logistics == 'Yes') ? 'selected="selected"' : '' }}>
                                                            Yes
                                                        </option>
                                                        <option
                                                            clas="No" {{ ($boatOrderReceivedForm->report_tige_logistics == 'No') ? 'selected="selected"' : '' }}>
                                                            No
                                                        </option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="describe_if_any">Describe, if any</label>
                                                <textarea class="form-control" name="describe_if_any"
                                                          id="describe_if_any" placeholder="Describe, If any"
                                                          cols="">{{ isset($boatOrderReceivedForm->describe_if_any) ? $boatOrderReceivedForm->describe_if_any: '' }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="boat_shipped_without">*Are there any parts missing that the
                                                    {{$product_name}}
                                                    was shipped without, that you were unaware of?</label>
                                                <select class="form-control" name="boat_shipped_without"
                                                        id="boat_shipped_without" required>
                                                    <option value="">Select</option>
                                                    @if(($boatOrderReceivedForm == null))
                                                        <option class="Yes">Yes</option>
                                                        <option class="No">No</option>
                                                    @else
                                                        <option
                                                            class="Yes" {{ ($boatOrderReceivedForm->boat_shipped_without == 'Yes') ? 'selected="selected"' : '' }}>
                                                            Yes
                                                        </option>
                                                        <option
                                                            clas="No" {{ ($boatOrderReceivedForm->boat_shipped_without == 'No') ? 'selected="selected"' : '' }}>
                                                            No
                                                        </option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="missing_parts">If yes, please provide which parts were
                                                    missing</label>
                                                <textarea class="form-control" name="missing_parts" id="missing_parts"
                                                          placeholder="If yes, please provide which parts were missing">{{ isset($boatOrderReceivedForm->missing_parts) ? $boatOrderReceivedForm->missing_parts: '' }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="cosmetic_exterior">*Please list and describe any Cosmetic
                                                    Exterior Discrepancies</label>
                                                <textarea class="form-control" name="cosmetic_exterior"
                                                          id="cosmetic_exterior"
                                                          placeholder="Please list and describe any Cosmetic Exterior Discrepancies"
                                                          required>{{ isset($boatOrderReceivedForm->cosmetic_exterior) ? $boatOrderReceivedForm->cosmetic_exterior: '' }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="cosmetic_interior">*Please list and describe any Cosmetic
                                                    Interior Discrepancies</label>
                                                <textarea class="form-control" name="cosmetic_interior"
                                                          id="cosmetic_interior"
                                                          placeholder="Please list and describe any Cosmetic Interior Discrepancies"
                                                          required>{{ isset($boatOrderReceivedForm->cosmetic_interior) ? $boatOrderReceivedForm->cosmetic_interior: '' }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="component_discrepancies">*Please list and describe any
                                                    Functional Component Discrepancies (Tower, Windshields, Hatches,
                                                    Stereo,
                                                    etc.</label>
                                                <textarea class="form-control" name="component_discrepancies" required
                                                          id="component_discrepancies"
                                                          placeholder="Please list and describe any Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo, etc.">{{ isset($boatOrderReceivedForm->component_discrepancies) ? $boatOrderReceivedForm->component_discrepancies: '' }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <button type="submit" class="btn green-btn">Update</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Attachment Modal -->
                <div class="modal fade" id="add-new-modal_invoice" tabindex="-1" role="dialog"
                     aria-labelledby="add-modal-label"
                     aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="edit-modal-label_invoice">Add New Invoice Item</h5>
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
                                                <label class="col-form-label"
                                                       for="modal-description">Description</label>
                                                <input type="text" name="modal-description" class="form-control"
                                                       id="modal-description" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label" for="modal-amount">Amount</label>
                                                <input type="number" name="modal-amount" class="form-control"
                                                       id="modal-amount" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="currency_invoice" class="col-form-label">Currency</label>

                                                <select class="form-control" id="currency_invoice"
                                                        name="currency_invoice" required>
                                                    <option value=""></option>
                                                    <option value="usd">USD</option>
                                                    <option value="aud">AUD</option>

                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-form-label" for="modal-discount">Discount</label>
                                                <input
                                                    type="text"
                                                    name="modal-discount"
                                                    class="form-control"
                                                    id="modal-discount"
                                                    placeholder="e.g. 50 or 10%"
                                                    maxlength="10"
                                                    inputmode="decimal"
                                                >
                                            </div>
                                            <br/>
                                            <div class="form-group" id="tax_invoiceitems" style="display: none;">

                                                <input type="checkbox" name="aud_taxinvoice" id="aud_taxinvoice">Tax
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn green-btn" id="add-submit_invoice"
                                            data-dismiss="modal">Submit
                                    </button>
                                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Attachment Modal -->
                <div class="modal fade" id="add-new-modal" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
                     aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="edit-modal-label">Child Product</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                        aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="add-form-child" class="needs-validation" class="form-horizontal" method="POST"
                                  action="">
                                <div class="modal-body" id="attachment-body-content">

                                    <input type="hidden" id="user_percentage" value="<?=$percentage?>">
                                    <input type="hidden" name="userretailpercentage" id="userretailpercentage"
                                           value="{{$userretailpercentage}}"/>
                                    <table class="table table-bordered table-hover" id="child_product">
                                    </table>

                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary" id="add-submit" data-dismiss="modal">
                                        Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>

                            </form>
                        </div>


                    </div>
                </div>

                <!-- Attachment Modal -->
                <div class="modal fade" id="add-new-cutom" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
                     aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="edit-modal-label">Add Custom</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                        aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="add-form-custom" class="form-horizontal" method="POST" action="">
                                <div class="modal-body" id="attachment-body-content">

                                    <div class="card text-white bg-dark mb-0">
                                        <div class="card-body">
                                            <span id="new_error"></span>
                                            <!-- desc -->
                                            <div class="form-group">
                                                <label class="col-form-label"
                                                       for="modal-input-desc-new">Description</label>
                                                <input type="text" name="modal-input-desc-new" class="form-control"
                                                       id="modal-input-desc-new" required>
                                            </div>
                                            <!-- /desc -->

                                            <!-- dealer_price -->
                                            <div class="form-group">
                                                <label class="col-form-label" for="modal-input-dealer_price-new">
                                                    Price($)</label>
                                                <input type="number" name="modal-input-dealer_price-new"
                                                       class="form-control"
                                                       id="modal-input-dealer_price-new" required>
                                            </div>
                                            <!-- /dealer_price -->
                                            <!-- part_number -->
                                            <div class="form-group">
                                                <label class="col-form-label" for="modal-input-part-number-new">Part
                                                    Number</label>
                                                <input type="text" name="modal-input-part-number-new"
                                                       class="form-control"
                                                       id="modal-input-part-number-new" required>
                                            </div>
                                            <!-- /part_number -->
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn green-btn" id="add-submit-custom"
                                            data-dismiss="modal">Submit
                                    </button>
                                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                                </div>

                            </form>
                        </div>


                    </div>
                </div>
                <!-- /Attachment Modal -->
                <div class="modal fade" id="editMiscellaneousModal" tabindex="-1" role="dialog"
                     aria-labelledby="editMiscellaneousModal-label" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editMiscellaneousModal-label">Edit Custom</h5>
                                <button type="button" class="close" aria-label="Close"><span
                                        aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="miscellaneousItems">
                                <div class="modal-body" id="attachment-body-contents">

                                    <div class="card text-white bg-dark mb-0">
                                        <div class="card-body">
                                            <span id="new_error"></span>
                                            <!-- desc -->
                                            <div class="form-group">
                                                <label class="col-form-label"
                                                       for="modal-input-desc-new">Description</label>
                                                <input type="text" name="modal-input-desc" class="form-control"
                                                       id="modal-input-desc">
                                            </div>
                                            <!-- /desc -->

                                            <!-- dealer_price -->
                                            <div class="form-group">
                                                <label class="col-form-label" for="modal-input-dealer_price-new">
                                                    Price($)</label>
                                                <input type="number" name="modal-input-dealer_price"
                                                       class="form-control"
                                                       id="modal-input-dealer_price">
                                            </div>
                                            <!-- /dealer_price -->
                                            <!-- part_number -->
                                            <div class="form-group">
                                                <label class="col-form-label" for="modal-input-part-number-new">Part
                                                    Number</label>
                                                <input type="text" name="modal-input-part-number" class="form-control"
                                                       id="modal-input-part-number">
                                            </div>
                                            <!-- /part_number -->
                                        </div>
                                    </div>
                                    <input type="hidden" name="modal-input-spec-id" class="form-control"
                                           id="modal-input-spec-id"
                                           required>

                                </div>

                                <div class="modal-footer">
                                    <button type="submit" class="btn green-btn" id="edit-miscellaneous-submit"
                                            data-dismiss="modal">Update
                                    </button>
                                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                                </div>
                            </form>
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    @push('scripts')

        <!-- ✅ Bootstrap 4.6 Bundle (includes tab(), dropdowns, and Popper) -->
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/clipboard.js/1.5.12/clipboard.min.js"></script>

        {{--<script src='https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.5/jquery-ui.min.js'></script>--}}

        @php
            $tabGroups = [
                'tab' => session()->get('tab', 'home-tab'),
                'subtabprofile' => session()->get('subtab_profile', 'summary-tab'),
'subtabdocument' => session()->get('subtab_document','documentation-tab')
            ];
        @endphp

        <script>


            $(document).ready(function () {

                let galleryImages = [];
                let currentIndex = 0;
                let zoomed = false;

                /* CLICK IMAGE */
                $(document).on('click', '.gallery-image', function () {

                    galleryImages = [];

                    // 🔥 get ONLY active tab container
                    let container = $(this).closest('.tab-pane');

                    // collect images ONLY from that tab
                    container.find('.gallery-image').each(function () {

                        let src = $(this).data('src');

                        if (galleryImages.indexOf(src) === -1) {
                            galleryImages.push(src);
                        }

                    });

                    // correct index
                    let clickedSrc = $(this).data('src');
                    currentIndex = galleryImages.indexOf(clickedSrc);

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

                /* RESET */
                function resetZoom() {
                    zoomed = false;
                    $('#galleryImage').css('transform', 'scale(1)');
                }

                /* KEYBOARD */
                $(document).keydown(function (e) {
                    if (!$('#imageGalleryModal').hasClass('show')) return;

                    if (e.key === "ArrowRight") $('#nextImage').click();
                    if (e.key === "ArrowLeft") $('#prevImage').click();
                });


                $(document).on('input', '#modal-discount', function () {
                    let val = $(this).val();

                    // Allow only digits, optional single dot, and optional % at the end
                    val = val.replace(/[^0-9.%]/g, ''); // remove invalid chars
                    val = val.replace(/(\..*?)\..*/g, '$1'); // allow only one decimal point
                    val = val.replace(/%+/g, '%'); // only one %

                    // If % appears, ensure it's only at the end
                    if (val.includes('%') && val.indexOf('%') !== val.length - 1) {
                        val = val.replace('%', ''); // remove misplaced %
                        val += '%'; // add % at the end
                    }

                    $(this).val(val);
                });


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

                @if(session('tab') == 'marketplaceinterest-tab')

                gridView();

                @endif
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
                    url: '/boat/grid-attachments',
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

            // List View
            function listImageView() {
                $('#attachmentimage-list').css('display', 'block');
                $('#attachmentimage-grid').css('display', 'none');
                $('.btnwarimage3').removeClass('active');
                $('.btnwarimage2').addClass('active');
            }

            // Grid View
            function gridImageView() {
                $('#attachmentimage-list').css('display', 'none');
                $('#attachmentimage-grid').css('display', 'block');
                $('.btnwarimage3').addClass('active');
                $('.btnwarimage2').removeClass('active');
                $.ajax({
                    url: '/boat/grid-attachmentsimages',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'order_id': {{$orders[0]->order_id}},
                        'type': 'image',

                    },
                    success: function (result) {

                        $('#attachmentimage-grid').html(result);
                    }
                });
            }

            function deleteAttachmentRow(_this, options, count) {

                var conf = confirm("Are you sure you want to Delete Media ID: " + count + '?');

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var attachment_id = row.children(".result_id").text();

                    var order_id = {{$orders[0]->order_id}};


                    $(_this).closest('tr').remove();


                    $.ajax({
                        url: '/marketplace/delete-attachment',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'attachment_id': options,
                            'order_id': order_id,
                        },
                        success: function (result) {

                            window.location.reload();
                            // location.reload(true);
                        }
                    });

                }
            }

            function deleteAdmindocumentRow(_this, options, count) {

                var conf = confirm("Are you sure you want to Delete Attachment ID: " + count + '?');

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var attachment_id = row.children(".result_id").text();

                    var order_id = {{$orders[0]->order_id}};


                    $(_this).closest('tr').remove();


                    $.ajax({
                        url: '/admindocument/delete-attachment',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'attachment_id': attachment_id,
                            'order_id': order_id,
                        },
                        success: function (result) {

                        }
                    });

                }
            }

            function deleteAttachmentInvoice(_this, options, count) {

                var conf = confirm("Are you sure you want to Delete Admin Invoice ID: " + count + '?');

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var attachment_id = row.children(".result_id").text();

                    var order_id = {{$orders[0]->order_id}};

                    $(_this).closest('tr').remove();

                    $.ajax({
                        url: '/admininvoice/delete-admininvoice',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'attachment_id': attachment_id,
                            'order_id': order_id,
                        },
                        success: function (result) {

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
                            'type': 'boat',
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


            function deleteGeneralNotesRow(_this, count) {

                var conf = confirm("Are you sure you want to Delete Notes ID: " + count + '?');

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var note_id = row.children(".result_id").text();


                    $(_this).closest('tr').remove();


                    $.ajax({
                        url: '/generalnotes/delete-notes',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'note_id': note_id,
                            'order_id': {{$orders[0]->order_id}},
                            'type': 'boat',
                        },
                        success: function (result) {

                            alert('Note Deleted');


                        }
                    });

                }
            }

            //uses classList, setAttribute, and querySelectorAll
            //if you want this to work in IE8/9 youll need to polyfill these
            (function () {
                var d = document,
                    accordionToggles = d.querySelectorAll('.js-accordionTrigger'),
                    setAria,
                    setAccordionAria,
                    switchAccordion,
                    touchSupported = ('ontouchstart' in window),
                    pointerSupported = ('pointerdown' in window);

                skipClickDelay = function (e) {
                    e.preventDefault();
                    e.target.click();
                }

                setAriaAttr = function (el, ariaType, newProperty) {
                    el.setAttribute(ariaType, newProperty);
                };
                setAccordionAria = function (el1, el2, expanded) {
                    switch (expanded) {
                        case "true":
                            setAriaAttr(el1, 'aria-expanded', 'true');
                            setAriaAttr(el2, 'aria-hidden', 'false');
                            break;
                        case "false":
                            setAriaAttr(el1, 'aria-expanded', 'false');
                            setAriaAttr(el2, 'aria-hidden', 'true');
                            break;
                        default:
                            break;
                    }
                };
                //function
                switchAccordion = function (e) {
                    e.preventDefault();
                    var thisAnswer = e.target.parentNode.nextElementSibling;
                    var thisQuestion = e.target;
                    if (thisAnswer.classList.contains('is-collapsed')) {
                        setAccordionAria(thisQuestion, thisAnswer, 'true');
                    } else {
                        setAccordionAria(thisQuestion, thisAnswer, 'false');
                    }
                    thisQuestion.classList.toggle('is-collapsed');
                    thisQuestion.classList.toggle('is-expanded');
                    thisAnswer.classList.toggle('is-collapsed');
                    thisAnswer.classList.toggle('is-expanded');

                    thisAnswer.classList.toggle('animateIn');
                };
                for (var i = 0, len = accordionToggles.length; i < len; i++) {
                    if (touchSupported) {
                        accordionToggles[i].addEventListener('touchstart', skipClickDelay, false);
                    }
                    if (pointerSupported) {
                        accordionToggles[i].addEventListener('pointerdown', skipClickDelay, false);
                    }
                    accordionToggles[i].addEventListener('click', switchAccordion, false);
                }
            })();

            $('#sel1').select2();
            $('#xerocontact').select2();

            $('#users').select2();
            $('#bank_account').select2();
            $('#invoice_category').select2();
            $('#invoice_remittance_bankaccount').select2();
            $('#invoice_supplier_name').select2({
                tags: true,
            });

            $('#edit_invoice_supplier_name').select2({
                tags: true,
            });
            new Clipboard('.copy-text');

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
                    @if(@$aud_total > 0)

                    $('#amount').val({{$aud_total}});
                    @else

                    $('#amount').val('');
                    @endif


                }

            });
            $(document).on('click', "#add_custom", function () {
                var options = {
                    'backdrop': 'static'
                };
                $('#add-new-cutom').modal(options)
            });

            $('#selectinvoice').select2({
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
            @if( @$invoice->exchange_rate != "")
            $('#selectexchange').select2({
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

            $('#showcurrency').select2({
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

            $('#showtax').select2({});
            @endif
            /*  $('#selectinvoice').select2({
                     multiple: true,
                     closeOnSelect: true,
                     allowClear : true,
                     placeholder: "Select"
                 })*/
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
            $(document).on('click', "#usereditredirect", function () {
                window.open("{{env('APP_URL')}}/users/{{$orders[0]->userid}}/edit?page=dealer", "_blank");
            });

            $(document).on('change', "#dealer_cost", function () {
                var isChecked = $("#dealer_cost").is(":checked");
                if (isChecked) {

                    var allElements = document.querySelectorAll('[id="dealer_column"]');
                    new_display_value = "table-cell";
                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.display = new_display_value;
                    }

                    var allElements = document.querySelectorAll('[id="olddealer_column"]');

                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.display = new_display_value;
                    }
                    // $("#dealer_column").css({"display": "block"});
                } else {

                    var allElements = document.querySelectorAll('[id="dealer_column"]');
                    new_display_value = "none";
                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.display = new_display_value;
                    }

                    var allElements = document.querySelectorAll('[id="olddealer_column"]');
                    for (i = 0; i < allElements.length; i++) {
                        allElements[i].style.display = new_display_value;
                    }
                    //$("#dealer_column").css({"display": "none"});
                }

            })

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

            Dropzone.autoDiscover = false;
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
                            type: 'boat',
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


                //console.log(typeof $.fn.tab);
                $(document).on('click', "#marketplaceattachment-table th", function () {

                    const $table = $('#marketplaceattachment-table');
                    const $tbody = $table.find('tbody');
                    const columnIndex = $(this).index();

                    const dataType = $(this).data('type');
                    const rows = $tbody.find('tr').get();

                    // Determine the current sort order
                    const isAscending = $(this).hasClass('asc');
                    $table.find('th').removeClass('asc desc'); // Remove existing sort classes

                    // Function to convert 'YYYY-MM-DD HH:mm:ss' to a sortable timestamp
                    const parseDateTime = (datetime) => {
                        const [date, time] = datetime.split(' ');

                        if (!date || !time) {
                            //console.error("Invalid datetime format:", datetime);
                            return NaN;
                        }

                        const [year, month, day] = date.split('-').map(num => parseInt(num, 10));
                        const [hour, minute, second] = time.split(':').map(num => parseInt(num, 10));

                        // Debugging the split result
                        //console.log(`Parsed date: ${year}-${month}-${day}, time: ${hour}:${minute}:${second}`);

                        // Check if components are valid
                        if (isNaN(year) || isNaN(month) || isNaN(day) || isNaN(hour) || isNaN(minute) || isNaN(second)) {
                            // console.error("Invalid date or time components:", datetime);
                            return NaN;
                        }

                        // Return a new Date object using the parsed components
                        return new Date(year, month - 1, day, hour, minute, second).getTime();
                    };

                    // Sort rows
                    rows.sort(function (a, b) {


                        const cellA = $(a).children('td').eq(5).text().trim();
                        const cellB = $(b).children('td').eq(5).text().trim();

                        switch (dataType) {
                            case 'number':
                                return isAscending
                                    ? parseFloat(cellB) - parseFloat(cellA)
                                    : parseFloat(cellA) - parseFloat(cellB);
                            case 'datetime':
                                const dateA = parseDateTime(cellA);
                                const dateB = parseDateTime(cellB);
                                //  console.log(`Comparing dates: ${cellA} -> ${dateA}, ${cellB} -> ${dateB}`);
                                return isAscending ? dateB - dateA : dateA - dateB;
                            case 'string':
                            default:
                                return isAscending
                                    ? cellB.localeCompare(cellA)
                                    : cellA.localeCompare(cellB);
                        }
                    });

                    // Update sort order class
                    $(this).toggleClass('asc', !isAscending);
                    $(this).toggleClass('desc', isAscending);

                    // Rebuild the table body by appending sorted rows back to the tbody
                    $tbody.empty(); // Clear the current rows
                    $.each(rows, function (index, row) {
                        $tbody.append(row); // Append each sorted row back to tbody
                    });
                });


                $('#images-tab').on('click', function () {

                    gridImageView();

                });

                $('#marketplaceinterest-tab').on('click', function () {

                    gridView();

                });


                $(document).on('click', "#edit_imageattachmentlist", function () {

                    var options = {
                        'backdrop': 'static'
                    };
                    var attachment_id = $(this).data("id");
                    $('#editimagedescmodal').val(attachment_id);
                    $('#editimage_description').val($('.imagenewdesc_' + attachment_id).text());


                    $('#editimagetab_desc').modal(options);

                });

                $('#descriptionimage-submit').on('click', function () {

                    var attachment_desc = $("#editimage_description").val();
                    var attachment_id = $("#editimagedescmodal").val();

                    if (attachment_desc == "") {
                        alert('Please enter description');
                        return false;
                    }

                    $.ajax({
                        url: '/boat/edit-image-description',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'order_id': {{$orders[0]->order_id}},
                            'attachment_desc': attachment_desc,
                            'attachment_id': attachment_id,
                            'type': 'boat',

                        },
                        success: function (result) {

                            alert('Description Updated');
                            $('#imagenewdesc_' + attachment_id).text(result);
                            $('.imagenewdesc_' + attachment_id).text(result);


                        }
                    });

                });

                $('#check_all').on('click', function () {
                    if ($(this).is(':checked', true)) {
                        $(".checkbox").prop('checked', true);
                    } else {
                        $(".checkbox").prop('checked', false);
                    }
                });

                $('.checkbox').on('click', function () {
                    if ($('.checkbox:checked').length == $('.checkbox').length) {
                        $('#check_all').prop('checked', true);
                    } else {
                        $('#check_all').prop('checked', false);
                    }
                });

                $('#delete_all_image').on('click', function () {

                    var idsArr = [];
                    $(".checkbox:checked").each(function () {
                        idsArr.push($(this).attr('data-id'));
                    });

                    if (idsArr.length <= 0) {
                        alert("Please select at least one image or video to delete.");
                    } else {
                        if (confirm("Are you sure you want to delete all the files?")) {
                            $.ajax({
                                url: "{{ url('/product/product-orders/marketplace/delete-all') }}",
                                type: "POST",
                                data: {
                                    order_id: {{ $orders[0]->order_id }},
                                    marketplace_id: idsArr,
                                    _token: '{{ csrf_token() }}',
                                },
                                dataType: 'json',
                                success: function (data) {
                                    // if (data['status']==true) {
                                    //     $(".checkbox:checked").each(function() {
                                    //         $(this).parents("tr").remove();
                                    //     });
                                    //     alert(data['message']);
                                    // } else {
                                    //     alert('Whoops Something went wrong!!');
                                    // }
                                    alert(data['message']);
                                    location.reload();
                                },
                                error: function (data) {
                                    //alert(data.responseText);
                                }
                            });
                        }
                    }
                });

                $(document).on('click', '#show-attachment-marketplace', function () {


                    //console.log($(this).data('itemId'));
                    var marketplace_attachment_id = $(this).data('itemId');
                    $.ajax({
                        url: "{{url('marketplace/GetAttachments')}}",
                        type: "POST",
                        data: {
                            marketplace_attachment_id: marketplace_attachment_id,
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            window.open(res, '_blank');
                        }
                    });
                });
                $(document).on('click', "#default", function () {
                    var marketplace_attachment_id = $(this).data('itemId');
                    event.preventDefault();
                    if (confirm("Are you sure you want to set default Media?")) {
                        $.ajax({
                            url: "{{url('/marketplace/setdefault')}}",
                            type: "POST",
                            data: {
                                order_id: {{$orders[0]->order_id}},
                                marketplace_attachment_id: marketplace_attachment_id,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {

                                location.reload();
                            }
                        });
                    }
                });

                $(document).on('click', "#edit_attachmentlist", function () {

                    var options = {
                        'backdrop': 'static'
                    };
                    var attachment_id = $(this).data("id");
                    $('#editmarketplacedescmodal').val(attachment_id);
                    $('#editmarketplace_description').val($('.imagedesc_' + attachment_id).text());


                    $('#editmarketplace_desc').modal(options);

                });

                $('#description-submit').on('click', function () {

                    var attachment_desc = $("#editmarketplace_description").val();
                    var attachment_id = $("#editmarketplacedescmodal").val();

                    if (attachment_desc == "") {
                        alert('Please enter description');
                        return false;
                    }

                    $.ajax({
                        url: '/boat/edit-part-description',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'order_id': {{$orders[0]->order_id}},
                            'attachment_desc': attachment_desc,
                            'attachment_id': attachment_id,

                        },
                        success: function (result) {

                            alert('Description Updated');
                            $('#imagedesc_' + attachment_id).text(result);
                            $('.imagedesc_' + attachment_id).text(result);


                        }
                    });

                });

                $(document).on('click', '#show-attachment-admindocument', function () {


                    //console.log($(this).data('itemId'));
                    var admin_attachment_id = $(this).data('itemId');
                    $.ajax({
                        url: "{{url('admindocument/GetAttachments')}}",
                        type: "POST",
                        data: {
                            admin_attachment_id: admin_attachment_id,
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            window.open(res, '_blank');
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
                            ordertype: "boat",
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

                })

                @if(@$xero_id > 0)
                $(document).on('click', "#sendtoxero", function () {

                    if (confirm("Are you sure you want to Send to Xero?")) {
                        $.ajax({
                            url: "{{url('/xero/invoicesendtoxero')}}",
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
                            type: "boat",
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

                                window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=1&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                            } else if (data == "BSB" && currency.length == 2) {

                                window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=2&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                            } else if (data == "SWIFT" && (currency[0] == "USD")) {

                                window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=3&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                            } else if (data == "BSB" && (currency[0] == "AUD")) {

                                window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=4&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                            } else if (data == "SWIFT" && (currency[0] == "AUD")) {

                                window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=5&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                            } else if (data == "BSB" && (currency[0] == "USD")) {

                                window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=6&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                            }

                        },
                        error: function (jqXHR, exception) {

                        },
                    });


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

                })


                $(".allow_decimal").on("input", function (evt) {
                    var self = $(this);
                    self.val(self.val().replace(/[^0-9\.]/g, ''));
                    if ((evt.which != 46 || self.val().indexOf('.') != -1) && (evt.which < 48 || evt.which > 57)) {
                        evt.preventDefault();
                    }
                });

                $(document).on('click', '#show-attachment-invoiceadmin', function () {


                    //console.log($(this).data('itemId'));
                    var attachment_id = $(this).data('itemId');
                    $.ajax({
                        url: "{{url('admininvoice/GetInvoiceAttachments')}}",
                        type: "POST",
                        data: {
                            attachment_id: attachment_id,
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            window.open(res, '_blank');
                        }
                    });
                });


                $(document).on('click', "#edit-admininvoice", function () {

                    $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#edit_admininvoice').modal(options);
                });

                $('#edit_admininvoice').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                    $("#editadmininvoice").trigger("reset");
                    $('#edit_invoice_doc').attr('value', '');
                })

                $('#edit_admininvoice').on('show.bs.modal', function () {
                    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");

                    // get the data
                    var admininvoice_id = el.data('item-id');

                    var category = row.children(".admininvoice_category").text();
                    var invoice_date = row.children(".admininvoice_date").text();
                    var amount = row.children(".admininvoice_amount").text();
                    var currency = row.children(".admininvoice_currency").text();
                    var supplier = row.children(".admininvoice_supplier").text();
                    var remitancedate = row.children(".admininvoice_remitdate").text();
                    var reference = row.children(".admininvoice_reference").text();
                    var bankaccount = row.children(".admininvoice_bankaccount").text();
                    var counter_id = row.children(".c").text();

                    var supplierarray = supplier.split(",");
                    $('#edit_invoice_supplier_name').val('');
                    $.each(supplierarray, function (i) {

                        $('#edit_invoice_supplier_name')
                            .append($("<option selected></option>")
                                .attr("value", supplierarray[i])
                                .text(supplierarray[i]));

                    });
                    // fill the data in the input fields
                    $("#edit_invoice_category").val(category);
                    // $("#modal_edit_labor_item").val(labor_item);
                    $("#edit_invoice_date").val(invoice_date);
                    $("#edit_invoice_amount").val(amount);
                    $("#edit_invoice_currency").val(currency);
                    $("#edit_invoice_remittance_date").val(remitancedate.trim());
                    $("#edit_invoice_remittance_reference").val(reference);
                    $("#edit_invoice_remittance_bankaccount").val(bankaccount);
                    $("#adminicounter_id").val(counter_id);


                    $("#admininvoice_id").val(admininvoice_id);


                });


                $('#admininvoice-edit').on('click', function (event) {


                    var counter_id = $("#adminicounter_id").val();
                    var datanew = new FormData(document.getElementById("editadmininvoice"));

                    $.ajax({
                        url: "{{url('admininvoice/editInvoiceItem')}}",
                        type: "POST",
                        data: datanew,
                        enctype: 'multipart/form-data',
                        processData: false,  // tell jQuery not to process the data
                        contentType: false,   // tell jQuery not to set contentType
                        dataType: 'json',
                        success: function (res) {

                            var JSONArray = $.parseJSON(res.invoice_supplier_name);
                            JSONArray.join(',');

                            var check1 = res.invoice_remittance_date.includes("1970");
                            if (check1 === true) {
                                res.invoice_remittance_date = '';
                            }
                            $("#tradmininvoice_" + counter_id).html('' +
                                '<td><a id="edit-admininvoice" href="javascript:;" data-item-id="' + res.id + '" title="Edit" class=""><i class="fas fa-edit"></i></a> <a title="Delete" href="javascript:;" onclick="return  deleteAttachmentInvoice($(this),' + res.id + ' , ' + counter_id + ')" id="attachment-delete"><i class="fas fa-trash"></i></a></td>' +
                                '<td class="c">' + counter_id + '</td>' + '<td style="display: none;" class="result_id">' + res.id + '</td>' + '<td class="admininvoice_category">' + res.invoice_category + '</td>' + '<td class="admininvoice_date">' + res.invoice_date.split(",")[0] + '</td>' + '<td class="admininvoice_amount">' + res.invoice_amount + '</td>' + '<td class="admininvoice_currency">' + res.invoice_currency + '</td>' + '<td class="admininvoice_supplier">' + JSONArray + '</td>' + '<td class="admininvoice_remitdate">' + (res.invoice_remittance_date.split(",")[0] || "") + '</td>' + '<td class="admininvoice_reference">' + (res.invoice_remittance_reference || "") + '</td>' + '<td class="admininvoice_bankaccount">' + (res.invoice_remittance_bankaccount || "") + '</td>' +
                                '<td class="admininvoice_doc"><a id="show-attachment-invoiceadmin" data-item-id="' + res.id + '" title="' + res.invoice_doc_original + '">' + res.invoice_doc_original + '</a></td>'
                            );

                        }
                    });
                    event.preventDefault();
                });


                $('#confdate').on('click', function (e) {

                    e.preventDefault();
                    $('#popupconf').css('display', 'block');
                    window.location = "edit#popupconf";

                });

                $('#popupconf').on('click', function (e) {

                    e.preventDefault();
                    $('#popupconf').css('display', 'none');
                    //window.location = "";

                });

                $('#closeconf').on('click', function (e) {

                    window.location = "";
                    e.preventDefault();
                    return false;
                });
                $(document).keydown(function (e) {
                    // ESCAPE key pressed
                    if (e.keyCode == 27) {
                        $('#popupconf').css('display', 'none');
                        window.location = "";
                    }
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
                    var paymenthod = row.children(".paymentmethod").text();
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

                    if (bankaccountid == "") {
                        alert("Please Select one Bank Account");
                        return false;
                        event.preventDefault();
                    }
                    if (internal_reference == "") {
                        alert("Please enter Internat Invoice Refrence");
                        return false;
                        event.preventDefault();
                    }

                    var datanew = new FormData(document.getElementById("edittransactionoptions"));
                    datanew.append('transactionid', transactionid);
                    datanew.append('date_added', date_added);
                    datanew.append('paymentmethod', paymentmethod);
                    datanew.append('transaction_id', transaction_id);
                    datanew.append('bankaccountid', bankaccountid);
                    datanew.append('internal_reference', internal_reference);

                    $.ajax({
                        url: "{{url('TransactionsBoat/edit')}}",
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
                            location.reload(true);
                        }
                    });
                    event.preventDefault();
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

                        window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=1&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                    } else if (data == "BSB" && currency.length == 2) {

                        window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=2&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                    } else if (data == "SWIFT" && (currency[0] == "USD")) {

                        window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=3&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                    } else if (data == "BSB" && (currency[0] == "AUD")) {

                        window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=4&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                    } else if (data == "SWIFT" && (currency[0] == "AUD")) {

                        window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=5&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                    } else if (data == "BSB" && (currency[0] == "USD")) {

                        window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=6&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                    }


                    // $('#selectinvoice').val([]).trigger('change');
                    $('#ShowInvoiceSelect').modal('hide');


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
                        url: "{{url('send/invoiceemail')}}",
                        type: "POST",
                        data: {
                            order_id: {{$order->order_id}},
                            user_id: {{$order->user_id}},
                            selected: selected_action,
                            total_due: $('#upper_total_due').text().replace("$", "").replace(',', ''),
                            balance_due: $('#show_balance_amount').text().replace("$", "").replace(',', ''),
                            created_on: '{{$order->created_at}}',
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                        }
                    });


                });


                $(document).on('click', "#marketplaceverified", function (e) {
                    var isChecked = $("#marketplaceverified").is(":checked");
                    if (isChecked) {

                        if (!confirm("Are you sure you want to Verify")) {

                            e.preventDefault();
                            return false;
                        } else {


                            $.ajax({
                                url: "{{url('MarkeplaceAdmin/AddtoVerified')}}",
                                type: "POST",
                                data: {
                                    order_id: {{$order->order_id}},
                                    checked: 1,
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {

                                }
                            });
                        }

                    } else {

                        if (!confirm("Are you sure you want to Remove Verified")) {

                            e.preventDefault();
                            return false;
                        } else {


                            $.ajax({
                                url: "{{url('MarkeplaceAdmin/AddtoVerified')}}",
                                type: "POST",
                                data: {
                                    order_id: {{$order->order_id}},
                                    checked: 0,
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {

                                }
                            });
                        }


                    }

                })

                $('#update-marketprice').on('click', function () {


                    var market_price = $('#marketplaceprice').val();

                    $.ajax({
                        url: "{{url('marketplace/AddtoMarketprice')}}",
                        type: "POST",
                        data: {
                            order_id: {{$order->order_id}},
                            market_price: market_price,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        beforeSend: function () {
                            // $("#overlay").fadeIn();
                        },
                        complete: function () {
                            location.reload();
                            //  $("#overlay").fadeOut();
                        },
                        success: function (res) {

                            location.reload();

                        }
                    });

                });
                $('#update-marketretailprice').on('click', function () {


                    var market_price = $('#marketplaceretailprice').val();

                    $.ajax({
                        url: "{{url('marketplace/AddtoMarketRetailprice')}}",
                        type: "POST",
                        data: {
                            order_id: {{$order->order_id}},
                            market_price: market_price,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        beforeSend: function () {
                            // $("#overlay").fadeIn();
                        },
                        complete: function () {
                            //  location.reload();
                            // $("#overlay").fadeOut();
                        },
                        success: function (res) {

                            //location.reload();

                        }
                    });

                });

                $('#update-marketnotes').on('click', function () {


                    var market_notes = $('#marketplacenotes').val();

                    $.ajax({
                        url: "{{url('marketplace/MarketplaceNotes')}}",
                        type: "POST",
                        data: {
                            order_id: {{$order->order_id}},
                            market_notes: market_notes,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        beforeSend: function () {
                            // $("#overlay").fadeIn();
                        },
                        complete: function () {
                            location.reload();
                            // $("#overlay").fadeOut();
                        },
                        success: function (res) {

                            location.reload();

                        }
                    });

                });

                // on modal hide
                $('#add-new-cutom').on('hide.bs.modal', function () {
                    $("#add-new-cutom").trigger("reset");
                })

                // on modal show
                $('#add-new-cutom').on('show.bs.modal', function () {
                    $('#add-form-custom').on('click', '#add-submit-custom', function (event) {
                        //event.preventDefault();

                        var descnew = $('input[name="modal-input-desc-new"]').val();
                        var dealernew = $('input[name="modal-input-dealer_price-new"]').val();
                        var partnew = $('input[name="modal-input-part-number-new"]').val();
                        var order_id = {{$order->order_id}};

                        //Validation
                        if (descnew == "") {
                            alert('Please enter description');
                            $('#modal-input-desc-new').focus();
                            //$("#new_error").text('Please Enter description');
                            return false;
                        } else if (dealernew.length == '') {
                            alert('Please enter price');
                            $('input[name="modal-input-dealer_price-new"]').focus();
                            return false;
                        } else if (partnew.length == '') {
                            alert('Please enter part number');
                            $('input[name="modal-input-part-number-new"]').focus();
                            return false;
                        } //else {


                        $.ajax({
                            url: "{{route('product-order.addcustom')}}",
                            type: "POST",
                            data: {
                                descnew: descnew,
                                price: dealernew,
                                partnew: partnew,
                                order_id: order_id,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                alert('Miscellaneous Item added successfully.');
                                $('.boat_custom_items').append(res);
                                location.reload();
                                $('input[name="modal-input-desc-new"]').val('');
                                $('input[name="modal-input-dealer_price-new"]').val('');
                                $('input[name="modal-input-part-number-new"]').val('');
                                event.preventDefault();
                            }
                        });
                        //}
                    })
                })

                $(document).on('click', "#edit-miscellaneous-item", function () {
                    $(this).addClass('edit-miscellaneous-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#editMiscellaneousModal').modal(options)
                })
                $('#editMiscellaneousModal').on('hide.bs.modal', function () {
                    $('.edit-miscellaneous-item-trigger-clicked').removeClass('edit-miscellaneous-item-trigger-clicked')
                })

                $('#editMiscellaneousModal').on('show.bs.modal', function () {
                    var el = $(".edit-miscellaneous-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");
                    var model_spec_id = el.data('item-id');

                    var part_desc = row.children(".description").text();
                    var retail_price = row.children(".dealer").text();
                    let finalPrice = retail_price.replace('$', '');
                    var part_number = row.children(".part").text();
                    $('#modal-input-desc').val(part_desc);
                    $('#modal-input-dealer_price').val(finalPrice);
                    $("#modal-input-part-number").val(part_number);
                    $("#modal-input-spec-id").val(model_spec_id);
                    $('#edit-miscellaneous-submit').on('click', function (e) {
                        //e.preventDefault();
                        var desc = $("#modal-input-desc").val();
                        var dealer = $("#modal-input-dealer_price").val();
                        var part = $("#modal-input-part-number").val();
                        if (desc.length == "") {
                            alert('Please enter description');
                            $('#modal-input-desc').focus();
                            return false;
                        }
                        if (dealer.length == "") {
                            alert('Please enter price');
                            $('#modal-input-dealer_price').focus();
                            return false;
                        }
                        if (part.length == "") {
                            alert('Please enter part number');
                            $('#modal-input-part-number').focus();
                            return false;
                        }
                        var model_option_spec_id = $("#modal-input-spec-id").val();
                        $.ajax({
                            url: "{{url('/product/product-orders/update-miscellaneous-items')}}",
                            type: "POST",
                            data: {
                                model_option_spec_id: model_option_spec_id,
                                desc: desc,
                                dealer: dealer,
                                part: part,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                alert('Miscellaneous Item edited successfully.')
                                location.reload();
                                let price = parseInt(res.price)
                                $("#specs_" + model_option_spec_id).html('' +
                                    '<td class="align-middle">' +
                                    '<a id="edit-miscellaneous-item" data-item-id="' + model_option_spec_id + '" title="Edit">' +
                                    '<i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;' +
                                    '<a id="delete-custom-item" data-item-id="' + model_option_spec_id + '" title="Delete" >' +
                                    '<i class="fas fa-trash"></i></a>' +
                                    '</td>' +
                                    '<td class="align-middle description">' + res.description + '</td>' +
                                    '<td width="5%"><strong></strong></td>' +
                                    '<td class="align-middle dealer text-right">$' + price.toFixed(2) + '</td>' +
                                    '<td class="align-middle part">' + res.part_number + '</td>' +
                                    '');
                                $('#modal-input-desc').val(part_desc);
                                //e.preventDefault();
                            }
                        });

                    });

                });

                $('#currency_invoice').on('change', function () {


                    let currency_invoice = $('#currency_invoice option:selected').val();

                    if (currency_invoice == "aud") {
                        $('#tax_invoiceitems').css('display', 'block');
                    } else {

                        $('#tax_invoiceitems').css('display', 'none');
                    }


                });
                $(document).on('click', "#delete-custom-item", function () {
                    $(this).addClass('delete-item-trigger-clicked');
                    var dl = $(".delete-item-trigger-clicked");
                    var row = dl.closest(".data-row");
                    var boat_item_id = dl.data('item-id');
                    var desc = row.children(".description").text();
                    var item_id = $(this).data('item-id');
                    if (confirm("Are you sure you want to Delete ID: " + item_id + "?")) {
                        $.ajax({
                            url: "{{route('product-order.deletecustom')}}",
                            type: "POST",
                            data: {
                                boat_item_id: boat_item_id,
                                order_id: {{$order->order_id}},
                                desc: desc,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                alert('Miscellaneous Item deleted successfully');
                                $('.edit-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                                $('#specs_' + boat_item_id).remove();
                                //event.preventDefault();
                            }
                        });
                    }
                })


                $('#update-transfer').on('click', function (e) {
                    var selected_user = $('#users option:selected').val();
                    var selected_action = $('#action option:selected').val();
                    var selected_username = $('#users option:selected').text();
                    if (selected_action == "") {
                        alert('Please Select to Transfer/Copy');
                        return false;
                    }
                    if (selected_user == "") {
                        alert('Please Select a User');
                        return false;
                    }
                    if (confirm("Are you sure you want to " + selected_action + " this order?")) {
                        $.ajax({
                            url: "{{url('product/UpdateTransfer')}}",
                            type: "POST",
                            data: {
                                order_id: <?= $order->order_id ?>,
                                selected_user: selected_user,
                                selected_action: selected_action,
                                selected_username: selected_username,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                $("#tsucess").css("display", "block");
                                $('#tsucess').html('<p>Order Transfered to ' + selected_username + '</p>');
                                // return false;
                            }
                        });

                        var delay = 300;
                        setTimeout(function () {
                            window.location = '/admindashboard';
                        }, delay);
                    }
                    e.preventDefault();
                });
                $(document).on('click', "#add-item", function () {
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#add-new-modal_invoice').modal(options)
                })
                ///   $('#add-new-modal_invoice').on('show.bs.modal', function () {
                $('#add-submit_invoice').on('click', function (event) {
                    event.preventDefault();

                    let description = $('input[name="modal-description"]').val().trim();
                    let amount = parseFloat($('input[name="modal-amount"]').val().trim());
                    let currency = $("#currency_invoice").val();
                    let discountInput = $('#modal-discount').val().trim();
                    let taxed = 0;
                    let t = "";

                    // ✅ Validation
                    if (description.length === 0) {
                        alert('Please Enter Description');
                        return false;
                    }
                    if (isNaN(amount) || amount <= 0) {
                        alert('Please Enter a Valid Amount');
                        return false;
                    }
                    if (currency === '') {
                        alert('Please Select Currency');
                        $("#currency_invoice").focus();
                        return false;
                    }

                    // ✅ Determine discount type automatically
                    let discount = 0;
                    let discountType = 'flat';
                    if (discountInput.endsWith('%')) {
                        discount = parseFloat(discountInput.replace('%', '').trim()) || 0;
                        discountType = 'percent';
                    } else if (discountInput !== '') {
                        discount = parseFloat(discountInput) || 0;
                        discountType = 'flat';
                    }

                    // ✅ Tax Checkbox
                    if ($("#tax_invoiceitems input[type=checkbox]:checked").length > 0) {
                        taxed = 1;
                        t = "checked";
                    }

                    // ✅ Calculate final amount
                    let final_amount = amount;
                    if (discount > 0) {
                        if (discountType === 'percent') {
                            final_amount = amount - (amount * discount / 100);
                        } else {
                            final_amount = amount - discount;
                        }
                        if (final_amount < 0) final_amount = 0;
                    }

                    $.ajax({
                        url: '{{ url('invoice/invoice-items') }}',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            amount: amount,
                            final_amount: final_amount,
                            discount: discount,
                            discount_type: discountType,
                            description: description,
                            total_due: $('#upper_total_due').text().replace("$", "").replace(',', ''),
                            balance_due: $('#show_balance_amount').text().replace("$", "").replace(',', ''),
                            order_id: '{{ $orders[0]->order_id }}',
                            currency: currency,
                            taxed: taxed,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (res) {
                            alert('Invoice Item Added');

                            // ✅ Update totals dynamically
                            $('#upper_total_due, #total_due').html('$' + parseFloat(res.total_due).toFixed(2));
                            $('#show_balance_amount').html('$' + parseFloat(res.balance_due).toFixed(2));

                            let discountDisplay = '';
                            if (res.discount > 0) {
                                discountDisplay = res.discount_type === 'percent'
                                    ? res.discount + '%'
                                    : '$' + parseFloat(res.discount).toFixed(2);
                            } else {
                                discountDisplay = '—';
                            }

                            let html = `
    <tr class="data-row" id="specs_${res.id}">
        <td></td>
        <td><input type="text" class="form-control form-control-sm" disabled value="${res.description}"></td>
        <td><input type="text" class="form-control form-control-sm" disabled value="${res.name ?? ''}"></td>
        <td><input type="text" class="form-control form-control-sm" disabled value="${res.created_at ?? ''}"></td>
        <td class="text-right"><input type="text" class="form-control form-control-sm text-right" disabled value="$${parseFloat(res.amount).toFixed(2)}"></td>
        <td class="text-right"><input type="text" class="form-control form-control-sm text-right" disabled value="${discountDisplay}"></td>
        <td class="text-right"><input type="text" class="form-control form-control-sm text-right" disabled value="$${parseFloat(res.final_amount).toFixed(2)}"></td>
        <td><input type="text" class="form-control form-control-sm" disabled value="${res.currency.toUpperCase()}"></td>
        <td><input type="checkbox" class="form-control form-control-sm" disabled ${res.taxed == 1 ? 'checked' : ''}></td>
        <td>
            <button type="button" data-item-id="${res.id}" title="Remove Item" class="btn btn-sm delete-invoice-item">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>`;

                            $('#invoice_table > tbody').append(html);

                            // ✅ Reset form fields
                            $('#add-form')[0].reset();

                            // ✅ Close modal
                            $('#add-new-modal_invoice').modal('hide');
                        },
                        error: function (jqXHR) {
                            if (jqXHR.status === 422) {
                                alert('Please fill all the details.');
                            } else if (jqXHR.status === 500) {
                                alert('Please click on Add an Invoice Button to begin.');
                            } else {
                                alert('Something went wrong.');
                            }
                        }
                    });
                });


                // });

                $(document).on('click', "#delete_item", function () {
                    $(this).addClass('delete-item-trigger-clicked');
                    var dl = $(".delete-item-trigger-clicked");
                    var row = dl.closest(".data-row");
                    var model_option_id = dl.data('item-id');
                    let invoice_id = $(this).data('item-id');

                    if (confirm("Are you sure you want to Delete Invoice: " + invoice_id + '?')) {
                        $.ajax({
                            url: "{{url('invoice/remove-items')}}",
                            type: "POST",
                            data: {
                                model_option_id: model_option_id,
                                _token: '{{csrf_token()}}',
                                order_id: '{{ $orders[0]->order_id }}',
                                invoice_id: invoice_id,
                                total_due: $('#upper_total_due').text().replace("$", "").replace(',', ''),
                                balance_due: $('#show_balance_amount').text().replace("$", "").replace(',', ''),
                            },
                            dataType: 'json',
                            success: function (res) {
                                console.log(res)
                                //alert('Model Specifications Deleted');
                                $('.edit-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                                $('#specs_' + model_option_id).remove();
                                //event.preventDefault();

                                $('#upper_total_due').html('$' + (res.total_due).toFixed(2));
                                $('#total_due').html('$' + (res.total_due).toFixed(2));
                                $('#show_balance_amount').html('$' + (res.balance_due).toFixed(2));
                                /*  $('#upper_total_due').html('$' + res.final_amount);
                                     $('#total_due').html('$' + res.final_amount);
                                     //$('#balance_amount').html('$'+res.res_amount);
                                     $('#balance_amount').html('$' + res.p_transaction);*/
                                location.reload();
                            }
                        });
                    }
                });

                $('#add-new-modal').on('hide.bs.modal', function () {
                    $("#add-new-modal").trigger("reset");
                })

                $('input[class^="certificate_"]').change(function (e) {
                    e.preventDefault();

                    $('#closeclass').val(this.className)
                    if ($(this).prop('checked') == true) {

                        window.location = "edit#popup1";
                        $("#popup1").show();

                        let code = $(this).data('value');
                        $('#closeok').val(code)
                        $('#closeok').on('click', function (e) {

                            $("#popup1").hide();
                            var uri = window.location.toString();

                            if (uri.indexOf("#") > 0) {
                                var clean_uri = uri.substring(0, uri.indexOf("#"));
                                window.history.replaceState({}, document.title, clean_uri);
                            }


                            $.ajax({
                                url: '/admindashboard/' + code + '/access',
                                type: 'POST',
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function (res) {
                                    //console.log(res);
                                }
                            });
                            e.preventDefault();
                        });
                    } else {


                        let code = $(this).data('value');
                        $.ajax({
                            url: '/admindashboard/' + code + '/access',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (res) {
                                //console.log(res);
                            }
                        });
                        e.preventDefault();


                    }
                    e.preventDefault();

                    // $('#checkbox_all').prop('checked', false);
                    // var status = this.value;
                    // $.ajax({
                    //     url: "statusAdmin.html?Status=" + status,
                    //     success: function (res) {
                    //         //do something with the response
                    //     }
                    // });
                });

                $('#closecancel').on('click', function (e) {

                    let classname = $("#closeclass").val();
                    $("." + classname).prop('checked', false)
                    $("#popup1").hide();
                    var uri = window.location.toString();

                    if (uri.indexOf("#") > 0) {
                        var clean_uri = uri.substring(0, uri.indexOf("#"));
                        window.history.replaceState({}, document.title, clean_uri);
                    }
                    e.preventDefault();
                    return false;
                });

                // $('#myTab a[href="#{{ old('tab') }}"]').tab('show')
                $('#order').on("click", "input[class^='check']", function () {
                    //   $('.check1').not(this).prop('checked', false);

                    // if ($(this).prop('checked')) {
                    // do what you need here
                    var checkid = $(this).attr("class");
                    var classname = "checkoormore_";
                    var Selectall = 'checkall_';

                    if (checkid.indexOf(classname) != -1) {
                        //no validation for 0 or more selection
                    } else if (checkid.indexOf(Selectall) != -1) {
                        //Must Select All
                        $('.' + checkid).not(this).prop('required', true);

                    } else {
                        $('.' + checkid).not(this).prop('checked', false);
                        $('.' + checkid).not(this).prop('required', false);

                        //  alert(checkid);
                        //  }
                    }


                });

                $("#add_payment").on("submit", function (e) {
                    var dataString = $(this).serialize();

                    $.ajax({
                        url: "{{url('invoice/transactions')}}",
                        type: "POST",
                        data: {
                            data: dataString,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            // alert(JSON.stringify(res));
                            //console.log(res);
                            $('<div id="trans_suc">Transaction Added successfully.</div>').insertBefore('#add_payment').delay(4000).fadeOut();

                            $('#transaction_details > tbody:first').append(res);
                            $('#add_payment')[0].reset();
                            location.reload();
                        }
                    });
                    e.preventDefault();


                });


                $('#invoice_update').on('click', function (e) {

                    var invoice_date = $('#invoice_date').val();
                    var invoice_due = $('#invoice_due').val();
                    var invoice_reference = $('#invoice_reference').val();
                    var exchange_rate = $('#exchange_rate').val();
                    var master_dealer_price = $("#master_dealer_price").val();

                    $.ajax({
                        url: "{{url('invoice/SummaryUpdate')}}",
                        type: "POST",
                        data: {
                            order_id: <?= $orders[ 0 ]->order_id ?>,
                            invoice_id: <?= $orders[ 0 ]->invoice ?>,
                            us_id: <?= $orders[ 0 ]->user_id ?>,
                            invoice_date: invoice_date,
                            invoice_due: invoice_due,
                            invoice_reference: invoice_reference,
                            exchange_rate: exchange_rate,
                            master_dealer_price: master_dealer_price,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            // alert(JSON.stringify(res));

                            $("#add_invoice").html("<div>Invoice Details are Updated!</div>").delay(4000).fadeOut();

                            // alert("Invoice Details are Updated!");

                            location.reload();
                        }
                    });


                    e.preventDefault();


                });


                $('.delete_transaction').on('click', function (e) {
                    var bid = this.id;

                    var result = bid.split('_');
                    if (confirm("Are you sure you want to Delete Transaction ID: " + result[1] + '?')) {
                        $.ajax({
                            url: "{{url('transactions/delete')}}",
                            type: "POST",
                            data: {
                                data: bid,
                                order_id: <?= $orders[ 0 ]->order_id ?>,
                                invoice_id: <?= $orders[ 0 ]->invoice ?>,
                                us_id: <?= $orders[ 0 ]->user_id ?>,
                                tamount: <?= $orders[ 0 ]->total_amount ?>,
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
                                //console.log(res);
                                location.reload();
                                $('#trans' + result[1]).remove();
                                $('#show_balance_amount').html('$' + (res).toFixed(2));
                            }
                        });
                        e.preventDefault();
                    }
                });

                $('.refund_transaction').on("click", function (e) {

                    var bid = this.id;

                    var result = bid.split('_');

                    if (confirm("Are you sure you want to Refund ID: " + result[1] + '?')) {
                        $.ajax({
                            url: "{{url('transactions/refund')}}",
                            type: "POST",
                            data: {
                                data: bid,
                                order_id: <?= $orders[ 0 ]->order_id ?>,
                                invoice_id: <?= $orders[ 0 ]->invoice ?>,
                                us_id: <?= $orders[ 0 ]->user_id ?>,
                                tamount: <?= $orders[ 0 ]->total_amount ?>,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {

                                // alert(JSON.stringify(res))
                                //console.log(res);
                                $('#transrefund' + result[1]).remove();
                                $('#show_balance_amount').html('$' + (res).toFixed(2));
                                location.reload();
                            }
                        });

                        //$("#transaction_details tr:eq(2)").remove();

                        e.preventDefault();
                    }
                });


                $('#editorder').on('click', '#cancel', function () {
                    $(location).prop('href', '{{ '/admindashboard' }}');
                    e.preventDefault();
                });

                /* $('#summary-tab').on('click', function () {


                        $.ajax({
                            url: "{{url('product/OrderSummary')}}",
                           type: "POST",
                           data: {
                               order_id: <?= $orders[ 0 ]->order_id ?>,
                               invoice_id: <?= $orders[ 0 ]->invoice ?>,
                               us_id: <?= $orders[ 0 ]->user_id ?>,
                               tamount: <?= $orders[ 0 ]->total_amount ?>,
                               _token: '{{csrf_token()}}',
                           },
                           dataType: 'json',
                           success: function (res) {

                               // alert(JSON.stringify(res))
                               // console.log(res);
                               $('#show_balance_amount').html(res);


                           }
                       });
                   });*/


                $('#schedule-tab').on('click', function () {
                    {{--$.ajax({--}}
                    {{--    url: "{{url('api/GetSchedule')}}",--}}
                    {{--    type: "POST",--}}
                    {{--    data: {--}}
                    {{--        order_id: <?=$orders[ 0 ]->order_id?>,--}}
                    {{--        _token: '{{csrf_token()}}',--}}
                    {{--    },--}}
                    {{--    success: function (res) {--}}

                    {{--        // alert(JSON.stringify(res))--}}
                    {{--        // console.log(res);--}}
                    {{--        $('#schedule').html(res);--}}

                    {{--    }--}}
                    {{--});--}}
                });

                $('#transfer-tab').on('click', function () {


                    {{--$.ajax({--}}
                    {{--    url: "{{url('api/GetTransfer')}}",--}}
                    {{--    type: "POST",--}}
                    {{--    data: {--}}
                    {{--        order_id: <?=$orders[ 0 ]->order_id?>,--}}
                    {{--        _token: '{{csrf_token()}}',--}}
                    {{--    },--}}
                    {{--    success: function (res) {--}}

                    {{--        // alert(JSON.stringify(res))--}}
                    {{--        // console.log(res);--}}
                    {{--        let ink = 0;--}}
                    {{--        $('#transfer').html(res);--}}

                    {{--    }--}}
                    {{--});--}}
                });

                $('#refund-tab').on('click', function () {


                    $.ajax({
                        url: "{{url('product/RefundDD')}}",
                        type: "POST",
                        data: {
                            order_id: <?= $orders[ 0 ]->order_id ?>,
                            invoice_id: <?= $orders[ 0 ]->invoice ?>,
                            us_id: <?= $orders[ 0 ]->user_id ?>,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            // alert(JSON.stringify(res))
                            // console.log(res);
                            $('#transactions').html(res);

                        }
                    });
                });

                $('#add_refund').on('change', '#refundtype', function () {

                    var selected_option = $('#refundtype').val();

                    if (selected_option == "manual") {
                        $('#transactionidbox').html(' <label for="refundid" class="col-sm-2 col-form-label">Transaction ID</label><div class="col-sm-8"><input type="text" class="form-control" id="refundid" name="refundid" placeholder="Transaction ID" required></div>');
                    } else {

                        $('#transactionidbox').html('<input type="hidden" class="form-control" id="refundid" name="refundid" value="">');
                    }
                });

                $("#add_refund").on("submit", function (e) {
                    var dataString = $(this).serialize();


                    $.ajax({
                        url: "{{url('invoice/Refund')}}",
                        type: "POST",
                        data: {
                            data: dataString,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            $('<div>Refund Added successfully.</div>').insertBefore('#add_refund').delay(4000).fadeOut();
                            $('#transaction_details > tbody:first').append(res);
                            location.reload();
                        }
                    });
                    e.preventDefault();


                });


                // on modal hide
                $('#add-new-modal').on('hide.bs.modal', function () {

                    $(".new-item-trigger-clicked").removeClass('new-item-trigger-clicked');
                    $("#add-form-child").trigger("reset");
                });
                var required = 0;
                $('#add-submit').on('click', function (event) {

                    $('form#add-form-child').find('input').each(function () {
                        if (!$(this).prop('required')) {
                            //  console.log("not required");
                            required = 1;
                        } else {
                            console.log($(this).type);
                            alert('Please Select Required Fields');
                            required = 2;
                            return false;

                            event.preventDefault();

                        }
                    });

                    if (required == 1) {
                        // data_array = $("#add-form").serialize();
                        var data_array = $("#add-form-child input:checkbox:checked").map(function () {
                            return $(this).val();
                        }).get();
                        var model_option_specification_id = $('#model_option_specification_id').val();
                        var user_percentage = $('#user_percentage').val();
                        var user_retail_percentage = $('#userretailpercentage').val();
                        $.ajax({
                            url: "{{url('product/StoreChildProduct')}}",
                            type: "POST",
                            data: {
                                order_id: <?= $orders[ 0 ]->order_id ?>,
                                user_id: <?= $orders[ 0 ]->user_id ?>,
                                child_product: data_array,
                                model_option_specification_id: model_option_specification_id,
                                user_percentage: user_percentage,
                                user_retail_percentage: user_retail_percentage,
                                _token: '{{csrf_token()}}',
                            },
                            success: function (res) {

                                $('#trailer_' + model_option_specification_id).text(res);
                                alert('Options Added');
                                location.reload();
                                return false;
                            }
                        });

                        return false;

                        event.preventDefault();
                    }
                    return false;
                });

                $('#child_product').on("click", "input[class^='check']", function () {

                    var checkid = $(this).attr("class");
                    var classname = "checkoormore_";
                    var atLeast = 'checkAtLeastOne_';
                    var Selectall = 'checkSelectAll_';
                    var Select1or0 = 'checkSelect1or0_';

                    if ($('.' + checkid).is(':checked')) {

                        $('.' + checkid).prop('required', false);

                    } else {
                        $('.' + checkid).prop('required', true);
                    }

                    if (checkid.indexOf(classname) != -1) {
                        //     //no validation for 0 or more selection
                    } else if (checkid.indexOf(Selectall) != -1) {
                        //Must Select All
                        $('.' + checkid).not(this).prop('required', true);

                    } else if (checkid.indexOf(atLeast) != -1) {

                        $('.' + checkid).not(this).prop('required', false);
                    } else if (checkid.indexOf(Select1or0) != -1) {

                        $('.' + checkid).not(this).prop('checked', false);
                        $('.' + checkid).prop('required', false);
                    } else {
                        $('.' + checkid).not(this).prop('checked', false);
                        $('.' + checkid).not(this).prop('required', false);
                        //  alert(checkid);
                    }
                });


                //For Schedule
                $('#editschedule').on('click', '#cancel', function (e) {
                    $(location).prop('href', '{{ '/admindashboard' }}');
                    e.preventDefault();
                });

                var req_freight_service = $('#freight_service').find(":selected").val();
                if (req_freight_service == '') {
                    //$('#track').attr('href', 'javascript:void(0):;');
                    $('#track').css('pointer-events', 'none');
                    $('#track').css('cursor', 'default');
                } else {
                    $('#track').css('pointer-events', 'all');
                    $('#track').css('cursor', 'pointer');
                    $('#track').attr('href', req_freight_service);
                }
                $('#freight_service').on('change', function () {
                    var req_freight_service = $('#freight_service').find(":selected").val();
                    if (req_freight_service == '') {
                        $('#track').css('pointer-events', 'none');
                        $('#track').css('cursor', 'default');
                    } else {
                        $('#track').css('pointer-events', 'all');
                        $('#track').css('cursor', 'pointer');
                        $('#track').attr('href', req_freight_service);
                    }
                });


                // on modal hide
                $('#lightbox4').on('hide.bs.modal', function () {
                    $('.image-item-trigger-clicked').removeClass('image-item-trigger-clicked')

                });


            });

            //$('#cancel').on('click', function () {
            $(document).on('click', "#cancel", function (e) {
                //location.reload();
                location.href = '/admindashboard';
            });

            $(document).on('click', "#add-item-new", function (e) {

                $(this).addClass('new-item-trigger-clicked');
                var dl = $(".new-item-trigger-clicked");
                var row = dl.closest(".data-row");
                var model_option_specification_id = dl.data('item-id');
                //console.log(model_option_specification_id);
                $.ajax({
                    url: "{{url('product/GetChildProduct')}}",
                    type: "POST",
                    data: {
                        order_id: <?= $orders[ 0 ]->order_id ?>,
                        user_id: <?= $orders[ 0 ]->user_id ?>,
                        boat_name: "<?= $orders[ 0 ]->mfg ?>",
                        model_option_specification_id: model_option_specification_id,
                        showdealer: 0,
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        // alert(JSON.stringify(res))
                        // console.log(res);
                        var options = {
                            'backdrop': 'static'
                        };
                        $('#child_product').html(res);
                        $('#add-new-modal').modal(options)

                    }
                });
                e.preventDefault();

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
                        'type': 'boat',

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
                            '<td id="notes_desc" class="notes_desc" data-value="' + result + '">' + result.notes + '</td>' +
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


            $(document).on('click', "#add_general_notes", function () {

                $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#addgeneral_notes').modal(options);
            });

            $('#addgeneral_notes').on('hide.bs.modal', function () {
                $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                $("#edit-form").trigger("reset");
            })

            $('#generalnote-submit').on('click', function () {

                var note_desc = $("#generalnote-description").val();

                if (note_desc == "") {
                    alert('Please enter description');
                    return false;
                }

                $.ajax({
                    url: '/generalnotes/add-new-note',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'order_id': {{$orders[0]->order_id}},
                        'note_desc': note_desc,
                        'user_id': {{$orders[0]->user_id}},
                        'type': 'boat',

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
                            '<td id="notes_desc" class="notes_desc" data-value="' + result + '">' + result.notes + '</td>' +
                            '</tr>';

                        $("#generalnote-description").val('');
                        $('#generalnotes-table').append(html);


                    }
                });

            });

            function copyText() {
                var copyText = document.getElementById("bolnumber");
                copyText.select();
                copyText.setSelectionRange(0, 99999);
                navigator.clipboard.writeText(copyText.value);
            }

        </script>

    @endpush

    <div id="lightbox4" class="modal fade" role="dialog" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg modalCenter" role="document">
            <!--modal-xl modal-lg-->
            <div class="modal-content">
                <div class="modal-body">
                    <div id="demoslider" class="carousel slide" data-ride="carousel">


                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
