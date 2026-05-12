@extends('layouts.app')
@section('title', 'Create  ' .($orgsettings->part ?? 'Part').'  Order')
@section('content')

    <div class="container inner-main">
        <div class="">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <i class="fas fa-circle-notch fa-spin show-spinner"
                   style="font-size:60px;position: absolute;left: 50%;top: 50%;z-index: 9999;color: #000000;display: none"></i>
                <div class="card-header">Create Quick {{ $orgsettings->part ?? 'Part' }} Order
                    <span class="float-right">
                        <a class="btn btn-primary green-btn" href="{{ route('add-parts-order.index') }}">Back</a>
                    </span>
                </div>

                <div class="card-body">

                    {{-- ================= STEP 1 ================= --}}
                    <div class="qw-step active" id="step-1">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12">
                            <div id="delete-next">
                                <div class="form-group disabled-manufacturer">
                                    <strong>Manufacturer</strong>
                                    <select id="manufacturer" class="form-control" name="manufacturer" required>
                                        <option value="" disabled selected value>Select Manufacturer</option>

                                        @foreach ($manufacturer as $key => $manufacturer)
                                            <option value="{{$manufacturer->id}}" name="{{$manufacturer->name}}">
                                                {{$manufacturer->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group disabled-hull" style="display: none">
                                    <strong id="sn_label">{{ getProductName() }} SN(Optional)</strong>
                                    <select id="hull_id" class="form-control" name="">Select {{ getProductName() }} SN</select>
                                </div>
                            </div>
                        </div>
                    </div>

                        {{-- D. Next --}}
                        <div class="row mt-4" id="next-wrapper" style="display:none;">
                            <div class="col-12">
                                <button class="btn green-btn" id="step1-next">Next</button>
                            </div>
                        </div>
                    </div>


                    {{-- ================= STEP 3 ================= --}}
                    <div class="qw-step" id="step-2">
                        <h5>Add Parts</h5>

                        <div id="quick-parts-container">
                            <div class="text-muted">Loading parts…</div>
                        </div>

                        <div class="mt-4">
                            {{--<button class="btn btn-secondary" onclick="goStep(2)">Back</button>--}}
                            <button class="btn green-btn" id="step2-next">Next</button>
                        </div>
                    </div>

                    <div class="qw-step" id="step-3">
                        <h5>Attachments</h5>

                        <div id="quick-attachments-container">
                            <div class="text-muted">Loading attachments…</div>
                        </div>

                        <div class="mt-4">
                            <button class="btn btn-secondary" onclick="goStep(2)">Back</button>
                            <button class="btn green-btn" id="step3-next">Next</button>
                        </div>
                    </div>

                    <div class="qw-step" id="step-4">
                        <h5>Notes</h5>

                        <div id="quick-notes-container">
                            <div class="text-muted">Loading notes…</div>
                        </div>

                        <div class="mt-4">
                            <button class="btn btn-secondary" onclick="goStep(3)">Back</button>
                            <button class="btn green-btn" id="step4-submit">Review</button>
                        </div>
                    </div>

                    {{-- ================= STEP 7 ================= --}}
                    <div class="qw-step" id="step-5">
                        <div id="quick-review-container">
                            <div class="text-muted">Loading review…</div>
                        </div>
                    </div>



                </div>
            </div>
        </div>

    </div>

    @push('style')
        <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
        <link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
        <style>

            @media (min-width: 992px) {
                .modal-lg, .modal-xl {
                    max-width: 1500px !important;
                }
            }
        </style>
        <style>
            .qw-step { display:none; }
            .qw-step.active { display:block; }
            .required:after { content:" *"; color:red; }

            .dataTables_scrollHeadInner,
            .dataTables_scrollBody table {
                width: 100% !important;
            }

            table.dataTable {
                table-layout: fixed;
            }

        </style>
    @endpush
    @push('scripts')
    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>

    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
        rel="stylesheet">

    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>

    <script>
        const labels = @json(config('labels'));


        function goStep(n){
            $('.qw-step').removeClass('active').hide();
            $('#step-'+n).addClass('active').fadeIn();
        }


        $('#manufacturer').select2();
        let date = new Date();
        let strDate = date.getFullYear() + '/' + (date.getMonth() + 1) + '/' + date.getDate();
        let strDateTime = date.getFullYear() + '/' + (date.getMonth() + 1) + '/' + date.getDate() + ' ' + date.getHours() + ':' + date.getMinutes() + ':' + date.getSeconds();
        $(document).ready(function () {

            let quickOrderId = null;

            $('#hull_id').select2({

                ajax: {
                    url: '/parts/hull-search',
                    type: "post",
                    dataType: 'json',
                    delay: 250,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function (params) {
                        let selected = $("#manufacturer").find('option:selected').text();

                        return {
                            manufacture: selected.trim(),
                            searchTerm: params.term // search term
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
            $(document).on('change', "#manufacturer", function () {
          //  $('#manufacturer').on('change', function () {

                const manufacturer = $('#manufacturer option:selected').text().trim();

                $('.disabled-hull').show();

                $('#side_manufacturer')
                    .text(manufacturer)
                    .css('font-weight', 'bold');

                $(this).prop('disabled', true);

                let labelText = 'Serial Number (Optional)';

                if (manufacturer === 'Tige') {
                    labelText = (labels.hull_label ?? 'Hull SN') + ' (Optional)';
                } else if (manufacturer === 'Indmar') {
                    labelText = (labels.engine_label ?? 'Engine SN') + ' (Optional)';
                }

                // Update label
                $('#sn_label').text(labelText);
                $('#next-wrapper').show();

            });


            $('#step1-next').on('click', function () {



                $.ajax({
                    url: '/add-parts-order/quick-draft-order',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        manufacturer_id: parseInt($('#manufacturer').val()),
                        manufacturer_name: $('#manufacturer').find('option:selected').text(),
                        dir_order: $('#dir_order').val(),
                        hull_id: $('#hull_id :selected').text(),
                        year: $('#side_year').text(),
                        model: $('#side_model').text(),
                        first_submitted: strDateTime,
                        last_submitted: strDateTime,
                        shipping_locations: $('#shipping_locations :selected').data('carrier'),
                        year_id: $('#year_id').val(),
                        model_id: $('#model_id').val(),
                        close: 0 // 👈 IMPORTANT: mark as draft
                    },
                    success: function (result) {

                        // ✅ store inserted ID
                        quickOrderId = result.order_id;
                        $('#quick_order_id').val(result.order_id);

                        // 🔒 lock step-1
                        $('#manufacturer, #hull_id').prop('disabled', true);

                        $('#quick-parts-container').load(
                            '/add-parts-order/' + quickOrderId + '/quick-parts',
                            function () {
                                initQuickParts();   // 🔥 THIS IS THE KEY
                                goStep(2);
                            }
                        );

                    }
                });
            });

            $(document).on('click', '#step2-next', function () {
                $('#quick-attachments-container').load(
                    '/add-parts-order/' + quickOrderId + '/quick-attachments',
                    function () {
                        initAttachmentsDropzone(quickOrderId);   // ✅ works every time
                        goStep(3);
                    }
                );
            });

            $(document).on('click', '#step3-next', function () {
                $('#quick-notes-container').load(
                    '/add-parts-order/' + quickOrderId + '/quick-notes',
                    function () {
                        goStep(4);
                    }
                );
            });


            $(document).on('click', '#step4-submit', function () {
                $('#quick-review-container').load(
                    '/add-parts-order/' + quickOrderId + '/quick-review',
                    function () {
                        goStep(5);
                    }
                );

            });

            $(document).on('click', '#final-submit', function () {
                alert('Part Order Submitted Successfully');
                window.location.href = '/add-parts-order';
            });


            $(document).on('click', '.edit-step', function () {
                goStep($(this).data('step'));
            });


        });
    </script>
    @endpush
@endsection
