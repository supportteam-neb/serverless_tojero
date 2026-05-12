@extends('layouts.app')
@section('title', 'View Form')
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

        @media only screen and (max-width:450px) {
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

        .allborder{

            border: solid 1px #BDBFCE;
        }
        #location_table {
            padding-top: 30px !important;
            display: block;
        }

        #physical_table th { color: #1a4d80; }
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
        .agreement{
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

    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">

                      <span class="float-right">

                    <a class="btn btn-primary" href="{{ route('prospectivedealer.index') }}">Back</a>
                    </span>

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
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">

                            {!! Form::model($prospectivedealer, ['route' => ['prospectivedealer.update', $prospectivedealer->id], 'method' => 'post','id' => 'prospective_dealer']) !!}

                            <!--                            <form enctype="multipart/form-data" class="form-post" method="post" name=""
                                  action="{{ route('prospectivedealer.update',$prospectivedealer->id) }}" id="formprospective">-->
                            {{ method_field('PUT') }}
                            @csrf

                            <div class="row allborder">

                                <div class="col-md-12 header-bar"
                                     style="text-align: center;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;font-weight: bold;color: black;">{!! $formContents['header_dealer_principal'] ?? 'DEALER PRINCIPAL - AGENT REPRESENTATIVE' !!}<br/>
                                    </p>

                                </div>

                                <div class="col-md-12">
                                    <p style="text-align: justify;"><abbr>{!! $formContents['company_content'] ?? 'A Company requires an individual to act on its behalf for the purposes of the proposed bailment. This person may be a director, company secretary or other officer of the Company. This individual will be subject to AML identification and certification requirements unless the individual is a director of the company and so already subject to the AML requirements. Nomination of the individual as the Primary Contact Person will be evidence of the Borrower’s authorisation to act on behalf of the Company' !!}</abbr>
                                    </p>
                                    <br/>


                                    <div class="row">

                                        <div class="col-md-2">
                                            <label class="required"><b>{!! $formContents['primary_contact_person_name_label'] ?? 'Primary Contact Person Name:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->primary_contact_person_name}}"
                                                       id="primary_contact_person_name" name="primary_contact_person_name"
                                                       required disabled>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <label class="required"><b>{!! $formContents['primary_phone_label'] ?? 'Phone:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->primary_phone}}" id="primary_phone"
                                                       name="primary_phone" disabled>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <label> <b>{!! $formContents['primary_fax_label'] ?? 'Fax:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->primary_fax}}" id="primary_fax"
                                                       name="primary_fax" disabled>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <label class="required"><b>{!! $formContents['primary_email_label'] ?? 'Email:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="email" class="form-control"
                                                       value="{{$prospectivedealer->primary_email}}" id="primary_email"
                                                       name="primary_email" disabled>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <label class="required"> <b>{!! $formContents['primary_address_label'] ?? 'Address:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->primary_address}}" id="primary_address"
                                                       name="primary_address" disabled>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <label class="required"><b>{!! $formContents['primary_city_label'] ?? 'City:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->primary_city}}" id="primary_city"
                                                       name="primary_city" disabled>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">

                                        <div class="col-md-2">
                                            <label class="required"> <b>{!! $formContents['primary_state_label'] ?? 'State:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->primary_state}}" id="primary_state"
                                                       name="primary_state" disabled>
                                            </div>
                                        </div>


                                        <div class="col-md-2">
                                            <label class="required"> <b>{!! $formContents['primary_country_label'] ?? 'Country:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->primary_country}}" id="primary_country"
                                                       name="primary_country" disabled>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <label class="required"> <b>{!! $formContents['primary_zip_label'] ?? 'Zip:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->primary_zip}}" id="primary_zip"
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
                                    <p style="text-align: left;color: black;padding-top: 10px;font-weight: bold;">{!! $formContents['applicant_company_name'] ?? 'ABOUT THE APPLICANT COMPANY' !!}</p>
                                </div>

                                <br/>

                                <div class="col-md-12">
                                    <div class="row">

                                        <div class="col-md-3">
                                            <label class="required"> <b>{!! $formContents['company_name'] ?? 'Name:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->company_name}}" id="company_name"
                                                       name="company_name" required disabled>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="required"> <b>{!! $formContents['company_registered_office'] ?? 'Registered office:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->company_registered_office}}"
                                                       id="company_registered_office"
                                                       name="company_registered_office" required disabled>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="required"> <b>{!! $formContents['company_business_office'] ?? 'Business office:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->company_business_office}}"
                                                       id="company_business_office"
                                                       name="company_business_office" required disabled>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="required"><b>{!! $formContents['company_date_incorporated'] ?? 'Date incorporated:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="date" class="form-control"
                                                       value="{{$prospectivedealer->company_date_incorporated}}"
                                                       id="company_date_incorporated" name="company_date_incorporated" required disabled>
                                            </div>
                                        </div>

                                    </div>



                                    <div class="row">

                                        <div class="col-md-3">
                                            <label class="required"> <b>{!! $formContents['company_acn_abn'] ?? 'ACN/ABN:' !!}</b></label>
                                            <div class="form-group">
                                                <?php $acnabn = json_decode(@$prospectivedealer->company_acn_abn);
                                                $acn = isset($acnabn[ 0 ]) ? $acnabn[ 0 ] : "";

                                                ?>
                                                <select id="company_acn_abn" class="form-control" name="company_acn_abn[]"
                                                        required disabled>
                                                    <option value="">Select</option>
                                                    <option value="ACN" @if($acn == "ACN") selected @endif>ACN</option>
                                                    <option value="ABN" @if($acn == "ABN") selected @endif>ABN</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="required"> <b></b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control companyacnabn" value="{{@$acnabn[1]}}"
                                                       id="company_acn_abn" name="company_acn_abn[]" required disabled>
                                            </div>
                                        </div>


                                        <div class="col-md-12">
                                            <label class="required"> <b>{!! $formContents['company_registered_office'] ?? 'Company Registered Office (No PO Box):' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->company_registered_office_nopobox}}"
                                                       id="company_registered_office_nopobox"
                                                       name="company_registered_office_nopobox" required>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <label class="required"> <b>{!! $formContents['company_city'] ?? 'City:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->company_city}}" id="company_city"
                                                       name="company_city" required>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <label class="required"> <b>{!! $formContents['company_state'] ?? 'State:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->company_state}}" id="company_state"
                                                       name="company_state" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="required"> <b>{!! $formContents['company_postcode'] ?? 'Postcode:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                       value="{{$prospectivedealer->company_postcode}}" id="company_postcode"
                                                       name="company_postcode" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="required"> <b>{!! $formContents['company_phone'] ?? 'Phone:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="number" class="form-control"
                                                       value="{{$prospectivedealer->company_phone}}" id="company_phone"
                                                       name="company_phone" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label> <b>{!! $formContents['company_fax'] ?? 'Fax:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="number" class="form-control"
                                                       value="{{$prospectivedealer->company_fax}}" id="company_fax"
                                                       name="company_fax" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="required"> <b>{!! $formContents['company_email'] ?? 'Email:' !!}</b></label>
                                            <div class="form-group">
                                                <input type="email" class="form-control"
                                                       value="{{$prospectivedealer->company_email}}" id="company_email"
                                                       name="company_email" required>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <br/>
                            <div class="row allborder">

                                <div class="col-md-12 header-bar"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                        {!! $formContents['employment_background'] ?? 'EMPLOYMENT BACKGROUND' !!}
                                    </p>
                                </div>
                                <div class="col-md-12">
                                    <b>{!! $formContents['employment_background_marine'] ?? 'Have you ever owned or operated a Marine Dealership?:' !!}</b>
                                    <div class="form-group">
                                        <input type="checkbox" id="marine_dealership" name="marine_dealership"
                                               value="Marine"
                                               @if($prospectivedealer->marine_dealership == "Marine") checked @endif disabled />
                                        <label for="marine_dealership">Check the box if you have</label>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <b>{!! $formContents['employment_background_marine_position'] ?? 'Have you held any management positions in a Marine Dealership' !!}</b>
                                    <div class="form-group">
                                        <input type="checkbox" id="marine_dealership_position"
                                               name="marine_dealership_position" value="Marineposition"
                                               @if($prospectivedealer->marine_dealership_position == "Marineposition") checked @endif disabled />
                                        <label for="marine_dealership_position">Check the box if you have</label>
                                    </div>
                                </div>

                            </div>

                            <br/>

                            <div class="row allborder">

                                <div class="col-md-12 header-bar">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                        {!! $formContents['previous_business'] ?? 'PREVIOUS BUSINESS EXPERIENCE (including non‐Marine)' !!}
                                    </p>
                                </div>
                                <div class="col-md-12">
                                    <div class="pbexperience">

                                        <table align='center' class="table table-on-create" width="100%" cellspacing=2 cellpadding=5 id="data_table">
                                            <thead class="thead-dark table-bordered">
                                            <tr>
                                                <th><label class="required">{!! $formContents['previous_business_employer'] ?? 'Employer:' !!}</label></th>
                                                <th><label class="required">{!! $formContents['previous_business_position'] ?? 'Position:' !!}</label></th>
                                                <th><label class="required">{!! $formContents['previous_business_period'] ?? 'Period:' !!}</label></th>
                                                <th><label class="required">{!! $formContents['previous_business_city'] ?? 'Suburb/City:' !!}</label></th>
                                                <th><label class="required">{!! $formContents['previous_business_reason'] ?? 'Reason for change' !!}</label></th>

                                            </tr>
                                            </thead>
                                            <?php if (count($previousbusiness) > 0) {

                                                $p = 1;
                                            foreach ($previousbusiness as $previousbus) {
                                                ?>
                                            <tr id="row{{$p}}">
                                                <td id="employer_row{{$p}}"><input type="text" class="form-control"
                                                                                   value="{{$previousbus['employer_row']}}" disabled /></td>
                                                <td id="position_row{{$p}}"><input type="text" class="form-control"
                                                                                   value="{{$previousbus['position_row']}}" disabled /></td>
                                                <td id="period_row{{$p}}"><input type="text" class="form-control"
                                                                                 value="{{$previousbus['period_row']}}" disabled /></td>
                                                <td id="city_row{{$p}}"><input type="text" class="form-control"
                                                                               value="{{$previousbus['city_row']}}" disabled /></td>
                                                <td id="reason_row{{$p}}"><input type="text" class="form-control"
                                                                                 value="{{$previousbus['reason_row']}}" disabled /></td>

                                            </tr>


                                                <?php $p++;
                                            }
                                            } ?>

                                        </table>
                                    </div>
                                </div>
                            </div>
                            <br/>

                            <div class="row allborder">

                                <div class="col-md-12 header-bar"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                        {!! $formContents['business_history'] ?? 'BUSINESS HISTORY' !!}</p>
                                </div>

                                <div class="col-md-12">
                                    <label for="marine_dealership_position"> <b>{!! $formContents['business_history_interest'] ?? 'Details of other Franchises held and/or Business Interests:' !!}</b></label>
                                    <div class="form-group"><textarea style="white-space: pre-line;" class="form-control"  id="business_interest" name="business_interest" disabled>
                                            <?php echo str_replace("<br />", "\n", @$prospectivedealer->business_interest); ?></textarea>


                                    </div>


                                    <div class="pbexperience">

                                        <table align='center' class="table table-on-create" width="100%" id="performance_table">

                                            <thead class="thead-dark table-bordered">
                                            <br />
                                            <tr>
                                                <b collspan="10" border="0">{!! $formContents['performance'] ?? 'Performance other brands' !!}</b>

                                            </tr>

                                            <tr>
                                                <th class="required">{!! $formContents['performance_year'] ?? 'Year' !!}</th>
                                                <th class="required">{!! $formContents['performance_franchise'] ?? 'Franchise' !!}</th>
                                                <th class="required">{!! $formContents['performance_new_units'] ?? 'New (units)' !!}</th>
                                                <th class="required">{!! $formContents['performance_market'] ?? 'Market (% share)' !!}</th>
                                                <th class="required">{!! $formContents['primary_state_label'] ?? 'Used (units)' !!}</th>
                                                <th class="required">{!! $formContents['performance_parts'] ?? 'Parts' !!}</th>
                                                <th class="required">{!! $formContents['performance_service'] ?? 'Service' !!}</th>
                                                <th class="required">{!! $formContents['performance_profit_loss'] ?? 'Profit/Loss' !!}</th>


                                            </tr>
                                            </thead>
                                            <?php if (count($businesshistory) > 0) {

                                                $b = 1;
                                            foreach ($businesshistory as $business) {
                                                ?>
                                            <tr id="perform{{$b}}">
                                                <td id="year_row{{$b}}"><input type="text" class="form-control"
                                                                               value="{{$business['year_row']}}" disabled /></td>
                                                <td id="franchise_row{{$b}}"><input type="text" class="form-control"
                                                                                    value="{{$business['franchise_row']}}" disabled /></td>
                                                <td id="new_row{{$b}}"><input type="text" class="form-control"
                                                                              value="{{$business['new_row']}}" disabled /></td>
                                                <td id="market_row{{$b}}"><input type="text" class="form-control"
                                                                                 value="{{$business['market_row']}}" disabled /></td>
                                                <td id="used_row{{$b}}"><input type="text" class="form-control"
                                                                               value="{{$business['used_row']}}" disabled /></td>
                                                <td id="parts_row{{$b}}"><input type="text" class="form-control"
                                                                                value="{{$business['parts_row']}}" disabled /></td>
                                                <td id="service_row{{$b}}"><input type="text" class="form-control"
                                                                                  value="{{$business['service_row']}}" disabled /></td>
                                                <td id="pf_row{{$b}}"><input type="text" class="form-control"
                                                                             value="{{$business['pf_row']}}" disabled /></td>

                                            </tr>


                                                <?php $b++;
                                            }
                                            } ?>

                                        </table>
                                    </div>
                                </div>


                            </div>
                            <br/>

                            <div class="row allborder">

                                <div class="col-md-12 header-bar"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                        {!! $formContents['physical_facility'] ?? 'PHYSICAL FACILITIES' !!}</p>
                                </div>
                                <br/>
                                <table align='center' id="physical_table"
                                       style="color: black;border-collapse: collapse;"
                                       width="100%">

                                    <tr>
                                        <th border="0" style="font-weight: bold;">{!! $formContents['locations'] ?? 'LOCATIONS: (Must Select at least 1)' !!}</th>

                                    </tr>
                                    <?php $physicallocation = json_decode(@$prospectivedealer->physical_facilities_locatons);

                                    $physicallocation = isset($physicallocation) ? $physicallocation : array();
                                    ?>
                                    <tr>
                                        <td style="font-weight: bold;"><input type="checkbox" class="physical_table"
                                                                              id="physical_facilities_locatons"
                                                                              name="physical_facilities_locatons[]"
                                                                              value="sales_new"
                                                                              @if(in_array("sales_new",$physicallocation)) checked
                                                @endif disabled />{!! $formContents['locations1'] ?? '(A) Sales – New' !!}
                                        </td>
                                        <td style="font-weight: bold;"><input type="checkbox" class="physical_table"
                                                                              id="physical_facilities_locatons"
                                                                              name="physical_facilities_locatons[]"
                                                                              value="parts_workshop"
                                                                              @if(in_array("parts_workshop",$physicallocation)) checked
                                                @endif disabled />{!! $formContents['locations2'] ?? '(E) Parts – Workshop' !!}
                                        </td>

                                    </tr>
                                    <tr>
                                        <td style="font-weight: bold;"><input type="checkbox" class="physical_table"
                                                                              id="physical_facilities_locatons"
                                                                              name="physical_facilities_locatons[]"
                                                                              value="sales_used"
                                                                              @if(in_array("sales_used",$physicallocation)) checked
                                                @endif disabled />{!! $formContents['locations3'] ?? '(B) Sales – Used' !!}
                                        </td>
                                        <td style="font-weight: bold;"><input type="checkbox" class="physical_table"
                                                                              id="physical_facilities_locatons"
                                                                              name="physical_facilities_locatons[]"
                                                                              value="parts_retail"
                                                                              @if(in_array("parts_retail",$physicallocation)) checked
                                                @endif disabled />{!! $formContents['locations4'] ?? '(F) Parts – Retail' !!}
                                        </td>

                                    </tr>
                                    <tr>
                                        <td style="font-weight: bold;"><input type="checkbox" class="physical_table"
                                                                              id="physical_facilities_locatons"
                                                                              name="physical_facilities_locatons[]"
                                                                              value="service_retail"
                                                                              @if(in_array("service_retail",$physicallocation)) checked
                                                @endif disabled />{!! $formContents['locations5'] ?? '(C) Service – Retail' !!}
                                        </td>
                                        <td style="font-weight: bold;"><input type="checkbox" class="physical_table"
                                                                              id="physical_facilities_locatons"
                                                                              name="physical_facilities_locatons[]"
                                                                              value="parts_wholesale"
                                                                              @if(in_array("parts_wholesale",$physicallocation)) checked
                                                @endif disabled />{!! $formContents['locations6'] ?? '(G) Parts – Wholesale (where applicable)' !!}
                                        </td>

                                    </tr>
                                    <tr>
                                        <td style="font-weight: bold;"><input type="checkbox" class="physical_table"
                                                                              id="physical_facilities_locatons"
                                                                              name="physical_facilities_locatons[]"
                                                                              value="service_predelivery"
                                                                              @if(in_array("service_predelivery",$physicallocation)) checked
                                                @endif disabled />{!! $formContents['locations7'] ?? '(D) Service – Pre Delivery' !!}
                                        </td>
                                        <td style="font-weight: bold;"><input type="checkbox" class="physical_table"
                                                                              id="physical_facilities_locatons"
                                                                              name="physical_facilities_locatons[]"
                                                                              value="admin_main_administration"
                                                                              @if(in_array("admin_main_administration",$physicallocation)) checked
                                                @endif disabled />{!! $formContents['locations8'] ?? '(H) Admin – Main Administration' !!}
                                        </td>

                                    </tr>
                                </table>

                                <table align='center' width="100%" id="location_table">

                                    <tr>
                                        <th>{!! $formContents['area'] ?? 'AREA:' !!}</th>
                                        <th>{!! $formContents['buildings'] ?? 'Buildings (M<sup>2</sup>)' !!}</th>
                                        <th>{!! $formContents['yard'] ?? 'Yard (M<sup>2</sup>)' !!}</th>
                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['showroom'] ?? 'Showroom (+ sales offices)' !!}</td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->showroom_building}}" disabled /></td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->showroom_yard}}" disabled /></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['used_boat_depart'] ?? 'Used Boat Department' !!}</td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->used_building}}" disabled /></td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->used_yard}}" disabled /></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['parts_depart'] ?? 'Parts Department' !!}</td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->parts_building}}" disabled /></td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->parts_yard}}" disabled /></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['service_depart'] ?? 'Service Department' !!}</td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->service_building}}" disabled /></td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->service_yard}}" disabled /></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['cutomer_parking'] ?? 'Customer Parking' !!}</td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->customer_building}}" disabled /></td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->customer_yard}}" disabled /></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['employee_parking'] ?? 'Employee Parking' !!}</td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->employee_building}}" disabled /></td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->employee_yard}}" disabled /></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['storage_area'] ?? 'Storage Area' !!}</td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->storage_building}}" disabled /></td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->storage_yard}}" disabled /></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['general_admin_office'] ?? 'General Admin. Offices' !!}</td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->general_building}}" disabled /></td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->general_yard}}" disabled /></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['other_build'] ?? 'Other' !!}</td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->other_building}}" disabled /></td>
                                        <td><input type="text" class="form-control"
                                                   value="{{$prospectivedealer->other_yard}}" disabled /></td>

                                    </tr>

                                </table>
                            </div>
                            <br/>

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
                                        <tr>
                                            <td><label class="required">{!! $formContents['new_boat_sales'] ?? 'New Boat Sales' !!}</label></td>
                                            <td><input type="text" class="form-control"
                                                       value="{{$prospectivedealer->new_currentstaffing}}" disabled /></td>
                                            <td><input type="text" class="form-control"
                                                       value="{{$prospectivedealer->new_proposedstaffing}}" disabled /></td>
                                            <td><input type="text" class="form-control"
                                                value="{{$prospectivedealer->new_namepersonnel}}" disabled /></td>

                                        </tr>
                                        <tr>
                                            <td>{!! $formContents['used_boat_sales'] ?? 'Used Boat Sales' !!}</td>
                                            <td><input type="text" class="form-control"
                                                       value="{{$prospectivedealer->used_currentstaffing}}" disabled /></td>
                                            <td><input type="text" class="form-control"
                                                value="{{$prospectivedealer->used_proposedstaffing}}" disabled /></td>
                                            <td><input type="text" class="form-control"
                                                       value="{{$prospectivedealer->used_namepersonnel}}" disabled /></td>

                                        </tr>
                                        <tr>
                                            <td><label class="required">{!! $formContents['staffing_service'] ?? 'Service' !!}</label></td>
                                            <td><input type="text" class="form-control"
                                                       value="{{$prospectivedealer->service_currentstaffing}}" disabled /></td>
                                            <td><input type="text" class="form-control"
                                                value="{{$prospectivedealer->service_proposedstaffing}}" disabled /></td>
                                            <td><input type="text" class="form-control"
                                                       value="{{$prospectivedealer->service_namepersonnel}}" disabled /></td>

                                        </tr>
                                        <tr>
                                            <td><label class="required">{!! $formContents['staffing_parts'] ?? 'Parts' !!}</label></td>
                                            <td><input type="text" class="form-control"
                                                       value="{{$prospectivedealer->parts_currentstaffing}}" disabled /></td>
                                            <td><input type="text" class="form-control"
                                                value="{{$prospectivedealer->parts_proposedstaffing}}" disabled /></td>
                                            <td><input type="text" class="form-control"
                                                       value="{{$prospectivedealer->parts_namepersonnel}}" disabled /></td>

                                        </tr>
                                        <tr>
                                            <td><label class="required">{!! $formContents['staffing_admin'] ?? 'Administration' !!}</label></td>
                                            <td><input type="text" class="form-control"
                                                       value="{{$prospectivedealer->admin_currentstaffing}}" disabled /></td>
                                            <td><input type="text" class="form-control"
                                                value="{{$prospectivedealer->admin_proposedstaffing}}" disabled /></td>
                                            <td><input type="text" class="form-control"
                                                       value="{{$prospectivedealer->admin_namepersonnel}}" disabled /></td>

                                        </tr>
                                        <tr>
                                            <td>{!! $formContents['staffing_other'] ?? 'Other' !!}</td>
                                            <td><input type="text" class="form-control"
                                                value="{{$prospectivedealer->other_currentstaffing}}" disabled /></td>
                                            <td><input type="text" class="form-control"
                                                       value="{{$prospectivedealer->other_proposedstaffing}}" disabled /></td>
                                            <td><input type="text" class="form-control"
                                                value="{{$prospectivedealer->other_namepersonnel}}" disabled /></td>

                                        </tr>
                                    </table>


                                </div>


                            </div>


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

                            <div class="row allborder">

                                <div class="col-md-12 header-bar"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                        <span class="required">{!! $formContents['proposed_business_plan'] ?? 'PROPOSED BUSINESS PLAN (Atleast 1 or more Attachment FOR PROPOSED BUSINESS PLAN)' !!}</span></p>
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
                            <div class="row allborder">

                                <div class="col-md-12 header-bar"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">
                                        {!! $formContents['bailment_application'] ?? 'APPLICANT FOR BAILMENT FACILITY (Atleast 1 or more APPLICANT FOR BAILMENT FACILITY)' !!}
                                        <br/>


                                    </p>



                                </div>
                                <div  class="col-md-12">
                                    <abbr> {!! $formContents['bailment_content'] ?? 'Please complete for each Director AND Ultimate Individual beneficial shareholder with greater than 25% shareholding' !!}</abbr>
                                    <table class="table table-on-create" style="width: 100%" id="bailment_table">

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

                                        function ageCalculator($dob){
                                            if(!empty($dob)){
                                                $birthdate = new DateTime($dob);
                                                $today   = new DateTime('today');
                                                $age = $birthdate->diff($today)->y;
                                                return $age;
                                            }else{
                                                return 0;
                                            }
                                        }
                                        if (count($bailments) > 0) {

                                            $b = 1;
                                        foreach ($bailments as $business) {

                                            ?>
                                        <tr id="bailmentrow{{$business->id}}" class="data-row row1 odd ui-sortable-handle" data-id="{{$business->id}}">


                                            <td><span id="bailment_surname_row{{$business->id}}">{{$business->surname}}</span> {{$business->givenname}}</td>
                                            <td style="display: none;" id="bailment_name_row{{$business->id}}">{{$business->givenname}}</td>
                                            <td id="bailment_age_row{{$business->id}}">{{ageCalculator($business->dob)}}</td>
                                            <td id="bailment_dob_row{{$business->id}}">{{$business->dob}}</td>

                                            <td><span id="bailment_drno_row{{$business->id}}">{{$business->drno}}</span> ({{$business->drexpiry}})</td>
                                            <td style="display: none;" id="bailment_drexpiry_row{{$business->id}}">{{$business->drexpiry}}</td>
                                            <td id="bailment_work_row{{$business->id}}">{{$business->work}}</td>
                                            <td id="bailment_mobile_row{{$business->id}}">{{$business->mobile}}</td>
                                            <td id="bailment_email_row{{$business->id}}">{{$business->email}}</td>
                                            <td><span id="bailment_residence_row{{$business->id}}">{{$business->address}}</span> {{$business->city}} {{$business->state}} {{$business->country}} {{$business->zip}} ({{$business->years_living}})</td>
                                            <td id="bailment_city_row{{$business->id}}" style="display: none;">{{$business->city}}</td>
                                            <td id="bailment_state_row{{$business->id}}" style="display: none;">{{$business->state}}</td>
                                            <td id="bailment_country_row{{$business->id}}" style="display: none;">{{$business->country}}</td>
                                            <td id="bailment_zip_row{{$business->id}}" style="display: none;">{{$business->zip}}</td>
                                            <td id="bailment_yearsliving_row{{$business->id}}" style="display: none;">{{$business->years_living}}</td>

                                            <td id="bailment_dateappointed_row{{$business->id}}">{{$business->dateappointed}}</td>
                                            <td id="bailment_share_row{{$business->id}}">@if($business->share_holder == 1) Yes @else No @endif</td>
                                            <td id="bailment_ownership_row{{$business->id}}">{{$business->ownership}}</td>



                                        </tr>


                                            <?php $b++;
                                        }
                                        } ?>

                                    </table>
                                </div>
                            </div>


                        </div>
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
                                                <td>
                                                    <a title="Delete" href="javascript:;"
                                                       onclick="return  deleteNotesRow($(this))"
                                                       id="notes-delete">
                                                        <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                    </a></td>
                                                <td class="c">{{ $count }}</td>
                                                <td style="display: none;"
                                                    class="result_id">{{ $option->id}}</td>
                                                <td class="created_from"><?php echo date('m/d/Y h:i:s',
                                                        strtotime($option->created_at)); ?></td>
                                                <td class="created_by">{{$option->name}}</td>
                                                <td class="notes_desc preserveLines">{{$option->notes}}</td>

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


    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.10/jquery.mask.js"></script>
        <script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>


        <script type="text/javascript">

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
                            '<td id="notes_desc" class="notes_desc preserveLines" data-value="' + result + '">' + result.notes + '</td>' +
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

        </script>
    @endpush

@endsection
