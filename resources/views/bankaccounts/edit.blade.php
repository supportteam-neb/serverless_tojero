@extends('layouts.app')
@section('title', 'Admin Edit Account')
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
                <div class="card-header" style="background: #232f3e !important;">Admin Edit Account
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('accounts.index') }}">Accounts</a>
                </span>
                </div>

                <div class="card-body">
                    <form action="{{ route('accounts.update',$accounts->id) }}" method="POST"   enctype="multipart/form-data">
                        @method('put')

                        @csrf
                        <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;">

                            <div class="form-group">
                                <strong>Currency:</strong>
                                <select name="currency" class="form-control" id="currency" required>

                                    <option value="">Select Currency</option>
                                    <option value="USD" {{ ($accounts->currency == "USD") ?'selected':'' }}>USD</option>
                                    <option value="AUD" {{ ($accounts->currency == "AUD") ?'selected':'' }}>AUD</option>

                                </select>
                            </div>

                            {{-- <div class="form-group">
                                 <strong>Account Alias:</strong>
                                 {!! Form::text('account_name_alias', $accounts->account_name_alias, array('placeholder' => 'Account Alias','class' => 'form-control','required' => 'required', 'id' => 'account_name_alias')) !!}
                             </div>--}}
                            {{--    <div class="form-group">
                                    <strong>Account Number:</strong>
                                    {!! Form::number('account_number', $accounts->account_number, array('placeholder' => 'Account Number','class' => 'form-control','required' => 'required', 'id' => 'account_number')) !!}
                                </div>--}}

                            <div class="form-group">
                                <strong>Account Alias:</strong>
                                {!! Form::text('account_name', $accounts->account_name, array('placeholder' => 'Account Name','class' => 'form-control','required' => 'required', 'id' => 'account_name')) !!}
                            </div>



                            {{--  <div class="form-group">
                                  <strong>Bank Name:</strong>
                                  {!! Form::text('bank_name', $accounts->bank_name, array('placeholder' => 'Bank Name','class' => 'form-control','required' => 'required', 'id' => 'bank_name')) !!}
                              </div>--}}

                            <br />
                            <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;{{($accounts->currency == "USD") ?'display:block;':'display:none;'}}" id="showusd">
                                <h1 class="tagline">Bank Details USD</h1>
                                <div class="form-group">
                                    <strong>Account Name:</strong>

                                    <input  name="account_name_usd" type="text" class="form-control" value="{{ $accounts->account_name_usd }}" >
                                </div>

                                <div class="form-group">
                                    <strong>Bank:</strong>

                                    <input  name="bank_name_usd" type="text" class="form-control" value="{{ $accounts->bank_name }}" >
                                </div>

                                <div class="form-group">
                                    <strong>Bank Address:</strong>

                                    <input  name="bank_address" type="text" class="form-control" value="{{ $accounts->bank_address }}" >
                                </div>

                                <div class="form-group">
                                    <strong>SWIFT Code:</strong>
                                    <input  name="swift_code" type="text" class="form-control" value="{{ $accounts->swift_code }}" >
                                </div>

                                <div class="form-group">
                                    <strong>Bank ABA or Routing:</strong>

                                    <input  name="bank_aba_routing" type="text" class="form-control" value="{{ $accounts->bank_aba_routing }}" >
                                </div>

                                <div class="form-group">
                                    <strong>Account:</strong>

                                    <input  name="account_number_usd" type="text" class="form-control" value="{{ $accounts->account_number }}" >
                                </div>

                                <div class="form-group">
                                    <strong>Beneficiary Address:</strong>

                                    <input  name="beneficiary" type="text" class="form-control" value="{{ $accounts->beneficiary }}" >
                                </div>
                            </div>

                            <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;{{($accounts->currency == "AUD") ?'display:block;':'display:none;'}}" id="showaud">
                                <h1 class="tagline">Bank Details AUD</h1>
                                <div class="form-group">
                                    <strong>Account Name:</strong>

                                    <input  name="account_name_aud" type="text" class="form-control" value="{{ $accounts->account_name_aud }}" >
                                </div>

                                <div class="form-group">
                                    <strong>Bank:</strong>

                                    <input  name="bank_name" type="text" class="form-control" value="{{ $accounts->bank_name }}" >
                                </div>

                                <div class="form-group">
                                    <strong>BSB:</strong>
                                    <input  name="bsb" type="text" class="form-control" value="{{ $accounts->bsb }}" >
                                </div>

                                <div class="form-group">
                                    <strong>Account:</strong>

                                    <input  name="account_number" type="text" class="form-control" value="{{ $accounts->account_number }}" >
                                </div>

                                <div class="form-group">
                                    <strong>Beneficiary Address:</strong>

                                    <input  name="beneficiary_aud" type="text" class="form-control" value="{{ $accounts->beneficiary_aud }}" >
                                </div>
                            </div>

                        </div>



                        <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                        <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close
                        </button>
                        <a class="btn red-btn" href="{{ route('accounts.index') }}">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $('#currency').select2({
            placeholder: "Select Currency",
            closeOnSelect: true,
            templateResult: function(data) {
                return data.text;
            },
            sorter: function(data) {
                return data.sort(function(a, b) {
                    return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                });
            }
        });

        $(document).on('change', "#currency", function () {

            var currency = $('#currency').val();
            if(currency === "USD")
            {
                $('#showusd').css('display', 'block');
                $('#showaud').css('display', 'none');
            }
            if(currency === "AUD")
            {
                $('#showaud').css('display', 'block');
                $('#showusd').css('display', 'none');

            }

        });

    </script>
@endsection
