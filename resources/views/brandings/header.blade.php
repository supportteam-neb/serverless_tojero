@extends('layouts.app')
@section('title', 'Admin Headers')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-12">


                <div class="card">
                    <div class="card-header text-white">
                        <strong style="color: white;"><i class="fa fa-paint-brush mr-1"></i> Edit Header</strong>
                    </div>



                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <form method="POST" action="{{ route('header.update') }}" enctype="multipart/form-data" id="logo-form">
                            @csrf

                            {{-- Logo Upload --}}
                            <div class="form-group">
                                <label><strong>Header Logo</strong> <small class="text-muted">(PNG/JPG, 80×35 px)</small></label><br>

                                <img id="logo-preview"
                                     src="{{ $settings->logo ? Storage::url($settings->logo) : asset('img/img_1.png') }}"
                                     height="35" width="80"
                                     class="border rounded bg-dark mb-2"
                                     style="object-fit: contain;">

                                <input type="file"
                                       id="logo-input"
                                       accept="image/png,image/jpeg"
                                       class="form-control-file"
                                   {{-- {{ empty($settings->logo) ? 'required' : '' }}--}}>

                                @if ($settings->logo)
                                    <small class="form-text text-muted">Leave empty to keep current logo.</small>
                                @else
                                    {{--<small class="form-text text-danger">Logo is required.</small>--}}
                                @endif

                                <input type="hidden" name="cropped_logo" id="cropped_logo">
                            </div>

                            {{-- Background Color --}}
                            <div class="form-group mt-3">
                                <label><strong>Header Background Color</strong></label>
                                <input type="color"
                                       name="header_background_color"
                                       value="{{ $settings->header_background_color ?? '#1a4d80' }}"
                                       class="form-control"
                                       style="width: 100px;">
                            </div>

                            <div class="form-group mt-3">
                                <label><strong>Header Font Color</strong></label>
                                <input type="color"
                                       name="headerfontcolor"
                                       value="{{ $settings->headerfontcolor ?? '#FFFFFF' }}"
                                       class="form-control"
                                       style="width: 100px;">
                            </div>


                            {{-- Module Labels --}}
                            <div class="form-group mt-4">
                                <label><strong>Navigations</strong> <small class="text-muted">(Customize visible names)</small></label>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label>Search Placeholder</label>
                                        <input type="text" class="form-control" name="searchplaceholder" value="{{ $settings->searchplaceholder ?? 'Search HIN/BO/PO/WC IDs' }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Search</label>
                                        <input type="text" class="form-control" name="crm" value="{{ $settings->crm ?? 'CRM' }}">
                                    </div>

                                    <div class="col-md-4">
                                        <label>Customers</label>
                                        <input type="text" class="form-control" name="customer" value="{{ $settings->customer ?? 'Customers' }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Part</label>
                                        <input type="text" class="form-control" name="part" value="{{ $settings->part ?? 'Part' }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Warranty</label>
                                        <input type="text" class="form-control" name="warranty" value="{{ $settings->warranty ?? 'Warranty' }}">
                                    </div>
                                    <div class="col-md-4 mt-3">
                                        <label>Marketplace</label>
                                        <input type="text" class="form-control" name="marketplace" value="{{ $settings->marketplace ?? 'Marketplace' }}">
                                    </div>
                                    <div class="col-md-4 mt-3">
                                        <label>Billing</label>
                                        <input type="text" class="form-control" name="billing" value="{{ $settings->billing ?? 'Billing' }}">
                                    </div>
                                    <div class="col-md-4 mt-3">
                                        <label>SvcComm</label>
                                        <input type="text" class="form-control" name="svccomm" value="{{ $settings->svccomm ?? 'SvcComm' }}">
                                    </div>
                                    <div class="col-md-4 mt-3">
                                        <label>Dealers</label>
                                        <input type="text" class="form-control" name="dealers" value="{{ $settings->dealers ?? 'Dealers' }}">
                                    </div>
                                    <div class="col-md-4 mt-3">
                                        <label>Documents</label>
                                        <input type="text" class="form-control" name="documents" value="{{ $settings->documents ?? 'Documents' }}">
                                    </div>
                                    <div class="col-md-4 mt-3">
                                        <label>News</label>
                                        <input type="text" class="form-control" name="news" value="{{ $settings->news ?? 'News' }}">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn green-btn mt-3">
                                <i class="fa fa-save mr-1"></i> Save
                            </button>
                        </form>


                            {{-- Live Preview --}}
                            <hr class="my-4">
                            <h5 class="mb-3">Live Preview</h5>
                            <div id="header-preview"
                                 class="d-flex align-items-center px-3"
                                 style="height: 55px; background-color: {{ $settings->header_background_color ?? '#1a4d80' }};">
                                <img id="preview-logo"
                                     src="{{ $settings->logo ? Storage::url($settings->logo) : asset('img/img_1.png') }}"
                                     alt="Logo Preview"
                                     height="35"
                                     width="80"
                                     style="object-fit: contain;">
                                <span class="ml-3 text-white font-weight-bold"></span>



                            </div>


                    </div>
                </div>

                {{-- Cropper Modal --}}
                <div id="cropper-modal"
                     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:#000000a3; z-index:9999;">
                    <div style="margin:5% auto; width: 400px; background:#fff; padding:20px; text-align:center;">
                        <img id="crop-image" style="max-width:100%;">
                        <br><br>
                        <button class="btn btn-success" onclick="cropAndUpload()">Crop & Use</button>
                        <button class="btn btn-secondary" onclick="closeCropper()">Cancel</button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- CropperJS --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

    <script>
        let cropper;

        document.getElementById('logo-input').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            if (!['image/png', 'image/jpeg'].includes(file.type)) {
                alert('Only PNG and JPG files are allowed!');
                e.target.value = ''; return;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                const image = document.getElementById('crop-image');
                image.src = event.target.result;
                document.getElementById('cropper-modal').style.display = 'block';

                setTimeout(() => {
                    cropper = new Cropper(image, {
                        aspectRatio: 80 / 35,
                        viewMode: 1,
                    });
                }, 100);
            };
            reader.readAsDataURL(file);
        });

        function cropAndUpload() {
            const canvas = cropper.getCroppedCanvas({ width: 80, height: 35 });
            const croppedImage = canvas.toDataURL('image/png');

            // Update both preview and hidden input
            document.getElementById('logo-preview').src = croppedImage;
            document.getElementById('preview-logo').src = croppedImage;
            document.getElementById('cropped_logo').value = croppedImage;

            cropper.destroy();
            document.getElementById('cropper-modal').style.display = 'none';
        }

        function closeCropper() {
            cropper.destroy();
            document.getElementById('cropper-modal').style.display = 'none';
            document.getElementById('logo-input').value = '';
        }

        // Live background color preview
        document.querySelector('input[name="header_background_color"]').addEventListener('input', function () {
            document.getElementById('header-preview').style.backgroundColor = this.value;
        });
    </script>
@endsection
