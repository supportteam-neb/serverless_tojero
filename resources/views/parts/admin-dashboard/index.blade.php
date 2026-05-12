@extends('layouts.app')
@section('title', 'Admin '.($orgsettings->part ?? 'Part').' Dashboard')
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
                <div class="card-header">Admin {{ $orgsettings->part ?? 'Part' }} Dashboard
                    <span class="float-right">

                            <a class="btn green-btn" href="{{ route('part-admin-dashboard.create') }}">New {{ $orgsettings->part ?? 'Parts' }} Order</a>

                    </span>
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
                        <div class="row" id="advance_filter">

                            <div class='col-sm-12 row'>

                                <div class="col-md-2" style="display: inline;">
                                    <div class="form-group">
                                        <label for="name"><strong>User</strong></label>
                                        <select name="filter_user" id="filter_user" class="form-control" required
                                                multiple>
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
                                        <label for="name"><strong>Status</strong></label>
                                        {{-- {!! Form::text('mfg_status', null, array('placeholder' => 'DC ID','class' => 'form-control', 'id' => 'mfg_status')) !!}--}}

                                        <select name="mfg_status[]"
                                                class="form-control"
                                                id="sel1"
                                                multiple>

                                            @foreach($partsStatuses as $label)
                                                <option value="{{ $label }}">
                                                    {{ $label }}
                                                </option>
                                            @endforeach

                                        </select>

                                    </div>
                                </div>
                                <div class="col-md-2" style="display: inline;">
                                    <div class="form-group">
                                        <label for="name"><strong>Manufacturer</strong></label>
                                        <select name="filter_mfg" id="filter_mfg" class="form-control" required
                                                multiple>
                                            @foreach ($manufacturer as $key => $boat)
                                                <option value="{{$boat->name}}">
                                                    {{$boat->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name"><strong>Notes/Tracking ID</strong></label><br/>
                                        <input type="text" id="filter_notes" name="filter_notes" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name"><strong>Parts Search</strong></label><br/>
                                        <input type="text" id="filter_parts" name="filter_parts" class="form-control">
                                    </div>
                                </div>
                                <!--                                <div class="col-md-2" style="display: inline;">
                                    <div class="form-group">
                                        <label for="name"><strong>Req Shipping Carrier</strong></label>
                                        <select name="req_ship" class="form-control" id="req_ship">

                                            <option value="">Select Req Shipping Carrier
                                            </option>
                                            @foreach ($carriers as $data)
                                    <option value="{{$data->carrier}}">
                                                    {{$data->carrier}}
                                    </option>

                                @endforeach
                                </select>
                            </div>
                        </div>-->

                                <div class="col-md-1" style="display: inline;height: 96px;line-height: 96px">

                                    <div class="form-group">

                                        {{--                                        <button type="button" name="filter" id="filter" class="btn btn-info">Filter--}}
                                        {{--                                        </button>--}}

                                        <button type="button" name="reset" id="reset" class="btn red-btn"
                                                style="background: #a44646 !important; border-color: #a44646 !important;">
                                            Reset
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div id="lay_column">


                                <?php $checked = explode(",", $hidden_column);

                                ?>
                            <div class="row">
                                <div class="col-lg-12" style="margin-left: 45px;">
                                    <div class="button-group">
                                        <button type="button"
                                                class="btn btn-default btn-sm dropdown-toggle columns-main"
                                                data-toggle="dropdown"
                                                style="color: #ffffff !important; background: #232f3e !important;"><span
                                                class="glyphicon glyphicon-cog"></span> <span
                                                class="caret">Columns</span></button>


                                        <ul class="dropdown-menu" id="columns" style="columns: auto 6">
                                            <li><input type="checkbox" name='hide_columns[]' value='1' checked disabled>&nbsp;DC
                                                Order ID
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]' value='2' checked disabled>&nbsp;User
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='3' {{ is_array($checked) && in_array('3',$checked) ? '' : 'checked' }}>&nbsp;
                                                Mfg's Order
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='4' {{ is_array($checked) && in_array('4',$checked) ? '' : 'checked' }}>&nbsp;
                                                Status
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='5' {{ is_array($checked) && in_array('5',$checked) ? '' : 'checked' }}>&nbsp;
                                                Dealer's Order
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='6' {{ is_array($checked) && in_array('6',$checked) ? '' : 'checked' }}>&nbsp;
                                                Dlr Order #
                                            </li>

                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='7' {{ is_array($checked) && in_array('7',$checked) ? '' : 'checked' }}>&nbsp;
                                                Mfg
                                            </li>

                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='8' {{ is_array($checked) && in_array('8',$checked) ? '' : 'checked' }}>&nbsp;
                                                Description
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='9' {{ is_array($checked) && in_array('9',$checked) ? '' : 'checked' }}>&nbsp;
                                                Year
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='10' {{ is_array($checked) && in_array('10',$checked) ? '' : 'checked' }}>&nbsp;
                                                Model
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='11' {{ is_array($checked) && in_array('11',$checked) ? '' : 'checked' }}>&nbsp;
                                                Product
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='12' {{ is_array($checked) && in_array('12',$checked) ? '' : 'checked' }}>&nbsp;
                                                Unique ID
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='13' {{ is_array($checked) && in_array('13',$checked) ? '' : 'checked' }}>&nbsp;
                                                OEM Unique ID
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='14' {{ is_array($checked) && in_array('14',$checked) ? '' : 'checked' }}>&nbsp;
                                                Total
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='15' {{ is_array($checked) && in_array('15',$checked) ? '' : 'checked' }}>&nbsp;
                                                Balance
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='16' {{ is_array($checked) && in_array('16',$checked) ? '' : 'checked' }}>&nbsp;
                                                First Submitted
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='17' {{ is_array($checked) && in_array('17',$checked) ? '' : 'checked' }}>&nbsp;
                                                Last Submitted
                                            </li>

                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='18' {{ is_array($checked) && in_array('18',$checked) ? '' : 'checked' }}>&nbsp;
                                                Req Ship Method
                                            </li>


                                            <input type="button" id="but_showhide" value='Save'>
                                        </ul>
                                    </div>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-default btn-sm dropdown-toggle columns-main"
                                                style="color: #ffffff !important; background: #232f3e !important;"
                                                id="reset_size">
                                            <span class="caret">Reset width</span>
                                        </button>
                                    </div>

                                </div>

                            </div>
                        </div>
                        <table id="parts" class="bordered" width="100%"></table>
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

        <!--        <link rel="stylesheet" type="text/css"
              href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>-->
        <!--        <link href='https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css' rel='stylesheet' type='text/css'>-->
        <link href='https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css' rel='stylesheet'
              type='text/css'>

<style>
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
    #closecancel {
        left: 250px !important;
    }
    .popup .content {
        max-height: 30%;
        /*overflow: auto;*/
        color: white;
        text-decoration-color: red;
    }
    @media  screen and (max-width: 700px) {
        .popup {
            width: 100%;
        }
    }
    @media  screen and (max-width: 450px) {
        #closecancel {
            left: 178px !important;
        }
        .popup .close {
            left: 100px;
        }
    }
