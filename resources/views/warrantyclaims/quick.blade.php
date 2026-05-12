@extends('layouts.app')
@section('title','Quick Warranty Claim')

@section('content')

    <style>
        .qw-step {
            display: none;
        }

        .qw-step.active {
            display: block;
        }

        .required:after {
            content: " *";
            color: red;
        }

        .dataTables_scrollHeadInner,
        .dataTables_scrollBody table {
            width: 100% !important;
        }

        table.dataTable {
            table-layout: fixed;
        }

    </style>
    <style>

        .table td {
            padding: .75rem;
            vertical-align: top;
            border: 1px solid #e3e6f0 !important;
            color: #585858;
        }

        #hulldetails .table td:nth-of-type(2) {
            border-top: 2px solid #fff !important;
            background-color: #efefef;
        }

        .accordion dl,
        .accordion-list {
            border: 1px solid #ddd;
        }

        .accordion dl:after,
        .accordion-list:after {
            content: "";
            display: block;
            height: 1em;
            width: 100%;
            /*background-color: #099DF6;*/
        }

        .accordion dd,
        .accordion__panel {
            background-color: #eee;
            font-size: 1em;
            line-height: 1.5em;
        }

        .accordion p {
            padding: 1em 2em 1em 2em;
        }

        .accordion {
            position: relative;
            background-color: #eee;
        }

        .accordionTitle,
        .accordion__Heading {
            background-color: #1a4d80 !important;
            /*text-align: center; */

            text-indent: 3px;
            font-weight: 700;
            padding: 2em;
            display: block;
            text-decoration: none;
            color: #fff;
            -webkit-transition: background-color 0.5s ease-in-out;
            transition: background-color 0.5s ease-in-out;
            border-bottom: 1px solid #30bb64;
        }

        .accordionTitle:before,
        .accordion__Heading:before {
            content: "+";
            font-size: 1.5em;
            line-height: 0.9em;
            float: left;
            -webkit-transition: -webkit-transform 0.3s ease-in-out;
            transition: transform 0.3s ease-in-out;
        }

        .accordionTitle:hover,
        .accordion__Heading:hover {
            background-color: #38CC70;
        }

        .accordionTitleActive,
        .accordionTitle.is-expanded {
            background-color: #38CC70;
        }

        .accordionTitleActive:before,
        .accordionTitle.is-expanded:before {
            -webkit-transform: rotate(-225deg);
            -ms-transform: rotate(-225deg);
            transform: rotate(-225deg);
        }

        .accordionItem {
            height: auto;
            overflow: auto;
            max-height: 900px;
            -webkit-transition: max-height 1s;
            transition: max-height 1s;
        }

        @media screen and (min-width: 48em) {
            .accordionItem {
                max-height: 900px;
                -webkit-transition: max-height 0.5s;
                transition: max-height 0.5s;
            }
        }

        .accordionItem.is-collapsed {
            max-height: 0;
        }

        .no-js .accordionItem.is-collapsed {
            max-height: 900px;
        }

        .animateIn {
            -webkit-animation: accordionIn 0.65s normal ease-in-out both 1;
            animation: accordionIn 0.65s normal ease-in-out both 1;
        }

        .animateOut {
            -webkit-animation: accordionOut 0.75s alternate ease-in-out both 1;
            animation: accordionOut 0.75s alternate ease-in-out both 1;
        }

        @-webkit-keyframes accordionIn {
            0% {
                opacity: 0;
                -webkit-transform: scale(0.9) rotateX(-60deg);
                transform: scale(0.9) rotateX(-60deg);
                -webkit-transform-origin: 50% 0;
                transform-origin: 50% 0;
            }
            100% {
                opacity: 1;
                -webkit-transform: scale(1);
                transform: scale(1);
            }
        }

        @keyframes accordionIn {
            0% {
                opacity: 0;
                -webkit-transform: scale(0.9) rotateX(-60deg);
                transform: scale(0.9) rotateX(-60deg);
                -webkit-transform-origin: 50% 0;
                transform-origin: 50% 0;
            }
            100% {
                opacity: 1;
                -webkit-transform: scale(1);
                transform: scale(1);
            }
        }

        @-webkit-keyframes accordionOut {
            0% {
                opacity: 1;
                -webkit-transform: scale(1);
                transform: scale(1);
            }
            100% {
                opacity: 0;
                -webkit-transform: scale(0.9) rotateX(-60deg);
                transform: scale(0.9) rotateX(-60deg);
            }
        }

        @keyframes accordionOut {
            0% {
                opacity: 1;
                -webkit-transform: scale(1);
                transform: scale(1);
            }
            100% {
                opacity: 0;
                -webkit-transform: scale(0.9) rotateX(-60deg);
                transform: scale(0.9) rotateX(-60deg);
            }
        }

        .accordionTitle, .accordion__Heading {
            border-bottom: none !important;
            padding: 3px !important;
        }

        .required:after {
            content: " *";
            color: red;
        }

        .accordionTitle:hover {
            color: white;
            text-decoration: none;
        }
    </style>
    <div class="container boat-orders-new">
        <h4>Quick Warranty Claim</h4>

        {{-- ================= STEP 1 ================= --}}
        <div class="qw-step active" id="step-1">

            {{-- A. Manufacturer --}}
            <div class="row">
                <div class="col-12">
                    <label class="required"><strong>Manufacturer</strong></label>
                    <select id="boats" class="form-control">
                        <option value="">Select Manufacturer</option>
                        @foreach($data as $boat)
                            <option value="{{ $boat->id }}">{{ $boat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- B. Hull / Engine / VIN --}}
            <div class="row mt-3">
                <div class="col-12">
                    <div id="products-add" style="display:none;">
                        <p>Enter the <strong id="warmap_text"></strong></p>

                        <label class="required" id="warmap_label"></label>
                        <select id="hull_id" class="form-control"></select>

                        <div id="hull-error" class="text-danger mt-2" style="display:none"></div>
                    </div>
                </div>
            </div>

            {{-- C. Product confirmation --}}
            <div class="row mt-4">
                <div class="col-12">
                    <div id="hulldetails"></div>
                </div>
            </div>

            {{-- D. Next --}}
            <div class="row mt-4" id="next-wrapper" style="display:none;">
                <div class="col-12">
                    <button class="btn green-btn" id="step1-next">Next</button>
                </div>
            </div>

        </div>

        {{-- ================= STEP 2 ================= --}}
        <div class="qw-step" id="step-2">

            <h5>Customer / Dealer Stock</h5>

            <div id="hulldetails-step2">


            </div>

            <div class="col-sm-12">

                <br/>
                <div id="show_newcustomer" style="display: none;">
                    <div class="accordion">
                        <dl>

                            <!--end accordion tab 1 -->

                            <dt>
                                <!-- accordion tab 2 - Shipping Info -->
                                <a href="#accordion2" aria-expanded="false" aria-controls="accordion2"
                                   class="accordion-title accordionTitle js-accordionTrigger">Add New Customer</a>
                            </dt>
                            <dd class="accordion-content accordionItem is-collapsed" id="accordion2"
                                aria-hidden="true">
                                <div class="container-fluid" style="padding-top: 20px;">
                                    <p class="headings">New Customer</p>


                                    {!! Form::open(array('route' => 'customer.storecustomer','method'=>'POST','id'=>'from_warranty')) !!}

                                    <div class="row">
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="firstname" class="required"><strong>First
                                                        name:</strong></label>
                                                <input type="text" placeholder="First Name" class="form-control"
                                                       id="firstname" required name="firstname"
                                                       value="{{ old('firstname') }}"/>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="lastname" class="required"><strong>Last
                                                        name:</strong></label>
                                                <input type="text" placeholder="Last Name" class="form-control"
                                                       id="lastname" required name="lastname"
                                                       value="{{ old('lastname') }}"/>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="company_owned"><strong>Is this product company
                                                        owned?</strong></label>
                                                <input type="checkbox" placeholder="Name" class="form-control"
                                                       id="company_owned" name="company_owned"
                                                       value="1"/>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="companyname"><strong>Company name:</strong></label>
                                                <input type="text" placeholder="Company Name" class="form-control"
                                                       id="companyname" name="companyname"
                                                       value="{{ old('companyname') }}"/>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="birthday"><strong>Birthday</strong></label>
                                                <input type="date" placeholder="Birthday" class="form-control"
                                                       id="birthday" name="birthday"
                                                       value="{{ old('birthday') }}"/>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="alt_contact_type"><strong>Alt. contact type</strong></label>
                                                <select name="alt_contact_type" class="form-control"
                                                        id="alt_contact_type">
                                                    <option value="">Select</option>

                                                    <option value="Co-Owner">Co-Owner</option>
                                                    <option value="Spouse">Spouse</option>
                                                    <option value="Relative">Relative</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="alt_firstname"><strong>Alt. contact first
                                                        name</strong></label>
                                                <input type="text" placeholder="Alt. contact first name"
                                                       class="form-control" id="alt_firstname" name="alt_firstname"
                                                       value="{{ old('alt_firstname') }}"/>
                                            </div>
                                        </div>


                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="alt_lastname"><strong>Alt. contact last
                                                        name</strong></label>
                                                <input type="text" placeholder="Alt. contact last name"
                                                       class="form-control" id="alt_lastname" name="alt_lastname"
                                                       value="{{ old('alt_lastname') }}"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="alt_birthday"><strong>Alt. contact birthday</strong></label>
                                                <input type="date" placeholder="Alt. contact birthday"
                                                       class="form-control" id="alt_birthday" name="alt_birthday"
                                                       value="{{ old('alt_birthday') }}"/>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="cust_type"><strong>Customer type</strong></label>
                                                <input type="text" placeholder="" class="form-control" id="cust_type"
                                                       name="cust_type"
                                                       value="Prospect" disabled/>
                                            </div>
                                        </div>


                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="country" class="required"><strong>Country</strong></label>
                                                <input type="text" placeholder="" class="form-control" id="country"
                                                       name="country"
                                                       value="" required/>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="address1" class="required"><strong>Address
                                                        1</strong></label>
                                                <input type="text" class="form-control" id="address1" placeholder=""
                                                       name="address1" value="{{ old('address1') }}" required>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">

                                        <div class="col-sm-3">

                                            <div class="form-group">
                                                <label for="address2"><strong>Address 2</strong></label>
                                                <input type="text" class="form-control" id="address2" placeholder=""
                                                       name="address2" value="{{ old('address2') }}">
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="state" class="required"><strong>State</strong></label>
                                                <input type="text" placeholder="" class="form-control" id="state"
                                                       name="state"
                                                       value="" required/>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="city" class="required"><strong>City</strong></label>
                                                <input type="text" placeholder="" class="form-control" id="city"
                                                       name="city"
                                                       value="" required/>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="zip" class="required"><strong>Postal code</strong></label>
                                                <input type="text" class="form-control" id="zip" name="zip"
                                                       value="{{ old('zip') }}"
                                                       placeholder="Zip" required>
                                            </div>

                                        </div>


                                    </div>

                                    <div class="row">


                                        <div class="col-sm-3">

                                            <div class="form-group">
                                                <label for="homephone"><strong>Home Phone</strong></label>
                                                <input type="text" class="form-control" id="homephone"
                                                       placeholder="Home Phone" name="homephone"
                                                       value="{{ old('homephone') }}">
                                            </div>
                                        </div>
                                        <div class="col-sm-3">

                                            <div class="form-group">
                                                <label for="cellphone"><strong>Cell Phone</strong></label>
                                                <input type="text" class="form-control" id="cellphone"
                                                       placeholder="Cell Phone" name="cellphone"
                                                       value="{{ old('cellphone') }}">
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="companyphone"><strong>Company Phone</strong></label>
                                                <input type="text" class="form-control" id="companyphone"
                                                       placeholder="Company Phone" name="companyphone"
                                                       value="{{ old('companyphone') }}">
                                            </div>
                                        </div>

                                        <div class="col-sm-3">

                                            <div class="form-group">
                                                <label for="email" class="required"><strong>Email</strong></label>
                                                <input placeholder="Email" class="form-control" id="email" name="email"
                                                       type="text"
                                                       value="{{ old('email') }}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">


                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="cust_id"><strong>Customer ID</strong></label>
                                                <input type="text" class="form-control" id="cust_id" name="cust_id"
                                                       value="New" disabled/>
                                            </div>
                                        </div>


                                    </div>

                                    <input type="hidden" class="form-control" id="redirect" name="redirect"
                                           value="warranty"/>
                                    <br>
                                    <button name="redirect" type="submit" class="btn green-btn" value="warranty">Save
                                    </button>

                                    {!! Form::close() !!}

                                </div>
                            </dd>
                        </dl>


                        <table id="editable" class="bordered" width="100%">
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4" id="step2-next-wrapper" style="display:none;">


               {{-- <button class="btn green-btn" id="step2-next">Next</button>--}}
            </div>

        </div>

        {{-- ================= STEP 3 ================= --}}
        <div class="qw-step" id="step-3">
            <h5>Add Parts</h5>

            <div id="quick-parts-container">
                <div class="text-muted">Loading parts…</div>
            </div>

            <div class="mt-4">
                {{--<button class="btn btn-secondary" onclick="goStep(2)">Back</button>--}}
                <button class="btn green-btn" id="step3-next">Next</button>
            </div>
        </div>

        {{-- ================= STEP 4 ================= --}}
        <div class="qw-step" id="step-4">
            <h5>Add Labour</h5>

            <div id="quick-labor-container">
                <div class="text-muted">Loading labor…</div>
            </div>

            <div class="mt-4">
                <button class="btn btn-secondary" onclick="goStep(3)">Back</button>
                <button class="btn green-btn" id="step4-next">Next</button>
            </div>
        </div>

        {{-- ================= STEP 5 ================= --}}
        <div class="qw-step" id="step-5">
            <h5>Attachments</h5>

            <div id="quick-attachments-container">
                <div class="text-muted">Loading attachments…</div>
            </div>

            <div class="mt-4">
                <button class="btn btn-secondary" onclick="goStep(4)">Back</button>
                <button class="btn green-btn" id="step5-next">Next</button>
            </div>
        </div>

        {{-- ================= STEP 6 ================= --}}
        <div class="qw-step" id="step-6">
            <h5>Notes</h5>

            <div id="quick-notes-container">
                <div class="text-muted">Loading notes…</div>
            </div>

            <div class="mt-4">
                <button class="btn btn-secondary" onclick="goStep(5)">Back</button>
                <button class="btn green-btn" id="step6-submit">Review</button>
            </div>
        </div>


        {{-- ================= STEP 7 ================= --}}
        <div class="qw-step" id="step-7">
            <div id="quick-review-container">
                <div class="text-muted">Loading review…</div>
            </div>
        </div>

    </div>

    <!-- /Attachment Modal -->
    <div class="modal fade" id="addclaimnextstepModal" tabindex="-1" role="dialog"
         aria-labelledby="addclaimnextstepModal-label" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addclaimnextstepModal-label">Assign Customer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="miscellaneousItems">
                    <div class="modal-body" id="attachment-body-contents">

                        <div class="card text-white bg-dark mb-0">

                            <div class="col-sm-12">
                                <div class="form-group"><label for="date_owned">Date Owned: </label><input type="date"
                                                                                                           class="form-control"
                                                                                                           id="date_owned"
                                                                                                           name="date_owned"
                                                                                                           required
                                                                                                           value=""
                                                                                                           max="<?php echo date("Y-m-d"); ?>"/>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn green-btn" id="edit-miscellaneous-submit"
                                    data-dismiss="modal">Deliver
                            </button>
                            <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- /Attachment Modal -->
    <div class="modal fade" id="createclaimnextstepModal" tabindex="-1" role="dialog"
         aria-labelledby="createclaimnextstepModal-label" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createclaimnextstepModal-label">Create Claim</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="CreateClaimItems">
                    <div class="modal-body" id="attachment-body-contents">

                        <div class="card text-white bg-dark mb-0">

                            <div class="col-sm-12">
                                <div class="form-group"><label for="dealer_claim">Dealer Claim: </label><input
                                        type="text" class="form-control" id="dealer_claim_textbox_modal"
                                        placeholder="Dealer Claim" required=""></div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn green-btn" id="create-claim-submit"
                                    data-dismiss="modal">Create Claim
                            </button>
                            <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@push('style')
    <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
    <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>

