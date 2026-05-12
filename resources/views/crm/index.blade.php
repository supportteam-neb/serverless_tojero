@extends('layouts.app')
@section('title', 'Admin CRM')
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
                <div class="card-header" style="background: #232f3e !important;">Admin CRM
                    <span class="float-right">
                       <a
                            class="btn btn-primary green-btn" href="{{ route('prospect.create') }}">New Prospect</a>
                </span>
                </div>


                <div class="card-body">
                    @csrf
                    <div style="float: right;cursor: pointer;" id="additional">
                        <h6>
                            <span id="filtersCollapseIcon"> Additional Filters
                                    <i class="fa fa-minus"></i></span>
                        </h6>
                    </div>
                    <div class="table-responsive-xl table-responsive-lg table-responsive-md table-responsive-sm">

                        <div class="row" id="advance_filter">


                            <div class="col-md-2" style="display: inline;">
                                <div class="form-group">
                                    <label for="name"><strong>Dealer</strong></label>
                                    <select name="filter_user" id="filter_user" class="form-control" required multiple>
                                        @foreach ($dealers as $data)
                                            <option value="{{$data->id}}">
                                                {{$data->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="name"><strong>Boats</strong></label>
                                    <select name="filter_boat" id="filter_boat" class="form-control"
                                            multiple="multiple" required>
                                        <!--                                            <option value="">Select Brands</option>-->
                                        @foreach ($boats as  $boat)
                                            <option
                                                value="{{ explode(" ",$boat->name)[0] }}">{{ explode(" ",$boat->name)[0] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2" style="">
                                <div class="form-group">
                                    <label for="name"><strong>Models</strong></label>
                                    <select name="filter_models" id="filter_models" class="form-control"
                                            multiple="multiple" required>
                                        <!--                                            <option value="">Select Brands</option>-->
                                        @foreach ($models as  $boat)
                                            <option value="{{$boat}}">
                                                {{$boat}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-1" style="display: inline;">
                                <div class="form-group">
                                    <label for="name"><strong>Time Frame</strong></label>
                                    <select name="filter_timeframe" id="filter_timeframe" class="form-control"
                                            multiple="multiple" required>

                                        @foreach ($purchasetime as  $pt)
                                            <option value="{{$pt}}">
                                                {{$pt}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-1" style="display: inline;">
                                <div class="form-group">
                                    <label for="name"><strong>Demo'd</strong></label>
                                    <select name="filter_demo" id="filter_demo" class="form-control"
                                            multiple="multiple" required>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>

                                    </select>
                                </div>
                            </div>

                            <div class="col-md-1" style="display: inline;">
                                <div class="form-group">
                                    <label for="name"><strong>Prospect Status</strong></label>
                                    <select name="filter_tprospectstatus" id="filter_tprospectstatus"
                                            class="form-control"
                                            multiple="multiple" required>

                                        @foreach ($prospectstatus as  $pt)
                                            <option value="{{$pt}}">
                                                {{$pt}}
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

                                    {{--<button type="button" name="filter" id="filter" class="btn btn-info">Submit</button>--}}
                                    <button type="button" name="reset" id="reset" class="btn red-btn"
                                            style="background: #a44646 !important; border-color: #a44646 !important;">
                                        Reset
                                    </button>
                                </div>
                            </div>

                        </div>

                        <div id="hide_filter">
                            <div class="row">

                                <div class="col-md-4"
                                     style="display: inline;height: 70px;line-height: 96px;text-align: center;">
                                </div>
                                <div class="col-md-3"
                                     style="display: inline;height: 70px;line-height: 96px;text-align: center;">
                                    <div class="form-group">
                                        <div class="search-panel">
                                            <p><input type="hidden" id="price_range"
                                                      value="{{$filterprices[0]->fromprice}},{{$filterprices[0]->toprice}}">
                                            </p>


                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2" style="display: inline;">

                                    <div class="form-group">

                                        <button onclick="filterProducts()" class="btn btn-outline-primary green-btn" style="border: 1px solid #46a546 !important">
                                            Filter
                                        </button>
                                    </div>
                                </div>


                            </div>
                        </div>

                        <?php $checked = explode(",", $hidden_column); ?>
                        <div id="alert_box2" class="alert alert-danger alert-dismissible fade show" role="alert" style="display: none"></div>
                        <div id="lay_column">
                            <div class="row">
                                <div class="col-lg-12" style="margin-left: 45px;">
                                    <div class="button-group">
                                        <button type="button" class="btn btn-default btn-sm dropdown-toggle columns-main"
                                                data-toggle="dropdown" style="color: #ffffff !important; background: #232f3e !important;"><span
                                                class="glyphicon glyphicon-cog"></span> <span
                                                class="caret">Columns</span></button>
                                        <ul class="dropdown-menu" id="columns" style="columns: auto 6">


                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='1' {{ is_array($checked) && in_array('1',$checked) ? '' : 'checked' }}>&nbsp;
                                                Name
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='2' {{ is_array($checked) && in_array('2',$checked) ? '' : 'checked' }}>&nbsp;
                                                Phone Number
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='3' {{ is_array($checked) && in_array('3',$checked) ? '' : 'checked' }}>&nbsp;
                                                Email
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]' value='4' {{ is_array($checked) && in_array('4',$checked) ? '' : 'checked' }}>&nbsp;
                                                Location (Town)
                                            </li>

                                            <li><input type="checkbox" name='hide_columns[]' value='5' {{ is_array($checked) && in_array('5',$checked) ? '' : 'checked' }}>&nbsp;
                                                State
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]' value='6' {{ is_array($checked) && in_array('6',$checked) ? '' : 'checked' }}>&nbsp;
                                                Postal code
                                            </li>

                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='7' {{ is_array($checked) && in_array('7',$checked) ? '' : 'checked' }}>&nbsp;
                                                Kids
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='8' {{ is_array($checked) && in_array('8',$checked) ? '' : 'checked' }}>&nbsp;
                                               Animals
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='9' {{ is_array($checked) && in_array('9',$checked) ? '' : 'checked' }}>&nbsp;
                                                Holiday Location
                                            </li>

                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='10' {{ is_array($checked) && in_array('10',$checked) ? '' : 'checked' }}>&nbsp;
                                                Business name
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='11' {{ is_array($checked) && in_array('11',$checked) ? '' : 'checked' }}>&nbsp;
                                                Brand
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='12' {{ is_array($checked) && in_array('12',$checked) ? '' : 'checked' }}>&nbsp;
                                                Model
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='13' {{ is_array($checked) && in_array('13',$checked) ? '' : 'checked' }}>&nbsp;
                                                Size(ft)
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='14' {{ is_array($checked) && in_array('14',$checked) ? '' : 'checked' }}>&nbsp;
                                                Engine Preference
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='15' {{ is_array($checked) && in_array('15',$checked) ? '' : 'checked' }}>&nbsp;
                                                Colour
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='16' {{ is_array($checked) && in_array('16',$checked) ? '' : 'checked' }}>&nbsp;
                                                Use
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='17' {{ is_array($checked) && in_array('17',$checked) ? '' : 'checked' }}>&nbsp;
                                                Non Negotiables
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='18' {{ is_array($checked) && in_array('18',$checked) ? '' : 'checked' }}>&nbsp;
                                                Budget Range Start
                                            </li>

                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='19' {{ is_array($checked) && in_array('19',$checked) ? '' : 'checked' }}>&nbsp;
                                                Budget Range End
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='20' {{ is_array($checked) && in_array('20',$checked) ? '' : 'checked' }}>&nbsp;
                                                Purchase time frame
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='21' {{ is_array($checked) && in_array('21',$checked) ? '' : 'checked' }}>&nbsp;
                                                Current Boat
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='22' {{ is_array($checked) && in_array('22',$checked) ? '' : 'checked' }}>&nbsp;
                                                Previously Owned boat
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='23' {{ is_array($checked) && in_array('23',$checked) ? '' : 'checked' }}>&nbsp;
                                                Boating History
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='24' {{ is_array($checked) && in_array('24',$checked) ? '' : 'checked' }}>&nbsp;
                                                Demo
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='25' {{ is_array($checked) && in_array('25',$checked) ? '' : 'checked' }}>&nbsp;
                                                Prospect Status
                                            </li>





                                            <input type="button" id="but_showhide" value='Save'>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <table id="editable" class="bordered" width="100%">
                        </table>


                    </div>


                </div>
            </div>

            @push('style')

                <link rel="stylesheet" type="text/css"
                      href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>
                <!--                <link rel="stylesheet" type="text/css"
                                      href="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.css"/>-->

                <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
                <style type="text/css">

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

                <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
                <script src="{{ \Illuminate\Support\Facades\URL::asset('js/jquery.dataTables.colResize.js') }}"></script>
                <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
                <script src="{{ \Illuminate\Support\Facades\URL::asset('js/range.js') }}"></script>

                    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
                    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
                <script type="text/javascript">



                    $(function(){
                        $('#price_range').jRange({
                            from: {{$filterprices[0]->fromprice == "" ? 0 : $filterprices[0]->fromprice}},
                            to: {{$filterprices[0]->toprice == "" ? 0 : $filterprices[0]->toprice}},
                            step: 50,
                            format: '$%s ',
                            width: 400,
                            showLabels: true,
                            isRange : true
                        });
                    });



                    function filterProducts() {




                        var table = $('#editable').DataTable();
                        $.fn.dataTable.ext.search.push(
                            function( settings, data, dataIndex ) {

                                var price_from = parseFloat(data[18]) || 0;
                                var price_to = parseFloat(data[19]) || 0;


                                var price_range = $('#price_range').val();


                                const myArray = price_range.split(",");
                                var min = myArray[0];
                                var max = myArray[1];

                                //  return (price_from >= parseFloat(min));
                                if (price_from >= min && price_to <= max) {
                                    return true;
                                }

                                //  return (data[price_from] <= max);
                            }
                        );

                        table.draw();

                        // table.column( price_from ).( 'asc' ).draw();


                    }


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

                        $('#filter_models').select2({
                            multiple: true,
                            closeOnSelect: false,
                            placeholder: "Select Model",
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
                            console.log(data);
                            table.column(21).search(val ? "(^|,)" + val + "(,|$)" : '', true, false).draw();

                        });

                        $('#filter_boat').select2({
                            multiple: true,
                            closeOnSelect: false,
                            placeholder: "Select Brand",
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
                            console.log(data);
                            table.column(12).search(val ? "(^|,)" + val + "(,|$)" : '', true, false).draw();

                        });

                        $('#filter_notes').keypress(function(e) {
                            if ( e.keyCode == 13 ) {  // detect the enter key
                                var val = $('#filter_notes').val();
                                table.column(27).search(val).draw();
                            }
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
                            console.log(data);
                            table.column(20).search(val ? '^' + val + '$' : '', true, false).draw();

                        });

                        $('#filter_demo').select2({
                            multiple: true,
                            closeOnSelect: false,
                            placeholder: "Select Demo'd",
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
                            console.log(data);
                            table.column(25).search(val ? '^' + val + '$' : '', true, false).draw();

                        });

                        $('#filter_tprospectstatus').select2({
                            multiple: true,
                            closeOnSelect: false,
                            placeholder: "Select Prospect Status",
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
                            console.log(data);
                            table.column(26).search(val ? '^' + val + '$' : '', true, false).draw();

                        });

                        $('#filter_user').select2({
                            multiple: true,
                            closeOnSelect: false,
                            placeholder: "Select Dealer",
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
                            table.column(27).search(val ? '^' + val + '$' : '', true, false).draw();
                        })

                        $('#editable').on("click", "i[id^='delorder_']", function (e) {

                            var bid = this.id;

                            var result = bid.split('_');

                            if (confirm("Are you sure you want to Delete Customer ID: " + result[1] + '?')) {
                                $.ajax({
                                    url: '/Prospect/CustomerDelete',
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
                            url: "{{ route('prospect.customsearch') }}",
                            async: false,
                            success: function (text) {
                                response = text.data;
                                console.log(response)

                            }
                        });


                        var hidded_columns = <?php echo json_encode(explode(",", $hidden_column)); ?>;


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
                                title: "#",
                                width: "10%",
                                data: null,
                                targets: 1,
                                sortable: true,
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
                                    return (data['firstname']);
                                }
                            },
                            {
                                title: "Phone Number",
                                width: "20%",
                                data: null,
                                targets: 3,
                                render: function (data) {
                                    return (data['cellphone']);
                                }
                            },
                            {
                                title: "Email",
                                width: "20%",
                                data: null,
                                targets: 4,
                                render: function (data) {
                                    return (data['email']);
                                }
                            },
                            {
                                title: "Location (Town)",
                                width: "20%",
                                data: null,
                                targets: 5,
                                sortable: false,
                                render: function (data) {
                                    return (data['city']);
                                }
                            },
                            {
                                title: "State",
                                width: "20%",
                                data: null,
                                targets: 6,
                                render: function (data) {
                                    return (data['state']);
                                }
                            },
                            {
                                title: "Postal Code",
                                width: "20%",
                                data: null,
                                targets: 7,
                                render: function (data) {
                                    return (data['zip']);
                                }
                            },

                            {
                                title: "Kids",
                                width: "20%",
                                data: null,
                                targets: 8,
                                render: function (data) {
                                    return (data['kids']);
                                }
                            },
                            {
                                title: "Animals",
                                width: "20%",
                                data: null,
                                targets: 9,
                                render: function (data) {
                                    return (data['animals']);
                                }
                            },
                            {
                                title: "Holiday Location",
                                width: "20%",
                                data: null,
                                targets: 10,
                                render: function (data) {
                                    return (data['holiday_location']);
                                }
                            },
                            {
                                title: "Business name and information (website ect)",
                                width: "20%",
                                data: null,
                                targets: 11,
                                render: function (data) {
                                    return (data['companyname']);
                                }
                            },

                            {
                                title: "Brand",
                                width: "20%",
                                data: null,
                                targets: 12,
                                render: function (data) {
                                    return (data['brand_name']);
                                }
                            },
                            {
                                title: "Model",
                                width: "20%",
                                data: null,
                                targets: 13,
                                render: function (data) {
                                    return (data['model_name']);
                                }
                            },
                            {
                                title: "Size(ft)",
                                width: "20%",
                                data: null,
                                targets: 14,
                                render: function (data) {
                                    return (data['size']);
                                }
                            },
                            {
                                title: "Engine Preference",
                                width: "20%",
                                data: null,
                                targets: 15,
                                render: function (data) {
                                    return (data['engine_preference']);
                                }
                            },
                            {
                                title: "Colour",
                                width: "20%",
                                data: null,
                                targets: 16,
                                render: function (data) {
                                    return (data['colour']);
                                }
                            },
                            {
                                title: "Use",
                                width: "20%",
                                data: null,
                                targets: 17,
                                render: function (data) {
                                    return (data['use']);
                                }
                            },
                            {
                                title: "Non Negotiables",
                                width: "20%",
                                data: null,
                                targets: 18,
                                render: function (data) {
                                    return (data['non_negotiable']);
                                }
                            },
                            {
                                title: "Budget Range Start",
                                width: "20%",
                                data: null,
                                targets: 19,
                                render: function (data) {
                                    return (data['price_from']);
                                }
                            },
                            {
                                title: "Budget Range End",
                                width: "20%",
                                data: null,
                                targets: 20,
                                render: function (data) {
                                    return (data['price_to']);
                                }
                            },
                            {
                                title: "Purchase time frame",
                                width: "20%",
                                data: null,
                                targets: 21,
                                render: function (data) {
                                    if(data['purchase_time'] != 'NULL') {
                                        return (data['purchase_time']);
                                    }else {
                                        return '';
                                    }
                                    }
                            },
                            {
                                title: "Current Boat",
                                width: "20%",
                                data: null,
                                targets: 22,
                                render: function (data) {
                                    return (data['current_boat']);
                                }
                            },
                            {
                                title: "Previously Owned boat",
                                width: "20%",
                                data: null,
                                targets: 23,
                                render: function (data) {
                                    return (data['previous_owned_boat']);
                                }
                            },
                            {
                                title: "Boating History",
                                width: "20%",
                                data: null,
                                targets: 24,
                                render: function (data) {
                                    return (data['boating_history']);
                                }
                            },
                            {
                                title: "Demo",
                                width: "20%",
                                data: null,
                                targets: 25,
                                render: function (data) {
                                    return (data['demo']);
                                }
                            },
                            {
                                title: "Prospect Status",
                                width: "20%",
                                data: null,
                                targets: 26,
                                render: function (data) {
                                    return (data['prospect_status']);
                                }
                            },
                            {
                                title: "Dealer",
                                width: "20%",
                                data: null,
                                targets: 27,
                                render: function (data) {
                                    return (data['dealer_name']);
                                }
                            },
                            {
                                title: "CRM Notes",
                                width: "10%",
                                visible: false,
                                data: null,
                                targets: 28,
                                render: function (data) {
                                    return (data['crm_notes']);
                                }
                            },


                        ];


                        $.each(hidded_columns, function (key, val) {
                            columnDefs[val].visible = false;
                        });


                        var tableId = 'editable', table;





                        <?php if ($columnwidth) { ?>
                        let stateStorageName = "/customer/colResizeStateCRM";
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
                                    let stateStorageName = "/customer/colResizeStateCRM";
                                    localStorage.setItem(stateStorageName, JSON.stringify(data));

                                    let length = stateStorageName.length;
                                    $.ajax({
                                        url: '/set-width-of-column/' + length,
                                        type: 'POST',
                                        data: {
                                            userwidth: data,
                                            type: "crm",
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

                                    let stateStorageName = "/customer/colResizeStateCRM",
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
                            dom: 'l<"toolbar">frtipB',
                            "bProcessing": true,
                            "bAutoWidth": false,
                            "responsive": true,
                            buttons: [
                                {
                                    extend: 'csv',
                                    exportOptions: {

                                        columns: [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25],
                                    }
                                },
                                {
                                    extend: 'excel',
                                    exportOptions: {
                                        columns: [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25],
                                    }
                                },
                            ],

                            initComplete: function (settings) {


                                $("div.toolbar")
                                    .html('<span style="margin-left: 20px;"><input type="checkbox"  id="delete_status_check" /> Only Deleted</span>');

                                //Add JQueryUI resizable functionality to each th in the ScrollHead table

                                let stateStorageName = "/customer/colResizeStateCRM",
                                    data = localStorage.getItem(stateStorageName);
                                var datanew = JSON.parse(data);


                                var i = 0;
                                columnDefs.forEach(function (columnDef) {

                                    // If there is, set the width of this columnDef in px

                                    columnDef.width = datanew[i] + 'px !important';


                                    i = i + 1;

                                });

                                /* $('#' + tableId + '_wrapper .dataTables_scrollHead thead th').resizable({

                                     handles: "e",

                                     alsoResize: '#' + tableId + '_wrapper .dataTables_scrollHead table', //Not essential but makes the resizing smoother

                                     stop: function () {

                                         saveColumnSettings();

                                         loadDataTable();
                                     }
                                 });*/
                            },
                        });

                        $(document).on('click', "#delete_status_check", function () {

                            if (!$(this).is(":checked")) {
                                location.reload();
                            } else {
                                var delete_status = 1;
                                delete_status_check(delete_status);

                            }
                        });

                        function delete_status_check(delete_status) {


                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });


                            table = $('#editable').DataTable({

                                ajax: {
                                    url: "{{ route('crm.deletesearch') }}",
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

                                            columns: [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25],
                                        }
                                    },
                                    {
                                        extend: 'excel',
                                        exportOptions: {
                                            columns: [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25],
                                        }
                                    },
                                ],
                                initComplete: function (settings) {

                                    $("div.toolbar")
                                        .html('<span style="margin-left: 20px;"><input type="checkbox" checked  id="delete_status_check" /> Only Deleted</span>');

                                },

                            });

                        }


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
                                    type: "crm",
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
                                    type: "crm",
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
                                    type: "crm",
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

                            var filter_user = $('#filter_user').val();


                            if (filter_user != '') {
                                // $('#editable').DataTable().destroy();
                                fill_datatable(filter_user);

                            } else {
                                alert('Select One option');
                            }
                        });

                        $('#reset').click(function () {
                            $('#filter_user').val('');
                            $('#filter_country').val('');
                            $('#filter_type').val('');
                            $('#filter_status').val('');
                            $('#filter_boattype').val('');
                            $('#editable').DataTable().destroy();
                            location.reload(true);
                            //   fill_datatable();
                        });

                        function fill_datatable(filter_user = '') {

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
                                    url: "{{ route('prospect.filtersearch') }}",
                                    method: 'POST',
                                    data: function (d) {
                                        // d.email = $('.searchEmail').val(),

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
                                        let stateStorageName = "/customer/colResizeStateCRM";
                                        localStorage.setItem(stateStorageName, JSON.stringify(data));

                                        let length = stateStorageName.length;
                                        $.ajax({
                                            url: '/set-width-of-column/' + length,
                                            type: 'POST',
                                            data: {
                                                userwidth: data,
                                                type: "crm",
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

                                        let stateStorageName = "/customer/colResizeStateCRM",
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


                                    //Add JQueryUI resizable functionality to each th in the ScrollHead table

                                    /* $('#' + tableId + '_wrapper .dataTables_scrollHead thead th').resizable({

                                         handles: "e",

                                         alsoResize: '#' + tableId + '_wrapper .dataTables_scrollHead table', //Not essential but makes the resizing smoother

                                         stop: function () {

                                             saveColumnSettings();

                                             fill_datatable(filter_mfgstatus = '', filter_mfg = '', filter_year = '', filter_model = '', filter_user = '');

                                         }
                                     });*/
                                },

                            });

                            /* var userColumnDef;


                             var userColumnDefs = JSON.parse(localStorage.getItem(tableId)) || [];


                             if (userColumnDefs.length === 0) return;

                             columnDefs.forEach(function (columnDef) {

                                 // Check if there is a width specified for this column
                                 var userColumnDef = userColumnDefs.find(function (column) {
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
                    function restore(lead_id) {
                        $.ajax({
                            url: "{{url('/crm/restore-prospects')}}",
                            type: "POST",
                            data: {
                                lead_id: lead_id,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                if(res == 1) {
                                    $('#alert_box2').show().text('Max Prospect Count Exceeded.').delay(5000).fadeOut();
                                }else {
                                    $('#alert_box').show().text('Prospect ' + lead_id + ' Restored Successfully').delay(5000).fadeOut();
                                    $('#ordertrans' + lead_id).remove();
                                }
                            }
                        });
                    }
                </script>
    @endpush

@endsection