</style>
        <!--        <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>-->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
    @endpush

    @push('scripts')

        {{--   <script src="http://code.jquery.com/jquery-1.11.3.min.js" defer></script>
           <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>--}}

        <!--        <script type="text/javascript"
                src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
                defer></script>-->
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>

        <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>

        <!--        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">-->
        <!--        <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>-->
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/jquery.dataTables.colResize.js') }}"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script type="text/javascript">
            $(document).ready(function () {


                $('#reset_size').on('click', function () {
                    if (confirm('Are you sure you want to reset all Width preferences?')) {
                        $.ajax({
                            url: '/reset-column-width',
                            method: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                type: 'partsadmindashboard' // adjust dynamically if needed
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

                $('#filtersCollapseIcon').on('click', function () {
                    $("i", this).toggleClass("fa-plus");
                });


                $('#additional').on('click', function () {
                    $('#advance_filter').toggle();
                    $('#lay_column').toggle();
                    $('#parts_filter').toggle();
                    $('#parts_length').toggle();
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
                    url: "{{ route('part-admin-dashboard.customsearch') }}",
                    async: false,
                    beforeSend: function () {

                        $('#loading-overlay').fadeIn();
                    },
                    complete: function () {

                    },
                    success: function (text) {
                        response = text.data;

                    }
                });

                $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {

                    const userFilter = $('#filter_user').val() || [];
                    const mfgStatus = $('#sel1').val() || [];
                    const mfgFilter = $('#filter_mfg').val() || [];

                    const notesVal = ($('#filter_notes').val() || '').toLowerCase();
                    const filterparts = ($('#filter_parts').val() || '').toLowerCase();

                    const user = (data[21] || '').toString().trim(); // parents column
                    const mfg = data[7];
                    const status = data[4];
                    const notes = data[19] || '';
                    const filterpa = data[20] || '';

                    const parentEmails = (data[21] || '').split(',').map(e => e.trim()).filter(Boolean);



                    return (
                        (userFilter.length === 0 || userFilter.some(u => parentEmails.includes(u))) &&
                        (mfgStatus.length === 0 || mfgStatus.includes(status)) &&
                        (mfgFilter.length === 0 || mfgFilter.includes(mfg)) &&
                        (!notesVal || notes.toLowerCase().includes(notesVal)) &&
                        (!filterparts || filterpa.toLowerCase().includes(filterparts))
                    );
                });

                $.fn.dataTable.ext.search.push(function (settings, data, dataIndex, rowData) {
                    const showDraft = $('#show_drafted').is(':checked');
                    const showDeleted = $('#delete_status').is(':checked');
                    const showConverted = $('#show_converted').is(':checked');

                    // Safe fallback: use rowData for object data source; otherwise fallback to column index.
                    const mfg_status = rowData?.mfg_status ?? data[4]; // assuming column 4 = status
                    const delete_status = rowData?.delete_status ?? data[22]; // assuming column 22 = delete status
                    const converted = rowData?.converted ?? data[23]; // assuming column 23 = converted

                    const isDraft = mfg_status === "Drafted";
                    const isDeleted = delete_status == 1;
                    const isConverted = converted == 1;

                    // Deleted filter logic
                    if (showDeleted && !isDeleted) return false;
                    if (!showDeleted && isDeleted) return false;

                    // Draft filter logic
                    if (!showDraft && isDraft) return false;

                    // Converted filter logic
                    if (showConverted && !isConverted) return false;
                    if (!showConverted && isConverted) return false;

                    return true;
                });


                //console.log(response);
                var hidded_columns = <?php echo json_encode(explode(",", $hidden_column)); ?>;
                //   var hiddenColumns = {!! json_encode($hidden_column ?? []) !!}.map(Number);
                //  var protectedColumns = [0, 1, 2, 4]; // can't be hidden
                jQuery.extend(jQuery.fn.dataTableExt.oSort, {
                    "special-pre": function (a) {

                        a = +(a.replace(/\D+/g, ""));

                        return parseFloat(a);
                    },
                    "special-asc": function (a, b) {
                        a = +(a.replace(/\D+/g, ""));
                        b = +(b.replace(/\D+/g, ""));

                        return ((a < b) ? -1 : ((a > b) ? 1 : 0));
                    },
                    "special-desc": function (a, b) {
                        a = +(a.replace(/\D+/g, ""));
                        b = +(b.replace(/\D+/g, ""));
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
                        title: "User",
                        width: "20%",
                        data: null,
                        targets: 2,
                        render: function (data) {
                            return (data['email']);
                        }
                    },
                    {
                        title: "Mfg Order #",
                        width: "20%",
                        data: null,
                        targets: 3,
                        render: function (data) {
                            return (data['mfg_order']);
                        }
                    },
                    {
                        title: "Status",
                        width: "20%",
                        data: null,
                        targets: 4,
                        render: function (data) {
                            return (data['mfg_status']);
                        }
                    },
                    {
                        title: "DC Order",
                        width: "20%",
                        data: null,
                        targets: 5,
                        render: function (data) {
                            return (data['dc_order']);
                        }
                    },
                    {
                        title: "Dlr Order #",
                        width: "20%",
                        data: null,
                        targets: 6,
                        render: function (data) {
                            return (data['dir_order']);
                        }
                    },
                    {
                        title: "Mfg",
                        width: "20%",
                        data: null,
                        targets: 7,
                        render: function (data) {
                            return (data['manufacturer_name']);
                        }
                    },
                    {
                        title: "Description",
                        width: "20%",
                        data: null,
                        targets: 8,
                        render: function (data) {
                            return (data['description']);
                        }
                    },
                    {
                        title: "Year",
                        width: "20%",
                        data: null,
                        targets: 9,
                        render: function (data) {

                            if (data['year'] == "0") {
                                return "";
                            }
                            return (data['year']);
                        }
                    },
                    {
                        title: "Model",
                        width: "20%",
                        data: null,
                        targets: 10,
                        render: function (data) {
                            return (data['model']);
                        }
                    },
                    {
                        title: "Product",
                        width: "20%",
                        data: null,
                        targets: 11,
                        render: function (data) {
                            return (data['product']);
                        }
                    },
                    {
                        title: "Unique ID",
                        width: "20%",
                        data: null,
                        targets: 12,
                        render: function (data) {
                            return (data['unique_id']);
                        }
                    },
                    {
                        title: "OEM Unique ID",
                        width: "20%",
                        data: null,
                        targets: 13,
                        render: function (data) {
                            return (data['oem_unique_id']);
                        }
                    },
                    {
                        title: "Total",
                        width: "20%",
                        data: null,
                        targets: 14,
                        className: "text-right",
                        render: function (data) {
                            return (data['total']);
                        }
                    }, {
                        title: "Balance",
                        width: "20%",
                        data: null,
                        targets: 15,
                        className: "text-right",
                        render: function (data) {
                            return (data['fulfilled']);
                        }
                    }, {
                        title: "First Submitted",
                        width: "20%",
                        data: null,
                        targets: 16,
                        render: function (data) {
                            return (data['first_submitted']);
                        }
                    }, {
                        title: "Last Submitted",
                        width: "20%",
                        data: null,
                        targets: 17,
                        render: function (data) {
                            return (data['last_submitted']);
                        }
                    },
                    {
                        title: "Req Ship Method",
                        width: "20%",
                        data: null,
                        targets: 18,
                        render: function (data) {
                            return (data['carrier']);
                        }
                    },
                    {
                        title: "Part Notes",
                        width: "10%",
                        visible: false,
                        data: null,
                        targets: 19,
                        render: function (data) {
                            return (data['part_notes']);
                            // return 1;
                        }
                    },
                    {
                        title: "Part Names",
                        width: "10%",
                        visible: false,
                        data: null,
                        targets: 20,
                        render: function (data) {
                            return (data['part_description']);
                            // return 1;
                        }
                    },
                    {
                        title: "Parent Child Name",
                        width: "10%",
                        visible: false,
                        data: null,
                        targets: 21,
                        render: function (data) {
                            return (data['parents']);
                            //return 1;
                        }
                    },
                    {
                        title: "Delete status",

                        visible: false,
                        data: null,
                        targets: 22,
                        render: function (data) {
                            return (data['delete_status']);
                            //return 1;
                        }
                    },
                    {
                        title: "Converted",

                        visible: false,
                        data: null,
                        targets: 23,
                        render: function (data) {
                            return (data['converted']);
                            //return 1;
                        }
                    },
                    {type: 'special', targets: [1]},
                ];

                @if (!empty($hidden_column))
                    try {
                    const hiddenCols = {!! json_encode(explode(',', $hidden_column)) !!}.map(Number);

                    hiddenCols.forEach((index) => {
                        if (typeof columnDefs[index] !== 'undefined') {
                            columnDefs[index].visible = false;
                        }
                    });
                } catch (e) {
                    console.error('Invalid column hidden data:', e);
                }
                @endif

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

                var tableId = 'parts', table;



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
                            return column.idx !== 0;
                        },
                        onResize: function (column) {
                            //console.log('...resizing...');
                        },
                        onResizeEnd: function (column, columns) {

                            // console.log('I have been resized!');
                        },
                        stateSaveCallback: function (settings, data) {
                            //  let stateStorageName = window.location.pathname + "/colResizeStateDataBoatDashboard";
                            let stateStorageName = "/partadmin/colResizeStateDataBoatDashboard";
                            localStorage.setItem(stateStorageName, JSON.stringify(data));

                            let length = stateStorageName.length;
                            $.ajax({
                                url: '/set-width-of-column/' + length,
                                type: 'POST',
                                data: {
                                    userwidth: data,
                                    type: "partsadmindashboard",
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
                          /*  const stateStorageName = "/partadmin/colResizeStateDataBoatDashboard";
                            const data = localStorage.getItem(stateStorageName);
                            return data ? JSON.parse(data) : null;*/

                        }
                    },
                    deferRender: true,
                    /* dom: 't',*/
                    //dom: 'l<"toolbar">frtip',
                    // colReorder: true,
                    scrollX: true,
                    // scrollCollapse: true,
                    //scroller: true,
                    dom: 'l<"toolbar">frtipB',
                    "bProcessing": true,
                    "bAutoWidth": false,
                    "responsive": false,
                    buttons: [
                        {
                            extend: 'csv',
                            exportOptions: {columns: ':visible'}
                        },
                        {
                            extend: 'excel',
                            exportOptions: {columns: ':visible'}
                        }
                    ],
                    createdRow: (row, data, dataIndex, cells) => {

                        if (data.mfg_status === "Drafted") $(row).addClass('drafted-row');
                        if (data.delete_status == 1) $(row).addClass('deleted-row');
                        if (data.status_color) {
                            $(row).css({'background-color': data.status_color, 'color': 'white'});
                            $(row).find('td:eq(1) a').css('color', 'white');
                        }
                    },
                    data: response,
                    hidded_col: hidded_columns,


                    initComplete: function (settings) {


                        /* $("div.toolbar")
                             .html('<span style="margin-left: 20px;"><input type="checkbox" checked id="delete_status" /> Hide Deleted Orders</span>');*/
                        $("div.toolbar")
                            .html('<span style="margin-left: 20px;"><input type="checkbox" id="delete_status" /> Only Deleted Orders</span> <span  style="margin-left: 20px;"><input type="checkbox" id="show_drafted" /> Show Draft</span><span style="margin-left: 20px;"><input type="checkbox" id="show_converted" /> Only Show Converted</span>');
                        //Add JQueryUI resizable functionality to each th in the ScrollHead table

                        const urlParams = new URLSearchParams(window.location.search);
                        if (urlParams.get('delete_status') === '1') $('#delete_status').prop('checked', true);


                        if (urlParams.get('show_drafted') === '1') $('#show_drafted').prop('checked', true);

                        $('#parts').DataTable().draw();


                        //applyDraftDeleteFilters();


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
                            type: "partsadmindashboard",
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

                /* $(document).on("dblclick", ".dataTable thead tr", function (e) {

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
                             type: "partsadmindashboard",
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

                 });*/


                $('#columns input[type="checkbox"]').on('change', function () {
                    const colIndex = parseInt($(this).val());
                    const table = $('#parts').DataTable();

                    table.column(colIndex).visible($(this).is(':checked'));
                    table.columns.adjust();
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
                            type: "partsadmindashboard",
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

                $('#parts_filter input').unbind();
                $('#parts_filter input').bind('keyup', function (e) {
                    if (e.keyCode == 13) {
                        table.search(this.value).draw();
                    }
                });


                $('#parts').on("click", "i[id^='delorder_']", function (e) {

                    var bid = this.id;

                    var result = bid.split('_');

                    if (confirm("Are you sure you want to Delete Order ID: " + result[1] + '?')) {
                        $.ajax({
                            url: '/PartOrders/PartOrderDelete',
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
                                alert('{{ $orgsettings->part ?? 'Part' }} Order with ID ' + result[1] + ' Deleted Successfully');
                            }
                        });

                        //$("#transaction_details tr:eq(2)").remove();

                        e.preventDefault();
                    }
                });


                $('#filter_user, #sel1, #filter_mfg').on('change', updateFilterInURL);
                $('#filter_notes').on('input', updateFilterInURL);
                $('#filter_parts').on('input', updateFilterInURL);

                // Reset button
                $('#reset').on('click', function () {
                    // Clear all filter inputs
                    $('#filter_user, #sel1, #filter_mfg').val(null).trigger('change');
                    $('#filter_notes').val('');
                    $('#filter_parts').val('');

                    // Clear URL params
                    const url = new URL(window.location.href);
                    url.search = '';
                    window.history.replaceState({}, '', url.toString());

                    // Redraw the DataTable to reflect cleared filters
                    $('#parts').DataTable().search('').draw();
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


                const notesVal = params.get('filter_notes');
                if (notesVal) {
                    $('#filter_notes').val(notesVal);
                }
                const partSearch = params.get('filter_parts');
                if (partSearch) {
                    $('#filter_parts').val(partSearch);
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
                    $('#parts').DataTable().search(searchParam).draw();
                }


// User filter (column 21 - email)
                $('#filter_user').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select User"
                }).on('change', function () {
                    var data = $(this).select2('data').map(item => item.id.trim());
                    var val = data.length ? data.join('|') : '';

                    table.column(21).search(val, true, false).draw(); // email column
                });

// Status filter (column 4)
                $('#sel1').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Status",
                    width: "resolve"
                }).on('change', function () {
                    var data = $(this).select2('data').map(item => $.fn.dataTable.util.escapeRegex(item.text.trim()));
                    var val = data.length ? data.join('|') : '';

                    table.column(4).search(val, true, false).draw();
                });

// Manufacturer filter (column 7)
                $('#filter_mfg').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Manufacturer",
                    width: "resolve"
                }).on('change', function () {
                    var data = $(this).select2('data').map(item => $.fn.dataTable.util.escapeRegex(item.text.trim()));
                    var val = data.length ? data.join('|') : '';

                    table.column(7).search(val, true, false).draw();
                });


                $('#filter_notes').keypress(function (e) {
                    if ( e.keyCode == 13 ) {  // detect the enter key
                        var val = $('#filter_notes').val();


                    }

                });

                $('#filter_parts').keypress(function (e) {
                     if ( e.keyCode == 13 ) {  // detect the enter key
                         var val = $('#filter_parts').val();


                     }

                });

                function updateFilterInURL() {
                    const params = new URLSearchParams(window.location.search);

                    // Get all selected filter values
                    const getMultiSelect = (id) => $(`#${id}`).val() || [];

                    params.set('filter_user', getMultiSelect('filter_user').join(','));
                    params.set('mfg_status', getMultiSelect('sel1').join(','));
                    params.set('filter_mfg', getMultiSelect('filter_mfg').join(','));


                    const notes = $('#filter_notes').val();
                    if (notes) {
                        params.set('filter_notes', notes);
                    } else {
                        params.delete('filter_notes');
                    }

                    const partsear = $('#filter_parts').val();
                    if (partsear) {
                        params.set('filter_parts', partsear);
                    } else {
                        params.delete('filter_parts');
                    }

                    // Update URL without reload
                    const newUrl = `${window.location.pathname}?${params.toString()}`;
                    window.history.replaceState({}, '', newUrl);

                    // OPTIONAL: trigger a table reload with new filters here
                    // reloadTable();
                    $('#parts').DataTable().draw();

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

                $(document).on('change', '#show_drafted, #delete_status,#show_converted', function () {
                    updateURLParam('show_drafted', $('#show_drafted').is(':checked') ? 1 : '');
                    updateURLParam('delete_status', $('#delete_status').is(':checked') ? 1 : '');
                    updateURLParam('moved', $('#show_converted').is(':checked') ? 1 : '');

                    $('#parts').DataTable().draw(); // ✅ triggers custom filter
                });

                function applyDraftDeleteFilters() {
                    const showDraft = $('#show_drafted').is(':checked');
                    const showDeleted = $('#delete_status').is(':checked');
                    const showConverted = $('#show_converted').is(':checked');

                    const table = $('#parts').DataTable();

                    table.rows().every(function () {
                        const data = this.data();
                        const row = this.node();

                        const isDraft = data.mfg_status === "Drafted";
                        const isDeleted = data.delete_status == 1;
                        const isConverted = data.converted == 1;

                        let shouldShow = true;

                        // Only show deleted if delete_status is checked
                        if (showDeleted && !isDeleted) shouldShow = false;
                        if (!showDeleted && isDeleted) shouldShow = false;

                        // Only show draft if showDraft is checked
                        if (!showDraft && isDraft) shouldShow = false;

                        // Only show converted if showConverted is checked
                        if (showConverted && !isConverted) shouldShow = false;
                        if (!showConverted && isConverted) shouldShow = false;

                        $(row).toggle(shouldShow);
                    });
                }



            });

            function restore(order_id) {
                $.ajax({
                    url: "{{url('/api/part-admin-dashboard/restore-orders')}}",
                    type: "POST",
                    data: {
                        id: order_id,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    success: function (res) {
                        console.log(res)
                        $('#alert_box').show().text('{{ $orgsettings->part ?? 'Part' }} Order ' + order_id + ' Restored Successfully').delay(5000).fadeOut();
                        $('#ordertrans' + order_id).remove();
                    }
                });
            }

            function deletePartOrder(order_id) {
                $('#popup1').css('display', 'block');
                $('#popup1').css('display', 'block');
                $('.contents').html('Are you sure you want to Permanently Delete Order ID: ' + order_id + '?').attr('style', 'color: white !important');
                $('#closeok, #closecancel').on('click', function () {
                    if (this.id == 'closeok') {
                        $.ajax({
                            url: "{{url('/api/part-admin-dashboard/permanent-delete')}}",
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
