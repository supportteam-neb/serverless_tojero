@extends('layouts.app')
@section('title', 'Admin '.$product_name.' Year List')
@section('content')
    <div class="container boatyears-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">

                <div class="card-header" style="background: #232f3e !important;">Admin {{$product_name}} Year List
                    <span class="float-right">
                            @can('boat-create')
                            <a class="btn btn-primary green-btn" href="{{ route('productyears.index') }}">{{$product_name}} Years</a>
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
                </div>
                <div class="form-group">
                    <table class="bordered dataTable dataTables_scrollBody" id="years"></table>
                </div>
            </div>
        </div>
        <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        @push('style')
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
            <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
            <style type="text/css">
                table.dataTable {
                    /*border-collapse: collapse;*/
                }
                .dataTables_wrapper.no-footer .dataTables_scrollBody {
                    border-bottom: 1px solid #676a6c;
                    border-radius: 0 0 8px 8px;
                }
                .dataTables_scrollBody {
                    border-left: solid 1px #676a6c;
                    border-right: solid 1px #676a6c;
                    border-bottom: solid 1px #676a6c;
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
            </style>
        @endpush
        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
            <script>
                $('#boats').select2({
                    placeholder: "Select {{$product_name}}",
                    width: "resolve",
                    templateResult: function(data) {
                        return data.text;
                    },
                    sorter: function(data) {
                        return data.sort(function(a, b) {
                            return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                        });
                    }
                });
            </script>
        @endpush
        <script>
            $(document).ready(function () {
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
                            console.log(result);
                            $('#years').append('<thead class="thead-dark"><tr>' +
                                '<th style="background: #232f3e !important;">ID</th>' +
                                '<th style="background: #232f3e !important;">Year</th>' +
                                '<th style="background: #232f3e !important;">Year Visible {{$product_name}} Order</th>' +
                                '<th style="background: #232f3e !important;">Year Visible Price List</th>' +
                                '</tr></thead>');
                            $.each(result.years, function (key, value) {
                                let visible_checked;
                                let price_checked;
                                if (value.year_visible) {
                                    visible_checked = '<input name="checked_' + value.id + '" type="checkbox" class="year" id="' + value.id + '" checked>';
                                } else {
                                    visible_checked = '<input name="checked_' + value.id + '" type="checkbox" class="year" id="' + value.id + '">';
                                }
                                if (value.price_list) {
                                    price_checked = '<input name="price_' + value.id + '" type="checkbox" class="year" id="' + value.id + '" checked>';
                                } else {
                                    price_checked = '<input name="price_' + value.id + '" type="checkbox" class="year" id="' + value.id + '">';
                                }
                                $('#years').append('<tbody><tr>' +
                                    '<td>' + value.id + '</td>' +
                                    '<td>' + value.year + '</td>' +
                                    '<td>' + visible_checked + '</td>' +
                                    '<td>' + price_checked + '</td>' +
                                    '</tr></tbody>');
                            });
                        }
                    });
                });
            });
            $(document).on('change', "input[name^='checked_']", function () {
                let id = $(this).attr("id");
                console.log(id)
                $.ajax({
                    url: "{{url('/product/product-year-visible')}}",
                    type: "POST",
                    data: {
                        id: id,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    success: function (res) {}
                });
            });
            $(document).on('change', "input[name^='price_']", function () {
                let id = $(this).attr("id");
                $.ajax({
                    url: "{{url('/product/product-year-price')}}",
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
        </script>
@endsection
