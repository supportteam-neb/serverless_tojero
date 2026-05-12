@extends('layouts.app')
@section('title', 'Admin '.$product_name.' Dashboard')
@section('content')
{{--<style type="text/css">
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
        max-width: 96% !important;
    }
</style>--}}
<div class="container inner-main main-admindash">
    {{--<i class="fas fa-circle-notch fa-spin show-spinner"
           style="font-size:60px;position: absolute;left: 50%;top: 50%;z-index: 1000;color: #000000;display: none"></i>--}}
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
                        <?php $checked = explode(",", $hidden_column);
                        //dd($checked);
                        ?>

                        <div class="btn-group">
                            <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                    data-toggle="dropdown"
                                    aria-expanded="false" id="admin_layout"
                                    style="color: #ffffff;background: #232f3e;border: 1px solid transparent">
                                Layout
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="/admindashboard" id="custom_layout"
                                   onclick="history.go(0);">Custom</a>
                                <a class="dropdown-item" href="javascript:;" id="summary_for_edit">Summary</a>
                                <a class="dropdown-item" href="javascript:;" id="schedule_for_edit">Schedule</a>
                                <a class="dropdown-item" href="javascript:;" id="payments_for_edit">Payments</a>
                                <a class="dropdown-item" href="javascript:;" id="market_place">Marketplace</a>
                            </div>
                        </div>
                        <div class="btn-group">
                            <button type="button" class="btn btn-default btn-sm dropdown-toggle columns-main"
                                    data-toggle="dropdown" style="color: #ffffff !important; background: #232f3e !important;" id="show_columns">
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
                                    Eng SN
                                </li>
                                <li>
                                    <input id="column_hull_sn" type="checkbox" name='hide_columns[]'
                                           value='14' {{ is_array($checked) && in_array('14',$checked) ? '' : 'checked' }}>&nbsp;
                                    Hull SN
                                </li>
                                <li>
                                    <input id="column_trailer_sn" type="checkbox" name='hide_columns[]'
                                           value='15' {{ is_array($checked) && in_array('15',$checked) ? '' : 'checked' }}>&nbsp;
                                    Trailer SN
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
                            </ul>
                        </div>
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

                                    <select name="mfg_status" class="form-control" id="sel1" multiple="multiple"
                                            required>

                                        <!--                                            <option></option>-->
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

            <style>
                #overlay2 {
                    position: fixed;
                    top: 0;
                    z-index: 999;
                    width: 100%;
                    height: 100%;
                    display: none;
                    background: black;
                }

                .cv-spinner {
                    height: 100%;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                }

                .spinner {
                    width: 80px;
                    height: 80px;
                    border: 4px #ddd solid;
                    border-top: 4px #2e93e6 solid;
                    border-radius: 50%;
                    animation: sp-anime 0.8s infinite linear;
                }
                @keyframes sp-anime {
                    100% {
                        transform: rotate(360deg);
                    }
                }
                .is-hide{
                    display:none;
                }
            </style>
            {{--<div id="overlay">
                <div class="cv-spinner">
                    <span class="spinner"></span>
                </div>
            </div>--}}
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


<style type="text/css">
    .dataTables_wrapper.no-footer .dataTables_scrollBody {
        border-bottom: 1px solid #676a6c !important;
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

    #advance_filter textarea {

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
        border-radius: 0 0 8px 8px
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

    .dataTables_scrollHead {
        position: sticky !important;
        top: 0px;
        /*z-index: 99;*/
        background-color: white;
        box-shadow: 0px 5px 5px 0px rgba(82, 63, 105, 0.08);
    }
    .overlay {
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0, 0, 0, 0.7);
        transition: opacity 500ms;
        /*visibility: hidden;*/
        /*opacity: 0;*/
    }

    .popup {
        margin: 150px auto;
        padding: 20px;
        background: red;
        border-radius: 5px;
        width: 28%;
        height: 200px;
        position: relative;
    }

    .popup h2 {
        /*margin-top: 0;*/
        color: white;
        font-family: Tahoma, Arial, sans-serif;
    }

    .popup .close {
        position: absolute;
        top: 140px;
        left: 150px;
        transition: all 200ms;
        font-size: 30px;
        font-weight: bold;
        text-decoration: none;
        color: #ffffff;
    }

    .popup .close:hover {
        color: #06D85F;
    }

    .popup .content {
        max-height: 30%;
        /*overflow: auto;*/
        color: white;
        text-decoration-color: red;
    }
    #closecancel {
        left: 250px !important;
    }
    @media screen and (max-width: 700px) {

        .popup {
            width: 100%;
        }
    }
    @media screen and (max-width: 450px) {
        #closecancel {
            left: 178px !important;
        }
        .popup .close {
            left: 100px;
        }
    }


