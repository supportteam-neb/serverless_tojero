@extends('layouts.app')
@section('title', 'Admin Edit Email Template')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                @if (\Session::has('success'))
                    <div class="alert alert-success">
                        <p>{{ \Session::get('success') }}</p>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">{{ __('Admin Edit Template') }}
                        <span class="float-right">
                    <a class="btn green-btn" href="{{ route('email-templates.index') }}">Back</a>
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
                                    <td class="tags" data-name="{USER_EMAIL}">{USER_EMAIL}</td>
                                    <td class="tags" data-name="{BRAND}">{BRAND}</td>
                                    <td class="tags" data-name="{YEAR}">{YEAR}</td>
                                    <td class="tags" data-name="{MODEL}">{MODEL}</td>
                                    <td class="tags" data-name="{ORDER_ID}">{ORDER_ID}</td>
                                    <td class="tags" data-name="{STATUS}">{STATUS}</td>
                                    <td class="tags" data-name="{NOTES}">{NOTES}</td>
                                    <td class="tags" data-name="{NOTES_ADDED_BY}">{NOTES_ADDED_BY}</td>
                                    <td class="tags" data-name="{MARKET_PRICE}">{MARKET_PRICE}</td>
                                    <td class="tags" data-name="{PARTS_NAME}">{PARTS_NAME}</td>
                                    <td class="tags" data-name="{TRACKING_ID}">{TRACKING_ID}</td>
                                    <td class="tags" data-name="{TRACKING_ID}">{SCHEDULE_EMAIL}</td>

                                </tr>
                                </tbody>
                            </table>

                            {!! Form::model($emailtemplates, ['route' => ['email-templates.update', $emailtemplates->id], 'method'=>'PATCH']) !!}
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="">News Title</label>
                                <input type="text" name="subject" class="form-control textboxtags" value="{{$emailtemplates->subject}}">
                            </div>

                            <div class="form-group">
                                <label for="">News Body</label>
                                <textarea name="ckeditor" id="ckeditor" class="ckeditor form-control textareatags">{{$emailtemplates->body}}</textarea>
                            </div>

                            <div class="form-group">
                                <label for=""><strong>Template Type</strong></label>

                                <select name="template_type" class="form-control" id="template_type" required>
                                    <option value="">Select</option>
                                    @foreach($categories as $_category)
                                        <option value="{{ $_category }}" {{ $_category == $emailtemplates->template_type ? 'selected' : '' }}>{{ $_category }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="usertype" class="form-group">
                                <label for=""><strong>User Type</strong></label>
                                <select id="user_type" class="form-control" name="user_type" required>

                                    <option value="">Select</option>
                                    <option value="admin" {{ "admin" == $emailtemplates->user_type ? 'selected' : '' }}>Admin</option>
                                    <option value="dealer" {{ "dealer" == $emailtemplates->user_type ? 'selected' : '' }}>Dealer</option>

                                </select>
                            </div>


                            <br/>
                            <button name="redirect" type="submit" class="btn green-btn" value="off">Update</button>
                            <button name="redirect" type="submit" class="btn green-btn" value="on">Update and Close</button>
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
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            $('.ckeditor').ckeditor();
        });

         $('#template_type').select2();
         $('#user_type').select2();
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
    </script>
@endsection
