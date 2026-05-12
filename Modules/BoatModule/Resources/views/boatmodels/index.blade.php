
@extends('layouts.app')
@section('title', 'Admin '.$product_name.' Model')
@section('content')
    <div class="container inner-main popup-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin {{$product_name}} Model
                    <span class="float-right">
                        @can('boat-create')
                            <a class="btn btn-primary green-btn" href="{{ route('productchildmodels.index') }}">Child Models</a>
                            <a class="btn btn-primary green-btn" href="{{ route('productmodels.modeloptions') }}">Edit Model Options</a>
                            <a class="btn btn-primary green-btn" href="{{ route('productmodels.editbase') }}">Edit Base Price</a>
                            <a class="btn btn-primary green-btn" href="{{ route('productmodels.create') }}">New Model</a>
                            <a class="btn btn-primary green-btn" href="{{ route('productmodels.bulk.update.form') }}">Bulk Update Prices</a>


                        @endcan('boat-create')
                </span>
                </div>
                <div class="card-body">

                    <div class="form-group">
                        <select id="boats" class="form-control" name="boats">
                            <option value="">Select {{$product_name}}</option>
                            @foreach ($data as $key => $boats)
                                <option value="{{$boats->id}}">
                                    {{$boats->name}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" col-md-6>
                        <select id="years" class="form-control">
                        </select>
                    </div>

                    <div class="form-group" col-md-6>

                        <select id="models" class="form-control">
                        </select>
                    </div>

                    <div class="form-group" col-md-6>

                        <select id="models-options" class="form-control">
                        </select>
                    </div>
                    @can('model-specs-edit')
                        <table class="bordered dataTable dataTables_scrollBody" id="model-option-specs"></table>
                        <div id="boat_models_options" style="display: none;">
                            <div class="input-group control-group after-add-more"  >
                                <input type="text" id="addmore"  name="addmore[]" class="form-control" placeholder="Enter Model Options Here" required="">
                            </div>
                            <br />
                            <div class="input-group-btn">
                                <button class="btn btn-success add-more" type="button"><i
                                        class="glyphicon glyphicon-plus"></i> Add More
                                </button>
                            </div>
                            <br />
                            <button type="submit" id="model_options_new" class="btn btn-primary">Submit</button>

                        </div>
                        <!-- Copy Fields -->
                        <div class="copy hide" style="display: none;">
                            <div class="control-group input-group" style="margin-top:10px">
                                <input type="text" id="addmore" name="addmore[]" class="form-control" placeholder="Enter Model Options Here">
                                <div class="input-group-btn">
                                    <button class="btn btn-danger remove" type="button"><i class="glyphicon glyphicon-remove"></i> Remove</button>
                                </div>
                            </div>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    @push('style')
        {{-- <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>--}}

        <link rel="stylesheet" type="text/css"
              href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>
        <link rel="stylesheet" type="text/css"
              href="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.css"/>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <style>
            /*For color change*/
            table.dataTable thead th, table.dataTable thead td {
                background: #232f3e !important;
            }
        </style>
        <style type="text/css">

            #attachment-table th {
                padding: .25rem .40rem;
            }

            .container.inner-main.main-admindash table.dataTable thead th, table.dataTable thead td {
                background: #232f3e !important;
                border-right: 1.5px solid #fff;
                color: #fff;
                border-radius: 0px;
                border-left: none;
                border-top: none;
                border-bottom: none;

            }
            .dataTables_scrollHeadInner .bordered.dataTable.no-footer {
                border: 1px solid #000;
                border-radius: 8px 8px 0 0;
                border-top: none;
            }
            table tr:first-child th:last-child {
                border-right: 1px solid #000 !important;
            }

            .dataTables_scroll th:first-child {
                border-radius: 6px 0 0 0 !important;
            }
            .dataTables_scroll th:last-child {
                border-radius: 0px 6px 0 0 !important;
            }
            .table .thead-dark th {
                color: #fff;
                background-color: #2162a3;
                border-right: 1px solid #fff;
                border-radius: 0px;
                border-bottom: none;
                border-top: none;
                border-left: none;
                padding: 10px 18px;
            }
            table.dataTable thead th, table.dataTable thead td {
                /* background: #1a4d80 !important; */
                /* background: linear-gradient(0deg, rgb(10, 50, 99) 0%, rgb(24, 101, 163) 50%, rgb(12, 49, 92) 100%) !important; */
                border-right: 1.5px solid #fff;
                color: #fff;
                border-radius: 0px;
                border-left: none;
                border-top: none;
                border-bottom: none;
            }
            .dataTables_wrapper.no-footer .dataTables_scrollBody {
                border-bottom: 1px solid #676a6c;
                border-radius: 8px 8px 8px 8px;
            }

            .dataTables_scrollBody {
                border-left: solid 1px #676a6c;
                border-right: solid 1px #676a6c;
                border-bottom: solid 1px #676a6c;
                border-radius: 8px 8px 8px 8px;
            }
            table.dataTable thead th:last-child {
                border-right: none !important;
            }
            .table.table-hover td {
                border-top-width: 0;
                border-left-width: 0;
                border-right: 1px solid #dee2e6;
                border-bottom: 1px solid #dee2e6;
            }
            /* This is the important CSS */
            table.dataTable {
                table-layout: fixed;
                width: 100%;
                white-space: nowrap;
                overflow: hidden;
                font-size: 13px;

            }

            table.dataTable th {
                white-space: nowrap;
                overflow: hidden;
            }

            table.dataTable td {
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* CSS below is for appearance only */

            table.dataTable thead th {
                text-align: left;

                padding-top: 0.85rem; /* Centering the text */
                padding-bottom: 0.5rem; /* Centering the text */
                white-space: nowrap !important;
            }
            /*For color change*/
            table.dataTable thead th, table.dataTable thead td {
                background: #232f3e !important;
            }

            table.bordered th {
                border-right: 1px solid whitesmoke;
            }


            table.bordered th:last-child {
                border-right-width: 0;
            }

            table.bordered td {
                border-top-width: 0;
                border-left-width: 0;
                border-right: 1.5px solid #dee2e6;
                border-bottom: 1px solid #dee2e6;
            }

            table.bordered td:last-child {
                border-right-width: 0;
            }
            .ui-widget-header {
                border: 1px solid #dddddd;
            }
            .dataTables_scrollHead {
                background: transparent !important;
                border-left: none !important;
                border-right: none !important;
                border-top-left-radius: 5px;
                border-top-right-radius: 5px;
            }
            table.dataTable thead th, table.dataTable thead td {
                border-bottom: none !important;
            }
            #delete_status {
                margin-top: 9px !important;
            }
            .toolbar span {
                color: #1a4d80;
            }
            .container.inner-main th {
                /*border-radius: 6px !important;*/
            }
            .container th {
                /*border-radius: 6px !important;*/
            }
            .dataTables_wrapper .dataTables_filter {
                float: right;
                text-align: right;
                color: #1a4d80 !important;
            }
            #model-option-specs_filter [type="search"] {
                outline-offset: -2px;
                -webkit-appearance: none;
                border: 2px solid #232f3e !important;
                box-shadow: 3px 3px 5px #ccc;
                border-radius: 5px;
            }
            #model-option-specs_filter label {
                color: #1a4d80;
            }
            #model-option-specs_filter:focus-visible {
                outline: none !important;
            }
            #model-option-specs_filter input:focus-visible {
                outline: none !important;
            }

            .dataTables_scrollHead table {
                border: none;
                margin-top: 0px !important;
            }

            .dataTables_scrollHead thead th {
                border-top: none;
                border-bottom: none;
            }

            .dataTables_scrollHeadInner, .table {
                width: 100% !important
            }


            .dataTables_scrollBody {

                border-left: solid 1px #676a6c;
                border-right: solid 1px #676a6c;
                border-bottom: solid 1px #676a6c;

            }

            th, td {
                white-space: nowrap;
            }

            .container.boat-orders-new table.dataTable tbody td a {

                text-align: center !important;
                float: none !important;
            }

            .ui-widget-header {
                border: none !important;
                background: transparent;
                color: #333333;
                font-weight: bold;
            }

            #editable_next {
                color: #fff !important;
            }

            .ui-state-disabled, .ui-widget-content .ui-state-disabled, .ui-widget-header .ui-state-disabled {
                opacity: 100% !important;
                filter: Alpha(Opacity=35);
                background-image: none;
                border: none !important;
            }

            #editable_previous {
                color: #fff !important;
                background: #000;
            }

            .dataTables_wrapper .dataTables_paginate .fg-button {
                box-sizing: border-box;
                display: inline-block;
                min-width: 1.5em;
                padding: .5em;
                margin-left: 2px;
                text-align: center;
                text-decoration: none !important;
                cursor: pointer;
                *cursor: hand;
                border: 1px solid transparent;
                background: #000 !important;
                color: #fff !important;
            }

            @media all and (max-width: 450px) {
                #advance_filter .col-sm-12.row {
                    padding-right: 0;
                }

                .dropdown-menu li {
                    margin: 5px 10px;
                }

                .dropdown-menu[x-placement^="bottom"], .dropdown-menu[x-placement^="left"], .dropdown-menu[x-placement^="right"], .dropdown-menu[x-placement^="top"] {
                    right: auto;
                    bottom: auto;
                    columns: auto 1 !important;
                    width: 90% !important;
                }

                .dropdown-menu.show li {
                    display: block;
                    margin: 5px 10px;
                }

                .container.boat-orders-new .btn.btn-default.btn-sm.dropdown-toggle {
                    width: 100%;
                    left: -21px !important;
                    position: relative;
                    padding: 10px;
                }
            }

            @media screen and (max-width: 410px) {
                table.dataTable thead th {
                    text-align: left;
                    padding-top: 0.85rem;
                    padding-bottom: 0.5rem;
                    white-space: nowrap !important;
                    width: 200px !important;
                }
            }

            @media all and (max-width: 450px) {
                table.dataTable thead th {
                    width: 200px !important;
                }
            }

        </style>
    @endpush
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>
    <script type="text/javascript"
            src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
            defer></script>
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
            $('#models-options').select2({
                placeholder: "Select Model Options",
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
                var idModeloptions = $('#models-options').val();

                var params = new URLSearchParams();
                if (idBoat) params.set('boat', idBoat);
                if (idYears) params.set('year', idYears);
                if (idModels) params.set('model', idModels);
                if (idModeloptions) params.set('moptions', idModeloptions);

                var newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?' + params.toString();
                history.replaceState(null, '', newUrl);
            }

// ---- Bind to all filters ----
            $('#boats, #years, #models, #models-options').on('change', updatePageUrl);

// ---- Restore state from URL on page load ----
            $(document).ready(function () {
                var params = new URLSearchParams(window.location.search);
                var boatParam = params.get('boat');
                var yearParam = params.get('year');
                var modelParam = params.get('model');
                var modelOpt  = params.get('moptions');

                // flags to prevent loops
                let boatRestored   = false;
                let yearRestored   = false;
                let modelRestored  = false;
                let modelOptRestored = false;

                // restore boat (triggers years AJAX)
                if (boatParam) {
                    $('#boats').val(boatParam).trigger('change');
                    boatRestored = true;
                }

                // restore year after fetch-years completes
                if (yearParam) {
                    $(document).on('ajaxComplete', function (event, xhr, settings) {
                        if (!yearRestored && settings.url.includes('fetch-years')) {
                            $('#years').val(yearParam).trigger('change');
                            yearRestored = true;
                        }
                    });
                }

                // restore model after fetch-models completes
                if (modelParam) {
                    $(document).on('ajaxComplete', function (event, xhr, settings) {
                        if (!modelRestored && settings.url.includes('fetch-models')) {
                            $('#models').val(modelParam).trigger('change');
                            modelRestored = true;
                        }
                    });
                }

                // restore model option after fetch-model-option completes
                if (modelOpt) {
                    $(document).on('ajaxComplete', function (event, xhr, settings) {
                        if (!modelOptRestored && settings.url.includes('fetch-model-option')) {
                            $('#models-options').val(modelOpt).trigger('change');
                            modelOptRestored = true;
                        }
                    });

                    // Fallback in case AJAX was too fast
                    var checkModelInterval = setInterval(function() {
                        if (!modelOptRestored && $('#models-options option').length > 1) {
                            $('#models-options').val(modelOpt).trigger('change');
                            modelOptRestored = true;
                            clearInterval(checkModelInterval);
                        }
                    }, 100);
                }
            });




            $('#years').html('');
            $('#boats').on('change', function () {
                var idBoat = this.value;
                $("#years").html('');
                $.ajax({
                    url: "{{url('/product/fetch-years')}}",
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
                    }
                });
            });
            $('#years').on('change', function () {
                var idYears = this.value;
                var idBoat = $('#boats').val();
                $("#models").html('');
                $.ajax({
                    url: "{{url('/product/fetch-models')}}",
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
                var idmodels = this.value;
                $.ajax({
                    url: "{{url('/product/fetch-model-option')}}",
                    type: "POST",
                    data: {
                        model_id: idmodels,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        $('#models-options').html('<option value="">Select Model</option>');
                      //  $('#models-options').append('<option value="newmodeloptions">Add New</option>');
                        $.each(res.modelsoptions, function (key, value) {
                            $("#models-options").append('<option value="' + value
                                .id + '">' + value.name + '</option>');
                        });
                    }
                });
            });
            @can('model-specs-edit')

            $(".add-more").click(function () {
                var html = $(".copy").html();
                $(".after-add-more").after(html);
            });

            $("#model_options_new").click(function () {

                var idModels = $('#models option:selected').val();
                var Modelsname = $('#models option:selected').text();
                var b_destinations = document.getElementsByName('addmore[]');
                var b_destinationsArr= [];

                b_destinations.forEach(function(element) {
                    console.log(element.value);
                    b_destinationsArr.push(element.value);
                });

                var data = JSON.stringify(b_destinationsArr);

                $.ajax({
                    url: "{{url('/product/InserNewModelOptions')}}",
                    type: "POST",
                    data: {
                        model_id: idModels,
                        model_name:Modelsname,
                        data: data,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {

                        alert("Model Options Added");
                        $(location).prop('href', '{{ '/productmodels' }}');
                    }
                });

            });


            $("body").on("click", ".remove", function () {
                $(this).parents(".control-group").remove();
            });

            $('#models-options').on('change', function () {
                $("#model-option-specs").html('');
                var idmodelsoption = this.value;

                if(idmodelsoption == "newmodeloptions"){

                    $("#boat_models_options").css("display", "block");

                }else {
                    $.ajax({
                        url: "{{url('/product/fetch-model-option-specs')}}",
                        type: "POST",
                        data: {
                            model_option_id: idmodelsoption,
                            _token: '{{csrf_token()}}'
                        },
                        dataType: 'json',
                        success: function (res) {
                            $('#model-option-specs').append('<thead><tr>' +
                                '<th> <a type="button" class="btn-info btn-sm" id="add-item" data-item-id="0" style="margin: 0 auto;display: flex;width: 25px;" title="Add New"><i class="fas fa-plus"></i></a></th>' +
                                '<th>Ordering</th><th>id</th><th width="25%">Description</th><th>Take%</th><th class="text-right">Dealer Price</th><th class="text-right">Retail Price</th><th>Part Number</th>' +
                                '<th>View</th>' +
                                '<th>Flag</th>' +
                                '<th>Solid Color</th>' +
                                '</tr></thead><tbody id="tablecontents">');

                            var i =1;
                            $.each(res.modelsoptionsspecs, function (key, value) {
                                let checked_rows;
                                let flag_checked;
                                let images_icon = '';
                                if(value.imagescount > 0){
                                    images_icon = '<span style="float:right"><i class="fas fa-image"></i></span>';
                                }
                                if (value.view == 1) {
                                    checked_rows = '<input name="checked_' + value.id + '" type="checkbox" class="boat_model" id="' + value.id + '" checked>';
                                } else {
                                    checked_rows = '<input name="checked_' + value.id + '" type="checkbox" class="boat_model" id="' + value.id + '">';
                                }
                                if (value.flag == 1) {
                                    flag_checked = '<input name="flag_' + value.id + '" type="checkbox" class="boat_model" id="' + value.id + '" checked>';
                                } else {
                                    flag_checked = '<input name="flag_' + value.id + '" type="checkbox" class="boat_model" id="' + value.id + '">';
                                }
                                //console.log(value)
                                $('#model-option-specs').append('<tr class="data-row row1" data-id="' + value.id + '"  id="specs_' + value.id + '">' +
                                    '<td class="align-middle" style="text-align: center;"><a id="edit-item" data-item-id="' + value.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit">' +
                                    '<i class="fas fa-edit"></i></a>' +
                                    '&nbsp;&nbsp;&nbsp;<a id="delete-item" data-item-id="' + value.id + '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete' +
                                    '" ><i class="fas fa-trash"></i></a></td>' +
                                    '<td style="cursor: pointer;" class="srno">' + i + '</td>' + '<td>' + value.id + '</td>' +
                                    '<td title="'+value.description+'" class="align-middle description"><span class="description">' + value.description + '</span>' + images_icon+'</td>' + '<td title="'+value.take_percent+'" class="align-middle take">' + value.take_percent + '</td>' + '<td class="align-middle dealer text-right">' + value.dealer_cost + '</td>' + '' +
                                    '<td class="align-middle retail text-right">' + value.retail_price + '</td>' + '<td title="'+value.part_number+'" class="align-middle part">' + value.part_number + '</td>' +
                                    '<td>' + checked_rows + '</td>' +
                                    '<td>' + flag_checked + '</td>' +
                                    '<td class="solidcolor" '  + (value.solid_color ? 'style="background-color:' + value.solid_color + '"' : '') + '>'
                                    + (value.solid_color ? value.solid_color : '') +'</td></tr>');

                                i = i +1;
                            });

                            $('#model-option-specs').DataTable().destroy();
                            $("#model-option-specs").DataTable({

                                //"lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                paging: false,
                                processing: true,
                                serverSide: false,
                            });
                            $( "#tablecontents" ).sortable({
                                items: "tr",
                                cursor: 'move',
                                opacity: 100,
                                update: function() {
                                    sendOrderToServer();
                                }
                            });

                        }
                    });
                }
            });
            $(document).on('change', "input[name^='checked_']", function () {
                let id = $(this).attr("id");
                $.ajax({
                    url: "{{url('/product/view-product-model-children')}}",
                    type: "POST",
                    data: {
                        id: id,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    success: function (res) {
                    }
                });
            });
            $(document).on('change', "input[name^='flag_']", function () {
                let id = $(this).attr("id");
                console.log(id)
                $.ajax({
                    url: "{{url('/product/flag-product-model-children')}}",
                    type: "POST",
                    data: {
                        id: id,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    success: function (res) {
                        console.log(res)
                    }
                });
            });
            /**
             * for showing edit item popup
             */
            $(document).on('click', "#edit-item", function () {
                $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#edit-modal').modal(options)
            })
            // on modal show
            $('#edit-modal').on('show.bs.modal', function () {
                var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                var row = el.closest(".data-row");
                // get the data
                var model_spec_id = el.data('item-id');
                var desc = row.children(".description").text();
                var take = row.children(".take").text();
                var dealer = row.children(".dealer").text();
                var retail = row.children(".retail").text();
                var part = row.children(".part").text();
                var color = row.children(".solidcolor").text();
                // fill the data in the input fields
                $("#modal-input-desc").val(desc);
                $("#modal-input-take").val(take);
                $("#modal-input-dealer_price").val(dealer);
                $("#modal-input-retail_price").val(retail);
                $("#modal-input-part_number").val(part);
                $("#modal-input-spec-id").val(model_spec_id);
                $("#modal-input-part_color").val(color);


                $.ajax({
                    url: "{{url('productmodels/GetModelsAttachment')}}",
                    type: "POST",
                    data: {

                        model_spec_id: model_spec_id,
                        is_child:'N',
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        $('#attachment-table').html('<thead class="thead-dark table-bordered"><tr class=""><th></th><th>ID</th><th>Created By</th>              <th>Date</th><th>Name</th></tr></thead>');

                        var i = 1;
                        $.each(res.optionimages, function (k, v) {

console.log(v);
                            $('#attachment-table').append('<tr class="data-row" id="tr_'+i+'"><td><a title="Delete" href="javascript:;"                          onclick="return  deleteAttachmentRow($(this),'+v.id+','+i+' )"  id="attachment-delete"><i class="fas fa-trash" style="color: #d52a1a"></i></a></td><td class="c">'+i+'</td><td style="display: none;" class="result_id">'+v.id+'</td><td class="created_by">'+v.created_by+'</td><td class="created_from">'+v.created_at+'</td><td class="image_name"><a id="show-attachment-modelsspecs"              data-item-id="'+v.id+'"  title="'+v.filename+'" style="margin: 0 auto;display: inline;cursor:pointer">'+v.filename+'</a></td></tr>');

                            i=i+1;
                        });
                        $('#attachment-table').append('</table>');
                    }
                });




            })

            $('#edit-submit').on('click', function (event) {
                var desc = $("#modal-input-desc").val();
                var take = $("#modal-input-take").val();
                var dealer = $("#modal-input-dealer_price").val();
                var retail = $("#modal-input-retail_price").val();
                var part = $("#modal-input-part_number").val();
                var model_option_spec_id = $("#modal-input-spec-id").val();
                var model_name = $("#models :selected").text();
                var boat_name = $("#boats :selected").text();
                var year_name = $("#years :selected").text();
                var model_option = $("#models-options :selected").text();
                var solidcolor = $("#modal-input-part_color").val();
                var datanew = new FormData(document.getElementById("editmodelformoptions"));
                datanew.append('model_option_spec_id',model_option_spec_id);
                datanew.append('desc',desc);
                datanew.append('take',take);
                datanew.append('dealer',dealer);
                datanew.append('retail',retail);
                datanew.append('part',part);
                datanew.append('model_name',model_name);
                datanew.append('boat_name',boat_name);
                datanew.append('year_name',year_name);
                datanew.append('model_option',model_option);
                datanew.append('solid_color',solidcolor);

                $.ajax({
                    url: "{{url('ModelSpecs/edit')}}",
                    type: "POST",
                    data: /*{
                            model_option_spec_id: model_option_spec_id,
                            desc: desc,
                            take: take,
                            dealer: dealer,
                            retail: retail,
                            part: part,
                            model_name:model_name,
                            boat_name:boat_name,
                            _token: '{{csrf_token()}}',
                        }*/datanew,
                    enctype: 'multipart/form-data',
                    processData: false,  // tell jQuery not to process the data
                    contentType: false,   // tell jQuery not to set contentType
                    dataType: 'json',
                    success: function (res) {
                        let checked_rows;
                        let flag_checked;
                        if (res.view_flag.view == 1) {
                            checked_rows = '<input name="checked_' + model_option_spec_id + '" type="checkbox" class="boat_model" id="' + model_option_spec_id + '" checked>';
                        } else {
                            checked_rows = '<input name="checked_' + model_option_spec_id + '" type="checkbox" class="boat_model" id="' + model_option_spec_id + '">';
                        }
                        if (res.view_flag.flag == 1) {
                            flag_checked = '<input name="flag_' + model_option_spec_id + '" type="checkbox" class="boat_model" id="' + model_option_spec_id + '" checked>';
                        } else {
                            flag_checked = '<input name="flag_' + model_option_spec_id + '" type="checkbox" class="boat_model" id="' + model_option_spec_id + '">';
                        }
                        alert('Model Specifications Edited')
                        $("#specs_" + model_option_spec_id).html('' +
                            '<td class="align-middle" style="text-align: center;"><a id="edit-item" data-item-id="' + model_option_spec_id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;<a id="delete-item" data-item-id="' + model_option_spec_id + '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" ><i class="fas fa-trash"></i></a></td>' +
                            '<td style="cursor: pointer;" class="srno">' + res.view_flag.ordering + '</td><td>' + model_option_spec_id + '</td>' +
                            '<td class="align-middle description">' + desc + '<i class="fas fa-image" style="float:right"></i></td>' + '' +
                            '<td class="align-middle take">' + take + '</td>' + '' +
                            '<td class="align-middle dealer text-right">' + dealer + '</td>' + '' +
                            '<td class="align-middle retail text-right">' + retail + '</td>' + '' +
                            '<td class="align-middle part">' + part + '</td>' +
                            '<td class="align-middle part">' + checked_rows + '</td>' +
                            '<td class="align-middle part">' + flag_checked + '</td>' +
                            '<td class="solidcolor" '  + (solidcolor ? 'style="background-color:' + solidcolor + '"' : '') + '>'
                            + (solidcolor ? solidcolor : '') +'</td>+');

                    }
                });
                event.preventDefault();
            });
            // on modal hide
            $('#edit-modal').on('hide.bs.modal', function () {
                $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                $("#editmodelformoptions").trigger("reset");
            })
            $(document).on('click', "#add-item", function () {
                var options = {
                    'backdrop': 'static'
                };
                $('#add-new-modal').modal(options)
            })
            // on modal show
            $('#add-new-modal').on('show.bs.modal', function () {
                $('#add-submit').on('click', function (event) {
                    var descnew = $('input[name="modal-input-desc-new"]').val();
                    var takenew = $('input[name="modal-input-take-new"]').val();
                    var dealernew = $('input[name="modal-input-dealer_price-new"]').val();
                    var retailnew = $('input[name="modal-input-retail_price-new"]').val();
                    var partnew = $('input[name="modal-input-part-number-new"]').val();
                    var model_option_id = $("#models-options").val();
                    var model_name = $("#models :selected").text();
                    var boat_name = $("#boats :selected").text();
                    var solid_color = $('input[name="modal-input-part_colornew"]').val();

                    var datanew = new FormData(document.getElementById("add-form"));
                    datanew.append('model_option_id',model_option_id);
                    datanew.append('descnew',descnew);
                    datanew.append('takenew',takenew);
                    datanew.append('dealernew',dealernew);
                    datanew.append('retailnew',retailnew);
                    datanew.append('partnew',partnew);
                    datanew.append('model_name',model_name);
                    datanew.append('boat_name',boat_name);
                    datanew.append('solid_color',solid_color);
                    $.ajax({
                        url: "{{url('ModelSpecs/add-new')}}",
                        type: "POST",
                        data: /*{
                            model_option_id: model_option_id,
                            descnew: descnew,
                            takenew: takenew,
                            dealernew: dealernew,
                            retailnew: retailnew,
                            partnew: partnew,
                            model_name,model_name,
                            boat_name:boat_name,
                            _token: '{{csrf_token()}}',
                        }*/datanew,
                        enctype: 'multipart/form-data',
                        processData: false,  // tell jQuery not to process the data
                        contentType: false,   // tell jQuery not to set contentType
                        dataType: 'json',
                        success: function (res) {
                            alert('Model Specifications Added');
                            $('#model-option-specs').append(res);
                            event.preventDefault();
                        }
                    });
                })
            })
            // on modal hide
            $('#add-new-modal').on('hide.bs.modal', function () {
                $("#add-new-modal").trigger("reset");
            })
            $(document).on('click', "#delete-item", function () {
                $(this).addClass('delete-item-trigger-clicked');
                var dl = $(".delete-item-trigger-clicked");
                var row = dl.closest(".data-row");
                var model_spec_id = dl.data('item-id');
                var model_name = $("#models :selected").text();
                var model_option_name = $("#models-options :selected").text();
                var desc = row.children(".description").text();
                var item_id = $(this).data('item-id');
                if (confirm("Are you sure you want to Delete ID: " + item_id + "?")) {
                    $.ajax({
                        url: "{{url('ModelSpecs/delete-specs')}}",
                        type: "POST",
                        data: {
                            model_option_spec_id: model_spec_id,
                            model_name:model_name,
                            model_option_name:model_option_name,
                            desc:desc,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            alert('Model Specifications Deleted');
                            $('.edit-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                            $('#specs_' + model_spec_id).remove();
                            //event.preventDefault();
                        }
                    });
                }
            })

            $(document).on('click', '#show-attachment-modelsspecs', function () {


                //console.log($(this).data('itemId'));
                var model_attachment_id = $(this).data('itemId');
                $.ajax({
                    url: "{{url('modelspecs/GetAttachments')}}",
                    type: "POST",
                    data: {
                        model_attachment_id: model_attachment_id,
                        is_child:'N',
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        window.open(res, '_blank');
                    }
                });
            });

            @endcan

            function sendOrderToServer() {

                var boat = $("#boats option:selected").text();
                var year = $("#years option:selected").text();
                var models = $("#models option:selected").text();

                var modeloptions = $("#models-options option:selected").text();
                var order = [];
                var token = $('meta[name="csrf-token"]').attr('content');
                $('tr.row1').each(function(index,element) {
                    order.push({
                        model_id: $(this).attr('data-id'),
                        ordering: index+1
                    });


                });
                $(".row1 .srno").each(function(index) {
                    var value = $(this).text();
                    ///console.log(value);
                    $(this).text(index+1);
                })
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    url: "{{ route('product-model-specs.ordering') }}",
                    data: {
                        order: order,
                        boat:boat.trim(),
                        year:year,
                        models:models,
                        modeloptions:modeloptions,
                        _token: token
                    },
                    success: function(response) {
                        if (response.status == "success") {
                            console.log(response);
                        } else {
                            console.log(response);
                        }
                    }
                });
            }


        });

        function deleteAttachmentRow(_this, options, count) {

            var conf = confirm("Are you sure you want to Delete Image: " + count + '?');

            if (conf == true) {


                console.log(_this);
                var row = $(_this).closest(".data-row");


                var attachment_id = row.children(".result_id").text();


                $(_this).closest('tr').remove();


                $.ajax({
                    url: '/productmodels/delete-attachment',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'attachment_id': options,
                        'is_child':'N',
                    },
                    success: function (result) {

                    }
                });

            }
        }
    </script>

    <!-- Attachment Modal -->
    <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="edit-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Edit Specs</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form method='post' action='' enctype="multipart/form-data" id="editmodelformoptions">
                <div class="modal-body" id="attachment-body-content">

                    <div class="card text-white bg-dark mb-0">
                        <div class="card-body">
                            <!-- desc -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-id">Description</label>
                                <input type="text" name="modal-input-desc" class="form-control"
                                       id="modal-input-desc" required>
                            </div>
                            <!-- /desc -->
                            <!-- Take -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-take">Take%</label>
                                <input type="number" name="modal-input-take" class="form-control"
                                       id="modal-input-take">
                            </div>
                            <!-- /Take -->
                            <!-- dealer_price -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-dealer_price">Dealer Price</label>
                                <input type="number" name="modal-input-dealer_price" class="form-control"
                                       id="modal-input-dealer_price" required>
                            </div>
                            <!-- /dealer_price -->
                            <!-- retail_price -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-retail_price">Retail Price</label>
                                <input type="number" name="modal-input-retail_price" class="form-control"
                                       id="modal-input-retail_price" required>
                            </div>
                            <!-- /retail_price -->
                            <!-- part_number -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-part_number">Part Number</label>
                                <input type="text" name="modal-input-part_number" class="form-control"
                                       id="modal-input-part_number" required>
                            </div>
                            <!-- /part_number -->

                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-part_color">Part Color</label>
                                <input type="text" name="modal-input-part_color" class="form-control"
                                       id="modal-input-part_color">
                            </div>

                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-image"> Select Image :</label>
                                <input type='file' name='file' id='file' class='form-control' accept="image/*"
                                       {{--onchange="validateFileType()"--}} value=""/>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="modal-input-spec-id" class="form-control" id="modal-input-spec-id"
                           required>
                    <input type="hidden" name="_token" class="form-control" id="_token" value="{{csrf_token()}}" />

                </div>
                </form>

                <div class="modal-footer">
                    <button type="button" class="btn green-btn" id="edit-submit" data-dismiss="modal">Update</button>
                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                </div>
                <div class="table-responsive">
                <table class="table table-on-create" id="attachment-table"
                       style="margin-top: 30px;">
                </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /Attachment Modal -->

    <!-- Attachment Modal -->
    <div class="modal fade" id="add-new-modal" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Add New Specs</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
<!--                <form id="add-form"  method="POST" action="">-->
                    <form method='post' action='' enctype="multipart/form-data" id="add-form" class="form-horizontal">
                    <div class="modal-body" id="attachment-body-content">

                        <div class="card text-white bg-dark mb-0">
                            <div class="card-body">
                                <!-- desc -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-desc-new">Description</label>
                                    <input type="text" name="modal-input-desc-new" class="form-control"
                                           id="modal-input-desc-new" required>
                                </div>
                                <!-- /desc -->
                                <!-- Take -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-take-new">Take%</label>
                                    <input type="number" name="modal-input-take-new" class="form-control"
                                           id="modal-input-take">
                                </div>
                                <!-- /Take -->
                                <!-- dealer_price -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-dealer_price-new">Dealer
                                        Price</label>
                                    <input type="number" name="modal-input-dealer_price-new" class="form-control"
                                           id="modal-input-dealer_price-new" required>
                                </div>
                                <!-- /dealer_price -->
                                <!-- retail_price -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-retail_price-new">Retail
                                        Price</label>
                                    <input type="number" name="modal-input-retail_price-new" class="form-control"
                                           id="modal-input-retail_price-new" required>
                                </div>
                                <!-- /retail_price -->
                                <!-- part_number -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-part-number-new">Part Number</label>
                                    <input type="text" name="modal-input-part-number-new" class="form-control"
                                           id="modal-input-part-number-new" required>
                                </div>
                                <!-- /part_number -->

                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-part_colornew">Part Color</label>
                                    <input type="text" name="modal-input-part_colornew" class="form-control"
                                           id="modal-input-part_colornew">
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-image"> Select Image :</label>
                                    <input type='file' name='file' id='file' class='form-control' accept="image/*"
                                           {{--onchange="validateFileType()"--}} value=""/>
                                </div>

                                <input type="hidden" name="_token" class="form-control" id="_token" value="{{csrf_token()}}" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn green-btn" id="add-submit" data-dismiss="modal">Submit
                        </button>
                        <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>


        </div>
    </div>
    <!-- /Attachment Modal -->
@endsection
