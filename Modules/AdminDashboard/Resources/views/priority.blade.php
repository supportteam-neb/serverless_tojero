@extends('layouts.app')
@section('title', 'Admin '.$product_name.' Priority Dashboard')
@section('content')

    <style type="text/css">
        table.dataTable tbody th, table.dataTable tbody td {
            font-size: 14px !important;
            font-weight: 500;
        }

        table.dataTable tbody th, table.dataTable tbody th {
            font-size: 14px !important;
            font-weight: 700 !important;
            color: black;
        }

        #editable {
            font-size: 12px;
            text-align: center;
        }

        .table td, .table th {
            padding: 7px !important;
        }

        .container {
            /*max-width: 96% !important;*/
        }
    </style>
    <div class="container boat-orders-new inner-main main-admindash">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    Admin {{$product_name}} Priority Dashboard
                    <span class="float-right">
                        <a class="btn btn-primary green-btn" href="{{ route('product-orders.index') }}">{{$product_name}} Orders</a>
                     </span>
                </div>
                <div class="card-body">
                    <div class="row" id="advance_filter">

                        <div class='col-sm-12 row'>

                            <div class="col-md-2" style="display: inline;height: 96px;line-height: 96px"></div>
                            <div class="col-md-6" style="display: inline;">
                                <div class="form-group">
                                    <label for="name"><strong>User</strong></label>
                                    <select name="filter_user" id="filter_user" class="form-control" required>
                                        <option value="">Select User</option>
                                        @foreach ($usersdealer as $data)
                                            <option value="{{$data->id}}">
                                                {{$data->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-4" style="display: inline;height: 96px;line-height: 96px">

                                <div class="form-group">

                                    <button type="button" name="filter" id="filter" class="btn green-btn">Show Priority
                                    </button>

                                    <button type="button" name="reset" id="reset" class="btn red-btn" style="background: #a44646 !important; border-color: #a44646 !important;">Reset
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="priority">
                        <table id="priority" class="bordered dataTable dataTables_scrollBody" width="100%">
                            <thead class="thead-dark">
                            <tr>
                                <th width="30px">#</th>
                                <th width="65px">Priority No</th>
                                <th>Order ID</th>
                                <th>DC ID</th>
                                <th>Invoice</th>
                                <th>Mfg Status</th>
                                <th>Mfg</th>
                                <th>Year</th>
                                <th>Model</th>
                                <th>Color</th>
                                <th>Unique Id</th>
                                <th>Engine</th>
                            </tr>
                            </thead>
                            <tbody id="tablecontents">
                            </tbody>
                        </table>
                    </div>

                </div>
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

        <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>
        <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.css"/>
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

                /*border-left: solid 1px #676a6c;*/
                /*border-right: solid 1px #676a6c;*/
                /*border-bottom: solid 1px #676a6c;*/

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

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>
        <script type="text/javascript"
                src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
                defer></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script type="text/javascript">
            $('#filter_user').select2({
                placeholder: "Select User",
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
            $(document).ready(function () {

                $('#filter').click(function () {

                    var filter_user = $('#filter_user').val();


                    if (filter_user != '') {
                        // $('#editable').DataTable().destroy();
                        fill_datatable(filter_user);

                    } else {
                        alert('Select One filter option');
                    }
                });

                $('#reset').click(function () {

                    $('#filter_user').val('');
                    $('#priority').DataTable().destroy();
                    location.reload(true);
                    //   fill_datatable();
                });

                function fill_datatable(filter_user = '') {

                    //$('#priority').DataTable().destroy();
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        url: "{{route('admindashboard.prioritydata')}}",
                        type: "POST",
                        data: {
                            user_id: filter_user,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            $('#priority').DataTable().destroy();
                            $('#tablecontents').html(res);

                            $("#priority").DataTable({


                                paging: false,
                                processing: true,
                                serverSide: false,
                            });

                            $("#tablecontents").sortable({
                                items: "tr",
                                cursor: 'move',
                                opacity: 100,
                                update: function () {
                                    sendOrderToServer();
                                }
                            });
                        }
                    });


                }

                function sendOrderToServer() {
                    var order = [];
                    var token = $('meta[name="csrf-token"]').attr('content');
                    $('tr.row1').each(function (index, element) {

                        order.push({
                            order_id: $(this).attr('data-id'),
                            priority: index + 1
                        });

                    });

                    $(".row1 .srno").each(function (index) {
                        var value = $(this).text();
                        //console.log(value);
                        $(this).text(index + 1);
                    })

                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        url: "{{ route('product-order.prioritydata') }}",
                        data: {
                            order: order,
                            _token: token
                        },
                        success: function (response) {
                            if (response.status == "success") {
                                console.log(response);
                            } else {
                                console.log(response);
                            }
                        }
                    });
                }
            });

        </script>
    @endpush

@endsection
