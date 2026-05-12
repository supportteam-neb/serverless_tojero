@extends('layouts.app')
@section('title', 'Admin Create Prospect')
@section('content')
    <style>
        .required:after {
            content: " *";
            color: red;
        }

        .row.persnoal-info {
            border: 2px solid #ccc !important;
            padding: 10px;
            margin-bottom: 20px;
        }
    </style>
    <div class="container">
        <div class="justify-content-center">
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
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header custom-admin">Admin Create Prospect
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('prospect.index') }}">Prospects</a>
                </span>
                </div>

                <div class="card-body">
                    {!! Form::open(array('route' => 'prospect.store','method'=>'POST')) !!}


                    @if (!isset($formContents['personal_information_label_show_required']) || $formContents['personal_information_label_show_required'] == 1)

                    <div class="row persnoal-info">{!! $formContents['personal_information_label'] ?? 'Personal Information:' !!}

                        @if (!isset($formContents['firstname_label_show_required']) || $formContents['firstname_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Name" class="{{ !empty($formContents['firstname_label_required']) && $formContents['firstname_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['firstname_label'] ?? 'First Name:' !!}</strong></label>
                                <input type="text" placeholder="{!! $formContents['firstname_label'] ?? 'First Name:' !!}" class="form-control" id="firstname" {{ !empty($formContents['firstname_label_required']) && $formContents['firstname_label_required'] == 1 ? 'required' : '' }}
                                       name="firstname"
                                       value="{{ old('firstname') }}"/>
                            </div>
                        </div>
                        @endif
                        @if (!isset($formContents['lastname_label_show_required']) || $formContents['lastname_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Name" class="{{ !empty($formContents['lastname_label_required']) && $formContents['lastname_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['lastname_label'] ?? 'Last Name:' !!}</strong></label>
                                <input type="text" placeholder="{!! $formContents['lastname_label'] ?? 'Last Name:' !!}" class="form-control" id="lastname" {{ !empty($formContents['lastname_label_required']) && $formContents['lastname_label_required'] == 1 ? 'required' : '' }}
                                       name="lastname"
                                       value="{{ old('lastname') }}"/>
                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['phone_label_show_required']) || $formContents['phone_label_show_required'] == 1)

                        <div class="col-sm-12">

                            <div class="form-group">
                                <label for="Phone Number" class="{{ !empty($formContents['phone_label_required']) && $formContents['phone_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['phone_label'] ?? 'Phone Number' !!}</strong></label>
                                <input type="text" class="form-control" id="cellphone" placeholder="{!! $formContents['phone_label'] ?? 'Phone Number' !!}"
                                       name="cellphone"
                                       value="{{ old('cellphone') }}" {{ !empty($formContents['phone_label_required']) && $formContents['phone_label_required'] == 1 ? 'required' : '' }} />
                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['email_label_show_required']) || $formContents['email_label_show_required'] == 1)
                        <div class="col-sm-12">

                            <div class="form-group">
                                <label for="email" class="{{ !empty($formContents['email_label_required']) && $formContents['email_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['email_label'] ?? 'Email' !!}</strong></label>
                                <input placeholder="{!! $formContents['email_label'] ?? 'Email' !!}" class="form-control" id="email" name="email" type="text"
                                       value="{{ old('email') }}" {{ !empty($formContents['email_label_required']) && $formContents['email_label_required'] == 1 ? 'required' : '' }} />
                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['city_label_show_required']) || $formContents['city_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Location (Town)" class="{{ !empty($formContents['city_label_required']) && $formContents['city_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['city_label'] ?? 'Location (Town)' !!}</strong></label>
                                <input type="text" placeholder="{!! $formContents['city_label'] ?? 'Location (Town)' !!}" class="form-control" id="city" name="city"
                                       value="" {{ !empty($formContents['city_label_required']) && $formContents['city_label_required'] == 1 ? 'required' : '' }} />
                            </div>
                        </div>
                        @endif
                        @if (!isset($formContents['state_label_show_required']) || $formContents['state_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="state" class="{{ !empty($formContents['state_label_required']) && $formContents['state_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['state_label'] ?? 'State' !!}</strong></label>
                                <input type="text" placeholder="{!! $formContents['state_label'] ?? 'State' !!}" class="form-control" id="state" name="state"
                                       value="" {{ !empty($formContents['state_label_required']) && $formContents['state_label_required'] == 1 ? 'required' : '' }} />
                            </div>
                        </div>
                        @endif
                        @if (!isset($formContents['zip_label_show_required']) || $formContents['zip_label_show_required'] == 1)


                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="inputZip" class="{{ !empty($formContents['zip_label_required']) && $formContents['zip_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['zip_label'] ?? 'Postal code' !!}</strong></label>
                                <input type="text" class="form-control" id="inputZip" name="zip"
                                       value="{{ old('zip') }}"
                                       placeholder="{!! $formContents['zip_label'] ?? 'Zip' !!}" {{ !empty($formContents['zip_label_required']) && $formContents['zip_label_required'] == 1 ? 'required' : '' }} />
                            </div>

                        </div>
                        @endif
                        @if (!isset($formContents['partner_label_show_required']) || $formContents['partner_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Partner Name" class="{{ !empty($formContents['partner_label_required']) && $formContents['partner_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['partner_label'] ?? 'Partner Name' !!}</strong></label>
                                <input type="text" placeholder="{!! $formContents['partner_label'] ?? 'Partner Name' !!}" class="form-control"
                                       id="alt_firstname" name="alt_firstname"
                                       value="{{ old('alt_firstname') }}" {{ !empty($formContents['partner_label_required']) && $formContents['partner_label_required'] == 1 ? 'required' : '' }} />
                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['kids_label_show_required']) || $formContents['kids_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Kids" class="{{ !empty($formContents['kids_label_required']) && $formContents['kids_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['kids_label'] ?? 'Kids' !!}</strong></label>

                                <input type="text" placeholder="{!! $formContents['kids_label'] ?? 'Kids' !!}" class="form-control" id="kids"
                                       name="kids"
                                       value="{{ old('kids') }}" {{ !empty($formContents['kids_label_required']) && $formContents['kids_label_required'] == 1 ? 'required' : '' }} />


                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['animal_label_show_required']) || $formContents['animal_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Animals" class="{{ !empty($formContents['animal_label_required']) && $formContents['animal_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['animal_label'] ?? 'Animals' !!}</strong></label>

                                <input type="text" placeholder="{!! $formContents['animal_label'] ?? 'Animals' !!}" class="form-control" id="animals"
                                       name="animals"
                                       value="{{ old('animals') }}" {{ !empty($formContents['animal_label_required']) && $formContents['animal_label_required'] == 1 ? 'required' : '' }} />


                            </div>
                        </div>
                        @endif
                        @if (!isset($formContents['holiday_label_show_required']) || $formContents['holiday_label_show_required'] == 1)

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Holiday Location" class="{{ !empty($formContents['holiday_label_required']) && $formContents['holiday_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['holiday_label'] ?? 'Holiday Location' !!}</strong></label>

                                <input type="text" placeholder="{!! $formContents['holiday_label'] ?? 'Holiday Location' !!}" class="form-control"
                                       id="holiday_location"
                                       name="holiday_location"
                                       value="{{ old('holiday_location') }}" {{ !empty($formContents['holiday_label_required']) && $formContents['holiday_label_required'] == 1 ? 'required' : '' }} />


                            </div>
                        </div>
                        @endif
                        @if (!isset($formContents['business_label_show_required']) || $formContents['business_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Business name and information (website ect) " class="{{ !empty($formContents['business_label_required']) && $formContents['business_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['business_label'] ?? 'Business name and information (website ect)' !!}</strong></label>
                                <input type="text" placeholder="{!! $formContents['business_label'] ?? 'Business name' !!}" class="form-control" id="companyname"
                                       name="companyname"
                                       value="{{ old('companyname') }}" {{ !empty($formContents['business_label_required']) && $formContents['business_label_required'] == 1 ? 'required' : '' }} />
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
                                <label for="Size" class="{{ !empty($formContents['newused_label_required']) && $formContents['newused_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['newused_label'] ?? 'New or Used Boat?' !!}
                                    </strong></label>

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="New" name="userornew[]" id="usage" {{ !empty($formContents['newused_label_required']) && $formContents['newused_label_required'] == 1 ? 'required' : '' }}>
                                    <label class="form-check-label" for="userornew">
                                        {!! $formContents['new_label'] ?? 'New' !!}
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Used" name="userornew[]" id="usage" {{ !empty($formContents['newused_label_required']) && $formContents['newused_label_required'] == 1 ? 'required' : '' }}>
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
                                <label for="brand_name"><strong>{!! $formContents['brand_label'] ?? 'Brand' !!}</strong></label>

                               {{-- <select name="brand_name[]" id="brand_name" class="select2" multiple="multiple" data-placeholder="Brand"
                                        style="width: 100%;">--}}
                                    @foreach ($boats as $btype)
                                     {{--   <option value="{{ explode(" ",$btype->name)[0] }}">{{ explode(" ",$btype->name)[0] }}
                                        </option>--}}

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="{{ explode(" ",$btype->name)[0] }}" name="brand_name[]" >
                                        <label class="form-check-label" for="brand_name">
                                            {{ explode(" ",$btype->name)[0] }}
                                        </label>
                                    </div>

                                    @endforeach
                            {{--    </select>--}}
                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['model_label_show_required']) || $formContents['model_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="model_name" class="{{ !empty($formContents['model_label_required']) && $formContents['model_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['model_label'] ?? 'Model' !!}</strong></label>

                                <input type="text"
                                       placeholder="{!! $formContents['model_label'] ?? 'Model' !!}"
                                       class="form-control" id="model_name"
                                       name="model_name"
                                       value="" {{ !empty($formContents['model_label_required']) && $formContents['model_label_required'] == 1 ? 'required' : '' }} />
                                {{--<select name="model_name[]" id="model_name" class="select2" multiple="multiple" data-placeholder="Model"
                                        style="width: 100%;">
                                    @foreach ($models as $btype)
                                        <option value="{{ $btype }}">{{ $btype }}
                                        </option>

                                    @endforeach
                                </select>--}}
                            </div>
                        </div>
                        @endif


                        @if (!isset($formContents['size_label_show_required']) || $formContents['size_label_show_required'] == 1)

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Size" class="{{ !empty($formContents['size_label_required']) && $formContents['size_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['size_label'] ?? 'Size(ft)' !!}</strong></label>

                                <input type="text" placeholder="{!! $formContents['size_label'] ?? 'Size' !!}" class="form-control" id="size"
                                       name="size"
                                       value="{{ old('size') }}" {{ !empty($formContents['size_label_required']) && $formContents['size_label_required'] == 1 ? 'required' : '' }} />


                            </div>
                        </div>
                        @endif


                        @if (!isset($formContents['engine_label_show_required']) || $formContents['engine_label_show_required'] == 1)


                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Engine Preference" class="{{ !empty($formContents['engine_label_required']) && $formContents['engine_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['engine_label'] ?? 'Engine Preference' !!}</strong></label>

                                <input type="text" placeholder="{!! $formContents['engine_label'] ?? 'Engine Preference' !!}" class="form-control"
                                       id="engine_preference"
                                       name="engine_preference"
                                       value="{{ old('engine_preference') }}" {{ !empty($formContents['engine_label_required']) && $formContents['engine_label_required'] == 1 ? 'required' : '' }} />


                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['color_label_show_required']) || $formContents['color_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Colour" class="{{ !empty($formContents['color_label_required']) && $formContents['color_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['color_label'] ?? 'Colour' !!}</strong></label>

                                <input type="text" placeholder="{!! $formContents['color_label'] ?? 'Colour' !!}" class="form-control" id="colour"
                                       name="colour"
                                       value="{{ old('colour') }}" {{ !empty($formContents['color_label_required']) && $formContents['color_label_required'] == 1 ? 'required' : '' }} />


                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['usage_label_show_required']) || $formContents['usage_label_show_required'] == 1)

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Use (Wake/Ski/Surf/Tube/Cruise/Foot/Knee)" class="{{ !empty($formContents['used_label_required']) && $formContents['used_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['usage_label'] ?? 'Usage' !!}</strong></label>

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Wake" name="use[]">
                                    <label class="form-check-label" for="brand_name">
                                        {!! $formContents['wake_label'] ?? 'Wake' !!}
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Ski" name="use[]">
                                    <label class="form-check-label" for="brand_name">
                                        {!! $formContents['ski_label'] ?? 'Ski' !!}
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Surf" name="use[]">
                                    <label class="form-check-label" for="brand_name">
                                        {!! $formContents['surf_label'] ?? 'Surf' !!}
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Tube" name="use[]">
                                    <label class="form-check-label" for="brand_name">
                                        {!! $formContents['tube_label'] ?? 'Tube' !!}
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Cruise" name="use[]">
                                    <label class="form-check-label" for="brand_name">
                                        {!! $formContents['cruise_label'] ?? 'Cruise' !!}
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Foot" name="use[]">
                                    <label class="form-check-label" for="brand_name">
                                        {!! $formContents['foot_label'] ?? 'Foot' !!}
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Knee" name="use[]">
                                    <label class="form-check-label" for="brand_name">
                                        {!! $formContents['knee_label'] ?? 'Knee' !!}
                                    </label>
                                </div>

                            </div>
                        </div>

                        @endif
                        @if (!isset($formContents['passenger_label_show_required']) || $formContents['passenger_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Passenger Number"><strong>{!! $formContents['passenger_label'] ?? 'Max Number of Passengers (between 9 and 20)' !!} </strong></label> &nbsp;&nbsp;<span style="color: red;" id="rangeValue"> 9</span>

                                <input type="range" min="9" max="20" value="9" class="form-control" id="passenger_number"        name="passenger_number">
                                <!--                                            <input type="text"
                                                                                   placeholder="Max Number of Passengers "
                                                                                   class="form-control" id="passenger_number"
                                                                                   name="passenger_number"
                                                                                   value=""/>-->


                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['negotiable_label_show_required']) || $formContents['negotiable_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Non Negotiables" class="{{ !empty($formContents['negotiable_label_required']) && $formContents['negotiable_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['negotiable_label'] ?? 'Non Negotiables (no carpet. heater, surf plates)' !!}</strong></label>

                                <input type="text" placeholder="{!! $formContents['negotiable_label'] ?? 'Non Negotiables (no carpet. heater, surf plates)' !!}"
                                       class="form-control" id="non_negotiable"
                                       name="non_negotiable"
                                       value="{{ old('non_negotiable') }}" {{ !empty($formContents['negotiable_label_required']) && $formContents['negotiable_label_required'] == 1 ? 'required' : '' }} />


                            </div>
                        </div>

                        @endif
                        {{--<div class="col-sm-12">
                            <div class="form-group">
                                <label for="Pricefrom" ><strong>Budget Range Start</strong></label>

                                {!! Form::number('price_from', null, array('placeholder' => 'Price From','class' => 'form-control', 'id' => 'price_from')) !!}

                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Priceto"><strong>Budget Range End</strong></label>

                                {!! Form::number('price_to', null, array('placeholder' => 'Price To','class' => 'form-control', 'id' => 'price_to')) !!}

                            </div>
                        </div>--}}
                        @if (!isset($formContents['budget_label_show_required']) || $formContents['budget_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <label for="Pricefrom"><strong>{!! $formContents['budget_label'] ?? 'Budget Range Start' !!}</strong></label><br />

                            <div class="form-group inner">

                                <div class="search-panel">
                                    <p><input type="hidden" id="price_range" name="price_range"
                                              value="10000,300000">
                                    </p>
                                </div>
                                <!--                                            <label for="Pricefrom"><strong>Budget Range Start</strong></label>

                                                                            <input placeholder="Price From" class="form-control" id="price_from"
                                                                                   name="price_from" type="number">-->

                            </div>
                        </div>
                        @endif

                        {{--<div class="col-sm-12">
                            <div class="form-group">
                                <label for="Purchase time frame"><strong>Purchase time frame</strong></label>

                                {!! Form::select('purchase_time', $purchasetime, null, ['class' => 'form-control','id' => 'purchase_time']) !!}

                            </div>
                        </div>--}}

                        @if (!isset($formContents['ptf_label_show_required']) || $formContents['ptf_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Purchase time frame" class="{{ !empty($formContents['ptf_label_required']) && $formContents['ptf_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['ptf_label'] ?? 'Purchase time frame' !!}</strong></label>

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           value="As soon as possible" name="purchase_time[]">
                                    <label class="form-check-label" for="brand_name">
                                        As soon as possible
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1-3 months"
                                           name="purchase_time[]">
                                    <label class="form-check-label" for="brand_name">
                                        1-3 months
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="3 - 6 months"
                                           name="purchase_time[]">
                                    <label class="form-check-label" for="brand_name">
                                        3 - 6 months
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="6 -12 months"
                                           name="purchase_time[]">
                                    <label class="form-check-label" for="brand_name">
                                        6 -12 months
                                    </label>
                                </div>


                            </div>
                        </div>

                        @endif
                        @if (!isset($formContents['boating_label_show_required']) || $formContents['boating_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Boating Location" class="{{ !empty($formContents['boating_label_required']) && $formContents['boating_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['boating_label'] ?? 'Boating Location' !!}</strong></label>

                                <input type="text" placeholder="{!! $formContents['boating_label'] ?? 'Boating Location' !!}"
                                       class="form-control" id="boat_location"
                                       name="boat_location"
                                       value="" {{ !empty($formContents['boating_label_required']) && $formContents['boating_label_required'] == 1 ? 'required' : '' }} />


                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['waterway_label_show_required']) || $formContents['waterway_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Waterway Type (Lake/River/Harbor/Dam/Other)" class="{{ !empty($formContents['waterway_label_required']) && $formContents['waterway_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['waterway_label'] ?? 'Waterway Type' !!}</strong></label>

                                @foreach ($waterway as $btype)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="{{$btype }}" name="warranty_type[]" >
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
                                <label for="Water Type"><strong>{!! $formContents['water_label'] ?? 'Waterway Type' !!}</strong></label>

                                @foreach ($watertype as $btype)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="{{$btype }}" name="water_type[]" >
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
                                       value=""/>


                            </div>
                        </div>--}}

                        @if (!isset($formContents['recommend_label_show_required']) || $formContents['recommend_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Priceto" class="{{ !empty($formContents['recommend_label_required']) && $formContents['recommend_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['recommend_label'] ?? 'Recommended Boat' !!}</strong></label>

                                <input placeholder="{!! $formContents['recommend_label'] ?? 'Recommended Boat' !!}" class="form-control"
                                       id="recommendboat" name="recommendboat" type="text" value="" {{ !empty($formContents['recommend_label_required']) && $formContents['recommend_label_required'] == 1 ? 'required' : '' }} >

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
                                <label for="Current Boat" class="{{ !empty($formContents['currentboat_label_required']) && $formContents['currentboat_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['currentboat_label'] ?? 'Current Boat' !!}</strong></label>

                                <input type="text" placeholder="{!! $formContents['currentboat_label'] ?? 'Current Boat' !!}" class="form-control" id="current_boat"

                                       name="current_boat"
                                       value="{{ old('current_boat') }}" {{ !empty($formContents['currentboat_label_required']) && $formContents['currentboat_label_required'] == 1 ? 'required' : '' }} />


                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['owned_label_show_required']) || $formContents['owned_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Previously Owned boat " class="{{ !empty($formContents['owned_label_required']) && $formContents['owned_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['owned_label'] ?? 'Previously Owned boat' !!}</strong></label>

                                <input type="text" placeholder="{!! $formContents['owned_label'] ?? 'Previously Owned boat' !!}" class="form-control"
                                       id="previous_owned_boat"
                                       name="previous_owned_boat"
                                       value="{{ old('previous_owned_boat') }}" {{ !empty($formContents['owned_label_required']) && $formContents['owned_label_required'] == 1 ? 'required' : '' }} />


                            </div>
                        </div>
                        @endif
                        @if (!isset($formContents['boatinghistory_label_show_required']) || $formContents['boatinghistory_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Boating History" class="{{ !empty($formContents['boatinghistory_label_required']) && $formContents['boatinghistory_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['boatinghistory_label'] ?? 'Boating History' !!}</strong></label>

                                <input type="text" placeholder="{!! $formContents['boatinghistory_label'] ?? 'Boating History (First time buyer, 2nd Wake Boat ect)' !!}"
                                       class="form-control" id="boating_history"
                                       name="boating_history"
                                       value="" {{ !empty($formContents['boatinghistory_label_required']) && $formContents['boatinghistory_label_required'] == 1 ? 'required' : '' }} />


                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['currentboatvalue_label_show_required']) || $formContents['currentboatvalue_label_show_required'] == 1)

                        <div class="col-sm-12">

                            <div class="form-group">
                                <label for="email"><strong>{!! $formContents['currentboatvalue_label'] ?? 'Current Boat Value (between $10,000 to $300,000)' !!}</strong></label>
                                &nbsp;&nbsp;<span style="color: red;" id="rangeValue2"></span>
                                {{-- <input placeholder="Current Boat Value" class="form-control" id="boatvalue"
                                        name="boatvalue" type="text"
                                        value="{{$data[0]->boatvalue}}">--}}
                                <input type="range" min="10000" max="300000" value="" class="form-control" id="boatvalue"        name="boatvalue">
                            </div>
                        </div>
                            <br />
                        @endif

                        @if (!isset($formContents['selling_label_show_required']) || $formContents['selling_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Business name and information (website ect)  " class="{{ !empty($formContents['selling_label_required']) && $formContents['selling_label_required'] == 1 ? 'required' : '' }}"><strong>Selling
                                        to Buy New Boat</strong></label>

                                <input type="radio" name="newbuyboat" value="Yes" {{ !empty($formContents['selling_label_required']) && $formContents['selling_label_required'] == 1 ? 'required' : '' }}> Yes
                                <input type="radio" name="newbuyboat" value="No" {{ !empty($formContents['selling_label_required']) && $formContents['selling_label_required'] == 1 ? 'required' : '' }}> No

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
                                <label for="Demo'd" class="{{ !empty($formContents['demo_label_required']) && $formContents['demo_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['demo_label'] ?? "Demo'd" !!}</strong></label>
                                <input type="checkbox" placeholder="{!! $formContents['demo_label'] ?? "Demo'd" !!}" class="form-control" id="demo"
                                       name="demo"
                                       value="1" style="width: 20px !important;" {{ !empty($formContents['demo_label_required']) && $formContents['demo_label_required'] == 1 ? 'required' : '' }} />
                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['ps_label_show_required']) || $formContents['ps_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="Prospect Status" class="{{ !empty($formContents['ps_label_required']) && $formContents['ps_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['ps_label'] ?? 'Prospect Status' !!}</strong></label>

                <?php
                $rewq = !empty($formContents['ps_label_required']) && $formContents['ps_label_required'] == 1 ? 'required' : '';
                ?>
                                {!! Form::select('prospect_status', $prospectstatus, null, ['class' => 'form-control','id' => 'prospect_status','required'=>$rewq]) !!}

                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['ad_label_show_required']) || $formContents['ad_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="comments" class="{{ !empty($formContents['ad_label_required']) && $formContents['ad_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['ad_label'] ?? 'Additional Comments' !!}</strong></label>

                                <textarea placeholder="{!! $formContents['ad_label'] ?? 'Additional Comments' !!}" class="form-control" id="comments"
                                          name="comments" {{ !empty($formContents['ad_label_required']) && $formContents['ad_label_required'] == 1 ? 'required' : '' }} ></textarea>

                            </div>
                        </div>
                        @endif

                        @if (!isset($formContents['dealer_label_show_required']) || $formContents['dealer_label_show_required'] == 1)
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="dealer" class="{{ !empty($formContents['dealer_label_required']) && $formContents['dealer_label_required'] == 1 ? 'required' : '' }}"><strong>{!! $formContents['dealer_label'] ?? 'Dealer' !!}</strong></label>
                                <select name="dealer" class="form-control" id="dealer" {{ !empty($formContents['dealer_label_required']) && $formContents['dealer_label_required'] == 1 ? 'required' : '' }}>
                                    <option value="">Select</option>
                                    @foreach ($dealers as $data)
                                        <option value="{{$data['id']}}" {{ (28 == $data['id']) ?'selected':'' }}>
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
                    <button name="redirect" type="submit" class="btn green-btn" value="off" id="boats">Submit</button>
                    <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                    <a class="btn red-btn" href="{{ route('prospect.index') }}">Cancel</a>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/range.css') }}">
        <style>
            .theme-green .back-bar .selected-bar {
                border-radius: 2pxs;
                background-color: #2374FF !important;
                background-image: -moz-linear-gradient(top, #bdfade, #76fabc)!important;
                background-image: -webkit-gradient(linear, 0 0, 0 100%, from(#bdfade), to(#76fabc))!important;
                background-image: -webkit-linear-gradient(top, #bdfade, #76fabc) !important;
                background-image: -o-linear-gradient(top, #bdfade, #76fabc) !important;
                background-image: linear-gradient(to bottom,#2374FF, #2374FF) !important;
                background-repeat: repeat-x;
                filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffbdfade', endColorstr='#ff76fabc', GradientType=0);
            }
            .form-group.inner {
                padding: 13px 0 !important;
            }
            @media only screen and (max-width:500px) {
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
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>

            $('#status').select2();

           // $('#boat_type').select2();
           // $('#brand_name').select2();
           // $('#model_name').select2();
            $('#alt_contact_type').select2();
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
                slider.oninput = function() {
                    output.innerHTML = this.value;
                }
                slider2.oninput = function() {
                    output2.innerHTML = this.value;
                }

                $('[name="company_owned"]').change(function () {
                    if ($(this).is(':checked')) {
                        // Do something...
                        $('#companyname').prop('required', true);
                    } else {

                        $('#companyname').prop('required', false);
                    }
                });
//Get states of the country
                $('#country').on('change', function () {
                    let idCountry = this.value;
                    $("#state").html('');
                    $.ajax({
                        url: '/api/fetch-states',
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
                        url: '/api/fetch-cities',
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
            });


        </script>
    @endpush

@endsection
