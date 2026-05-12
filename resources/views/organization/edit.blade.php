@extends('layoutmaster.app')
@section('title', 'Admin Edit Organization')
@section('contentmaster')
    <style type="text/css">

        .tagline {
            font-size: 25px;
            color: #1a4d80;
            font-weight: bold;
        }
    </style>
    <div class="container inner-main">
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
                <div class="card-header" style="background: #232f3e !important;">Edit Organization
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('organizations.index') }}">Organizations</a>
                </span>
                </div>

                <div class="card-body">

                    <form action="{{ route('organizations.update',$organizations->id) }}" method="POST"   enctype="multipart/form-data">
                        @method('put')

                        @csrf
                        <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;">

                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="firstname" class="required"> <strong>First Name:</strong></label>

                                        <input name="first_name" type="text" class="form-control" value="{{ $organizations->first_name}}" required>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="last_name" class="required"> <strong>Last Name:</strong></label>

                                        <input name="last_name" type="text" class="form-control" value="{{ $organizations->last_name}}" required>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="company_name">   <strong>Company Name:</strong></label>

                                        <input name="company_name" type="text" class="form-control" value="{{ $organizations->company_name }}">
                                    </div>
                                </div>
                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="organization_email" class="required">    <strong>Email Address:</strong></label>
                                        <span class="form-control">{{ $organizations->email }}</span>

                                    </div>
                                </div></div>

                            <div class="row">
                                {{--<div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="password"><strong>Password</strong></label>
                                        <div class="form-label-group input-group">
                                            <input name="password" type="password" id="t1" class="form-control password"
                                                   placeholder="Password"
                                                   pattern="^(?=.*?[A-Z])(?=(.*[a-z]){1,})(?=(.*[\d]){1,})(?=(.*[\W]){1,})(?!.*\s).{8,}$">
                                            <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i id="eye" class="far fa-eye-slash" onclick=""></i>
                                    </span>
                                            </div>
                                            <ul id="d1" class="list-group" style="margin-top: 35px">
                                                <li class="list-group-item list-group-item-success">Password
                                                    Conditions
                                                </li>
                                                <li class="list-group-item" id=d12>
                                                    <span class='glyphicon glyphicon-remove' aria-hidden='true'></span>
                                                    1 uppercase
                                                    character (min)
                                                </li>
                                                <li class="list-group-item" id=d13>
                                                    <span class='glyphicon glyphicon-remove' aria-hidden='true'></span>
                                                    1 lowercase
                                                    character (min)
                                                </li>
                                                <li class="list-group-item" id=d14>
                                                    <span class='glyphicon glyphicon-remove' aria-hidden='true'></span>
                                                    1 special
                                                    character (min)
                                                </li>
                                                <li class="list-group-item" id=d15>
                                                    <span class='glyphicon glyphicon-remove' aria-hidden='true'></span>
                                                    1 numeric
                                                    character (min)
                                                </li>
                                                <li class="list-group-item" id=d16>
                                                    <span class='glyphicon glyphicon-remove' aria-hidden='true'></span>
                                                    8 Characters
                                                    (min)
                                                </li>
                                                <li class="list-group-item" id=d17>
                                                    <span class='glyphicon glyphicon-remove' aria-hidden='true'></span>
                                                    Spaces are not
                                                    allowed
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>--}}
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="address1" class="required">   <strong>Address 1</strong></label>
                                        <input type="text" class="form-control" id="address1"
                                               placeholder="Area, Building"
                                               name="address1" value="{{ $organizations->address1 }}" required>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="address2">  <strong>Address 2</strong></label>
                                        <input type="text" class="form-control" id="address2"
                                               placeholder="Area, Building"
                                               name="address2" value="{{ $organizations->address1 }}">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="city" class="required"> <strong>City</strong></label>

                                        <input id="city" type="text" name="city" class="form-control" placeholder="City" required
                                               value="{{ $organizations->city }}">
                                    </div>

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="state" class="required"> <strong>State/Region</strong></label>
                                        <input id="state" type="text" name="state" class="form-control" placeholder="State/Region" required
                                               value="{{ $organizations->state }}">
                                    </div>
                                </div>



                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="zip" class="required"><strong>Postcode</strong></label>
                                        <input type="text" class="form-control" id="zip" name="zip" placeholder="Postcode"
                                               value="{{ $organizations->zip }}"
                                               placeholder="Zip" required>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="country" class="required"> <strong>Country</strong></label>
                                        <input type="text" class="form-control" id="country" name="country"
                                               value="{{ $organizations->country }}"
                                               placeholder="Country" required>
                                    </div></div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="phone" class="required"><strong>Phone Number</strong></label>
                                        <input type="text" class="form-control" id="phone" placeholder="Phone Number"
                                               name="phone"
                                               value="{{ $organizations->phone }}" required>
                                    </div></div></div>

                            <div class="row">
                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="mobile"> <strong>Mobile Number</strong></label>
                                        <input type="text" class="form-control" id="mobile" placeholder="Mobile Number"
                                               name="mobile"
                                               value="{{ $organizations->mobile }}" >
                                    </div></div>

                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="dob" class="required"> <strong>DOB</strong></label>
                                        <input type="date" class="form-control" id="dob" placeholder="DOB"
                                               name="dob"   value="{{ $organizations->dob }}" >
                                    </div>
                                </div>

                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="status" class="required">   <strong>Status:</strong></label>
                                        <select id="status" class="form-control" name="status" required>
                                            <option value="">Select Status</option>
                                            <option value="Active" {{ ($organizations->status == "Active") ?'selected':'' }}>Active</option>
                                            <option value="Inactive" {{ ($organizations->status == "Inactive") ?'selected':'' }}>Inactive</option>


                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="firstname" class="required"><strong>Tier Type:</strong></label>
                                        <select id="tier_id" class="form-control" name="tier_id" required>
                                            <option value="">Select Tier</option>
                                            @foreach($tierdata as $tier)

                                                <option value="{{$tier->id}}" {{ ($organizations->tier_id == $tier->id) ?'selected':'' }}>{{$tier->tier_name}}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="product"> <strong>Product</strong></label>
                                        <input type="text" class="form-control" id="product" placeholder="Product"
                                               name="product"
                                               value="{{ $organizations->product }}" >
                                    </div></div>

                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="hin"> <strong>HIN</strong></label>
                                        <input type="text" class="form-control" id="hin" placeholder="HIN"
                                               name="hin"
                                               value="{{ @$organizations->hin }}" >
                                    </div></div>


                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="product"> <strong>Organization Key</strong></label>
                                        <span class="form-control">{{ $organizations->organization_key }}</span>
                                    </div></div>
                            </div>


                            <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                            <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close
                            </button>
                            <a class="btn red-btn" href="{{ route('organizations.index') }}">Cancel</a>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('style')
        <style>
            .required:after {
                content:" *";
                color: red;
            }
        </style>
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
    @endpush
    @push('scripts')
        <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script>

            $('#tier_id').select2({});

        </script>

        <script>


            $(document).ready(function () {
                $('#t1').keyup(function () {
                    var str = $('#t1').val();
                    var upper_text = new RegExp('[A-Z]');
                    var lower_text = new RegExp('[a-z]');
                    var number_check = new RegExp('[0-9]');
                    var special_char = new RegExp('[!/\'^�$%&*()}{@#~?><>,|=_+�-\]');
                    var spaces = new RegExp('\\s');

                    var flag = 'T';

                    if (!str.match(spaces)) {
                        $('#d17').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> Spaces are not allowed ");
                        $('#d17').css("color", "green");
                    } else {
                        $('#d17').css("color", "red");
                        $('#d17').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> Spaces are not allowed");
                        flag = 'F';
                    }
                    if (str.match(upper_text)) {
                        $('#d12').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 uppercase character (min) ");
                        $('#d12').css("color", "green");
                    } else {
                        $('#d12').css("color", "red");
                        $('#d12').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 uppercase character (min)");
                        flag = 'F';
                    }
                    if (str.match(lower_text)) {
                        $('#d13').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span>1 lowercase character (min)");
                        $('#d13').css("color", "green");
                    } else {
                        $('#d13').css("color", "red");
                        $('#d13').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 lowercase character (min)");
                        flag = 'F';
                    }

                    if (str.match(special_char)) {
                        $('#d14').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 special character (min) ");
                        $('#d14').css("color", "green");
                    } else {
                        $('#d14').css("color", "red");
                        $('#d14').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 special character (min) ");
                        flag = 'F';
                    }

                    if (str.match(number_check)) {
                        $('#d15').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 numeric character (min)");
                        $('#d15').css("color", "green");
                    } else {
                        $('#d15').css("color", "red");
                        $('#d15').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 numeric character (min) ");
                        flag = 'F';
                    }

                    if (str.length > 7) {
                        $('#d16').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 8 Characters (min) ");

                        $('#d16').css("color", "green");
                    } else {
                        $('#d16').css("color", "red");
                        $('#d16').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 8 Characters (min) ");

                        flag = 'F';
                    }


                    if (flag == 'T') {
                        $("#d1").fadeOut();
                        $('#display_box').css("color", "green");
                        $('#display_box').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> " + str);
                    } else {
                        $("#d1").show();
                        $('#display_box').css("color", "red");
                        $('#display_box').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> " + str);
                    }
                });
                $('#t1').blur(function () {
                    $("#d1").fadeOut();
                });
                $('#t1').focus(function () {
                    $("#d1").show();
                });
                $("#ckb").change(function () {
                    var ckb_status = $("#ckb").prop('checked');
                    if (ckb_status) {
                        $('#t1').prop('type', 'text');
                    } else {
                        $('#t1').prop('type', 'password');
                    }
                });
                $('#eye').click(function () {
                    $('#t1').attr('type', $('#t1').is(':password') ? 'text' : 'password');
                    if ($('#t1').attr('type') === 'password') {
                        $('#eye').removeClass('fa-eye').addClass('fa-eye-slash');
                    } else {
                        $('#eye').removeClass('fa-eye-slash').addClass('fa-eye');
                    }
                });
            });
        </script>
    @endpush

@endsection
