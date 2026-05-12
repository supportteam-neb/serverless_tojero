@extends('layouts.app')
@section('title', 'Edit Customer')
@section('content')
    <div class="container edit-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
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
            <style type="text/css">
                .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
                    color: #333;
                    background-color: #fff;
                    border-color: #dddfeb #dddfeb #fff;
                }

                .back_button {
                    color: #fff;
                    background-color: #46a546 !important;
                    border-color: #46a546 !important;
                    position: absolute;
                    float: right;
                    margin: -9px auto;
                    font-size: 14px;

                }

                .back_button {
                    color: #fff;
                    /*background-color: #4e73df !important;
                    border-color: #4e73df !important;*/
                    position: absolute;
                    float: right;
                    margin: 2px auto;

                }

                li.nav-item.back {
                    /* display: block; */
                    right: 82px;
                    /* width: 300px; */
                    position: absolute;
                }

                /* Float four columns side by side */
                .column {
                    float: left;
                    width: 25%;
                    padding: 10px 10px;
                }

                /* Remove extra left and right margins, due to padding */
                .row {
                    margin: 0 -5px;
                }

                /* Clear floats after the columns */
                .row:after {
                    content: "";
                    display: table;
                    clear: both;
                }

                /* Responsive columns */
                @media screen and (max-width: 600px) {
                    .column {
                        width: 100%;
                        display: block;
                        margin-bottom: 20px;
                    }
                }

                /* Style the counter cards */
                .card {
                    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
                    padding: 16px;

                    background-color: white;
                }
            </style>
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                               aria-controls="home" aria-selected="true" style="text-transform: none;">
                                Edit Customer: {{$customer['email']}}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" {{ !empty(old('tab')) && old('tab') == 'schedule-tab' ? 'active' : '' }}
                             id="schedule-tab" data-toggle="tab" href="#schedule" role="tab"
                            aria-controls="schedule" aria-selected="false">{{ $product_name}}</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ !empty(old('tab')) && old('tab') == 'attachment-tab' ? 'active' : '' }}"
                               id="attachment-tab" data-toggle="tab" href="#attachment" role="tab"
                               aria-controls="attachment"
                               aria-selected="false">Documents <?php if (@$attachments) {
                                    echo "<span id='attachmentcount'>(" . count(@$attachments) . ")</span>";
                                } ?></a>
                        </li>

                        <li class="nav-item back float-right1">
                            <a class="btn green-btn" href="{{ route('customer.home') }}">Customers</a>
                        </li>

                    </ul>

                </div>
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            {!! Form::model($customer, ['route' => ['customer.updatecustomer', $customer->id], 'method'=>'POST']) !!}
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="firstname"><strong>First name:</strong></label>
                                        {!! Form::text('firstname', null, array('placeholder' => 'First Name','class' => 'form-control', 'id' => 'firstname', 'required'=>'required')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="lastname"><strong>Last name:</strong></label>
                                        {!! Form::text('lastname', null, array('placeholder' => 'Last Name','class' => 'form-control', 'id' => 'lastname', 'required'=>'required')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="company_owned"><strong>Is this product company
                                                owned?</strong></label>
                                        <input type="checkbox" placeholder="Name" class="form-control"
                                               id="company_owned" name="company_owned"
                                               value="1" <?php if ($customer[ 'company_owned' ] == 1) echo "checked='checked'"; ?> />
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="companyname"><strong>Company name:</strong></label>
                                        {!! Form::text('companyname', null, array('placeholder' => 'Company Name','class' => 'form-control', 'id' => 'companyname')) !!}
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="birthday"><strong>Birthday</strong></label>
                                        {!! Form::date('birthday', null, array('placeholder' => 'Birthday','class' => 'form-control', 'id' => 'birthday')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="alt_contact_type"><strong>Alt. contact type</strong></label>
                                        <select name="alt_contact_type" class="form-control" id="alt_contact_type">
                                            <option value="">Select</option>

                                            <option
                                                value="Co-Owner" {{ ($customer['alt_contact_type'] == "Co-Owner") ?'selected':'' }}>
                                                Co-Owner
                                            </option>
                                            <option
                                                value="Spouse" {{ ($customer['alt_contact_type'] == "Spouse") ?'selected':'' }}>
                                                Spouse
                                            </option>
                                            <option
                                                value="Relative" {{ ($customer['alt_contact_type'] == "Relative") ?'selected':'' }}>
                                                Relative
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="alt_firstname"><strong>Alt. contact first name</strong></label>

                                        {!! Form::text('alt_firstname', null, array('placeholder' => 'Alt. contact first name','class' => 'form-control', 'id' => 'alt_firstname')) !!}
                                    </div>
                                </div>


                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="alt_lastname"><strong>Alt. contact last name</strong></label>

                                        {!! Form::text('alt_lastname', null, array('placeholder' => 'Alt. contact last name','class' => 'form-control', 'id' => 'alt_lastname')) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="alt_birthday"><strong>Alt. contact birthday</strong></label>

                                        {!! Form::date('alt_birthday', null, array('placeholder' => 'Alt. contact Birthday','class' => 'form-control', 'id' => 'alt_birthday')) !!}

                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="cust_type"><strong>Customer type</strong></label>
                                        {!! Form::text('cust_type', null, array('placeholder' => 'Alt. contact last name','class' => 'form-control', 'id' => 'cust_type','disabled')) !!}
                                    </div>
                                </div>



                                {{--<div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="country"><strong>Country</strong></label>
                                        <select id="country" class="form-control" name="country" required>
                                            <option value="">Select Country</option>
                                            @foreach ($countries as $data)
                                                <option
                                                    value="{{$data->id}}" {{ ($customer['country'] == $data->id) ?'selected':'' }}>
                                                    {{$data->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>--}}

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="address1"><strong>Country</strong></label>

                                        {!! Form::text('country', null, array('placeholder' => 'Country','class' => 'form-control', 'id' => 'country')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="address1"><strong>Address 1</strong></label>

                                        {!! Form::text('address1', null, array('placeholder' => 'Address 1','class' => 'form-control', 'id' => 'address1')) !!}
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="address2"><strong>Address 2</strong></label>


                                        {!! Form::text('address2', null, array('placeholder' => 'Address 2','class' => 'form-control', 'id' => 'address2')) !!}
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="address1"><strong>State</strong></label>

                                        {!! Form::text('state', null, array('placeholder' => 'State','class' => 'form-control', 'id' => 'state')) !!}
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="address1"><strong>City</strong></label>

                                        {!! Form::text('city', null, array('placeholder' => 'City','class' => 'form-control', 'id' => 'city')) !!}
                                    </div>
                                </div>
                               {{-- <div class="col-sm-3">
                                    <div class="form-group" col-md-6>
                                        <label for="state"><strong>State</strong></label>
                                        <select id="state" class="form-control" name="state" required>
                                            @foreach ($states as $data)
                                                <option
                                                    value="{{$data->id}}" {{ ($customer['state'] == $data->id) ?'selected':'' }}>
                                                    {{$data->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group" col-md-6>
                                        <label for="city"><strong>City</strong></label>
                                        <select id="city" class="form-control" name="city" required>
                                            @foreach ($city as $data)
                                                <option
                                                    value="{{$data->id}}" {{ ($customer['city'] == $data->id) ?'selected':'' }}>
                                                    {{$data->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>--}}
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="inputZip"><strong>Postal code</strong></label>

                                        {!! Form::text('zip', null, array('placeholder' => 'Zip','class' => 'form-control', 'id' => 'zip')) !!}
                                    </div>

                                </div>

                            </div>

                            <div class="row">


                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="homephone"><strong>Home Phone</strong></label>


                                        {!! Form::text('homephone', null, array('placeholder' => 'Home Phone','class' => 'form-control', 'id' => 'homephone')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="cellphone"><strong>Cell Phone</strong></label>

                                        {!! Form::text('cellphone', null, array('placeholder' => 'Cell Phone','class' => 'form-control', 'id' => 'cellphone')) !!}
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="companyphone"><strong>Company Phone</strong></label>

                                        {!! Form::text('companyphone', null, array('placeholder' => 'Company Phone','class' => 'form-control', 'id' => 'companyphone')) !!}

                                    </div>
                                </div>

                                <div class="col-sm-3">

                                    <div class="form-group">
                                        <label for="email"><strong>Email</strong></label>

                                        {!! Form::text('email', null, array('placeholder' => 'Email','class' => 'form-control', 'id'=>'email')) !!}
                                    </div>
                                </div>
                            </div>

                            <div class="row">


                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="cust_id"><strong>Customer ID</strong></label>

                                        {!! Form::text('id', null, array('placeholder' => 'Customer ID','class' => 'form-control', 'id'=>'cust_id', 'disabled',)) !!}
                                    </div>
                                </div>


                            </div>
                            <br>
                            <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                            <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                            <a class="btn red-btn" href="{{ route('customer.home') }}">Cancel</a>

                            @can('crm-customer-transfer')
                                @if($customer->in_customer == 1 && $customer->in_crm == 0)

                                    <input id="movetocrm" type="checkbox" data-toggle="toggle"
                                           data-off="Add to CRM" data-on="Remove from CRM"
                                           data-offstyle="success" data-onstyle="danger" data-width="200"
                                           data-height="37"
                                           style="background-color: #46a546 !important;" class="">

                                @elseif($customer->in_crm == 1 && $customer->in_customer == 1)
                                    <input id="movetocrm" type="checkbox" data-toggle="toggle"
                                           data-off="Add To CRM" data-on="Remove from CRM"
                                           data-offstyle="success" data-onstyle="danger" data-width="200"
                                           data-height="37"
                                           style="background-color: #a44646 !important;" class="" checked>
                                @endif
                            @endcan
                            {!! Form::close() !!}
                        </div>

                        <div class="tab-pane fade" {{ old('tab') == 'schedule-tab' ? 'show active' : '' }}
                        id="schedule" role="tabpanel" aria-labelledby="schedule-tab">

                            <div align="right">

                                <a href="#" id="deliver_product" class="btn green-btn text-right">Deliver</a>

                            </div>
                            <div id="products">
                                <table class="table table-bordered table-hover" id="editable">
                                    <thead>
                                    <tr style="text-align: center;">
                                        <th><strong>DC ID</strong></th>
                                        <th><strong>ORDER #</strong></th>
                                        <th><strong>Manufacturer</strong></th>
                                        <th><strong>Year</strong></th>
                                        <th><strong>Model</strong></th>
                                        <th><strong>{{config('labels.hull_label')}}</strong></th>
                                        <th><strong>Color</strong></th>
                                        <th><strong>Engine</strong></th>
                                        <th><strong>{{config('labels.engine_label')}}</strong></th>
                                        <th><strong>{{config('labels.trailer_label')}}</strong></th>
                                        <th><strong>Mfg Status</strong></th>
                                        <th><strong>Dlr Status</strong></th>
                                        <th><strong>Owned Date</strong></th>
                                    </tr>
                                    @if($products->count())
                                        <tbody>
                                        @foreach($products as $key => $product)
                                            <tr>
                                                <td style="text-align: center">{{$product->dc_id}}</td>
                                                <td style="text-align: center"></td>
                                                <td style="text-align: center">{{$product->mfg}}</td>
                                                <td style="text-align: center">{{$product->year}}</td>
                                                <td style="text-align: center">{{$product->model}}</td>
                                                <td style="text-align: center">{{$product->hull_id}}</td>
                                                <td style="text-align: center">{{$product->color}}</td>
                                                <td style="text-align: center">{{$product->engine}}</td>
                                                <td style="text-align: center">{{$product->engine_no}}</td>
                                                <td style="text-align: center">{{$product->trailer_id}}</td>
                                                <td style="text-align: center">{{$product->mfg_status}}</td>
                                                <td style="text-align: center">Owned</td>
                                                <td style="text-align: center">{{$product->date_owned}}</td>


                                            </tr>
                                        @endforeach

                                        </tbody>
                                        @endif
                                        </thead>
                                </table>
                                <div class="d-flex justify-content-center">
                                    {{ $products->render('pagination::bootstrap-4') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-8 col-lg-8">
                                    <div id="products-add" style="display: none">
                                        <p>
                                            Enter the Hull SN, then press the "Search" button to see if the boat is already in HullPlan.
                                            {{-- If the product is not found, you will be directed to the next page where you can select the Make, Year, and Model.--}}</p>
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

                                <div class="col-xl-8 col-lg-8">

                                    <div id="hulldetails"></div>
                                </div>


                            </div>


                            <div class="row" style="margin-top:20px;">

                                <div class="col-xl-8 col-lg-8">

                                    <div id="productdetails"></div>
                                </div>


                            </div>

                        </div>

                        <div class="tab-pane fade  {{ !empty(old('tab')) && old('tab') == 'attachment-tab' ? 'show active' : '' }}"  id="attachment" role="tabpanel" aria-labelledby="attachment-tab">


                            <link
                                href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                                rel="stylesheet">

                            <script
                                src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>


                            <form action="{{ route('customerdropzone.storeDropzone') }}" method="post"
                                  enctype="multipart/form-data" id="dropzone" class="dropzone">
                                @csrf
                                <div>
                                    <h3>Upload Multiple Images and Videos By Click On Box</h3>
                                </div>
                                <input type="hidden" id="customer_iddropzone" name="customer_iddropzone"
                                       value="{{$customer->id}}">
                            </form>
                            <br/>
                            <div style="float: right;margin-right: 10px;">
                                <a href="/customerapi/downloadall/{{$customer->id}}" id="downloadall_attachment">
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
                                    <th>Created By</th>
                                    <th>Date</th>
                                    <th>Name</th>

                                </tr>
                                </thead>

                                    <?php $count = 1; ?>
                                @foreach($attachments as  $value => $option)

                                    <tr class="data-row" id="tr_{{$count}}">
                                            <?php //dd($data); ?>
                                        <td><a title="Delete" href="javascript:;"
                                               onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ $count }})"
                                               id="attachment-delete">
                                                <i class="fas fa-trash" style="color: #d52a1a"></i>
                                            </a></td>
                                        <td class="c">{{ $count }}</td>
                                        <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                        <td class="created_by">{{$option->name}}</td>
                                        <td class="created_from"> {{ \Carbon\Carbon::parse($option->created_at,'UTC')->timezone($userTz)->format('m/d/Y') }}</td>
                                        <td class="image_name"><a id="show-attachment-warranty"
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
                                                url: '/customerapi/getAttachments/' + {{$customer->id}},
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
                                                        url: '/customerapi/DeleteAttachments/' + {{$customer->id}},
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
                                            day = dteSplit[2].split(" ");

                                            finalDate = month + "/" + day[0] + "/" + yr;

                                            let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                                '<td>&nbsp;' +
                                                '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),' + response.lastinsert.id + ',' + table_counter + ')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                                                '<td class="c">' + table_counter + '</td>' +
                                                '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                                                '<td class="created_from">' + response.lastinsert.name + '</td>' +
                                                '<td class="created_by">' + finalDate + '</td>' +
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

                            </script>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    @push('style')
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
        <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css"
              rel="stylesheet">
    @endpush


    @push('scripts')
        <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<!--        <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>

            function deleteAttachmentRow(_this, options, count) {

                var conf = confirm("Are you sure you want to Delete Document ID: " + count + '?');

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var attachment_id = row.children(".result_id").text();

                    var customer_id = {{$customer->id}};


                    $(_this).closest('tr').remove();

                    $.ajax({
                        url: '/customerapi/delete-attachment',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'attachment_id': attachment_id,
                            'customer_id': customer_id,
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

            $('#alt_contact_type').select2();
            $('#hull_id').select2({
                ajax: {
                    url: '/customerapi/search-product-hull-id',
                    type: "post",
                    dataType: 'json',
                    delay: 250,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function (params) {
                        return {
                            searchTerm: params.term // search term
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


            $('#next-btn').on('click', function () {

                $(this).remove();
                $('#loading').show();

                $('#hull_id').attr('disabled', 'disabled');


                let prepare_hull_id = $('#hull_id').val();
                let hull_text = $('#hull_id').text();

                $.ajax({
                    type: 'POST',
                    url: '/customerapi/search-hull-order',
                    data: {
                        hull_id: prepare_hull_id,
                        hull_text: hull_text,
                        customer_id:{{$customer['id']}},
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

            $('#schedule-tab').on('click', function () {

            })
            $(document).on('change', "#movetocrm", function () {


                var isChecked = $("#movetocrm").is(":checked");

                if (isChecked === true) {

                    $.ajax({
                        url: "{{url('Customer/MoveToCRM')}}",
                        type: "POST",
                        data: {
                            customer_id: {{$customer->id}},
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        beforeSend: function () {
                            //$("#overlay").fadeIn();
                        },
                        complete: function () {
                            //$("#overlay").fadeOut();
                        },
                        success: function (res) {

                            location.reload(true);
                        }
                    });

                } else {

                    $.ajax({
                        url: "{{url('Customer/RemoveFromCRM')}}",
                        type: "POST",
                        data: {
                            customer_id: {{$customer->id}},
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        beforeSend: function () {
                            //$("#overlay").fadeIn();
                        },
                        complete: function () {
                            //$("#overlay").fadeOut();
                        },
                        success: function (res) {

                            location.reload(true);
                        }
                    });
                }


            });

            $(document).ready(function () {


                $(document).on('click', '#show-attachment-warranty', function () {


                    //console.log($(this).data('itemId'));
                    var customer_attachment_id = $(this).data('itemId');
                    $.ajax({
                        url: "{{url('customerapi/GetAttachments')}}",
                        type: "POST",
                        data: {
                            customer_attachment_id: customer_attachment_id,
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            window.open(res, '_blank');
                        }
                    });
                });

                $('[name="company_owned"]').change(function()
                {
                    if ($(this).is(':checked')) {
                        // Do something...
                        $('#companyname').prop('required', true);
                    }else{

                        $('#companyname').prop('required', false);
                    }
                });


                $('#hulldetails').on('click', '#product-transfer', function () {

                    var customer_id = $('#customer').val();
                    if (customer_id == "") {

                        alert("Please select a Customer");
                        $('#customer').focus();
                        return false;
                    }

                    var hull_id = $('#hull_id').val();
                    var oldcustomer_id = {{$customer['id']}}
                    $.ajax({
                        type: 'POST',
                        url: '/customerapi/search-product-order',
                        data: {
                            hull_id: hull_id,
                            customer_id: customer_id,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {

                            $('#transfer-button').css('display', 'none');
                            $('#productdetails').html('<table id="Table3" cellspacing="0" cellpadding="0" width="100%" border="0" style="padding-left: 100px;padding-right: 100px;"><tbody><tr><td colspan="2"><span id="cDDPTCCW_lFin" style="font-weight:bold;">Once you complete this wizard, the product will be allocated to this Customer.</span><br><br></td></tr><tr><td valign="top"></table>  {!! Form::open(array('route' => 'customer.transferproductscustomer','method'=>'POST')) !!}<div class="row"><div class="col-sm-4"><div class="form-group"><label for="mfg"><strong>Make:</strong></label><input type="text" class="form-control" id="mfg" required name="mfg"  value="' + result.mfg + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="year"><strong>Year:</strong></label><input type="text"  class="form-control" id="year" required name="year"  value="' + result.year + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="model"><strong>Model:</strong></label><input type="text"  class="form-control" id="model" required name="model"  value="' + result.model + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="hull_id"><strong>Unique ID:</strong></label><input type="text"  class="form-control" id="hull_id" required name="hull_id"  value="' + result.hull_id + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="customer"><strong>Customer:</strong></label><input type="text"  class="form-control" id="customer" required name="customer"  value="' + result.firstname + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="mfg_status"><strong>Mfg product status:</strong></label><input type="text"  class="form-control" id="mfg_status" required name="mfg_status"  value="' + result.mfg_status + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="product_status"><strong>Dealer product status:	</strong></label><input type="text"  class="form-control" id="product_status" required name="product_status"  value="Owned" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_deliver"><strong>Date Delivered:	</strong></label><input type="text"  class="form-control" id="date_deliver" required name="date_deliver"  value="' + result.date_delivered + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_owned"><strong>Date Owned:	</strong></label><input type="date"  class="form-control" id="date_owned"  name="date_owned" required  value="" max="<?php echo date("Y-m-d"); ?>" /></div></div> <button type="submit" class="btn green-btn" id="products_add">Submit</button> <button type="button" class="btn red-btn" id="products_cancel" style="margin-left: 20px;">Cancel</button></div><input type="hidden" class="form-control" id="order_id" name="order_id" value="' + result.order_id + '"> <input type="hidden" class="form-control" id="customer_id" name="customer_id" value="' + result.cust_id + '"> <input type="hidden" class="form-control" id="hull_id" name="hull_id" value="' + result.hull_id + '"><input type="hidden" class="form-control" id="oldcustomer_id" name="oldcustomer_id" value="' + oldcustomer_id + '">{!! Form::close() !!}');
                        }
                    });

                });
                $('#hulldetails').on('click', '#product-add-continue', function () {


                    $('#product-add-continue').css('display', 'none');
                   // var ddcustomer = '<div class="form-group"><label class="col-form-label" for="modal-input-id"><strong>Customer Name</strong></label><select id="customer" class="form-control" name="customer" required><option value="">Select Customer</option>                          @foreach ($allcustomers as $data)
                        <option value="{{$data->id}}"> {{$data->firstname}} {{$data->lastname}}</option>                            @endforeach </select></div><br /><span id="transfer-button"><button type="button" class="btn btn-primary" id="product-transfer" data-dismiss="modal">Tranfer</button><a href="/customer/createcustomer"> <button type="button" class="btn btn-primary" id="product-add-new-customer" data-dismiss="modal">Add New Customer</button></a></span>';

                    var ddcustomer = '<div class="form-group"><label class="col-form-label" for="modal-input-id"><strong>Customer Name : </strong></label><input type="text" disabled value="{{ $customer['firstname']  }} {{ $customer['lastname']  }}"></div><br /><span id="transfer-submit"><button type="button" class="btn green-btn" id="product-transfer-submit" data-dismiss="modal">Next</button></span>';

                    $('#hulldetails').append(ddcustomer);


                });


                $('#hulldetails').on('click', '#product-transfer-submit', function () {

                    var customer_id = <?=$customer['id']?>;

                    var hull_id = $('#hull_id').val();

                    var oldcustomer_id = $('#custid').val();
                    $.ajax({
                        type: 'POST',
                        url: '/customerapi/search-product-order',
                        data: {
                            hull_id: hull_id,
                            customer_id: customer_id,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {

                            $('#transfer-submit').css('display', 'none');
                            $('#productdetails').html('<table id="Table3" cellspacing="0" cellpadding="0" width="100%" border="0" style="padding-left: 100px;padding-right: 100px;"><tbody><tr><td colspan="2"><span id="cDDPTCCW_lFin" style="font-weight:bold;">Please verify the below information.<br>Once you complete this wizard, the product will be available for you to edit in theProduct Editor, where you can add options, change the product status, etc...</span><br><br></td></tr><tr><td valign="top"></table>  {!! Form::open(array('route' => 'customer.transferproducts','method'=>'POST')) !!}<div class="row"><div class="col-sm-4"><div class="form-group"><label for="mfg"><strong>Make:</strong></label><input type="text" class="form-control" id="mfg" required name="mfg"  value="' + result.mfg + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="year"><strong>Year:</strong></label><input type="text"  class="form-control" id="year" required name="year"  value="' + result.year + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="model"><strong>Model:</strong></label><input type="text"  class="form-control" id="model" required name="model"  value="' + result.model + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="hull_id"><strong>Unique ID:</strong></label><input type="text"  class="form-control" id="hull_id" required name="hull_id"  value="' + result.hull_id + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="customer"><strong>Customer:</strong></label><input type="text"  class="form-control" id="customer" required name="customer"  value="' + result.firstname + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="mfg_status"><strong>Mfg product status:</strong></label><input type="text"  class="form-control" id="mfg_status" required name="mfg_status"  value="' + result.mfg_status + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="product_status"><strong>Dealer product status:	</strong></label><input type="text"  class="form-control" id="product_status" required name="product_status"  value="Owned" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_deliver"><strong>Date Delivered:	</strong></label><input type="text"  class="form-control" id="date_deliver" required name="date_deliver"  value="' + result.date_delivered + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_owned"><strong>Date Owned:	</strong></label><input type="date"  class="form-control" id="date_owned"  name="date_owned" required  value="" max="<?php echo date("Y-m-d"); ?>" /></div></div> <button type="submit" class="btn green-btn" id="products_add">Submit</button> <button type="button" class="btn red-btn" id="products_cancel" style="margin-left: 20px;">Cancel</button></div><input type="hidden" class="form-control" id="order_id" name="order_id" value="' + result.order_id + '"> <input type="hidden" class="form-control" id="customer_id" name="customer_id" value="' + result.cust_id + '"> <input type="hidden" class="form-control" id="hull_id" name="hull_id" value="' + result.hull_id + '"><input type="hidden" class="form-control" id="oldcustomer_id" name="oldcustomer_id" value="' + oldcustomer_id + '">{!! Form::close() !!}');
                        }
                    });

                });

                $('#hulldetails').on('click', '#product-next', function () {

                    $('#product-next').css('display', 'none');
                    var hull_id = $('#hull_id').val();
                    var customer_id = {{$customer['id']}}
                    $.ajax({
                        type: 'POST',
                        url: '/customerapi/search-product-order',
                        data: {
                            hull_id: hull_id,
                            customer_id: customer_id,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {


                            $('#productdetails').html('<table id="Table3" cellspacing="0" cellpadding="0" width="100%" border="0" style="padding-left: 100px;padding-right: 100px;"><tbody><tr><td colspan="2"><span id="cDDPTCCW_lFin" style="font-weight:bold;">Please verify the below information.<br>Once you complete this wizard, the product will be available for you to edit in theProduct Editor, where you can add options, change the product status, etc...</span><br><br></td></tr><tr><td valign="top"></table>  {!! Form::open(array('route' => 'customer.addproductscustomer','method'=>'POST')) !!}<div class="row"><div class="col-sm-4"><div class="form-group"><label for="mfg"><strong>Make:</strong></label><input type="text" class="form-control" id="mfg" required name="mfg"  value="' + result.mfg + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="year"><strong>Year:</strong></label><input type="text"  class="form-control" id="year" required name="year"  value="' + result.year + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="model"><strong>Model:</strong></label><input type="text"  class="form-control" id="model" required name="model"  value="' + result.model + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="hull_id"><strong>Unique ID:</strong></label><input type="text"  class="form-control" id="hull_id" required name="hull_id"  value="' + result.hull_id + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="customer"><strong>Customer:</strong></label><input type="text"  class="form-control" id="customer" required name="customer"  value="' + result.firstname + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="mfg_status"><strong>Mfg product status:</strong></label><input type="text"  class="form-control" id="mfg_status" required name="mfg_status"  value="' + result.mfg_status + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="product_status"><strong>Dealer product status:	</strong></label><input type="text"  class="form-control" id="product_status" required name="product_status"  value="Owned" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_deliver"><strong>Date Delivered:	</strong></label><input type="text"  class="form-control" id="date_deliver" required name="date_deliver"  value="' + result.date_delivered + '" disabled /></div></div><div class="col-sm-4"><div class="form-group"><label for="date_owned"><strong>Date Owned:	</strong></label><input type="date"  class="form-control" id="date_owned"  name="date_owned" required  value="" max="<?php echo date("Y-m-d"); ?>" /></div></div> <button type="submit" class="btn green-btn" id="products_add">Submit</button> <button type="button" class="btn red-btn" id="products_cancel" style="margin-left: 20px;">Cancel</button></div><input type="hidden" class="form-control" id="order_id" name="order_id" value="' + result.order_id + '"> <input type="hidden" class="form-control" id="customer_id" name="customer_id" value="' + result.cust_id + '"> <input type="hidden" class="form-control" id="hull_id" name="hull_id" value="' + result.hull_id + '">{!! Form::close() !!}');
                        }
                    });
                });

                $('#productdetails').on('click', '#products_cancel', function () {

                    location.reload();
                });
//Get states of the country
                $('#country').on('change', function () {
                    let idCountry = this.value;
                    $("#state").html('');
                    $.ajax({
                        url: '/product/fetch-states',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            country_id: idCountry,
                        },
                        success: function (result) {
                            $('#state').html('<option value="">Select State</option>');
                            $.each(result.states, function (key, value) {
                                $("#state").append('<option value="' + value
                                    .id + '">' + value.name + '</option>');
                            });
                            $('#city').html('<option value="">Select City</option>');
                        }
                    });
                });

                //Get cities from the states
                $('#state').on('change', function () {
                    let idState = this.value;
                    $("#city").html('');
                    $.ajax({
                        url: '/product/fetch-cities',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            state_id: idState,
                        },
                        success: function (res) {
                            $('#city').html('<option value="">Select City</option>');
                            $.each(res.cities, function (key, value) {
                                $("#city").append('<option value="' + value
                                    .id + '">' + value.name + '</option>');
                            });
                        }
                    });
                });


                $('#deliver_product').on('click', function (event) {

                    $('#products').css('display', 'none');
                    $('#products-add').css('display', 'block');

                });


            });


        </script>
    @endpush

@endsection
