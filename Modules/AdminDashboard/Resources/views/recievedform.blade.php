@extends('layouts.app')
@section('title', 'Edit Form')
@section('content')
    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link" id="dealershipform-tab" data-toggle="tab" href="#dealershipform"
                               role="tab"
                               aria-controls="dealershipform" aria-selected="true">
                                Edit Application
                            </a>
                        </li>


                        <li class="nav-item back">

                            <button type="button" class="btn btn-primary back_button btn-main black-btn"
                                    onclick="location.href='{{ route('home') }}'">Back
                            </button>

                        </li>

                    </ul>
                </div>
                <div class="card-body">
                    <style type="text/css">

                        #bailment_table input {
                            width: 100% !important;
                        }

                        .required:after {
                            content: " *";
                            color: red;
                        }

                        .card-header {
                            margin-bottom: 0;
                            border-bottom: 1px solid transparent;
                            color: #ffffff;
                            line-height: 0;
                            text-transform: capitalize !important;
                            font-weight: 600;
                            letter-spacing: 1px;
                            font-size: 18px !important;
                            padding: 00;
                            background: transparent;
                        }

                        #performance_table th, #performance_table td {
                            /* border: none !important;*/
                            padding: 5px;
                        }

                        #performance_table {
                            border: none;
                        }

                        #add-bailment {
                            background: #46a546;
                            border-color: #46a546;
                        }

                        #add-item {
                            background: #46a546;
                        }

                        #prospective_dealer p {
                            color: #fff !important;
                            padding: 0 !important;
                            margin: .25rem .40rem !important;
                            font-size: 14px;
                            text-align: center !important;
                        }

                        #prospective_dealer input {
                            overflow: visible;
                            width: 100%;
                            border: 1px solid #d1d3e2 !important;
                            border-radius: .35rem;
                        }

                        #prospective_dealer td {
                            padding: 5px;
                        }

                        #physical_table input {
                            margin: 0 10px !important;
                        }

                        #prospective_dealer #physical_table input {
                            width: auto;
                        }

                        #prospective_dealer abbr {
                            color: #000;
                            text-align: center;
                            padding: 15px;
                            display: block;
                        }

                        #marine_dealership_position {
                            width: auto !important;
                        }

                        #marine_dealership {
                            width: auto !important;
                        }

                        #physical_table td {
                            padding: 5px 10px;
                        }

                        #physical_table th {
                            padding: 10px;
                        }

                        .add {
                            background: #46a546;
                            color: #fff;
                            font-size: 16px;
                            padding: 5px 10px;
                            border-radius: 5px;
                            border: none !important;
                        }

                        #staffing_table input {
                            width: 100%;
                        }

                        #location_table input {
                            width: 100%;
                        }

                        #location_table td, #location_table th {
                            border: transparent;
                            padding: 5px;
                        }

                        #add-item {
                            text-align: center;
                        }

                        #add-bailment {
                            text-align: center;
                            margin: 10px auto !important;
                        }

                        .table-1 {
                            width: 100% !important;
                        }

                        .col-md-12.header-bar {
                            text-align: justify;
                            background-color: #1a4d80 !important;
                            color: white;
                        }

                        .pbexperience {
                            width: 100%;
                        }

                        #uppercontent {
                            width: auto !important;
                        }

                        #lowercontent {
                            width: auto !important;
                        }

                        #bailment_table {
                            margin-bottom: 20px;
                        }

                        #bailment_table th {
                            padding: 5px;
                        }

                        #uppercontentmodal-body-contents li p {
                            text-indent: 0 !important;
                            padding: 0 5px !important;
                        }

                        #uppercontentmodal p span {
                            padding: 0 5px;
                        }

                        /*table td {
                            padding: 5px !important;
                        }*/
                        #add-form input[type="checkbox"], input[type="radio"] {
                            width: 20px;
                        }

                        .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
                            color: #000;
                            background-color: transparent;
                            border-color: #dddfeb #dddfeb #fff;
                        }

                        @media only screen and (max-width: 450px) {
                            #prospective_dealer table {
                                overflow-x: auto !important;
                                display: block !important;
                            }

                            #prospective_dealer th {
                                padding: 5px 10px;
                            }

                            #prospective_dealer td {
                                padding: 5px 10px;
                            }

                            #physical_table td {
                                display: block;
                                font-size: 14px;
                            }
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

                        #dealershipform p {
                            color: #fff !important;
                            padding: 0 !important;
                            margin: .25rem .40rem !important;
                            font-size: 14px;
                            text-align: center !important;
                        }

                        #dealershipform abbr {
                            color: #000;
                            text-align: center;
                            padding: 15px;
                            display: block;
                        }

                        #dealershipform label {
                            margin-bottom: 0;
                        }

                        #dealershipform .form-control:disabled, .form-control[readonly] {
                            background-color: transparent;
                            opacity: 1;
                        }

                        #physical_table td {
                            color: #858796;
                            font-weight: normal !important;
                        }

                        #data_table td, th {
                            border: none !important;
                        }

                        #performance_table td, th {
                            border: none !important;
                        }

                        .allborder {

                            border: solid 1px #BDBFCE;
                        }

                        #location_table {
                            padding-top: 30px !important;
                            display: block;
                        }

                        #physical_table th {
                            color: #1a4d80;
                        }

                        #physical_table td {
                            color: #858796;
                        }

                        #location_table th {
                            color: #1a4d80;
                        }

                        #staffing_table th {
                            color: #1a4d80;
                        }

                        #staffing_table td {
                            color: #858796 !important;
                        }

                        .row.allborder.gary-color abbr {
                            color: #858796 !important;
                        }

                        .agreement {
                            color: black;
                            font-weight: bold;
                        }

                        #prospective_dealer .form-control:disabled, .form-control[readonly] {
                            background-color: transparent;
                            opacity: 1;
                        }

                        #location_table td, #location_table th {
                            border: transparent;
                            padding: 5px 20px;
                        }

                    </style>
    <div class="row">
    <div class="col-md-11">
        <h4 id="recieved_heading_label" contenteditable="true"
            data-placeholder="Enter text here..."
            class="editable-block">{!! $formContents['recieved_heading_label'] ?? "RECEIVED DETAILED $product_name INSPECTION REPORT" !!}</h4>
    </div>

