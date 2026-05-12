@extends('layouts.app')
@section('title', 'Service List')
@section('content')
    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">Service List

                </div>
                <div class="card-body">
                    <div class="row" id="advance_filter">
                        <div class='col-sm-12 row'>
                            <div class="col-md-2" style="display: inline;"></div>
                            <div class="col-md-2" style="display: inline;"></div>
                            <div class="col-md-2" style="display: inline;">
                                <div class="form-group">
                                    <label for="name"><strong>Brand</strong></label>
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

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="name" class="required"><strong>Service Communication:</strong></label>

                                    <select name="filter_service" id="filter_service" class="form-control"
                                            multiple="multiple" required>

                                        <option value="Service Bulletin">Service Bulletin</option>
                                        <option value="Service Alert">Service Alert</option>

                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <table id="editable" class="bordered" width="100%">
                    </table>


                </div>
            </div>
        </div>
    </div>

    @push('style')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
        <style type="text/css">
            .dataTables_scrollHead {
                /*position: sticky !important;*/
                /*top: 0px;*/
                /*z-index: 99;*/
                /*background-color: white;*/
                /*box-shadow: 0px 5px 5px 0px rgba(82, 63, 105, 0.08);*/
            }

            /*For color change*/
            .table .thead-dark th {
                background-color: #232f3e !important;
            }
        </style>

        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
        <style type="text/css">

            #advance_filter textarea{
                border: none !important;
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
            .container.boat-orders-new table.dataTable thead th, table.dataTable thead td{
                border-bottom: 1px solid #1a4d80;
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

            .dataTables_scrollHeadInner, .table {
                width: 100% !important
            }


            .dataTables_scrollBody {

                border-left: solid 1px #676a6c;
                border-right: solid 1px #676a6c;
                border-bottom: solid 1px #676a6c;
                border-radius: 8px 8px 8px 8px;
            }
            table tr:first-child th:last-child {
                border-right: 1px solid #000 !important;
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

            table.dataTable thead th[data-is-resizable=true] {
                border-left: 1px solid transparent;
                border-right: 1px dashed #bfbfbf;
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
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    @endpush

    @push('scripts')
        <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/admin-dashboard-index.js') }}"></script>
    @endpush
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript">


        $(document).ready(function () {


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });


            var response = '';
            $.ajax({
                type: "POST",
                url: "{{ route('servicecommunications.dealersearch') }}",
                async: false,
                success: function (text) {
                    response = text.data;
                    console.log(response)

                }
            });

            var columnDefs = [

                {
                    title: "Action",
                    width: "10%",
                    data: null,
                    targets: 0,
                    sortable: false,
                    render: function (data) {
                        return (data['action']);
                    }
                },
                {
                    title: "ID",
                    width: "10%",
                    data: null,
                    targets: 1,
                    sortable: false,
                    render: function (data) {
                        return (data['id']);
                    }
                },
                {
                    title: "Name",
                    width: "20%",
                    data: null,
                    targets: 2,
                    render: function (data) {
                        return (data['name']);
                    }
                },

                {
                    title: "Description",
                    width: "20%",
                    data: null,
                    targets: 3,
                    render: function (data) {
                        return (data['description']);
                    }
                },
                {
                    title: "Mfg",
                    width: "20%",
                    data: null,
                    targets: 4,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "Service Communication Level",
                    width: "20%",
                    data: null,
                    targets: 5,
                    render: function (data) {
                        return (data['level']);
                    }
                },
                {
                    title: "Communication Number",
                    width: "20%",
                    data: null,
                    targets: 6,
                    render: function (data) {
                        return (data['communication']);
                    }
                },
                {
                    title: "Recall Date",
                    width: "20%",
                    data: null,
                    targets: 7,
                    render: function (data) {
                        return (data['recall_date']);
                    }
                },
                {
                    title: "Recall Issued By",
                    width: "20%",
                    data: null,
                    targets: 8,
                    render: function (data) {
                        return (data['recall_issued_by']);
                    }
                },
                {
                    title: "Safety Recall Number",
                    width: "20%",
                    data: null,
                    targets: 9,
                    render: function (data) {
                        return (data['safety_recall']);
                    }
                },
                {
                    title: "Coverage Type",
                    width: "20%",
                    data: null,
                    targets: 10,
                    render: function (data) {
                        return (data['coverage_type']);
                    }
                }, {
                    title: "Must Be Corrected",
                    width: "20%",
                    data: null,
                    targets: 11,
                    render: function (data) {
                        return (data['must_be_corrected']);
                    }
                },  {
                    title: "Date Created",
                    width: "20%",
                    data: null,
                    targets: 12,
                    sortable: false,
                    visible:false,
                    render: function (data) {
                        return (data['created_at']);
                    }
                },
            ];

            var tableId = 'editable', table;
            table = $('#' + tableId).DataTable({
                "order": [[1, "desc"]],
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

                    },
                    onResize: function (column) {
                        //console.log('...resizing...');
                    },
                    onResizeEnd: function (column, columns) {

                        // console.log('I have been resized!');
                    },
                    stateSaveCallback: function (settings, data) {

                    },
                    stateLoadCallback: function (settings) {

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
                initComplete: function (settings) {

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

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }


                var val = data.join('|');

                table.column(4).search(val ? '^' + val + '$' : '', true, false).draw();

            });
            $('#filter_service').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Service"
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


                var val = data.join('|');

                table.column(5).search(val ? '^' + val + '$' : '', true, false).draw();

            });
        });
    </script>
@endsection
