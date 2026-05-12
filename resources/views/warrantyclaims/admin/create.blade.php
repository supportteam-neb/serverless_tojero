@extends('layouts.app')
@section('title', 'Create New '. ($orgsettings->warranty ?? 'Warranty').' Claim')
@section('content')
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
    <div class="container inner-main main-admindash">
        <div class="justify-content-center">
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
            <div class="card">
                <div class="card-header">Create New {{ $orgsettings->warranty ?? 'Warranty' }} Claim
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('warrantyclaimsadmin.index') }}">{{ $orgsettings->warranty ?? 'Warranty' }} Claims</a>
                </span>
                </div>

                <div class="card-body">

                    <div class="row">
                        <div class="col-xl-12 col-lg-12">

                            <div class="form-group disabled-dealers">
                                <strong>Dealer</strong>
                                <select id="dealerselect" class="form-control" name="dealers" required>
                                    <option value="" disabled selected>Select Dealer</option>

                                    @foreach ($dealers as $dealer)
                                        <option value="{{$dealer->id}}" name="{{$dealer->name}}">
                                            {{$dealer->name}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group disabled-manufacturer" style="display: none;">
                                <strong>Manufacturer</strong>
                                <select id="boats" class="form-control" name="boats" required>

                                </select>
                            </div>


                            <div id="products-add" style="display: none;">
                                <p>
                                    Enter the <span id="warmap_text"></span>, then press the "Next" button.</p>
                                <div class="form-group disabled-hull">
                                    <strong id="warmap_label"></strong>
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
                        <div id="hull-error" class="text-danger mt-2" style="display:none;"></div>

                        <div class="col-sm-12">

                            <br />
                            <div id="show_newcustomer" style="display: none;">
                                <div  class="accordion">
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
                                                            <label for="firstname" class="required"><strong>First name:</strong></label>
                                                            <input type="text" placeholder="First Name" class="form-control" id="firstname" required name="firstname"
                                                                   value="{{ old('firstname') }}"/>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="lastname" class="required"><strong>Last name:</strong></label>
                                                            <input type="text" placeholder="Last Name" class="form-control" id="lastname" required name="lastname"
                                                                   value="{{ old('lastname') }}"/>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="company_owned"><strong>Is this product company owned?</strong></label>
                                                            <input type="checkbox" placeholder="Name" class="form-control" id="company_owned"  name="company_owned"
                                                                   value="1"/>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="companyname"><strong>Company name:</strong></label>
                                                            <input type="text" placeholder="Company Name" class="form-control" id="companyname"  name="companyname"
                                                                   value="{{ old('companyname') }}"/>
                                                        </div>
                                                    </div>
                                                </div>



                                                <div class="row">
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="birthday"><strong>Birthday</strong></label>
                                                            <input type="date" placeholder="Birthday" class="form-control" id="birthday"  name="birthday"
                                                                   value="{{ old('birthday') }}"/>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="alt_contact_type"><strong>Alt. contact type</strong></label>
                                                            <select name="alt_contact_type" class="form-control" id="alt_contact_type">
                                                                <option value="">Select</option>

                                                                <option value="Co-Owner">Co-Owner</option>
                                                                <option value="Spouse">Spouse</option>
                                                                <option value="Relative">Relative</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="alt_firstname"><strong>Alt. contact first name</strong></label>
                                                            <input type="text" placeholder="Alt. contact first name" class="form-control" id="alt_firstname"  name="alt_firstname"
                                                                   value="{{ old('alt_firstname') }}"/>
                                                        </div></div>


                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="alt_lastname"><strong>Alt. contact last name</strong></label>
                                                            <input type="text" placeholder="Alt. contact last name" class="form-control" id="alt_lastname"  name="alt_lastname"
                                                                   value="{{ old('alt_lastname') }}"/>
                                                        </div></div>
                                                </div>
                                                <div class="row">

                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="alt_birthday"><strong>Alt. contact birthday</strong></label>
                                                            <input type="date" placeholder="Alt. contact birthday" class="form-control" id="alt_birthday"  name="alt_birthday"
                                                                   value="{{ old('alt_birthday') }}"/>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="cust_type"><strong>Customer type</strong></label>
                                                            <input type="text" placeholder="" class="form-control" id="cust_type" name="cust_type"
                                                                   value="Prospect" disabled/>
                                                        </div></div>


                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="country" class="required"><strong>Country</strong></label>
                                                            <input type="text" placeholder="" class="form-control" id="country" name="country"
                                                                   value="" required/>
                                                        </div></div>

                                                    <div class="col-sm-3">  <div class="form-group">
                                                            <label for="address1" class="required"><strong>Address 1</strong></label>
                                                            <input type="text" class="form-control" id="address1" placeholder=""
                                                                   name="address1" value="{{ old('address1') }}" required>
                                                        </div></div>

                                                </div>

                                                <div class="row">

                                                    <div class="col-sm-3">

                                                        <div class="form-group">
                                                            <label for="address2"><strong>Address 2</strong></label>
                                                            <input type="text" class="form-control" id="address2" placeholder=""
                                                                   name="address2" value="{{ old('address2') }}" >
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="state" class="required"><strong>State</strong></label>
                                                            <input type="text" placeholder="" class="form-control" id="state" name="state"
                                                                   value="" required/>
                                                        </div></div>

                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="city" class="required"><strong>City</strong></label>
                                                            <input type="text" placeholder="" class="form-control" id="city" name="city"
                                                                   value="" required/>
                                                        </div></div>

                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="zip" class="required"><strong>Postal code</strong></label>
                                                            <input type="text" class="form-control" id="zip" name="zip" value="{{ old('zip') }}"
                                                                   placeholder="Zip" required>
                                                        </div>

                                                    </div>


                                                </div>

                                                <div class="row">


                                                    <div class="col-sm-3">

                                                        <div class="form-group">
                                                            <label for="homephone"><strong>Home Phone</strong></label>
                                                            <input type="text" class="form-control" id="homephone" placeholder="Home Phone" name="homephone"
                                                                   value="{{ old('homephone') }}" >
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">

                                                        <div class="form-group">
                                                            <label for="cellphone"><strong>Cell Phone</strong></label>
                                                            <input type="text" class="form-control" id="cellphone" placeholder="Cell Phone" name="cellphone"
                                                                   value="{{ old('cellphone') }}" >
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="companyphone"><strong>Company Phone</strong></label>
                                                            <input type="text" class="form-control" id="companyphone" placeholder="Company Phone" name="companyphone"
                                                                   value="{{ old('companyphone') }}" >
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-3">

                                                        <div class="form-group">
                                                            <label for="email" class="required"><strong>Email</strong></label>
                                                            <input placeholder="Email" class="form-control" id="email" name="email" type="text"
                                                                   value="{{ old('email') }}" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">


                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label for="cust_id"><strong>Customer ID</strong></label>
                                                            <input type="text"  class="form-control" id="cust_id" name="cust_id"
                                                                   value="New" disabled/>
                                                        </div></div>


                                                </div>

                                                <input type="hidden"  class="form-control" id="redirect" name="redirect"
                                                       value="warranty" />
                                                <input type="hidden"  class="form-control" id="dealerselectid" name="dealerselectid"
                                                       value="" />
                                                <br>
                                                <button name="redirect" type="submit" class="btn green-btn" value="warranty">Save</button>

                                                {!! Form::close() !!}

                                            </div>
                                        </dd>
                                    </dl>


                                    <table id="editable" class="bordered" width="100%">
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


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

                            <div class="col-sm-12"><div class="form-group"><label for="date_owned">Date Owned:	</label><input type="date"  class="form-control" id="date_owned"  name="date_owned" required  value="" max="<?php echo date("Y-m-d"); ?>" /></div>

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

                            <div class="col-sm-12"><div class="form-group"><label for="dealer_claim">Dealer Claim:	</label><input type="text" class="form-control" id="dealer_claim_textbox_modal" placeholder="Dealer Claim" required=""></div>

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

    @push('style')
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
        <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>

    @endpush


    @push('scripts')
      {{--  <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>--}}
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
        <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>

        <script>
            var boatmodules = @json($boatmodules);
            $('#dealerselect').select2();


            $('#boats').on('change', function () {
                $(this).prop('disabled', true);
                $('#products-add').show();

                var selectedBoatId = $(this).val();  // Get selected boat id
                var warmapValue = boatmodules[selectedBoatId]; // Get value from mapping

                // If it's a JSON array like ["hull_id"], take first value
                if (Array.isArray(warmapValue)) {
                    warmapValue = warmapValue[0];
                }

                // Convert to friendly label
                var label = warmapValue.replace(/_/g, ' ');
                var tra = "{{config('labels.trailer_label')}}";
                var eng = "{{config('labels.engine_label')}}";
                var hul = "{{config('labels.hull_label')}}";

// Normalize and replace special cases (case-insensitive)
                label = label.replace(/trailer id/i, tra)
                    .replace(/engine no/i, eng)
                .replace(/hull id/i, hul);

// Convert to Title Case (first letter of each word capitalized)
              //  label = label.replace(/\w\S*/g, function(txt) {
             //       return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
             //   });
             //   label = label.replace(/\bSn\b/g, 'SN');
                //console.log(label);


                // Update both span and strong label
                $('#warmap_text').text(label);
                $('#warmap_label').text(label + ":");

                // Set the select input's name dynamically
                $('#hull_id').attr('name', warmapValue);
            });

            $('#dealerselect').on('change', function () {
                let dealerId = $(this).val();

                if (!dealerId) return;

                // Show Manufacturer / Boats select
                $('#boats').closest('.disabled-manufacturer').show();

                // Disable dealer select after choosing
                $(this).prop('disabled', true);

                // Fetch boats for selected dealer
                $.ajax({
                    url: `/dealerwarranty/${dealerId}/boats`,
                    type: 'GET',
                    dataType: 'json',
                    success: function (boats) {
                        const $boatsDropdown = $('#boats');
                        $boatsDropdown.empty();
                        $boatsDropdown.append('<option value="">Select {{$product_name}}</option>');

                        if (boats.length > 0) {
                            boats.forEach(function (boat) {
                                $boatsDropdown.append(`<option value="${boat.id}">${boat.name}</option>`);
                            });
                            $boatsDropdown.prop('disabled', false);
                        } else {
                            $boatsDropdown.append('<option value="" disabled>No boats available</option>');
                            $boatsDropdown.prop('disabled', true);
                        }
                        $('#boats').select2();
                    },
                    error: function () {
                        alert('Failed to fetch boats for this dealer.');
                        $('#boats').prop('disabled', true);
                    }
                });
            });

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
            $('#hull_id').select2({
                minimumInputLength: 5, // ✅ Only trigger AJAX after 5 characters
                ajax: {
                    url: '/customerapi/search-product-hull-id',
                    type: "post",
                    dataType: 'json',
                    delay: 250,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function (params) {
                        let dealer_id = $('#dealerselect').val();
                        let boat_id = $('#boats').val();
                        return {
                            searchTerm: params.term, // search term
                            dealer_id: dealer_id,
                            boat_id: boat_id,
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

            $('#next-btn').on('click', function (e) {
                e.preventDefault(); // 🚫 STOP page reload

                let $btn = $(this);
                let $hull = $('#hull_id');

                let hull_id   = $hull.val();
                let hull_text = $('#hull_id option:selected').text();

                // ❌ VALIDATION: Empty or invalid selection
                if (!hull_id || hull_id.trim() === '') {
                    $('#hull-error')
                        .text('Please enter a Valid Hull SN / Product SN / Eng SN / VIN')
                        .show();

                    $hull.focus();
                    return false; // STOP execution
                }

                // ✅ Clear error if valid
                $('#hull-error').hide().text('');

                // UI changes
                $btn.remove();
                $('#loading').show();
                $hull.prop('disabled', true);

                // AJAX call
                $.ajax({
                    type: 'POST',
                    url: '/warrantyclaim/search-hull-order',
                    data: {
                        hull_id: hull_id,
                        hull_text: hull_text
                    },
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (result) {
                        $('#hulldetails').html(result);
                    },
                    error: function () {
                        $('#loading').hide();
                        alert('Something went wrong. Please try again.');
                    }
                });
            });

            $(document).ready(function () {




                $('#from_warranty').submit(function (event) {
                    event.preventDefault();

                    $.ajax({
                        type: "POST",
                        url: "{{ route('customer.storecustomer') }}",
                        data: $(this).serialize(),
                        success: function (data) {
                            alert("Customer Added Successfully");


                          //  $("form").trigger("reset");

                            $("#customer_add").trigger("click");

                        }
                    });
                });


                $('#hulldetails').on('click', function () {
                    let product = $('input[name="product"]:checked').val();
                    let customer = $('input[name="customer"]:checked').val();
                    let dealer_stock = $('input[name="flexRadioDefault"]:checked').val();

                    if ((product == 'no' || customer == 'no')) {
                        location.href = '/warrantyclaimsadmin/create'
                        return;
                    }
                    if (product == 'yes' && customer == 'yes') {

                        $('#claim').css('display', 'block');
                        $('#dealer_claim').css('display', 'block');



                    }

                    if (product == 'yes'){

                        $('#next_steps').css('display', 'block');

                    }

                    if(dealer_stock == "dealer")
                    {
                        $('#dealerstockstep').css('display', 'block');
                        $('#show_newcustomer').css('display', 'none');
                        $('#claim').css('display', 'block');
                        localStorage.setItem('selectedTabBoat', '#received');
                        // $('#editable').html('');

                    }

                    if(dealer_stock == "customer") {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });
                        let hull_id = $("select#hull_id option").filter(":selected").val();

                        var checkboat = '';
                        let dealer_id = $('#dealerselect').val();
                        $.ajax({
                            type: "POST",
                            url: "{{ route('warranty.checkboatrecieved') }}",
                            data: {order_id: hull_id,dealer_id:dealer_id},
                            async: false,
                            success: function (text) {
                                checkboat = text;

                            }
                        });


                        if (checkboat !== 1) {
                            $('#dealerstockstep').css('display', 'none');
                            $('#claim').css('display', 'none');
                            $('#show_newcustomer').html('');
                            $('#show_newcustomer').html(checkboat);
                            $('#show_newcustomer').css('display', 'block');
                            localStorage.setItem('selectedTabBoat', '#received');
                        } else {


                            $('#dealerstockstep').css('display', 'none');
                            $('#claim').css('display', 'none');
                            $('#show_newcustomer').css('display', 'block');
                            let dealer_id = $('#dealerselect').val();
                            var response = '';
                            $.ajax({
                                type: "POST",
                                url: "{{ route('customer.dealersearch') }}",
                                data: {assign: "warranty",dealer_id:dealer_id},
                                async: false,
                                success: function (text) {
                                    response = text.data;
                                    // console.log(response)

                                }
                            });

                            var columnDefs = [

                                {
                                    title: "Action",
                                    width: "20%",
                                    data: null,
                                    targets: 0,
                                    render: function(data, type, full, meta){
                                        if(type === 'display'){
                                            data = '<input type="radio" name="assign_boat_id" id="assign_boat_id" value="' + data['id'] + '">';
                                        }

                                        return data;
                                    }
                                },
                                {
                                    title: "Customer",
                                    width: "20%",
                                    data: null,
                                    targets: 1,
                                    visible: false,
                                    render: function (data) {
                                        return (data['customer']);
                                    }
                                },

                                {
                                    title: "First Name",
                                    width: "20%",
                                    data: null,
                                    targets: 2,
                                    render: function (data) {
                                        return (data['firstname']);
                                    }
                                },
                                {
                                    title: "Last Name",
                                    width: "20%",
                                    data: null,
                                    targets: 3,
                                    render: function (data) {
                                        return (data['lastname']);
                                    }
                                },
                                {
                                    title: "Birthday",
                                    width: "20%",
                                    data: null,
                                    targets: 4,
                                    visible: false,
                                    render: function (data) {
                                        return (data['birthday']);
                                    }
                                },
                                {
                                    title: "Alt Contact Type",
                                    width: "20%",
                                    data: null,
                                    targets: 5,
                                    visible: false,
                                    render: function (data) {
                                        return (data['alt_contact_type']);
                                    }
                                },
                                {
                                    title: "Alt Contact First Name",
                                    width: "20%",
                                    data: null,
                                    targets: 6,
                                    render: function (data) {
                                        return (data['alt_firstname']);
                                    }
                                },
                                {
                                    title: "Alt Contact Last Name",
                                    width: "20%",
                                    data: null,
                                    targets: 7,
                                    render: function (data) {
                                        return (data['alt_lastname']);
                                    }
                                },
                                {
                                    title: "Alt Contact Birthday",
                                    width: "20%",
                                    data: null,
                                    targets: 8,
                                    visible: false,
                                    render: function (data) {
                                        return (data['alt_birthday']);
                                    }
                                },
                                {
                                    title: "Company Owned",
                                    width: "20%",
                                    data: null,
                                    targets: 9,
                                    visible: false,
                                    render: function (data) {
                                        return (data['company_owned']);
                                    }
                                },
                                {
                                    title: "Company Name",
                                    width: "20%",
                                    data: null,
                                    targets: 10,
                                    render: function (data) {
                                        return (data['companyname']);
                                    }
                                }, {
                                    title: "Address1",
                                    width: "20%",
                                    data: null,
                                    targets: 11,
                                    render: function (data) {
                                        return (data['address1']);
                                    }
                                }, {
                                    title: "Address2",
                                    width: "20%",
                                    data: null,
                                    targets: 12,
                                    visible: false,
                                    render: function (data) {
                                        return (data['address2']);
                                    }
                                }, {
                                    title: "City",
                                    width: "20%",
                                    data: null,
                                    targets: 13,
                                    render: function (data) {
                                        return (data['city']);
                                    }
                                },
                                {
                                    title: "Country",
                                    width: "20%",
                                    data: null,
                                    targets: 14,
                                    render: function (data) {
                                        return (data['country']);
                                    }
                                },
                                {
                                    title: "State",
                                    width: "20%",
                                    data: null,
                                    targets: 15,
                                    render: function (data) {
                                        return (data['state']);
                                    }
                                },
                                {
                                    title: "Postal",
                                    width: "20%",
                                    data: null,
                                    targets: 16,
                                    render: function (data) {
                                        return (data['zip']);
                                    }
                                },
                                {
                                    title: "Cell Phone",
                                    width: "20%",
                                    data: null,
                                    targets: 17,
                                    render: function (data) {
                                        return (data['cellphone']);
                                    }
                                },
                                {
                                    title: "Home Phone",
                                    width: "20%",
                                    data: null,
                                    targets: 18,
                                    visible: false,
                                    render: function (data) {
                                        return (data['homephone']);
                                    }
                                },
                                {
                                    title: "Company Phone",
                                    width: "20%",
                                    data: null,
                                    targets: 19,
                                    visible: false,
                                    render: function (data) {
                                        return (data['companyphone']);
                                    }
                                },
                                {
                                    title: "Email",
                                    width: "20%",
                                    data: null,
                                    targets: 20,
                                    render: function (data) {
                                        return (data['email']);
                                    }
                                },
                                {
                                    title: "Type",
                                    width: "20%",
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
                                "colResize": {
                                    isEnabled: true,
                                    hoverClass: 'dt-colresizable-hover',
                                    hasBoundCheck: true,
                                    minBoundClass: 'dt-colresizable-bound-min',
                                    maxBoundClass: 'dt-colresizable-bound-max',
                                    saveState: true,
                                    isResizable: function (column) {
                                        return column.idx !== 35;
                                    },
                                    onResize: function (column) {
                                        //console.log('...resizing...');
                                    },
                                    onResizeEnd: function (column, columns) {

                                        // console.log('I have been resized!');
                                    },
                                    stateSaveCallback: function (settings, data) {
                                        //  let stateStorageName = window.location.pathname + "/colResizeStateDataBoatDashboard";
                                        let stateStorageName = "/customer/colResizeStateDataBoatDashboard";
                                        localStorage.setItem(stateStorageName, JSON.stringify(data));

                                        let length = stateStorageName.length;
                                        $.ajax({
                                            url: '/set-width-of-column/' + length,
                                            type: 'POST',
                                            data: {
                                                userwidth: data,
                                                type: "customer",
                                            },
                                            dataType: 'json',
                                            headers: {
                                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                            },
                                            success: function (res) {

                                                console.log(res);
                                            }
                                        });
                                    },
                                    stateLoadCallback: function (settings) {
                                        // let stateStorageName = window.location.pathname + "/colResizeStateDataBoatDashboard",

                                        let stateStorageName = "/customer/colResizeStateDataBoatDashboard",
                                            data = localStorage.getItem(stateStorageName);

                                        return data != null ? JSON.parse(data) : null;
                                    }
                                },
                                deferRender: true,
                                /* dom: 't',*/
                                dom: 'l<"toolbar">frtip',

                                //dom: 'l<"toolbar">frtip',
                                // colReorder: true,
                                scrollX: true,
                                // scrollCollapse: true,
                                //scroller: true,
                                data: response,
                                //hidded_col: hidded_columns,


                                initComplete: function (settings) {


                                    //Add JQueryUI resizable functionality to each th in the ScrollHead table

                                    let stateStorageName = "/customer/colResizeStateDataBoatDashboard",
                                        data = localStorage.getItem(stateStorageName);
                                    var datanew = JSON.parse(data);


                                    var i = 0;
                                    columnDefs.forEach(function (columnDef) {

                                        // If there is, set the width of this columnDef in px

                                        columnDef.width = datanew[i] + 'px !important';


                                        i = i + 1;

                                    });

                                    /* $('#' + tableId + '_wrapper .dataTables_scrollHead thead th').resizable({

                                         handles: "e",

                                         alsoResize: '#' + tableId + '_wrapper .dataTables_scrollHead table', //Not essential but makes the resizing smoother

                                         stop: function () {

                                             saveColumnSettings();

                                             loadDataTable();
                                         }
                                     });*/
                                },
                            });

                        }

                    }

                });



                //  $('#claim').on('click', function () {
                $('#hulldetails').on("click", "#claim", function (e) {

                    let customer_id = $('#customer_id').val();
                    let hull_id = $("select#hull_id option").filter(":selected").val();
                    let hull_text = $('#hull_id').text();
                    let manufacture_id = $('#boats').val();
                    var dealer_claim_textbox = $('#dealer_claim_textbox').val();
                    if(dealer_claim_textbox == ""){

                        alert('Please enter Dealer Claim');
                        $('#dealer_claim_textbox').focus();
                        return false;
                    }

                    let dealer_id = $('#dealerselect').val();
                    $.ajax({
                        type: 'POST',
                        url: '/warrantyclaimsadmin/warranty-post',
                        data: {
                            order_id: hull_id,
                            customer_id: customer_id,
                            dealer_claim: $('#dealer_claim_textbox').val(),
                            hull_id_text: hull_text,
                            dealer_id:dealer_id,
                            manufacture_id:manufacture_id,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {
                            location.href = '/warrantyclaimsadmin/' + result.id + '/edit';
                            // console.log(result)
                        },
                    });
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
                    let dealer_id = $('#dealerselect').val();
                    if(date_owned == "")
                    {
                        alert("Please Select Date Owned");
                        return false;
                    }
                    event.preventDefault();

                    $.ajax({
                        type: "POST",
                        url: "{{ route('customer.addproductscustomer') }}",
                        data: {
                            date_owned:date_owned,
                            hull_id: hull_text,
                            order_id: hull_id,
                            customer_id: customer_id,
                            dealer_id:dealer_id,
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


                    let customer_id = $('#customer_id').val();
                    let hull_id = $("select#hull_id option").filter(":selected").val();
                    let hull_text = $('#hull_id').text();
                    let manufacture_id = $('#boats').val();
                    var dealer_claim_textbox = $('#dealer_claim_textbox_modal').val();
                    if(dealer_claim_textbox == ""){

                        alert('Please enter Dealer Claim');
                        $('#dealer_claim_textbox_modal').focus();
                        return false;
                    }

                    let dealer_id = $('#dealerselect').val();
                    $.ajax({
                        type: 'POST',
                        url: '/warrantyclaimsadmin/warranty-post',
                        data: {
                            order_id: hull_id,
                            customer_id: customer_id,
                            dealer_claim: $('#dealer_claim_textbox_modal').val(),
                            hull_id_text: hull_text,
                            dealer_id:dealer_id,
                            manufacture_id:manufacture_id,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {
                            location.href = '/warrantyclaimsadmin/' + result.id + '/edit';
                            // console.log(result)
                        },
                    });

                });
            });


        </script>
    @endpush



@endsection