</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="dealership_name">*<b id="dealership_name_label" contenteditable="true"
                data-placeholder="Enter text here..."
                class="editable-block">{!! $formContents['dealership_name_label'] ?? 'Dealership Name' !!}</b></label>
            <input name="dealership_name" type="text" class="form-control"
                   id="dealership_name" readonly="readonly" disabled
                   value="">
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="hull_sn">*<b id="hull_sn_label" contenteditable="true"
                                     data-placeholder="Enter text here..."
                                     class="editable-block">{!! $formContents['hull_sn_label'] ?? 'Hull SN' !!}</b></label>
            <input name="hull_sn" type="text" class="form-control" id="hull_sn"
                   readonly="readonly" value="" disabled>

        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="model_year">*<b id="model_year_label" contenteditable="true"
                                        data-placeholder="Enter text here..."
                                        class="editable-block">{!! $formContents['model_year_label'] ?? 'Model Year' !!}</b></label>
            <input name="model_year" type="text" class="form-control" id="model_year"
                   readonly="readonly" value="" disabled>
        </div>
    </div>

    <div class="col-md-12">

    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="boat_model">*<b id="boat_model_label" contenteditable="true"
                                        data-placeholder="Enter text here..."
                                        class="editable-block">{!! $formContents['boat_model_label'] ?? $product_name .' Model' !!}</b></label>
            <input name="boat_model" type="text" class="form-control" id="boat_model"
                   readonly="readonly" value="" disabled>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="today_date">*<b id="today_date_label" contenteditable="true"
                                        data-placeholder="Enter text here..."
                                        class="editable-block">{!! $formContents['today_date_label'] ?? "Today's Date" !!}</b></label>


            <input name="today_date" type="date" class="form-control"
                   id="today_date"
                   readonly="readonly" value="" disabled>


        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="dealer_rep">*<b id="dealer_rep_label" contenteditable="true"
                                        data-placeholder="Enter text here..."
                                        class="editable-block">{!! $formContents['dealer_rep_label'] ?? "Dealer Rep (Your Name)" !!}</b></label>
            <input name="dealer_rep" type="text" class="form-control" id="dealer_rep"
                   disabled
                   placeholder="Dealer Rep"
                   value=""
                   required>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="date_received_at_dealership">*<b id="date_received_at_dealership_label" contenteditable="true"
                                                         data-placeholder="Enter text here..."
                                                         class="editable-block">{!! $formContents['date_received_at_dealership_label'] ?? "Date Received at Dealership" !!}</b></label>
            <input name="date_received_at_dealership" type="date" disabled
                   class="form-control"
                   id="date_received_at_dealership"
                   placeholder="Date Received at Dealership"
                   value=""
                   required>

        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="damage_during_transit">*<b id="damage_during_transit_label" contenteditable="true"
                                                   data-placeholder="Enter text here..."
                                                   class="editable-block">{!! $formContents['damage_during_transit_label'] ?? "Was there any damage caused during transit?" !!}</b></label>
            <select class="form-control" name="damage_during_transit" disabled
                    id="damage_during_transit" required>
                <option value="">Select</option>

                    <option class="Yes">Yes</option>
                    <option class="No">No</option>
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="report_tige_logistics"><b id="report_tige_logistics_label" contenteditable="true"
                                                  data-placeholder="Enter text here..."
                                                  class="editable-block">{!! $formContents['report_tige_logistics_label'] ?? "If yes, did you report it to Tige Logistics?" !!}</b></label>
            <select class="form-control" name="report_tige_logistics" disabled
                    id="report_tige_logistics">
                <option value="">Select</option>

                    <option class="Yes">Yes</option>
                    <option class="No">No</option>
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="describe_if_any"><b id="describe_if_any_label" contenteditable="true"
                                            data-placeholder="Enter text here..."
                                            class="editable-block">{!! $formContents['describe_if_any_label'] ?? "Describe, if any" !!}</b></label>
            <textarea class="form-control" name="describe_if_any" id="describe_if_any"
                      disabled
                      placeholder="Describe, If any"
                      cols="" ></textarea>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="boat_shipped_without">*<b id="boat_shipped_without_label" contenteditable="true"
                                                  data-placeholder="Enter text here..."
                                                  class="editable-block">{!! $formContents['boat_shipped_without_label'] ?? "Are there any parts missing that the $product_name was shipped without, that you were unaware of?" !!}</b></label>
            <select class="form-control" name="boat_shipped_without" disabled
                    id="boat_shipped_without" required>
                <option value="">Select</option>

                    <option class="Yes">Yes</option>
                    <option class="No">No</option>
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="missing_parts"><b id="missing_parts_label" contenteditable="true"
                                          data-placeholder="Enter text here..."
                                          class="editable-block">{!! $formContents['missing_parts_label'] ?? "If yes, please provide which parts were missing" !!}</b></label>
            <textarea class="form-control" name="missing_parts" id="missing_parts" disabled
                      placeholder="If yes, please provide which parts were missing"></textarea>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="cosmetic_exterior">*<b id="cosmetic_exterior_label" contenteditable="true"
                                               data-placeholder="Enter text here..."
                                               class="editable-block">{!! $formContents['cosmetic_exterior_label'] ?? "Please list and describe any Cosmetic Exterior Discrepancies" !!}</b></label>
            <textarea class="form-control" name="cosmetic_exterior" id="cosmetic_exterior"
                      disabled
                      placeholder="Please list and describe any Cosmetic Exterior Discrepancies"
                      required></textarea>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="cosmetic_interior">*<b id="cosmetic_interior_label" contenteditable="true"
                                               data-placeholder="Enter text here..."
                                               class="editable-block">{!! $formContents['cosmetic_interior_label'] ?? "Please list and describe any Cosmetic Interior Discrepancies" !!}</b></label>
            <textarea class="form-control" name="cosmetic_interior" id="cosmetic_interior"
                      disabled
                      placeholder="Please list and describe any Cosmetic Interior Discrepancies"
                      required></textarea>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="component_discrepancies">*<b id="component_discrepancies_label" contenteditable="true"
                                                     data-placeholder="Enter text here..."
                                                     class="editable-block">{!! $formContents['component_discrepancies_label'] ?? "Please list and describe any Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo, etc." !!}</b></label>
            <textarea class="form-control" name="component_discrepancies" required disabled
                      id="component_discrepancies"
                      placeholder="Please list and describe any Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo, etc."></textarea>
        </div>
    </div>

</div>
                </div></div></div></div>
    <style type="text/css">

        [contenteditable="true"]:empty:before {
            content: attr(data-placeholder);
            color: #aaa;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    @push('scripts')
        <!-- HEAD section -->

        <!-- At the end of BODY (before </body>) -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Must come first -->
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            document.querySelectorAll('.editable-block').forEach(block => {
                let original = block.innerHTML;

                block.addEventListener('input', function () {
                    block.dataset.dirty = "true";
                });

                block.addEventListener('blur', function () {
                    const key = this.id;
                    const currentContent = this.innerHTML;

                    if (block.dataset.dirty === "true" && currentContent !== original) {
                        fetch("{{ route('admin.form_texts.save') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                key: key,
                                content: currentContent,
                                form_name:'receivedform',
                            })
                        })
                            .then(res => res.json())
                            .then(data => {
                                if (data.status === 'saved') {
                                    alert('Saved');
                                    original = currentContent;
                                    block.dataset.dirty = "false";
                                }
                            });
                    }
                });
            });

        </script>

    @endpush

@endsection
