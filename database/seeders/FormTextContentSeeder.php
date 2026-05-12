<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FormTextContent;

class FormTextContentSeeder extends Seeder
{

    public function run()
    {
        $contents = [
            [
                'key'   => 'header_dealer_principal',
                'value' => 'DEALER PRINCIPAL ‐ AGENT REPRESENTATIVE',
            ],
            [
                'key'   => 'company_content',
                'value' => 'A Company requires an individual to act on its behalf for the purposes of the proposed bailment. This person may be a director, company secretary or other officer of the Company. This individual will be subject to AML identification and certification requirements unless the individual is a director of the company and so already subject to the AML requirements. Nomination of the individual as the Primary Contact Person will be evidence of the Borrower’s authorisation to act on behalf of the Company',
            ],
            [
                'key'   => 'primary_contact_person_name_label',
                'value' => 'Primary Contact Person Name:',
            ],
            [
                'key'   => 'primary_phone_label',
                'value' => 'Phone:',
            ],
            [
                'key'   => 'primary_fax_label',
                'value' => 'Fax:',
            ],
            [
                'key'   => 'primary_email_label',
                'value' => 'Email:',
            ],
            [
                'key'   => 'primary_address_label',
                'value' => 'Address:',
            ],
            [
                'key'   => 'primary_city_label',
                'value' => 'City:',
            ],
            [
                'key'   => 'primary_state_label',
                'value' => 'State:',
            ],
            [
                'key'   => 'primary_country_label',
                'value' => 'Country:',
            ],
            [
                'key'   => 'primary_zip_label',
                'value' => 'Zip:',
            ],
            [
                'key'   => 'applicant_company_name',
                'value' => 'ABOUT THE APPLICANT COMPANY',
            ],
            [
                'key'   => 'company_name',
                'value' => 'Name:',
            ],
            [
                'key'   => 'company_registered_office',
                'value' => 'Registered office:',
            ],
            [
                'key'   => 'company_business_office',
                'value' => 'Business office:',
            ],
            [
                'key'   => 'company_date_incorporated',
                'value' => 'Date incorporated',
            ],
            [
                'key'   => 'company_acn_abn',
                'value' => 'ACN/ABN:
',
            ],
            [
                'key'   => 'company_registered_office',
                'value' => 'Company Registered Office (No PO Box):',
            ],
            [
                'key'   => 'company_city',
                'value' => 'City:',
            ],
            [
                'key'   => 'company_state',
                'value' => 'State:',
            ],
            [
                'key'   => 'company_postcode',
                'value' => 'Postcode:',
            ],
            [
                'key'   => 'company_phone',
                'value' => 'Phone:',
            ],
            [
                'key'   => 'company_fax',
                'value' => 'Fax:',
            ],
            [
                'key'   => 'company_email',
                'value' => 'Email:',
            ],
            [
                'key'   => 'employment_background',
                'value' => 'EMPLOYMENT BACKGROUND',
            ],
            [
                'key'   => 'employment_background_marine',
                'value' => 'Have you ever owned or operated a Marine Dealership?:',
            ],
            [
                'key'   => 'employment_background_marine_position',
                'value' => 'Have you held any management positions in a Marine Dealership',
            ],
            [
                'key'   => 'previous_business',
                'value' => 'PREVIOUS BUSINESS EXPERIENCE (including non‐Marine)',
            ],
            [
                'key'   => 'previous_business_employer',
                'value' => 'Employer',
            ],
            [
                'key'   => 'previous_business_position',
                'value' => 'Position',
            ],
            [
                'key'   => 'previous_business_period',
                'value' => 'Period',
            ],
            [
                'key'   => 'previous_business_city',
                'value' => 'Suburb/City',
            ],
            [
                'key'   => 'previous_business_reason',
                'value' => 'Reason for change',
            ],
            [
                'key'   => 'business_history',
                'value' => 'BUSINESS HISTORY',
            ],
            [
                'key'   => 'business_history_interest',
                'value' => 'Details of other Franchises held and/or Business Interests',
            ],
            [
                'key'   => 'performance',
                'value' => 'Performance other brands',
            ],
            [
                'key'   => 'performance_year',
                'value' => 'Year',
            ],
            [
                'key'   => 'performance_franchise',
                'value' => 'Franchise',
            ],
            [
                'key'   => 'performance_new_units',
                'value' => 'New (units)',
            ],
            [
                'key'   => 'performance_market',
                'value' => 'Market (% share)',
            ],
            [
                'key'   => 'performance_used_units',
                'value' => 'Used (units)',
            ],
            [
                'key'   => 'performance_parts',
                'value' => 'Parts',
            ],
            [
                'key'   => 'performance_service',
                'value' => 'Service',
            ],
            [
                'key'   => 'performance_profit_loss',
                'value' => 'Profit/Loss',
            ],
            [
                'key'   => 'physical_facility',
                'value' => 'PHYSICAL FACILITIES',
            ],
            [
                'key'   => 'locations',
                'value' => 'LOCATIONS: (Must Select at least 1)',
            ],
            [
                'key'   => 'locations1',
                'value' => '(A) Sales – New',
            ],
            [
                'key'   => 'locations2',
                'value' => '(E) Parts – Workshop',
            ],
            [
                'key'   => 'locations3',
                'value' => '(B) Sales – Used',
            ],
            [
                'key'   => 'locations4',
                'value' => '(F) Parts – Retail',
            ],
            [
                'key'   => 'locations5',
                'value' => '(C) Service – Retail',
            ],
            [
                'key'   => 'locations6',
                'value' => '(G) Parts – Wholesale (where applicable)',
            ],
            [
                'key'   => 'locations7',
                'value' => '(D) Service – Pre Delivery',
            ],

            [
                'key'   => 'locations8',
                'value' => '(H) Admin – Main Administration',
            ],
            [
                'key'   => 'area',
                'value' => 'AREA',
            ],
            [
                'key'   => 'buildings',
                'value' => 'Buildings (M<sup>2</sup>)',
            ],
            [
                'key'   => 'yard',
                'value' => '(H) Admin – Main Administration',
            ],
            [
                'key'   => 'showroom',
                'value' => 'Showroom (+ sales offices)',
            ],

            [
                'key'   => 'used_boat_depart',
                'value' => 'Used Boat Department',
            ],
            [
                'key'   => 'parts_depart',
                'value' => 'Parts Department',
            ],
            [
                'key'   => 'service_depart',
                'value' => 'Service Department',
            ],
            [
                'key'   => 'cutomer_parking',
                'value' => 'Customer Parking',
            ],
            [
                'key'   => 'employee_parking',
                'value' => 'Employee Parking',
            ],
            [
                'key'   => 'storage_area',
                'value' => 'Showroom (+ sales offices)',
            ],
            [
                'key'   => 'general_admin_office',
                'value' => 'General Admin. Offices',
            ],
            [
                'key'   => 'other_build',
                'value' => 'Other',
            ],

            [
                'key'   => 'proposed_staffing',
                'value' => 'PROPOSED STAFFING',
            ],

            [
                'key'   => 'staffing_department',
                'value' => 'Department',
            ],
            [
                'key'   => 'staffing_employee',
                'value' => 'Other',
            ],
            [
                'key'   => 'staffing_namekey',
                'value' => 'Other',
            ],

            [
                'key'   => 'staffing_current',
                'value' => 'Current',
            ],
            [
                'key'   => 'staffing_proposed',
                'value' => 'Other',
            ],

            [
                'key'   => 'new_boat_sales',
                'value' => 'New Boat Sales',
            ],
            [
                'key'   => 'used_boat_sales',
                'value' => 'Used Boat Sales',
            ],
            [
                'key'   => 'staffing_service',
                'value' => 'Service',
            ],
            [
                'key'   => 'staffing_parts',
                'value' => 'Parts',
            ],
            [
                'key'   => 'staffing_admin',
                'value' => 'Administration',
            ],
            [
                'key'   => 'staffing_other',
                'value' => 'Other',
            ],

            [
                'key'   => 'floorplan_heading',
                'value' => 'FLOORPLAN FINANCE FACILITY REQUESTED',
            ],

            [
                'key'   => 'floorplan_finance',
                'value' => 'Floorplan Finance Facility Limit Required:',
            ],

            [
                'key'   => 'proposed_business_plan',
                'value' => 'PROPOSED BUSINESS PLAN (Atleast 1 or more Attachment FOR PROPOSED BUSINESS PLAN',
            ],
            [
                'key'   => 'proposed_business_plansupport',
                'value' => 'Please provide your proposed business plan in support of your application as an attachment.',
            ],

            [
                'key'   => 'proposed_id',
                'value' => 'ID',
            ],
            [
                'key'   => 'proposed_created',
                'value' => 'Created By',
            ],
            [
                'key'   => 'proposed_date',
                'value' => 'Date',
            ],
            [
                'key'   => 'proposed_name',
                'value' => 'Name',
            ],

            [
                'key'   => 'bailment_application',
                'value' => 'APPLICANT FOR BAILMENT FACILITY (Atleast 1 or more APPLICANT FOR BAILMENT FACILITY)',
            ],

            [
                'key'   => 'bailment_content',
                'value' => 'Please complete for each Director AND Ultimate Individual beneficial shareholder with greater than 25% shareholding',
            ],



            [
                'key'   => 'bailment_name',
                'value' => 'Name',
            ],
            [
                'key'   => 'bailment_givenname',
                'value' => 'Given Name/s',
            ],
            [
                'key'   => 'bailment_age',
                'value' => 'Age',
            ],
            [
                'key'   => 'bailment_dob',
                'value' => 'Date of Birth',
            ],
            [
                'key'   => 'bailment_driverlicence',
                'value' => 'Driver\'s License',
            ],
            [
                'key'   => 'bailment_driverlicence_expiry',
                'value' => 'Driver\'s License Expiry:',
            ],
            [
                'key'   => 'bailment_work',
                'value' => 'Work',
            ],
            [
                'key'   => 'bailment_mobile',
                'value' => 'Mobile',
            ],
            [
                'key'   => 'bailment_email',
                'value' => 'Email',
            ],
            [
                'key'   => 'bailment_address',
                'value' => 'Residential Address & Years Living There',
            ],
            [
                'key'   => 'bailment_dateappointed',
                'value' => 'Date Appointed Director',
            ],
            [
                'key'   => 'bailment_shareholder',
                'value' => 'Shareholder',
            ],
            [
                'key'   => 'bailment_ownership',
                'value' => '% Ulti-Beneficial Ownership',
            ],
            [
                'key'   => 'pdf_address',
                'value' => '<span>Wake APAC Pty Ltd</span>
                <span>70 Meroo Road</span>
                <span>Bomaderry, NSW 2541</span>
                <span>1 800 950 736</span>',
            ],
            [
                'key'   => 'pdf_heading',
                'value' => '<h1>
            APPLICATION FOR <br>
            DEALERSHIP & FLOORPLAN <br>
            FINANCE
        </h1>',
            ],
            [
                'key'   => 'pdf_heading_content',
                'value' => '<div class="col-md-12 header-bar tagline-pro1" style="text-align: left;">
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


    </div>',
            ],
            [
                'key'   => 'pdf_declaration',
                'value' => '<h4>DECLARATION</h4>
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
                discretion to appoint as a dealer such person/s as it considers being appropriate. </p>',
            ],





        ];

        foreach ($contents as $content) {
            FormTextContent::updateOrCreate(
                ['key' => $content[ 'key' ]],
                ['content' => $content[ 'value' ]]
            );
        }
    }
}
