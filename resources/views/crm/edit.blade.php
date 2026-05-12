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

                .row.persnoal-info {
                    border: 2px solid #ccc !important;
                    padding: 10px;
                    margin: 10px 5px;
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

                        <li class="nav-item back">

                            <a type="button"
                                    class="btn green-btn"
                                    onclick="copyCurrentTabData()">
                                Copy All
                            </a>
                            <a class="btn green-btn"
                               href="{{ route('prospect.index') }}">CRM</a>
                        </li>

                    </ul>

                </div>
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            {!! Form::model($customer, ['route' => ['prospect.update', $customer->id], 'method'=>'PATCH']) !!}

                            @if (!isset($formContents['personal_information_label_show_required']) || $formContents['personal_information_label_show_required'] == 1)
                                <div
                                    class="row persnoal-info">{!! $formContents['personal_information_label'] ?? 'Personal Information:' !!}

                                    @if (!isset($formContents['firstname_label_show_required']) || $formContents['firstname_label_show_required'] == 1)
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="firstname"
                                                       class="{{ !empty($formContents['firstname_label_required']) && $formContents['firstname_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['firstname_label'] ?? 'First Name:' !!}</strong></label>


                                                {!! Form::text('firstname', null, [
             'placeholder' => 'First Name',
             'class' => 'form-control',
             'id' => 'firstname'
         ] + (!empty($formContents['firstname_label_required']) && $formContents['firstname_label_required'] == 1 ? ['required' => 'required'] : [])) !!}

                                            </div>
                                        </div>
                                    @endif

                                    @if (!isset($formContents['lastname_label_show_required']) || $formContents['lastname_label_show_required'] == 1)

                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="firstname"
                                                       class="{{ !empty($formContents['lastname_label_required']) && $formContents['lastname_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['lastname_label'] ?? 'Last Name:' !!}</strong></label>
                                                {!! Form::text('lastname', null, [
            'placeholder' => 'Last Name',
            'class' => 'form-control',
            'id' => 'lastname'
        ] + (!empty($formContents['lastname_label_required']) && $formContents['lastname_label_required'] == 1 ? ['required' => 'required'] : [])) !!}

                                            </div>
                                        </div>
                                    @endif
                                    @if (!isset($formContents['phone_label_show_required']) || $formContents['phone_label_show_required'] == 1)
                                        <div class="col-sm-12">

                                            <div class="form-group">
                                                <label for="Phone Number"
                                                       class="{{ !empty($formContents['phone_label_required']) && $formContents['phone_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['phone_label'] ?? 'Phone Number' !!}</strong></label>

                                                {!! Form::text('cellphone', null, [
            'placeholder' => 'Phone Number',
            'class' => 'form-control',
            'id' => 'cellphone'
        ] + (!empty($formContents['phone_label_required']) && $formContents['phone_label_required'] == 1 ? ['required' => 'required'] : [])) !!}
                                            </div>
                                        </div>
                                    @endif

                                    @if (!isset($formContents['email_label_show_required']) || $formContents['email_label_show_required'] == 1)

                                        <div class="col-sm-12">

                                            <div class="form-group">
                                                <label for="email"
                                                       class="{{ !empty($formContents['email_label_required']) && $formContents['email_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['email_label'] ?? 'Email' !!}</strong></label>

                                                {!! Form::text('email', null, ['placeholder' => 'Email','class' => 'form-control', 'id'=>'email']+ (!empty($formContents['email_label_required']) && $formContents['email_label_required'] == 1 ? 'required' : [])) !!}
                                            </div>
                                        </div>
                                    @endif

                                    @if (!isset($formContents['city_label_show_required']) || $formContents['city_label_show_required'] == 1)

                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="Location (Town)"
                                                       class="{{ !empty($formContents['city_label_required']) && $formContents['city_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['city_label'] ?? 'Location (Town)' !!}</strong></label>

                                                {!! Form::text('city', null, ['placeholder' => 'Location (Town)','class' => 'form-control', 'id' => 'city'] +(!empty($formContents['city_label_required']) && $formContents['city_label_required'] == 1 ? 'required' : [])) !!}
                                            </div>
                                        </div>
                                    @endif


                                    {{-- <div class="col-sm-12">
                                         <div class="form-group">
                                             <label for="companyname"><strong>Company name:</strong></label>
                                             {!! Form::text('companyname', null, array('placeholder' => 'Company Name','class' => 'form-control', 'id' => 'companyname')) !!}
                                         </div>
                                     </div>--}}
                                    @if (!isset($formContents['state_label_show_required']) || $formContents['state_label_show_required'] == 1)

                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="state"
                                                       class="{{ !empty($formContents['state_label_required']) && $formContents['state_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['state_label'] ?? 'State' !!}</strong></label>

                                                {!! Form::text(
             'state',
             null,
             array_merge(
                 ['placeholder' => 'State', 'class' => 'form-control', 'id' => 'state'],
                 (!empty($formContents['state_label_required']) && $formContents['state_label_required'] == 1 ? ['required' => 'required'] : [])
             )
         ) !!}

                                            </div>
                                        </div>
                                    @endif
                                    @if (!isset($formContents['zip_label_show_required']) || $formContents['zip_label_show_required'] == 1)
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="inputZip"
                                                       class="{{ !empty($formContents['zip_label_required']) && $formContents['zip_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['zip_label'] ?? 'Postal code' !!}</strong></label>

                                                {!! Form::text('zip', null, ['placeholder' => 'Zip','class' => 'form-control', 'id' => 'zip'] + (!empty($formContents['zip_label_required']) && $formContents['zip_label_required'] == 1 ? 'required' : [])) !!}
                                            </div>

                                        </div>
                                    @endif
                                    @if (!isset($formContents['partner_label_show_required']) || $formContents['partner_label_show_required'] == 1)

                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="Partner Name"
                                                       class="{{ !empty($formContents['partner_label_required']) && $formContents['partner_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['partner_label'] ?? 'Partner Name' !!}</strong></label>

                                                {!! Form::text('alt_firstname', null, ['placeholder' => 'Partner Name','class' => 'form-control', 'id' => 'alt_firstname'] + (!empty($formContents['partner_label_required']) && $formContents['partner_label_required'] == 1 ? 'required' : [])) !!}
                                            </div>
                                        </div>
                                    @endif

                                    @if (!isset($formContents['kids_label_show_required']) || $formContents['kids_label_show_required'] == 1)
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="Kids"
                                                       class="{{ !empty($formContents['kids_label_required']) && $formContents['kids_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['kids_label'] ?? 'Kids' !!}</strong></label>

                                                {!! Form::text('kids', null, ['placeholder' => 'Kids','class' => 'form-control', 'id' => 'kids'] + (!empty($formContents['kids_label_required']) && $formContents['kids_label_required'] == 1 ? 'required' : [])) !!}
                                            </div>

                                        </div>
                                    @endif
                                    @if (!isset($formContents['animal_label_show_required']) || $formContents['animal_label_show_required'] == 1)
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="Animals"
                                                       class="{{ !empty($formContents['animal_label_required']) && $formContents['animal_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['animal_label'] ?? 'Animals' !!}</strong></label>

                                                {!! Form::text('animals', null, ['placeholder' => 'Animals','class' => 'form-control', 'id' => 'animals'] + (!empty($formContents['animal_label_required']) && $formContents['animal_label_required'] == 1 ? 'required' : [])) !!}
                                            </div>

                                        </div>
                                    @endif
                                    @if (!isset($formContents['holiday_label_show_required']) || $formContents['holiday_label_show_required'] == 1)
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="Holiday Location"
                                                       class="{{ !empty($formContents['holiday_label_required']) && $formContents['holiday_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['holiday_label'] ?? 'Holiday Location' !!}</strong></label>
                                                {!! Form::text('holiday_location', null, ['placeholder' => 'Holiday Location','class' => 'form-control', 'id' => 'holiday_location'] + (!empty($formContents['holiday_label_required']) && $formContents['holiday_label_required'] == 1 ? 'required' : [])) !!}
                                            </div>

                                        </div>
                                    @endif

                                    @if (!isset($formContents['business_label_show_required']) || $formContents['business_label_show_required'] == 1)

                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="Business name and information (website ect) "
                                                       class="{{ !empty($formContents['business_label_required']) && $formContents['business_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['business_label'] ?? 'Business name and information (website ect)' !!}</strong></label>
                                                {!! Form::text('companyname', null, ['placeholder' => 'Business name','class' => 'form-control', 'id' => 'companyname']+(!empty($formContents['business_label_required']) && $formContents['business_label_required'] == 1 ? 'required' : [])) !!}
                                            </div>

                                        </div>
                                    @endif

                                </div>

                            @endif

                            @if (!isset($formContents['looking_label_show_required']) || $formContents['looking_label_show_required'] == 1)
                            <div class="row persnoal-info">{!! $formContents['looking_label'] ?? 'Looking for Boat' !!}

                                @if (!isset($formContents['newused_label_show_required']) || $formContents['newused_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Size"
                                               class="{{ !empty($formContents['newused_label_required']) && $formContents['newused_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['newused_label'] ?? 'New or Used Boat?' !!}
                                            </strong></label>

                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="New"
                                                   name="userornew[]" {{ in_array("New",json_decode(@$customer->userornew) ?? []) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="userornew">
                                                {!! $formContents['new_label'] ?? 'New' !!}
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="Used"
                                                   name="userornew[]" {{ in_array("Used",json_decode(@$customer->userornew) ?? []) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="userornew">
                                                {!! $formContents['used_label'] ?? 'Used' !!}
                                            </label>
                                        </div>

                                    </div>
                                </div>
                                @endif

                                @if (!isset($formContents['brand_label_show_required']) || $formContents['brand_label_show_required'] == 1)

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label
                                            for="brand_name"><strong>{!! $formContents['brand_label'] ?? 'Brand' !!}</strong></label>
                                        @foreach ($boats as $btype)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       value="{{ explode(" ",$btype->name)[0] }}"
                                                       name="brand_name[]" {{ in_array(explode(" ",$btype->name)[0],json_decode(@$customer->brand_name) ?? []) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="brand_name">
                                                    {{ explode(" ",$btype->name)[0] }}
                                                </label>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                                @endif


                                {{--<div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="model_name"><strong>Model</strong></label>


                                        <select name="model_name[]" id="model_name" class="select2" multiple="multiple"
                                                data-placeholder="Model"
                                                style="width: 100%;">
                                            @foreach ($models as $btype)
                                                <option value="{{ $btype }}"
                                                    {{ in_array($btype,json_decode(@$customer->model_name) ?? []) ? 'selected' : '' }}>{{ $btype }}
                                                </option>

                                            @endforeach
                                        </select>
                                    </div>
                                </div>--}}
                                @if (!isset($formContents['model_label_show_required']) || $formContents['model_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="model_name"
                                               class="{{ !empty($formContents['model_label_required']) && $formContents['model_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['model_label'] ?? 'Model' !!}</strong></label>

                                        <input type="text"
                                               placeholder="Model"
                                               class="form-control" id="model_name"
                                               name="model_name"
                                               value="<?php if(@$customer->model_name != "null"){ echo $customer->model_name; } ?>" {{ !empty($formContents['model_label_required']) && $formContents['model_label_required'] == 1 ? 'required' : '' }}/>
                                        {{-- <select name="model_name[]" id="model_name" class="select2"
                                                 data-placeholder="Model"
                                                 style="width: 100%;" multiple = "multiple">
                                             <option value=""></option>
                                             @foreach ($models as $btype)
                                                 <option value="{{ $btype }}"
                                                         {{ in_array($btype,json_decode(@$data[0]->model_name) ?? []) ? 'selected' : '' }}>{{ $btype }}
                                                 </option>

                                             @endforeach

                                         </select>--}}
                                    </div>
                                </div>
                                @endif

                                @if (!isset($formContents['size_label_show_required']) || $formContents['size_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Size"
                                               class="{{ !empty($formContents['size_label_required']) && $formContents['size_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['size_label'] ?? 'Size(ft)' !!}</strong></label>

                                        {!! Form::text('size', null, ['placeholder' => 'Size(ft)','class' => 'form-control', 'id' => 'size']+(!empty($formContents['size_label_required']) && $formContents['size_label_required'] == 1 ? 'required' : [])) !!}
                                    </div>

                                </div>
                                @endif

                                @if (!isset($formContents['engine_label_show_required']) || $formContents['engine_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Engine Preference"
                                               class="{{ !empty($formContents['engine_label_required']) && $formContents['engine_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['engine_label'] ?? 'Engine Preference' !!}</strong></label>

                                        {!! Form::text('engine_preference', null, ['placeholder' => 'Engine Preference','class' => 'form-control', 'id' => 'engine_preference']+(!empty($formContents['engine_label_required']) && $formContents['engine_label_required'] == 1 ? 'required' : [])) !!}
                                    </div>

                                </div>
                                @endif

                                @if (!isset($formContents['color_label_show_required']) || $formContents['color_label_show_required'] == 1)

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Colour"
                                               class="{{ !empty($formContents['color_label_required']) && $formContents['color_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['color_label'] ?? 'Colour' !!}</strong></label>

                                        {!! Form::text('colour', null, ['placeholder' => 'Colour','class' => 'form-control', 'id' => 'colour']+(!empty($formContents['color_label_required']) && $formContents['color_label_required'] == 1 ? 'required' : [])) !!}
                                    </div>

                                </div>
                                @endif

                                {{--<div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="use"><strong>Use (Wake/Ski/Surf)</strong></label>

                                        {!! Form::text('use', null, array('placeholder' => 'Use (Wake/Ski/Surf)','class' => 'form-control', 'id' => 'use')) !!}
                                    </div>

                                </div>--}}

                                @if (!isset($formContents['usage_label_show_required']) || $formContents['usage_label_show_required'] == 1)

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Use (Wake/Ski/Surf/Tube/Cruise/Foot/Knee)"
                                               class="{{ !empty($formContents['used_label_required']) && $formContents['used_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['usage_label'] ?? 'Usage' !!}</strong></label>

                                        @foreach ($usearray as $btype)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="{{$btype }}"
                                                       name="use[]" {{ in_array($btype,json_decode(@$customer->use) ?? []) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="brand_name">
                                                    {{$btype }}
                                                </label>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                                @endif

                                @if (!isset($formContents['passenger_label_show_required']) || $formContents['passenger_label_show_required'] == 1)

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label
                                            for="Passenger Number"><strong>{!! $formContents['passenger_label'] ?? 'Max Number of Passengers (between 9 and 20)' !!} </strong></label>
                                        &nbsp;&nbsp;<span style="color: red;"
                                                          id="rangeValue"> {{$customer->passenger_number}}</span>

                                        <input type="range" min="9" max="20"
                                               value="<?php if($customer->passenger_number > 0){ echo  $customer->passenger_number; } else { echo '9'; } ?>"
                                               class="form-control" id="passenger_number" name="passenger_number">

                                        {{--<input type="text"
                                               placeholder="Max Number of Passengers "
                                               class="form-control" id="passenger_number"
                                               name="passenger_number"
                                               value="{{$data[0]->passenger_number}}"/>--}}


                                    </div>
                                </div>
                                @endif
                                @if (!isset($formContents['negotiable_label_show_required']) || $formContents['negotiable_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Non Negotiables"
                                               class="{{ !empty($formContents['negotiable_label_required']) && $formContents['negotiable_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['negotiable_label'] ?? 'Non Negotiables (no carpet. heater, surf plates)' !!}</strong></label>

                                        {!! Form::text('non_negotiable', null, ['placeholder' => 'Non Negotiables (no carpet. heater, surf plates)','class' => 'form-control', 'id' => 'non_negotiable']+(!empty($formContents['negotiable_label_required']) && $formContents['negotiable_label_required'] == 1 ? 'required' : [])) !!}
                                    </div>

                                </div>

                                @endif

                                {{--<div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="budgetstart"><strong>Budget Range Start</strong></label>

                                        {!! Form::number('price_from', null, array('placeholder' => 'Budget Range Start','class' => 'form-control', 'id' => 'price_from')) !!}
                                    </div>

                                </div>

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="budgetend"><strong>Budget Range End</strong></label>

                                        {!! Form::number('price_to', null, array('placeholder' => 'Budget Range End','class' => 'form-control', 'id' => 'price_to')) !!}
                                    </div>

                                </div>--}}


                                @if (!isset($formContents['budget_label_show_required']) || $formContents['budget_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <label
                                        for="Pricefrom"><strong>{!! $formContents['budget_label'] ?? 'Budget Range Start' !!}</strong></label><br/>

                                    <div class="form-group inner">

                                        <div class="search-panel">
                                            <p><input type="hidden" id="price_range" name="price_range"
                                                      value="{{(int)($customer->price_from)}},{{(int)($customer->price_to)}}">
                                            </p>
                                        </div>

                                    </div>
                                </div>
                                @endif
                                {{--   <div class="col-sm-12">
                                       <div class="form-group">
                                           <label for="purchasetime"><strong>Purchase time frame</strong></label>

                                           {!! Form::select('purchase_time', $purchasetime,$customer->purchase_time, ['class' => 'form-control','id' => 'purchase_time']) !!}

                                       </div>
                                   </div>--}}
                                @if (!isset($formContents['ptf_label_show_required']) || $formContents['ptf_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Purchase time frame"
                                               class="{{ !empty($formContents['ptf_label_required']) && $formContents['ptf_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['ptf_label'] ?? 'Purchase time frame' !!}</strong></label>


                                        @foreach ($purchasetime as $btype)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="{{$btype }}"
                                                       name="purchase_time[]" {{ in_array($btype,json_decode(@$customer->purchase_time) ?? []) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="brand_name">
                                                    {{$btype }}
                                                </label>
                                            </div>
                                        @endforeach


                                    </div>
                                </div>
                                @endif

                                {{-- <div class="col-sm-12">
                                     <div class="form-group">
                                         <label for="Use (Wake/Ski/Surf/Tube/Cruise/Foot/Knee)"><strong>Usage</strong></label>

                                         @foreach ($usearray as $btype)
                                             <div class="form-check">
                                                 <input class="form-check-input" type="checkbox" value="{{$btype }}" name="use[]"  {{ in_array($btype,json_decode(@$customer->use) ?? []) ? 'checked' : '' }}>
                                                 <label class="form-check-label" for="brand_name">
                                                     {{$btype }}
                                                 </label>
                                             </div>
                                         @endforeach

                                     </div>
                                 </div>--}}


                                @if (!isset($formContents['boating_label_show_required']) || $formContents['boating_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Boating Location"
                                               class="{{ !empty($formContents['boating_label_required']) && $formContents['boating_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['boating_label'] ?? 'Boating Location' !!}</strong></label>

                                        <input type="text" placeholder="Boating Location"
                                               class="form-control" id="boat_location"
                                               name="boat_location"
                                               value="{{$customer->boat_location}}" {{ !empty($formContents['boating_label_required']) && $formContents['boating_label_required'] == 1 ? 'required' : '' }} />


                                    </div>
                                </div>

                                @endif
                                @if (!isset($formContents['waterway_label_show_required']) || $formContents['waterway_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Waterway Type (Lake/River/Harbor/Dam/Other)"
                                               class="{{ !empty($formContents['waterway_label_required']) && $formContents['waterway_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['waterway_label'] ?? 'Waterway Type' !!}</strong></label>

                                        @foreach ($waterway as $btype)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="{{$btype }}"
                                                       name="warranty_type[]" {{ in_array($btype,json_decode(@$customer->warranty_type) ?? []) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="brand_name">
                                                    {{$btype }}
                                                </label>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>

                                @endif

                                @if (!isset($formContents['water_label_show_required']) || $formContents['water_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label
                                            for="Water Type"><strong>{!! $formContents['water_label'] ?? 'Waterway Type' !!}</strong></label>

                                        @foreach ($watertype as $btype)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="{{$btype }}"
                                                       name="water_type[]" {{ in_array($btype,json_decode(@$customer->water_type) ?? []) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="brand_name">
                                                    {{$btype }}
                                                </label>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                                @endif


                                {{-- <div class="col-sm-12">
                                     <div class="form-group">
                                         <label for="Size"><strong>Size(ft)</strong></label>

                                         <input type="text" placeholder="Size" class="form-control" id="size"
                                                name="size"
                                                value="{{$customer->size}}"/>


                                     </div>
                                 </div>--}}
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Priceto"><strong>Next Approach Date</strong></label>

                                        <input placeholder="Next Approach Date" class="form-control"
                                               id="nextapproachdate" name="nextapproachdate" type="date"
                                               value="{{ $customer->nextapproachdate}}">

                                    </div>
                                </div>
                                @if (!isset($formContents['recommend_label_show_required']) || $formContents['recommend_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Priceto"
                                               class="{{ !empty($formContents['recommend_label_required']) && $formContents['recommend_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['recommend_label'] ?? 'Recommended Boat' !!}</strong></label>

                                        <input placeholder="Recommended Boat" class="form-control"
                                               id="recommendboat" name="recommendboat" type="text"
                                               value="{{$customer->recommendboat}}" {{ !empty($formContents['recommend_label_required']) && $formContents['recommend_label_required'] == 1 ? 'required' : '' }}>

                                    </div>
                                </div>
                                @endif

                            </div>
                            @endif


                            @if (!isset($formContents['current_label_show_required']) || $formContents['current_label_show_required'] == 1)
                            <div class="row persnoal-info">Current Boat

                                @if (!isset($formContents['currentboat_label_show_required']) || $formContents['currentboat_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Current Boat"
                                               class="{{ !empty($formContents['currentboat_label_required']) && $formContents['currentboat_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['currentboat_label'] ?? 'Current Boat' !!}</strong></label>

                                        {!! Form::text('current_boat', null, ['placeholder' => 'Current Boat','class' => 'form-control', 'id' => 'current_boat']+(!empty($formContents['currentboat_label_required']) && $formContents['currentboat_label_required'] == 1 ? 'required' : [])) !!}
                                    </div>

                                </div>
                                @endif

                                @if (!isset($formContents['owned_label_show_required']) || $formContents['owned_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Previously Owned boat "
                                               class="{{ !empty($formContents['owned_label_required']) && $formContents['owned_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['owned_label'] ?? 'Previously Owned boat' !!}</strong></label>

                                        {!! Form::text('previous_owned_boat', null, ['placeholder' => 'Previously Owned boat','class' => 'form-control', 'id' => 'previous_owned_boat']+(!empty($formContents['owned_label_required']) && $formContents['owned_label_required'] == 1 ? 'required' : [])) !!}
                                    </div>

                                </div>
                                @endif

                                @if (!isset($formContents['boatinghistory_label_show_required']) || $formContents['boatinghistory_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Boating History"
                                               class="{{ !empty($formContents['boatinghistory_label_required']) && $formContents['boatinghistory_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['boatinghistory_label'] ?? 'Boating History' !!}</strong></label>

                                        {!! Form::text('boating_history', null, ['placeholder' => 'Boating History (First time buyer, 2nd Wake Boat ect)','class' => 'form-control', 'id' => 'boating_history']+(!empty($formContents['boatinghistory_label_required']) && $formContents['boatinghistory_label_required'] == 1 ? 'required' : [])) !!}
                                    </div>

                                </div>
                                @endif

                                @if (!isset($formContents['currentboatvalue_label_show_required']) || $formContents['currentboatvalue_label_show_required'] == 1)
                                <div class="col-sm-12">

                                    <div class="form-group">
                                        <label
                                            for="email"><strong>{!! $formContents['currentboatvalue_label'] ?? 'Current Boat Value (between $10,000 to $300,000)' !!}</strong></label>
                                        &nbsp;&nbsp;<span style="color: red;" id="rangeValue2"></span>
                                        &nbsp;&nbsp;<span style="color: red;"
                                                          id="rangeValue2"> {{$customer->boatvalue}}</span>
                                        {{-- <input placeholder="Current Boat Value" class="form-control" id="boatvalue"
                                                name="boatvalue" type="text"
                                                value="{{$data[0]->boatvalue}}">--}}
                                        <input type="range" min="10000" max="300000"
                                               value="<?php if($customer->boatvalue > 0){ echo  $customer->boatvalue; } else { echo '9'; } ?>"
                                               class="form-control" id="boatvalue" name="boatvalue">
                                    </div>
                                </div>

                                <br/>
                                @endif

                                @if (!isset($formContents['selling_label_show_required']) || $formContents['selling_label_show_required'] == 1)
                                    <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Business name and information (website ect)  "
                                               class="{{ !empty($formContents['selling_label_required']) && $formContents['selling_label_required'] == 1 ? 'required' : '' }}"><strong>Selling
                                                to Buy New Boat</strong></label>

                                        <input type="radio" name="newbuyboat"
                                               value="Yes" {{ @$customer->newbuyboat == "Yes"  ? 'checked' : '' }}> Yes
                                        <input type="radio" name="newbuyboat"
                                               value="No" {{ @$customer->newbuyboat == "No"  ? 'checked' : '' }}> No

                                    </div>
                                </div>
                                @endif

                            </div>

                            @endif

                            @if (!isset($formContents['additional_comments_label_show_required']) || $formContents['additional_comments_label_show_required'] == 1)
                            <div class="row persnoal-info">Additional Comments

                                @if (!isset($formContents['demo_label_show_required']) || $formContents['demo_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Demo'd"
                                               class="{{ !empty($formContents['demo_label_required']) && $formContents['demo_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['demo_label'] ?? "Demo'd" !!}</strong></label>
                                        <input type="checkbox" placeholder="Demo'd" class="form-control" id="demo"
                                               name="demo"
                                               value="1"
                                               <?php if ($customer[ 'demo' ] == 1) echo "checked='checked'"; ?> style="width: 20px !important;" {{ !empty($formContents['demo_label_required']) && $formContents['demo_label_required'] == 1 ? 'required' : '' }} />
                                    </div>
                                </div>
                                @endif

                                @if (!isset($formContents['ps_label_show_required']) || $formContents['ps_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="Prospect Status"
                                               class="{{ !empty($formContents['ps_label_required']) && $formContents['ps_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['ps_label'] ?? 'Prospect Status' !!}</strong></label>

                                        {!! Form::select('prospect_status', $prospectstatus,$customer->prospect_status, ['class' => 'form-control','id' => 'prospect_status']) !!}

                                    </div>
                                </div>
                                @endif

                                @if (!isset($formContents['ad_label_show_required']) || $formContents['ad_label_show_required'] == 1)
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="comments"
                                               class="{{ !empty($formContents['ad_label_required']) && $formContents['ad_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['ad_label'] ?? 'Additional Comments' !!}</strong></label>

                                        <textarea placeholder="Additional Comments" class="form-control" id="comments"
                                                  name="comments" {{ !empty($formContents['ad_label_required']) && $formContents['ad_label_required'] == 1 ? 'required' : '' }}>{{$customer->comments}}</textarea>

                                    </div>
                                </div>
                                @endif

                                @if (!isset($formContents['dealer_label_show_required']) || $formContents['dealer_label_show_required'] == 1)

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="dealer"
                                               class="{{ !empty($formContents['dealer_label_required']) && $formContents['dealer_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['dealer_label'] ?? 'Dealer' !!}</strong></label>
                                        <select name="dealer" class="form-control"
                                                id="dealer" {{ !empty($formContents['dealer_label_required']) && $formContents['dealer_label_required'] == 1 ? 'required' : '' }}>
                                            <option value="">Select</option>

                                            @foreach ($dealers as $data)
                                                <option
                                                    value="{{$data['id']}}" {{ ($customer->dealer == $data['id']) ?'selected':'' }}>
                                                    {{$data['name']}}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>

                                @endif

                            </div>
                            @endif

                            <br>
                            <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                            <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close
                            </button>
                            <a class="btn red-btn" href="{{ route('prospect.index') }}">Cancel</a>
                            @can('crm-customer-transfer')
                                <input id="transfertocustomer" type="checkbox" data-toggle="toggle"
                                       data-off="Add to Customer" data-on="Transfering"
                                       data-offstyle="success" data-onstyle="danger" data-width="200" data-height="37"
                                       style="background: #46a546 !important;background-color: #46a546 !important;"
                                       class="">
                            @endcan
                            {!! Form::close() !!}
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

                                                <td class="created_from">

                                                    {{ \Carbon\Carbon::parse($option->created_at,'UTC')->timezone($userTz)->format('m/d/Y') }}
                                                </td>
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


                        <div
                            class="tab-pane fade  {{ !empty(old('tab')) && old('tab') == 'attachment-tab' ? 'show active' : '' }}"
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
                                        <td class="created_from">

                                            {{ \Carbon\Carbon::parse($option->created_at,'UTC')->timezone($userTz)->format('m/d/Y') }}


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
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/range.css') }}">
        <style>
            .theme-green .back-bar .selected-bar {
                border-radius: 2pxs;
                background-color: #2374FF !important;
                background-image: -moz-linear-gradient(top, #bdfade, #76fabc) !important;
                background-image: -webkit-gradient(linear, 0 0, 0 100%, from(#bdfade), to(#76fabc)) !important;
                background-image: -webkit-linear-gradient(top, #bdfade, #76fabc) !important;
                background-image: -o-linear-gradient(top, #bdfade, #76fabc) !important;
                background-image: linear-gradient(to bottom, #2374FF, #2374FF) !important;
                background-repeat: repeat-x;
                filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffbdfade', endColorstr='#ff76fabc', GradientType=0);
            }

            .form-group.inner {
                padding: 13px 0 !important;
            }

            @media only screen and (max-width: 500px) {
                .slider-container.theme-green {
                    width: 100% !important;
                }

                /*.selected-bar {
                    width:100% !important;
                }*/
                .scale ins {
                    position: relative !important;
                    left: -25px !important;
                }

                .pointer-label.low {
                    position: relative !important;
                    left: -25px !important;
                }

                label {
                    display: inline-block;
                    margin-bottom: 0.5rem;
                }
            }
        </style>
    @endpush


    @push('scripts')
        <script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/range.js') }}"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
        <script>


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


            /* $('#brand_name').select2({
                 multiple: true,
                 closeOnSelect: false,

             });*/
            /*$('#model_name').select2({
                multiple: true,
                closeOnSelect: false,

            });*/
            $(document).on('change', "#transfertocustomer", function () {


                var options = {
                    'backdrop': 'static'
                };

                $('#add-new-modal').modal(options)
                var isChecked = $("#transfertocustomer").is(":checked");


                console.log(isChecked);


            });
            $('#add-submit').on('click', function (event) {

                event.preventDefault();

                var dealer_id = $('#modal_dealer option:selected').val();


                if (dealer_id == "") {
                    $('input[name="modal_dealer"]').focus();
                    $("#new_error").text('Please Select a Dealer to Transfer');
                    return false
                }
                $.ajax({
                    url: "{{url('/Prospect/tranferto-customer')}}",
                    type: "POST",
                    data: {
                        dealer_id: dealer_id,
                        customer_id: {{$customer->id}},
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    success: function (res) {
                        window.location.href = "/prospect";

                    }
                });

            });
            $('#add-new-modal').on('hide.bs.modal', function () {
                location.reload(true);
            })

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


            $(document).ready(function () {


                $(function () {
                    $('#price_range').jRange({
                        from: 10000,
                        to: 300000,
                        step: 1,
                        format: '$%s ',
                        width: 400,
                        showLabels: true,
                        isRange: true
                    });
                });

                var slider = document.getElementById("passenger_number");
                var slider2 = document.getElementById("boatvalue");
                var output = document.getElementById("rangeValue");
                var output2 = document.getElementById("rangeValue2");
                output.innerHTML = slider.value; // Display the default slider value
                output2.innerHTML = slider2.value; // Display the default slider value

// Update the current slider value (each time you drag the slider handle)
                slider.oninput = function () {
                    output.innerHTML = this.value;
                }
                slider2.oninput = function () {
                    output2.innerHTML = this.value;
                }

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

            });


        </script>

        <script>
            function copyCurrentTabData() {
                const activeTab = document.querySelector('.tab-pane.active.show');
                if (!activeTab) {
                    alert('No active tab');
                    return;
                }

                let output = [];
                let processedGroups = new Set();

                activeTab.querySelectorAll('.form-group').forEach(group => {
                    const labelEl = group.querySelector('label');
                    if (!labelEl) return;

                    let label = labelEl.innerText.replace('*', '').trim();
                    let value = '';

                    // --- TEXT / TEXTAREA / DATE ---
                    const input = group.querySelector('input:not([type=checkbox]):not([type=radio]), textarea');
                    if (input && !isNullValue(input.value)) {
                        value = input.value.trim();
                    }

                    // --- SELECT (Dealer name fix here) ---
                    const select = group.querySelector('select');
                    if (select) {
                        if (select.multiple) {
                            const selected = Array.from(select.selectedOptions)
                                .map(o => o.text.trim())
                                .filter(v => !isNullValue(v));
                            if (selected.length) value = selected.join(', ');
                        } else if (select.selectedOptions.length) {
                            value = select.selectedOptions[0].text.trim();
                        }
                    }

                    // --- CHECKBOX GROUPS ---
                    const checkboxes = group.querySelectorAll('input[type=checkbox]');
                    if (checkboxes.length) {
                        const checked = Array.from(checkboxes)
                            .filter(cb => cb.checked)
                            .map(cb => {
                                const lbl = cb.closest('.form-check')?.querySelector('label');
                                return lbl ? lbl.innerText.trim() : cb.value;
                            });

                        if (checked.length) {
                            value = checked.join(', ');
                        }
                    }

                    // --- RADIO BUTTONS ---
                    const radios = group.querySelectorAll('input[type=radio]');
                    if (radios.length) {
                        const checkedRadio = Array.from(radios).find(r => r.checked);
                        if (checkedRadio) value = checkedRadio.value;
                    }

                    // --- RANGE SLIDERS ---
                    const range = group.querySelector('input[type=range]');
                    if (range && !isNullValue(range.value)) {
                        value = range.value;
                    }

                    // Prevent duplicates (checkbox groups)
                    if (processedGroups.has(label)) return;

                    if (!isNullValue(value)) {
                        processedGroups.add(label);
                        output.push(`${label}: ${value}`);
                    }
                });

                if (!output.length) {
                    alert('No valid data to copy');
                    return;
                }

                navigator.clipboard.writeText(output.join('\n'))
                    .then(() => alert('Copied current tab successfully'))
                    .catch(() => alert('Copy failed'));
            }

            function isNullValue(val) {
                if (val === null || val === undefined) return true;

                const v = val.toString().trim().toLowerCase();
                return v === '' || v === 'null' || v === 'undefined';
            }
        </script>

    @endpush


    <!-- Attachment Modal -->
    <div class="modal fade" id="add-new-modal" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
         aria-hidden="true">
        <form name="add_new_shipping" id="add_new_shipping">
            <div class="modal-dialog modal-lg" role="document">

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="edit-modal-label">Add Customer to Dealer</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body" id="attachment-body-content">

                        <div class="card text-white bg-dark mb-0">
                            <div class="card-body">
                                <span id="new_error" style="color: red;"></span>
                                <div class="form-group">
                                    <label for="dealer" class="required"><strong
                                            style="color: white">Dealer</strong></label>
                                    <select name="modal_dealer" class="form-control" id="modal_dealer" required>
                                        <option value="">Select</option>
                                        @foreach ($dealers as $data)
                                            <option
                                                value="{{$data['id']}}" {{ ($customer->dealer == $data['id']) ?'selected':'' }}>
                                                {{$data['name']}}
                                            </option>
                                        @endforeach


                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn green-btn" id="add-submit" data-dismiss="modal">Submit
                        </button>
                        <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                    </div>


                </div>


            </div>
        </form>
    </div>
    <!-- /Attachment Modal -->
@endsection
