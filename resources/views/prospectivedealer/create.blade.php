@extends('layouts.app')
@section('title', 'Edit Form')
@section('content')

    <style type="text/css">
        #bailment_table input {
            width: 100% !important;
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
                               aria-controls="schedule" aria-selected="false">Schedule</a>
                        </li>

                    </ul>
                </div>
                <div class="card-body">


                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">

                            {!! Form::open(array('route' => 'prospectivedealer.store','method'=>'POST', 'id' => 'formprospective')) !!}

                            <div class="row">

                                <div class="col-md-12"
                                     style="text-align: center;background-color:#FF5100;color: white;padding: 10px;">
                                    @if (!isset($formContents['header_dealer_principal_show_required']) || $formContents['header_dealer_principal_show_required'] == 1)
                                        <p style="text-align: center;font-weight: bold;color: black;">{!! $formContents['header_dealer_principal'] ?? 'DEALER PRINCIPAL - AGENT REPRESENTATIVE' !!}
                                            <br/>

                                        </p>
                                    @endif

                                    @if (!isset($formContents['company_content_show_required']) || $formContents['company_content_show_required'] == 1)
                                        <p style="text-align: justify;"> {!! $formContents['company_content'] ?? 'A Company requires an individual to act on its behalf for the purposes of the proposed bailment. This person may be a director, company secretary or other officer of the Company. This individual will be subject to AML identification and certification requirements unless the individual is a director of the company and so already subject to the AML requirements. Nomination of the individual as the Primary Contact Person will be evidence of the Borrower’s authorisation to act on behalf of the Company' !!}</p>
                                    @endif
                                </div>
                            </div>
                            <br/>

                            <div class="row">

                                @if (!isset($formContents['primary_contact_person_name_label_show_required']) || $formContents['primary_contact_person_name_label_show_required'] == 1)
                                    <div class="col-md-3">
                                        <b>{!! $formContents['primary_contact_person_name_label'] ?? 'Primary Contact Person Name:' !!}</b>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value=""
                                                   id="primary_contact_person_name" name="primary_contact_person_name">
                                        </div>
                                    </div>
                                @endif

                                @if (!isset($formContents['primary_phone_label_show_required']) || $formContents['primary_phone_label_show_required'] == 1)
                                    <div class="col-md-3">
                                        <b>{!! $formContents['primary_phone_label'] ?? 'Phone:' !!}</b>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="" id="primary_phone"
                                                   name="primary_phone">
                                        </div>
                                    </div>
                                @endif

                                @if (!isset($formContents['primary_fax_label_show_required']) || $formContents['primary_fax_label_show_required'] == 1)

                                    <div class="col-md-3">
                                        <b>{!! $formContents['primary_fax_label'] ?? 'Fax:' !!}</b>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="" id="primary_fax"
                                                   name="primary_fax">
                                        </div>
                                    </div>
                                @endif

                                @if (!isset($formContents['primary_email_label_show_required']) || $formContents['primary_email_label_show_required'] == 1)
                                    <div class="col-md-3">
                                        <b>{!! $formContents['primary_email_label'] ?? 'Email:' !!}</b>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="" id="primary_email"
                                                   name="primary_email">
                                        </div>
                                    </div>
                                @endif

                            </div>
                            <div class="row">

                                @if (!isset($formContents['primary_address_label_show_required']) || $formContents['primary_address_label_show_required'] == 1)

                                    <div class="col-md-12">
                                        <b>{!! $formContents['primary_address_label'] ?? 'Address:' !!}</b>
                                        <div class="form-group">
                                            <textarea type="textarea" class="form-control" value="" id="primary_address"
                                                      name="primary_address"></textarea>
                                        </div>
                                    </div>
                                @endif

                            </div>
                            <br/>
                            <div class="row">

                                <div class="col-md-12"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: left;color: black;padding-top: 10px;font-weight: bold;">{!! $formContents['applicant_company_name'] ?? 'ABOUT THE APPLICANT COMPANY' !!}</p>
                                </div>
                            </div>
                            <br/>
                            <div class="row">

                                <div class="col-md-3">
                                    <b>{!! $formContents['company_name'] ?? 'Name:' !!}</b>
                                    <div class="form-group">
                                        <input type="text" class="form-control" value="" id="company_name"
                                               name="company_name">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <b>{!! $formContents['company_registered_office'] ?? 'Registered office:' !!}</b>
                                    <div class="form-group">
                                        <input type="text" class="form-control" value="" id="company_registered_office"
                                               name="company_registered_office">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <b>{!! $formContents['company_business_office'] ?? 'Business office:' !!}</b>
                                    <div class="form-group">
                                        <input type="text" class="form-control" value="" id="company_business_office"
                                               name="company_business_office">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <b>{!! $formContents['company_date_incorporated'] ?? 'Date incorporated:' !!}</b>
                                    <div class="form-group">
                                        <input type="datetime-local" class="form-control" value=""
                                               id="company_date_incorporated" name="company_date_incorporated">
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-12">
                                    <b>{!! $formContents['company_acn_abn'] ?? 'ACN/ABN:' !!}</b>
                                    <div class="form-group">
                                        <input type="text" class="form-control" value="" id="company_acn_abn"
                                               name="company_acn_abn">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <b>{!! $formContents['company_registered_office'] ?? 'Company Registered Office (No PO Box):' !!}</b>
                                    <div class="form-group">
                                        <input type="text" class="form-control" value=""
                                               id="company_registered_office_nopobox"
                                               name="company_registered_office_nopobox">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <b>{!! $formContents['company_city'] ?? 'City:' !!}</b>
                                    <div class="form-group">
                                        <input type="text" class="form-control" value="" id="company_city"
                                               name="company_city">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <b>{!! $formContents['company_state'] ?? 'State:' !!}</b>
                                    <div class="form-group">
                                        <input type="text" class="form-control" value="" id="company_state"
                                               name="company_state">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <b>{!! $formContents['company_postcode'] ?? 'Postcode:' !!}</b>
                                    <div class="form-group">
                                        <input type="text" class="form-control" value="" id="company_postcode"
                                               name="company_postcode">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <b>{!! $formContents['company_phone'] ?? 'Phone:' !!}</b>
                                    <div class="form-group">
                                        <input type="number" class="form-control" value="" id="company_phone"
                                               name="company_phone">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <b>{!! $formContents['company_fax'] ?? 'Fax:' !!}</b>
                                    <div class="form-group">
                                        <input type="number" class="form-control" value="" id="company_fax"
                                               name="company_fax">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <b>{!! $formContents['company_email'] ?? 'Email:' !!}</b>
                                    <div class="form-group">
                                        <input type="email" class="form-control" value="" id="company_email"
                                               name="company_email">
                                    </div>
                                </div>

                            </div>
                            <br/>
                            <div class="row">

                                <div class="col-md-12"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">{!! $formContents['employment_background'] ?? 'EMPLOYMENT BACKGROUND' !!}
                                    </p>
                                </div>
                                <div class="col-md-12">
                                    <b>{!! $formContents['employment_background_marine'] ?? 'Have you ever owned or operated a Marine Dealership?:' !!}</b>
                                    <div class="form-group">
                                        <input type="checkbox" id="marine_dealership" name="marine_dealership"
                                               value="Marine"> <label for="marine_dealership">Yes/No</label>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <b>{!! $formContents['employment_background_marine_position'] ?? 'Have you held any management positions in a Marine Dealership' !!}</b>
                                    <div class="form-group">
                                        <input type="checkbox" id="marine_dealership_position"
                                               name="marine_dealership_position" value="Marineposition">
                                        <label for="marine_dealership_position">Yes/No</label>
                                    </div>
                                </div>

                            </div>

                            <br/>

                            <div class="row">

                                <div class="col-md-12"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">{!! $formContents['previous_business'] ?? 'PREVIOUS BUSINESS EXPERIENCE (including non‐Marine)' !!}
                                    </p>
                                </div>

                                <div>

                                    <table align='center' width="100%" cellspacing=2 cellpadding=5 id="data_table"
                                           border=1>
                                        <tr>
                                            <th>{!! $formContents['previous_business_employer'] ?? 'Employer:' !!}</th>
                                            <th>{!! $formContents['previous_business_position'] ?? 'Position:' !!}</th>
                                            <th>{!! $formContents['previous_business_period'] ?? 'Period:' !!}</th>
                                            <th>{!! $formContents['previous_business_city'] ?? 'Suburb/City:' !!} </th>
                                            <th>{!! $formContents['previous_business_reason'] ?? 'Reason for change' !!}</th>
                                        </tr>
                                        <tr>
                                            <td><input type="text" id="new_employer"></td>
                                            <td><input type="text" id="new_position"></td>
                                            <td><input type="text" id="new_period"></td>
                                            <td><input type="text" id="new_city"></td>
                                            <td><input type="text" id="new_reason"></td>
                                            <td><input type="button" class="add" onclick="add_row();" value="Add New">
                                            </td>
                                        </tr>

                                    </table>
                                </div>
                            </div>
                            <br/>

                            <div class="row">

                                <div class="col-md-12"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">{!! $formContents['business_history'] ?? 'BUSINESS HISTORY' !!}</p>
                                </div>

                                <div class="col-md-12">
                                    <b>{!! $formContents['business_history_interest'] ?? 'Details of other Franchises held and/or Business Interests:' !!}</b>
                                    <div class="form-group">
                                        <input type="checkbox" id="business_interest" name="business_interest"
                                               value="Businessinterests">
                                        <label for="marine_dealership_position">Yes/No</label>
                                    </div>
                                </div>

                                <div>

                                    <table align='center' width="100%" id="performance_table" border=1>

                                        <tr>
                                            <th collspan="10"
                                                border="0">{!! $formContents['performance'] ?? 'Performance other brands' !!}</th>

                                        </tr>
                                        <tr>
                                            <th>{!! $formContents['performance_year'] ?? 'Year' !!}</th>
                                            <th>{!! $formContents['performance_franchise'] ?? 'Franchise' !!}</th>
                                            <th>{!! $formContents['performance_new_units'] ?? 'New (units)' !!}</th>
                                            <th>{!! $formContents['performance_market'] ?? 'Market (% share)' !!} </th>
                                            <th>{!! $formContents['primary_state_label'] ?? 'Used (units)' !!}</th>
                                            <th>{!! $formContents['performance_parts'] ?? 'Parts' !!}</th>
                                            <th>{!! $formContents['performance_service'] ?? 'Service' !!}</th>
                                            <th>{!! $formContents['performance_profit_loss'] ?? 'Profit/Loss' !!}</th>
                                        </tr>
                                        <tr>
                                            <td><input type="text" id="new_year"></td>
                                            <td><input type="text" id="new_franchise"></td>
                                            <td><input type="text" id="new_new"></td>
                                            <td><input type="text" id="new_market"></td>
                                            <td><input type="text" id="new_used"></td>
                                            <td><input type="text" id="new_parts"></td>
                                            <td><input type="text" id="new_service"></td>
                                            <td><input type="text" id="new_pf"></td>
                                            <td><input type="button" class="add" onclick="addperformance_row();"
                                                       value="Add New"></td>
                                        </tr>

                                    </table>
                                </div>


                            </div>
                            <br/>

                            <div class="row">

                                <div class="col-md-12"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">{!! $formContents['physical_facility'] ?? 'PHYSICAL FACILITIES' !!}</p>
                                </div>
                                <br/>
                                <table align='center' id="physical_table"
                                       style="color: black;border: 1px solid black;border-collapse: collapse;">

                                    <tr>
                                        <th border="0"
                                            style="font-weight: bold;">{!! $formContents['locations'] ?? 'LOCATIONS: (Must Select at least 1)' !!}</th>

                                    </tr>
                                    <tr>
                                        <td style="font-weight: bold;">{!! $formContents['locations1'] ?? '(A) Sales – New' !!}</td>
                                        <td style="font-weight: bold;">{!! $formContents['locations2'] ?? '(E) Parts – Workshop' !!}</td>

                                    </tr>
                                    <tr>
                                        <td style="font-weight: bold;">{!! $formContents['locations3'] ?? '(B) Sales – Used' !!}</td>
                                        <td style="font-weight: bold;">{!! $formContents['locations4'] ?? '(F) Parts – Retail' !!}</td>

                                    </tr>
                                    <tr>
                                        <td style="font-weight: bold;">{!! $formContents['locations5'] ?? '(C) Service – Retail' !!}</td>
                                        <td style="font-weight: bold;">{!! $formContents['locations6'] ?? '(G) Parts – Wholesale (where applicable)' !!}</td>

                                    </tr>
                                    <tr>
                                        <td style="font-weight: bold;">{!! $formContents['locations7'] ?? '(D) Service – Pre Delivery' !!}</td>
                                        <td style="font-weight: bold;">{!! $formContents['locations8'] ?? '(H) Admin – Main Administration' !!}</td>

                                    </tr>
                                </table>

                                <table align='center' width="100%" id="location_table" border=1>

                                    <tr>
                                        <th>{!! $formContents['area'] ?? 'AREA:' !!}</th>
                                        <th>{!! $formContents['buildings'] ?? 'Buildings (M<sup>2</sup>)' !!}</th>
                                        <th>{!! $formContents['yard'] ?? 'Yard (M<sup>2</sup>)' !!}</th>
                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['showroom'] ?? 'Showroom (+ sales offices)' !!}</td>
                                        <td><input type="text" id="showroom_building" name="showroom_building"></td>
                                        <td><input type="text" id="showroom_yard" name="showroom_yard"></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['used_boat_depart'] ?? 'Used Boat Department' !!}</td>
                                        <td><input type="text" id="used_building" name="used_building"></td>
                                        <td><input type="text" id="used_yard" name="used_yard"></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['parts_depart'] ?? 'Parts Department' !!}</td>
                                        <td><input type="text" id="parts_building" name="parts_building"></td>
                                        <td><input type="text" id="parts_yard" name="parts_yard"></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['service_depart'] ?? 'Service Department' !!}</td>
                                        <td><input type="text" id="service_building" name="service_building"></td>
                                        <td><input type="text" id="service_yard" name="service_yard"></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['cutomer_parking'] ?? 'Customer Parking' !!}</td>
                                        <td><input type="text" id="customer_building" name="customer_building"></td>
                                        <td><input type="text" id="customer_yard" name="customer_yard"></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['employee_parking'] ?? 'Employee Parking' !!}</td>
                                        <td><input type="text" id="employee_building" name="employee_building"></td>
                                        <td><input type="text" id="employee_yard" name="employee_yard"></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['storage_area'] ?? 'Storage Area' !!}</td>
                                        <td><input type="text" id="storage_building" name="storage_building"></td>
                                        <td><input type="text" id="storage_yard" name="storage_yard"></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['general_admin_office'] ?? 'General Admin. Offices' !!}</td>
                                        <td><input type="text" id="general_building" name="general_building"></td>
                                        <td><input type="text" id="general_yard" name="general_yard"></td>

                                    </tr>
                                    <tr>
                                        <td>{!! $formContents['other_build'] ?? 'Other' !!}</td>
                                        <td><input type="text" id="other_building" name="other_building"></td>
                                        <td><input type="text" id="other_yard" name="other_yard"></td>

                                    </tr>

                                </table>
                            </div>
                            <br/>

                            <div class="row">

                                <div class="col-md-12"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">{!! $formContents['proposed_staffing'] ?? 'PROPOSED STAFFING' !!}</p>
                                </div>
                                <div class="col-md-12" style="text-align: justify;border: solid 1px black;">

                                    <table align='center' width="100%" id="staffing_table">

                                        <tr>
                                            <th>{!! $formContents['staffing_department'] ?? 'Department' !!}</th>
                                            <th colspan="2">{!! $formContents['staffing_employee'] ?? 'No. of Employees (show fractions if shared)' !!}

                                            </th>
                                            <th>{!! $formContents['staffing_namekey'] ?? 'Name of Key <br/> Personnel' !!}</th>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>{!! $formContents['staffing_current'] ?? 'Current' !!}</td>
                                            <td>{!! $formContents['staffing_proposed'] ?? 'Proposed' !!}</td>
                                            <td></td>


                                        </tr>
                                        <tr>
                                            <td>{!! $formContents['new_boat_sales'] ?? 'New Boat Sales' !!}</td>
                                            <td><input type="text" id="new_currentstaffing" name="new_currentstaffing">
                                            </td>
                                            <td><input type="text" id="new_proposedstaffing"
                                                       name="new_proposedstaffing"></td>
                                            <td><input type="text" id="new_namepersonnel" name="new_namepersonnel"></td>

                                        </tr>
                                        <tr>
                                            <td>{!! $formContents['used_boat_sales'] ?? 'Used Boat Sales' !!}</td>
                                            <td><input type="text" id="used_currentstaffing"
                                                       name="used_currentstaffing"></td>
                                            <td><input type="text" id="used_proposedstaffing"
                                                       name="used_proposedstaffing"></td>
                                            <td><input type="text" id="used_namepersonnel" name="used_namepersonnel">
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>{!! $formContents['staffing_service'] ?? 'Service' !!}</td>
                                            <td><input type="text" id="service_currentstaffing"
                                                       name="service_currentstaffing"></td>
                                            <td><input type="text" id="service_proposedstaffing"
                                                       name="service_proposedstaffing"></td>
                                            <td><input type="text" id="service_namepersonnel"
                                                       name="service_namepersonnel"></td>

                                        </tr>
                                        <tr>
                                            <td>{!! $formContents['staffing_parts'] ?? 'Parts' !!}</td>
                                            <td><input type="text" id="parts_currentstaffing"
                                                       name="parts_currentstaffing"></td>
                                            <td><input type="text" id="parts_proposedstaffing"
                                                       name="parts_proposedstaffing"></td>
                                            <td><input type="text" id="parts_namepersonnel" name="parts_namepersonnel">
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>{!! $formContents['staffing_admin'] ?? 'Administration' !!}</td>
                                            <td><input type="text" id="admin_currentstaffing"
                                                       name="admin_currentstaffing"></td>
                                            <td><input type="text" id="admin_proposedstaffing"
                                                       name="admin_proposedstaffing"></td>
                                            <td><input type="text" id="admin_namepersonnel" name="admin_namepersonnel">
                                            </td>

                                        </tr>
                                        <tr>
                                            <td>{!! $formContents['staffing_other'] ?? 'Other' !!}</td>
                                            <td><input type="text" id="other_currentstaffing"
                                                       name="other_currentstaffing"></td>
                                            <td><input type="text" id="other_proposedstaffing"
                                                       name="other_proposedstaffing"></td>
                                            <td><input type="text" id="other_namepersonnel" name="other_namepersonnel">
                                            </td>

                                        </tr>
                                    </table>


                                </div>


                            </div>
                            <br/>

                            <div class="row">

                                <div class="col-md-12"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">{!! $formContents['floorplan_heading'] ?? 'FLOORPLAN FINANCE FACILITY REQUESTED' !!}</p>
                                </div>
                                <div class="col-md-6" style="text-align: justify;border: solid 1px black;">
                                    <p>{!! $formContents['floorplan_finance'] ?? 'Floorplan Finance Facility Limit Required:' !!}</p>
                                </div>
                                <div class="col-md-6" style="text-align: justify;border: solid 1px black;">
                                    $750,000
                                </div>
                            </div>
                            <br/>

                            <div class="row">

                                <div class="col-md-12"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">{!! $formContents['proposed_business_plan'] ?? 'PROPOSED BUSINESS PLAN (Atleast 1 or more Attachment FOR PROPOSED BUSINESS PLAN)' !!}</p>
                                </div>
                                <div class="col-md-12" style="text-align: justify;border: solid 1px black;">
                                    <p>{!! $formContents['proposed_business_plansupport'] ?? 'Please provide your proposed business plan in support of your application as an attachment.' !!}</p>
                                </div>
                            </div>
                            <br/>
                            <div class="row">

                                <div class="col-md-12"
                                     style="text-align: justify;background-color:#FF5100;color: white;">
                                    <p style="text-align: center;color: black;padding-top: 15px;font-weight: bold;">{!! $formContents['bailment_application'] ?? 'APPLICANT FOR BAILMENT FACILITY (Atleast 1 or more APPLICANT FOR BAILMENT FACILITY)' !!}
                                        <br/>
                                        {!! $formContents['bailment_content'] ?? 'Please complete for each Director AND Ultimate Individual beneficial shareholder with greater than 25% shareholding' !!}

                                    </p>
                                </div>


                                <table style="width: 100%" id="bailment_table" border="1">

                                    <tr>

                                        <th colspan="15">Applicant 1
                                        </th>


                                    </tr>
                                    <tr>
                                        <th>{!! $formContents['bailment_name'] ?? 'Name' !!}</th>
                                        <th>{!! $formContents['bailment_givenname'] ?? 'Given Name/s' !!}</th>
                                        <th>{!! $formContents['bailment_age'] ?? 'Age' !!}</th>
                                        <th>{!! $formContents['bailment_dob'] ?? 'Date of Birth' !!}</th>
                                        <th>{!! $formContents['bailment_driverlicence'] ?? 'Driver\'s License' !!}</th>
                                        <th>{!! $formContents['bailment_driverlicence_expiry'] ?? 'Driver\'s License Expiry:' !!}</th>
                                        <th>{!! $formContents['bailment_work'] ?? 'Work' !!}</th>
                                        <th>{!! $formContents['bailment_mobile'] ?? 'Mobile' !!}</th>
                                        <th>{!! $formContents['bailment_email'] ?? 'Email' !!}</th>
                                        <th>{!! $formContents['bailment_address'] ?? 'Residential Address & Years Living There' !!}</th>
                                        <th>{!! $formContents['bailment_dateappointed'] ?? 'Date Appointed Director' !!}</th>
                                        <th>{!! $formContents['bailment_shareholder'] ?? 'Shareholder' !!}</th>
                                        <th>{!! $formContents['bailment_ownership'] ?? '% Ulti-Beneficial Ownership' !!}</th>


                                    </tr>
                                    <tr>
                                        <td><input type="text" id="newbailment_surname" name="newbailment_surname"></td>
                                        <td><input type="text" id="newbailment_name" name="newbailment_name"></td>
                                        <td><input type="text" id="newbailment_age" name="newbailment_age"></td>
                                        <td><input type="date" id="newbailment_dob" name="newbailment_dob"></td>
                                        <td><input type="text" id="newbailment_drno" name="newbailment_drno"></td>
                                        <td><input type="date" id="newbailment_drexpiry" name="newbailment_drexpiry">
                                        </td>
                                        <td><input type="text" id="newbailment_work" name="newbailment_work"></td>
                                        <td><input type="text" id="newbailment_mobile" name="newbailment_mobile"></td>
                                        <td><input type="text" id="newbailment_email" name="newbailment_email"></td>
                                        <td><input type="text" id="newbailment_residence" name="newbailment_residence">
                                        </td>
                                        <td><input type="date" id="newbailment_dateappointed"
                                                   name="newbailment_dateappointed"></td>
                                        <td><input type="checkbox" id="newbailment_share" name="newbailment_share"></td>
                                        <td><input type="text" id="newbailment_ownership" name="newbailment_ownership">
                                        </td>
                                        <td><input type="button" class="add" onclick="addbailment_row();"
                                                   value="Add New"></td>
                                    </tr>


                                </table>
                            </div>


                            <!--                                <div class="row">
                                                                <div class="col-md-6">
                                                                <input type="checkbox" required name="uppercontent" value="check" id="uppercontent"  /> I have read and agree to the  Privacy Policy.
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input type="checkbox" required name="lowercontent" value="check" id="lowercontent" /> I have read and agree to the Terms and Conditions.
                                                            </div>
                                                            </div>-->
                            <br/>
                            <br/>
                            <button name="redirect" type="submit" class="btn btn-primary" value="off">Save</button>
                            <button name="redirect" type="submit" class="btn btn-primary" value="on">Submit</button>
                            {!! Form::close() !!}


                        </div>
                        <div class="tab-pane fade" id="schedule" role="tabpanel" aria-labelledby="schedule-tab">


                            Test
                        </div>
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
                    <h5 class="modal-title" id="uppercontentmodal-label">Edit Custom</h5>
                    <button type="button" class="close" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="uppercontentmodal-body-contents">

                    <div class="card text-white bg-dark mb-0">
                        <div class="card-body">

                            <h2 style="padding-top: 5pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">OUR
                                BRANDS</h2>
                            <p class="s2"
                               style="padding-top: 7pt;padding-left: 8pt;text-indent: 0pt;line-height: 109%;text-align: left;">
                                Charlie established the Tige brand beacuse he knew there was another level that hadn&#39;t
                                been reached yet. We took the finest features of a hardcore tournament ski boat and
                                turned it into a versatile boat that families around the world could enjoy.Tige boats
                                blew customers away— with their breakthrough styling, multi‐sport versatility,
                                roominess, luxury trim, easy to drive, and a thrilling experience on the water. In fact,
                                when the first Tige began to make wakes, the world had never seen a boat quite like it
                                resulting in it being named ‘Rookie of the Year’ by Waterski Magazine. In 2019 Tige
                                Boats Inc. sets up for further growth and expansion with creation of sister brand, ATX
                                SURF BOATS.</p>
                            <h2 style="padding-top: 10pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">PRODUCT
                                LINES</h2>
                            <p class="s2"
                               style="padding-top: 7pt;padding-left: 8pt;text-indent: 0pt;line-height: 109%;text-align: left;">
                                WakeAPAC brands offer a wide range of models to fill the needs of several different
                                watersports consumers. Whether waterskiing, wake boarding, wake surfing, tubing or just
                                socializing, WakeAPAC boats deliver and exceptional experience for your customers and
                                their families.</p>
                            <h2 style="padding-top: 10pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">
                                PRICING</h2>
                            <p class="s2"
                               style="padding-top: 7pt;padding-left: 8pt;text-indent: 0pt;line-height: 109%;text-align: left;">
                                WakeAPAC products range from entry level models to ultra premium models and offer a wide
                                range of price points to offer consumers.</p>
                            <h1 style="padding-top: 10pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">PRICE
                                POINT</h1>
                            <p class="s2"
                               style="padding-top: 7pt;padding-left: 8pt;text-indent: 0pt;line-height: 109%;text-align: left;">
                                Attractive and reasonable. You will not find another brand that offers more boat for
                                less money. Price points range from entry level to luxury upper end. Dealers benefit
                                from having a wide range of price points to offer consumers.</p>
                            <h2 style="padding-top: 10pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">
                                QUALITY</h2>
                            <p class="s2"
                               style="padding-top: 7pt;padding-left: 8pt;text-indent: 0pt;line-height: 109%;text-align: left;">
                                WakeAPAC products are manufactured in a LEAN manufacturing facility dedicated to
                                quality, safety and environmental awareness. Our production processes and quality
                                control has earned us recognition from the National Marine Manufacturers Association
                                (NMMA) for Customer Satisfaction for the last 12 years straight. Both Tige and ATX
                                consistently receive over a 90% customer satisfaction rating from surveys delivered to
                                new boat owners over an annual period.</p>
                            <h2 style="padding-left: 8pt;text-indent: 0pt;text-align: left;">CUSTOMER SERVICE &amp;
                                TECHNICAL SUPPORT</h2>
                            <p class="s2"
                               style="padding-top: 7pt;padding-left: 8pt;text-indent: 0pt;line-height: 109%;text-align: left;">
                                WakeAPAC maintains a dedicated team of professionals to respond to customer and
                                technical inquiries from WakeAPAC dealers and consumers.</p>
                            <h2 style="padding-top: 10pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">SALES
                                &amp; SERVICE DEVELOPMENT</h2>
                            <p class="s2"
                               style="padding-top: 7pt;padding-left: 8pt;text-indent: 0pt;line-height: 109%;text-align: left;">
                                To help our dealers succeed, a number of professional development training programs are
                                available for your sales and service staff through WakeAPAC University Sales and Service
                                School. Training is also available through Indmar Training Classes. Topics include
                                product information, parts and technical training, financial and business management,
                                marketing, sales and more.</p>
                            <h2 style="padding-top: 10pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">MARKETING
                                PLAN</h2>
                            <p style="text-indent: 0pt;text-align: left;"><br/></p><h4
                                style="padding-left: 8pt;text-indent: 0pt;text-align: left;">Industry Leading Shopping
                                Experience</h4>
                            <ul id="l1">
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;text-align: left;">
                                        Innovative Website and Build and Quote System</p></li>
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;text-align: left;">
                                        Professionally Designed Brochures</p></li>
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;text-align: left;">
                                        Inspiring Photo and Video Content</p>
                                    <p style="text-indent: 0pt;text-align: left;"><br/></p><h4
                                        style="padding-left: 8pt;text-indent: 0pt;text-align: left;">Lead Generation
                                        Program</h4></li>
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;text-align: left;">
                                        Customer Inquiries Delivered Directly To Dealers</p></li>
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;text-align: left;">
                                        Annual Lead Generation Campaign</p>
                                    <p style="text-indent: 0pt;text-align: left;"><br/></p><h4
                                        style="padding-left: 8pt;text-indent: 0pt;text-align: left;">Advertising and
                                        Public Relations</h4></li>
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;text-align: left;">
                                        Targeted Annual Advertising Campaign</p></li>
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;line-height: 16pt;text-align: left;">
                                        Strategic Press Releases and Editorial</p></li>
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;line-height: 16pt;text-align: left;">
                                        Social Media Channels on Facebook, Twitter, Youtube and Instagram</p>
                                    <p style="text-indent: 0pt;text-align: left;"><br/></p><h4
                                        style="padding-left: 8pt;text-indent: 0pt;text-align: left;">Events and
                                        Partnerships</h4></li>
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;text-align: left;">
                                        Partnerships With Several Industry Associations</p></li>
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;text-align: left;">
                                        Tige/ATX Boats Pro Wakeboard and Wakesurf Team</p>
                                    <p style="text-indent: 0pt;text-align: left;"><br/></p><h4
                                        style="padding-left: 8pt;text-indent: 0pt;text-align: left;">Marketing Tools and
                                        Training</h4></li>
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;text-align: left;">
                                        Twice Annual POP Kits</p></li>
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;line-height: 16pt;text-align: left;">
                                        Dealer Website Filled with Marketing Tools, Education &amp; Resources</p></li>
                                <li data-list-text=""><p class="s2"
                                                          style="padding-left: 23pt;text-indent: -18pt;line-height: 16pt;text-align: left;">
                                        Sales and Marketing Training Tools and Events</p></li>
                            </ul>

                        </div>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="lowercontentmodal" tabindex="-1" role="dialog"
         aria-labelledby="lowercontentmodal-label" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="lowercontentmodal-label">Edit Custom</h5>
                    <button type="button" class="close" aria-label="Close"><span
                            aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="uppercontentmodal-body-contents">

                    <div class="card text-white bg-dark mb-0">
                        <div class="card-body">

                            <p style="text-indent: 0pt;text-align: left;"><br/></p>
                            <p class="s7" style="padding-top: 3pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">
                                DECLARATION</p>
                            <p style="padding-top: 7pt;padding-left: 8pt;text-indent: 0pt;line-height: 114%;text-align: left;">
                                To comply with Australia’s Anti‐Money Laundering and Counter‐Terrorism Financing
                                (AML/CTF) legislation, Mitchcap and Wake Apac must collect certain information from
                                prospective borrowers and their beneficial owners supported by CERTIFIED COPIES of
                                relevant identification documents for all borrowers and their beneficial owners.</p>
                            <p style="padding-top: 6pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">You must
                                complete this form for AML identification purposes and:</p>
                            <ol id="l3">
                                <li data-list-text="1."><p
                                        style="padding-top: 7pt;padding-left: 44pt;text-indent: -18pt;line-height: 114%;text-align: left;">
                                        A Mitchcap &amp; Wake APAC employee may sight the original identification
                                        documents, certify then and scan or photocopy, alternatively;</p></li>
                                <li data-list-text="2."><p
                                        style="padding-top: 6pt;padding-left: 44pt;text-indent: -18pt;line-height: 114%;text-align: left;">
                                        Send the required CERTIFIED copies of the ORIGINALS (not scanned or faxed) with
                                        each page certified to us. This means the certifier must see the original
                                        documents. The certified documents may be sent to us in PDF format. Certified
                                        documents are required for the Trust, the Applicant AND the individuals.</p>
                                </li>
                            </ol>
                            <p style="padding-top: 6pt;padding-left: 8pt;text-indent: 0pt;line-height: 114%;text-align: left;">
                                To support this due diligence form, certified copies of identification documents must be
                                provided. In order for the documents to meet the certification requirement a copy must
                                be clearly certified as being a true copy of the original. Each certified document must
                                show clearly the words “certified true copy of the original”, be signed by the
                                certifying officer and have the name, address and details of the certifying officer.</p>
                            <p style="text-indent: 0pt;text-align: left;"><br/></p>
                            <p style="padding-left: 8pt;text-indent: 0pt;line-height: 114%;text-align: left;">Persons
                                who may certify documents include Justices of the Peace, lawyers, accountants, bank
                                managers, police, ministers of religion, pharmacists, legally qualified medical
                                practitioners, Australia Post permanent employees with more than 2 years continuous
                                employment in a Post Office and officers or authorised Representatives of an AFS
                                licensee or Australian Credit Licensee with more than 2 years continuous service with
                                more than one licensee.</p>
                            <p style="text-indent: 0pt;text-align: left;"><br/></p>
                            <p style="padding-left: 8pt;text-indent: 0pt;text-align: left;">In some circumstances
                                additional identification and verification checks may be required.</p>
                            <p class="s7" style="padding-top: 1pt;padding-left: 7pt;text-indent: 0pt;text-align: left;">
                                BUSINESS LOAN DECLARATION AND CONSENTS <span class="p">TO:</span></p>
                            <p style="padding-top: 1pt;padding-left: 7pt;text-indent: 0pt;text-align: left;">Mitchcap
                                Pty Ltd. &amp; Wake Apac Pty Ltd.</p>
                            <p style="padding-top: 8pt;padding-left: 8pt;text-indent: 0pt;line-height: 114%;text-align: left;">
                                The applicant declares that the National Credit Code will not apply to any credit
                                bailment facility that may be arranged by Mitchcap Pty Ltd. &amp; Wake Apac Pty Ltd.</p>
                            <p style="padding-left: 8pt;text-indent: 0pt;line-height: 114%;text-align: left;">The
                                directors named below, together with the guarantors named, have each read this document,
                                completed the required sections, authorise the required anti‐money laundering and
                                terrorist financing identification and verification processes to be completed and agree
                                to the Privacy Agreement as set out in this document. A full copy of our Privacy Policy
                                is available</p>
                            <p style="padding-left: 8pt;text-indent: 0pt;text-align: left;"><a
                                    href="http://www.mitchcap.com.au/"
                                    style=" color: black; font-family:Calibri, sans-serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt;"
                                    target="_blank">at </a><a href="http://www.mitchcap.com.au/" target="_blank">www.mitchcap.com.au</a>
                            </p>
                            <p style="text-indent: 0pt;text-align: left;"><br/></p>
                            <p class="s7" style="padding-top: 3pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">
                                DECLARATION, CONSENTS AND ACKNOWLEDGEMENT</p>
                            <p style="padding-top: 7pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">To:
                                Mitchcap Pty Ltd. &amp; Wake Apac Pty Ltd.</p>
                            <p style="padding-top: 7pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">By
                                completing and submitting this Application Form together with the declarations and
                                consents it contains We agree that:</p>
                            <ul id="l4">
                                <li data-list-text=""><p
                                        style="padding-top: 7pt;padding-left: 43pt;text-indent: -18pt;text-align: left;">
                                        We have this Application Form and wish to apply for a bailment
                                        facility/Distribution Program with Mitchcap.</p></li>
                                <li data-list-text=""><p
                                        style="padding-top: 7pt;padding-left: 43pt;text-indent: -18pt;text-align: left;">
                                        All the details in this Application Form are true and correct;</p></li>
                                <li data-list-text=""><p
                                        style="padding-top: 7pt;padding-left: 44pt;text-indent: -18pt;line-height: 113%;text-align: left;">
                                        If requested, We will undertake to provide additional information and assistance
                                        to comply with all reasonable requests to facilitate the compliance with the
                                        AML/CTF, FATCA, CRS or any equivalent laws in any overseas jurisdiction;</p>
                                </li>
                                <li data-list-text=""><p
                                        style="padding-top: 6pt;padding-left: 44pt;text-indent: -18pt;line-height: 113%;text-align: left;">
                                        We have provided original or certified copies of appropriate identification
                                        documents in accordance with AML/CTF Requirements. Copies of the appropriate
                                        identification document(s) have been attached to this Application Form;</p>
                                    <p style="padding-top: 6pt;padding-left: 8pt;text-indent: 0pt;line-height: 114%;text-align: left;">
                                        Mitchcap may collect, store, use and disclose our personal information in
                                        accordance with the Privacy Act 1988 (Cth) and Trustee’s privacy policy.</p>
                                    <p style="padding-left: 8pt;text-indent: 0pt;text-align: left;">Further, by
                                        completing and submitting this Application form We acknowledge and agree:</p>
                                    <p style="text-indent: 0pt;text-align: left;"><br/></p></li>
                                <li data-list-text=""><p
                                        style="padding-left: 44pt;text-indent: -18pt;text-align: left;">That Wake APAC
                                        Pty Limited is not an employee, contractor, partner or agent of Mitchcap;</p>
                                </li>
                                <li data-list-text=""><p
                                        style="padding-top: 7pt;padding-left: 44pt;text-indent: -18pt;line-height: 113%;text-align: left;">
                                        That Wake APAC Pty Limited are unable to bind Mitchcap in any way or influence
                                        any decision of Mitchcap to provide a bailment facility/Distribution Program to
                                        you;</p></li>
                                <li data-list-text=""><p
                                        style="padding-top: 4pt;padding-left: 44pt;text-indent: -18pt;line-height: 113%;text-align: left;">
                                        Mitchcap or Wake APAC may accept or reject the application in whole or in part,
                                        and has absolute discretion to enter into a bailment facility as it thinks fit;
                                        and</p></li>
                                <li data-list-text=""><p
                                        style="padding-top: 6pt;padding-left: 44pt;text-indent: -18pt;line-height: 114%;text-align: left;">
                                        We have received the Privacy Act collection statement printed above and consent
                                        to our personal information being uses and disclosed in accordance with the
                                        Privacy Policy; and We may be asked to provide any information or records for
                                        the purposes of compliance with its obligations under the AML and We agree to
                                        comply with any request.</p></li>
                            </ul>
                            <p class="s7" style="padding-top: 1pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">
                                MITCHCAP PTY LTD PRIVACY POLICY – ACKNOWLEDGMENT AND CONSENT</p>
                            <p style="text-indent: 0pt;text-align: left;"><br/></p>
                            <p style="padding-left: 7pt;text-indent: 0pt;text-align: left;">This acknowledgment and
                                consent relates to the Privacy Policy of Mitchcap Pty Ltd (ACN 630 819 760), Wake Apac
                                Pty Ltd and our related entities.</p>
                            <p style="padding-top: 3pt;padding-left: 8pt;text-indent: 0pt;line-height: 114%;text-align: left;">
                                By signing below, I acknowledge that I have been provided with a printed copy or an
                                email link to the Privacy Policy, and given the opportunity to read and understand it. I
                                consent to my information being collected, held and used as permitted in the Privacy
                                Policy. If I am providing personal information of any other person, I affirm that I have
                                their consent to do so, on the same terms.</p>
                            <p class="s7" style="padding-top: 6pt;padding-left: 8pt;text-indent: 0pt;text-align: left;">
                                WAKE APAC DEALERSHIP ACKNOWLEDGEMENT</p>
                            <p style="padding-top: 7pt;padding-left: 8pt;text-indent: 0pt;line-height: 114%;text-align: left;">
                                By signing below, It is acknowledged and agreed that Wake APAC Pty Limited has the
                                absolute right and discretion to appoint as a dealer such person/s as it considers being
                                appropriate.</p>
                            <p style="text-indent: 0pt;text-align: left;"><br/></p>

                        </div>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')

        <script type="text/javascript">

            $(document).on('change', "input[name^='uppercontent']", function () {

                if ($('#uppercontent').is(':checked')) {

                    var options = {
                        'backdrop': 'static'
                    };
                    $('#uppercontentmodal').modal(options)

                } else {

                }
            });

            $(document).on('change', "input[name^='lowercontent']", function () {

                if ($('#lowercontent').is(':checked')) {

                    var options = {
                        'backdrop': 'static'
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
                document.getElementById("bailmentrow" + no + "").outerHTML = "";
            }

            function add_row() {
                var new_employer = document.getElementById("new_employer").value;
                var new_position = document.getElementById("new_position").value;
                var new_period = document.getElementById("new_period").value;
                var new_city = document.getElementById("new_city").value;
                var new_reason = document.getElementById("new_reason").value;

                /*<i title='Edit' id='edit_button"+table_len+"'  class='fas fa-edit' type='button' onclick='edit_row("+table_len+")'></i>*/
                var table = document.getElementById("data_table");
                var table_len = (table.rows.length) - 1;
                var row = table.insertRow(table_len).outerHTML = "<tr id='row" + table_len + "'>" +
                    "<td id='employer_row" + table_len + "'><input type='text' id='employer_row' name='employer_row[]' value='" + new_employer + "'></td>" +
                    "<td id='position_row" + table_len + "'><input type='text' id='position_row' name='position_row[]' value='" + new_position + "'></td>" +
                    "<td id='period_row" + table_len + "'><input type='text' id='period_row' name='period_row[]' value='" + new_period + "'></td>" +
                    "<td id='city_row" + table_len + "'><input type='text' id='city_row' name='city_row[]' value='" + new_city + "'></td>" +
                    "<td id='reason_row" + table_len + "'><input type='text' id='reason_row' name='reason_row[]' value='" + new_reason + "'></td>" +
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
                    "<td id='year_row" + table_len + "'><input type='text' id='year_row' name='year_row[]' value='" + new_year + "'></td>" +
                    "<td id='franchise_row" + table_len + "'><input type='text' id='franchise_row' name='franchise_row[]' value='" + new_franchise + "'></td>" +
                    "<td id='new_row" + table_len + "'><input type='text' id='new_row' name='new_row[]' value='" + new_new + "'></td>" +
                    "<td id='market_row" + table_len + "'><input type='text' id='market_row' name='market_row[]' value='" + new_market + "'></td>" +
                    "<td id='used_row" + table_len + "'><input type='text' id='used_row' name='used_row[]' value='" + new_used + "'></td>" +
                    "<td id='parts_row" + table_len + "'><input type='text' id='parts_row' name='parts_row[]' value='" + new_parts + "'></td>" +
                    "<td id='service_row" + table_len + "'><input type='text' id='service_row' name='service_row[]' value='" + new_service + "'></td>" +
                    "<td id='pf_row" + table_len + "'><input type='text' id='pf_row' name='pf_row[]' value='" + new_pf + "'></td>" +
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

        </script>
    @endpush

@endsection
