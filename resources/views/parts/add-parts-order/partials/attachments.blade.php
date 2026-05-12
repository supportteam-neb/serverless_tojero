@php
    $userTz = auth()->user()->timezone ?? config('app.timezone');
@endphp

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
        rel="stylesheet">

    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>


    <form action="{{ route('partsdropzone.storeDropzone') }}" method="post"
          enctype="multipart/form-data" id="dropzone" class="dropzone">
        @csrf
        <div>
            <h3>Upload Multiple Images and Videos By Click On Box</h3>
        </div>
        <input type="hidden" id="part_iddropzone" name="part_iddropzone"
               value="{{$manufacturer->order_id}}">
    </form>
    <br/>
    <div style="float: left;margin-right: 10px;">

        <!-- Buttons to choose list or grid view -->
        <a class="btnwar btnwar2 active" onclick="listView()" style="cursor: pointer;">
            <i class="fa fa-bars"></i> List
        </a>
        <a class="btnwar btnwar3" onclick="gridView()" style="cursor: pointer;"><i
                class="fa fa-th-large"></i> Grid
        </a>
    </div>
    <div style="float: right;margin-right: 10px;">
        <a href="/Partapi/downloadall/{{$manufacturer->order_id}}"
           id="downloadall_attachment">
            <button type="button" class="btn green-btn" id="image-submit">Download All
            </button>
        </a>
    </div>
    <br/>
    <div id="attachment-list">
        <div class="table-responsive">
        <table class="table table-on-create" id="attachment-table"
               style="margin-top: 30px;">
            <thead class="thead-dark table-bordered">
            <tr class="">
                <th></th>
                <th>ID</th>
                {{--<th>Created By</th>--}}
                <th>Date</th>
                <th>Name</th>
                <th>Description</th>

            </tr>
            </thead>

            <?php $count = 1; if (@$attachments) { ?>
            @foreach(@$attachments as  $value => $option)

                <tr class="data-row" id="tr_{{$count}}">
                        <?php //dd($data); ?>


                    <td> <?php if ($manufacturer->mfg_status == "Drafted"){ ?><a
                            title="Delete"
                            href="javascript:;"
                            onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ $count }})"
                            id="attachment-delete">
                            <i class="fas fa-trash" style="color: #d52a1a"></i>
                        </a> <a title="Edit" href="javascript:;"
                                id="edit_attachmentlist" data-id="{{$option->id}}"><i
                                class="fas fa-edit"></i></a> <?php } ?></td>
                    <td class="c">{{ $count }}</td>
                    <td style="display: none;" class="result_id">{{ $option->id}}</td>
                    {{--<td class="created_by">{{$option->name}}</td>--}}
                    <td class="created_from">{{ \Carbon\Carbon::parse($option->updated_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s') }}</td>
                    <td class="image_name"><a id="show-attachment-part"
                                              data-item-id="{{ $option->id }}"
                                              title="{{ $option->filename }}"
                                              style="margin: 0 auto;display: inline;cursor: pointer">{{$option->filename}} </a>
                    </td>
                    <td class="imagedesc_{{$option->id}}">{{$option->description }}</td>

                        <?php $count++; ?>
                </tr>
            @endforeach
            <?php } ?>
        </table>
        </div>
    </div>
    <div id="attachment-grid">


    </div>
    <div class="modal fade" id="editwarranty_desc" tabindex="-1" role="dialog"
         aria-labelledby="editwarranty_desc-label"
         aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="add_notes-label">Edit Description</h5>
                    <button type="button" class="close" data-dismiss="modal"
                            aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="editwarranty_desc-body-content">
                    <div class="card text-white bg-dark mb-0">
                        <!-- desc -->
                        <div class="form-group">
                            <label class="col-form-label"
                                   for="modal-input-id">Description:</label>
                            <textarea class="form-control rounded-0"
                                      name="editwarranty_description"
                                      id="editwarranty_description" rows="10"></textarea>
                        </div><!-- /desc -->
                        <input type="hidden" id="editwarrantydescmodal"
                               name="editwarrantydescmodal">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn green-btn" id="description-submit"
                            data-dismiss="modal">
                        Submit
                    </button>
                    <button type="button" class="btn red-btn"
                            data-dismiss="modal">Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">

        Dropzone.autoDiscover = false;
        function initAttachmentsDropzone(orderId) {

            if ($('#dropzone').length === 0) return;

            // 🔥 Prevent double init
            if (Dropzone.instances.length) {
                Dropzone.instances.forEach(dz => dz.destroy());
            }

            new Dropzone("#dropzone", {
                url: "{{ route('partsdropzone.storeDropzone') }}",
                paramName: "file",
                maxFiles: {{ @$file_no }},
                maxFilesize: {{ @$file_limit }},
                acceptedFiles: "{{ @$extns }}",
                addRemoveLinks: true,
                timeout: 50000,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                init: function () {
                    let myDropzone = this;

                    // 🔁 Load existing attachments
                    $.get('/Partapi/getAttachments/' + orderId, function (data) {
                        // optional preload logic if needed later
                    });
                },

                removedfile: function (file) {
                    let name = file.previewElement?.id || file.name;

                    if (!confirm("Are you sure you want to delete this file?")) return;

                    $.post('/partsapi/DeleteAttachments/' + orderId, {
                        filename: name,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    });

                    file.previewElement?.remove();
                },

                success: function (file, response) {
                    let table_counter = 0;
                    let last_counter = $('#attachment-table tr').last().attr('id');
                    if (typeof last_counter === "undefined") {
                        last_counter = "";
                    }
                    if (last_counter !== "") {
                        const myArray = last_counter.split("_");
                        let last = myArray[1];
                        table_counter = parseInt(last) + 1;
                    } else {
                        table_counter = parseInt(table_counter) + 1;
                    }

                    dteSplit = response.lastinsert.created_at.split("-");
                    yr = dteSplit[0]; //special yr format, take last 2 digits
                    month = dteSplit[1];
                    day = dteSplit[2];

                    finalDate = month + "/" + day + "/" + yr;

                    let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                        '<td>&nbsp;' +
                        '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),' + response.lastinsert.id + ',' + table_counter + ')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                        '<td class="c">' + table_counter + '</td>' +
                        '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                        /* '<td class="created_by">' + finalDate + '</td>' +*/
                        '<td class="created_from">' + response.lastinsert.name + '</td>' +
                        '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-part" data-item-id="' + response.lastinsert.id + '" title="' + response.lastinsert.filename + '" style="margin: 0 auto;display: inline;cursor: pointer" >' + response.lastinsert.filename + '</a></td>' +
                        '<td class="imagedesc_' + response.lastinsert.id + '">' + response.lastinsert.description + '</td>' +
                        '</tr>';

                    let partscount = $('#attachmentcount').text().replace('(', '');

                    partscount = partscount.replace(')', '');


                    if (partscount == "") {

                        partscount = 0;
                    }

                    let partsc = parseInt(partscount) + parseInt(1);

                    $('#attachmentcount').text('(' + partsc + ')');

                    $('#attachment-table').append(html);
                    gridView();
                    file.previewElement.id = response.success;
                    //console.log(file);

                    $('.dz-preview').remove()
                    // set new images names in dropzone’s preview box.
                    var olddatadzname = file.previewElement.querySelector("[data-dz-name]");
                    file.previewElement.querySelector("img").alt = response.success;
                    olddatadzname.innerHTML = response.success;

                    $('.dz-preview').remove()
                },

                error: function (file, response) {
                    let message = typeof response === "string" ? response : response.message;
                    file.previewElement.classList.add("dz-error");
                    file.previewElement.querySelector("[data-dz-errormessage]").textContent = message;
                }
            });

            $(document).on('click', "#edit_attachmentlist", function () {

                var options = {
                    'backdrop': 'static'
                };
                var attachment_id = $(this).data("id");
                $('#editwarrantydescmodal').val(attachment_id);
                $('#editwarranty_description').val($('.imagedesc_' + attachment_id).text());


                $('#editwarranty_desc').modal(options);

            });

            $(document).on('click', "#edit_attachment", function () {

                var options = {
                    'backdrop': 'static'
                };
                var attachment_id = $(this).data("id");
                $('#editwarrantydescmodal').val(attachment_id);
                $('#editwarranty_description').val($('#imagedesc_' + attachment_id).text());


                $('#editwarranty_desc').modal(options);

            });

            $('#description-submit').on('click', function () {

                var attachment_desc = $("#editwarranty_description").val();
                var attachment_id = $("#editwarrantydescmodal").val();

                if (attachment_desc == "") {
                    alert('Please enter description');
                    return false;
                }

                $.ajax({
                    url: '/part/edit-part-description',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'order_id': {{$manufacturer->order_id}},
                        'attachment_desc': attachment_desc,
                        'attachment_id': attachment_id,
                        'type': 'warranty',

                    },
                    success: function (result) {

                        alert('Description Updated');
                        $('#imagedesc_' + attachment_id).text(result);
                        $('.imagedesc_' + attachment_id).text(result);


                    }
                });

            });


            $(document).on('click', "#edit_attachmentlist", function () {

                var options = {
                    'backdrop': 'static'
                };
                var attachment_id = $(this).data("id");
                $('#editwarrantydescmodal').val(attachment_id);
                $('#editwarranty_description').val($('.imagedesc_' + attachment_id).text());


                $('#editwarranty_desc').modal(options);

            });

            $(document).on('click', "#edit_attachment", function () {

                var options = {
                    'backdrop': 'static'
                };
                var attachment_id = $(this).data("id");
                $('#editwarrantydescmodal').val(attachment_id);
                $('#editwarranty_description').val($('#imagedesc_' + attachment_id).text());


                $('#editwarranty_desc').modal(options);

            });

            $('#description-submit').on('click', function () {

                var attachment_desc = $("#editwarranty_description").val();
                var attachment_id = $("#editwarrantydescmodal").val();

                if (attachment_desc == "") {
                    alert('Please enter description');
                    return false;
                }

                $.ajax({
                    url: '/part/edit-part-description',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'order_id': {{$manufacturer->order_id}},
                        'attachment_desc': attachment_desc,
                        'attachment_id': attachment_id,
                        'type': 'warranty',

                    },
                    success: function (result) {

                        alert('Description Updated');
                        $('#imagedesc_' + attachment_id).text(result);
                        $('.imagedesc_' + attachment_id).text(result);


                    }
                });

            });
        }

        // List View
        function listView() {
            $('#attachment-list').css('display', 'block');
            $('#attachment-grid').css('display', 'none');
            $('.btnwar3').removeClass('active');
            $('.btnwar2').addClass('active');
        }

        // Grid View
        function gridView() {
            $('#attachment-list').css('display', 'none');
            $('#attachment-grid').css('display', 'block');
            $('.btnwar3').addClass('active');
            $('.btnwar2').removeClass('active');
            $.ajax({
                url: '/part/grid-attachments-dealer',
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    'order_id': {{$manufacturer->order_id}},
                    'type': 'part',

                },
                success: function (result) {

                    $('#attachment-grid').html(result);
                }
            });


        }

        function deleteAttachmentRow(_this, options, count) {

            var conf = confirm("Are you sure you want to Delete Attachment ID: " + count + '?');

            if (conf == true) {


                var row = $(_this).closest(".data-row");


                var attachment_id = row.children(".result_id").text();

                var part_id = {{$manufacturer->order_id}};


                $(_this).closest('tr').remove();

                let rowCount = $('#notes-table tr').length;
                if (rowCount > 1) {
                    $('#btn-show').css('display', 'block');
                } else {
                    $('#btn-show').css('display', 'none');
                }

                $.ajax({
                    url: '/partsapi/delete-attachment',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'attachment_id': attachment_id,
                        'part_id': part_id,
                    },
                    success: function (result) {

                        let partscount = $('#attachmentcount').text().replace('(', '');

                        partscount = partscount.replace(')', '');


                        let partsc = parseInt(partscount) - parseInt(1);

                        $('#attachmentcount').text('(' + partsc + ')');
                    }
                });

            }
        }

    </script>
