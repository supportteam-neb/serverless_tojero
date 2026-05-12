@extends('layouts.app')
@section('title', 'Admin Edit Service')
@section('content')

    <style>
        .required:after {
            content:" *";
            color: red;
        }
    </style>
    <div class="container">
        <div class="justify-content-center">
            <style type="text/css">
                i:hover {
                    cursor: pointer;
                }
            </style>
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Opps!</strong> Something went wrong, please check below errors.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">

                <div class="card-header">Service
                    <span class="float-right">
                        <a class="btn btn-primary green-btn" href="{{ route('servicecommunications.Dealerindex') }}">Service Communications</a>
                    </span>
                </div>


                <div class="card-body">


                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name" class="required"><strong>Mfg:</strong></label>
                                        <select id="mfg" class="form-control" name="mfg" disabled>
                                            <option value="">Select Boat</option>

                                            @foreach ($boats as $key => $boat)
                                                <option value="{{$boat->id}}" @if($service->mfg == $boat->id)  selected @endif>
                                                    {{$boat->name}}
                                                </option>
                                            @endforeach


                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name"><strong>Name:</strong></label>
                                        <input type="text" placeholder="Name" class="form-control" id="name" disabled
                                               name="name"
                                               value="{{ $service->name }}"/>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name"><strong>Level:</strong></label>
                                        <input type="text" placeholder="Level" class="form-control" id="level" disabled
                                               name="level"
                                               value="{{ $service->level }}"/>
                                    </div>
                                </div>



                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name"><strong>Safety Recall #:</strong></label>
                                        <input type="text" placeholder="Safety Recall" class="form-control" id="safety_recall"
                                               name="safety_recall"
                                               value="{{ $service->safety_recall }}" disabled/>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name"><strong>Recall Issued By:</strong></label>
                                        <input type="text" placeholder="Recall Issued By" class="form-control" id="recall_issued_by"
                                               name="recall_issued_by"
                                               value="{{ $service->recall_issued_by }}" disabled/>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name"><strong>Recall Date:</strong></label>
                                        <div class='input-group date' id="recall_date">
                                            <input type='datetime-local' name="recall_date" id='recall_date'
                                                   class="form-control"
                                                   value="<?php if (preg_match("/[1-9]/", @$service->recall_date)) {
                                               echo date("Y-m-d\TH:i", strtotime(@$service->recall_date));
                                           }?>" disabled/>
                                            <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                                                  id='planned_pre_prod'></span></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name"><strong>Coverage Type:</strong></label>
                                        <input type="text" placeholder="Coverage Type" class="form-control" id="coverage_type" required
                                               name="coverage_type"
                                               value="{{ $service->coverage_type }}" disabled/>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name"><strong>Must Be Corrected:</strong></label>
                                        <input type="text" placeholder="Must Be Corrected" class="form-control" id="must_be_corrected" required
                                               name="must_be_corrected"
                                               value="{{ $service->must_be_corrected }}" disabled/>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">

                                    <div class="form-group">
                                        <label for="name"><strong>Description:</strong></label>
                                        <textarea type="text" rows="15" placeholder="Description" class="form-control" id="description" required
                                                  name="description" disabled>{{$service->description}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br />



<br />

                    <link
                        href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                        rel="stylesheet">

                    <script
                        src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>



                    <br/>
                    <div style="float: right;margin-right: 10px;">
                        <a href="/servicecommunications/downloadall/{{$service->id}}" id="downloadall_attachment">
                            <button type="button" class="btn green-btn" id="image-submit">Download All
                            </button>
                        </a>
                    </div>
                    <br/>
                    <table class="table table-on-create" id="attachment-table"
                           style="margin-top: 30px;">
                        <thead class="thead-dark table-bordered">
                        <tr class="">
                            <th></th>
                            <th>ID</th>

                            <th>Name</th>

                        </tr>
                        </thead>

                        <?php $count = 1; ?>
                        @foreach(@$attachments as  $value => $option)

                            <tr class="data-row" id="tr_{{$count}}">
                                    <?php //dd($data); ?>
                                <td></td>
                                <td class="c">{{ $count }}</td>
                                <td style="display: none;" class="result_id">{{ $option->id}}</td>

                                <td class="image_name"><a id="show-attachment-service"
                                                          data-item-id="{{ $option->id }}"
                                                          title="{{ $option->filename }}"
                                                          style="margin: 0 auto;display: inline;cursor: pointer">{{$option->filename}} </a>
                                </td>


                                    <?php $count++; ?>
                            </tr>
                        @endforeach
                    </table>
                    <script type="text/javascript">
                        /*  Dropzone.options.imageUpload = {
                              maxFilesize         :       1,
                              acceptedFiles: ".jpeg,.jpg,.png,.gif"
                          };*/
                        Dropzone.options.dropzone =
                            {
                                maxFiles: 15,
                                maxFilesize: 50,
                                //~ renameFile: function(file) {
                                //~ var dt = new Date();
                                //~ var time = dt.getTime();
                                //~ return time+"-"+file.name;    // to rename file name but i didn't use it. i renamed file with php in controller.
                                //~ },
                                acceptedFiles: ".jpeg,.jpg,.png,.gif,application/pdf,.mp4,.mkv,.avi, .doc, .docx, .mov",
                                addRemoveLinks: true,
                                timeout: 50000,
                                init: function () {

                                    // Get images
                                    var myDropzone = this;
                                    $.ajax({
                                        url: '/servicecommunications/getAttachments/' + {{$service->id}},
                                        type: 'GET',
                                        dataType: 'json',
                                        success: function (data) {
                                            //console.log(data);
                                            $.each(data, function (key, value) {

                                                /* var file = {name: value.name, size: value.size};
                                                 myDropzone.options.addedfile.call(myDropzone, file);
                                                 myDropzone.options.thumbnail.call(myDropzone, file, value.path);
                                                 myDropzone.emit("complete", file);*/
                                            });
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
                                                url: '/servicecommunications/DeleteAttachments/' + {{$service->id}},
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
                                        '<td>&nbsp;' +
                                        '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),' + response.lastinsert.id + ',' + table_counter + ')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                                        '<td class="c">' + table_counter + '</td>' +
                                        '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +

                                        '<td class="created_from">' + response.lastinsert.name + '</td>' +
                                        '<td class="created_by">' + finalDate + '</td>' +
                                        '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-service" data-item-id="' + response.lastinsert.id + '" title="' + response.lastinsert.filename + '" style="margin: 0 auto;display: inline;cursor: pointer" >' + response.lastinsert.filename + '</a></td>' +
                                        '</tr>';


                                    $('#attachment-table').append(html);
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


                        function deleteAttachmentRow(_this, options, count) {

                            var conf = confirm("Are you sure you want to Delete Service  Attachment ID: " + count + '?');

                            if (conf == true) {


                                var row = $(_this).closest(".data-row");


                                var attachment_id = row.children(".result_id").text();

                                var service_id = {{$service->id}};


                                $(_this).closest('tr').remove();

                                let rowCount = $('#notes-table tr').length;
                                if (rowCount > 1) {
                                    $('#btn-show').css('display', 'block');
                                } else {
                                    $('#btn-show').css('display', 'none');
                                }

                                $.ajax({
                                    url: '/servicecommunications/delete-attachment/'+service_id,
                                    type: 'POST',
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    data: {
                                        'attachment_id': attachment_id,
                                        'service_id': service_id,
                                    },
                                    success: function (result) {


                                    }
                                });

                            }
                        }



                    </script>
                </div>
            </div>
        </div>
    </div>



    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>

    <script>

        $(document).ready(function () {

            $(document).on('click', '#show-attachment-service', function () {


                //console.log($(this).data('itemId'));
                var service_attachment_id = $(this).data('itemId');
                $.ajax({
                    url: "{{url('servicecommunications/GetAttachments')}}",
                    type: "POST",
                    data: {
                        service_attachment_id: service_attachment_id,
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        window.open(res, '_blank');
                    }
                });
            });
        });

    </script>
    </script>


@endsection
