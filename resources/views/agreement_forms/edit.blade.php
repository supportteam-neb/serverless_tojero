@extends('layouts.app')
@section('title', 'Admin Edit Agreement Form')
@section('content')
    @php use Illuminate\Support\Str; @endphp
    <div class="container">
        <div class="row justify-content-center add-post">
            <div class="col-md-12">

                @if (session('success'))
                    <div class="alert alert-success">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header" style="background:#232f3e !important;">
                        Admin Edit Agreement Form
                        <span class="float-right">
                        <a class="btn green-btn" href="{{ route('agreement_forms.index') }}">
                            Agreement Forms
                        </a>
                    </span>
                    </div>

                    <div class="card-body">

                        {{-- TABS --}}
                        <ul class="nav nav-tabs mb-3">
                            <li class="nav-item">
                                <a class="nav-link active"
                                   data-toggle="tab"
                                   href="#tab-edit">
                                    Edit Form
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link"
                                   data-toggle="tab"
                                   href="#tab-fields">
                                    Fields
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content">

                            {{-- ================= TAB 1 : EDIT FORM ================= --}}
                            <div class="tab-pane fade show active" id="tab-edit">

                                <form method="POST"
                                      action="{{ route('agreement_forms.update', $agreementForm) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label>Title</label>
                                        <input type="text"
                                               name="title"
                                               class="form-control"
                                               value="{{ $agreementForm->title }}"
                                               required>
                                    </div>

                                    <div class="mb-3">
                                        <label>Description</label>
                                        <textarea name="description"
                                                  class="form-control">{{ $agreementForm->description }}</textarea>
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


                                            <button type="button"
                                                    id="insertPlaceholder"
                                                    class="btn green-btn">
                                                Insert
                                            </button>
                                        </div>

                                        <textarea name="html_content"
                                                  id="html_content"
                                                  class="form-control"
                                                  rows="15"
                                                  required>{!! $agreementForm->html_content !!}</textarea>

                                        <small class="text-muted">
                                            Use placeholders like <code>{customer_name}</code>
                                        </small>
                                    </div>

                                    <button type="submit" class="btn green-btn">
                                        Submit
                                    </button>

                                    <a class="btn red-btn"
                                       href="{{ route('agreement_forms.index') }}">
                                        Cancel
                                    </a>
                                </form>
                            </div>

                            {{-- ================= TAB 2 : FIELDS ================= --}}
                            <div class="tab-pane fade" id="tab-fields">

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="mb-0">Fields</h5>

                                    <label class="switch">
                                        <input type="checkbox" id="assignAll">
                                        <span class="slider round"></span>
                                    </label>
                                </div>


                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                        <th>Field</th>
                                        <th width="120" class="text-center">Assign</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($fields as $field)
                                        <tr>
                                            <td>{{ $field->label }}</td>
                                            <td class="text-center">
                                                <label class="switch">
                                                    <input type="checkbox"
                                                           class="field-toggle"
                                                           data-field="{{ $field->id }}"
                                                            {{ in_array($field->id, $assignedFields) ? 'checked' : '' }}>

                                                    <span class="slider round"></span>
                                                </label>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= JS ================= --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>

    <script>
        $(document).ready(function () {

            /* ---------------- CKEDITOR + PLACEHOLDERS ---------------- */

            $('#placeholderSelector').select2({
                placeholder: $('#placeholderSelector').data('placeholder'),
                allowClear: true,
                width: 'resolve',
                dropdownAutoWidth: true
            });

            CKEDITOR.plugins.add('placeholder_highlight', {
                init: function (editor) {
                    editor.on('instanceReady', function () {
                        let data = editor.getData();
                        editor.setData(
                            data.replace(
                                /{([^}]+)}/g,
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
                extraPlugins: 'sourcearea,placeholder_highlight'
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


            /* ---------------- FIELDS ASSIGNMENT (BULK) ---------------- */

            updateAssignAll();

            // Single field toggle
            $('.field-toggle').on('change', function () {
                updateAssignAll();
                bulkSave();
            });

            // Assign / Unassign all
            $('#assignAll').on('change', function () {
                $('.field-toggle').prop('checked', this.checked);
                bulkSave();
            });

            function updateAssignAll() {
                const total   = $('.field-toggle').length;
                const checked = $('.field-toggle:checked').length;
                $('#assignAll').prop('checked', total > 0 && total === checked);
            }

            function bulkSave() {
                const fields = $('.field-toggle:checked')
                    .map(function () {
                        return this.dataset.field;
                    })
                    .get();

                fetch("{{ route('agreement_forms.bulkAssignFields', $agreementForm->id) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ fields })
                });
            }

        });
    </script>



    {{-- ================= CSS ================= --}}
    <style>
        .switch {
            position: relative;
            display: inline-block;
            width: 46px;
            height: 24px;
        }
        .switch input { display:none; }
        .slider {
            position: absolute;
            cursor: pointer;
            background-color: #ccc;
            border-radius: 24px;
            inset: 0;
        }
        .slider:before {
            content: "";
            position: absolute;
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: #fff;
            border-radius: 50%;
            transition: .3s;
        }
        input:checked + .slider {
            background-color: #28a745;
        }
        input:checked + .slider:before {
            transform: translateX(22px);
        }
        .placeholder-tag {
            background: #fff3cd;
            border: 1px solid #ffecb5;
            border-radius: 4px;
            padding: 2px 6px;
            font-weight: bold;
        }
        .ck-editor__editable {
            min-height: 300px;
        }
    </style>

@endsection
