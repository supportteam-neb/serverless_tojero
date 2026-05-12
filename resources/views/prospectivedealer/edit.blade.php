@extends('layouts.app')
@section('title', 'Edit Form')
@section('content')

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


    </style>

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
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                               aria-controls="home" aria-selected="true">
                                Edit Application
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="schedule-tab" data-toggle="tab" href="#schedule" role="tab"
                               aria-controls="schedule" aria-selected="false">Notes</a>
                        </li>

                    </ul>
                </div>
                <div class="card-body">


                    <div class="tab-content" id="myTabContent">
                        @if ($prospectivedealer->status == "Drafted" || $prospectivedealer->status == "Info Required")
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">

                                {!! Form::model($prospectivedealer, ['route' => ['prospectivedealer.update', $prospectivedealer->id], 'method' => 'post','id' => 'prospective_dealer']) !!}

                                <!--                            <form enctype="multipart/form-data" class="form-post" method="post" name=""
                                  action="{{ route('prospectivedealer.update',$prospectivedealer->id) }}" id="formprospective">-->
                                {{ method_field('PUT') }}
                                @csrf

                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: center;background-color:#858796;color: white;">
                                        @if (!isset($formContents['header_dealer_principal_show_required']) || $formContents['header_dealer_principal_show_required'] == 1)
                                            <p style="text-align: center;font-weight: bold;color: black;">{!! $formContents['header_dealer_principal'] ?? 'DEALER PRINCIPAL - AGENT REPRESENTATIVE' !!}
                                                <br/>
                                            </p>
                                        @endif

                                    </div>

                                    <div class="col-md-12">
                                        @if (!isset($formContents['company_content_show_required']) || $formContents['company_content_show_required'] == 1)
                                            <p style="text-align: justify;">
                                                <abbr>{!! $formContents['company_content'] ?? 'A Company requires an individual to act on its behalf for the purposes of the proposed bailment. This person may be a director, company secretary or other officer of the Company. This individual will be subject to AML identification and certification requirements unless the individual is a director of the company and so already subject to the AML requirements. Nomination of the individual as the Primary Contact Person will be evidence of the Borrower’s authorisation to act on behalf of the Company' !!}</abbr>
                                            </p>
                                            <br/>
                                        @endif

                                        <div class="row">
                                            @if (!isset($formContents['primary_contact_person_name_label_show_required']) || $formContents['primary_contact_person_name_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label
                                                        class="{{ !empty($formContents['primary_contact_person_name_required']) &&  $formContents['primary_contact_person_name_required'] == 1 ? 'required' : '' }}"><b>{!! $formContents['primary_contact_person_name_label'] ?? 'Primary Contact Person Name:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{@$prospectivedealer->primary_contact_person_name}}"
                                                               id="primary_contact_person_name"
                                                               name="primary_contact_person_name" {{ !empty($formContents['primary_contact_person_name_required']) &&  $formContents['primary_contact_person_name_required'] == 1 ? 'required' : '' }}>
                                                    </div>
                                                </div>
                                            @endif

                                            @if (!isset($formContents['primary_phone_label_show_required']) || $formContents['primary_phone_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label
                                                        class="{{ !empty($formContents['primary_phone_label_required']) &&  $formContents['primary_phone_label_required'] == 1 ? 'required' : '' }}"><b>{!! $formContents['primary_phone_label'] ?? 'Phone:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_phone}}"
                                                               id="primary_phone"
                                                               name="primary_phone" {{ !empty($formContents['primary_phone_label_required']) &&  $formContents['primary_phone_label_required'] == 1 ? 'required' : '' }}>
                                                    </div>
                                                </div>
                                            @endif

                                            @if (!isset($formContents['primary_fax_label_show_required']) || $formContents['primary_fax_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label
                                                        class="{{ !empty($formContents['primary_fax_label_required']) &&  $formContents['primary_fax_label_required'] == 1 ? 'required' : '' }}">
                                                        <b>{!! $formContents['primary_fax_label'] ?? 'Fax:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_fax}}"
                                                               id="primary_fax"
                                                               name="primary_fax" {{ !empty($formContents['primary_fax_label_required']) &&  $formContents['primary_fax_label_required'] == 1 ? 'required' : '' }} >
                                                    </div>
                                                </div>
                                            @endif
                                            @if (!isset($formContents['primary_email_label_show_required']) || $formContents['primary_email_label_show_required'] == 1)

                                                <div class="col-md-2">
                                                    <label
                                                        class="{{ !empty($formContents['primary_email_label_required']) &&  $formContents['primary_email_label_required'] == 1 ? 'required' : '' }}"><b>{!! $formContents['primary_email_label'] ?? 'Email:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="email" class="form-control"
                                                               value="{{$prospectivedealer->primary_email}}"
                                                               id="primary_email"
                                                               name="primary_email" {{ !empty($formContents['primary_email_label_required']) &&  $formContents['primary_email_label_required'] == 1 ? 'required' : '' }}>
                                                    </div>
                                                </div>
                                            @endif
                                            @if (!isset($formContents['primary_address_label_show_required']) || $formContents['primary_address_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label
                                                        class="{{ !empty($formContents['primary_address_label_required']) &&  $formContents['primary_address_label_required'] == 1 ? 'required' : '' }}">
                                                        <b>{!! $formContents['primary_address_label'] ?? 'Address:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_address}}"
                                                               id="primary_address"
                                                               name="primary_address" {{ !empty($formContents['primary_address_label_required']) &&  $formContents['primary_address_label_required'] == 1 ? 'required' : '' }}>
                                                    </div>
                                                </div>
                                            @endif
                                            @if (!isset($formContents['primary_city_label_show_required']) || $formContents['primary_city_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label
                                                        class="{{ !empty($formContents['primary_city_label_required']) &&  $formContents['primary_city_label_required'] == 1 ? 'required' : '' }}"><b>{!! $formContents['primary_city_label'] ?? 'City:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_city}}"
                                                               id="primary_city"
                                                               name="primary_city" {{ !empty($formContents['primary_city_label_required']) &&  $formContents['primary_city_label_required'] == 1 ? 'required' : '' }}>
                                                    </div>
                                                </div>
                                            @endif

                                        </div>
                                        <div class="row">
                                            @if (!isset($formContents['primary_state_label_show_required']) || $formContents['primary_state_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label
                                                        class="{{ !empty($formContents['primary_state_label_required']) &&  $formContents['primary_state_label_required'] == 1 ? 'required' : '' }}">
                                                        <b>{!! $formContents['primary_state_label'] ?? 'State:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_state}}"
                                                               id="primary_state"
                                                               name="primary_state" {{ !empty($formContents['primary_state_label_required']) &&  $formContents['primary_state_label_required'] == 1 ? 'required' : '' }}>
                                                    </div>
                                                </div>
                                            @endif
                                            @if (!isset($formContents['primary_country_label_show_required']) || $formContents['primary_country_label_show_required'] == 1)

                                                <div class="col-md-2">
                                                    <label
                                                        class="{{ !empty($formContents['primary_country_label_required']) &&  $formContents['primary_country_label_required'] == 1 ? 'required' : '' }}">
                                                        <b>{!! $formContents['primary_country_label'] ?? 'Country:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_country}}"
                                                               id="primary_country"
                                                               name="primary_country" {{ !empty($formContents['primary_country_label_required']) &&  $formContents['primary_country_label_required'] == 1 ? 'required' : '' }}>
                                                    </div>
                                                </div>
                                            @endif
                                            @if (!isset($formContents['primary_zip_label_show_required']) || $formContents['primary_zip_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label
                                                        class="{{ !empty($formContents['primary_zip_label_required']) &&  $formContents['primary_zip_label_required'] == 1 ? 'required' : '' }}">
                                                        <b>{!! $formContents['primary_zip_label'] ?? 'Zip:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="number" class="form-control"
                                                               value="{{$prospectivedealer->primary_zip}}"
                                                               id="primary_zip"
                                                               name="primary_zip" {{ !empty($formContents['primary_zip_label_required']) &&  $formContents['primary_zip_label_required'] == 1 ? 'required' : '' }}>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <br/>

                                @if (!isset($formContents['applicant_company_name_show_required']) || $formContents['applicant_company_name_show_required'] == 1)
                                    <div class="row allborder">

                                        <div class="col-md-12 header-bar"
                                             style="text-align: justify;background-color:#FF5100;color: white;">
                                            <p style="text-align: left;color: black;padding-top: 10px;font-weight: bold;">{!! $formContents['applicant_company_name'] ?? 'ABOUT THE APPLICANT COMPANY' !!}</p>
                                        </div>

                                        <br/>

                                        <div class="col-md-12">
                                            <div class="row">
                                                @if (!isset($formContents['company_name_show_required']) || $formContents['company_name_show_required'] == 1)
                                                    <div class="col-md-3">
                                                        <label
                                                            class="{{ !empty($formContents['company_name_required']) &&  $formContents['company_name_required'] == 1 ? 'required' : '' }}">
                                                            <b>{!! $formContents['company_name'] ?? 'Name:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->company_name}}"
                                                                   id="company_name"
                                                                   name="company_name" {{ !empty($formContents['company_name_required']) &&  $formContents['company_name_required'] == 1 ? 'required' : '' }}>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if (!isset($formContents['company_registered_office_show_required']) || $formContents['company_registered_office_show_required'] == 1)
                                                    <div class="col-md-3">
                                                        <label
                                                            class="{{ !empty($formContents['company_registered_office_required']) &&  $formContents['company_registered_office_required'] == 1 ? 'required' : '' }}">
                                                            <b>{!! $formContents['company_registered_office'] ?? 'Registered office:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->company_registered_office}}"
                                                                   id="company_registered_office"
                                                                   name="company_registered_office" {{ !empty($formContents['company_registered_office_required']) &&  $formContents['company_registered_office_required'] == 1 ? 'required' : '' }}>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if (!isset($formContents['company_business_office_show_required']) || $formContents['company_business_office_show_required'] == 1)
                                                    <div class="col-md-3">
                                                        <label
                                                            class="{{ !empty($formContents['company_business_office_required']) &&  $formContents['company_business_office_required'] == 1 ? 'required' : '' }}">
                                                            <b>{!! $formContents['company_business_office'] ?? 'Business office:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->company_business_office}}"
                                                                   id="company_business_office"
                                                                   name="company_business_office" {{ !empty($formContents['company_business_office_required']) &&  $formContents['company_business_office_required'] == 1 ? 'required' : '' }}>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if (!isset($formContents['company_date_incorporated_show_required']) || $formContents['company_date_incorporated_show_required'] == 1)

                                                    <div class="col-md-3">
                                                        <label
                                                            class="{{ !empty($formContents['company_date_incorporated_required']) &&  $formContents['company_date_incorporated_required'] == 1 ? 'required' : '' }}"><b>{!! $formContents['company_date_incorporated'] ?? 'Date incorporated:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="date" class="form-control"
                                                                   value="{{$prospectivedealer->company_date_incorporated}}"
                                                                   id="company_date_incorporated"
                                                                   name="company_date_incorporated" {{ !empty($formContents['company_date_incorporated_required']) &&  $formContents['company_date_incorporated_required'] == 1 ? 'required' : '' }}>
                                                        </div>
                                                    </div>
                                                @endif

                                            </div>


                                            <div class="row">

                                                @if (!isset($formContents['company_acn_abn_show_required']) || $formContents['company_acn_abn_show_required'] == 1)
                                                    <div class="col-md-3">
                                                        <label
                                                            class="{{ !empty($formContents['company_acn_abn_required']) &&  $formContents['company_acn_abn_required'] == 1 ? 'required' : '' }}">
                                                            <b>{!! $formContents['company_acn_abn'] ?? 'ACN/ABN:' !!}</b></label>
                                                        <div class="form-group">
                                                                <?php $acnabn = json_decode(@$prospectivedealer->company_acn_abn);
                                                                $acn = isset($acnabn[ 0 ]) ? $acnabn[ 0 ] : "";

                                                                ?>
                                                            <select id="company_acn_abn" class="form-control"
                                                                    name="company_acn_abn[]"
                                                                    required>
                                                                <option value="">Select</option>
                                                                <option value="ACN" @if($acn == "ACN") selected @endif>
                                                                    ACN
                                                                </option>
                                                                <option value="ABN" @if($acn == "ABN") selected @endif>
                                                                    ABN
                                                                </option>

                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label
                                                            class="{{ !empty($formContents['company_acn_abn_required']) &&  $formContents['company_acn_abn_required'] == 1 ? 'required' : '' }}"><b> {!! $formContents['company_acn_abn'] ?? 'ACN/ABN:' !!}</b>
                                                        </label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control companyacnabn"
                                                                   value="{{@$acnabn[1]}}"
                                                                   id="company_acn_abn" name="company_acn_abn[]"
                                                                   {{ !empty($formContents['company_acn_abn_required']) &&  $formContents['company_acn_abn_required'] == 1 ? 'required' : '' }} style="display: none;">
                                                        </div>
                                                    </div>
                                                @endif

                                                {{--<div class="col-md-12">
                                                    <label class="required"> <b>{!! $formContents['company_registered_office'] ?? 'Company Registered Office (No PO Box):' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->company_registered_office_nopobox}}"
                                                               id="company_registered_office_nopobox"
                                                               name="company_registered_office_nopobox" required>
                                                    </div>
                                                </div>--}}

                                                @if (!isset($formContents['company_city_show_required']) || $formContents['company_city_show_required'] == 1)
                                                    <div class="col-md-2">
                                                        <label
                                                            class="{{ !empty($formContents['company_city_required']) &&  $formContents['company_city_required'] == 1 ? 'required' : '' }}">
                                                            <b>{!! $formContents['company_city'] ?? 'City:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->company_city}}"
                                                                   id="company_city"
                                                                   name="company_city" {{ !empty($formContents['company_city_required']) &&  $formContents['company_city_required'] == 1 ? 'required' : '' }}>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if (!isset($formContents['company_state_show_required']) || $formContents['company_state_show_required'] == 1)

                                                    <div class="col-md-2">
                                                        <label
                                                            class="{{ !empty($formContents['company_state_required']) &&  $formContents['company_state_required'] == 1 ? 'required' : '' }}">
                                                            <b>{!! $formContents['company_state'] ?? 'State:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->company_state}}"
                                                                   id="company_state"
                                                                   name="company_state" {{ !empty($formContents['company_state_required']) &&  $formContents['company_state_required'] == 1 ? 'required' : '' }}>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if (!isset($formContents['company_postcode_show_required']) || $formContents['company_postcode_show_required'] == 1)
                                                    <div class="col-md-2">
                                                        <label
                                                            class="{{ !empty($formContents['company_postcode_required']) &&  $formContents['company_postcode_required'] == 1 ? 'required' : '' }}">
                                                            <b>{!! $formContents['company_postcode'] ?? 'Postcode:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="number" class="form-control"
                                                                   value="{{$prospectivedealer->company_postcode}}"
                                                                   id="company_postcode"
                                                                   name="company_postcode" {{ !empty($formContents['company_postcode_required']) &&  $formContents['company_postcode_required'] == 1 ? 'required' : '' }}>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if (!isset($formContents['company_phone_show_required']) || $formContents['company_phone_show_required'] == 1)
                                                    <div class="col-md-2">
                                                        <label
                                                            class="{{ !empty($formContents['company_phone_required']) &&  $formContents['company_phone_required'] == 1 ? 'required' : '' }}">
                                                            <b>{!! $formContents['company_phone'] ?? 'Phone:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="number" class="form-control"
                                                                   value="{{$prospectivedealer->company_phone}}"
                                                                   id="company_phone"
                                                                   name="company_phone" {{ !empty($formContents['company_phone_required']) &&  $formContents['company_phone_required'] == 1 ? 'required' : '' }}>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if (!isset($formContents['company_fax_show_required']) || $formContents['company_fax_show_required'] == 1)
                                                    <div class="col-md-2">
                                                        <label
                                                            class="{{ !empty($formContents['company_fax_required']) &&  $formContents['company_fax_required'] == 1 ? 'required' : '' }}">
                                                            <b>{!! $formContents['company_fax'] ?? 'Fax:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="number" class="form-control"
                                                                   value="{{$prospectivedealer->company_fax}}"
                                                                   id="company_fax"
                                                                   name="company_fax" {{ !empty($formContents['company_fax_required']) &&  $formContents['company_fax_required'] == 1 ? 'required' : '' }} >
                                                        </div>
                                                    </div>
                                                @endif
                                                @if (!isset($formContents['company_email_show_required']) || $formContents['company_email_show_required'] == 1)
                                                    <div class="col-md-2">
                                                        <label
                                                            class="{{ !empty($formContents['company_email_required']) &&  $formContents['company_email_required'] == 1 ? 'required' : '' }}">
                                                            <b>{!! $formContents['company_email'] ?? 'Email:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="email" class="form-control"
                                                                   value="{{$prospectivedealer->company_email}}"
                                                                   id="company_email"
                                                                   name="company_email" {{ !empty($formContents['company_email_required']) &&  $formContents['company_email_required'] == 1 ? 'required' : '' }}>
                                                        </div>
                                                    </div>
                                                @endif

                                            </div>
                                        </div>
                                    </div>
                                    <br/>
                                @endif
                                @if (!isset($formContents['employment_background_show_required']) || $formContents['employment_background_show_required'] == 1)
                                    <div class="row allborder">


                                        <div class="col-md-12 header-bar"
                                             style="text-align: justify;background-color:#FF5100;color: white;">
                                            <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                                {!! $formContents['employment_background'] ?? 'EMPLOYMENT BACKGROUND' !!}
                                            </p>
                                        </div>

                                        @if (!isset($formContents['employment_background_marine_show_required']) || $formContents['employment_background_marine_show_required'] == 1)
                                            <div class="col-md-12">
                                                <b>{!! $formContents['employment_background_marine'] ?? 'Have you ever owned or operated a Marine Dealership?:' !!}</b>
                                                <div class="form-group">
                                                    <input type="checkbox" id="marine_dealership"
                                                           name="marine_dealership"
                                                           value="Marine"
                                                           @if($prospectivedealer->marine_dealership == "Marine") checked @endif />
                                                    <label for="marine_dealership">Check the box if you have</label>
                                                </div>
                                            </div>
                                        @endif

                                        @if (!isset($formContents['employment_background_marine_position_show_required']) || $formContents['employment_background_marine_position_show_required'] == 1)
                                            <div class="col-md-12">
                                                <b>{!! $formContents['employment_background_marine_position'] ?? 'Have you held any management positions in a Marine Dealership' !!}</b>
                                                <div class="form-group">
                                                    <input type="checkbox" id="marine_dealership_position"
                                                           name="marine_dealership_position" value="Marineposition"
                                                           @if($prospectivedealer->marine_dealership_position == "Marineposition") checked @endif />
                                                    <label for="marine_dealership_position">Check the box if you
                                                        have</label>
                                                </div>
                                            </div>
                                        @endif

                                    </div>

                                    <br/>
                                @endif

                                @if (!isset($formContents['previous_business_show_required']) || $formContents['previous_business_show_required'] == 1)
                                    <div class="row allborder">

                                        <div class="col-md-12 header-bar">
                                            <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                                {!! $formContents['previous_business'] ?? 'PREVIOUS BUSINESS EXPERIENCE (including non‐Marine)' !!}
                                            </p>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="pbexperience">

                                                <table align='center' class="table table-on-create" width="100%"
                                                       cellspacing=2
                                                       cellpadding=5 id="data_table">
                                                    <thead class="thead-dark table-bordered">
                                                    <tr>
                                                        @if (!isset($formContents['previous_business_employer_show_required']) || $formContents['previous_business_employer_show_required'] == 1)
                                                            <th><label
                                                                    class="{{ !empty($formContents['previous_business_employer_required']) &&  $formContents['previous_business_employer_required'] == 1 ? 'required' : '' }}">{!! $formContents['previous_business_employer'] ?? 'Employer:' !!}</label>
                                                            </th>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_position_show_required']) || $formContents['previous_business_position_show_required'] == 1)
                                                            <th><label
                                                                    class="{{ !empty($formContents['previous_business_position_required']) &&  $formContents['previous_business_position_required'] == 1 ? 'required' : '' }}">{!! $formContents['previous_business_position'] ?? 'Position:' !!}</label>
                                                            </th>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_period_show_required']) || $formContents['previous_business_period_show_required'] == 1)
                                                            <th><label
                                                                    class="{{ !empty($formContents['previous_business_period_required']) &&  $formContents['previous_business_period_required'] == 1 ? 'required' : '' }}">{!! $formContents['previous_business_period'] ?? 'Period:' !!}</label>
                                                            </th>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_city_show_required']) || $formContents['previous_business_city_show_required'] == 1)
                                                            <th><label
                                                                    class="{{ !empty($formContents['previous_business_city_required']) &&  $formContents['previous_business_city_required'] == 1 ? 'required' : '' }}">{!! $formContents['previous_business_city'] ?? 'Suburb/City:' !!}</label>
                                                            </th>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_reason_show_required']) || $formContents['previous_business_reason_show_required'] == 1)
                                                            <th><label
                                                                    class="{{ !empty($formContents['previous_business_reason_required']) &&  $formContents['previous_business_reason_required'] == 1 ? 'required' : '' }}">{!! $formContents['previous_business_reason'] ?? 'Reason for change' !!}</label>
                                                            </th>
                                                        @endif
                                                        <th><label>Action</label></th>
                                                    </tr>
                                                    </thead>
                                                        <?php if (count($previousbusiness) > 0) {

                                                        $p = 1;
                                                    foreach ($previousbusiness as $previousbus) {
                                                        ?>
                                                    <tr id="row{{$p}}">
                                                        @if (!isset($formContents['previous_business_employer_show_required']) || $formContents['previous_business_employer_show_required'] == 1)
                                                            <td id="employer_row{{$p}}">
                                                                <input type="text" class="form-control"
                                                                       id="employer_row"
                                                                       name="employer_row[]"
                                                                       value="{{$previousbus['employer_row']}}"
                                                                       required="">
                                                            </td>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_position_show_required']) || $formContents['previous_business_position_show_required'] == 1)
                                                            <td id="position_row{{$p}}">
                                                                <input type="text" class="form-control"
                                                                       id="position_row"
                                                                       name="position_row[]"
                                                                       value="{{$previousbus['position_row']}}"
                                                                       required="">
                                                            </td>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_period_show_required']) || $formContents['previous_business_period_show_required'] == 1)
                                                            <td id="period_row{{$p}}">
                                                                <input type="text" class="form-control" id="period_row"
                                                                       name="period_row[]"
                                                                       value="{{$previousbus['period_row']}}"
                                                                       required="">
                                                            </td>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_city_show_required']) || $formContents['previous_business_city_show_required'] == 1)
                                                            <td id="city_row{{$p}}">
                                                                <input type="text" class="form-control" id="city_row"
                                                                       name="city_row[]"
                                                                       value="{{$previousbus['city_row']}}" required="">
                                                            </td>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_reason_show_required']) || $formContents['previous_business_reason_show_required'] == 1)
                                                            <td id="reason_row{{$p}}">
                                                                <input type="text" class="form-control" id="reason_row"
                                                                       name="reason_row[]"
                                                                       value="{{$previousbus['reason_row']}}"
                                                                       required="">
                                                            </td>
                                                        @endif
                                                        <td><i title="Delete" style="color: red;" class="fas fa-trash"
                                                               type="button"
                                                               onclick="delete_row({{$p}})"></i></td>
                                                    </tr>


                                                        <?php $p++;
                                                    }
                                                    } ?>

                                                    <tr>
                                                        @if (!isset($formContents['previous_business_employer_show_required']) || $formContents['previous_business_employer_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       id="new_employer"></td>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_position_show_required']) || $formContents['previous_business_position_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       id="new_position"></td>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_period_show_required']) || $formContents['previous_business_period_show_required'] == 1)
                                                            <td><input type="text" class="form-control" id="new_period">
                                                            </td>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_city_show_required']) || $formContents['previous_business_city_show_required'] == 1)
                                                            <td><input type="text" class="form-control" id="new_city">
                                                            </td>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_reason_show_required']) || $formContents['previous_business_reason_show_required'] == 1)
                                                            <td><input type="text" class="form-control" id="new_reason">
                                                            </td>
                                                        @endif
                                                        <td><a onclick="add_row();" type="button"
                                                               class="btn-info btn-sm"
                                                               data-item-id="0"
                                                               style="margin: 0 auto;display: block;background:#46a546"
                                                               title="Add New">Save</a>
                                                            <!--<input type="button" class="add" onclick="add_row();" value="Add New">-->
                                                        </td>
                                                    </tr>

                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <br/>
                                @endif
                                @if (!isset($formContents['business_history_show_required']) || $formContents['business_history_show_required'] == 1)

                                    <div class="row allborder">

                                        <div class="col-md-12 header-bar"
                                             style="text-align: justify;background-color:#FF5100;color: white;">
                                            <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                                {!! $formContents['business_history'] ?? 'BUSINESS HISTORY' !!}</p>
                                        </div>


                                        <div class="col-md-12">
                                            @if (!isset($formContents['business_history_interest_show_required']) || $formContents['business_history_interest_show_required'] == 1)
                                                <label for="marine_dealership_position">
                                                    <b>{!! $formContents['business_history_interest'] ?? 'Details of other Franchises held and/or Business Interests:' !!}</b></label>
                                                <div class="form-group">
                                        <textarea style="white-space: pre-line;" class="form-control"
                                                  id="business_interest"
                                                  name="business_interest"><?php echo str_replace("<br />", "\n",
                                                @$prospectivedealer->business_interest); ?></textarea>

                                                </div>
                                            @endif

                                            @if (!isset($formContents['performance_show_required']) || $formContents['performance_show_required'] == 1)
                                                <div class="pbexperience">

                                                    <table align='center' class="table table-on-create" width="100%"
                                                           id="performance_table">


                                                        <thead class="thead-dark table-bordered">
                                                        <br/>
                                                        <tr>
                                                            <b collspan="10"
                                                               border="0">{!! $formContents['performance'] ?? 'Performance other brands' !!}</b>

                                                        </tr>
                                                        <tr>
                                                            @if (!isset($formContents['performance_year_show_required']) || $formContents['performance_year_show_required'] == 1)
                                                                <th class="{{ !empty($formContents['performance_year_required']) &&  $formContents['performance_year_required'] == 1 ? 'required' : '' }}">{!! $formContents['performance_year'] ?? 'Year' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_franchise_show_required']) || $formContents['performance_franchise_show_required'] == 1)
                                                                <th class="{{ !empty($formContents['performance_franchise_required']) &&  $formContents['performance_franchise_required'] == 1 ? 'required' : '' }}">{!! $formContents['performance_franchise'] ?? 'Franchise' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_new_units_show_required']) || $formContents['performance_new_units_show_required'] == 1)
                                                                <th class="{{ !empty($formContents['performance_new_units_required']) &&  $formContents['performance_new_units_required'] == 1 ? 'required' : '' }}">{!! $formContents['performance_new_units'] ?? 'New (units)' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_market_show_required']) || $formContents['performance_market_show_required'] == 1)
                                                                <th class="{{ !empty($formContents['performance_market_required']) &&  $formContents['performance_market_required'] == 1 ? 'required' : '' }}">{!! $formContents['performance_market'] ?? 'Market (% share)' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_used_units_show_required']) || $formContents['performance_used_units_show_required'] == 1)
                                                                <th class="{{ !empty($formContents['performance_used_units_required']) &&  $formContents['performance_used_units_required'] == 1 ? 'required' : '' }}">{!! $formContents['primary_state_label'] ?? 'Used (units)' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_parts_show_required']) || $formContents['performance_parts_show_required'] == 1)
                                                                <th class="{{ !empty($formContents['performance_parts_required']) &&  $formContents['performance_parts_required'] == 1 ? 'required' : '' }}">{!! $formContents['performance_parts'] ?? 'Parts' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_service_show_required']) || $formContents['performance_service_show_required'] == 1)
                                                                <th class="{{ !empty($formContents['performance_service_required']) &&  $formContents['performance_service_required'] == 1 ? 'required' : '' }}">{!! $formContents['performance_service'] ?? 'Service' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_profit_loss_show_required']) || $formContents['performance_profit_loss_show_required'] == 1)
                                                                <th class="{{ !empty($formContents['performance_profit_loss_required']) &&  $formContents['performance_profit_loss_required'] == 1 ? 'required' : '' }}">{!! $formContents['performance_profit_loss'] ?? 'Profit/Loss' !!}</th>
                                                            @endif
                                                            <th>Action</th>

                                                        </tr>
                                                        </thead>
                                                            <?php if (count($businesshistory) > 0) {

                                                            $b = 1;
                                                        foreach ($businesshistory as $business) {
                                                            ?>
                                                        <tr id="perform{{$b}}">
                                                            @if (!isset($formContents['performance_year_show_required']) || $formContents['performance_year_show_required'] == 1)
                                                                <td id="year_row{{$b}}"><input type="text"
                                                                                               class="form-control"
                                                                                               id="year_row"
                                                                                               name="year_row[]"
                                                                                               value="{{$business['year_row']}}"
                                                                                               required=""></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_franchise_show_required']) || $formContents['performance_franchise_show_required'] == 1)
                                                                <td id="franchise_row{{$b}}"><input type="text"
                                                                                                    class="form-control"
                                                                                                    id="franchise_row"
                                                                                                    name="franchise_row[]"
                                                                                                    value="{{$business['franchise_row']}}"
                                                                                                    required=""></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_new_units_show_required']) || $formContents['performance_new_units_show_required'] == 1)
                                                                <td id="new_row{{$b}}"><input type="number"
                                                                                              class="form-control"
                                                                                              id="new_row"
                                                                                              name="new_row[]"
                                                                                              value="{{$business['new_row']}}"
                                                                                              required="">

                                                                </td>
                                                            @endif
                                                            @if (!isset($formContents['performance_market_show_required']) || $formContents['performance_market_show_required'] == 1)
                                                                <td id="market_row{{$b}}"><input type="number"
                                                                                                 class="form-control"
                                                                                                 oninput="limitDecimalPlaces(event, 2)"
                                                                                                 step="0.00"
                                                                                                 id="market_row"
                                                                                                 name="market_row[]"
                                                                                                 value="{{$business['market_row']}}"
                                                                                                 required=""></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_used_units_show_required']) || $formContents['performance_used_units_show_required'] == 1)
                                                                <td id="used_row{{$b}}"><input type="number"
                                                                                               class="form-control"
                                                                                               id="used_row"
                                                                                               name="used_row[]"
                                                                                               value="{{$business['used_row']}}">
                                                                </td>
                                                            @endif
                                                            @if (!isset($formContents['performance_parts_show_required']) || $formContents['performance_parts_show_required'] == 1)
                                                                <td id="parts_row{{$b}}"><input type="number"
                                                                                                class="form-control"
                                                                                                oninput="limitDecimalPlaces(event, 2)"
                                                                                                step="0.00"
                                                                                                id="parts_row"
                                                                                                name="parts_row[]"
                                                                                                value="{{$business['parts_row']}}"
                                                                                                required=""></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_service_show_required']) || $formContents['performance_service_show_required'] == 1)
                                                                <td id="service_row{{$b}}"><input type="number"
                                                                                                  class="form-control"
                                                                                                  oninput="limitDecimalPlaces(event, 2)"
                                                                                                  step="0.00"
                                                                                                  id="service_row"
                                                                                                  name="service_row[]"
                                                                                                  value="{{$business['service_row']}}"
                                                                                                  required=""></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_profit_loss_show_required']) || $formContents['performance_profit_loss_show_required'] == 1)
                                                                <td id="pf_row{{$b}}"><input type="number"
                                                                                             class="form-control"
                                                                                             oninput="limitDecimalPlaces(event, 2)"
                                                                                             step="0.00" id="pf_row"
                                                                                             name="pf_row[]"
                                                                                             value="{{$business['pf_row']}}"
                                                                                             required="">
                                                                </td>
                                                            @endif
                                                            <td><i title="Delete" style="color: red;"
                                                                   class="fas fa-trash"
                                                                   type="button"
                                                                   onclick="deleteperformance_row({{$b}})"></i></td>
                                                        </tr>


                                                            <?php $b++;
                                                        }
                                                        } ?>
                                                        <tr>
                                                            @if (!isset($formContents['performance_year_show_required']) || $formContents['performance_year_show_required'] == 1)
                                                                <td><input type="text" class="form-control"
                                                                           id="new_year">
                                                                </td>
                                                            @endif
                                                            @if (!isset($formContents['performance_franchise_show_required']) || $formContents['performance_franchise_show_required'] == 1)
                                                                <td><input type="text" class="form-control"
                                                                           id="new_franchise"></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_new_units_show_required']) || $formContents['performance_new_units_show_required'] == 1)
                                                                <td><input type="number" class="form-control"
                                                                           id="new_new">
                                                                </td>
                                                            @endif
                                                            @if (!isset($formContents['performance_market_show_required']) || $formContents['performance_market_show_required'] == 1)
                                                                <td><input type='number' class="form-control"
                                                                           oninput='limitDecimalPlaces(event, 2)'
                                                                           id="new_market"></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_used_units_show_required']) || $formContents['performance_used_units_show_required'] == 1)
                                                                <td><input type="number" class="form-control"
                                                                           id="new_used"
                                                                           oninput='limitDecimalPlaces(event, 2)'></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_parts_show_required']) || $formContents['performance_parts_show_required'] == 1)
                                                                <td><input type='number' class="form-control"
                                                                           oninput='limitDecimalPlaces(event, 2)'
                                                                           id="new_parts"></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_service_show_required']) || $formContents['performance_service_show_required'] == 1)
                                                                <td><input type='number' class="form-control"
                                                                           oninput='limitDecimalPlaces(event, 2)'
                                                                           id="new_service"></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_profit_loss_show_required']) || $formContents['performance_profit_loss_show_required'] == 1)
                                                                <td><input type='number' class="form-control"
                                                                           oninput='limitDecimalPlaces(event, 2)'
                                                                           id="new_pf">
                                                                </td>
                                                            @endif
                                                            <td><a type="button" class="btn-info btn-sm"
                                                                   data-item-id="0"
                                                                   onclick="addperformance_row();"
                                                                   style="margin: 0 auto;display: block;background:#46a546; "
                                                                   title="Add New">Save</a></td>
                                                        </tr>

                                                    </table>
                                                </div>
                                            @endif
                                        </div>


                                    </div>
                                    <br/>
                                @endif

                                @if (!isset($formContents['physical_facility_show_required']) || $formContents['physical_facility_show_required'] == 1)
                                    <div class="row allborder">

                                        <div class="col-md-12 header-bar"
                                             style="text-align: justify;background-color:#FF5100;color: white;">
                                            <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                                {!! $formContents['physical_facility'] ?? 'PHYSICAL FACILITIES' !!}</p>
                                        </div>
                                        <br/>
                                        @if (!isset($formContents['locations_show_required']) || $formContents['locations_show_required'] == 1)
                                            <table align='center' id="physical_table"
                                                   style="color: black;"
                                                   width="100%">

                                                <tr>
                                                    <th border="0" style="font-weight: bold;"
                                                        class="required">{!! $formContents['locations'] ?? 'LOCATIONS: (Must Select at least 1)' !!}</th>

                                                </tr>
                                                    <?php $physicallocation = json_decode(@$prospectivedealer->physical_facilities_locatons);

                                                    $physicallocation = isset($physicallocation) ? $physicallocation : array();
                                                    ?>
                                                <tr>
                                                    @if (!isset($formContents['locations1_required']) || $formContents['locations1_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table "
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="sales_new"
                                                                                              @if(in_array("sales_new",$physicallocation)) checked
                                                                @endif />{!! $formContents['locations1'] ?? '(A) Sales – New' !!}
                                                        </td>
                                                    @endif
                                                    @if (!isset($formContents['locations2_required']) || $formContents['locations2_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="parts_workshop"
                                                                                              @if(in_array("parts_workshop",$physicallocation)) checked
                                                                @endif />{!! $formContents['locations2'] ?? '(E) Parts – Workshop' !!}
                                                        </td>
                                                    @endif

                                                </tr>
                                                <tr>
                                                    @if (!isset($formContents['locations3_required']) || $formContents['locations3_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="sales_used"
                                                                                              @if(in_array("sales_used",$physicallocation)) checked
                                                                @endif />{!! $formContents['locations3'] ?? '(B) Sales – Used' !!}
                                                        </td>
                                                    @endif
                                                    @if (!isset($formContents['locations4_required']) || $formContents['locations4_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="parts_retail"
                                                                                              @if(in_array("parts_retail",$physicallocation)) checked
                                                                @endif />{!! $formContents['locations4'] ?? '(F) Parts – Retail' !!}
                                                        </td>
                                                    @endif

                                                </tr>
                                                <tr>
                                                    @if (!isset($formContents['locations5_required']) || $formContents['locations5_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="service_retail"
                                                                                              @if(in_array("service_retail",$physicallocation)) checked
                                                                @endif />{!! $formContents['locations5'] ?? '(C) Service – Retail' !!}
                                                        </td>
                                                    @endif
                                                    @if (!isset($formContents['locations6_required']) || $formContents['locations6_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="parts_wholesale"
                                                                                              @if(in_array("parts_wholesale",$physicallocation)) checked
                                                                @endif />{!! $formContents['locations6'] ?? '(G) Parts – Wholesale (where applicable)' !!}
                                                        </td>
                                                    @endif

                                                </tr>
                                                <tr>
                                                    @if (!isset($formContents['locations7_required']) || $formContents['locations7_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="service_predelivery"
                                                                                              @if(in_array("service_predelivery",$physicallocation)) checked
                                                                @endif />{!! $formContents['locations7'] ?? '(D) Service – Pre Delivery' !!}
                                                        </td>
                                                    @endif
                                                    @if (!isset($formContents['locations8_required']) || $formContents['locations8_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="admin_main_administration"
                                                                                              @if(in_array("admin_main_administration",$physicallocation)) checked
                                                                @endif />{!! $formContents['locations8'] ?? '(H) Admin – Main Administration' !!}
                                                        </td>
                                                    @endif

                                                </tr>
                                            </table>
                                        @endif

                                        <table align='center' width="100%" id="location_table">

                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)
                                                <th>{!! $formContents['area'] ?? 'AREA:' !!}</th>@endif
                                                    @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)<th>{!! $formContents['buildings'] ?? 'Buildings (M<sup>2</sup>)' !!}</th>@endif
                                                    @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)<th>{!! $formContents['yard'] ?? 'Yard (M<sup>2</sup>)' !!}</th>@endif
                                            </tr>
                                            <tr>

                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)
                                                    @if (!isset($formContents['showroom_show_required']) || $formContents['showroom_show_required'] == 1)

                                                <td class="{{ !empty($formContents['showroom_required']) &&  $formContents['showroom_required'] == 1 ? 'required' : '' }}">{!! $formContents['showroom'] ?? 'Showroom (+ sales offices)' !!}</td>

                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="showroom_building"
                                                           name="showroom_building"
                                                           value="{{$prospectivedealer->showroom_building}}" {{ !empty($formContents['showroom_required']) &&  $formContents['showroom_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="showroom_yard"
                                                           name="showroom_yard"
                                                           value="{{$prospectivedealer->showroom_yard}}" {{ !empty($formContents['showroom_required']) &&  $formContents['showroom_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)
                                                    @if (!isset($formContents['used_boat_depart_show_required']) || $formContents['used_boat_depart_show_required'] == 1)
                                                <td class="{{ !empty($formContents['used_boat_depart_required']) &&  $formContents['used_boat_depart_required'] == 1 ? 'required' : '' }}">{!! $formContents['used_boat_depart'] ?? 'Used Boat Department' !!}</td>

                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="used_building"
                                                           name="used_building"
                                                           value="{{$prospectivedealer->used_building}}" {{ !empty($formContents['used_boat_depart_required']) &&  $formContents['used_boat_depart_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="used_yard"
                                                           name="used_yard"
                                                           value="{{$prospectivedealer->used_yard}}" {{ !empty($formContents['used_boat_depart_required']) &&  $formContents['used_boat_depart_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)
                                                    @if (!isset($formContents['parts_depart_show_required']) || $formContents['parts_depart_show_required'] == 1)
                                                <td class="{{ !empty($formContents['parts_depart_required']) &&  $formContents['parts_depart_required'] == 1 ? 'required' : '' }}">{!! $formContents['parts_depart'] ?? 'Parts Department' !!}</td>
                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="parts_building"
                                                           name="parts_building"
                                                           value="{{$prospectivedealer->parts_building}}" {{ !empty($formContents['parts_depart_required']) &&  $formContents['parts_depart_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="parts_yard"
                                                           name="parts_yard"
                                                           value="{{$prospectivedealer->parts_yard}}" {{ !empty($formContents['parts_depart_required']) &&  $formContents['parts_depart_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)
                                                    @if (!isset($formContents['service_depart_show_required']) || $formContents['service_depart_show_required'] == 1)
                                                <td class="{{ !empty($formContents['service_depart_required']) &&  $formContents['service_depart_required'] == 1 ? 'required' : '' }}">{!! $formContents['service_depart'] ?? 'Service Department' !!}</td>

                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="service_building"
                                                           name="service_building"
                                                           value="{{$prospectivedealer->service_building}}" {{ !empty($formContents['service_depart_required']) &&  $formContents['service_depart_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="service_yard"
                                                           name="service_yard"
                                                           value="{{$prospectivedealer->service_yard}}" {{ !empty($formContents['service_depart_required']) &&  $formContents['service_depart_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)
                                                    @if (!isset($formContents['cutomer_parking_show_required']) || $formContents['cutomer_parking_show_required'] == 1)
                                                <td class="{{ !empty($formContents['cutomer_parking_required']) &&  $formContents['cutomer_parking_required'] == 1 ? 'required' : '' }}">{!! $formContents['cutomer_parking'] ?? 'Customer Parking' !!}</td>
                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="customer_building"
                                                           name="customer_building"
                                                           value="{{$prospectivedealer->customer_building}}" {{ !empty($formContents['cutomer_parking_required']) &&  $formContents['cutomer_parking_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="customer_yard"
                                                           name="customer_yard"
                                                           value="{{$prospectivedealer->customer_yard}}" {{ !empty($formContents['cutomer_parking_required']) &&  $formContents['cutomer_parking_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>

                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)

                                                    @if (!isset($formContents['employee_parking_show_required']) || $formContents['employee_parking_show_required'] == 1)
                                                <td class="{{ !empty($formContents['employee_parking_required']) &&  $formContents['employee_parking_required'] == 1 ? 'required' : '' }}">{!! $formContents['employee_parking'] ?? 'Employee Parking' !!}</td>

                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="employee_building"
                                                           name="employee_building"
                                                           value="{{$prospectivedealer->employee_building}}" {{ !empty($formContents['employee_parking_required']) &&  $formContents['employee_parking_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="employee_yard"
                                                           name="employee_yard"
                                                           value="{{$prospectivedealer->employee_yard}}" {{ !empty($formContents['employee_parking_required']) &&  $formContents['employee_parking_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)

                                                    @if (!isset($formContents['storage_area_show_required']) || $formContents['storage_area_show_required'] == 1)
                                                <td class="{{ !empty($formContents['storage_area_required']) &&  $formContents['storage_area_required'] == 1 ? 'required' : '' }}">{!! $formContents['storage_area'] ?? 'Storage Area' !!}</td>
                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="storage_building"
                                                           name="storage_building"
                                                           value="{{$prospectivedealer->storage_building}}" {{ !empty($formContents['storage_area_required']) &&  $formContents['storage_area_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="storage_yard"
                                                           name="storage_yard"
                                                           value="{{$prospectivedealer->storage_yard}}" {{ !empty($formContents['storage_area_required']) &&  $formContents['storage_area_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)

                                                    @if (!isset($formContents['general_admin_office_show_required']) || $formContents['general_admin_office_show_required'] == 1)

                                                <td class="{{ !empty($formContents['general_admin_office_required']) &&  $formContents['general_admin_office_required'] == 1 ? 'required' : '' }}">{!! $formContents['general_admin_office'] ?? 'General Admin. Offices' !!}</td>
                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="general_building"
                                                           name="general_building"
                                                           value="{{$prospectivedealer->general_building}}" {{ !empty($formContents['general_admin_office_required']) &&  $formContents['general_admin_office_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="general_yard"
                                                           name="general_yard"
                                                           value="{{$prospectivedealer->general_yard}}" {{ !empty($formContents['general_admin_office_required']) &&  $formContents['general_admin_office_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)

                                                    @if (!isset($formContents['other_build_show_required']) || $formContents['other_build_show_required'] == 1)

                                                <td class="{{ !empty($formContents['other_build_required']) &&  $formContents['other_build_required'] == 1 ? 'required' : '' }}">{!! $formContents['other_build'] ?? 'Other' !!}</td>
                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="other_building"
                                                           name="other_building"
                                                           value="{{$prospectivedealer->other_building}}" {{ !empty($formContents['other_build_required']) &&  $formContents['other_build_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                <td><input class="form-control" type="text" id="other_yard"
                                                           name="other_yard"
                                                           value="{{$prospectivedealer->other_yard}}" {{ !empty($formContents['other_build_required']) &&  $formContents['other_build_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>

                                        </table>
                                    </div>
                                    <br/>
                                @endif

                                @if (!isset($formContents['proposed_staffing_show_required']) || $formContents['proposed_staffing_show_required'] == 1)
                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: justify;background-color:#FF5100;color: white;">
                                        <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                            {!! $formContents['proposed_staffing'] ?? 'PROPOSED STAFFING' !!}</p>
                                    </div>
                                    <div class="col-md-12" style="text-align: justify;">

                                        <table align='center' width="100%" id="staffing_table">

                                            <tr>
                                                <th>{!! $formContents['staffing_department'] ?? 'Department' !!}</th>
                                                <th colspan="2">{!! $formContents['staffing_employee'] ?? 'No. of Employees (show fractions if shared)' !!}

                                                </th>
                                                <th>{!! $formContents['staffing_namekey'] ?? 'Name of Key <br/> Personnel' !!}</th>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td><b>{!! $formContents['staffing_current'] ?? 'Current' !!}</b></td>
                                                <td><b>{!! $formContents['staffing_proposed'] ?? 'Proposed' !!}</b></td>
                                                <td></td>


                                            </tr>
                                            @if (!isset($formContents['new_boat_sales_show_required']) || $formContents['new_boat_sales_show_required'] == 1)
                                            <tr>
                                                <td><label
                                                        class="{{ !empty($formContents['new_boat_sales_required']) &&  $formContents['new_boat_sales_required'] == 1 ? 'required' : '' }}">{!! $formContents['new_boat_sales'] ?? 'New Boat Sales' !!}</label>
                                                </td>
                                                <td><input class="form-control" type="text" id="new_currentstaffing"
                                                           name="new_currentstaffing"
                                                           value="{{$prospectivedealer->new_currentstaffing}}" {{ !empty($formContents['new_boat_sales_required']) &&  $formContents['new_boat_sales_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                <td><input class="form-control" type="text" id="new_proposedstaffing"
                                                           name="new_proposedstaffing"
                                                           value="{{$prospectivedealer->new_proposedstaffing}}" {{ !empty($formContents['new_boat_sales_required']) &&  $formContents['new_boat_sales_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                <td><input class="form-control" type="text" id="new_namepersonnel"
                                                           name="new_namepersonnel"
                                                           value="{{$prospectivedealer->new_namepersonnel}}" {{ !empty($formContents['new_boat_sales_required']) &&  $formContents['new_boat_sales_required'] == 1 ? 'required' : '' }}>
                                                </td>

                                            </tr>
                                            @endif
                                            @if (!isset($formContents['used_boat_sales_show_required']) || $formContents['used_boat_sales_show_required'] == 1)
                                            <tr>
                                                <td><label
                                                        class="{{ !empty($formContents['used_boat_sales_required']) &&  $formContents['used_boat_sales_required'] == 1 ? 'required' : '' }}">{!! $formContents['used_boat_sales'] ?? 'Used Boat Sales' !!}</label>
                                                </td>
                                                <td><input class="form-control" type="text" id="used_currentstaffing"
                                                           name="used_currentstaffing"
                                                           value="{{$prospectivedealer->used_currentstaffing}}" {{ !empty($formContents['used_boat_sales_required']) &&  $formContents['used_boat_sales_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                <td><input class="form-control" type="text" id="used_proposedstaffing"
                                                           name="used_proposedstaffing"
                                                           value="{{$prospectivedealer->used_proposedstaffing}}" {{ !empty($formContents['used_boat_sales_required']) &&  $formContents['used_boat_sales_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                <td><input class="form-control" type="text" id="used_namepersonnel"
                                                           name="used_namepersonnel"
                                                           value="{{$prospectivedealer->used_namepersonnel}}" {{ !empty($formContents['used_boat_sales_required']) &&  $formContents['used_boat_sales_required'] == 1 ? 'required' : '' }}>
                                                </td>

                                            </tr>
                                            @endif
                                            @if (!isset($formContents['staffing_service_show_required']) || $formContents['staffing_service_show_required'] == 1)
                                            <tr>
                                                <td><label
                                                        class="{{ !empty($formContents['staffing_service_required']) &&  $formContents['staffing_service_required'] == 1 ? 'required' : '' }}">{!! $formContents['staffing_service'] ?? 'Service' !!}</label>
                                                </td>
                                                <td><input class="form-control" type="text" id="service_currentstaffing"
                                                           name="service_currentstaffing"
                                                           value="{{$prospectivedealer->service_currentstaffing}}" {{ !empty($formContents['staffing_service_required']) &&  $formContents['staffing_service_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                <td><input class="form-control" type="text"
                                                           id="service_proposedstaffing"
                                                           name="service_proposedstaffing"
                                                           value="{{$prospectivedealer->service_proposedstaffing}}"
                                                        {{ !empty($formContents['staffing_service_required']) &&  $formContents['staffing_service_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                <td><input class="form-control" type="text" id="service_namepersonnel"
                                                           name="service_namepersonnel"
                                                           value="{{$prospectivedealer->service_namepersonnel}}" {{ !empty($formContents['staffing_service_required']) &&  $formContents['staffing_service_required'] == 1 ? 'required' : '' }}>
                                                </td>

                                            </tr>
                                            @endif
                                            @if (!isset($formContents['staffing_parts_show_required']) || $formContents['staffing_parts_show_required'] == 1)
                                            <tr>
                                                <td><label
                                                        class="{{ !empty($formContents['staffing_parts_required']) &&  $formContents['staffing_parts_required'] == 1 ? 'required' : '' }}">{!! $formContents['staffing_parts'] ?? 'Parts' !!}</label>
                                                </td>
                                                <td><input class="form-control" type="text" id="parts_currentstaffing"
                                                           name="parts_currentstaffing"
                                                           value="{{$prospectivedealer->parts_currentstaffing}}" {{ !empty($formContents['staffing_parts_required']) &&  $formContents['staffing_parts_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                <td><input class="form-control" type="text" id="parts_proposedstaffing"
                                                           name="parts_proposedstaffing"
                                                           value="{{$prospectivedealer->parts_proposedstaffing}}" {{ !empty($formContents['staffing_parts_required']) &&  $formContents['staffing_parts_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                <td><input class="form-control" type="text" id="parts_namepersonnel"
                                                           name="parts_namepersonnel"
                                                           value="{{$prospectivedealer->parts_namepersonnel}}" {{ !empty($formContents['staffing_parts_required']) &&  $formContents['staffing_parts_required'] == 1 ? 'required' : '' }}>
                                                </td>

                                            </tr>
                                            @endif
                                            @if (!isset($formContents['staffing_admin_show_required']) || $formContents['staffing_admin_show_required'] == 1)
                                            <tr>
                                                <td><label
                                                        class="{{ !empty($formContents['staffing_admin_required']) &&  $formContents['staffing_admin_required'] == 1 ? 'required' : '' }}">{!! $formContents['staffing_admin'] ?? 'Administration' !!}</label>
                                                </td>
                                                <td><input class="form-control" type="text" id="admin_currentstaffing"
                                                           name="admin_currentstaffing"
                                                           value="{{$prospectivedealer->admin_currentstaffing}}" {{ !empty($formContents['staffing_admin_required']) &&  $formContents['staffing_admin_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                <td><input class="form-control" type="text" id="admin_proposedstaffing"
                                                           name="admin_proposedstaffing"
                                                           value="{{$prospectivedealer->admin_proposedstaffing}}" {{ !empty($formContents['staffing_admin_required']) &&  $formContents['staffing_admin_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                <td><input class="form-control" type="text" id="admin_namepersonnel"
                                                           name="admin_namepersonnel"
                                                           value="{{$prospectivedealer->admin_namepersonnel}}" {{ !empty($formContents['staffing_admin_required']) &&  $formContents['staffing_admin_required'] == 1 ? 'required' : '' }}>
                                                </td>

                                            </tr>
                                            @endif
                                            @if (!isset($formContents['staffing_other_show_required']) || $formContents['staffing_other_show_required'] == 1)
                                            <tr>
                                                <td><label
                                                        class="{{ !empty($formContents['staffing_other_required']) &&  $formContents['staffing_other_required'] == 1 ? 'required' : '' }}">{!! $formContents['staffing_other'] ?? 'Other' !!}</label>
                                                </td>
                                                <td><input class="form-control" type="text" id="other_currentstaffing"
                                                           name="other_currentstaffing"
                                                           value="{{$prospectivedealer->other_currentstaffing}}" {{ !empty($formContents['staffing_other_required']) &&  $formContents['staffing_other_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                <td><input class="form-control" type="text" id="other_proposedstaffing"
                                                           name="other_proposedstaffing"
                                                           value="{{$prospectivedealer->other_proposedstaffing}}" {{ !empty($formContents['staffing_other_required']) &&  $formContents['staffing_other_required'] == 1 ? 'required' : '' }}>
                                                </td>
                                                <td><input class="form-control" type="text" id="other_namepersonnel"
                                                           name="other_namepersonnel"
                                                           value="{{$prospectivedealer->other_namepersonnel}}" {{ !empty($formContents['staffing_other_required']) &&  $formContents['staffing_other_required'] == 1 ? 'required' : '' }}>
                                                </td>

                                            </tr>
                                            @endif
                                        </table>


                                    </div>


                                </div>
                                <br/>
                                @endif

                                @if (!isset($formContents['floorplan_heading_show_required']) || $formContents['floorplan_heading_show_required'] == 1)
                                <div class="row allborder gary-color">

                                    <div class="col-md-12 header-bar">
                                        <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                            {!! $formContents['floorplan_heading'] ?? 'FLOORPLAN FINANCE FACILITY REQUESTED' !!}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <abbr>{!! $formContents['floorplan_finance'] ?? 'Floorplan Finance Facility Limit Required:' !!}</abbr>
                                    </div>
                                    <div class="col-md-6">
                                        <abbr>${{$floor_finance}}</abbr>
                                    </div>
                                </div>
                                <br/>
                                @endif

                                @if (!isset($formContents['proposed_business_plan_show_required']) || $formContents['proposed_business_plan_show_required'] == 1)
                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: justify;background-color:#FF5100;color: white;">
                                        <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                        <span
                                            class="required">{!! $formContents['proposed_business_plan'] ?? 'PROPOSED BUSINESS PLAN (Atleast 1 or more Attachment FOR PROPOSED BUSINESS PLAN)' !!}</span>
                                        </p>
                                    </div>
                                    <div class="col-md-12" style="text-align: justify;">
                                        <abbr>{!! $formContents['proposed_business_plansupport'] ?? 'Please provide your proposed business plan in support of your application as an attachment.' !!}</abbr>
                                        <br/>
                                        <a type="button" class="btn-info btn-sm" id="add-item" data-item-id="0"
                                           style="margin: 0 auto;display: block;width: 32px;" title="Upload"><i
                                                class="fas fa-plus"></i></a>

                                        <table class="table table-on-create" id="attachment_table"
                                               style="margin-top: 30px;">
                                            <thead class="thead-dark table-bordered">
                                            <tr class="">
                                                <th></th>
                                                <th>{!! $formContents['proposed_id'] ?? 'ID' !!}</th>
                                                <th>{!! $formContents['proposed_created'] ?? 'Created By' !!}</th>
                                                <th>{!! $formContents['proposed_date'] ?? 'Date' !!}</th>
                                                <th>{!! $formContents['proposed_name'] ?? 'Name' !!}</th>

                                            </tr>
                                            </thead>

                                                <?php $count = 1; ?>
                                            @foreach($attachments as  $value => $option)

                                                <tr class="data-row" id="tr_{{$count}}">
                                                        <?php //dd($data); ?>
                                                    <td><a title="Delete" href="javascript:;"
                                                           onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ @$counter }})"
                                                           id="attachment-delete">
                                                            <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                        </a></td>
                                                    <td class="c">{{ $count }}</td>
                                                    <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                                    <td class="created_by">{{$option->name}}</td>
                                                    <td class="created_from"><?php echo date('m/d/Y',
                                                            strtotime($option->created_at)); ?></td>
                                                    <td class="image_name"><a id="show-attachment-prospective"
                                                                              data-item-id="{{ $option->id }}"
                                                                              title="{{ $option->filename }}"
                                                                              style="margin: 0 auto;display: inline;cursor: pointer">{{$option->filename}}</a>
                                                    </td>


                                                        <?php $count++; ?>
                                                </tr>
                                            @endforeach
                                        </table>

                                    </div>
                                </div>
                                @endif
                                @if (!isset($formContents['bailment_application_show_required']) || $formContents['bailment_application_show_required'] == 1)
                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: justify;background-color:#FF5100;color: white;">
                                        <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                        <span
                                            class="required">{!! $formContents['bailment_application'] ?? 'APPLICANT FOR BAILMENT FACILITY (Atleast 1 or more APPLICANT FOR BAILMENT FACILITY)' !!}</span>
                                            <br/>


                                        </p>


                                    </div>
                                    <div class="col-md-12">
                                        <abbr> {!! $formContents['bailment_content'] ?? 'Please complete for each Director AND Ultimate Individual beneficial shareholder with greater than 25% shareholding' !!}</abbr>
                                        <a type="button" class="btn-info btn-sm" id="add-bailment" data-item-id="0"
                                           style="margin: 0 auto;display: block;width: 32px;" title="Add New"><i
                                                class="fas fa-plus"></i></a>


                                        <table class="table table-on-create" style="width: 100%" id="bailment_table">

                                            <thead class="thead-dark table-bordered">
                                            <tr>
                                                <th>Action</th>
                                                <th>{!! $formContents['bailment_name'] ?? 'Name' !!}</th>
                                                <th style="display: none;">{!! $formContents['bailment_givenname'] ?? 'Given Name/s' !!}</th>
                                                <th>{!! $formContents['bailment_age'] ?? 'Age' !!}</th>
                                                <th>{!! $formContents['bailment_dob'] ?? 'Date of Birth' !!}</th>
                                                <th>{!! $formContents['bailment_driverlicence'] ?? 'Driver\'s License' !!}</th>
                                                <th style="display: none;">{!! $formContents['bailment_driverlicence_expiry'] ?? 'Driver\'s License Expiry:' !!}</th>
                                                <th>{!! $formContents['bailment_work'] ?? 'Work' !!}</th>
                                                <th>{!! $formContents['bailment_mobile'] ?? 'Mobile' !!}</th>
                                                <th>{!! $formContents['bailment_email'] ?? 'Email' !!}</th>
                                                <th>{!! $formContents['bailment_address'] ?? 'Residential Address & Years Living There' !!}</th>
                                                <th>{!! $formContents['bailment_dateappointed'] ?? 'Date Appointed Director' !!}</th>
                                                <th>{!! $formContents['bailment_shareholder'] ?? 'Shareholder' !!}</th>
                                                <th>{!! $formContents['bailment_ownership'] ?? '% Ulti-Beneficial Ownership' !!}</th>


                                            </tr>
                                            </thead>
                                                <?php

                                                function ageCalculator($dob) {
                                                    if ( !empty($dob)) {
                                                        $birthdate = new DateTime($dob);
                                                        $today = new DateTime('today');
                                                        $age = $birthdate->diff($today)->y;

                                                        return $age;
                                                    } else {
                                                        return 0;
                                                    }
                                                }
                                            if (count($bailments) > 0) {

                                                $b = 1;
                                            foreach ($bailments as $business) {

                                                ?>
                                            <tr id="bailmentrow{{$business->id}}"
                                                class="data-row row1 odd ui-sortable-handle"
                                                data-id="{{$business->id}}">

                                                <td><a id="edit-item" data-item-id="{{$business->id}}"
                                                       style="margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;"
                                                       title="Edit"><i class="fas fa-edit"></i></a> <i title="Delete"
                                                                                                       style="color: red;"
                                                                                                       class="fas fa-trash"
                                                                                                       type="button"
                                                                                                       onclick="deletebailment_row({{$business->id}})"></i>
                                                </td>
                                                <td><span
                                                        id="bailment_surname_row{{$business->id}}">{{$business->surname}}</span> {{$business->givenname}}
                                                </td>
                                                <td style="display: none;"
                                                    id="bailment_name_row{{$business->id}}">{{$business->givenname}}</td>
                                                <td id="bailment_age_row{{$business->id}}">{{ageCalculator($business->dob)}}</td>
                                                <td id="bailment_dob_row{{$business->id}}">{{$business->dob}}</td>

                                                <td><span
                                                        id="bailment_drno_row{{$business->id}}">{{$business->drno}}</span>
                                                    ({{$business->drexpiry}})
                                                </td>
                                                <td style="display: none;"
                                                    id="bailment_drexpiry_row{{$business->id}}">{{$business->drexpiry}}</td>
                                                <td id="bailment_work_row{{$business->id}}">{{$business->work}}</td>
                                                <td id="bailment_mobile_row{{$business->id}}">{{$business->mobile}}</td>
                                                <td id="bailment_email_row{{$business->id}}">{{$business->email}}</td>
                                                <td><span
                                                        id="bailment_residence_row{{$business->id}}">{{$business->address}}</span> {{$business->city}} {{$business->state}} {{$business->country}} {{$business->zip}}
                                                    ({{$business->years_living}})
                                                </td>
                                                <td id="bailment_city_row{{$business->id}}"
                                                    style="display: none;">{{$business->city}}</td>
                                                <td id="bailment_state_row{{$business->id}}"
                                                    style="display: none;">{{$business->state}}</td>
                                                <td id="bailment_country_row{{$business->id}}"
                                                    style="display: none;">{{$business->country}}</td>
                                                <td id="bailment_zip_row{{$business->id}}"
                                                    style="display: none;">{{$business->zip}}</td>
                                                <td id="bailment_yearsliving_row{{$business->id}}"
                                                    style="display: none;">{{$business->years_living}}</td>

                                                <td id="bailment_dateappointed_row{{$business->id}}">{{$business->dateappointed}}</td>
                                                <td id="bailment_share_row{{$business->id}}">@if($business->share_holder == 1)
                                                        Yes
                                                    @else
                                                        No
                                                    @endif</td>
                                                <td id="bailment_ownership_row{{$business->id}}">{{$business->ownership}}</td>


                                            </tr>


                                                <?php $b++;
                                            }
                                            } ?>

                                        </table>
                                    </div>
                                </div>

                                <br/>
                                @endif
                                <div class="row">
                                    <div class="col-md-6" style="color: #000">
                                        @if(!empty($formContents['purchaseplan_modal_required']) &&  $formContents['purchaseplan_modal_required'] == 1)
                                            <input style="width: auto !important;" type="checkbox" required
                                                   name="purchaseplanmodal_checkbox" value="check"
                                                   id="purchaseplanmodal_checkbox"/> Purchase Plan
                                            <br/>
                                        @endif
                                        @if(!empty($formContents['uppercontent_modal_required']) &&  $formContents['uppercontent_modal_required'] == 1)
                                            <input type="checkbox" required name="uppercontent" value="check"
                                                   id="uppercontent"/> I have Read the product and service information.
                                            <br/>
                                        @endif
                                        @if(!empty($formContents['lowercontent_modal_required']) &&  $formContents['lowercontent_modal_required'] == 1)
                                            <input type="checkbox" required name="lowercontent" value="check"
                                                   id="lowercontent"/> I have Read and Agreed to the terms and
                                            conditions.
                                        @endif
                                    </div>

                                </div>
                                <br/>
                                <br/>
                                <input type="hidden" name="actionnew" id="actionnew"/>
                                <button id="drafted" formnovalidate type="submit" class="btn btn-warning green-btn"
                                        name="action" value="later">Save
                                </button>
                                <button type="submit" class="btn btn-primary black-btn" name="action" value="save"
                                        id="savepros">Submit
                                </button>
                                {!! Form::close() !!}
                            </div>

                        @else
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">

                                {!! Form::model($prospectivedealer, ['route' => ['prospectivedealer.update', $prospectivedealer->id], 'method' => 'post','id' => 'prospective_dealer']) !!}

                                <!--                            <form enctype="multipart/form-data" class="form-post" method="post" name=""
                                  action="{{ route('prospectivedealer.update',$prospectivedealer->id) }}" id="formprospective">-->
                                {{ method_field('PUT') }}
                                @csrf

                                <div class="row allborder">

                                    @if (!isset($formContents['header_dealer_principal_show_required']) || $formContents['header_dealer_principal_show_required'] == 1)
                                        <div class="col-md-12 header-bar"
                                             style="text-align: center;background-color:#FF5100;color: white;">
                                            <p style="text-align: center;font-weight: bold;color: black;">{!! $formContents['header_dealer_principal'] ?? 'DEALER PRINCIPAL - AGENT REPRESENTATIVE' !!}
                                                <br/>
                                            </p>

                                        </div>
                                    @endif

                                    <div class="col-md-12">

                                        @if (!isset($formContents['company_content_show_required']) || $formContents['company_content_show_required'] == 1)

                                            <p style="text-align: justify;">
                                                <abbr>{!! $formContents['company_content'] ?? 'A Company requires an individual to act on its behalf for the purposes of the proposed bailment. This person may be a director, company secretary or other officer of the Company. This individual will be subject to AML identification and certification requirements unless the individual is a director of the company and so already subject to the AML requirements. Nomination of the individual as the Primary Contact Person will be evidence of the Borrower’s authorisation to act on behalf of the Company' !!}</abbr>
                                            </p>
                                        @endif
                                        <br/>


                                        <div class="row">

                                            @if (!isset($formContents['primary_contact_person_name_label_show_required']) || $formContents['primary_contact_person_name_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label
                                                        class="required"><b>{!! $formContents['primary_contact_person_name_label'] ?? 'Primary Contact Person Name:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_contact_person_name}}"
                                                               id="primary_contact_person_name"
                                                               name="primary_contact_person_name"
                                                               required disabled>
                                                    </div>
                                                </div>
                                            @endif

                                            @if (!isset($formContents['primary_phone_label_show_required']) || $formContents['primary_phone_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label
                                                        class="required"><b>{!! $formContents['primary_phone_label'] ?? 'Phone:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_phone}}"
                                                               id="primary_phone"
                                                               name="primary_phone" disabled>
                                                    </div>
                                                </div>
                                            @endif

                                            @if (!isset($formContents['primary_fax_label_show_required']) || $formContents['primary_fax_label_show_required'] == 1)

                                                <div class="col-md-2">
                                                    <label>
                                                        <b>{!! $formContents['primary_fax_label'] ?? 'Fax:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_fax}}"
                                                               id="primary_fax"
                                                               name="primary_fax" disabled>
                                                    </div>
                                                </div>

                                            @endif

                                            @if (!isset($formContents['primary_email_label_show_required']) || $formContents['primary_email_label_show_required'] == 1)

                                                <div class="col-md-2">
                                                    <label
                                                        class="required"><b>{!! $formContents['primary_email_label'] ?? 'Email:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="email" class="form-control"
                                                               value="{{$prospectivedealer->primary_email}}"
                                                               id="primary_email"
                                                               name="primary_email" disabled>
                                                    </div>
                                                </div>
                                            @endif

                                            @if (!isset($formContents['primary_address_label_show_required']) || $formContents['primary_address_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label class="required">
                                                        <b>{!! $formContents['primary_address_label'] ?? 'Address:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_address}}"
                                                               id="primary_address"
                                                               name="primary_address" disabled>
                                                    </div>
                                                </div>

                                            @endif

                                            @if (!isset($formContents['primary_city_label_show_required']) || $formContents['primary_city_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label
                                                        class="required"><b>{!! $formContents['primary_city_label'] ?? 'City:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_city}}"
                                                               id="primary_city"
                                                               name="primary_city" disabled>
                                                    </div>
                                                </div>

                                            @endif
                                        </div>
                                        <div class="row">
                                            @if (!isset($formContents['primary_state_label_show_required']) || $formContents['primary_state_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label class="required">
                                                        <b>{!! $formContents['primary_state_label'] ?? 'State:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_state}}"
                                                               id="primary_state"
                                                               name="primary_state" disabled>
                                                    </div>
                                                </div>
                                            @endif


                                            @if (!isset($formContents['primary_country_label_show_required']) || $formContents['primary_country_label_show_required'] == 1)

                                                <div class="col-md-2">
                                                    <label class="required">
                                                        <b>{!! $formContents['primary_country_label'] ?? 'Country:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_country}}"
                                                               id="primary_country"
                                                               name="primary_country" disabled>
                                                    </div>
                                                </div>
                                            @endif

                                            @if (!isset($formContents['primary_zip_label_show_required']) || $formContents['primary_zip_label_show_required'] == 1)
                                                <div class="col-md-2">
                                                    <label class="required">
                                                        <b>{!! $formContents['primary_zip_label'] ?? 'Zip:' !!}</b></label>
                                                    <div class="form-group">
                                                        <input type="text" class="form-control"
                                                               value="{{$prospectivedealer->primary_zip}}"
                                                               id="primary_zip"
                                                               name="primary_zip" disabled>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <br/>

                                @if (!isset($formContents['applicant_company_name_show_required']) || $formContents['applicant_company_name_show_required'] == 1)
                                    <div class="row allborder">

                                        <div class="col-md-12 header-bar"
                                             style="text-align: justify;background-color:#FF5100;color: white;">
                                            <p style="text-align: left;color: black;padding-top: 10px;font-weight: bold;">{!! $formContents['applicant_company_name'] ?? 'ABOUT THE APPLICANT COMPANY' !!}</p>
                                        </div>

                                        <br/>

                                        <div class="col-md-12">
                                            <div class="row">

                                                @if (!isset($formContents['company_name_show_required']) || $formContents['company_name_show_required'] == 1)
                                                    <div class="col-md-3">
                                                        <label class="required">
                                                            <b>{!! $formContents['company_name'] ?? 'Name:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->company_name}}"
                                                                   id="company_name"
                                                                   name="company_name" required disabled>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if (!isset($formContents['company_registered_office_show_required']) || $formContents['company_registered_office_show_required'] == 1)
                                                    <div class="col-md-3">
                                                        <label class="required">
                                                            <b>{!! $formContents['company_registered_office'] ?? 'Registered office:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->company_registered_office}}"
                                                                   id="company_registered_office"
                                                                   name="company_registered_office" required disabled>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if (!isset($formContents['company_business_office_show_required']) || $formContents['company_business_office_show_required'] == 1)
                                                    <div class="col-md-3">
                                                        <label class="required">
                                                            <b>{!! $formContents['company_business_office'] ?? 'Business office:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->company_business_office}}"
                                                                   id="company_business_office"
                                                                   name="company_business_office" required disabled>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if (!isset($formContents['company_date_incorporated_show_required']) || $formContents['company_date_incorporated_show_required'] == 1)
                                                    <div class="col-md-3">
                                                        <label
                                                            class="required"><b>{!! $formContents['company_date_incorporated'] ?? 'Date incorporated:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="date" class="form-control"
                                                                   value="{{$prospectivedealer->company_date_incorporated}}"
                                                                   id="company_date_incorporated"
                                                                   name="company_date_incorporated" required disabled>
                                                        </div>
                                                    </div>
                                                @endif

                                            </div>


                                            <div class="row">

                                                @if (!isset($formContents['company_acn_abn_show_required']) || $formContents['company_acn_abn_show_required'] == 1)
                                                    <div class="col-md-3">
                                                        <label class="required">
                                                            <b>{!! $formContents['company_acn_abn'] ?? 'ACN/ABN:' !!}</b></label>
                                                        <div class="form-group">
                                                                <?php $acnabn = json_decode(@$prospectivedealer->company_acn_abn);
                                                                $acn = isset($acnabn[ 0 ]) ? $acnabn[ 0 ] : "";

                                                                ?>
                                                            <select id="company_acn_abn" class="form-control"
                                                                    name="company_acn_abn[]"
                                                                    required disabled>
                                                                <option value="">Select</option>
                                                                <option value="ACN" @if($acn == "ACN") selected @endif>
                                                                    ACN
                                                                </option>
                                                                <option value="ABN" @if($acn == "ABN") selected @endif>
                                                                    ABN
                                                                </option>

                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="required"> <b></b></label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control companyacnabn"
                                                                   value="{{@$acnabn[1]}}"
                                                                   id="company_acn_abn" name="company_acn_abn[]"
                                                                   required
                                                                   disabled>
                                                        </div>
                                                    </div>
                                                @endif


                                                @if (!isset($formContents['company_city_show_required']) || $formContents['company_city_show_required'] == 1)
                                                    <div class="col-md-2">
                                                        <label class="required">
                                                            <b>{!! $formContents['company_city'] ?? 'City:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->company_city}}"
                                                                   id="company_city"
                                                                   name="company_city" required>
                                                        </div>
                                                    </div>

                                                @endif
                                                @if (!isset($formContents['company_state_show_required']) || $formContents['company_state_show_required'] == 1)

                                                    <div class="col-md-2">
                                                        <label class="required">
                                                            <b>{!! $formContents['company_state'] ?? 'State:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->company_state}}"
                                                                   id="company_state"
                                                                   name="company_state" required>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if (!isset($formContents['company_postcode_show_required']) || $formContents['company_postcode_show_required'] == 1)
                                                    <div class="col-md-2">
                                                        <label class="required">
                                                            <b>{!! $formContents['company_postcode'] ?? 'Postcode:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->company_postcode}}"
                                                                   id="company_postcode"
                                                                   name="company_postcode" required>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if (!isset($formContents['company_phone_show_required']) || $formContents['company_phone_show_required'] == 1)
                                                    <div class="col-md-2">
                                                        <label class="required">
                                                            <b>{!! $formContents['company_phone'] ?? 'Phone:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="number" class="form-control"
                                                                   value="{{$prospectivedealer->company_phone}}"
                                                                   id="company_phone"
                                                                   name="company_phone" required>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if (!isset($formContents['company_fax_show_required']) || $formContents['company_fax_show_required'] == 1)
                                                    <div class="col-md-2">
                                                        <label>
                                                            <b>{!! $formContents['company_fax'] ?? 'Fax:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="number" class="form-control"
                                                                   value="{{$prospectivedealer->company_fax}}"
                                                                   id="company_fax"
                                                                   name="company_fax" required>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if (!isset($formContents['company_email_show_required']) || $formContents['company_email_show_required'] == 1)
                                                    <div class="col-md-2">
                                                        <label class="required">
                                                            <b>{!! $formContents['company_email'] ?? 'Email:' !!}</b></label>
                                                        <div class="form-group">
                                                            <input type="email" class="form-control"
                                                                   value="{{$prospectivedealer->company_email}}"
                                                                   id="company_email"
                                                                   name="company_email" required>
                                                        </div>
                                                    </div>
                                                @endif

                                            </div>
                                        </div>
                                    </div>

                                @endif
                                <br/>

                                @if (!isset($formContents['employment_background_show_required']) || $formContents['employment_background_show_required'] == 1)
                                    <div class="row allborder">

                                        <div class="col-md-12 header-bar"
                                             style="text-align: justify;background-color:#FF5100;color: white;">
                                            <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                                {!! $formContents['employment_background'] ?? 'EMPLOYMENT BACKGROUND' !!}
                                            </p>
                                        </div>

                                        @if (!isset($formContents['employment_background_marine_show_required']) || $formContents['employment_background_marine_show_required'] == 1)
                                            <div class="col-md-12">
                                                <b>{!! $formContents['employment_background_marine'] ?? 'Have you ever owned or operated a Marine Dealership?:' !!}</b>
                                                <div class="form-group">
                                                    <input type="checkbox" id="marine_dealership"
                                                           name="marine_dealership"
                                                           value="Marine"
                                                           @if($prospectivedealer->marine_dealership == "Marine") checked
                                                           @endif disabled/>
                                                    <label for="marine_dealership">Check the box if you have</label>
                                                </div>
                                            </div>
                                        @endif

                                        @if (!isset($formContents['employment_background_marine_position_show_required']) || $formContents['employment_background_marine_position_show_required'] == 1)

                                            <div class="col-md-12">
                                                <b>{!! $formContents['employment_background_marine_position'] ?? 'Have you held any management positions in a Marine Dealership' !!}</b>
                                                <div class="form-group">
                                                    <input type="checkbox" id="marine_dealership_position"
                                                           name="marine_dealership_position" value="Marineposition"
                                                           @if($prospectivedealer->marine_dealership_position == "Marineposition") checked
                                                           @endif disabled/>
                                                    <label for="marine_dealership_position">Check the box if you
                                                        have</label>
                                                </div>
                                            </div>
                                        @endif

                                    </div>
                                @endif

                                <br/>

                                @if (!isset($formContents['previous_business_show_required']) || $formContents['previous_business_show_required'] == 1)
                                    <div class="row allborder">

                                        <div class="col-md-12 header-bar">
                                            <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                                {!! $formContents['previous_business'] ?? 'PREVIOUS BUSINESS EXPERIENCE (including non‐Marine)' !!}
                                            </p>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="pbexperience">

                                                <table align='center' class="table table-on-create" width="100%"
                                                       cellspacing=2 cellpadding=5 id="data_table">
                                                    <thead class="thead-dark table-bordered">
                                                    <tr>
                                                        @if (!isset($formContents['previous_business_employer_show_required']) || $formContents['previous_business_employer_show_required'] == 1)
                                                            <th><label
                                                                    class="required">{!! $formContents['previous_business_employer'] ?? 'Employer:' !!}</label>
                                                            </th>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_position_show_required']) || $formContents['previous_business_position_show_required'] == 1)
                                                            <th><label
                                                                    class="required">{!! $formContents['previous_business_position'] ?? 'Position:' !!}</label>
                                                            </th>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_period_show_required']) || $formContents['previous_business_period_show_required'] == 1)
                                                            <th><label
                                                                    class="required">{!! $formContents['previous_business_period'] ?? 'Period:' !!}</label>
                                                            </th>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_city_show_required']) || $formContents['previous_business_city_show_required'] == 1)
                                                            <th><label
                                                                    class="required">{!! $formContents['previous_business_city'] ?? 'Suburb/City:' !!}</label>
                                                            </th>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_reason_show_required']) || $formContents['previous_business_reason_show_required'] == 1)
                                                            <th><label
                                                                    class="required">{!! $formContents['previous_business_reason'] ?? 'Reason for change' !!}</label>
                                                            </th>
                                                        @endif

                                                    </tr>
                                                    </thead>
                                                        <?php if (count($previousbusiness) > 0) {

                                                        $p = 1;
                                                    foreach ($previousbusiness as $previousbus) {
                                                        ?>
                                                    <tr id="row{{$p}}">
                                                        @if (!isset($formContents['previous_business_employer_show_required']) || $formContents['previous_business_employer_show_required'] == 1)
                                                            <td id="employer_row{{$p}}"><input type="text"
                                                                                               class="form-control"
                                                                                               value="{{$previousbus['employer_row']}}"
                                                                                               disabled/></td>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_position_show_required']) || $formContents['previous_business_position_show_required'] == 1)
                                                            <td id="position_row{{$p}}"><input type="text"
                                                                                               class="form-control"
                                                                                               value="{{$previousbus['position_row']}}"
                                                                                               disabled/></td>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_period_show_required']) || $formContents['previous_business_period_show_required'] == 1)
                                                            <td id="period_row{{$p}}"><input type="text"
                                                                                             class="form-control"
                                                                                             value="{{$previousbus['period_row']}}"
                                                                                             disabled/></td>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_city_show_required']) || $formContents['previous_business_city_show_required'] == 1)
                                                            <td id="city_row{{$p}}"><input type="text"
                                                                                           class="form-control"
                                                                                           value="{{$previousbus['city_row']}}"
                                                                                           disabled/></td>
                                                        @endif
                                                        @if (!isset($formContents['previous_business_reason_show_required']) || $formContents['previous_business_reason_show_required'] == 1)
                                                            <td id="reason_row{{$p}}"><input type="text"
                                                                                             class="form-control"
                                                                                             value="{{$previousbus['reason_row']}}"
                                                                                             disabled/></td>
                                                        @endif

                                                    </tr>


                                                        <?php $p++;
                                                    }
                                                    } ?>

                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                @endif
                                <br/>

                                @if (!isset($formContents['business_history_show_required']) || $formContents['business_history_show_required'] == 1)
                                    <div class="row allborder">

                                        <div class="col-md-12 header-bar"
                                             style="text-align: justify;background-color:#FF5100;color: white;">
                                            <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                                {!! $formContents['business_history'] ?? 'BUSINESS HISTORY' !!}</p>
                                        </div>

                                        <div class="col-md-12">

                                            @if (!isset($formContents['business_history_interest_show_required']) || $formContents['business_history_interest_show_required'] == 1)
                                                <label for="marine_dealership_position">
                                                    <b>{!! $formContents['business_history_interest'] ?? 'Details of other Franchises held and/or Business Interests:' !!}</b></label>
                                                <div class="form-group"><textarea style="white-space: pre-line;"
                                                                                  class="form-control"
                                                                                  id="business_interest"
                                                                                  name="business_interest" disabled>
                                            <?php echo str_replace("<br />", "\n",
                                                            @$prospectivedealer->business_interest); ?></textarea>


                                                </div>
                                            @endif

                                            @if (!isset($formContents['performance_show_required']) || $formContents['performance_show_required'] == 1)
                                                <div class="pbexperience">

                                                    <table align='center' class="table table-on-create" width="100%"
                                                           id="performance_table">

                                                        <thead class="thead-dark table-bordered">
                                                        <br/>
                                                        <tr>
                                                            <b collspan="10"
                                                               border="0">{!! $formContents['performance'] ?? 'Performance other brands' !!}</b>

                                                        </tr>

                                                        <tr>
                                                            @if (!isset($formContents['performance_year_show_required']) || $formContents['performance_year_show_required'] == 1)
                                                                <th class="required">{!! $formContents['performance_year'] ?? 'Year' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_franchise_show_required']) || $formContents['performance_franchise_show_required'] == 1)
                                                                <th class="required">{!! $formContents['performance_franchise'] ?? 'Franchise' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_new_units_show_required']) || $formContents['performance_new_units_show_required'] == 1)
                                                                <th class="required">{!! $formContents['performance_new_units'] ?? 'New (units)' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_market_show_required']) || $formContents['performance_market_show_required'] == 1)
                                                                <th class="required">{!! $formContents['performance_market'] ?? 'Market (% share)' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_used_units_show_required']) || $formContents['performance_used_units_show_required'] == 1)
                                                                <th class="required">{!! $formContents['primary_state_label'] ?? 'Used (units)' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_parts_show_required']) || $formContents['performance_parts_show_required'] == 1)
                                                                <th class="required">{!! $formContents['performance_parts'] ?? 'Parts' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_service_show_required']) || $formContents['performance_service_show_required'] == 1)
                                                                <th class="required">{!! $formContents['performance_service'] ?? 'Service' !!}</th>
                                                            @endif
                                                            @if (!isset($formContents['performance_profit_loss_show_required']) || $formContents['performance_profit_loss_show_required'] == 1)
                                                                <th class="required">{!! $formContents['performance_profit_loss'] ?? 'Profit/Loss' !!}</th>
                                                            @endif


                                                        </tr>
                                                        </thead>
                                                            <?php if (count($businesshistory) > 0) {

                                                            $b = 1;
                                                        foreach ($businesshistory as $business) {
                                                            ?>
                                                        <tr id="perform{{$b}}">
                                                            @if (!isset($formContents['performance_year_show_required']) || $formContents['performance_year_show_required'] == 1)
                                                                <td id="year_row{{$b}}"><input type="text"
                                                                                               class="form-control"
                                                                                               value="{{$business['year_row']}}"
                                                                                               disabled/></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_franchise_show_required']) || $formContents['performance_franchise_show_required'] == 1)
                                                                <td id="franchise_row{{$b}}"><input type="text"
                                                                                                    class="form-control"
                                                                                                    value="{{$business['franchise_row']}}"
                                                                                                    disabled/></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_new_units_show_required']) || $formContents['performance_new_units_show_required'] == 1)
                                                                <td id="new_row{{$b}}"><input type="text"
                                                                                              class="form-control"
                                                                                              value="{{$business['new_row']}}"
                                                                                              disabled/></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_market_show_required']) || $formContents['performance_market_show_required'] == 1)
                                                                <td id="market_row{{$b}}"><input type="text"
                                                                                                 class="form-control"
                                                                                                 value="{{$business['market_row']}}"
                                                                                                 disabled/></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_used_units_show_required']) || $formContents['performance_used_units_show_required'] == 1)
                                                                <td id="used_row{{$b}}"><input type="text"
                                                                                               class="form-control"
                                                                                               value="{{$business['used_row']}}"
                                                                                               disabled/></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_parts_show_required']) || $formContents['performance_parts_show_required'] == 1)
                                                                <td id="parts_row{{$b}}"><input type="text"
                                                                                                class="form-control"
                                                                                                value="{{$business['parts_row']}}"
                                                                                                disabled/></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_service_show_required']) || $formContents['performance_service_show_required'] == 1)
                                                                <td id="service_row{{$b}}"><input type="text"
                                                                                                  class="form-control"
                                                                                                  value="{{$business['service_row']}}"
                                                                                                  disabled/></td>
                                                            @endif
                                                            @if (!isset($formContents['performance_profit_loss_show_required']) || $formContents['performance_profit_loss_show_required'] == 1)
                                                                <td id="pf_row{{$b}}"><input type="text"
                                                                                             class="form-control"
                                                                                             value="{{$business['pf_row']}}"
                                                                                             disabled/></td>
                                                            @endif

                                                        </tr>


                                                            <?php $b++;
                                                        }
                                                        } ?>

                                                    </table>
                                                </div>
                                            @endif
                                        </div>


                                    </div>

                                @endif
                                <br/>

                                @if (!isset($formContents['physical_facility_show_required']) || $formContents['physical_facility_show_required'] == 1)
                                    <div class="row allborder">

                                        <div class="col-md-12 header-bar"
                                             style="text-align: justify;background-color:#FF5100;color: white;">
                                            <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                                {!! $formContents['physical_facility'] ?? 'PHYSICAL FACILITIES' !!}</p>
                                        </div>
                                        <br/>
                                        @if (!isset($formContents['locations_show_required']) || $formContents['locations_show_required'] == 1)
                                            <table align='center' id="physical_table"
                                                   style="color: black;border-collapse: collapse;"
                                                   width="100%">

                                                <tr>

                                                    <th border="0"
                                                        style="font-weight: bold;">{!! $formContents['locations'] ?? 'LOCATIONS: (Must Select at least 1)' !!}</th>

                                                </tr>
                                                    <?php $physicallocation = json_decode(@$prospectivedealer->physical_facilities_locatons);

                                                    $physicallocation = isset($physicallocation) ? $physicallocation : array();
                                                    ?>
                                                <tr>
                                                    @if (!isset($formContents['locations1_required']) || $formContents['locations1_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="sales_new"
                                                                                              @if(in_array("sales_new",$physicallocation)) checked
                                                                                              @endif disabled/>{!! $formContents['locations1'] ?? '(A) Sales – New' !!}
                                                        </td>
                                                    @endif
                                                    @if (!isset($formContents['locations2_required']) || $formContents['locations2_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="parts_workshop"
                                                                                              @if(in_array("parts_workshop",$physicallocation)) checked
                                                                                              @endif disabled/>{!! $formContents['locations2'] ?? '(E) Parts – Workshop' !!}
                                                        </td>
                                                    @endif

                                                </tr>
                                                <tr>
                                                    @if (!isset($formContents['locations3_required']) || $formContents['locations3_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="sales_used"
                                                                                              @if(in_array("sales_used",$physicallocation)) checked
                                                                                              @endif disabled/>{!! $formContents['locations3'] ?? '(B) Sales – Used' !!}
                                                        </td>
                                                    @endif
                                                    @if (!isset($formContents['locations4_required']) || $formContents['locations4_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="parts_retail"
                                                                                              @if(in_array("parts_retail",$physicallocation)) checked
                                                                                              @endif disabled/>{!! $formContents['locations4'] ?? '(F) Parts – Retail' !!}
                                                        </td>
                                                    @endif

                                                </tr>
                                                <tr>
                                                    @if (!isset($formContents['locations5_required']) || $formContents['locations5_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="service_retail"
                                                                                              @if(in_array("service_retail",$physicallocation)) checked
                                                                                              @endif disabled/>{!! $formContents['locations5'] ?? '(C) Service – Retail' !!}
                                                        </td>
                                                    @endif
                                                    @if (!isset($formContents['locations6_required']) || $formContents['locations6_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="parts_wholesale"
                                                                                              @if(in_array("parts_wholesale",$physicallocation)) checked
                                                                                              @endif disabled/>{!! $formContents['locations6'] ?? '(G) Parts – Wholesale (where applicable)' !!}
                                                        </td>
                                                    @endif

                                                </tr>
                                                <tr>
                                                    @if (!isset($formContents['locations7_required']) || $formContents['locations7_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="service_predelivery"
                                                                                              @if(in_array("service_predelivery",$physicallocation)) checked
                                                                                              @endif disabled/>{!! $formContents['locations7'] ?? '(D) Service – Pre Delivery' !!}
                                                        </td>
                                                    @endif
                                                    @if (!isset($formContents['locations8_required']) || $formContents['locations8_required'] == 1)
                                                        <td style="font-weight: bold;"><input type="checkbox"
                                                                                              class="physical_table"
                                                                                              id="physical_facilities_locatons"
                                                                                              name="physical_facilities_locatons[]"
                                                                                              value="admin_main_administration"
                                                                                              @if(in_array("admin_main_administration",$physicallocation)) checked
                                                                                              @endif disabled/>{!! $formContents['locations8'] ?? '(H) Admin – Main Administration' !!}
                                                        </td>
                                                    @endif

                                                </tr>
                                            </table>
                                        @endif

                                        <table align='center' width="100%" id="location_table">

                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)
                                                    <th>{!! $formContents['area'] ?? 'AREA:' !!}</th>
                                                @endif
                                                @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                    <th>{!! $formContents['buildings'] ?? 'Buildings (M<sup>2</sup>)' !!}</th>
                                                @endif
                                                @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                    <th>{!! $formContents['yard'] ?? 'Yard (M<sup>2</sup>)' !!}</th>
                                                @endif
                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)
                                                    @if (!isset($formContents['showroom_show_required']) || $formContents['showroom_show_required'] == 1)
                                                        <td>{!! $formContents['showroom'] ?? 'Showroom (+ sales offices)' !!}</td>


                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->showroom_building}}"
                                                                       disabled/></td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->showroom_yard}}"
                                                                       disabled/></td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)
                                                    @if (!isset($formContents['used_boat_depart_show_required']) || $formContents['used_boat_depart_show_required'] == 1)
                                                        <td>{!! $formContents['used_boat_depart'] ?? 'Used Boat Department' !!}</td>


                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                            @if (!isset($formContents['showroom_show_required']) || $formContents['showroom_show_required'] == 1)
                                                                <td><input type="text" class="form-control"
                                                                           value="{{$prospectivedealer->used_building}}"
                                                                           disabled/></td>
                                                            @endif
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->used_yard}}"
                                                                       disabled/>
                                                            </td>
                                                        @endif
                                                    @endif
                                                @endif
                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)
                                                    @if (!isset($formContents['parts_depart_show_required']) || $formContents['parts_depart_show_required'] == 1)
                                                        <td>{!! $formContents['parts_depart'] ?? 'Parts Department' !!}</td>

                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)

                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->parts_building}}"
                                                                       disabled/></td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->parts_yard}}"
                                                                       disabled/>
                                                            </td>
                                                        @endif
                                                    @endif
                                                @endif
                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)
                                                    @if (!isset($formContents['service_depart_show_required']) || $formContents['service_depart_show_required'] == 1)
                                                        <td>{!! $formContents['service_depart'] ?? 'Service Department' !!}</td>

                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)

                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->service_building}}"
                                                                       disabled/></td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->service_yard}}"
                                                                       disabled/></td>
                                                        @endif
                                                    @endif
                                                @endif
                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)
                                                    @if (!isset($formContents['cutomer_parking_show_required']) || $formContents['cutomer_parking_show_required'] == 1)
                                                        <td>{!! $formContents['cutomer_parking'] ?? 'Customer Parking' !!}</td>

                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->customer_building}}"
                                                                       disabled/></td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->customer_yard}}"
                                                                       disabled/></td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)

                                                    @if (!isset($formContents['employee_parking_show_required']) || $formContents['employee_parking_show_required'] == 1)
                                                        <td>{!! $formContents['employee_parking'] ?? 'Employee Parking' !!}</td>

                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->employee_building}}"
                                                                       disabled/></td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->employee_yard}}"
                                                                       disabled/></td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)

                                                    @if (!isset($formContents['storage_area_show_required']) || $formContents['storage_area_show_required'] == 1)
                                                        <td>{!! $formContents['storage_area'] ?? 'Storage Area' !!}</td>

                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->storage_building}}"
                                                                       disabled/></td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->storage_yard}}"
                                                                       disabled/></td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)

                                                    @if (!isset($formContents['general_admin_office_show_required']) || $formContents['general_admin_office_show_required'] == 1)
                                                        <td>{!! $formContents['general_admin_office'] ?? 'General Admin. Offices' !!}</td>

                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->general_building}}"
                                                                       disabled/></td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->general_yard}}"
                                                                       disabled/></td>
                                                        @endif
                                                    @endif
                                                @endif

                                            </tr>
                                            <tr>
                                                @if (!isset($formContents['area_show_required']) || $formContents['area_show_required'] == 1)

                                                    @if (!isset($formContents['other_build_show_required']) || $formContents['other_build_show_required'] == 1)
                                                        <td>{!! $formContents['other_build'] ?? 'Other' !!}</td>

                                                        @if (!isset($formContents['buildings_show_required']) || $formContents['buildings_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->other_building}}"
                                                                       disabled/></td>
                                                        @endif
                                                        @if (!isset($formContents['yard_show_required']) || $formContents['yard_show_required'] == 1)
                                                            <td><input type="text" class="form-control"
                                                                       value="{{$prospectivedealer->other_yard}}"
                                                                       disabled/></td>
                                                        @endif

                                                    @endif
                                                @endif

                                            </tr>

                                        </table>
                                    </div>

                                @endif
                                <br/>
                                @if (!isset($formContents['proposed_staffing_show_required']) || $formContents['proposed_staffing_show_required'] == 1)
                                    <div class="row allborder">

                                        <div class="col-md-12 header-bar"
                                             style="text-align: justify;background-color:#FF5100;color: white;">
                                            <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                                {!! $formContents['proposed_staffing'] ?? 'PROPOSED STAFFING' !!}</p>
                                        </div>
                                        <div class="col-md-12" style="text-align: justify;">

                                            <table align='center' width="100%" id="staffing_table">


                                                <tr>
                                                    <th>{!! $formContents['staffing_department'] ?? 'Department' !!}</th>
                                                    <th colspan="2">{!! $formContents['staffing_employee'] ?? 'No. of Employees (show fractions if shared)' !!}

                                                    </th>
                                                    <th>{!! $formContents['staffing_namekey'] ?? 'Name of Key <br/> Personnel' !!}</th>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td><b>{!! $formContents['staffing_current'] ?? 'Current' !!}</b>
                                                    </td>
                                                    <td><b>{!! $formContents['staffing_proposed'] ?? 'Proposed' !!}</b>
                                                    </td>
                                                    <td></td>


                                                </tr>
                                                <tr>
                                                    @if (!isset($formContents['new_boat_sales_show_required']) || $formContents['new_boat_sales_show_required'] == 1)
                                                        <td><label
                                                                class="required">{!! $formContents['new_boat_sales'] ?? 'New Boat Sales' !!}</label>
                                                        </td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->new_currentstaffing}}"
                                                                   disabled/></td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->new_proposedstaffing}}"
                                                                   disabled/></td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->new_namepersonnel}}"
                                                                   disabled/>
                                                        </td>
                                                    @endif

                                                </tr>
                                                <tr>
                                                    @if (!isset($formContents['used_boat_sales_show_required']) || $formContents['used_boat_sales_show_required'] == 1)
                                                        <td>{!! $formContents['used_boat_sales'] ?? 'Used Boat Sales' !!}</td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->used_currentstaffing}}"
                                                                   disabled/></td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->used_proposedstaffing}}"
                                                                   disabled/></td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->used_namepersonnel}}"
                                                                   disabled/>
                                                        </td>
                                                    @endif

                                                </tr>
                                                <tr>
                                                    @if (!isset($formContents['staffing_service_show_required']) || $formContents['staffing_service_show_required'] == 1)
                                                        <td><label
                                                                class="required">{!! $formContents['staffing_service'] ?? 'Service' !!}</label>
                                                        </td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->service_currentstaffing}}"
                                                                   disabled/></td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->service_proposedstaffing}}"
                                                                   disabled/></td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->service_namepersonnel}}"
                                                                   disabled/></td>
                                                    @endif

                                                </tr>
                                                <tr>
                                                    @if (!isset($formContents['staffing_parts_show_required']) || $formContents['staffing_parts_show_required'] == 1)
                                                        <td><label
                                                                class="required">{!! $formContents['staffing_parts'] ?? 'Parts' !!}</label>
                                                        </td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->parts_currentstaffing}}"
                                                                   disabled/></td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->parts_proposedstaffing}}"
                                                                   disabled/></td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->parts_namepersonnel}}"
                                                                   disabled/></td>
                                                    @endif

                                                </tr>
                                                <tr>
                                                    @if (!isset($formContents['staffing_admin_show_required']) || $formContents['staffing_admin_show_required'] == 1)
                                                        <td><label
                                                                class="required">{!! $formContents['staffing_admin'] ?? 'Administration' !!}</label>
                                                        </td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->admin_currentstaffing}}"
                                                                   disabled/></td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->admin_proposedstaffing}}"
                                                                   disabled/></td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->admin_namepersonnel}}"
                                                                   disabled/></td>
                                                    @endif

                                                </tr>
                                                <tr>
                                                    @if (!isset($formContents['staffing_other_show_required']) || $formContents['staffing_other_show_required'] == 1)
                                                        <td>{!! $formContents['staffing_other'] ?? 'Other' !!}</td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->other_currentstaffing}}"
                                                                   disabled/></td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->other_proposedstaffing}}"
                                                                   disabled/></td>
                                                        <td><input type="text" class="form-control"
                                                                   value="{{$prospectivedealer->other_namepersonnel}}"
                                                                   disabled/></td>
                                                    @endif

                                                </tr>
                                            </table>


                                        </div>


                                    </div>
                                @endif


                                @if (!isset($formContents['floorplan_heading_show_required']) || $formContents['floorplan_heading_show_required'] == 1)
                                    <div class="row allborder gary-color">

                                        <div class="col-md-12 header-bar">
                                            <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                                {!! $formContents['floorplan_heading'] ?? 'FLOORPLAN FINANCE FACILITY REQUESTED' !!}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <abbr>{!! $formContents['floorplan_finance'] ?? 'Floorplan Finance Facility Limit Required:' !!}</abbr>
                                        </div>
                                        <div class="col-md-6">
                                            <abbr>${{$floor_finance}}</abbr>
                                        </div>
                                    </div>
                                    <br/>
                                @endif

                                <div class="row allborder">

                                    <div class="col-md-12 header-bar"
                                         style="text-align: justify;background-color:#FF5100;color: white;">
                                        <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                            <span
                                                class="required">{!! $formContents['proposed_business_plan'] ?? 'PROPOSED BUSINESS PLAN (Atleast 1 or more Attachment FOR PROPOSED BUSINESS PLAN)' !!}</span>
                                        </p>
                                    </div>
                                    <div class="col-md-12" style="text-align: justify;">
                                        <abbr>{!! $formContents['proposed_business_plansupport'] ?? 'Please provide your proposed business plan in support of your application as an attachment.' !!}</abbr>

                                        <table class="table table-on-create" id="attachment_table">
                                            <thead class="thead-dark table-bordered">
                                            <tr class="">

                                                <th>{!! $formContents['proposed_id'] ?? 'ID' !!}</th>
                                                <th>{!! $formContents['proposed_created'] ?? 'Created By' !!}</th>
                                                <th>{!! $formContents['proposed_date'] ?? 'Date' !!}</th>
                                                <th>{!! $formContents['proposed_name'] ?? 'Name' !!}</th>

                                            </tr>
                                            </thead>

                                                <?php $count = 1; ?>
                                            @foreach($attachments as  $value => $option)

                                                <tr class="data-row" id="tr_{{$count}}">
                                                        <?php //dd($data); ?>

                                                    <td class="c">{{ $count }}</td>
                                                    <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                                    <td class="created_by">{{$option->name}}</td>
                                                    <td class="created_from"><?php echo date('m/d/Y',
                                                            strtotime($option->created_at)); ?></td>
                                                    <td class="image_name"><a id="show-attachment-prospective"
                                                                              data-item-id="{{ $option->id }}"
                                                                              title="{{ $option->filename }}"
                                                                              style="margin: 0 auto;display: inline;cursor: pointer">{{$option->filename}}</a>
                                                    </td>


                                                        <?php $count++; ?>
                                                </tr>
                                            @endforeach
                                        </table>

                                    </div>
                                </div>
                                <br/>

                                @if (!isset($formContents['bailment_application_show_required']) || $formContents['bailment_application_show_required'] == 1)
                                    <div class="row allborder">

                                        <div class="col-md-12 header-bar"
                                             style="text-align: justify;background-color:#FF5100;color: white;">
                                            <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                                {!! $formContents['bailment_application'] ?? 'APPLICANT FOR BAILMENT FACILITY (Atleast 1 or more APPLICANT FOR BAILMENT FACILITY)' !!}
                                                <br/>


                                            </p>


                                        </div>
                                        <div class="col-md-12">
                                            <abbr> {!! $formContents['bailment_content'] ?? 'Please complete for each Director AND Ultimate Individual beneficial shareholder with greater than 25% shareholding' !!}</abbr>
                                            <table class="table table-on-create" style="width: 100%"
                                                   id="bailment_table">

                                                <thead class="thead-dark table-bordered">
                                                <tr>


                                                    <th>{!! $formContents['bailment_name'] ?? 'Name' !!}</th>
                                                    <th style="display: none;">{!! $formContents['bailment_givenname'] ?? 'Given Name/s' !!}</th>
                                                    <th>{!! $formContents['bailment_age'] ?? 'Age' !!}</th>
                                                    <th>{!! $formContents['bailment_dob'] ?? 'Date of Birth' !!}</th>
                                                    <th>{!! $formContents['bailment_driverlicence'] ?? 'Driver\'s License' !!}</th>
                                                    <th style="display: none;">{!! $formContents['bailment_driverlicence_expiry'] ?? 'Driver\'s License Expiry:' !!}</th>
                                                    <th>{!! $formContents['bailment_work'] ?? 'Work' !!}</th>
                                                    <th>{!! $formContents['bailment_mobile'] ?? 'Mobile' !!}</th>
                                                    <th>{!! $formContents['bailment_email'] ?? 'Email' !!}</th>
                                                    <th>{!! $formContents['bailment_address'] ?? 'Residential Address & Years Living There' !!}</th>
                                                    <th>{!! $formContents['bailment_dateappointed'] ?? 'Date Appointed Director' !!}</th>
                                                    <th>{!! $formContents['bailment_shareholder'] ?? 'Shareholder' !!}</th>
                                                    <th>{!! $formContents['bailment_ownership'] ?? '% Ulti-Beneficial Ownership' !!}</th>


                                                </tr>
                                                </thead>
                                                    <?php

                                                    function ageCalculator($dob) {
                                                        if ( !empty($dob)) {
                                                            $birthdate = new DateTime($dob);
                                                            $today = new DateTime('today');
                                                            $age = $birthdate->diff($today)->y;

                                                            return $age;
                                                        } else {
                                                            return 0;
                                                        }
                                                    }
                                                if (count($bailments) > 0) {

                                                    $b = 1;
                                                foreach ($bailments as $business) {

                                                    ?>
                                                <tr id="bailmentrow{{$business->id}}"
                                                    class="data-row row1 odd ui-sortable-handle"
                                                    data-id="{{$business->id}}">


                                                    <td><span
                                                            id="bailment_surname_row{{$business->id}}">{{$business->surname}}</span> {{$business->givenname}}
                                                    </td>
                                                    <td style="display: none;"
                                                        id="bailment_name_row{{$business->id}}">{{$business->givenname}}</td>
                                                    <td id="bailment_age_row{{$business->id}}">{{ageCalculator($business->dob)}}</td>
                                                    <td id="bailment_dob_row{{$business->id}}">{{$business->dob}}</td>

                                                    <td><span
                                                            id="bailment_drno_row{{$business->id}}">{{$business->drno}}</span>
                                                        ({{$business->drexpiry}})
                                                    </td>
                                                    <td style="display: none;"
                                                        id="bailment_drexpiry_row{{$business->id}}">{{$business->drexpiry}}</td>
                                                    <td id="bailment_work_row{{$business->id}}">{{$business->work}}</td>
                                                    <td id="bailment_mobile_row{{$business->id}}">{{$business->mobile}}</td>
                                                    <td id="bailment_email_row{{$business->id}}">{{$business->email}}</td>
                                                    <td><span
                                                            id="bailment_residence_row{{$business->id}}">{{$business->address}}</span> {{$business->city}} {{$business->state}} {{$business->country}} {{$business->zip}}
                                                        ({{$business->years_living}})
                                                    </td>
                                                    <td id="bailment_city_row{{$business->id}}"
                                                        style="display: none;">{{$business->city}}</td>
                                                    <td id="bailment_state_row{{$business->id}}"
                                                        style="display: none;">{{$business->state}}</td>
                                                    <td id="bailment_country_row{{$business->id}}"
                                                        style="display: none;">{{$business->country}}</td>
                                                    <td id="bailment_zip_row{{$business->id}}"
                                                        style="display: none;">{{$business->zip}}</td>
                                                    <td id="bailment_yearsliving_row{{$business->id}}"
                                                        style="display: none;">{{$business->years_living}}</td>

                                                    <td id="bailment_dateappointed_row{{$business->id}}">{{$business->dateappointed}}</td>
                                                    <td id="bailment_share_row{{$business->id}}">@if($business->share_holder == 1)
                                                            Yes
                                                        @else
                                                            No
                                                        @endif</td>
                                                    <td id="bailment_ownership_row{{$business->id}}">{{$business->ownership}}</td>


                                                </tr>


                                                    <?php $b++;
                                                }
                                                } ?>

                                            </table>
                                        </div>
                                    </div>

                                @endif


                            </div>
                        @endif
                        <div class="tab-pane fade" id="schedule" role="tabpanel" aria-labelledby="schedule-tab">


                            <div id="notes_details" class="col-md-12">
                                <div class="table-responsive">
                                    <div class="">
                                        <span><strong>Notes</strong></span>
                                        <button class="btn btn-primary back_button btn-main" href="#"
                                                id="add_new_notes">Add Note
                                        </button>
                                    </div>
                                    <br>
                                    <table class="table table-on-create" id="notes-table"
                                           style="margin-top: 30px;">
                                        <thead class="thead-dark table-bordered">
                                        <tr class="">
                                            <th width="5%"></th>
                                            <th width="3%">ID</th>
                                            <th width="10%">Date</th>
                                            <th width="20%">From</th>
                                            <th>Note</th>

                                        </tr>
                                        </thead>
                                        <?php $count = 1; ?>

                                        @foreach($notes as $value => $option)
                                            {{--  {{ dump($data[$value]) }}--}}
                                            <tr class="data-row" id="tr_{{$count}}">
                                                    <?php //dd($data); ?>
                                                <td> <?php if ($prospectivedealer->status == 'Drafted' || $prospectivedealer->status == 'Info Required'){ ?>{{--<a id="edit-notes" href="javascript:;"
                                                       data-item-id="{{ $option->id}}"
                                                       title="Edit"><i class="fas fa-edit"></i></a>--}}
                                                    &nbsp;
                                                    <a title="Delete" href="javascript:;"
                                                       onclick="return  deleteNotesRow($(this))"
                                                       id="notes-delete">
                                                        <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                    </a> <?php } ?></td>
                                                <td class="c">{{ $count }}</td>
                                                <td style="display: none;"
                                                    class="result_id">{{ $option->id}}</td>
                                                <td class="created_from"> {{ \Carbon\Carbon::parse($option->created_at,'UTC')->timezone($userTz)->format('m/d/Y') }}</td>
                                                <td class="created_by">{{$option->name}}</td>
                                                <td class="notes_desc">{{$option->notes}}</td>

                                                    <?php $count++; ?>
                                            </tr>
                                        @endforeach

                                    </table>
                                </div>
                            </div>


                            <div class="modal fade" id="add_notes" tabindex="-1" role="dialog"
                                 aria-labelledby="add_notes-label"
                                 aria-hidden="true">
                                <div class="modal-dialog modal-sm" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="add_notes-label">Add Note</h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close"><span
                                                    aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body" id="attachment-body-content">
                                            <div class="card text-white bg-dark mb-0">
                                                <!-- desc -->
                                                <div class="form-group">
                                                    <label class="col-form-label"
                                                           for="modal-input-id">Note:</label>
                                                    <textarea class="form-control rounded-0"
                                                              name="note-description"
                                                              id="note-description" rows="10"></textarea>
                                                </div><!-- /desc -->

                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-primary" id="note-submit"
                                                    data-dismiss="modal">
                                                Submit
                                            </button>
                                            <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Close
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <style type="text/css">
        /* Ensure modal content scrolls properly */
        .modal-body {
            max-height: 80vh;
            overflow-y: auto;
            padding: 15px;
        }

        /* Improve table appearance */
        #dealer_purchase {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
            background-color: #fff;
            font-size: 14px;
        }

        #dealer_purchase th,
        #dealer_purchase td {
            text-align: center;
            vertical-align: middle;
            padding: 8px;
            border: 1px solid #dee2e6;
        }

        #dealer_purchase th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        #dealer_purchase input[type="number"],
        #dealer_purchase input[type="text"] {
            width: 60px;
            text-align: center;
            border: none;
            background: transparent;
            pointer-events: none;
        }

        #dealer_purchase input[type="number"]:not([disabled]),
        #dealer_purchase input[type="text"]:not([disabled]) {
            background: #fefefe;
            border: 1px solid #ccc;
            pointer-events: auto;
        }

        #dealer_purchase input[disabled] {
            background: #f5f5f5;
        }

        /* Responsive for small screens */
        @media (max-width: 768px) {
            #dealer_purchase {
                font-size: 12px;
            }

            #dealer_purchase input {
                width: 50px;
            }
        }

    </style>

    <!--/ Modal -->
    <div class="modal fade" id="purchasePlanModal" tabindex="-1" aria-labelledby="purchasePlanModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Purchase Plan</h5>
                </div>

                <div class="modal-body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        @foreach ($boat_modules as $index => $module)
                            <li class="nav-item">
                                <a class="nav-link {{ $index == 0 ? 'active' : '' }}"
                                   id="tab-{{ $module->id }}"
                                   data-toggle="tab"
                                   href="#module-tab-{{ $module->id }}"
                                   role="tab" style="display:inline;">
                                    {{ $module->name }}
                                </a>
                                <i class="fas fa-edit ml-2 editboatmodal"
                                   style="color:#1a4d80;cursor: pointer;display:none; "
                                   id="edit-{{ $module->id }}"></i>

                            </li>
                        @endforeach
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content mt-3">
                        @foreach ($boat_modules as $index => $module)
                            <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}"
                                 id="module-tab-{{ $module->id }}">
                                <form class="purchase-plan-form" data-user-id="{{ $user->id }}"
                                      data-module-id="{{ $module->id }}">
                                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                                    <input type="hidden" name="brandboats" value="{{ $module->id }}">
                                    <input type="hidden" name="financialyear" value="{{ $year_id }}">
                                    <input type="hidden" name="boat_id" value="{{ $module->id }}">
                                    <input type="hidden" name="year_id" value="{{ $year_id }}">
                                    <input type="hidden" name="submitfrom" value="adminsubmit">

                                    <div class="purchaseplantable" id="purchaseplantable-{{ $module->id }}">
                                        Loading...
                                    </div>
                                    <small id="smalltext_{{$module->id}}"></small>
                                    <div class="mt-3 text-right">
                                        <button type="submit" class="btn btn-success">Submit</button>
                                    </div>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>




    <!-- /Attachment Modal -->
    <div class="modal fade" id="uppercontentmodal" tabindex="-1" role="dialog"
         aria-labelledby="uppercontentmodal-label" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uppercontentmodal-label">Privacy Policy</h5>

                </div>
                <div class="modal-body" id="uppercontentmodal-body-contents">

                    <div class="card text-white bg-dark mb-0">
                        <div class="card-body">


                            {!! $formContents['product_service_information'] ?? '<p><span style="font-family:Calibri;">PRODUCT LINE</span></p>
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
                            <p><span style="font-family:Calibri;">&bull;</span><span style="font-family:Calibri;">Sales and Marketing Training Tools and Events</span></p>' !!}


                        </div>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" id="read_product_service">Read</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="lowercontentmodal" tabindex="-1" role="dialog"
         aria-labelledby="lowercontentmodal-label" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="lowercontentmodal-label">Terms and Conditions</h5>

                </div>
                <div class="modal-body" id="uppercontentmodal-body-contents">

                    <div class="card text-white bg-dark mb-0">
                        <div class="card-body">

                            {!! $formContents['term_condition'] ?? '<p><span style="font-family:Calibri;">DECLARATION&nbsp;</span></p>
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
                            <p><span style="font-family:Calibri;"><br></span><span style="font-family:Calibri;">OUR&nbsp;DEALERSHIP ACKNOWLEDGEMENT&nbsp;<br>By&nbsp;submitting this application, It&rsquo;s acknowledged and agreed that&nbsp;we have&nbsp;the absolute right and discretion to appoint as a dealer such person/s as it considers being appropriate.&nbsp;</span></p>' !!}

                        </div>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" id="agreed_terms_condition">Agreed</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">

            <link
                href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                rel="stylesheet">

            <script
                src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>
            <script type="text/javascript">

                Dropzone.options.dropzone =
                    {
                        maxFiles: 10,
                        maxFilesize: 50,
                        //~ renameFile: function(file) {
                        //~ var dt = new Date();
                        //~ var time = dt.getTime();
                        //~ return time+"-"+file.name;    // to rename file name but i didn't use it. i renamed file with php in controller.
                        //~ },
                        acceptedFiles: ".jpeg,.jpg,.png,.gif,application/pdf,.mp4,.mkv,.avi,.doc, .docx",
                        addRemoveLinks: true,
                        timeout: 50000,
                        init: function () {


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
                                        url: '/prospectivedealer/DeleteAttachments/' + {{$prospectivedealer->id}},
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
                            let last_counter = $('#attachment_table tr').last().attr('id');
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
                                '<td class="created_by">' + finalDate + '</td>' +
                                '<td class="created_from">' + response.lastinsert.name + '</td>' +
                                '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-prospective" data-item-id="' + response.lastinsert.id + '" title="' + response.lastinsert.filename + '" style="margin: 0 auto;display: inline;cursor: pointer" >' + response.lastinsert.filename + '</a></td>' +
                                '</tr>';


                            $('#attachment_table').append(html);
                            //   console.log(response);
                            file.previewElement.id = response.success;

                            $('.dz-preview').remove();

                            $('#uploadModal').modal('hide');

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
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Upload File(s)</h4>
                    <button type="button" class="close" data-dismiss="modal" id="clear-dropzone"
                            aria-label="Close"><span
                            aia-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">

                    <form action="{{ route('prospectivedealer.storeDropzone') }}" method="post"
                          enctype="multipart/form-data" id="dropzone" class="dropzone">
                        @csrf
                        <div>
                            <h3>Upload Multiple Documents By Click On Box</h3>
                        </div>

                        <input type='hidden' name='prospectivedealerid' id='prospectivedealerid'
                               value="{{$prospectivedealer->user_id}}">
                        <input type='hidden' name='_token' value='{{csrf_token()}}'>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary w-100" id="clear-dropzone"
                            data-dismiss="modal">Close
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- Attachment Modal -->
    <div class="modal fade" id="add-new-modal" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Add New APPLICANT FOR BAILMENT FACILITY </h5>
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
                                    <label class="col-form-label required" for="newbailment_surname">Surname</label>
                                    <input type="text" name="newbailment_surname" class="form-control"
                                           id="newbailment_surname" required>
                                </div>
                                <!-- /desc -->
                                <!-- Take -->
                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_name">Given Name/s</label>
                                    <input type="text" name="newbailment_name" class="form-control"
                                           id="newbailment_name">
                                </div>
                                <!-- /Take -->
                                <!-- dealer_price -->
                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_age">Age</label>
                                    <input type="number" name="newbailment_age" class="form-control"
                                           id="newbailment_age" required>
                                </div>
                                <!-- /dealer_price -->
                                <!-- retail_price -->
                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_dob">Date of Birth</label>
                                    <input type="date" name="newbailment_dob" class="form-control"
                                           id="newbailment_dob" required>
                                </div>
                                <!-- /retail_price -->
                                <!-- part_number -->
                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_drno">Driver’s License
                                        No:</label>
                                    <input type="text" name="newbailment_drno" class="form-control"
                                           id="newbailment_drno" required>
                                </div>
                                <!-- /part_number -->

                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_drexpiry">Driver's License
                                        Expiry:</label>
                                    <input type="date" name="newbailment_drexpiry" class="form-control"
                                           id="newbailment_drexpiry" required>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label" for="newbailment_work">Work Telephone:</label>
                                    <input type="text" name="newbailment_work" class="form-control"
                                           id="newbailment_work" required>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_mobile">Mobile
                                        Telephone:</label>
                                    <input type="text" name="newbailment_mobile" class="form-control"
                                           id="newbailment_mobile" required>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_email">Email Address</label>
                                    <input type="text" name="newbailment_email" class="form-control"
                                           id="newbailment_email" required>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_residence">Address</label>
                                    <input type="text" name="newbailment_residence" class="form-control"
                                           id="newbailment_residence" required>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_city">City</label>
                                    <input type="text" name="newbailment_city" class="form-control"
                                           id="newbailment_city" required>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_state">State</label>
                                    <input type="text" name="newbailment_state" class="form-control"
                                           id="newbailment_state" required>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_country">Country</label>
                                    <input type="text" name="newbailment_country" class="form-control"
                                           id="newbailment_country" required>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_zip">Zip</label>
                                    <input type="number" name="newbailment_zip" class="form-control"
                                           id="newbailment_zip" required>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_yearsliving">
                                        Years Living There</label>
                                    <input type="number" name="newbailment_yearsliving" class="form-control"
                                           id="newbailment_yearsliving" required>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_dateappointed">Date
                                        Appointed Director</label>
                                    <input type="date" name="newbailment_dateappointed" class="form-control"
                                           id="newbailment_dateappointed" required>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_share">Shareholder (Yes /
                                        No)</label>
                                    <div class="form-check">
                                        <input type="radio" class="form-check-input" id="newbailment_share"
                                               name="optradio" value="Yes">Yes
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="radio" class="form-check-input" id="newbailment_share"
                                               name="optradio" value="No">No
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label required" for="newbailment_ownership">% Ultimate
                                        Beneficial Ownership:</label>
                                    <input type="number" step='0.01' name="newbailment_ownership" class="form-control"
                                           id="newbailment_ownership" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="add-submit" onclick="submitFormValidate()">
                            Submit
                        </button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>


        </div>
    </div>
    <!-- /Attachment Modal -->

    <!-- Attachment Modal -->
    <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="edit-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="edit-modal-label">Edit Applicant</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="edit-body-content">

                    <div class="card text-white bg-dark mb-0">
                        <div class="card-body">
                            <!-- desc -->
                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_surname_edit">Surname</label>
                                <input type="text" name="newbailment_surname_edit" class="form-control"
                                       id="newbailment_surname_edit" required>
                            </div>
                            <!-- /desc -->
                            <!-- Take -->
                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_name_edit">Given Name/s</label>
                                <input type="text" name="newbailment_name_edit" class="form-control"
                                       id="newbailment_name_edit">
                            </div>
                            <!-- /Take -->
                            <!-- dealer_price -->
                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_age_edit">Age</label>
                                <input type="number" name="newbailment_age_edit" class="form-control"
                                       id="newbailment_age_edit" required>
                            </div>
                            <!-- /dealer_price -->
                            <!-- retail_price -->
                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_dob_edit">Date of Birth</label>
                                <input type="date" name="newbailment_dob_edit" class="form-control"
                                       id="newbailment_dob_edit" required>
                            </div>
                            <!-- /retail_price -->
                            <!-- part_number -->
                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_drno_edit">Driver’s License
                                    No:</label>
                                <input type="text" name="newbailment_drno_edit" class="form-control"
                                       id="newbailment_drno_edit" required>
                            </div>
                            <!-- /part_number -->

                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_drexpiry_edit">Driver's License
                                    Expiry:</label>
                                <input type="date" name="newbailment_drexpiry_edit" class="form-control"
                                       id="newbailment_drexpiry_edit" required>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label" for="newbailment_work_edit">Work Telephone:</label>
                                <input type="text" name="newbailment_work_edit" class="form-control"
                                       id="newbailment_work_edit" required>
                            </div>

                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_mobile_edit">Mobile
                                    Telephone:</label>
                                <input type="text" name="newbailment_mobile_edit" class="form-control"
                                       id="newbailment_mobile_edit" required>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_email_edit">Email
                                    Address</label>
                                <input type="text" name="newbailment_email_edit" class="form-control"
                                       id="newbailment_email_edit" required>
                            </div>

                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_residence_edit">Address</label>
                                <input type="text" name="newbailment_residence_edit" class="form-control"
                                       id="newbailment_residence_edit" required>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_city_edit">City</label>
                                <input type="text" name="newbailment_city_edit" class="form-control"
                                       id="newbailment_city_edit" required>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_state_edit">State</label>
                                <input type="text" name="newbailment_state_edit" class="form-control"
                                       id="newbailment_state_edit" required>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_country_edit">Country</label>
                                <input type="text" name="newbailment_country_edit" class="form-control"
                                       id="newbailment_country_edit" required>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_zip_edit">Zip</label>
                                <input type="number" name="newbailment_zip_edit" class="form-control"
                                       id="newbailment_zip_edit" required>
                            </div>

                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_yearsliving_edit">
                                    Years Living There</label>
                                <input type="number" name="newbailment_yearsliving_edit" class="form-control"
                                       id="newbailment_yearsliving_edit" required>
                            </div>

                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_dateappointed_edit">Date
                                    Appointed Director</label>
                                <input type="date" name="newbailment_dateappointed_edit" class="form-control"
                                       id="newbailment_dateappointed_edit" required>
                            </div>
                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_share_edit">Shareholder (Yes /
                                    No)</label>

                                <div class="form-check">
                                    <input type="radio" class="form-check-input optradioyes"
                                           id="newbailment_share_edityes" name="optradioedit" value="Yes">Yes
                                    &nbsp;&nbsp;&nbsp;
                                    <input type="radio" class="form-check-input optradiono"
                                           id="newbailment_share_editno" name="optradioedit" value="No">No
                                </div>

                            </div>

                            <div class="form-group">
                                <label class="col-form-label required" for="newbailment_ownership_edit">% Ultimate
                                    Beneficial Ownership:</label>
                                <input type="number" step='0.01' name="newbailment_ownership_edit" class="form-control"
                                       id="newbailment_ownership_edit" required>
                            </div>

                            <input type="hidden" name="bailment_id_edit" class="form-control" id="bailment_id_edit"
                                   required>
                        </div>

                    </div>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="edit-submit" onclick="submitFormValidateEdit()">
                        Update
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /Attachment Modal -->

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.10/jquery.mask.js"></script>
        <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>


        <script>
            const userId = {{ $user->id }};
            const yearId = {{ $year_id }};
            const boatModules = @json($boat_modules);
            const formName = "{{ $formname }}";


            $('#purchasePlanModal').on('shown.bs.modal', function () {
                let activatedTab = false;
                let completedRequests = 0;

                boatModules.forEach(module => {
                    $.ajax({
                        url: "{{ route('users.purchaseplan') }}",
                        method: "POST",
                        data: {
                            user_id: userId,
                            boat_id: module.id,
                            year_id: yearId,
                            _token: "{{ csrf_token() }}",
                            form_name: encodeURIComponent(formName)
                        },
                        success: function (response) {
                            $('#purchaseplantable-' + module.id).html(response.html);
                            $('#smalltext_' + module.id).html(response.small_text);

                            if (!response.isQualified && !activatedTab) {
                                const tabId = '#module-tab-' + response.boat_id;
                                const tabTrigger = $('a[href="' + tabId + '"]');

                                if (tabTrigger.length > 0) {
                                    tabTrigger.tab('show');
                                    activatedTab = true;
                                }
                            }

                            if (response.isQualified) {
                                const tabId = '#module-tab-' + response.boat_id;
                                const tabTrigger = $('a[href="' + tabId + '"]');
                                tabTrigger.addClass('disabled');
                                $('#edit-' + response.boat_id).css('display', 'inline');
                            }
                        },
                        error: function (xhr) {
                            $('#purchaseplantable-' + module.id).html('<div class="text-danger">Failed to load data.</div>');
                            console.error(xhr.responseText);
                        },
                        complete: function () {
                            completedRequests++;

                            // When all AJAX calls are done, then bind the blocker
                            if (completedRequests === boatModules.length) {
                                bindTabSwitchBlocker();
                            }
                        }
                    });
                });
            });


            function bindTabSwitchBlocker() {
                $('a[data-toggle="tab"]').off('show.bs.tab').on('show.bs.tab', function (e) {
                    const fromTabId = $(e.relatedTarget).attr('href'); // e.g. #module-tab-123

                    if (!fromTabId) return;

                    const assigned = $(`${fromTabId} input[name="assigned_value_product"]`).val();
                    const allQuarter = $(`${fromTabId} #allquarter`).val();

                    if (parseInt(allQuarter) < parseInt(assigned)) {
                        e.preventDefault(); // ❌ block tab switch
                        alert(`Tab switch blocked.\nReason: Assigned product value (${assigned}) and sum of all quarters (${allQuarter}) do not match.`);
                    }
                });
            }

            // Activate tab on edit icon click
            $(document).on('click', '.editboatmodal', function () {
                const boatId = $(this).attr('id').replace('edit-', '');
                const tabLink = $('#tab-' + boatId);
                const tabPane = $('#module-tab-' + boatId);
                // Get the currently active tab pane
                const currentTabPane = $('#purchasePlanModal .tab-pane.active');

                const assignedVal = currentTabPane.find('input[name="assigned_value_product"]').val();
                const allQuarterVal = currentTabPane.find('#allquarter').val();

                // Convert to integers for safe comparison
                const assigned = parseInt(assignedVal) || 0;
                const allQuarter = parseInt(allQuarterVal) || 0;

                if (allQuarter < assigned) {
                    // 🚫 Block tab switching
                    alert(`Tab switch blocked.\nReason: Planned total (${allQuarter}) must be Greater than or Equal to  assigned value (${assigned}).`);
                    return;
                }

                // ✅ Proceed with tab switch using Bootstrap's tab API
                // Activate tab
                $('#purchasePlanModal .nav-link').removeClass('active');
                $('#purchasePlanModal .tab-pane').removeClass('active show');

                tabLink.addClass('active');
                tabPane.addClass('active show');

            });


        </script>

        <script type="text/javascript">
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).on('click', "#purchaseplanmodal_checkbox", function () {
                if ($(this).is(':checked')) {
                    var options = {
                        backdrop: 'static',
                        keyboard: false
                    };
                    $('#purchasePlanModal').modal(options);
                }
            });

            // On modal close: uncheck and disable (grey out) the checkbox
            $('#purchasePlanModal').on('hidden.bs.modal', function () {
                const $checkbox = $('#purchaseplanmodal_checkbox');
                //$checkbox.prop('checked', false);
                $checkbox.prop('disabled', true); // Greys out
            });


            $(document).ready(function () {


                $(document).on('keyup mouseup', "#monthly input", function (e) {
                    e.preventDefault();

                    var $container = $(this).closest('.purchaseplantable');

                    var classname = $(this).attr('class');
                    var idname = $(this).attr('id');

                    var fields = classname.split('_');
                    var sum = 0;
                    var rowsum = 0;

                    $container.find("." + classname).each(function () {
                        if (!isNaN(this.value) && this.value.length != 0) {
                            sum += parseFloat(this.value);
                        }
                    });

                    $container.find("#" + fields[0] + "_total").val(sum.toFixed(0));

                    $container.find('#monthly input[id^="' + idname + '"]').each(function () {
                        if (!isNaN(this.value) && this.value.length != 0) {
                            rowsum += parseFloat(this.value);
                        }
                    });

                    $container.find("#" + idname + "_total").val(rowsum.toFixed(0));

                    var monthlytotal = 0;
                    $container.find(".rowall").each(function () {
                        if (!isNaN(this.value) && this.value.length != 0) {
                            monthlytotal += parseFloat(this.value);
                        }
                    });

                    $container.find("#rowall_total").val(monthlytotal.toFixed(0));

                    var quarter1 =
                        (parseInt($container.find("#row2_total").val()) || 0) +
                        (parseInt($container.find("#row3_total").val()) || 0) +
                        (parseInt($container.find("#row4_total").val()) || 0);

                    var quarter2 =
                        (parseInt($container.find("#row5_total").val()) || 0) +
                        (parseInt($container.find("#row6_total").val()) || 0) +
                        (parseInt($container.find("#row7_total").val()) || 0);

                    var quarter3 =
                        (parseInt($container.find("#row8_total").val()) || 0) +
                        (parseInt($container.find("#row9_total").val()) || 0) +
                        (parseInt($container.find("#row10_total").val()) || 0);

                    var quarter4 =
                        (parseInt($container.find("#row11_total").val()) || 0) +
                        (parseInt($container.find("#row12_total").val()) || 0) +
                        (parseInt($container.find("#row13_total").val()) || 0);

                    $container.find("#firstquarter").val(quarter1);
                    $container.find("#secondquarter").val(quarter2);
                    $container.find("#thirdquarter").val(quarter3);
                    $container.find("#fourthquarter").val(quarter4);

                    var allquarter = quarter1 + quarter2 + quarter3 + quarter4;
                    $container.find("#allquarter").val(allquarter);
                });


                // Handle AJAX form submission
                $('.purchase-plan-form').on('submit', function (e) {
                    e.preventDefault();

                    let $form = $(this);
                    let userId = $form.data('user-id');

                    // Construct form data
                    let formData = $form.serialize() +
                        '&_token=' + $('meta[name="csrf-token"]').attr('content') +
                        '&form_name=' + encodeURIComponent("{{ $formname }}"); // Make sure form name is escaped

                    $.ajax({
                        url: '/users/update/purchaseplan/' + userId,
                        method: 'POST',
                        data: formData,
                        success: function (res) {
                            if (res.success === false) {
                                // Show backend validation error
                                alert(res.message);

                                const tabId = '#module-tab-' + res.boat_id;
                                const tabTrigger = $('a[href="' + tabId + '"]');

                                if (tabTrigger.length > 0) {
                                    console.log("Trying to activate tab:", tabId);

                                    tabTrigger.tab('show'); // ✅ proper tab activation
                                    activatedTab = true;
                                } else {
                                    console.warn('Tab trigger not found for:', tabId);
                                }
                                if (res.boat_id === res.previous_boat_id) {

                                } else {

                                    const tabId = '#module-tab-' + res.previous_boat_id;
                                    const tabTrigger = $('a[href="' + tabId + '"]');
                                    tabTrigger.addClass('disabled');
                                    $('#edit-' + res.previous_boat_id).css('display', 'inline');
                                }
                            } else {
                                alert(res.message || 'Purchase Plan saved successfully!');
                                // Optionally refresh UI or close modal


                                $form.closest('.modal').modal('hide');
                            }
                        },
                        error: function (xhr) {
                            // Try to extract Laravel validation error or fallback
                            let errorMsg = 'Error saving purchase plan.';
                            try {
                                const json = JSON.parse(xhr.responseText);
                                if (json?.message) errorMsg = json.message;
                            } catch (e) {
                                // Not JSON
                            }
                            alert(errorMsg);
                            console.error(xhr.responseText);
                        }
                    });
                });


                $(document).on('click', "#read_product_service", function () {

                    const productServiceHtml = {!! json_encode($formContents['product_service_information']) !!};

                    $.ajax({
                        url: '/users/update/serviceterms',
                        method: 'POST',
                        data: {
                            user_id: "{{ $user->id }}",
                            prospective_id: "{{ $prospectivedealer->id }}",
                            read_product_service: productServiceHtml
                        },
                        success: function (res) {
                            // Optional: Show success message
                            /// alert('Purchase Plan saved successfully!');
                            $('#uppercontentmodal').modal('hide'); // Replace with actual modal ID
                            const $checkbox = $('#uppercontent');
                            //$checkbox.prop('checked', false);
                            $checkbox.prop('disabled', true); // Greys out
                        },
                        error: function (xhr) {
                            alert('Error saving purchase plan.');
                            console.error(xhr.responseText);
                        }
                    });
                })

                $(document).on('click', "#agreed_terms_condition", function () {

                    const productServiceHtml = {!! json_encode($formContents['term_condition']) !!};
                    $.ajax({
                        url: '/users/update/serviceterms',
                        method: 'POST',
                        data: {
                            user_id: "{{ $user->id }}",
                            prospective_id: "{{ $prospectivedealer->id }}",
                            terms_condition: productServiceHtml
                        },
                        success: function (res) {
                            // Optional: Show success message
                            // alert('Purchase Plan saved successfully!');
                            $('#lowercontentmodal').modal('hide'); // Replace with actual modal ID
                            const $checkbox = $('#lowercontent');
                            //$checkbox.prop('checked', false);
                            $checkbox.prop('disabled', true); // Greys out
                        },
                        error: function (xhr) {
                            alert('Error saving purchase plan.');
                            console.error(xhr.responseText);
                        }
                    });
                })
            });


            function submitFormValidate() {
                var re = /^\w+([-+.'][^\s]\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)*$/;


                var surname = $('#newbailment_surname').val();
                var givenname = $('#newbailment_name').val();
                var age = $('#newbailment_age').val();
                var dob = $('#newbailment_dob').val();
                var drivingno = $('#newbailment_drno').val();
                var drivingexpiry = $('#newbailment_drexpiry').val();
                var work = $('#newbailment_work').val();
                var mobile = $('#newbailment_mobile').val();
                var bailmentemail = $('#newbailment_email').val();
                var residence = $('#newbailment_residence').val();

                var city = $('#newbailment_city').val();
                var state = $('#newbailment_state').val();
                var country = $('#newbailment_country').val();
                var zip = $('#newbailment_zip').val();
                var years_living = $('#newbailment_yearsliving').val();

                var dateappointed = $('#newbailment_dateappointed').val();

                var ownership = $('#newbailment_ownership').val();

                var share = $('input[name=optradio]').filter(':checked').val();


                var emailFormat = re.test($("#newbailment_email").val()); // This return result in Boolean type

                if (surname.trim() == '') {
                    alert('Please enter your Surname.');
                    $('#newbailment_surname').focus();
                    return false;
                } else if (givenname.trim() == '') {
                    alert('Please enter your Given Name/s.');
                    $('#newbailment_name').focus();
                    return false;
                } else if (age.trim() == '') {
                    alert('Please enter your Age.');
                    $('#newbailment_age').focus();
                    return false;
                } else if (dob.trim() == '') {
                    alert('Please enter your  Date of Birth .');
                    $('#newbailment_dob').focus();
                    return false;
                } else if (drivingno.trim() == '') {
                    alert('Please enter your  Driver’s License No: ');
                    $('#newbailment_drno').focus();
                    return false;
                } else if (drivingexpiry.trim() == '') {
                    alert('Please enter your  Driver\'s License Expiry');
                    $('#newbailment_drexpiry').focus();
                    return false;
                } else if (mobile.trim() == '') {
                    alert('Please enter your Mobile Telephone.');
                    $('#newbailment_mobile').focus();
                    return false;
                } else if (!emailFormat) {
                    alert('Please enter valid email.');
                    $('#newbailment_email').focus();
                    return false;
                } else if (residence.trim() == '') {
                    alert('Please enter your  Address');
                    $('#newbailment_residence').focus();
                    return false;
                } else if (city.trim() == '') {
                    alert('Please enter your  City');
                    $('#newbailment_city').focus();
                    return false;
                } else if (state.trim() == '') {
                    alert('Please enter your  State');
                    $('#newbailment_state').focus();
                    return false;
                } else if (country.trim() == '') {
                    alert('Please enter your  Country');
                    $('#newbailment_country').focus();
                    return false;
                } else if (zip.trim() == '') {
                    alert('Please enter your  Zip');
                    $('#newbailment_zip').focus();
                    return false;
                } else if (years_living.trim() == '') {
                    alert('Please enter your  Years Living There');
                    $('#newbailment_yearsliving').focus();
                    return false;
                } else if (dateappointed.trim() == '') {
                    alert('Please enter your  Date Appointed Director ');
                    $('#newbailment_dateappointed').focus();
                    return false;
                } else if (typeof share === "undefined") {
                    alert('Please check  Shareholder (Yes / No) .');
                    $('#newbailment_share').focus();
                    return false;
                } else if (ownership.trim() == '') {
                    alert('Please enter  % Ultimate Beneficial Ownership: ');
                    $('#newbailment_ownership').focus();
                    return false;
                } else {


                    $.ajax({
                        url: "{{url('/prospective/savebailment')}}",
                        type: "POST",
                        data: {
                            prospective_id: {{$prospectivedealer->id}},
                            user_id: {{$prospectivedealer->user_id}},
                            surname: surname,
                            givenname: givenname,
                            age: age,
                            dob: dob,
                            drno: drivingno,
                            drexpiry: drivingexpiry,
                            work: work,
                            mobile: mobile,
                            email: bailmentemail,
                            address: residence,
                            city: city,
                            state: state,
                            country: country,
                            zip: zip,
                            years_living: years_living,
                            dateappointed: dateappointed,
                            share_holder: share,
                            ownership: ownership,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            var table = document.getElementById("bailment_table");
                            var table_len = (table.rows.length) - 1;
                            if (table_len == 0) {
                                table_len = table_len + 1;
                            }

                            console.log(table_len);
                            var row = table.insertRow(table_len).outerHTML = "<tr id='bailmentrow" + res + "'>" +
                                "<td><a id='edit-item' data-item-id='" + res + "' style='margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;' title='Edit'><i class='fas fa-edit'></i></a> <i title='Delete' style='color: red;' class='fas fa-trash' type='button' onclick='deletebailment_row(" + res + ")'></i></td>" +
                                "<td><span id='bailment_surname_row" + res + "'>" + surname + "</span>  " + givenname + "</td>" +
                                "<td style='display: none;' id='bailment_name_row" + res + "'>" + givenname + "</td>" +
                                "<td id='bailment_age_row" + res + "'>" + age + "</td>" +
                                "<td id='bailment_dob_row" + res + "'>" + dob + "</td>" +
                                "<td><span id='bailment_drno_row" + res + "'" + drivingno + "</span> " + drivingexpiry + "</td>" +
                                "<td style='display: none;' id='bailment_drexpiry_row" + res + "'>" + drivingexpiry + "</td>" +
                                "<td id='bailment_work_row" + res + "'>" + work + "</td>" +

                                "<td id='bailment_mobile_row" + res + "'>" + mobile + "</td>" +
                                "<td id='bailment_email_row" + res + "'>" + bailmentemail + "</td>" +
                                "<td><span id='bailment_residence_row" + res + "'>" + residence + "</span> " + city + " " + state + " " + country + " " + zip + " (" + years_living + ")</td>" +

                                "<td id='bailment_city_row" + res + "' style='display: none;'>" + city + "</td>" +
                                "<td id='bailment_state_row" + res + "' style='display: none;'>" + state + "</td>" +
                                "<td id='bailment_country_row" + res + "' style='display: none;'>" + country + "</td>" +
                                "<td id='bailment_zip_row" + res + "'style='display: none;'>" + zip + "</td>" +
                                "<td id='bailment_yearsliving_row" + res + "' style='display: none;'>" + years_living + "</td>" +


                                "<td id='bailment_dateappointed_row" + res + "'>" + dateappointed + "</td>" +
                                "<td id='bailment_share_row" + res + "'>" + share + "</td>" +
                                "<td id='bailment_ownership_row" + res + "'>" + ownership + "</td></tr>";


                            $('#newbailment_surname').val('');
                            $('#newbailment_name').val('');
                            $('#newbailment_age').val('');
                            $('#newbailment_dob').val('');
                            $('#newbailment_drno').val('');
                            $('#newbailment_drexpiry').val('');
                            $('#newbailment_work').val('');
                            $('#newbailment_mobile').val('');
                            $('#newbailment_email').val('');
                            $('#newbailment_residence').val('');
                            $('#newbailment_city').val('');
                            $('#newbailment_state').val('');
                            $('#newbailment_country').val('');
                            $('#newbailment_zip').val('');
                            $('#newbailment_yearsliving').val('');
                            $('#newbailment_dateappointed').val('');
                            $('#newbailment_share').val('');
                            $('#newbailment_ownership').val('');

                            $('#add-new-modal').modal('hide');
                        }
                    });


                }
            }

            function submitFormValidateEdit() {
                var re = /^\w+([-+.'][^\s]\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)*$/;


                var surname = $('#newbailment_surname_edit').val();
                var givenname = $('#newbailment_name_edit').val();
                var age = $('#newbailment_age_edit').val();
                var dob = $('#newbailment_dob_edit').val();
                var drivingno = $('#newbailment_drno_edit').val();
                var drivingexpiry = $('#newbailment_drexpiry_edit').val();
                var work = $('#newbailment_work_edit').val();
                var mobile = $('#newbailment_mobile_edit').val();
                var bailmentemail = $('#newbailment_email_edit').val();
                var residence = $('#newbailment_residence_edit').val();

                var city = $('#newbailment_city_edit').val();
                var state = $('#newbailment_state_edit').val();
                var country = $('#newbailment_country_edit').val();
                var zip = $('#newbailment_zip_edit').val();
                var years_living = $('#newbailment_yearsliving_edit').val();

                var dateappointed = $('#newbailment_dateappointed_edit').val();

                var ownership = $('#newbailment_ownership_edit').val();
                var share = $('input[name=optradioedit]').filter(':checked').val();

                var emailFormat = re.test($("#newbailment_email_edit").val()); // This return result in Boolean type

                var bailment_id = $('#bailment_id_edit').val();
                if (surname.trim() == '') {
                    alert('Please enter your Surname.');
                    $('#newbailment_surname_edit').focus();
                    return false;
                } else if (givenname.trim() == '') {
                    alert('Please enter your Given Name/s.');
                    $('#newbailment_name_edit').focus();
                    return false;
                } else if (age.trim() == '') {
                    alert('Please enter your Age.');
                    $('#newbailment_age_edit').focus();
                    return false;
                } else if (dob.trim() == '') {
                    alert('Please enter your  Date of Birth .');
                    $('#newbailment_dob_edit').focus();
                    return false;
                } else if (drivingno.trim() == '') {
                    alert('Please enter your  Driver’s License No: ');
                    $('#newbailment_drno_edit').focus();
                    return false;
                } else if (drivingexpiry.trim() == '') {
                    alert('Please enter your  Driver\'s License Expiry');
                    $('#newbailment_drexpiry_edit').focus();
                    return false;
                } else if (mobile.trim() == '') {
                    alert('Please enter your Mobile Telephone.');
                    $('#newbailment_mobile_edit').focus();
                    return false;
                } else if (!emailFormat) {
                    alert('Please enter valid email.');
                    $('#newbailment_email_edit').focus();
                    return false;
                } else if (residence.trim() == '') {
                    alert('Please enter your  Address');
                    $('#newbailment_residence_edit').focus();
                    return false;
                } else if (city.trim() == '') {
                    alert('Please enter your  City');
                    $('#newbailment_city_edit').focus();
                    return false;
                } else if (state.trim() == '') {
                    alert('Please enter your  State');
                    $('#newbailment_state_edit').focus();
                    return false;
                } else if (country.trim() == '') {
                    alert('Please enter your  Country');
                    $('#newbailment_country_edit').focus();
                    return false;
                } else if (zip.trim() == '') {
                    alert('Please enter your  Zip');
                    $('#newbailment_zip_edit').focus();
                    return false;
                } else if (years_living.trim() == '') {
                    alert('Please enter your  Years Living There');
                    $('#newbailment_yearsliving_edit').focus();
                    return false;
                } else if (dateappointed.trim() == '') {
                    alert('Please enter your  Date Appointed Director ');
                    $('#newbailment_dateappointed_edit').focus();
                    return false;
                } else if (share.trim() == '') {
                    alert('Please check  Shareholder (Yes / No) .');
                    $('#newbailment_share_edit').focus();
                    return false;
                } else if (ownership.trim() == '') {
                    alert('Please enter  % Ultimate Beneficial Ownership: ');
                    $('#newbailment_ownership_edit').focus();
                    return false;
                } else {


                    $.ajax({
                        url: "{{url('/prospective/editbailment')}}",
                        type: "POST",
                        data: {
                            bailement_id: bailment_id,
                            prospective_id: {{$prospectivedealer->id}},
                            user_id: {{$prospectivedealer->user_id}},
                            surname: surname,
                            givenname: givenname,
                            age: age,
                            dob: dob,
                            drno: drivingno,
                            drexpiry: drivingexpiry,
                            work: work,
                            mobile: mobile,
                            email: bailmentemail,
                            address: residence,
                            city: city,
                            state: state,
                            country: country,
                            zip: zip,
                            years_living: years_living,
                            dateappointed: dateappointed,
                            share_holder: share,
                            ownership: ownership,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            var table = document.getElementById("bailment_table");
                            var table_len = (table.rows.length) - 1;
                            $("#bailmentrow" + bailment_id).html(
                                "<td><a id='edit-item' data-item-id='" + bailment_id + "' style='margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;' title='Edit'><i class='fas fa-edit'></i></a> <i title='Delete' style='color: red;' class='fas fa-trash' type='button' onclick='deletebailment_row(" + bailment_id + ")'></i></td>" +
                                "<td><span id='bailment_surname_row" + bailment_id + "'>" + surname + "</span> " + givenname + "</td>" +
                                "<td style='display: none;' id='bailment_name_row" + bailment_id + "'>" + givenname + "</td>" +
                                "<td id='bailment_age_row" + bailment_id + "'>" + age + "</td>" +
                                "<td id='bailment_dob_row" + bailment_id + "'>" + dob + "</td>" +
                                "<td><span id='bailment_drno_row" + bailment_id + "'>" + drivingno + "</span> " + drivingexpiry + "</td>" +
                                "<td  style='display: none;' id='bailment_drexpiry_row" + bailment_id + "'>" + drivingexpiry + "</td>" +
                                "<td id='bailment_work_row" + bailment_id + "'>" + work + "</td>" +

                                "<td id='bailment_mobile_row" + bailment_id + "'>" + mobile + "</td>" +
                                "<td id='bailment_email_row" + bailment_id + "'>" + bailmentemail + "</td>" +

                                "<td><span id='bailment_residence_row" + bailment_id + "'>" + residence + "</span> " + city + " " + state + " " + country + " " + zip + " (" + years_living + ")</td>" +

                                "<td id='bailment_city_row" + bailment_id + "' style='display: none;'>" + city + "</td>" +
                                "<td id='bailment_state_row" + bailment_id + "' style='display: none;'>" + state + "</td>" +
                                "<td id='bailment_country_row" + bailment_id + "' style='display: none;'>" + country + "</td>" +
                                "<td id='bailment_zip_row" + bailment_id + "'style='display: none;'>" + zip + "</td>" +
                                "<td id='bailment_yearsliving_row" + bailment_id + "' style='display: none;'>" + years_living + "</td>" +


                                "<td id='bailment_dateappointed_row" + bailment_id + "'>" + dateappointed + "</td>" +
                                "<td id='bailment_share_row" + bailment_id + "'>" + share + "</td>" +
                                "<td id='bailment_ownership_row" + bailment_id + "'>" + ownership + "</td></tr>");


                            $('#newbailment_surname_edit').val('');
                            $('#newbailment_name_edit').val('');
                            $('#newbailment_age_edit').val('');
                            $('#newbailment_dob_edit').val('');
                            $('#newbailment_drno_edit').val('');
                            $('#newbailment_drexpiry_edit').val('');
                            $('#newbailment_work_edit').val('');
                            $('#newbailment_mobile_edit').val('');
                            $('#newbailment_email_edit').val('');
                            $('#newbailment_residence_edit').val('');
                            $('#newbailment_city_edit').val('');
                            $('#newbailment_state_edit').val('');
                            $('#newbailment_country_edit').val('');
                            $('#newbailment_zip_edit').val('');
                            $('#newbailment_yearsliving_edit').val('');
                            $('#newbailment_dateappointed_edit').val('');
                            $('#newbailment_share_edit').val('');
                            $('#newbailment_ownership_edit').val('');
                            $('#edit-modal').modal('hide');
                        }
                    });


                }
            }

            function deleteAttachmentRow(_this, options, count) {

                var conf = confirm("Are you sure you want to Delete Attachment ?");

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var attachment_id = row.children(".result_id").text();


                    $(_this).closest('tr').remove();


                    $.ajax({
                        url: '/parospective/delete-attachment',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'attachment_id': attachment_id,
                            'user_id': {{$prospectivedealer->user_id}},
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


            $("#drafted").click(function () {

                $("#actionnew").val("later");
                //   $("form").validate( {onsubmit: false });
                document.getElementById('prospective_dealer').submit();
            });

            $('form:not(.purchase-plan-form)').on('submit', function (e) {

                var submitaction = ($("#actionnew").val());

                e.preventDefault();

                if (submitaction !== "later") {

                    var n = $("input:checked[name='physical_facilities_locatons[]").length;


                    if (n < 1) {
                        alert("Please Check at least one Check Box in Locations");
                        $('#physical_facilities_locatons').focus();
                        return false;
                    }

                    /*if ($('#physical_facilities_locatons').filter(':checked').length < 1) {
                        alert("Please Check at least one Check Box in Locations");
                        $('#physical_facilities_locatons').focus();
                        return false;
                    }*/
                    // do validation here
                    var datatable = document.getElementById("data_table");
                    var datatable_len = (datatable.rows.length);

                    var performancetable = document.getElementById("performance_table");
                    var performancetable_len = (performancetable.rows.length);

                    var attachmenttable = document.getElementById("attachment_table");
                    var attachmenttable_len = (attachmenttable.rows.length);

                    var bailmenttable = document.getElementById("bailment_table");
                    var bailmenttable_len = (bailmenttable.rows.length);


                    if (datatable_len == 2) {
                        alert('PREVIOUS BUSINESS EXPERIENCE (including non‐Marine) At least one entry is MANDATORY');
                        $('#new_employer').focus();
                        return false;
                    }

                    if (performancetable_len == 3) {
                        alert('Performance other brands At least one entry is MANDATORY');
                        $('#new_year').focus();
                        return false;
                    }

                    if (attachmenttable_len == 1) {
                        alert('Please provide your proposed business plan in support of your application as an attachment.');

                        $('#add-item').focus();
                        return false;
                    }

                    if (bailmenttable_len == 1) {
                        alert('APPLICANT FOR BAILMENT FACILITY At least one entry is MANDATORY');
                        $('#add-bailment').focus();
                        return false;
                    }

                    $("#actionnew").val("save");

                    document.getElementById('prospective_dealer').submit();

                    return true;
                }
            });


            $(function () {
                $("input[type=checkbox][id^=bailment_share_row]").on('change', function () {
                    var isChecked = $(this).is(':checked');

                    if (isChecked)
                        $(this).val(1);
                    else {
                        $(this).val(0);
                    }
                    //alert($hiddenInput.val());
                });
            });

            $(document).on('click', '#show-attachment-prospective', function () {


                //console.log($(this).data('itemId'));
                var attachment_id = $(this).data('itemId');
                $.ajax({
                    url: "{{url('prospectivedealer/GetAttachments')}}",
                    type: "POST",
                    data: {
                        attachment_id: attachment_id,
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        window.open(res, '_blank');
                    }
                });
            });

            $(document).on('click', "#add-item", function () {
                var options = {
                    'backdrop': 'static'
                };
                $('#uploadModal').modal(options)
            })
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
            $(document).ready(function () {


                $('#edit-modal').on('show.bs.modal', function () {
                    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");


                    // get the data
                    var bailment_id = el.data('item-id');
                    console.log($('#bailment_name_row' + bailment_id).text());

                    $('#newbailment_surname_edit').val($('#bailment_surname_row' + bailment_id).text());

                    $('#newbailment_name_edit').val($('#bailment_name_row' + bailment_id).text());
                    $('#newbailment_age_edit').val($('#bailment_age_row' + bailment_id).text());
                    $('#newbailment_dob_edit').val($('#bailment_dob_row' + bailment_id).text());
                    $('#newbailment_drno_edit').val($('#bailment_drno_row' + bailment_id).text());
                    $('#newbailment_drexpiry_edit').val($('#bailment_drexpiry_row' + bailment_id).text());
                    $('#newbailment_work_edit').val($('#bailment_work_row' + bailment_id).text());
                    $('#newbailment_mobile_edit').val($('#bailment_mobile_row' + bailment_id).text());
                    $('#newbailment_email_edit').val($('#bailment_email_row' + bailment_id).text());
                    $('#newbailment_residence_edit').val($('#bailment_residence_row' + bailment_id).text());

                    $('#newbailment_city_edit').val($('#bailment_city_row' + bailment_id).text());
                    $('#newbailment_state_edit').val($('#bailment_state_row' + bailment_id).text());
                    $('#newbailment_country_edit').val($('#bailment_country_row' + bailment_id).text());
                    $('#newbailment_zip_edit').val($('#bailment_zip_row' + bailment_id).text());
                    $('#newbailment_yearsliving_edit').val($('#bailment_yearsliving_row' + bailment_id).text());

                    $('#newbailment_dateappointed_edit').val($('#bailment_dateappointed_row' + bailment_id).text());
                    var share = $('#bailment_share_row' + bailment_id).text();

                    if (share.trim() == "Yes") {
                        $('#newbailment_share_edityes').prop('checked', true);
                    } else {
                        $('#newbailment_share_editno').prop('checked', true);
                    }


                    $('#newbailment_ownership_edit').val($('#bailment_ownership_row' + bailment_id).text());
                    $('#bailment_id_edit').val(bailment_id);


                });

                // on modal hide
                $('#edit-modal').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                    $("#edit-form").trigger("reset");
                });

            });

            $(document).on('click', "#add-bailment", function () {
                var options = {
                    'backdrop': 'static'

                };
                $('#add-new-modal').modal(options)
            })

            var acn = $('option:selected').val();


            if (acn == "ACN") {

                $('.companyacnabn').css('display', 'block');

                $(".companyacnabn").mask("000 000 000", {
                    onChange: function () {
                        // console.log($('.companyacnabn').val());
                    }
                });

            }
            if (acn == "ABN") {
                $('.companyacnabn').css('display', 'block');
                $(".companyacnabn").mask("00 000 000 000", {
                    onChange: function () {
                        // console.log($('.companyacnabn').val());
                    }
                });
            }
            if (acn == "") {

                $('.companyacnabn').css('display', 'none');
            }


            $("#company_acn_abn").change(function () {
                var acn = $('option:selected').val();

                if (acn == "ACN") {

                    $('.companyacnabn').css('display', 'block');

                    $(".companyacnabn").mask("000 000 000", {
                        onChange: function () {
                            //   console.log($('.companyacnabn').val());
                        }
                    });

                }
                if (acn == "ABN") {

                    $('.companyacnabn').css('display', 'block');
                    $(".companyacnabn").mask("00 000 000 000", {
                        onChange: function () {
                            //  console.log($('.companyacnabn').val());
                        }
                    });
                }
                if (acn == "") {

                    $('.companyacnabn').css('display', 'none');
                }
            });


            $(document).on('change', "input[name^='uppercontent']", function () {

                if ($('#uppercontent').is(':checked')) {

                    var options = {
                        'backdrop': 'static',
                        keyboard: false
                    };
                    $('#uppercontentmodal').modal(options)

                } else {

                }
            });

            $(document).on('change', "input[name^='lowercontent']", function () {

                if ($('#lowercontent').is(':checked')) {

                    var options = {
                        'backdrop': 'static',
                        keyboard: false
                    };
                    $('#lowercontentmodal').modal(options)

                } else {

                }
            });

            function delete_row(no) {
                document.getElementById("row" + no + "").outerHTML = "";
            }

            function deleteperformance_row(no) {
                document.getElementById("perform" + no + "").outerHTML = "";
            }

            function deletebailment_row(no) {

                if (confirm("Are you sure you want to Delete")) {
                    $.ajax({
                        url: "{{url('/prospective/deletebailment')}}",
                        type: "POST",
                        data: {
                            prospective_id: {{$prospectivedealer->id}},
                            id: no,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            document.getElementById("bailmentrow" + no + "").outerHTML = "";
                        }
                    });
                }


            }

            function add_row() {

                @if (!isset($formContents['previous_business_employer_show_required']) || $formContents['previous_business_employer_show_required'] == 1)
                var new_employer = document.getElementById("new_employer").value;
                @endif
                @if (!isset($formContents['previous_business_position_show_required']) || $formContents['previous_business_position_show_required'] == 1)
                var new_position = document.getElementById("new_position").value;
                @endif
                @if (!isset($formContents['previous_business_period_show_required']) || $formContents['previous_business_period_show_required'] == 1)
                var new_period = document.getElementById("new_period").value;
                @endif
                @if (!isset($formContents['previous_business_city_show_required']) || $formContents['previous_business_city_show_required'] == 1)
                var new_city = document.getElementById("new_city").value;
                @endif
                @if (!isset($formContents['previous_business_reason_show_required']) || $formContents['previous_business_reason_show_required'] == 1)
                var new_reason = document.getElementById("new_reason").value;
                @endif

                /*<i title='Edit' id='edit_button"+table_len+"'  class='fas fa-edit' type='button' onclick='edit_row("+table_len+")'></i>*/
                var table = document.getElementById("data_table");
                var table_len = (table.rows.length) - 1;
                var row = table.insertRow(table_len).outerHTML = "<tr id='row" + table_len + "'>" +
                    @if (!isset($formContents['previous_business_employer_show_required']) || $formContents['previous_business_employer_show_required'] == 1)
                        "<td id='employer_row" + table_len + "'><input type='text' class='form-control' id='employer_row' name='employer_row[]' value='" + new_employer + "' required></td>" +
                    @endif
                        @if (!isset($formContents['previous_business_position_show_required']) || $formContents['previous_business_position_show_required'] == 1)
                        "<td id='position_row" + table_len + "'><input type='text' class='form-control' id='position_row' name='position_row[]' value='" + new_position + "' required></td>" +
                    @endif
                        @if (!isset($formContents['previous_business_period_show_required']) || $formContents['previous_business_period_show_required'] == 1)
                        "<td id='period_row" + table_len + "'><input type='text' class='form-control' id='period_row' name='period_row[]' value='" + new_period + "' required></td>" +
                    @endif
                        @if (!isset($formContents['previous_business_city_show_required']) || $formContents['previous_business_city_show_required'] == 1)
                        "<td id='city_row" + table_len + "'><input type='text' class='form-control' id='city_row' name='city_row[]' value='" + new_city + "' required></td>" +
                    @endif
                        @if (!isset($formContents['previous_business_reason_show_required']) || $formContents['previous_business_reason_show_required'] == 1)
                        "<td id='reason_row" + table_len + "'><input type='text' class='form-control' id='reason_row' name='reason_row[]' value='" + new_reason + "' required></td>" +
                    @endif
                        "<td>  <i title='Delete' style='color: red;' class='fas fa-trash' type='button' onclick='delete_row(" + table_len + ")'></i></td></tr>";

                document.getElementById("new_employer").value = "";
                document.getElementById("new_position").value = "";
                document.getElementById("new_period").value = "";
                document.getElementById("new_city").value = "";
                document.getElementById("new_reason").value = "";
            }

            function edit_row(no) {
                document.getElementById("edit_button" + no).style.display = "none";
                document.getElementById("save_button" + no).style.display = "block";

                var employer = document.getElementById("employer_row" + no);
                var position = document.getElementById("position_row" + no);
                var period = document.getElementById("period_row" + no);
                var city = document.getElementById("city_row" + no);
                var reason = document.getElementById("reason_row" + no);

                var employer_data = employer.innerHTML;
                var position_data = position.innerHTML;
                var period_data = period.innerHTML;
                var city_data = city.innerHTML;
                var reason_data = reason.innerHTML;

                employer.innerHTML = "<input type='text' id='employer_text" + no + "' value='" + employer_data + "'>";
                position.innerHTML = "<input type='text' id='position_text" + no + "' value='" + position_data + "'>";
                period.innerHTML = "<input type='text' id='period_text" + no + "' value='" + period_data + "'>";
                city.innerHTML = "<input type='text' id='city_text" + no + "' value='" + city_data + "'>";
                reason.innerHTML = "<input type='text' id='reason_text" + no + "' value='" + reason_data + "'>";
            }

            function save_row(no) {
                var employer_val = document.getElementById("employer_text" + no).value;
                var position_val = document.getElementById("position_text" + no).value;
                var period_val = document.getElementById("period_text" + no).value;
                var city_val = document.getElementById("city_text" + no).value;
                var reason_val = document.getElementById("reason_text" + no).value;

                document.getElementById("employer_row" + no).innerHTML = employer_val;
                document.getElementById("position_row" + no).innerHTML = position_val;
                document.getElementById("period_row" + no).innerHTML = period_val;
                document.getElementById("city_row" + no).innerHTML = city_val;
                document.getElementById("reason_row" + no).innerHTML = reason_val;

                document.getElementById("edit_button" + no).style.display = "block";
                document.getElementById("save_button" + no).style.display = "none";
            }


            function addperformance_row() {
                var new_year = document.getElementById("new_year").value;
                var new_franchise = document.getElementById("new_franchise").value;
                var new_new = document.getElementById("new_new").value;
                var new_market = document.getElementById("new_market").value;
                var new_used = document.getElementById("new_used").value;
                var new_parts = document.getElementById("new_parts").value;
                var new_service = document.getElementById("new_service").value;
                var new_pf = document.getElementById("new_pf").value;

                var table = document.getElementById("performance_table");
                var table_len = (table.rows.length) - 1;
                var row = table.insertRow(table_len).outerHTML = "<tr id='perform" + table_len + "'>" +
                    "<td id='year_row" + table_len + "'><input type='text' class='form-control' id='year_row' name='year_row[]' value='" + new_year + "' required></td>" +
                    "<td id='franchise_row" + table_len + "'><input type='text' class='form-control' id='franchise_row' name='franchise_row[]' value='" + new_franchise + "' required></td>" +
                    "<td id='new_row" + table_len + "'><input type='text' class='form-control' id='new_row' name='new_row[]' value='" + new_new + "' required></td>" +
                    "<td id='market_row" + table_len + "'><input class='form-control' type='number' oninput='limitDecimalPlaces(event, 2)' step='0.01' id='market_row' name='market_row[]' value='" + new_market + "' required></td>" +
                    "<td id='used_row" + table_len + "'><input type='text' class='form-control' id='used_row' name='used_row[]' value='" + new_used + "'></td>" +
                    "<td id='parts_row" + table_len + "'><input type='number' class='form-control' oninput='limitDecimalPlaces(event, 2)' step='0.01' id='parts_row' name='parts_row[]' value='" + new_parts + "' required></td>" +
                    "<td id='service_row" + table_len + "'><input type='number' class='form-control' oninput='limitDecimalPlaces(event, 2)' step='0.01' id='service_row' name='service_row[]' value='" + new_service + "' required></td>" +
                    "<td id='pf_row" + table_len + "'><input type='number' class='form-control' oninput='limitDecimalPlaces(event, 2)' step='0.01' id='pf_row' name='pf_row[]' value='" + new_pf + "' required></td>" +
                    "<td> <i title='Delete' style='color: red;' class='fas fa-trash' type='button' onclick='deleteperformance_row(" + table_len + ")'></i></td></tr>";

                document.getElementById("new_year").value = "";
                document.getElementById("new_franchise").value = "";
                document.getElementById("new_new").value = "";
                document.getElementById("new_market").value = "";
                document.getElementById("new_used").value = "";
                document.getElementById("new_parts").value = "";
                document.getElementById("new_service").value = "";
                document.getElementById("new_pf").value = "";
            }

            function limitDecimalPlaces(e, count) {
                if (e.target.value.indexOf('.') == -1) {
                    return;
                }
                if ((e.target.value.length - e.target.value.indexOf('.')) > count) {
                    e.target.value = parseFloat(e.target.value).toFixed(count);
                }
            }

            function addbailment_row() {
                var newbailment_surname = document.getElementById("newbailment_surname").value;
                var newbailment_name = document.getElementById("newbailment_name").value;
                var newbailment_age = document.getElementById("newbailment_age").value;
                var newbailment_dob = document.getElementById("newbailment_dob").value;
                var newbailment_drno = document.getElementById("newbailment_drno").value;
                var newbailment_drexpiry = document.getElementById("newbailment_drexpiry").value;
                var newbailment_work = document.getElementById("newbailment_work").value;
                var newbailment_mobile = document.getElementById("newbailment_mobile").value;
                var newbailment_email = document.getElementById("newbailment_email").value;
                var newbailment_residence = document.getElementById("newbailment_residence").value;
                var newbailment_dateappointed = document.getElementById("newbailment_dateappointed").value;
                var newbailment_share = document.getElementById("newbailment_share").value;
                var newbailment_ownership = document.getElementById("newbailment_ownership").value;


                var table = document.getElementById("bailment_table");
                var table_len = (table.rows.length) - 1;
                var row = table.insertRow(table_len).outerHTML = "<tr id='bailmentrow" + table_len + "'>" +
                    "<td id='bailment_surname_row" + table_len + "'><input type='text' id='bailment_surname_row' name='bailment_surname_row[]' value='" + newbailment_surname + "'></td>" +
                    "<td id='bailment_name_row" + table_len + "'><input type='text' id='bailment_name_row' name='bailment_name_row[]' value='" + newbailment_name + "'></td>" +
                    "<td id='bailment_age_row" + table_len + "'><input type='text' id='bailment_age_row' name='bailment_age_row[]' value='" + newbailment_age + "'></td>" +
                    "<td id='bailment_dob_row" + table_len + "'><input type='text' id='bailment_dob_row' name='bailment_dob_row[]' value='" + newbailment_dob + "'></td>" +
                    "<td id='bailment_drno_row" + table_len + "'><input type='text' id='bailment_drno_row' name='bailment_drno_row[]' value='" + newbailment_drno + "'></td>" +
                    "<td id='bailment_drexpiry_row" + table_len + "'><input type='text' id='bailment_drexpiry_row' name='bailment_drexpiry_row[]' value='" + newbailment_drexpiry + "'></td>" +
                    "<td id='bailment_work_row" + table_len + "'><input type='text' id='bailment_work_row' name='bailment_work_row[]' value='" + newbailment_work + "'></td>" +

                    "<td id='bailment_mobile_row" + table_len + "'><input type='text' id='bailment_mobile_row' name='bailment_mobile_row[]' value='" + newbailment_mobile + "'></td>" +
                    "<td id='bailment_email_row" + table_len + "'><input type='text' id='bailment_drno_row' name='bailment_email_row[]' value='" + newbailment_email + "'></td>" +
                    "<td id='bailment_residence_row" + table_len + "'><input type='text' id='bailment_residence_row' name='bailment_residence_row[]' value='" + newbailment_residence + "'></td>" +
                    "<td id='bailment_dateappointed_row" + table_len + "'><input type='text' id='bailment_dateappointed_row' name='bailment_dateappointed_row[]' value='" + newbailment_dateappointed + "'></td>" +
                    "<td id='bailment_share_row" + table_len + "'><input type='text' id='bailment_share_row' name='bailment_share_row[]' value='" + newbailment_share + "'></td>" +
                    "<td id='bailment_ownership_row" + table_len + "'><input type='text' id='bailment_ownership_row' name='bailment_ownership_row[]' value='" + newbailment_ownership + "'></td>" +
                    "<td>  <i title='Delete' style='color: red;' class='fas fa-trash' type='button' onclick='deletebailment_row(" + table_len + ")'></i></td></tr>";

                document.getElementById("newbailment_surname").value = "";
                document.getElementById("newbailment_name").value = "";
                document.getElementById("newbailment_age").value = "";
                document.getElementById("newbailment_dob").value = "";
                document.getElementById("newbailment_drno").value = "";

                document.getElementById("newbailment_drexpiry").value = "";
                document.getElementById("newbailment_work").value = "";
                document.getElementById("newbailment_mobile").value = "";
                document.getElementById("newbailment_email").value = "";
                document.getElementById("newbailment_residence").value = "";
                document.getElementById("newbailment_dateappointed").value = "";
                document.getElementById("newbailment_share").value = "";
                document.getElementById("newbailment_ownership").value = "";
            }

            function deleteNotesRow(_this) {

                var conf = confirm("Are you sure You want to delete this item");

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var note_id = row.children(".result_id").text();

                    var prospective_id = {{$prospectivedealer->id}};


                    $(_this).closest('tr').remove();

                    let rowCount = $('#notes-table tr').length;
                    if (rowCount > 1) {
                        $('#btn-show').css('display', 'block');
                    } else {
                        $('#btn-show').css('display', 'none');
                    }

                    $.ajax({
                        url: '/prospective/delete-notes',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'note_id': note_id,
                            'prospective_id': prospective_id,
                        },
                        success: function (result) {

                            alert('Note Deleted');


                        }
                    });

                }
            }

            $(document).on('click', "#add_new_notes", function () {

                $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#add_notes').modal(options);
            });

            $('#add_notes').on('hide.bs.modal', function () {
                $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                $("#edit-form").trigger("reset");
            });

            $('#note-submit').on('click', function () {

                var note_desc = $("#note-description").val();

                if (note_desc == "") {
                    alert('Please enter description');
                    return false;
                }

                $.ajax({
                    url: '/prospective/add-new-note',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'note_desc': note_desc,
                        'prospective_id': {{$prospectivedealer->id}},
                        'user_id': {{$prospectivedealer->user_id}},
                    },
                    success: function (result) {


                        let table_counter = 0;
                        let last_counter = $('#notes-table tr').last().attr('id');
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

                        var datespl = result.created_at.split(" ");
                        dteSplit = datespl[0].split("-");

                        // dteSplit = datespl.split("-");
                        yr = dteSplit[0]; //special yr format, take last 2 digits
                        month = dteSplit[1];
                        day = dteSplit[2];

                        finalDate = month + "/" + day + "/" + yr + " " + datespl[1];

                        let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                            '<td><!-- <a id="edit-notes" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> --> &nbsp;' +
                            '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteNotesRow($(this))" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                            '<td class="c">' + table_counter + '</td>' +
                            '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                            '<td class="created_date">' + finalDate + '</td>' +
                            '<td class="created_by">' + result.name + '</td>' +
                            '<td id="notes_desc preserveLines" class="notes_desc" data-value="' + result + '">' + result.notes + '</td>' +
                            '</tr>';

                        $('#notes-table').append(html);
                        $("#note-description").val('');


                        $.ajax({
                            url: '/prospective/note-mail',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'note_id': result.id,
                                'prospective_id': {{$prospectivedealer->id}},
                                'user_id': {{$prospectivedealer->user_id}},
                            },
                            success: function (result) {


                            }
                        });
                    }
                });

            });

        </script>
    @endpush

@endsection
