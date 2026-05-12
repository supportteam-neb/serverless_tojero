@extends('layouts.app')
@section('title', 'Create Customer')
@section('content')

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
                <div class="card-header">Create Customer
                    <span class="float-right">
                    <a class="btn btn-primary" href="{{ route('customer.home') }}">Customers</a>
                </span>
                </div>

                <div class="card-body">
                    {!! Form::open(array('route' => 'customer.storecustomer','method'=>'POST')) !!}

                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="firstname"><strong>First name:</strong></label>
                                <input type="text" placeholder="First Name" class="form-control" id="firstname" required name="firstname"
                                       value="{{ old('firstname') }}"/>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="lastname"><strong>Last name:</strong></label>
                                <input type="text" placeholder="Last Name" class="form-control" id="lastname" required name="lastname"
                                       value="{{ old('lastname') }}"/>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="company_owned"><strong>Is this product company owned?</strong></label>
                                <input type="checkbox" placeholder="Name" class="form-control" id="company_owned"  name="company_owned"
                                       value="1"/>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="companyname"><strong>Company name:</strong></label>
                                <input type="text" placeholder="Company Name" class="form-control" id="companyname"  name="companyname"
                                       value="{{ old('companyname') }}"/>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="birthday"><strong>Birthday</strong></label>
                                <input type="date" placeholder="Birthday" class="form-control" id="birthday"  name="birthday"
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
                                <input type="text" placeholder="Alt. contact first name" class="form-control" id="alt_firstname"  name="alt_firstname"
                                       value="{{ old('alt_firstname') }}"/>
                            </div></div>


                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="alt_lastname"><strong>Alt. contact last name</strong></label>
                                <input type="text" placeholder="Alt. contact last name" class="form-control" id="alt_lastname"  name="alt_lastname"
                                       value="{{ old('alt_lastname') }}"/>
                            </div></div>
                    </div>
                    <div class="row">

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="alt_birthday"><strong>Alt. contact birthday</strong></label>
                                <input type="date" placeholder="Alt. contact birthday" class="form-control" id="alt_birthday"  name="alt_birthday"
                                       value="{{ old('alt_birthday') }}"/>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="cust_type"><strong>Customer type</strong></label>
                                <input type="text" placeholder="" class="form-control" id="cust_type" name="cust_type"
                                       value="Prospect" disabled/>
                            </div></div>


                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="country"><strong>Country</strong></label>
                                <input type="text" placeholder="" class="form-control" id="country" name="country"
                                       value="" required/>
                            </div></div>
                      {{--  <div class="col-sm-3">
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

                        <div class="col-sm-3">  <div class="form-group">
                                <label for="address1"><strong>Address 1</strong></label>
                                <input type="text" class="form-control" id="address1" placeholder=""
                                       name="address1" value="{{ old('address1') }}" required>
                            </div></div>

                    </div>

                    <div class="row">

                        <div class="col-sm-3">

                            <div class="form-group">
                                <label for="address2"><strong>Address 2</strong></label>
                                <input type="text" class="form-control" id="address2" placeholder=""
                                       name="address2" value="{{ old('address2') }}" >
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="state"><strong>State</strong></label>
                                <input type="text" placeholder="" class="form-control" id="state" name="state"
                                       value="" required/>
                            </div></div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="city"><strong>City</strong></label>
                                <input type="text" placeholder="" class="form-control" id="city" name="city"
                                       value="" required/>
                            </div></div>
                      {{--  <div class="col-sm-3">  <div class="form-group" col-md-6>
                                <label for="state"><strong>State</strong></label>
                                <select id="state" class="form-control" name="state" required>
                                </select>
                            </div></div>
                        <div class="col-sm-3"><div class="form-group" col-md-6>
                                <label for="city"><strong>City</strong></label>
                                <select id="city" class="form-control" name="city" required>
                                </select>
                            </div></div>--}}

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="zip"><strong>Postal code</strong></label>
                                <input type="text" class="form-control" id="zip" name="zip" value="{{ old('zip') }}"
                                       placeholder="Zip" required>
                            </div>

                        </div>


                    </div>

                    <div class="row">


                        <div class="col-sm-3">

                            <div class="form-group">
                                <label for="homephone"><strong>Home Phone</strong></label>
                                <input type="text" class="form-control" id="homephone" placeholder="Home Phone" name="homephone"
                                       value="{{ old('homephone') }}" >
                            </div>
                        </div>
                        <div class="col-sm-3">

                            <div class="form-group">
                                <label for="cellphone"><strong>Cell Phone</strong></label>
                                <input type="text" class="form-control" id="cellphone" placeholder="Cell Phone" name="cellphone"
                                       value="{{ old('cellphone') }}" >
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="companyphone"><strong>Company Phone</strong></label>
                                <input type="text" class="form-control" id="companyphone" placeholder="Company Phone" name="companyphone"
                                       value="{{ old('companyphone') }}" >
                            </div>
                        </div>

                        <div class="col-sm-3">

                            <div class="form-group">
                                <label for="email"><strong>Email</strong></label>
                                <input placeholder="Email" class="form-control" id="email" name="email" type="text"
                                       value="{{ old('email') }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">


                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="cust_id"><strong>Customer ID</strong></label>
                                <input type="text"  class="form-control" id="cust_id" name="cust_id"
                                       value="New" disabled/>
                            </div></div>


                    </div>


                    <br>
                    <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                    <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                    <a class="btn red-btn" href="{{ route('customer.home') }}">Cancel</a>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $('#alt_contact_type').select2({
                placeholder: "Select Alt. contact type",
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


                $('[name="company_owned"]').change(function()
                {
                    if ($(this).is(':checked')) {
                        // Do something...
                        $('#companyname').prop('required', true);
                    }else{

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