</style>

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


        /*$(document)
                    .ajaxStart(function(){
                       // $("#overlay").fadeIn();
                    })
                    .ajaxStop(function(){
                        //$("#overlay").fadeOut();
                    });*/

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

        localStorage.removeItem("DataTables_editable_/admindashboard");
        localStorage.removeItem("DataTables_editable_/admindashboard/search");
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
            complete: function() {

            },
            success: function (text) {
                response = text.data;
                //$('.show-spinner').html('style', 'display:none');
                //$(".show-spinner").css('display', 'none');
            }
        });

        var hidded_columns = <?php echo json_encode(explode(",", $hidden_column)); ?>;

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
                width: "20%",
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
                title: "User",
                width: "20%",
                data: null,
                targets: 4,
                render: function (data) {
                    return (data['email']);
                }
            },
            {
                title: "Mfg Status",
                width: "20%",
                data: null,
                targets: 5,
                render: function (data) {
                    return (data['mfg_status']);
                }
            },
            {
                title: "Mfg",
                width: "20%",
                data: null,
                targets: 6,
                render: function (data) {
                    return (data['mfg']);
                }
            },
            {
                title: "Year",
                width: "20%",
                data: null,
                targets: 7,
                render: function (data) {
                    return (data['year']);
                }
            },
            {
                title: "Model",
                width: "20%",
                data: null,
                targets: 8,
                render: function (data) {
                    return (data['model']);
                }
            },
            {
                title: "Color",
                width: "20%",
                data: null,
                targets: 9,
                render: function (data) {
                    return (data['color']);
                }
            },
            {
                title: "Engine",
                width: "20%",
                data: null,
                targets: 10,
                render: function (data) {
                    return (data['engine']);
                }
            },
            {
                title: "Unique ID",
                width: "20%",
                data: null,
                targets: 11,
                render: function (data) {
                    return (data['unique_id']);
                }
            },
            {
                title: "PO#",
                width: "20%",
                data: null,
                targets: 12,
                render: function (data) {
                    return (data['po']);
                }
            },
            {
                title: "Eng SN",
                width: "20%",
                data: null,
                targets: 13,
                render: function (data) {
                    return (data['engine_no']);
                }
            },
            {
                title: "Hull SN",
                width: "20%",
                data: null,
                targets: 14,
                render: function (data) {
                    return (data['hull_id']);
                }
            },
            {
                title: "Trailer SN",
                width: "20%",
                data: null,
                targets: 15,
                render: function (data) {
                    return (data['trailer_id']);
                }
            },
            {
                title: "Modified",
                width: "20%",
                data: null,
                targets: 16,
                render: function (data) {
                    return (data['updated_at']);
                }
            },
            {
                title: "Req Ship",
                width: "20%",
                data: null,
                targets: 17,
                render: function (data) {
                    return (data['req_ship']);
                }
            },
            {
                title: "Pre Prod Conf Date",
                width: "20%",
                data: null,
                targets: 18,
                render: function (data) {
                    return (data['planned_pre_prod']);
                }
            },
            {
                title: "Planned Pre-Prod Date",
                width: "20%",
                data: null,
                targets: 19,
                render: function (data) {
                    return (data['planned_post_prod']);
                }
            },
            {
                title: "Est Start Build Date",
                width: "20%",
                data: null,
                targets: 20,
                render: function (data) {
                    return (data['est_ship']);
                }
            },
            {
                title: "Total",
                width: "20%",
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
                width: "20%",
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
                width: "20%",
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
                width: "20%",
                data: null,
                targets: 24,
                render: function (data) {
                    return (data['invoice_reference']);
                }
            },
            {
                title: "Freight",
                width: "20%",
                data: null,
                targets: 25,
                render: function (data) {
                    return (data['freight']);
                }
            },
            {
                title: "Freight Service",
                width: "20%",
                data: null,
                targets: 26,
                render: function (data) {
                    return (data['freight_service']);
                }
            },
            {
                title: "Loading Port",
                width: "20%",
                data: null,
                targets: 27,
                render: function (data) {
                    return (data['loading_port']);
                }
            },
            {
                title: "Discharge Port",
                width: "20%",
                data: null,
                targets: 28,
                render: function (data) {
                    return (data['discharge_port']);
                }
            },
            {
                title: "Vessel",
                width: "20%",
                data: null,
                targets: 29,
                render: function (data) {
                    return (data['vessel']);
                }
            },
            {
                title: "CutOff Date",
                width: "20%",
                data: null,
                targets: 30,
                render: function (data) {
                    return (data['cutoff_date']);
                }
            },
            {
                title: "Shipping Date",
                width: "20%",
                data: null,
                targets: 31,
                render: function (data) {
                    return (data['shipment_date']);
                }
            },
            {
                title: "Arrival Date",
                width: "20%",
                data: null,
                targets: 32,
                render: function (data) {
                    return (data['arrival_date']);
                }
            },
            {
                title: "BOL Number",
                width: "20%",
                data: null,
                targets: 33,
                render: function (data) {
                    return (data['bolnumber']);
                }
            },
            {
                title: "Mfg No",
                width: "20%",
                data: null,
                targets: 34,
                render: function (data) {
                    return (data['mfg_no']);
                }
            },
            {
                title: "Mfg Supplier Invoice",
                width: "20%",
                data: null,
                targets: 35,
                render: function (data) {
                    return (data['mfg_supplier_invoice']);
                }
            },
            {
                title: "Mfg Supplier Remittance 1",
                width: "20%",
                data: null,
                targets: 36,
                render: function (data) {
                    return (data['mfg_supplier_remittance_1']);
                }
            },
            {
                title: "Mfg Supplier Remittance",
                width: "20%",
                data: null,
                targets: 37,
                render: function (data) {
                    return (data['mfg_supplier_remittance']);
                }
            },
            {
                title: "Dealer {{$product_name}} Invoice",
                width: "20%",
                data: null,
                targets: 38,
                render: function (data) {
                    return (data['dealer_boat_invoice']);
                }
            },
            {
                title: "Dealer Remittance 1",
                width: "20%",
                data: null,
                targets: 39,
                render: function (data) {
                    return (data['dealer_remittance_1']);
                }
            },
            {
                title: "Dealer Remittance",
                width: "20%",
                data: null,
                targets: 40,
                render: function (data) {
                    return (data['dealer_remittance']);
                }
            },
            {
                title: "Sea Freight Invoice",
                width: "20%",
                data: null,
                targets: 41,
                render: function (data) {
                    return (data['sea_freight_invoice']);
                }
            },
            {
                title: "Sea Freight Remittance",
                width: "20%",
                data: null,
                targets: 42,
                render: function (data) {
                    return (data['sea_freight_remittance']);
                }
            },
            {
                title: "Sea Freight",
                width: "20%",
                data: null,
                targets: 43,
                render: function (data) {
                    return (data['sea_freight']);
                }
            },
            {
                title: "Shipping History",
                width: "20%",
                data: null,
                targets: 44,
                render: function (data) {
                    return (data['shipping_history']);
                }
            },
            {
                title: "{{$product_name}} Notes",
                width: "0%",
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
                width: "10%",
                visible: false,
                data: null,
                targets: 46,
                render: function (data) {
                    return (data['parents']);
                    //return 1;
                }
            },
            { type: 'special', targets: [1,3,21,22,23] },
        ];


        $.each(hidded_columns, function (key, val) {
            columnDefs[val].visible = false;
            //loadDataTable(columnDefs);
        });


        var tableId = 'editable', table;

        <?php if ($columnwidth) { ?>
        let stateStorageName = "/admindashboard/colResizeStateDataBoatDashboard";
        localStorage.setItem(stateStorageName, JSON.stringify(<?= $columnwidth ?>));
        //  localStorage.setItem("/admindashboard/colResizeStateDataBoatDashboard", JSON.stringify(<?= $columnwidth ?>));

        <?php } ?>

        //   loadDataTable();
        $('#' + tableId).DataTable({
            "order": [[1, "desc"]],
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
                    let stateStorageName = "/admindashboard/colResizeStateDataBoatDashboard";
                    localStorage.setItem(stateStorageName, JSON.stringify(data));

                    let length = stateStorageName.length;
                    $.ajax({
                        url: '/set-width-of-column/' + length,
                        type: 'POST',
                        data: {
                            userwidth: data,
                            type: "admindashboard",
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

                    let stateStorageName = "/admindashboard/colResizeStateDataBoatDashboard",
                        data = localStorage.getItem(stateStorageName);

                    return data != null ? JSON.parse(data) : null;
                }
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
            buttons: [
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44], // Column index which needs to export
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44], // Column index which needs to export
                    }
                },
            ],
            createdRow: (row, data, dataIndex, cells) => {

                if(data.mfg_status == "Drafted"){
                    row.style="display:none;";

                }
                if (data.status_color) {
                    // $(cells[5]).css('background-color', data.status_color)
                    //   $(cells[5]).css('color', "white")

                    $(row).css('background-color', data.status_color)
                    $(row).css('color', "white")
                    $(row).find('td:eq(1) a').css('color', 'white');
                }
            },
            data: response,
            hidded_col: hidded_columns,


            initComplete: function (settings) {

                $("div.toolbar")
                    .html('<span style="margin-left: 20px;"><input type="checkbox" id="delete_status" /> Only Deleted Orders</span>   <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span>');

                //Add JQueryUI resizable functionality to each th in the ScrollHead table

                <?php if ($columnwidth) { ?>
                var data = JSON.stringify(<?= $columnwidth ?>);
                var datanew = JSON.parse(data);


                var i = 0;
                columnDefs.forEach(function (columnDef) {

                    // If there is, set the width of this columnDef in px

                    columnDef.width = datanew[i] + 'px !important';


                    i = i + 1;

                });
                <?php } ?>


            },
        });




        table = $('#editable').DataTable();

        $('#filter_notes').keypress(function(e) {
            if ( e.keyCode == 13 ) {  // detect the enter key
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
            table.column(8).search(val ? '^' + val + '$' : '', true, false).draw();
            // table .column(5) .search( data ) .draw();


            /* var data = $("#sel1 option:selected").text();
                     console.log(data);
                     data = data.trim();

                     table .column(5) .search( data ) .draw();*/
        });


        /* $('#sel1').on( 'change', function () {
                     console.log($(this).value);
                     table .column(5) .search( this.value ) .draw();
                 } );*/


        /*   $('#editable_wrapper .dataTables_scrollHead thead th').resizable({

                       handles: "e",

                       alsoResize: '#editable_wrapper .dataTables_scrollHead table', //Not essential but makes the resizing smoother

                       stop: function () {

                           saveColumnSettings();

                           //  loadDataTable();
                       }
                   });*/


        $(document).on('click', "#delete_status", function () {

            if (!$(this).is(":checked")) {
                location.reload();
            } else {
                var delete_status = 1;
                fill_deleted(delete_status);

            }
        });

        $(document).on('click', "#show_drafted", function () {

            if (!$(this).is(":checked")) {
                location.reload(true);
            } else {
                $(".even").show();
                $(".odd").show();

            }

        });

        /*  $(document).on("dblclick", ".dataTable thead tr", function (e) {

                      e.preventDefault();

                      var table = $('#' + tableId).dataTable();
                      var info = table.fnSettings().aaSorting;
                      var idx = info[0][0];


                      var userColumnDefs = JSON.parse(localStorage.getItem(tableId)) || [];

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
                              type: "admindashboard",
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
                      location.reload();
                      // loadDataTable();

                  });*/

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
        $('#filter').click(function () {
            var filter_mfgstatus = $('#sel1').val();
            var filter_mfg = $('#filter_mfg').val();
            var filter_year = $('#filter_year').val();
            var filter_model = $('#filter_model').val();
            var filter_user = $('#filter_user').val();


            if (filter_mfgstatus != '' || filter_mfg != '' || filter_year != '' || filter_model != '' || filter_user != '') {
                // $('#editable').DataTable().destroy();
                fill_datatable(filter_mfgstatus, filter_mfg, filter_year, filter_model, filter_user);

            } else {
                alert('Select One filter option');
            }
        });

        $('#reset').click(function () {
            $('#sel1').val(null).trigger("change");
            $("#filter_user").val(null).trigger("change");
            $('#filter_mfg').val(null).trigger("change");
            $('#filter_year').val(null).trigger("change");
            $('#filter_model').val(null).trigger("change");
            table = $('#editable').DataTable();
            table.state.clear();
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
                    url: "{{ route('admindashboard.filtersearch') }}",
                    method: 'POST',
                    data: function (d) {
                        // d.email = $('.searchEmail').val(),
                        d.filter_mfgstatus = filter_mfgstatus,
                            d.filter_mfg = filter_mfg,
                            d.filter_year = filter_year,
                            d.filter_model = filter_model,
                            d.filter_user = filter_user

                    }
                    /*data:{filter_mfgstatus:filter_mfgstatus, filter_mfg:filter_mfg,filter_year:filter_year,filter_model:filter_model}*/
                },

                "order": [[1, "desc"]],
                //"order": [[1, "desc"]],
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

                        let stateStorageName = "/admindashboard/colResizeStateDataBoatDashboard";
                        localStorage.setItem(stateStorageName, JSON.stringify(data));

                        let length = stateStorageName.length;
                        $.ajax({
                            url: '/set-width-of-column/' + length,
                            type: 'POST',
                            data: {
                                userwidth: data,
                                type: "admindashboard",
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

                        let stateStorageName = "/admindashboard/colResizeStateDataBoatDashboard",
                            //let stateStorageName = window.location.pathname + "/colResizeStateDataBoatDashboard",
                            data = localStorage.getItem(stateStorageName);

                        return data != null ? JSON.parse(data) : null;
                    }
                },
                deferRender: true,
                /* dom: 't',*/
                //dom: 'l<"toolbar">frtip',
                // colReorder: true,
                scrollX: true,
                createdRow: (row, data, dataIndex, cells) => {
                    if(data.mfg_status == "Drafted"){
                        row.style="display:none;";

                    }
                    if (data.status_color) {
                        //  $(cells[5]).css('background-color', data.status_color)
                        //  $(cells[5]).css('color', "white")

                        $(row).css('background-color', data.status_color)
                        $(row).css('color', "white")
                        $(row).find('td:eq(1) a').css('color', 'white');
                    }
                },
                // scrollCollapse: true,
                //scroller: true,
                initComplete: function (settings) {


                    //Add JQueryUI resizable functionality to each th in the ScrollHead table

                },

            });

            //  var userColumnDef;


            // var userColumnDefs = JSON.parse(localStorage.getItem(tableId)) || [];


            //if (userColumnDefs.length === 0) return;

            /*  columnDefs.forEach(function (columnDef) {

                          // Check if there is a width specified for this column
                          var userColumnDef = userColumnDefs.find(function (column) {
                              return column.targets === columnDef.targets;
                          });

                          // If there is, set the width of this columnDef in px
                          if (userColumnDef) {
                              //console.log(columnDef.width)
                              //console.log( columnDef.width);
                              columnDef.width = userColumnDef.width + 'px';

                          }

                      });*/


        }

        function fill_deleted(delete_status = '') {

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
                    url: "{{ route('admindashboard.deletesearch') }}",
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
                        //   let stateStorageName = window.location.pathname + "/colResizeStateDataBoatDashboard";

                        let stateStorageName = "/admindashboard/colResizeStateDataBoatDashboard";
                        localStorage.setItem(stateStorageName, JSON.stringify(data));

                        let length = stateStorageName.length;
                        $.ajax({
                            url: '/set-width-of-column/' + length,
                            type: 'POST',
                            data: {
                                userwidth: data,
                                type: "admindashboard",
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

                        let stateStorageName = "/admindashboard/colResizeStateDataBoatDashboard",
                            //let stateStorageName = window.location.pathname + "/colResizeStateDataBoatDashboard",
                            data = localStorage.getItem(stateStorageName);

                        return data != null ? JSON.parse(data) : null;
                    }
                },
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
                            columns: [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44], // Column index which needs to export
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44], // Column index which needs to export
                        }
                    },
                ],
                initComplete: function (settings) {

                    $("div.toolbar")
                        .html('<span style="margin-left: 20px;"><input type="checkbox" checked  id="delete_status" /> Only Deleted Orders</span> <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span>');
                    //Add JQueryUI resizable functionality to each th in the ScrollHead table

                },

                createdRow: (row, data, dataIndex, cells) => {
                    if(data.mfg_status == "Drafted"){
                        row.style="display:none;";

                    }
                    if (data.status_color) {
                        // $(cells[5]).css('background-color', data.status_color)
                        //   $(cells[5]).css('color', "white")

                        $(row).css('background-color', data.status_color)
                        $(row).css('color', "white")
                        $(row).find('td:eq(1) a').css('color', 'white');
                    }
                },
            });

        }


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

        $('#summary_for_edit').on('click', function () {
            $('#sel1').prop('disabled', false);
            $('#filter_mfg').prop('disabled', false);
            $('#filter_year').prop('disabled', false);
            /*  var table = $('#editable').DataTable();
                      table.state.clear();  // 1a - Clear State
                      table.destroy();   // 1b - Destroy*/
            localStorage.removeItem("DataTables_editable_/admindashboard");
            localStorage.removeItem("DataTables_editable_/admindashboard/search");
            //$('#sel1').val(null).trigger("change");
            //$("#filter_user").val(null).trigger("change");
            //$('#filter_mfg').val(null).trigger("change");
            //$('#filter_year').val(null).trigger("change");
            //$('#filter_model').val(null).trigger("change");
            var tableId = 'summary', tables;
            $('#editable_wrapper').empty();

            $("input[name='hide_columns[]']").attr('disabled', 'true');

            $('#column_id').attr('checked', true)
            $('#column_dc').attr('checked', true)
            $('#column_invoice').attr('checked', false)
            $('#column_user').attr('checked', true)
            $('#column_mfg_status').attr('checked', true)
            $('#column_mfg').attr('checked', true)
            $('#column_year').attr('checked', true)
            $('#column_model').attr('checked', true)
            $('#column_color').attr('checked', true)
            $('#column_engine').attr('checked', false)
            $('#column_unique').attr('checked', true)
            $('#column_po').attr('checked', true)
            $('#column_eng_sn').attr('checked', false)
            $('#column_hull_sn').attr('checked', true)
            $('#column_trailer_sn').attr('checked', false)
            $('#column_modified').attr('checked', false)
            $('#column_req_ship').attr('checked', false)
            $('#column_planned_pre_prod').attr('checked', false)
            $('#column_planned_post_prod').attr('checked', false)
            $('#column_est_build_date').attr('checked', false)
            $('#column_total').attr('checked', false)
            $('#column_balance').attr('checked', false)
            $('#column_deposit_paid').attr('checked', false)
            $('#column_invoice_reference').attr('checked', false)
            $('#column_freight').attr('checked', false)
            $('#column_freight_service').attr('checked', false)
            $('#column_port_of_loading').attr('checked', false)
            $('#column_port_of_discharge').attr('checked', false)
            $('#column_vessel').attr('checked', false)
            $('#column_cut_off_date').attr('checked', false)
            $('#column_date_of_shipment').attr('checked', false)
            $('#column_date_of_arrival').attr('checked', false)
            $('#column_booking').attr('checked', false)
            $('#column_mfg_no').attr('checked', false)

            $('#admin_layout').text('Summary')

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
                    title: "Order ID",
                    width: "5%",
                    data: null,
                    targets: 1,
                    type: 'order-id',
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
                    title: "Hull SN",
                    width: "7%",
                    data: null,
                    targets: 3,
                    render: function (data) {
                        return (data['hull_id']);
                    }
                },
                {
                    title: "DC ID",
                    width: "5%",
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
                        return (data['deposit_paid']);
                    }
                },
                {
                    title: "Deposit",
                    width: "10%",
                    visible: false,
                    data: null,
                    targets: 13,
                    render: function (data) {
                        return (data['deposit_paid']);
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
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 17,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 18,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 19,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 20,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },

            ];

            let summary = $('#summary').DataTable({
                //data: summary_column,
                "order": [[1, "desc"]],
                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                destroy: true,
                autoWidth: false,
                columnDefs: in_column,
                createdRow: (row, data, dataIndex, cells) => {
                    if(data.mfg_status == "Drafted"){
                        row.style="display:none;";

                    }
                    if (data.status_color) {
                        //   $(cells[7]).css('background-color', data.status_color)
                        //   $(cells[7]).css('color', "white")

                        $(row).css('background-color', data.status_color)
                        $(row).css('color', "white")
                        $(row).find('td:eq(1) a').css('color', 'white');
                    }
                },
                deferRender: true,
                scrollX: true,
                data: response,
                hidded_col: hidded_columns,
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
                            columns: [1,2,3,4,5,6,7,8,9,10,11],
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [1,2,3,4,5,6,7,8,9,10,11],
                        }
                    },
                ],
                initComplete: function (settings) {

                    $("div.toolbar")
                        .html('<span style="margin-left: 20px;"><input type="checkbox" checked  id="delete_status" /> Only Deleted Orders</span> <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span>');
                    //Add JQueryUI resizable functionality to each th in the ScrollHead table

                },
                initComplete: function (settings) {

                    $("div.toolbar")
                        .html('<span style="margin-left: 20px;"><input type="checkbox" id="delete_status_check" /> Only Deleted Orders</span> <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span>');
                },

            });


            $(document).on('click', "#delete_status_check", function () {

                if (!$(this).is(":checked")) {
                    location.reload();
                    console.log(1)
                } else {
                    var delete_status = 1;
                    fill_deleted_check(delete_status);
                }
            });

            function fill_deleted_check(delete_status) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                table = $('#summary').DataTable({

                    ajax: {
                        url: "{{ route('admindashboard.deletesearch') }}",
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
                                columns: [1,2,3,4,5,6,7,8,9,10,11],
                            }
                        },
                        {
                            extend: 'excel',
                            exportOptions: {
                                columns: [1,2,3,4,5,6,7,8,9,10,11],
                            }
                        },
                    ],
                    initComplete: function (settings) {

                        $("div.toolbar")
                            .html('<span style="margin-left: 20px;"><input type="checkbox" checked  id="delete_status" /> Only Deleted Orders</span> <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span>');
                        //Add JQueryUI resizable functionality to each th in the ScrollHead table
                    },

                });
            }

            var table = $('#summary').DataTable();

            //User
            var data_user = $.map($('#filter_user').select2('data'), function (value, key) {
                if (value.id !== '') {
                    return value.id.trim();
                }
            });
            if (data_user.length === 0) {
                data_user = [""];
            }
            var val = data_user.join('|');
            table.column(2).search(val ? '^' + val + '$' : '', true, false).draw();

            //Mfg
            var data_sel = $.map($('#sel1').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_sel.length === 0) {
                data_sel = [""];
            }
            var val = data_sel.join('|');
            table.column(7).search(val ? '^' + val + '$' : '', true, false).draw();

            //Brand
            var data_mfg = $.map($('#filter_mfg').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_mfg.length === 0) {
                data_mfg = [""];
            }
            var val = data_mfg.join('|');
            table.column(9).search(val ? '^' + val + '$' : '', true, false).draw();

            //Year
            var data_year = $.map($('#filter_year').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_year.length === 0) {
                data_year = [""];
            }
            var val = data_year.join('|');
            table.column(8).search(val ? '^' + val + '$' : '', true, false).draw();

            //Model
            var data_model = $.map($('#filter_model').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_model.length === 0) {
                data_model = [""];
            }
            var val = data_model.join('|');
            table.column(10).search(val ? '^' + val + '$' : '', true, false).draw();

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
                if (data.length === 0) {
                    data = [""];
                }
                var val = data.join('|');
                table.column(7).search(val ? '^' + val + '$' : '', true, false).draw();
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
                        return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                //search for the option(s) selected

                table.column(9).search(val ? val : '', true, false)
                    .draw();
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
                        return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                //search for the option(s) selected

                table.column(8).search(val ? val : '', true, false)
                    .draw();

            });

            $('#filter_model').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Model"
            }).on('change', function (e) {

                var data = $.map($(this).select2('data'), function (value, key) {
                    //return value.text.trim() ? $.fn.dataTable.util.escapeRegex(value.text)  : null;

                    if (value.text !== '') {
                        return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                //search for the option(s) selected

                table.column(10).search(val ? val : '', true, false)
                    .draw();

            });

        });

        //Schedule For Edit
        $('#schedule_for_edit').on('click', function () {
            //$('#sel1').prop('disabled', 'disabled');
            //$('#sel1').prop('disabled', false);
            //$('#filter_mfg').prop('disabled', 'disabled');
            //$('#filter_year').prop('disabled', 'disabled');
            /* var table = $('#editable').DataTable();
                     table.state.clear();  // 1a - Clear State
                     table.destroy();   // 1b - Destroy*/
            localStorage.removeItem("DataTables_editable_/admindashboard");
            localStorage.removeItem("DataTables_editable_/admindashboard/search");
            // $('#sel1').val(null).trigger("change");
            // $("#filter_user").val(null).trigger("change");
            // $('#filter_mfg').val(null).trigger("change");
            // $('#filter_year').val(null).trigger("change");
            // $('#filter_model').val(null).trigger("change");
            var tableId = 'summary', tables;
            $('#editable_wrapper').empty();
            $("input[name='hide_columns[]']").attr('disabled', 'true');

            $('#column_id').attr('checked', true)
            $('#column_dc').attr('checked', true)
            $('#column_invoice').attr('checked', false)
            $('#column_user').attr('checked', true)
            $('#column_mfg_status').attr('checked', false)
            $('#column_mfg').attr('checked', false)
            $('#column_year').attr('checked', false)
            $('#column_model').attr('checked', true)
            $('#column_color').attr('checked', true)
            $('#column_engine').attr('checked', false)
            $('#column_unique').attr('checked', true)
            $('#column_po').attr('checked', true)
            $('#column_eng_sn').attr('checked', false)
            $('#column_hull_sn').attr('checked', true)
            $('#column_trailer_sn').attr('checked', false)
            $('#column_modified').attr('checked', false)
            $('#column_req_ship').attr('checked', true)
            $('#column_planned_pre_prod').attr('checked', true)
            $('#column_planned_post_prod').attr('checked', true)
            $('#column_est_build_date').attr('checked', true)
            $('#column_total').attr('checked', false)
            $('#column_balance').attr('checked', false)
            $('#column_deposit_paid').attr('checked', false)
            $('#column_invoice_reference').attr('checked', false)
            $('#column_freight').attr('checked', false)
            $('#column_freight_service').attr('checked', false)
            $('#column_port_of_loading').attr('checked', false)
            $('#column_port_of_discharge').attr('checked', false)
            $('#column_vessel').attr('checked', false)
            $('#column_cut_off_date').attr('checked', false)
            $('#column_date_of_shipment').attr('checked', false)
            $('#column_date_of_arrival').attr('checked', false)
            $('#column_booking').attr('checked', false)
            $('#column_mfg_no').attr('checked', false)

            $('#admin_layout').text('Schedule')

            let schedule_column = [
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
                    type: 'order-id',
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
                    title: "Hull SN",
                    width: "10%",
                    data: null,
                    targets: 3,
                    render: function (data) {
                        return (data['hull_id']);
                    }
                },
                {
                    title: "DC ID",
                    width: "5%",
                    data: null,
                    targets: 4,
                    render: function (data) {
                        return (data['dc_id']);
                    }
                },
                {
                    title: "Unique ID",
                    width: "23%",
                    data: null,
                    targets: 5,
                    render: function (data) {
                        return (data['unique_id']);
                    }
                },
                {
                    title: "PO#",
                    width: "8%",
                    data: null,
                    visible:false,
                    targets: 6,
                    render: function (data) {
                        return (data['po']);
                    }
                },
                {
                    title: "Mfg Status",
                    width: "8%",
                    data: null,
                    visible:false,
                    targets: 7,
                    render: function (data) {
                        return (data['mfg_status']);
                    }
                },
                {
                    title: "Model",
                    width: "6%",
                    data: null,
                    targets: 8,
                    render: function (data) {
                        return (data['model']);
                    }
                },
                {
                    title: "Color",
                    width: "7%",
                    data: null,
                    visible:false,
                    targets: 9,
                    render: function (data) {
                        return (data['color']);
                    }
                },
                {
                    title: "Pre Prod Conf Date",
                    width: "7%",
                    data: null,
                    visible:false,
                    targets: 10,
                    render: function (data) {
                        return (data['planned_pre_prod']);
                    }
                },
                {
                    title: "Planned Pre-Prod Date",
                    width: "7%",
                    data: null,
                    targets: 11,
                    render: function (data) {
                        return (data['planned_post_prod']);
                    }
                },
                {
                    title: "Estimate Start Build Date",
                    width: "10%",
                    data: null,
                    targets: 12,
                    render: function (data) {
                        return (data['est_ship']);
                    }
                },
                {
                    title: "Estimate Shipping Date",
                    width: "8%",
                    data: null,
                    targets: 13,
                    render: function (data) {
                        return (data['req_ship']);
                    }
                },
                {
                    title: "",
                    width: "0%",
                    visible: false,
                    data: null,
                    targets: 14,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "",
                    width: "0%",
                    visible: false,
                    data: null,
                    targets: 15,
                    render: function (data) {
                        return (data['year']);
                    }
                },
                {
                    title: "",
                    width: "0%",
                    visible: false,
                    data: null,
                    targets: 16,
                    render: function (data) {
                        return (data['deposit_paid']);
                    }
                },
                {
                    title: "Port CutOff Date",
                    width: "8%",
                    data: null,
                    targets: 17,
                    render: function (data) {
                        return (data['cutoff_date']);
                    }
                },
                {
                    title: "Arrival Date",
                    width: "8%",
                    data: null,
                    targets: 18,
                    render: function (data) {
                        return (data['arrival_date']);
                    }
                },
                {
                    title: "From",
                    width: "8%",
                    data: null,
                    targets: 19,
                    render: function (data) {
                        return (data['loading_port']);
                    }
                },
                {
                    title: "To",
                    width: "8%",
                    data: null,
                    targets: 20,
                    render: function (data) {
                        return (data['discharge_port']);
                    }
                },

            ];

            $('#summary').DataTable({
                "order": [[1, "desc"]],
                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                destroy: true,
                autoWidth: false,
                columnDefs: schedule_column,
                createdRow: (row, data, dataIndex, cells) => {
                    if(data.mfg_status == "Drafted"){
                        row.style="display:none;";

                    }
                    if (data.status_color) {
                        //  $(cells[7]).css('background-color', data.status_color)
                        //  $(cells[7]).css('color', "white")

                        $(row).css('background-color', data.status_color)
                        $(row).css('color', "white")
                        $(row).find('td:eq(1) a').css('color', 'white');
                    }
                },
                deferRender: true,
                scrollX: true,
                data: response,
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
                            columns: [1,2,3,4,5,6,7,8,9,10,11,12,13],
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [1,2,3,4,5,6,7,8,9,10,11,12,13],
                        }
                    },
                ],
                initComplete: function (settings) {

                    $("div.toolbar")
                        .html('<span style="margin-left: 20px;"><input type="checkbox" id="delete_status_check" /> Only Deleted Orders</span> <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span>');
                },
            });

            $(document).on('click', "#delete_status_check", function () {

                if (!$(this).is(":checked")) {
                    location.reload();
                    console.log(1)
                } else {
                    var delete_status = 1;
                    fill_deleted_check(delete_status);
                }
            });

            function fill_deleted_check(delete_status) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                table = $('#summary').DataTable({

                    ajax: {
                        url: "{{ route('admindashboard.deletesearch') }}",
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
                    columnDefs: schedule_column,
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
                                columns: [1,2,3,4,5,6,7,8,9,10,11,12,13],
                            }
                        },
                        {
                            extend: 'excel',
                            exportOptions: {
                                columns: [1,2,3,4,5,6,7,8,9,10,11,12,13],
                            }
                        },
                    ],
                    initComplete: function (settings) {

                        $("div.toolbar")
                            .html('<span style="margin-left: 20px;"><input type="checkbox" checked  id="delete_status" /> Only Deleted Orders</span> <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span>');
                        //Add JQueryUI resizable functionality to each th in the ScrollHead table
                    },

                });
            }

            var table = $('#summary').DataTable();

            var data_user = $.map($('#filter_user').select2('data'), function (value, key) {
                if (value.id !== '') {
                    return value.id.trim();
                }
            });
            if (data_user.length === 0) {
                data_user = [""];
            }
            var val = data_user.join('|');
            table.column(2).search(val ? '^' + val + '$' : '', true, false).draw();

            //Sel1
            var data_sel = $.map($('#sel1').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_sel.length === 0) {
                data_sel = [""];
            }
            var val = data_sel.join('|');
            table.column(7).search(val ? '^' + val + '$' : '', true, false).draw();

            //Mfg
            var data_mfg = $.map($('#filter_mfg').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_mfg.length === 0) {
                data_mfg = [""];
            }
            var val = data_mfg.join('|');
            table.column(14).search(val ? '^' + val + '$' : '', true, false).draw();

            //Year
            var data_year = $.map($('#filter_year').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_year.length === 0) {
                data_year = [""];
            }
            var val = data_year.join('|');
            table.column(15).search(val ? '^' + val + '$' : '', true, false).draw();

            //Model
            var data_model = $.map($('#filter_model').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_model.length === 0) {
                data_model = [""];
            }
            var val = data_model.join('|');
            table.column(8).search(val ? '^' + val + '$' : '', true, false).draw();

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
                if (data.length === 0) {
                    data = [""];
                }
                var val = data.join('|');
                table.column(7).search(val ? '^' + val + '$' : '', true, false).draw();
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
                        return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                //search for the option(s) selected

                table.column(14).search(val ? val : '', true, false)
                    .draw();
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
                        return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                //search for the option(s) selected

                table.column(15).search(val ? val : '', true, false)
                    .draw();

            });

            $('#filter_model').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Model"
            }).on('change', function (e) {

                var data = $.map($(this).select2('data'), function (value, key) {
                    //return value.text.trim() ? $.fn.dataTable.util.escapeRegex(value.text)  : null;

                    if (value.text !== '') {
                        return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                //search for the option(s) selected

                table.column(8).search(val ? val : '', true, false)
                    .draw();

            });

        });

        //Payment For Edit
        $('#payments_for_edit').on('click', function () {
            //$('#sel1').prop('disabled', 'disabled');
            //$('#sel1').prop('disabled', false);
            //$('#filter_mfg').prop('disabled', 'disabled');
            //$('#filter_year').prop('disabled', 'disabled');
            /* var table = $('#editable').DataTable();
                     table.state.clear();  // 1a - Clear State
                     table.destroy();   // 1b - Destroy*/
            localStorage.removeItem("DataTables_editable_/admindashboard");
            localStorage.removeItem("DataTables_editable_/admindashboard/search");
            // $('#sel1').val(null).trigger("change");
            // $("#filter_user").val(null).trigger("change");
            // $('#filter_mfg').val(null).trigger("change");
            // $('#filter_year').val(null).trigger("change");
            // $('#filter_model').val(null).trigger("change");
            var tableId = 'summary', tables;
            $('#editable_wrapper').empty();
            $("input[name='hide_columns[]']").attr('disabled', 'true');

            $('#column_id').attr('checked', true)
            $('#column_dc').attr('checked', true)
            $('#column_invoice').attr('checked', false)
            $('#column_user').attr('checked', true)
            $('#column_mfg_status').attr('checked', false)
            $('#column_mfg').attr('checked', false)
            $('#column_year').attr('checked', false)
            $('#column_model').attr('checked', true)
            $('#column_color').attr('checked', true)
            $('#column_engine').attr('checked', false)
            $('#column_unique').attr('checked', true)
            $('#column_po').attr('checked', true)
            $('#column_eng_sn').attr('checked', false)
            $('#column_hull_sn').attr('checked', true)
            $('#column_trailer_sn').attr('checked', false)
            $('#column_modified').attr('checked', false)
            $('#column_req_ship').attr('checked', false)
            $('#column_planned_pre_prod').attr('checked', false)
            $('#column_planned_post_prod').attr('checked', false)
            $('#column_est_build_date').attr('checked', false)
            $('#column_total').attr('checked', true)
            $('#column_balance').attr('checked', true)
            $('#column_deposit_paid').attr('checked', true)
            $('#column_invoice_reference').attr('checked', true)
            $('#column_freight').attr('checked', false)
            $('#column_freight_service').attr('checked', false)
            $('#column_port_of_loading').attr('checked', false)
            $('#column_port_of_discharge').attr('checked', false)
            $('#column_vessel').attr('checked', false)
            $('#column_cut_off_date').attr('checked', false)
            $('#column_date_of_shipment').attr('checked', false)
            $('#column_date_of_arrival').attr('checked', false)
            $('#column_booking').attr('checked', false)
            // $('#column_mfg_no').attr('checked', false)
            $('#admin_layout').text('Payments')

            let payments_column = [
                { type: 'special', targets: [1,11,12,13] },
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
                    type: 'order-id',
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
                    title: "Hull SN",
                    width: "7%",
                    data: null,
                    targets: 3,
                    render: function (data) {
                        return (data['hull_id']);
                    }
                },
                {
                    title: "DC ID",
                    width: "5%",
                    data: null,
                    targets: 4,
                    render: function (data) {
                        return (data['dc_id']);
                    }
                },
                {
                    title: "MFG#",
                    width: "5%",
                    data: null,
                    targets: 5,
                    render: function (data) {
                        return (data['mfg_no']);
                    }
                },
                {
                    title: "Unique ID",
                    width: "15%",
                    data: null,
                    targets: 6,
                    render: function (data) {
                        return (data['unique_id']);
                    }
                },
                {
                    title: "PO#",
                    width: "10%",
                    data: null,
                    targets: 7,
                    render: function (data) {
                        return (data['po']);
                    }
                },
                {
                    title: "Mfg Status",
                    width: "8%",
                    data: null,
                    targets: 8,
                    render: function (data) {
                        return (data['mfg_status']);
                    }
                },
                {
                    title: "Invoice Ref#",
                    width: "8%",
                    data: null,
                    targets: 9,
                    render: function (data) {
                        return (data['invoice_reference']);
                    }
                },
                {
                    title: "Model",
                    width: "6%",
                    data: null,
                    targets: 10,
                    render: function (data) {
                        return (data['model']);
                    }
                },
                {
                    title: "Color",
                    width: "6%",
                    data: null,
                    targets: 11,
                    render: function (data) {
                        return (data['color']);
                    }
                },
                {
                    title: "Total",
                    width: "12%",
                    data: null,
                    targets: 12,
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
                    width: "12%",
                    data: null,
                    targets: 13,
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
                    width: "12%",
                    data: null,
                    targets: 14,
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
                    title: "Year",
                    width: "3%",
                    visible: false,
                    data: null,
                    targets: 15,
                    render: function (data) {
                        return (data['year']);
                    }
                },
                {
                    title: "Mfg",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 16,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 17,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },{
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 18,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 19,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 20,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 21,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 22,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },

            ];

            $('#summary').DataTable({
                "order": [[1, "desc"]],
                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                destroy: true,
                autoWidth: false,
                columnDefs: payments_column,
                createdRow: (row, data, dataIndex, cells) => {
                    if(data.mfg_status == "Drafted"){
                        row.style="display:none;";

                    }
                    if (data.status_color) {
                        // $(cells[7]).css('background-color', data.status_color)
                        //  $(cells[7]).css('color', "white")

                        $(row).css('background-color', data.status_color)
                        $(row).css('color', "white")
                        $(row).find('td:eq(1) a').css('color', 'white');
                    }
                },
                deferRender: true,
                scrollX: true,
                data: response,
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
                            columns: [1,2,3,4,5,6,7,8,9,10,11,12,13],
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [1,2,3,4,5,6,7,8,9,10,11,12,13],
                        }
                    },
                ],
                initComplete: function (settings) {

                    $("div.toolbar")
                        .html('<span style="margin-left: 20px;"><input type="checkbox" id="delete_status_check" /> Only Deleted Orders</span> <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span>');
                },
            });

            $(document).on('click', "#delete_status_check", function () {

                if (!$(this).is(":checked")) {
                    location.reload();
                    console.log(1)
                } else {
                    var delete_status = 1;
                    fill_deleted_check(delete_status);
                }
            });

            function fill_deleted_check(delete_status) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                table = $('#summary').DataTable({

                    ajax: {
                        url: "{{ route('admindashboard.deletesearch') }}",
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
                    columnDefs: payments_column,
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
                                columns: [1,2,3,4,5,6,7,8,9,10,11,12,13],
                            }
                        },
                        {
                            extend: 'excel',
                            exportOptions: {
                                columns: [1,2,3,4,5,6,7,8,9,10,11,12,13],
                            }
                        },
                    ],
                    initComplete: function (settings) {

                        $("div.toolbar")
                            .html('<span style="margin-left: 20px;"><input type="checkbox" checked  id="delete_status" /> Only Deleted Orders</span> <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span>');
                        //Add JQueryUI resizable functionality to each th in the ScrollHead table
                    },

                });

            }

            var table = $('#summary').DataTable();

            var data_user = $.map($('#filter_user').select2('data'), function (value, key) {
                if (value.id !== '') {
                    return value.id.trim();
                }
            });
            if (data_user.length === 0) {
                data_user = [""];
            }
            var val = data_user.join('|');
            table.column(2).search(val ? '^' + val + '$' : '', true, false).draw();

            //Mfg
            var data_sel = $.map($('#sel1').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_sel.length === 0) {
                data_sel = [""];
            }
            var val = data_sel.join('|');
            table.column(7).search(val ? '^' + val + '$' : '', true, false).draw();

            //Brand
            var data_mfg = $.map($('#filter_mfg').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_mfg.length === 0) {
                data_mfg = [""];
            }
            var val = data_mfg.join('|');
            table.column(16).search(val ? '^' + val + '$' : '', true, false).draw();

            //Year
            var data_year = $.map($('#filter_year').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_year.length === 0) {
                data_year = [""];
            }
            var val = data_year.join('|');
            table.column(15).search(val ? '^' + val + '$' : '', true, false).draw();

            //Model
            var data_model = $.map($('#filter_model').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_model.length === 0) {
                data_model = [""];
            }
            var val = data_model.join('|');
            table.column(10).search(val ? '^' + val + '$' : '', true, false).draw();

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
                if (data.length === 0) {
                    data = [""];
                }
                var val = data.join('|');
                table.column(8).search(val ? '^' + val + '$' : '', true, false).draw();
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
                        return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                //search for the option(s) selected

                table.column(16).search(val ? val : '', true, false)
                    .draw();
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
                        return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                //search for the option(s) selected

                table.column(15).search(val ? val : '', true, false)
                    .draw();

            });

            $('#filter_model').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Model"
            }).on('change', function (e) {

                var data = $.map($(this).select2('data'), function (value, key) {
                    //return value.text.trim() ? $.fn.dataTable.util.escapeRegex(value.text)  : null;

                    if (value.text !== '') {
                        return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                //search for the option(s) selected

                table.column(10).search(val ? val : '', true, false)
                    .draw();

            });
        });


        //Payment For Edit
        $('#market_place').on('click', function () {

            $('#sel1').prop('disabled', false);
            $('#filter_mfg').prop('disabled', false);
            $('#filter_year').prop('disabled', false);
            /*  var table = $('#editable').DataTable();
                      table.state.clear();  // 1a - Clear State
                      table.destroy();   // 1b - Destroy*/
            localStorage.removeItem("DataTables_editable_/admindashboard");
            localStorage.removeItem("DataTables_editable_/admindashboard/search");
            // $('#sel1').val(null).trigger("change");
            // $("#filter_user").val(null).trigger("change");
            // $('#filter_mfg').val(null).trigger("change");
            // $('#filter_year').val(null).trigger("change");
            // $('#filter_model').val(null).trigger("change");
            var tableId = 'summary', tables;
            $('#editable_wrapper').empty();

            $("input[name='hide_columns[]']").attr('disabled', 'true');

            $('#column_id').attr('checked', true)
            $('#column_dc').attr('checked', true)
            $('#column_invoice').attr('checked', false)
            $('#column_user').attr('checked', true)
            $('#column_mfg_status').attr('checked', true)
            $('#column_mfg').attr('checked', true)
            $('#column_year').attr('checked', true)
            $('#column_model').attr('checked', true)
            $('#column_color').attr('checked', true)
            $('#column_engine').attr('checked', false)
            $('#column_unique').attr('checked', true)
            $('#column_po').attr('checked', false)
            $('#column_eng_sn').attr('checked', false)
            $('#column_hull_sn').attr('checked', true)
            $('#column_trailer_sn').attr('checked', false)
            $('#column_modified').attr('checked', false)
            $('#column_req_ship').attr('checked', false)
            $('#column_planned_pre_prod').attr('checked', false)
            $('#column_planned_post_prod').attr('checked', false)
            $('#column_est_build_date').attr('checked', false)
            $('#column_total').attr('checked', false)
            $('#column_balance').attr('checked', false)
            $('#column_deposit_paid').attr('checked', false)
            $('#column_invoice_reference').attr('checked', false)
            $('#column_freight').attr('checked', false)
            $('#column_freight_service').attr('checked', false)
            $('#column_port_of_loading').attr('checked', false)
            $('#column_port_of_discharge').attr('checked', false)
            $('#column_vessel').attr('checked', false)
            $('#column_cut_off_date').attr('checked', false)
            $('#column_date_of_shipment').attr('checked', false)
            $('#column_date_of_arrival').attr('checked', false)
            $('#column_booking').attr('checked', false)
            $('#column_mfg_no').attr('checked', false)

            $('#admin_layout').text('Marketplace')

            let marketplace_column = [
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
                    type: 'order-id',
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
                    title: "Hull SN",
                    width: "7%",
                    data: null,
                    targets: 3,
                    render: function (data) {
                        return (data['hull_id']);
                    }
                },
                {
                    title: "DC ID",
                    width: "5%",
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
                    visible: false,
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
                    title: "Interested",
                    width: "10%",
                    visible: true,
                    data: null,
                    targets: 12,
                    render: function (data) {
                        return (data['interested']);
                    }
                },
                {
                    title: "Deposit",
                    width: "10%",
                    visible: false,
                    data: null,
                    targets: 13,
                    render: function (data) {
                        return (data['deposit_paid']);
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
                        return 1;
                    }
                },
                {
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 17,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 18,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 19,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },
                {
                    title: "",
                    width: "6%",
                    visible: false,
                    data: null,
                    targets: 20,
                    render: function (data) {
                        return (data['mfg']);
                    }
                },

            ];

            let summary = $('#summary').DataTable({
                //data: summary_column,
                "order": [[1, "desc"]],
                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                destroy: true,
                autoWidth: false,
                columnDefs: marketplace_column,
                createdRow: (row, data, dataIndex, cells) => {
                    if(data.mfg_status == "Drafted"){
                        row.style="display:none;";

                    }
                    if (data.status_color) {
                        //   $(cells[7]).css('background-color', data.status_color)
                        //   $(cells[7]).css('color', "white")

                        $(row).css('background-color', data.status_color)
                        $(row).css('color', "white")
                        $(row).find('td:eq(1) a').css('color', 'white');
                    }
                },
                /* fnRowCallback: function(nRow, aData, iDisplayIndex) {
                             if (aData.interested == 0) {

                                 $(nRow).hide();
                                /!* var val = aData.interested;
                                 table.column(6).search(val ? '^' + val + '$' : '', true, false).draw();
                                 $(nRow).hide().draw();*!/
                             }
                         },*/
                deferRender: true,
                scrollX: true,
                data: response,
                hidded_col: hidded_columns,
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
                            columns: [1,2,3,4,5,7,8,9,10,11,12],
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [1,2,3,4,5,7,8,9,10,11,12],
                        }
                    },
                ],
                initComplete: function (settings) {

                    $("div.toolbar")
                        .html('<span style="margin-left: 20px;"><input type="checkbox" id="delete_status_check" /> Only Deleted Orders</span> <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span>');
                },

            });

            var val = "1";
            summary.column(16).search(val ? '^' + val + '$' : '', true, false).draw();
            $(document).on('click', "#delete_status_check", function () {

                if (!$(this).is(":checked")) {
                    location.reload();
                    console.log(1)
                } else {
                    var delete_status = 1;
                    fill_deleted_check(delete_status);
                }
            });

            function fill_deleted_check(delete_status) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                table = $('#summary').DataTable({

                    ajax: {
                        url: "{{ route('admindashboard.deletesearch') }}",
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
                    columnDefs: marketplace_column,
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
                                columns: [1,2,3,4,5,7,8,9,10,11,12],
                            }
                        },
                        {
                            extend: 'excel',
                            exportOptions: {
                                columns: [1,2,3,4,5,7,8,9,10,11,12],
                            }
                        },
                    ],
                    initComplete: function (settings) {

                        $("div.toolbar")
                            .html('<span style="margin-left: 20px;"><input type="checkbox" checked  id="delete_status" /> Only Deleted Orders</span> <span style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span>');
                        //Add JQueryUI resizable functionality to each th in the ScrollHead table
                    },

                });

            }

            var table = $('#summary').DataTable();

            var data_user = $.map($('#filter_user').select2('data'), function (value, key) {
                if (value.id !== '') {
                    return value.id.trim();
                }
            });
            if (data_user.length === 0) {
                data_user = [""];
            }
            var val = data_user.join('|');
            table.column(2).search(val ? '^' + val + '$' : '', true, false).draw();

            //Mfg
            var data_sel = $.map($('#sel1').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_sel.length === 0) {
                data_sel = [""];
            }
            var val = data_sel.join('|');
            table.column(7).search(val ? '^' + val + '$' : '', true, false).draw();

            //Brand
            var data_mfg = $.map($('#filter_mfg').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_mfg.length === 0) {
                data_mfg = [""];
            }
            var val = data_mfg.join('|');
            table.column(9).search(val ? '^' + val + '$' : '', true, false).draw();

            //Year
            var data_year = $.map($('#filter_year').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_year.length === 0) {
                data_year = [""];
            }
            var val = data_year.join('|');
            table.column(8).search(val ? '^' + val + '$' : '', true, false).draw();

            //Model
            var data_model = $.map($('#filter_model').select2('data'), function (value, key) {
                if (value.text !== '') {
                    return $.fn.dataTable.util.escapeRegex(value.text.trim());
                }
            });
            if (data_model.length === 0) {
                data_model = [""];
            }
            var val = data_model.join('|');
            table.column(10).search(val ? '^' + val + '$' : '', true, false).draw();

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
                if (data.length === 0) {
                    data = [""];
                }
                var val = data.join('|');
                table.column(7).search(val ? '^' + val + '$' : '', true, false).draw();
            });

            $('#filter_user').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select User"
            }).on('change', function (e) {
                var data = $.map($(this).select2('data'), function (value, key) {
                    if (value.id !== '') {
                        return value.id.trim();
                    }
                });
                if (data.length === 0) {
                    data = [""];
                }
                var val = data.join('|');
                table.column(2).search(val ? val : '', true, false).draw();
            });


            $('#filter_mfg').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Brands"
            }).on('change', function (e) {

                var data = $.map($(this).select2('data'), function (value, key) {
                    //return value.text.trim() ? $.fn.dataTable.util.escapeRegex(value.text)  : null;

                    if (value.text !== '') {
                        return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                //search for the option(s) selected

                table.column(9).search(val ? val : '', true, false)
                    .draw();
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
                        return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                //search for the option(s) selected

                table.column(8).search(val ? val : '', true, false)
                    .draw();

            });

            $('#filter_model').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Model"
            }).on('change', function (e) {

                var data = $.map($(this).select2('data'), function (value, key) {
                    //return value.text.trim() ? $.fn.dataTable.util.escapeRegex(value.text)  : null;

                    if (value.text !== '') {
                        return value.text.trim();
                    }
                });

                //if no data selected use ""
                if (data.length === 0) {
                    data = [""];
                }

                //join array into string with regex or (|)
                var val = data.join('|');

                //search for the option(s) selected

                table.column(10).search(val ? val : '', true, false)
                    .draw();

            });
        });
        //$("#editable_filter").css('display', 'none');
        //$(".toolbar").css('display', 'none');
        //$("#editable_length").css('display', 'none');

        var pagelayout = "<?=@$_GET['layout']?>";

        if(pagelayout != "custom_layout" && pagelayout != "")
        {
            $('a#' + pagelayout).trigger('click'); // Works
        }
    });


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











