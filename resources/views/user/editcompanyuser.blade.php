@extends('layouts.app')
@section('title', 'Edit User')
@section('content')
    <div class="container edit-main">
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
            <style type="text/css">
                .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
                    color: #333;
                    background-color: #fff;
                    border-color: #dddfeb #dddfeb #fff;
                }

                .back_button {
                    color: #fff;
                    /*background-color: #46a546 !important;*/
                    /*border-color: #46a546 !important;*/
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
                i:hover {
                    cursor: pointer;
                }

                #permission p {
                    border: 1px dashed #8F8F8F;
                    padding: 12px;
                }
                #permission input {
                    margin: 0 0 0 8px;
                }
                #permission strong {
                    margin: 5px 0 !important;
                    display: block;
                }
                #permission br {
                    display: none;
                }
                @media screen and (max-width: 450px){
                    #permission br {
                        display: block;
                        margin-bottom: 5px;
                    }
                }
            </style>
            <div class="card">
                <div class="card-header">
                    {{-- <span class="float-right">
                     <a class="btn btn-primary" href="{{ route('users.index') }}">Users</a>
                 </span>--}}

                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                               aria-controls="home" aria-selected="true" style="text-transform: none;">
                                Edit User: {{$user['email']}}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="permission-tab" data-toggle="tab" href="#permission" role="tab"
                               aria-controls="permission" aria-selected="false">Permissions</a>
                        </li>

                        <li class="nav-item back float-right1">
                            <a class="btn btn-primary back_button black-btn" href="{{ route('user.companyindex') }}">Users</a>
                        </li>

                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            {!! Form::model($user, ['route' => ['user.updatecompanyuser', $user->id], 'method'=>'POST']) !!}
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label for="name"><strong>Name</strong></label>
                                    {!! Form::text('name', null, array('placeholder' => 'Name','class' => 'form-control', 'id' => 'name', 'required'=>'required')) !!}
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="email"><strong>Email</strong></label>
                                    {!! Form::text('email', null, array('placeholder' => 'Email','class' => 'form-control', 'id'=>'email', 'disabled',)) !!}
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="password"><strong>Password</strong></label>
                                    <div class="form-label-group input-group">
                                        <input placeholder="Password" class="form-control password" id="t1"
                                               name="password" type="password" pattern="^(?=.*?[A-Z])(?=(.*[a-z]){1,})(?=(.*[\d]){1,})(?=(.*[\W]){1,})(?!.*\s).{8,}$">
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i id="eye" class="far fa-eye-slash" onclick=""></i>
                                            </span>
                                        </div>
                                        <ul id="d1" class="list-group" style="margin-top: 35px">
                                            <li class="list-group-item list-group-item-success">Password Conditions</li>
                                            <li class="list-group-item" id=d12>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 uppercase
                                                character (min)
                                            </li>
                                            <li class="list-group-item" id=d13>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 lowercase
                                                character (min)
                                            </li>
                                            <li class="list-group-item" id=d14>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 special
                                                character (min)
                                            </li>
                                            <li class="list-group-item" id=d15>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 numeric
                                                character (min)
                                            </li>
                                            <li class="list-group-item" id=d16>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 8 Characters
                                                (min)
                                            </li>
                                            <li class="list-group-item" id=d17>
                                                <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> Spaces are not
                                                allowed
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="form-group col-md-12" style="text-align: center;"><br />
                                    <button name="redirect" type="submit" class="btn green-btn" value="off" id="boats">Submit</button>
                                    <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                                    <a class="btn red-btn" href="{{ route('user.companyindex') }}">Cancel</a>
                                </div>


                                {!! Form::close() !!}

                            </div>

                        </div>

                       <div class="tab-pane fade" id="permission" role="tabpanel" aria-labelledby="permission-tab">
                           {!! Form::model($user, ['route' => ['user.updatechildpermissions', $user->id],'method' => 'POST']) !!}
                           <div class="form-group">
                               @foreach($getPermission as $key => $roles)
                                   <strong>{{ str_replace('_',' ',ucfirst($key)) }}</strong>
                                   <p>
                                       @foreach($roles as $value)
                                           @if($key == 'price')
                                               {{ Form::checkbox('permission[]', $value['id'], in_array($value['id'], $rolePermissions) ? true : false,
                                                       array('class' => 'price', 'id'=>'price' )) }}
                                               {{ $value['name'] }}
                                           @elseif($key=='part')
                                               {{ Form::checkbox('permission[]', $value['id'], in_array($value['id'], $rolePermissions) ? true : false,
                                                                                               array('class' => 'part', 'id'=>'part' )) }}
                                               {{ $value['name'] }}
                                           @else
                                               {{ Form::checkbox('permission[]', $value['id'], in_array($value['id'], $rolePermissions) ? true : false, array('class' => 'name')) }}
                                               {{ $value['name'] }}
                                           @endif

                                               <?php //dump($propertyName) ?>
                                       @endforeach
                                   </p>
                               @endforeach
                               <?php //dump($getPermission); ?>
                           </div>

                           <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                           <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                           <a class="btn red-btn" href="{{ route('user.companyindex') }}">Cancel</a>
                           {!! Form::close() !!}

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/user.js') }}"></script>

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

                    if(!str.match(spaces)) {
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
                    if(str.match(lower_text)){
                        $('#d13').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span>1 lowercase character (min)");
                        $('#d13').css("color", "green");
                    }else{$('#d13').css("color", "red");
                        $('#d13').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 lowercase character (min)");
                        flag='F';}

                    if(str.match(special_char)){
                        $('#d14').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 special character (min) ");
                        $('#d14').css("color", "green");
                    }else{
                        $('#d14').css("color", "red");
                        $('#d14').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 special character (min) ");
                        flag='F';}

                    if(str.match(number_check)){
                        $('#d15').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 numeric character (min)");
                        $('#d15').css("color", "green");
                    }else{
                        $('#d15').css("color", "red");
                        $('#d15').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 numeric character (min) ");
                        flag='F';
                    }

                    if(str.length>7){
                        $('#d16').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 8 Characters (min) ");

                        $('#d16').css("color", "green");
                    }else{
                        $('#d16').css("color", "red");
                        $('#d16').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 8 Characters (min) ");

                        flag='F';
                    }


                    if(flag=='T'){
                        $("#d1").fadeOut();
                        $('#display_box').css("color","green");
                        $('#display_box').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> "+str);
                    }else{
                        $("#d1").show();
                        $('#display_box').css("color","red");
                        $('#display_box').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> "+str);
                    }
                });
                $('#t1').blur(function(){
                    $("#d1").fadeOut();
                });
                $('#t1').focus(function(){
                    $("#d1").show();
                });
                $("#ckb").change(function(){
                    var ckb_status = $("#ckb").prop('checked');
                    if(ckb_status){$('#t1').prop('type', 'text');}
                    else{$('#t1').prop('type', 'password');}
                });
                $('#eye').click(function () {
                    $('#t1').attr('type', $('#t1').is(':password') ? 'text' : 'password');
                    if ($('#t1').attr('type') === 'password') {
                        $('#eye').removeClass('fa-eye').addClass('fa-eye-slash');
                    } else {
                        $('#eye').removeClass('fa-eye-slash').addClass('fa-eye');
                    }
                });

                /**
                 * for showing edit item popup
                 */
                $(document).on('click', "#edit-ship", function () {
                    $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#edit-modal').modal(options)
                })

                // on modal show
                $('#edit-modal').on('show.bs.modal', function () {

                    event.preventDefault();
                    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");
                    // get the data

                    var shipname = row.children("#shippingname").text();
                    var address = row.children("#address").text();
                    var phone = row.children("#phone").text();
                    var zip = row.children("#zip").text();
                    var country = row.children("#country").text();
                    var state = row.children("#state").text();
                    var city = row.children("#city").text();
                    var method = row.children("#method").text();
                    var comments = row.children("#comments").text();
                    var ship_id = row.children("#de").val();

                    // fill the data in the input fields
                    $("#modal_shipping_name").val(shipname);
                    $("#modal_address").val(address);
                    $("#modal_phone").val(phone);
                    $("#modal_country").val(country);
                    $("#modal_state").val(state);
                    $("#modal_city").val(city);
                    $("#modal_zip").val(zip);
                    $("#modal_method").val(method);
                    $("#modal_comments").val(comments);
                    $("#modal-ship-id").val(ship_id);

                })

                $('#edit-submit').on('click', function (event) {

                    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");
                    var shippingname = $("#modal_shipping_name").val();
                    var address = $("#modal_address").val();
                    var phone = $("#modal_phone").val();
                    var country = $("#modal_country").val();
                    var state = $("#modal_state").val();
                    var city = $("#modal_city").val();
                    var zip = $("#modal_zip").val();
                    var model_method = $("#modal_method").val();
                    var modal_comments = $("#modal_comments").val();
                    var shippingid = $("#modal-ship-id").val();
                    var countryname = $("#modal_country :selected").text();
                    var statename = $("#modal_state :selected").text();
                    var cityname = $("#modal_city :selected").text();

                    if (shippingname == "") {
                        $('input[name="modal_shipping_name"]').focus();
                        $("#edit_error").text('Please Enter Shipping Name');
                        return false
                    }
                    if (address == "") {
                        $('input[name="modal_address"]').focus();
                        $("#edit_error").text('Please Enter Address');
                        return false
                    }
                    if (phone == "") {
                        $('input[name="modal_phone"]').focus();
                        $("#new_error").text('Please Enter Phone Number');
                        return false
                    }
                    if (zip == "") {
                        $('input[name="modal_zip"]').focus();
                        $("#edit_error").text('Please Enter Zip');
                        return false
                    }
                    if (country == "") {
                        $('input[name="modal_country"]').focus();
                        $("#edit_error").text('Please Select Country');
                        return false
                    }
                    if (state == "") {
                        $('input[name="modal_state"]').focus();
                        $("#edit_error").text('Please Select State');
                        return false
                    }
                    if (city == "") {
                        $('input[name="modal_city"]').focus();
                        $("#edit_error").text('Please Select City');
                        return false
                    }
                    if (model_method == "") {
                        $('input[name="modal_method"]').focus();
                        $("#edit_error").text('Please Select Shipping Method');
                        return false
                    }

                    $.ajax({
                        url: "{{url('/Shipping/edit')}}",
                        type: "POST",
                        data: {
                            shippingname: shippingname,
                            address: address,
                            phone: phone,
                            state: state,
                            city: city,
                            zip: zip,
                            country: country,
                            model_method: model_method,
                            modal_comments: modal_comments,
                            ship_id: shippingid,
                            user_id:<?php echo $user->id; ?>,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            row.children("#shippingname").text(shippingname);
                            row.children("#address").text(address);
                            row.children("#phone").text(phone);
                            row.children("#zip").text(zip);
                            row.children("#countryn").text(countryname);
                            row.children("#staten").text(statename);
                            row.children("#cityn").text(cityname);
                            row.children("#method").text(model_method);
                            row.children("#comments").text(modal_comments);
                            event.preventDefault();
                        }
                    });

                });
                // on modal hide
                $('#edit-modal').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                    $("#edit-form").trigger("reset");
                })

                $(document).on('click', "#add-item", function () {
                    var options = {
                        'backdrop': 'static'
                    };
                    $("#add_new_shipping").trigger("reset");
                    $('#add-new-modal').modal(options)

                })
                // on modal show
                //  $('#add-new-modal').on('show.bs.modal', function () {
                $('#add-submit').on('click', function (event) {

                    event.preventDefault();

                    var shipname = $('input[name="modal_shipping_name_new"]').val();
                    var address = $('input[name="modal_address_new"]').val();
                    var phone = $('input[name="modal_phone_new"]').val();
                    var zip = $('input[name="modal_zip_new"]').val();
                    var country = $('#modal_country_new option:selected').val();
                    var state = $('#modal_state_new option:selected').val();
                    var city = $('#modal_city_new option:selected').val();
                    var req_method = $('#modal_method_new option:selected').val();
                    var comments = $('input[name="modal_comments_new"]').val();

                    if (shipname == "") {
                        $('input[name="modal_shipping_name_new"]').focus();
                        $("#new_error").text('Please Enter Shipping Name');
                        return false
                    }
                    if (address == "") {
                        $('input[name="modal_address_new"]').focus();
                        $("#new_error").text('Please Enter Address');
                        return false
                    }
                    if (phone == "") {
                        $('input[name="modal_phone_new"]').focus();
                        $("#new_error").text('Please Enter Phone Number');
                        return false
                    }
                    if (zip == "") {
                        $('input[name="modal_zip_new"]').focus();
                        $("#new_error").text('Please Enter Zip');
                        return false
                    }
                    if (country == "") {
                        $('input[name="modal_country_new"]').focus();
                        $("#new_error").text('Please Select Country');
                        return false
                    }
                    if (state == "") {
                        $('input[name="modal_state_new"]').focus();
                        $("#new_error").text('Please Select State');
                        return false
                    }
                    if (city == "") {
                        $('input[name="modal_city_new"]').focus();
                        $("#new_error").text('Please Select City');
                        return false
                    }
                    if (req_method == "") {
                        $('input[name="modal_req_method_new"]').focus();
                        $("#new_error").text('Please Select Shipping Method');
                        return false
                    }

                    $.ajax({
                        url: "{{url('/Shipping/add-new')}}",
                        type: "POST",
                        data: {
                            shipping_name: shipname,
                            address, address,
                            phone: phone,
                            zip: zip,
                            country: country,
                            state: state,
                            city: city,
                            req_method: req_method,
                            comments: comments,
                            user_id:<?php echo $user->id; ?>,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            // alert('New Address added');
                            $("#addresscolumns").append(res);
                            $("#add_new_shipping").trigger("reset");
                            event.preventDefault();
                        }
                    });

                });
                //  })
                // on modal hide
                $('#add-new-modal').on('hide.bs.modal', function () {
                    $("#add_new_shipping").trigger("reset");
                })


                $(document).on('click', "#delete-item", function () {
                    $(this).addClass('delete-item-trigger-clicked');
                    var dl = $(".delete-item-trigger-clicked");
                    var row = dl.closest(".data-row");
                    var ship_id = row.children("#de").val();
                    event.preventDefault();
                    if (confirm("Are you sure you want to Delete Company Address ID: " + ship_id + '?')) {
                        $.ajax({
                            url: "{{url('/Shipping/delete')}}",
                            type: "POST",
                            data: {
                                ship_id: ship_id,
                                user_id:<?php echo $user->id; ?>,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                //   alert('Shipping Address Deleted');
                                $('.edit-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                                $('#ship_' + ship_id).remove();
                                event.preventDefault();
                            }
                        });
                    }
                })

                $(document).on('click', "#default", function () {
                    $(this).addClass('delete-item-trigger-clicked');
                    var dl = $(".delete-item-trigger-clicked");
                    var row = dl.closest(".data-row");
                    var ship_id = row.children("#de").val();
                    event.preventDefault();
                    if (confirm("Are you sure you want to set default address?")) {
                        $.ajax({
                            url: "{{url('/Shipping/default')}}",
                            type: "POST",
                            data: {
                                ship_id: ship_id,
                                user_id:<?php echo $user->id; ?>,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                alert('Default Shipping Address Updated');
                                $('.edit-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                                window.location.reload();
                                event.preventDefault();
                            }
                        });
                    }
                })


                //Get states of the country
                $('#modal_country_new').on('change', function () {
                    let idCountry = this.value;
                    $("#modal_state_new").html('');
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
                            $('#modal_state_new').html('<option value="">Select State</option>');
                            $.each(result.states, function (key, value) {
                                $("#modal_state_new").append('<option value="' + value
                                    .id + '">' + value.name + '</option>');
                            });
                            $('#modal_city_new').html('<option value="">Select City</option>');
                        }
                    });
                });
                $('#modal_country').on('change', function () {
                    let idCountry = this.value;
                    $("#modal_state").html('');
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
                            $('#modal_state').html('<option value="">Select State</option>');
                            $.each(result.states, function (key, value) {
                                $("#modal_state").append('<option value="' + value
                                    .id + '">' + value.name + '</option>');
                            });
                            $('#modal_city').html('<option value="">Select City</option>');
                        }
                    });
                });

                //Get cities from the states
                $('#modal_state_new').on('change', function () {
                    let idState = this.value;
                    $("#modal_city_new").html('');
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
                            $('#modal_city_new').html('<option value="">Select City</option>');
                            $.each(res.cities, function (key, value) {
                                $("#modal_city_new").append('<option value="' + value
                                    .id + '">' + value.name + '</option>');
                            });
                        }
                    });
                });
                $('#modal_state').on('change', function () {
                    let idState = this.value;
                    $("#modal_city").html('');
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
                            $('#modal_city').html('<option value="">Select City</option>');
                            $.each(res.cities, function (key, value) {
                                $("#modal_city").append('<option value="' + value
                                    .id + '">' + value.name + '</option>');
                            });
                        }
                    });
                });

            });


        </script>
    @endpush

@endsection
