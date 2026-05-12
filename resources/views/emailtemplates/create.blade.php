@extends('layouts.app')
@section('title', 'Admin Create Email Template')
@section('content')
    <div class="container">
        <div class="row justify-content-center add-post">
            <div class="col-md-12">
                @if (\Session::has('success'))
                    <div class="alert alert-success">
                        <p>{{ \Session::get('success') }}</p>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">{{ __('Create Email Template') }}
                        <span class="float-right">
                    <a class="btn green-btn" href="{{ route('email-templates.index') }}">Email Templates</a>
                </span>
                    </div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif


                            <table>
                                <tbody>
                                <tr style="font: caption;cursor: pointer;"><td class="tags" data-name="{APP_URL}">{APP_URL}</td>
                                    <td class="tags" data-name="{APP_NAME}">{APP_NAME}</td>
                                    <td class="tags" data-name="{USER_NAME}">{USER_NAME}</td>
                                    <td class="tags" data-name="{USER_NAME}">{USER_EMAIL}</td>
                                    <td class="tags" data-name="{BRAND}">{BRAND}</td>
                                    <td class="tags" data-name="{YEAR}">{YEAR}</td>
                                    <td class="tags" data-name="{MODEL}">{MODEL}</td>
                                    <td class="tags" data-name="{ORDER_ID}">{ORDER_ID}</td>
                                    <td class="tags" data-name="{STATUS}">{STATUS}</td>
                                    <td class="tags" data-name="{NOTES}">{NOTES}</td>
                                    <td class="tags" data-name="{NOTES_ADDED_BY}">{NOTES_ADDED_BY}</td>
                                    <td class="tags" data-name="{MARKET_PRICE}">{MARKET_PRICE}</td>
                                    <td class="tags" data-name="{TRACKING_ID}">{SCHEDULE_EMAIL}</td>

                                </tr>
                                </tbody>
                            </table>
                            <br />
                            {!! Form::open(array('route' => 'email-templates.store','method'=>'POST')) !!}
                            @csrf
                            <div class="form-group">
                                <label for=""><strong>Email Subject</strong></label>
                                <input type="text" name="title" class="form-control textboxtags" required>
                            </div>

                            <div class="form-group">
                                <label for=""><strong>Email Body</strong></label>
                                {{--  <textarea name="body" id="" cols="30" rows="10" class="form-control" required></textarea>--}}

                                <textarea class="ckeditor form-control textareatags" name="ckeditor" id="ckeditor" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for=""><strong>Template Type</strong></label>

                                <select name="template_type" class="form-control" id="template_type" required>
                                    <option value="">Select</option>
                                    @foreach($categories as $_category)
                                        <option value="{{ $_category }}">{{ $_category }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="usertype" class="form-group">
                                <label for=""><strong>User Type</strong></label>
                                <select id="user_type" class="form-control" name="user_type" required>

                                    <option value="">Select</option>
                                    <option value="admin">Admin</option>
                                    <option value="dealer">Dealer</option>

                                </select>
                            </div>
                            <br/>
                            <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                            <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                            <a class="btn red-btn" href="{{ route('email-templates.index') }}">Cancel</a>
                            {!! Form::close() !!}

                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush
    <script src="//cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script type="text/javascript">
        $('#template_type').select2({
            placeholder: "Select Template",
            width: "resolve",
            templateResult: function(data) {
                return data.text;
            },
            sorter: function(data) {
                return data.sort(function(a, b) {
                    return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                });
            }
        });
        $('#user_type').select2({
            placeholder: "Select User Type",
            width: "resolve",
            templateResult: function(data) {
                return data.text;
            },
            sorter: function(data) {
                return data.sort(function(a, b) {
                    return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                });
            }
        });


        $(document).ready(function () {
            $('.ckeditor').ckeditor();
        });

        CKEDITOR.replace('ckeditor', {
            filebrowserUploadUrl: "{{route('ckeditor.image-upload', ['_token' => csrf_token() ])}}",
            filebrowserUploadMethod: 'form'
        });

        // Initialize CKEditor
        CKEDITOR.replace('ckeditor');
        const ckeditorInstance = CKEDITOR.instances.ckeditor;

        let lastClickedField = null;

        // Track the last clicked textbox
        document.querySelectorAll('.textboxtags').forEach(field => {
            field.addEventListener('click', function () {
                lastClickedField = this;

            });
        });

        // Add click event for CKEditor
        ckeditorInstance.on('focus', function () {
            lastClickedField = ckeditorInstance;

        });


        // Append table value to the last clicked field
        document.querySelectorAll('.tags').forEach(row => {
            row.addEventListener('dblclick', function () {
                const newValue = this.textContent.trim();

                if (lastClickedField) {
                    if (lastClickedField.classList && lastClickedField.classList.contains('textboxtags')) {
                        // Append to the textbox
                        const currentValue = lastClickedField.value;
                        lastClickedField.value = currentValue
                            ? currentValue + " " + newValue
                            : newValue;
                    } else if (lastClickedField === ckeditorInstance) {
                        // Append to CKEditor
                        const currentValue = ckeditorInstance.getData();
                        ckeditorInstance.setData(
                            currentValue
                                ? currentValue + " " + newValue
                                : newValue
                        );
                    }
                }
            });
        });

        /*document.querySelectorAll('.tags').forEach(row => {
            row.addEventListener('dblclick', function () {
                if (lastClickedField) {
                    const currentValue = lastClickedField.value || lastClickedField.textContent;
                    const newValue = this.textContent.trim();
                    lastClickedField.value = currentValue
                        ? currentValue + " " + newValue // Append with a comma and space
                        : newValue; // If empty, just set the new value
                }
            });
        });*/




    </script>


@endsection
