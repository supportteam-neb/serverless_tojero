
@extends('layouts.app')
@section('title', 'Admin Update '.$product_name.' Base Price')
@section('content')
    <div class="container inner-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Update {{$product_name}} Base Price
                    <span class="float-right">
                        @can('boat-create')
                            @can('model-specs-edit')    <a class="btn btn-primary green-btn" href="{{ route('productmodels.editbase') }}">Edit Base Price</a> @endcan('model-specs-edit')
                                <a class="btn btn-primary green-btn" href="{{ route('productmodels.create') }}">New Model</a>
                                <a class="btn btn-primary green-btn" href="{{ route('productmodels.index') }}">Back</a>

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

                  {{--  <div class="form-group" col-md-6>

                        <select id="models" class="form-control">
                        </select>
                    </div>--}}

                    <table class="bordered dataTable dataTables_scrollBody" id="model-base-price"></table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
        <style>
            /*For color change*/
            table.dataTable thead th, table.dataTable thead td {
                background: #232f3e !important;
            }
        </style>
        <style type="text/css">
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
            #editable_filter [type="search"] {
                outline-offset: -2px;
                -webkit-appearance: none;
                border: 2px solid #232f3e !important;
                box-shadow: 3px 3px 5px #ccc;
                border-radius: 5px;
            }
            #editable_filter label {
                color: #1a4d80;
            }
            #editable_filter:focus-visible {
                outline: none !important;
            }
            #editable_filter input:focus-visible {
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
                border: none;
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
        </script>
    @endpush
    <script>
        $(document).ready(function () {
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
                    url: "{{url('/product/fetch-model-base-price')}}",
                    type: "POST",
                    data: {
                        year_id: idYears,
                        boat_id: idBoat,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        $('#model-base-price').html('');
                        $('#model-base-price').append('<thead class="thead-dark"><tr>' +
                            '<td>id</td>' +
                            '<td>Name</td>' +
                            '<td class="">Dealer Price</td>' +
                            '<td class="">Retail Price</td>' +
                            '<td class="">Seating</td>' +
                            '<td class="">Type</td><td></td></tr></thead>');
                        $.each(res.modelsprice, function (key, value) {
                            $('#model-base-price').append('<tbody>' +
                                '<tr class="data-row" id="specs_' + value.id + '"><td>' + value.id + '</td>' + '' +
                                '<td class="align-middle description">' + value.name + '</td>' + '' +
                                '<td class="align-middle dealer text-right">' + value.dealer_price + '</td>' + '' +
                                '<td class="align-middle retail text-right">' + value.retail_price + '</td>' + '' +
                                '<td class="align-middle seating">' + value.seating + '</td>' + '' +
                                '<td class="align-middle type_models">' + value.type + '</td>' +
                                '<td class="align-middle" style="text-align: left;">' +
                                '<a class="text-left" id="edit-item" data-item-id="' + value.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit">' +
                                '<i class="fas fa-edit"></i></a>' +
                                '</td></tr></tbody>');
                        });
                    }
                });
            });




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

                var dealer = row.children(".dealer").text();
                var retail = row.children(".retail").text();

                var seating = row.children(".seating").text();

                var type_models = row.children(".type_models").text();


                // fill the data in the input fields
                $("#modal-input-desc").val(desc);

                $("#modal-input-dealer_price").val(dealer);
                $("#modal-input-retail_price").val(retail);
                $("#modal-input-seating").val(seating);
                $("#modal-input-type-models").val(type_models);

                $("#modal-input-spec-id").val(model_spec_id);
                $('#edit-submit').one('click', function (event) {
                    var desc = $("#modal-input-desc").val();

                    var dealer = $("#modal-input-dealer_price").val();
                    var retail = $("#modal-input-retail_price").val();
                    var idBoat = $('#boats option:selected').text();
                    var seating = $('#modal-input-seating').val();
                    var type_models = $('#modal-input-type-models').val();

                    $.ajax({
                        url: "{{url('ModelBase/edit')}}",
                        type: "POST",
                        data: {
                            model_option_spec_id: model_spec_id,
                            desc: desc,
                            dealer: dealer,
                            retail: retail,
                            idBoat:idBoat,
                            seating:seating,
                            type_models:type_models,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            alert('Model Price Edited');

                            $("#specs_" + model_spec_id).html('' +
                                '<td>' + model_spec_id + '</td>' +
                                '<td class="align-middle description">' + desc + '</td>' +
                                '<td class="align-middle dealer text-right">' + dealer + '</td>' + '' +
                                '<td class="align-middle retail text-right">' + retail + '</td>' + '' +
                                '<td class="align-middle seating">' + seating + '</td>' + '' +
                                '<td class="align-middle type_models">' + type_models + '</td>' +
                                '<td class="align-middle" style="">' +
                                '<a id="edit-item" data-item-id="' + model_spec_id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit">' +
                                '<i class="fas fa-edit"></i>' +
                                '</a></td>');
                            event.preventDefault();
                        }
                    });
                });
            })
            // on modal hide
            $('#edit-modal').on('hide.bs.modal', function () {
                $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                $("#edit-form").trigger("reset");
            })

        });

        function onlyNumbers(event) {
            if (event.type == "paste") {
                var clipboardData = event.clipboardData || window.clipboardData;
                var pastedData = clipboardData.getData('Text');
                if (isNaN(pastedData)) {
                    event.preventDefault();

                } else {
                    return;
                }
            }
            var keyCode = event.keyCode || event.which;
            if (keyCode >= 96 && keyCode <= 105) {
                // Numpad keys
                keyCode -= 48;
            }
            var charValue = String.fromCharCode(keyCode);
            if (isNaN(parseInt(charValue)) && event.keyCode != 8) {
                event.preventDefault();
            }
        }

        $('#modal-input-dealer_price').on('input', function(event) {
            var s = $('#modal-input-dealer_price').val().toString();
            var x = s.replace(/[^\d]/gi, '');
            var final = x.toFixed(0);
            $('#myInput').val(x);
        })
    </script>


    <!-- Attachment Modal -->
    <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="edit-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Edit Base Price</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="attachment-body-content">

                    <div class="card text-white bg-dark mb-0">
                        <div class="card-body">
                            <!-- desc -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-id">Name</label>
                                <input type="text" name="modal-input-desc" class="form-control"
                                       id="modal-input-desc" required>
                            </div>
                            <!-- /desc -->

                            <!-- dealer_price -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-dealer_price">Dealer Price</label>
                                <input  type="number" name="modal-input-dealer_price" class="form-control"
                                       id="modal-input-dealer_price" required onkeypress='return event.charCode >= 48 && event.charCode <= 57' onpaste="onlyNumbers(event)">
                            </div>
                            <!-- /dealer_price -->
                            <!-- retail_price -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-retail_price">Retail Price</label>
                                <input  type="number" name="modal-input-retail_price" class="form-control"
                                       id="modal-input-retail_price" required onkeypress='return event.charCode >= 48 && event.charCode <= 57' onpaste="onlyNumbers(event)">
                            </div>
                            <!-- /retail_price -->

                            <!-- seating -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-seating">Seating</label>
                                <input  type="number" name="modal-input-seating" class="form-control"
                                        id="modal-input-seating" required onkeypress='return event.charCode >= 48 && event.charCode <= 57' onpaste="onlyNumbers(event)">
                            </div>
                            <!-- /seating -->
                            <!-- Type -->
                            <div class="form-group">
                                <label for="modal-input-type-models" class="col-form-label">Type</label>

                                <select class="form-control" id="modal-input-type-models"
                                        name="modal-input-type-models" required>
                                    <option value=""></option>
                                    <option value="Bowrider">Bowrider</option>
                                    <option value="Pontoon">Pontoon</option>

                                </select>
                            </div>
                            <!-- /Type -->
                        </div>
                    </div>
                    <input type="hidden" name="modal-input-spec-id" class="form-control" id="modal-input-spec-id"
                           required>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn green-btn" id="edit-submit" data-dismiss="modal">Update</button>
                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /Attachment Modal -->
@endsection
