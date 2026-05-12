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
                            <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown"
                                    aria-expanded="false" id="admin_layout"
                                    style="color: #ffffff;background: #1a4d80 ;border: 1px solid transparent">
                                Layout
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="/product-orders" id="custom_layout"
                                   onclick="history.go(0);">Custom</a>
                                <a class="dropdown-item" href="javascript:;" id="summary_for_edit">Summary</a>
                                <a class="dropdown-item" href="javascript:;" id="schedule_for_edit">Schedule</a>
                                <a class="dropdown-item" href="javascript:;" id="payments_for_edit">Payments</a>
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
                                    Eng SN
                                </li>
                                <li><input id="column_hull_sn" type="checkbox" name='hide_columns[]'
                                           value='13' {{ is_array($checked) && in_array('13',$checked) ? '' : 'checked' }}>&nbsp;
                                    Hull SN
                                </li>
                                <li><input id="column_trailer_sn" type="checkbox" name='hide_columns[]'
                                           value='14' {{ is_array($checked) && in_array('14',$checked) ? '' : 'checked' }}>&nbsp;
                                    Trailer SN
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
                    </div>

                    <div class="row" id="advance_filter">



                        <div class="col-md-2" style="display: inline;">
                            <div class="form-group">
                                <label for="name"><strong>Mfg Status</strong></label>
                                {{-- {!! Form::text('mfg_status', null, array('placeholder' => 'DC ID','class' => 'form-control', 'id' => 'mfg_status')) !!}--}}

                                <select name="mfg_status" class="form-control" id="sel1" multiple>

                                    <option value="Drafted">Drafted
                                    </option>
                                    <option value="Ordered">Ordered
                                    </option>
                                    <option value="Ordered (A)">Ordered (A)
                                    </option>
                                    <option value="PreProduction">PreProduction
                                    </option>
                                    <option value="PreProduction (C)">PreProduction (C)
                                    </option>
                                    <option value="Production">Production
                                    </option>
                                    <option value="Built">Built
                                    </option>
                                    <option value="Shipped">Shipped
                                    </option>
                                    <option value="Received">Received
                                    </option>
                                    <option value="Delivered">Delivered
                                    </option>
                                    <option value="Cancelled">Cancelled
                                    </option>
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

        <link rel="stylesheet" type="text/css"
              href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>

        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">

        <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
    @endpush
    @push('scripts')

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>

        <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>


        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/jquery.dataTables.colResize.js') }}"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script type="text/javascript">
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

                var hidded_columns = <?php echo json_encode(explode(",", $hidden_column)); ?>;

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
                            return (data['color']);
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

                        title: "Eng SN",
                        width: "20%",
                        data: null,
                        targets: 12,
                        render: function (data) {
                            return (data['engine_no']);
                        }
                    },
                    {
                        title: "Hull SN",
                        width: "20%",
                        data: null,
                        targets: 13,
                        render: function (data) {
                            return (data['hull_id']);
                        }
                    },
                    {
                        title: "Trailer SN",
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


                $.each(hidded_columns, function (key, val) {
                    columnDefs[val].visible = false;
                });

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
                /*  <?php //if(count($columnwidth) > 0) {  ?>
                localStorage.setItem("userdashboard", JSON.stringify(<?= json_encode($columnwidth) ?>));
                <?php //} ?>*/

                <?php if ($columnwidth) { ?>
                let stateStorageName = "/productorders/colResizeStateDataBoatDashboard";
                localStorage.setItem(stateStorageName, JSON.stringify(<?= $columnwidth ?>));

                <?php } ?>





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
                            //  $(cells[4]).css('background-color', data.status_color)
                            //  $(cells[4]).css('color', "white")

                            $(row).css('background-color', data.status_color)
                            $(row).css('color', "white")
                        }
                    },

                    initComplete: function (settings) {


                        //Add JQueryUI resizable functionality to each th in the ScrollHead table

                        let stateStorageName = "/productorders/colResizeStateDataBoatDashboard",
                            data = localStorage.getItem(stateStorageName);
                        var datanew = JSON.parse(data);

                        if (datanew) {
                            var i = 0;
                            columnDefs.forEach(function (columnDef) {

                                // If there is, set the width of this columnDef in px

                                columnDef.width = datanew[i] + 'px !important';


                                i = i + 1;

                            });
                        }
                    },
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
                $('#filter').click(function () {
                    var filter_mfgstatus = $('#sel1').val();
                    var filter_mfg = $('#filter_mfg').val();
                    var filter_year = $('#filter_year').val();
                    var filter_model = $('#filter_model').val();

                    if (filter_mfgstatus != '' || filter_mfg != '' || filter_year != '' || filter_model != '') {
                        // $('#editable').DataTable().destroy();
                        fill_datatable(filter_mfgstatus, filter_mfg, filter_year, filter_model);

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

                function fill_datatable(filter_mfgstatus = '', filter_mfg = '', filter_year = '', filter_model = '') {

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
                            url: "{{ route('product-order.filtersearch') }}",
                            method: 'POST',
                            data: function (d) {
                                // d.email = $('.searchEmail').val(),
                                d.filter_mfgstatus = filter_mfgstatus,
                                    d.filter_mfg = filter_mfg,
                                    d.filter_year = filter_year,
                                    d.filter_model = filter_model

                            }
                            /*data:{filter_mfgstatus:filter_mfgstatus, filter_mfg:filter_mfg,filter_year:filter_year,filter_model:filter_model}*/
                        },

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
                        createdRow: (row, data, dataIndex, cells) => {
                            if (data.status_color) {
                                //  $(cells[4]).css('background-color', data.status_color)
                                // $(cells[4]).css('color', "white")

                                $(row).css('background-color', data.status_color)
                                $(row).css('color', "white")
                            }
                        },
                        initComplete: function (settings) {


                            //Add JQueryUI resizable functionality to each th in the ScrollHead table

                        },

                    });




                }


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

            });
        </script>
    @endpush

@endsection


