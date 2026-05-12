@extends('layouts.app')
@section('title', 'Customers Dashboard')
@section('content')
    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('error'))
                <div class="alert alert-danger">
                    <p>{!! \Session::get('error') !!}</p>
                </div>
            @endif
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">Customers Dashboard
                    <span class="float-right">
                <a class="btn btn-primary green-btn" href="{{ route('customer.transferproductsdealer') }}">Transfer</a>
                        <a class="btn btn-primary green-btn" href="{{ route('customer.createcustomer') }}">New Customer</a>
                </span>
                </div>



                <div class="card-body">
                    @csrf
                    <div class="table-responsive-xl table-responsive-lg table-responsive-md table-responsive-sm">


                        {{-- <div class="row" id="advance_filter">

                             <div class='col-sm-12 row'>


                                 <div class="col-md-2" style="display: inline;">
                                     <div class="form-group">
                                         <label for="name"><strong>Brand</strong></label>
                                         <select name="filter_mfg" id="filter_mfg" class="form-control" required>
                                             <option value="">Select Brands</option>
                                             @foreach ($boats as $key => $boat)
                                                 <option value="{{$boat->name}}">
                                                     {{$boat->name}}
                                                 </option>
                                             @endforeach
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-md-2" style="display: inline;">
                                     <div class="form-group">
                                         <label for="name"><strong>Year</strong></label>
                                         <select name="filter_year" id="filter_year" class="form-control" required>
                                             <option value="">Select Year</option>
                                             @foreach ($years as $key => $year)
                                                 <option value="{{$year->year}}">
                                                     {{$year->year}}
                                                 </option>
                                             @endforeach
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-md-2" style="display: inline;">
                                     <div class="form-group">
                                         <label for="name"><strong>Model</strong></label>
                                         <select name="filter_model" id="filter_model" class="form-control" required>
                                             <option value="">Select Model</option>
                                             @foreach ($models as $key => $model)
                                                 <option value="{{$model->name}}">
                                                     {{$model->name}}
                                                 </option>
                                             @endforeach
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-md-2" style="display: inline;height: 96px;line-height: 96px">

                                     <div class="form-group">

                                         <button type="button" name="filter" id="filter" class="btn btn-info">Filter
                                         </button>

                                         <button type="button" name="reset" id="reset" class="btn btn-default">Reset
                                         </button>
                                     </div>
                                 </div>
                             </div>


                         </div>--}}

                        <?php $checked = explode(",", $hidden_column);   ?>

                        <div class="row">
                            <div class="col-lg-12" style="margin-left: 45px;">
                                <div class="button-group">
                                    <button type="button" class="btn btn-default btn-sm dropdown-toggle columns-main"
                                            data-toggle="dropdown" style="color: #ffffff !important;background: #1a4d80 !important;"><span class="glyphicon glyphicon-cog"></span> <span
                                            class="caret">Columns</span></button>
                                    <ul class="dropdown-menu" id="columns" style="columns: auto 6">
                                        <li><input type="checkbox" name='hide_columns[]' value='1' checked disabled>&nbsp;                                           Customer
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='2' {{ is_array($checked) && in_array('2',$checked) ? '' : 'checked' }}>&nbsp;
                                            First Name
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='3' {{ is_array($checked) && in_array('3',$checked) ? '' : 'checked' }}>&nbsp;
                                            Last Name
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='4' {{ is_array($checked) && in_array('4',$checked) ? '' : 'checked' }}>&nbsp;
                                            Birthday
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='5' {{ is_array($checked) && in_array('5',$checked) ? '' : 'checked' }}>&nbsp;
                                            Alt Contant Type
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='6' {{ is_array($checked) && in_array('6',$checked) ? '' : 'checked' }}>&nbsp;
                                            Alt Contact First Name
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='7' {{ is_array($checked) && in_array('7',$checked) ? '' : 'checked' }}>&nbsp;
                                            Alt Contact Last Name
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='8' {{ is_array($checked) && in_array('8',$checked) ? '' : 'checked' }}>&nbsp;
                                            Alt Contact Birthday
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='9' {{ is_array($checked) && in_array('9',$checked) ? '' : 'checked' }}>&nbsp;
                                            Company Owned
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='10' {{ is_array($checked) && in_array('10',$checked) ? '' : 'checked' }}>&nbsp;
                                            Company Name
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='11' {{ is_array($checked) && in_array('11',$checked) ? '' : 'checked' }}>&nbsp;
                                            Address1
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='12' {{ is_array($checked) && in_array('12',$checked) ? '' : 'checked' }}>&nbsp;
                                            Address2
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='13' {{ is_array($checked) && in_array('13',$checked) ? '' : 'checked' }}>&nbsp;
                                            City
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='14' {{ is_array($checked) && in_array('14',$checked) ? '' : 'checked' }}>&nbsp;
                                            Country
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='15' {{ is_array($checked) && in_array('15',$checked) ? '' : 'checked' }}>&nbsp;
                                            State
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='16' {{ is_array($checked) && in_array('16',$checked) ? '' : 'checked' }}>&nbsp;
                                            Postal
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='17' {{ is_array($checked) && in_array('17',$checked) ? '' : 'checked' }}>&nbsp;
                                            Cell Phone
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='18' {{ is_array($checked) && in_array('18',$checked) ? '' : 'checked' }}>&nbsp;
                                            Home Phone
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='19' {{ is_array($checked) && in_array('19',$checked) ? '' : 'checked' }}>&nbsp;
                                            Company Phone
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='20' {{ is_array($checked) && in_array('20',$checked) ? '' : 'checked' }}>&nbsp;
                                            Email
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='21' {{ is_array($checked) && in_array('21',$checked) ? '' : 'checked' }}>&nbsp;
                                            Type
                                        </li>



                                        <input type="button" id="but_showhide" value='Save'>
                                    </ul>
                                </div>

                            </div>
                        </div>


                        <table id="editable" class="bordered" width="100%">
                        </table>


                    </div>



                </div></div>

            @push('style')

                <link rel="stylesheet" type="text/css"
                      href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>
