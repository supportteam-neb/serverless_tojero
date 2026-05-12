@extends('layouts.app')
@section('title', 'Admin Email Logs')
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
                    <div class="card-header" style="background: #232f3e !important;">Admin Email Logs

                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-1">&nbsp;</div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="name"><strong>User ID</strong></label>
                                    <select name="filter_user_id" id="filter_user_id" class="form-control" required multiple>
                                        @foreach($singleData as $user)
                                            <option value="{{ $user['user_id'] }}">{{ $user['user_id'] .' - '. $user['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <?php
                                //dump($data);
                                ?>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="name"><strong>Order ID</strong></label>
                                    <select name="filter_order_id" id="filter_order_id" class="form-control" required multiple>
                                        @foreach($order_id as $value)
                                            <option value="{{ $value->type_id }}">{{ $value->type_id }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="name"><strong>Type</strong></label>
                                    <select name="filter_type" id="filter_type" class="form-control" required multiple>
                                        @foreach($type as $value)
                                            <option value="{{ $value->type }}">{{ ucfirst($value->type) }}</option>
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

                        <table class="bordered dataTable dataTables_scrollBody" id="user_table">
                            <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Order ID</th>
                                <th>Type</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Message</th>
                            </tr>
                            </thead>
                            @foreach($data as $value)
                                <tr>
                                    <td width="5%">{{ $value->id }}</td>
                                    <td width="5%">{{ $value->user_id }}</td>
                                    <td width="15%">{{ $value->name }}</td>
                                    <td width="5%">{{ $value->type_id }}</td>
                                    <td width="5%">{{ ucfirst($value->type) }}</td>

                                    <td>
                                        @php
                                            $emails = json_decode($value->to, true);
                                        @endphp

                                        @if(is_array($emails))
                                            @foreach($emails as $email)
                                                <label class="badge badge-dark">{{ $email }}</label>&nbsp;
                                            @endforeach
                                        @else
                                            <label class="badge badge-dark">{{ $value->to }}</label>
                                        @endif
                                    </td>


                                    <td>{{ $value->subject }}</td>
                                    <td width="1%"><a href="#" data-toggle="modal" data-target="#exampleModal_{{ $value->id }}"><i class="fas fa-envelope"></i></a></td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                    @foreach($data as $value)
                        <div class="modal fade" id="exampleModal_{{ $value->id }}" tabindex="-1"
                             aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Viewing Email Message</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p><b>To:</b>

                                                @php
                                                    $emails = json_decode($value->to, true);
                                                @endphp

                                                @if(is_array($emails))
                                                    @foreach($emails as $email)
                                                        <label class="badge badge-dark">{{ $email }}</label>&nbsp;
                                                    @endforeach
                                                @else
                                                    <label class="badge badge-dark">{{ $value->to }}</label>
                                                @endif



                                        </p>
                                        <p><b>Subject:</b> {{ $value->subject }}</p>
                                        <?php echo html_entity_decode($value->body); ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
        @push('style')
            <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

            <style>
                /*For color change*/
                .table .thead-dark th {
                    background-color: #232f3e !important;
                }
                .dataTables_wrapper .dataTables_paginate .fg-button {
                    background-color: #232f3e !important;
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
                input:focus-visible {
                    outline: none !important;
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
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>

            <script type="text/javascript"
                    src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
                    defer></script>
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

            <script>
                $(document).ready(function () {
                    var logs = $('#user_table').DataTable({
                        "order": [[0, "desc"]],
                        "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                    });

                    $('#filter_user_id').select2({
                        placeholder: "Select User ID",
                        width: "resolve",
                    }).on('change', function (e) {
                        var data = $.map( $(this).select2('data'), function( value ) {
                            return '^' + value.id.replace('(', '\\(').replace(')', '\\)').trim() + '$';
                        });
                        var searchTerm = '';
                        if (data.length > 0) {
                            searchTerm = data.join('|');
                        }
                        logs.column(1).search(searchTerm, true, false).draw();
                    });
                    $('#filter_order_id').select2({
                        placeholder: "Select Order ID",
                        width: "resolve",
                    }).on('change', function (e) {
                        var data = $.map($(this).select2('data'), function (value, key) {
                            if (value.text !== '') {
                                return $.fn.dataTable.util.escapeRegex(value.text.trim());
                            }
                        });
                        if (data.length === 0) {
                            data = [""];
                        }
                        var val = data.join('|');
                        logs.column(3).search(val ? '^' + val + '$' : '', true, false).draw();
                    });
                    $('#filter_type').select2({
                        placeholder: "Select Type",
                        width: "resolve",
                    }).on('change', function (e) {
                        var data = $.map($(this).select2('data'), function (value, key) {
                            if (value.text !== '') {
                                return $.fn.dataTable.util.escapeRegex(value.text.trim());
                            }
                        });
                        if (data.length === 0) {
                            data = [""];
                        }
                        var val = data.join('|');
                        logs.column(4).search(val ? '^' + val + '$' : '', true, false).draw();
                    });

                    $('#reset').click(function () {
                        location.reload(true);
                    });
                })
            </script>
        @endpush
    @endcan
@endsection