{{--    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>--}}

{{--    <script src = "https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>--}}

{{--    <script>--}}
    {{--        $(document).ready(function () {--}}

        {{--            $('#editable').on("click", "i[id^='delorder_']", function (e) {--}}

            {{--                var bid = this.id;--}}

            {{--                var result = bid.split('_');--}}

            {{--                if (confirm("Are you sure?")) {--}}
                {{--                    $.ajax({--}}
                    {{--                        url: "{{url('Orders/OrderDelete')}}",--}}
                    {{--                        type: "POST",--}}
                    {{--                        data: {--}}
                        {{--                            data: bid,--}}
                        {{--                            _token: '{{csrf_token()}}',--}}
                        {{--                        },--}}
                    {{--                        dataType: 'json',--}}
                    {{--                        success: function (res) {--}}

                        {{--                            // alert(JSON.stringify(res))--}}
                            {{--                            console.log(res);--}}
                            {{--                            $('#ordertrans' + result[1]).remove();--}}
                            {{--                        }--}}
                            {{--                    });--}}

                        {{--                    //$("#transaction_details tr:eq(2)").remove();--}}

                            {{--                    e.preventDefault();--}}
                            {{--                }--}}
                            {{--            });--}}

                        {{--            $('#editable').DataTable({--}}
                            {{--                "order": [[11, "desc"]]--}}
                            {{--            });--}}

                        {{--        });--}}
                    {{--      /*  $(document).ready(function() {--}}
    {{--            // Setup - add a text input to each footer cell--}}
    {{--            $('#editable tfoot th').each( function () {--}}
    {{--                var title = $(this).text();--}}
    {{--                $(this).html( '<input  type="text" placeholder="Search '+title+'" />' );--}}
    {{--            } );--}}

    {{--            // DataTable--}}
    {{--            var table = $('#editable').DataTable({--}}
    {{--                initComplete: function () {--}}
    {{--                    // Apply the search--}}
    {{--                    this.api().columns().every( function () {--}}
    {{--                        var that = this;--}}
    {{--                        $( 'input', this.footer() ).on( 'keyup change clear', function () {--}}
    {{--                            if ( that.search() !== this.value ) {--}}
    {{--                                that.search( this.value ).draw();--}}
    {{--                            }--}}
    {{--                        } );--}}
    {{--                    } );--}}
    {{--                }--}}
    {{--            });--}}

    {{--        } );--}}
    {{--*/--}}
                    {{--    </script>--}}
<!-- Latest compiled and minified CSS -->
{{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://markcell.github.io/jquery-tabledit/assets/js/tabledit.min.js" defer></script>

<script type="text/javascript">
    $(document).ready(function(){

        $.ajaxSetup({
            headers:{
                'X-CSRF-Token' : $("input[name=_token]").val()
            }
        });

        $('#editable').Tabledit({
            url:'{{url('order/edit-orders')}}',
            dataType:"json",
            columns:{
            identifier:[0, 'order_id'],
                editable:[[1, 'dc_id'], [2, 'invoice'], [3, 'mfg_status', '{"Ordered":"Ordered", "Draft":"Draft","PreProduction":"PreProduction"}'],[9,"unique_id"],[12,'date']]
        },buttons: {
            edit: {
                class: 'btn btn-sm btn-default',
                    html: '<span class="glyphicon glyphicon-pencil"></span>',
                    action: 'edit'
            },
            delete: {
                class: 'btn btn-sm btn-default',
                    html: '<span class="glyphicon glyphicon-trash"></span>',
                    action: 'delete'
            },
            save: {
                class: 'btn btn-sm btn-success',
                    html: 'Save'
            },
            restore: {
                class: 'btn btn-sm btn-warning',
                    html: 'Restore',
                    action: 'restore'
            },
            confirm: {
                class: 'btn btn-sm btn-danger',
                    html: 'Confirm'
            }
        },

        //restoreButton:false,
        onSuccess:function(data, textStatus, jqXHR)
        {
            if(data.action == 'delete')
            {
                $('#'+data.id).remove();
            }
        },
        onDraw: function() {

            /*   $('table tr td:nth-child(12)').each(function() {
                         $(this).datepicker({
                             format: 'dd/mm/yyyy',
                             endDate: '+0d',
                             todayHighlight: true,
                             autoclose: true
                         });
                     });
 */
        }
    });

    });
</script>--}}


@endsection
