@extends('layouts.app')
@section('title', 'Admin '.($orgsettings->warranty ?? 'Warranty').' Labor')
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
                <div class="card-header">Admin {{ $orgsettings->warranty ?? 'Warranty' }} Labor Groups
                    <span class="float-right">

                        <a class="btn btn-primary green-btn" href="{{ route('warrantylabor.updatelaboroptions') }}">Update Labor Options </a>

                        <a class="btn btn-primary green-btn" href="{{ route('warrantylabor.index') }}">Labor Groups</a>

                    </span>
                </div>

                <div class="card-body">


                    <div class="table-responsive-xl table-responsive-lg table-responsive-md table-responsive-sm">

                        <label for="parts"><strong>Manufacturer</strong></label>
                        <div class="form-group">
                            <select id="boats" class="form-control" name="boats">
                                <option value="">Select Manufacturer</option>
                                @foreach ($manufacturer as $key => $boats)
                                    <option value="{{$boats->id}}">{{$boats->name}}</option>
                                @endforeach
                            </select>
                        </div>


                        <table class="table table-bordered table-hove table-form" id="warranty-group">
                            <thead class="thead-dark">
                            <tr>

                                <th style="background: #232f3e !important;">ID</th>
                                <th style="background: #232f3e !important;width: 25%">Name</th>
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
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
    @endpush
    @push('scripts')

        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>
        <script>
            $('#boats').select2({
                placeholder: "Select Manufacturer",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                }
            });

            $(document).ready(function () {


                $('#boats').on('change', function () {
                    var manufacture_id = $('#boats').val();
                    var table = $('#warranty-group').DataTable();
                    table.destroy(); // Destroy old table

                    $.ajax({
                        url: "{{url('/warrantylabor/fetch-warranty-labor-group')}}",
                        type: "POST",
                        data: {
                            manufacture_id: manufacture_id,
                            _token: '{{csrf_token()}}'
                        },
                        dataType: 'json',
                        success: function (res) {

                            // Build table header
                            var thead = `
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th style="text-align:center;">
                            <a type="button" class="btn btn-info btn-sm" id="add-item" data-item-id="0" title="Add New">
                                <i class="fa fa-fw fa-plus"></i>
                            </a>
                        </th>
                    </tr>
                </thead>
            `;

                            var tbody = '<tbody>';

                            $.each(res.modelsoptions, function (key, value) {
                                tbody += `
                    <tr class="data-row" id="specs_${value.id}">
                        <td>${value.id}</td>
                        <td class="align-middle description">${value.group}</td>
                        <td style="text-align: center;">
                            <a id="edit-item" data-item-id="${value.id}" class="text-primary" style="cursor:pointer;" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            &nbsp;&nbsp;&nbsp;
                            <a id="delete-item" data-item-id="${value.id}" class="text-danger" style="cursor:pointer;" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                `;
                            });

                            tbody += '</tbody>';

                            // Insert into table
                            $('#warranty-group').html(thead + tbody);

                            // Reinitialize DataTable
                            $('#warranty-group').DataTable({
                                "order": [[0, "desc"]],
                                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                                columnDefs: [
                                    { "orderable": false, "targets": [2] } // Disable sorting on Action column
                                ],
                                destroy: true
                            });
                        }
                    });
                });


                /**
                 * for showing edit item popup
                 */
                $(document).on('click', "#edit-item", function () {

                    $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#edit-modal').modal(options)
                })

                // on modal hide
                $('#edit-modal').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                    $("#edit-form").trigger("reset");
                })

                $('#edit-modal').on('show.bs.modal', function () {
                    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");
                    // get the data
                    var model_option_id = el.data('item-id');
                    var desc = row.children(".description").text();

                    // fill the data in the input fields
                    $("#modal-input-desc").val(desc);

                    $('#edit-submit').one('click', function (event) {
                        var desc = $("#modal-input-desc").val();

                        $.ajax({
                            url: "{{url('WarrantyGroup/edit')}}",
                            type: "POST",
                            data: {

                                desc: desc,
                                model_option_id: model_option_id,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                alert('Group Edited Sucessfully');
                                $("#specs_" + model_option_id).html('<td>' + model_option_id + '</td>' +
                                    '<td class="align-middle description">' + desc + '</td><td class="align-middle" style="text-align: center;"><a id="edit-item" data-item-id="' + model_option_id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;<a id="delete-item" data-item-id="' + model_option_id + '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" ><i class="fas fa-trash"></i></a></td>');
                                event.preventDefault();
                            }
                        });
                    });
                })


                $(document).on('click', "#add-item", function () {
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#add-new-modal').modal(options)
                })

                // on modal show

                $('#add-submit').on('click', function (event) {
                    var name = $('input[name="modal-input-desc-new"]').val();


                    var model_id = $('#boats option:selected').val();
                    if (name == "") {
                        alert('Group Name cannot be Null');
                        return false;
                    }
                    $.ajax({
                        url: "{{url('/labor/WarrantyNewLabor')}}",
                        type: "POST",
                        data: {
                            name: name,
                            model_id, model_id,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            if (res == 1) {
                                alert('Model Option Already Present');

                            } else {
                                alert('Model Option Added');
                              //  $('#warranty-group').append(res);
                                var table = $('#warranty-group').DataTable();

                                // ✅ Only clear table if it really has no data yet
                                if (table.data().count() === 0) {
                                    table.clear().draw(); // clears only the "No data available" row
                                }

                                // ✅ Add the new row
                                table.row.add($(res)).draw(false);

                                // Optionally clear the modal input
                                $('input[name="modal-input-desc-new"]').val('');
                                event.preventDefault();

                            }
                        }
                    });
                })

                // on modal hide
                $('#add-new-modal').on('hide.bs.modal', function () {
                    $("#add-new-modal").trigger("reset");
                })


                $(document).on('click', "#delete-item", function () {
                    $(this).addClass('delete-item-trigger-clicked');
                    var dl = $(".delete-item-trigger-clicked");
                    var row = dl.closest(".data-row");
                    var model_option_id = dl.data('item-id');
                    var desc = row.children(".description").text();
                    var model_id = $("#boats :selected").val();
                    if (confirm("Are you sure you want to Delete {{ $orgsettings->warranty ?? 'Warranty' }} Group ID: " + model_option_id + '?')) {
                        $.ajax({
                            url: "{{url('WarrantyGroupDelete/delete')}}",
                            type: "POST",
                            data: {
                                model_option_id: model_option_id,
                                desc: desc,
                                model_id: model_id,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                alert('Group Deleted');
                                $('.edit-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                                $('#specs_' + model_option_id).remove();
                                event.preventDefault();
                            }
                        });
                    }
                })


            });
        </script>
    @endpush

    <!-- Attachment Modal -->
    <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="edit-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Edit Group</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="attachment-body-content">

                    <div class="card text-white bg-dark mb-0">
                        <div class="card-body">
                            <!-- desc -->
                            <div class="form-group">
                                <label class="col-form-label" for="modal-input-id">Name</label>
                                <input type="text" name="modal-input-desc" class="form-control"
                                       id="modal-input-desc" required>
                            </div>
                            <!-- /desc -->
                        </div>

                    </div>
                    <input type="hidden" name="modal-input-spec-id" class="form-control" id="modal-input-spec-id"
                           required>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn green-btn" id="edit-submit" data-dismiss="modal">Update</button>
                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /Attachment Modal -->

    <!-- Attachment Modal -->
    <div class="modal fade" id="add-new-modal" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Add New Group Name</h5>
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
                                    <label class="col-form-label" for="modal-input-desc-new">Name</label>
                                    <input type="text" name="modal-input-desc-new" class="form-control"
                                           id="modal-input-desc-new" required>
                                </div>
                                <!-- /desc -->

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

@endsection
