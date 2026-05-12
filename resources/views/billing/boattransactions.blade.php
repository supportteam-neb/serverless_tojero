@extends('layouts.app')
@section('title', 'Admin '.$product_name.' Transactions')
@section('content')

    @can('transaction-boat')
        <div class="container inner-main order-activity-log">
            <div class="justify-content-center">
                @if (\Session::has('success'))
                    <div class="alert alert-success">
                        <p>{{ \Session::get('success') }}</p>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">{{$product_name}} Transactions

                    </div>
                    <div class="card-body">

                        <div style="float: right;cursor: pointer;" id="additional">
                            <h6>
                            <span id="filtersCollapseIcon"> Additional Filters
                                    <i class="fa fa-minus"></i></span>
                            </h6>
                        </div>
                        <div class="row" id="advance_filter">

                            <div class="col-md-2" style="display: inline;">
                                <div class="form-group">
                                    <select name="filter_mfg" id="filter_mfg" class="form-control"
                                            multiple="multiple" required>
                                        <!--                                            <option value="">Select Brands</option>-->
                                        @foreach ($boats as $key => $boat)
                                            <option value="{{$boat->name}}">
                                                {{$boat->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-1" style="display: inline;">
                                <div class="form-group">
                                    <select name="filter_year" id="filter_year" class="form-control"
                                            multiple="multiple" required>
                                        <!--                                            <option value="">Select Year</option>-->
                                        @foreach ($years as $key => $year)
                                            <option value="{{$year->year}}">
                                                {{$year->year}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1" style="display: inline;border: none !important;height: 24px;">
                                <div class="form-group">
                                    <select name="filter_model" id="filter_model" class="form-control" required
                                            multiple="multiple">
                                        <!--                                            <option value="">Select Model</option>-->
                                        @foreach ($models as $key => $model)
                                            <option value="{{$model->name}}">
                                                {{$model->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="input-group">

                                    <select name="filter_user" id="filter_user" class="form-control mr-2" required multiple>
                                        @foreach ($usersdealer as $data)
                                            <option value="{{$data->email}}">
                                                {{$data->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="col-md-1">
                                <div class="input-group">

                                    <select name="filter_currency" id="filter_currency" class="form-control mr-2" required multiple>

                                        <option value="usd">USD</option>
                                        <option value="aud">AUD</option>

                                    </select>
                                </div>

                            </div>
                            <div class="col-md-2">
                                <div class="input-group">

                                    <select name="filter_bankaccount" id="filter_bankaccount" class="form-control mr-2" required multiple>
                                        @foreach ($bankaccounts as $bankaccount)
                                            <option value="{{$bankaccount->account_name ." - ". $bankaccount->currency." - ".substr($bankaccount->account_number, -4)}}">
                                                {{$bankaccount->account_name ." - ". $bankaccount->currency." - ".substr($bankaccount->account_number, -4)}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="col-md-3">
                                <form action="" id="filtersForm">
                                    <div class="input-group">
                                        <input type="text" name="from-to" class="form-control mr-2" id="date_filter">

                                        <button type="button" name="filter" id="filter" onclick="filterTransactions()" class="btn btn-info inside_filter green-btn">
                                            Filter
                                        </button>&nbsp;&nbsp;
                                        <button type="button" name="reset" id="reset" class="btn red-btn" style="background: #a44646 !important; border-color: #a44646 !important;">Reset
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-4">


                            </div>


                            <br />
                            <div class="row col-md-12" style="margin-top: 30px;">
                                <div class="col-md-4">
                                    <table class="inputs">
                                        <tbody><tr>

                                            <td><input type="text" class="form-control" id="min" name="min" placeholder="Minimum Amount"></td>


                                            <td><input type="text" class="form-control" id="max" name="max" placeholder="Maximum Amount"></td>
                                        </tr>
                                        </tbody></table>

                                </div>
                                <div class="col-md-3" style="display: inline;line-height: 96px;text-align: center;">
                                    <div class="form-group">
                                        <div class="search-panel">

                                            <p><input type="hidden" id="price_range" value="{{$filterprices['fromprice']}},{{$filterprices['toprice']}}"></p>


                                        </div>
                                    </div></div>

                                <div class="col-md-2" style="display: inline;">

                                    <div class="form-group">

                                        <button onclick="filterAmount()" class="btn btn-outline-primary green-btn"
                                                style="border: 1px solid #46a546 !important">Filter
                                        </button>
                                    </div>
                                </div>

                            </div>

                        </div>
                        <br />

                        <table class="bordered" id="editable">

                            <tfoot>
                            <tr>
                                <th colspan="3" style="text-align:right">Total USD:<br />Total AUD:</th>
                                <th style="text-align:right"></th>
                            </tr>
                            </tfoot>
                        </table>
                        <div id="total"></div>

                    </div>
                </div>
            </div>
        </div>


        @push('style')
            <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
            <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css">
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
                /*For color change*/
                table.dataTable thead th, table.dataTable thead td {
                    background: #232f3e !important;
                }
                .search-panel {
                    margin-top: 10px !important;
                }
                .slider-container.theme-green {
                    width: 100% !important;
                }

                .theme-green .back-bar .selected-bar {
                    border-radius: 2px;
                    background-color: #fff !important;
                    background-image: linear-gradient(to bottom, #46a546, #46a546) !important;
                }
            </style>
            <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/range.css') }}">
        @endpush
        @push('scripts')
            <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
            <script type="text/javascript" src="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js"></script>


            <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
            <script src="{{ \Illuminate\Support\Facades\URL::asset('js/range.js') }}"></script>
            <script type="text/javascript"
                    src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
                    defer></script>
            <script>

                $(function(){
                    $('#price_range').jRange({
                        from: {{$filterprices['fromprice'] == "" ? 0 : $filterprices['fromprice']}},
                        to: {{$filterprices['toprice'] == "" ? 0 : $filterprices['toprice']}},
                        step: 10,
                        format: '$%s ',
                        width: 400,
                        showLabels: true,
                        isRange : true
                    });
                });

                $(document).ready(function () {

                    $('#filtersCollapseIcon').on('click', function () {
                        $("i", this).toggleClass("fa-plus");
                    });
                    $('#additional').on('click', function () {
                        $('#advance_filter').toggle();
                        $('#lay_column').toggle();
                        $('#editable_filter').toggle();
                        $('#editable_length').toggle();
                        $('#hide_filter').toggle();
                    });


                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });


                    var response = '';
                    $.ajax({
                        type: "POST",
                        url: "{{ route('getallBoatTransactions') }}",
                        async: false,
                        success: function (text) {
                            response = text.data;

                        }
                    });

                    jQuery.extend( jQuery.fn.dataTableExt.oSort, {
                        "special-pre": function ( a ) {

                            a = +(a.replace(/[^\d.+-]|\.(?=.*\.)/g, ''));
                            return parseFloat(a);
                        },
                        "special-asc": function ( a, b ) {
                            a = +(a.replace(/[^\d.+-]|\.(?=.*\.)/g, ''));
                            b = +(b.replace(/[^\d.+-]|\.(?=.*\.)/g, ''));

                            return ((a < b) ? -1 : ((a > b) ? 1 : 0));
                        },
                        "special-desc": function ( a, b ) {
                            a = +(a.replace(/[^\d.+-]|\.(?=.*\.)/g, ''));
                            b = +(b.replace(/[^\d.+-]|\.(?=.*\.)/g, ''));
                            return ((a < b) ? 1 : ((a > b) ? -1 : 0));
                        }
                    });

                    var columnDefs = [

                        { type: 'special', targets: [4] },
                        {
                            title: "Date",
                            width: "10%",
                            data: null,
                            targets: 0,
                            render: function (data) {
                                return convertUTCToUserTimezone(data['date_added']);  //return (data['date_added']);
                            }
                        },
                        {
                            title: "Client Name",
                            width: "10%",
                            data: null,
                            targets: 1,
                            //  sortable: false,
                            render: function (data) {
                                return (data['name']);
                            }
                        },
                        {
                            title: "Description",
                            width: "25%",
                            data: null,
                            targets: 2,
                            render: function (data) {
                                return (data['transaction_id']);
                            }
                        },
                        {
                            title: "Transaction ID",
                            width: "25%",
                            data: null,
                            targets: 3,
                            render: function (data) {
                                return (data['transactionid_new']);
                            }
                        },
                        {
                            title: "Amount",
                            width: "10%",
                            data: null,
                            targets: 4,
                            render: function (data) {
                                return (data['amount']);
                            }
                        },
                        {
                            title: "Email",
                            width: "10%",
                            data: null,
                            targets: 5,
                            visible:false,
                            render: function (data) {
                                return (data['email']);
                            }
                        },
                        {
                            title: "Bank Account",
                            width: "10%",
                            data: null,
                            targets: 6,
                            visible:true,
                            render: function (data) {
                                return (data['bank_account']);
                            }
                        },
                        {
                            title: "Internal Invoice Reference",
                            width: "10%",
                            data: null,
                            targets: 7,
                            visible:true,
                            render: function (data) {
                                return (data['internal_invoice_reference']);
                            }
                        },
                        {
                            title: "Original Amount USD",
                            width: "10%",
                            data: null,
                            targets: 8,
                            visible:false,
                            render: function (data) {
                                return (data['original_amount_usd']);
                            }
                        },
                        {
                            title: "Order of",
                            width: "10%",
                            data: null,
                            targets: 9,
                            visible:false,
                            render: function (data) {
                                return (data['order_of']);
                            }
                        },
                        {
                            title: "Currency",
                            width: "10%",
                            data: null,
                            targets: 10,
                            visible:true,
                            render: function (data) {
                                return (data['currency']);
                            }
                        },
                        {
                            title: "Original Amount AUD",
                            width: "10%",
                            data: null,
                            targets: 11,
                            visible:false,
                            render: function (data) {
                                return (data['original_amount_aud']);
                            }
                        },
                        {
                            title: "Mfg",
                            width: "10%",
                            data: null,
                            targets: 12,
                            visible:true,
                            render: function (data) {
                                return (data['mfg']);
                            }
                        },
                        {
                            title: "Year",
                            width: "10%",
                            data: null,
                            targets: 13,
                            visible:true,
                            render: function (data) {
                                return (data['year']);
                            }
                        },
                        {
                            title: "Model",
                            width: "10%",
                            data: null,
                            targets: 14,
                            visible:true,
                            render: function (data) {
                                return (data['model']);
                            }
                        },

                    ];

                    $('#editable').DataTable({
                        "order": [[1, "desc"]],
                        "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                        destroy: true,
                        autoWidth: false,
                        columnDefs: columnDefs,
                        deferRender: true,
                        scrollX: true,
                        scrollCollapse: true,
                        scroller: true,
                        data: response,
                        "footerCallback": function (tfoot, data, start, end, display) {
                            var api = this.api();

                            // Remove the formatting to get integer data for summation
                            var intVal = function ( i ) {
                                return typeof i === 'string' ?
                                    i.replace(/[\$,]/g, '')*1 :
                                    typeof i === 'number' ?
                                        i : 0;
                            };

                            // Total over all pages
                            /*var total = api
                                 .column( 8 )
                                 .data()
                                 .reduce( function (a,b) {
                                     return intVal(a) + parseFloat(b.original_amount);
                                 } );*/

                            var pageTotalusd = api
                                .column( 5, { page: 'current'} )
                                .data()
                                .reduce( function (a, b) {
                                    return intVal(a) + parseFloat(b.original_amount_usd);
                                }, 0 );

                            var pageTotalaud = api
                                .column( 8, { page: 'current'} )
                                .data()
                                .reduce( function (a, b) {
                                    return intVal(a) + parseFloat(b.original_amount_aud);
                                }, 0 );

                            pageTotalusd = numberWithCommas(pageTotalusd);
                            pageTotalaud = numberWithCommas(pageTotalaud);
                            // console.log(pageTotal);

                            // Update footer
                            $( api.column( 3 ).footer() ).html(
                                '$'+pageTotalusd +'<br /> $' +pageTotalaud
                            );
                            // $(api.column(4).footer()).html(p);
                            // $("#total").val(p);
                        },
                    });

                    var table = $('#editable').DataTable();

                    $('#filter_mfg').select2({
                        multiple: true,
                        closeOnSelect: false,
                        placeholder: "Select Brands"
                    }).on('change', function (e) {

                        var data = $.map($(this).select2('data'), function (value, key) {
                            //return value.text.trim() ? $.fn.dataTable.util.escapeRegex(value.text)  : null;

                            if (value.text !== '') {
                                return $.fn.dataTable.util.escapeRegex(value.text.trim());
                                //return value.text.trim();
                            }
                        });

                        //if no data selected use ""
                        if (data.length === 0) {
                            data = [""];
                        }

                        //join array into string with regex or (|)
                        var val = data.join('|');


                        table.column(12).search(val ? '^' + val + '$' : '', true, false).draw();

                    });

                    $('#filter_year').select2({
                        multiple: true,
                        closeOnSelect: false,
                        placeholder: "Select Year"
                    }).on('change', function (e) {

                        var data = $.map($(this).select2('data'), function (value, key) {
                            //return value.text.trim() ? $.fn.dataTable.util.escapeRegex(value.text)  : null;

                            if (value.text !== '') {
                                return $.fn.dataTable.util.escapeRegex(value.text.trim());
                                //return value.text.trim();
                            }
                        });

                        //if no data selected use ""
                        if (data.length === 0) {
                            data = [""];
                        }

                        //join array into string with regex or (|)
                        var val = data.join('|');

                        //search for the option(s) selected

                        //table.column(7).search( val ? val : '', true, false ).draw();
                        table.column(13).search(val ? '^' + val + '$' : '', true, false).draw();

                    });


                    $('#filter_model').select2({
                        multiple: true,
                        closeOnSelect: false,
                        placeholder: "Select Model"
                    }).on('change', function (e) {

                        var data = $.map($(this).select2('data'), function (value, key) {
                            //return value.text.trim() ? $.fn.dataTable.util.escapeRegex(value.text)  : null;

                            if (value.text !== '') {
                                return $.fn.dataTable.util.escapeRegex(value.text.trim());
                                //return value.text.trim();
                            }
                        });

                        //if no data selected use ""
                        if (data.length === 0) {
                            data = [""];
                        }

                        //join array into string with regex or (|)
                        var val = data.join('|');

                        table.column(14).search(val ? '^' + val + '$' : '', true, false).draw();

                    });

                    $('#filter_user').select2({
                        multiple: true,
                        closeOnSelect: false,
                        placeholder: "Select User"
                    }).on('change', function(e) {
                        var data = $.map( $(this).select2('data'), function( value, key ) {
                            if(value.id !== '') {
                                return value.id.trim();
                            }
                        });
                        if (data.length === 0) {
                            data = [""];
                        }
                        var val = data.join('|');
                        console.log(val);
                        table.column(5).search( val ? val : '', true, false ).draw();
                    });

                    $('#filter_bankaccount').select2({
                        multiple: true,
                        closeOnSelect: false,
                        placeholder: "Select Bank Account"
                    }).on('change', function(e) {
                        var data = $.map( $(this).select2('data'), function( value, key ) {
                            if(value.id !== '') {
                                return value.id.trim();
                            }
                        });
                        if (data.length === 0) {
                            data = [""];
                        }
                        var val = data.join('|');
                        console.log(val);
                        table.column(6).search( val ? val : '', true, false ).draw();
                    });

                    $('#filter_boat').select2({
                        multiple: true,
                        closeOnSelect: false,
                        placeholder: "Select Order Type"
                    }).on('change', function(e) {
                        var data = $.map( $(this).select2('data'), function( value, key ) {
                            if(value.id !== '') {
                                return value.id.trim();
                            }
                        });
                        if (data.length === 0) {
                            data = [""];
                        }
                        var val = data.join('|');
                        console.log(val);
                        table.column(9).search( val ? val : '', true, false ).draw();
                    });

                    $('#filter_currency').select2({
                        multiple: true,
                        closeOnSelect: false,
                        placeholder: "Select Currency"
                    }).on('change', function(e) {
                        var data = $.map( $(this).select2('data'), function( value, key ) {
                            if(value.id !== '') {
                                return value.id.trim();
                            }
                        });
                        if (data.length === 0) {
                            data = [""];
                        }
                        var val = data.join('|');
                        console.log(val);
                        table.column(10).search( val ? val : '', true, false ).draw();
                    });

                    $('#reset').click(function () {

                        location.reload(true);

                    });

                    const minEl = document.querySelector('#min');
                    const maxEl = document.querySelector('#max');

                    // Custom range filtering function
                    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                        let min = parseInt(minEl.value, 10);
                        let max = parseInt(maxEl.value, 10);
                        var tt = $(data[4]).text();
                        tt = tt.replace(/[^\d.-]/g, '');

                        let age = tt || 0; // use data for the Amount column

                        if (
                            (isNaN(min) && isNaN(max)) ||
                            (isNaN(min) && age <= max) ||
                            (min <= age && isNaN(max)) ||
                            (min <= age && age <= max)
                        ) {
                            return true;
                        }

                        return false;
                    });

                    //const table = new DataTable('#example');

                    // Changes to the inputs will trigger a redraw to update the table
                    minEl.addEventListener('input', function () {
                        table.draw();
                    });
                    maxEl.addEventListener('input', function () {
                        table.draw();
                    });


                });

                function numberWithCommas(number) {
                    number = number.toFixed(2);
                    var  parts = number.toString().split(".");
                    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                    return parts.join(".");
                }
                function filterTransactions() {

                    var table = $('#editable').DataTable();

                    $.fn.dataTable.ext.search.push(
                        function (settings, data, dataIndex) {
                            var date_range = $('#date_filter').val();


                            const myArray = date_range.split(" - ");
                            var min = myArray[0];
                            var max = myArray[1];

                            var date = data[0];
                            //console.log(date);
                            if (
                                (min === null && max === null) ||
                                (min === null && date <= max) ||
                                (min <= date && max === null) ||
                                (min <= date && date <= max)
                            ) {
                                return true;
                            }
                            return false;
                        }
                    );


                    table.draw();
                }

                function filterAmount() {



                    var table = $('#editable').DataTable();

                    $.fn.dataTable.ext.search.push(
                        function (settings, data, dataIndex) {
                            var price_range = $('#price_range').val();


                            const myArray = price_range.split(",");
                            var min = parseFloat(myArray[0]);
                            var max = parseFloat(myArray[1]);

                            var price = parseFloat(data[8]);

                            if (
                                (isNaN(min) && isNaN(max)) ||
                                (isNaN(min) && price <= max) ||
                                (min <= price && isNaN(max)) ||
                                (min <= price && price <= max)
                            ) {
                                return true;
                            }
                            return false;
                        }
                    );


                    table.draw();
                }



            </script>
            <script>
                $(function () {
                    let searchParams = new URLSearchParams(window.location.search)
                    let dateInterval = searchParams.get('from-to');
                    let start = moment().subtract(1, 'year');
                    let end = moment();

                    if (dateInterval) {
                        dateInterval = dateInterval.split(' - ');
                        start = dateInterval[0];
                        end = dateInterval[1];
                    }

                    $('#date_filter').daterangepicker({
                        "showDropdowns": true,
                        "showWeekNumbers": true,
                        "alwaysShowCalendars": true,
                        linkedCalendars: false,
                        // todayHighlight: true,
                        startDate: start,
                        endDate: end,
                        locale: {
                            format: 'YYYY-MM-DD',
                            firstDay: 1,
                        },
                        ranges: {
                            'Today': [moment(), moment()],
                            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                            'This Month': [moment().startOf('month'), moment().endOf('month')],
                            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                            'This Year': [moment().startOf('year'), moment().endOf('year')],
                            'Last Year': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')],
                            'All time': [moment().subtract(30, 'year').startOf('month'), moment().endOf('month')],
                        }
                    });





                });




            </script>
        @endpush
    @endcan
@endsection
