



    <?php if ($warranty->status == "New (HOLD)" || $warranty->status == "Info Required"){ ?>
    <form action="{{ route('warrantyclaimdropzone.storeDropzone') }}" method="post"
          enctype="multipart/form-data" id="dropzone" class="dropzone">
        @csrf
        <div>
            <h3>Upload Multiple Images and Videos By Click On Box</h3>
        </div>
        <input type="hidden" id="warranty_iddropzone" name="warranty_iddropzone"
               value="{{$warranty->id}}">
    </form>
    <?php } ?>
    <br/>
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
        <a href="/warrantyapi/downloadall/{{$warranty->id}}" id="download_attachment">
            <button type="button" class="btn green-btn" id="image-submit">Download All</button>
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
                {{-- <th>Created By</th>--}}
                <th>Date</th>
                <th>Name</th>
                <th>Description</th>

            </tr>
            </thead>

            <?php $count = 1; ?>
            @foreach($attachments as  $value => $option)

                <tr class="data-row" id="tr_{{$count}}">
                        <?php //dd($data); ?>
                    <td> <?php if ($warranty->status == "New (HOLD)"){ ?><a title="Delete"
                                                                            href="javascript:;"
                                                                            onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ @$counter }})"
                                                                            id="attachment-delete">
                            <i class="fas fa-trash" style="color: #d52a1a"></i>
                        </a><a title="Edit" href="javascript:;"
                               id="edit_attachmentlist" data-id="{{$option->id}}"><i
                                class="fas fa-edit"></i></a><?php } ?></td>
                    <td class="c">{{ $count }}</td>
                    <td style="display: none;" class="result_id">{{ $option->id}}</td>
                    {{--<td class="created_by">{{$option->name}}</td>--}}
                    <td class="created_from">{{ \Carbon\Carbon::parse($option->updated_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s') }}</td>
                    <td class="image_name"><a id="show-attachment-warranty"
                                              data-item-id="{{ $option->id }}"
                                              title="{{ $option->filename }}"
                                              style="margin: 0 auto;display: inline;cursor: pointer">{{$option->filename}}</a>
                    </td>

                    <td class="imagedesc_{{$option->id}}">{{$option->description }}</td>
                        <?php $count++; ?>
                </tr>
            @endforeach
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

    <script>
        window.warrantyDropzoneConfig = {
            url: "{{ route('warrantyclaimdropzone.storeDropzone') }}",
            warrantyId: "{{ $warranty->id }}",
            maxFiles: {{ @$file_no }},
            maxFilesize: {{ @$file_limit }},
            acceptedFiles: "{{ @$extns }}"
        };
    </script>

    <script type="text/javascript">
        /*  Dropzone.options.imageUpload = {
              maxFilesize         :       1,
              acceptedFiles: ".jpeg,.jpg,.png,.gif"
          };*/
        Dropzone.options.dropzone =
            {
                maxFiles: {{@$file_no}},
                maxFilesize: {{@$file_limit}},
                //~ renameFile: function(file) {
                //~ var dt = new Date();
                //~ var time = dt.getTime();
                //~ return time+"-"+file.name;    // to rename file name but i didn't use it. i renamed file with php in controller.
                //~ },
                acceptedFiles: "{{@$extns}}",
                addRemoveLinks: true,
                timeout: 50000,
                init: function () {

                    // Get images
                    var myDropzone = this;
                    $.ajax({
                        url: '/warrantyclaim/getAttachments/' + {{$warranty->id}},
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {

                        }
                    });
                },
                removedfile: function (file) {
                    if (this.options.dictRemoveFile) {
                        return Dropzone.confirm("Are You Sure to " + this.options.dictRemoveFile, function () {
                            if (file.previewElement.id != "") {
                                var name = file.previewElement.id;
                            } else {
                                var name = file.name;
                            }
                            //console.log(name);
                            $.ajax({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                type: 'POST',
                                url: '/warrantyclaim/DeleteAttachments/' + {{$warranty->id}},
                                data: {filename: name},
                                success: function (data) {
                                    alert(data.success + " File has been successfully removed!");
                                },
                                error: function (e) {
                                    //  console.log(e);
                                }
                            });
                            var fileRef;
                            return (fileRef = file.previewElement) != null ?
                                fileRef.parentNode.removeChild(file.previewElement) : void 0;
                        });
                    }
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
                        '<td>&nbsp;</td>' +
                        /* '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),'+response.lastinsert.id+','+table_counter+')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +*/
                        '<td class="c">' + table_counter + '</td>' +
                        '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                        /*'<td class="created_by">' + finalDate + '</td>' +*/
                        '<td class="created_from">' + response.lastinsert.name + '</td>' +
                        '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-warranty" data-item-id="' + response.lastinsert.id + '" title="' + response.lastinsert.filename + '" style="margin: 0 auto;display: inline;cursor: pointer" >' + response.lastinsert.filename + '</a></td>' +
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

                    //   console.log(response);
                    file.previewElement.id = response.success;

                    $('.dz-preview').remove()

                    //console.log(file);
                    // set new images names in dropzone’s preview box.
                    var olddatadzname = file.previewElement.querySelector("[data-dz-name]");
                    file.previewElement.querySelector("img").alt = response.success;
                    olddatadzname.innerHTML = response.success;
                },
                error: function (file, response) {
                    if ($.type(response) === "string")
                        var message = response; //dropzone sends it's own error messages in string
                    else
                        var message = response.message;
                    file.previewElement.classList.add("dz-error");
                    _ref = file.previewElement.querySelectorAll("[data-dz-errormessage]");
                    _results = [];
                    for (_i = 0, _len = _ref.length; _i < _len; _i++) {
                        node = _ref[_i];
                        _results.push(node.textContent = message);
                    }
                    return _results;
                }

            };
    </script>
<script>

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
            url: '/warranty/grid-attachments-dealer',
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                'order_id': {{$warranty->id}},
                'type': 'warranty',

            },
            success: function (result) {

                $('#attachment-grid').html(result);
            }
        });


    }

    $(document).ready(function () {
        function deleteAttachmentRow(_this, options, count) {

            var conf = confirm("Are you sure you want to Delete Attachment ID: " + count + '?');

            if (conf == true) {


                var row = $(_this).closest(".data-row");


                var attachment_id = row.children(".result_id").text();

                var warranty_id = {{$warranty->id}};


                $(_this).closest('tr').remove();

                let rowCount = $('#notes-table tr').length;
                if (rowCount > 1) {
                    $('#btn-show').css('display', 'block');
                } else {
                    $('#btn-show').css('display', 'none');
                }

                $.ajax({
                    url: '/warrantyapi/delete-attachment',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'attachment_id': attachment_id,
                        'warranty_id': warranty_id,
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

        $('#attachment-tab').on('click', function () {

            gridView();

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
    });
</script>
