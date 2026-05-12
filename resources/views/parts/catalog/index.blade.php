@extends('layouts.app')
@section('title', 'Admin Part Models')
@section('content')

    <div class="container inner-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Part Models
                    <span class="float-right">
                          <a class="btn btn-primary green-btn" href="{{ route('catalog.create') }}">New Part Model</a>
                        <a class="btn btn-primary green-btn" href="{{ route('catalog.updatemodels') }}">Update Part Models</a>
                        <a class="btn btn-primary green-btn" href="{{ route('catalog.updatemodeloptions') }}">Update Part Model Options</a>
                        <a class="btn btn-primary green-btn" href="{{ route('catalog.index') }}">Part Models</a>

                    </span>
                </div>
                <div class="card-body">

                    <div class="form-group">
                        <select id="boats" class="form-control" name="boats">
                            <option value="">Select Manufacture</option>
                            @foreach ($data as $key => $boats)
                                <option value="{{$boats->id}}">
                                    {{$boats->name}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" col-md-6>
                        <select id="years" class="form-control" name="years" required>
                        </select>
                    </div>

                    <div class="form-group" col-md-6>
                        <select id="models" class="form-control" name="models" required>
                        </select>
                    </div>

                    <table class="table table-bordered table-hove table-form" id="model-option"></table>
                </div>
            </div>
        </div>
    </div>
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $('#boats').select2({
                placeholder: "Select Manufacture",
                width: "resolve",
                templateResult: function(data) {
                    return data.text;
                },
                sorter: function(data) {
                    return data.sort(function(a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                }
            });
            $('#years').select2({
                placeholder: "Select Year",
                width: "resolve",
                templateResult: function(data) {
                    return data.text;
                },
                // sorter: function(data) {
                //     return data.sort(function(a, b) {
                //         return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                //     });
                // }
            });
            $('#models').select2({
                placeholder: "Select Model",
                width: "resolve",
                templateResult: function(data) {
                    return data.text;
                },
                sorter: function(data) {
                    return data.sort(function(a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                }
            });

            $(document).ready(function () {

                $('#boats').on('change', function () {
                    var idBoat = this.value;
                    $("#years").html('');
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

                            console.log(result);
                            $('#years').html('<option value="">Select Year</option>');
                            $.each(result, function (key, value) {
                                $("#years").append('<option value="' + value
                                    .id + '">' + value.year + '</option>');
                            });
                            // $('#models').html('<option value="">Select Model</option>');
                        }
                    });
                });
                $('#years').on('change', function () {
                    var year_id = this.value;
                    var manufacture_id = $('#boats').val();
                    $("#models").html('');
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
                            $('#models').html('<option value="">Select Model</option>');
                            $.each(res, function (key, value) {
                                $("#models").append('<option value="' + value
                                    .id + '">' + value.name + '</option>');
                            });
                        }
                    });
                });

                $('#models').on('change', function () {

                    var model_id = this.value;
                    var year_id = $('#years').val();
                    var manufacture_id = $('#boats').val();

                    $.ajax({
                        url: "{{url('/product/fetch-models-parts-catalog')}}",
                        type: "POST",
                        data: {
                            year_id: year_id,
                            manufacture_id: manufacture_id,
                            model_id:model_id,
                            _token: '{{csrf_token()}}'
                        },
                        dataType: 'json',
                        success: function (res) {
                            $('#model-option').append('<tr><td>id</td><td>Name</td><td> <a type="button" class="btn-info btn-sm" id="add-item" data-item-id="0" style="margin: 0 auto;display: block;width: 35px;" title="Add New"><i class="fa fa-fw fa-plus"></i></a></td></tr>');

                            $.each(res.modelsoptions, function (key, value) {
                                $('#model-option').append('<tr class="data-row" id="specs_' + value.id + '"><td>' + value.id + '</td>' +
                                    '<td class="align-middle description">' + value.category + '</td><td class="align-middle" style="text-align: center;"><a id="edit-item" data-item-id="' + value.id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;<a id="delete-item" data-item-id="' + value.id + '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" ><i class="fas fa-trash"></i></a></td></tr>');
                            });
                        }
                    });
                });


                $("body").on("click", ".remove", function () {
                    $(this).parents(".control-group").remove();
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
                // on modal show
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
                        var Modelsname = $('#models option:selected').text();
                        var partmanufacture_name = $('#boats option:selected').text().trim();
                        $.ajax({
                            url: "{{url('PartsModelOptions/edit')}}",
                            type: "POST",
                            data: {

                                desc: desc,
                                model_option_id:model_option_id,
                                Modelsname:Modelsname,
                                partmanufacture_name,partmanufacture_name,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                alert('Model Edited Sucessfully');
                                $("#specs_" + model_option_id).html('<td>' + model_option_id + '</td>' +
                                    '<td class="align-middle description">' + desc + '</td><td class="align-middle" style="text-align: center;"><a id="edit-item" data-item-id="' + model_option_id + '" style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;" title="Edit"><i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;<a id="delete-item" data-item-id="' + model_option_id + '" style="margin: 0 auto;display: inline;color:red;cursor: pointer;" title="Delete" ><i class="fas fa-trash"></i></a></td>');
                                event.preventDefault();
                            }
                        });
                    });
                })
                // on modal hide
                $('#edit-modal').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                    $("#edit-form").trigger("reset");
                })

                $(document).on('click', "#add-item", function () {
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#add-new-modal').modal(options)
                })
                // on modal show
                $('#add-new-modal').on('show.bs.modal', function () {
                    $('#add-submit').one('click', function (event) {
                        var name = $('input[name="modal-input-desc-new"]').val();
                        var Modelsname = $('#models option:selected').text();
                        var partmanufacture_name = $('#boats option:selected').text().trim();

                        var model_id = $('#models option:selected').val();

                        $.ajax({
                            url: "{{url('/parts/InsertNewModelOptions')}}",
                            type: "POST",
                            data: {
                                name: name,
                                Modelsname,Modelsname,
                                partmanufacture_name:partmanufacture_name,
                                model_id,model_id,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {

                                if(res == 1){
                                    alert('Model Option Already Present');

                                }else {
                                    alert('Model Option Added');
                                    $('#model-option').append(res);
                                    event.preventDefault();

                                }
                            }
                        });
                    })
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
                    var model_name = $("#models :selected").text();
                    var desc = row.children(".description").text();
                    var model_id = $("#models :selected").val();
                    if (confirm("Are you sure you want to Delete Part Catalog ID: " + model_id+'?')) {
                        $.ajax({
                            url: "{{url('PartsModelOptions/delete')}}",
                            type: "POST",
                            data: {
                                model_option_id: model_option_id,
                                model_name:model_name,
                                desc:desc,
                                model_id:model_id,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                alert('Model Option Deleted');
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
                    <h5 class="modal-title" id="edit-modal-label">Edit Options</h5>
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
                    <h5 class="modal-title" id="edit-modal-label">Add New Option</h5>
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
