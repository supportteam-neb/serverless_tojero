@extends('layouts.app')
@section('title', 'Admin Email Preferences')
@section('content')
    <style type="text/css">
        span.email-ids {
            float: left;
            padding: 4px;
            border: 1px solid #ccc;
            margin-right: 5px;
            padding-left: 10px;
            padding-right: 10px;
            margin-bottom: 5px;
            background: #f5f5f5;
            padding-top: 3px;
            padding-bottom: 3px;
            border-radius: 5px;
        }

        span.cancel-email {
            border: 1px solid #ccc;
            width: 18px;
            display: block;
            float: right;
            text-align: center;
            margin-left: 20px;
            border-radius: 49%;
            height: 18px;
            line-height: 15px;
            margin-top: 1px;
            cursor: pointer;
        }

        .email-id-row {
            border: 1px solid #ccc;
        }

        .col-sm-12.email-id-row input {
            border: 0px;
            outline: 0px;
        }

        span.to-input {
            display: block;
            float: left;
            padding-right: 11px;
        }

        .email-id-row {
            padding-top: 6px;
            padding-bottom: 7px;
            margin-top: 23px;
        }
    </style>
    <div class="container inner-main">
        <div class="">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">
                    Admin Email Preferences
                </div>
            </div>

            <div class="card-body" >
                <div id="alert_box" class="alert alert-success alert-dismissible fade show" role="alert"
                     style="display: none"></div>
                <?php
                $boats = [];
                foreach ($emailPreferencesBoats as $value) {
                    $boats[] = $value->email;
                }
                $parts = [];
                foreach ($emailPreferencesParts as $value) {
                    $parts[] = $value->email;
                }
                $warranty = [];
                foreach ($emailPreferencesWarranty as $value) {
                    $warranty[] = $value->email;
                }
                $marketplace = [];
                foreach ($emailPreferencesMarketplace as $value) {
                    $marketplace[] = $value->email;
                }

                ?>
                {{--                <form id="preference_form" action="" type="post" onsubmit="return stopRefresh(event)">--}}
                {{--                    <div class="form-group">--}}
                {{--                        <label for="boat">Boat Orders</label>--}}
                {{--                        <input type="email" class="form-control" id="boat" autocomplete="off"--}}
                {{--                               pattern="^([\w+-.%]+@[\w-\-.]+\.[A-Za-z]{2,4},*[\W]*)+$" multiple--}}
                {{--                               value="<?php echo implode(', ', $boats)?>">--}}
                {{--                    </div>--}}
                {{--                    <div class="form-group">--}}
                {{--                        <label for="part">Part Orders</label>--}}
                {{--                        <input type="email" class="form-control" id="part" autocomplete="off"--}}
                {{--                               pattern="^([\w+-.%]+@[\w-\-.]+\.[A-Za-z]{2,4},*[\W]*)+$" multiple--}}
                {{--                               value="{{ implode(', ', $parts) }}">--}}
                {{--                    </div>--}}
                {{--                    <div class="form-group">--}}
                {{--                        <label for="warranty">Warranty</label>--}}
                {{--                        <input type="email" class="form-control" id="warranty" autocomplete="off"--}}
                {{--                               pattern="^([\w+-.%]+@[\w-\-.]+\.[A-Za-z]{2,4},*[\W]*)+$" multiple--}}
                {{--                               value="{{ implode(', ', $warranty) }}">--}}
                {{--                    </div>--}}
                {{--                    <div class="col-sm-12 email-id-row">--}}
                {{--                        <span class="to-input">Boat</span>--}}
                {{--                        <div class="all-mail">--}}
                {{--                            <input multiple value="{{ implode(', ', $boats) }}"--}}
                {{--                                   type="email" name="boat" id="boat" class="enter-mail-id" placeholder="Enter the email id .." />--}}
                {{--                        </div>--}}
                {{--                    </div>--}}
                {{--                    <br>--}}
                {{--                    <button type="submit" class="btn btn-primary" id="preference_click">Submit</button>--}}
                {{--                </form>--}}
                <strong>{{$product_name}} Order</strong>
                <select class="form-control" multiple="multiple" id="boat" name="boat_order">
                    @foreach($boats as $value)
                        <option selected>{{ $value }}</option>
                    @endforeach
                </select>
                @if(@$tiers->parts_management == "Yes")
                <br><br>
                <strong>Part Order</strong>
                <select class="form-control" multiple="multiple" id="part" name="part_order">
                    @foreach($parts as $value)
                        <option selected>{{ $value }}</option>
                    @endforeach
                </select>
                @endif
                @if(@$tiers->warranty_management == "Yes")
                <br><br>
                <strong>Warranty</strong>
                <select class="form-control" multiple="multiple" id="warranty" name="warranty">
                    @foreach($warranty  as $value)
                        <option selected>{{ $value }}</option>
                    @endforeach
                </select>
                @endif
                <br><br>
                <strong>Marketplace</strong>
                <select class="form-control" multiple="multiple" id="marketplace" name="marketplace">
                    @foreach($marketplace  as $value)
                        <option selected>{{ $value }}</option>
                    @endforeach
                </select>
                <br><br>

                <button type="button" class="btn green-btn" id="preference_click">Submit</button>
            </div>
        </div>
    </div>
    @push('style')
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
    @endpush
    @push('scripts')
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script>
            function stopRefresh() {
                return false;
            }

            $(document).on('click', '.cancel-email', function () {
                $(this).parent().remove();
            });
            $(document).ready(function () {
                $('#boat').select2({
                    tags: true,
                });
                $('#part').select2({
                    tags: true,
                });
                $('#warranty').select2({
                    tags: true,
                });
                $('#marketplace').select2({
                    tags: true,
                });
                $('#preference_click').on('click', function (e) {
                    // if ($('#boat').val().length == '') {
                    //     alert('Boat Order can not be Empty or Invalid Format')
                    //     return false;
                    // }
                    // if ($('#part').val().length == '') {
                    //     alert('Part Order can not be Empty or Invalid Format')
                    //     return false;
                    // }
                    // if ($('#warranty').val().length == '') {
                    //     alert('Warranty can not be Empty or Invalid Format')
                    //     return false;
                    // }

                    $.ajax({
                        url: "{{url('/product/email-preferences/receive-order')}}",
                        type: 'POST',
                        data: {
                            boat: $('#boat').val(),
                            part: $('#part').val(),
                            warranty: $('#warranty').val(),
                            marketplace:$('#marketplace').val(),
                            _token: '{{csrf_token()}}'
                        },
                        success: function (result) {
                            $('#alert_box').show().text('Email Preferences Updated successfully.').delay(5000).fadeOut();
                        },
                        error: function (jqXHR, exception) {
                            if (jqXHR.status === 422) {
                                alert('Value is required');
                                //$('#alert_box').show().text('').delay(5000).fadeOut();
                            }
                            if (jqXHR.status === 500) {
                                alert('Everything should have at least one value for ');
                            }
                        }
                    });
                })
            });

            function IsEmail(email) {
                var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                if (!regex.test(email)) {
                    return false;
                } else {
                    return true;
                }
            }
        </script>
    @endpush
@endsection
