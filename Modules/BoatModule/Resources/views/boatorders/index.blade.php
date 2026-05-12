@extends('layouts.app')
@section('title', ''.$product_name.' Dashboard')
@section('content')


    <div class="container boat-orders-new">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif

            <div class="card">
                <div id="alert_box" class="alert alert-success alert-dismissible fade show" role="alert" style="display: none"></div>
                <div class="card-header">
                    {{$product_name}} Dashboard
                    <span class="float-right">
                        <a class="btn btn-primary green-btn" href="{{ route('product-orders.create') }}">New Orders</a>
                     </span>
                </div>
                <div class="card-body">

                    <div style="float: right;cursor: pointer;" id="additional">
                        <h6>
                            <span id="filtersCollapseIcon"> Additional Filters
                                    <i class="fa fa-minus"></i></span>
                        </h6>
                    </div>
                    <div id="lay_column">
                        <?php $checked = explode(",", $hidden_column);

                        ?>
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                    data-toggle="dropdown"
                                    aria-expanded="false" id="admin_layout"
                                    style="color: #ffffff;border: 1px solid transparent">
                                Layout: <span id="selected-layout-label">Custom</span>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item layout-option" href="#" data-layout="custom">Custom</a>
                                <a class="dropdown-item layout-option" href="#" data-layout="summary">Summary</a>
                                <a class="dropdown-item layout-option" href="#" data-layout="schedule">Schedule</a>
                                <a class="dropdown-item layout-option" href="#" data-layout="payments">Payments</a>
                            </div>
                        </div>
                        <div class="btn-group">
                            <button type="button" class="btn btn-default btn-sm dropdown-toggle columns-main btn-style"
                                    data-toggle="dropdown" style="color: #ffffff !important;">
                                <span class="glyphicon glyphicon-cog"></span><span class="caret">Columns</span>
                            </button>

                            <ul class="dropdown-menu" id="columns" style="">
                                <li><input id="column_id" type="checkbox" name='hide_columns[]' value='1' checked disabled>&nbsp;Order
                                    ID
                                </li>
                                <li><input id="column_dc" type="checkbox" name='hide_columns[]'
                                           value='2' {{ is_array($checked) && in_array('2',$checked) ? '' : 'checked' }}>&nbsp;
                                    DC ID
                                </li>
                                <li><input id="column_invoice" type="checkbox" name='hide_columns[]'
                                           value='3' {{ is_array($checked) && in_array('3',$checked) ? '' : 'checked' }}>&nbsp;
                                    Invoice
                                </li>
                                <li><input id="column_mfg_status" type="checkbox" name='hide_columns[]' value='4' checked
                                           disabled>&nbsp;
                                    Mfg Status
                                </li>
                                <li><input id="column_mfg" type="checkbox" name='hide_columns[]'
                                           value='5' {{ is_array($checked) && in_array('5',$checked) ? '' : 'checked' }}>&nbsp;
                                    Mfg
                                </li>
                                <li><input id="column_year" type="checkbox" name='hide_columns[]'
                                           value='6' {{ is_array($checked) && in_array('6',$checked) ? '' : 'checked' }}>&nbsp;
                                    Year
                                </li>
                                <li><input id="column_model" type="checkbox" name='hide_columns[]'
                                           value='7' {{ is_array($checked) && in_array('7',$checked) ? '' : 'checked' }}>&nbsp;
                                    Model
                                </li>
                                <li><input id="column_color" type="checkbox" name='hide_columns[]'
                                           value='8' {{ is_array($checked) && in_array('8',$checked) ? '' : 'checked' }}>&nbsp;
                                    Color
                                </li>
                                <li><input id="column_engine" type="checkbox" name='hide_columns[]'
                                           value='9' {{ is_array($checked) && in_array('9',$checked) ? '' : 'checked' }}>&nbsp;
                                    Engine
                                </li>
                                <li><input id="column_unique_id" type="checkbox" name='hide_columns[]'
                                           value='10' {{ is_array($checked) && in_array('10',$checked) ? '' : 'checked' }}>&nbsp;
                                    Unique ID
                                </li>
                                <li>
                                    <input id="column_po" type="checkbox" name='hide_columns[]'
                                           value='11' {{ is_array($checked) && in_array('11',$checked) ? '' : 'checked' }}>&nbsp;
                                    PO
                                </li>
                                <li><input id="column_eng_sn" type="checkbox" name='hide_columns[]'
                                           value='12' {{ is_array($checked) && in_array('12',$checked) ? '' : 'checked' }}>&nbsp;
                                    {{config('labels.engine_label')}}
                                </li>
                                <li><input id="column_hull_sn" type="checkbox" name='hide_columns[]'
                                           value='13' {{ is_array($checked) && in_array('13',$checked) ? '' : 'checked' }}>&nbsp;
                                    {{config('labels.hull_label')}}
                                </li>
                                <li><input id="column_trailer_sn" type="checkbox" name='hide_columns[]'
                                           value='14' {{ is_array($checked) && in_array('14',$checked) ? '' : 'checked' }}>&nbsp;
                                    {{config('labels.trailer_label')}}
                                </li>
                                <li><input id="column_modified" type="checkbox" name='hide_columns[]'
                                           value='15' {{ is_array($checked) && in_array('15',$checked) ? '' : 'checked' }}>&nbsp;
                                    Modified
                                </li>
                                <li><input id="column_req_ship" type="checkbox" name='hide_columns[]'
                                           value='16' {{ is_array($checked) && in_array('16',$checked) ? '' : 'checked' }}>&nbsp;
                                    Req Ship
                                </li>
                                <li><input id="column_planned_pre_prod" type="checkbox" name='hide_columns[]'
                                           value='17' {{ is_array($checked) && in_array('17',$checked) ? '' : 'checked' }}>&nbsp;
                                    Pre Prod Conf Date
                                </li>
                                <li><input id="column_planned_post_prod" type="checkbox" name='hide_columns[]'
                                           value='18' {{ is_array($checked) && in_array('18',$checked) ? '' : 'checked' }}>&nbsp;
                                    Planned Pre-Prod Date
                                </li>
                                <li><input id="column_est_build_date" type="checkbox" name='hide_columns[]'
                                           value='19' {{ is_array($checked) && in_array('19',$checked) ? '' : 'checked' }}>&nbsp;
                                    Est Start Build Date
                                </li>
                                <li><input id="column_total" type="checkbox" name='hide_columns[]'
                                           value='20' {{ is_array($checked) && in_array('20',$checked) ? '' : 'checked' }}>&nbsp;
                                    Total
                                </li>
                                <li><input id="column_deposit_paid" type="checkbox" name='hide_columns[]'
                                           value='21' {{ is_array($checked) && in_array('21',$checked) ? '' : 'checked' }}>&nbsp;
                                    Deposit
                                </li>
                                <li><input id="column_balance" type="checkbox" name='hide_columns[]'
                                           value='22' {{ is_array($checked) && in_array('22',$checked) ? '' : 'checked' }}>&nbsp;
                                    Balance
                                </li>

                                <li><input id="column_freight" type="checkbox" name='hide_columns[]'
                                           value='23' {{ is_array($checked) && in_array('23',$checked) ? '' : 'checked' }}>&nbsp;
                                    Freight
                                </li>
                                <li><input id="column_freight_service" type="checkbox" name='hide_columns[]'
                                           value='24' {{ is_array($checked) && in_array('24',$checked) ? '' : 'checked' }}>&nbsp;
                                    Freight Service
                                </li>
                                <li><input id="column_port_of_loading" type="checkbox" name='hide_columns[]'
                                           value='25' {{ is_array($checked) && in_array('25',$checked) ? '' : 'checked' }}>&nbsp;
                                    Port Of Loading
                                </li>
                                <li><input id="column_port_of_discharge" type="checkbox" name='hide_columns[]'
                                           value='26' {{ is_array($checked) && in_array('26',$checked) ? '' : 'checked' }}>&nbsp;
                                    Port of Discharge
                                </li>
                                <li><input id="column_vessel" type="checkbox" name='hide_columns[]'
                                           value='27' {{ is_array($checked) && in_array('27',$checked) ? '' : 'checked' }}>&nbsp;
                                    Vessel
                                </li>
                                <li><input id="column_cut_off_date" type="checkbox" name='hide_columns[]'
                                           value='28' {{ is_array($checked) && in_array('28',$checked) ? '' : 'checked' }}>&nbsp;
                                    Port Cut-Off Date
                                </li>
                                <li><input id="column_date_of_shipment" type="checkbox" name='hide_columns[]'
                                           value='29' {{ is_array($checked) && in_array('29',$checked) ? '' : 'checked' }}>&nbsp;
                                    Date of Shipment
                                </li>
                                <li><input id="column_date_of_arrival" type="checkbox" name='hide_columns[]'
                                           value='30' {{ is_array($checked) && in_array('30',$checked) ? '' : 'checked' }}>&nbsp;
                                    Date of Arrival
                                </li>
                                <li><input id="column_bol_number" type="checkbox" name='hide_columns[]'
                                           value='31' {{ is_array($checked) && in_array('31',$checked) ? '' : 'checked' }}>&nbsp;
                                    Booking/BOL Number
                                </li>
                                <li>
                                    <input id="column_mfg_no" type="checkbox" name='hide_columns[]'
                                           value='32' {{ is_array($checked) && in_array('32',$checked) ? '' : 'checked' }}>&nbsp;
                                    Mfg No
                                </li>
                                <li class="btn_show_hide">
                                    <input type="button" id="but_showhide" value='Save'>
                                </li>

                            </ul>
                        </div>
                        <div class="btn-group">
                            <button type="button" class="btn btn-default btn-sm  columns-main btn-style"  id="reset_size">
                                <span class="caret">Reset width</span>
                            </button>
                        </div>
                    </div>

                    <div class="row" id="advance_filter">



                            <div class="col-md-2" style="display: inline;">
                                <div class="form-group">
                                    <label for="name"><strong>Mfg Status</strong></label>
                                    {{-- {!! Form::text('mfg_status', null, array('placeholder' => 'DC ID','class' => 'form-control', 'id' => 'mfg_status')) !!}--}}

                                    <select name="mfg_status[]"
                                            class="form-control"
                                            id="sel1"
                                            multiple>

                                        @foreach($productStatuses as $label)
                                            <option value="{{ $label }}">
                                                {{ $label }}
                                            </option>
                                        @endforeach

                                    </select>

                                </div>
                            </div>
                            <div class="col-md-2" style="display: inline;">
                                <div class="form-group">
                                    <label for="name"><strong>Brand</strong></label>
                                    <select name="filter_mfg" id="filter_mfg" class="form-control" required multiple>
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
                                    <select name="filter_year" id="filter_year" class="form-control" required multiple>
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
                                    <select name="filter_model" id="filter_model" class="form-control" required multiple>
                                        <option value="">Select Model</option>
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
                            <div class="col-md-2" style="display: inline;height: 96px;line-height: 96px">

                                <div class="form-group">



                                    <button type="button" name="reset" id="reset" class="btn red-btn">Reset</button>
                                </div>
                            </div>


                    </div>

                    {{--    <table id="editable" class="table table-bordered table-striped">--}}
                    <table id="summary" class="bordered"></table>
                    <table id="editable" class="bordered" width="100%"></table>

                </div>
            </div>
        </div>
    </div>

    @push('style')
        {{-- <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>--}}

        <link rel="stylesheet" type="text/css"
              href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>
        <!--        <link rel="stylesheet" type="text/css"
                      href="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.css"/>-->

        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">

        <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
    @endpush
    @push('scripts')
        {{--<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>--}}
        {{-- <script src="{{ \Illuminate\Support\Facades\URL::asset('js/table-search.js') }}"></script>--}}
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>

        <!--        <script type="text/javascript"
                        src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
                        defer></script>-->

        <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>


        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/jquery.dataTables.colResize.js') }}"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script type="text/javascript">


            var hiddenColumns = {!! json_encode($hidden_column ?? '') !!}
                .split(',')
                .map(function (x) {
                    return parseInt(x, 10);
                })
                .filter(function (x) {
                    return !isNaN(x);
                });

            var protectedColumns = [0, 1, 2, 4]; // can't be hidden

            $(document).ready(function () {



                $('#filtersCollapseIcon').on('click', function () {
                    $("i", this).toggleClass("fa-plus");
                });
                ``
                $('#additional').on('click', function() {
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


                var response = '';
                $.ajax({
                    type: "POST",
                    url: "{{ route('product-order.customsearch') }}",
                    async: false,
                    beforeSend: function () {

                        $('#loading-overlay').fadeIn();
                    },
                    complete: function() {

                    },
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



                // Custom sort plugin for extracting number from "BO###"
                jQuery.extend(jQuery.fn.dataTable.ext.type.order, {
                    "order-id-pre": function (data) {
                        // Extract numeric part from the string
                        var num = data.match(/\d+/);
                        return num ? parseInt(num[0], 10) : 0;
                    }
                });
                var columnDefs = [

                    {
                        title: "Action",
                        width: "60%",
                        data: null,
                        targets: 0,
                        sortable: false,
                        render: function (data) {
                            return (data['action']);
                        }
                    },
                    {
                        title: "Order ID",
                        width: "20%",
                        data: null,
                        targets: 1,
                        type: 'order-id',
                        render: function (data) {
                            return (data['order_id']);
                        }
                    },
                    {
                        title: "DC ID",
                        width: "20%",
                        data: null,
                        targets: 2,
                        render: function (data) {
                            return (data['dc_id']);
                        }
                    },
                    {
                        title: "Invoice",
                        width: "20%",
                        data: null,
                        targets: 3,
                        render: function (data) {
                            return ("BO"+data['invoice']);
                        }
                    },
                    {
                        title: "Mfg Status",
                        width: "20%",
                        data: null,
                        targets: 4,
                        render: function (data) {
                            return (data['mfg_status']);
                        }
                    },
                    {
                        title: "Mfg",
                        width: "20%",
                        data: null,
                        targets: 5,
                        render: function (data) {
                            return (data['mfg']);
                        }
                    },
                    {
                        title: "Year",
                        width: "20%",
                        data: null,
                        targets: 6,
                        render: function (data) {
                            return (data['year']);
                        }
                    },
                    {
                        title: "Model",
                        width: "20%",
                        data: null,
                        targets: 7,
                        render: function (data) {
                            return (data['model']);
                        }
                    },
                    {
                        title: "Color",
                        width: "20%",
                        data: null,
                        targets: 8,
                        render: function (data) {
                            if (data && data.color && data.color !== '0') {
                                return data.color;
                            }
                            return '';
                        }
                    },
                    {
                        title: "Engine",
                        width: "20%",
                        data: null,
                        targets: 9,
                        render: function (data) {
                            return (data['engine']);
                        }
                    },
                    {
                        title: "Unique ID",
                        width: "20%",
                        data: null,
                        targets: 10,
                        render: function (data) {
                            return (data['unique_id']);
                        }
                    },
                    {
                        title: "PO",
                        width: "20%",
                        data: null,
                        targets: 11,
                        render: function (data) {
                            return (data['po']);
                        }
                    },
                    {

                        title: "{{config('labels.engine_label')}}",
                        width: "20%",
                        data: null,
                        targets: 12,
                        render: function (data) {
                            return (data['engine_no']);
                        }
                    },
                    {
                        title: "{{config('labels.hull_label')}}",
                        width: "20%",
                        data: null,
                        targets: 13,
                        render: function (data) {
                            return (data['hull_id']);
                        }
                    },
                    {
                        title: "{{config('labels.trailer_label')}}",
                        width: "20%",
                        data: null,
                        targets: 14,
                        render: function (data) {
                            return (data['trailer_id']);
                        }
                    },
                    {
                        title: "Modified",
                        width: "20%",
                        data: null,
                        targets: 15,
                        render: function (data) {
                            return (data['updated_at']);
                        }
                    },
                    {
                        title: "Req Ship",
                        width: "20%",
                        data: null,
                        targets: 16,
                        render: function (data) {
                            return (data['req_ship']);
                        }
                    },
                    {
                        title: "Pre Prod Conf Date",
                        width: "20%",
                        data: null,
                        targets: 17,
                        render: function (data) {
                            return (data['planned_pre_prod']);
                        }
                    },
                    {
                        title: "Planned Pre-Prod Date",
                        width: "20%",
                        data: null,
                        targets: 18,
                        render: function (data) {
                            return (data['planned_post_prod']);
                        }
                    },
                    {
                        title: "Est Start Build Date",
                        width: "20%",
                        data: null,
                        targets: 19,
                        render: function (data) {
                            return (data['est_ship']);
                        }
                    },
                    {
                        title: "Total",
                        width: "20%",
                        data: null,
                        targets: 20,
                        className: 'text-right',
                        render: function (data) {
                            if (data['exchange_rate'] > 0) {
                                return ('A$' + data['total_amount']);
                            } else {
                                return ('$' + data['total_amount']);
                            }
                        }
                    },
                    {
                        title: "Deposit",
                        width: "20%",
                        data: null,
                        targets: 21,
                        className: 'text-right',
                        render: function (data) {
                            if (data['exchange_rate'] > 0) {
                                return ('A$' + data['deposit_paid']);
                            } else {
                                return ('$' + data['deposit_paid']);
                            }

                        }
                    },
                    {
                        title: "Balance",
                        width: "20%",
                        data: null,
                        targets: 22,
                        className: 'text-right',
                        render: function (data) {
                            if (data['exchange_rate'] > 0) {
                                return ('A$' + data['balance_amount']);
                            } else {
                                return ('$' + data['balance_amount']);
                            }
                        }
                    },
                    {
                        title: "Freight",
                        width: "20%",
                        data: null,
                        targets: 23,
                        render: function (data) {
                            return (data['freight']);
                        }
                    },
                    {
                        title: "Freight Service",
                        width: "20%",
                        data: null,
                        targets: 24,
                        render: function (data) {
                            return (data['freight_service']);
                        }
                    },
                    {
                        title: "Loading Port",
                        width: "20%",
                        data: null,
                        targets: 25,
                        render: function (data) {
                            return (data['loading_port']);
                        }
                    },
                    {
                        title: "Discharge Port",
                        width: "20%",
                        data: null,
                        targets: 26,
                        render: function (data) {
                            return (data['discharge_port']);
                        }
                    },
                    {
                        title: "Vessel",
                        width: "20%",
                        data: null,
                        targets: 27,
                        render: function (data) {
                            return (data['vessel']);
                        }
                    },
                    {
                        title: "CutOff Date",
                        width: "20%",
                        data: null,
                        targets: 28,
                        render: function (data) {
                            return (data['cutoff_date']);
                        }
                    },
                    {
                        title: "Shipping Date",
                        width: "20%",
                        data: null,
                        targets: 29,
                        render: function (data) {
                            return (data['shipment_date']);
                        }
                    },
                    {
                        title: "Arrival Date",
                        width: "20%",
                        data: null,
                        targets: 30,
                        render: function (data) {
                            return (data['arrival_date']);
                        }
                    },
                    {
                        title: "BOL Number",
                        width: "20%",
                        data: null,
                        targets: 31,
                        render: function (data) {
                            return (data['bolnumber']);
                        }
                    },
                    {
                        title: "Mfg Value",
                        width: "20%",
                        data: null,
                        targets: 32,
                        render: function (data) {
                            return (data['mfg_no']);
                        }
                    },
                    {
                        title: "{{$product_name}} Notes",
                        visible: false,
                        data: null,
                        targets: 33,
                        render: function (data) {
                            return (data['boat_notes']);
                            // return 1;
                        }
                    },
                    { type: 'special', targets: [1,3] },
                ];

                @if (!empty($columnwidth))

                    try {
                    const datanew = {!! $columnwidth !!}; // already a valid JSON string (no need for json_encode again)
                    columnDefs.forEach((col, i) => {
                        if (typeof datanew[i] !== 'undefined' && !isNaN(datanew[i])) {
                            col.width = datanew[i] + 'px';
                        }
                    });
                } catch (e) {
                    console.error('Invalid column width data:', e);
                }

                @endif


                var tableId = 'editable', table;

                $('#sel1').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Status",
                    width: "resolve",
                }).on('change', function(e) {
                    var data = $.map( $(this).select2('data'), function( value, key ) {
                        if(value.text !== '') {
                            return $.fn.dataTable.util.escapeRegex(value.text.trim());
                        }
                    });
                    if (data.length === 0) {
                        data = [""];
                    }
                    var val = data.join('|');
                    table.column(4).search( val ? '^'+val+'$' : '', true, false ).draw();
                });
                $('#filter_mfg').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Brands"
                }).on('change', function(e) {
                    var data = $.map( $(this).select2('data'), function( value, key ) {
                        if(value.text !== '') {
                            return value.text.trim();
                        }
                    });
                    if (data.length === 0) {
                        console.log('yes')
                        data = [""];
                    }
                    var val = data.join('|');
                    table.column(5).search( val ? val : '', true, false ).draw();
                });
                $('#filter_year').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Year"
                }).on('change', function(e) {
                    var data = $.map( $(this).select2('data'), function( value, key ) {
                        if(value.text !== '') {
                            return value.text.trim();
                        }
                    });
                    if (data.length === 0) {
                        data = [""];
                    }
                    var val = data.join('|');
                    table.column(6).search( val ? val : '', true, false ).draw();
                });
                $('#filter_model').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Model"
                }).on('change', function(e) {
                    var data = $.map( $(this).select2('data'), function( value, key ) {
                        if(value.text !== '') {
                            return $.fn.dataTable.util.escapeRegex(value.text.trim());
                        }
                    });
                    if (data.length === 0) {
                        data = [""];
                    }
                    var val = data.join('|');
                    table.column(7).search( val ? '^'+val+'$' : '', true, false ).draw();
                });

                $('#filter_notes').keypress(function(e) {
                    if ( e.keyCode == 13 ) {  // detect the enter key
                        var val = $('#filter_notes').val();
                        console.log(val);
                        table.column(33).search(val).draw();
                    }
                });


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
                            let stateStorageName = "/productorders/colResizeStateDataBoatDashboard";
                            localStorage.setItem(stateStorageName, JSON.stringify(data));

                            let length = stateStorageName.length;
                            $.ajax({
                                url: '/set-width-of-column/' + length,
                                type: 'POST',
                                data: {
                                    userwidth: data,
                                    type: "boatdashboard",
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

                            let stateStorageName = "/productorders/colResizeStateDataBoatDashboard",
                                data = localStorage.getItem(stateStorageName);

                           // return data != null ? JSON.parse(data) : null;
                        }
                    },
                    deferRender: true,
                    /* dom: 't',*/
                    //dom: 'l<"toolbar">frtip',
                    // colReorder: true,
                    scrollX: true,
                    scrollCollapse: true,
                    scroller: true,
                    data: response,
                    createdRow: (row, data, dataIndex, cells) => {
                        if (data.status_color) {
                            $(row).css({ 'background-color': data.status_color, 'color': 'white' });
                            $(row).find('td:eq(1) a').css('color', 'white');
                        }
                    },

                    initComplete: function (settings) {


                    },
                });

                $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                    const mfgStatus = $('#sel1').val() || [];
                    const mfgFilter = $('#filter_mfg').val() || [];
                    const yearFilter = $('#filter_year').val() || [];
                    const modelFilter = $('#filter_model').val() || [];
                    const notesVal = ($('#filter_notes').val() || '').toLowerCase();

                    // Replace these indices based on your columnDefs

                    const mfg = data[5];
                    const status = data[4];
                    const year = data[6];
                    const model = data[7];
                    const notes = data[33] || '';

                    return (
                        (mfgStatus.length === 0 || mfgStatus.includes(status)) &&
                        (mfgFilter.length === 0 || mfgFilter.includes(mfg)) &&
                        (yearFilter.length === 0 || yearFilter.includes(year)) &&
                        (modelFilter.length === 0 || modelFilter.includes(model)) &&
                        (!notesVal || notes.toLowerCase().includes(notesVal))
                    );
                });


                $(document).on("dblclick", ".dataTable thead tr", function (e) {

                    e.preventDefault();

                    var table = $('#' + tableId).dataTable();
                    var info = table.fnSettings().aaSorting;
                    var idx = info[0][0];


                    var userColumnDefs = JSON.parse(localStorage.getItem("userdashboard")) || [];

                    var width, header, existingSetting;
                    var table = $('#' + tableId).DataTable();
                    table.columns().every(function (targets) {


                        if (targets == idx) {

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
                            type: "boatdashboard",
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (res) {
                            //  console.log(res);
                        }
                    });


                    localStorage.setItem("userdashboard", JSON.stringify(userColumnDefs));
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
                            type: "boatdashboard",
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            // alert(JSON.stringify(res))
                            //console.log(res);

                        }
                    });

                    // Hide the unchecked columns
                    table.columns(checked_arr).visible(true);

                    // Show the checked columns
                    table.columns(unchecked_arr).visible(false);
                    location.reload();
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

                $('#editable').on("click", "i[id^='delorder_']", function (e) {

                    var bid = this.id;

                    var result = bid.split('_');

                    if (confirm("Are you sure you want to Delete Order ID: " + result[1])) {
                        $.ajax({
                            url: 'BoatOrders/OrderDelete',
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
                                $('#alert_box').show().text('{{$product_name}} Order Deleted successfully.').delay(5000).fadeOut();
                            }
                        });

                        //$("#transaction_details tr:eq(2)").remove();

                        e.preventDefault();
                    }
                });

                $('#editable').on("click", "i[id^='print']", function (e) {

                    alert("The Confirmation Document for this order is missing, please contact System Administrator.")
                });

                $('#sel1, #filter_mfg, #filter_year, #filter_model').on('change', updateFilterInURL);
                $('#filter_notes').on('input', updateFilterInURL);


                // Reset button
                $('#reset').on('click', function () {
                    // Clear all filter inputs
                    $('#sel1, #filter_mfg, #filter_year, #filter_model').val(null).trigger('change');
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


                setMultiSelect('sel1', 'mfg_status');
                setMultiSelect('filter_mfg', 'filter_mfg');
                setMultiSelect('filter_year', 'filter_year');
                setMultiSelect('filter_model', 'filter_model');

                const notesVal = params.get('filter_notes');
                if (notesVal) {
                    $('#filter_notes').val(notesVal);
                }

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

                $('#reset_size').on('click', function () {
                    if (confirm('Are you sure you want to reset all Width preferences?')) {
                        $.ajax({
                            url: '/reset-column-width',
                            method: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                type: 'boatdashboard' // adjust dynamically if needed
                            },
                            success: function (response) {
                                alert('Column Width reset successfully!');
                                location.reload(); // Reload to apply default settings
                            },
                            error: function () {
                                alert('Error resetting column Width.');
                            }
                        });
                    }
                });


                // Initial layout from URL or fallback
                const urlParams = new URLSearchParams(window.location.search);
                const initialLayout = urlParams.get('layout') || 'custom';
                switchTableLayout(initialLayout);

                // Handle dropdown clicks
                $('.layout-option').on('click', function (e) {
                    e.preventDefault();
                    const selectedLayout = $(this).data('layout');
                    switchTableLayout(selectedLayout);
                });


            });

            const layoutMap = {
                custom: [...Array.from({length: 40}, (_, i) => i)],
                summary: [0, 1, 2, 4, 14, 11, 12, 5, 7, 8, 9],
                schedule: [0, 1, 4, 14, 2, 11, 12, 5, 8, 19, 20, 31, 30, 32, 27, 28],
                payments: [0, 1,4, 14,2, 6,11, 12, 5, 3, 21,22,23],
                marketplace: [0,1,4,14,2,11,5,7,6,8,9]
            };

            layoutMap.custom = layoutMap.custom.filter(index => !hiddenColumns.includes(index));



            // Main layout switch function
            function switchTableLayout(layout) {
                const visibleCols = layoutMap[layout] || layoutMap.custom;
                const table = $('#editable').DataTable();

                table.columns().every(function (index) {
                    this.visible(visibleCols.includes(index));
                });

                // Update URL without reloading
                const params = new URLSearchParams(window.location.search);
                params.set('layout', layout);
                const newUrl = `${window.location.pathname}?${params.toString()}`;
                window.history.replaceState({}, '', newUrl);

                // Update label
                $('#selected-layout-label').text(layout.charAt(0).toUpperCase() + layout.slice(1));

                // Update active item
                $('.layout-option').removeClass('active-layout');
                $(`.layout-option[data-layout="${layout}"]`).addClass('active-layout');

                // Preserve filters
                updateFilterInURL();
            }

            function updateFilterInURL() {
                const params = new URLSearchParams(window.location.search);

                // Get all selected filter values
                const getMultiSelect = (id) => $(`#${id}`).val() || [];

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


        </script>
    @endpush

@endsection


