@extends('layouts.app')
@section('title', 'Admin Create Manufacturer')
@section('content')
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
                <div class="card-header" style="background: #232f3e !important;">Admin Create Manufacturer
                    <span class="float-right">
                    <a class="btn green-btn" href="{{ route('manufacturer.index') }}">Manufacturer</a>
                </span>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('manufacturer.store')  }}"
                          enctype="multipart/form-data" id="boat_module">
                        @csrf

                        @method('POST')
                        <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;">
                        <div class="form-group">
                            <strong>Name:</strong>

                            <input  name="name" type="text" class="form-control" required>
                        </div>
                        <br />
                        <div class="form-group">
                            <strong>
                                Logo:</strong>

                            <input name="part_logo" type="file" required class="form-control">

                        </div>

                            <div class="form-group">
                                <strong>Full Company Name:</strong>

                                <input  name="fullcompany" type="text" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <strong>Phone Number:</strong>

                                <input  name="phone" type="text" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <strong>Email Address:</strong>

                                <input  name="email_address" type="text" class="form-control" required>
                            </div>
                        </div>

                        <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;">
                            <h1 class="tagline">Remittance Address</h1>
                            <div class="form-group">
                                <strong>Company Name:</strong>

                                <input  name="company" type="text" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <strong>Address:</strong>

                                <input  name="address" type="text" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <strong>ABN:</strong>

                                <input  name="abn" type="text" class="form-control" required>
                            </div>
                        </div>

                       {{-- <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;">
                            <h1 class="tagline">Bank Details USD</h1>
                            <div class="form-group">
                                <strong>Account Name:</strong>

                                <input  name="account_name" type="text" class="form-control" required>
                            </div>


                            <div class="form-group">
                                <strong>Bank:</strong>

                                <input  name="bank" type="text" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <strong>Bank Address:</strong>

                                <input  name="bank_address" type="text" class="form-control" required>
                            </div>


                            <div class="form-group">
                                <strong>SWIFT Code:</strong>

                                <input  name="swift_code" type="text" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <strong>Bank ABA or Routing:</strong>

                                <input  name="bank_aba_routing" type="text" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <strong>Account:</strong>

                                <input  name="account" type="text" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <strong>Beneficiary Address:</strong>

                                <input  name="beneficiary" type="text" class="form-control" required>
                            </div>
                        </div>

                        <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;">
                            <h1 class="tagline">Bank Details AUD</h1>
                            <div class="form-group">
                                <strong>Account Name:</strong>

                                <input  name="account_name_aud" type="text" class="form-control" required>
                            </div>


                            <div class="form-group">
                                <strong>Bank:</strong>

                                <input  name="bank_aud" type="text" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <strong>BSB:</strong>

                                <input  name="bsb" type="text" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <strong>Account:</strong>

                                <input  name="account_aud" type="text" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <strong>Beneficiary Address:</strong>

                                <input  name="beneficiary_aud" type="text" class="form-control" required>
                            </div>
                        </div>--}}

                        @if(count($bankaccountsusd) > 0)
                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong>Bank Account USD</strong>
                                    <select id="bankaccount_id" class="form-control" name="bankaccount_id" required>
                                        <option value="">Select Bank Account</option>
                                        @foreach ($bankaccountsusd as $data)
                                            <option
                                                value="{{$data->id}}">
                                                {{$data->account_name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif
                        @if(count($bankaccountsaud) > 0)
                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong>Bank Account AUD</strong>
                                    <select id="bankaccountaud_id" class="form-control" name="bankaccountaud_id" required>
                                        <option value="">Select Bank Account</option>
                                        @foreach ($bankaccountsaud as $data)
                                            <option
                                                value="{{$data->id}}">
                                                {{$data->account_name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif
                            @if(@$tiers->xero_integration == "Yes")
                                <div class="form-group">
                                    <strong>Xero Organisation</strong>
                                    <select id="xero_id" class="form-control" name="xero_id" required>
                                        <option value="">Select Xero</option>
                                        @foreach ($xeroorganisations as $data)
                                            <option
                                                    value="{{$data->id}}">
                                                {{$data->tenant_name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                        @endif

                        <br />

                        <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                        <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                        <a class="btn red-btn" href="{{ route('manufacturer.index') }}">Cancel</a>


                    </form>

<!--                    {!! Form::open(array('route' => 'manufacturer.store', 'method'=>'POST')) !!}
                    <div class="form-group">
                        <strong>Name:</strong>
                        {!! Form::text('name', null, array('placeholder' => 'Name', 'class' => 'form-control')) !!}
                    </div>

                    <button name="redirect" value="off" type="submit" class="btn green-btn">Submit</button>
                    <button name="redirect" value="on" type="submit" class="btn green-btn">Submit and Close</button>
                    <a class="btn red-btn" href="{{ route('manufacturer.index') }}">Cancel</a>
                    {!! Form::close() !!}-->
                </div>
            </div>
        </div>
    </div>

@endsection
