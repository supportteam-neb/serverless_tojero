@extends('layouts.app')
@section('title', 'Create User')
@section('content')

    <div class="container">
        <style type="text/css">
            i:hover {
                cursor: pointer;
            }
        </style>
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
                <div class="card-header">Create user
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('user.companyindex') }}">Users</a>
                </span>
                </div>

                <div class="card-body">
                    {!! Form::open(array('route' => 'user.storecompanyuser','method'=>'POST')) !!}
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label for="name"><strong>Name</strong></label>
                            <input type="text" placeholder="Name" class="form-control" id="name" required name="name"
                                   value="{{ old('name') }}"/>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="email"><strong>Email</strong></label>
                            <input placeholder="Email" class="form-control" id="email" name="email" type="text" required
                                   value="{{ old('email') }}">
                        </div>

                        <div class="form-group col-md-12">
                            <label for="password"><strong>Password</strong></label>
                            <div class="form-label-group input-group">
                                <input name="password" type="password" id="t1" class="form-control password" placeholder="Password" required
                                       pattern="^(?=.*?[A-Z])(?=(.*[a-z]){1,})(?=(.*[\d]){1,})(?=(.*[\W]){1,})(?!.*\s).{8,}$">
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

<!--                        <div class="form-group col-md-12">
                            <label for="address">Address[1]</label>
                            <input type="text" class="form-control" id="address" placeholder="Area, Building"
                                   name="address" value="{{ old('address') }}" required>
                        </div>



                        <div class="form-group col-md-12">
                            <label for="country">Country</label>
                            <select id="country" class="form-control" name="country" required>
                                <option value="">Select Country</option>
                                @foreach ($countries as $data)
                                    <option value="{{$data->id}}">
                                        {{$data->name}}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="inputZip">Zip</label>
                            <input type="text" class="form-control" id="inputZip" name="zip" value="{{ old('zip') }}"
                                   placeholder="Zip" required>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="phone">Phone</label>
                            <input type="text" class="form-control" id="phone" placeholder="Phone" name="phone"
                                   value="{{ old('phone') }}" required>
                        </div>-->



                        <div class="form-group col-md-12" style="text-align: center;"><br />
                            <button name="redirect" type="submit" class="btn green-btn" value="off" id="boats">Submit</button>
                            <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                            <a class="btn red-btn" href="{{ route('user.companyindex') }}">Cancel</a>
                        </div>
                        {!! Form::close() !!}
                    </div>


                </div>
            </div>
        </div>
    </div>
    @push('scripts')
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
        });
    </script>
    @endpush
@endsection
