@extends('layouts.app')
@section('title', 'Admin '.$product_name.' Dashboard')
@section('content')
    <div class="container inner-main main-admindash">

        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif

            <div class="card">
                <div id="alert_box" class="alert alert-success alert-dismissible fade show" role="alert"
                     style="display: none"></div>
                <div class="card-header">Admin {{$product_name}} Dashboard

                    <span class="float-right">
                        <a class="btn btn-primary green-btn" href="{{ route('admindashboard.create') }}">New Order</a>
                     </span>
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

                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                        data-toggle="dropdown"
                                        aria-expanded="false" id="admin_layout"
                                        style="color: #ffffff;background: #232f3e;border: 1px solid transparent">
                                    Layout: <span id="selected-layout-label">Custom</span>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item layout-option" href="#" data-layout="custom">Custom</a>
                                    <a class="dropdown-item layout-option" href="#" data-layout="summary">Summary</a>
                                    <a class="dropdown-item layout-option" href="#" data-layout="schedule">Schedule</a>
                                    <a class="dropdown-item layout-option" href="#" data-layout="payments">Payments</a>
                                    <a class="dropdown-item layout-option" href="#" data-layout="marketplace">Marketplace</a>
                                </div>
                            </div>

                                <?php $checked = $hidden_column;
                                //dd($checked);
                                ?>
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-sm dropdown-toggle columns-main"
                                        data-toggle="dropdown"
                                        style="color: #ffffff !important; background: #232f3e !important;"
                                        id="show_columns">
                                    <span class="glyphicon glyphicon-cog"></span><span class="caret">Columns</span>
                                </button>
                                <ul class="dropdown-menu" id="columns" style="">
                                    <li>
                                        <input id="column_id" type="checkbox" name='hide_columns[]' value='1' checked
                                               disabled>&nbsp;Order
                                        ID
                                    </li>
                                    <li>
                                        <input id="column_dc" type="checkbox" name='hide_columns[]'
                                               value='2' {{ is_array($checked) && in_array('2',$checked) ? '' : 'checked' }}>&nbsp;
                                        DC ID
                                    </li>
                                    <li>
                                        <input id="column_invoice" type="checkbox" name='hide_columns[]'
                                               value='3' {{ is_array($checked) && in_array('3',$checked) ? '' : 'checked' }}>&nbsp;
                                        Invoice
                                    </li>
                                    <li>
                                        <input id="column_user" type="checkbox" name='hide_columns[]'
                                               value='4' {{ is_array($checked) && in_array('4',$checked) ? '' : 'checked' }}>&nbsp;
                                        User
                                    </li>
                                    <li>
                                        <input id="column_mfg_status" type="checkbox" name='hide_columns[]' value='5'
                                               checked disabled>&nbsp;
                                        Mfg Status
                                    </li>
                                    <li>
                                        <input id="column_mfg" type="checkbox" name='hide_columns[]'
                                               value='6' {{ is_array($checked) && in_array('6',$checked) ? '' : 'checked' }}>&nbsp;
                                        Mfg
                                    </li>
                                    <li>
                                        <input id="column_year" type="checkbox" name='hide_columns[]'
                                               value='7' {{ is_array($checked) && in_array('7',$checked) ? '' : 'checked' }}>&nbsp;
                                        Year
                                    </li>
                                    <li>
                                        <input id="column_model" type="checkbox" name='hide_columns[]'
                                               value='8' {{ is_array($checked) && in_array('8',$checked) ? '' : 'checked' }}>&nbsp;
                                        Model
                                    </li>
                                    <li>
                                        <input id="column_color" type="checkbox" name='hide_columns[]'
                                               value='9' {{ is_array($checked) && in_array('9',$checked) ? '' : 'checked' }}>&nbsp;
                                        Color
                                    </li>
                                    <li>
                                        <input id="column_engine" type="checkbox" name='hide_columns[]'
                                               value='10' {{ is_array($checked) && in_array('10',$checked) ? '' : 'checked' }}>&nbsp;
                                        Engine
                                    </li>
                                    <li>
                                        <input id="column_unique" type="checkbox" name='hide_columns[]'
                                               value='11' {{ is_array($checked) && in_array('11',$checked) ? '' : 'checked' }}>&nbsp;
                                        Unique ID
                                    </li>
                                    <li>
                                        <input id="column_po" type="checkbox" name='hide_columns[]'
                                               value='12' {{ is_array($checked) && in_array('12',$checked) ? '' : 'checked' }}>&nbsp;
                                        PO
                                    </li>
                                    <li>
                                        <input id="column_eng_sn" type="checkbox" name='hide_columns[]'
                                               value='13' {{ is_array($checked) && in_array('13',$checked) ? '' : 'checked' }}>&nbsp;
                                        {{config('labels.engine_label')}}
                                    </li>
                                    <li>
                                        <input id="column_hull_sn" type="checkbox" name='hide_columns[]'
                                               value='14' {{ is_array($checked) && in_array('14',$checked) ? '' : 'checked' }}>&nbsp;
                                        {{config('labels.hull_label')}}
                                    </li>
                                    <li>
                                        <input id="column_trailer_sn" type="checkbox" name='hide_columns[]'
                                               value='15' {{ is_array($checked) && in_array('15',$checked) ? '' : 'checked' }}>&nbsp;
                                        {{config('labels.trailer_label')}}
                                    </li>
                                    <li>
                                        <input id="column_modified" type="checkbox" name='hide_columns[]'
                                               value='16' {{ is_array($checked) && in_array('16',$checked) ? '' : 'checked' }}>&nbsp;
                                        Modified
                                    </li>
                                    <li>
                                        <input id="column_req_ship" type="checkbox" name='hide_columns[]'
                                               value='17' {{ is_array($checked) && in_array('17',$checked) ? '' : 'checked' }}>&nbsp;
                                        Req Ship
                                    </li>
                                    <li>
                                        <input id="column_planned_pre_prod" type="checkbox" name='hide_columns[]'
                                               value='18' {{ is_array($checked) && in_array('18',$checked) ? '' : 'checked' }}>&nbsp;
                                        Pre Prod Conf Date
                                    </li>
                                    <li>
                                        <input id="column_planned_post_prod" type="checkbox" name='hide_columns[]'
                                               value='19' {{ is_array($checked) && in_array('19',$checked) ? '' : 'checked' }}>&nbsp;
                                        Planned Pre-Prod Date
                                    </li>
                                    <li>
                                        <input id="column_est_build_date" type="checkbox" name='hide_columns[]'
                                               value='20' {{ is_array($checked) && in_array('20',$checked) ? '' : 'checked' }}>&nbsp;
                                        Est Start Build Date
                                    </li>
                                    <li>
                                        <input id="column_total" type="checkbox" name='hide_columns[]'
                                               value='21' {{ is_array($checked) && in_array('21',$checked) ? '' : 'checked' }}>&nbsp;
                                        Total
                                    </li>
                                    <li>
                                        <input id="column_deposit_paid" type="checkbox" name='hide_columns[]'
                                               value='22' {{ is_array($checked) && in_array('22',$checked) ? '' : 'checked' }}>&nbsp;
                                        Deposit
                                    </li>
                                    <li>
                                        <input id="column_balance" type="checkbox" name='hide_columns[]'
                                               value='23' {{ is_array($checked) && in_array('23',$checked) ? '' : 'checked' }}>&nbsp;
                                        Balance
                                    </li>

                                    <li>
                                        <input id="column_invoice_reference" type="checkbox" name='hide_columns[]'
                                               value='24' {{ is_array($checked) && in_array('24',$checked) ? '' : 'checked' }}>&nbsp;
                                        Invoice Reference
                                    </li>
                                    <li>
                                        <input id="column_freight" type="checkbox" name='hide_columns[]'
                                               value='25' {{ is_array($checked) && in_array('25',$checked) ? '' : 'checked' }}>&nbsp;
                                        Freight
                                    </li>
                                    <li>
                                        <input id="column_freight_service" type="checkbox" name='hide_columns[]'
                                               value='26' {{ is_array($checked) && in_array('26',$checked) ? '' : 'checked' }}>&nbsp;
                                        Freight Service
                                    </li>
                                    <li>
                                        <input id="column_port_of_loading" type="checkbox" name='hide_columns[]'
                                               value='27' {{ is_array($checked) && in_array('27',$checked) ? '' : 'checked' }}>&nbsp;
                                        Port Of Loading
                                    </li>
                                    <li>
                                        <input id="column_port_of_discharge" type="checkbox" name='hide_columns[]'
                                               value='28' {{ is_array($checked) && in_array('28',$checked) ? '' : 'checked' }}>&nbsp;
                                        Port of Discharge
                                    </li>
                                    <li>
                                        <input id="column_vessel" type="checkbox" name='hide_columns[]'
                                               value='29' {{ is_array($checked) && in_array('29',$checked) ? '' : 'checked' }}>&nbsp;
                                        Vessel
                                    </li>
                                    <li>
                                        <input id="column_cut_off_date" type="checkbox" name='hide_columns[]'
                                               value='30' {{ is_array($checked) && in_array('30',$checked) ? '' : 'checked' }}>&nbsp;
                                        Port Cut-Off Date
                                    </li>
                                    <li>
                                        <input id="column_date_of_shipment" type="checkbox" name='hide_columns[]'
                                               value='31' {{ is_array($checked) && in_array('31',$checked) ? '' : 'checked' }}>&nbsp;
                                        Date of Shipment
                                    </li>
                                    <li>
                                        <input id="column_date_of_arrival" type="checkbox" name='hide_columns[]'
                                               value='32' {{ is_array($checked) && in_array('32',$checked) ? '' : 'checked' }}>&nbsp;
                                        Date of Arrival
                                    </li>
                                    <li>
                                        <input id="column_booking" type="checkbox" name='hide_columns[]'
                                               value='33' {{ is_array($checked) && in_array('33',$checked) ? '' : 'checked' }}>&nbsp;
                                        Booking/BOL Number
                                    </li>
                                    <li>
                                        <input id="column_mfg_no" type="checkbox" name='hide_columns[]'
                                               value='34' {{ is_array($checked) && in_array('34',$checked) ? '' : 'checked' }}>&nbsp;
                                        Mfg No
                                    </li>
                                    <li>
                                        <input id="mfg_supplier_invoice" type="checkbox" name='hide_columns[]'
                                               value='35' {{ is_array($checked) && in_array('35',$checked) ? '' : 'checked' }}>&nbsp;
                                        Mfg Supplier Invoice
                                    </li>
                                    <li>
                                        <input id="mfg_supplier_remittance_1" type="checkbox" name='hide_columns[]'
                                               value='36' {{ is_array($checked) && in_array('36',$checked) ? '' : 'checked' }}>&nbsp;
                                        Mfg Supplier Remittance 1
                                    </li>
                                    <li>
                                        <input id="mfg_supplier_remittance" type="checkbox" name='hide_columns[]'
                                               value='37' {{ is_array($checked) && in_array('37',$checked) ? '' : 'checked' }}>&nbsp;
                                        Mfg Supplier Remittance
                                    </li>
                                    <li>
                                        <input id="dealer_boat_invoice" type="checkbox" name='hide_columns[]'
                                               value='38' {{ is_array($checked) && in_array('38',$checked) ? '' : 'checked' }}>&nbsp;
                                        Dealer {{$product_name}} Invoice
                                    </li>
                                    <li>
                                        <input id="dealer_remittance_1" type="checkbox" name='hide_columns[]'
                                               value='39' {{ is_array($checked) && in_array('39',$checked) ? '' : 'checked' }}>&nbsp;
                                        Dealer Remittance 1
                                    </li>
                                    <li>
                                        <input id="dealer_remittance" type="checkbox" name='hide_columns[]'
                                               value='40' {{ is_array($checked) && in_array('40',$checked) ? '' : 'checked' }}>&nbsp;
                                        Dealer Remittance
                                    </li>
                                    <li>
                                        <input id="sea_freight_invoice" type="checkbox" name='hide_columns[]'
                                               value='41' {{ is_array($checked) && in_array('41',$checked) ? '' : 'checked' }}>&nbsp;
                                        Sea Freight Invoice
                                    </li>
                                    <li>
                                        <input id="sea_freight_remittance" type="checkbox" name='hide_columns[]'
                                               value='42' {{ is_array($checked) && in_array('42',$checked) ? '' : 'checked' }}>&nbsp;
                                        Sea Freight Remittance
                                    </li>
                                    <li>
                                        <input id="sea_freight" type="checkbox" name='hide_columns[]'
                                               value='43' {{ is_array($checked) && in_array('43',$checked) ? '' : 'checked' }}>&nbsp;
                                        Sea Freight
                                    </li>
                                    <li>
                                        <input id="shipping_history" type="checkbox" name='hide_columns[]'
                                               value='44' {{ is_array($checked) && in_array('44',$checked) ? '' : 'checked' }}>&nbsp;
                                        Shipping History
                                    </li>

                                    <li class="btn_show_hide">
                                        <input type="submit" id="but_showhide" value='Save'>
                                    </li>
                                    <li class="btn_reset_columns" style="margin-top: 10px;">
                                        <button type="button" id="reset_columns" class="btn btn-danger btn-sm">Reset
                                            Columns
                                        </button>
                                    </li>
                                </ul>
                            </div>

                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-sm dropdown-toggle columns-main"
                                        style="color: #ffffff !important; background: #232f3e !important;"
                                        id="reset_size">
                                    <span class="caret">Reset width</span>
                                </button>
                            </div>
                            <div class="row" id="advance_filter">

                                <div class='col-sm-12 row'>
                                    <div class="col-md-2" style="display: inline;">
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

                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label for="name"><strong>Notes</strong></label><br/>
                                            <input type="text" id="filter_notes" name="filter_notes" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-1" style="display: inline;height: 96px;line-height: 96px">

                                        <div class="form-group">

                                            <!--                                        <button type="button" name="filter" id="filter"
                                                                                            class="btn btn-info inside_filter">Filter
                                                                                    </button>-->

                                            <button type="button" name="reset" id="reset" class="btn red-btn"
                                                    style="background: #a44646 !important; border-color: #a44646 !important;">
                                                Reset
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            {{--    <table id="editable" class="table table-bordered table-striped">--}}
                        </div>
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
            <link rel="stylesheet" type="text/css"
                  href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>
            <link rel="stylesheet" type="text/css"
                  href="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.css"/>


            <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>

            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
            <style>
                .active-layout {
                    font-weight: bold;
                    color: #007bff !important;
                }
            </style>
        @endpush

        @push('scripts')


            <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>


            <!-- DataTable -->
            <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
            <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
            <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>


            <script src="{{ \Illuminate\Support\Facades\URL::asset('js/admin-dashboard-index.js') }}"></script>

            <script src="https://cdn.jsdelivr.net/npm/colresizable/colResizable-1.6.min.js"></script>



            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

            <script type="text/javascript">


                var hiddenColumns = {!! json_encode($hidden_column ?? []) !!}.map(Number);
                var protectedColumns = [0, 1, 2, 4]; // can't be hidden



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

                    /**
                     * for showing edit item popup
                     */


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
                        url: "{{ route('admindashboard.customsearch') }}",
                        async: false,
                        beforeSend: function () {

                            $('#loading-overlay').fadeIn();
                        },
                        complete: function () {

                        },
                        success: function (text) {
                            response = text.data;
                            //$('.show-spinner').html('style', 'display:none');
                            //$(".show-spinner").css('display', 'none');
                        }
                    });


                    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                        const userFilter = $('#filter_user').val() || [];
                        const mfgStatus = $('#sel1').val() || [];
                        const mfgFilter = $('#filter_mfg').val() || [];
                        const yearFilter = $('#filter_year').val() || [];
                        const modelFilter = $('#filter_model').val() || [];
                        const notesVal = ($('#filter_notes').val() || '').toLowerCase();

                        // Replace these indices based on your columnDefs
                        const user = data[4];
                        const mfg = data[6];
                        const status = data[5];
                        const year = data[7];
                        const model = data[8];
                        const notes = data[45] || '';

                        return (
                            (userFilter.length === 0 || userFilter.includes(user)) &&
                            (mfgStatus.length === 0 || mfgStatus.includes(status)) &&
                            (mfgFilter.length === 0 || mfgFilter.includes(mfg)) &&
                            (yearFilter.length === 0 || yearFilter.includes(year)) &&
                            (modelFilter.length === 0 || modelFilter.includes(model)) &&
                            (!notesVal || notes.toLowerCase().includes(notesVal))
                        );
                    });


                    jQuery.extend(jQuery.fn.dataTableExt.oSort, {
                        "special-pre": function (a) {

                            a = +(a.replace(/[^\d.+-]|\.(?=.*\.)/g, ''));
                            return parseFloat(a);
                        },
                        "special-asc": function (a, b) {
                            a = +(a.replace(/[^\d.+-]|\.(?=.*\.)/g, ''));
                            b = +(b.replace(/[^\d.+-]|\.(?=.*\.)/g, ''));

                            return ((a < b) ? -1 : ((a > b) ? 1 : 0));
                        },
                        "special-desc": function (a, b) {
                            a = +(a.replace(/[^\d.+-]|\.(?=.*\.)/g, ''));
                            b = +(b.replace(/[^\d.+-]|\.(?=.*\.)/g, ''));
                            return ((a < b) ? 1 : ((a > b) ? -1 : 0));
                        }
                    });

                    var columnDefs = [

                        {
                            title: "Action",

                            data: null,
                            targets: 0,
                            sortable: false,
                            render: function (data) {
                                return (data['action']);
                            }
                        },
                        {
                            title: "Order ID",

                            data: null,
                            targets: 1,
                            render: function (data) {
                                return (data['order_id']);
                            }
                        },
                        {
                            title: "DC ID",

                            data: null,
                            targets: 2,
                            render: function (data) {
                                return (data['dc_id']);
                            }
                        },
                        {
                            title: "Invoice",

                            data: null,
                            targets: 3,
                            render: function (data) {
                                return ("BO" + data['invoice']);
                            }
                        },
                        {
                            title: "User",

                            data: null,
                            targets: 4,
                            render: function (data) {
                                return (data['email']);
                            }
                        },
                        {
                            title: "Mfg Status",

                            data: null,
                            targets: 5,
                            render: function (data) {
                                return (data['mfg_status']);
                            }
                        },
                        {
                            title: "Mfg",

                            data: null,
                            targets: 6,
                            render: function (data) {
                                return (data['mfg']);
                            }
                        },
                        {
                            title: "Year",

                            data: null,
                            targets: 7,
                            render: function (data) {
                                return (data['year']);
                            }
                        },
                        {
                            title: "Model",

                            data: null,
                            targets: 8,
                            render: function (data) {
                                return (data['model']);
                            }
                        },
                        {
                            title: "Color",

                            data: null,
                            targets: 9,
                            render: function (data) {
                                if (data && data.color && data.color !== '0') {
                                    return data.color;
                                }
                                return '';
                            }
                        },
                        {
                            title: "Engine",

                            data: null,
                            targets: 10,
                            render: function (data) {
                                return (data['engine']);
                            }
                        },
                        {
                            title: "Unique ID",

                            data: null,
                            targets: 11,
                            render: function (data) {
                                return (data['unique_id']);
                            }
                        },
                        {
                            title: "PO#",

                            data: null,
                            targets: 12,
                            render: function (data) {
                                return (data['po']);
                            }
                        },
                        {
                            title: "{{config('labels.engine_label')}}",

                            data: null,
                            targets: 13,
                            render: function (data) {
                                return (data['engine_no']);
                            }
                        },
                        {
                            title:   "{{config('labels.hull_label')}}",

                            data: null,
                            targets: 14,
                            render: function (data) {
                                return (data['hull_id']);
                            }
                        },
                        {
                            title:  "{{config('labels.trailer_label')}}",

                            data: null,
                            targets: 15,
                            render: function (data) {
                                return (data['trailer_id']);
                            }
                        },
                        {
                            title: "Modified",

                            data: null,
                            targets: 16,
                            render: function (data) {
                                return (data['updated_at']);
                            }
                        },
                        {
                            title: "Req Ship",

                            data: null,
                            targets: 17,
                            render: function (data) {
                                return (data['req_ship']);
                            }
                        },
                        {
                            title: "Pre Prod Conf Date",

                            data: null,
                            targets: 18,
                            render: function (data) {
                                return (data['planned_pre_prod']);
                            }
                        },
                        {
                            title: "Planned Pre-Prod Date",

                            data: null,
                            targets: 19,
                            render: function (data) {
                                return (data['planned_post_prod']);
                            }
                        },
                        {
                            title: "Est Start Build Date",

                            data: null,
                            targets: 20,
                            render: function (data) {
                                return (data['est_ship']);
                            }
                        },
                        {
                            title: "Total",

                            data: null,
                            targets: 21,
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

                            data: null,
                            targets: 22,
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

                            data: null,
                            targets: 23,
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
                            title: "Invoice Ref",

                            data: null,
                            targets: 24,
                            render: function (data) {
                                return (data['invoice_reference']);
                            }
                        },
                        {
                            title: "Freight",

                            data: null,
                            targets: 25,
                            render: function (data) {
                                return (data['freight']);
                            }
                        },
                        {
                            title: "Freight Service",

                            data: null,
                            targets: 26,
                            render: function (data) {
                                return (data['freight_service']);
                            }
                        },
                        {
                            title: "Loading Port",

                            data: null,
                            targets: 27,
                            render: function (data) {
                                return (data['loading_port']);
                            }
                        },
                        {
                            title: "Discharge Port",

                            data: null,
                            targets: 28,
                            render: function (data) {
                                return (data['discharge_port']);
                            }
                        },
                        {
                            title: "Vessel",

                            data: null,
                            targets: 29,
                            render: function (data) {
                                return (data['vessel']);
                            }
                        },
                        {
                            title: "CutOff Date",

                            data: null,
                            targets: 30,
                            render: function (data) {
                                return (data['cutoff_date']);
                            }
                        },
                        {
                            title: "Shipping Date",

                            data: null,
                            targets: 31,
                            render: function (data) {
                                return (data['shipment_date']);
                            }
                        },
                        {
                            title: "Arrival Date",

                            data: null,
                            targets: 32,
                            render: function (data) {
                                return (data['arrival_date']);
                            }
                        },
                        {
                            title: "BOL Number",

                            data: null,
                            targets: 33,
                            render: function (data) {
                                return (data['bolnumber']);
                            }
                        },
                        {
                            title: "Mfg No",

                            data: null,
                            targets: 34,
                            render: function (data) {
                                return (data['mfg_no']);
                            }
                        },
                        {
                            title: "Mfg Supplier Invoice",

                            data: null,
                            targets: 35,
                            render: function (data) {
                                return (data['mfg_supplier_invoice']);
                            }
                        },
                        {
                            title: "Mfg Supplier Remittance 1",

                            data: null,
                            targets: 36,
                            render: function (data) {
                                return (data['mfg_supplier_remittance_1']);
                            }
                        },
                        {
                            title: "Mfg Supplier Remittance",

                            data: null,
                            targets: 37,
                            render: function (data) {
                                return (data['mfg_supplier_remittance']);
                            }
                        },
                        {
                            title: "Dealer {{$product_name}} Invoice",

                            data: null,
                            targets: 38,
                            render: function (data) {
                                return (data['dealer_boat_invoice']);
                            }
                        },
                        {
                            title: "Dealer Remittance 1",

                            data: null,
                            targets: 39,
                            render: function (data) {
                                return (data['dealer_remittance_1']);
                            }
                        },
                        {
                            title: "Dealer Remittance",

                            data: null,
                            targets: 40,
                            render: function (data) {
                                return (data['dealer_remittance']);
                            }
                        },
                        {
                            title: "Sea Freight Invoice",

                            data: null,
                            targets: 41,
                            render: function (data) {
                                return (data['sea_freight_invoice']);
                            }
                        },
                        {
                            title: "Sea Freight Remittance",

                            data: null,
                            targets: 42,
                            render: function (data) {
                                return (data['sea_freight_remittance']);
                            }
                        },
                        {
                            title: "Sea Freight",

                            data: null,
                            targets: 43,
                            render: function (data) {
                                return (data['sea_freight']);
                            }
                        },
                        {
                            title: "Shipping History",

                            data: null,
                            targets: 44,
                            render: function (data) {
                                return (data['shipping_history']);
                            }
                        },
                        {
                            title: "{{$product_name}} Notes",

                            visible: false,
                            data: null,
                            targets: 45,
                            render: function (data) {
                                return (data['boat_notes']);
                                // return 1;
                            }
                        },
                        {
                            title: "Parent Child Name",

                            visible: false,
                            data: null,
                            targets: 46,
                            render: function (data) {
                                return (data['parents']);
                                //return 1;
                            }
                        },
                        {
                            title: "Delete status",

                            visible: false,
                            data: null,
                            targets: 47,
                            render: function (data) {
                                return (data['delete_status']);
                                //return 1;
                            }
                        },
                        {type: 'special', targets: [1, 3, 21, 22, 23]},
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


                    //   loadDataTable();
                    var table = $('#' + tableId).DataTable({
                        // Must happen after visibility is set
                        columnDefs: columnDefs,
                        order: [[1, "desc"]],
                        lengthMenu: [[50, 100, -1], [50, 100, "View All"]],
                        destroy: true,
                        autoWidth: false,
                        stateSave: false,
                        bFilter: true,
                        scrollX: true,
                        dom: 'l<"toolbar">frtipB',
                        processing: true,
                        responsive: false,
                        colResize: {
                            isEnabled: true,
                            saveState: true,
                            onResizeEnd: function (col, cols) {
                                let widths = cols.map(c => c.width);
                                saveColumnWidths(widths);
                            }
                        },
                        buttons: [
                            {
                                extend: 'csv',
                                exportOptions: { columns: ':visible' }
                            },
                            {
                                extend: 'excel',
                                exportOptions: { columns: ':visible' }
                            }
                        ],
                        createdRow: function (row, data) {
                            if (data.mfg_status === "Drafted") $(row).addClass('drafted-row');
                            if (data.delete_status == 1) $(row).addClass('deleted-row');
                            if (data.status_color) {
                                $(row).css({ 'background-color': data.status_color, 'color': 'white' });
                                $(row).find('td:eq(1) a').css('color', 'white');
                            }
                        },
                        data: response,
                        initComplete: function () {





                            $("div.toolbar").html(`
        <span style="margin-left: 20px;"><input type="checkbox" id="delete_status" /> Only Deleted Orders</span>
        <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span>
    `);

                            const urlParams = new URLSearchParams(window.location.search);
                            if (urlParams.get('delete_status') === '1') $('#delete_status').prop('checked', true);
                            if (urlParams.get('show_drafted') === '1') $('#show_drafted').prop('checked', true);

                            //applyDraftDeleteFilters();

                        }
                    });


                    $.fn.dataTable.ext.search.push(function (settings, data) {

                        // ✅ only apply to THIS table
                        if (settings.nTable.id !== tableId) {
                            return true;
                        }

                        let showDrafted = $('#show_drafted').is(':checked');

                        // index 5 = mfg_status (make sure this is correct)
                        let status = data[5];

                        if (!showDrafted && status === 'Drafted') {
                            return false;
                        }

                        return true;
                    });


                    $(document).on('change', '#show_drafted', function () {
                        table.draw();
                    });

                    function saveColumnWidths(columnWidths) {
                        // Filter invalid widths
                        const sanitizedWidths = columnWidths.map(w => parseInt(w) || 100);

                        $.ajax({
                            url: '/set-width-of-column',
                            type: 'POST',
                            data: {
                                userwidth: sanitizedWidths,
                                type: "admindashboard"
                            },
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (res) {
                                console.log('Widths saved:', res);
                            },
                            error: function (xhr) {
                                console.error('Width save error:', xhr.responseText);
                            }
                        });
                    }

                    //  table = $('#editable').DataTable();

// Use Select2 or similar to detect changes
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


                    $('#filter_notes').keypress(function (e) {
                        if (e.keyCode == 13) {  // detect the enter key
                            var val = $('#filter_notes').val();
                            console.log(val);
                            table.column(45).search(val).draw();
                        }
                    });

                    $('#sel1').select2({
                        multiple: true,
                        closeOnSelect: false,
                        placeholder: "Select Status",
                        width: "resolve",
                    }).on('change', function (e) {


                        var data = $.map($(this).select2('data'), function (value, key) {


                            if (value.text !== '') {
                                return $.fn.dataTable.util.escapeRegex(value.text.trim());
                            }
                        });

                        //if no data selected use ""
                        if (data.length === 0) {
                            data = [""];
                        }

                        var val = data.join('|');

                        table.column(5).search(val ? '^' + val + '$' : '', true, false).draw();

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

                        table.column(46).search(val ? val : '', true, false)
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
                        table.column(6).search(val ? '^' + val + '$' : '', true, false).draw();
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
                        table.column(7).search(val ? '^' + val + '$' : '', true, false).draw();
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


                        table.column(8).search(val ? '^' + val + '$' : '', true, false).draw();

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

                    $('#columns input[type="checkbox"]').on('change', function () {
                        const colIndex = parseInt($(this).val());
                        const table = $('#editable').DataTable();

                        table.column(colIndex).visible($(this).is(':checked'));
                        table.columns.adjust();
                    });

                    $('#but_showhide').click(function () {
                        var checked_arr = [];
                        var unchecked_arr = [];

                        $('#columns input:checked').each(function () {
                            checked_arr.push(parseInt($(this).val()));
                        });

                        $('#columns input[type="checkbox"]:not(:checked)').each(function () {
                            unchecked_arr.push(parseInt($(this).val()));
                        });

                        // Save to backend
                        $.ajax({
                            url: "{{ url('Columns/Sorting') }}",
                            type: "POST",
                            data: {
                                data: unchecked_arr,
                                type: "admindashboard",
                                _token: '{{ csrf_token() }}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                console.log('Saved column prefs:', res);
                            }
                        });

                        var table = $('#editable').DataTable();

                        // Show checked columns
                        checked_arr.forEach(function (colIdx) {
                            table.column(colIdx).visible(true);
                        });

                        // Hide unchecked columns
                        unchecked_arr.forEach(function (colIdx) {
                            table.column(colIdx).visible(false);
                        });

                        // OPTIONAL: update layout
                        table.columns.adjust();

                        // ❌ Don't reload the page here — it defeats the visibility change
                        // location.reload(); // remove this line
                    });


                    $('#reset_columns').on('click', function () {
                        if (confirm('Are you sure you want to reset all column preferences (visibility)?')) {
                            $.ajax({
                                url: '/reset-column-preferences',
                                method: 'POST',
                                data: {
                                    _token: $('meta[name="csrf-token"]').attr('content'),
                                    type: 'admindashboard' // adjust dynamically if needed
                                },
                                success: function (response) {
                                    alert('Column preferences reset successfully!');
                                    location.reload(); // Reload to apply default settings
                                },
                                error: function () {
                                    alert('Error resetting column preferences.');
                                }
                            });
                        }
                    });

                    $('#reset_size').on('click', function () {
                        if (confirm('Are you sure you want to reset all Width preferences?')) {
                            $.ajax({
                                url: '/reset-column-width',
                                method: 'POST',
                                data: {
                                    _token: $('meta[name="csrf-token"]').attr('content'),
                                    type: 'admindashboard' // adjust dynamically if needed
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


                });


                const layoutMap = {
                    custom: [...Array.from({length: 45}, (_, i) => i)],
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

                    table.rows().every(function () {
                        const data = this.data();
                        const row = this.node();

                        const isDraft = data.mfg_status === "Drafted";
                        const isDeleted = data.delete_status == 1;

                        let shouldShow = true;

                        if (showDeleted && !isDeleted) {
                            shouldShow = false;
                        }

                        if (!showDeleted && isDeleted) {
                            shouldShow = false;
                        }

                        if (!showDraft && isDraft) {
                            shouldShow = false;
                        }

                        $(row).toggle(shouldShow);
                    });
                }


                $('#editable_filter input').unbind();
                $('#editable_filter input').bind('keyup', function (e) {
                    if (e.keyCode == 13) {
                        var table = $('#editable').DataTable();
                        table.search(this.value).draw();
                    }
                });
                //Function for all

                // Custom sort plugin for extracting number from "BO###"
                jQuery.extend(jQuery.fn.dataTable.ext.type.order, {
                    "order-id-pre": function (data) {
                        // Extract numeric part from the string
                        var num = data.match(/\d+/);
                        return num ? parseInt(num[0], 10) : 0;
                    }
                });

                //Summary For Edit


                function restore(order_id) {
                    $.ajax({
                        url: "{{url('/product/admindashboard/restore-orders')}}",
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

                    $('#popup1').css('display', 'block');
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
                                    $('#popup1').css('display', 'none');
                                    location.reload();
                                }
                            });

                        } else if (this.id == 'closecancel') {
                            $('#popup1').css('display', 'none');
                        }
                    });
                }
            </script>
    @endpush
@endsection
