@extends('layouts.app')
@section('title', 'Admin Edit Service')
@section('content')

    <style>
        .required:after {
            content: " *";
            color: red;
        }
    </style>
    <style type="text/css">

        /**************NEW CSS 2022********************/

        label {
            display: inline-block;
            margin-bottom: .2rem;
            font-size: 14px;
        }

        .form-control {
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        .btn.btn-primary.back_button.btn-main {
            /*background: #46a546 !important;*/
            color: #fff !important;
            margin-top: -10px;
            /*border: 1px solid #46a546 !important;*/
        }

        .container.admin-edit-main td, .table th {
            padding: .20rem .20rem;
            vertical-align: top;
            border: 1px solid #e3e6f0 !important;
            font-size: 14px;
        }

        /***************** NAV TAB ********************/

        nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
            color: #000;
            background-color: #fff;
            border-color: #dddfeb #dddfeb #fff;
        }

        .nav-tabs .nav-link {
            margin-bottom: -1px;
            border-top: 1px solid #ccc;
            border-top-left-radius: .35rem;
            border-top-right-radius: .35rem;
            background: #f7f7f7;
            margin-right: 5px;
            border-right: 1px solid #ccc;
            border-left: 1px solid #ccc;
        }

        .nav-link {
            display: block;
            padding: 4px 15px;
            font-size: 15px;
            color: #212121;
            font-weight: 300 !important;
        }

        .container.admin-edit-main .nav-item.back a {
            background: #2162a3;
            border: #2162a3 1px solid;
            color: #fff;
        }

        .invoice_items tr {
            border-style: hidden;
        }

        .back_button {
            color: #fff;
            background-color: #4e73df;
            border-color: #4e73df;
            position: absolute;
            right: 4px;
            float: right;
            margin: 2px auto;
        }

        li.nav-item.back {
            /* display: block; */

            /* width: 300px; */
            position: absolute;
        }

        .nav-tabs {
            border-bottom: 1px solid #dddfeb;
            background: #dddfeb;
            color: #fff;
            background: #fff;
        }

        #cancel {
            /*background: #000;*/
        }

        .table td {
            padding: .75rem;
            vertical-align: top;
            border: 1px solid #e3e6f0 !important;
            color: #585858;
        }

        .nav-tabs a {
            color: #013273;
            font-size: 15px;
        }

        .container.admin-edit-main .nav-item.pdf a {
            background: #46a546;
            border-color: #46a546;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -.75rem;
            margin-left: 0;
        }

        .btn-primary:not(:disabled):not(.disabled).active, .btn-primary:not(:disabled):not(.disabled):active, .show > .btn-primary.dropdown-toggle {
            color: #fff;
            background-color: #2162a3;
            border-color: #2162a3;
        }

        .btn-primary.focus, .btn-primary:focus {
            color: #fff;
            background-color: #2162a3;
            border-color: #2162a3;
            box-shadow: 0 0 0 .2rem rgba(105, 136, 228, .5);
        }

        h3 {
            padding-left: 10px;
        }

        #payment_submit {
            margin-left: 10px;
        }

        #payment_refund {
            margin-left: 10px;
        }

        #history td br {
            margin-bottom: 5px !important;
        }

        .text-warning {
            color: #2162a3 !important;
            font-weight: bold;
        }

        #summary .form-control {
            padding: .20rem 0 !important;
        }

        #summary .form-control {
            display: block;
            width: 100%;
            height: auto;
            padding: .15em 0rem;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.5;
            /* color: #1a4d80 !important; */
            background-color: transparent;
            background-clip: padding-box;
            border: none !important;
            border-radius: 0rem;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        #summary .table td {
            padding: .10rem .40rem !important;
            vertical-align: top;
            border: 1px solid #e3e6f0 !important;
            color: #585858;
            font-size: 14px;
        }

        #summary .table td:nth-of-type(1) {
            text-align: right;
        }

        #summary .table td:nth-of-type(2) {
            border-top: 2px solid #fff !important;
        }

        .invoice-main {
            padding: 5px 30px;
            font-size: 14px;
        }

        #profile #transaction_details td {
            padding: .0rem .20rem;
            vertical-align: top;
            border: 1px solid #e3e6f0 !important;
            color: #585858;
            font-size: 14px;
            line-height: 1.9;
            margin: 5px !important;
        }

        #profile #transaction_details table td, #profile #transaction_details th {
            padding: .15rem .20rem !important;
            vertical-align: top;
            border: 1px solid #e3e6f0 !important;
        }

        #profile .table thead th {
            vertical-align: bottom;
            border-bottom: 2px solid #e3e6f0;
            padding: .20rem .75rem;
        }

        .table.invoice_items td {
            padding: .0rem .20rem;
            border: 1px solid #e3e6f0 !important;
        }

        #profile .table td, .table th {
            padding: .20rem .20rem;
            vertical-align: top;
            border: 1px solid #e3e6f0 !important;
        }

        .btn.btn-danger {
            /*background: #e02d1b;*/
            /*color: #fff;*/
            /*padding: .0rem .75rem;*/
        }

        .card.summery-text p {
            font-size: 15px;
            font-weight: normal;
            color: #151515;
        }

        .card.summery-text b {
            font-size: 15px;
            color: #151515;
        }

        #profile .table.invoice_items {
            padding: .0rem .20rem;
            vertical-align: top;
            border: 1px solid #e3e6f0 !important;
            color: #585858;
            font-size: 14px;
            margin: 5px !important;
        }

        #documents hr {
            margin-top: .30rem;
            margin-bottom: .30rem;
        }

        /*****************Dashboard 2022 END*************/

        /************ @media only screen ****************/

        @media only screen and (max-width: 1320px) {
            .container.admin-edit-main .nav-item {
                width: 49%;
                background: transparent;
                color: #fff;
                margin: 2px 2px;
                color: #000;
            }

            .btn.btn-primary.back_button.btn-main {
                background: #46a546 !important;
                color: #fff !important;
                margin-top: 14px;
                border: 1px solid #46a546 !important;
            }

            .container.admin-edit-main .nav-tabs .nav-link {
                margin-bottom: -1px;
                border: 1px solid #eee;
                border-top-left-radius: .35rem;
                border-top-right-radius: .35rem;
                color: #000;
            }

            .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
                color: #2162a3 !important;
                background-color: #fff;
                border: 1px solid #c4c4c4;
            }
        }

        @media only screen and (max-width: 400px) {
            .container.admin-edit-main .nav-item {
                width: 100%;
                background: transparent;
                color: #fff;
                margin: 2px 2px;
                color: #000;
            }

            .btn.btn-primary.back_button.btn-main {
                background: #46a546 !important;
                color: #fff !important;
                margin-top: 5px;
                border: 1px solid #46a546 !important;
            }

            .container.edit-main .nav-item {
                width: 100%;
                background: transparent !important;
                color: #fff;
                margin: 5px 0;
                border-radius: 10px 10px 0 0;
            }
        }

        .overlay {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.7);
            transition: opacity 500ms;
            visibility: hidden;
            opacity: 0;
            z-index: 999;
        }

        .overlay:target {
            visibility: visible;
            opacity: 1;
        }

        .popup {
            margin: 150px auto;
            padding: 20px;
            background: red;
            border-radius: 5px;
            width: 50%;
            height: 325px;
            position: relative;
            transition: all 5s ease-in-out;
            z-index: 999;
        }

        .popup h2 {
            /*margin-top: 0;*/
            color: white;
            font-family: Tahoma, Arial, sans-serif;
        }

        .popup .close {
            position: absolute;
            top: 250px;
            left: 300px;
            transition: all 200ms;
            font-size: 30px;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }

        .popup .close:hover {
            color: #06D85F;
        }

        .popup .content {
            max-height: 30%;
            /*overflow: auto;*/
            color: white;
            text-decoration-color: red;
        }

        @media screen and (max-width: 700px) {

            .popup {
                width: 100%;
            }
        }

        .text-right {
            float: right !important;
        }

        /************@media only End****************/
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


                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ empty(old('tab')) || old('tab') == 'service-tab' ? 'active' : '' }}"
                           id="service-tab" data-toggle="tab" href="#service" role="tab"
                           aria-controls="service" aria-selected="true">Edit {{ $orgsettings->svccomm ?? 'SvcComm' }} : {{$service->id}} : Mfg : {{$mfg_name}}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ !empty(old('tab')) && old('tab') == 'hin-tab' ? 'active' : '' }}"
                           id="hin-tab" data-toggle="tab" href="#hin" role="tab"
                           aria-controls="hin" aria-selected="false">Assigned Boats - {{$assignedcount}}/{{count($servicehins)}}</a>
                    </li>

                    <li class="nav-item back">
                        <button class="btn btn-primary back_button btn-main black-btn" onclick="history.go(-1);">Back
                        </button>
                    </li>

                </ul>
                {{-- <div class="card-header" style="background: #232f3e !important;">
                     <span class="float-right">
                         <a class="btn btn-primary green-btn" href="{{ route('servicecommunications.index') }}">Service Communications</a>
                     </span>
                 </div>--}}


                <div class="card-body">

                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane active" id="service" role="tabpanel" aria-labelledby="service-tab">
                            {!! Form::model($service, ['route' => ['servicecommunications.update', $service->id], 'method'=>'PATCH']) !!}

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name" class="required"><strong>Mfg:</strong></label>
                                                <select id="mfg" class="form-control" name="mfg" required>
                                                    <option value="">Select Boat</option>

                                                    @foreach ($boats as $key => $boat)
                                                        <option value="{{$boat->id}}"
                                                                @if($service->mfg == $boat->id)  selected @endif>
                                                            {{$boat->name}}
                                                        </option>
                                                    @endforeach


                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name" class="required"><strong>Name:</strong></label>
                                                <input type="text" placeholder="Name" class="form-control" id="name"
                                                       required
                                                       name="name"
                                                       value="{{ $service->name }}"/>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name" class="required"><strong>Level:</strong></label>
                                                <select id="level" class="form-control" name="level" required>
                                                    <option value="">Select Level</option>
                                                    <option value="Service Bulletin"
                                                            @if($service->level == "Service Bulletin")  selected @endif>
                                                        Service
                                                        Bulletin
                                                    </option>
                                                    <option value="Service Alert"
                                                            @if($service->level == "Service Alert")  selected @endif>
                                                        Service
                                                        Alert
                                                    </option>

                                                </select>

                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name" class="required"><strong>Communication
                                                        #:</strong></label>
                                                <input type="text" placeholder="Communication" class="form-control"
                                                       id="communication" required
                                                       name="communication"
                                                       value="{{ $service->communication  }}"/>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name"><strong>Safety Recall #:</strong></label>
                                                <input type="text" placeholder="Safety Recall" class="form-control"
                                                       id="safety_recall"
                                                       name="safety_recall"
                                                       value="{{ $service->safety_recall }}"/>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name"><strong>Recall Issued By:</strong></label>
                                                <input type="text" placeholder="Recall Issued By" class="form-control"
                                                       id="recall_issued_by"
                                                       name="recall_issued_by"
                                                       value="{{ $service->recall_issued_by }}"/>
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
                                           }?>"/>
                                                    <span class="input-group-addon"><span
                                                            class="glyphicon glyphicon-calendar"
                                                            id='planned_pre_prod'></span></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name" class="required"><strong>Coverage
                                                        Type:</strong></label>

                                                <select id="coverage_type" class="form-control" name="coverage_type"
                                                        required>
                                                    <option value="">Select Coverage Type</option>
                                                    <option value="Service Covered If Under Warranty"
                                                            @if($service->coverage_type == "Service Covered If Under Warranty")  selected @endif>
                                                        Service Covered If Under Warranty
                                                    </option>
                                                    <option value="Always Covered"
                                                            @if($service->coverage_type == "Always Covered")  selected @endif>
                                                        Always Covered
                                                    </option>

                                                </select>

                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name" class="required"><strong>Must Be
                                                        Corrected:</strong></label>

                                                <select id="must_be_corrected" class="form-control"
                                                        name="must_be_corrected" required>
                                                    <option value="">Select</option>
                                                    <option value="Yes"
                                                            @if($service->must_be_corrected == "Yes")  selected @endif>
                                                        Yes
                                                    </option>
                                                    <option value="no"
                                                            @if($service->must_be_corrected == "no")  selected @endif>no
                                                    </option>

                                                </select>

                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-12">

                                            <div class="form-group">
                                                <label for="name" class="required"><strong>Description:</strong></label>
                                                <textarea type="text" rows="15" placeholder="Description"
                                                          class="form-control"
                                                          id="description" required
                                                          name="description">{{$service->description}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br/>
                            <div class="form-group" style="text-align: center !important;">
                                {{--                        <button type="submit" class="btn btn-primary" id="boats">Submit</button>--}}
                                <button name="redirect" type="submit" class="btn green-btn text-center" value="off"
                                        id="service">
                                    Submit
                                </button>
                                <button name="redirect" type="submit" class="btn text-center green-btn" value="on"
                                        id="service_submit">
                                    Submit and Close
                                </button>
                                <a class="btn btn-danger text-center red-btn"
                                   href="{{ route('servicecommunications.index') }}">Cancel</a>
                            </div>

                            {!! Form::close() !!}
                            <br/>

                            <link
                                href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                                rel="stylesheet">

                            <script
                                src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>


                            <form action="{{ route('servicecommunications.storeDropzone') }}" method="post"
                                  enctype="multipart/form-data" id="dropzone" class="dropzone">
                                @csrf
                                <div>
                                    <h3>Upload Multiple Images and Videos By Click On Box</h3>
                                </div>
                                <input type="hidden" id="service_iddropzone" name="service_iddropzone"
                                       value="{{$service->id}}">
                            </form>
                            <br/>
                            <div style="float: right;margin-right: 10px;">
                                <a href="/servicecommunications/downloadall/{{$service->id}}"
                                   id="downloadall_attachment">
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
                                    {{--<th>Created By</th>
                                    <th>Date</th>--}}
                                    <th>Name</th>

                                </tr>
                                </thead>

                                <?php $count = 1; ?>
                                @foreach(@$attachments as  $value => $option)

                                    <tr class="data-row" id="tr_{{$count}}">
                                            <?php //dd($data); ?>
                                        <td><a title="Delete" href="javascript:;"
                                               onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ $count }})"
                                               id="attachment-delete">
                                                <i class="fas fa-trash" style="color: #d52a1a"></i>
                                            </a></td>
                                        <td class="c">{{ $count }}</td>
                                        <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                        {{--<td class="created_by">{{$option->name}}</td>
                                        <td class="created_from"><?php echo date('m/d/Y',
                                                strtotime($option->created_at)); ?></td>--}}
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
                                            url: '/servicecommunications/delete-attachment/' + service_id,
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

                        <div
                            class="tab-pane fade {{ !empty(old('tab')) && old('tab') == 'hin-tab' ? 'show active' : '' }}"
                            id="hin" role="tabpanel" aria-labelledby="hin-tab">

                            <div class="row">
                                <div class="col-xl-12 col-lg-12">
                                    <div id="products-add">
                                        <p>
                                            Enter the Hull SN, then press the "Next" button.</p>
                                        <div class="form-group disabled-hull">

                                            <strong>Hull SN:</strong>
                                            <select id="hull_id" class="form-control" name=""></select>
                                        </div>
                                        <button type="button" class="btn green-btn" id="next-btn">Next
                                        </button>
                                    </div>
                                </div>


                            </div>
                            <div class="row" style="margin-top:20px;">

                                <div class="col-sm-12">

                                    <div id="hulldetails"></div>
                                </div>

                            </div>

                            <table id="editable" class="table table-on-create" width="100%">
                            </table>


                        </div>


                    </div>
                </div>
            </div>
        </div>

        <!-- Attachment Modal -->
        <div class="modal fade" id="editservicemodal" tabindex="-1" role="dialog"
             aria-labelledby="editservicemodal-label"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editservicemodal-label">Edit Service</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method='post' action='' enctype="multipart/form-data" id="modelformoptions">
                        <div class="modal-body" id="attachment-body-content">

                            <div class="card text-white bg-dark mb-0">
                                <div class="card-body">

                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">Completed Date</label>
                                        <input type="date" name="modal-input-completeddate" class="form-control"
                                               id="modal-input-completeddate">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">WC Claim ID</label>
                                        {{--<input type="text" name="modal-input-wcclaim" class="form-control"
                                               id="modal-input-wcclaim" >--}}
                                        <select class="form-control" name="modal-input-wcclaim"
                                                id="modal-input-wcclaim">
                                            <option value="0">Select</option>
                                        </select>
                                    </div>


                                </div>
                            </div>
                            <input type="hidden" name="servicehin-id" class="form-control" id="servicehin-id">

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


        @push('style')
            <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
            <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
            <style type="text/css">
                .dataTables_scrollHead {
                    /*position: sticky !important;*/
                    /*top: 0px;*/
                    /*z-index: 99;*/
                    /*background-color: white;*/
                    /*box-shadow: 0px 5px 5px 0px rgba(82, 63, 105, 0.08);*/
                }

                /*For color change*/
                .table .thead-dark th {
                    background-color: #232f3e !important;
                }
            </style>
            <style type="text/css">
                .dataTables_wrapper.no-footer .dataTables_scrollBody {
                    border-bottom: 1px solid #676a6c !important;
                }

                .container.inner-main.main-admindash table.dataTable thead th, table.dataTable thead td {
                    background: #232f3e !important;
                    border-right: 1.5px solid #fff;
                    color: #fff;
                    border-radius: 0px;
                    border-left: none;
                    border-top: none;
                    border-bottom: none;

                }

                .dataTables_scrollHeadInner .bordered.dataTable.no-footer {
                    border: 1px solid #000;
                    border-radius: 8px 8px 0 0;
                    border-top: none;
                }

                table tr:first-child th:last-child {
                    border-right: 1px solid #000 !important;
                }

                .dataTables_scroll th:first-child {
                    border-radius: 6px 0 0 0 !important;
                }

                .dataTables_scroll th:last-child {
                    border-radius: 0px 6px 0 0 !important;
                }

                #advance_filter textarea {

                    border: none !important;

                }

                /* This is the important CSS */
                table.dataTable {
                    table-layout: fixed;
                    width: 100%;
                    white-space: nowrap;
                    overflow: hidden;
                    font-size: 13px;

                }

                table.dataTable th {
                    white-space: nowrap;
                    overflow: hidden;
                }

                table.dataTable td {
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                /* CSS below is for appearance only */

                table.dataTable thead th {
                    text-align: left;

                    padding-top: 0.85rem; /* Centering the text */
                    padding-bottom: 0.5rem; /* Centering the text */
                    white-space: nowrap !important;
                }


                table.bordered th {
                    border-right: 1px solid whitesmoke;
                }


                table.bordered th:last-child {
                    border-right-width: 0;
                }

                table.bordered td {
                    border-top-width: 0;
                    border-left-width: 0;
                    border-right: 1.5px solid #dee2e6;
                    border-bottom: 1px solid #dee2e6;
                }

                table.bordered td:last-child {
                    border-right-width: 0;
                }

                .dataTables_scrollHead {

                    /*background: steelblue;*/
                    /*border-left: solid 1px steelblue !important;*/
                    /*border-right: solid 1px steelblue !important;*/
                    /*border-top-left-radius: 5px;*/
                    /*border-top-right-radius: 5px;*/

                    background: transparent !important;
                    border-left: none !important;
                    border-right: none !important;
                    border-top-left-radius: 5px;
                    border-top-right-radius: 5px;

                }


                #delete_status {
                    margin-top: 9px !important;
                }

                .toolbar span {
                    color: #1a4d80;
                }

                .container.inner-main th {
                    /*border-radius: 6px !important;*/
                }

                .container th {
                    /*border-radius: 6px !important;*/
                }

                .dataTables_wrapper .dataTables_filter {
                    float: right;
                    text-align: right;
                    color: #1a4d80 !important;
                }

                #editable_filter [type="search"] {
                    outline-offset: -2px;
                    -webkit-appearance: none;
                    border: 2px solid #232f3e !important;
                    box-shadow: 3px 3px 5px #ccc;
                    border-radius: 5px;
                }

                #editable_filter label {
                    color: #1a4d80;
                }

                #editable_filter:focus-visible {
                    outline: none !important;
                }

                #editable_filter input:focus-visible {
                    outline: none !important;
                }

                .dataTables_scrollHead table {
                    border: none;
                    margin-top: 0px !important;
                }

                .dataTables_scrollHead thead th {
                    border-top: none;
                    border-bottom: none;
                }

                .dataTables_scrollHeadInner, .table {
                    width: 100% !important
                }


                .dataTables_scrollBody {

                    border-left: solid 1px #676a6c;
                    border-right: solid 1px #676a6c;
                    border-bottom: solid 1px #676a6c;
                    border-radius: 0 0 8px 8px
                }

                th, td {
                    white-space: nowrap;
                }

                th.sorting_asc::after,
                th.sorting_desc::after {
                    content: "" !important;
                }

                @media screen and (max-width: 410px) {
                    table.dataTable thead th {
                        text-align: left;
                        padding-top: 0.85rem;
                        padding-bottom: 0.5rem;
                        white-space: nowrap !important;
                        width: 200px !important;
                    }
                }

                @media all and (max-width: 450px) {
                    table.dataTable thead th {
                        width: 200px !important;
                    }
                }

                .ui-widget-header {
                    border: none;
                    background: transparent;
                    color: #333333;
                    font-weight: bold;
                }

                #editable_next {
                    color: #fff !important;
                }

                .ui-state-disabled, .ui-widget-content .ui-state-disabled, .ui-widget-header .ui-state-disabled {
                    opacity: 100% !important;
                    filter: Alpha(Opacity=35);
                    background-image: none;
                }

                #editable_previous {
                    color: #fff !important;
                    background: #000;
                }

                .dataTables_wrapper .dataTables_paginate .fg-button {
                    box-sizing: border-box;
                    display: inline-block;
                    min-width: 1.5em;
                    padding: .5em;
                    margin-left: 2px;
                    text-align: center;
                    text-decoration: none !important;
                    cursor: pointer;
                    *cursor: hand;
                    border: 1px solid transparent;
                    background: #000 !important;
                    color: #fff !important;
                }

                @media all and (max-width: 450px) {
                    #advance_filter .col-sm-12.row {
                        padding-right: 0;
                    }

                    .dropdown-menu li {
                        margin: 5px 10px;
                    }

                    .dropdown-menu[x-placement^="bottom"], .dropdown-menu[x-placement^="left"], .dropdown-menu[x-placement^="right"], .dropdown-menu[x-placement^="top"] {
                        right: auto;
                        bottom: auto;
                        columns: auto 1 !important;
                        width: 90% !important;
                    }

                    .dropdown-menu.show li {
                        display: block;
                        margin: 5px 10px;
                    }

                    .container.boat-orders-new .btn.btn-default.btn-sm.dropdown-toggle {
                        width: 100%;
                        left: -21px !important;
                        position: relative;
                        padding: 10px;
                    }
                }

                table.dataTable thead th[data-is-resizable=true] {
                    border-left: 1px solid transparent;
                    border-right: 1px dashed #bfbfbf;
                }

                table.dataTable thead th.dt-colresizable-hover {
                    cursor: col-resize;
                    background-color: #eaeaea;
                    border-left: 1px solid #bfbfbf;
                }

                table.dataTable thead th.dt-colresizable-bound-min,
                table.dataTable thead th.dt-colresizable-bound-max {
                    opacity: 0.2;
                    cursor: not-allowed !important;
                }

                .dataTables_scrollHead {
                    position: sticky !important;
                    top: 0px;
                    /*z-index: 99;*/
                    background-color: white;
                    box-shadow: 0px 5px 5px 0px rgba(82, 63, 105, 0.08);
                }

                .overlay {
                    position: fixed;
                    top: 0;
                    bottom: 0;
                    left: 0;
                    right: 0;
                    background: rgba(0, 0, 0, 0.7);
                    transition: opacity 500ms;
                    /*visibility: hidden;*/
                    /*opacity: 0;*/
                }

                .popup {
                    margin: 150px auto;
                    padding: 20px;
                    background: red;
                    border-radius: 5px;
                    width: 28%;
                    height: 200px;
                    position: relative;
                }

                .popup h2 {
                    /*margin-top: 0;*/
                    color: white;
                    font-family: Tahoma, Arial, sans-serif;
                }

                .popup .close {
                    position: absolute;
                    top: 140px;
                    left: 150px;
                    transition: all 200ms;
                    font-size: 30px;
                    font-weight: bold;
                    text-decoration: none;
                    color: #ffffff;
                }

                .popup .close:hover {
                    color: #06D85F;
                }

                .popup .content {
                    max-height: 30%;
                    /*overflow: auto;*/
                    color: white;
                    text-decoration-color: red;
                }

                #closecancel {
                    left: 250px !important;
                }

                @media screen and (max-width: 700px) {

                    .popup {
                        width: 100%;
                    }
                }

                @media screen and (max-width: 450px) {
                    #closecancel {
                        left: 178px !important;
                    }

                    .popup .close {
                        left: 100px;
                    }
                }


            </style>
        @endpush

        @push('scripts')
            <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
            <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>

            <script>


                function deleteServiceHinsRow(_this, count) {

                    var conf = confirm("Are you sure you want to Delete Notes ID: " + count + '?');

                    if (conf == true) {


                        var row = $(_this).closest(".data-row");


                        var service_hinid = row.children(".result_id").text();


                        $(_this).closest('tr').remove();


                        $.ajax({
                            url: '/serviceapi/delete-servicehins',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'service_hinid': service_hinid,
                                'service_id': {{$service->id}},
                            },
                            success: function (result) {

                                alert('Service Hin Deleted');


                            }
                        });

                    }
                }

                $(document).ready(function () {

                    $(document).on('click', "#edit-service", function () {
                        $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                        var options = {
                            'backdrop': 'static'
                        };
                        $('#editservicemodal').modal(options)
                    })

                    $('#editservicemodal').on('show.bs.modal', function () {

                        var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                        var row = el.closest(".data-row");

                        // get the data
                        var service_hinid = el.data('item-id');
                        $("#servicehin-id").val(service_hinid);
                        var hull_id = row.children(".hull_sn").text();
                        var warranty_id = row.children(".wcid").text();
                        var completed_date = row.children(".completeddate").text();

                        $("#modal-input-completeddate").val(completed_date);
                        warranty_id = warranty_id.replace("WC", "");
                        $.ajax({
                            url: "{{url('serviceapi/GetWarrantyClaimID')}}",
                            type: "POST",
                            data: {
                                hull_id: hull_id,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {


                                $.each(res, function (key, value) {

                                    var sel = '';
                                    if (value == warranty_id) {
                                        sel = 'selected';
                                    }
                                    $("#modal-input-wcclaim").append('<option value="' + value + '" ' + sel + ' >WC' + value + '</option>');
                                });

                            }
                        });
                    });

                    $('#edit-submit').on('click', function (event) {

                        var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                        var row = el.closest(".data-row");

                        // get the data
                        var service_hinid = el.data('item-id');
                        var warranty_id = $("#modal-input-wcclaim").val();

                        var completed_date = $("#modal-input-completeddate").val();
                        if(warranty_id == 0)
                        {
                            alert('Please Select Warranty Claim ID');
                            return false;
                        }
                        if(completed_date == "")
                        {
                            alert('Please Select Completed Date');
                            return false;
                        }
                        event.preventDefault();
                        var data = new FormData(document.getElementById("modelformoptions"));
                        $.ajax({
                            url: "{{url('/serviceapi/editservicehin')}}",
                            type: "POST",
                            data: data,
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            enctype: 'multipart/form-data',
                            processData: false,  // tell jQuery not to process the data
                            contentType: false,   // tell jQuery not to set contentType
                            dataType: "json",
                            success: function (res) {
                                alert('Service  Edited');
                                //  $("#specs_" + model_spec_id).html(res);
                                row.children(".wcid").text('WC'+warranty_id);
                                row.children(".completeddate").text(completed_date);
                                event.preventDefault();
                            }
                        });
                    });

                    $('#editservicemodal').on('hide.bs.modal', function () {
                        $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')

                    })


                    $('#editable').on("click", "i[id^='delservicehin_']", function (e) {

                        var bid = this.id;

                        var result = bid.split('_');

                        if (confirm("Are you sure you want to Delete Service Hin ID: " + result[1] + '?')) {
                            $.ajax({
                                url: '/serviceapi/delete-servicehins',
                                type: 'POST',
                                data: {
                                    service_id: {{$service->id}},
                                    service_hinid: result[1],
                                },
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function (res) {

                                    // alert(JSON.stringify(res))
                                    //   console.log(res);
                                    $('#ordertrans' + result[1]).remove();
                                    alert('Service with ID ' + result[1] + ' Deleted Successfully');
                                }
                            });

                            //$("#transaction_details tr:eq(2)").remove();

                            e.preventDefault();
                        }
                    });

                    $('#hull_id').select2({
                        ajax: {
                            url: '/serviceapi/search-product-hull-id',
                            type: "post",
                            dataType: 'json',
                            delay: 250,
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: function (params) {
                                return {
                                    searchTerm: params.term, // search term
                                    mfg: {{$service->mfg}}
                                };
                            },
                            processResults: function (response) {
                                return {
                                    results: response
                                };
                            },
                            cache: true
                        }
                    });

                    $('#modal-input-wcclaim').select2();

                    $('#next-btn').on('click', function () {
                        $(this).remove();
                        $('#loading').show();
                        $('#hull_id').attr('disabled', 'disabled');
                        let prepare_hull_id = $('#hull_id').val();
                        let hull_text = $('#hull_id').text();
                        $.ajax({
                            type: 'POST',
                            url: '/serviceapi/search-hull-order',
                            data: {
                                hull_id: prepare_hull_id,
                                hull_text: hull_text,
                                service_id: {{$service->id}},
                            },
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (result) {
                                $('#hulldetails').html(result);
                            }
                        });
                    });

                    $('#hulldetails').on("click", "#claim", function (e) {


                        let service_id = $('#service_id').val();
                        let hull_id = $("select#hull_id option").filter(":selected").val();
                        let hull_text = $('#hull_id').text();

                        $.ajax({
                            type: 'POST',
                            url: '/serviceapi/service-post',
                            data: {
                                order_id: hull_id,
                                service_id: service_id,
                                hull_id_text: hull_text,
                            },
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (result) {
                                if (result.id == 0) {
                                    alert('Already Assigned');
                                }
                                location.href = '/servicecommunications/' + service_id + '/edit';
                                // console.log(result)
                            },
                        });
                    });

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


                    var response = '';
                    $.ajax({
                        type: "POST",
                        url: "{{ route('servicecommunications.servicehin') }}",
                        async: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'service_id': {{$service->id}},

                        },
                        success: function (text) {
                            response = text.data;


                        }
                    });

                    var columnDefs2 = [

                        {
                            title: "Action",

                            data: null,
                            targets: 0,
                            sortable: false,
                            render: function (data) {
                                return (data['action']);
                            }
                        },
                        {
                            title: "ID",

                            data: null,
                            targets: 1,
                            sortable: false,
                            render: function (data) {
                                return (data['id']);
                            }
                        },
                        {
                            title: "Order ID",

                            data: null,
                            targets: 2,
                            render: function (data) {
                                return (data['order_id']);
                            }
                        },

                        {
                            title: "DC ID",

                            data: null,
                            targets: 3,
                            render: function (data) {
                                return (data['dc_id']);
                            }
                        },
                        {
                            title: "Hull SN",
                            className: 'hull_sn',
                            data: null,
                            targets: 4,
                            render: function (data) {
                                return (data['hull_id']);
                            }
                        },
                        {
                            title: "Warranty Claim ID",
                            className: 'wcid',
                            data: null,
                            targets: 5,
                            render: function (data) {
                                if(data['warranty_id'] != null) {
                                    return ('WC' + data['warranty_id']);
                                }else {
                                    return  '';
                                }
                            }
                        },
                        {
                            title: "Manufacturer",

                            data: null,
                            targets: 6,
                            render: function (data) {
                                return (data['manufacturer']);
                            }
                        },
                        {
                            title: "Year",

                            data: null,
                            targets: 7,
                            render: function (data) {
                                return (data['year']);
                            }
                        },
                        {
                            title: "Model",

                            data: null,
                            targets: 8,
                            render: function (data) {
                                return (data['model']);
                            }
                        },
                        {
                            title: "Dealer",

                            data: null,
                            targets: 9,
                            render: function (data) {
                                return (data['dealer']);
                            }
                        },
                        {
                            title: "Customer",

                            data: null,
                            targets: 10,
                            render: function (data) {
                                return (data['customer']);
                            }
                        },
                        {
                            title: "City",

                            data: null,
                            targets: 11,
                            render: function (data) {
                                return (data['city']);
                            }
                        }, {
                            title: "State",

                            data: null,
                            targets: 12,
                            render: function (data) {
                                return (data['state']);
                            }
                        }, {
                            title: "Product Status",

                            data: null,
                            targets: 13,
                            sortable: false,
                            render: function (data) {
                                return (data['product_status']);
                            }
                        },
                        {
                            title: "Completed",

                            data: null,
                            targets: 14,
                            sortable: false,
                            className: 'completeddate',
                            render: function (data) {
                                return (data['completed_date']);
                            }
                        },
                        {
                            title: "Owned Date",

                            data: null,
                            targets: 15,
                            sortable: false,
                            render: function (data) {
                                return (data['owned_date']);
                            }
                        },

                    ];

                    var tableId = 'editable', table;
                    table = $('#' + tableId).DataTable({
                        "order": [[1, "desc"]],
                        "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                        destroy: true,
                        autoWidth: false,
                        columnDefs: columnDefs2,
                        deferRender: true,
                        /* dom: 't',*/
                        dom: 'l<"toolbar">frtip',

                        //dom: 'l<"toolbar">frtip',
                        // colReorder: true,
                        scrollX: true,
                        // scrollCollapse: true,
                        //scroller: true,
                        data: response,
                        createdRow: function (row, data, dataIndex) {
                            $(row).addClass('data-row');
                        },
                        initComplete: function (settings) {

                        },
                    });
                });

            </script>
            </script>
    @endpush

@endsection
