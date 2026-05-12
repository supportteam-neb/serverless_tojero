@extends('layouts.app')
@section('title', 'Admin Leads')
@section('content')
    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Lead Form Dashboard
                    <span class="float-right">
  <a
          class="btn btn-primary green-btn" href="{{ route('prospect.createcustomprospect') }}">New Lead</a>
                </span>
                </div>
                <div id="alert_box" class="alert alert-success alert-dismissible fade show" role="alert"
                     style="display: none"></div>

                <div class="card-body">
                    @csrf

                    <div style="float: right;cursor: pointer;" id="additional">
                        <h6>
                                <span id="filtersCollapseIcon"> Additional Filters
                                    <i class="fa fa-minus"></i></span>
                        </h6>
                    </div>

                    <div class="row" id="advance_filter">

                        <div class='col-sm-12 row'>


                            <div class="col-md-3" style="display: inline;">
                                <div class="form-group">
                                    <label for="name"><strong>Brand</strong></label>
                                    <select name="filter_mfg" id="filter_mfg" class="form-control"
                                            multiple="multiple" required>
                                        <!--                                            <option value="">Select Brands</option>-->
                                        @foreach ($boats as $key => $boat)
                                            <option value="{{str_replace(" Boats","",$boat->name)}}">
                                                {{str_replace(" Boats","",$boat->name)}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3" style="display: inline;border: none !important;">
                                <div class="form-group">
                                    <label for="name"><strong>Model</strong></label>
                                    <select name="filter_model" id="filter_model" class="form-control" required
                                            multiple="multiple">
                                        <!--                                            <option value="">Select Model</option>-->
                                        @foreach ($models as $key => $model)
                                            <option value="{{$model->name}}">{{$model->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3" style="display: inline;border: none !important;">
                                <div class="form-group">
                                    <label for="name"><strong>Time Frame</strong></label>
                                    <select name="filter_timeframe" id="filter_timeframe" class="form-control" required
                                            multiple="multiple">
                                        <!--                                            <option value="">Select Model</option>-->
                                        @foreach ($purchasetime as  $model)
                                            <option value="{{$model}}">{{$model}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-1 but" style="display: inline;height: 96px;line-height: 96px">

                                <div class="form-group">

                                    <!--                                        <button type="button" name="filter" id="filter"
                                                                                    class="btn btn-info inside_filter">Filter
                                                                            </button>-->

                                    <button type="button" name="reset" id="reset" class="btn red-btn" style="background: #a44646 !important; border-color: #a44646 !important;">Reset
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                    <table class="bordered dataTable dataTables_scrollBody" id="permissions">
                        <thead class="thead-dark">
                        <tr>
                            <th style="background: #232f3e !important;">Action</th>
                            <th style="background: #232f3e !important;">#</th>
                            <th style="background: #232f3e !important;">First Name</th>
                            <th style="background: #232f3e !important;">Last Name</th>
                            <th style="background: #232f3e !important;">Email</th>
                            <th style="background: #232f3e !important;">Phone</th>
                            <th style="background: #232f3e !important;">Post Code</th>
                            <th style="background: #232f3e !important;">Brand</th>
                            <th style="background: #232f3e !important;">Model</th>
                            <th style="background: #232f3e !important;">Purchase Time Frame</th>
                            <th style="background: #232f3e !important;">Next Date</th>
                            <th style="background: #232f3e !important;">Submitted
                            <th style="display: none;">Moved to CRM</th>

                        </tr>
                        </thead>
                        <tbody>

                        @foreach ($data as $key => $prospect)

                            <tr id="ordertrans{{$prospect->id}}">
                                <td>{{--<a href="/prospect/customprospect/{{$prospect->id}}"><i class="fas fa-edit"></i></a>--}}
                                    @if($prospect->movedtocrm == 0)
                                    <a title="Move to CRM" href="#" ><i id="movetocrm_{{$prospect->id}}" class="far fa-clone"></i></a>

                                    <a title="Delete Customer" href="#"><i title="Delete Prospect" class="fas fa-trash" style="color: #d52a1a" type="submit" value="Delete"  id="delorder_{{$prospect->id}}"></i></a>
                                    @endif
                                </td>
                                <td><a href="/prospect/customprospect/{{$prospect->id}}">{{$prospect->id}}</a>
                                </td>
                                <td>{{ $prospect->firstname }}</td>
                                <td>{{ $prospect->lastname }}</td>
                                <td>{{ $prospect->email }}</td>
                                <td>{{ $prospect->cellphone }}</td>
                                <td>{{ $prospect->zip }}</td>
                                <td><?php $brand_name = str_replace('["','',$prospect->brand_name);
                                        $brand_name = str_replace('"]','',$brand_name); $brand_name = str_replace('"','',$brand_name); echo $brand_name;
                                        ?></td>
                                <td><?php $model_name = str_replace('["','',$prospect->model_name);
                                        $model_name = str_replace('"]','',$model_name); $model_name = str_replace('"','',$model_name); echo $model_name;
                                        ?></td>
                                <td><?php $purchase_time = str_replace('["','',$prospect->purchase_time);
                                        $purchase_time = str_replace('"]','',$purchase_time); $purchase_time = str_replace('"','',$purchase_time); if($purchase_time != "null"){ echo $purchase_time; }
                                        ?></td>
                                <td>{{$prospect->nextapproachdate !="" ? date('d-m-Y', strtotime($prospect->nextapproachdate)) : ""}}</td>
                                <td>{{$prospect->created_at}}</td>

                                <td style="display: none;">{{$prospect->movedtocrm}}</td>

                            </tr>
                        @endforeach
                        </tbody>
                    </table>


                </div>
            </div>

            @push('style')

                <link rel="stylesheet" type="text/css"
                      href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>
                <!--                <link rel="stylesheet" type="text/css"
                                      href="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.css"/>-->

                <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
                <style type="text/css">

                    @media only screen and (max-width:500px) {
                        .col-md-1.but {
                            line-height: 0 !important;
                        }
                    }
                    #advance_filter textarea {
                        border: none !important;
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
                        border-right: 1px solid #dee2e6;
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
                        border-radius: 8px 8px 8px 8px;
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
                        border-bottom: 1px solid #111;
                        border-radius: 0 0 8px 8px;
                    }

                    th, td {
                        white-space: nowrap;
                    }

                    th.sorting_asc::after,
                    th.sorting_desc::after {
                        content: "" !important;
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
                        background: #232f3e !important;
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
                    .search-panel {
                        margin-top: 13px;
                    }
                    #advance_filter .btn.btn-outline-primary {
                        background: #46a546 !important;
                        border: 1px solid #46a546 !important;
                        color: #fff !important;
                    }
                    .slider-container {
                        width: 300px;
                        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
                        border: 1px solid #fff !important;
                        border-radius: 2px;
                    }
                    .theme-green .back-bar .selected-bar {
                        border-radius: 2px;
                        background-color: #fff !important;
                        background-image: linear-gradient(to bottom, #46a546, #46a546) !important;
                    }
                    @media only screen and (max-width: 450px) {
                        .search-panel {
                            margin-top: 13px;
                        }
                        #advance_filter .btn.btn-outline-primary {
                            background: #46a546 !important;
                            border: 1px solid #46a546 !important;
                            color: #fff !important;
                        }
                        .slider-container {
                            width: 300px;
                            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
                            border: 1px solid #fff !important;
                            border-radius: 2px;
                        }
                        .theme-green .back-bar .selected-bar {
                            border-radius: 2px;
                            background-color: #fff !important;
                            background-image: linear-gradient(to bottom, #46a546, #46a546) !important;
                        }
                    }

                    @media only screen and (max-width: 750px){



                        #advance_filter .btn.btn-outline-primary {
                            background: #46a546 !important;
                            border: 1px solid #46a546 !important;
                            color: #fff !important;
                        }
                        #advance_filter .col-md-4 {
                            height: 30px !important;
                        }
                    }


                    .slider-container.theme-green {
                        width: 100% !important;
                        max-width: 402px !important;
                    }


                    @media only screen and (max-width: 1375px) {
                        .navbar-expand-md .navbar-nav .nav-link {
                            padding-right: .2rem !important;
                            padding-left: .2rem !important;
                            font-size: 14px !important;
                        }
                    }

                    @media only screen and (max-width: 946px) {
                        #addresscolumns a {
                            padding: 14px 5px;
                            border-radius: 0;
                            background: #000;
                            color: #fff;
                            transition: ;
                            text-transform: uppercase;
                            font-size: 16px;
                            margin: 0 0 !important;
                            border-radius: 8px;
                        }
                    }

                    @media only screen and (max-width: 450px) {
                        #deliver_product {
                            margin-bottom: 20px;
                        }
                        .btn.green-btn {
                            margin: 5px;
                        }
                        .container.edit-main .nav-item {
                            width: 100%;
                            background: transparent !important;
                            color: #fff;
                            margin: 5px 0;
                            border-radius: 10px 10px 0 0;
                        }
                    }

                    #permissions_wrapper [type="search"] {
                        outline-offset: -2px;
                        -webkit-appearance: none;
                        border: 2px solid #232f3e !important;
                        box-shadow: 3px 3px 5px #ccc;
                        border-radius: 5px;
                    }
                    #permissions th:first-child {
                        border-radius: 6px 0 0 0 !important;
                    }
                    #permissions th:last-child {
                        border-radius: 0px 6px 0 0 !important;
                    }
                    table.dataTable {
                        table-layout: fixed;
                        width: 100%;
                        white-space: nowrap;
                        overflow: hidden;
                        font-size: 14px;
                        border-radius: 8px !important;
                    }
                </style>
                <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet"
                      type="text/css"/>
                <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>

                <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/range.css') }}">

            @endpush


            @push('scripts')

                <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>

                <!--                <script type="text/javascript"
                                        src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
                                        defer></script>-->
                <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
                <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
                <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

                <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
                <script src="{{ \Illuminate\Support\Facades\URL::asset('js/range.js') }}"></script>
                <script>
                    $(document).ready(function () {
                        var logs = $('#permissions').DataTable({
                            "order": [[1, "desc"]],
                            "lengthMenu": [[50, 20, -1], [50, 100, "View All"]],
                            //'iDisplayLength': 50,
                            //"lengthChange": false
                            dom: 'l<"toolbar">frtipB',
                            "bProcessing": true,
                            "bAutoWidth": false,
                            "responsive": true,
                            buttons: [
                                {
                                    extend: 'csv',
                                    exportOptions: {
                                        columns: [1,2,3,4,5,7,8,9],
                                    }
                                },
                                {
                                    extend: 'excel',
                                    exportOptions: {
                                        columns: [1,2,3,4,5,7,8,9],
                                    }
                                },
                            ],
                            initComplete: function (settings) {

                                $("div.toolbar")
                                    .html('<span style="margin-left: 20px;"><input type="checkbox" id="delete_status" /> Only Deleted</span>  <span style="margin-left: 20px;"><input type="checkbox" id="movedtocrm" /> Moved to CRM</span>  ');

                            },
                        });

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
                            console.log(data);
                            //if no data selected use ""
                            if (data.length === 0) {
                                data = [""];
                            }

                            //join array into string with regex or (|)
                            var val = data.join('|');


                            logs.column(7).search( val ? val : '', true, false ).draw();

                        });

                        $(document).on('click', "#delete_status", function () {

                            if (!$(this).is(":checked")) {
                                location.reload();
                            } else {
                                var delete_status = 1;
                                fill_deleted(delete_status);

                            }
                        });

                        $(document).on('click', "#movedtocrm", function () {

                            if (!$(this).is(":checked")) {
                                location.reload();
                            } else {

                                var val = 1;
                                logs.column(12).search('^1$', true, false).draw(); // Strict match for "1"


                            }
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
                            console.log(data);
                            //if no data selected use ""
                            if (data.length === 0) {
                                data = [""];
                            }

                            //join array into string with regex or (|)
                            var val = data.join('|');

                            //search for the option(s) selected

                            //table.column(8).search( val ? val : '', true, false ).draw();
                            logs.column(8).search( val ? val : '', true, false ).draw();

                        });

                        $('#filter_timeframe').select2({
                            multiple: true,
                            closeOnSelect: false,
                            placeholder: "Select Time Frame",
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
                            console.log(val);
                            logs.column(9).search( val ? val : '', true, false ).draw();

                        });

                        $('#reset').click(function () {
                            $('#filter_mfg').val('');
                            $('#filter_model').val('');
                            $('#filter_timeframe').val('');
                            $('#permissions').DataTable().destroy();
                            location.reload(true);

                        });
                        $('#additional').on('click', function () {
                            $('#advance_filter').toggle();
                        });


                        $('#permissions').on("click", "i[id^='movetocrm_']", function (e) {

                            var bid = this.id;

                            var result = bid.split('_');

                            if (confirm("Are you sure you want to Move Lead ID:" + result[1] + "?")) {
                                $.ajax({
                                    url: '/prosprect/MovetoCRM',
                                    type: 'POST',
                                    data: {
                                        lead_id: result[1],
                                    },
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function (res) {

                                        // alert(JSON.stringify(res))
                                        console.log(res);
                                        $('#ordertrans' + result[1]).remove();
                                        $('#alert_box').show().text('Lead Moved to CRM').delay(5000).fadeOut();
                                    }
                                });

                                //$("#transaction_details tr:eq(2)").remove();

                                e.preventDefault();
                            }
                        });


                        $('#permissions').on("click", "i[id^='delorder_']", function (e) {

                            var bid = this.id;

                            var result = bid.split('_');

                            if (confirm("Are you sure you want to Delete Prospect ID: " + result[1] + '?')) {
                                $.ajax({
                                    url: '/Prospect/ProspectDelete',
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


                        let in_column = [
                            {
                                title: "Action",
                                width: "5%",
                                data: null,
                                targets: 0,
                                sortable: false,
                                render: function (data) {
                                    return (data['action']);
                                }
                            },
                            {
                                title: "#",
                                width: "5%",
                                data: null,
                                targets: 1,
                                render: function (data) {
                                    return (data['id']);
                                }
                            },
                            {
                                title: "First Name",
                                width: "12%",
                                data: null,
                                targets: 2,
                                render: function (data) {
                                    return (data['firstname']);
                                }
                            },
                            {
                                title: "Last Name",
                                width: "7%",
                                data: null,
                                targets: 3,
                                render: function (data) {
                                    return (data['lastname']);
                                }
                            },
                            {
                                title: "Email",
                                width: "5%",
                                data: null,
                                targets: 4,
                                render: function (data) {
                                    return (data['email']);
                                }
                            },
                            {
                                title: "Phone",
                                width: "24%",
                                data: null,
                                targets: 5,
                                render: function (data) {
                                    return (data['cellphone']);
                                }
                            },
                            {
                                title: "Post Code",
                                width: "9%",
                                data: null,
                                targets: 6,
                                render: function (data) {
                                    return (data['zip']);
                                }
                            },

                            {
                                title: "Brand",
                                width: "7%",
                                data: null,
                                targets: 7,
                                render: function (data) {
                                    return (data['brand_name']);
                                }
                            },

                            {
                                title: "Model",
                                width: "3%",
                                data: null,
                                targets: 8,
                                render: function (data) {
                                    return (data['model_name']);
                                }
                            },
                            {
                                title: "Purchase Time Frame",
                                width: "6%",
                                data: null,
                                targets: 9,
                                render: function (data) {
                                    return (data['purchase_time']);
                                }
                            },
                            {
                                title: "Next Date",
                                width: "6%",
                                data: null,
                                targets: 10,
                                render: function (data) {
                                    return (data['nextapproachdate']);
                                }
                            },
                            {
                                title: "Submitted At",
                                width: "6%",
                                data: null,
                                targets: 11,
                                render: function (data) {
                                    return (data['created_at']);
                                }
                            },
                            {
                                title: "Moved to CRM",
                                visibility:false,
                                width: "6%",
                                data: null,
                                targets: 12,
                                render: function (data) {
                                    return (data['movedtocrm']);
                                }
                            },
                        ];
                        function fill_deleted(delete_status) {


                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });


                            table = $('#permissions').DataTable({

                                ajax: {
                                    url: "{{ route('prospect.deletesearch') }}",
                                    method: 'POST',
                                    data: function (d) {
                                        // d.email = $('.searchEmail').val(),
                                        d.delete_status = delete_status

                                    }
                                },

                                "order": [[1, "desc"]],
                                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                destroy: true,
                                autoWidth: false,
                                columnDefs: in_column,
                                deferRender: true,
                                /* dom: 't',*/
                                //dom: 'l<"toolbar">frtip',
                                scrollX: true,
                                // colReorder: true,
                                // scrollCollapse: true,
                                //scroller: true,
                                //dom: 'l<"toolbar">frtip',
                                dom: 'l<"toolbar">frtipB',
                                "bProcessing": true,
                                "bAutoWidth": false,
                                "responsive": true,
                                buttons: [
                                    {
                                        extend: 'csv',
                                        exportOptions: {
                                            // columns: [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44], // Column index which needs to export
                                            columns: [1,2,3,4,5,7,8,9],
                                        }
                                    },
                                    {
                                        extend: 'excel',
                                        exportOptions: {
                                            columns: [1,2,3,4,5,7,8,9],
                                        }
                                    },
                                ],
                                initComplete: function (settings) {

                                    $("div.toolbar")
                                        .html('<span style="margin-left: 20px;"><input type="checkbox" checked  id="delete_status" /> Only Deleted</span>');

                                },

                            });

                        }


                    });
                    function restore(lead_id) {
                        $.ajax({
                            url: "{{url('/prospect/restore-prospects')}}",
                            type: "POST",
                            data: {
                                lead_id: lead_id,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                if(res == 1) {
                                    $('#alert_box2').show().text('Max Crm Lead Count Exceeded.').delay(5000).fadeOut();
                                }
                                else {
                                    $('#alert_box').show().text('Prospect ' + lead_id + ' Restored Successfully').delay(5000).fadeOut();
                                    $('#ordertrans' + lead_id).remove();
                                }
                            }
                        });
                    }
                </script>

    @endpush

@endsection
