@extends('layouts.app')
@section('title', 'Admin Quote Dashboard')
@section('content')

    <div class="container inner-main main-admindash">
        <i class="fas fa-circle-notch fa-spin show-spinner"
           style="font-size:60px;position: absolute;left: 50%;top: 50%;z-index: 1000;color: #000000;display: none"></i>
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif

            <div class="card">
                <div id="alert_box" class="alert alert-success alert-dismissible fade show" role="alert"
                     style="display: none"></div>
                <div class="card-header">Admin Quote Dashboard

                    <span class="float-right">
                        <a class="btn btn-primary green-btn" href="{{ route('admindashboard.createquote') }}">New Quote</a>
                     </span>
                    <!--
                <!--                    <span class="float-right">
                          @can('admin-dashboard')
                    <a class="btn btn-primary" id="edit-switch" href="#"> Switch Account </a>
@endcan

                        </span>-->
                </div>
                <div class="card-body">
                    @csrf
                    <div class="table-responsive-xl table-responsive-lg table-responsive-md table-responsive-sm">


                        <div style="float: right;cursor: pointer;" id="additional">
                            <h6>
                                <span id="filtersCollapseIcon"> Additional Filters
                                    <i class="fa fa-minus"></i></span>
                            </h6>
                        </div>
                        <div id="lay_column">
                            {{-- <input type="text" name="email" class="form-control searchEmail" placeholder="Search for Email Only...">
                             <br>--}}


                        </div>
                        <div class="row" id="advance_filter">

                            <div class='col-sm-12 row'>
                                <div class="col-md-3" style="display: inline;">
                                    <div class="form-group">
                                        <label for="name"><strong>User</strong></label>
                                        <select name="filter_user" id="filter_user" class="form-control"
                                                multiple="multiple" required>
                                            <!--                                            <option value="">Select User</option>-->
                                            @foreach ($usersdealer as $data)
                                                <option value="{{$data->email}}">
                                                    {{$data->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>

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
                                <div class="col-md-2" style="display: inline;">
                                    <div class="form-group">
                                        <label for="name"><strong>Year</strong></label>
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
                                <div class="col-md-2" style="display: inline;border: none !important;height: 24px;">
                                    <div class="form-group">
                                        <label for="name"><strong>Model</strong></label>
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
                                    <div class="form-group">
                                        <label for="name"><strong>Notes</strong></label><br />
                                        <input type="text" id="filter_notes" name="filter_notes" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-1" style="display: inline;height: 96px;line-height: 96px">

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
                        {{--    <table id="editable" class="table table-bordered table-striped">--}}

                        <table id="summary" class="bordered"></table>
                        <table id="editable" class="bordered" width="100%"></table>

                        {{--<div class="d-flex justify-content-center">
                            {{ $data->render('pagination::bootstrap-4') }}
                        </div>--}}
                        <div id="popup1" class="overlay" style="display: none">
                            <div class="popup">
                                <h2>Warning:</h2>
                                <div class="contents"></div>
                                <button class="close" id="closeok">OK</button>
                                <button class="close" style="" id="closecancel">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>



    @push('style')
        {{--  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>--}}
        {{-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.11.3/cr-1.5.5/sc-2.0.5/datatables.min.css"/>--}}
        <link rel="stylesheet" type="text/css"
              href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>
        <link rel="stylesheet" type="text/css"
              href="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.css"/>

        {{-- <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">--}}




        <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>

        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

        {{--  <link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css"/>--}}
        {{-- <link
             href="https://nightly.datatables.net/scroller/css/scroller.dataTables.css?_=36cf0d5b3872c7a0c4905731f0de95a2.css"
             rel="stylesheet" type="text/css"/>--}}
    @endpush

    @push('scripts')

        {{--        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>--}}
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>
        {{-- <script src="http://code.jquery.com/jquery-1.11.3.min.js" defer></script>--}}
        {{--<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>--}}

        <!--        <script type="text/javascript"
                src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
                defer></script>-->

        <!-- DataTable -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
        <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

        {{-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" defer></script>--}}


        {{--  <script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.11.3/cr-1.5.5/sc-2.0.5/datatables.min.js" defer></script>--}}

        {{--    <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>--}}
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/admin-dashboard-index.js') }}"></script>

        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/jquery.dataTables.colResize.js') }}"></script>



        {{-- <script src="https://nightly.datatables.net/js/jquery.dataTables.js"></script>

         <script
             src="https://nightly.datatables.net/scroller/js/dataTables.scroller.js?_=36cf0d5b3872c7a0c4905731f0de95a2"></script>--}}


        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

        {{--  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
          <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>--}}

        <script type="text/javascript">
            $(document).ready(function () {

                $('#filtersCollapseIcon').on('click', function () {
                    $("i", this).toggleClass("fa-plus");
                });

                $('#additional').on('click', function () {
                    $('#advance_filter').toggle();
                    $('#lay_column').toggle();
                    $('#editable_filter').toggle();
                    $('#editable_length').toggle();
                    $('.toolbar').toggle();

                });



                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                // <i class="fas fa-circle-notch fa-spin show-spinner"
                //    style="font-size:60px;position: absolute;left: 50%;top: 50%;z-index: 1000;color: #000000;display: none"></i>
                var response = '';
                $.ajax({
                    type: "POST",
                    url: "{{ route('admindashboard.customsearchquote') }}",
                    async: false,
                    beforeSend: function () {

                        $('#loading-overlay').fadeIn();
                    },
                    complete: function() {

                    },
                    success: function (text) {
                        response = text.data;
                        //$('.show-spinner').html('style', 'display:none');
                       // $(".show-spinner").css('display', 'none');
                    }
                });


                //console.log(hidded_columns)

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
                        title: "Order ID",
                        width: "5%",
                        data: null,
                        targets: 1,
                        render: function (data) {
                            return (data['order_id']);
                        }
                    },
                    {
                        title: "User",
                        width: "12%",
                        data: null,
                        targets: 2,
                        render: function (data) {
                            return (data['email']);
                        }
                    },
                    {
                        title: "{{config('labels.hull_label')}}",
                        width: "7%",
                        visible:false,
                        data: null,
                        targets: 3,
                        render: function (data) {
                            return (data['hull_id']);
                        }
                    },
                    {
                        title: "DC ID",
                        width: "5%",
                        visible:false,
                        data: null,
                        targets: 4,
                        render: function (data) {
                            return (data['dc_id']);
                        }
                    },
                    {
                        title: "Unique ID",
                        width: "24%",
                        data: null,
                        targets: 5,
                        render: function (data) {
                            return (data['unique_id']);
                        }
                    },
                    {
                        title: "PO#",
                        width: "9%",
                        data: null,
                        targets: 6,
                        render: function (data) {
                            return (data['po']);
                        }
                    },

                    {
                        title: "Mfg Status",
                        width: "7%",
                        data: null,
                        targets: 7,
                        render: function (data) {
                            return (data['mfg_status']);
                        }
                    },

                    {
                        title: "Year",
                        width: "3%",
                        data: null,
                        targets: 8,
                        render: function (data) {
                            return (data['year']);
                        }
                    },
                    {
                        title: "Mfg",
                        width: "6%",
                        data: null,
                        targets: 9,
                        render: function (data) {
                            return (data['mfg']);
                        }
                    },
                    {
                        title: "Model",
                        width: "5%",
                        data: null,
                        targets: 10,
                        render: function (data) {
                            return (data['model']);
                        }
                    },
                    {
                        title: "Color",
                        width: "10%",
                        data: null,
                        targets: 11,
                        render: function (data) {
                            return (data['color']);
                        }
                    },
                    {
                        title: "Deposit",
                        width: "10%",
                        visible: false,
                        data: null,
                        targets: 12,
                        render: function (data) {
                            return (data['delete_status']);
                        }
                    },
                    {
                        title: "Deposit",
                        width: "10%",
                        visible: false,
                        data: null,
                        targets: 13,
                        render: function (data) {
                            return (data['moved_to']);
                        }
                    },
                    {
                        title: "",
                        width: "3%",
                        visible: false,
                        data: null,
                        targets: 14,
                        render: function (data) {
                            return (data['year']);
                        }
                    },
                    {
                        title: "",
                        width: "6%",
                        visible: false,
                        data: null,
                        targets: 15,
                        render: function (data) {
                            return (data['mfg']);
                        }
                    },
                    {
                        title: "",
                        width: "6%",
                        visible: false,
                        data: null,
                        targets: 16,
                        render: function (data) {
                            return (data['mfg']);
                        }
                    },
                    {
                        title: "Boat Notes",
                        visible: false,
                        data: null,
                        targets: 17,
                        render: function (data) {
                            return (data['boat_notes']);
                            // return 1;
                        }
                    },
                    { type: 'special', targets: [1] },
                ];





                var tableId = 'editable', table;



                //   loadDataTable();
                $('#' + tableId).DataTable({
                    "order": [[15, "desc"]],
                    "lengthMenu": [[50, 20, -1], [50, 100, "View All"]],
                    destroy: true,
                    autoWidth: false,
                    stateSave: true,
                    columnDefs: columnDefs,
                    "colResize": {
                        isEnabled: true,
                        hoverClass: 'dt-colresizable-hover',
                        hasBoundCheck: true,
                        minBoundClass: 'dt-colresizable-bound-min',
                        maxBoundClass: 'dt-colresizable-bound-max',
                        saveState: false,
                        isResizable: function (column) {
                            return column.idx !== 35;
                        },
                        onResize: function (column) {
                            //console.log('...resizing...');
                        },
                        onResizeEnd: function (column, columns) {

                            // console.log('I have been resized!');
                        },
                    },
                    // deferRender: true,
                    /* dom: 't',*/
                    //'dom': 'Rlfrtip',
                    // dom: 'l<"toolbar">frtip',
                    bFilter: true,
                    scrollX: true,
                    // colReorder: true,
                    // scrollCollapse: true,
                    //scroller: true,
                    //dom: 'l<"toolbar">frtip',
                    dom: 'l<"toolbar">frtipB',
                    "bProcessing": true,
                    "bAutoWidth": false,
                    "responsive": true,

                    createdRow: (row, data, dataIndex, cells) => {

                        if (data.moved_to == 1) $(row).addClass('moved-row');
                        if (data.delete_status == 1) $(row).addClass('deleted-row');
                        if (data.status_color) {
                            $(row).css({ 'background-color': data.status_color, 'color': 'white' });
                            $(row).find('td:eq(1) a').css('color', 'white');
                        }
                    },
                    data: response,
                    //hidded_col: hidded_columns,


                    initComplete: function (settings) {

                        $("div.toolbar")
                            .html('<span style="margin-left: 20px;"><input type="checkbox" id="delete_status" /> Only Deleted Quotes</span>   <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Only Show Moved</span>');

                        //Add JQueryUI resizable functionality to each th in the ScrollHead table
                        const urlParams = new URLSearchParams(window.location.search);
                        if (urlParams.get('delete_status') === '1') $('#delete_status').prop('checked', true);
                        if (urlParams.get('show_drafted') === '1') $('#show_drafted').prop('checked', true);

                        applyDraftDeleteFilters();

                    },
                });




                table = $('#editable').DataTable();

                $('#filter_user, #sel1, #filter_mfg, #filter_year, #filter_model').on('change', updateFilterInURL);
                $('#filter_notes').on('input', updateFilterInURL);

                // Reset button
                $('#reset').on('click', function () {
                    // Clear all filter inputs
                    $('#filter_user, #sel1, #filter_mfg, #filter_year, #filter_model').val(null).trigger('change');
                    $('#filter_notes').val('');

                    // Clear URL params
                    const url = new URL(window.location.href);
                    url.search = '';
                    window.history.replaceState({}, '', url.toString());

                    // Redraw the DataTable to reflect cleared filters
                    $('#editable').DataTable().search('').draw();
                });

                // Pre-select values from URL
                const params = new URLSearchParams(window.location.search);
                const setMultiSelect = (id, key) => {
                    const values = params.get(key);
                    if (values) {
                        $(`#${id}`).val(values.split(',')).trigger('change');
                    }
                };

                setMultiSelect('filter_user', 'filter_user');
                setMultiSelect('sel1', 'mfg_status');
                setMultiSelect('filter_mfg', 'filter_mfg');
                setMultiSelect('filter_year', 'filter_year');
                setMultiSelect('filter_model', 'filter_model');

                const notesVal = params.get('filter_notes');
                if (notesVal) {
                    $('#filter_notes').val(notesVal);
                }
                // 🔁 Trigger DataTable redraw to apply ext.search filters
                table.draw();
                table.on('search.dt', function () {
                    const searchValue = table.search();
                    const params = new URLSearchParams(window.location.search);
                    if (searchValue) {
                        params.set('search', searchValue);
                    } else {
                        params.delete('search');
                    }
                    const newUrl = `${window.location.pathname}?${params.toString()}`;
                    window.history.replaceState({}, '', newUrl);
                });

                let searchParam = new URLSearchParams(window.location.search).get('search');
                if (searchParam) {
                    $('#editable').DataTable().search(searchParam).draw();
                }

                $('#filter_notes').keypress(function(e) {
                    if ( e.keyCode == 13 ) {  // detect the enter key
                        var val = $('#filter_notes').val();

                        table.column(17).search(val).draw();
                    }
                });

                $('#sel1').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Status",
                    width: "resolve",
                }).on('change', function (e) {


                    var data = $.map($(this).select2('data'), function (value, key) {
                        //return value.text.trim() ? $.fn.dataTable.util.escapeRegex(value.text)  : null;

                        if (value.text !== '') {
                            //return value.text.trim();
                            return $.fn.dataTable.util.escapeRegex(value.text.trim());
                        }
                    });

                    //if no data selected use ""
                    if (data.length === 0) {
                        data = [""];
                    }
                    // console.log(data);
                    //join array into string with regex or (|)
                    var val = data.join('|');
                    // console.log(val);
                    //search for the option(s) selected

                    //table.column(5).search( val ? val : '', true, false ).draw();
                    table.column(5).search(val ? '^' + val + '$' : '', true, false).draw();
                    // table .column(5) .search( data ) .draw();


                    /* var data = $("#sel1 option:selected").text();
                     console.log(data);
                     data = data.trim();

                     table .column(5) .search( data ) .draw();*/
                });


                $('#filter_user').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select User"
                }).on('change', function (e) {

                    var data = $.map($(this).select2('data'), function (value, key) {
                        //return value.text.trim() ? $.fn.dataTable.util.escapeRegex(value.text)  : null;


                        if (value.id !== '') {
                            return value.id.trim();
                        }
                    });

                    //if no data selected use ""
                    if (data.length === 0) {
                        data = [""];
                    }

                    //join array into string with regex or (|)
                    var val = data.join('|');

                    //search for the option(s) selected

                    table.column(2).search(val ? val : '', true, false)
                        .draw();
                    // table .column(5) .search( data ) .draw();


                    /* var data = $("#sel1 option:selected").text();
                     console.log(data);
                     data = data.trim();

                     table .column(5) .search( data ) .draw();*/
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

                    //join array into string with regex or (|)
                    var val = data.join('|');

                    //search for the option(s) selected

                    //table.column(6).search( val ? val : '', true, false ).draw();
                    table.column(9).search(val ? '^' + val + '$' : '', true, false).draw();
                    // table .column(5) .search( data ) .draw();


                    /* var data = $("#sel1 option:selected").text();
                     console.log(data);
                     data = data.trim();

                     table .column(5) .search( data ) .draw();*/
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
                    table.column(8).search(val ? '^' + val + '$' : '', true, false).draw();
                    // table .column(5) .search( data ) .draw();


                    /* var data = $("#sel1 option:selected").text();
                     console.log(data);
                     data = data.trim();

                     table .column(5) .search( data ) .draw();*/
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

                    //search for the option(s) selected

                    //table.column(8).search( val ? val : '', true, false ).draw();
                    table.column(10).search(val ? '^' + val + '$' : '', true, false).draw();
                    // table .column(5) .search( data ) .draw();


                    /* var data = $("#sel1 option:selected").text();
                     console.log(data);
                     data = data.trim();

                     table .column(5) .search( data ) .draw();*/
                });

                $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                    const userFilter = $('#filter_user').val() || [];
                    const mfgFilter = $('#filter_mfg').val() || [];
                    const yearFilter = $('#filter_year').val() || [];
                    const modelFilter = $('#filter_model').val() || [];
                    const notesVal = ($('#filter_notes').val() || '').toLowerCase();

                    // Replace these indices based on your columnDefs
                    const user = data[2];
                    const mfg = data[9];
                    const year = data[8];
                    const model = data[10];
                    const notes = data[17] || '';

                    return (
                        (userFilter.length === 0 || userFilter.includes(user)) &&
                        (mfgFilter.length === 0 || mfgFilter.includes(mfg)) &&
                        (yearFilter.length === 0 || yearFilter.includes(year)) &&
                        (modelFilter.length === 0 || modelFilter.includes(model)) &&
                        (!notesVal || notes.toLowerCase().includes(notesVal))
                    );
                });



            /*    $(document).on('click', "#delete_status", function () {

                    if (!$(this).is(":checked")) {
                        $('#sel1').val(null).trigger("change");
                        $("#filter_user").val(null).trigger("change");
                        $('#filter_mfg').val(null).trigger("change");
                        $('#filter_year').val(null).trigger("change");
                        $('#filter_model').val(null).trigger("change");
                        table = $('#editable').DataTable();
                        table.state.clear();
                        $('#editable').DataTable().destroy();
                        location.reload(true);
                    } else {
                        val = 1;
                        table.column(12).search(val ? '^' + val + '$' : '', true, false).draw();
                        $(".even").show();
                        $(".odd").show();


                    }
                });

                $(document).on('click', "#show_drafted", function () {

                    if (!$(this).is(":checked")) {
                        $('#sel1').val(null).trigger("change");
                        $("#filter_user").val(null).trigger("change");
                        $('#filter_mfg').val(null).trigger("change");
                        $('#filter_year').val(null).trigger("change");
                        $('#filter_model').val(null).trigger("change");
                        table = $('#editable').DataTable();
                        table.state.clear();
                        $('#editable').DataTable().destroy();
                        location.reload(true);
                    } else {


                        val = 1;
                        table.column(13).search(val ? '^' + val + '$' : '', true, false).draw();
                            $(".even").show();
                            $(".odd").show();


                    }


                });*/


                function updateFilterInURL() {
                    const params = new URLSearchParams(window.location.search);

                    // Get all selected filter values
                    const getMultiSelect = (id) => $(`#${id}`).val() || [];

                    params.set('filter_user', getMultiSelect('filter_user').join(','));
                    params.set('mfg_status', getMultiSelect('sel1').join(','));
                    params.set('filter_mfg', getMultiSelect('filter_mfg').join(','));
                    params.set('filter_year', getMultiSelect('filter_year').join(','));
                    params.set('filter_model', getMultiSelect('filter_model').join(','));

                    const notes = $('#filter_notes').val();
                    if (notes) {
                        params.set('filter_notes', notes);
                    } else {
                        params.delete('filter_notes');
                    }

                    // Update URL without reload
                    const newUrl = `${window.location.pathname}?${params.toString()}`;
                    window.history.replaceState({}, '', newUrl);

                    // OPTIONAL: trigger a table reload with new filters here
                    // reloadTable();
                    $('#editable').DataTable().draw();

                }


                function updateURLParam(name, value) {
                    let url = new URL(window.location);
                    if (value) {
                        url.searchParams.set(name, value);
                    } else {
                        url.searchParams.delete(name);
                    }
                    window.history.replaceState({}, '', url);
                }

                $(document).on('change', '#show_drafted, #delete_status', function () {
                    const showDraft = $('#show_drafted').is(':checked');
                    const showDeleted = $('#delete_status').is(':checked');

                    updateURLParam('show_drafted', showDraft ? 1 : '');
                    updateURLParam('delete_status', showDeleted ? 1 : '');

                    applyDraftDeleteFilters();
                });


                function applyDraftDeleteFilters() {
                    const showDraft = $('#show_drafted').is(':checked');
                    const showDeleted = $('#delete_status').is(':checked');

                    const table = $('#editable').DataTable();

                    table.rows({ search: 'applied' }).every(function () {
                        const data = this.data();
                        const row = this.node();

                        const isDraft = data.moved_to === 1;
                        const isDeleted = parseInt(data.delete_status) === 1;

                        // Show only if meets selected criteria
                        const shouldShow =
                            (!showDeleted || isDeleted) &&
                            (showDraft || !isDraft);

                        $(row).toggle(shouldShow);
                    });
                }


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
                            type: "admindashboard",
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            // alert(JSON.stringify(res))
                            console.log(res);

                        }
                    });
                    var table = $('#editable').DataTable();
                    // Hide the unchecked columns
                    table.columns(checked_arr).visible(true);

                    // Show the checked columns
                    table.columns(unchecked_arr).visible(false);
                    location.reload();
                });

                $('#editable_filter input').unbind();
                $('#editable_filter input').bind('keyup', function (e) {
                    if (e.keyCode == 13) {
                        var table = $('#editable').DataTable();
                        table.search(this.value).draw();
                    }
                });
                /* $(".searchEmail").keyup(function(){
                     table.draw();
                 });*/



                $('#editable').on("click", "i[id^='delorder_']", function (e) {

                    var bid = this.id;

                    var result = bid.split('_');

                    if (confirm("Are you sure you want to Delete Quote ID: " + result[1])) {
                        $.ajax({
                            url: '/BoatOrders/QuoteDelete',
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
                                //console.log(res);
                                //alert('Boat Order Deleted');
                                $('#ordertrans' + result[1]).remove();
                                $('#alert_box').show().text('Boat Order Deleted successfully.').delay(5000).fadeOut();
                            }
                        });

                        //$("#transaction_details tr:eq(2)").remove();

                        e.preventDefault();
                    }
                });


            });


            function restore(order_id) {
                $.ajax({
                    url: "{{url('/product/admindashboard/restore-quotes')}}",
                    type: "POST",
                    data: {
                        id: order_id,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    success: function (res) {
                        $('#alert_box').show().text('Order ' + order_id + ' Restored Successfully').delay(5000).fadeOut();
                        $('#ordertrans' + order_id).remove();
                    }
                });
            }

            function deleteOrder(order_id) {

                $('#popup1').css('display','block');
                $('.contents').html('Are you sure you want to Permanently Delete Order ID: ' + order_id + '?').css('color', '#fffff');
                $('#closeok, #closecancel').on('click', function () {
                    if (this.id == 'closeok') {
                        $.ajax({
                            url: "{{url('/product/admindashboard/permanent-delete')}}",
                            type: "POST",
                            data: {
                                id: order_id,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                $('#popup1').css('display','none');
                                location.reload();
                            }
                        });

                    }
                    else if (this.id == 'closecancel') {
                        $('#popup1').css('display','none');
                    }
                });
            }
        </script>
    @endpush

@endsection
