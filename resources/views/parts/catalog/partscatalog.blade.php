@extends('layouts.app')
@section('title', 'Part Catalog Options')
@section('content')

    <div class="container boat-orders-new">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">Part Catalog Options
                    <span class="float-right"><a class="btn btn-primary green-btn"
                                                 href="{{ route('catalog.updatemodeloptions') }}">Reset</a> </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label for="parts"><strong>Manufacturer</strong></label>
                            <select id="parts" class="form-control select2-single select2-hidden-accessible"
                                    name="parts" required>
                                <option value="" disabled selected value>Select Manufacturer</option>
                                @foreach ($data as $key => $catalog)
                                    <option value="{{$catalog->id}}" name="{{$catalog->id}}">{{$catalog->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="years"><strong>Years</strong></label>
                            <select id="years" class="form-control" name="years" required>
                                <option value="">Select Year</option>
                            </select>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="models"><strong>Model</strong></label>
                            <select id="models" class="form-control" name="models" required>
                                <option value="">Select Model</option>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="models-options"><strong>Model Category</strong></label>
                            <select id="models-options" class="form-control">
                                <option value="">Select Category</option>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <table class="bordered dataTable dataTables_scrollBody" id="part_description">
                                <thead class="thead-dark">
                                <tr>
                                    <th style="background: #232f3e !important;width: 10px;"></th>
                                    <th style="background: #232f3e !important;width: 20px;">ID</th>
                                    <th style="background: #232f3e !important;width: 5px;"></th>
                                    <th style="background: #232f3e !important;width: 60px;display: {{ !empty($formContents['dcpart_id_label_required']) && $formContents['dcpart_id_label_required'] == 1 ? '' : 'none' }}">DC Part ID</th>
                                    <th style="background: #232f3e !important;width: 60px;">Mfg Part#</th>
                                    <th style="background: #232f3e !important;width: 60px;">Category</th>
                                    <th style="background: #232f3e !important;width: 230px;">Part Description</th>
                                    <th style="display:none;background: #232f3e !important;">Note</th>
                                    <th style="background: #232f3e !important;width: 50px;">UOM</th>
                                    <th style="background: #232f3e !important;">Qty</th>
                                    <th style="background: #232f3e !important;">Location</th>
                                    <th style="background: #232f3e !important;">Shelf</th>

                                    <th class="text-right" style="background: #232f3e !important;">Dealer Price</th>
                                    <th style="background: #232f3e !important;" class="text-right">MSRP</th>
                                    <th style="background: #232f3e !important;" class="text-right">BO</th>
                                    <th style="background: #232f3e !important;" class="text-right">Superseded</th>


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




    <!-- Attachment Modal -->
    <div class="modal fade" id="show-image-modal" tabindex="-1" role="dialog" aria-labelledby="show-image-modal-label"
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
                        <button type="button" class="btn green-btn" id="image-submit">Download All</button>
                    </a>
                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>


    <!-- Attachment Modal -->
    <div class="modal fade" id="show-child-modal" tabindex="-1" role="dialog" aria-labelledby="show-image-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="show-image-modal-label">Parent Child</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method='post' action='' enctype="multipart/form-data" id="parentchildselect">
                    <div class="card text-white bg-dark mb-0">

                        <input type="hidden" id="parent" name="parent">
                        <select class="add-multiple-childs" name="childs[]" multiple="multiple">
                        </select>

                    </div>

                </form>


                <div class="modal-footer">
                    <button type="submit" class="btn green-btn" id="edit-child" data-dismiss="modal">Save</button>
                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>



    {{-- <div id="overlay">
         <div class="cv-spinner">
             <span class="spinner"></span>
         </div>
     </div>--}}
    @push('style')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>

    @endpush

    @push('scripts')
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>



        <script>

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });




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
            $('#years').select2({
                placeholder: "Select Year",
                width: "resolve",
                templateResult: function (data) {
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
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                },


            });
            $('#models-options').select2({
                placeholder: "Select Category",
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


            $('#modalyears').select2({
                placeholder: "Select Year",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                // sorter: function(data) {
                //     return data.sort(function(a, b) {
                //         return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                //     });
                // }
            });
            $('#modalmodels').select2({
                placeholder: "Select Model",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                },


            });
            $('#modalmodels-options').select2({
                placeholder: "Select Category",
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
            /**
             * for showing edit item popup
             */


            $(document).on('click', "#show-image", function () {
                $(this).addClass('show-image-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#show-image-modal').modal(options)
            })

            $(document).on('click', "#child-item", function () {
                $(this).addClass('child-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#show-child-modal').modal(options)
            })

            $('#show-child-modal').on('show.bs.modal', function () {


                var el = $(".child-item-trigger-clicked"); // See how its usefull right here?
                var row = el.closest(".data-row");

                // get the data
                var parent_id = el.data('item-id');
                console.log(parent_id);
                $("#parent").val(parent_id);
// $('.add-multiple-childs').select2();

                $.ajax({
                    url: "{{url('ParentChildDD/drop-down')}}",
                    type: "POST",
                    data: {
                        partmanufacture: $('#parts').val(),
                        year_id: $('#years').val(),
                        model_id: $('#models').val(),
                        category_id: $('#models-options').val(),
                        parent_id: parent_id,
                        _token: '{{csrf_token()}}',
                    },
                    dataType: 'json',
                    success: function (res) {
                        $(".add-multiple-childs").html('');
                        var $exampleMulti = $(".add-multiple-childs").select2();
                        $exampleMulti.html('');

                        // $('.add-multiple-childs').html(res);
                        // console.log(res.childarray);
                        $.each(res.partsarray, function (key, value) {


                            $(".add-multiple-childs").append('<option value="' + value
                                .id + '" >' + value.mfg_part + ' - ' + value.part_description + '</option>');
                        });
                        $exampleMulti.val(res.childarray);


                    }
                });
            })

            $('#show-child-modal').on('hide.bs.modal', function () {
                $('.child-item-trigger-clicked').removeClass('child-item-trigger-clicked')
                $(".add-multiple-childs").html('');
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
                    url: '/Parts/fetchChildCatalog',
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
            }


            function waitForOptionToExist(selector, value, maxWait = 10000) {
                return new Promise((resolve, reject) => {
                    if (!value) return reject(`No value provided for ${selector}`);
                    const interval = 100;
                    let waited = 0;

                    const check = () => {
                        if ($(selector + ` option[value="${value}"]`).length) {
                            resolve();
                        } else if (waited >= maxWait) {
                            reject(`Timeout waiting for ${value} in ${selector}`);
                        } else {
                            waited += interval;
                            setTimeout(check, interval);
                        }
                    };
                    check();
                });
            }



            $(document).ready(function () {


                let suppressLoad = false;

                // Add event listener for opening and closing details
                $('#part_description tbody').on('click', 'td.details-control', function () {
                    var tr = $(this).closest('tr');
                    var table = $('#part_description').DataTable();
                    var row = table.row(tr);

                    if (row.child.isShown()) {
                        // This row is already open - close it
                        row.child.hide();
                        tr.removeClass('shown');
                    } else {
                        //  console.log(row.data());
                        table.rows().every(function () {
                            var row = this;
                            if (row.child.isShown()) {
                                row.child.hide();
                                $(this.node()).removeClass('shown');
                                // disable close child rows button
                                //   $(".close-child-rows").addClass("disable-button");
                            }
                        });
                        // Open this row
                        row.child(format(row.data())).show();
                        tr.addClass('shown');
                    }
                });


                function loadDataTable()
                {

                    $('#part_description').DataTable().destroy();
                    // 1. Restore the DataTable search input from the URL
                    const searchParam = new URLSearchParams(window.location.search).get('search');


                    var table = $('#part_description').DataTable({
                        "order": [[1, "asc"]],
                        "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                        //processing: true,
                        serverSide: false,
                        ajax: {
                            url: "{{ route('partsdescriptioncatalog.search') }}",
                            method: 'POST',
                            data: function (d) {
                                d.partmanufacture = $('#parts').val(),
                                    d.year_id = $('#years').val(),
                                    d.model_id = $('#models').val(),
                                    d.category_id = $('#models-options').val(),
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
                            {data: "dc_part_id", name: "dc_part_id", className: "dc_part_id",visible: {{ !empty($formContents['dcpart_id_label_required']) && $formContents['dcpart_id_label_required'] == 1 ? 'true' : 'false' }}},
                            {data: 'mfg_part', name: 'mfg_part', className: "mfg_part"},
                            {data: 'category', name: 'category'},
                            {data: 'part_description', className: "description"},
                            {data: 'note', name: 'note', className: 'note', visible: false},
                            {data: 'uom', name: 'uom', className: 'uom'},
                            {data: 'qty', name: 'qty'},
                            {data: 'location', name: 'location'},
                            {data: 'shelf_location', name: 'shelf_location'},
                            {data: 'dealer_price', name: 'dealer_price', className: 'dealer_price text-right'},
                            {data: 'msrp', name: 'msrp', className: 'msrp text-right'},
                            {data: 'back_ordered', name: 'back_ordered', className: 'back_ordered'},
                            {data: 'supersed', name: 'Superseded', className: 'supersed'},

                        ],
                        createdRow: function (row, data, dataIndex) {
                            $(row).addClass('data-row');
                        },
                        "initComplete": function (settings, json) {


                            //do whatever
                            if (searchParam) {
                                table.search(searchParam).draw();
                                $('input[type="search"]').val(searchParam); // visually reflect it
                            }

                            // 🟢 handle URL update when user types in search box
                            table.on('search.dt', function () {
                                const val = table.search();
                                const params = new URLSearchParams(window.location.search);
                                if (val) params.set('search', val);
                                else params.delete('search');
                                history.replaceState({}, '', `${window.location.pathname}?${params.toString()}`);
                            });


                        },
                    });


                    if (searchParam) {
                        // Set search box value
                        $('input[type="search"]').val(searchParam);

                        // Apply search to DataTable
                        table.search(searchParam).draw();
                    }

                }





                $('#parts').on('change', function () {
                    var idBoat = this.value;
                    $("#years").html('');
                    $("#models").html('');
                    $("#models-options").html('');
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


                            //   $('#part_description').DataTable().destroy();
                            //  $("#parts").prop("disabled", true);


                            $('#years').html('<option value="">Select Year</option>');
                            $.each(result, function (key, value) {
                                $("#years").append('<option value="' + value
                                    .id + '">' + value.year + '</option>');
                            });

                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            if (!suppressLoad) {
                                loadDataTable();
                            }

                        }

                    });

                });
                $('#years').on('change', function () {
                    var year_id = this.value;
                    var manufacture_id = $('#parts').val();

                    $("#models").html('');
                    $("#models-options").html('');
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

                            $("#parts").prop("disabled", true);



                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            if (!suppressLoad) {
                                loadDataTable();
                            }
                        }
                    });
                });

                $('#models').on('change', function () {

                    var model_id = this.value;

                    var year_id = $('#years').val();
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
                                $('#models-options').html('<option value="">Select Model Category</option>');
                                //  $('#models-options').append('<option value="newmodeloptions">Add New</option>');
                                $.each(res.modelsoptions, function (key, value) {
                                    $("#models-options").append('<option value="' + value
                                        .id + '">' + value.category + '</option>');
                                });
                                $("#years").prop("disabled", true);

                                //   $('#part_description').DataTable().destroy();

                                $.ajaxSetup({
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    }
                                });

                                if (!suppressLoad) {
                                    loadDataTable();
                                }
                            }
                        });
                    }
                });

                $('#models-options').on('change', function () {

                    // $('#part_description').DataTable().destroy();

                    $("#models").prop("disabled", true);

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    if (!suppressLoad) {
                        loadDataTable();
                    }

                });

                // When clicking on span: show input
                $('#part_description tbody').on('click', '.editable-text', function () {
                    const $span = $(this);
                    const $input = $span.closest('td').find('.editable-input');

                    $span.addClass('d-none');
                    $input.removeClass('d-none').focus().select();
                });





                const params = new URLSearchParams(window.location.search);
                const manufacturerId = params.get('partmanufacture');
                const yearId = params.get('year_id');
                const modelId = params.get('model_id');
                const categoryId = params.get('category_id');

                if (manufacturerId) {
                    suppressLoad = true; // ⛔ Temporarily prevent auto-triggering loadDataTable

                    $('#parts').val(manufacturerId).trigger('change');

                    waitForOptionToExist('#years', yearId).then(() => {
                        if (!yearId) throw "No yearId provided";
                        $('#years').val(yearId).trigger('change');
                        return waitForOptionToExist('#models', modelId);
                    }).then(() => {
                        if (!modelId) throw "No modelId provided";
                        $('#models').val(modelId).trigger('change');
                        return waitForOptionToExist('#models-options', categoryId);
                    }).then(() => {
                        if (!categoryId) throw "No categoryId provided";
                        $('#models-options').val(categoryId).trigger('change');
                    }).finally(() => {
                        suppressLoad = false; // ✅ Re-enable
                        loadDataTable();      // ✅ Manually call once when all filters are set
                    }).catch((err) => {
                        console.warn("Stopped at:", err);
                        suppressLoad = false;
                        loadDataTable(); // Still call it if something fails
                    });
                }




                function updateURLParams() {
                    // Start with current URL parameters so we don't wipe existing ones like 'search'
                    const params = new URLSearchParams(window.location.search);

                    // Set or delete dropdown-based filters
                    const parts = $('#parts').val();
                    const years = $('#years').val();
                    const models = $('#models').val();
                    const modelsOptions = $('#models-options').val();

                    if (parts) params.set('partmanufacture', parts); else params.delete('partmanufacture');
                    if (years) params.set('year_id', years); else params.delete('year_id');
                    if (models) params.set('model_id', models); else params.delete('model_id');
                    if (modelsOptions) params.set('category_id', modelsOptions); else params.delete('category_id');



                    // Replace the browser URL without reloading
                    const newUrl = `${window.location.pathname}?${params.toString()}`;
                    history.replaceState({}, '', newUrl);
                }


                $('#parts, #years, #models, #models-options').on('change', updateURLParams);
// Update on search input typing
                $('#part_description_filter input').on('input', updateURLParams);



                $('#show-image-modal').on('hide.bs.modal', function () {
                    $('.show-image-trigger-clicked').removeClass('show-image-trigger-clicked')
                    //  $("#modelformoptions").trigger("reset");
                    $('#attachment').html('');
                })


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



                $(document).on('click', '#show-attachment-modelsspecs', function () {


                    //console.log($(this).data('itemId'));
                    var model_attachment_id = $(this).data('itemId');
                    $.ajax({
                        url: "{{url('partsmodels/GetAttachmentsImages')}}",
                        type: "POST",
                        data: {
                            model_attachment_id: model_attachment_id,
                            is_child: 'N',
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            window.open(res, '_blank');
                        }
                    });
                });


            });

        </script>
    @endpush
@endsection
