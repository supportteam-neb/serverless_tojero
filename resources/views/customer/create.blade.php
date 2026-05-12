@extends('layouts.app')
@section('title', 'Admin Create Customer')
@section('content')
    <style>
        .required:after {
            content:" *";
            color: red;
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
                <div class="card-header custom-admin">Admin Create Customer
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('customer.index') }}">Customers</a>
                </span>
                </div>

                <div class="card-body">
                    {!! Form::open(array('route' => 'customer.store','method'=>'POST')) !!}

                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="firstname" class="required"><strong>First name:</strong></label>
                                <input type="text" placeholder="First Name" class="form-control" id="firstname" required
                                       name="firstname"
                                       value="{{ old('firstname') }}"/>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="lastname" class="required"><strong>Last name:</strong></label>
                                <input type="text" placeholder="Last Name" class="form-control" id="lastname" required
                                       name="lastname"
                                       value="{{ old('lastname') }}"/>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="company_owned"><strong>Is this product company owned?</strong></label>
                                <input type="checkbox" placeholder="Name" class="form-control" id="company_owned"
                                       name="company_owned"
                                       value="1"/>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="companyname"><strong>Company name:</strong></label>
                                <input type="text" placeholder="Company Name" class="form-control" id="companyname"
                                       name="companyname"
                                       value="{{ old('companyname') }}"/>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="birthday"><strong>Birthday</strong></label>
                                <input type="date" placeholder="Birthday" class="form-control" id="birthday"
                                       name="birthday"
                                       value="{{ old('birthday') }}"/>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="alt_contact_type"><strong>Alt. contact type</strong></label>
                                <select name="alt_contact_type" class="form-control" id="alt_contact_type">
                                    <option value="">Select</option>

                                    <option value="Co-Owner">Co-Owner</option>
                                    <option value="Spouse">Spouse</option>
                                    <option value="Relative">Relative</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="alt_firstname"><strong>Alt. contact first name</strong></label>
                                <input type="text" placeholder="Alt. contact first name" class="form-control"
                                       id="alt_firstname" name="alt_firstname"
                                       value="{{ old('alt_firstname') }}"/>
                            </div>
                        </div>


                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="alt_lastname"><strong>Alt. contact last name</strong></label>
                                <input type="text" placeholder="Alt. contact last name" class="form-control"
                                       id="alt_lastname" name="alt_lastname"
                                       value="{{ old('alt_lastname') }}"/>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="alt_birthday"><strong>Alt. contact birthday</strong></label>
                                <input type="date" placeholder="Alt. contact birthday" class="form-control"
                                       id="alt_birthday" name="alt_birthday"
                                       value="{{ old('alt_birthday') }}"/>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="cust_type"><strong>Customer type</strong></label>
                                <input type="text" placeholder="" class="form-control" id="cust_type" name="cust_type"
                                       value="New" disabled/>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="dealer" class="required"><strong>Dealer</strong></label>
                                <select name="dealer" class="form-control" id="dealer" required>
                                    <option value="">Select</option>
                                    @foreach ($dealers as $data)
                                        <option value="{{$data['id']}}">
                                            {{$data['name']}}
                                        </option>
                                    @endforeach


                                </select>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="country" class="required"><strong>Country</strong></label>
                                <input type="text" placeholder="" class="form-control" id="country" name="country"
                                       value="" required/>
                            </div>
                        </div>

                        {{-- <div class="col-sm-3">
                             <div class="form-group">
                                 <label for="country"><strong>Country</strong></label>
                                 <select id="country" class="form-control" name="country" required>
                                     <option value="">Select Country</option>
                                     @foreach ($countries as $data)
                                         <option value="{{$data->id}}">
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
                                <label for="address1"><strong>Address 1</strong></label>
                                <input type="text" class="form-control" id="address1" placeholder=""
                                       name="address1" value="{{ old('address1') }}">
                            </div>
                        </div>
                        <div class="col-sm-3">

                            <div class="form-group">
                                <label for="address2"><strong>Address 2</strong></label>
                                <input type="text" class="form-control" id="address2" placeholder=""
                                       name="address2" value="{{ old('address2') }}">
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="state"><strong>State</strong></label>
                                <input type="text" placeholder="" class="form-control" id="state" name="state"
                                       value="" />
                            </div>
                        </div>
                        {{-- <div class="col-sm-3">  <div class="form-group" col-md-6>
                                 <label for="state"><strong>State</strong></label>
                                 <select id="state" class="form-control" name="state" required>
                                 </select>
                             </div></div>--}}

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="city"><strong>City</strong></label>
                                <input type="text" placeholder="" class="form-control" id="city" name="city"
                                       value=""/>
                            </div>
                        </div>
                        {{--   <div class="col-sm-3"><div class="form-group" col-md-6>
                                   <label for="city"><strong>City</strong></label>
                                   <select id="city" class="form-control" name="city" required>
                                   </select>
                               </div></div>--}}


                    </div>

                    <div class="row">

                       <div class="col-sm-3">
                            <div class="form-group">
                                <label for="inputZip"><strong>Postal code</strong></label>
                                <input type="text" class="form-control" id="inputZip" name="zip"
                                       value="{{ old('zip') }}"
                                       placeholder="Zip" >
                            </div>

                        </div>
                        <div class="col-sm-3">

                            <div class="form-group">
                                <label for="homephone"><strong>Home Phone</strong></label>
                                <input type="text" class="form-control" id="homephone" placeholder="Home Phone"
                                       name="homephone"
                                       value="{{ old('homephone') }}" />
                            </div>
                        </div>
                        <div class="col-sm-3">

                            <div class="form-group">
                                <label for="cellphone" class="required"><strong>Cell Phone</strong></label>
                                <input type="text" class="form-control" id="cellphone" placeholder="Cell Phone"
                                       name="cellphone"
                                       value="{{ old('cellphone') }}" required />
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="companyphone"><strong>Company Phone</strong></label>
                                <input type="text" class="form-control" id="companyphone" placeholder="Company Phone"
                                       name="companyphone"
                                       value="{{ old('companyphone') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-sm-3">

                            <div class="form-group">
                                <label for="email" class="required"><strong>Email</strong></label>
                                <input placeholder="Email" class="form-control" id="email" name="email" type="text"
                                       value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="cust_id"><strong>Customer ID</strong></label>
                                <input type="text" class="form-control" id="cust_id" name="cust_id"
                                       value="New" disabled/>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Pricefrom" class="required"><strong>Budget Range Start</strong></label>

                                {!! Form::number('price_from', null, array('placeholder' => 'Price From','class' => 'form-control', 'id' => 'price_from','required' => 'required')) !!}

                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Priceto" class="required"><strong>Budget Range End</strong></label>

                                {!! Form::number('price_to', null, array('placeholder' => 'Price To','class' => 'form-control', 'id' => 'price_to','required' => 'required')) !!}

                            </div>
                        </div>


                    </div>

                        <a type="button" class="btn-info btn-sm" href="#allfields" data-toggle="collapse" href="#allfields" role="button" aria-expanded="false" aria-controls="allfields" style="margin: 0 auto;display: flex;width: 25px;float: right;" title="Add New"><i class="fas fa-plus"></i>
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

                                {!! Form::select('status', $statustype, null, ['class' => 'form-control','id' => 'status']) !!}

                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="boat_type"><strong>Boat Type</strong></label>

                                <select name="boat_type[]" id="boat_type" class="select2" multiple="multiple" data-placeholder="Boat Type"
                                        style="width: 100%;">
                                    @foreach ($boattype as $btype)
                                        <option value="{{ $btype }}">{{ $btype }}
                                        </option>

                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Kids"><strong>Kids</strong></label>

                                <input type="text" placeholder="Kids" class="form-control" id="kids"
                                       name="kids"
                                       value="{{ old('kids') }}"/>


                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Animals"><strong>Animals</strong></label>

                                <input type="text" placeholder="Animals" class="form-control" id="animals"
                                       name="animals"
                                       value="{{ old('animals') }}"/>


                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Holiday Location"><strong>Holiday Location</strong></label>

                                <input type="text" placeholder="Holiday Location" class="form-control"
                                       id="holiday_location"
                                       name="holiday_location"
                                       value="{{ old('holiday_location') }}"/>


                            </div>
                        </div>


                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="brand_name"><strong>Brand</strong></label>

                                <select name="brand_name[]" id="brand_name" class="select2" multiple="multiple" data-placeholder="Brand"
                                        style="width: 100%;">
                                    @foreach ($boats as $btype)
                                        <option value="{{ explode(" ",$btype->name)[0] }}">{{ explode(" ",$btype->name)[0] }}
                                        </option>

                                    @endforeach
                                </select>
                            </div>
                        </div>


                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="model_name"><strong>Model</strong></label>

                                <select name="model_name[]" id="model_name" class="select2" multiple="multiple" data-placeholder="Model"
                                        style="width: 100%;">
                                    @foreach ($models as $btype)
                                        <option value="{{ $btype}}">{{ $btype }}
                                        </option>

                                    @endforeach
                                </select>
                            </div>
                        </div>


                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Size"><strong>Size(ft)</strong></label>

                                <input type="text" placeholder="Size" class="form-control" id="size"
                                       name="size"
                                       value="{{ old('size') }}"/>


                            </div>
                        </div>


                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Engine Preference"><strong>Engine Preference</strong></label>

                                <input type="text" placeholder="Engine Preference" class="form-control"
                                       id="engine_preference"
                                       name="engine_preference"
                                       value="{{ old('engine_preference') }}"/>


                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Colour"><strong>Colour</strong></label>

                                <input type="text" placeholder="Colour" class="form-control" id="colour"
                                       name="colour"
                                       value="{{ old('colour') }}"/>


                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Use (Wake/Ski/Surf)"><strong>Use (Wake/Ski/Surf)</strong></label>

                                <input type="text" placeholder="Use (Wake/Ski/Surf)" class="form-control" id="use"
                                       name="use"
                                       value="{{ old('use') }}"/>


                            </div>
                        </div>


                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Non Negotiables"><strong>Non Negotiables (no carpet. heater, surf
                                        plates) </strong></label>

                                <input type="text" placeholder="Non Negotiables (no carpet. heater, surf plates)  "
                                       class="form-control" id="non_negotiable"
                                       name="non_negotiable"
                                       value="{{ old('non_negotiable') }}"/>


                            </div>
                        </div>



                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Purchase time frame"><strong>Purchase time frame</strong></label>

                                {!! Form::select('purchase_time', $purchasetime, null, ['class' => 'form-control','id' => 'purchase_time']) !!}

                            </div>
                        </div>


                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Current Boat"><strong>Current Boat</strong></label>

                                <input type="text" placeholder="Current Boat" class="form-control" id="current_boat"

                                       name="current_boat"
                                       value="{{ old('current_boat') }}"/>


                            </div>
                        </div>


                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Previously Owned boat "><strong>Previously Owned boat</strong></label>

                                <input type="text" placeholder="Previously Owned boat " class="form-control"
                                       id="previous_owned_boat"
                                       name="previous_owned_boat"
                                       value="{{ old('previous_owned_boat') }}"/>


                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Boating History"><strong>Boating History</strong></label>

                                <input type="text" placeholder="Boating History (First time buyer, 2nd Wake Boat ect)"
                                       class="form-control" id="boating_history"
                                       name="boating_history"
                                       value="{{ old('boating_history') }}"/>


                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Demo'd"><strong>Demo'd </strong></label>
                                <input type="checkbox" placeholder="Demo'd" class="form-control" id="demo"
                                       name="demo"
                                       value="1" style="width: 20px !important;"/>
                            </div>
                        </div>


                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="Prospect Status"><strong>Prospect Status</strong></label>

                                {!! Form::select('prospect_status', $prospectstatus, null, ['class' => 'form-control','id' => 'prospect_status']) !!}

                            </div>
                        </div>

                    </div>
                    </div>

                    <br>
                    <button name="redirect" type="submit" class="btn green-btn" value="off" id="boats">Submit</button>
                    <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                    <a class="btn red-btn" href="{{ route('customer.index') }}">Cancel</a>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    @endpush
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>

            $('#status').select2();

            $('#boat_type').select2();
            $('#brand_name').select2();
            $('#model_name').select2();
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
            });


        </script>
    @endpush

@endsection
