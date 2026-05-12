@extends('layouts.app')
@section('title', 'Admin View Model')
@section('content')

    <div class="container inner-main">
        <div class="">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin View Model
                    <span class="float-right">
{{--                        <button id="print_all_a" class="btn btn-primary" onclick="">Print</button>--}}
                        <a class="btn btn-primary green-btn" href="{{ route('admin-view-model.index') }}">Reset</a>
                        <a class="btn btn-primary green-btn" href="" id="print_paid" target="_blank"
                           style="display: none">Print</a>
                    </span>
                </div>
                <div class="card-body">
                    <button class="scroll1" onclick="tobottom()"><i class="fa fa-angle-down"></i></button>
                    <div class="form-group">
                        <select id="boats" class="form-control" name="boats">
                            <option value="">Select {{$product_name}}</option>
                            @foreach($boats as $boat)
                                <option value="{{ $boat->id }}">{{ $boat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <select id="years" class="form-control"></select>
                    </div>
                    <div class="form-group">
                        <select id="models" class="form-control"></select>
                    </div>
                    <div class="form-group" id="flagcheck" style="display: none;">

                            <input type="checkbox" id="flags" name="flags"  />
                            <label for="scales">Flag</label>

                       {{-- <select id="flags" class="form-control"></select>--}}
                    </div>
                    {{--<div class="form-group" id="show_base_price"></div>--}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="show_base_table" style="display: none">
                            <thead class="thead-dark">
                            <tr style="background: #1a4d80;color: #ffffff">
                                <td colspan="7">Base Price</td>
                            </tr>
                            </thead>
                            <tr>
                                <td width="63%" style="">Description</td>
                                <td width="13%" style="">Part Number</td>
                                <td width="6%" style="">Take%</td>
                                <td width="5%" style="" class="text-right">Dealer Price</td>
                                <td width="5%" style="" class="text-right">Retail Price</td>

                                <td width="4%" style="">View</td>
                                <td width="4%" style="">Flag</td>
                            </tr>
                            <tr id="show_other"></tr>
                        </table>
                        <table class="table table-bordered table-hover table-form" id="order"></table>
                    </div>
                    <div class="text-center"></div>
                </div>
                <div id="jsScroll" class="scroll" onclick="scrollToTop();">
                    <i class="fa fa-angle-up"></i>
                </div>
            </div>
        </div>

    </div>

            <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            @push('style')
                <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
                    <style>
                        .carousel-control-prev-icon {
                            position: relative;
                        }
                        .carousel-control-prev-icon::before {
                            background-color: rgba(0, 0, 0, 0.7);
                            position: absolute;
                            width: 30px !important;
                            height: 40px !important;
                            color: ;
                            content: '';
                            top: -10px;
                            left: -3px;
                            z-index: -99;
                        }
                        .carousel-control-next-icon {
                            position: relative;
                        }
                        .carousel-control-next-icon::before {
                            background-color: rgba(0, 0, 0, 0.7);
                            position: absolute;
                            width: 30px !important;
                            height: 40px !important;
                            color: ;
                            content: '';
                            top: -10px;
                            left: -5px;
                            z-index: -99;
                        }
                    </style>
            @endpush
            @push('scripts')
                <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
                    <script src='https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.5/jquery-ui.min.js'></script>
                <script>
                    $('#boats').select2({
                        placeholder: "Select {{$product_name}}",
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
                    $('#years').select2({
                        placeholder: "Select Year",
                        width: "resolve",
                        templateResult: function (data) {
                            return data.text;
                        },
                        // sorter: function (data) {
                        //     return data.sort(function (a, b) {
                        //         return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                        //     });
                        // }
                    });
                    $('#models').select2({
                        placeholder: "Select Model",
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

                </script>
            @endpush
            <script>



                $(document).ready(function () {

                    function numberFormat(amount) {
                        if (amount == null || isNaN(amount)) return '$0.00';
                        return '$' + Number(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    }

                    /*$(document)
                        .ajaxStart(function(){
                            $("#overlay").fadeIn();
                        })
                        .ajaxStop(function(){
                            $("#overlay").fadeOut();
                        });*/
                    $('#boats').on('change', function () {
                        var idBoat = this.value;
                        $("#years").html('');
                        $.ajax({
                            url: "{{url('/product/admin-view-fetch-years')}}",
                            type: "POST",
                            data: {
                                boat_id: idBoat,
                                _token: '{{csrf_token()}}'
                            },
                            dataType: 'json',
                            success: function (result) {

                                ///console.log(result);
                                $('#years').html('<option value="">Select Year</option>');
                                $.each(result.years, function (key, value) {
                                    $("#years").append('<option value="' + value
                                        .id + '">' + value.year + '</option>');
                                });
                                $('#models').html('<option value="">Select Model</option>');
                            }
                        });
                    });
                    $('#years').on('change', function () {
                        var idYears = this.value;
                        var idBoat = $('#boats').val();
                        $("#models").html('');
                        $.ajax({
                            url: "{{url('/product/admin-view-models')}}",
                            type: "POST",
                            data: {
                                year_id: idYears,
                                boat_id: idBoat,
                                _token: '{{csrf_token()}}'
                            },
                            dataType: 'json',
                            success: function (res) {
                                $('#models').html('<option value="">Select Model</option>');
                                $.each(res.models, function (key, value) {
                                    $("#models").append('<option value="' + value
                                        .id + '">' + value.name + '</option>');
                                });
                            }
                        });
                    });
                    $('#models').on('change', function () {

                        $("#flagcheck").css("display", "block");



                        var idBoat = $('#boats').val()
                        var idYears = $('#years').val()
                        var idModels = $('#models').val()
var flag = 0;
                        $('#tbl-form .text-center').html('');
                        $("#order").html('');
                        $('#tbl-form').html();
                        //console.log(idBoat)
                        $('#display_none').show();
                        $('#unique_id').val('');
                        $('#po').val('');
                        $('#show_other').empty();

                        //Print btn
                        $('#print_paid').show();
                        $('#print_paid').attr('href', '/admin-price-list/print/' + idModels);


                        let boat_option = $('#boats option:selected').text().replace('Boats', '');
                        let boat_year = $('#years option:selected').text();
                        let boat_models = $('#models option:selected').text();

                        $.ajax({
                            url: '/product/admin-view-fetch-models-optionnew',
                            type: 'POST',
                            data: {
                                model_id: idModels,
                                boat_id: idBoat,
                                year_id: idYears,
                                flag: flag,
                            },
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (res) {


                                $('#show_base_table').css('display', 'inline-table');
                                $('#show_base_price').text('Base Price: $' + res.percentage);
                                $('#show_other').append(
                                    '<td width="63%" style="">' + boat_option + ' ' + boat_year + ' ' + boat_models + '</td>'  +
                                    '<td width="4%" style=""></td>' +
                                    '<td width="6%" style=""></td>' +
                                    '<td width="5%" class="text-right" style="">' + numberFormat(res.dealer_price) + '</td>' +
                                    '<td width="5%" class="text-right" style="">' + numberFormat(res.retail_price) + '</td>' +
                                    '<td width="13%" style=""></td>' +
                                    '<td width="4%" style=""></td>'
                                );


                                $.each(res.models_specs, function (key, value) {

                                    var show_model_clip_images = '';
                                    if (value.imagescount > 0) {
                                        show_model_clip_images = '<span style="margin-left: 20px;"><a id="show-image-model-slider" data-item-id="' + value.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: white;" ><i class="fas fa-paperclip"></i></a></span>'
                                    }

                                    $('#order').append('<thead class="thead-dark"><tr><th colspan="7">' + value.name + show_model_clip_images +'</th></tr></thead>');
                                    $('#order').append('<tr>' +
                                        '<td width="63%" style="">Description</td>'  +
                                        '<td width="4%" style="">Part Number</td>' +
                                        '<td width="6%" style="">Take%</td>' +
                                        '<td width="5%" class="text-right" style="">Dealer Price</td>' +
                                        '<td width="5%" class="text-right" style="">Retail Price</td>' +
                                        '<td width="13%" style="">View</td>' +
                                        '<td width="4%" style="">Flag</td>' +
                                        '</tr>');
                                    $.each(value.specs, function (k, v) {

                                        v.dealer_cost = v.dealer_cost ?? 0;
                                        v.retail_price = v.retail_price ?? 0;
                                        let checked_view;
                                        let flag_view;
                                        if (v.view == 1) {
                                            checked_view = '<input type="checkbox" checked disabled>';
                                        } else {
                                            checked_view = '<input type="checkbox" disabled>';
                                        }
                                        if (v.flag == 1) {
                                            flag_view = '<input type="checkbox" checked disabled>';
                                        } else {
                                            flag_view = '<input type="checkbox" disabled>';
                                        }

                                        var take = (v.take_percent * 100);
                                        let part_number = v.part_number;
                                        if (v.part_number == null) {
                                            part_number = '';
                                        }

                                        var show_clip_images = '';
                                        if (v.imagescount > 0) {
                                            show_clip_images = '<span style="float: right"><a id="show-image-slider" data-item-id="' + v.id + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>'
                                        }
                                        $('#order').append('<tr id="' + v.id + '">' +
                                            '<td width="63%" style="">' + v.description +
                                            (v.solid_color
                                                    ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                    : ''
                                            )  +  show_clip_images +'</td>'
                                            +
                                            '<td width="13%" style="">' + part_number + '</td>' + '' +
                                            '<td width="6%" style="">' + parseFloat((take.toFixed(2))) + '%</td>' + '' +
                                            '<td width="5%" class="text-right" style="">' + numberFormat(v.dealer_cost) + '</td>' +
                                            '<td width="5%" class="text-right" style="">' + numberFormat(v.retail_price) + '</td>' +
                                            '<td width="4%" style="">' + checked_view + '</td>' +
                                            '<td width="4%" style="">' + flag_view + '</td>' +
                                            '</tr>');


                                        let per = res.per / 100;
                                        $.each(v.child_models, function (k, x) {

                                            var show_model_child_clip_images = '';
                                            if (x.imagescount > 0) {
                                                show_model_child_clip_images = '<span style="margin-left: 20px;"><a id="show-image-model-child-slider" data-item-id="' + x.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: white;" ><i class="fas fa-paperclip"></i></a></span>'
                                            }

                                            let table = '<tr><td><table style="padding: 5px" class="table table-bordered table-hover">';
                                            table = ('<thead class="thead-dark spacing"><tr><th colspan="7">' + x.name + show_model_child_clip_images +'</th></tr>');


                                            table += ('<tr>' +
                                                '<td width="63%" style="">Description</td>' +
                                                '<td width="13%" style="">Part Number</td>' +
                                                '<td width="6%" style="">Take%</td>' +
                                                '<td width="5%" class="text-right" style="">Dealer Price</td>' +
                                                '<td width="5%" class="text-right" style="">Retail Price</td>' +
                                                '<td width="4%" style="">View</td>' +
                                                '<td width="4%" style="">Flag</td>' +
                                                '</tr>');
                                            //console.log(x.name)
                                            $.each(x.child_model_specs, function (y, z) {
                                                let trailer_show_view;
                                                let trailer_show_flag;

                                                var show_clip_child_images = '';
                                                if (z.imagescount > 0) {
                                                    show_clip_child_images = '<span style="float: right"><a id="show-child-image-slider" data-item-id="' + z.id + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>'
                                                }

                                                if (z.view == 1) {
                                                    trailer_show_view = '<input type="checkbox" checked disabled>';
                                                } else {
                                                    trailer_show_view = '<input type="checkbox" disabled>';
                                                }
                                                if (z.flag == 1) {
                                                    trailer_show_flag = '<input type="checkbox" checked disabled>';
                                                } else {
                                                    trailer_show_flag = '<input type="checkbox" disabled>';
                                                }
                                                let dealer = parseFloat(z.dealer_cost);
                                                let retail = parseFloat(z.retail_price);
                                                let per = parseFloat(z.take_percent);
                                                table += ('<tr class="' + z.id + '"><td width="63%" style="">' + z.description + show_clip_child_images +'</td>'  +
                                                    '<td width="13%" style="">' + z.part_number + '</td>' +
                                                    '<td width="6%" style="">' + (per.toFixed(2)) + '</td>' +
                                                    '<td width="5%" class="text-right" style="">' + numberFormat(dealer) + '</td>' +
                                                    '<td width="5%" class="text-right" style="">' + numberFormat(retail) + '</td>' +
                                                    '<td width="4%" style="">' + trailer_show_view + '</td>' +
                                                    '<td width="4%" style="">' + trailer_show_flag + '</td>' +
                                                    '</tr>');
                                            });
                                            table += ('</thead></table></td></tr>');

                                            $('#' + v.id).after(table);
                                        });


                                    });
                                });
                            }
                        });


                    });
                    $('#flags').on('change', function () {
                        var flag = '';
                        if ($(this).is(':checked')) {
                           flag = 1;
                        }
                        else {
                            flag = 0;
                        }
                        var idBoat = $('#boats').val()
                        var idYears = $('#years').val()
                        var idModels = $('#models').val()

                        $('#tbl-form .text-center').html('');
                        $("#order").html('');
                        $('#tbl-form').html();
                        //console.log(idBoat)
                        $('#display_none').show();
                        $('#unique_id').val('');
                        $('#po').val('');
                        $('#show_other').empty();

                        //Print btn
                        $('#print_paid').show();
                        $('#print_paid').attr('href', '/admin-price-list/print/' + idModels);


                        let boat_option = $('#boats option:selected').text().replace('Boats', '');
                        let boat_year = $('#years option:selected').text();
                        let boat_models = $('#models option:selected').text();

                        $.ajax({
                            url: '/product/admin-view-fetch-models-optionnew',
                            type: 'POST',
                            data: {
                                model_id: idModels,
                                boat_id: idBoat,
                                year_id: idYears,
                                flag: flag,
                            },
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (res) {


                                $('#show_base_table').css('display', 'inline-table');
                                $('#show_base_price').text('Base Price: $' + res.percentage);
                                $('#show_other').append(
                                    '<td width="63%" style="">' + boat_option + ' ' + boat_year + ' ' + boat_models + '</td>'  +
                                    '<td width="4%" style=""></td>' +
                                    '<td width="6%" style=""></td>' +
                                    '<td width="5%" class="text-right" style="">' + numberFormat(res.dealer_price) + '</td>' +
                                    '<td width="5%" class="text-right" style="">' + numberFormat(res.retail_price) + '</td>' +
                                    '<td width="13%" style=""></td>' +
                                    '<td width="4%" style=""></td>'
                                );


                                $.each(res.models_specs, function (key, value) {

                                    var show_model_clip_images = '';
                                    if (value.imagescount > 0) {
                                        show_model_clip_images = '<span style="margin-left: 20px;"><a id="show-image-model-slider" data-item-id="' + value.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: white;" ><i class="fas fa-paperclip"></i></a></span>'
                                    }

                                    $('#order').append('<thead class="thead-dark"><tr><th colspan="7">' + value.name + show_model_clip_images +'</th></tr></thead>');
                                    $('#order').append('<tr>' +
                                        '<td width="63%" style="">Description</td>'  +
                                        '<td width="4%" style="">Part Number</td>' +
                                        '<td width="6%" style="">Take%</td>' +
                                        '<td width="5%" class="text-right" style="">Dealer Price</td>' +
                                        '<td width="5%" class="text-right" style="">Retail Price</td>' +
                                        '<td width="13%" style="">View</td>' +
                                        '<td width="4%" style="">Flag</td>' +
                                        '</tr>');
                                    $.each(value.specs, function (k, v) {
                                        let checked_view;
                                        let flag_view;
                                        if (v.view == 1) {
                                            checked_view = '<input type="checkbox" checked disabled>';
                                        } else {
                                            checked_view = '<input type="checkbox" disabled>';
                                        }
                                        if (v.flag == 1) {
                                            flag_view = '<input type="checkbox" checked disabled>';
                                        } else {
                                            flag_view = '<input type="checkbox" disabled>';
                                        }

                                        var take = (v.take_percent * 100);
                                        let part_number = v.part_number;
                                        if (v.part_number == null) {
                                            part_number = '';
                                        }

                                        var show_clip_images = '';
                                        if (v.imagescount > 0) {
                                            show_clip_images = '<span style="float: right"><a id="show-image-slider" data-item-id="' + v.id + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>'
                                        }
                                        $('#order').append('<tr id="' + v.id + '">' +
                                            '<td width="63%" style="">' + v.description  +
                                            (v.solid_color
                                                    ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                    : ''
                                            )  +  show_clip_images +'</td>'
                                            +
                                            '<td width="13%" style="">' + part_number + '</td>' + '' +
                                            '<td width="6%" style="">' + parseFloat((take.toFixed(2))) + '%</td>' + '' +
                                            '<td width="5%" class="text-right" style="">' + numberFormat(dealer_cost) + '</td>' +
                                            '<td width="5%" class="text-right" style="">' + numberFormat(retail_price) + '</td>' +
                                            '<td width="4%" style="">' + checked_view + '</td>' +
                                            '<td width="4%" style="">' + flag_view + '</td>' +
                                            '</tr>');


                                        let per = res.per / 100;
                                        $.each(v.child_models, function (k, x) {

                                            var show_model_child_clip_images = '';
                                            if (x.imagescount > 0) {
                                                show_model_child_clip_images = '<span style="margin-left: 20px;"><a id="show-image-model-child-slider" data-item-id="' + x.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: white;" ><i class="fas fa-paperclip"></i></a></span>'
                                            }

                                            let table = '<tr><td><table style="padding: 5px" class="table table-bordered table-hover">';
                                            table = ('<thead class="thead-dark spacing"><tr><th colspan="7">' + x.name + show_model_child_clip_images +'</th></tr>');


                                            table += ('<tr>' +
                                                '<td width="63%" style="">Description</td>' +
                                                    '<td width="13%" style="">Part Number</td>' +
                                                '<td width="6%" style="">Take%</td>' +
                                                '<td width="5%" class="text-right" style="">Dealer Price</td>' +
                                                '<td width="5%" class="text-right" style="">Retail Price</td>' +
                                                '<td width="4%" style="">View</td>' +
                                                '<td width="4%" style="">Flag</td>' +
                                                '</tr>');
                                            //console.log(x.name)
                                            $.each(x.child_model_specs, function (y, z) {
                                                let trailer_show_view;
                                                let trailer_show_flag;

                                                var show_clip_child_images = '';
                                                if (z.imagescount > 0) {
                                                    show_clip_child_images = '<span style="float: right"><a id="show-child-image-slider" data-item-id="' + z.id + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>'
                                                }

                                                if (z.view == 1) {
                                                    trailer_show_view = '<input type="checkbox" checked disabled>';
                                                } else {
                                                    trailer_show_view = '<input type="checkbox" disabled>';
                                                }
                                                if (z.flag == 1) {
                                                    trailer_show_flag = '<input type="checkbox" checked disabled>';
                                                } else {
                                                    trailer_show_flag = '<input type="checkbox" disabled>';
                                                }
                                                let dealer = parseFloat(z.dealer_cost);
                                                let retail = parseFloat(z.retail_price);
                                                let per = parseFloat(z.take_percent);
                                                table += ('<tr class="' + z.id + '"><td width="63%" style="">' + z.description + show_clip_child_images +'</td>'  +
                                                    '<td width="13%" style="">' + z.part_number + '</td>' +
                                                    '<td width="6%" style="">' + (per.toFixed(2)) + '</td>' +
                                                    '<td width="5%" class="text-right" style="">' + numberFormat(dealer) + '</td>' +
                                                    '<td width="5%" class="text-right" style="">' + numberFormat(retail) + '</td>' +
                                                    '<td width="4%" style="">' + trailer_show_view + '</td>' +
                                                    '<td width="4%" style="">' + trailer_show_flag + '</td>' +
                                                    '</tr>');
                                            });
                                            table += ('</thead></table></td></tr>');

                                            $('#' + v.id).after(table);
                                        });


                                    });
                                });
                            }
                        });


                    });


                    // Function to get URL parameters
                    function getUrlParams() {
                        var params = new URLSearchParams(window.location.search);
                        return {
                            boat: params.get('boat'),
                            year: params.get('year'),
                            model: params.get('model'),
                            flag: params.get('flag')
                        };
                    }

// Function to set dropdowns based on URL params
                    function setDropdownsFromUrl() {
                        var params = getUrlParams();

                        if (params.boat) $('#boats').val(params.boat).trigger('change');

                        // Delay year setting until boat AJAX is complete
                        if (params.year) {
                            var checkYearInterval = setInterval(function() {
                                if ($('#years option').length > 1) {
                                    $('#years').val(params.year).trigger('change');
                                    clearInterval(checkYearInterval);
                                }
                            }, 100);
                        }

                        // Delay model setting until years AJAX is complete
                        if (params.model) {
                            var checkModelInterval = setInterval(function() {
                                if ($('#models option').length > 1) {
                                    $('#models').val(params.model).trigger('change');
                                    clearInterval(checkModelInterval);
                                }
                            }, 100);
                        }

                        // Set flag checkbox
                        if (params.flag !== null) {
                            $('#flags').prop('checked', params.flag == 1).trigger('change');
                        }
                    }

// Update URL on change
                    function updatePageUrl() {
                        var idBoat = $('#boats').val();
                        var idYears = $('#years').val();
                        var idModels = $('#models').val();
                        var flag = $('#flags').is(':checked') ? 1 : 0;

                        var params = new URLSearchParams();
                        if(idBoat) params.set('boat', idBoat);
                        if(idYears) params.set('year', idYears);
                        if(idModels) params.set('model', idModels);
                        params.set('flag', flag);

                        var newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?' + params.toString();
                        history.replaceState(null, '', newUrl);
                    }

// Bind change events
                    $('#boats, #years, #models, #flags').on('change', updatePageUrl);

// Initialize on page load

                        setDropdownsFromUrl();





                    // on modal hide
                    $('#lightbox4').on('hide.bs.modal', function () {
                        $('.image-item-trigger-clicked').removeClass('image-item-trigger-clicked')

                    })


                });
            </script>



                <div id="lightbox4" class="modal fade" role="dialog" style="display: none;" aria-hidden="true">
                    <div class="modal-dialog modal-lg modalCenter" role="document">
                        <!--modal-xl modal-lg-->
                        <div class="modal-content">
                            <div class="modal-body">
                                <div id="demoslider" class="carousel slide" data-ride="carousel">


                                </div>
                            </div>
                        </div>
                    </div>

                </div>
@endsection

