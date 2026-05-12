@extends('layouts.app')
@section('title', $product_name.' Price List')
@section('content')

    <div class="container inner-main">
        <div class="">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">{{$product_name}} Price List
                    <span class="float-right">
{{--                        <button id="print_all_a" class="btn btn-primary" onclick="">Print</button>--}}
                        <a class="btn btn-primary green-btn" href="{{ route('view-model.index') }}">Reset</a>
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
                    <div class="form-group">
                        <select id="permission" class="form-control" multiple></select>
                    </div>
                    {{--<div class="form-group" id="show_base_price"></div>--}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="show_base_table" style="display: none">
                            <thead class="thead-dark">
                            <tr id="top_header" style="background: #1a4d80;color: #ffffff">

                            </tr>
                            </thead>
                            <tr id="show_header">

                            </tr>
                            <tr id="show_other"></tr>
                        </table>
                        <table class="table table-bordered table-hover table-form" id="order"></table>
                    </div>
                    <div class="text-center"></div>
                </div>

            </div>
                <div id="jsScroll" class="scroll" onclick="scrollToTop();">
                    <i class="fa fa-angle-up"></i>
                </div>
        </div>
    </div>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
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
            $('#permission').select2({
                placeholder: "Select Price Model",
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

            // ---- Update URL when any field changes ----
            function updatePageUrl() {
                var idBoat = $('#boats').val();
                var idYears = $('#years').val();
                var idModels = $('#models').val();
                var idPermission = $('#permission').val();


                var params = new URLSearchParams();
                if (idBoat) params.set('boat', idBoat);
                if (idYears) params.set('year', idYears);
                if (idModels) params.set('model', idModels);
                if (idPermission) params.set('permission', idPermission);


                var newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?' + params.toString();
                history.replaceState(null, '', newUrl);
            }

// ---- Bind to all filters ----
            $('#boats, #years, #models, #permission, #flags').on('change', updatePageUrl);

// ---- Restore state from URL on page load ----
            $(document).ready(function () {
                var params = new URLSearchParams(window.location.search);
                var boatParam = params.get('boat');
                var yearParam = params.get('year');
                var modelParam = params.get('model');
                var permissionParam = params.get('permission');



                // restore boat (triggers years AJAX)
                if (boatParam) {
                    $('#boats').val(boatParam).trigger('change');
                }

                // restore year after years AJAX
                if (yearParam) {
                    $(document).on('ajaxComplete', function (event, xhr, settings) {
                        if (settings.url.includes('fetch-years')) {
                            $('#years').val(yearParam).trigger('change');
                        }
                    });
                }

                // restore model after models AJAX
                if (modelParam) {
                    $(document).on('ajaxComplete', function (event, xhr, settings) {
                        if (settings.url.includes('fetch-models')) {
                            $('#models').val(modelParam).trigger('change');
                        }
                    });
                }

                // restore permission after price-model AJAX
                if (permissionParam) {
                    $(document).on('ajaxComplete', function (event, xhr, settings) {
                        if (settings.url.includes('fetch-price-model')) {
                            $('#permission').val(permissionParam).trigger('change');
                        }
                    });
                }
            });


            $('#boats').on('change', function () {
                var idBoat = this.value;
                $("#years").html('');
                $.ajax({
                    url: "{{url('/product/view-model/fetch-years')}}",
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
                    url: "{{url('/product/view-model/fetch-models')}}",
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
                var idBoat = $('#boats').val()
                var idYears = $('#years').val()
                var idModels = this.value;
                //Get Price Model
                $.ajax({
                    url: '/product/view-model/fetch-price-model',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (res) {
                        $('#permission').html('<option value="">Select Permission</option>');
                        $.each(res, function (key, value) {
                            $("#permission").append('<option value="' + key + '">' + value + '</option>');
                        });
                    }
                });
            });
            $('#permission').on('change', function () {
                var idBoat = $('#boats').val()
                var idYears = $('#years').val()
                var idModels = $('#models').val();
                var permission = $('#permission').val();
                var printString = permission.join('&');
                $('#tbl-form .text-center').html('');
                $("#order").html('');
                $('#tbl-form').html();
                $('#display_none').show();
                $('#unique_id').val('');
                $('#po').val('');
                $('#show_header').empty();
                $('#top_header').empty()
                $('#show_other').empty();
                //Print btn
                $('#print_paid').show();
                $('#print_paid').attr('href', '/view-model/print/' + idModels + '&' + printString);


                let boat_option = $('#boats option:selected').text().replace('Boats', '');
                let boat_year = $('#years option:selected').text();
                let boat_models = $('#models option:selected').text();

                //Get Base Price
                $.ajax({
                    //url: '/api/fetch-models-options',
                    url: '/product/view-model/fetch-base-price',
                    type: 'POST',
                    data: {
                        year: $('#years').val(),
                        boat: $('#boats').val(),
                        id_model: idModels,
                        permission: permission,
                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (output) {
                        $('#show_base_table').css('display', 'inline-table');
                        $('#show_base_price').text('Base Price: $' + output.percentage);
                        if (output.type == 'retail_price') {
                            $('#top_header').append('<td width="%" colspan="4">Base Price</td>');
                            $('#show_header').append(
                                '<td width="65%" style="">Description</td>' +
                                '<td width="9%" style="">Take%</td>' +
                                '<td width="7%" class="text-right" style="">Retail Price</td>' +
                                '<td width="19%" style="">Part Number</td>'
                            );
                            $('#show_other').append(
                                '<td width="65%" style="">' + boat_option + ' ' + boat_year + ' ' + boat_models + '</td>' +
                                '<td width="9%" style=""></td>' +
                                '<td width="7%" class="text-right" style="">' + numberFormat(output.retailPercentage) + '</td>' +
                                '<td width="19%" style=""></td>'
                            );
                        } else if (output.type == 'dealer_price') {
                            $('#top_header').append('<td width="%" colspan="4">Base Price</td>');
                            $('#show_header').append(
                                '<td width="65%" style="">Description</td>' +
                                '<td width="9%" style="">Take%</td>' +
                                '<td width="7%" class="text-right" style="">Dealer Price</td>' +
                                '<td width="19%" style="">Part Number</td>'
                            );
                            $('#show_other').append(
                                '<td width="65%" style="">' + boat_option + ' ' + boat_year + ' ' + boat_models + '</td>' +
                                '<td width="9%" style=""></td>' +
                                '<td width="7%" class="text-right" style="">' + numberFormat(output.dealerPercentage) + '</td>' +
                                '<td width="19%" style=""></td>'
                            );
                        } else if (output.type == 'retail_dealer') {
                            console.log(output)
                            $('#top_header').append('<td width="%" colspan="5">Base Price</td>');
                            $('#show_header').append(
                                '<td width="65%" style="">Description</td>' +
                                '<td width="7%" style="">Take%</td>' +
                                '<td width="7%" class="text-right" style="">Dealer Price</td>' +
                                '<td width="7%" class="text-right" style="">Retail Price</td>' +
                                '<td width="14%" style="">Part Number</td>'
                            );
                            $('#show_other').append(
                                '<td width="65%" style="">' + boat_option + ' ' + boat_year + ' ' + boat_models + '</td>' +
                                '<td width="7%" style=""></td>' +
                                '<td width="7%" class="text-right" style="">' + numberFormat(output.dealerPercentage) + '</td>' +
                                '<td width="7%" class="text-right" style="">' + numberFormat(output.retailPercentage) + '</td>' +
                                '<td width="14%" style=""></td>'
                            );
                        }
                        $.ajax({
                            url: '/product/view-model/fetch-model-option',
                            type: 'POST',
                            data: {
                                boat_id: idBoat,
                                year_id: idYears,
                                model_id: idModels,
                                permission: permission,
                            },
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (res) {
                                var percentage = res.per;
                                var take, totalPrice, finalPrice;
                                $.each(res.models_specs, function (key, value) {

                                    if (res.permission == 'retail_price') {
                                        var show_model_clip_images = '';
                                        if (value.imagescount > 0) {
                                            show_model_clip_images = '<span style="margin-left: 20px;"><a id="show-image-model-slider" data-item-id="' + value.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: white;" ><i class="fas fa-paperclip"></i></a></span>'
                                        }
                                        $('#order').append('<thead class="thead-dark"><tr><th colspan=4">' + value.name + show_model_clip_images +'</th></tr></thead>');
                                        $('#order').append('<tr><td width="65%" style="">Description</td>' +
                                            '<td width="9%" style="">Take%</td>' +
                                            '<td width="7%" class="text-right" style="">Retail Price</td>' +
                                            '<td width="19%" style="">Part Number</td></tr>');

                                        $.each(value.specs, function (k, v) {
                                            take = (v.take_percent * 100);
                                            var engine = "Engine";
                                            v.dealer_price = v.dealer_price ?? 0;
                                            v.retail_price = v.retail_price ?? 0;
                                            if (value.name.indexOf(engine) != -1) {

                                                totalPrice = (res.retailengineper / 100) * v.retail_price;
                                                finalPrice = parseFloat(totalPrice) + parseFloat(v.retail_price);

                                            }else {

                                                totalPrice = (percentage / 100) * v.retail_price;
                                                finalPrice = parseFloat(totalPrice) + parseFloat(v.retail_price);
                                            }

                                            var show_clip_images = '';
                                            if (v.imagescount > 0) {
                                                show_clip_images = '<span style="float: right"><a id="show-image-slider" data-item-id="' + v.id + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>'
                                            }
                                            var mustselect = "Must Select 1";
                                            var select1or0 = "Select 0 or 1";
                                            var select0ormore = "Select 0 or more";
                                            var selectAtLeastOne = 'Must Select at least 1';
                                            var mustSelectAll = 'Must Select All';
                                            let mustOptionsForTrailer = 'Manufacturer Options for Trailer (Must Select 1)';

                                            if (value.name.indexOf(mustselect) != -1) {
                                                //  console.log(mustselect + " found");
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
//                                                parseFloat(newretailprice).toFixed(2);
                                                }
                                                $('#order').append('<tr id="' + v.id + '">' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images +'</td>' + '' +
                                                    '<td width="9%" style="">' + parseFloat((take.toFixed(2))) + '</td>' + '' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(finalPrice) + '</td>' +
                                                    '<td width="19%" style="">' + part_number + '</td></tr>');
                                            }

                                            if (value.name.indexOf(select1or0) != -1) {
                                                // console.log(mustselect + " found");
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
                                                }
                                                $('#order').append('<tr>' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images +'</td>' + '' +
                                                    '<td width="9%" style=""' + parseFloat((take.toFixed(2))) + '</td>' + '' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(finalPrice) + '</td>' +
                                                    '<td width="19%" style="">' + part_number + '</td></tr>');

                                            }

                                            if (value.name.indexOf(select0ormore) != -1) {
                                                // console.log(mustselect + " found");
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
                                                }
                                                $('#order').append('<tr>' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images +'</td>' + '' +
                                                    '<td width="9%" style="">' + parseFloat((take.toFixed(2))) + '</td>' + '' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(finalPrice) + '</td>' +
                                                    '<td width="19%" style="">' + part_number + '</td></tr>');
                                            }

                                            if (value.name.indexOf(selectAtLeastOne) != -1) {
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
                                                }
                                                $('#order').append('<tr>' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  +  show_clip_images +'</td>' +
                                                    '<td width="9%" style="">' + parseFloat((take.toFixed(2))) + '</td>' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(finalPrice) + '</td>' +
                                                    '<td width="19%" style="">' + part_number + '</td>' +
                                                    '</tr>');

                                                //$('.selectAtLeastOne_' + value.id).remove();
                                            }

                                            if (value.name.indexOf(mustSelectAll) != -1) {
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
                                                }
                                                $('#order').append('<tr>' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images +'</td>' +
                                                    '<td width="9%" style="">' + parseFloat((take.toFixed(2))) + '</td>' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(finalPrice) + '</td>' +
                                                    '<td width="19%" style="">' + part_number + '</td>' +
                                                    '</tr>');
                                            }

                                            if (value.name.indexOf(mustOptionsForTrailer) != -1) {
                                                $.ajax({
                                                    url: '/product/view-model/fetch-for-trailer',
                                                    type: 'POST',
                                                    data: {
                                                        vid: v.id,
                                                        boat_id: idBoat,
                                                        permission: permission,
                                                    },
                                                    dataType: 'json',
                                                    headers: {
                                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                    },
                                                    success: function (res) {
                                                        let per = res.per / 100;
                                                        $.each(res.trailer, function (k, x) {

                                                            var show_model_child_clip_images = '';
                                                            if (x.imagescount > 0) {
                                                                show_model_child_clip_images = '<span style="margin-left: 20px;"><a id="show-image-model-child-slider" data-item-id="' + x.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: white;" ><i class="fas fa-paperclip"></i></a></span>'
                                                            }
                                                            let table = '<tr><td><table style="padding: 5px" class="table table-bordered table-hover">';
                                                            table = ('<thead class="thead-dark spacing"><tr><th colspan="5">' + x.name + show_model_child_clip_images +'</th></tr>');
                                                            table += ('<tr>' +
                                                                '<td width="65%" style=""> Description</td>' +
                                                                '<td width="9%" style="">Take%</td>' +
                                                                '<td width="7%" class="text-right" style="">Retail Price</td>' +
                                                                '<td width="19%" style="">Part Number</td>' +
                                                                '</tr>');
                                                            //console.log(x.name)
                                                            $.each(x.ids, function (y, z) {
                                                                let trailerRetailTotal,trailerRetailFinal,trailerRetailPercentage;
                                                                trailerRetailTotal = parseFloat(per) * parseFloat(z.retail_price);
                                                                trailerRetailFinal = trailerRetailTotal + parseFloat(z.retail_price);
                                                                trailerRetailFinal = numberFormat(trailerRetailFinal);
                                                                trailerRetailPercentage = parseFloat(z.take_percent);

                                                                var show_clip_child_images = '';
                                                                if (z.imagescount > 0) {
                                                                    show_clip_child_images = '<span style="float: right"><a id="show-child-image-slider" data-item-id="' + z.id + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>'
                                                                }

                                                                table += ('<tr class="' + z.id + '">' +
                                                                    '<td width="65%" style="">' + z.description + show_clip_child_images +'</td>' +
                                                                    '<td width="9%" style="">' + (trailerRetailPercentage.toFixed(2)) + '</td>' +
                                                                    '<td width="7%" class="text-right" style="">' + trailerRetailFinal+ '</td>' +
                                                                    '<td width="19%" style="">' + z.part_number + '</td>' +
                                                                    '</tr>');
                                                            });
                                                            table += ('</thead></table></td></tr>');

                                                            $('#' + v.id).after(table);
                                                        });
                                                    }
                                                });
                                            }
                                        });
                                        $('#order').append('');
                                    } else if (res.permission == 'dealer_cost') {
                                        var show_model_clip_images = '';
                                        if (value.imagescount > 0) {
                                            show_model_clip_images = '<span style="margin-left: 20px;"><a id="show-image-model-slider" data-item-id="' + value.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: white;" ><i class="fas fa-paperclip"></i></a></span>'
                                        }
                                        $('#order').append('<thead class="thead-dark"><tr><th colspan="5">' + value.name + show_model_clip_images +'</th></tr></thead>');
                                        $('#order').append('<tr>' +
                                            '<td width="65%" style="">Description</td>' +
                                            '<td width="9%" style="">Take%</td>' +
                                            '<td width="7%" class="text-right" style="">Dealer Price</td>' +
                                            '<td width="19%" style="">Part Number</td></tr>');

                                        $.each(value.specs, function (k, v) {
                                            // var dealerPercent = (v.take_percent * 100);
                                            // var newretailp = (percentage / 100) * v.dealer_cost;
                                            // var newretailprice = parseFloat(newretailp) + parseFloat(v.dealer_cost);

                                            take = (v.take_percent * 100);
                                           /* totalPrice = (percentage / 100) * v.dealer_cost;
                                            finalPrice = parseFloat(totalPrice) + parseFloat(v.dealer_cost);*/

                                            var engine = "Engine";
                                            v.dealer_cost = v.dealer_cost ?? 0;
                                            if (value.name.indexOf(engine) != -1) {

                                                totalPrice = (res.engineper / 100) * v.dealer_cost;
                                                finalPrice = parseFloat(totalPrice) + parseFloat(v.dealer_cost);
                                            }else {

                                                totalPrice = (percentage / 100) * v.dealer_cost;
                                                finalPrice = parseFloat(totalPrice) + parseFloat(v.dealer_cost);
                                            }

                                            var show_clip_images = '';
                                            if (v.imagescount > 0) {
                                                show_clip_images = '<span style="float: right"><a id="show-image-slider" data-item-id="' + v.id + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>'
                                            }

                                            var mustselect = "Must Select 1";
                                            var select1or0 = "Select 0 or 1";
                                            var select0ormore = "Select 0 or more";
                                            var selectAtLeastOne = 'Must Select at least 1';
                                            var mustSelectAll = 'Must Select All';
                                            let mustOptionsForTrailer = 'Manufacturer Options for Trailer (Must Select 1)';

                                            if (value.name.indexOf(mustselect) != -1) {
                                                //  console.log(mustselect + " found");
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
//                                                parseFloat(newretailprice).toFixed(2);
                                                }
                                                $('#order').append('<tr id="' + v.id + '">' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images +'</td>' + '' +
                                                    '<td width="9%" style="">' + parseFloat((take.toFixed(2))) + '</td>' + '' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(finalPrice) + '</td>' +
                                                    '<td width="19%" style="">' + part_number + '</td></tr>');
                                            }

                                            if (value.name.indexOf(select1or0) != -1) {
                                                // console.log(mustselect + " found");
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
                                                }
                                                $('#order').append('<tr>' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images +'</td>' + '' +
                                                    '<td width="9%" style=""' + parseFloat((take.toFixed(2))) + '</td>' + '' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(finalPrice) + '</td>' +
                                                    '<td width="19%" style="">' + part_number + '</td></tr>');

                                            }

                                            if (value.name.indexOf(select0ormore) != -1) {
                                                // console.log(mustselect + " found");
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
                                                }
                                                $('#order').append('<tr>' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images +'</td>' + '' +
                                                    '<td width="9%" style="">' + parseFloat((take.toFixed(2))) + '</td>' + '' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(finalPrice) + '</td>' +
                                                    '<td width="19%" style="">' + part_number + '</td></tr>');
                                            }

                                            if (value.name.indexOf(selectAtLeastOne) != -1) {
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
                                                }
                                                $('#order').append('<tr>' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images +'</td>' +
                                                    '<td width="9%" style="">' + parseFloat((take.toFixed(2))) + '</td>' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(finalPrice) + '</td>' +
                                                    '<td width="19%" style="">' + part_number + '</td>' +
                                                    '</tr>');

                                                //$('.selectAtLeastOne_' + value.id).remove();
                                            }

                                            if (value.name.indexOf(mustSelectAll) != -1) {
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
                                                }
                                                $('#order').append('<tr>' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images +'</td>' +
                                                    '<td width="9%" style="">' + parseFloat((take.toFixed(2))) + '</td>' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(finalPrice) + '</td>' +
                                                    '<td width="19%" style="">' + part_number + '</td>' +
                                                    '</tr>');
                                            }

                                            if (value.name.indexOf(mustOptionsForTrailer) != -1) {
                                                $.ajax({
                                                    url: '/product/view-model/fetch-for-trailer',
                                                    type: 'POST',
                                                    data: {
                                                        vid: v.id,
                                                        boat_id: idBoat,
                                                        permission: permission,
                                                    },
                                                    dataType: 'json',
                                                    headers: {
                                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                    },
                                                    success: function (res) {
                                                        let per = res.per / 100;
                                                        $.each(res.trailer, function (k, x) {
                                                            var show_model_child_clip_images = '';
                                                            if (x.imagescount > 0) {
                                                                show_model_child_clip_images = '<span style="margin-left: 20px;"><a id="show-image-model-child-slider" data-item-id="' + x.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: white;" ><i class="fas fa-paperclip"></i></a></span>'
                                                            }
                                                            let table = '<tr><td><table style="padding: 5px" class="table table-bordered table-hover">';
                                                            table = ('<thead class="thead-dark spacing"><tr><th colspan="5">' + x.name + show_model_child_clip_images+'</th></tr>');
                                                            table += ('<tr>' +
                                                                '<td width="65%" style=""> Description</td>' +
                                                                '<td width="9%" style="">Take%</td>' +
                                                                '<td width="7%" class="text-right" style="">Dealer Price</td>' +
                                                                '<td width="19%" style="">Part Number</td>' +
                                                                '</tr>');
                                                            //console.log(400,606)
                                                            $.each(x.ids, function (y, z) {
                                                                let trailerDealerTotal,trailerDealerFinal,trailerDealerPercentage;
                                                                trailerDealerTotal = parseFloat(per) * parseFloat(z.dealer_cost);
                                                                trailerDealerFinal = trailerDealerTotal + parseFloat(z.dealer_cost);
                                                                trailerDealerFinal = numberFormat(trailerDealerFinal);
                                                                trailerDealerPercentage = parseFloat(z.take_percent);

                                                                var show_clip_child_images = '';
                                                                if (z.imagescount > 0) {
                                                                    show_clip_child_images = '<span style="float: right"><a id="show-child-image-slider" data-item-id="' + z.id + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>'
                                                                }


                                                                table += ('<tr class="' + z.id + '">' +
                                                                    '<td width="65%" style="">' + z.description + show_clip_child_images +'</td>' +
                                                                    '<td width="9%" style="">' + (trailerDealerPercentage.toFixed(2)) + '</td>' +
                                                                    '<td width="7%" style="" class="text-right">' + trailerDealerFinal + '</td>' +
                                                                    '<td width="19%" style="">' + z.part_number + '</td>' +
                                                                    '</tr>');
                                                            });
                                                            table += ('</thead></table></td></tr>');

                                                            $('#' + v.id).after(table);
                                                        });
                                                    }
                                                });
                                            }
                                        });
                                        $('#order').append('');
                                    } else if (res.permission == 'retail_price ,dealer_cost') {
                                        var dealer_percent = res.per_dealer;
                                        var retail_percent = res.per_retail;
                                        var takePer;
                                        var show_model_clip_images = '';
                                        if (value.imagescount > 0) {
                                            show_model_clip_images = '<span style="margin-left: 20px;"><a id="show-image-model-slider" data-item-id="' + value.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: white;" ><i class="fas fa-paperclip"></i></a></span>'
                                        }
                                        $('#order').append('<thead class="thead-dark"><tr><th colspan="5">' + value.name + show_model_clip_images+'</th></tr></thead>');
                                        $('#order').append('<tr>' +
                                            '<td width="65%" style="">Description</td>' +
                                            '<td width="7%" style="">Take%</td>' +
                                            '<td width="7%" class="text-right" style="">Dealer Price</td>' +
                                            '<td width="7%" class="text-right" style="">Retail Price</td>' +
                                            '<td width="14%" style="">Part Number</td></tr>');

                                        $.each(value.specs, function (k, v) {
                                            takePer = (v.take_percent * 100);
                                           /* var newretailp = (retail_percent / 100) * v.retail_price;
                                            var newretailprice = parseFloat(newretailp) + parseFloat(v.retail_price);

                                            var newsDealerPercentage = (dealer_percent / 100) * v.dealer_cost;
                                            var newsDealerPrice = parseFloat(newsDealerPercentage) + parseFloat(v.dealer_cost);*/
                                            v.dealer_cost = v.dealer_cost ?? 0;
                                            v.retail_price = v.retail_price ?? 0;
                                            var engine = "Engine";
                                            if (value.name.indexOf(engine) != -1) {

                                                var newretailp = (res.retailengineper / 100) * v.retail_price;
                                                var newretailprice = parseFloat(newretailp) + parseFloat(v.retail_price);

                                                var newsDealerPercentage = (res.engineper / 100) * v.dealer_cost;
                                                var newsDealerPrice = parseFloat(newsDealerPercentage) + parseFloat(v.dealer_cost);
                                            }else {

                                                var newretailp = (retail_percent / 100) * v.retail_price;
                                                var newretailprice = parseFloat(newretailp) + parseFloat(v.retail_price);

                                                var newsDealerPercentage = (dealer_percent / 100) * v.dealer_cost;
                                                var newsDealerPrice = parseFloat(newsDealerPercentage) + parseFloat(v.dealer_cost);
                                            }

                                            var show_clip_images = '';
                                            if (v.imagescount > 0) {
                                                show_clip_images = '<span style="float: right"><a id="show-image-slider" data-item-id="' + v.id + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>'
                                            }

                                            var mustselect = "Must Select 1";
                                            var select1or0 = "Select 0 or 1";
                                            var select0ormore = "Select 0 or more";
                                            var selectAtLeastOne = 'Must Select at least 1';
                                            var mustSelectAll = 'Must Select All';
                                            let mustOptionsForTrailer = 'Manufacturer Options for Trailer (Must Select 1)';

                                            if (value.name.indexOf(mustselect) != -1) {
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
//                                                parseFloat(newretailprice).toFixed(2);
                                                }
                                                $('#order').append('<tr id="' + v.id + '">' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images + '</td>' + '' +
                                                    '<td width="7%" style="">' + parseFloat((takePer.toFixed(2))) + '</td>' + '' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(newsDealerPrice) + '</td>' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(newretailprice) + '</td>' +
                                                    '<td width="14%" style="">' + part_number + '</td></tr>');
                                            }

                                            if (value.name.indexOf(select1or0) != -1) {
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
                                                }
                                                $('#order').append('<tr>' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images + '</td>' + '' +
                                                    '<td width="7%" style=""' + parseFloat((takePer.toFixed(2))) + '</td>' + '' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(newsDealerPrice) + '</td>' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(newretailprice) + '</td>' +
                                                    '<td width="14%" style="">' + part_number + '</td></tr>');

                                            }

                                            if (value.name.indexOf(select0ormore) != -1) {
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
                                                }
                                                $('#order').append('<tr>' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images + '</td>' + '' +
                                                    '<td width="7%" style="">' + parseFloat((takePer.toFixed(2))) + '</td>' + '' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(newsDealerPrice) + '</td>' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(newretailprice) + '</td>' +
                                                    '<td width="14%" style="">' + part_number + '</td></tr>');
                                            }

                                            if (value.name.indexOf(selectAtLeastOne) != -1) {
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
                                                }
                                                $('#order').append('<tr>' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  +  show_clip_images + '</td>' +
                                                    '<td width="7%" style="">' + parseFloat((takePer.toFixed(2))) + '</td>' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(newsDealerPrice) + '</td>' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(newretailprice) + '</td>' +
                                                    '<td width="14%" style="">' + part_number + '</td>' +
                                                    '</tr>');

                                                //$('.selectAtLeastOne_' + value.id).remove();
                                            }

                                            if (value.name.indexOf(mustSelectAll) != -1) {
                                                let part_number = v.part_number;
                                                if (v.part_number == null) {
                                                    part_number = '';
                                                }
                                                $('#order').append('<tr>' +
                                                    '' +
                                                    '<td width="65%" style="">' + v.description  +
                                                    (v.solid_color
                                                            ? ' <span class="colorsolid" style="background-color:' + v.solid_color + '" data-color="' + v.description + '"></span>'
                                                            : ''
                                                    )  + show_clip_images + '</td>' +
                                                    '<td width="7%" style="">' + parseFloat((takePer.toFixed(2))) + '</td>' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(newsDealerPrice) + '</td>' +
                                                    '<td width="7%" class="text-right" style="">' + numberFormat(newretailprice) + '</td>' +
                                                    '<td width="14%" style="">' + part_number + '</td>' +
                                                    '</tr>');
                                            }

                                            if (value.name.indexOf(mustOptionsForTrailer) != -1) {
                                                $.ajax({
                                                    url: '/product/view-model/fetch-for-trailer',
                                                    type: 'POST',
                                                    data: {
                                                        vid: v.id,
                                                        boat_id: idBoat,
                                                        permission: permission,
                                                    },
                                                    dataType: 'json',
                                                    headers: {
                                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                    },
                                                    success: function (res) {
                                                        let trailer_dealer = res.trailer_dealer / 100;
                                                        let trailer_retail = res.trailer_retail / 100;
                                                        $.each(res.trailer, function (k, x) {

                                                            var show_model_child_clip_images = '';
                                                            if (x.imagescount > 0) {
                                                                show_model_child_clip_images = '<span style="margin-left: 20px;"><a id="show-image-model-child-slider" data-item-id="' + x.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: white;" ><i class="fas fa-paperclip"></i></a></span>'
                                                            }
                                                            let table = '<tr><td><table style="padding: 5px" class="table table-bordered table-hover">';
                                                            table = ('<thead class="thead-dark spacing"><tr><th colspan="5">' + x.name + show_model_child_clip_images +'</th></tr>');
                                                            table += ('<tr>' +
                                                                '<td width="65%" style=""> Description</td>' +
                                                                '<td width="7%" style="">Take%</td>' +
                                                                '<td width="7%" class="text-right" style="">Dealer Price</td>' +
                                                                '<td width="7%" class="text-right" style="">Retail Price</td>' +
                                                                '<td width="14%" style="">Part Number</td>' +
                                                                '</tr>');
                                                            $.each(x.ids, function (y, z) {
                                                                let total = parseFloat(trailer_retail) * parseFloat(z.retail_price);
                                                                let final_price = total + parseFloat(z.retail_price);
                                                                final_price = numberFormat(final_price);

                                                                let dealerTotal = parseFloat(trailer_dealer) * parseFloat(z.dealer_cost);
                                                                let finalDealerPrice = dealerTotal + parseFloat(z.dealer_cost);
                                                                finalDealerPrice = numberFormat(finalDealerPrice);
                                                                let retailDealer = parseFloat(z.take_percent);

                                                                var show_clip_child_images = '';
                                                                if (z.imagescount > 0) {
                                                                    show_clip_child_images = '<span style="float: right"><a id="show-child-image-slider" data-item-id="' + z.id + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a></span>'
                                                                }

                                                                table += ('<tr class="' + z.id + '">' +
                                                                    '<td width="65%" style="">' + z.description + show_clip_child_images + '</td>' +
                                                                    '<td width="7%" style="">' + (retailDealer.toFixed(2)) + '</td>' +
                                                                    '<td width="7%" class="text-right" style="">' + finalDealerPrice + '</td>' +
                                                                    '<td width="7%" class="text-right" style="">' + final_price + '</td>' +
                                                                    '<td width="14%" style="">' + z.part_number + '</td>' +
                                                                    '</tr>');
                                                            });
                                                            table += ('</thead></table></td></tr>');

                                                            $('#' + v.id).after(table);
                                                        });
                                                    }
                                                });
                                            }
                                        });
                                        $('#order').append('');
                                    }
                                });
                            }
                        });
                    }
                });
            });



            // on modal hide
            $('#lightbox4').on('hide.bs.modal', function () {
                $('.image-item-trigger-clicked').removeClass('image-item-trigger-clicked')

            })

            $('#print_all').on('click', function () {

                $.ajax({
                    //url: '/api/fetch-models-options',
                    url: '/product/view-model/print',
                    type: 'POST',
                    data: {
                        boat: $('#boats').val(),
                        year: $('#years').val(),
                        model_id: $('#models').val(),
                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (res) {
                        //console.log(res)
                        //$('#show_base_price').text('Base Price: $' + res);
                    }
                });
            });

            function numberFormat(amount) {
                if (amount == null || isNaN(amount)) return '$0.00';
                return '$' + Number(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
            }

        });
    </script>

    <style>
        /*#show_base_table tbody td:nth-child(1) {
             !important;
        }
        #show_base_table tbody td:nth-child(2) {
             !important;
        }
        #show_base_table tbody td:nth-child(3) {
             !important;
        }
        #show_base_table tbody td:nth-child(4) {
             !important;
        }*/

    </style>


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
