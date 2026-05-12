@extends('layouts.app')
@section('title', 'Admin Create Form')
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
                        Admin Create Agreement Form
                        <span class="float-right">
                        <a class="btn green-btn" href="{{ route('agreement_forms.index') }}">Agreement Forms</a>
                    </span>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('agreement_forms.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label>Title</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="description" class="form-control"></textarea>
                            </div>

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

                                <textarea name="html_content" id="html_content" class="form-control" rows="15" required></textarea>
                                <small class="text-muted">Use placeholders like <code>{customer_name}</code> — they will be highlighted and replaced later dynamically.</small>
                            </div>

                            <button type="submit" class="btn green-btn">Submit</button>
                            <a class="btn red-btn" href="{{ route('agreement_forms.index') }}">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>

    <script>
        $('#placeholderSelector').select2({
            placeholder: $('#placeholderSelector').data('placeholder'),
            allowClear: true,
            width: 'resolve',
            dropdownAutoWidth: true
        });

        // Custom CKEditor Plugin for Placeholder Highlighting
        CKEDITOR.plugins.add('placeholder_highlight', {
            init: function (editor) {
                // When loading data INTO the editor (DB → editor)
                editor.on('instanceReady', function () {
                    let data = editor.getData();
                    let newData = data.replace(/{([^}]+)}/g, function (match, p1) {
                        return '<span class="placeholder-tag" contenteditable="false">{' + p1 + '}</span>';
                    });
                    editor.setData(newData);
                });

                // When getting data OUT of the editor (editor → DB)
                editor.on('getData', function (evt) {
                    let html = evt.data.dataValue;
                    evt.data.dataValue = html.replace(/<span class="placeholder-tag"[^>]*>({[^}]+})<\/span>/g, '$1');
                });
            }
        });

        // Initialize CKEditor
        CKEDITOR.replace('html_content', {
            allowedContent: true,
            height: 600,
            extraPlugins: 'sourcearea,placeholder_highlight',
        });

        $('#insertPlaceholder').on('click', function () {
            const placeholder = $('#placeholderSelector').val();
            if (!placeholder) return;

            CKEDITOR.instances.html_content.insertHtml(
                '<span class="placeholder-tag" contenteditable="false">' +
                placeholder +
                '</span>'
            );

            $('#placeholderSelector').val(null).trigger('change');
        });

    </script>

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
            margin: 1px;
            display: inline-block;
        }

        .ck-editor__editable {
            background: #fff !important;
            color: #000 !important;
            min-height: 300px;
        }
    </style>

@endsection
