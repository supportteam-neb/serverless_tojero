@extends('layouts.app')
@section('title', 'Admin Edit CRM form')
@section('content')
    <style>
        .required:after {
            content: " *";
            color: red;
        }

        .row.persnoal-info {
            border: 2px solid #ccc !important;
            padding: 10px;
            margin-bottom: 20px;
        }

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
    </style>
    <div class="container">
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
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif

                <div class="card">
                    <div class="editcrmform">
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
                                        onclick="location.href='{{ route('prospect.index') }}'">Back
                                </button>

                            </li>

                        </ul>
                    </div>

                <div class="card-body">

                    <div class="row persnoal-info">

                        <label class="switch">
                            <input
                                type="checkbox" class="form-check-input required-toggle"
                                name="personal_information_label_show"
                                id="personal_information_label_show"
                                data-field="personal_information_label_show"
                                value="1"
                                {{ !empty($formContents['personal_information_label_show_required']) && $formContents['personal_information_label_show_required'] == 1 ? 'checked' : '' }}>
                            <span class="slider round"></span>
                        </label>
                        <span id="personal_information_label"  contenteditable="true" data-placeholder="Enter text here..." class="editable-block">{!! $formContents['personal_information_label'] ?? 'Personal Information:' !!}</span>
                        <div class="col-sm-12">


                            <div class="form-group">
                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="firstname_label_show"
                                        id="firstname_label_show"
                                        data-field="firstname_label_show"
                                        value="1"
                                        {{ !empty($formContents['firstname_label_show_required']) && $formContents['firstname_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="firstname_label"
                                       id="firstname_label_required"
                                    {{ !empty($formContents['firstname_label_required']) && $formContents['firstname_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Name" class="{{ !empty($formContents['firstname_label_required']) && $formContents['firstname_label_required'] == 1 ? 'required' : '' }}"><strong id="firstname_label"  contenteditable="true"
                                                                            data-placeholder="Enter text here..."
                                                                            class="editable-block">{!! $formContents['firstname_label'] ?? 'First Name:' !!}</strong></label>
                                <input type="text"  class="form-control" id="firstname" required
                                       name="firstname"
                                       value="{{ old('firstname') }}" disabled/>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">

                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="lastname_label_show"
                                        id="lastname_label_show"
                                        data-field="firstname_label_show"
                                        value="1"
                                        {{ !empty($formContents['lastname_label_show_required']) && $formContents['lastname_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>


                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="lastname_label"
                                       id="lastname_label_required"
                                    {{ !empty($formContents['lastname_label_required']) && $formContents['lastname_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Name" class="{{ !empty($formContents['lastname_label_required']) && $formContents['lastname_label_required'] == 1 ? 'required' : '' }}"><strong id="lastname_label"  contenteditable="true"
                                                                           data-placeholder="Enter text here..."
                                                                           class="editable-block">{!! $formContents['lastname_label'] ?? 'Last Name:' !!}</strong></label>
                                <input type="text"  class="form-control" id="lastname" required
                                       name="lastname"
                                       value="{{ old('lastname') }}" disabled/>
                            </div>
                        </div>

                        <div class="col-sm-12">

                            <div class="form-group">
                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="phone_label_show"
                                        id="phone_label_show"
                                        data-field="phone_label_show"
                                        value="1"
                                        {{ !empty($formContents['phone_label_show_required']) && $formContents['phone_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="phone_label"
                                       id="phone_label_required"
                                    {{ !empty($formContents['phone_label_required']) && $formContents['phone_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Phone Number" class="{{ !empty($formContents['phone_label_required']) && $formContents['phone_label_required'] == 1 ? 'required' : '' }}"><strong id="phone_label"  contenteditable="true"
                                                                                   data-placeholder="Enter text here..."
                                                                                   class="editable-block">{!! $formContents['phone_label'] ?? 'Phone Number' !!}</strong></label>
                                <input type="text" class="form-control" id="cellphone"
                                       name="cellphone"
                                       value="{{ old('cellphone') }}" disabled/>
                            </div>
                        </div>

                        <div class="col-sm-12">

                            <div class="form-group">

                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="email_label_show"
                                        id="email_label_show"
                                        data-field="email_label_show"
                                        value="1"
                                        {{ !empty($formContents['email_label_show_required']) && $formContents['email_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="email_label"
                                       id="email_label_required"
                                    {{ !empty($formContents['email_label_required']) && $formContents['email_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="email" class="{{ !empty($formContents['email_label_required']) && $formContents['email_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="email_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['email_label'] ?? 'Email' !!}</strong>
                                </label>
                                <input disabled class="form-control" id="email" name="email" type="text"
                                       value="{{ old('email') }}">
                            </div>
                        </div>


                        <div class="col-sm-12">
                            <div class="form-group">

                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="city_label_show"
                                        id="city_label_show"
                                        data-field="city_label_show"
                                        value="1"
                                        {{ !empty($formContents['city_label_show_required']) && $formContents['city_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="city_label"
                                       id="city_label_required"
                                    {{ !empty($formContents['city_label_required']) && $formContents['city_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Location (Town)" class="{{ !empty($formContents['city_label_required']) && $formContents['city_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="city_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['city_label'] ?? 'Location (Town)' !!}</strong>
                                </label>
                                <input type="text" placeholder="" class="form-control" id="city" name="city"
                                       value="" disabled />
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">

                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="state_label_show"
                                        id="state_label_show"
                                        data-field="state_label_show"
                                        value="1"
                                        {{ !empty($formContents['state_label_show_required']) && $formContents['state_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="state_label"
                                       id="state_label_required"
                                    {{ !empty($formContents['state_label_required']) && $formContents['state_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="state" class="{{ !empty($formContents['state_label_required']) && $formContents['state_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="state_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['state_label'] ?? 'State' !!}</strong>
                                </label>
                                <input type="text" placeholder="" class="form-control" id="state" name="state"
                                       value="" disabled/>
                            </div>
                        </div>


                        <div class="col-sm-12">
                            <div class="form-group">
                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="zip_label_show"
                                        id="zip_label_show"
                                        data-field="zip_label_show"
                                        value="1"
                                        {{ !empty($formContents['zip_label_show_required']) && $formContents['zip_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="zip_label"
                                       id="zip_label_required"
                                    {{ !empty($formContents['zip_label_required']) && $formContents['zip_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="zip" class="{{ !empty($formContents['zip_label_required']) && $formContents['zip_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="zip_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['zip_label'] ?? 'Postal code' !!}</strong>
                                </label>
                                <input type="text" class="form-control" id="inputZip" name="zip"
                                       value="{{ old('zip') }}"
                                       disabled>
                            </div>

                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">

                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="partner_label_show"
                                        id="partner_label_show"
                                        data-field="partner_label_show"
                                        value="1"
                                        {{ !empty($formContents['partner_label_show_required']) && $formContents['partner_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="partner_label"
                                       id="partner_label_required"
                                    {{ !empty($formContents['partner_label_required']) && $formContents['partner_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Partner Name" class="{{ !empty($formContents['partner_label_required']) && $formContents['partner_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="partner_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['partner_label'] ?? 'Partner Name' !!}</strong>
                                </label>
                                <input type="text" disabled class="form-control"
                                       id="alt_firstname" name="alt_firstname"
                                       value="{{ old('alt_firstname') }}"/>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">

                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="kids_label_show"
                                        id="kids_label_show"
                                        data-field="kids_label_show"
                                        value="1"
                                        {{ !empty($formContents['kids_label_show_required']) && $formContents['kids_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="kids_label"
                                       id="kids_label_required"
                                    {{ !empty($formContents['kids_label_required']) && $formContents['kids_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Kids" class="{{ !empty($formContents['kids_label_required']) && $formContents['kids_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="kids_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['kids_label'] ?? 'Kids' !!}</strong>
                                </label>

                                <input type="text" disabled class="form-control" id="kids"
                                       name="kids"
                                       value="{{ old('kids') }}"/>


                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">

                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="animal_label_show"
                                        id="animal_label_show"
                                        data-field="animal_label_show"
                                        value="1"
                                        {{ !empty($formContents['animal_label_show_required']) && $formContents['animal_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="animal_label"
                                       id="animal_label_required"
                                    {{ !empty($formContents['animal_label_required']) && $formContents['animal_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Animals" class="{{ !empty($formContents['animal_label_required']) && $formContents['animal_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="animal_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['animal_label'] ?? 'Animals' !!}</strong>
                                </label>

                                <input type="text" disabled class="form-control" id="animals"
                                       name="animals"
                                       value="{{ old('animals') }}"/>


                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">

                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="holiday_label_show"
                                        id="holiday_label_show"
                                        data-field="holiday_label_show"
                                        value="1"
                                        {{ !empty($formContents['holiday_label_show_required']) && $formContents['holiday_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="holiday_label"
                                       id="holiday_label_required"
                                    {{ !empty($formContents['holiday_label_required']) && $formContents['holiday_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Holiday" class="{{ !empty($formContents['holiday_label_required']) && $formContents['holiday_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="holiday_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['holiday_label'] ?? 'Holiday Location' !!}</strong>
                                </label>

                                <input type="text" disabled class="form-control"
                                       id="holiday_location"
                                       name="holiday_location"
                                       value="{{ old('holiday_location') }}"/>


                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">

                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="business_label_show"
                                        id="business_label_show"
                                        data-field="business_label_show"
                                        value="1"
                                        {{ !empty($formContents['business_label_show_required']) && $formContents['business_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="business_label"
                                       id="business_label_required"
                                    {{ !empty($formContents['business_label_required']) && $formContents['business_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Business" class="{{ !empty($formContents['business_label_required']) && $formContents['business_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="business_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['business_label'] ?? 'Business name and
                                        information (website ect)' !!}</strong>
                                </label>
                                <input type="text" disabled class="form-control" id="companyname"
                                       name="companyname"
                                       value="{{ old('companyname') }}"/>
                            </div>
                        </div>


                    </div>


                    <div class="row persnoal-info">

                        <label class="switch">
                            <input
                                type="checkbox" class="form-check-input required-toggle"
                                name="looking_label_show"
                                id="looking_label_show"
                                data-field="looking_label_show"
                                value="1"
                                {{ !empty($formContents['looking_label_show_required']) && $formContents['looking_label_show_required'] == 1 ? 'checked' : '' }}>
                            <span class="slider round"></span>
                        </label>
                        <span id="looking_label"  contenteditable="true" data-placeholder="Enter text here..." class="editable-block">{!! $formContents['looking_label'] ?? 'Looking for Boat' !!}</span>


                        <div class="col-sm-12">
                            <div class="form-group">

                                <label class="switch">
                                    <input
                                        type="checkbox" class="form-check-input required-toggle"
                                        name="newused_label_show"
                                        id="newused_label_show"
                                        data-field="newused_label_show"
                                        value="1"
                                        {{ !empty($formContents['newused_label_show_required']) && $formContents['newused_label_show_required'] == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="newused_label"
                                       id="newused_label_required"
                                    {{ !empty($formContents['newused_label_required']) && $formContents['newused_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="New/Used" class="{{ !empty($formContents['newused_label_required']) && $formContents['newused_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="newused_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['newused_label'] ?? 'New or Used Boat?' !!}</strong>
                                </label>


                                <div class="form-check">

                                    <label for="New" class="{{ !empty($formContents['new_label_required']) && $formContents['new_label_required'] == 1 ? 'required' : '' }}">
                                        <strong id="new_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['new_label'] ?? 'New' !!}</strong>
                                    </label>

                                </div>
                                <div class="form-check">

                                    <label for="Used" class="{{ !empty($formContents['used_label_required']) && $formContents['used_label_required'] == 1 ? 'required' : '' }}">
                                        <strong id="used_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['used_label'] ?? 'Used' !!}</strong>
                                    </label>
                                </div>
                            </div>

                        </div>

                        <div class="col-sm-12">
                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="brand_label_show"
                                    id="brand_label_show"
                                    data-field="brand_label_show"
                                    value="1"
                                    {{ !empty($formContents['brand_label_show_required']) && $formContents['brand_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">


                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="brand_label"
                                       id="brand_label_required"
                                    {{ !empty($formContents['brand_label_required']) && $formContents['brand_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Brand" class="{{ !empty($formContents['brand_label_required']) && $formContents['brand_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="brand_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['brand_label'] ?? 'Brand' !!}</strong>
                                </label>


                            </div>
                        </div>


                        <div class="col-sm-12">
                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="model_label_show"
                                    id="model_label_show"
                                    data-field="model_label_show"
                                    value="1"
                                    {{ !empty($formContents['model_label_show_required']) && $formContents['model_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">
                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="model_label"
                                       id="model_label_required"
                                    {{ !empty($formContents['model_label_required']) && $formContents['model_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Model" class="{{ !empty($formContents['model_label_required']) && $formContents['model_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="model_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['model_label'] ?? 'Model' !!}</strong>
                                </label>


                                <input type="text"
                                      disabled
                                       class="form-control" id="model_name"
                                       name="model_name"
                                       value=""/>
                                {{--<select name="model_name[]" id="model_name" class="select2" multiple="multiple" data-placeholder="Model"
                                        style="width: 100%;">
                                    @foreach ($models as $btype)
                                        <option value="{{ $btype }}">{{ $btype }}
                                        </option>

                                    @endforeach
                                </select>--}}
                            </div>
                        </div>




                        <div class="col-sm-12">
                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="size_label_show"
                                    id="size_label_show"
                                    data-field="size_label_show"
                                    value="1"
                                    {{ !empty($formContents['size_label_show_required']) && $formContents['size_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="size_label"
                                       id="size_label_required"
                                    {{ !empty($formContents['size_label_required']) && $formContents['size_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Model" class="{{ !empty($formContents['size_label_required']) && $formContents['size_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="size_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['size_label'] ?? 'Size(ft)' !!}</strong>
                                </label>

                                <input type="text" disabled class="form-control" id="size" name="size"  value="{{ old('size') }}"/>


                            </div>
                        </div>


                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="engine_label_show"
                                    id="engine_label_show"
                                    data-field="engine_label_show"
                                    value="1"
                                    {{ !empty($formContents['engine_label_show_required']) && $formContents['engine_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="engine_label"
                                       id="engine_label_required"
                                    {{ !empty($formContents['engine_label_required']) && $formContents['engine_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Model" class="{{ !empty($formContents['engine_label_required']) && $formContents['engine_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="engine_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['engine_label'] ?? 'Engine Preference' !!}</strong>
                                </label>

                                <input type="text" disabled class="form-control"
                                       id="engine_preference"
                                       name="engine_preference"
                                       value="{{ old('engine_preference') }}"/>


                            </div>
                        </div>

                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="color_label_show"
                                    id="color_label_show"
                                    data-field="color_label_show"
                                    value="1"
                                    {{ !empty($formContents['color_label_show_required']) && $formContents['color_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>

                            <div class="form-group">
                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="color_label"
                                       id="color_label_required"
                                    {{ !empty($formContents['color_label_required']) && $formContents['color_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour" class="{{ !empty($formContents['color_label_required']) && $formContents['color_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="color_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['color_label'] ?? 'Colour' !!}</strong>
                                </label>

                                <input type="text" disabled class="form-control" id="colour"
                                       name="colour"
                                       value="{{ old('colour') }}"/>


                            </div>
                        </div>

                        <div class="col-sm-12">
                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="usage_label_show"
                                    id="usage_label_show"
                                    data-field="usage_label_show"
                                    value="1"
                                    {{ !empty($formContents['usage_label_show_required']) && $formContents['usage_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">
                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="usage_label"
                                       id="usage_label_required"
                                    {{ !empty($formContents['usage_label_required']) && $formContents['usage_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Usage" class="{{ !empty($formContents['used_label_required']) && $formContents['used_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="usage_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['usage_label'] ?? 'Usage' !!}</strong>
                                </label>

                                <div class="form-check">

                                    <label for="Usage">
                                        <span id="wake_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['wake_label'] ?? 'Wake' !!}</span>
                                    </label>

                                </div>
                                <div class="form-check">

                                    <label for="Ski">
                                        <span id="ski_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['ski_label'] ?? 'Ski' !!}</span>
                                    </label>

                                </div>
                                <div class="form-check">

                                    <label for="Surf">
                                        <span id="surf_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['surf_label'] ?? 'Surf' !!}</span>
                                    </label>


                                </div>
                                <div class="form-check">

                                    <label for="Usage">
                                        <span id="tube_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['tube_label'] ?? 'Tube' !!}</span>
                                    </label>

                                </div>
                                <div class="form-check">

                                    <label for="Cruise">
                                        <span id="cruise_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['cruise_label'] ?? 'Cruise' !!}</span>
                                    </label>

                                </div>
                                <div class="form-check">

                                    <label for="Foot">
                                        <span id="foot_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['foot_label'] ?? 'Foot' !!}</span>
                                    </label>


                                </div>
                                <div class="form-check">
                                    <label for="Knee">
                                        <span id="knee_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['knee_label'] ?? 'Knee' !!}</span>
                                    </label>

                                </div>

                            </div>
                        </div>

                        <div class="col-sm-12">
                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="passenger_label_show"
                                    id="passenger_label_show"
                                    data-field="passenger_label_show"
                                    value="1"
                                    {{ !empty($formContents['passenger_label_show_required']) && $formContents['passenger_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">

                                <label for="Colour" >
                                    <strong id="passenger_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['passenger_label'] ?? 'Max Number of Passengers (between 9 and 20)' !!}</strong>&nbsp;<span style="color: red;" id="rangeValue"> 9</span>
                                </label>

                                <input disabled type="range" min="9" max="20" value="9" class="form-control" id="passenger_number"        name="passenger_number">

                            </div>
                        </div>


                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="negotiable_label_show"
                                    id="negotiable_label_show"
                                    data-field="negotiable_label_show"
                                    value="1"
                                    {{ !empty($formContents['negotiable_label_show_required']) && $formContents['negotiable_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>

                            <div class="form-group">

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="negotiable_label"
                                       id="negotiable_label_required"
                                    {{ !empty($formContents['negotiable_label_required']) && $formContents['negotiable_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour" class="{{ !empty($formContents['negotiable_label_required']) && $formContents['negotiable_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="negotiable_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['negotiable_label'] ?? 'Non Negotiables (no carpet. heater, surf
                                        plates)' !!}</strong>
                                </label>

                                <input type="text" disabled
                                       class="form-control" id="non_negotiable"
                                       name="non_negotiable"
                                       value="{{ old('non_negotiable') }}"/>


                            </div>
                        </div>


                        <div class="col-sm-12">
                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="budget_label_show"
                                    id="budget_label_show"
                                    data-field="budget_label_show"
                                    value="1"
                                    {{ !empty($formContents['budget_label_show_required']) && $formContents['budget_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <label for="Colour">
                                <strong id="budget_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['budget_label'] ?? 'Budget Range Start' !!}</strong>
                            </label>
                            <br />

                            <div class="form-group inner">

                                <div class="search-panel">
                                    <p><input type="hidden" id="price_range" name="price_range"
                                              value="10000,300000">
                                    </p>
                                </div>


                            </div>
                        </div>


                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="ptf_label_show"
                                    id="ptf_label_show"
                                    data-field="ptf_label_show"
                                    value="1"
                                    {{ !empty($formContents['ptf_label_show_required']) && $formContents['ptf_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>

                            <div class="form-group">

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="ptf_label"
                                       id="ptf_label_required"
                                    {{ !empty($formContents['ptf_label_required']) && $formContents['ptf_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour" class="{{ !empty($formContents['ptf_label_required']) && $formContents['ptf_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="ptf_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['ptf_label'] ?? 'Purchase time frame' !!}</strong>
                                </label>


                                <div class="form-check">

                                    <label class="form-check-label" for="brand_name">
                                        As soon as possible
                                    </label>
                                </div>
                                <div class="form-check">

                                    <label class="form-check-label" for="brand_name">
                                        1-3 months
                                    </label>
                                </div>
                                <div class="form-check">

                                    <label class="form-check-label" for="brand_name">
                                        3 - 6 months
                                    </label>
                                </div>
                                <div class="form-check">

                                    <label class="form-check-label" for="brand_name">
                                        6 -12 months
                                    </label>
                                </div>


                            </div>
                        </div>

                        <div class="col-sm-12">
                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="boating_label_show"
                                    id="boating_label_show"
                                    data-field="boating_label_show"
                                    value="1"
                                    {{ !empty($formContents['boating_label_show_required']) && $formContents['boating_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>

                            <div class="form-group">

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="boating_label"
                                       id="boating_label_required"
                                    {{ !empty($formContents['boating_label_required']) && $formContents['boating_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour" class="{{ !empty($formContents['boating_label_required']) && $formContents['boating_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="boating_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['boating_label'] ?? 'Boating Location' !!}</strong>
                                </label>

                                <input type="text" disabled
                                       class="form-control" id="boat_location"
                                       name="boat_location"
                                       value=""/>


                            </div>
                        </div>

                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="waterway_label_show"
                                    id="waterway_label_show"
                                    data-field="waterway_label_show"
                                    value="1"
                                    {{ !empty($formContents['waterway_label_show_required']) && $formContents['waterway_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">

                                <label for="Colour" class="{{ !empty($formContents['waterway_label_required']) && $formContents['waterway_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="waterway_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['waterway_label'] ?? 'Waterway Type' !!}</strong>
                                </label>


                            </div>
                        </div>


                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="water_label_show"
                                    id="water_label_show"
                                    data-field="water_label_show"
                                    value="1"
                                    {{ !empty($formContents['water_label_show_required']) && $formContents['water_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>

                            <div class="form-group">


                                <label for="Colour" class="{{ !empty($formContents['water_label_required']) && $formContents['water_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="water_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['water_label'] ?? 'Waterway Type' !!}</strong>
                                </label>

                            </div>
                        </div>


{{--
                        <div class="col-sm-12">
                            <div class="form-group">

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="size_label"
                                       id="size_label_required"
                                    {{ !empty($formContents['size_label_required']) && $formContents['size_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour"  class="{{ !empty($formContents['size_label_required']) && $formContents['size_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="size_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['size_label'] ?? 'Size(ft)' !!}</strong>
                                </label>

                                <input type="text" disabled class="form-control" id="size"
                                       name="size"
                                       value=""/>


                            </div>
                        </div>--}}

                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="recommend_label_show"
                                    id="recommend_label_show"
                                    data-field="recommend_label_show"
                                    value="1"
                                    {{ !empty($formContents['recommend_label_show_required']) && $formContents['recommend_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="recommend_label"
                                       id="recommend_label_required"
                                    {{ !empty($formContents['recommend_label_required']) && $formContents['recommend_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour"  class="{{ !empty($formContents['recommend_label_required']) && $formContents['recommend_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="recommend_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['recommend_label'] ?? 'Recommended Boat' !!}</strong>
                                </label>

                                <input disabled class="form-control"
                                       id="recommendboat" name="recommendboat" type="text" value="">

                            </div>
                        </div>

                    </div>


                    <div class="row persnoal-info">

                        <label class="switch">
                            <input
                                type="checkbox" class="form-check-input required-toggle"
                                name="current_label_show"
                                id="current_label_show"
                                data-field="current_label_show"
                                value="1"
                                {{ !empty($formContents['current_label_show_required']) && $formContents['current_label_show_required'] == 1 ? 'checked' : '' }}>
                            <span class="slider round"></span>
                        </label>

                        <label for="Colour">
                            <span id="current_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['current_label'] ?? 'Current Boat' !!}</span>
                        </label>
                        <div class="col-sm-12">
                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="currentboat_label_show"
                                    id="currentboat_label_show"
                                    data-field="currentboat_label_show"
                                    value="1"
                                    {{ !empty($formContents['currentboat_label_show_required']) && $formContents['currentboat_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>

                            <div class="form-group">

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="currentboat_label"
                                       id="currentboat_label_required"
                                    {{ !empty($formContents['currentboat_label_required']) && $formContents['currentboat_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour" class="{{ !empty($formContents['currentboat_label_required']) && $formContents['currentboat_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="currentboat_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['currentboat_label'] ?? 'Current Boat' !!}</strong>
                                </label>

                                <input type="text" disabled class="form-control" id="current_boat" name="current_boat"
                                       value="{{ old('current_boat') }}"/>


                            </div>
                        </div>


                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="owned_label_show"
                                    id="owned_label_show"
                                    data-field="owned_label_show"
                                    value="1"
                                    {{ !empty($formContents['owned_label_show_required']) && $formContents['owned_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="owned_label"
                                       id="owned_label_required"
                                    {{ !empty($formContents['owned_label_required']) && $formContents['owned_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour" class="{{ !empty($formContents['owned_label_required']) && $formContents['owned_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="owned_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['owned_label'] ?? 'Previously Owned boat' !!}</strong>
                                </label>

                                <input type="text" disabled class="form-control"
                                       id="previous_owned_boat"
                                       name="previous_owned_boat"
                                       value="{{ old('previous_owned_boat') }}"/>


                            </div>
                        </div>

                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="boatinghistory_label_show"
                                    id="boatinghistory_label_show"
                                    data-field="boatinghistory_label_show"
                                    value="1"
                                    {{ !empty($formContents['boatinghistory_label_show_required']) && $formContents['boatinghistory_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="boatinghistory_label"
                                       id="boatinghistory_label_required"
                                    {{ !empty($formContents['boatinghistory_label_required']) && $formContents['boatinghistory_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour">
                                    <strong id="boatinghistory_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['boatinghistory_label'] ?? 'Boating History' !!}</strong>
                                </label>

                                <input type="text" disabled class="form-control" id="boating_history" name="boating_history" value=""/>


                            </div>
                        </div>

                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="currentboatvalue_label_show"
                                    id="currentboatvalue_label_show"
                                    data-field="currentboatvalue_label_show"
                                    value="1"
                                    {{ !empty($formContents['currentboatvalue_label_show_required']) && $formContents['currentboatvalue_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>

                            <div class="form-group">
                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="currentboatvalue_label"
                                       id="currentboatvalue_label_required"
                                    {{ !empty($formContents['currentboatvalue_label_required']) && $formContents['currentboatvalue_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour">
                                    <strong id="currentboatvalue_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['currentboatvalue_label'] ?? 'Current Boat Value (between $10,000 to $300,000)' !!}</strong>
                                </label>
                                &nbsp;&nbsp;<span style="color: red;" id="rangeValue2"></span>

                                <input type="range" min="10000" max="300000" value="" class="form-control" id="boatvalue"        name="boatvalue" disabled>
                            </div>
                        </div>

                        <br />
                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="selling_label_show"
                                    id="selling_label_show"
                                    data-field="selling_label_show"
                                    value="1"
                                    {{ !empty($formContents['selling_label_show_required']) && $formContents['selling_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">

                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="selling_label"
                                       id="selling_label_required"
                                    {{ !empty($formContents['selling_label_required']) && $formContents['selling_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour">
                                    <strong id="selling_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['selling_label'] ?? 'Selling to Buy New Boat' !!}</strong>
                                </label>

                                <input type="radio" name="newbuyboat" value="Yes"> Yes
                                <input type="radio" name="newbuyboat" value="No"> No

                            </div>
                        </div>

                    </div>


                    <div class="row persnoal-info">

                        <label class="switch">
                            <input
                                type="checkbox" class="form-check-input required-toggle"
                                name="additional_comments_label_show"
                                id="additional_comments_label_show"
                                data-field="additional_comments_label_show"
                                value="1"
                                {{ !empty($formContents['additional_comments_label_show_required']) && $formContents['additional_comments_label_show_required'] == 1 ? 'checked' : '' }}>
                            <span class="slider round"></span>
                        </label>

                        Additional Comments
                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="demo_label_show"
                                    id="demo_label_show"
                                    data-field="demo_label_show"
                                    value="1"
                                    {{ !empty($formContents['demo_label_show_required']) && $formContents['demo_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">
                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="demo_label"
                                       id="demo_label_required"
                                    {{ !empty($formContents['demo_label_required']) && $formContents['demo_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour" class="{{ !empty($formContents['demo_label_required']) && $formContents['demo_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="demo_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['demo_label'] ?? "Demo'd" !!}</strong>
                                </label>
                                <input type="checkbox" disabled class="form-control" id="demo"
                                       name="demo"
                                       value="1" style="width: 20px !important;"/>
                            </div>
                        </div>


                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="ps_label_show"
                                    id="ps_label_show"
                                    data-field="ps_label_show"
                                    value="1"
                                    {{ !empty($formContents['ps_label_show_required']) && $formContents['ps_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">
                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="ps_label"
                                       id="ps_label_required"
                                    {{ !empty($formContents['ps_label_required']) && $formContents['ps_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour" class="{{ !empty($formContents['ps_label_required']) && $formContents['ps_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="ps_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['ps_label'] ?? 'Prospect Status' !!}</strong>
                                </label>

                            </div>
                        </div>

                        <div class="col-sm-12">
                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="ad_label_show"
                                    id="ad_label_show"
                                    data-field="ad_label_show"
                                    value="1"
                                    {{ !empty($formContents['ad_label_show_required']) && $formContents['ad_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>

                            <div class="form-group">
                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="ad_label"
                                       id="ad_label_required"
                                    {{ !empty($formContents['ad_label_required']) && $formContents['ad_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour" class="{{ !empty($formContents['ad_label_required']) && $formContents['ad_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="ad_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['ad_label'] ?? 'Additional Comments' !!}</strong>
                                </label>

                                <textarea disabled class="form-control" id="comments"
                                          name="comments"></textarea>

                            </div>
                        </div>
                        <div class="col-sm-12">

                            <label class="switch">
                                <input
                                    type="checkbox" class="form-check-input required-toggle"
                                    name="dealer_label_show"
                                    id="dealer_label_show"
                                    data-field="dealer_label_show"
                                    value="1"
                                    {{ !empty($formContents['dealer_label_show_required']) && $formContents['dealer_label_show_required'] == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <div class="form-group">
                                <input type="checkbox"
                                       class="form-check-input required-toggle"
                                       data-field="dealer_label"
                                       id="dealer_label_required"
                                    {{ !empty($formContents['dealer_label_required']) && $formContents['dealer_label_required'] == 1 ? 'checked' : '' }}>
                                <label for="Colour" class="{{ !empty($formContents['dealer_label_required']) && $formContents['dealer_label_required'] == 1 ? 'required' : '' }}">
                                    <strong id="dealer_label"  contenteditable="true"   data-placeholder="Enter text here..."         class="editable-block">{!! $formContents['dealer_label'] ?? 'Dealer' !!}</strong>
                                </label>

                            </div>
                        </div>


                    </div>


                </div>
                </div>

        </div>
    </div>
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/range.css') }}">
        <style>
            .theme-green .back-bar .selected-bar {
                border-radius: 2pxs;
                background-color: #2374FF !important;
                background-image: -moz-linear-gradient(top, #bdfade, #76fabc)!important;
                background-image: -webkit-gradient(linear, 0 0, 0 100%, from(#bdfade), to(#76fabc))!important;
                background-image: -webkit-linear-gradient(top, #bdfade, #76fabc) !important;
                background-image: -o-linear-gradient(top, #bdfade, #76fabc) !important;
                background-image: linear-gradient(to bottom,#2374FF, #2374FF) !important;
                background-repeat: repeat-x;
                filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffbdfade', endColorstr='#ff76fabc', GradientType=0);
            }
            .form-group.inner {
                padding: 13px 0 !important;
            }
            @media only screen and (max-width:500px) {
                .slider-container.theme-green {
                    width: 100% !important;
                }
                /*.selected-bar {
                    width:100% !important;
                }*/
                .scale ins {
                    position: relative !important;
                    left: -25px !important;
                }
                .pointer-label.low {
                    position: relative !important;
                    left: -25px !important;
                }
                label {
                    display: inline-block;
                    margin-bottom: 0.5rem;
                }
            }
        </style>
    @endpush
    @push('scripts')
        <script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/range.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
                            form_name: "crmform"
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
                                form_name:"crmform",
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


        </script>
    @endpush

@endsection
