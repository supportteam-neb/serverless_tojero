@extends('layouts.app')
@section('title', 'Create  ' .($orgsettings->part ?? 'Part').'  Order')
@section('content')

    <div class="container inner-main">
        <div class="">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <i class="fas fa-circle-notch fa-spin show-spinner"
                   style="font-size:60px;position: absolute;left: 50%;top: 50%;z-index: 9999;color: #000000;display: none"></i>
                <div class="card-header">Create {{ $orgsettings->part ?? 'Part' }} Order
                    <span class="float-right">
                        <a class="btn btn-primary green-btn" href="{{ route('part-admin-dashboard.index') }}">Back</a>
                    </span>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12">


                            <div id="delete-next">
                                <div class="form-group disabled-dealers">
                                    <strong>Dealer</strong>
                                    <select id="dealerselect" class="form-control" name="dealers" required>
                                        <option value="" disabled selected>Select Dealer</option>

                                        @foreach ($dealers as $dealer)
                                            <option value="{{$dealer->id}}" name="{{$dealer->name}}">
                                                {{$dealer->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group disabled-manufacturer" style="display: none;">
                                    <strong>Manufacturer</strong>
                                    <select id="manufacturer" class="form-control" name="manufacturer" required>
                                        <option value="" disabled selected value>Select Manufacturer</option>

                                      {{--  @foreach ($manufacturer as $key => $manufacturer)
                                            <option value="{{$manufacturer->id}}" name="{{$manufacturer->name}}">
                                                {{$manufacturer->name}}
                                            </option>
                                        @endforeach--}}
                                    </select>
                                </div>
                                <div class="form-group disabled-hull" style="display: none">
                                    <strong id="sn_label">{{ getProductName() }} SN(Optional)</strong>
                                    {{--<strong>{{ getProductName() }} SN(Optional)</strong>--}}
                                    <select id="hull_id" class="form-control" name="">Select {{ getProductName() }} SN</select>
                                </div>
                                <button type="button" class="btn btn-primary" id="next-btn" style="display: none">Next
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group" style="display: none" id="year-select">
                                        <strong>Year</strong>
                                        <select id="year_id" class="form-control" name="">Select Year</select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group" style="display: none" id="model-select">
                                        <strong>Model</strong>
                                        <select id="model_id" class="form-control" name="">Select Model</select>


                                    </div>


                                </div>

                            </div>

                            <div class="form-group" id="part-select" style="display: none">
                                <strong>{{ $orgsettings->part ?? 'Part' }}</strong>
                                <select id="part" class="form-control" name="part" style="">
                                    {{--<option value="" disabled selected value>Select Part</option>--}}
                                </select>

                                {{-- <input id="search" name="search" type="text" class="form-control" placeholder="Part Search"/>--}}
                            </div>

                            <div id="empty-message"></div>
                            <div class="form-group">
                                <label class="qty" style="display: none"><strong>Qty Ship</strong></label>
                                <input type="number" class="form-control qty" id="qty" value="1"
                                       style="display: none">
                            </div>

                            <button type="button" class="btn green-btn"
                                    style="display: none;float: right;margin-right: 5px;margin-top: 1px;"
                                    id="part-searching">
                                Advanced Search
                            </button>

                            <button style="position: inherit;right: 0px;display: none" type="button"
                                    class="btn black-btn" id="update-form">Add
                            </button>
                            <span id="showdd-image"></span>
                            <br>
                        </div>
                    </div>
                    <br>

                    <div id="part_details" class="" style="display: none">
                        <div class="table-responsive">
                            <table class="table table-on-create" id="part-table" style="">
                                <thead class="thead-dark table-bordered">
                                <tr class="">
                                    <th></th>
                                    <th>{{ $orgsettings->part ?? 'Part' }} ID</th>
                                    <th></th>
                                    <th>Desc</th>
                                    <th>Mfg {{ $orgsettings->part ?? 'Part' }} #</th>
                                    <th>Qty Req</th>
                                    {{--<th>Qty Ship</th>--}}
                                    <th>UOM</th>
                                    <th>Mfg Comment</th>
                                    <th class="price text-right">Dealer Price</th>
                                    <th class="retailprice text-right">Retail Price</th>
                                    {{--<th>Dealer Price</th>--}}
                                    {{--<th>Shipping</th>--}}
                                    <th class="text-right">Sub-Total</th>
                                </tr>
                                </thead>
                            </table>
                        </div>
                    </div>


                    <div class="row part-order-main">
                        <div class="part-manufacturer col-md-3" style="display: none">
                            <h6>Manufacturer Details</h6>
                            <div>Manufacturer:<strong id="side_manufacturer"></strong></div>
                            <div>Product({{ getProductName() }} SN):<strong id="side_hull_id"></strong></div>
                            <div>Product(Model): <strong id="side_year"></strong><strong id="side_mfg"></strong>
                                <strong id="side_model"></strong></div>
                            <div>Dealer's Order #: <input class="" type="text"
                                                          id="dir_order" placeholder="Dealer's Order #"></div>
                            {{--<div>Mfg's Order #:<input class="form-control form-control-sm" type="text"
                                                      disabled="disabled"></div>--}}
                            {{--<div>DC Order ID:</div>--}}
                            {{--<div>Status: <strong>New</strong></div>--}}
                        </div>

                        <div class="col-md-3 part-manufacturer" style="display: none">
                            <h6>Order Details</h6>
                            <div>First Submitted: <strong id="side-first-date"></strong></div>
                            <div>Last Submitted: <strong id="side-modified-date"></strong></div>
                            <div style="display: none">
                                <div>Mfg Viewed:</div>
                                <div>Mfg Pending:</div>
                                <div>Mfg Completed:</div>
                                <div>Cancelled:</div>
                            </div>

                            <div>Total Ordered Price: <strong id="todp">0.00</strong></div>
                            {{--<div>Total fulfilled dealer price: $<span id="tfdp">0.00</span></div>--}}
                        </div>
                        <div class="col-md-3">
                            <h6 style="display: none" class="hide_bill_address">Billing Address</h6>
                            <div id="show_billing" style="display:none ">

                            </div>
                        </div>
                        <div class="col-md-3">
                            <h6 style="display: none" class="hide_shipping_address">Shipping Address</h6>
                            <div id="show_shipping" style="display:none ">
                                <div class="form-group">
                                    <select id="shipping_locations" class="form-control form-control-sm" required>
                                        <option value="">Location</option>
                                        <option value="0">Default</option>
                                    </select>
                                    <div id="switch_on_off" style="border: none;"></div>
                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-sm-4">
                            <div class="" id="btn-show" style="display: none">
                                <button type="button" class="btn green-btn btn-lg-gap" id="save-later" value="off">
                                    Save
                                </button>
                                <button type="button" class="btn green-btn btn-lg-gap" id="save-later-close" value="on">
                                    Save and Close
                                </button>
                                <button type="submit" class="btn black-btn btn-lg-gap" id="save-first">Submit
                                </button>
                                <button type="button" class="btn btn-secondary btn-lg-gap red-btn" id="cancel">Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <button type="button" class="btn btn-primary" id="{{--update-form--}}" style="display: none">Add
                        </button>
                        <div class="spinner-border" role="status" style="display: none" id="loading">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <br>
                    </div>
                </div>
            </div>
        </div>
        <!--Modal -->
        <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="edit-modal-label"
             aria-hidden="true">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="edit-modal-label">Edit Qty</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="attachment-body-content">
                        <div class="card text-white bg-dark mb-0">
                            <!-- desc -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-id">Qty</label>
                                <input type="number" name="" class="form-control" id="modal-qty" required min="1"
                                       data-qty="">
                            </div>
                            <!-- /desc -->
                        </div>
                        <input type="hidden" name="part-id" class="form-control" id="part-id"
                               required>
                        <input type="hidden" name="part-old-qty" class="form-control" id="part-old-qty"
                               required>
                        <input type="hidden" name="counter-id" class="form-control" id="counter-id"
                               required>
                        <input type="hidden" name="sub_total_hidden" class="form-control" id="sub_total_hidden"
                               required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn green-btn" id="edit-submit" data-dismiss="modal">
                            Update
                        </button>
                        <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Attachment Modal -->
        <div class="modal fade" id="show-image-modal" tabindex="-1" role="dialog"
             aria-labelledby="show-image-modal-label"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="show-image-modal-label">Attachments</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="card text-white bg-dark mb-0">
                        <div class="card-body">


                            <div id="attachment"></div>


                        </div>
                    </div>


                    <div class="modal-footer">
                        <a href="/partfile/download/" id="download_attachment">
                            <button type="button" class="btn btn-primary" id="image-submit">Download All</button>
                        </a>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>

                </div>
            </div>
        </div>


        <!-- Attachment Modal -->
        <div class="modal fade" id="part-searching-modal" tabindex="-1" role="dialog"
             aria-labelledby="part-searching-modal-label"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="part-searching-modal">Parts Search</h5>
                        <button type="button" class="close close_part-search" data-dismiss="modal"
                                aria-label="Close"><span
                                aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body" id="attachment-body-content">

                        <div class="card text-white bg-dark mb-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label for="parts"><strong style="color: white;">Manufacturer</strong></label>
                                        <select id="parts" class="form-control" name="parts" required>
                                            <option value="" disabled selected value>Select Manufacturer</option>

                                            @foreach ($partsearching as $key => $manufacturer)
                                                <option value="{{$manufacturer->id}}" name="{{$manufacturer->name}}">
                                                    {{$manufacturer->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label for="years"><strong style="color: white;">Years</strong></label>
                                        <select id="partyears" class="form-control" name="partyears" required>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label for="models"><strong style="color: white;">Model</strong></label>
                                        <select id="partmodels" class="form-control" name="partmodels" required>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="models-options"><strong style="color: white;">Model
                                                Category</strong></label>
                                        <select id="part-models-options" class="form-control">
                                        </select>
                                    </div>
                                    <br/>
                                    <div class="form-group col-md-12">
                                        <table class="table" id="part_desc">
                                            <thead class="thead-dark">
                                            <tr>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th>DC {{ $orgsettings->part ?? 'Part' }} ID</th>
                                                <th>Mfg Part#</th>
                                                <th>Category</th>
                                                <th>{{ $orgsettings->part ?? 'Part' }} Description</th>
                                                <th style="width: 250px !important;">Note</th>
                                                <th>UOM</th>
                                                <th>BO</th>
                                                <th>Qty</th>
                                                <th>Price</th>
                                                <!--                                                    <th>Dealer Price</th>-->
                                                <th></th>
                                            </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>


                        </div>

                    </div>

                </div>
            </div>
        </div>
        <!-- /Attachment Modal -->
    </div>

    @push('style')
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
        <link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
        <style>

            @media (min-width: 992px) {
                .modal-lg, .modal-xl {
                    max-width: 1500px !important;
                }
            }
        </style>
    @endpush

    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>
    <script>
        const labels = @json(config('labels'));
        // Put this after bootstrap.js and jquery
        $(function () {
            // When showing a modal, increase its z-index based on how many modals are already visible
            $(document).on('show.bs.modal', '.modal', function () {
                var $visible = $('.modal:visible').not(this);
                var zIndex = 1040 + (10 * $visible.length);
                $(this).css('z-index', zIndex);
                // Move the backdrop behind this modal (and mark it so we don't touch other backdrops)
                setTimeout(function () {
                    $('.modal-backdrop').not('.modal-stack')
                        .css('z-index', zIndex - 1)
                        .addClass('modal-stack');
                }, 0);
            });

            // When any modal is hidden, if another modal is still shown, re-add body.modal-open
            $(document).on('hidden.bs.modal', '.modal', function () {
                if ($('.modal.show').length) {
                    // allow bootstrap to finish its cleanup then re-add
                    setTimeout(function () {
                        $('body').addClass('modal-open');
                    }, 0);
                }
            });
        });


        $('#manufacturer').select2();
        $('#dealers').select2();
        $('#year_id').select2();
        $('#model_id').select2();
        $(document).on('click', "#part-searching", function () {

            $('#partyears').val('');
            $('#partmodels').empty();
            $('#part-models-options').empty();
            //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
            var options = {
                'backdrop': 'static'
            };

            let manufacture = $('#manufacturer option:selected').val();
            let manufacture_text = $('#manufacturer option:selected').text();

            $('#parts')
                .empty()
                .append('<option value="" disabled selected value>Select Manufacturer</option><option value="' + manufacture + '">' + manufacture_text + '</option>')
            ;
            $('#part-searching-modal').modal(options)
        })


        $(document).on('click', ".close_part-search", function () {


            $('#part_desc').DataTable().destroy();
            $('#part_desc tbody').html('');

        })

        function format(d) {
            // `d` is the original data object for the row
            //console.log(d);
            var parent_id = d.id;
            //  console.log(parent_id);
            var childtable = '';

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: '/Parts/fetchChild',
                type: 'POST',
                async: false,
                data: {
                    part_id: parent_id,
                },
                success: function (result) {

                    childtable = result;

                }
            });

            return childtable;
            /* return '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">'+
                 '<tr>'+
                 '<td>Full name:</td>'+
                 '<td>a</td>'+
                 '</tr>'+
                 '<tr>'+
                 '<td>Extension number:</td>'+
                 '<td>b</td>'+
                 '</tr>'+
                 '<tr>'+
                 '<td>Extra info:</td>'+
                 '<td>And any further details here (images etc)...</td>'+
                 '</tr>'+
                 '</table>';*/
        }

        $(document).ready(function () {

            // Add event listener for opening and closing details
            $('#part_desc tbody').on('click', 'td.details-control', function () {
                var tr = $(this).closest('tr');
                var table = $('#part_desc').DataTable();
                var row = table.row(tr);

                // console.log(row);
                if (row.child.isShown()) {
                    // This row is already open - close it
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    // Open this row
                    table.rows().every(function () {
                        var row = this;
                        if (row.child.isShown()) {
                            row.child.hide();
                            $(this.node()).removeClass('shown');
                            // disable close child rows button
                            //   $(".close-child-rows").addClass("disable-button");
                        }
                    });
                    row.child(format(row.data())).show();
                    tr.addClass('shown');
                }
            });


            $('#parts').on('change', function () {
                var idBoat = this.value;
                //   $("#partyears").html('');
                //   $("#partmodels").html('');
                //  $("#part-models-options").html('');
                $.ajax({
                    url: '/parts/fetch-part-years',
                    type: 'POST',
                    data: {
                        manufacturer_id: idBoat,
                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (result) {
                        $('#part_description').DataTable().destroy();
                        //  $("#parts").prop("disabled", true);
                        $('#partyears').html('<option value="">Select Year</option>');
                        $.each(result, function (key, value) {
                            $("#partyears").append('<option value="' + value
                                .id + '">' + value.year + '</option>');
                        });

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        var table = $('#part_desc').DataTable({
                            "order": [[1, "asc"]],
                            "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                            processing: true,
                            serverSide: false,
                            ajax: {
                                url: "{{ route('partssearch.searchuser') }}",
                                method: 'POST',
                                data: function (d) {
                                    //  d.partmanufacture = $('#parts').val(),
                                    d.user_id = $('#dealerselect option:selected').val(),
                                    d.partmanufacture = $('#manufacturer option:selected').val(),
                                        d.search = $('input[type="search"]').val()
                                }
                            },
                            columns: [
                                {
                                    "className": 'details-control',
                                    "orderable": false,
                                    "searchable": false,
                                    "data": "parentchild",
                                    "defaultContent": ''
                                },
                                {data: 'id', name: 'id'},
                                {data: 'image', name: 'image'},
                                {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id"},
                                {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                                {data: 'category', name: 'category'},
                                {data: 'part_description', className: "description"},
                                {data: 'note', name: 'note', className: 'note'},
                                {data: 'uom', name: 'uom', className: 'uom'},
                                {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                {data: 'qty', name: 'qty'},
                                {data: 'price', name: 'price', className: 'price'},
                                {data: 'action', name: 'action', orderable: false, searchable: false},

                            ],
                            createdRow: function (row, data, dataIndex) {
                                $(row).addClass('data-row');
                            },
                        });


                    }
                });
            });


            $('#partyears').on('change', function () {
                var year_id = this.value;
                var manufacture_id = $('#parts').val();

                //   $("#partmodels").html('');
                //    $("#part-models-options").html('');
                $.ajax({
                    url: "{{url('/parts/fetch-models-parts')}}",
                    type: "POST",
                    data: {
                        year_id: year_id,
                        manufacture_id: manufacture_id,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        $('#partmodels').html('<option value="">Select Model</option>');
                        $.each(res, function (key, value) {
                            $("#partmodels").append('<option value="' + value
                                .id + '">' + value.name + '</option>');
                        });

                        //  $("#parts").prop("disabled", true);

                        $('#part_desc').DataTable().destroy();

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        var table = $('#part_desc').DataTable({
                            "order": [[1, "asc"]],
                            "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                            processing: true,
                            serverSide: false,
                            ajax: {
                                url: "{{ route('partssearch.searchuser') }}",
                                method: 'POST',
                                data: function (d) {
                                    //  d.partmanufacture = $('#parts').val(),
                                    d.user_id = $('#dealerselect option:selected').val(),
                                    d.partmanufacture = $('#manufacturer option:selected').val(),
                                        d.year_id = $('#partyears').val(),
                                        d.search = $('input[type="search"]').val()
                                }
                            },
                            columns: [
                                {
                                    "className": 'details-control',
                                    "orderable": false,
                                    "searchable": false,
                                    "data": "parentchild",
                                    "defaultContent": ''
                                },
                                {data: 'id', name: 'id'},
                                {data: 'image', name: 'image'},
                                {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id"},
                                {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                                {data: 'category', name: 'category'},
                                {data: 'part_description', className: "description"},
                                {data: 'note', name: 'note', className: 'note'},
                                {data: 'uom', name: 'uom', className: 'uom'},
                                {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                {data: 'qty', name: 'qty'},
                                {data: 'price', name: 'price', className: 'price'},
                                {data: 'action', name: 'action', orderable: false, searchable: false},

                            ],
                            createdRow: function (row, data, dataIndex) {
                                $(row).addClass('data-row');
                            },
                        });
                    }
                });
            });

            $('#partmodels').on('change', function () {

                var model_id = $('#partmodels').val();

                var year_id = $('#partyears').val();
                var manufacture_id = $('#parts').val();
                $('#part_description').DataTable().destroy();
                if (model_id != "") {
                    $.ajax({
                        url: "{{url('/product/fetch-models-parts-catalog')}}",
                        type: "POST",
                        data: {
                            year_id: year_id,
                            manufacture_id: manufacture_id,
                            model_id: model_id,
                            _token: '{{csrf_token()}}'
                        },
                        dataType: 'json',
                        success: function (res) {
                            $('#part-models-options').html('<option value="">Select Model Category</option>');
                            //  $('#models-options').append('<option value="newmodeloptions">Add New</option>');
                            $.each(res.modelsoptions, function (key, value) {
                                $("#part-models-options").append('<option value="' + value
                                    .id + '">' + value.category + '</option>');
                            });
                            //     $("#partyears").prop("disabled", true);

                            $('#part_desc').DataTable().destroy();

                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            var table = $('#part_desc').DataTable({
                                "order": [[1, "asc"]],
                                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                processing: true,
                                serverSide: false,
                                ajax: {
                                    url: "{{ route('partssearch.searchuser') }}",
                                    method: 'POST',
                                    data: function (d) {
                                        //d.partmanufacture = $('#parts').val(),
                                        d.user_id = $('#dealerselect option:selected').val(),
                                        d.partmanufacture = $('#manufacturer option:selected').val(),
                                            d.year_id = $('#partyears').val(),
                                            d.model_id = $('#partmodels').val(),
                                            d.search = $('input[type="search"]').val()
                                    }
                                },
                                columns: [
                                    {
                                        "className": 'details-control',
                                        "orderable": false,
                                        "searchable": false,
                                        "data": "parentchild",
                                        "defaultContent": ''
                                    },
                                    {data: 'id', name: 'id'},
                                    {data: 'image', name: 'image'},
                                    {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id"},
                                    {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                                    {data: 'category', name: 'category'},
                                    {data: 'part_description', className: "description"},
                                    {data: 'note', name: 'note', className: 'note'},
                                    {data: 'uom', name: 'uom', className: 'uom'},
                                    {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                                    {data: 'qty', name: 'qty'},
                                    {data: 'price', name: 'price', className: 'price'},
                                    {data: 'action', name: 'action', orderable: false, searchable: false},

                                ],
                                createdRow: function (row, data, dataIndex) {
                                    $(row).addClass('data-row');
                                },
                            });
                        }
                    });
                }
            });

            $('#part-models-options').on('change', function () {

                $('#part_desc').DataTable().destroy();

                $("#partmodels").prop("disabled", true);

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var table = $('#part_desc').DataTable({
                    "order": [[1, "asc"]],
                    "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                    processing: true,
                    serverSide: false,
                    ajax: {
                        url: "{{ route('partssearch.searchuser') }}",
                        method: 'POST',
                        data: function (d) {
                            // d.partmanufacture = $('#parts').val(),
                            d.partmanufacture = $('#manufacturer option:selected').val(),
                                d.year_id = $('#partyears').val(),
                                d.model_id = $('#partmodels').val(),
                                d.category_id = $('#part-models-options').val(),
                                d.search = $('input[type="search"]').val(),
                                d.user_id = $('#dealerselect option:selected').val()
                        }
                    },
                    columns: [
                        {
                            "className": 'details-control',
                            "orderable": false,
                            "searchable": false,
                            "data": "parentchild",
                            "defaultContent": ''
                        },
                        {data: 'id', name: 'id'},
                        {data: 'image', name: 'image'},
                        {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id"},
                        {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                        {data: 'category', name: 'category'},
                        {data: 'part_description', className: "description"},
                        {data: 'note', name: 'note', className: 'note'},
                        {data: 'uom', name: 'uom', className: 'uom'},
                        {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                        {data: 'qty', name: 'qty'},
                        {data: 'price', name: 'price', className: 'price'},
                        {data: 'action', name: 'action', orderable: false, searchable: false},

                    ],
                    createdRow: function (row, data, dataIndex) {
                        $(row).addClass('data-row');
                    },
                });
            });


            //   $('#add-item-pc').on('click', function (){
            $(document).on('click', "#add-item-pc", function () {

                $(this).addClass('parts-item-trigger-clicked');

                var el = $(".parts-item-trigger-clicked"); // See how its usefull right here?
                var row = el.closest(".data-row");

                var mfgpart = row.children(".mfg_part").text();
                //console.log($(this).attr('data-item-id'));
                var part = $(this).attr('data-item-id');
                let table_count2 = 1;
                let manufacturer = $('#parts').val();
                var backorder = row.children(".back_ordered").text();

                let dealer_id = $('#dealerselect option:selected').val();
                var desc = row.children(".description").text();

                if (backorder == "Yes") {
                    alert("The {{ $orgsettings->part ?? 'Part' }} " + desc + " is Back Ordered");
                }
                let price;

                $.ajax({
                    url: '/parts/supersedcheck',
                    type: 'POST',
                    data: {
                        part_id: part,
                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (result) {
                        let res = result.part;
                        if (res  && res.supersed == 0) {

                            if (confirm("{{ $orgsettings->part ?? 'Part' }} " + mfgpart + " has been superseded by {{ $orgsettings->part ?? 'Part' }} " + res.mfg_part + ". Would you like to add the superseding part?")) {

                                $.ajax({
                                    url: '/parts/update-table-admin/' + res.id + '/' + manufacturer + '/' + dealer_id,
                                    type: 'GET',
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function (result) {
                                        //console.log(result)
                                        $('#search').val('');
                                        let qty = 1;
                                        let existing_total = $('#todp').text().replace('$', '');
                                        let todp = (result.data.dealer_price) * qty;
                                        let total = parseFloat(existing_total) + parseFloat(todp);
                                        $('#todp').text('$' + total.toFixed(2));
                                        $('#show_shipping').css('display', 'block');
                                        $('#show_billing').css('display', 'block');

                                        let dealer_price = '$' + (result.data.dealer_price).toFixed(2);
                                        let retail_price = '$' + (result.data.retail_price).toFixed(2);
                                        let sub_total = $('#qty').val() * parseFloat(result.data.dealer_price);
                                        sub_total = '$' + sub_total.toFixed(2);
                                        let imagename = result.data.image;
                                        let image = "";
                                        if (imagename) {
                                            //  image = '<a title="' + result.data.part_description + '" target="_blank"                                                href="/partfile/download/' + result.data.id + '"><i class="fas fa-image"></i></a>';

                                            image = '<a id="show-image" data-item-id="' + result.data.id + '" title="' + result.data.part_description + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                                        }

                                        //qty.number(1);
                                        let html = '<tr class="data-row" id="tr_' + result.data.id + '">' +
                                            '<td><a id="edit-item" href="javascript:;" data-item-id="' + result.data.id + '" title="Edit"><i class="fas fa-edit"></i></a> &nbsp;' +
                                            '<a title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this))" id="part-table-delete" data-id=' + result.data.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                                            '<td class="part_option_id" style="display: none;">' + result.data.id + '</td>' +
                                            '<td class="result_id tbl_c">' + table_count + '</td>' +
                                            '<td class="image">' + image + '</td>' +
                                            '<td class="desc">' + result.data.part_description + '</td>' +
                                            '<td class="track_id"></td>' +
                                            '<td class="mfg_part">' + result.data.mfg_part + '</td>' +
                                            '<td id="qty_' + table_count + '" data-value="' + qty + '" class="qty">' + qty + '</td>' +
                                            //'<td></td>' +
                                            '<td class="uom">' + result.data.uom + '</td>' +
                                            '<td class="note">' + result.data.note + '</td>' +
                                            '<td class="price text-right" id="price_' + table_count + '">' + dealer_price + '</td>' +
                                            '<td class="retailprice text-right" id="retailprice_' + table_count + '">' + retail_price + '</td>' +
                                            //'<td class="shipping"></td>' +
                                            '<td class="sub text-right" id="sub_' + table_count + '">' + sub_total + '</td>' +
                                            '' +
                                            '' +
                                            '</tr>';

                                        $('#modal-qty').val(qty);

                                        $('#part-table').append(html);
                                        $('#btn-show').css('display', 'block');
                                        $('.hide_bill_address').css('display', 'block');
                                        $('.hide_shipping_address').css('display', 'block');

                                        table_count2++;
                                    },
                                    error: function (jqXHR, textStatus, errorThrown) {
                                        alert(jqXHR.responseText);
                                        $('#search').val('');
                                    },
                                });

                            }

                        } else {

                            $.ajax({
                                url: '/parts/update-table-admin/' + part + '/' + manufacturer + '/' + dealer_id,
                                type: 'GET',
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function (result) {
                                    //console.log(result)
                                    $('#search').val('');
                                    let qty = 1;
                                    let existing_total = $('#todp').text().replace('$', '');
                                    let todp = (result.data.dealer_price) * qty;
                                    let total = parseFloat(existing_total) + parseFloat(todp);
                                    $('#todp').text('$' + total.toFixed(2));
                                    $('#show_shipping').css('display', 'block');
                                    $('#show_billing').css('display', 'block');

                                    let dealer_price = '$' + (result.data.dealer_price).toFixed(2);
                                    let retail_price = '$' + (result.data.retail_price).toFixed(2);
                                    let sub_total = $('#qty').val() * parseFloat(result.data.dealer_price);
                                    sub_total = '$' + sub_total.toFixed(2);
                                    let imagename = result.data.image;
                                    let image = "";
                                    if (imagename) {
                                        //  image = '<a title="' + result.data.part_description + '" target="_blank"                                                href="/partfile/download/' + result.data.id + '"><i class="fas fa-image"></i></a>';

                                        image = '<a id="show-image" data-item-id="' + result.data.id + '" title="' + result.data.part_description + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                                    }

                                    //qty.number(1);
                                    let html = '<tr class="data-row" id="tr_' + result.data.id + '">' +
                                        '<td><a id="edit-item" href="javascript:;" data-item-id="' + result.data.id + '" title="Edit"><i class="fas fa-edit"></i></a> &nbsp;' +
                                        '<a title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this))" id="part-table-delete" data-id=' + result.data.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                                        '<td class="part_option_id" style="display: none;">' + result.data.id + '</td>' +
                                        '<td class="result_id tbl_c">' + table_count + '</td>' +
                                        '<td class="image">' + image + '</td>' +
                                        '<td class="desc">' + result.data.part_description + '</td>' +
                                        '<td class="mfg_part">' + result.data.mfg_part + '</td>' +
                                        '<td id="qty_' + table_count + '" data-value="' + qty + '" class="qty">' + qty + '</td>' +
                                        //'<td></td>' +
                                        '<td class="uom">' + result.data.uom + '</td>' +
                                        '<td class="note">' + result.data.note + '</td>' +
                                        '<td class="price text-right" id="price_' + table_count + '">' + dealer_price + '</td>' +
                                        '<td class="retailprice text-right" id="retailprice_' + table_count + '">' + retail_price + '</td>' +
                                        //'<td class="shipping"></td>' +
                                        '<td class="sub text-right" id="sub_' + table_count + '">' + sub_total + '</td>' +
                                        '' +
                                        '' +
                                        '</tr>';

                                    $('#modal-qty').val(qty);

                                    $('#part-table').append(html);
                                    $('#btn-show').css('display', 'block');
                                    $('.hide_bill_address').css('display', 'block');
                                    $('.hide_shipping_address').css('display', 'block');

                                    table_count2++;
                                },
                                error: function (jqXHR, textStatus, errorThrown) {
                                    alert(jqXHR.responseText);
                                    $('#search').val('');
                                },
                            });
                        }
                    }
                });


            });
        });

        // $('#part').select2({
        //     selectOnClose: true,
        // });
        $('#hull_id').select2({
            ajax: {
                url: '/parts/hull-searchadmin',
                type: 'POST',
                dataType: 'json',
                delay: 250,
                xhrFields: {
                    withCredentials: true
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: function (params) {
                    return {
                        manufacture: $('#manufacturer option:selected').text().trim(),
                        searchTerm: params.term
                    };
                },
                processResults: function (response) {
                    return { results: response };
                }
            }
        });

        $('#part').select2({
            ajax: {
                url: '/parts/search-product-parts',
                type: "post",
                dataType: 'json',
                delay: 400,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: function (params) {
                    let manufacture = $('#manufacturer option:selected').val();
                    let manufacture_text = $('#manufacturer option:selected').text();
                    let order_id = $('#hull_id').val();
                    let year_id = $('#year_id').val();
                    let model_id = $('#model_id').val();
                    return {
                        manufacturer_id: manufacture,
                        manufacture_text: manufacture_text.trim(),
                        order_id: order_id,
                        year_id: year_id,
                        model_id: model_id,
                        searchTerm: params.term || "", // search term
                        page: params.page || 1
                    };
                },
                processResults: function (response, params) {
                    var page = params.page || 1;
                    return {
                        results: response.results,
                        pagination: {
                            more: (page * 30) < response.total_count,
                        }

                    };


                },
                cache: true
            }
        });

        $('#part').on("change", function (e) {

            //  $('#part').on('select2:close', function(e) {

            //console.log($(this).text());
            e.preventDefault();
            //  var part_id = e.params.args.data.id;
            var part_id = $(this).val();
            var mf = $.trim($(this).text());
            var mfg = mf.split(" ");
            const lastItem = mfg.pop();
            if (lastItem === "Yes") {
                alert("The {{ $orgsettings->part ?? 'Part' }} " + mf + " is Back Ordered");
            }
            $.ajax({
                url: '/parts/supersedcheck',
                type: 'POST',
                data: {
                    part_id: part_id,
                },
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (result) {

                    let res = result.part;

                    e.preventDefault();
                    if(res && res.supersed === 0)
                    {

                        if (confirm("{{ $orgsettings->part ?? 'Part' }} "+mfg[0]+" has been superseded by {{ $orgsettings->part ?? 'Part' }} "+res.mfg_part+". Would you like to add the superseding {{ $orgsettings->part ?? 'Part' }}?")) {
                            $("#part").append('<option value="'+res.id+'">'+res.mfg_part + ' ' + res.part_description + ' ('+ res.uom +')</option>');
                            $('#part').val(res.id).trigger('change');

                        }
                        else {
                            $('#part').empty().trigger("change");
                            //$("#part").append('<option value="0"></option>');
                            // $('#part').val(0).trigger('change');
                        }

                        if(result.catalog_image || result.model_image)
                        {
                            $('#showdd-image').html('<a id="show-image" data-item-id="'+res.id+'" title="" style="margin: 0 auto;display: inline;cursor: pointer"><i class="fas fa-paperclip"></i></a>')
                        }else {
                            $('#showdd-image').html('');
                        }
                    }else {

                        if(result.catalog_image || result.model_image)
                        {
                            $('#showdd-image').html('<a id="show-image" data-item-id="'+part_id+'" title="" style="margin: 0 auto;display: inline;cursor: pointer"><i class="fas fa-paperclip"></i></a>')
                        }else {
                            $('#showdd-image').html('');
                        }
                    }


                }
            });
        });

        /*  $("#search").autocomplete({
              source: function (request, response) {
                  var keyword = jQuery("#search").val();
                  let val = $('#manufacturer option:selected').val();
                  let prepare_hull_id = $('#hull_id').val();
                  var data = {'search_data': keyword, 'manufacturer_id': val, 'hull_id': prepare_hull_id,};
                  $.ajax({
                      url: '/api/part-search',
                      type: 'POST',
                      dataType: 'json',
                      data: data,
                      headers: {
                          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                      },
                      success: function (result) {
                          var resp = $.map(result.part, function (obj) {
                              return obj.mfg_part + ' - ' + obj.part_description + ' - ' + obj.uom;
                          });
                          response(resp);
                      }
                  });
              },
              minLength: 2,
              minChars: 1,
              maxShowItems: 5,
              response: function (event, ui) {
                  if (ui.content.length === 0) {
                      $("#empty-message").text("No results found");
                  } else {
                      $("#empty-message").empty();
                  }
              }
          })*/

        let user_id;
        let date = new Date();
        let strDate = date.getFullYear() + '/' + (date.getMonth() + 1) + '/' + date.getDate();
        let strDateTime = date.getFullYear() + '/' + (date.getMonth() + 1) + '/' + date.getDate() + ' ' + date.getHours() + ':' + date.getMinutes() + ':' + date.getSeconds();

        //
        $('#shipping_locations').on('change', function () {
            $('#switch_on_off').empty();
            let address_value = $('#shipping_locations :selected').val();
            //console.log(address_value);
            if (address_value == '') {
                address_value = -1;
            }
            let v = $('#shipping_locations').data('carrier');
            //console.log(v)
            //console.log($(this).data('carrier'));
            let dealer_id = $('#dealerselect :selected').val();
            $.ajax({
                url: '/product/change-shipping-address-admin/' + dealer_id,
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (result) {
                    //console.log(result)
                    var method = typeof result.carrier == 'undefined' ? 'UPS' : result.carrier;
                    var comment = typeof result.comment == 'undefined' ? '-' : result.comment;
                    let values = '<div>Shipping Name: <strong>' + result.shipping_name + '</strong></div>' +
                        '<div>Address: <strong>' + (result.address) + '</strong></div>' +
                        '<div>City: <strong>' + result.city + '</strong></div>' +
                        '<div>State: <strong>' + result.state + '</strong></div>' +
                        '<div>Country: <strong>' + result.co + '</strong></div>' +
                        '<div>Zip: <strong>' + result.zip + '</strong></div>' +
                        '<div>Phone: <strong>' + result.phone + '</strong></div>' +
                        '<div>Method: <strong>' + method + '</strong></div>';
                    $('#switch_on_off').append(values)
                }
            });
        });

        //

        /* function hullId(option) {

             $.ajax({
                 url: '/api/part-hull-id',
                 type: 'post',
                 dataType: 'json',
                 headers: {
                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                 },
                 data: {
                     option: option,
                 },
                 success: function (result) {
                     $("#hull_id").append('<option></option>');
                     $.each(result, function (key, value) {
                         $("#hull_id").append('<option value="' + value.order_id + '">' + value.hull_id + '</option>');
                     });
                 }
             });
         }*/

        $('#manufacturer').on('change', function () {

            const manufacturer = $('#manufacturer option:selected').text().trim();

            $('.disabled-hull').show();
            $('#next-btn').show();

            $('#side_manufacturer')
                .text(manufacturer)
                .css('font-weight', 'bold');

            $(this).prop('disabled', true);

            let labelText = 'Serial Number (Optional)';

            if (manufacturer === 'Tige') {
                labelText = (labels.hull_label ?? 'Hull SN') + ' (Optional)';
            } else if (manufacturer === 'Indmar') {
                labelText = (labels.engine_label ?? 'Engine SN') + ' (Optional)';
            }

            // Update label
            $('#sn_label').text(labelText);

            // Reset + update Select2 placeholder
         /*   $('#hull_id')
                .val(null)
                .trigger('change')
                .select2({
                    placeholder: labelText,
                    allowClear: true,
                    width: '100%'
                });*/
        });


        $('#dealerselect').select2();

        $('#dealerselect').on('change', function () {
            let dealer_id = $(this).val();

            if (!dealer_id) return;



            // Disable dealer select after choosing
            $(this).prop('disabled', true);

            // Fetch boats for selected dealer
            $.ajax({
                url: `/dealer/${dealer_id}/parts`,
                type: 'GET',
                success: function (boats) {
                    let $boatsDropdown = $('#manufacturer');
                    $boatsDropdown.empty();
                    $boatsDropdown.append('<option value="">Select {{$product_name}}</option>');

                    if (boats.length > 0) {
                        $.each(boats, function (index, boat) {
                            $boatsDropdown.append(`<option value="${boat.id}">${boat.name}</option>`);
                        });
                        $boatsDropdown.prop('disabled', false);
                    } else {
                        $boatsDropdown.append('<option value="" disabled>No parts available</option>');
                        $boatsDropdown.prop('disabled', true);
                    }
                }
            });

            $.ajax({
                url: '/parts/fetch-billing-shipping',
                type: 'POST',
                data: {
                    dealer_id: dealer_id,
                },
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (result) {

                    $('#show_billing').html(result.billing);
                }
            });

            $('.disabled-manufacturer').css('display', 'block');
        });

        $('#dealers').on('change', function () {

            let selected = $(this).find('option:selected').text();

            var dealer_id = this.value;

            $.ajax({
                url: '/parts/fetch-billing-shipping',
                type: 'POST',
                data: {
                    dealer_id: dealer_id,
                },
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (result) {

                    $('#show_billing').html(result.billing);
                }
            });

            $('.disabled-manufacturer').show();

            $(this).prop('disabled', true);



        });

        $('#next-btn').on('click', function () {

            $(this).remove();
            $('#loading').show();

            $('#hull_id').attr('disabled', 'disabled');
            //$('#show-qty').css('display', 'block');


            $(this).prop('display', 'none');
            $('#side_hull_id').html(' ' + $('#hull_id :selected').text()).css('font-weight', 'bold');

            let val = $('#manufacturer option:selected').val();
            let prepare_hull_id = $('#hull_id').val();

            if (prepare_hull_id != null) {
                $('#update-form').css('display', 'block');
                $('#part-searching').css('display', 'block');

                $.ajax({
                    type: 'POST',
                    url: '/parts/part-search-admin',
                    data: {
                        manufacturer_id: val,
                        hull_id: prepare_hull_id,
                        dealer_id:$('#dealerselect option:selected').val(),
                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (result) {
                        //console.log(result)
                        //$('#part').css('display', 'block');


                        //$("#part").append('<option>Select Part</option>');
                        //  $.each(result.part, function (key, value) {
                        //$('#manufacturer').remove();
                        //$('.disabled-hull').remove();
                        //  let name = value.mfg_part + ' - ' + value.part_description + ' (' + value.uom + ')';
                        //  $("#part").append('<option value="' + value.id + '">' + name + '</option>');


                        user_id = result.user_id;
                        $('#part-text-box').show();
                        $('#loading').remove();
                        $('#part-select').show();
                        $('#part_details').show();
                        $('.qty').css('display', 'block');
                        $('.part-manufacturer').show();
                        //     });

                        $('#side_year').text(result.boat.year).css('font-weight', 'bold');
                        $('#side_mfg').text($('#manufacturer option:selected').text()).css('font-weight', 'bold');
                        $('#side_model').text(result.boat.model).css('font-weight', 'bold');


                        $('#side-first-date').text(strDateTime).css('font-weight', 'bold');
                        $('#side-modified-date').text(strDateTime).css('font-weight', 'bold');

                        //console.log(result.address)
                        //Shipping Address
                        let show_shipping = $('#shipping_locations');
                        let option = result.new_address;
                        $.each(result.address, function (key, value) {
                            option = $("<option/>", {
                                value: value.method,
                                text: value.shipping_name,
                                'data-carrier': value.method
                            });
                            //option = option.replace(/_/g, ' ');
                            show_shipping.append(option);
                        });
                        //Billing Address
                        $('#bcn').html(result.billing.shipping_name);
                        $('#bad').html(result.billing.address);
                        $('#bct').html(result.billing.city);
                        $('#sta').html(result.billing.sn);
                        $('#country').html(result.billing.country);
                        $('#zip').html(result.billing.zip);
                        $('#pn').html(result.billing.phone);
                    }

                });

            } else {


                $('#loading').remove();
                let manufacture_id = $('#manufacturer option:selected').val();
                $("#model_id").html('');
                $.ajax({
                    url: '/parts/fetch-part-years',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        manufacturer_id: manufacture_id,
                    },
                    success: function (result) {

                        $('#year_id').html('<option value="">Select Year</option>');
                        $.each(result, function (key, value) {
                            $("#year_id").append('<option value="' + value
                                .id + '">' + value.year + '</option>');
                        });

                    }
                });
                $('#year-select').css('display', 'block');
                $('#model-select').css('display', 'block');
                //  $('#model-btn').css('display', 'block');


                // $(this).remove();
                $('#loading').show();

                $('#hull_id').attr('disabled', 'disabled');
                //  $('#year_id').attr('disabled', 'disabled');
                // $('#model_id').attr('disabled', 'disabled');
                //$('#show-qty').css('display', 'block');


                $(this).prop('display', 'none');
                $('#side_hull_id').html(' ' + $('#hull_id :selected').text()).css('font-weight', 'bold');

                let manufacturer_id = $('#manufacturer option:selected').val();
                let year_id = $('#year-select option:selected').val();
                let model_id = $('#model-select option:selected').val();

                $('#update-form').css('display', 'block');
                $('#part-searching').css('display', 'block');
                $.ajax({
                    type: 'POST',
                    url: '/product/part-search-nohullid-admin',
                    data: {
                        manufacturer_id: manufacturer_id,
                        year_id: year_id,
                        model_id: model_id,
                        dealer_id:$('#dealerselect option:selected').val(),
                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (result) {


                        user_id = result.user_id;
                        $('#part-text-box').show();
                        $('#loading').remove();
                        $('#part-select').show();
                        $('#part_details').show();
                        $('.qty').css('display', 'block');
                        $('.part-manufacturer').show();
                        //     });

                        $('#side_year').text(result.boat.year).css('font-weight', 'bold');
                        $('#side_mfg').text($('#manufacturer option:selected').text()).css('font-weight', 'bold');
                        $('#side_model').text(result.boat.model).css('font-weight', 'bold');


                        $('#side-first-date').text(strDateTime).css('font-weight', 'bold');
                        $('#side-modified-date').text(strDateTime).css('font-weight', 'bold');

                        //console.log(result.address)
                        //Shipping Address
                        let show_shipping = $('#shipping_locations');
                        let option = result.new_address;
                        $.each(result.address, function (key, value) {
                            option = $("<option/>", {
                                value: value.method,
                                text: value.shipping_name,
                                'data-carrier': value.method
                            });
                            //option = option.replace(/_/g, ' ');
                            show_shipping.append(option);
                        });
                        //Billing Address
                        $('#bcn').html(result.billing.shipping_name);
                        $('#bad').html(result.billing.address);
                        $('#bct').html(result.billing.city);
                        $('#sta').html(result.billing.sn);
                        $('#country').html(result.billing.country);
                        $('#zip').html(result.billing.zip);
                        $('#pn').html(result.billing.phone);
                    }

                });


            }


        });

        $('#year_id').on('change', function () {
            let year_id = $('#year_id option:selected').val();
            let manufacture_id = $('#manufacturer option:selected').val();
            $.ajax({
                url: '/parts/fetch-models-parts',
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    year_id: year_id,
                    manufacture_id: manufacture_id,
                },
                success: function (res) {

                    console.log(res);
                    $('#model-select').css('display', 'block');

                    $('#model_id').html('<option value="">Select Model</option>');
                    $.each(res, function (key, value) {
                        $("#model_id").append('<option value="' + value
                            .id + '">' + value.name + '</option>');
                    });
                    $('#model-btn').css('display', 'none');
                }
            });
        });


        $('#model-btn').on('click', function () {

            // $(this).remove();
            $('#loading').show();

            $('#hull_id').attr('disabled', 'disabled');
            //  $('#year_id').attr('disabled', 'disabled');
            // $('#model_id').attr('disabled', 'disabled');
            //$('#show-qty').css('display', 'block');


            $(this).prop('display', 'none');
            $('#side_hull_id').html(' ' + $('#hull_id :selected').text()).css('font-weight', 'bold');

            let manufacturer_id = $('#manufacturer option:selected').val();
            let year_id = $('#year-select option:selected').val();
            let model_id = $('#model-select option:selected').val();

            $('#update-form').css('display', 'block');
            $('#part-searching').css('display', 'block');
            $.ajax({
                type: 'POST',
                url: '/product/part-search-nohullid-admin',
                data: {
                    manufacturer_id: manufacturer_id,
                    year_id: year_id,
                    model_id: model_id,
                    dealer_id:$('#dealerselect option:selected').val(),
                },
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (result) {


                    user_id = result.user_id;
                    $('#part-text-box').show();
                    $('#loading').remove();
                    $('#part-select').show();
                    $('#part_details').show();
                    $('.qty').css('display', 'block');
                    $('.part-manufacturer').show();
                    //     });

                    $('#side_year').text(result.boat.year).css('font-weight', 'bold');
                    $('#side_mfg').text($('#manufacturer option:selected').text()).css('font-weight', 'bold');
                    $('#side_model').text(result.boat.model).css('font-weight', 'bold');


                    $('#side-first-date').text(strDateTime).css('font-weight', 'bold');
                    $('#side-modified-date').text(strDateTime).css('font-weight', 'bold');

                    //console.log(result.address)
                    //Shipping Address
                    let show_shipping = $('#shipping_locations');
                    let option = result.new_address;
                    $.each(result.address, function (key, value) {
                        option = $("<option/>", {
                            value: value.method,
                            text: value.shipping_name,
                            'data-carrier': value.method
                        });
                        //option = option.replace(/_/g, ' ');
                        show_shipping.append(option);
                    });
                    //Billing Address
                    $('#bcn').html(result.billing.shipping_name);
                    $('#bad').html(result.billing.address);
                    $('#bct').html(result.billing.city);
                    $('#sta').html(result.billing.sn);
                    $('#country').html(result.billing.country);
                    $('#zip').html(result.billing.zip);
                    $('#pn').html(result.billing.phone);
                }

            });


        });

        let table_count = 1;
        $('#update-form').on('click', function () {


            let part_id = $('#part').val();
            if (part_id < 1) {
                alert('Please select a Part');
                return false;
            }

            if ($('#qty').val().length === 0) {
                alert('Please Enter Quantity');
                return false;
            }
            //let text = $('#part :selected').text();
            let text = $('#part').val();
            let manufacturer = $('#manufacturer').val();
            let dealer_id = $('#dealerselect option:selected').val();
            let part = text.split(' - ')[0];
            let price;

            $.ajax({
                url: '/parts/update-table-admin/' + part + '/' + manufacturer + '/' + dealer_id,
                type: 'GET',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (result) {
                    //console.log(result)
                    $('#search').val('');
                    let qty = $('#qty').val();
                    let existing_total = $('#todp').text().replace('$', '');
                    let todp = (result.data.dealer_price) * qty;
                    let total = parseFloat(existing_total) + parseFloat(todp);
                    $('#todp').text('$' + total.toFixed(2));
                    $('#show_shipping').css('display', 'block');
                    $('#show_billing').css('display', 'block');

                    let dealer_price = '$' + (result.data.dealer_price).toFixed(2);
                    let retail_price = '$' + (result.data.retail_price).toFixed(2);
                    let sub_total = $('#qty').val() * parseFloat(result.data.dealer_price);
                    sub_total = '$' + sub_total.toFixed(2);
                    let imagename = result.data.image;
                    let image = "";
                    if (imagename) {
                        //  image = '<a title="' + result.data.part_description + '" target="_blank"                                                href="/partfile/download/' + result.data.id + '"><i class="fas fa-image"></i></a>';

                        image = '<a id="show-image" data-item-id="' + result.data.id + '" title="' + result.data.part_description + '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';

                    }

                    let back_order = result.data.back_ordered;
                    let color = "white";
                    if (back_order == "Yes") {
                        color = "red";
                    }

                    //qty.number(1);
                    let html = '<tr class="data-row" id="tr_' + result.data.id + '">' +
                        '<td><a id="edit-item" href="javascript:;" data-item-id="' + result.data.id + '" title="Edit"><i class="fas fa-edit"></i></a> &nbsp;' +
                        '<a title="Delete" href="javascript:;" onclick="return deletePartTableRow($(this))" id="part-table-delete" data-id=' + result.data.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                        '<td class="part_option_id" style="display: none;">' + result.data.id + '</td>' +
                        '<td class="result_id tbl_c">' + table_count + '</td>' +
                        '<td class="image">' + image + '</td>' +
                        '<td class="desc">' + result.data.part_description + '</td>' +
                        '<td class="mfg_part">' + result.data.mfg_part + '</td>' +
                        '<td id="qty_' + table_count + '" data-value="' + qty + '" class="qty" style="background: ' + color + '">' + qty + '</td>' +
                        //'<td></td>' +
                        '<td class="uom">' + result.data.uom + '</td>' +
                        '<td class="note">' + result.data.note + '</td>' +
                        '<td class="price text-right" id="price_' + table_count + '">' + dealer_price + '</td>' +
                        '<td class="retailprice text-right" id="retailprice_' + table_count + '">' + retail_price + '</td>' +
                        //'<td class="shipping"></td>' +
                        '<td class="sub text-right" id="sub_' + table_count + '">' + sub_total + '</td>' +
                        '' +
                        '' +
                        '</tr>';

                    $('#modal-qty').val(qty);

                    $('#part-table').append(html);
                    $('#btn-show').css('display', 'block');
                    $('.hide_bill_address').css('display', 'block');
                    $('.hide_shipping_address').css('display', 'block');

                    table_count++;
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert(jqXHR.responseText);
                    $('#search').val('');
                },
            });

        });


        function deletePartTableRow(_this) {

            let existing_total = $('#todp').text().replace('$', '');

            var row = $(_this).closest(".data-row");
            var quantity = row.children(".qty").text();
            var price = row.children(".price").text().replace('$', '');

            var p = parseFloat(price) * parseInt(quantity);

            var final_total = existing_total - p;

            if (final_total < 0) {
                $('#todp').text(0);
            } else {
                $('#todp').text(('$' + final_total.toFixed(2)));
            }

            $(_this).closest('tr').remove();

            let rowCount = $('#part-table tr').length;
            if (rowCount > 1) {
                $('#btn-show').css('display', 'block');
                $('#show_billing').css('display', 'block');
                $('#show_shipping').css('display', 'block');
            } else {
                $('#btn-show').css('display', 'none');
                $('#show_billing').css('display', 'none');
                $('#show_shipping').css('display', 'none');
            }
        }

        $('#cancel').on('click', function () {
            //location.reload();
            location.href = '/part-admin-dashboard';
        });

        $('#save-later').on('click', function () {
            let data = [];
            let final_amount = [];

            // if ($('#shipping_locations').val().length == '') {
            //     alert('Please Select Shipping Carrier')
            //     return false;
            // }

            $('#part-table tr').each(function (index) {
                data.push({
                    mfg_part: $(this).find('.mfg_part').text(),
                    desc: $(this).find('.desc').text(),
                    qty: $(this).find('.qty').text(),
                    uom: $(this).find('.uom').text(),
                    note: $(this).find('.note').text(),
                    dealer_price: ($(this).find('.price').text().replace('$', '')),
                    retail_price: ($(this).find('.retailprice').text().replace('$', '')),
                    shipping: $(this).find('.shipping').text(),
                    inv: $(this).find('.inv').text(),
                    id: $(this).find('.part_option_id').text(),
                });

                final_amount = parseFloat($('#todp').text().replace('$', ''));
            });
            //console.log(data)

            //if (confirm('Are you sure you want to save the data for later?')) {
            //location.href = '/add-parts-order';

            let year_id = $('#year_id').val();
            let model_id = $('#model_id').val();
            let year_name = $('#side_year').text();
            let model_name = $('#side_model').text();

            let dealer_id = $('#dealerselect option:selected').val();

            if (year_name == "" && year_id != "") {
                if ($('#year_id :selected').text() != "Select Year") {
                    year_name = $('#year_id :selected').text();
                }
            }
            if (model_name == "" && model_name != "Select Model" && model_id != "Select Model") {

                if ($('#model_id :selected').text() != "Select Model") {
                    model_name = $('#model_id :selected').text();

                }
            }

            if ($('#model_id :selected').text() != "Select Model") {

                model_id = $('#model_id').val();

            }

            $.ajax({
                url: '/product/new-order-table-admin',
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    data: data,
                    manufacturer_id: parseInt($('#manufacturer').val()),
                    manufacturer_name: $('#manufacturer').find('option:selected').text(),
                    final_amount: final_amount,
                    dir_order: $('#dir_order').val(),
                    hull_id: $('#hull_id :selected').text(),
                    year: year_name,
                    model: model_name,
                    first_submitted: strDateTime,
                    last_submitted: strDateTime,
                    shipping_locations: $('#shipping_locations :selected').data('carrier'),
                    year_id: year_id,
                    model_id: model_id,
                    close: $(this).attr('value'),
                    dealer_id:dealer_id,
                },
                success: function (result) {
                    $('body').css('background', 'transparent');
                    alert('{{ $orgsettings->part ?? 'Part' }} Order Saved successfully.');
                    location.href = '/part-admin-dashboard/' + result + '/edit';
                    //console.log(result);
                },
            });
            //}

        });
        $('#save-later-close').on('click', function () {
            let data = [];
            let final_amount = [];

            // if ($('#shipping_locations').val().length == '') {
            //     alert('Please Select Shipping Carrier')
            //     return false;
            // }

            $('#part-table tr').each(function (index) {
                data.push({
                    mfg_part: $(this).find('.mfg_part').text(),
                    desc: $(this).find('.desc').text(),
                    qty: $(this).find('.qty').text(),
                    uom: $(this).find('.uom').text(),
                    note: $(this).find('.note').text(),
                    dealer_price: ($(this).find('.price').text().replace('$', '')),
                    retail_price: ($(this).find('.retailprice').text().replace('$', '')),
                    shipping: $(this).find('.shipping').text(),
                    inv: $(this).find('.inv').text(),
                    id: $(this).find('.part_option_id').text(),
                });

                final_amount = parseFloat($('#todp').text().replace('$', ''));
            });
            //console.log(data)

            //if (confirm('Are you sure you want to save the data for later?')) {
            //location.href = '/add-parts-order';

            let year_id = $('#year_id').val();
            let model_id = $('#model_id').val();
            let year_name = $('#side_year').text();
            let model_name = $('#side_model').text();
            let dealer_id = $('#dealerselect option:selected').val();

            if (year_name == "" && year_id != "") {
                if ($('#year_id :selected').text() != "Select Year") {
                    year_name = $('#year_id :selected').text();
                }
            }
            if (model_name == "" && model_name != "Select Model" && model_id != "Select Model") {

                if ($('#model_id :selected').text() != "Select Model") {
                    model_name = $('#model_id :selected').text();

                }
            }

            if ($('#model_id :selected').text() != "Select Model") {

                model_id = $('#model_id').val();

            }

            $.ajax({
                url: '/product/new-order-table-admin',
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    data: data,
                    manufacturer_id: parseInt($('#manufacturer').val()),
                    manufacturer_name: $('#manufacturer').find('option:selected').text(),
                    final_amount: final_amount,
                    dir_order: $('#dir_order').val(),
                    hull_id: $('#hull_id :selected').text(),
                    year: year_name,
                    model: model_name,
                    first_submitted: strDateTime,
                    last_submitted: strDateTime,
                    shipping_locations: $('#shipping_locations :selected').data('carrier'),
                    year_id: year_id,
                    model_id: model_id,
                    close: $(this).attr('value'),
                    dealer_id: dealer_id,
                },
                success: function (result) {
                    $('body').css('background', 'transparent');
                    alert('{{ $orgsettings->part ?? 'Part' }} Order Saved successfully.');
                    location.href = '/part-admin-dashboard'
                    //console.log(result);
                },
            });
            //}

        });

        $('#save-first').on('click', function () {
            let data = [];
            let final_amount = [];

            if ($('#shipping_locations').val().length == '') {
                alert('Please Select Shipping Address')
                return false;
            }
            let year_id = $('#year_id').val();
            let model_id = $('#model_id').val();
            let year_name = $('#side_year').text();
            let model_name = $('#side_model').text();
            let dealer_id = $('#dealerselect option:selected').val();
            if (year_name == "") {
                if ($('#year_id :selected').text() != "Select Year") {
                    year_name = $('#year_id :selected').text();
                }
            }
            if (model_name == "") {
                if ($('#model_id :selected').text() != "Select Model") {
                    model_name = $('#model_id :selected').text();
                }
            }

            $('#part-table tr').each(function (index) {
                data.push({
                    mfg_part: $(this).find('.mfg_part').text(),
                    desc: $(this).find('.desc').text(),
                    qty: $(this).find('.qty').text(),
                    uom: $(this).find('.uom').text(),
                    note: $(this).find('.note').text(),
                    dealer_price: ($(this).find('.price').text().replace('$', '')),
                    retail_price: ($(this).find('.retailprice').text().replace('$', '')),
                    shipping: $(this).find('.shipping').text(),
                    inv: $(this).find('.inv').text(),
                    id: $(this).find('.part_option_id').text(),
                });

                final_amount = parseFloat($('#todp').text().replace('$', ''));
            });
            //console.log(data)

            if (confirm('Are you sure you want to Submit the {{ $orgsettings->part ?? 'Part' }} Order?')) {
                //location.href = '/add-parts-order';
                $("body").css("opacity", "0.5");
                $(".show-spinner").css('display', 'block');
                $("#edit-save-submit").attr("disabled", true);
                $.ajax({
                    url: '/product/save-order-table-admin',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        data: data,
                        manufacturer_id: parseInt($('#manufacturer').val()),
                        manufacturer_name: $('#manufacturer').find('option:selected').text(),
                        final_amount: final_amount,
                        dir_order: $('#dir_order').val(),
                        hull_id: $('#hull_id :selected').text(),
                        // year: $('#side_year').text(),
                        //model: $('#side_model').text(),
                        first_submitted: strDateTime,
                        last_submitted: strDateTime,
                        shipping_locations: $('#shipping_locations :selected').data('carrier'),
                        year_id: year_id,
                        model_id: model_id,
                        year: year_name,
                        model: model_name,
                        dealer_id: dealer_id,
                    },
                    success: function (result) {
                        //console.log(result)
                        alert('{{ $orgsettings->part ?? 'Part' }} Order Submitted successfully.');
                        window.location.href = '/part-admin-dashboard';

                        // setTimeout(function () {
                        //     window.location.href = '/add-parts-order';
                        // }, 1000);

                    },

                });
            }
        });

        $(document).ready(function () {

            $('#show-image-modal').on('hide.bs.modal', function () {
                $('.show-image-trigger-clicked').removeClass('show-image-trigger-clicked')
                //  $("#modelformoptions").trigger("reset");
                $('#attachment').html('');
            })


            $(document).on('click', "#edit-item", function () {

                $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#edit-modal').modal(options);
            });

            $('#edit-modal').on('show.bs.modal', function (event) {

                var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                var row = el.closest(".data-row");
                var quantity = row.children(".qty").text();
                var partid = row.children(".result_id").text();
                var counter_id = row.children(".tbl_c").text();
                var sub_total_count = row.children(".c").text();
                //console.log(counter_id);

                // fill the data in the input fields
                $("#modal-qty").val(quantity);
                $("#part-id").val(partid);
                $("#part-old-qty").val(quantity);
                $("#counter-id").val(counter_id);
                $("#sub_total_hidden").val(sub_total_count);

            });

            // on modal hide
            $('#edit-modal').on('hide.bs.modal', function () {
                $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                $("#edit-form").trigger("reset");
            })
        });

        $('#edit-submit').on('click', function () {

            var quanity_value = $("#modal-qty").val();
            if (quanity_value < 1) {
                alert('Please enter value greater than or equals to Zero(0)');
                return false;
            }
            var old_quantity = $("#part-old-qty").val();
            var part_id = $("#part-id").val();
            var counter_id = $("#counter-id").val();

            var sub_total_count = $("#sub_total_hidden").val();

            $("#qty_" + counter_id).html(quanity_value);
            let data = [];

            let final_amount = "0";
            let sub_price = "0";

            $('#part-table tr').each(function (index) {


                var qty = $(this).find('.qty').text();

                if (qty != "") {

                    var price = ($(this).find('.price').text().replace('$', ''));

                    var p = parseFloat(price) * parseInt(qty);

                    final_amount = parseFloat(final_amount) + parseFloat(p);

                }
            });

            var price_sub = $("#price_" + counter_id).text().replace('$', '');

            sub_price = parseFloat(price_sub) * parseInt(quanity_value);
            sub_price = parseFloat(sub_price).toFixed(2);
            $("#sub_" + part_id).html('$' + parseFloat(sub_price));
            $('#todp').text('$' + final_amount.toFixed(2));

        });


        $(document).on('click', "#show-image", function (e) {

            $(this).addClass('show-image-trigger-clicked');
            var dl = $(".show-image-trigger-clicked");
            var row = dl.closest(".data-row");
            var parts_id = dl.data('item-id');
            console.log(parts_id);
            $.ajax({
                url: "{{url('product/GetImageProduct')}}",
                type: "POST",
                data: {
                    parts_id: parts_id,
                    _token: '{{csrf_token()}}',
                },
                success: function (res) {

                    //  alert(JSON.stringify(res))
                    //return false;
                    // console.log(res);
                    var options = {
                        'backdrop': 'static'
                    };
                    $("#download_attachment").attr("href", "/partfile/download/" + parts_id);
                    $('#attachment').html(res);
                    $('#show-image-modal').modal(options)

                }
            });
            e.preventDefault();

        });
    </script>

@endsection
