@extends('layouts.app')
@section('title', ($orgsettings->part ?? 'Part').' Quote Dashboard')
@section('content')



    <div class="container boat-orders-new">
        <div class="justify-content-center">
            @if (\Session::has('status'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('status') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">{{ $orgsettings->part ?? 'Part' }} Quote Dashboard
                    <span class="float-right">

                        <a class="btn btn-primary green-btn" href="{{ route('add-parts-quote.create') }}">New Quote</a>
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


                        <div id="advance_filter">
                            <div class="row">
                                <div class="col-md-2" style="display: inline;">
                                    <div class="form-group">
                                        <label for="name"><strong>Status</strong></label>
                                        {{-- {!! Form::text('mfg_status', null, array('placeholder' => 'DC ID','class' => 'form-control', 'id' => 'mfg_status')) !!}--}}

                                        <select name="mfg_status" class="form-control" id="sel1" multiple>

                                            <option value="Drafted">Drafted
                                            </option>
                                            <option value="Submitted">Submitted
                                            </option>
                                            <option value="Processing">Processing
                                            </option>
                                            <option value="Pending">Pending
                                            </option>
                                            <option value="Info Required">Info Required
                                            </option>
                                            <option value="Resubmitted">Resubmitted
                                            </option>
                                            <option value="Completed">Completed
                                            </option>
                                            <option value="Completed (P)">Completed (P)
                                            </option>

                                            <option value="Cancelled">Cancelled
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2" style="display: inline;">
                                    <div class="form-group">
                                        <label for="name"><strong>Manufacturer</strong></label>
                                        <select name="filter_mfg" id="filter_mfg" class="form-control" required multiple>
                                            @foreach ($manufacturer as $key => $boat)
                                                <option value="{{$boat->name}}">
                                                    {{$boat->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2" style="display: inline;">
                                    <div class="form-group">
                                        <label for="name"><strong>Req Shipping Carrier</strong></label>

                                        <select name="req_ship" class="form-control" id="req_ship" multiple>
                                            @foreach($shipping as $method)
                                                <option value="{{ $method->carrier }}">{{ $method->carrier }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name"><strong>Notes/Tracking ID</strong></label><br />
                                        <input type="text" id="filter_notes" name="filter_notes" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="name"><strong>{{ $orgsettings->part ?? 'Parts' }} Search</strong></label><br />
                                        <input type="text" id="filter_parts" name="filter_parts" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-1" style="display: inline;height: 96px;line-height: 96px">

                                    <div class="form-group">

                                        <button type="button" name="reset" id="reset" class="btn btn-default">Reset
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-1" style=""></div>
                            </div>

                        </div>

                        <?php $checked = explode(",", $hidden_column);

                        ?>
                        <div id="lay_column">
                            <div class="row">
                                <div class="col-lg-12" style="margin-left: 45px;">
                                    <div class="button-group">
                                        <button type="button" class="btn btn-default btn-sm dropdown-toggle columns-main"
                                                data-toggle="dropdown" style="color: #ffffff;"><span
                                                class="glyphicon glyphicon-cog"></span> <span
                                                class="caret">Columns</span></button>
                                        <ul class="dropdown-menu" id="columns" style="columns: auto 6">
                                            <li><input type="checkbox" name='hide_columns[]' value='1' checked disabled>&nbsp
                                                Order
                                                ID
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='2' {{ is_array($checked) && in_array('2',$checked) ? '' : 'checked' }}>&nbsp;
                                                Mfg's Order
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value="3" {{ is_array($checked) && in_array('3',$checked) ? '' : 'checked' }}>&nbsp;
                                                DC Order ID
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='4' {{ is_array($checked) && in_array('4',$checked) ? '' : 'checked' }}>&nbsp;
                                                Dealer's Order
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='5' {{ is_array($checked) && in_array('5',$checked) ? '' : 'checked' }}>&nbsp;
                                                Status
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='6' {{ is_array($checked) && in_array('6',$checked) ? '' : 'checked' }}>&nbsp;
                                                Mfg
                                            </li>

                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='7' {{ is_array($checked) && in_array('7',$checked) ? '' : 'checked' }}>&nbsp;
                                                Description
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='8' {{ is_array($checked) && in_array('8',$checked) ? '' : 'checked' }}>&nbsp;
                                                Year
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='9' {{ is_array($checked) && in_array('9',$checked) ? '' : 'checked' }}>&nbsp;
                                                Model
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='10' {{ is_array($checked) && in_array('10',$checked) ? '' : 'checked' }}>&nbsp;
                                                Product
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='11' {{ is_array($checked) && in_array('11',$checked) ? '' : 'checked' }}>&nbsp;
                                                Unique ID
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='12' {{ is_array($checked) && in_array('12',$checked) ? '' : 'checked' }}>&nbsp;
                                                OEM Unique ID
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='13' {{ is_array($checked) && in_array('13',$checked) ? '' : 'checked' }}>&nbsp;
                                                Total
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='14' {{ is_array($checked) && in_array('14',$checked) ? '' : 'checked' }}>&nbsp;
                                                Balance
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='15' {{ is_array($checked) && in_array('15',$checked) ? '' : 'checked' }}>&nbsp;
                                                First Submitted
                                            </li>
                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='16' {{ is_array($checked) && in_array('16',$checked) ? '' : 'checked' }}>&nbsp;
                                                Last Submitted
                                            </li>


                                            <li><input type="checkbox" name='hide_columns[]'
                                                       value='17' {{ is_array($checked) && in_array('17',$checked) ? '' : 'checked' }}>&nbsp;
                                                Req Ship Method
                                            </li>


                                            <input type="button" id="but_showhide" value='Save'>
                                        </ul>


                                        <div class="btn-group">
                                            <button type="button" class="btn btn-default btn-sm dropdown-toggle columns-main"
                                                    style="color: #ffffff !important;"
                                                    id="reset_size">
                                                <span>Reset width</span>
                                            </button>
                                        </div>
                                    </div>



                                </div>
                            </div>
                        </div>
                        <table id="partsuser" class="bordered" width="100%">


                        </table>

                    </div>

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




        <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/jquery.dataTables.colResize.js') }}"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>

        <script type="text/javascript">




            $('#reset_size').on('click', function () {
                if (confirm('Are you sure you want to reset all Width preferences?')) {
                    $.ajax({
                        url: '/reset-column-width',
                        method: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            type: 'partdashboard' // adjust dynamically if needed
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
                $('#partsuser_filter').toggle();
                $('#partsuser_length').toggle();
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
                        type: "partdashboard",
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    success: function (res) {

                        // alert(JSON.stringify(res))
                        console.log(res);

                    }
                });

                var table = $('#partsuser').DataTable();
                // Hide the unchecked columns
                table.columns(checked_arr).visible(true);

                // Show the checked columns
                table.columns(unchecked_arr).visible(false);
            });


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var response = '';
                $.ajax({
                    type: "POST",
                    url: "{{ route('add-parts-quote.customsearch') }}",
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


            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {

                const mfgStatus = $('#sel1').val() || [];
                const mfgFilter = $('#filter_mfg').val() || [];
                const ShipFilter = $('#req_ship').val() || [];

                const notesVal = ($('#filter_notes').val() || '').toLowerCase();
                const filterparts = ($('#filter_parts').val() || '').toLowerCase();

                // Replace these indices based on your columnDefs

                const mfg = data[6];
                const status = data[5];
                const ship = data[17];
                const notes = data[18] || '';
                const filterpa = data[19] || '';

                return (
                    (mfgStatus.length === 0 || mfgStatus.includes(status)) &&
                    (mfgFilter.length === 0 || mfgFilter.includes(mfg)) &&
                    (ShipFilter.length === 0 || ShipFilter.includes(ship)) &&
                    (!notesVal || notes.toLowerCase().includes(notesVal)) && (!filterparts || filterpa.toLowerCase().includes(filterparts))
                );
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
                            return ("PO"+data['order_id']);
                        }
                    },
                    {
                        title: "Mfg Order #",
                        width: "20%",
                        data: null,
                        targets: 2,
                        render: function (data) {
                            return (data['mfg_order']);
                        }
                    },
                    {
                        title: "DC Order",
                        width: "20%",
                        data: null,
                        targets: 3,
                        render: function (data) {
                            return (data['dc_order']);
                        }
                    },
                    {
                        title: "Dlr Order #",
                        width: "20%",
                        data: null,
                        targets: 4,
                        render: function (data) {
                            return (data['dir_order']);
                        }
                    },
                    {
                        title: "Status",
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
                            return (data['manufacturer_name']);
                        }
                    },
                    {
                        title: "Description",
                        width: "20%",
                        data: null,
                        targets: 7,
                        render: function (data) {
                            return (data['description']);
                        }
                    },
                    {
                        title: "Year",
                        width: "20%",
                        data: null,
                        targets: 8,
                        render: function (data) {
                            if(data['year'] == "0"){
                                return "";
                            }
                            return (data['year']);
                        }
                    },
                    {
                        title: "Model",
                        width: "20%",
                        data: null,
                        targets: 9,
                        render: function (data) {
                            return (data['model']);
                        }
                    },
                    {
                        title: "Product",
                        width: "20%",
                        data: null,
                        targets: 10,
                        render: function (data) {
                            let year = data['year'] == null ? '' : data['year'];
                            if(data['year'] == "0"){
                                year = "";
                            }
                            let model = data['model'] == null ? '' : data['model'];
                            return (data['manufacturer_name'] + ' ' + year + ' ' + model);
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
                        title: "OEM Unique ID",
                        width: "20%",
                        data: null,
                        targets: 12,
                        render: function (data) {
                            return (data['oem_unique_id']);
                        }
                    },
                    {
                        title: "Total",
                        width: "20%",
                        data: null,
                        targets: 13,
                        className: 'text-right',
                        render: function (data) {
                            return (data['total']);
                        }
                    }, {
                        title: "Balance",
                        width: "20%",
                        data: null,
                        targets: 14,
                        className: 'text-right',
                        render: function (data) {
                            return (data['fulfilled']);
                        }
                    }, {
                        title: "First Submitted",
                        width: "20%",
                        data: null,
                        targets: 15,
                        render: function (data) {
                            return (data['first_submitted']);
                        }
                    },
                    {
                        title: "Last Submitted",
                        width: "20%",
                        data: null,
                        targets: 16,
                        render: function (data) {
                            return (data['last_submitted']);
                        }
                    },

                    {
                        title: "Req Ship Method",
                        width: "20%",
                        data: null,
                        targets: 17,
                        render: function (data) {
                            //return (data['req_ship_method']);
                            return (data['carrier']);
                        }
                    },
                    {
                        title: "{{ $orgsettings->part ?? 'Part' }} Notes",
                        width: "10%",
                        visible: false,
                        data: null,
                        targets: 18,
                        render: function (data) {
                            return (data['part_notes']);
                        }
                    },
                    {
                        title: "{{ $orgsettings->part ?? 'Part' }} Names",
                        width: "10%",
                        visible: false,
                        data: null,
                        targets: 19,
                        render: function (data) {
                            return (data['part_description']);
                            // return 1;
                        }
                    },
                    { type: 'special', targets: [1] },
                    // {
                    //     title: "Req Ship Method",
                    //     width: "20%",
                    //     data: null,
                    //     targets: 17,
                    //     render: function (data) {
                    //         //return (data['req_ship_method']);
                    //         return (data['carrier']);
                    //     }
                    // },
                ];
                //console.log(columnDefs)
                //console.log(hidded_columns)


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

                var tableId = 'partsuser', table;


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
                        let stateStorageName = "/partorders/colResizeStateDataBoatDashboard";
                        localStorage.setItem(stateStorageName, JSON.stringify(data));

                        let length = stateStorageName.length;
                        $.ajax({
                            url: '/set-width-of-column/' + length,
                            type: 'POST',
                            data: {
                                userwidth: data,
                                type: "partdashboard",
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

                        let stateStorageName = "/partorders/colResizeStateDataBoatDashboard",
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
                createdRow: (row, data, dataIndex, cells) => {
                    if (data.status_color) {
                        $(row).css({'background-color': data.status_color, 'color': 'white'});
                        $(row).find('td:eq(1) a').css('color', 'white');
                    }
                },
                data: response,
                initComplete: function (settings) {


                },
            });

            $('#req_ship, #sel1, #filter_mfg').on('change', updateFilterInURL);
            $('#filter_notes').on('input', updateFilterInURL);
            $('#filter_parts').on('input', updateFilterInURL);

            // Reset button
            $('#reset').on('click', function () {
                // Clear all filter inputs
                $('#req_ship, #sel1, #filter_mfg').val(null).trigger('change');
                $('#filter_notes').val('');
                $('#filter_parts').val('');

                // Clear URL params
                const url = new URL(window.location.href);
                url.search = '';
                window.history.replaceState({}, '', url.toString());

                // Redraw the DataTable to reflect cleared filters
                $('#partsuser').DataTable().search('').draw();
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
            setMultiSelect('req_ship', 'req_ship');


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
                $('#partsuser').DataTable().search(searchParam).draw();
            }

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
                //table.column(5).search( val ? val : '', true, false ).draw();
                table.column(5).search( val ? '^'+val+'$' : '', true, false ).draw();
            });
            $('#filter_mfg').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Manufacturer"
            }).on('change', function(e) {
                var data = $.map( $(this).select2('data'), function( value, key ) {
                    if(value.text !== '') {
                        return $.fn.dataTable.util.escapeRegex(value.text.trim());
                    }
                });
                if (data.length === 0) {
                    console.log('yes')
                    data = [""];
                }
                var val = data.join('|');
                table.column(6).search( val ? '^'+val+'$' : '', true, false ).draw();
            });
            $('#req_ship').select2({
                multiple: true,
                closeOnSelect: false,
                placeholder: "Select Req Shipping Carrier "
            }).on('change', function(e) {
                var data = $.map( $(this).select2('data'), function( value, key ) {
                    if(value.text !== '') {
                        return $.fn.dataTable.util.escapeRegex(value.text.trim());
                    }
                });
                if (data.length === 0) {
                    console.log('yes')
                    data = [""];
                }
                var val = data.join('|');
                table.column(17).search( val ? '^'+val+'$' : '', true, false ).draw();
            });

            $('#filter_notes').keypress(function(e) {
                if ( e.keyCode == 13 ) {  // detect the enter key
                    var val = $('#filter_notes').val();
                    console.log(val);
                    table.column(18).search(val).draw();
                }
            });

            $('#filter_parts').keypress(function(e) {
                if ( e.keyCode == 13 ) {  // detect the enter key
                    var val = $('#filter_parts').val();

                    table.column(19).search(val).draw();
                }
            });



            function updateFilterInURL() {
                const params = new URLSearchParams(window.location.search);

                // Get all selected filter values
                const getMultiSelect = (id) => $(`#${id}`).val() || [];


                params.set('mfg_status', getMultiSelect('sel1').join(','));
                params.set('filter_mfg', getMultiSelect('filter_mfg').join(','));
                params.set('req_ship', getMultiSelect('req_ship').join(','));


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
                $('#partsuser').DataTable().draw();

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




                $('#editable_filter input').unbind();
                $('#editable_filter input').bind('keyup', function (e) {
                    if (e.keyCode == 13) {
                        table.search(this.value).draw();
                    }
                });


        </script>

    @endpush


@endsection
