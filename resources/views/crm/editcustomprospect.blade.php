@extends('layouts.app')
@section('title', 'Admin Edit Custom Prospect')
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
                                Edit Customer: {{$data[0]->email}}</a>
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
                        <li class="nav-item back">

                            <a type="button"
                                    class="btn green-btn"
                                    onclick="copyActiveTabForm()">
                                Copy All
                            </a>
                            <a class="btn green-btn"
                               href="{{ route('prospect.customprospect') }}">Leads</a>
                        </li>

                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            {!! Form::model($data, ['route' => ['prospect.updatecustomprospect', $data[0]->id], 'method'=>'POST']) !!}

                            @if (!isset($formContents['personal_information_label_show_required']) || $formContents['personal_information_label_show_required'] == 1)

                                <div
                                    class="row persnoal-info">{!! $formContents['personal_information_label'] ?? 'Personal Information:' !!}

                                    @if (!isset($formContents['firstname_label_show_required']) || $formContents['firstname_label_show_required'] == 1)
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="firstname"
                                                       class="{{ !empty($formContents['firstname_label_required']) && $formContents['firstname_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['firstname_label'] ?? 'First Name' !!}</strong></label>
                                                <input type="text" placeholder="First Name" class="form-control"
                                                       id="firstname"
                                                       {{ !empty($formContents['firstname_label_required']) && $formContents['firstname_label_required'] == 1 ? 'required' : '' }}
                                                       name="firstname"
                                                       value="{{$data[0]->firstname}}"/>
                                            </div>
                                        </div>
                                    @endif
                                    @if (!isset($formContents['lastname_label_show_required']) || $formContents['lastname_label_show_required'] == 1)
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="firstname"
                                                       class="{{ !empty($formContents['lastname_label_required']) && $formContents['lastname_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['lastname_label'] ?? 'Last Name' !!}</strong></label>
                                                <input type="text" placeholder="Last Name" class="form-control"
                                                       id="lastname"
                                                       {{ !empty($formContents['lastname_label_required']) && $formContents['lastname_label_required'] == 1 ? 'required' : '' }}
                                                       name="lastname"
                                                       value="{{$data[0]->lastname}}"/>
                                            </div>
                                        </div>
                                    @endif
                                    @if (!isset($formContents['phone_label_show_required']) || $formContents['phone_label_show_required'] == 1)
                                        <div class="col-sm-12">

                                            <div class="form-group">
                                                <label for="Phone Number"
                                                       class="{{ !empty($formContents['phone_label_required']) && $formContents['phone_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['phone_label'] ?? 'Phone Number' !!}</strong></label>
                                                <input type="text" class="form-control" id="cellphone"
                                                       placeholder="Phone Number"
                                                       name="cellphone"
                                                       value="{{$data[0]->cellphone}}" {{ !empty($formContents['phone_label_required']) && $formContents['phone_label_required'] == 1 ? 'required' : '' }} />
                                            </div>
                                        </div>
                                    @endif
                                    @if (!isset($formContents['email_label_show_required']) || $formContents['email_label_show_required'] == 1)
                                        <div class="col-sm-12">

                                            <div class="form-group">
                                                <label for="email"
                                                       class="{{ !empty($formContents['email_label_required']) && $formContents['email_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['email_label'] ?? 'Email' !!}</strong></label>
                                                <input placeholder="Email" class="form-control" id="email" name="email"
                                                       type="email"
                                                       value="{{$data[0]->email}}" {{ !empty($formContents['email_label_required']) && $formContents['email_label_required'] == 1 ? 'required' : '' }} />
                                            </div>
                                        </div>
                                    @endif

                                    @if (!isset($formContents['zip_label_show_required']) || $formContents['zip_label_show_required'] == 1)
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="inputZip"
                                                       class="{{ !empty($formContents['zip_label_required']) && $formContents['zip_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['zip_label'] ?? 'Postal code' !!}</strong></label>
                                                <input type="text" class="form-control" id="inputZip" name="zip"
                                                       value="{{$data[0]->zip}}"
                                                       placeholder="Zip" {{ !empty($formContents['zip_label_required']) && $formContents['zip_label_required'] == 1 ? 'required' : '' }} />
                                            </div>

                                        </div>
                                    @endif

                                    <br/>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-info" data-toggle="collapse"
                                                    data-target="#demo" style="background-color: #1a4d80;
    border-color: #1a4d80;">Additional Personal Details
                                            </button>
                                        </div>

                                        @if (!isset($formContents['city_label_show_required']) || $formContents['city_label_show_required'] == 1)
                                            <div id="demo" class="collapse">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="Location (Town)"
                                                               class="{{ !empty($formContents['city_label_required']) && $formContents['city_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['city_label'] ?? 'Location (Town)' !!}</strong></label>
                                                        <input type="text" placeholder="Location (Town)"
                                                               class="form-control" id="city" name="city"
                                                               value="{{$data[0]->city}}" {{ !empty($formContents['city_label_required']) && $formContents['city_label_required'] == 1 ? 'required' : '' }} />
                                                    </div>
                                                </div>
                                                @endif

                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label
                                                            for="Business name and information (website ect)  "><strong>Company
                                                                Name </strong></label>
                                                        <input type="text" placeholder="Company name"
                                                               class="form-control"
                                                               id="companyname"
                                                               name="companyname"
                                                               value="{{$data[0]->companyname}}"/>
                                                    </div>
                                                </div>

                                                @if (!isset($formContents['state_label_show_required']) || $formContents['state_label_show_required'] == 1)
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label for="state"
                                                                   class="{{ !empty($formContents['state_label_required']) && $formContents['state_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['state_label'] ?? 'State' !!}</strong></label>
                                                            <input type="text" placeholder="State" class="form-control"
                                                                   id="state"
                                                                   name="state"
                                                                   value="{{$data[0]->state}}" {{ !empty($formContents['state_label_required']) && $formContents['state_label_required'] == 1 ? 'required' : '' }} />
                                                        </div>
                                                    </div>
                                                @endif


                                            </div>
                                    </div>
                                </div>

                            @endif

                            @if (!isset($formContents['looking_label_show_required']) || $formContents['looking_label_show_required'] == 1)
                                <div
                                    class="row persnoal-info">{!! $formContents['looking_label'] ?? 'Looking for Boat' !!}

                                    @if (!isset($formContents['newused_label_show_required']) || $formContents['newused_label_show_required'] == 1)
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="Size"
                                                       class="{{ !empty($formContents['newused_label_required']) && $formContents['newused_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['newused_label'] ?? 'New or Used Boat?' !!}
                                                    </strong></label>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="New"
                                                           name="userornew[]" {{ in_array("New",json_decode(@$data[0]->userornew) ?? []) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="userornew">
                                                        {!! $formContents['new_label'] ?? 'New' !!}
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="Used"
                                                           name="userornew[]" {{ in_array("Used",json_decode(@$data[0]->userornew) ?? []) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="userornew">
                                                        {!! $formContents['used_label'] ?? 'Used' !!}
                                                    </label>
                                                </div>
                                                {{--<select name="userornew" id="userornew" class="select2" data-placeholder="Boat"
                                                        style="width: 100%;">
                                                    <option value=""></option>
                                                    <option value="New" {{ @$data[0]->userornew == "New"  ? 'selected' : '' }}>New
                                                    </option>

                                                    <option value="Used" {{ @$data[0]->userornew == "Used"  ? 'selected' : '' }}>Used
                                                    </option>

                                                </select>--}}


                                            </div>
                                        </div>
                                    @endif

                                    @php
                                        $rawBrand = @$data[0]->brand_name;

                                        // Try JSON decode
                                        $selectedBrands = json_decode($rawBrand, true);

                                        // If JSON decode fails (returns null or string), fix it
                                        if (!is_array($selectedBrands)) {
                                            // Convert comma-separated string into array
                                            $selectedBrands = array_filter(array_map('trim', explode(',', $rawBrand)));
                                        }
                                    @endphp

                                @if (!isset($formContents['brand_label_show_required']) || $formContents['brand_label_show_required'] == 1)



                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="brand_name">
                                                    <strong>{!! $formContents['brand_label'] ?? 'Brand' !!}</strong>
                                                </label>

                                                @foreach ($boats as $btype)
                                                    @php
                                                        $brand = explode(" ", @$btype->name)[0];
                                                    @endphp

                                                    <div class="form-check">
                                                        <input class="form-check-input"
                                                               type="checkbox"
                                                               value="{{ $brand }}"
                                                               name="brand_name[]"
                                                                {{ in_array($brand, $selectedBrands) ? 'checked' : '' }}>

                                                        <label class="form-check-label">
                                                            {{ $brand }}
                                                        </label>
                                                    </div>
                                                @endforeach

                                            </div>
                                        </div>
                                    @endif



                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-info" data-toggle="collapse" style="background-color: #1a4d80;
    border-color: #1a4d80;"
                                                    data-target="#demo3">Additional Boat Details
                                            </button>
                                        </div>


                                        <div id="demo3" class="collapse">

                                            @if (!isset($formContents['model_label_show_required']) || $formContents['model_label_show_required'] == 1)
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="model_name"
                                                               class="{{ !empty($formContents['model_label_required']) && $formContents['model_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['model_label'] ?? 'Model' !!}</strong></label>

                                                        <input type="text"
                                                               placeholder="Model"
                                                               class="form-control" id="model_name"
                                                               name="model_name"
                                                               value="{{@$data[0]->model_name}}" {{ !empty($formContents['model_label_required']) && $formContents['model_label_required'] == 1 ? 'required' : '' }} />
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

                                            @if (!isset($formContents['passenger_label_show_required']) || $formContents['passenger_label_show_required'] == 1)
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label
                                                            for="Passenger Number"><strong>{!! $formContents['passenger_label'] ?? 'Max Number of Passengers (between 9 and 20)' !!} </strong></label>
                                                        <span style="color: red;"
                                                              id="rangeValue"> {{$data[0]->passenger_number}}</span>

                                                        <input type="range" min="9" max="20"
                                                               value="<?php if($data[0]->passenger_number > 0){ echo  $data[0]->passenger_number; } else { echo '9'; } ?>"
                                                               class="form-control" id="passenger_number"
                                                               name="passenger_number">

                                                        {{--<input type="text"
                                                               placeholder="Max Number of Passengers "
                                                               class="form-control" id="passenger_number"
                                                               name="passenger_number"
                                                               value="{{$data[0]->passenger_number}}"/>--}}


                                                    </div>
                                                </div>
                                            @endif

                                            @if (!isset($formContents['usage_label_show_required']) || $formContents['usage_label_show_required'] == 1)
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="Use (Wake/Ski/Surf/Tube/Cruise/Foot/Knee)"
                                                               class="{{ !empty($formContents['used_label_required']) && $formContents['used_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['usage_label'] ?? 'Usage' !!}</strong></label>

                                                        @foreach ($usearray as $btype)
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                       value="{{$btype }}"
                                                                       name="use[]" {{ in_array($btype,json_decode(@$data[0]->use) ?? []) ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="brand_name">
                                                                    {{$btype }}
                                                                </label>
                                                            </div>
                                                        @endforeach

                                                    </div>
                                                </div>
                                            @endif
                                            @if (!isset($formContents['boating_label_show_required']) || $formContents['boating_label_show_required'] == 1)
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="Boating Location"
                                                               class="{{ !empty($formContents['boating_label_required']) && $formContents['boating_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['boating_label'] ?? 'Boating Location' !!}</strong></label>

                                                        <input type="text" placeholder="Boating Location"
                                                               class="form-control" id="boat_location"
                                                               name="boat_location"
                                                               value="{{$data[0]->boat_location}}" {{ !empty($formContents['boating_label_required']) && $formContents['boating_label_required'] == 1 ? 'required' : '' }} />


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
                                                                <input class="form-check-input" type="checkbox"
                                                                       value="{{$btype }}"
                                                                       name="warranty_type[]" {{ in_array($btype,json_decode(@$data[0]->warranty_type) ?? []) ? 'checked' : '' }}>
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
                                                                <input class="form-check-input" type="checkbox"
                                                                       value="{{$btype }}"
                                                                       name="water_type[]" {{ in_array($btype,json_decode(@$data[0]->water_type) ?? []) ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="brand_name">
                                                                    {{$btype }}
                                                                </label>
                                                            </div>
                                                        @endforeach

                                                    </div>
                                                </div>
                                            @endif


                                            @if (!isset($formContents['size_label_show_required']) || $formContents['size_label_show_required'] == 1)
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="Size"
                                                               class="{{ !empty($formContents['size_label_required']) && $formContents['size_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['size_label'] ?? 'Size(ft)' !!}</strong></label>

                                                        <input type="text" placeholder="Size" class="form-control"
                                                               id="size"
                                                               name="size"
                                                               value="{{$data[0]->size}}" {{ !empty($formContents['size_label_required']) && $formContents['size_label_required'] == 1 ? 'required' : '' }}/>


                                                    </div>
                                                </div>
                                            @endif
                                            @if (!isset($formContents['negotiable_label_show_required']) || $formContents['negotiable_label_show_required'] == 1)
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="Non Negotiables"
                                                               class="{{ !empty($formContents['negotiable_label_required']) && $formContents['negotiable_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['negotiable_label'] ?? 'Non Negotiables (no carpet. heater, surf plates)' !!}</strong></label>

                                                        <input type="text"
                                                               placeholder="Non Negotiables (no carpet. heater, surf plates)  "
                                                               class="form-control" id="non_negotiable"
                                                               name="non_negotiable"
                                                               value="{{$data[0]->non_negotiable}}" {{ !empty($formContents['negotiable_label_required']) && $formContents['negotiable_label_required'] == 1 ? 'required' : '' }} />


                                                    </div>
                                                </div>
                                            @endif
                                            @if (!isset($formContents['budget_label_show_required']) || $formContents['budget_label_show_required'] == 1)
                                                <div class="col-sm-12">
                                                    <label
                                                        for="Pricefrom"><strong>{!! $formContents['budget_label'] ?? 'Budget Range Start' !!}</strong></label><br/>

                                                    <div class="form-group inner">

                                                        <div class="search-panel">
                                                            <p><input type="hidden" id="price_range" name="price_range"
                                                                      value="{{(int)($data[0]->price_from)}},{{(int)($data[0]->price_to)}}">
                                                            </p>
                                                        </div>
                                                        {{--<label for="Pricefrom"><strong>Budget Range Start</strong></label>

                                                        <input placeholder="Price From" class="form-control" id="price_from"
                                                               name="price_from" type="number" value="{{$data[0]->price_from}}">

                                                    </div>
                                                </div>

                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="Priceto"><strong>Budget Range End</strong></label>

                                                        <input placeholder="Price To" class="form-control" id="price_to"
                                                               name="price_to" type="number" value="{{$data[0]->price_to}}">

                                                    </div>--}}
                                                    </div>
                                                </div>
                                            @endif
                                            @if (!isset($formContents['ptf_label_show_required']) || $formContents['ptf_label_show_required'] == 1)
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="Purchase time frame"
                                                               class="{{ !empty($formContents['ptf_label_required']) && $formContents['ptf_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['ptf_label'] ?? 'Purchase time frame' !!}</strong></label>

                                                        @foreach ($purchasetime as $btype)
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                       value="{{$btype }}"
                                                                       name="purchase_time[]" {{ in_array($btype,json_decode(@$data[0]->purchase_time) ?? []) ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="brand_name">
                                                                    {{$btype }}
                                                                </label>
                                                            </div>
                                                        @endforeach


                                                    </div>
                                                </div>
                                            @endif

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="Priceto"><strong>Next Approach Date</strong></label>

                                                    <input placeholder="Next Approach Date" class="form-control"
                                                           id="nextapproachdate" name="nextapproachdate" type="date"
                                                           value="{{ $data[0]->nextapproachdate}}">

                                                </div>
                                            </div>
                                            @if (!isset($formContents['recommend_label_show_required']) || $formContents['recommend_label_show_required'] == 1)
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="Priceto"
                                                               class="{{ !empty($formContents['recommend_label_required']) && $formContents['recommend_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['recommend_label'] ?? 'Recommended Boat' !!}</strong></label>

                                                        <input placeholder="Recommended Boat" class="form-control"
                                                               id="recommendboat" name="recommendboat" type="text"
                                                               value="{{$data[0]->recommendboat}}" {{ !empty($formContents['recommend_label_required']) && $formContents['recommend_label_required'] == 1 ? 'required' : '' }} />

                                                    </div>
                                                </div>
                                            @endif


                                        </div>
                                    </div>


                                </div>
                            @endif
                            @if (!isset($formContents['current_label_show_required']) || $formContents['current_label_show_required'] == 1)
                                <div class="row persnoal-info">

                                    @if (!isset($formContents['currentboat_label_show_required']) || $formContents['currentboat_label_show_required'] == 1)
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <button type="button" class="btn btn-info" data-toggle="collapse" style="background-color: #1a4d80;
    border-color: #1a4d80;"
                                                        data-target="#demo2"> {!! $formContents['currentboat_label'] ?? 'Current Boat' !!}
                                                </button>
                                            </div>
                                        </div>
                                    @endif


                                    <div id="demo2" class="collapse">
                                        @if (!isset($formContents['brand_label_show_required']) || $formContents['brand_label_show_required'] == 1)
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label
                                                        for="brand_name"><strong>{!! $formContents['brand_label'] ?? 'Brand' !!}</strong></label>
                                                    <input type="text" placeholder="Brand" class="form-control"
                                                           id="oldbrand"
                                                           name="oldbrand"
                                                           value="{{$data[0]->oldbrand}}"/>
                                                </div>
                                            </div>
                                        @endif
                                        @if (!isset($formContents['model_label_show_required']) || $formContents['model_label_show_required'] == 1)
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="model_name"
                                                           class="{{ !empty($formContents['model_label_required']) && $formContents['model_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['model_label'] ?? 'Model' !!}</strong></label>

                                                    <input type="text" placeholder="Model" class="form-control"
                                                           id="oldmodel"
                                                           name="oldmodel"
                                                           value="{{$data[0]->oldmodel}}" {{ !empty($formContents['model_label_required']) && $formContents['model_label_required'] == 1 ? 'required' : '' }} />
                                                </div>
                                            </div>
                                        @endif

                                        @if (!isset($formContents['color_label_show_required']) || $formContents['color_label_show_required'] == 1)

                                            <div class="col-sm-12">

                                                <div class="form-group">
                                                    <label for="Colour"
                                                           class="{{ !empty($formContents['color_label_required']) && $formContents['color_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['color_label'] ?? 'Colour' !!}</strong></label>
                                                    <input type="text" class="form-control" id="oldcolor"
                                                           placeholder="Colour"
                                                           name="oldcolor"
                                                           value="{{$data[0]->oldcolor}}" {{ !empty($formContents['color_label_required']) && $formContents['color_label_required'] == 1 ? 'required' : '' }} />
                                                </div>
                                            </div>
                                        @endif


                                        @if (!isset($formContents['currentboatvalue_label_show_required']) || $formContents['currentboatvalue_label_show_required'] == 1)
                                            <div class="col-sm-12">

                                                <div class="form-group">
                                                    <label
                                                        for="email"><strong>{!! $formContents['currentboatvalue_label'] ?? 'Current Boat Value (between $10,000 to $300,000)' !!}</strong></label>
                                                    &nbsp;&nbsp;<span style="color: red;"
                                                                      id="rangeValue2"> {{$data[0]->boatvalue}}</span>
                                                    {{-- <input placeholder="Current Boat Value" class="form-control" id="boatvalue"
                                                            name="boatvalue" type="text"
                                                            value="{{$data[0]->boatvalue}}">--}}
                                                    <input type="range" min="10000" max="300000"
                                                           value="<?php if($data[0]->boatvalue > 0){ echo  $data[0]->boatvalue; } else { echo '9'; } ?>"
                                                           class="form-control" id="boatvalue" name="boatvalue">
                                                </div>
                                            </div>


                                            <!--                                    <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label for="Location (Town)"><strong>Location (Town)</strong></label>
                                                                                        <input type="text" placeholder="Location (Town)" class="form-control" id="city" name="city"
                                                                                               value=""/>
                                                                                    </div>
                                                                                </div>-->
                                            <br/>

                                        @endif

                                        @if (!isset($formContents['selling_label_show_required']) || $formContents['selling_label_show_required'] == 1)
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="Business name and information (website ect)  "><strong>Selling
                                                            to Buy New Boat</strong></label>

                                                    <input type="radio" name="newbuyboat"
                                                           value="Yes" {{ @$data[0]->newbuyboat == "Yes"  ? 'checked' : '' }}>
                                                    Yes
                                                    <input type="radio" name="newbuyboat"
                                                           value="No" {{ @$data[0]->newbuyboat == "No"  ? 'checked' : '' }}>
                                                    No

                                                </div>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                        @endif
                            @if (!isset($formContents['additional_comments_label_show_required']) || $formContents['additional_comments_label_show_required'] == 1)
                                <div class="row persnoal-info">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-info" data-toggle="collapse" style="background-color: #1a4d80;
    border-color: #1a4d80;"
                                                    data-target="#demo4">Additional Comments
                                            </button>
                                        </div>
                                    </div>
                                    <br>


                                    <div id="demo4" class="collapse col-sm-12">

                                        @if (!isset($formContents['ad_label_show_required']) || $formContents['ad_label_show_required'] == 1)
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="comments"
                                                           class="{{ !empty($formContents['ad_label_required']) && $formContents['ad_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['ad_label'] ?? 'Additional Comments' !!}</strong></label>

                                                    <textarea placeholder="Additional Comments" class="form-control"
                                                              id="comments"
                                                              name="comments" {{ !empty($formContents['ad_label_required']) && $formContents['ad_label_required'] == 1 ? 'required' : '' }}>{{$data[0]->comments}}</textarea>

                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <br>
                        <button name="redirect" type="submit" class="btn green-btn" value="off" id="boats">Update
                        </button>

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
            function deleteNotesRow(_this) {

                var conf = confirm("Are you sure You want to delete this item");

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var note_id = row.children(".result_id").text();

                    var customer_id = {{$data[0]->id}};


                    $(_this).closest('tr').remove();

                    let rowCount = $('#notes-table tr').length;
                    if (rowCount > 1) {
                        $('#btn-show').css('display', 'block');
                    } else {
                        $('#btn-show').css('display', 'none');
                    }

                    $.ajax({
                        url: '/customcustomernotes/delete-notes',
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
                        url: '/customcustomernotes/add-new-note',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'note_desc': note_desc,
                            'customer_id': {{$data[0]->id}},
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

                        }
                    });

                });

            });
            /*$('#status').select2();

            $('#boat_type').select2();
            $('#brand_name').select2();
            $('#model_name').select2();
            $('#alt_contact_type').select2();
            $('#use').select2();
            $('#newbuyboat').select2();
            $('#warranty_type').select2();
            $('#water_type').select2();
            $('#userornew').select2();
            $('#purchase_time').select2();*/


        </script>

        <script>
            function copyActiveTabForm() {

                const activeTab = document.querySelector('.tab-pane.active.show');
                if (!activeTab) {
                    alert('No active tab found');
                    return;
                }

                let output = [];
                let processedLabels = new Set();

                activeTab.querySelectorAll('.form-group').forEach(group => {

                    const labelEl = group.querySelector('label');
                    if (!labelEl) return;

                    let label = labelEl.innerText.replace('*', '').trim();
                    let value = '';

                    /* ---------- TEXT / EMAIL / DATE / TEXTAREA / HIDDEN ---------- */
                    const input = group.querySelector(
                        'input:not([type=checkbox]):not([type=radio]):not([type=range]), textarea'
                    );
                    if (input && !isNullValue(input.value)) {
                        value = input.value.trim();
                    }

                    /* ---------- SELECT (single & multi) ---------- */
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

                    /* ---------- CHECKBOX GROUPS ---------- */
                    const checkboxes = group.querySelectorAll('input[type=checkbox]');
                    if (checkboxes.length) {
                        const checked = Array.from(checkboxes)
                            .filter(cb => cb.checked)
                            .map(cb => {
                                const lbl = cb.closest('.form-check')?.querySelector('label');
                                return lbl ? lbl.innerText.trim() : cb.value;
                            });
                        if (checked.length) value = checked.join(', ');
                    }

                    /* ---------- RADIO BUTTONS ---------- */
                    const radios = group.querySelectorAll('input[type=radio]');
                    if (radios.length) {
                        const checked = Array.from(radios).find(r => r.checked);
                        if (checked) value = checked.value;
                    }

                    /* ---------- RANGE SLIDERS ---------- */
                    const range = group.querySelector('input[type=range]');
                    if (range && !isNullValue(range.value)) {
                        value = range.value;
                    }

                    /* ---------- PREVENT DUPLICATES ---------- */
                    if (processedLabels.has(label)) return;

                    if (!isNullValue(value)) {
                        processedLabels.add(label);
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
                if (val === null || val === undefined) return true;

                const v = val.toString().trim().toLowerCase();
                return v === '' || v === 'null' || v === 'undefined';
            }
        </script>


    @endpush

@endsection
