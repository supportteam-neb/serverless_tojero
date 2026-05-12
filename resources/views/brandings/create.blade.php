@extends('layouts.app')
@section('title', 'Admin Create Brandings')
@section('content')
    <div class="container inner-main">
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
                <div class="card-header" style="background: #232f3e !important;">Admin Create Branding
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('brandings.index') }}">Brandings</a>
                </span>
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <label><strong>Select Branding Source</strong></label>
                        <select id="source_type" class="form-control">
                            <option value="new">Create New</option>
                            <option value="boat">Copy from Boat</option>
                            <option value="part">Copy from Part</option>
                        </select>
                    </div>

                    <div id="select_boat" class="form-group d-none">
                        <label><strong>Select Boat</strong></label>
                        <select class="form-control" id="boat_id">
                            <option value="">-- Select Boat --</option>
                            @foreach($boats as $boat)
                                <option value="{{ $boat->id }}">{{ $boat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="select_part" class="form-group d-none">
                        <label><strong>Select Part</strong></label>
                        <select class="form-control" id="part_id">
                            <option value="">-- Select Part --</option>
                            @foreach($parts as $part)
                                <option value="{{ $part->id }}">{{ $part->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Branding form --}}
                    <div id="branding_form">
                        <form method="POST" enctype="multipart/form-data" id="branding" action="{{ isset($branding) ? route('brandings.update', $branding->id) : route('brandings.store') }}">
                            @csrf
                            @if(isset($branding)) @method('PUT') @endif


                            <div class="form-group">
                                <label><strong>Name:</strong></label>
                                <input name="name" type="text" class="form-control" value="{{ old('name', $branding->name ?? '') }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Logo:</strong></label>
                                <input name="branding_logo" type="file" class="form-control" {{ isset($branding) ? '' : 'required' }}>
                                @if(isset($branding))
                                    <img src="{{ asset('storage/' . $branding->branding_logo) }}" width="80" class="mt-2">
                                @endif
                            </div>

                            <div class="form-group">
                                <label><strong>Full Company Name:</strong></label>
                                <input name="fullcompany" type="text" class="form-control" value="{{ old('fullcompany', $branding->fullcompany ?? '') }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Phone Number:</strong></label>
                                <input name="phone" type="text" class="form-control" value="{{ old('phone', $branding->phone ?? '') }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Email Address:</strong></label>
                                <input name="email_address" type="email" class="form-control" value="{{ old('email_address', $branding->email_address ?? '') }}" required>
                            </div>

                            <h4 class="mt-4">Remittance Address</h4>
                            <div class="form-group">
                                <label><strong>Company Name:</strong></label>
                                <input name="company" type="text" class="form-control" value="{{ old('company', $branding->company ?? '') }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>Address:</strong></label>
                                <input name="address" type="text" class="form-control" value="{{ old('address', $branding->address ?? '') }}" required>
                            </div>

                            <div class="form-group">
                                <label><strong>ABN Label:</strong></label>
                                <input name="abn_label" type="text" class="form-control" value="{{ old('abn_label', $branding->abn_label ?? 'ABN') }}">
                            </div>

                            <div class="form-group">
                                <label id="branding_abn"><strong>{{ $branding->abn_label ?? 'ABN' }}:</strong></label>
                                <input name="abn" type="text" class="form-control" value="{{ old('abn', $branding->abn ?? '') }}" required>
                            </div>

                            @if(count($bankaccountsusd) > 0)
                                <div class="form-group">
                                    <label><strong>Bank Account USD:</strong></label>
                                    <select name="bankaccount_id" class="form-control">
                                        <option value="">Select Bank Account</option>
                                        @foreach($bankaccountsusd as $account)
                                            <option value="{{ $account->id }}" {{ (old('bankaccount_id', $branding->bankaccount_id ?? '') == $account->id) ? 'selected' : '' }}>
                                                {{ $account->account_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            @if(count($bankaccountsaud) > 0)
                                <div class="form-group">
                                    <label><strong>Bank Account AUD:</strong></label>
                                    <select name="bankaccountaud_id" class="form-control">
                                        <option value="">Select Bank Account</option>
                                        @foreach($bankaccountsaud as $account)
                                            <option value="{{ $account->id }}" {{ (old('bankaccountaud_id', $branding->bankaccountaud_id ?? '') == $account->id) ? 'selected' : '' }}>
                                                {{ $account->account_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div class="form-group mt-4">
                                <label><strong>Footer Text</strong></label>
                                <textarea name="footer_text" class="form-control summernote" rows="4">{!! $branding->footer_text ?? 'Please send through remittance advice to [EMAIL] when payment is arranged. Kindly note, goods will not be released until payment is arranged and cleared to our bank account.' !!}</textarea>
                            </div>

                            <button type="submit" class="btn btn-success">{{ isset($branding) ? 'Update' : 'Create' }} Branding</button>
                            <a href="{{ route('brandings.index') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>

                    {{-- Hidden submit for clone --}}
                    <form id="cloneForm" method="POST" action="{{ route('brandings.store') }}">
                        @csrf
                        <input type="hidden" name="clone_type" id="clone_type">
                        <input type="hidden" name="clone_id" id="clone_id">
                        <button type="submit" class="btn btn-success d-none" id="submit_clone">Clone Branding</button>
                    </form>


    </div>
            </div></div></div>

    <style type="text/css">

        [contenteditable="true"]:empty:before {
            content: attr(data-placeholder);
            color: #aaa;
        }
    </style>

    @push('scripts')
        <!-- HEAD section -->
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">

        <!-- At the end of BODY (before </body>) -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Must come first -->
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

        <script>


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
                                form_name:"default",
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




            $(document).ready(function() {
                $('.summernote').summernote({
                    height: 120,
                    codeviewFilter: false,      // Allow all HTML
                    codeviewIframeFilter: false,
                    disableDragAndDrop: false,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['fontname', ['fontname']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['codeview']]
                    ]
                });


                $('#source_type').on('change', function() {
                    const type = $(this).val();
                    $('#select_boat, #select_part').addClass('d-none');
                    $('#submit_clone').addClass('d-none');
                    $('#branding_form').show();

                    if (type === 'boat') {
                        $('#select_boat').removeClass('d-none');
                        $('#branding_form').hide();
                    } else if (type === 'part') {
                        $('#select_part').removeClass('d-none');
                        $('#branding_form').hide();
                    }
                });

                $('#boat_id').on('change', function() {
                    const boatId = $(this).val();
                    if (boatId) {
                        $('#clone_type').val('boat');
                        $('#clone_id').val(boatId);
                        $('#submit_clone').removeClass('d-none');
                    } else {
                        $('#submit_clone').addClass('d-none');
                    }
                });

                $('#part_id').on('change', function() {
                    const partId = $(this).val();
                    if (partId) {
                        $('#clone_type').val('part');
                        $('#clone_id').val(partId);
                        $('#submit_clone').removeClass('d-none');
                    } else {
                        $('#submit_clone').addClass('d-none');
                    }
                });

            });
        </script>

    @endpush
@endsection
