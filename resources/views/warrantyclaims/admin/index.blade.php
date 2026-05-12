@extends('layouts.app')
@section('title', 'Admin ' .($orgsettings->warranty ?? 'Warranty').'   Dashboard')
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
                <div class="card-header">Admin {{ $orgsettings->warranty ?? 'Warranty' }} Dashboard
                    <!--                    <span class="float-right">
                    <a class="btn btn-primary" href="{{ route('warrantyclaims.create') }}">Add Claim</a>
                </span>-->
                </div>

                <div class="card-body">

                    <div style="float: right;cursor: pointer;" id="additional">
                        <h6>
                            <span id="filtersCollapseIcon"> Additional Filters
                                    <i class="fa fa-minus"></i></span>
                        </h6>
                    </div>
                    <div class="row" id="advance_filter">
                        <div class="col-md-2" style="display: inline;">
                            <div class="form-group">
                                <label for="name"><strong>Dealer</strong></label>
                                <?php //dump($customer) ?>

                                <select name="filter_user" id="filter_user" class="form-control" required multiple>
                                    @foreach ($dealers as $key => $value)
                                            <?php //dump($customers) ?>
                                        <option value="{{$value->id}}">
                                            {{ $value['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2" style="display: inline;">
                            <div class="form-group">
                                <label for="name"><strong>Mfg Status</strong></label>
                                <select name="mfg_status[]"
                                        class="form-control"
                                        id="sel1"
                                        multiple="multiple"
                                        required>

                                    @foreach($warrantyStatuses as $label)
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
                                <select name="filter_mfg" id="filter_mfg" class="form-control" multiple="multiple"
                                        required>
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
                                <select name="filter_year" id="filter_year" class="form-control" multiple="multiple"
                                        required>
                                    @foreach ($years as $key => $year)
                                        <option value="{{$year->year}}">
                                            {{$year->year}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1" style="display: inline;border: none !important;height: 24px;">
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
                                <label for="name"><strong>Notes/Tracking ID</strong></label><br />
                                <input type="text" id="filter_notes" name="filter_notes" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-1">
                            <div class="form-group">
                                <label for="name"><strong>Parts Search</strong></label><br />
                                <input type="text" id="filter_parts" name="filter_parts" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-1" style="display: inline;height: 96px;line-height: 96px">
                            <div class="form-group">
                                <button type="button" name="reset" id="reset" class="btn red-btn" style="background: #a44646 !important; border-color: #a44646 !important;">Reset
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="lay_column">
                        <?php $checked = explode(",", $hidden_column);

                        ?>
                        <div class="row">
                            <div class="col-lg-12" style="margin-left: 45px;">
                                <div class="button-group">
                                    <button type="button" class="btn btn-default btn-sm dropdown-toggle columns-main" style="color: #ffffff !important;
                                        background: #232f3e !important;border: 1px solid transparent"
                                            data-toggle="dropdown"><span class="glyphicon glyphicon-cog"></span> <span
                                            class="caret">Columns</span></button>

                                    <div class="btn-group">
                                        <button type="button" class="btn btn-default btn-sm dropdown-toggle columns-main"
                                                style="color: #ffffff !important; background: #232f3e !important;"
                                                id="reset_size">
                                            <span class="caret">Reset width</span>
                                        </button>
                                    </div>
                                    <ul class="dropdown-menu" id="columns" style="columns: auto 6">
                                        <li><input type="checkbox" name='hide_columns[]' value='1' checked disabled>&nbsp;Claim
                                            ID
                                        </li>

                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='2' {{ is_array($checked) && in_array('2',$checked) ? '' : 'checked' }}>&nbsp;
                                            Status
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='3' {{ is_array($checked) && in_array('3',$checked) ? '' : 'checked' }}>&nbsp;
                                            Last Submitted
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]' value='4' checked disabled>&nbsp;
                                            First Submitted
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='5' {{ is_array($checked) && in_array('5',$checked) ? '' : 'checked' }}>&nbsp;
                                            DC Claim ID
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='6' {{ is_array($checked) && in_array('6',$checked) ? '' : 'checked' }}>&nbsp;
                                            Dlr Claim #"
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='7' {{ is_array($checked) && in_array('7',$checked) ? '' : 'checked' }}>&nbsp;
                                            Mfg Claim #
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='8' {{ is_array($checked) && in_array('8',$checked) ? '' : 'checked' }}>&nbsp;
                                            Customer
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='9' {{ is_array($checked) && in_array('9',$checked) ? '' : 'checked' }}>&nbsp;
                                            Mfg
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='10' {{ is_array($checked) && in_array('10',$checked) ? '' : 'checked' }}>&nbsp;
                                            Product
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='11' {{ is_array($checked) && in_array('11',$checked) ? '' : 'checked' }}>&nbsp;
                                            Unique ID
                                        </li>
                                        <li><input checked type="checkbox" name='hide_columns[]' disabled
                                                   value='12' {{ is_array($checked) && in_array('12',$checked) ? '' : 'checked' }}>&nbsp;
                                            Created By
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='13' {{ is_array($checked) && in_array('13',$checked) ? '' : 'checked' }}>&nbsp;
                                            Total Claim
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='14' {{ is_array($checked) && in_array('14',$checked) ? '' : 'checked' }}>&nbsp;
                                            Year
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='15' {{ is_array($checked) && in_array('15',$checked) ? '' : 'checked' }}>&nbsp;
                                            Model
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='16' {{ is_array($checked) && in_array('16',$checked) ? '' : 'checked' }}>&nbsp;
                                            Total Labor
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='17' {{ is_array($checked) && in_array('17',$checked) ? '' : 'checked' }}>&nbsp;
                                            Total Parts
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='18' {{ is_array($checked) && in_array('18',$checked) ? '' : 'checked' }}>&nbsp;
                                            Total Reimbursement
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='19' {{ is_array($checked) && in_array('19',$checked) ? '' : 'checked' }}>&nbsp;
                                            Awaiting Parts Return
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='20' {{ is_array($checked) && in_array('20',$checked) ? '' : 'checked' }}>&nbsp;
                                            Failure
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='21' {{ is_array($checked) && in_array('21',$checked) ? '' : 'checked' }}>&nbsp;
                                            Pending Approval
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='22' {{ is_array($checked) && in_array('22',$checked) ? '' : 'checked' }}>&nbsp;
                                            Accepted
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='23' {{ is_array($checked) && in_array('23',$checked) ? '' : 'checked' }}>&nbsp;
                                            Declined
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='24' {{ is_array($checked) && in_array('24',$checked) ? '' : 'checked' }}>&nbsp;
                                            Info Required
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='25' {{ is_array($checked) && in_array('25',$checked) ? '' : 'checked' }}>&nbsp;
                                            Work Completed
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='26' {{ is_array($checked) && in_array('26',$checked) ? '' : 'checked' }}>&nbsp;
                                            Paid
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='27' {{ is_array($checked) && in_array('27',$checked) ? '' : 'checked' }}>&nbsp;
                                            Delivered
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='28' {{ is_array($checked) && in_array('28',$checked) ? '' : 'checked' }}>&nbsp;
                                            Req Ship Method
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='29' {{ is_array($checked) && in_array('29',$checked) ? '' : 'checked' }}>&nbsp;
                                            Mfg Parts System #
                                        </li>
                                        <li><input type="checkbox" name='hide_columns[]'
                                                   value='31' {{ is_array($checked) && in_array('30',$checked) ? '' : 'checked' }}>&nbsp;
                                            Total Tax
                                        </li>


                                        <input type="button" id="but_showhide" value='Save'>
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="table-responsive-xl table-responsive-lg table-responsive-md table-responsive-sm">


                        <table id="editable" class="bordered" width="100%">
                        </table>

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

        {{-- <link rel="stylesheet" type="text/css"
               href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.min.css"/>--}}
        {{--  <link href='https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css' rel='stylesheet' type='text/css'>--}}
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
        <link href='https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css' rel='stylesheet' type='text/css'>

        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>

    @endpush

    @push('scripts')

        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>

        <!--        <script type="text/javascript"
                        src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
                        defer></script>-->
        <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>


        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/jquery.dataTables.colResize.js') }}"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>



        <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function () {

                $('#reset_size').on('click', function () {
                    if (confirm('Are you sure you want to reset all Width preferences?')) {
                        $.ajax({
                            url: '/reset-column-width',
                            method: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                type: 'warrantyadmindashboard' // adjust dynamically if needed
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
                    $('#editable_filter').toggle();
                    $('#editable_length').toggle();
                    $('.toolbar').toggle();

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
                            type: "warrantyadmindashboard",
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
                    location.reload();
                });

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });


                var response = '';
                $.ajax({
                    type: "POST",
                    url: "{{ route('warrantyadmin.customsearch') }}",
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
                        title: "Claim ID",
                        width: "50%",
                        data: null,
                        targets: 1,
                        render: function (data) {
                            return (data['id']);
                            //return ("WC"+data['id']);
                        }
                    },
                    {
                        title: "Status",
                        width: "50%",
                        data: null,
                        targets: 2,
                        render: function (data) {
                            return (data['status']);
                        }
                    },
                    {
                        title: "Last Submitted",
                        width: "50%",
                        data: null,
                        targets: 3,
                        render: function (data) {
                            return (data['last_submitted']);
                        }
                    },
                    {
                        title: "First Submitted",
                        width: "50%",
                        data: null,
                        targets: 4,
                        render: function (data) {
                            return (data['first_submitted']);
                        }
                    },
                    {
                        title: "DC Claim ID",
                        width: "50%",
                        data: null,
                        targets: 5,
                        render: function (data) {
                            return (data['dc_claim_id']);
                        }
                    },
                    {
                        title: "Dlr Claim #",
                        width: "50%",
                        data: null,
                        targets: 6,
                        className: "concern-tab",
                        render: function (data) {
                            return '<span title="'+data['dealer_claim']+'">'+(data['dealer_claim'])+'</span>';
                        }
                    },
                    {
                        title: "Mfg Claim #",
                        width: "50%",
                        data: null,
                        targets: 7,
                        render: function (data) {
                            return (data['mfg_claim']);
                        }
                    },
                    {
                        title: "Customer",
                        width: "50%",
                        data: null,
                        targets: 8,
                        render: function (data) {
                            return (data['customer']);
                        }
                    },
                    {
                        title: "Mfg",
                        width: "50%",
                        data: null,
                        targets: 9,
                        render: function (data) {
                            return (data['mfg']);
                        }
                    },
                    {
                        title: "Product",
                        width: "50%",
                        data: null,
                        targets: 10,
                        render: function (data) {
                            return (data['product']);
                        }
                    }, {
                        title: "{{config('labels.hull_label')}}",
                        width: "50%",
                        data: null,
                        targets: 11,
                        render: function (data) {
                            return (data['hull_id']);
                        }
                    }, {
                        title: "Created By",
                        width: "50%",
                        data: null,
                        targets: 12,
                        render: function (data) {
                            return (data['username']);
                        }
                    },
                    {
                        title: "Total Claim",
                        width: "50%",
                        data: null,
                        targets: 13,
                        className: 'text-right',
                        render: function (data) {
                            if (data['total_claim'] == null) {
                                return '';
                            } else {
                                return ('$' + data['total_claim']);
                            }
                        }
                    },
                    {
                        title: "Year",
                        width: "20%",
                        data: null,
                        targets: 14,
                        render: function (data) {
                            return (data['year']);
                        }
                    },
                    {
                        title: "Model",
                        width: "20%",
                        data: null,
                        targets: 15,
                        render: function (data) {
                            return (data['model']);
                        }
                    },
                    {
                        title: "Total Labor",
                        width: "20%",
                        data: null,
                        targets: 16,
                        className: 'text-right',
                        render: function (data) {
                            if (data['total_labor'] == null) {
                                return '';
                            } else {
                                return ('$' + data['total_labor']);
                            }
                        }
                    },
                    {
                        title: "Total Parts",
                        width: "20%",
                        data: null,
                        targets: 17,
                        className: 'text-right',
                        render: function (data) {
                            if (data['total_parts'] == null) {
                                return '';
                            } else {
                                return ('$' + data['total_parts']);
                            }
                        }
                    },
                    {
                        title: "Total Reimbursement",
                        width: "20%",
                        data: null,
                        targets: 18,
                        className: 'text-right',
                        render: function (data) {
                            return ('$' + data['total_reimbursement']);
                        }
                    },
                    {
                        title: "Awaiting Parts Return",
                        width: "50%",
                        data: null,
                        targets: 19,
                        render: function (data) {
                            return (data['awaiting_parts_return']);
                        }
                    },
                    {
                        title: "Failure",
                        width: "20%",
                        data: null,
                        targets: 20,
                        render: function (data) {
                            return (data['failure']);
                        }
                    },
                    {
                        title: "Pending Approval",
                        width: "20%",
                        data: null,
                        targets: 21,
                        render: function (data) {
                            return (data['pending_approval']);
                        }
                    },
                    {
                        title: "Accepted",
                        width: "20%",
                        data: null,
                        targets: 22,
                        render: function (data) {
                            return (data['accepted']);
                        }
                    },
                    {
                        title: "Declined",
                        width: "20%",
                        data: null,
                        targets: 23,
                        render: function (data) {
                            return (data['declined']);
                        }
                    },
                    {
                        title: "Info Required",
                        width: "20%",
                        data: null,
                        targets: 24,
                        render: function (data) {
                            return (data['info_required']);
                        }
                    },
                    {
                        title: "Work Completed",
                        width: "20%",
                        data: null,
                        targets: 25,
                        render: function (data) {
                            return (data['work_completed']);
                        }
                    },
                    {
                        title: "Paid",
                        width: "20%",
                        data: null,
                        targets: 26,
                        render: function (data) {
                            return (data['paid']);
                        }
                    },
                    {
                        title: "Delivered",
                        width: "20%",
                        data: null,
                        targets: 27,
                        render: function (data) {
                            return (data['delivered']);
                        }
                    },
                    {
                        title: "Req Ship Method",
                        width: "20%",
                        data: null,
                        targets: 28,
                        render: function (data) {
                            return (data['req_ship_method']);
                        }
                    },
                    {
                        title: "Mfg Parts System #",
                        width: "20%",
                        data: null,
                        targets: 29,
                        render: function (data) {
                            return (data['mfg_parts_system']);
                        }
                    },
                    {
                        title: "Warranty Notes",
                        width: "10%",
                        visible: false,
                        data: null,
                        targets: 30,
                        render: function (data) {
                            return (data['warranty_notes']);
                            //return 1;
                        }
                    },
                    {
                        title: "Total Tax",
                        width: "20%",
                        data: null,
                        targets: 31,
                        render: function (data) {

                            if (data['total_tax'] == null) {
                                return '';
                            } else {
                                return ('$' + data['total_tax']);
                            }

                        }
                    },
                    {
                        title: "Parts Name",
                        width: "10%",
                        visible: false,
                        data: null,
                        targets: 32,
                        render: function (data) {
                            return (data['part_description']);
                            //return 1;
                        }
                    },
                    {
                        title: "Parent Child Name",
                        width: "10%",
                        visible: false,
                        data: null,
                        targets: 33,
                        render: function (data) {
                            return (data['parents']);
                            //return 1;
                        }
                    },
                    { type: 'special', targets: [1,3] },
                ];

                $('#filter_notes').keypress(function(e) {
                    if ( e.keyCode == 13 ) {  // detect the enter key
                        var val = $('#filter_notes').val();
                        table.column(30).search(val).draw();
                    }
                });
                $.each(hidded_columns, function (key, val) {
                    columnDefs[val].visible = false;
                });

                var tableId = 'editable', table;







        table = $('#' + tableId).DataTable({
                    "order": [[4, "desc"]],
                    "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                    destroy: true,
                    autoWidth: true,
                    columnDefs: columnDefs,
                    dom: 'l<"toolbar">frtipB',
                    "bProcessing": true,
                   // "bAutoWidth": false,
                    "responsive": true,
                    buttons: [
                        {
                            extend: 'csv',
                            exportOptions: { columns: ':visible' }
                        },
                        {
                            extend: 'excel',
                            exportOptions: { columns: ':visible' }
                        },
                    ],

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
                            let stateStorageName = "/warranty/colResizeStateDataBoatDashboard";
                            localStorage.setItem(stateStorageName, JSON.stringify(data));

                            let length = stateStorageName.length;
                            $.ajax({
                                url: '/set-width-of-column/' + length,
                                type: 'POST',
                                data: {
                                    userwidth: data,
                                    type: "warrantyadmindashboard",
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

                            let stateStorageName = "/warrantyadmindashboard/colResizeStateDataBoatDashboard",
                                data = localStorage.getItem(stateStorageName);

                            return data != null ? JSON.parse(data) : null;
                        }
                    },
                    deferRender: true,
                    /* dom: 't',*/
                    //dom: 'l<"toolbar">frtip',
                    // colReorder: true,
                    scrollX: true,
                    scrollCollapse: true,
                    scroller: true,
                    createdRow: (row, data, dataIndex, cells) => {
                        if (data.status_color) {
                            $(row).css({ 'background-color': data.status_color, 'color': 'white' });
                            $(row).find('td:eq(1) a').css('color', 'white');
                        }
                    },
                    data: response,

                    initComplete: function (settings) {
                        $("div.toolbar").html(`
        <span style="margin-left: 20px;"><input type="checkbox" id="delete_status" /> Only Deleted Orders</span>
    `);

                        const urlParams = new URLSearchParams(window.location.search);
                        if (urlParams.get('delete_status') === '1') $('#delete_status').prop('checked', true);
                        if (urlParams.get('show_drafted') === '1') $('#show_drafted').prop('checked', true);

                     //   applyDraftDeleteFilters();
                        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                            const showDraft = $('#show_drafted').is(':checked');
                            const showDeleted = $('#delete_status').is(':checked');

                            const rowData = table.row(dataIndex).data();

                            const isDraft = rowData.mfg_status === "Drafted";
                            const isDeleted = rowData.delete_status == 1;

                            if (showDeleted && !isDeleted) return false;
                            if (!showDeleted && isDeleted) return false;
                            if (!showDraft && isDraft) return false;

                            return true;
                        });


                    },
                });

               // table = $('#editable').DataTable();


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

                @if (!empty($columnwidth))

                const datanew = {!! $columnwidth !!}; // valid JSON array, e.g. [100, 200, 150]

                function applyColumnWidths() {
                    datanew.forEach((w, i) => {
                        if (!isNaN(w)) {
                            // Update DataTables columnDefs if available
                            if (typeof columnDefs[i] !== 'undefined') {
                                columnDefs[i].width = w + 'px';
                            }

                            // Force inline CSS with !important
                            $(`#editable thead th:eq(${i}), #editable tbody td:eq(${i})`)
                                .css({
                                    'width': w + 'px',
                                    'min-width': w + 'px',
                                    'max-width': w + 'px',
                                    'white-space': 'nowrap',
                                   /* 'overflow': 'hidden',*/
                                    'text-overflow': 'ellipsis',
                                    'display': 'table-cell'
                                })
                                .attr('style', function(_, s) {
                                    return (s || '') + 'width: ' + w + 'px !important;';
                                });
                        }
                    });

                    // Tell DataTables to recalc
                    $('#editable').DataTable().columns.adjust();
                }


                // Apply once on load
               // applyColumnWidths();

                // Re-apply every time table is redrawn
                table.on('draw', function () {
                   // applyColumnWidths();
                });

        @endif


        $('#filter_user').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Dealer",
                    width: "resolve",
                }).on('change', function (e) {
                    var data = $.map($(this).select2('data'), function (value, key) {
                        if (value.text !== '') {
                            //return $.fn.dataTable.util.escapeRegex(value.text.trim());
                            return value.text.trim();
                        }
                    });
                    if (data.length === 0) {
                        data = [""];
                    }
                    var val = data.join('|');
                   // table.column(12).search(val ? '^' + val + '$' : '', true, false).draw();
                    table.column(33).search(val ? val : '', true, false).draw();
                })
                $('#sel1').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Status",
                    width: "resolve",
                }).on('change', function (e) {
                    var data = $.map($(this).select2('data'), function (value) {
                        let escaped = $.fn.dataTable.util.escapeRegex(value.text.trim());
                        return '^' + escaped + '$';
                    });

                    var val = data.join('|'); // e.g., ^New$|^New \(HOLD\)$|^Accepted$

                    if (data.length === 0) {
                        table.column(2).search('', true, false).draw();
                    } else {
                        table.column(2).search(val, true, false).draw();
                    }
                });
                $('#filter_mfg').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Brands"
                }).on('change', function (e) {
                    var data = $.map($(this).select2('data'), function (value, key) {
                        if (value.text !== '') {
                            return value.text.trim();
                        }
                    });
                    if (data.length === 0) {
                        console.log('yes')
                        data = [""];
                    }
                    var val = data.join('|');
                    table.column(9).search(val ? val : '', true, false).draw();
                });
                $('#filter_year').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Year"
                }).on('change', function (e) {
                    var data = $.map($(this).select2('data'), function (value, key) {
                        if (value.text !== '') {
                            return value.text.trim();
                        }
                    });
                    if (data.length === 0) {
                        data = [""];
                    }
                    var val = data.join('|');
                    table.column(14).search(val ? val : '', true, false).draw();
                });
                $('#filter_model').select2({
                    multiple: true,
                    closeOnSelect: false,
                    placeholder: "Select Model"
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
                    table.column(15).search(val ? '^' + val + '$' : '', true, false).draw();
                });

                $('#filter_parts').keypress(function(e) {
                    if ( e.keyCode == 13 ) {  // detect the enter key
                        var val = $('#filter_parts').val();

                        table.column(32).search(val).draw();
                    }
                });





                $('#editable').on("click", "i[id^='delorder_']", function (e) {

                    var bid = this.id;

                    var result = bid.split('_');

                    if (confirm("Are you sure you want to Delete {{ $orgsettings->warranty ?? 'Warranty' }} ID: " + result[1] + '?')) {
                        $.ajax({
                            url: '/Warranty/OrderDelete',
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
                                alert('{{ $orgsettings->warranty ?? 'Warranty' }} with ID ' + result[1] + ' Deleted Successfully.');
                            }
                        });

                        //$("#transaction_details tr:eq(2)").remove();

                        e.preventDefault();
                    }
                });




                function setUserColumnsDefWidths() {

                    var userColumnDef;


                    // Get the settings for this table from localStorage
                    var userColumnDefs = JSON.parse(localStorage.getItem("warrantyadmindashboard")) || [];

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

                    var userColumnDefs = JSON.parse(localStorage.getItem("warrantyadmindashboard")) || [];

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
                    localStorage.setItem("warrantyadmindashboard", JSON.stringify(userColumnDefs));

                    let length = userColumnDefs.length;
                    $.ajax({
                        url: '/set-width-of-column/' + length,
                        type: 'POST',
                        data: {
                            userColumnDefs: userColumnDefs,
                            type: "warrantyadmindashboard",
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


                    var userColumnDefs = JSON.parse(localStorage.getItem("warrantyadmindashboard")) || [];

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
                            type: "warrantyadmindashboard",
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (res) {
                            //  console.log(res);
                        }
                    });


                    localStorage.setItem("warrantyadmindashboard", JSON.stringify(userColumnDefs));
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
                            type: "warrantyadmindashboard",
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
                const partSearch = params.get('filter_parts');
                if (partSearch) {
                    $('#filter_parts').val(partSearch);
                }
                // 🔁 Trigger DataTable redraw to apply ext.search filters
                table.draw();
                let searchParam = new URLSearchParams(window.location.search).get('search');
                if (searchParam) {
                    $('#editable').DataTable().search(searchParam).draw();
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


                $('#columns input[type="checkbox"]').on('change', function () {
                    const colIndex = parseInt($(this).val());
                    const table = $('#editable').DataTable();

                    table.column(colIndex).visible($(this).is(':checked'));
                    table.columns.adjust();
                });

                $('#filter_user, #sel1, #filter_mfg, #filter_year, #filter_model').on('change', updateFilterInURL);
                $('#filter_notes').on('input', updateFilterInURL);
                $('#filter_parts').on('input', updateFilterInURL);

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

                    const partssearch = $('#filter_parts').val();
                    if (partssearch) {
                        params.set('filter_parts', partssearch);
                    } else {
                        params.delete('filter_parts');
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

                    table.draw(); // ✅ correct
                });



                function applyDraftDeleteFilters() {
                    const showDraft = $('#show_drafted').is(':checked');
                    const showDeleted = $('#delete_status').is(':checked');

                    //const table = $('#editable').DataTable();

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



            });

            function restore(order_id) {
                if (confirm("Are you sure you want to Restore Warranty ID: WC" + order_id + '?')) {
                    $.ajax({
                        url: "{{url('/product/warranty-dashboard/restore-orders')}}",
                        type: "POST",
                        data: {
                            id: order_id,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            console.log(res)
                            $('#alert_box').show().text('{{ $orgsettings->warranty ?? 'Warranty' }} ID ' + order_id + ' Restored Successfully').delay(5000).fadeOut();
                            $('#ordertrans' + order_id).remove();
                        }
                    });
                }
            }

            function deleteWarrantyOrder(order_id) {

                $('#popup1').css('display','block');
                $('.contents').html('Are you sure you want to Permanently Delete Order ID: ' + order_id + '?').attr('style', 'color: white !important');
                $('#closeok, #closecancel').on('click', function () {
                    if (this.id == 'closeok') {
                        $.ajax({
                            url: "{{url('/product/warranty-dashboard/permanent-delete')}}",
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
