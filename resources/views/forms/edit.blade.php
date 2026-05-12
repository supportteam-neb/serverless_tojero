@extends('layouts.app')
@section('title', 'Edit Form')
@section('content')
    @php
        $activeTab = session('active_tab', 'dealershipform'); // 'home' is the default
    @endphp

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
                            <a class="nav-link {{ $activeTab === 'dealershipform' ? 'active' : '' }}" id="dealershipform-tab" data-toggle="tab" href="#dealershipform"
                               role="tab"
                               aria-controls="dealershipform" aria-selected="true">
                                Edit Application
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'pdf' ? 'active' : '' }}" id="pdf-tab" data-toggle="tab" href="#pdf" role="tab"
                               aria-controls="pdf" aria-selected="true">
                                PDF
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'brand' ? 'active' : '' }}" id="brand-tab" data-toggle="tab" href="#brand" role="tab"
                               aria-controls="brand" aria-selected="true">
                                Assing Product
                            </a>
                        </li>

                        <li class="nav-item back">

                            <a type="button" class="btn btn-primary back_button btn-main black-btn"
                                    onclick="location.href='{{ route('form-builder.list') }}'">Back
                            </a>

                        </li>

                    </ul>
                </div>
                <div class="card-body">


                    <style type="text/css">

                        .switch {
                            position: relative;
                            display: inline-block;
                            width: 50px;
                            height: 24px;
                        }

                        .switch input {
                            opacity: 0;
                            width: 0;
                            height: 0;
                        }

                        .slider {
                            position: absolute;
                            cursor: pointer;
                            top: 0; left: 0;
                            right: 0; bottom: 0;
                            background-color: #ccc;
                            transition: .4s;
                            border-radius: 24px;
                        }

                        .slider:before {
                            position: absolute;
                            content: "";
                            height: 18px;
                            width: 18px;
                            left: 3px;
                            bottom: 3px;
                            background-color: white;
                            transition: .4s;
                            border-radius: 50%;
                        }

                        input:checked + .slider {
                            background-color: #2196F3;
                        }

                        input:checked + .slider:before {
                            transform: translateX(26px);
                        }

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
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade {{ $activeTab === 'dealershipform' ? 'show active' : '' }}" id="dealershipform" role="tabpanel"
                             aria-labelledby="dealershipform-tab">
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
                            <div id="prospectice_dealer">

                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: center;background-color:#FF5100;color: white;">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="header_dealer_principal_show"
                                                    id="header_dealer_principal_show"
                                                    data-field="header_dealer_principal_show"
                                                    value="1"
                                                    {{ !empty($formContents['header_dealer_principal_show_required']) && $formContents['header_dealer_principal_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label><p id="header_dealer_principal" contenteditable="true" class="editable-block"
                                           data-placeholder="Enter text here..."
                                           style="text-align: center;font-weight: bold;color: black;">{!! trim($formContents['header_dealer_principal'] ?? '') ?: 'DEALER PRINCIPAL - AGENT REPRESENTATIVE' !!}

                                        </p>

                                    </div>

                                    <div class="col-md-12">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="company_content_show"
                                                    id="company_content_show"
                                                    data-field="company_content_show"
                                                    value="1"
                                                    {{ !empty($formContents['company_content_show_required']) && $formContents['company_content_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <p style="text-align: justify;"><abbr id="company_content"
                                                                              contenteditable="true"
                                                                              class="editable-block"
                                                                              data-placeholder="Enter text here..."> {!! $formContents['company_content'] ?? 'A Company requires an individual to act on its behalf for the purposes of the proposed bailment. This person may be a director, company secretary or other officer of the Company. This individual will be subject to AML identification and certification requirements unless the individual is a director of the company and so already subject to the AML requirements. Nomination of the individual as the Primary Contact Person will be evidence of the Borrower’s authorisation to act on behalf of the Company' !!}</abbr>

                                        </p>
                                        <br/>


                                        <div class="row">

                                            <div class="col-md-2">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="primary_contact_person_name_label_show"
                                                            id="primary_contact_person_name_label_show"
                                                            data-field="primary_contact_person_name_label_show"
                                                            value="1"
                                                            {{ !empty($formContents['primary_contact_person_name_label_show_required']) && $formContents['primary_contact_person_name_label_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="primary_contact_person_name_label"
                                                       id="primary_contact_person_name_label_required"
                                                    {{ !empty($formContents['primary_contact_person_name_label_required']) && $formContents['primary_contact_person_name_label_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['primary_contact_person_name_label_required']) &&  $formContents['primary_contact_person_name_label_required'] == 1 ? 'required' : '' }}"><b id="primary_contact_person_name_label"
                                                                           contenteditable="true"
                                                                           data-placeholder="Enter text here..."
                                                                           class="editable-block">{!! $formContents['primary_contact_person_name_label'] ?? 'Primary Contact Person Name:' !!}</b>
                                                </label>
                                                <div class="form-group">


                                                    <input type="text" class="form-control"
                                                           value=""
                                                           id="primary_contact_person_name"
                                                           name="primary_contact_person_name"
                                                           required disabled>
                                                </div>

                                            </div>

                                            <div class="col-md-2">

                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="primary_phone_label_show"
                                                            id="primary_phone_label_show"
                                                            data-field="primary_phone_label_show"
                                                            value="1"
                                                            {{ !empty($formContents['primary_phone_label_show_required']) && $formContents['primary_phone_label_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>


                                                &nbsp;&nbsp; &nbsp;&nbsp; <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="primary_phone_label"
                                                       id="primary_phone_label_required"
                                                    {{ !empty($formContents['primary_phone_label_required']) && $formContents['primary_phone_label_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['primary_phone_label_required']) && $formContents['primary_phone_label_required'] == 1 ? 'required' : '' }}">
                                                    <b id="primary_phone_label"
                                                                           contenteditable="true" class="editable-block"
                                                                           data-placeholder="Enter text here...">{!! $formContents['primary_phone_label'] ?? 'Phone:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control"
                                                           value="" id="primary_phone"
                                                           name="primary_phone" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="primary_fax_label_show"
                                                            id="primary_fax_label_show"
                                                            data-field="primary_fax_label_show"
                                                            value="1"
                                                            {{ !empty($formContents['primary_fax_label_show_required']) && $formContents['primary_fax_label_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="primary_fax_label"
                                                       id="primary_fax_label_required"
                                                    {{ !empty($formContents['primary_fax_label_required']) &&  $formContents['primary_fax_label_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['primary_fax_label_required']) && $formContents['primary_fax_label_required'] == 1 ? 'required' : '' }}"> <b id="primary_fax_label" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['primary_fax_label'] ?? 'Fax:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control"
                                                           value="" id="primary_fax"
                                                           name="primary_fax" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-2">

                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="primary_email_label_show"
                                                            id="primary_email_label_show"
                                                            data-field="primary_email_label_show"
                                                            value="1"
                                                            {{ !empty($formContents['primary_email_label_show_required']) && $formContents['primary_email_label_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="primary_email_label"
                                                                                  id="primary_email_label_required"
                                                    {{ !empty($formContents['primary_email_label_required']) &&  $formContents['primary_email_label_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['primary_email_label_required']) && $formContents['primary_email_label_required'] == 1 ? 'required' : '' }}"><b id="primary_email_label"
                                                                           contenteditable="true" class="editable-block"
                                                                           data-placeholder="Enter text here...">{!! $formContents['primary_email_label'] ?? 'Email:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="email" class="form-control"
                                                           value="" id="primary_email"
                                                           name="primary_email" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-2">

                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="primary_address_label_show"
                                                            id="primary_address_label_show"
                                                            data-field="primary_address_label_show"
                                                            value="1"
                                                            {{ !empty($formContents['primary_address_label_show_required']) && $formContents['primary_address_label_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="primary_address_label"
                                                                                  id="primary_address_label_required"
                                                    {{ !empty($formContents['primary_address_label_required']) &&  $formContents['primary_address_label_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['primary_address_label_required']) && $formContents['primary_address_label_required'] == 1 ? 'required' : '' }}">
                                                    <b id="primary_address_label"
                                                                           contenteditable="true" class="editable-block"
                                                                           data-placeholder="Enter text here...">{!! $formContents['primary_address_label'] ?? 'Address:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control"
                                                           value="" id="primary_address"
                                                           name="primary_address" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="primary_city_label_show"
                                                            id="primary_city_label_show"
                                                            data-field="primary_city_label_show"
                                                            value="1"
                                                            {{ !empty($formContents['primary_city_label_show_required']) && $formContents['primary_city_label_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="primary_city_label"
                                                                                  id="primary_city_label_required"
                                                    {{ !empty($formContents['primary_city_label_required']) &&  $formContents['primary_city_label_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['primary_city_label_required']) && $formContents['primary_city_label_required'] == 1 ? 'required' : '' }}">

                                                    <b id="primary_city_label"
                                                                           contenteditable="true" class="editable-block"
                                                                           data-placeholder="Enter text here...">{!! $formContents['primary_city_label'] ?? 'City:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control"
                                                           value="" id="primary_city"
                                                           name="primary_city" disabled>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">


                                            <div class="col-md-2">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="primary_state_label_show"
                                                            id="primary_state_label_show"
                                                            data-field="primary_state_label_show"
                                                            value="1"
                                                            {{ !empty($formContents['primary_state_label_show_required']) && $formContents['primary_state_label_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="primary_state_label"
                                                                                  id="primary_state_label_required"
                                                    {{ !empty($formContents['primary_state_label_required']) &&  $formContents['primary_state_label_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['primary_state_label_required']) && $formContents['primary_state_label_required'] == 1 ? 'required' : '' }}">

                                                    <b id="primary_state_label"
                                                                           contenteditable="true" class="editable-block"
                                                                           data-placeholder="Enter text here...">{!! $formContents['primary_state_label'] ?? 'State:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control"
                                                           value="" id="primary_state"
                                                           name="primary_state" disabled>
                                                </div>
                                            </div>


                                            <div class="col-md-2">

                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="primary_country_label_show"
                                                            id="primary_country_label_show"
                                                            data-field="primary_country_label_show"
                                                            value="1"
                                                            {{ !empty($formContents['primary_country_label_show_required']) && $formContents['primary_country_label_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="primary_country_label"
                                                                                  id="primary_country_label_required"
                                                    {{ !empty($formContents['primary_country_label_required']) &&  $formContents['primary_country_label_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['primary_country_label_required']) && $formContents['primary_country_label_required'] == 1 ? 'required' : '' }}">
                                                    <b id="primary_country_label"
                                                                            contenteditable="true"
                                                                            class="editable-block"
                                                                            data-placeholder="Enter text here...">{!! $formContents['primary_country_label'] ?? 'Country:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control"
                                                           value="" id="primary_country"
                                                           name="primary_country" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-2">

                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="primary_zip_label_show"
                                                            id="primary_zip_label_show"
                                                            data-field="primary_zip_label_show"
                                                            value="1"
                                                            {{ !empty($formContents['primary_zip_label_show_required']) && $formContents['primary_zip_label_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="primary_zip_label"
                                                                                  id="primary_zip_label_required"
                                                    {{ !empty($formContents['primary_zip_label_required']) &&  $formContents['primary_zip_label_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['primary_zip_label_required']) && $formContents['primary_zip_label_required'] == 1 ? 'required' : '' }}">

                                                    <b id="primary_zip_label" contenteditable="true"
                                                                           class="editable-block"
                                                                           data-placeholder="Enter text here...">{!! $formContents['primary_zip_label'] ?? 'Zip:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control"
                                                           value="" id="primary_zip"
                                                           name="primary_zip" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br/>
                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: justify;background-color:#FF5100;color: white;">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="applicant_company_name_show"
                                                    id="applicant_company_name_show"
                                                    data-field="applicant_company_name_show"
                                                    value="1"
                                                    {{ !empty($formContents['applicant_company_name_show_required']) && $formContents['applicant_company_name_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <p id="applicant_company_name" contenteditable="true" class="editable-block"
                                           data-placeholder="Enter text here..."
                                           style="text-align: left;color: black;padding-top: 10px;font-weight: bold;">{!! $formContents['applicant_company_name'] ?? 'ABOUT THE APPLICANT COMPANY' !!}
                                        </p>
                                    </div>

                                    <br/>

                                    <div class="col-md-12">
                                        <div class="row">

                                            <div class="col-md-3">

                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="company_name_show"
                                                            id="company_name_show"
                                                            data-field="company_name_show"
                                                            value="1"
                                                            {{ !empty($formContents['company_name_show_required']) && $formContents['company_name_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="company_name"
                                                                                  id="company_name_required"
                                                    {{ !empty($formContents['company_name_required']) &&  $formContents['company_name_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['company_name_required']) && $formContents['company_name_required'] == 1 ? 'required' : '' }}">

                                                    <b id="company_name" contenteditable="true"
                                                                            class="editable-block"
                                                                            data-placeholder="Enter text here...">{!! $formContents['company_name'] ?? 'Name:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control"
                                                           required disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-3">

                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="company_registered_office_show"
                                                            id="company_registered_office_show"
                                                            data-field="company_registered_office_show"
                                                            value="1"
                                                            {{ !empty($formContents['company_registered_office_show_required']) && $formContents['company_registered_office_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="company_registered_office"
                                                                                  id="company_registered_office_required"
                                                    {{ !empty($formContents['company_registered_office_required']) &&  $formContents['company_registered_office_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['company_registered_office_required']) && $formContents['company_registered_office_required'] == 1 ? 'required' : '' }}">

                                                    <b id="company_registered_office"
                                                                            contenteditable="true"
                                                                            class="editable-block"
                                                                            data-placeholder="Enter text here...">{!! $formContents['company_registered_office'] ?? 'Registered office:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control"
                                                           value=""
                                                           required disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-3">

                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="company_business_office_show"
                                                            id="company_business_office_show"
                                                            data-field="company_business_office_show"
                                                            value="1"
                                                            {{ !empty($formContents['company_business_office_show_required']) && $formContents['company_business_office_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="company_business_office"
                                                                                  id="company_business_office_required"
                                                    {{ !empty($formContents['company_business_office_required']) &&  $formContents['company_business_office_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['company_business_office_required']) && $formContents['company_business_office_required'] == 1 ? 'required' : '' }}">

                                                    <b id="company_business_office"
                                                                            contenteditable="true"
                                                                            class="editable-block"
                                                                            data-placeholder="Enter text here...">{!! $formContents['company_business_office'] ?? 'Business office:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control"
                                                           value=""
                                                           required disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-3">

                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="company_date_incorporated_show"
                                                            id="company_date_incorporated_show"
                                                            data-field="company_date_incorporated_show"
                                                            value="1"
                                                            {{ !empty($formContents['company_date_incorporated_show_required']) && $formContents['company_date_incorporated_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="company_date_incorporated"
                                                                                  id="company_date_incorporated_required"
                                                    {{ !empty($formContents['company_date_incorporated_required']) &&  $formContents['company_date_incorporated_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['company_date_incorporated_required']) && $formContents['company_date_incorporated_required'] == 1 ? 'required' : '' }}">

                                                    <b id="company_date_incorporated"
                                                                           contenteditable="true" class="editable-block"
                                                                           data-placeholder="Enter text here...">{!! $formContents['company_date_incorporated'] ?? 'Date incorporated:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="date" class="form-control" value=""
                                                           required disabled>
                                                </div>
                                            </div>

                                        </div>


                                        <div class="row">

                                            <div class="col-md-3">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="company_acn_abn_show"
                                                            id="company_acn_abn_show"
                                                            data-field="company_acn_abn_show"
                                                            value="1"
                                                            {{ !empty($formContents['company_acn_abn_show_required']) && $formContents['company_acn_abn_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="company_acn_abn"
                                                                                  id="company_acn_abn_required"
                                                    {{ !empty($formContents['company_acn_abn_required']) &&  $formContents['company_acn_abn_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['company_acn_abn_required']) && $formContents['company_acn_abn_required'] == 1 ? 'required' : '' }}">

                                                    <b id="company_acn_abn" contenteditable="true"
                                                                            class="editable-block"
                                                                            data-placeholder="Enter text here...">{!! $formContents['company_acn_abn'] ?? 'ACN/ABN:' !!}</b></label>
                                                <div class="form-group">
                                                    <select id="company_acn" class="form-control"
                                                            required disabled>
                                                        <option value="">Select</option>
                                                        <option value="ACN">ACN</option>
                                                        <option value="ABN">ABN</option>

                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="{{ !empty($formContents['company_acn_abn_required']) && $formContents['company_acn_abn_required'] == 1 ? 'required' : '' }}"> <b></b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control companyacnabn" value=""
                                                           required disabled>
                                                </div>
                                            </div>




                                            <div class="col-md-2">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="company_city_show"
                                                            id="company_city_show"
                                                            data-field="company_city_show"
                                                            value="1"
                                                            {{ !empty($formContents['company_city_show_required']) && $formContents['company_city_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="company_city"
                                                                                  id="company_city_required"
                                                    {{ !empty($formContents['company_city_required']) &&  $formContents['company_city_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['company_city_required']) && $formContents['company_city_required'] == 1 ? 'required' : '' }}">

                                                    <b id="company_city" contenteditable="true"
                                                                            class="editable-block"
                                                                            data-placeholder="Enter text here...">{!! $formContents['company_city'] ?? 'City:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" value="" required disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="company_state_show"
                                                            id="company_state_show"
                                                            data-field="company_state_show"
                                                            value="1"
                                                            {{ !empty($formContents['company_state_show_required']) && $formContents['company_state_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="company_state"
                                                                                  id="company_state_required"
                                                    {{ !empty($formContents['company_state_required']) &&  $formContents['company_state_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['company_state_required']) && $formContents['company_state_required'] == 1 ? 'required' : '' }}">

                                                    <b id="company_state" contenteditable="true"
                                                                            class="editable-block"
                                                                            data-placeholder="Enter text here...">{!! $formContents['company_state'] ?? 'State:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" value="" required disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="company_postcode_show"
                                                            id="company_postcode_show"
                                                            data-field="company_postcode_show"
                                                            value="1"
                                                            {{ !empty($formContents['company_postcode_show_required']) && $formContents['company_postcode_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="company_postcode"
                                                                                  id="company_postcode_required"
                                                    {{ !empty($formContents['company_postcode_required']) &&  $formContents['company_postcode_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['company_postcode_required']) && $formContents['company_postcode_required'] == 1 ? 'required' : '' }}">
                                                    <b id="company_postcode" contenteditable="true"
                                                                           class="editable-block"
                                                                           data-placeholder="Enter text here...">{!! $formContents['company_postcode'] ?? 'Postcode:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" value="" required disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-2">

                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="company_phone_show"
                                                            id="company_phone_show"
                                                            data-field="company_phone_show"
                                                            value="1"
                                                            {{ !empty($formContents['company_phone_show_required']) && $formContents['company_phone_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="company_phone"
                                                                                  id="company_phone_required"
                                                    {{ !empty($formContents['company_phone_required']) &&  $formContents['company_phone_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['company_phone_required']) && $formContents['company_phone_required'] == 1 ? 'required' : '' }}">

                                                    <b id="company_phone" contenteditable="true"
                                                                            class="editable-block"
                                                                            data-placeholder="Enter text here...">{!! $formContents['company_phone'] ?? 'Phone:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="number" class="form-control" value="" required
                                                           disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="company_fax_show"
                                                            id="company_fax_show"
                                                            data-field="company_fax_show"
                                                            value="1"
                                                            {{ !empty($formContents['company_fax_show_required']) && $formContents['company_fax_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="company_fax"
                                                                                  id="company_fax_required"
                                                    {{ !empty($formContents['company_fax_required']) &&  $formContents['company_fax_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['company_fax_required']) && $formContents['company_fax_required'] == 1 ? 'required' : '' }}">
                                                    <b id="company_fax" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['company_fax'] ?? 'Fax:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="number" class="form-control" value="" required
                                                           disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="company_email_show"
                                                            id="company_email_show"
                                                            data-field="company_email_show"
                                                            value="1"
                                                            {{ !empty($formContents['company_email_show_required']) && $formContents['company_email_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>

                                                &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="company_email"
                                                                                  id="company_email_required"
                                                    {{ !empty($formContents['company_email_required']) &&  $formContents['company_email_required'] == 1 ? 'checked' : '' }}>
                                                <label class="{{ !empty($formContents['company_email_required']) && $formContents['company_email_required'] == 1 ? 'required' : '' }}">

                                                    <b id="company_email" contenteditable="true"
                                                                            class="editable-block"
                                                                            data-placeholder="Enter text here...">{!! $formContents['company_email'] ?? 'Email:' !!}</b></label>
                                                <div class="form-group">
                                                    <input type="email" class="form-control" value="" required disabled>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <br/>
                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: justify;background-color:#FF5100;color: white;">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="employment_background_show"
                                                    id="employment_background_show"
                                                    data-field="employment_background_show"
                                                    value="1"
                                                    {{ !empty($formContents['employment_background_show_required']) && $formContents['employment_background_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <p id="employment_background" contenteditable="true" class="editable-block"
                                           data-placeholder="Enter text here..."
                                           style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">{!! $formContents['employment_background'] ?? 'EMPLOYMENT BACKGROUND' !!}</p>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="employment_background_marine_show"
                                                    id="employment_background_marine_show"
                                                    data-field="employment_background_marine_show"
                                                    value="1"
                                                    {{ !empty($formContents['employment_background_marine_show_required']) && $formContents['employment_background_marine_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <b id="employment_background_marine" contenteditable="true"
                                           class="editable-block"
                                           data-placeholder="Enter text here...">{!! $formContents['employment_background_marine'] ?? 'Have you ever owned or operated a Marine Dealership?:' !!}</b>
                                        <div class="form-group">
                                            <input type="checkbox" id="marine_dealership" name="marine_dealership"
                                                   value="" disabled/>
                                            <label for="marine_dealership">Check the box if you have</label>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="employment_background_marine_position_show"
                                                    id="employment_background_marine_position_show"
                                                    data-field="employment_background_marine_position_show"
                                                    value="1"
                                                    {{ !empty($formContents['employment_background_marine_position_show_required']) && $formContents['employment_background_marine_position_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <b id="employment_background_marine_position" contenteditable="true"
                                           class="editable-block"
                                           data-placeholder="Enter text here...">{!! $formContents['employment_background_marine_position'] ?? 'Have you held any management positions in a Marine Dealership' !!}</b>
                                        <div class="form-group">
                                            <input type="checkbox" value="" disabled/>
                                            <label for="marine_dealership_position">Check the box if you have</label>
                                        </div>
                                    </div>

                                </div>

                                <br/>

                                <div class="row allborder">

                                    <div class="col-md-12 header-bar">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="previous_business_show"
                                                    id="previous_business_show"
                                                    data-field="previous_business_show"
                                                    value="1"
                                                    {{ !empty($formContents['previous_business_show_required']) && $formContents['previous_business_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;"
                                           id="previous_business" contenteditable="true" class="editable-block"
                                           data-placeholder="Enter text here...">{!! $formContents['previous_business'] ?? 'PREVIOUS BUSINESS EXPERIENCE (including non‐Marine)' !!}</p>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="pbexperience">

                                            <table align='center' class="table table-on-create" width="100%"
                                                   cellspacing=2
                                                   cellpadding=5 id="data_table">
                                                <thead class="thead-dark table-bordered">
                                                <tr>
                                                    <th>
                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="previous_business_employer_show"
                                                                    id="previous_business_employer_show"
                                                                    data-field="previous_business_employer_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['previous_business_employer_show_required']) && $formContents['previous_business_employer_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="previous_business_employer"
                                                                                          id="previous_business_employer_required"
                                                            {{ !empty($formContents['previous_business_employer_required']) &&  $formContents['previous_business_employer_required'] == 1 ? 'checked' : '' }}>
                                                        <label id="previous_business_employer" contenteditable="true"
                                                               class="editable-block {{ !empty($formContents['previous_business_employer_required']) && $formContents['previous_business_employer_required'] == 1 ? 'required' : '' }}"
                                                               data-placeholder="Enter text here...">{!! $formContents['previous_business_employer'] ?? 'Employer:' !!}</label>
                                                    </th>
                                                    <th>
                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="previous_business_position_show"
                                                                    id="previous_business_position_show"
                                                                    data-field="previous_business_position_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['previous_business_position_show_required']) && $formContents['previous_business_position_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="previous_business_position"
                                                                                          id="previous_business_position_required"
                                                            {{ !empty($formContents['previous_business_position_required']) &&  $formContents['previous_business_position_required'] == 1 ? 'checked' : '' }}>

                                                        <label id="previous_business_position" contenteditable="true"
                                                               class="editable-block {{ !empty($formContents['previous_business_position_required']) && $formContents['previous_business_position_required'] == 1 ? 'required' : '' }}"
                                                               data-placeholder="Enter text here...">{!! $formContents['previous_business_position'] ?? 'Position:' !!}</label>
                                                    </th>
                                                    <th>
                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="previous_business_period_show"
                                                                    id="previous_business_period_show"
                                                                    data-field="previous_business_period_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['previous_business_period_show_required']) && $formContents['previous_business_period_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="previous_business_period"
                                                                                          id="previous_business_period_required"
                                                            {{ !empty($formContents['previous_business_period_required']) &&  $formContents['previous_business_period_required'] == 1 ? 'checked' : '' }}>

                                                        <label id="previous_business_period" contenteditable="true"
                                                               class="editable-block {{ !empty($formContents['previous_business_period_required']) && $formContents['previous_business_period_required'] == 1 ? 'required' : '' }}"
                                                               data-placeholder="Enter text here...">{!! $formContents['previous_business_period'] ?? 'Period:' !!}</label>
                                                    </th>
                                                    <th>
                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="previous_business_city_show"
                                                                    id="previous_business_city_show"
                                                                    data-field="previous_business_city_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['previous_business_city_show_required']) && $formContents['previous_business_city_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="previous_business_city"
                                                                                          id="previous_business_city_required"
                                                            {{ !empty($formContents['previous_business_city_required']) &&  $formContents['previous_business_city_required'] == 1 ? 'checked' : '' }}>

                                                        <label id="previous_business_city" contenteditable="true"
                                                               class="editable-block {{ !empty($formContents['previous_business_city_required']) && $formContents['previous_business_city_required'] == 1 ? 'required' : '' }}"
                                                               data-placeholder="Enter text here...">{!! $formContents['previous_business_city'] ?? 'Suburb/City:' !!}</label>
                                                    </th>
                                                    <th>
                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="previous_business_reason_show"
                                                                    id="previous_business_reason_show"
                                                                    data-field="previous_business_reason_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['previous_business_reason_show_required']) && $formContents['previous_business_reason_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="previous_business_reason"
                                                                                          id="previous_business_reason_required"
                                                            {{ !empty($formContents['previous_business_reason_required']) &&  $formContents['previous_business_reason_required'] == 1 ? 'checked' : '' }}>

                                                        <label id="previous_business_reason" contenteditable="true"
                                                               class="editable-block {{ !empty($formContents['previous_business_reason_required']) && $formContents['previous_business_reason_required'] == 1 ? 'required' : '' }}"
                                                               data-placeholder="Enter text here...">{!! $formContents['previous_business_reason'] ?? 'Reason for change' !!}</label>
                                                    </th>

                                                </tr>
                                                </thead>


                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <br/>

                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: justify;background-color:#FF5100;color: white;">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="business_history_show"
                                                    id="business_history_show"
                                                    data-field="business_history_show"
                                                    value="1"
                                                    {{ !empty($formContents['business_history_show_required']) && $formContents['business_history_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;"
                                           id="business_history" contenteditable="true" class="editable-block"
                                           data-placeholder="Enter text here...">{!! $formContents['business_history'] ?? 'BUSINESS HISTORY' !!}</p>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="switch">
                                            <input
                                                type="checkbox" class="form-check-input required-toggle"
                                                name="business_history_interest_show"
                                                id="business_history_interest_show"
                                                data-field="business_history_interest_show"
                                                value="1"
                                                {{ !empty($formContents['business_history_interest_show_required']) && $formContents['business_history_interest_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <label for="marine_dealership_position"> <b id="business_history_interest"
                                                                                    contenteditable="true"
                                                                                    class="editable-block"
                                                                                    data-placeholder="Enter text here...">{!! $formContents['business_history_interest'] ?? 'Details of other Franchises held and/or Business Interests:' !!}</b></label>
                                        <div class="form-group"><textarea style="white-space: pre-line;"
                                                                          class="form-control" disabled>
                                                    </textarea>
                                        </div>


                                        <div class="pbexperience">

                                            <table align='center' class="table table-on-create" width="100%"
                                                   id="performance_table">


                                                <thead class="thead-dark table-bordered">
                                                <br/>
                                                <tr><label class="switch">
                                                        <input
                                                                type="checkbox" class="form-check-input required-toggle"
                                                                name="performance_show"
                                                                id="performance_show"
                                                                data-field="performance_show"
                                                                value="1"
                                                                {{ !empty($formContents['performance_show_required']) && $formContents['performance_show_required'] == 1 ? 'checked' : '' }}>
                                                        <span class="slider round"></span>
                                                    </label>
                                                    <b collspan="10" border="0" id="performance" contenteditable="true"
                                                       class="editable-block"
                                                       data-placeholder="Enter text here...">{!! $formContents['performance'] ?? 'Performance other brands' !!}</b>

                                                </tr>
                                                <tr>
                                                    <th class="{{ !empty($formContents['performance_year_required']) && $formContents['performance_year_required'] == 1 ? 'required' : '' }}">
                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="performance_year_show"
                                                                    id="performance_year_show"
                                                                    data-field="performance_year_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['performance_year_show_required']) && $formContents['performance_year_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="performance_year"
                                                                                          id="performance_year_required"
                                                            {{ !empty($formContents['performance_year_required']) &&  $formContents['performance_year_required'] == 1 ? 'checked' : '' }}>
                                                        <label id="performance_year"
                                                                                contenteditable="true"
                                                                                class="editable-block"
                                                                                data-placeholder="Enter text here...">{!! $formContents['performance_year'] ?? 'Year' !!}</label>
                                                    </th>
                                                    <th class="{{ !empty($formContents['performance_franchise_required']) && $formContents['performance_franchise_required'] == 1 ? 'required' : '' }}">

                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="performance_franchise_show"
                                                                    id="performance_franchise_show"
                                                                    data-field="performance_franchise_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['performance_franchise_show_required']) && $formContents['performance_franchise_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="performance_franchise"
                                                                                          id="performance_franchise_required"
                                                            {{ !empty($formContents['performance_franchise_required']) &&  $formContents['performance_franchise_required'] == 1 ? 'checked' : '' }}>


                                                        <label id="performance_franchise"
                                                                                contenteditable="true"
                                                                                class="editable-block"
                                                                                data-placeholder="Enter text here...">{!! $formContents['performance_franchise'] ?? 'Franchise' !!}</label>
                                                    </th>
                                                    <th class="{{ !empty($formContents['performance_new_units_required']) && $formContents['performance_new_units_required'] == 1 ? 'required' : '' }}">
                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="performance_new_units_show"
                                                                    id="performance_new_units_show"
                                                                    data-field="performance_new_units_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['performance_new_units_show_required']) && $formContents['performance_new_units_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="performance_new_units"
                                                                                          id="performance_new_units_required"
                                                            {{ !empty($formContents['performance_new_units_required']) &&  $formContents['performance_new_units_required'] == 1 ? 'checked' : '' }}>


                                                        <label id="performance_new_units"
                                                                                contenteditable="true"
                                                                                class="editable-block"
                                                                                data-placeholder="Enter text here...">{!! $formContents['performance_new_units'] ?? 'New (units)' !!}</label>
                                                    </th>
                                                    <th class="{{ !empty($formContents['performance_market_required']) && $formContents['performance_market_required'] == 1 ? 'required' : '' }}">

                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="performance_market_show"
                                                                    id="performance_market_show"
                                                                    data-field="performance_market_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['performance_market_show_required']) && $formContents['performance_market_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="performance_market"
                                                                                          id="performance_market_required"
                                                            {{ !empty($formContents['performance_market_required']) &&  $formContents['performance_market_required'] == 1 ? 'checked' : '' }}>

                                                        <label id="performance_market"
                                                                                contenteditable="true"
                                                                                class="editable-block"
                                                                                data-placeholder="Enter text here...">{!! $formContents['performance_market'] ?? 'Market (% share)' !!}</label>
                                                    </th>
                                                    <th class="{{ !empty($formContents['performance_used_units_required']) && $formContents['performance_used_units_required'] == 1 ? 'required' : '' }}">

                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="performance_used_units_show"
                                                                    id="performance_used_units_show"
                                                                    data-field="performance_used_units_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['performance_used_units_show_required']) && $formContents['performance_used_units_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="performance_used_units"
                                                                                          id="performance_used_units_required"
                                                            {{ !empty($formContents['performance_used_units_required']) &&  $formContents['performance_used_units_required'] == 1 ? 'checked' : '' }}>

                                                        <label id="performance_used_units"
                                                                                contenteditable="true"
                                                                                class="editable-block"
                                                                                data-placeholder="Enter text here...">{!! $formContents['primary_state_label'] ?? 'Used (units)' !!}</label>
                                                    </th>
                                                    <th class="{{ !empty($formContents['performance_parts_required']) && $formContents['performance_parts_required'] == 1 ? 'required' : '' }}">

                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="performance_parts_show"
                                                                    id="performance_parts_show"
                                                                    data-field="performance_parts_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['performance_parts_show_required']) && $formContents['performance_parts_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="performance_parts"
                                                                                          id="performance_parts_required"
                                                            {{ !empty($formContents['performance_parts_required']) &&  $formContents['performance_parts_required'] == 1 ? 'checked' : '' }}>

                                                        <label id="performance_parts"
                                                                                contenteditable="true"
                                                                                class="editable-block"
                                                                                data-placeholder="Enter text here...">{!! $formContents['performance_parts'] ?? 'Parts' !!}</label>
                                                    </th>
                                                    <th class="{{ !empty($formContents['performance_service_required']) && $formContents['performance_service_required'] == 1 ? 'required' : '' }}">
                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="performance_service_show"
                                                                    id="performance_service_show"
                                                                    data-field="performance_service_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['performance_service_show_required']) && $formContents['performance_service_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="performance_service"
                                                                                          id="performance_service_required"
                                                            {{ !empty($formContents['performance_service_required']) &&  $formContents['performance_service_required'] == 1 ? 'checked' : '' }}>

                                                        <label id="performance_service"
                                                                                contenteditable="true"
                                                                                class="editable-block"
                                                                                data-placeholder="Enter text here...">{!! $formContents['performance_service'] ?? 'Service' !!}</label>
                                                    </th>
                                                    <th class="{{ !empty($formContents['performance_profit_loss_required']) && $formContents['performance_profit_loss_required'] == 1 ? 'required' : '' }}">

                                                        <label class="switch">
                                                            <input
                                                                    type="checkbox" class="form-check-input required-toggle"
                                                                    name="performance_profit_loss_show"
                                                                    id="performance_profit_loss_show"
                                                                    data-field="performance_profit_loss_show"
                                                                    value="1"
                                                                    {{ !empty($formContents['performance_profit_loss_show_required']) && $formContents['performance_profit_loss_show_required'] == 1 ? 'checked' : '' }}>
                                                            <span class="slider round"></span>
                                                        </label>
                                                        &nbsp;&nbsp; &nbsp;&nbsp;  <input type="checkbox"
                                                                                          class="form-check-input required-toggle"
                                                                                          data-field="performance_profit_loss"
                                                                                          id="performance_profit_loss_required"
                                                            {{ !empty($formContents['performance_profit_loss_required']) &&  $formContents['performance_profit_loss_required'] == 1 ? 'checked' : '' }}>

                                                        <label id="performance_profit_loss"
                                                                                contenteditable="true"
                                                                                class="editable-block"
                                                                                data-placeholder="Enter text here...">{!! $formContents['performance_profit_loss'] ?? 'Profit/Loss' !!}</label>
                                                    </th>


                                                </tr>
                                                </thead>


                                            </table>
                                        </div>
                                    </div>


                                </div>
                                <br/>

                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: justify;background-color:#FF5100;color: white;">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="physical_facility_show"
                                                    id="physical_facility_show"
                                                    data-field="physical_facility_show"
                                                    value="1"
                                                    {{ !empty($formContents['physical_facility_show_required']) && $formContents['physical_facility_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;"
                                           id="physical_facility" contenteditable="true" class="editable-block"
                                           data-placeholder="Enter text here...">{!! $formContents['physical_facility'] ?? 'PHYSICAL FACILITIES' !!}</p>
                                    </div>
                                    <br/>
                                    <table align='center' id="physical_table"
                                           style="color: black;"
                                           width="100%">

                                        <tr>
                                            <th border="0" style="font-weight: bold;">

                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="locations_show"
                                                            id="locations_show"
                                                            data-field="locations_show"
                                                            value="1"
                                                            {{ !empty($formContents['locations_show_required']) && $formContents['locations_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <label id="locations"
                                                                                             contenteditable="true"
                                                                                             class="editable-block"
                                                                                             data-placeholder="Enter text here...">{!! $formContents['locations'] ?? 'LOCATIONS: (Must Select at least 1)' !!}</label>
                                            </th>

                                        </tr>

                                        <tr>
                                            <td style="font-weight: bold;">

                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="locations1_show"
                                                            id="locations1_show"
                                                            data-field="locations1_show"
                                                            value="1"
                                                            {{ !empty($formContents['locations1_show_required']) && $formContents['locations1_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                 <input type="checkbox"
                                                                                  class="form-check-input required-toggle"
                                                                                  data-field="locations1"
                                                                                  id="locations1_required"
                                                    {{ !empty($formContents['locations1_required']) &&  $formContents['locations1_required'] == 1 ? 'checked' : '' }}>&nbsp;&nbsp;&nbsp;&nbsp;

                                                <input type="checkbox" class="physical_table"
                                                                                  disabled/>
                                                <label id="locations1" contenteditable="true" class="editable-block {{ !empty($formContents['locations1_required']) && $formContents['locations1_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['locations1'] ?? '(A) Sales – New' !!}</label>
                                            </td>
                                            <td style="font-weight: bold;">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="locations2_show"
                                                            id="locations2_show"
                                                            data-field="locations2_show"
                                                            value="1"
                                                            {{ !empty($formContents['locations2_show_required']) && $formContents['locations2_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="locations2"
                                                       id="locations2_required"
                                                    {{ !empty($formContents['locations2_required']) &&  $formContents['locations2_required'] == 1 ? 'checked' : '' }}>&nbsp;&nbsp;&nbsp;&nbsp;

                                                <input type="checkbox" class="physical_table"
                                                                                  disabled/>
                                                <label id="locations2" contenteditable="true" class="editable-block {{ !empty($formContents['locations2_required']) && $formContents['locations2_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['locations2'] ?? '(E) Parts – Workshop' !!}</label>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td style="font-weight: bold;">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="locations3_show"
                                                            id="locations3_show"
                                                            data-field="locations3_show"
                                                            value="1"
                                                            {{ !empty($formContents['locations3_show_required']) && $formContents['locations3_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="locations3"
                                                       id="locations3_required"
                                                    {{ !empty($formContents['locations3_required']) &&  $formContents['locations3_required'] == 1 ? 'checked' : '' }}>&nbsp;&nbsp;&nbsp;&nbsp;
                                                <input type="checkbox" class="physical_table"
                                                                                  disabled/>
                                                <label id="locations3" contenteditable="true" class="editable-block {{ !empty($formContents['locations3_required']) && $formContents['locations3_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['locations3'] ?? '(B) Sales – Used' !!}</label>
                                            </td>
                                            <td style="font-weight: bold;">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="locations4_show"
                                                            id="locations4_show"
                                                            data-field="locations4_show"
                                                            value="1"
                                                            {{ !empty($formContents['locations4_show_required']) && $formContents['locations4_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="locations4"
                                                       id="locations4_required"
                                                    {{ !empty($formContents['locations4_required']) &&  $formContents['locations4_required'] == 1 ? 'checked' : '' }}>&nbsp;&nbsp;&nbsp;&nbsp;
                                                <input type="checkbox" class="physical_table"
                                                                                  disabled/>
                                                <label id="locations4" contenteditable="true" class="editable-block {{ !empty($formContents['locations4_required']) && $formContents['locations4_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['locations4'] ?? '(F) Parts – Retail' !!}</label>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td style="font-weight: bold;">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="locations5_show"
                                                            id="locations5_show"
                                                            data-field="locations5_show"
                                                            value="1"
                                                            {{ !empty($formContents['locations5_show_required']) && $formContents['locations5_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="locations5"
                                                       id="locations5_required"
                                                    {{ !empty($formContents['locations5_required']) &&  $formContents['locations5_required'] == 1 ? 'checked' : '' }}>&nbsp;&nbsp;&nbsp;&nbsp;
                                                <input type="checkbox" class="physical_table"
                                                                                  disabled/>
                                                <label id="locations5" contenteditable="true" class="editable-block {{ !empty($formContents['locations5_required']) && $formContents['locations5_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['locations5'] ?? '(C) Service – Retail' !!}</label>
                                            </td>
                                            <td style="font-weight: bold;">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="locations6_show"
                                                            id="locations6_show"
                                                            data-field="locations6_show"
                                                            value="1"
                                                            {{ !empty($formContents['locations6_show_required']) && $formContents['locations6_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="locations6"
                                                       id="locations6_required"
                                                    {{ !empty($formContents['locations6_required']) &&  $formContents['locations6_required'] == 1 ? 'checked' : '' }}>&nbsp;&nbsp;&nbsp;&nbsp;
                                                <input type="checkbox" class="physical_table"
                                                                                  disabled/>
                                                <label id="locations6" contenteditable="true" class="editable-block {{ !empty($formContents['locations6_required']) && $formContents['locations6_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['locations6'] ?? '(G) Parts – Wholesale (where applicable)' !!}</label>
                                            </td>

                                        </tr>
                                        <tr>
                                            <td style="font-weight: bold;">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="locations7_show"
                                                            id="locations7_show"
                                                            data-field="locations7_show"
                                                            value="1"
                                                            {{ !empty($formContents['locations7_show_required']) && $formContents['locations7_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="locations7"
                                                       id="locations7_required"
                                                    {{ !empty($formContents['locations7_required']) &&  $formContents['locations7_required'] == 1 ? 'checked' : '' }}>&nbsp;&nbsp;&nbsp;&nbsp;

                                                <input type="checkbox" class="physical_table"
                                                                                  disabled/>
                                                <label id="locations7" contenteditable="true" class="editable-block {{ !empty($formContents['locations7_required']) && $formContents['locations7_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['locations7'] ?? '(D) Service – Pre Delivery' !!}</label>
                                            </td>
                                            <td style="font-weight: bold;">
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="locations8_show"
                                                            id="locations8_show"
                                                            data-field="locations8_show"
                                                            value="1"
                                                            {{ !empty($formContents['locations8_show_required']) && $formContents['locations8_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="locations8"
                                                       id="locations8_required"
                                                    {{ !empty($formContents['locations8_required']) &&  $formContents['locations8_required'] == 1 ? 'checked' : '' }}>&nbsp;&nbsp;&nbsp;&nbsp;
                                                <input type="checkbox" class="physical_table"
                                                                                  disabled/>
                                                <label id="locations8" contenteditable="true" class="editable-block {{ !empty($formContents['locations8_required']) && $formContents['locations8_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['locations8'] ?? '(H) Admin – Main Administration' !!}</label>
                                            </td>

                                        </tr>
                                    </table>

                                    <table align='center' width="100%" id="location_table" border=1
                                           style="border: solid 1px #BDBFCE;border-top: none;">

                                        <tr>
                                            <th>
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="area_show"
                                                            id="area_show"
                                                            data-field="area_show"
                                                            value="1"
                                                            {{ !empty($formContents['area_show_required']) && $formContents['area_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <label id="area" contenteditable="true" class="editable-block"
                                                       data-placeholder="Enter text here...">{!! $formContents['area'] ?? 'AREA:' !!}</label>
                                            </th>
                                            <th>
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="buildings_show"
                                                            id="buildings_show"
                                                            data-field="buildings_show"
                                                            value="1"
                                                            {{ !empty($formContents['buildings_show_required']) && $formContents['buildings_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <label id="buildings" contenteditable="true" class="editable-block"
                                                       data-placeholder="Enter text here...">{!! $formContents['buildings'] ?? 'Buildings (M<sup>2</sup>)' !!}</label>
                                            </th>
                                            <th>
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="yard_show"
                                                            id="yard_show"
                                                            data-field="yard_show"
                                                            value="1"
                                                            {{ !empty($formContents['yard_show_required']) && $formContents['yard_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <label id="yard" contenteditable="true" class="editable-block"
                                                       data-placeholder="Enter text here...">{!! $formContents['yard'] ?? 'Yard (M<sup>2</sup>)' !!}</label>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="showroom_show"
                                                            id="showroom_show"
                                                            data-field="showroom_show"
                                                            value="1"
                                                            {{ !empty($formContents['showroom_show_required']) && $formContents['showroom_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="showroom"
                                                       id="showroom_required"
                                                    {{ !empty($formContents['showroom_required']) &&  $formContents['showroom_required'] == 1 ? 'checked' : '' }} />

                                                <label id="showroom" contenteditable="true" class="editable-block {{ !empty($formContents['showroom_required']) && $formContents['showroom_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['showroom'] ?? 'Showroom (+ sales offices)' !!}</label>
                                            </td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>

                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="used_boat_depart_show"
                                                            id="used_boat_depart_show"
                                                            data-field="used_boat_depart_show"
                                                            value="1"
                                                            {{ !empty($formContents['used_boat_depart_show_required']) && $formContents['used_boat_depart_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="used_boat_depart"
                                                       id="used_boat_depart_required"
                                                    {{ !empty($formContents['used_boat_depart_required']) &&  $formContents['used_boat_depart_required'] == 1 ? 'checked' : '' }} />

                                                <label id="used_boat_depart" contenteditable="true"
                                                       class="editable-block {{ !empty($formContents['used_boat_depart_required']) && $formContents['used_boat_depart_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['used_boat_depart'] ?? 'Used Boat Department' !!}</label>
                                            </td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>

                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="parts_depart_show"
                                                            id="parts_depart_show"
                                                            data-field="parts_depart_show"
                                                            value="1"
                                                            {{ !empty($formContents['parts_depart_show_required']) && $formContents['parts_depart_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="parts_depart"
                                                       id="parts_depart_required"
                                                    {{ !empty($formContents['parts_depart_required']) &&  $formContents['parts_depart_required'] == 1 ? 'checked' : '' }} />

                                                <label id="parts_depart" contenteditable="true" class="editable-block {{ !empty($formContents['parts_depart_required']) && $formContents['parts_depart_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['parts_depart'] ?? 'Parts Department' !!}</label>
                                            </td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>

                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="service_depart_show"
                                                            id="service_depart_show"
                                                            data-field="service_depart_show"
                                                            value="1"
                                                            {{ !empty($formContents['service_depart_show_required']) && $formContents['service_depart_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="service_depart"
                                                       id="service_depart_required"
                                                    {{ !empty($formContents['service_depart_required']) &&  $formContents['service_depart_required'] == 1 ? 'checked' : '' }} />

                                                <label id="service_depart" contenteditable="true" class="editable-block {{ !empty($formContents['service_depart_required']) && $formContents['service_depart_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['service_depart'] ?? 'Service Department' !!}</label>
                                            </td>
                                            <td><input type="text" class="form-control"
                                                       value="{{@$prospectivedealer->service_building}}" disabled/></td>
                                            <td><input type="text" class="form-control"
                                                       value="{{@$prospectivedealer->service_yard}}" disabled/></td>

                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="cutomer_parking_show"
                                                            id="cutomer_parking_show"
                                                            data-field="cutomer_parking_show"
                                                            value="1"
                                                            {{ !empty($formContents['cutomer_parking_show_required']) && $formContents['cutomer_parking_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="cutomer_parking"
                                                       id="cutomer_parking_required"
                                                    {{ !empty($formContents['cutomer_parking_required']) &&  $formContents['cutomer_parking_required'] == 1 ? 'checked' : '' }} />

                                                <label id="cutomer_parking" contenteditable="true"
                                                       class="editable-block {{ !empty($formContents['cutomer_parking_required']) && $formContents['cutomer_parking_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['cutomer_parking'] ?? 'Customer Parking' !!}</label>
                                            </td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>

                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="employee_parking_show"
                                                            id="employee_parking_show"
                                                            data-field="employee_parking_show"
                                                            value="1"
                                                            {{ !empty($formContents['employee_parking_show_required']) && $formContents['employee_parking_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="employee_parking"
                                                       id="employee_parking_required"
                                                    {{ !empty($formContents['employee_parking_required']) &&  $formContents['employee_parking_required'] == 1 ? 'checked' : '' }} />
                                                <label id="employee_parking" contenteditable="true"
                                                       class="editable-block {{ !empty($formContents['employee_parking_required']) && $formContents['employee_parking_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['employee_parking'] ?? 'Employee Parking' !!}</label>
                                            </td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>

                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="storage_area_show"
                                                            id="storage_area_show"
                                                            data-field="storage_area_show"
                                                            value="1"
                                                            {{ !empty($formContents['storage_area_show_required']) && $formContents['storage_area_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="storage_area"
                                                       id="storage_area_required"
                                                    {{ !empty($formContents['storage_area_required']) &&  $formContents['storage_area_required'] == 1 ? 'checked' : '' }} />

                                                <label id="storage_area" contenteditable="true" class="editable-block {{ !empty($formContents['storage_area_required']) && $formContents['storage_area_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['storage_area'] ?? 'Storage Area' !!}</label>
                                            </td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>

                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="general_admin_office_show"
                                                            id="general_admin_office_show"
                                                            data-field="general_admin_office_show"
                                                            value="1"
                                                            {{ !empty($formContents['general_admin_office_show_required']) && $formContents['general_admin_office_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="general_admin_office"
                                                       id="general_admin_office_required"
                                                    {{ !empty($formContents['general_admin_office_required']) &&  $formContents['general_admin_office_required'] == 1 ? 'checked' : '' }} />

                                                <label id="general_admin_office" contenteditable="true"
                                                       class="editable-block {{ !empty($formContents['general_admin_office_required']) && $formContents['general_admin_office_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['general_admin_office'] ?? 'General Admin. Offices' !!}</label>
                                            </td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>

                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="switch">
                                                    <input
                                                            type="checkbox" class="form-check-input required-toggle"
                                                            name="other_build_show"
                                                            id="other_build_show"
                                                            data-field="other_build_show"
                                                            value="1"
                                                            {{ !empty($formContents['other_build_show_required']) && $formContents['other_build_show_required'] == 1 ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                                <input type="checkbox"
                                                       class="form-check-input required-toggle"
                                                       data-field="other_build"
                                                       id="other_build_required"
                                                    {{ !empty($formContents['other_build_required']) &&  $formContents['other_build_required'] == 1 ? 'checked' : '' }} />

                                                <label id="other_build" contenteditable="true" class="editable-block {{ !empty($formContents['other_build_required']) && $formContents['other_build_required'] == 1 ? 'required' : '' }}"
                                                       data-placeholder="Enter text here...">{!! $formContents['other_build'] ?? 'Other' !!}</label>
                                            </td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>
                                            <td><input type="text" class="form-control"
                                                       value="" disabled/></td>

                                        </tr>


                                    </table>
                                </div>
                                <br/>

                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: justify;background-color:#FF5100;color: white;">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="proposed_staffing_show"
                                                    id="proposed_staffing_show"
                                                    data-field="proposed_staffing_show"
                                                    value="1"
                                                    {{ !empty($formContents['proposed_staffing_show_required']) && $formContents['proposed_staffing_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;"
                                           id="proposed_staffing" contenteditable="true" class="editable-block"
                                           data-placeholder="Enter text here...">{!! $formContents['proposed_staffing'] ?? 'PROPOSED STAFFING' !!}</p>
                                    </div>
                                    <div class="col-md-12" style="text-align: justify;">

                                        <table align='center' width="100%" id="staffing_table">

                                            <tr>
                                                <th>


                                                    <label id="staffing_department" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['staffing_department'] ?? 'Department' !!}</label>
                                                </th>

                                                <th colspan="2">

                                                    <label id="staffing_employee" contenteditable="true"
                                                                       class="editable-block "
                                                                       data-placeholder="Enter text here...">{!! $formContents['staffing_employee'] ?? 'No. of Employees (show fractions if shared)' !!}</label>

                                                </th>
                                                <th>

                                                    <label id="staffing_namekey" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['staffing_namekey'] ?? 'Name of Key <br/> Personnel' !!}</label>
                                                </th>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td><b id="staffing_current" contenteditable="true"
                                                       class="editable-block"
                                                       data-placeholder="Enter text here...">{!! $formContents['staffing_current'] ?? 'Current' !!}</b>
                                                </td>
                                                <td><b id="staffing_proposed" contenteditable="true"
                                                       class="editable-block"
                                                       data-placeholder="Enter text here...">{!! $formContents['staffing_proposed'] ?? 'Proposed' !!}</b>
                                                </td>
                                                <td></td>


                                            </tr>
                                            <tr>
                                                <td>
                                                    <label class="switch">
                                                        <input
                                                                type="checkbox" class="form-check-input required-toggle"
                                                                name="new_boat_sales_show"
                                                                id="new_boat_sales_show"
                                                                data-field="new_boat_sales_show"
                                                                value="1"
                                                                {{ !empty($formContents['new_boat_sales_show_required']) && $formContents['new_boat_sales_show_required'] == 1 ? 'checked' : '' }}>
                                                        <span class="slider round"></span>
                                                    </label>
                                                    <input type="checkbox"
                                                           class="form-check-input required-toggle"
                                                           data-field="new_boat_sales"
                                                           id="new_boat_sales_required"
                                                        {{ !empty($formContents['new_boat_sales_required']) &&  $formContents['new_boat_sales_required'] == 1 ? 'checked' : '' }} />

                                                    <label id="new_boat_sales" contenteditable="true"
                                                           class="editable-block {{ !empty($formContents['new_boat_sales_required']) && $formContents['new_boat_sales_required'] == 1 ? 'required' : '' }}"
                                                           data-placeholder="Enter text here...">{!! $formContents['new_boat_sales'] ?? 'New Boat Sales' !!}</label>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>

                                            </tr>
                                            <tr>
                                                <td>
                                                    <label class="switch">
                                                        <input
                                                                type="checkbox" class="form-check-input required-toggle"
                                                                name="used_boat_sales_show"
                                                                id="used_boat_sales_show"
                                                                data-field="used_boat_sales_show"
                                                                value="1"
                                                                {{ !empty($formContents['used_boat_sales_show_required']) && $formContents['used_boat_sales_show_required'] == 1 ? 'checked' : '' }}>
                                                        <span class="slider round"></span>
                                                    </label>
                                                    <input type="checkbox"
                                                           class="form-check-input required-toggle"
                                                           data-field="used_boat_sales"
                                                           id="used_boat_sales_required"
                                                        {{ !empty($formContents['used_boat_sales_required']) &&  $formContents['used_boat_sales_required'] == 1 ? 'checked' : '' }} />

                                                    <label id="used_boat_sales" contenteditable="true"
                                                           class="editable-block {{ !empty($formContents['used_boat_sales_required']) && $formContents['used_boat_sales_required'] == 1 ? 'required' : '' }}"
                                                           data-placeholder="Enter text here...">{!! $formContents['used_boat_sales'] ?? 'Used Boat Sales' !!}</label>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>

                                            </tr>
                                            <tr>
                                                <td>
                                                    <label class="switch">
                                                        <input
                                                                type="checkbox" class="form-check-input required-toggle"
                                                                name="staffing_service_show"
                                                                id="staffing_service_show"
                                                                data-field="staffing_service_show"
                                                                value="1"
                                                                {{ !empty($formContents['staffing_service_show_required']) && $formContents['staffing_service_show_required'] == 1 ? 'checked' : '' }}>
                                                        <span class="slider round"></span>
                                                    </label>
                                                    <input type="checkbox"
                                                           class="form-check-input required-toggle"
                                                           data-field="staffing_service"
                                                           id="staffing_service_required"
                                                        {{ !empty($formContents['staffing_service_required']) &&  $formContents['staffing_service_required'] == 1 ? 'checked' : '' }} />

                                                    <label id="staffing_service" contenteditable="true"
                                                           class="editable-block {{ !empty($formContents['staffing_service_required']) && $formContents['staffing_service_required'] == 1 ? 'required' : '' }}"
                                                           data-placeholder="Enter text here...">{!! $formContents['staffing_service'] ?? 'Service' !!}</label>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>

                                            </tr>
                                            <tr>
                                                <td>
                                                    <label class="switch">
                                                        <input
                                                                type="checkbox" class="form-check-input required-toggle"
                                                                name="staffing_parts_show"
                                                                id="staffing_parts_show"
                                                                data-field="staffing_parts_show"
                                                                value="1"
                                                                {{ !empty($formContents['staffing_parts_show_required']) && $formContents['staffing_parts_show_required'] == 1 ? 'checked' : '' }}>
                                                        <span class="slider round"></span>
                                                    </label>
                                                    <input type="checkbox"
                                                           class="form-check-input required-toggle"
                                                           data-field="staffing_parts"
                                                           id="staffing_parts_required"
                                                        {{ !empty($formContents['staffing_parts_required']) &&  $formContents['staffing_parts_required'] == 1 ? 'checked' : '' }} />
                                                    <label id="staffing_parts" contenteditable="true"
                                                           class="editable-block {{ !empty($formContents['staffing_parts_required']) && $formContents['staffing_parts_required'] == 1 ? 'required' : '' }}"
                                                           data-placeholder="Enter text here...">{!! $formContents['staffing_parts'] ?? 'Parts' !!}</label>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>

                                            </tr>
                                            <tr>
                                                <td>
                                                    <label class="switch">
                                                        <input
                                                                type="checkbox" class="form-check-input required-toggle"
                                                                name="staffing_admin_show"
                                                                id="staffing_admin_show"
                                                                data-field="staffing_admin_show"
                                                                value="1"
                                                                {{ !empty($formContents['staffing_admin_show_required']) && $formContents['staffing_admin_show_required'] == 1 ? 'checked' : '' }}>
                                                        <span class="slider round"></span>
                                                    </label>
                                                    <input type="checkbox"
                                                           class="form-check-input required-toggle"
                                                           data-field="staffing_admin"
                                                           id="staffing_admin_required"
                                                        {{ !empty($formContents['staffing_admin_required']) &&  $formContents['staffing_admin_required'] == 1 ? 'checked' : '' }} />
                                                    <label id="staffing_admin" contenteditable="true"
                                                           class="editable-block {{ !empty($formContents['staffing_admin_required']) && $formContents['staffing_admin_required'] == 1 ? 'required' : '' }}"
                                                           data-placeholder="Enter text here...">{!! $formContents['staffing_admin'] ?? 'Administration' !!}</label>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <label class="switch">
                                                        <input
                                                                type="checkbox" class="form-check-input required-toggle"
                                                                name="staffing_other_show"
                                                                id="staffing_other_show"
                                                                data-field="staffing_other_show"
                                                                value="1"
                                                                {{ !empty($formContents['staffing_other_show_required']) && $formContents['staffing_other_show_required'] == 1 ? 'checked' : '' }}>
                                                        <span class="slider round"></span>
                                                    </label>
                                                    <input type="checkbox"
                                                           class="form-check-input required-toggle"
                                                           data-field="staffing_other"
                                                           id="staffing_other_required"
                                                        {{ !empty($formContents['staffing_other_required']) &&  $formContents['staffing_other_required'] == 1 ? 'checked' : '' }} />
                                                    <label id="staffing_other" contenteditable="true"
                                                           class="editable-block {{ !empty($formContents['staffing_other_required']) && $formContents['staffing_other_required'] == 1 ? 'required' : '' }}"
                                                           data-placeholder="Enter text here...">{!! $formContents['staffing_other'] ?? 'Other' !!}</label>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                                <td><input type="text" class="form-control"
                                                           value="" disabled/></td>
                                            </tr>
                                        </table>


                                    </div>


                                </div>
                                <br/>

                                <div class="row allborder gary-color">

                                    <div class="col-md-12 header-bar">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="floorplan_heading_show"
                                                    id="floorplan_heading_show"
                                                    data-field="floorplan_heading_show"
                                                    value="1"
                                                    {{ !empty($formContents['floorplan_heading_show_required']) && $formContents['floorplan_heading_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;"
                                           id="floorplan_heading" contenteditable="true" class="editable-block"
                                           data-placeholder="Enter text here...">{!! $formContents['floorplan_heading'] ?? 'FLOORPLAN FINANCE FACILITY REQUESTED' !!}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <abbr id="floorplan_finance" contenteditable="true" class="editable-block"
                                              data-placeholder="Enter text here...">{!! $formContents['floorplan_finance'] ?? 'Floorplan Finance Facility Limit Required:' !!}</abbr>
                                    </div>
                                    <div class="col-md-6">
                                        <abbr></abbr>
                                    </div>
                                </div>
                                <br/>

                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: justify;background-color:#FF5100;color: white;">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="proposed_business_plan_show"
                                                    id="proposed_business_plan_show"
                                                    data-field="proposed_business_plan_show"
                                                    value="1"
                                                    {{ !empty($formContents['proposed_business_plan_show_required']) && $formContents['proposed_business_plan_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;"
                                           id="proposed_business_plan" contenteditable="true" class="editable-block"
                                           data-placeholder="Enter text here...">{!! $formContents['proposed_business_plan'] ?? 'PROPOSED BUSINESS PLAN (Atleast 1 or more Attachment FOR PROPOSED BUSINESS PLAN)' !!}</p>
                                    </div>
                                    <div class="col-md-12" style="text-align: justify;">
                                        <abbr id="proposed_business_plansupport" contenteditable="true"
                                              class="editable-block"
                                              data-placeholder="Enter text here...">{!! $formContents['proposed_business_plansupport'] ?? 'Please provide your proposed business plan in support of your application as an attachment.' !!}</abbr>


                                        <table class="table table-on-create" id="attachment_table">
                                            <thead class="thead-dark table-bordered">
                                            <tr class="">

                                                <th><label id="proposed_id" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['proposed_id'] ?? 'ID' !!}</label>
                                                </th>
                                                <th><label id="proposed_created" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['proposed_created'] ?? 'Created By' !!}</label>
                                                </th>
                                                <th><label id="proposed_date" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['proposed_date'] ?? 'Date' !!}</label>
                                                </th>
                                                <th><label id="proposed_name" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['proposed_name'] ?? 'Name' !!}</label>
                                                </th>

                                            </tr>
                                            </thead>


                                        </table>

                                    </div>
                                </div>

                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: justify;background-color:#FF5100;color: white;">
                                        <label class="switch">
                                            <input
                                                    type="checkbox" class="form-check-input required-toggle"
                                                    name="bailment_application_show"
                                                    id="bailment_application_show"
                                                    data-field="bailment_application_show"
                                                    value="1"
                                                    {{ !empty($formContents['bailment_application_show_required']) && $formContents['bailment_application_show_required'] == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                        <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;"
                                           id="bailment_application" contenteditable="true" class="editable-block"
                                           data-placeholder="Enter text here...">{!! $formContents['bailment_application'] ?? 'APPLICANT FOR BAILMENT FACILITY (Atleast 1 or more APPLICANT FOR BAILMENT FACILITY)' !!}
                                        </p>


                                    </div>
                                    <div class="col-md-12">
                                        <abbr id="bailment_content" contenteditable="true" class="editable-block"
                                              data-placeholder="Enter text here...">{!! $formContents['bailment_content'] ?? 'Please complete for each Director AND Ultimate Individual beneficial shareholder with greater than 25% shareholding' !!} </abbr>
                                        <table class="table table-on-create" style="width: 100%" id="bailment_table">

                                            <thead class="thead-dark table-bordered">
                                            <tr>


                                                <th><label id="bailment_name" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['bailment_name'] ?? 'Name' !!}</label>
                                                </th>

                                                <th style="display: none;"><label id="bailment_givenname"
                                                                                  contenteditable="true"
                                                                                  class="editable-block"
                                                                                  data-placeholder="Enter text here...">{!! $formContents['bailment_givenname'] ?? 'Given Name/s' !!}</label>
                                                </th>

                                                <th><label id="bailment_age" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['bailment_age'] ?? 'Age' !!}</label>
                                                </th>

                                                <th><label id="bailment_dob" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['bailment_dob'] ?? 'Date of Birth' !!}</label>
                                                </th>

                                                <th><label id="bailment_driverlicence" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['bailment_driverlicence'] ?? 'Driver\'s License' !!}</label>
                                                </th>

                                                <th style="display: none;"><label id="bailment_driverlicence_expiry"
                                                                                  contenteditable="true"
                                                                                  class="editable-block"
                                                                                  data-placeholder="Enter text here...">{!! $formContents['bailment_driverlicence_expiry'] ?? 'Driver\'s License Expiry:' !!}</label>
                                                </th>

                                                <th><label id="bailment_work" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['bailment_work'] ?? 'Work' !!}</label>
                                                </th>

                                                <th><label id="bailment_mobile" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['bailment_mobile'] ?? 'Mobile' !!}</label>
                                                </th>

                                                <th><label id="bailment_email" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['bailment_email'] ?? 'Email' !!}</label>
                                                </th>

                                                <th><label id="bailment_address" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['bailment_address'] ?? 'Residential Address & Years Living There' !!}</label>
                                                </th>

                                                <th><label id="bailment_dateappointed" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['bailment_dateappointed'] ?? 'Date Appointed Director' !!}</label>
                                                </th>

                                                <th><label id="bailment_shareholder" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['bailment_shareholder'] ?? 'Shareholder' !!}</label>
                                                </th>

                                                <th><label id="bailment_ownership" contenteditable="true"
                                                           class="editable-block"
                                                           data-placeholder="Enter text here...">{!! $formContents['bailment_ownership'] ?? '% Ulti-Beneficial Ownership' !!}</label>
                                                </th>


                                            </tr>
                                            </thead>


                                        </table>
                                    </div>
                                </div>

                                <div class="row allborder">
                                    <div class="col-md-12" style="color: #000;margin-left: 23px;">

                                        <input type="checkbox"
                                               class="form-check-input required-toggle"
                                               data-field="purchaseplan_modal"
                                               id="purchaseplan_modal_required"
                                            {{ !empty($formContents['purchaseplan_modal_required']) &&  $formContents['purchaseplan_modal_required'] == 1 ? 'checked' : '' }}>

                                        <label id="purchaseplan_modal" contenteditable="true" class="editable-block"
                                               data-placeholder="Enter text here..."> {!! $formContents['purchaseplan_modal'] ?? ' Purchase Plan' !!} </label>
                                        <br>
                                        <input type="checkbox"
                                               class="form-check-input required-toggle"
                                               data-field="uppercontent_modal"
                                               id="uppercontent_modal_required"
                                            {{ !empty($formContents['uppercontent_modal_required']) &&  $formContents['uppercontent_modal_required'] == 1 ? 'checked' : '' }}>

                                        <label id="uppercontent_modal" contenteditable="true" class="editable-block"
                                                                                                                                     data-placeholder="Enter text here..."> {!! $formContents['uppercontent_modal'] ?? ' I have Read the product and service information.' !!} </label> <br>
                                        <input type="checkbox"
                                               class="form-check-input required-toggle"
                                               data-field="lowercontent_modal"
                                               id="lowercontent_modal_required"
                                            {{ !empty($formContents['lowercontent_modal_required']) &&  $formContents['lowercontent_modal_required'] == 1 ? 'checked' : '' }}>

                                        <label id="lowercontent_modal" contenteditable="true" class="editable-block"
                                                                                                                                     data-placeholder="Enter text here..."> {!! $formContents['lowercontent_modal'] ?? ' I have Read and Agreed to the terms and conditions.' !!} </label>


                                    </div>

                                </div>
                                <div class="row allborder">
                                    <div class="col-md-12" style="color: #000;margin-left: 23px;">
                                <div class="form-group" style="margin-top: 30px;">
                                    {{-- Signed --}}
                                    <label data-placeholder="Enter text here..." contenteditable="true"  class="editable-block" id="signed_count">{!! $formContents['signed_count'] ?? '1' !!}</label>

                                    &nbsp;&nbsp;
                                    <label  data-placeholder="Enter text here..." contenteditable="true" id="signed_input" class="editable-block">{!! $formContents['signed_input'] ?? 'Signed:' !!}</label>
                                    <input type="text"
                                           class="form-control"
                                           value=""
                                           style="width: 200px; display: inline-block; margin-right: 30px;" disabled />

                                    {{-- Date --}}
                                    <label data-placeholder="Enter text here..." contenteditable="true"  class="editable-block" id="date_input">{!! $formContents['date_input'] ?? 'Date:' !!}</label>
                                    <input type="text"
                                           class="form-control"
                                           value=""
                                           placeholder="__/__/20__"
                                           style="width: 150px; display: inline-block;" disabled />
                                </div>

                                <div class="form-group" style="margin-top: 20px;">
                                    {{-- Print Name --}}
                                    <label data-placeholder="Enter text here..." contenteditable="true"  class="editable-block" id="printname_input">{!! $formContents['printname_input'] ?? 'Print Name:' !!}</label>
                                    <input type="text"

                                           class="form-control"
                                           value=""
                                           style="width: 200px; display: inline-block; margin-right: 30px;" disabled />

                                    {{-- Position --}}
                                    <label data-placeholder="Enter text here..." contenteditable="true"  class="editable-block" id="position_input">{!! $formContents['position_input'] ?? 'Position:' !!}</label>

                                    <input type="text"

                                           class="form-control"
                                           value=""
                                           style="width: 200px; display: inline-block;" disabled/>



                                </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="tab-pane fade {{ $activeTab === 'pdf' ? 'show active' : '' }}" id="pdf" role="tabpanel" aria-labelledby="pdf-tab">
                            <style type="text/css">
                                @font-face {
                                    font-family: 'Gill Sans MT';
                                    src: url({{ storage_path('fonts/gill-sans-mt-bold.ttf') }}) format('truetype');
                                    font-weight: bold;
                                    font-style: normal;
                                    font-display: swap;
                                }

                                @font-face {
                                    font-family: 'Calibri';
                                    src: url({{ storage_path('fonts/CalibriRegular.ttf') }}) format('truetype');
                                    font-weight: normal;
                                    font-style: normal;
                                    font-display: swap;
                                }

                                .col-md-12.header-bar.tagline-pro1 {
                                    background-color: transparent !important;
                                }

                                .col-md-12.header-bar.tagline-pro1 p {
                                    color: #000 !important;
                                    font-size: 22px;
                                    font-family: 'Gill Sans MT';
                                    padding: 14px 0;
                                }

                                .pro-table p {
                                    padding: 5px;
                                    margin: 0px;
                                    color: #858796;
                                }
                                .prospective-page abbr { color: #858796; }

                                .pro-points-main h5 {
                                    padding: 0 !important;
                                    margin: 0;
                                    font-size: 12pt;
                                    font-family: 'Gill Sans MT';
                                }

                                .pro-points-main li {
                                    font-size: 13pt;
                                    font-family: Calibri;
                                }

                                .col-md-12.header-bar {
                                    background-color: #1a4d80 !important;
                                    color: white;
                                    text-align: center;
                                }

                                .col-md-12.header-bar p {
                                    color: #fff !important;
                                    font-family: 'Poppins', sans-serif;
                                    font-weight: bold;
                                    padding: 0;
                                    margin: 0px;
                                }

                                table td {
                                    padding: 0 5px !important;
                                    border: 1px solid #BDBFCE !important;
                                }

                                .pro-table td {
                                    text-align: left;
                                    border: 1px solid #BDBFCE !important;
                                }

                                .pro-table p {
                                    padding: 5px;
                                    margin: 0px;
                                }

                                .checks-point span {

                                    position: relative;
                                    top: -5px;
                                    font-size: 13px !important;
                                    color: #858796;
                                }

                                .checks-point li {

                                    text-align: left;
                                }


                                .col-md-12.tagline-pro2 {
                                    background-color: transparent !important;
                                }

                                .col-md-12.tagline-pro2 p {
                                    color: #000 !important;
                                    font-family: Calibri;
                                }

                                .col-md-12.header-bar.tagline-pro2 {
                                    margin: 15px 0;
                                }

                                .declaration-main p {
                                    font-size: 15px;
                                }

                                .declaration-main li {
                                    margin: 8px 0;
                                    font-size: 15px;
                                }

                                .declaration-main {
                                    padding: 0px 15px;
                                }

                                .pro-table th {
                                    border: 1px solid #BDBFCE !important;
                                }

                                .pro-table th p {
                                    color: #1a4d80;
                                    text-align: left;
                                    font-size: 1rem !important;
                                }

                                .pro1 p {
                                    color: #1a4d80 !important;
                                }

                                .top-logo {
                                    text-align: center;
                                }

                                .top-img {
                                    text-align: center;
                                }

                                .prospective-top {
                                    text-align: center;
                                }

                                .prospective-top h1 {
                                    font-size: 30pt;
                                    font-style: normal;
                                    font-family: 'Gill Sans MT';
                                    line-height: 1.1em;
                                }

                                .top-header span, .top-header p {
                                    line-height: 1em;
                                    font-size: 15px;
                                    margin: 0px;
                                    display: block;
                                }

                                .top-img img {
                                    width: 100%;
                                    max-width: 1000px;
                                    margin-bottom: 50px;
                                }

                                /***.prospective-page span {
                                color: #858796 !important;
                              }*/
                                /*****************DOUBLE CSS***********************/

                                .top-header td {
                                    text-align: left;
                                    font-size: 12px;
                                    padding: 10px;
                                }
                                table th{

                                    color:#858796;
                                }
                                #location_table input {
                                    width: auto !important;
                                    position: relative;
                                    margin: 0 !important;
                                }

                                #staffing_table input {
                                    width: auto !important;
                                    margin: 0 !important;
                                    position: relative !important;
                                }
                            </style>

                            <form method="POST" action="{{ route('admin.form_texts.update') }}" enctype="multipart/form-data">
                                @csrf


                                <div class="form-group mt-4">
                                    <label><strong>PDF ADDRESS</strong></label>
                                    <textarea name="pdf_address" class="form-control summernote" rows="4">{!! $formContents['pdf_address'] ?? '<span>Wake APAC Pty Ltd</span>
                <span>70 Meroo Road</span>
                <span>Bomaderry, NSW 2541</span>
                <span>1 800 950 736</span>' !!}</textarea>
                                </div>


                                <div class="form-group mt-3">
                                    <label for="pdf_image"><strong>Upload PDF Image</strong></label>
                                    <input type="file" name="pdf_image" id="pdf_image" class="form-control-file">

                                    @if (!empty($formContents['pdf_image']))
                                        <div class="mt-2">
                                            <img src="{{ @$pdfimageurl }}" alt="Logo" height="80">
                                        </div>
                                    @endif
                                </div>


                                <div class="form-group mt-4">
                                    <label><strong>PDF Heading</strong></label>
                                    <textarea name="pdf_heading" class="form-control summernote" rows="4">{!! $formContents['pdf_heading'] ?? '<h1>
            APPLICATION FOR <br>
            DEALERSHIP & FLOORPLAN <br>
            FINANCE
        </h1>' !!}</textarea>
                                </div>


                                <div class="form-group mt-4">
                                    <label><strong>PDF Header Content</strong></label>
                                    <textarea name="pdf_heading_content" class="form-control summernote" rows="4">{!! $formContents['pdf_heading_content'] ?? '<div class="col-md-12 header-bar tagline-pro1" style="text-align: left;">
        <p style="text-align: left;font-weight: bold;color: white;">
            PRODUCT LINE<br/>
        </p>

    </div>
    <span style="font-style:normal;font-weight:normal;font-size:13pt;font-family:Calibri;color:#000000">We offer a wide range of models to fill the needs of several different water sports consumers. Whether water-skiing, wake boarding, wake surfing, tubing or just socializing. We believe in delivering an exceptional experience for our consumers and their families. </span>

    <div class="col-md-12 header-bar tagline-pro1"
         style="text-align: left;">
        <p style="text-align: left;font-weight: bold;color: white;">
            PRICING<br/>
        </p>

    </div>
    <span style="font-style:normal;font-weight:normal;font-size:13pt;font-family:Calibri;color:#000000">We have products range from entry-level models to ultra-premium models and offer a wide range of price points to offer consumers.  </span>
    <div class="col-md-12 header-bar tagline-pro1"
         style="text-align: left;">
        <p style="text-align: left;font-weight: bold;color: white;">
            PRICE POINT<br/>
        </p>

    </div>
    <span style="font-style:normal;font-weight:normal;font-size:13pt;font-family:Calibri;color:#000000">Attractive and reasonable. You will not find another brand that offers more boat for less money. Price points range from entry level to luxury upper end. Dealers benefit from having a wide range of price points to offer consumers.</span>

    <div class="col-md-12 header-bar tagline-pro1"
         style="text-align: left;">
        <p style="text-align: left;font-weight: bold;color: white;">
            QUALITY<br/>
        </p>

    </div>
    <span style="font-style:normal;font-weight:normal;font-size:13pt;font-family:Calibri;color:#000000">All our products are manufactured in a LEAN manufacturing facility dedicated to quality, safety and environmental awareness. Our production processes and quality control has earned us the NMMA CSI award: Celebrating exceptional customer satisfaction in the Marine Industry.</span>

    <div class="col-md-12 header-bar tagline-pro1"
         style="text-align: left;">
        <p style="text-align: left;font-weight: bold;color: white;">
            CUSTOMER SERVICE & TECHNICAL SUPPORT <br/>
        </p>

    </div>
    <span style="font-style:normal;font-weight:normal;font-size:13pt;font-family:Calibri;color:#000000">We maintain a dedicated team of professionals to respond to customer and technical inquiries from all our dealers and consumers.</span>

    <div class="col-md-12 header-bar tagline-pro1"
         style="text-align: left;">
        <p style="text-align: left;font-weight: bold;color: white;">
            SALES & SERVICE DEVELOPMENT <br/>
        </p>

    </div>
    <span style="font-style:normal;font-weight:normal;font-size:13pt;font-family:Calibri;color:#000000">To help our dealers succeed, a number of professional development training programs are available for your sales and service staff through our University Sales and Service School. Training is also available through Indmar training classes. Topics include product information, parts and technical training, financial and business management, marketing, sales and more.  </span>

    <div class="pro-points-main">
        <div class="col-md-12 header-bar tagline-pro1 tagline-points" style="text-align: left;">
            <p style="text-align: left;font-weight: bold;color: white;">
                MARKETING PLAN <br/>
            </p>

        </div>

        <h5>Industry Leading Shopping Experience</h5>
        <ul>
            <li>Innovative Website and Build and Quote System</li>
            <li>Professionally Designed Brochures Inspiring Photo and Video Content</li>
        </ul>

        <h5> Lead Generation Program </h5>
        <ul>
            <li>Customer Inquiries Delivered Directly To Dealers</li>
            <li>Annual Lead Generation Campaign</li>
        </ul>

        <h5> Advertising and Public Relations </h5>
        <ul>
            <li>Targeted Annual Advertising Campaign</li>
            <li>Strategic Press Releases and Editorial</li>
            <li>Social Media Channels on Facebook, Twitter, Youtube and Instagram</li>
        </ul>

        <h5> Events and Partnerships </h5>
        <ul>
            <li>Partnerships With Several Industry Associations</li>
            <li>Moomba Boats Pro Wakeboard and Wake Surf Team</li>
        </ul>


        <h5> Marketing Tools and Training </h5>
        <ul>
            <li>Twice Annual POP Kits</li>
            <li>Dealer Website Filled with Marketing Tools, Education & Resources</li>
            <li>Sales and Marketing Training Tools and Events</li>
        </ul>


    </div>' !!}  </textarea>
                                </div>


                                <div class="form-group mt-4">
                                    <label><strong>PDF Declaration</strong></label>
                                    <textarea name="pdf_declaration" class="form-control summernote" rows="4">{!! $formContents['pdf_declaration'] ?? '<h4>DECLARATION</h4>
            <p>To comply with Australia’s Anti-Money Laundering and Counter-Terrorism Financing (AML/CTF) legislation,
                Mitchcap and we will collect certain information from prospective borrowers and their beneficial owners
                supported by CERTIFIED COPIES of relevant identification documents for all borrowers and their
                beneficial owners. </p>
            <p>You must complete this form for AML identification purposes and: </p>
            <ol>
                <li>Mitchcap & our employee may sight the original identification documents, certify then and scan or
                    photocopy, alternatively;
                </li>
                <li>Send the required CERTIFIED copies of the ORIGINALS (not scanned or faxed) with each page certified
                    to us. This means the certifier must see the original documents. The certified documents must be
                    sent in PDF format. Certified documents are required for the Trust, the Applicant AND the
                    individuals.
                </li>

            </ol>
            <p>To support this due diligence form, certified copies of identification documents must be provided. In
                order for the documents to meet the certification requirement, a copy must be clearly certified as being
                a true copy of the original. Each certified document must show clearly, the words “certified true copy
                of the original”, be signed by the certifying officer and have the name, address and details of the
                certifying officer. </p>
            <p>Persons who may certify documents include Justices of the Peace, lawyers, accountants, bank managers,
                police, ministers of religion, pharmacists, legally qualified medical practitioners, Australia Post
                permanent employees with more than 2 years continuous employment in a Post Office and officers or
                authorizednbsp;Representatives of an AFS licensee or Australian Credit Licensee with more than 2 years
                continuous service with more than one licensee. </p>
            <p>In some circumstances, additional identification and verification checks may be required. </p>
            <h4>BUSINESS LOAN DECLARATION AND CONSENTS TO: Mitchca</h4>
            <p>The applicant declares that the National Credit Code will not apply to any credit bailment facility that
                may be arranged by Mitchcap Pty Ltd. & us. </p>
            <p>The directors named below, together with the guarantors named, have each read this document, completed
                the required sections,authorize the required anti-money laundering and terrorist financing
                identification and verification processes to be completed and agree to the Privacy Agreement as set out
                in this document. A full copy of our Privacy Policy is available at <a
                    href="https://www.mitchcap.com.au">www.mitchcap.com.au</a></p>

            <h4>DECLARATION, CONSENTS AND ACKNOWLEDGEMENT</h4>
            <p>To: Mitchcap Pty Ltd. & us. </p>
            <p>By completing and submitting this Application Form together with the declarations and consents it
                contains, we agree that: </p>
            <ul>
                <li>We have this Application Form and wish to apply for a bailment facility/Distribution Program with
                    Mitchca
                </li>
                <li>All the details in this Application Form are true and correct;</li>
                <li>If requested, We will undertake to provide additional information and assistance to comply with all
                    reasonable requests to facilitate the compliance with the AML/CTF, FATCA, CRS or any equivalent laws
                    in any overseas jurisdiction;
                </li>
                <li>We have provided original or certified copies of appropriate identification documents in accordance
                    with AML/CTF Requirements. Copies of the appropriate identification document(s) have been attached
                    to this Application Form;
                </li>
            </ul>

            <p>Mitchcap may collect, store, use and disclose our personal information in accordance with the Privacy Act
                1988 (Cth) and Trustee’s privacy policy.
                Further, by completing and submitting this Application form We acknowledge and agree: </p>
            <ul>
                <li>We are not an employee, contractor, partner or agent of Mitchcap;</li>
                <li>We are unable to bind Mitchcap in any way or influence any decision of Mitchcap to provide a
                    bailment facility/Distribution Program to you;
                </li>
                <li>Mitchcap or we may accept or reject the application in whole or in part, and has absolute discretion
                    to enter into a bailment facility as it thinks fit; and
                </li>
                <li>We have received the Privacy Act collection statement printed above and consent to our personal
                    information being uses and disclosed in accordance with the Privacy Policy; and We may be asked to
                    provide any information or records for the purposes of compliance with its obligations under the AML
                    and We agree to comply with any request.
                </li>
            </ul>

            <h4>MITCHCAP PTY LTD PRIVACY POLICY – ACKNOWLEDGMENT AND CONSENT</h4>
            <p>This acknowledgment and consent relates to the Privacy Policy of Mitchcap Pty Ltd (ACN 630 819 760), us
                and our related entities. </p>
            <p>By submitting this application, I acknowledge that; I have been provided with a printed copy/email or
                alink to the Privacy Policy, and given the opportunity to read and understand it. I consent to my
                information being collected, held and used as permitted in the Privacy Policy. If I am providing
                personal information of any other persons, I affirm that I have their consent to do so, on the same
                terms.</p>

            <h4>OUR DEALERSHIP ACKNOWLEDGEMENT </h4>
            <p>By submitting this application, It’s acknowledged and agreed that we have the absolute right and
                discretion to appoint as a dealer such person/s as it considers being appropriate. </p>' !!} </textarea>
                                </div>

                                <div class="form-group mt-4">
                                    <label><strong>Product and Service Information</strong></label>
                                    <textarea name="product_service_information" class="form-control summernote" rows="4">{!! $formContents['product_service_information'] ?? '  <p><span style="font-family:Calibri;">PRODUCT LINE</span></p>
                            <p><span style="font-family:Calibri;">We offer a wide range of models to fill the needs of several different water sports consumers. Whether water-skiing, wake boarding, wake surfing, tubing or just socializing. We believe in delivering an exceptional experience for our consumers and their families.&nbsp;</span></p>

                            <p><span style="font-family:Calibri;">PRICING&nbsp;</span></p>
                            <p><span style="font-family:Calibri;">We have&nbsp;products range from entry-level models to ultra-premium models and offer a wide range of price points to offer consumers.&nbsp;</span></p>

                            <p><span style="font-family:Calibri;">PRICE POINT&nbsp;</span></p>
                            <p><span style="font-family:Calibri;">Attractive and reasonable. You will not find another brand that offers more boat for less money. Price points range from entry level to luxury upper end. Dealers benefit from having a wide range of price points to offer consumers.<br>QUALITY&nbsp;<br>All our&nbsp;products&nbsp;are manufactured in a LEAN manufacturing facility dedicated to quality, safety and environmental awareness. Our production processes and quality control has earned us the NMMA CSI award: Celebrating exceptional customer satisfaction in the Marine Industry.<br>CUSTOMER SERVICE &amp; TECHNICAL SUPPORT&nbsp;</span></p>
                            <p><span style="font-family:Calibri;">We&nbsp;maintain a dedicated team of professionals to respond to customer and technical&nbsp;inquiries&nbsp;from&nbsp;all our&nbsp;dealers and consumers.</span></p>

                            <p><span style="font-family:Calibri;">SALES &amp; SERVICE DEVELOPMENT&nbsp;</span></p>
                            <p><span style="font-family:Calibri;">To help our dealers succeed, a number of professional development training programs are available for your sales and service staff through&nbsp;our&nbsp;University Sales and Service School. Training is also available through Indmar training classes. Topics include product information, parts and technical training, financial and business management, marketing, sales and more. &nbsp;</span></p>

                            <p><span style="font-family:Calibri;">MARKETING PLAN</span></p>
                            <p><span style="font-family:Calibri;">Industry Leading Shopping Experience</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Innovative Website and Build and Quote System</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Professionally Designed Brochures &nbsp;Inspiring Photo and Video Content</span></p>
                            <p><span style="font-family:Calibri;">&nbsp;</span></p
                            <p><span style="font-family:Calibri;">Lead Generation Program&nbsp;<br>Customer Inquiries Delivered Directly To Dealers</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Annual Lead Generation Campaign</span></p>

                            <p><span style="font-family:Calibri;">Advertising and Public Relations&nbsp;</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Targeted Annual Advertising Campaign</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Strategic Press Releases and Editorial</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Social Media Channels on Facebook, Twitter, Youtube and Instagram</span></p>

                            <p><span style="font-family:Calibri;">Events and Partnerships&nbsp;</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Targeted Annual Advertising Campaign</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Strategic Press Releases and Editorial</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Social Media Channels on Facebook, Twitter, Youtube and Instagram</span></p>

                            <p><span style="font-family:Calibri;">Marketing Tools and Training&nbsp;</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Twice Annual POP Kits</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Dealer Website Filled with Marketing Tools, Education &amp; Resources</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Sales and Marketing Training Tools and Events</span></p>' !!} </textarea>
                                </div>


                                <div class="form-group mt-4">
                                    <label><strong>Terms and Conditions</strong></label>
                                    <textarea name="term_condition" class="form-control summernote" rows="4">{!! $formContents['term_condition'] ?? '   <p><span style="font-family:Calibri;">DECLARATION&nbsp;</span></p>
                            <p><span style="font-family:Calibri;">To comply with Australia&rsquo;s Anti-Money Laundering and Counter-Terrorism Financing (AML/CTF) legislation, Mitchcap and&nbsp;we will collect certain information from prospective borrowers and their beneficial owners supported by CERTIFIED COPIES of relevant identification documents for all borrowers and their beneficial owners. &nbsp;</span></p>

                            <p><span style="font-family:Calibri;">You must complete this form for AML identification purposes and:&nbsp;</span></p>
                            <p><span style="font-family:Calibri;">1. Mitchcap &amp;&nbsp;our&nbsp;employee may sight the original identification documents, certify then and scan or photocopy, alternatively;</span></p>
                            <p><span style="font-family:Calibri;">2.</span><span style="font-family:Calibri;">&nbsp;</span><span style="font-family:Calibri;">Send the required CERTIFIED copies of the ORIGINALS (not scanned or faxed) with each page certified to us. This means the certifier must see the original documents. The certified documents must be sent in PDF format. Certified documents are required for the Trust, the Applicant AND the individuals.</span></p>

                            <p><span style="font-family:Calibri;">To support this due diligence form, certified copies of identification documents must be provided. In order for the documents to meet the certification requirement, a copy must be clearly certified as being a true copy of the original. Each certified document must show clearly, the words &ldquo;certified true copy of the original&rdquo;, be signed by the certifying officer and have the name, address and details of the certifying officer. &nbsp;</span></p>

                            <p><span style="font-family:Calibri;">Persons who may certify documents include Justices of the Peace, lawyers, accountants, bank managers, police, ministers of religion, pharmacists, legally qualified medical practitioners, Australia Post permanent employees with more than 2 years continuous employment in a Post Office and officers or&nbsp;authorizednbsp;Representatives of an AFS licensee or Australian Credit Licensee with more than 2 years continuous service with more than one licensee. &nbsp;</span></p>

                            <p><span style="font-family:Calibri;">In some circumstances, additional identification and verification checks may be required.&nbsp;</span></p>

                            <p><span style="font-family:Calibri;">BUSINESS LOAN DECLARATION AND CONSENTS TO: Mitchcap Pty Ltd. &amp;&nbsp;us.&nbsp;</span></p>

                            <p><span style="font-family:Calibri;">The applicant declares that the National Credit Code will not apply to any credit bailment facility that may be arranged by Mitchcap Pty Ltd. &amp;&nbsp;us. &nbsp;&nbsp;</span></p>
                            <p><span style="font-family:Calibri;">The directors named below, together with the guarantors named, have each read this document, completed the required sections,authorize&nbsp;the required anti-money laundering and terrorist financing identification and verification processes to be completed and agree to the Privacy Agreement as set out in this document. A full copy of our Privacy Policy is available at&nbsp;</span><a href="http://www.mitchcap.com.au"><u><span style="font-family:Calibri;color:rgb(0,0,255);text-decoration:underline;">www.mitchcap.com.au</span></u></a></p>

                            <p><span style="font-family:Calibri;">DECLARATION, CONSENTS AND ACKNOWLEDGEMENT &nbsp;</span></p>
                            <p><span style="font-family:Calibri;">To: Mitchcap Pty Ltd. &amp;&nbsp;us.&nbsp;</span></p>

                            <p><span style="font-family:Calibri;">By completing and submitting this Application Form together with the declarations and consents it contains, we agree that:</span></p>

                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">&nbsp;</span><span style="font-family:Calibri;">We have this Application Form and wish to apply for a bailment facility/Distribution Program with Mitchcap.</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">&nbsp;</span><span style="font-family:Calibri;">All the details in this Application Form are true and correct;</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">&nbsp;</span><span style="font-family:Calibri;">If requested, We will undertake to provide additional information and assistance to comply with all reasonable requests to facilitate the compliance with the AML/CTF, FATCA, CRS or any equivalent laws in any overseas jurisdiction;</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">&nbsp;</span><span style="font-family:Calibri;">We have provided original or certified copies of appropriate identification documents in accordance with AML/CTF Requirements. Copies of the appropriate identification document(s) have been attached to this Application Form;</span></p>

                            <p><span style="font-family:Calibri;">Mitchcap may collect, store, use and disclose our personal information in accordance with the Privacy Act 1988 (Cth) and Trustee&rsquo;s privacy policy.<br>Further, by completing and submitting this Application form We acknowledge and agree: &nbsp;</span></p>

                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">&nbsp;We are not an employee, contractor, partner or agent of Mitchcap;</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">&nbsp;We&nbsp;are unable to bind Mitchcap in any way or influence any decision of Mitchcap to provide a bailment facility/Distribution Program to you;</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Mitchcap or&nbsp;we&nbsp;may accept or reject the application in whole or in part, and has absolute discretion to enter into a bailment facility as it thinks fit; and</span></p>
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">We have received the Privacy Act collection statement printed above and consent to our personal information being uses and disclosed in accordance with the Privacy Policy; and We may be asked to provide any information or records for the purposes of compliance with its obligations under the AML and We agree to comply with any request.</span></p>

                            <p><span style="font-family:Calibri;">MITCHCAP PTY LTD PRIVACY POLICY &ndash; ACKNOWLEDGMENT AND CONSENT&nbsp;</span></p>
                            <p><span style="font-family:Calibri;">This acknowledgment and consent relates to the Privacy Policy of Mitchcap Pty Ltd (ACN 630 819 760),&nbsp;us and our related entities. &nbsp;</span></p>
                            <p><span style="font-family:Calibri;"><br></span><span style="font-family:Calibri;">By&nbsp;submitting this application, I acknowledge that; I have been provided with a printed copy/email&nbsp;or alink to the Privacy Policy, and given the opportunity to read and understand it. I consent to my information being collected, held and used as permitted in the Privacy Policy. If I am providing personal information of any other persons, I affirm that I have their consent to do so, on the same terms. &nbsp;</span></p>
                            <p><span style="font-family:Calibri;"><br></span><span style="font-family:Calibri;">OUR&nbsp;DEALERSHIP ACKNOWLEDGEMENT&nbsp;<br>By&nbsp;submitting this application, It&rsquo;s acknowledged and agreed that&nbsp;we have&nbsp;the absolute right and discretion to appoint as a dealer such person/s as it considers being appropriate.&nbsp;</span></p>' !!} </textarea>
                                </div>
                                <input type="hidden" id="formname" name="formname" value="{{$formName}}">
                                <button type="submit" class="btn btn-success mt-3">Save Changes</button>
                            </form>

                        </div>


                        <div class="tab-pane fade {{ $activeTab === 'brand' ? 'show active' : '' }}" id="brand" role="tabpanel" aria-labelledby="brand-tab">

                            <form id="assignProductForm">
                                @csrf
                                <input type="hidden" name="form_name" value="{{ $formName }}">

                                @foreach($boat_modules as $module)
                                    @php
                                        $isChecked = isset($assignedProducts[$module->id]);
                                        $assignedValue = $assignedProducts[$module->id] ?? '';
                                    @endphp
                                    <div class="form-group">
                                        <label id="productcheckbox" class="{{ $isChecked ? 'required' : '' }}">
                                            <input type="checkbox"
                                                   name="products[{{ $module->id }}][selected]"
                                                   class="product-checkbox"
                                                   value="1"
                                                {{ $isChecked ? 'checked' : '' }}>
                                            {{ $module->name }}
                                        </label>
                                        <input type="number"
                                               name="products[{{ $module->id }}][value]"
                                               class="form-control product-value"
                                               placeholder="Enter value"
                                               value="{{ $assignedValue }}"
                                            {{ $isChecked ? '' : 'disabled' }}
                                            {{ $isChecked ? 'required' : '' }}>
                                    </div>
                                @endforeach


                                <button type="submit" class="btn btn-primary">Assign Products</button>
                            </form>


                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
    </div>

    <style type="text/css">

        [contenteditable="true"]:empty:before {
            content: attr(data-placeholder);
            color: #aaa;
        }
    </style>

    @push('scripts')
        <!-- HEAD section -->
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">

        <!-- At the end of BODY (before </body>) -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Must come first -->
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

        <script>


            document.querySelectorAll('.required-toggle').forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    const field = this.dataset.field;
                    const isRequired = this.checked ? 1 : 0;

                    // Dynamically toggle 'required' attribute on input
                    const input = document.getElementById(field);
                    const label = document.getElementById(field)?.closest('label');
                    if (input) {
                        if (isRequired) {
                            input.setAttribute('required', 'required');
                            label?.classList.add('required');
                        } else {
                            input.removeAttribute('required');
                            label?.classList.remove('required');
                        }
                    }

                    // Save via AJAX
                    fetch("{{ route('form-builder.required.save') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            key: field + '_required',
                            content: isRequired,
                            form_name: "{{ $formName }}"
                        })
                    })
                        .then(response => response.json())
                        .then(data => {
                            console.log('Saved required flag:', data);
                        })
                        .catch(error => {
                            console.error('Error saving required flag:', error);
                        });
                });
            });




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
                                form_name:"{{$formName}}",
                                key: key,
                                content: currentContent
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




            $(document).ready(function() {
                $('.summernote').summernote({
                    height: 300,
                    codeviewFilter: false,      // Allow all HTML
                    codeviewIframeFilter: false,
                    disableDragAndDrop: false,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['fontname', ['fontname']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['codeview']]
                    ]
                });



                $(document).on('change', '.product-checkbox', function () {
                    let input = $(this).closest('.form-group').find('.product-value');
                    input.prop('disabled', !$(this).is(':checked'));

                    const label = $(this).closest('label');

                    if ($(this).is(':checked')) {
                        input.attr('required', 'required');
                        label.addClass('required');
                    } else {
                        input.removeAttr('required');
                        label.removeClass('required');
                    }
                });


                $('#assignProductForm').on('submit', function (e) {
                    e.preventDefault();

                    let isValid = true;

                    $('.product-checkbox').each(function () {
                        let checkbox = $(this);
                        let input = checkbox.closest('.form-group').find('.product-value');
                        let inputValue = $.trim(input.val());

                        if (checkbox.is(':checked')) {
                            if (inputValue === '' || isNaN(inputValue) || Number(inputValue) <= 0) {
                                input.addClass('is-invalid');
                                isValid = false;
                            } else {
                                input.removeClass('is-invalid');
                            }
                        } else {
                            input.removeClass('is-invalid');
                        }
                    });

                    if (!isValid) {
                        alert('Please enter a valid number for each selected product.');
                        return;
                    }

                    // Proceed with AJAX
                    $.ajax({
                        url: '/forms/assign-products',
                        method: 'POST',
                        data: $(this).serialize(),
                        success: function (res) {
                            alert('Products assigned successfully!');
                        },
                        error: function (err) {
                            alert('Error assigning products');
                            console.error(err.responseText);
                        }
                    });
                });

                $(document).on('input', '.product-value', function () {
                    this.value = this.value.replace(/[^0-9]/g, '');
                });


            });
        </script>

    @endpush

@endsection