<!--                <link rel="stylesheet" type="text/css"
                      href="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.css"/>-->

                    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">


                <style type="text/css">
                    #editable_filter [type="search"] {
                        outline-offset: -2px;
                        -webkit-appearance: none;
                        border: 2px solid #1a4d80 !important;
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

                    /* This is the important CSS */
                    table.dataTable {
                        table-layout: fixed;
                        width: 100%;
                        white-space: nowrap;
                        overflow: hidden;
                        font-size: 14px;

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
                    table.dataTable td a {
                        margin: 0 4px;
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

                        background: steelblue;
                        border-left: solid 1px steelblue !important;
                        border-right: solid 1px steelblue !important;
                        border-top-left-radius: 5px;
                        border-top-right-radius: 5px;
                    }

                    .dataTables_scrollHead table {
                        border: none;
                        margin-top: 0px !important;
                    }

                    .dataTables_scrollHead thead th {
                        border-top: none;
                        border-bottom: none;
                    }
                    .dataTables_scrollHeadInner, .table{
                        width:100%!important
                    }
                    table tr:first-child th:last-child {
                        border-right: 1px solid #000 !important;
                    }

                    table.dataTable thead th, table.dataTable thead td {
                         background: #1a4d80 !important;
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

                    .dataTables_scrollBody {

                        border-left: solid 1px #676a6c;
                        border-right: solid 1px #676a6c;
                        border-bottom: solid 1px #676a6c;
                        border-radius: 8px 8px 8px 8px;
                    }
                    th, td {
                        white-space: nowrap;
                    }

                    th.sorting_asc::after,
                    th.sorting_desc::after {
                        content:"" !important;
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

                    table.dataTable thead th[data-is-resizable=true] {
                        border-left: 1px solid transparent;
                        border-right: 1px dashed #bfbfbf;
                        background: #1a4d80 !important;
                    }

                    table.dataTable thead th.dt-colresizable-hover {
                        cursor: col-resize;
                        background-color: #eaeaea;
                        border-left: 1px solid #bfbfbf;
                    }

                    table.dataTable thead th.dt-colresizable-bound-min,
                    table.dataTable thead th.dt-colresizable-bound-max {
                        opacity: 0.2;
                        cursor: not-allowed !important;
                    }
                </style>
                <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>


            @endpush


            @push('scripts')

                <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>

<!--                <script type="text/javascript"
                        src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
                        defer></script>-->
                    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
                    <script src="{{ \Illuminate\Support\Facades\URL::asset('js/jquery.dataTables.colResize.js') }}"></script>

                <script type="text/javascript">
                    $(document).ready(function () {



                        $('#editable').on("click", "i[id^='delorder_']", function (e) {

                            var bid = this.id;

                            var result = bid.split('_');

                            if (confirm("Are you sure you want to Delete Customer ID: " + result[1] + '?')) {
                                $.ajax({
                                    url: '/Customer/DealerCustomerDelete',
                                    type: 'POST',
                                    data: {
                                        data: bid,
                                    },
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function (res) {

                                        // alert(JSON.stringify(res))
                                        console.log(res);
                                        $('#ordertrans' + result[1]).remove();
                                        alert('Customer with ID ' + result[1] + ' Deleted Successfully');
                                    }
                                });

                                //$("#transaction_details tr:eq(2)").remove();

                                e.preventDefault();
                            }
                        });


                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });


                        var response = '';
                        $.ajax({
                            type: "POST",
                            url: "{{ route('customer.dealersearch') }}",
                            async: false,
                            success: function (text) {
                                response = text.data;

                            }
                        });



                        var hidded_columns = <?php echo json_encode(explode(",", $hidden_column)); ?>;


                        var columnDefs = [

                            {
                                title: "Action",
                                width: "20%",
                                data: null,
                                targets: 0,
                                sortable:false,
                                render: function (data) {
                                    return (data['action']);
                                }
                            },
                            {
                                title: "Customer",
                                width: "20%",
                                data: null,
                                targets: 1,
                                render: function (data) {
                                    return (data['customer']);
                                }
                            },

                            {
                                title: "First Name",
                                width: "20%",
                                data: null,
                                targets: 2,
                                render: function (data) {
                                    return (data['firstname']);
                                }
                            },
                            {
                                title: "Last Name",
                                width: "20%",
                                data: null,
                                targets: 3,
                                render: function (data) {
                                    return (data['lastname']);
                                }
                            },
                            {
                                title: "Birthday",
                                width: "20%",
                                data: null,
                                targets: 4,
                                render: function (data) {
                                    return (data['birthday']);
                                }
                            },
                            {
                                title: "Alt Contact Type",
                                width: "20%",
                                data: null,
                                targets: 5,
                                render: function (data) {
                                    return (data['alt_contact_type']);
                                }
                            },
                            {
                                title: "Alt Contact First Name",
                                width: "20%",
                                data: null,
                                targets: 6,
                                render: function (data) {
                                    return (data['alt_firstname']);
                                }
                            },
                            {
                                title: "Alt Contact Last Name",
                                width: "20%",
                                data: null,
                                targets: 7,
                                render: function (data) {
                                    return (data['alt_lastname']);
                                }
                            },
                            {
                                title: "Alt Contact Birthday",
                                width: "20%",
                                data: null,
                                targets: 8,
                                render: function (data) {
                                    return (data['alt_birthday']);
                                }
                            },
                            {
                                title: "Company Owned",
                                width: "20%",
                                data: null,
                                targets: 9,
                                render: function (data) {
                                    return (data['company_owned']);
                                }
                            },
                            {
                                title: "Company Name",
                                width: "20%",
                                data: null,
                                targets: 10,
                                render: function (data) {
                                    return (data['companyname']);
                                }
                            }, {
                                title: "Address1",
                                width: "20%",
                                data: null,
                                targets: 11,
                                render: function (data) {
                                    return (data['address1']);
                                }
                            }, {
                                title: "Address2",
                                width: "20%",
                                data: null,
                                targets: 12,
                                render: function (data) {
                                    return (data['address2']);
                                }
                            }, {
                                title: "City",
                                width: "20%",
                                data: null,
                                targets: 13,
                                render: function (data) {
                                    return (data['city']);
                                }
                            },
                            {
                                title: "Country",
                                width: "20%",
                                data: null,
                                targets: 14,
                                render: function (data) {
                                    return (data['country']);
                                }
                            },
                            {
                                title: "State",
                                width: "20%",
                                data: null,
                                targets: 15,
                                render: function (data) {
                                    return (data['state']);
                                }
                            },
                            {
                                title: "Postal",
                                width: "20%",
                                data: null,
                                targets: 16,
                                render: function (data) {
                                    return (data['zip']);
                                }
                            },
                            {
                                title: "Cell Phone",
                                width: "20%",
                                data: null,
                                targets: 17,
                                render: function (data) {
                                    return (data['cellphone']);
                                }
                            },
                            {
                                title: "Home Phone",
                                width: "20%",
                                data: null,
                                targets: 18,
                                render: function (data) {
                                    return (data['homephone']);
                                }
                            },
                            {
                                title: "Company Phone",
                                width: "20%",
                                data: null,
                                targets: 19,
                                render: function (data) {
                                    return (data['companyphone']);
                                }
                            },
                            {
                                title: "Email",
                                width: "20%",
                                data: null,
                                targets: 20,
                                render: function (data) {
                                    return (data['email']);
                                }
                            },
                            {
                                title: "Type",
                                width: "20%",
                                data: null,
                                targets: 21,
                                render: function (data) {
                                    return (data['cust_type']);
                                }
                            },
                        ];


                        $.each(hidded_columns, function (key, val) {
                            columnDefs[val].visible = false;
                        });


                        var tableId = 'editable', table;

                        <?php if ($columnwidth) { ?>
                        let stateStorageName = "/customerdealer/colResizeStateDataBoatDashboard";
                        localStorage.setItem(stateStorageName, JSON.stringify(<?= $columnwidth ?>));

                        <?php } ?>


                            table = $('#' + tableId).DataTable({
                                "order": [[15, "desc"]],
                                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                destroy: true,
                                autoWidth: false,
                                columnDefs: columnDefs,
                            "colResize": {
                                isEnabled: true,
                                hoverClass: 'dt-colresizable-hover',
                                hasBoundCheck: true,
                                minBoundClass: 'dt-colresizable-bound-min',
                                maxBoundClass: 'dt-colresizable-bound-max',
                                saveState: true,
                                isResizable: function (column) {
                                    return column.idx !== 35;
                                },
                                onResize: function (column) {
                                    //console.log('...resizing...');
                                },
                                onResizeEnd: function (column, columns) {

                                    // console.log('I have been resized!');
                                },
                                stateSaveCallback: function (settings, data) {
                                    //  let stateStorageName = window.location.pathname + "/colResizeStateDataBoatDashboard";
                                    let stateStorageName = "/customerdealer/colResizeStateDataBoatDashboard";
                                    localStorage.setItem(stateStorageName, JSON.stringify(data));

                                    let length = stateStorageName.length;
                                    $.ajax({
                                        url: '/set-width-of-column/' + length,
                                        type: 'POST',
                                        data: {
                                            userwidth: data,
                                            type: "customer",
                                        },
                                        dataType: 'json',
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                        },
                                        success: function (res) {

                                            console.log(res);
                                        }
                                    });
                                },
                                stateLoadCallback: function (settings) {
                                    // let stateStorageName = window.location.pathname + "/colResizeStateDataBoatDashboard",

                                    let stateStorageName = "/customerdealer/colResizeStateDataBoatDashboard",
                                        data = localStorage.getItem(stateStorageName);

                                    return data != null ? JSON.parse(data) : null;
                                }
                            },
                                deferRender: true,
                                /* dom: 't',*/
                                dom: 'l<"toolbar">frtip',

                                //dom: 'l<"toolbar">frtip',
                                // colReorder: true,
                                scrollX: true,
                                // scrollCollapse: true,
                                //scroller: true,
                                data: response,
                                hidded_col: hidded_columns,


                                initComplete: function (settings) {


                                    //Add JQueryUI resizable functionality to each th in the ScrollHead table

                                    let stateStorageName = "/customerdealer/colResizeStateDataBoatDashboard",
                                        data = localStorage.getItem(stateStorageName);
                                    var datanew = JSON.parse(data);


                                    var i =0;
                                    columnDefs.forEach(function (columnDef) {

                                        // If there is, set the width of this columnDef in px

                                        columnDef.width = datanew[i] + 'px !important';


                                        i = i+1;

                                    });
                                    /*$('#' + tableId + '_wrapper .dataTables_scrollHead thead th').resizable({

                                        handles: "e",

                                        alsoResize: '#' + tableId + '_wrapper .dataTables_scrollHead table', //Not essential but makes the resizing smoother

                                        stop: function () {

                                            saveColumnSettings();

                                            loadDataTable();
                                        }
                                    });*/
                                },
                            });



                        function setUserColumnsDefWidths() {

                            var userColumnDef;


                            // Get the settings for this table from localStorage
                            var userColumnDefs = JSON.parse(localStorage.getItem(tableId)) || [];

                            if (userColumnDefs.length === 0) return;

                            columnDefs.forEach(function (columnDef) {

                                // Check if there is a width specified for this column
                                userColumnDef = userColumnDefs.find(function (column) {
                                    return column.targets === columnDef.targets;


                                });

                                // If there is, set the width of this columnDef in px
                                if (userColumnDef) {

                                    //  console.log( columnDef.width);
                                    columnDef.width = userColumnDef.width + 'px';

                                }

                            });

                        }


                        function saveColumnSettings() {

                            var userColumnDefs = JSON.parse(localStorage.getItem(tableId)) || [];

                            var width, header, existingSetting;

                            table.columns().every(function (targets) {

                                // Check if there is a setting for this column in localStorage
                                existingSetting = userColumnDefs.findIndex(function (column) {
                                    return column.targets === targets;
                                });

                                // Get the width of this column
                                header = this.header();
                                width = $(header).width();

                                if (existingSetting !== -1) {

                                    // Update the width
                                    userColumnDefs[existingSetting].width = width;

                                } else {

                                    // Add the width for this column
                                    userColumnDefs.push({
                                        targets: targets,
                                        width: width,
                                    });

                                }

                            });

                            // Save (or update) the settings in localStorage
                            localStorage.setItem(tableId, JSON.stringify(userColumnDefs));

                            let length = userColumnDefs.length;
                            $.ajax({
                                url: '/set-width-of-column/' + length,
                                type: 'POST',
                                data: {
                                    userColumnDefs: userColumnDefs,
                                    type:"customer",
                                },
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function (res) {
                                    //  console.log(res);
                                }
                            });

                        }




                        $(document).on("dblclick", ".dataTable thead tr", function (e) {

                            e.preventDefault();

                            var  table = $('#' + tableId).dataTable();
                            var info = table.fnSettings().aaSorting;
                            var idx = info[0][0];



                            var userColumnDefs = JSON.parse(localStorage.getItem(tableId)) || [];

                            var width, header, existingSetting;
                            var  table = $('#' + tableId).DataTable();
                            table.columns().every(function (targets) {


                                if(targets == idx){

                                    var width = 200;
                                    userColumnDefs[targets].width = width;


                                }

                            });

                            let length = userColumnDefs.length;
                            $.ajax({
                                url: '/set-width-of-column/' + length,
                                type: 'POST',
                                data: {
                                    userColumnDefs: userColumnDefs,
                                    type:"customer",
                                },
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function (res) {
                                    //  console.log(res);
                                }
                            });



                            localStorage.setItem(tableId, JSON.stringify(userColumnDefs));
                            loadDataTable();

                        });





                        $('#but_showhide').click(function () {
                            var checked_arr = [];
                            var unchecked_arr = [];

                            // Read all checked checkboxes
                            /* $.each($('input[type="checkbox"]:checked'), function (key, value) {
                                 checked_arr.push(this.value);
                             });*/
                            $('#columns input:checked').each(function () {
                                checked_arr.push($(this).attr('value'));
                            });


                            // Read all unchecked checkboxes
                            /* $.each($('input[type="checkbox"]:not(:checked)'), function (key, value) {
                                 unchecked_arr.push(this.value);
                             });*/

                            $('#columns input[type="checkbox"]:not(:checked)').each(function () {
                                unchecked_arr.push($(this).attr('value'));
                            });

                            $.ajax({
                                url: "{{url('Columns/Sorting')}}",
                                type: "POST",
                                data: {
                                    data: unchecked_arr,
                                    type: "customer",
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {

                                    // alert(JSON.stringify(res))
                                    console.log(res);

                                }
                            });

                            // Hide the unchecked columns
                            table.columns(checked_arr).visible(true);

                            // Show the checked columns
                            table.columns(unchecked_arr).visible(false);
                        });

                        $('#editable_filter input').unbind();
                        $('#editable_filter input').bind('keyup', function (e) {
                            if (e.keyCode == 13) {
                                table.search(this.value).draw();
                            }
                        });
                        /* $(".searchEmail").keyup(function(){
                             table.draw();
                         });*/
                        $('#filter').click(function () {
                            var filter_mfgstatus = $('#sel1').val();
                            var filter_mfg = $('#filter_mfg').val();
                            var filter_year = $('#filter_year').val();
                            var filter_model = $('#filter_model').val();
                            var filter_user = $('#filter_user').val();


                            if (filter_mfgstatus != '' || filter_mfg != '' || filter_year != '' || filter_model != '' || filter_user != '') {
                                // $('#editable').DataTable().destroy();
                                fill_datatable(filter_mfgstatus, filter_mfg, filter_year, filter_model,filter_user);

                            } else {
                                alert('Select One filter option');
                            }
                        });

                        $('#reset').click(function () {
                            $('#sel1').val('');
                            $('#filter_mfg').val('');
                            $('#filter_year').val('');
                            $('#filter_model').val('');
                            $('#editable').DataTable().destroy();
                            location.reload(true);
                            //   fill_datatable();
                        });

                        function fill_datatable(filter_mfgstatus = '', filter_mfg = '', filter_year = '', filter_model = '', filter_user = '') {

                            $('#editable').DataTable().destroy();


                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });



                            var hidded_columns = <?php echo json_encode(explode(",", $hidden_column)); ?>;

                            $.each(hidded_columns, function (key, val) {
                                columnDefs[val].visible = false;
                            });
                            table = $('#editable').DataTable({

                                ajax: {
                                    url: "{{ route('customer.filtersearch') }}",
                                    method: 'POST',
                                    data: function (d) {
                                        // d.email = $('.searchEmail').val(),
                                        d.filter_mfgstatus = filter_mfgstatus,
                                            d.filter_mfg = filter_mfg,
                                            d.filter_year = filter_year,
                                            d.filter_model = filter_model,
                                            d.filter_user = filter_user

                                    }

                                },

                                "order": [[15, "desc"]],
                                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                destroy: true,
                                autoWidth: false,
                                columnDefs: columnDefs,
                                "colResize": {
                                    isEnabled: true,
                                    hoverClass: 'dt-colresizable-hover',
                                    hasBoundCheck: true,
                                    minBoundClass: 'dt-colresizable-bound-min',
                                    maxBoundClass: 'dt-colresizable-bound-max',
                                    saveState: true,
                                    isResizable: function (column) {
                                        return column.idx !== 35;
                                    },
                                    onResize: function (column) {
                                        //console.log('...resizing...');
                                    },
                                    onResizeEnd: function (column, columns) {

                                        // console.log('I have been resized!');
                                    },
                                    stateSaveCallback: function (settings, data) {
                                        //  let stateStorageName = window.location.pathname + "/colResizeStateDataBoatDashboard";
                                        let stateStorageName = "/customerdealer/colResizeStateDataBoatDashboard";
                                        localStorage.setItem(stateStorageName, JSON.stringify(data));

                                        let length = stateStorageName.length;
                                        $.ajax({
                                            url: '/set-width-of-column/' + length,
                                            type: 'POST',
                                            data: {
                                                userwidth: data,
                                                type: "customer",
                                            },
                                            dataType: 'json',
                                            headers: {
                                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                            },
                                            success: function (res) {

                                                console.log(res);
                                            }
                                        });
                                    },
                                    stateLoadCallback: function (settings) {
                                        // let stateStorageName = window.location.pathname + "/colResizeStateDataBoatDashboard",

                                        let stateStorageName = "/customerdealer/colResizeStateDataBoatDashboard",
                                            data = localStorage.getItem(stateStorageName);

                                        return data != null ? JSON.parse(data) : null;
                                    }
                                },
                                deferRender: true,
                                /* dom: 't',*/
                                //dom: 'l<"toolbar">frtip',
                                // colReorder: true,
                                scrollX: true,
                                // scrollCollapse: true,
                                //scroller: true,
                                initComplete: function (settings) {


                                    //Add JQueryUI resizable functionality to each th in the ScrollHead table

                                  /*  $('#' + tableId + '_wrapper .dataTables_scrollHead thead th').resizable({

                                        handles: "e",

                                        alsoResize: '#' + tableId + '_wrapper .dataTables_scrollHead table', //Not essential but makes the resizing smoother

                                        stop: function () {

                                            saveColumnSettings();

                                            fill_datatable(filter_mfgstatus = '', filter_mfg = '', filter_year = '', filter_model = '', filter_user = '');

                                        }
                                    });*/
                                },

                            });

                          /*  var userColumnDef;



                            var userColumnDefs = JSON.parse(localStorage.getItem(tableId)) || [];


                            if (userColumnDefs.length === 0) return;

                            columnDefs.forEach(function (columnDef) {

                                // Check if there is a width specified for this column
                                var   userColumnDef = userColumnDefs.find(function (column) {
                                    return column.targets === columnDef.targets;
                                });

                                // If there is, set the width of this columnDef in px
                                if (userColumnDef) {
                                    console.log(columnDef.width)
                                    //console.log( columnDef.width);
                                    columnDef.width = userColumnDef.width + 'px';

                                }

                            });*/


                        }



                    });
                </script>
    @endpush




@endsection
