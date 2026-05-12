@extends('layouts.app')
@section('title', 'Admin '.$product_name.' Order Logs')
@section('content')

    @can('activity-log')
        <div class="container inner-main order-activity-log">
            <div class="justify-content-center">
                @if (\Session::has('success'))
                    <div class="alert alert-success">
                        <p>{{ \Session::get('success') }}</p>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">Admin {{$product_name}} Order Logs

                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-1">&nbsp;</div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="name"><strong>User ID</strong></label>
                                    <select name="filter_user_id" id="filter_user_id" class="form-control" required multiple>
                                        @foreach($user as $user)
                                            <option value="{{ $user->id }}">{{ $user->id .' - '. $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="name"><strong>Order ID</strong></label>
                                    <select name="filter_order_id" id="filter_order_id" class="form-control" required multiple>
                                        @foreach($boat_order as $orderId)
                                            <option value="{{ $orderId->order_id }}">{{ $orderId->order_id }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="name"><strong>DC ID</strong></label>
                                    <select name="filter_dc_id" id="filter_dc_id" class="form-control" required multiple>
                                        @foreach($boat_order as $dcId)
                                            <option value="{{ $dcId->dc_id }}">{{ $dcId->dc_id }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1" style="display: inline;height: 96px;line-height: 96px">
                                <div class="form-group">
                                    <button type="button" name="reset" id="reset" class="btn red-btn"
                                            style="background: #a44646 !important; border-color: #a44646 !important;">
                                        Reset
                                    </button>
                                </div>
                            </div>
                            <div class="col-sm-1">&nbsp;</div>
                        </div>

                        <table class="bordered" id="editable">
                                {{--<thead>
                                <tr style="text-align: center;">
                                    <th>No</th>
                                    <th>Description</th>
                                    --}}{{-- <th>URL</th>--}}{{--
                                    --}}{{-- <th>Method</th>--}}{{--
                                    <th>IP</th>
                                    <th width="300px">User Agent</th>
                                    <th>User ID</th>
                                    <th>Order ID</th>
                                    <th>DC ID</th>
                                    <th>DateTime (UTC)</th>
                                    --}}{{-- <th>Action</th>--}}{{--
                                </tr>
                                </thead>--}}
                               {{-- @if($logs->count())
                                    <tbody>
                                    @foreach($logs as $key => $log)
                                        <tr>
                                            <td style="text-align: center">
                                                {{$log->id}}
                                                --}}{{--{{ ++$key }}--}}{{--</td>
                                            <td><?php echo html_entity_decode($log->subject); ?></td>
                                            --}}{{-- <td class="text-success">{{ $log->url }}</td>--}}{{--
                                            --}}{{--   <td><label class="label label-info" style="text-align: justify;">{{ $log->method }}</label></td>--}}{{--
                                            <td class="text-warning">{{ $log->ip }}</td>
                                            <td class="text-danger">{{ $log->agent }}</td>
                                            <td>{{ $log->user_id }}</td>
                                            <td>{{ $log->order_id }}</td>
                                            <td>{{ $log->dc_id }}</td>
                                            <td><?php
                                                echo date("F j, Y, g:i a", strtotime($log->created_at));
                                                ?></td>
                                            --}}{{--<td><button class="btn btn-danger btn-sm">Delete</button></td>--}}{{--
                                        </tr>
                                    @endforeach
                                    </tbody>
                                @endif--}}
                            </table>
                          {{--  <div class="d-flex justify-content-center">
                                {{  $logs->render('pagination::bootstrap-4') }}
                            </div>--}}

                    </div>
                </div>
            </div>
        </div>


        @push('style')
            <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
                    border-radius: 0 0 8px 8px;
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
                    /*background: steelblue;*/
                    /*border-left: solid 1px steelblue !important;*/
                    /*border-right: solid 1px steelblue !important;*/
                    /*border-top-left-radius: 5px;*/
                    /*border-top-right-radius: 5px;*/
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
                table.dataTable thead th, table.dataTable thead td {
                    background: #232f3e !important;
                }
            </style>
        @endpush
        @push('scripts')
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>

            <script type="text/javascript"
                    src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
                    defer></script>
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

            <script>
                $(document).ready(function () {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });


                    var response = '';
                    $.ajax({
                        type: "POST",
                        url: "{{ route('getOderLogs') }}",
                        async: false,
                        success: function (text) {
                            response = text.data;

                        }
                    });
                    var columnDefs = [

                        {
                            title: "ID",
                            width: "10%",
                            data: null,
                            targets: 0,
                            sortable: false,
                            render: function (data) {
                                return (data['id']);
                            }
                        },
                        {
                            title: "Description",
                            width: "60%",
                            data: null,
                            targets: 1,
                            render: function (data) {
                                return (data['subject']);
                            }
                        },
                        {
                            title: "IP",
                            width: "10%",
                            data: null,
                            targets: 2,
                            render: function (data) {
                                return (data['ip']);
                            }
                        },
                        {
                            title: "User Agent",
                            width: "20%",
                            data: null,
                            targets: 3,
                            render: function (data) {
                                return (data['agent']);
                            }
                        },
                        {
                            title: "User ID",
                            width: "10%",
                            data: null,
                            targets: 4,
                            render: function (data) {
                                //let suffix = (data['user_id']).replace(/[^0-9]/g, '');
                                //let suffix = (data['user_id'])//.animate({color:'pink'});
                               return (data['user_id']);
                                //let suffix = (data['user_id'])
                                //return (suffix);
                            }
                        },
                        {
                            title: "Order ID",
                            width: "10%",
                            data: null,
                            targets: 5,
                            render: function (data) {
                                return (data['order_id']);
                            }
                        },
                        {
                            title: "DC ID",
                            width: "10%",
                            data: null,
                            targets: 6,
                            render: function (data) {
                                return (data['dc_id']);
                            }
                        },
                        {
                            title: "DateTime",
                            width: "20%",
                            data: null,
                            targets: 7,
                            render: function (data) {
                                return convertUTCToUserTimezone(data['created_at']);
                            }
                        },

                    ];

                    var table = $('#editable').DataTable({
                        "order": [[0, "desc"]],
                        "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                        destroy: true,
                        autoWidth: false,
                        columnDefs: columnDefs,
                        deferRender: true,
                        scrollX: true,
                        scrollCollapse: true,
                        scroller: true,
                        data: response,
                    });

                    $('#filter_user_id').select2({
                        //multiple: true,
                        //closeOnSelect: false,
                        placeholder: "Select User ID",
                        width: "resolve",
                    }).on('change.select2', function (e) {
                        var data = $.map( $(this).select2('data'), function( value ) {
                            return '^' + value.id.replace('(', '\\(').replace(')', '\\)').trim() + '$';
                        });
                        var searchTerm = '';
                        if (data.length > 0) {
                            searchTerm = data.join('|');
                        }
                        table.column(4).search(searchTerm, true, false).draw();
                        // if (value.id !== '') {
                        //     return value.id.trim();
                        // }
                        // var data_user = $.map($('#filter_user_id').select2('data'), function (value, key) {
                        //     if (value.id !== '') {
                        //         return value.id.trim();
                        //     }
                        // });
                        // if (data_user.length === 0) {
                        //     data_user = [""];
                        // }
                        // var val = data_user.join('|');
                        // table.column(4).search(val ? '^' + val + '$' : '', true, false).draw();
                    });
                    $('#filter_order_id').select2({
                        //multiple: true,
                        //closeOnSelect: false,
                        placeholder: "Select Order ID",
                        width: "resolve",
                    }).on('change', function (e) {
                        var data = $.map( $(this).select2('data'), function( value ) {
                            return '^' + value.text.replace('(', '\\(').replace(')', '\\)').trim() + '$';
                        });
                        var searchTerm = '';
                        if (data.length > 0) {
                            searchTerm = data.join('|');
                        }
                        table.column(5).search(searchTerm, true, false).draw();
                    });
                    $('#filter_dc_id').select2({
                        //multiple: true,
                        //closeOnSelect: false,
                        placeholder: "Select DC ID",
                        width: "resolve",
                    }).on('change', function (e) {
                        var data = $.map( $(this).select2('data'), function( value ) {
                            return '^' + value.text.replace('(', '\\(').replace(')', '\\)').trim() + '$';
                        });
                        var searchTerm = '';
                        if (data.length > 0) {
                            searchTerm = data.join('|');
                        }
                        table.column(6).search(searchTerm, true, false).draw();
                    });

                    $('#reset').click(function () {
                        location.reload(true);
                    });
                });



               /* $(document).ready(function () {
                    $('#editable').DataTable( {
                        "paging":   false,
                        "ordering": true,
                        "info":     false,
                        "order": [[0, "desc"]],
                        "length":100,
                        "pagingType": "full_numbers",
                        processing: true,
                        serverSide: true,
                        ajax: "{{route('getOderLogs')}}",



                    } );
                });*/
            </script>
        @endpush
    @endcan
@endsection
