@extends('layouts.app')
@section('title','Edit Boat Order Agreement')
@section('content')

    @php use Illuminate\Support\Str; @endphp
    <div class="container">
        <div class="row justify-content-center add-post">
            <div class="col-md-12">
                @if (\Session::has('success'))
                    <div class="alert alert-success">
                        <p>{{ \Session::get('success') }}</p>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">
                        Edit Boat Order Agreement
                        <span class="float-right">
                        <a class="btn btn-success" href="{{ route('boat_order_agreement.index') }}">Back to Assignments</a>
                    </span>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('boat_order_agreement.update', $assignment->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Tabs -->
                            <ul class="nav nav-tabs" id="editTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="fields-tab" data-bs-toggle="tab" data-bs-target="#fields" type="button" role="tab" aria-controls="fields" aria-selected="true">Fields</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="html-tab" data-bs-toggle="tab" data-bs-target="#html" type="button" role="tab" aria-controls="html" aria-selected="false">Edit HTML</button>
                                </li>
                            </ul>

                            <div class="tab-content mt-3" id="editTabsContent">
                                <!-- Fields Tab -->
                                <div class="tab-pane fade show active" id="fields" role="tabpanel" aria-labelledby="fields-tab">
                                    <!-- Agreement Form -->
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-bold">Agreement Form</label>
                                        <select name="agreement_form_ids[]" class="form-select select2" required style="width: 100%;" data-placeholder="Select Agreement Form">
                                            @foreach($agreements as $agreement)
                                                <option value="{{ $agreement->id }}" {{ $assignment->agreement_form_id == $agreement->id ? 'selected' : '' }}>
                                                    {{ $agreement->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Boat Order -->
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-bold">Boat Order / Hull</label>
                                        <select name="boat_order_id" class="form-select select2" required style="width: 100%;" data-placeholder="Select Boat Order">
                                            @foreach($boatOrders as $order)
                                                <option value="{{ $order->order_id }}" {{ $assignment->order_id == $order->order_id ? 'selected' : '' }}>
                                                    {{ $order->order_id }} - Hull: {{ $order->hull_id }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Branding -->
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-bold">Branding</label>
                                        <select name="branding_id" class="form-select select2" style="width: 100%;" data-placeholder="Select Branding">
                                            @foreach($brandings as $brand)
                                                <option value="{{ $brand->id }}" {{ $assignment->branding_id == $brand->id ? 'selected' : '' }}>
                                                    {{ $brand->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- User Type -->
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-bold">User Type</label>
                                        <select name="user_type" id="user_type" class="form-select select2" required style="width: 100%;" data-placeholder="Select User Type">
                                            <option value="dealer" {{ $assignment->user_type == 'dealer' ? 'selected' : '' }}>Dealer</option>
                                            <option value="customer" {{ $assignment->user_type == 'customer' ? 'selected' : '' }}>Customer</option>
                                        </select>
                                    </div>

                                    <!-- User -->
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-bold">User</label>
                                        <select name="user_id" id="user_id" class="form-select select2" required style="width: 100%;" data-placeholder="Select User">
                                            @foreach($usersall as $user)
                                                <option value="{{ $user->id }}" {{ $assignment->user_id == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div id="dynamicFields" class="mt-4">
                                        <h5>Agreement Details</h5>
                                        <div id="fieldInputs"></div>
                                    </div>

                                </div>

                                <!-- HTML Tab -->
                                <div class="tab-pane fade" id="html" role="tabpanel" aria-labelledby="html-tab">
                                    <div class="mb-3">
                                        <label><strong>HTML Content</strong></label>
                                        <div class="d-flex mb-2 align-items-center">
                                            <select id="placeholderSelector"
                                                    class="form-select"
                                                    data-placeholder="Insert Placeholder..."
                                                    style="min-width:340px;">

                                                <option value=""></option>

                                                {{-- ================= SYSTEM PLACEHOLDERS ================= --}}
                                                <optgroup label="System / Predefined">

                                                    {{-- PRODUCTS / BRANDING --}}
                                                    <option value="{product_logo}">Product Logo</option>
                                                    <option value="{brand_full_company}">Brand – Full Company Name</option>
                                                    <option value="{brand_phone}">Brand – Phone</option>
                                                    <option value="{brand_email}">Brand – Email</option>
                                                    <option value="{brand_address}">Brand – Address</option>
                                                    <option value="{brand_abn}">Brand – ABN</option>

                                                    {{-- PRODUCT --}}
                                                    <option value="{product_make}">Product – Make</option>
                                                    <option value="{product_model}">Product – Model</option>
                                                    <option value="{product_year}">Product – Year</option>
                                                    <option value="{product_hin}">Product – HIN</option>
                                                    <option value="{product_vin}">Product – VIN</option>
                                                    <option value="{engine_sn}">Engine – Serial Number</option>

                                                    {{-- CUSTOMER --}}
                                                    <option value="{customer_first_name}">Customer – First Name</option>
                                                    <option value="{customer_last_name}">Customer – Last Name</option>
                                                    <option value="{customer_address_1}">Customer – Address 1</option>
                                                    <option value="{customer_address_2}">Customer – Address 2</option>
                                                    <option value="{customer_city}">Customer – City</option>
                                                    <option value="{customer_state}">Customer – State</option>
                                                    <option value="{customer_postcode}">Customer – Postcode</option>
                                                    <option value="{customer_dob}">Customer – DOB</option>

                                                    {{-- DEALER --}}
                                                    <option value="{dealer_first_name}">Dealer – First Name</option>
                                                    <option value="{dealer_last_name}">Dealer – Last Name</option>
                                                    <option value="{dealer_business_name}">Dealer – Business Name</option>
                                                    <option value="{dealer_business_licence}">Dealer – Business Licence</option>
                                                    <option value="{dealer_city}">Dealer – City</option>
                                                    <option value="{dealer_state}">Dealer – State</option>

                                                    {{-- GENERAL --}}
                                                    <option value="{date}">Date (Today)</option>

                                                </optgroup>

                                                {{-- ================= AGREEMENT FIELDS (DYNAMIC) ================= --}}
                                                @if(isset($agreementForm) && $agreementForm->fields->count())
                                                    <optgroup label="Agreement Fields">
                                                        @foreach($agreementForm->fields as $field)
                                                            @php
                                                                $key = '{{' . Str::slug($field->label, '_') . '}}';
                                                            @endphp
                                                            <option value="{{ $key }}">
                                                                {{ $field->label }}
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            </select>

                                            <button type="button" id="insertPlaceholder" class="btn green-btn">Insert</button>
                                        </div>

                                        <textarea name="html_content" id="html_content" class="form-control" rows="15" required>{!! $assignment->agreement_html !!}</textarea>
                                        <small class="text-muted">Use placeholders like <code>{customer_name}</code> — they’ll be highlighted and replaced later dynamically.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 text-center mt-3">
                                <button type="submit" class="btn green-btn">Update Assignment</button>
                                <a class="btn red-btn" href="{{ route('boat_order_agreement.index') }}">Cancel</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- JS dependencies --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
    <!-- Bootstrap 5 JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .placeholder-tag {
            background-color: #fff3cd;
            border: 1px solid #ffecb5;
            border-radius: 4px;
            color: #856404;
            padding: 2px 6px;
            font-weight: bold;
            cursor: default;
            user-select: none;
        }
        .ck-editor__editable {
            background: #fff !important;
            color: #000 !important;
            min-height: 300px;
        }
    </style>

    <script>
        $(document).ready(function () {

            /* =========================================================
               SELECT2 (GLOBAL CLEAN INIT)
            ========================================================= */

            function initSelect2(scope = document) {
                $(scope).find('.select2').each(function () {

                    if ($(this).hasClass('select2-hidden-accessible')) {
                        $(this).select2('destroy');
                    }

                    let parent = $(this).closest('.tab-pane').length
                        ? $(this).closest('.tab-pane')
                        : $('body');

                    $(this).select2({
                        width: '100%',
                        placeholder: $(this).data('placeholder') || '',
                        dropdownParent: parent
                    });
                });
            }

            initSelect2();


            /* =========================================================
               RE-INIT ON TAB SWITCH (FIX HIDDEN TAB ISSUE)
            ========================================================= */

            $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function () {
                initSelect2();
            });


            /* =========================================================
               USER DROPDOWN (AJAX SAFE)
            ========================================================= */

            $('#user_type').on('change', function () {

                let type = $(this).val();
                let $user = $('#user_id');

                $user.html('<option value=""></option>');

                if (!type) return;

                $.get('{{ route("boat_order_agreement.getUsers") }}', { type }, function (data) {

                    data.forEach(user => {
                        $user.append(`<option value="${user.id}">${user.name}</option>`);
                    });

                    initSelect2($user);
                });
            });


            /* =========================================================
               CKEDITOR + PLACEHOLDER SYSTEM
            ========================================================= */

            CKEDITOR.plugins.add('placeholder_highlight', {
                init: function (editor) {

                    editor.on('instanceReady', function () {
                        let data = editor.getData();

                        editor.setData(
                            data.replace(/{([^}]+)}/g,
                                '<span class="placeholder-tag" contenteditable="false">{$1}</span>'
                            )
                        );
                    });

                    editor.on('getData', function (evt) {
                        evt.data.dataValue = evt.data.dataValue.replace(
                            /<span class="placeholder-tag"[^>]*>({[^}]+})<\/span>/g,
                            '$1'
                        );
                    });
                }
            });

            CKEDITOR.replace('html_content', {
                allowedContent: true,
                height: 600,
                extraPlugins: 'sourcearea,placeholder_highlight',
            });

            $('#insertPlaceholder').on('click', function () {

                let placeholder = $('#placeholderSelector').val();
                if (!placeholder) return;

                CKEDITOR.instances.html_content.insertHtml(
                    '<span class="placeholder-tag" contenteditable="false">' +
                    placeholder +
                    '</span>'
                );

                $('#placeholderSelector').val(null).trigger('change');
            });


            /* =========================================================
               PLACEHOLDER SELECT (ONLY INIT WHEN TAB OPENS)
            ========================================================= */

            let placeholderInit = false;

            $('button[data-bs-target="#html"]').on('shown.bs.tab', function () {

                if (!placeholderInit) {

                    $('#placeholderSelector').select2({
                        width: 'auto',
                        dropdownParent: $('#html')
                    });

                    placeholderInit = true;
                }
            });


            /* =========================================================
               DYNAMIC AGREEMENT FIELDS
            ========================================================= */

            const existingValues = @json($fieldValues ?? []) || {};

            function loadAgreementFields(formId) {

                $('#fieldInputs').empty();

                if (!formId) return;

                $.get('/agreement-forms/' + formId + '/fields', function (fields) {

                    if (!fields.length) return;

                    $('#dynamicFields').show();

                    fields.forEach(field => {

                        let value = existingValues[field.id] ?? '';

                        $('#fieldInputs').append(`
                    <div class="form-group mb-3">
                        <label>${field.label}</label>
                        <input type="text"
                               name="fields[${field.id}]"
                               class="form-control"
                               value="${value}"
                               placeholder="Enter ${field.label}">
                    </div>
                `);
                    });
                });
            }

            // IMPORTANT: keep [] because your select uses array
            loadAgreementFields($('select[name="agreement_form_ids[]"]').val());

            $('select[name="agreement_form_ids[]"]').on('change', function () {
                loadAgreementFields(this.value);
            });

        });
    </script>


@endsection
