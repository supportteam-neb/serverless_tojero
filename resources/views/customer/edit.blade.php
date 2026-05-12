@extends('layouts.app')
@section('title', 'Admin Edit Customer')
@section('content')
    <div class="container edit-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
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
            <style type="text/css">
                .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
                    color: #333;
                    background-color: #fff;
                    border-color: #dddfeb #dddfeb #fff;
                }

                .back_button {
                    color: #fff;
                    background-color: #46a546 !important;
                    border-color: #46a546 !important;
                    position: absolute;
                    float: right;
                    margin: -9px auto;
                    font-size: 14px;

                }

                .back_button {
                    color: #fff;
                    /*background-color: #4e73df !important;
                    border-color: #4e73df !important;*/
                    position: absolute;
                    float: right;
                    margin: 2px auto;

                }

                li.nav-item.back {
                    /* display: block; */
                    right: 82px;
                    /* width: 300px; */
                    position: absolute;
                }

                /* Float four columns side by side */
                .column {
                    float: left;
                    width: 25%;
                    padding: 10px 10px;
                }

                /* Remove extra left and right margins, due to padding */
                .row {
                    margin: 0 -5px;
                }

                /* Clear floats after the columns */
                .row:after {
                    content: "";
                    display: table;
                    clear: both;
                }

                /* Responsive columns */
                @media screen and (max-width: 600px) {
                    .column {
                        width: 100%;
                        display: block;
                        margin-bottom: 20px;
                    }
                }

                /* Style the counter cards */
                .card {
                    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
                    padding: 16px;

                    background-color: white;
                }

                #marketplace-box {
                }

                #marketplace-box .lead {
                    background: transparent;
                    color: #1a4d80;
                    font-size: 22px;
                    font-weight: 700;
                    text-align: center;
                    border: none !important;
                }

                #marketplace-box .card img {
                    text-align: center;
                    margin: 0 auto;
                    height: 300px;
                    display: flex;
                }

                #marketplace-box .card {
                    border-radius: 0px !important;
                    margin-bottom: 20px !important;
                }

                #marketplace-box .card-body {
                    padding: 20px 30px;
                }

                #marketplace-box .marketplace-text:nth-child(2n+1) {
                    background: #ccc;
                    padding: 5px 10px;
                }

                .d-flex.justify-content-between.mb-3.marketplace-text h5 {
                    font-size: 17px;
                    color: #000 !important;
                    padding: 10px 10px;
                }

                .btn.btn-success.green-btn {
                    background: #46a546 !important;
                    border: none;
                    width: 250px;
                }

                .btn.btn-danger.red-btn {
                    background: #a44646 !important;
                    border: none;
                    width: 250px;
                }

                .btn.btn-success.blue-btn {
                    background: #1a4d80 !important;
                    border: none;
                    width: 250px;
                }

                .white-bg {
                    background: transparent !important;
                }

                .modal-header {
                    background: #1a4d80 !important;
                }

                #advance_filter .btn.btn-outline-primary {
                    color: #fff;
                    background: #2162a3 !important;
                    border: 1px solid #2162a3 !important;
                }

                .theme-green .back-bar .selected-bar {
                    border-radius: 2px;
                    background-color: #fff !important;
                    background-image: linear-gradient(to bottom, #46a546, #46a546) !important;
                }

                .search-panel {
                    margin-top: 10px !important;
                }

                #marketplace-box {
                    position: relative;
                }

                .d-flex .verifiedlabel {
                    position: relative;
                }

                .d-flex .verifiedlabel {
                    content: "Verified";
                    position: absolute;
                    top: 16px;
                    right: 0px;
                    font-family: Nunito, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
                    z-index: 9999;
                    background: #46a546 !important;
                    color: #fff !important;
                    height: 38px;
                    width: 103px;
                    line-height: 23px;
                    text-align: center;
                    border-radius: 50px 0px 0px 50px !important;
                    font-size: 16px;
                    font-weight: normal;
                    padding: 8px 0px;
                }

                .slider-container {
                    border: 1px solid #fff !important;
                }

                .slider-container.theme-green {
                    width: 100% !important;
                }

                .slider-container .back-bar .pointer-label {
                    top: -25px;
                }

                @media only screen and (max-width: 750px) {

                    #advance_filter .col-md-2 {
                        height: auto !important;
                        line-height: inherit !important;
                    }

                    .slider-container.theme-green {
                        width: 100% !important;
                    }

                    .search-panel {
                        margin-top: 0px !important;
                    }

                    #marketplace-box .lead {
                        background: transparent;
                        color: #000;
                        font-size: 15px;
                        font-weight: 700;
                        text-align: center;
                        border: none !important;

                    }

                    #marketplace-box::before {
                        top: -17px;
                    }

                    #advance_filter .col-md-4 {
                        height: 30px !important;
                    }
                }

                @media only screen and (max-width: 450px) {
                    .search-panel {
                        margin-top: 25px !important;
                    }
                }
            </style>
            <style>
                .required:after {
                    content: " *";
                    color: red;
                }

                .btn-success {
                    color: #fff;
                    background-color: #46a546;
                    /* border-color: #1cc88a; */
                }

                .toggle-on {
                    background: #a44646 !important;
                }
            </style>
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                               aria-controls="home" aria-selected="true" style="text-transform: none;">
                                Edit Customer: {{$customer['email']}}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"
                               {{ !empty(old('tab')) && old('tab') == 'schedule-tab' ? 'active' : '' }} id="schedule-tab"
                               data-toggle="tab" href="#schedule" role="tab"
                               aria-controls="schedule" aria-selected="false">{{$product_name}}</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link"
                               {{ !empty(old('tab')) && old('tab') == 'matchedboats-tab' ? 'active' : '' }} id="matchedboats-tab"
                               data-toggle="tab" href="#matchedboats" role="tab"
                               aria-controls="matchedboats" aria-selected="false">Matched {{$product_name}}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"
                               {{ !empty(old('tab')) && old('tab') == 'history-tab' ? 'active' : '' }} id="history-tab"
                               data-toggle="tab" href="#history" role="tab"
                               aria-controls="history" aria-selected="false">History</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"
                               {{ !empty(old('tab')) && old('tab') == 'notes-tab' ? 'active' : '' }} id="notes-tab"
                               data-toggle="tab" href="#notes" role="tab"
                               aria-controls="notes" aria-selected="false">Notes</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ !empty(old('tab')) && old('tab') == 'attachment-tab' ? 'active' : '' }}"
                               id="attachment-tab" data-toggle="tab" href="#attachment" role="tab"
                               aria-controls="attachment"
                               aria-selected="false">Documents <?php if (@$attachments) {
                                    echo "<span id='attachmentcount'>(" . count(@$attachments) . ")</span>";
                                } ?></a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ !empty(old('tab')) && old('tab') == 'agreement-tab' ? 'active' : '' }}" id="agreement-tab" data-toggle="tab" data-tab-group="tabuser" href="#agreement"
                               role="tab"
                               aria-controls="agreement" aria-selected="false">{{$product_name}} Agreement</a>
                        </li>


                        <li class="nav-item back float-right1">

                            <button type="button"
                                    class="btn green-btn"
                                    onclick="copyCurrentTab()">
                                Copy All
                            </button>

                            <a class="btn green-btn" href="{{ route('customer.index') }}">Customers</a>
                        </li>


                    </ul>

                </div>
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            {!! Form::model($customer, ['route' => ['customer.update', $customer->id], 'method'=>'PATCH']) !!}
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="firstname" class="required"><strong>First name:</strong></label>
                                        {!! Form::text('firstname', null, array('placeholder' => 'First Name','class' => 'form-control', 'id' => 'firstname', 'required'=>'required')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="lastname" class="required"><strong>Last name:</strong></label>
                                        {!! Form::text('lastname', null, array('placeholder' => 'Last Name','class' => 'form-control', 'id' => 'lastname', 'required'=>'required')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="company_owned"><strong>Is this product company
                                                owned?</strong></label>
                                        <input type="checkbox" placeholder="Name" class="form-control"
                                               id="company_owned" name="company_owned"
                                               value="1" <?php if ($customer[ 'company_owned' ] == 1) echo "checked='checked'"; ?> />
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="companyname"><strong>Company name:</strong></label>
                                        {!! Form::text('companyname', null, array('placeholder' => 'Company Name','class' => 'form-control', 'id' => 'companyname')) !!}
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="birthday"><strong>Birthday</strong></label>
                                        {!! Form::date('birthday', null, array('placeholder' => 'Birthday','class' => 'form-control', 'id' => 'birthday')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="alt_contact_type"><strong>Alt. contact type</strong></label>
                                        <select name="alt_contact_type" class="form-control" id="alt_contact_type">
                                            <option value="">Select</option>

                                            <option
                                                value="Co-Owner" {{ ($customer['alt_contact_type'] == "Co-Owner") ?'selected':'' }}>
                                                Co-Owner
                                            </option>
                                            <option
                                                value="Spouse" {{ ($customer['alt_contact_type'] == "Spouse") ?'selected':'' }}>
                                                Spouse
                                            </option>
                                            <option
                                                value="Relative" {{ ($customer['alt_contact_type'] == "Relative") ?'selected':'' }}>
                                                Relative
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="alt_firstname"><strong>Alt. contact first name</strong></label>

                                        {!! Form::text('alt_firstname', null, array('placeholder' => 'Alt. contact first name','class' => 'form-control', 'id' => 'alt_firstname')) !!}
                                    </div>
                                </div>


                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="alt_lastname"><strong>Alt. contact last name</strong></label>

                                        {!! Form::text('alt_lastname', null, array('placeholder' => 'Alt. contact last name','class' => 'form-control', 'id' => 'alt_lastname')) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="alt_birthday"><strong>Alt. contact birthday</strong></label>

                                        {!! Form::date('alt_birthday', null, array('placeholder' => 'Alt. contact Birthday','class' => 'form-control', 'id' => 'alt_birthday')) !!}

                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="cust_type"><strong>Customer type</strong></label>
                                        {!! Form::text('cust_type', null, array('placeholder' => 'Alt. contact last name','class' => 'form-control', 'id' => 'cust_type','disabled')) !!}
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="dealer" class="required"><strong>Dealer</strong></label>
                                        <select name="dealer" class="form-control" id="dealer" required>
                                            <option value="">Select</option>

                                            @foreach ($dealers as $data)
                                                <option
                                                    value="{{$data['id']}}" {{ ($customer['dealer'] == $data['id']) ?'selected':'' }}>
                                                    {{$data['name']}}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>

                                {{-- <div class="col-sm-3">
                                     <div class="form-group">
                                         <label for="country"><strong>Country</strong></label>
                                         <select id="country" class="form-control" name="country" required>
                                             <option value="">Select Country</option>
                                             @foreach ($countries as $data)
                                                 <option
                                                     value="{{$data->id}}" {{ ($customer['country'] == $data->id) ?'selected':'' }}>
                                                     {{$data->name}}
                                                 </option>
                                             @endforeach
                                         </select>
                                     </div>
                                 </div>--}}

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="country" class="required"><strong>Country</strong></label>

                                        {!! Form::text('country', null, array('placeholder' => 'Country','class' => 'form-control', 'id' => 'country', 'required'=>'required')) !!}
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="address1"><strong>Address 1</strong></label>

                                        {!! Form::text('address1', null, array('placeholder' => 'Address 1','class' => 'form-control', 'id' => 'address1')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="address2"><strong>Address 2</strong></label>


                                        {!! Form::text('address2', null, array('placeholder' => 'Address 2','class' => 'form-control', 'id' => 'address2')) !!}
                                    </div>
                                </div>


                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="address1"><strong>State</strong></label>

                                        {!! Form::text('state', null, array('placeholder' => 'State','class' => 'form-control', 'id' => 'state')) !!}
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="address1"><strong>City</strong></label>

                                        {!! Form::text('city', null, array('placeholder' => 'City','class' => 'form-control', 'id' => 'city')) !!}
                                    </div>
                                </div>
                                {{--<div class="col-sm-3">
                                    <div class="form-group" col-md-6>
                                        <label for="state"><strong>State</strong></label>
                                        <select id="state" class="form-control" name="state" required>
                                            @foreach ($states as $data)
                                                <option
                                                    value="{{$data->id}}" {{ ($customer['state'] == $data->id) ?'selected':'' }}>
                                                    {{$data->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group" col-md-6>
                                        <label for="city"><strong>City</strong></label>
                                        <select id="city" class="form-control" name="city" required>
                                            @foreach ($city as $data)
                                                <option
                                                    value="{{$data->id}}" {{ ($customer['city'] == $data->id) ?'selected':'' }}>
                                                    {{$data->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>--}}


                            </div>

                            <div class="row">

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="inputZip"><strong>Postal code</strong></label>

                                        {!! Form::text('zip', null, array('placeholder' => 'Zip','class' => 'form-control', 'id' => 'zip')) !!}
                                    </div>

                                </div>
                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="homephone"><strong>Home Phone</strong></label>


                                        {!! Form::text('homephone', null, array('placeholder' => 'Home Phone','class' => 'form-control', 'id' => 'homephone')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="cellphone" class="required"><strong>Cell Phone</strong></label>

                                        {!! Form::text('cellphone', null, array('placeholder' => 'Cell Phone','class' => 'form-control', 'id' => 'cellphone', 'required'=>'required')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="companyphone"><strong>Company Phone</strong></label>

                                        {!! Form::text('companyphone', null, array('placeholder' => 'Company Phone','class' => 'form-control', 'id' => 'companyphone')) !!}

                                    </div>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="email" class="required"><strong>Email</strong></label>

                                        {!! Form::text('email', null, array('placeholder' => 'Email','class' => 'form-control', 'id'=>'email', 'required'=>'required')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="cust_id"><strong>Customer ID</strong></label>

                                        {!! Form::text('id', null, array('placeholder' => 'Customer ID','class' => 'form-control', 'id'=>'cust_id', 'disabled',)) !!}
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="Pricefrom" class="required"><strong>Budget Range
                                                Start</strong></label>

                                        {!! Form::number('price_from', null, array('placeholder' => 'From','class' => 'form-control', 'id' => 'price_from', 'required'=>'required')) !!}

                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="Priceto" class="required"><strong>Budget Range End</strong></label>

                                        {!! Form::number('price_to', null, array('placeholder' => 'Price To','class' => 'form-control', 'id' => 'price_to', 'required'=>'required')) !!}

                                    </div>
                                </div>
                            </div>
                            <a type="button" class="btn-info btn-sm" href="#allfields" data-toggle="collapse"
                               href="#allfields" role="button" aria-expanded="false" aria-controls="allfields"
                               style="margin: 0 auto;display: flex;width: 25px;float: right;" title="Add New"><i
                                    class="fas fa-plus"></i>
                            </a>

                            <div class="collapse" id="allfields">
                                <div class="row">

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="est_purchase_date"><strong>Est Purchase Date</strong></label>

                                            {!! Form::date('est_purchase_date', null, array('placeholder' => 'Est Purchase Date','class' => 'form-control', 'id' => 'est_purchase_date')) !!}

                                        </div>
                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="next_contact_date"><strong>Next Contact Date</strong></label>

                                            {!! Form::date('next_contact_date', null, array('placeholder' => 'Next Contact Date','class' => 'form-control', 'id' => 'next_contact_date')) !!}

                                        </div>
                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="status"><strong>Status</strong></label>

                                            {!! Form::select('status', $statustype, $customer->status, ['class' => 'form-control','id' => 'status']) !!}

                                        </div>
                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="boat_type"><strong>Boat Type</strong></label>


                                            <select name="boat_type[]" id="boat_type" class="select2"
                                                    multiple="multiple"
                                                    data-placeholder="Boat Type"
                                                    style="width: 100%;">
                                                @foreach ($boattype as $btype)
                                                    <option value="{{ $btype }}"
                                                        {{ in_array($btype,json_decode(@$customer->boat_type) ?? []) ? 'selected' : '' }}>{{ $btype }}
                                                    </option>

                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="kids"><strong>Kids</strong></label>

                                            {!! Form::text('kids', null, array('placeholder' => 'Kids','class' => 'form-control', 'id' => 'kids')) !!}
                                        </div>

                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="animals"><strong>Animals</strong></label>

                                            {!! Form::text('animals', null, array('placeholder' => 'Animals','class' => 'form-control', 'id' => 'animals')) !!}
                                        </div>

                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="holidaylocation"><strong>Holiday Location</strong></label>

                                            {!! Form::text('holiday_location', null, array('placeholder' => 'Holiday Location','class' => 'form-control', 'id' => 'holiday_location')) !!}
                                        </div>

                                    </div>


                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="brand_name"><strong>Brand</strong></label>


                                            <select name="brand_name[]" id="brand_name" class="select2"
                                                    multiple="multiple"
                                                    data-placeholder="Brand"
                                                    style="width: 100%;">
                                                @foreach ($boats as $btype)
                                                    <option value="{{ explode(" ",$btype->name)[0] }}"
                                                        {{ in_array(explode(" ",$btype->name)[0],json_decode(@$customer->brand_name) ?? []) ? 'selected' : '' }}>{{ explode(" ",$btype->name)[0] }}
                                                    </option>

                                                @endforeach
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="brand_name"><strong>Model</strong></label>


                                            <select name="model_name[]" id="model_name" class="select2"
                                                    multiple="multiple"
                                                    data-placeholder="Model"
                                                    style="width: 100%;">
                                                @foreach ($models as $btype)
                                                    <option value="{{ $btype }}"
                                                        {{ in_array($btype,json_decode(@$customer->model_name) ?? []) ? 'selected' : '' }}>{{ $btype }}
                                                    </option>

                                                @endforeach
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="size"><strong>Size(ft)</strong></label>

                                            {!! Form::text('size', null, array('placeholder' => 'Size(ft)','class' => 'form-control', 'id' => 'size')) !!}
                                        </div>

                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="Engine Preference"><strong>Engine Preference</strong></label>

                                            {!! Form::text('engine_preference', null, array('placeholder' => 'Engine Preference','class' => 'form-control', 'id' => 'engine_preference')) !!}
                                        </div>

                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="Colour"><strong>Colour</strong></label>

                                            {!! Form::text('colour', null, array('placeholder' => 'Colour','class' => 'form-control', 'id' => 'colour')) !!}
                                        </div>

                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="use"><strong>Use (Wake/Ski/Surf)</strong></label>

                                            {!! Form::text('use', null, array('placeholder' => 'Use (Wake/Ski/Surf)','class' => 'form-control', 'id' => 'use')) !!}
                                        </div>

                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="Nonnegotiable"><strong>Non Negotiables (no carpet. heater, surf
                                                    plates)</strong></label>

                                            {!! Form::text('non_negotiable', null, array('placeholder' => 'Non Negotiables (no carpet. heater, surf plates)','class' => 'form-control', 'id' => 'non_negotiable')) !!}
                                        </div>

                                    </div>


                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="purchasetime"><strong>Purchase time frame</strong></label>

                                            {!! Form::select('purchase_time', $purchasetime,$customer->purchase_time, ['class' => 'form-control','id' => 'purchase_time']) !!}

                                        </div>
                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="Current Boat"><strong>Current Boat</strong></label>

                                            {!! Form::text('current_boat', null, array('placeholder' => 'Current Boat','class' => 'form-control', 'id' => 'current_boat')) !!}
                                        </div>

                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="Previously Owned boat"><strong>Previously Owned
                                                    boat</strong></label>

                                            {!! Form::text('previous_owned_boat', null, array('placeholder' => 'Previously Owned boat','class' => 'form-control', 'id' => 'previous_owned_boat')) !!}
                                        </div>

                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="Boating History"><strong>Boating History</strong></label>

                                            {!! Form::text('boating_history', null, array('placeholder' => 'Boating History (First time buyer, 2nd Wake Boat ect)','class' => 'form-control', 'id' => 'boating_history')) !!}
                                        </div>

                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="Demo'd"><strong>Demo'd </strong></label>
                                            <input type="checkbox" placeholder="Demo'd" class="form-control" id="demo"
                                                   name="demo"
                                                   value="1"
                                                   <?php if ($customer[ 'demo' ] == 1) echo "checked='checked'"; ?> style="width: 20px !important;"/>
                                        </div>
                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label for="Prospect Status"><strong>Prospect Status</strong></label>

                                            {!! Form::select('prospect_status', $prospectstatus,$customer->prospect_status, ['class' => 'form-control','id' => 'prospect_status']) !!}

                                        </div>
                                    </div>


                                </div>
                            </div>

                            <br>
                            <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                            <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close
                            </button>
                            <a class="btn red-btn" href="{{ route('customer.index') }}">Cancel</a>
                            @can('crm-customer-transfer')
                                @if($customer->in_customer == 1 && $customer->in_crm == 0)

                                    <input id="movetocrm" type="checkbox" data-toggle="toggle"
                                           data-off="Add to CRM" data-on="Remove from CRM"
                                           data-offstyle="success" data-onstyle="danger" data-width="200"
                                           data-height="37"
                                           style="background-color: #46a546 !important;" class="">

                                @elseif($customer->in_crm == 1 && $customer->in_customer == 1)
                                    <input id="movetocrm" type="checkbox" data-toggle="toggle"
                                           data-off="Add To CRM" data-on="Remove from CRM"
                                           data-offstyle="success" data-onstyle="danger" data-width="200"
                                           data-height="37"
                                           style="background-color: #a44646 !important;" class="" checked>
                                @endif
                            @endcan

                            {!! Form::close() !!}
                        </div>

                        <div class="tab-pane fade" {{ old('tab') == 'schedule-tab' ? 'show active' : '' }}
                        id="schedule" role="tabpanel" aria-labelledby="schedule-tab">

                            <div align="right">

                                <a href="#" id="deliver_product" class="btn green-btn">Deliver</a>

                            </div>
                            <div id="products">
                                <table class="table table-bordered table-hover" id="editable">
                                    <thead>
                                    <tr style="text-align: center;">
                                        <th><strong>Action</strong></th>
                                        <th><strong>DC ID</strong></th>
                                        <th><strong>ORDER #</strong></th>
                                        <th><strong>Manufacturer</strong></th>
                                        <th><strong>Year</strong></th>
                                        <th><strong>Model</strong></th>
                                        <th><strong>{{config('labels.hull_label')}}</strong></th>
                                        <th><strong>Color</strong></th>
                                        <th><strong>Engine</strong></th>
                                        <th><strong>{{config('labels.engine_label')}}</strong></th>
                                        <th><strong>{{config('labels.trailer_label')}}</strong></th>
                                        <th><strong>Mfg Status</strong></th>
                                        <th><strong>Dlr Status</strong></th>
                                        <th><strong>Owned Date</strong></th>
                                    </tr>
                                    @if($products->count())
                                        <tbody>
                                        @foreach($products as $key => $product)
                                            <tr>
                                                <td align="right">
                                                    <form action="{{ url('/customer/'.$product->cpid) }}" method="post"
                                                          class="d-inline">
                                                        {{ csrf_field() }}
                                                        @method('DELETE')
                                                        <input type="hidden" name="customer_id"
                                                               value="{{ $product->customer_id }}">
                                                        <input type="hidden" name="hull_sn"
                                                               value="{{ $product->hull_id }}">
                                                        <button type="submit"
                                                                onclick="return confirm('Are you sure you want to Delete Hull SN {{ $product->hull_id }}?')"
                                                                style="border: none;background: none;color: #d52a1a"
                                                                title="Delete a News">
                                                            <i class="fas fa-trash"></i></button>
                                                    </form>
                                                </td>
                                                <td style="text-align: center"><a href="/admindashboard/{{$product->order_id}}/edit">{{$product->dc_id}}</a></td>
                                                <td style="text-align: center"></td>
                                                <td style="text-align: center">{{$product->mfg}}</td>
                                                <td style="text-align: center">{{$product->year}}</td>
                                                <td style="text-align: center">{{$product->model}}</td>
                                                <td style="text-align: center"><a href="/admindashboard/{{$product->order_id}}/edit">{{$product->hull_id}}</a></td>
                                                <td style="text-align: center">{{$product->color}}</td>
                                                <td style="text-align: center">{{$product->engine}}</td>
                                                <td style="text-align: center"><a href="/admindashboard/{{$product->order_id}}/edit">{{$product->engine_no}}</a></td>
                                                <td style="text-align: center"><a href="/admindashboard/{{$product->order_id}}/edit">{{$product->trailer_id}}</a></td>

                                                <td style="text-align: center">{{$product->mfg_status}}</td>
                                                <td style="text-align: center">Owned</td>
                                                <td style="text-align: center">{{$product->date_owned}}</td>


                                            </tr>
                                        @endforeach

                                        </tbody>
                                        @endif
                                        </thead>
                                </table>
                                <div class="d-flex justify-content-center">
                                    {{ $products->render('pagination::bootstrap-4') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-8 col-lg-8">
                                    <div id="products-add" style="display: none">
                                        <p>
                                            Enter the Hull SN, then press the "Search" button to see if the boat is
                                            already in HullPlan.
                                            {{-- If the product is not found, you will be directed to the next page where you can select the Make, Year, and Model.--}}</p>
                                        <div class="form-group disabled-hull">

                                            <strong>Hull SN:</strong>
                                            <select id="hull_id" class="form-control" name=""></select>
                                        </div>
                                        <button type="button" class="btn green-btn" id="next-btn">Next
                                        </button>
                                    </div>
                                </div>

                            </div>

                            <div class="row" style="margin-top:20px;">

                                <div class="col-xl-8 col-lg-8">

                                    <div id="hulldetails"></div>
                                </div>


                            </div>


                            <div class="row" style="margin-top:20px;">

                                <div class="col-xl-8 col-lg-8">

                                    <div id="productdetails"></div>
                                </div>


                            </div>

                        </div>

                        <div class="tab-pane fade" {{ old('tab') == 'matchedboats-tab' ? 'show active' : '' }}
                        id="matchedboats" role="tabpanel" aria-labelledby="matchedboats-tab">


                            <div class="row" id="searchresults">



                            </div>

                        </div>

                        <div class="tab-pane fade" {{ old('tab') == 'history-tab' ? 'show active' : '' }}
                        id="history" role="tabpanel" aria-labelledby="history-tab">

                            <h3>Logs</h3>
                            <table class="table" width="100%">
                                <thead>
                                <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                    <th scope="col" style="background: #232f3e !important;">ID</th>
                                    <th scope="col" style="background: #232f3e !important;">Description</th>
                                    <th scope="col" style="background: #232f3e !important;">User</th>
                                    <th scope="col" style="background: #232f3e !important;">Agent</th>
                                    <th scope="col" style="background: #232f3e !important;">IP</th>
                                    <th scope="col" style="background: #232f3e !important;">DateTime</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($customer_logs as $key => $log)
                                    <tr>
                                        <td style="text-align: center">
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

                        <div class="tab-pane fade" {{ old('tab') == 'notes-tab' ? 'show active' : '' }}
                        id="notes" role="tabpanel" aria-labelledby="notes-tab">

                            <div id="notes_details" class="col-md-12">
                                <div class="">
                                    <span><strong>Notes</strong></span>
                                    <button class="btn btn-primary" href="#"
                                            id="add_new_notes"
                                            style="background: #46a546 !important;color: #fff !important;border: 1px solid #46a546 !important;float: right">
                                        Add Note
                                    </button>
                                </div>
                                <div class="table-responsive">

                                    <br>
                                    <table class="table table-on-create" id="notes-table"
                                           style="margin-top: 30px;">
                                        <thead class="thead-dark table-bordered">
                                        <tr class="">
                                            <th width="5%" style="background: #232f3e !important;"></th>
                                            <th width="3%" style="background: #232f3e !important;">ID</th>
                                            <th width="10%" style="background: #232f3e !important;">Date</th>
                                            <th width="20%" style="background: #232f3e !important;">From</th>
                                            <th style="background: #232f3e !important;">Note</th>

                                        </tr>
                                        </thead>
                                            <?php $count = 1; ?>

                                        @foreach($notes as $value => $option)
                                            {{--  {{ dump($data[$value]) }}--}}
                                            <tr class="data-row" id="tr_{{$count}}">
                                                    <?php //dd($data); ?>
                                                <td>
                                                    <a title="Delete" href="javascript:;"
                                                       onclick="return  deleteNotesRow($(this))"
                                                       id="notes-delete">
                                                        <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                    </a></td>
                                                <td class="c">{{ $count }}</td>
                                                <td style="display: none;"
                                                    class="result_id">{{ $option->id}}</td>
                                                <td class="created_from"> {{ \Carbon\Carbon::parse($option->created_at,'UTC')->timezone($userTz)->format('m/d/Y') }}</td>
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
                                            <button type="button" class="btn btn-secondary red-btn"
                                                    data-dismiss="modal">Close
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div  class="tab-pane fade  {{ !empty(old('tab')) && old('tab') == 'attachment-tab' ? 'show active' : '' }}"
                              id="attachment" role="tabpanel" aria-labelledby="attachment-tab">


                            <link
                                href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                                rel="stylesheet">

                            <script
                                src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>


                            <form action="{{ route('customerdropzone.storeDropzone') }}" method="post"
                                  enctype="multipart/form-data" id="dropzone" class="dropzone">
                                @csrf
                                <div>
                                    <h3>Upload Multiple Images and Videos By Click On Box</h3>
                                </div>
                                <input type="hidden" id="customer_iddropzone" name="customer_iddropzone"
                                       value="{{$customer->id}}">
                            </form>
                            <br/>
                            <div style="float: right;margin-right: 10px;">
                                <a href="/customerapi/downloadall/{{$customer->id}}" id="downloadall_attachment">
                                    <button type="button" class="btn green-btn" id="image-submit">Download All
                                    </button>
                                </a>
                            </div>
                            <br/>
                            <table class="table table-on-create" id="attachment-table"
                                   style="margin-top: 30px;">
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
                                @foreach($attachments as  $value => $option)

                                    <tr class="data-row" id="tr_{{$count}}">
                                            <?php //dd($data); ?>
                                        <td><a title="Delete" href="javascript:;"
                                               onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ $count }})"
                                               id="attachment-delete">
                                                <i class="fas fa-trash" style="color: #d52a1a"></i>
                                            </a></td>
                                        <td class="c">{{ $count }}</td>
                                        <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                        <td class="created_by">{{$option->name}}</td>
                                        <td class="created_from"> {{ \Carbon\Carbon::parse($option->created_at,'UTC')->timezone($userTz)->format('m/d/Y') }}</td>
                                        <td class="image_name"><a id="show-attachment-warranty"
                                                                  data-item-id="{{ $option->id }}"
                                                                  title="{{ $option->filename }}"
                                                                  style="margin: 0 auto;display: inline;cursor: pointer">{{$option->filename}} </a>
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
                                        maxFiles: 15,
                                        maxFilesize: 50,
                                        //~ renameFile: function(file) {
                                        //~ var dt = new Date();
                                        //~ var time = dt.getTime();
                                        //~ return time+"-"+file.name;    // to rename file name but i didn't use it. i renamed file with php in controller.
                                        //~ },
                                        acceptedFiles: ".jpeg,.jpg,.png,.gif,application/pdf,.mp4,.mkv,.avi, .doc, .docx, .mov",
                                        addRemoveLinks: true,
                                        timeout: 50000,
                                        init: function () {

                                            // Get images
                                            var myDropzone = this;
                                            $.ajax({
                                                url: '/customerapi/getAttachments/' + {{$customer->id}},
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
                                                        url: '/customerapi/DeleteAttachments/' + {{$customer->id}},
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
                                            day = dteSplit[2].split(" ");

                                            finalDate = month + "/" + day[0] + "/" + yr;

                                            let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                                '<td>&nbsp;' +
                                                '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),' + response.lastinsert.id + ',' + table_counter + ')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                                                '<td class="c">' + table_counter + '</td>' +
                                                '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                                                '<td class="created_from">' + response.lastinsert.name + '</td>' +
                                                '<td class="created_by">' + finalDate + '</td>' +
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

                        <div class="tab-pane fade {{ !empty(old('tab')) && old('tab') == 'agreement-tab' ? 'show active' : '' }}" id="agreement" role="tabpanel" aria-labelledby="agreement-tab">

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
                                            <a target="_blank" href="{{ route('boat_order_agreement.edit', $assignment->id) }}" class="text-primary">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            {{-- <a href="#" class="text-info ml-2 preview-agreement" data-id="{{ $assignment->id }}">
                                                 <i class="fa fa-eye"></i>
                                             </a>--}}
                                            <a href="{{ route('boat_order_agreement.download', $assignment->id) }}" class="text-danger ml-2" target="_blank">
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
                                        <td>{{ \Carbon\Carbon::parse($assignment->assigned_at)->format('d M Y H:i') }}</td>


                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>
    @push('style')
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
        <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
        <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css"
              rel="stylesheet">
    @endpush


    @push('scripts')
        <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
        <!--        <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>

            $(document).on('change', "#movetocrm", function () {


                var isChecked = $("#movetocrm").is(":checked");

                if (isChecked === true) {

                    $.ajax({
                        url: "{{url('Customer/MoveToCRM')}}",
                        type: "POST",
                        data: {
                            customer_id: {{$customer->id}},
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        beforeSend: function () {
                            //$("#overlay").fadeIn();
                        },
                        complete: function () {
                            //$("#overlay").fadeOut();
                        },
                        success: function (res) {

                            location.reload(true);
                        }
                    });

                } else {

                    $.ajax({
                        url: "{{url('Customer/RemoveFromCRM')}}",
                        type: "POST",
                        data: {
                            customer_id: {{$customer->id}},
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        beforeSend: function () {
                            //$("#overlay").fadeIn();
                        },
                        complete: function () {
                            //$("#overlay").fadeOut();
                        },
                        success: function (res) {

                            location.reload(true);
                        }
                    });
                }


            });

            function deleteNotesRow(_this) {

                var conf = confirm("Are you sure You want to delete this item");

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var note_id = row.children(".result_id").text();

                    var customer_id = {{$customer->id}};


                    $(_this).closest('tr').remove();

                    let rowCount = $('#notes-table tr').length;
                    if (rowCount > 1) {
                        $('#btn-show').css('display', 'block');
                    } else {
                        $('#btn-show').css('display', 'none');
                    }

                    $.ajax({
                        url: '/customernotes/delete-notes',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'note_id': note_id,
                            'customer_id': customer_id,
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

                var conf = confirm("Are you sure you want to Delete Document ID: " + count + '?');

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var attachment_id = row.children(".result_id").text();

                    var customer_id = {{$customer->id}};


                    $(_this).closest('tr').remove();

                    $.ajax({
                        url: '/customerapi/delete-attachment',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'attachment_id': attachment_id,
                            'customer_id': customer_id,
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

            $('#alt_contact_type').select2();

            $('#status').select2();

            $('#boat_type').select2({
                multiple: true,
                closeOnSelect: false,

            });
            $('#brand_name').select2({
                multiple: true,
                closeOnSelect: false,

            });
            $('#model_name').select2({
                multiple: true,
                closeOnSelect: false,

            });


            $('#dealer').select2({
                placeholder: "Select Dealer",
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

            $('#hull_id').select2({
                ajax: {
                    url: '/customerapi/search-product-hull-id',
                    type: "post",
                    dataType: 'json',
                    delay: 250,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function (params) {
                        return {
                            searchTerm: params.term // search term
                        };
                    },
                    processResults: function (response) {

                        return {
                            results: response
                        };

                    },
                    cache: true
                }
            });


            $('#next-btn').on('click', function () {

                $(this).remove();
                $('#loading').show();

                $('#hull_id').attr('disabled', 'disabled');


                let prepare_hull_id = $('#hull_id').val();
                let hull_text = $('#hull_id').text();

                $.ajax({
                    type: 'POST',
                    url: '/customerapi/search-hull-order',
                    data: {
                        hull_id: prepare_hull_id,
                        hull_text: hull_text,
                        customer_id: {{$customer['id']}},
                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (result) {


                        $('#hulldetails').html(result);
                    }
                });
            });

            $('#schedule-tab').on('click', function () {

            })

            $(document).ready(function () {
                // Activate the tab stored in localStorage
                var activeTab = localStorage.getItem('activeTab');
                if (activeTab) {
                    $('#myTab a[href="' + activeTab + '"]').tab('show');
                }

                // Store the active tab on click
                $('#myTab a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                    var tabId = $(e.target).attr('href');
                    localStorage.setItem('activeTab', tabId);
                });
            });

            $(document).ready(function () {


                $('#matchedboats-tab').on('click', function () {

                    var customer_id = {{$customer->id}};
                    $.ajax({
                        url: "{{url('customerapi/GetMatchedBoats')}}",
                        type: "POST",
                        data: {
                            customer_id: customer_id,
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            $('#searchresults').html(res);
                        }
                    });


                });
                $(document).on('click', '#show-attachment-warranty', function () {


                    //console.log($(this).data('itemId'));
                    var customer_attachment_id = $(this).data('itemId');
                    $.ajax({
                        url: "{{url('customerapi/GetAttachments')}}",
                        type: "POST",
                        data: {
                            customer_attachment_id: customer_attachment_id,
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            window.open(res, '_blank');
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
                        url: '/customernotes/add-new-note',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'note_desc': note_desc,
                            'customer_id': {{$customer->id}},
                            'user_id': {{Auth::id()}},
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
                                '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteNotesRow($(this))" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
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

                            $('#notescount').text('(' + partsc + ')');

                            /*    $.ajax({
                                    url: '/customernotes/note-mail',
                                    type: 'POST',
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    data: {
                                        'note_id': result.id,
                                        'customer_id': {{$customer->id}},
                                    'user_id': {{Auth::id()}},
                                },
                                success: function (result) {


                                }
                            });*/
                        }
                    });

                });


                $('[name="company_owned"]').change(function () {
                    if ($(this).is(':checked')) {
                        // Do something...
                        $('#companyname').prop('required', true);
                    } else {

                        $('#companyname').prop('required', false);
                    }
                });

                $('#hulldetails').on('click', '#product-transfer', function () {

                    var customer_id = $('#customer').val();
                    if (customer_id == "") {

                        alert("Please select a Customer");
                        $('#customer').focus();
                        return false;
                    }

                    var hull_id = $('#hull_id').val();
                    var oldcustomer_id = {{$customer['id']}}
                    $.ajax({
                        type: 'POST',
                        url: '/customerapi/search-product-order',
                        data: {
                            hull_id: hull_id,
                            customer_id: customer_id,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {

                            $('#transfer-button').css('display', 'none');
                            $('#productdetails').html('<table id="Table3" cellspacing="0" cellpadding="0" width="100%" border="0" style="padding-left: 100px;padding-right: 100px;"><tbody><tr><td colspan="2"><span id="cDDPTCCW_lFin" style="font-weight:bold;">Please verify the below information.<br>Once you complete this wizard, the product will be available for you to edit in theProduct Editor, where you can add options, change the product status, etc...</span><br><br></td></tr><tr><td valign="top"></table>  {!! Form::open(array('route' => 'customer.transferproducts','method'=>'POST')) !!}<div class="row"><div class="col-sm-4"><div class="form-group"><label for="mfg"><strong>Make:</strong></label><input type="text" class="form-control" id="mfg" required name="mfg"  value="' + result.mfg + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="year"><strong>Year:</strong></label><input type="text"  class="form-control" id="year" required name="year"  value="' + result.year + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="model"><strong>Model:</strong></label><input type="text"  class="form-control" id="model" required name="model"  value="' + result.model + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="hull_id"><strong>Unique ID:</strong></label><input type="text"  class="form-control" id="hull_id" required name="hull_id"  value="' + result.hull_id + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="customer"><strong>Customer:</strong></label><input type="text"  class="form-control" id="customer" required name="customer"  value="' + result.firstname + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="mfg_status"><strong>Mfg product status:</strong></label><input type="text"  class="form-control" id="mfg_status" required name="mfg_status"  value="' + result.mfg_status + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="product_status"><strong>Dealer product status:	</strong></label><input type="text"  class="form-control" id="product_status" required name="product_status"  value="Owned" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_deliver"><strong>Date Delivered:	</strong></label><input type="text"  class="form-control" id="date_deliver" required name="date_deliver"  value="' + result.date_delivered + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_owned"><strong>Date Owned:	</strong></label><input type="date"  class="form-control" id="date_owned"  name="date_owned" required  value="" max="<?php echo date("Y-m-d"); ?>" /></div></div> <button type="submit" class="btn green-btn" id="products_add">Submit</button> <button type="button" class="btn red-btn" id="products_cancel" style="margin-left: 20px;">Cancel</button></div><input type="hidden" class="form-control" id="order_id" name="order_id" value="' + result.order_id + '"> <input type="hidden" class="form-control" id="customer_id" name="customer_id" value="' + result.cust_id + '"> <input type="hidden" class="form-control" id="hull_id" name="hull_id" value="' + result.hull_id + '"><input type="hidden" class="form-control" id="oldcustomer_id" name="oldcustomer_id" value="' + oldcustomer_id + '">{!! Form::close() !!}');
                        }
                    });

                });
                $('#hulldetails').on('click', '#product-add-continue', function () {


                    $('#product-add-continue').css('display', 'none');
                    // var ddcustomer = '<div class="form-group"><label class="col-form-label" for="modal-input-id"><strong>Customer Name</strong></label><select id="customer" class="form-control" name="customer" required><option value="">Select Customer</option>                          @foreach ($allcustomers as $data)
                    <option value="{{$data->id}}"> {{$data->firstname}} {{$data->lastname}}</option>                            @endforeach </select></div><br /><span id="transfer-button"><button type="button" class="btn btn-primary" id="product-transfer" data-dismiss="modal">Tranfer</button><a href="/customer/create"> <button type="button" class="btn btn-primary" id="product-add-new-customer" data-dismiss="modal">Add New Customer</button></a></span>';

                    var ddcustomer = '<div class="form-group"><label class="col-form-label" for="modal-input-id"><strong>Customer Name : </strong></label><input type="text" disabled value="{{ $customer['firstname']  }} {{ $customer['lastname']  }}"></div><br /><span id="transfer-submit"><button type="button" class="btn green-btn" id="product-transfer-submit" data-dismiss="modal">Next</button></span>';
                    $('#hulldetails').append(ddcustomer);


                });

                $('#hulldetails').on('click', '#product-transfer-submit', function () {

                    var customer_id = <?= $customer[ 'id' ] ?>;

                    var hull_id = $('#hull_id').val();
                    var oldcustomer_id = $('#custid').val();
                    $.ajax({
                        type: 'POST',
                        url: '/customerapi/search-product-order',
                        data: {
                            hull_id: hull_id,
                            customer_id: customer_id,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {

                            $('#transfer-submit').css('display', 'none');
                            $('#productdetails').html('<table id="Table3" cellspacing="0" cellpadding="0" width="100%" border="0" style="padding-left: 100px;padding-right: 100px;"><tbody><tr><td colspan="2"><span id="cDDPTCCW_lFin" style="font-weight:bold;">Please verify the below information.<br>Once you complete this wizard, the product will be available for you to edit in theProduct Editor, where you can add options, change the product status, etc...</span><br><br></td></tr><tr><td valign="top"></table>  {!! Form::open(array('route' => 'customer.transferproductscustomer','method'=>'POST')) !!}<div class="row"><div class="col-sm-4"><div class="form-group"><label for="mfg"><strong>Make:</strong></label><input type="text" class="form-control" id="mfg" required name="mfg"  value="' + result.mfg + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="year"><strong>Year:</strong></label><input type="text"  class="form-control" id="year" required name="year"  value="' + result.year + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="model"><strong>Model:</strong></label><input type="text"  class="form-control" id="model" required name="model"  value="' + result.model + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="hull_id"><strong>Unique ID:</strong></label><input type="text"  class="form-control" id="hull_id" required name="hull_id"  value="' + result.hull_id + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="customer"><strong>Customer:</strong></label><input type="text"  class="form-control" id="customer" required name="customer"  value="' + result.firstname + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="mfg_status"><strong>Mfg product status:</strong></label><input type="text"  class="form-control" id="mfg_status" required name="mfg_status"  value="' + result.mfg_status + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="product_status"><strong>Dealer product status:	</strong></label><input type="text"  class="form-control" id="product_status" required name="product_status"  value="Owned" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_deliver"><strong>Date Delivered:	</strong></label><input type="text"  class="form-control" id="date_deliver" required name="date_deliver"  value="' + result.date_delivered + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_owned"><strong>Date Owned:	</strong></label><input type="date"  class="form-control" id="date_owned"  name="date_owned" required  value="" max="<?php echo date("Y-m-d"); ?>" /></div></div> <button type="submit" class="btn green-btn" id="products_add">Submit</button> <button type="button" class="btn red-btn" id="products_cancel" style="margin-left: 20px;">Cancel</button></div><input type="hidden" class="form-control" id="order_id" name="order_id" value="' + result.order_id + '"> <input type="hidden" class="form-control" id="customer_id" name="customer_id" value="' + result.cust_id + '"> <input type="hidden" class="form-control" id="hull_id" name="hull_id" value="' + result.hull_id + '"><input type="hidden" class="form-control" id="oldcustomer_id" name="oldcustomer_id" value="' + oldcustomer_id + '">{!! Form::close() !!}');
                        }
                    });

                });
                $('#hulldetails').on('click', '#product-next', function () {

                    $('#product-next').css('display', 'none');
                    var hull_id = $('#hull_id').val();
                    var customer_id = {{$customer['id']}}
                    $.ajax({
                        type: 'POST',
                        url: '/customerapi/search-product-order',
                        data: {
                            hull_id: hull_id,
                            customer_id: customer_id,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {


                            $('#productdetails').html('<table id="Table3" cellspacing="0" cellpadding="0" width="100%" border="0" style="padding-left: 100px;padding-right: 100px;"><tbody><tr><td colspan="2"><span id="cDDPTCCW_lFin" style="font-weight:bold;">Once you complete this wizard, the product will be allocated to this Customer.</span><br><br></td></tr><tr><td valign="top"></table>  {!! Form::open(array('route' => 'customer.addproducts','method'=>'POST')) !!}<div class="row"><div class="col-sm-4"><div class="form-group"><label for="mfg"><strong>Make:</strong></label><input type="text" class="form-control" id="mfg" required name="mfg"  value="' + result.mfg + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="year"><strong>Year:</strong></label><input type="text"  class="form-control" id="year" required name="year"  value="' + result.year + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="model"><strong>Model:</strong></label><input type="text"  class="form-control" id="model" required name="model"  value="' + result.model + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="hull_id"><strong>Unique ID:</strong></label><input type="text"  class="form-control" id="hull_id" required name="hull_id"  value="' + result.hull_id + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="customer"><strong>Customer:</strong></label><input type="text"  class="form-control" id="customer" required name="customer"  value="' + result.firstname + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="mfg_status"><strong>Mfg product status:</strong></label><input type="text"  class="form-control" id="mfg_status" required name="mfg_status"  value="' + result.mfg_status + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="product_status"><strong>Dealer product status:	</strong></label><input type="text"  class="form-control" id="product_status" required name="product_status"  value="Owned" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_deliver"><strong>Date Delivered:	</strong></label><input type="text"  class="form-control" id="date_deliver" required name="date_deliver"  value="' + result.date_delivered + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_owned"><strong>Date Owned:	</strong></label><input type="date"  class="form-control" id="date_owned"  name="date_owned" required  value="" max="<?php echo date("Y-m-d"); ?>" /></div></div> <button type="submit" class="btn green-btn" id="products_add">Submit</button> <button type="button" class="btn " id="products_cancel" style="margin-left: 20px;">Cancel</button></div><input type="hidden" class="form-control" id="order_id" name="order_id" value="' + result.order_id + '"> <input type="hidden" class="form-control" id="customer_id" name="customer_id" value="' + result.cust_id + '"> <input type="hidden" class="form-control" id="hull_id" name="hull_id" value="' + result.hull_id + '">{!! Form::close() !!}');
                        }
                    });
                });

                $('#productdetails').on('click', '#products_cancel', function () {

                    location.reload();
                });
//Get states of the country
                $('#country').on('change', function () {
                    let idCountry = this.value;
                    $("#state").html('');
                    $.ajax({
                        url: '/product/fetch-states',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            country_id: idCountry,
                        },
                        success: function (result) {
                            $('#state').html('<option value="">Select State</option>');
                            $.each(result.states, function (key, value) {
                                $("#state").append('<option value="' + value
                                    .id + '">' + value.name + '</option>');
                            });
                            $('#city').html('<option value="">Select City</option>');
                        }
                    });
                });

                //Get cities from the states
                $('#state').on('change', function () {
                    let idState = this.value;
                    $("#city").html('');
                    $.ajax({
                        url: '/product/fetch-cities',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            state_id: idState,
                        },
                        success: function (res) {
                            $('#city').html('<option value="">Select City</option>');
                            $.each(res.cities, function (key, value) {
                                $("#city").append('<option value="' + value
                                    .id + '">' + value.name + '</option>');
                            });
                        }
                    });
                });


                $('#deliver_product').on('click', function (event) {

                    $('#products').css('display', 'none');
                    $('#products-add').css('display', 'block');

                });


            });


        </script>

        <script>
            function copyCurrentTab() {
                let output = [];

                // 🔥 Get active tab pane (Bootstrap)
                const activeTab = document.querySelector('.tab-pane.active.show');
                if (!activeTab) {
                    alert('No active tab found');
                    return;
                }

                activeTab.querySelectorAll('.form-group').forEach(group => {
                    const labelEl = group.querySelector('label');
                    const field = group.querySelector('input, select, textarea');

                    if (!labelEl || !field) return;

                    let label = labelEl.innerText.replace('*', '').trim();
                    let value = '';

                    // Checkbox
                    if (field.type === 'checkbox') {
                        if (field.checked) value = 'Yes';
                    }

                    // Multi select / select2
                    else if (field.tagName === 'SELECT' && field.multiple) {
                        const selected = Array.from(field.selectedOptions)
                            .map(opt => opt.text.trim())
                            .filter(v => !isNullValue(v));

                        if (selected.length) {
                            value = selected.join(', ');
                        }
                    }

                    // Normal select (Dealer name fix)
                    else if (field.tagName === 'SELECT') {
                        const opt = field.selectedOptions[0];
                        if (opt) value = opt.text.trim();
                    }

                    // Input / textarea
                    else {
                        value = field.value?.trim();
                    }

                    // Skip empty / NULL
                    if (!isNullValue(value)) {
                        output.push(`${label}: ${value}`);
                    }
                });

                if (!output.length) {
                    alert('No data to copy in this tab');
                    return;
                }

                navigator.clipboard.writeText(output.join('\n'))
                    .then(() => alert('Copied current tab successfully'))
                    .catch(() => alert('Copy failed'));
            }

            function isNullValue(val) {
                if (!val) return true;

                return ['null', 'undefined', ''].includes(
                    val.toString().trim().toLowerCase()
                );
            }
        </script>




    @endpush

@endsection
