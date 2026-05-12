@extends('layouts.app')
@section('title', 'Admin Labor Options')
@section('content')

    <div class="container inner-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Update {{ $orgsettings->warranty ?? 'Warranty' }} Labor Options
                    <span class="float-right"><a class="btn btn-primary green-btn"
                                                 href="{{ route('warrantylabor.updatelaboroptions') }}">Reset</a> <a
                            class="btn btn-primary green-btn"
                            href="{{ route('warrantylabor.index') }}">{{ $orgsettings->warranty ?? 'Warranty' }} Groups</a></span>
                </div>
                <div class="card-body">
                    <div class="row">


                        <div class="form-group col-md-12">
                            <label for="parts"><strong>Manufacturer</strong></label>
                            <select id="parts" class="form-control" name="parts" required>
                                <option value="">Select Manufacturer</option>
                                @foreach ($data as $key => $catalog)
                                    <option value="{{$catalog->id}}" name="{{$catalog->id}}">{{$catalog->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="groups"><strong>Groups</strong></label>
                            <select id="groups" class="form-control" name="groups" required>
                                <option value="">Select Group</option>
                            </select>
                        </div>

                        <div class="form-group col-md-12">
                            <table class="bordered dataTable dataTables_scrollBody" id="part_description">
                                <thead class="thead-dark">
                                <tr>

                                    <th style="background: #232f3e !important;">ID</th>
                                    <th style="background: #232f3e !important;width: 25%">Group</th>
                                    <th style="background: #232f3e !important;width: 25%">Labor Item</th>
                                    <th style="width: 100px !important;background: #232f3e !important;">Hours</th>
                                    <th style="background: #232f3e !important;">Flat Fee</th>
                                    <th id="newpart" style="background: #232f3e !important;">Action</th>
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
    @push('style')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css">
        <link href='https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css' rel='stylesheet' type='text/css'>

        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
        <style type="text/css">
            .dt-body-nowrap {
                white-space: nowrap;
            }
        </style>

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

        <script>
            $('#parts').select2({
                placeholder: "Select Manufacturer",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                },
                //theme: 'classic',
            });
            $('#groups').select2({
                placeholder: "Select Group",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
            });


            $(document).ready(function () {
                $(document)
                    .ajaxStart(function () {
                        $("#overlay").fadeIn();
                    })
                    .ajaxStop(function () {
                        $("#overlay").fadeOut();
                    });


                // When manufacturer changes — load all labor options right away
                $('#parts').on('change', function () {
                    var manufacture_id = $(this).val();

                    // Load groups dropdown
                    $.ajax({
                        url: '/labor/fetch-warranty-labor',
                        type: 'POST',
                        data: { manufacturer_id: manufacture_id },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {
                            $('#groups').html('<option value="">Select Group</option><option value="all">All Groups</option>');
                            $.each(result, function (key, value) {
                                $("#groups").append('<option value="' + value.id + '">' + value.group + '</option>');
                            });
                        }
                    });

                    // Load DataTable immediately with ALL labor options
                    loadLaborOptions(manufacture_id, 'all');
                });

// When group changes — reload DataTable for that group
                $('#groups').on('change', function () {
                    var manufacture_id = $('#parts').val();
                    var group_id = $(this).val() || 'all';
                    loadLaborOptions(manufacture_id, group_id);
                });

                function loadLaborOptions(manufacture_id, group_id) {
                    $('#part_description').DataTable().destroy();

                    $('#newpart').html('');
                    if (group_id !== "all") {
                        $('#newpart').html('<a type="button" class="btn-info btn-sm" id="add-item" data-item-id="0" style="margin: 0 auto;display: block;width: 35px;" title="Add New"><i class="fas fa-plus"></i></a>');
                    }

                    $('#part_description').DataTable({
                        order: [[0, "asc"]],
                        lengthMenu: [[50, 100, -1], [50, 100, "View All"]],
                        processing: true,
                        serverSide: false,
                        ajax: {
                            url: "{{ route('warrantylabor.search') }}",
                            method: 'POST',
                            data: function (d) {
                                d.manufacture_id = manufacture_id;
                                d.group_id = group_id;
                                d.search = $('input[type="search"]').val();
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        },
                        columns: [
                            {data: 'id', name: 'id'},
                            {data: 'group_name', className: "group_name"},
                            {data: 'labor_item', className: "labor_item"},
                            {data: 'hours', name: 'hours', className: 'hours'},
                            {data: 'flatfee', name: 'flatfee', className: 'flatfee'},
                            {data: 'action', name: 'action', orderable: false, searchable: false},
                        ],
                        createdRow: function (row, data, dataIndex) {
                            $(row).addClass('data-row');
                        },
                        // ✅ Export buttons section
                        dom: 'l<"toolbar">frtipB',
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
                    });
                }


                $(document).on('click', "#add-item", function () {
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#add-new-modal').modal(options)
                })

                $('#add-submit').on('click', function (event) {
                    var laboritem = $('input[name="modal-input-desc-new"]').val();

                    var hours = $('input[name="modal-input-dealer_price-new"]').val();
                    var flatfee = $('input[name="modal-input-retail_price-new"]').val();
                    var manufacturer_id = $('#parts option:selected').val();

                    var group_id = $('#groups option:selected').val();

                    if (laboritem == "") {
                        alert('Labor Item cannot be Null');
                        return false;
                    }
                    if (hours == "") {
                        alert('Hours cannot be Null');
                        return false;
                    }

                    $.ajax({
                        url: "{{url('WarrantyLabor/add-laboroption')}}",
                        type: "POST",
                        data: {
                            laboritem: laboritem,
                            hours: hours,
                            flatfee: flatfee,
                            manufacturer_id: manufacturer_id,
                            group_id: group_id,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            alert('Labor Item  Added');
                            //location.reload(true);

                            var table = $('#part_description').DataTable();

                            // ✅ Only clear table if it really has no data yet
                            if (table.data().count() === 0) {
                                table.clear().draw(); // clears only the "No data available" row
                            }

                            // ✅ Add the new row
                            table.row.add($(res)).draw(false);

                           // $('#part_description').append(res);
                            event.preventDefault();
                        }
                    });
                })

                $(document).on('click', "#edit-item", function () {
                    $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#edit-modal').modal(options)
                })

                // on modal show
                $('#edit-modal').on('show.bs.modal', function () {
                    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");

                    // get the data
                    var model_spec_id = el.data('item-id');

                    var labor_item = row.children(".labor_item").text();

                    var hours = row.children(".hours").text();
                    var flatfee = row.children(".flatfee").text();
                    var manufacturer_id = $('#parts option:selected').val();

                    var group_id = $('#groups option:selected').val();

                    // fill the data in the input fields
                    $("#modal-input-desc").val(labor_item);

                    $("#modal-input-msrp").val(flatfee);
                    $("#modal-input-dealer_price").val(hours);
                    $("#modal-input-spec-id").val(model_spec_id);
                    $("#modal-input-manufacture-id").val(manufacturer_id);
                    $("#modal-input-group-id").val(group_id);


                });

                $('#edit-submit').on('click', function (event) {

                    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");

                    // get the data
                    var model_spec_id = el.data('item-id');

                    event.preventDefault();
                    var data = new FormData(document.getElementById("modelformoptions"));
                    $.ajax({
                        url: "{{url('WarrantyLaborOption/edit')}}",
                        type: "POST",
                        data: data,
                        enctype: 'multipart/form-data',
                        processData: false,  // tell jQuery not to process the data
                        contentType: false,   // tell jQuery not to set contentType
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (res) {
                            alert('Labor Options Edited');
                            $("#specs_" + model_spec_id).html(res);
                            event.preventDefault();
                        }
                    });
                });
                // on modal hide
                $('#edit-modal').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                    $("#modelformoptions").trigger("reset");
                })


                $(document).on('click', "#delete-item", function () {
                    $(this).addClass('delete-item-trigger-clicked');
                    var dl = $(".delete-item-trigger-clicked");
                    var row = dl.closest(".data-row");
                    var model_spec_id = dl.data('item-id');
                    var desc = row.children(".labor_item").text();
                    if (confirm("Are you sure you want to Delete Labor  Options ID: " + model_spec_id + '?')) {
                        $.ajax({
                            url: "{{url('WarrantyLaborOption/delete-options')}}",
                            type: "POST",
                            data: {
                                model_spec_id: model_spec_id,
                                desc: desc,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                alert('Labor Option Deleted');
                                $('.delete-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                                $('#specs_' + model_spec_id).remove();
                                event.preventDefault();
                            }
                        });
                    }
                })


            });
        </script>
    @endpush

    <!-- Attachment Modal -->
    <div class="modal fade" id="add-new-modal" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Add New Labor Option</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="add-form" class="form-horizontal" method="POST" action="">
                    <div class="modal-body" id="attachment-body-content">

                        <div class="card text-white bg-dark mb-0">
                            <div class="card-body">
                                <!-- desc -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-desc-new">Labor Item :</label>
                                    <input type="text" name="modal-input-desc-new" class="form-control"
                                           id="modal-input-desc-new" required>
                                </div>
                                <!-- /desc -->


                                <!-- dealer_price -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-dealer_price-new">Hours
                                        Price</label>
                                    <input type="number" name="modal-input-dealer_price-new" class="form-control"
                                           id="modal-input-dealer_price-new" required>
                                </div>
                                <!-- /dealer_price -->
                                <!-- retail_price -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-retail_price-new">Flat Fee
                                        Price</label>
                                    <input type="number" name="modal-input-retail_price-new" class="form-control"
                                           id="modal-input-retail_price-new" required>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn green-btn" id="add-submit" data-dismiss="modal">Submit
                        </button>
                        <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>


        </div>
    </div>
    <!-- /Attachment Modal -->

    <!-- Attachment Modal -->
    <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="edit-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Edit Labor Options</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method='post' action='' enctype="multipart/form-data" id="modelformoptions">
                    <div class="modal-body" id="attachment-body-content">

                        <div class="card text-white bg-dark mb-0">
                            <div class="card-body">


                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Labor Item</label>
                                    <input type="text" name="modal-input-desc" class="form-control"
                                           id="modal-input-desc" required>
                                </div>
                                <!-- /desc -->

                                <!-- part_number -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-dealer_price">Hours</label>
                                    <input type="number" name="modal-input-dealer_price" class="form-control"
                                           id="modal-input-dealer_price" required>
                                </div>

                                <!-- retail_price -->
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-msrp">Flat Fee</label>
                                    <input type="number" name="modal-input-msrp" class="form-control"
                                           id="modal-input-msrp" required>
                                </div>

                                <!-- /part_number -->

                            </div>
                        </div>
                        <input type="hidden" name="modal-input-spec-id" class="form-control" id="modal-input-spec-id"
                               required>
                        <input type="hidden" name="modal-input-manufacture-id" class="form-control"
                               id="modal-input-manufacture-id"
                               required>
                        <input type="hidden" name="modal-input-group-id" class="form-control" id="modal-input-group-id"
                               required>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn green-btn" id="edit-submit" data-dismiss="modal">Update
                        </button>
                        <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Attachment Modal -->

@endsection