@endpush
@push('scripts')
    {{-- <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>--}}
    <script src="{{ asset('js/select2.min.js') }}"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
        rel="stylesheet">

    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>


    <script>

        function goStep(n) {
            $('.qw-step').removeClass('active').hide();
            $('#step-' + n).addClass('active').fadeIn();
        }

        Dropzone.autoDiscover = false;

        function initWarrantyDropzone() {

            if (!window.warrantyDropzoneConfig) return;
            if (!$('#dropzone').length) return;

            // Prevent double init
            Dropzone.instances.forEach(dz => dz.destroy());

            const cfg = window.warrantyDropzoneConfig;

            new Dropzone('#dropzone', {
                url: cfg.url,
                maxFiles: cfg.maxFiles,
                maxFilesize: cfg.maxFilesize,
                acceptedFiles: cfg.acceptedFiles,
                timeout: 50000,
                addRemoveLinks: true,
                params: {
                    warranty_iddropzone: cfg.warrantyId
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                init: function () {

                    // Get images
                    var myDropzone = this;
                    $.ajax({
                        url: '/warrantyclaim/getAttachments/' + cfg.warrantyId,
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
                                url: '/warrantyclaim/DeleteAttachments/' + cfg.warrantyId,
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
            });
        }

        function formatNumber(num) {
            return '$' + num.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        $(document).ready(function () {
            let quickClaimId = null;

            /* ================= STEP CONTROL ================= */


            //uses classList, setAttribute, and querySelectorAll
            //if you want this to work in IE8/9 youll need to polyfill these
            (function () {
                var d = document,
                    accordionToggles = d.querySelectorAll('.js-accordionTrigger'),
                    setAria,
                    setAccordionAria,
                    switchAccordion,
                    touchSupported = ('ontouchstart' in window),
                    pointerSupported = ('pointerdown' in window);

                skipClickDelay = function (e) {
                    e.preventDefault();
                    e.target.click();
                }

                setAriaAttr = function (el, ariaType, newProperty) {
                    el.setAttribute(ariaType, newProperty);
                };
                setAccordionAria = function (el1, el2, expanded) {
                    switch (expanded) {
                        case "true":
                            setAriaAttr(el1, 'aria-expanded', 'true');
                            setAriaAttr(el2, 'aria-hidden', 'false');
                            break;
                        case "false":
                            setAriaAttr(el1, 'aria-expanded', 'false');
                            setAriaAttr(el2, 'aria-hidden', 'true');
                            break;
                        default:
                            break;
                    }
                };
                //function
                switchAccordion = function (e) {
                    e.preventDefault();
                    var thisAnswer = e.target.parentNode.nextElementSibling;
                    var thisQuestion = e.target;
                    if (thisAnswer.classList.contains('is-collapsed')) {
                        setAccordionAria(thisQuestion, thisAnswer, 'true');
                    } else {
                        setAccordionAria(thisQuestion, thisAnswer, 'false');
                    }
                    thisQuestion.classList.toggle('is-collapsed');
                    thisQuestion.classList.toggle('is-expanded');
                    thisAnswer.classList.toggle('is-collapsed');
                    thisAnswer.classList.toggle('is-expanded');

                    thisAnswer.classList.toggle('animateIn');
                };
                for (var i = 0, len = accordionToggles.length; i < len; i++) {
                    if (touchSupported) {
                        accordionToggles[i].addEventListener('touchstart', skipClickDelay, false);
                    }
                    if (pointerSupported) {
                        accordionToggles[i].addEventListener('pointerdown', skipClickDelay, false);
                    }
                    accordionToggles[i].addEventListener('click', switchAccordion, false);
                }
            })();


            let boatmodules = @json($boatmodules);

            /* ================= MANUFACTURER ================= */
            $('#boats').select2();
            $('#boats').on('change', function () {
                $('#products-add').show();

                let map = boatmodules[$(this).val()];
                if (Array.isArray(map)) map = map[0];

                let label = map.replace(/_/g, ' ').toUpperCase();
                $('#warmap_text').text(label);
                $('#warmap_label').text(label + ':');
            });


            $('#from_warranty').submit(function (event) {
                event.preventDefault();

                $.ajax({
                    type: "POST",
                    url: "{{ route('customer.storecustomer') }}",
                    data: $(this).serialize(),
                    success: function (data) {
                        alert("Customer Added Successfully");


                        $("form").trigger("reset");

                        $("#customer_add").trigger("click");

                    }
                });
            });

            /* ================= HULL SEARCH ================= */
            $('#hull_id').select2({
                minimumInputLength: 5,
                ajax: {
                    url: '/customerapi/search-product-hull-id',
                    type: 'POST',
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    data: p => ({
                        searchTerm: p.term,
                        boat_id: $('#boats').val()
                    }),
                    processResults: r => ({results: r})
                }
            });

            /* ================= LOAD PRODUCT DETAILS ================= */
            $('#hull_id').on('change', function () {

                $('#next-wrapper').hide();
                $('#hulldetails').html('');

                if (!$(this).val()) return;

                $.post('/warrantyclaim/search-hull-order-quick', {
                    _token: '{{ csrf_token() }}',
                    hull_id: $(this).val(),
                    hull_text: $('#hull_id option:selected').text()
                }, function (html) {
                    $('#hulldetails').html(html);
                });
            });

            /* ================= SHOW NEXT ONLY AFTER PRODUCT YES/NO ================= */
            $('#hulldetails').on('change', 'input[name="product"]', function () {
                $('#next-wrapper').fadeIn();
            });

            /* ================= STEP 1 → STEP 2 ================= */
            $('#step1-next').on('click', function () {

                let productVal = $('input[name="product"]:checked').val();
                let customerVal = $('input[name="customer"]:checked').val();
                let stockVal = $('input[name="flexRadioDefault"]:checked').val();
                const hasCustomerRadio = $('input[name="customer"]').length > 0;
                // Product is ALWAYS required
                if (!productVal) {
                    alert('Please confirm if this is the correct product');
                    return;
                }

                // If customer radio exists → it is required
                if (hasCustomerRadio && !customerVal) {
                    alert('Please confirm customer assignment');
                    return;
                }

                // Product NO → exit
                if (productVal === 'no') {
                    window.location.href = '/warranty/quick';
                    return;
                }

                // Customer NO → exit (only if exists)
                if (hasCustomerRadio && customerVal === 'no') {
                    window.location.href = '/warranty/quick';
                    return;
                }


                // Clone STEP-1 content (KEEP next_steps & dealerstockstep)
                let $clone = $('#hulldetails').children().clone();

// Remove ONLY from step-1 to avoid duplicate IDs
                $('#hulldetails').find('#next_steps, #dealerstockstep').remove();

// Inject into STEP-2
                $('#hulldetails-step2').html($clone);


                /* LOCK STEP 1 */
                $('#boats, #hull_id').prop('disabled', true);

                /* GO TO STEP 2 */
                goStep(2);

                /* ================= RESTORE RADIO STATES ================= */

                if (productVal) {
                    $('#hulldetails-step2 input[name="product"][value="' + productVal + '"]')
                        .prop('checked', true);
                }

                if (customerVal) {
                    $('#hulldetails-step2 input[name="customer"][value="' + customerVal + '"]')
                        .prop('checked', true);
                }

                if (stockVal) {
                    $('#hulldetails-step2 input[name="flexRadioDefault"][value="' + stockVal + '"]')
                        .prop('checked', true);
                }

                /* ================= RE-APPLY ORIGINAL UI LOGIC ================= */

                if (productVal == 'yes' && customerVal == 'yes') {

                    $('#hulldetails-step2 #dealer_claim').show();
                    $('#hulldetails-step2 #claim').show();


                }


                if (productVal === 'yes') {
                    $('#hulldetails-step2 #next_steps').show();
                }

                if (customerVal === 'no') {
                    window.location.href = '/warranty/quick';
                    return;
                }

                if (stockVal === 'dealer') {
                    $('#step2-next-wrapper').show();
                }
            });


            /* ================= STEP 2 LOGIC ================= */
            $('#hulldetails-step2').on('change', 'input[name="customer"]', function () {
                if ($(this).val() === 'no') {
                    window.location.href = '/warranty/quick';
                    return;
                }
                $('#hulldetails-step2').find('#next_steps').show();


            });

            $('#hulldetails-step2').on('change', 'input[name="product"]', function () {
                if ($(this).val() === 'no') {
                    window.location.href = '/warranty/quick';
                    return;
                }
                $('#hulldetails-step2').find('#next_steps').show();


            });

            /* Dealer / Customer */
            $('#hulldetails-step2').on('change', 'input[name="flexRadioDefault"]', function () {

                let choice = $(this).val();

                let hull_id = $('#hull_id').val();

                if (choice === 'dealer') {
                    $('#show_newcustomer').hide();
                    $('#hulldetails-step2').find('#dealerstockstep').show();

                    $('#step2-next-wrapper').show();
                    return;
                }

                if (choice === 'customer') {


                    $.post("{{ route('warranty.checkboatrecieved') }}", {
                        _token: '{{ csrf_token() }}',
                        order_id: hull_id
                    }, function (res) {

                        if (res !== 1) {

                            // Hide dealer-only UI
                            $('#hulldetails-step2').find('#dealerstockstep').hide();

                            // Inject customer form
                            $('#show_newcustomer')
                                .html(res)
                                .slideDown();

                            // Prevent moving forward
                            $('#step2-next-wrapper').hide();

                            return;
                        }


                        $.post("{{ route('customer.dealersearch') }}", {
                            _token: '{{ csrf_token() }}',
                            assign: 'warranty'
                        }, function (data) {

                            initCustomerTable(data.data);
                            $('#show_newcustomer').show();
                            $('#hulldetails-step2').find('#dealerstockstep').hide();
                            $('#step2-next-wrapper').show();
                        });
                    });
                }
            });

            $(document).on('click', "#assign_boat_id", function (e) {

                var checked_id = $('input[name="assign_boat_id"]:checked').val();

                $(this).addClass('edit-miscellaneous-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#addclaimnextstepModal').modal(options)
                //alert(checked_id);

            });

            $('#addclaimnextstepModal').on('hide.bs.modal', function () {
                $('.edit-miscellaneous-item-trigger-clicked').removeClass('edit-miscellaneous-item-trigger-clicked')
            })

            $('#createclaimnextstepModal').on('hide.bs.modal', function () {
                $('.edit-miscellaneous-item-trigger-clicked').removeClass('edit-miscellaneous-item-trigger-clicked')
            })

            $('#edit-miscellaneous-submit').on('click', function (e) {


                var el = $(".edit-transaction-trigger-clicked"); // See how its usefull right here?
                var row = el.closest(".data-row");
                var date_owned = $("#date_owned").val();
                var customer_id = $('input[name="assign_boat_id"]:checked').val();
                let hull_id = $("select#hull_id option").filter(":selected").val();
                let hull_text = $('#hull_id').text();

                if (date_owned == "") {
                    alert("Please Select Date Owned");
                    return false;
                }
                event.preventDefault();

                $.ajax({
                    type: "POST",
                    url: "{{ route('customer.addproductscustomer') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        date_owned: date_owned,
                        hull_id: hull_text,
                        order_id: hull_id,
                        customer_id: customer_id,
                    },
                    success: function (data) {

                        alert("Customer Assigned Successfully");

                        var options = {
                            'backdrop': 'static'
                        };
                        $('#createclaimnextstepModal').modal(options)
                        event.preventDefault();

                    }
                });
            });

            $('#create-claim-submit').on('click', function (e) {


                var customer_id = $('input[name="assign_boat_id"]:checked').val();
                let hull_id = $("select#hull_id option").filter(":selected").val();
                let hull_text = $('#hull_id').text();
                var dealer_claim_textbox = $('#dealer_claim_textbox_modal').val();
                if (dealer_claim_textbox == "") {

                    alert('Please enter Dealer Claim');
                    $('#dealer_claim_textbox_modal').focus();
                    return false;
                }
                $.ajax({
                    type: 'POST',
                    url: '/warrantyclaims/warranty-post',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        order_id: hull_id,
                        customer_id: customer_id,
                        dealer_claim: $('#dealer_claim_textbox').val(),
                        hull_id_text: hull_text,
                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (result) {
                        quickClaimId = result.id;

                        // Load parts UI
                        $('#quick-parts-container').load(
                            '/warrantyclaims/' + quickClaimId + '/quick-parts',
                            function () {
                                goStep(3);
                            }
                        );

                        $('#createclaimnextstepModal').modal('hide');


                    },
                });

            });

            $('#hulldetails-step2').on("click", "#claim", function (e) {


                let customer_id = $('#customer_id').val();
                let hull_id = $("select#hull_id option").filter(":selected").val();
                let hull_text = $('#hull_id').text();
                let manufacture_id = $('#boats').val();
                var dealer_claim_textbox = $('#hulldetails-step2').find('#dealer_claim_textbox').val();

                if (dealer_claim_textbox == "") {

                    alert('Please enter Dealer Claim');
                    $('#dealer_claim_textbox').focus();
                    return false;
                }
                $.ajax({
                    type: 'POST',
                    url: '/warrantyclaims/warranty-post',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        order_id: hull_id,
                        customer_id: customer_id,
                        dealer_claim: dealer_claim_textbox,
                        hull_id_text: hull_text,
                        manufacture_id: manufacture_id,
                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (result) {
                        quickClaimId = result.id;
                        // Load parts UI
                        $('#quick-parts-container').load(
                            '/warrantyclaims/' + quickClaimId + '/quick-parts',
                            function () {
                                goStep(3);
                            }
                        );
                        goStep(3); // 🚀 move to Add Parts
                    },
                });
            });


            $(document).on('click', '#step3-next', function () {

                $('#quick-labor-container').load(
                    '/warrantyclaims/' + quickClaimId + '/quick-labor',
                    function () {
                        goStep(4);
                    }
                );
            });

            $(document).on('click', '#step4-next', function () {
                $('#quick-attachments-container').load(
                    '/warrantyclaims/' + quickClaimId + '/quick-attachments',
                    function () {
                        initWarrantyDropzone();   // ✅ works every time
                        goStep(5);
                    }
                );
            });


            $(document).on('click', '#step5-next', function () {
                $('#quick-notes-container').load(
                    '/warrantyclaims/' + quickClaimId + '/quick-notes',
                    function () {
                        goStep(6);
                    }
                );
            });


            $(document).on('click', '#step6-submit', function () {
                $('#quick-review-container').load(
                    '/warrantyclaims/' + quickClaimId + '/quick-review',
                    function () {
                        goStep(7);
                    }
                );

            });

            $(document).on('click', '#final-submit', function () {
                alert('Warranty Claim Submitted Successfully');
                window.location.href = '/warrantyclaims';
            });


            $(document).on('click', '.edit-step', function () {
                goStep($(this).data('step'));
            });



        });

        function initCustomerTable(response) {

            var columnDefs = [

                {
                    title: "Action",

                    data: null,
                    targets: 0,
                    render: function (data, type, full, meta) {
                        if (type === 'display') {
                            data = '<input type="radio" name="assign_boat_id" id="assign_boat_id" value="' + data['id'] + '">';
                        }

                        return data;
                    }
                },
                {
                    title: "Customer",

                    data: null,
                    targets: 1,
                    visible: false,
                    render: function (data) {
                        return (data['customer']);
                    }
                },

                {
                    title: "First Name",

                    data: null,
                    targets: 2,
                    render: function (data) {
                        return (data['firstname']);
                    }
                },
                {
                    title: "Last Name",

                    data: null,
                    targets: 3,
                    render: function (data) {
                        return (data['lastname']);
                    }
                },
                {
                    title: "Birthday",

                    data: null,
                    targets: 4,
                    visible: false,
                    render: function (data) {
                        return (data['birthday']);
                    }
                },
                {
                    title: "Alt Contact Type",

                    data: null,
                    targets: 5,
                    visible: false,
                    render: function (data) {
                        return (data['alt_contact_type']);
                    }
                },
                {
                    title: "Alt Contact First Name",

                    data: null,
                    targets: 6,
                    render: function (data) {
                        return (data['alt_firstname']);
                    }
                },
                {
                    title: "Alt Contact Last Name",

                    data: null,
                    targets: 7,
                    render: function (data) {
                        return (data['alt_lastname']);
                    }
                },
                {
                    title: "Alt Contact Birthday",

                    data: null,
                    targets: 8,
                    visible: false,
                    render: function (data) {
                        return (data['alt_birthday']);
                    }
                },
                {
                    title: "Company Owned",

                    data: null,
                    targets: 9,
                    visible: false,
                    render: function (data) {
                        return (data['company_owned']);
                    }
                },
                {
                    title: "Company Name",

                    data: null,
                    targets: 10,
                    render: function (data) {
                        return (data['companyname']);
                    }
                }, {
                    title: "Address1",

                    data: null,
                    targets: 11,
                    render: function (data) {
                        return (data['address1']);
                    }
                }, {
                    title: "Address2",

                    data: null,
                    targets: 12,
                    visible: false,
                    render: function (data) {
                        return (data['address2']);
                    }
                }, {
                    title: "City",

                    data: null,
                    targets: 13,
                    render: function (data) {
                        return (data['city']);
                    }
                },
                {
                    title: "Country",

                    data: null,
                    targets: 14,
                    render: function (data) {
                        return (data['country']);
                    }
                },
                {
                    title: "State",

                    data: null,
                    targets: 15,
                    render: function (data) {
                        return (data['state']);
                    }
                },
                {
                    title: "Postal",

                    data: null,
                    targets: 16,
                    render: function (data) {
                        return (data['zip']);
                    }
                },
                {
                    title: "Cell Phone",

                    data: null,
                    targets: 17,
                    render: function (data) {
                        return (data['cellphone']);
                    }
                },
                {
                    title: "Home Phone",

                    data: null,
                    targets: 18,
                    visible: false,
                    render: function (data) {
                        return (data['homephone']);
                    }
                },
                {
                    title: "Company Phone",

                    data: null,
                    targets: 19,
                    visible: false,
                    render: function (data) {
                        return (data['companyphone']);
                    }
                },
                {
                    title: "Email",

                    data: null,
                    targets: 20,
                    render: function (data) {
                        return (data['email']);
                    }
                },
                {
                    title: "Type",

                    data: null,
                    targets: 21,
                    render: function (data) {
                        return (data['cust_type']);
                    }
                },
            ];
            var tableId = 'editable', table;
            table = $('#' + tableId).DataTable({
                "order": [[15, "desc"]],
                "lengthMenu": [[50, 100, -1], [50, 100, "View All"]],
                destroy: true,
                autoWidth: false,
                columnDefs: columnDefs,
                deferRender: true,
                /* dom: 't',*/
                dom: 'l<"toolbar">frtip',

                //dom: 'l<"toolbar">frtip',
                colReorder: true,
                scrollX: false,
                // scrollCollapse: true,
                //scroller: true,
                data: response,
                //hidded_col: hidded_columns,


                initComplete: function (settings) {


                },
            });
        }


    </script>

@endpush
