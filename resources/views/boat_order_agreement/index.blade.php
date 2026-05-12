@extends('layouts.app')
@section('title','Boat Order Agreements')
@section('content')
    @php
        $userTz = auth()->user()->timezone ?? config('app.timezone');
    @endphp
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
                        Boat Order Agreements
                        <span class="float-right">
                        <a class="btn green-btn" href="{{ route('boat_order_agreement.create') }}">Assign New Agreement</a>
                    </span>
                    </div>

                    <div class="card-body">
        <table id="productagreementsTable" class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Actions</th>
                <th>ID</th>
                <th>Agreement</th>
                <th>Boat Order / Hull</th>
                <th>Branding</th>
                <th>User Type</th>
                <th>User</th>
                <th>Assigned By</th>
                <th>Assigned At</th>

            </tr>
            </thead>
            <tbody>
            @foreach($assignments as $assignment)
                <tr>
                    <td>
                        <a href="{{ route('boat_order_agreement.edit', $assignment->id) }}" class="text-primary">
                            <i class="fa fa-edit"></i>
                        </a>
                        <a href="#" class="text-info ml-2 preview-agreement" data-id="{{ $assignment->id }}">
                            <i class="fa fa-eye"></i>
                        </a>
                        <a href="{{ route('boat_order_agreement.download', $assignment->id) }}" class="text-danger ml-2" target="_blank">
                            <i class="fa fa-file-pdf"></i>
                        </a>
                        <a href="#" class="text-success ml-2 copy-assignment"
                           data-id="{{ $assignment->id }}"
                           data-agreement-form-id="{{ $assignment->agreement_form_id }}"
                           data-boat-order-id="{{ $assignment->order_id }}"
                           data-branding-id="{{ $assignment->branding_id }}"
                           data-user-type="{{ $assignment->user_type }}"
                           data-user-id="{{ $assignment->user_id }}">
                            <i class="fa fa-copy"></i>
                        </a>
                        <form action="{{ route('boat_order_agreement.destroy', $assignment->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link p-0 m-0 text-danger"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                    <td>{{ $assignment->id }}</td>
                    <td>{{ $assignment->agreement_title ?? 'N/A' }}</td>
                    <td>{{ $assignment->order_id }} - Hull: {{ $assignment->hull_id }}</td>
                    <td>{{ $assignment->branding_name ?? 'N/A' }}</td>
                    <td>{{ ucfirst($assignment->user_type) }}</td>
                    <td>{{ $assignment->user_name ?? 'N/A' }}</td>
                    <td>{{ $assignment->assigned_by_name ?? 'System' }}</td>
                    <td>{{ \Carbon\Carbon::parse($assignment->assigned_at,'UTC')->timezone($userTz)->format('d M Y H:i') }}{{--{{ \Carbon\Carbon::parse($assignment->assigned_at)->format('d M Y H:i') }}--}}</td>


                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
                </div></div></div></div>

    <!-- Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="previewModalLabel">Agreement Preview</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="previewContent" style="min-height: 500px; overflow-y: auto;">
                    <p class="text-center text-muted">Loading...</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Copy Assignment Modal -->
    <div class="modal fade" id="copyModal" tabindex="-1" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Copy Assignment</h5>
                    <button type="button" class="btn-close" data-dismiss="modal">x</button>
                </div>
                <form action="{{ route('boat_order_agreement.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">

                        <!-- Agreement Forms -->
                        <div class="form-group mb-3">
                            <label><strong>Agreement Form</strong></label>
                            <select name="agreement_form_ids[]" id="copyAgreementForm" class="form-select select2" required style="width: 100%;" data-placeholder="Select Agreement Form">
                                <option value="">Select Agreement Form</option>
                                @foreach($agreements as $agreement)
                                    <option value="{{ $agreement->id }}">{{ $agreement->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Boat Order -->
                        <div class="form-group mb-3">
                            <label>Boat Order / Hull</label>
                            <select name="boat_order_id" id="copyBoatOrder" class="form-select select2" required style="width: 100%;" data-placeholder="Select Boat Order / Hull">
                                <option value="">Select Boat Order / Hull</option>
                                @foreach($boatOrders as $order)
                                    <option value="{{ $order->order_id }}">{{ $order->order_id }} - Hull: {{ $order->hull_id }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Branding -->
                        <div class="form-group mb-3">
                            <label>Branding</label>
                            <select name="branding_id" id="copyBranding" class="form-select select2" style="width: 100%;" data-placeholder="Select Branding">
                                <option value="">Select Branding</option>
                                @foreach($brandings as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- User Type -->
                        <div class="form-group mb-3">
                            <label>User Type</label>
                            <select name="user_type" id="copyUserType" class="form-select select2" required style="width: 100%;" data-placeholder="Select User Type">
                                <option value=""></option>
                                <option value="dealer">Dealer</option>
                                <option value="customer">Customer</option>
                            </select>
                        </div>

                        <!-- User Dropdown -->
                        <div class="form-group mb-3">
                            <label>User</label>
                            <select name="user_id" id="copyUser" class="form-select select2" required style="width: 100%;" data-placeholder="Select User">
                                <option value=""></option>
                            </select>
                        </div>

                    </div>
                    <input type="hidden" id="old_agreement_id" name="old_agreement_id" value="">
                    <div class="modal-footer text-center">
                        <button type="submit" class="btn green-btn">Submit</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>

                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.css"/>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- DataTables JS -->
    <script type="text/javascript"
            src="https://cdn.datatables.net/v/ju/dt-1.11.3/b-2.2.1/b-colvis-2.2.1/cr-1.5.5/datatables.min.js"
            defer></script>
    <script>
        $(document).ready(function() {
            $('.select2').not('#copyAgreementForm, #copyBoatOrder, #copyBranding, #copyUserType, #copyUser').select2({ width: '100%' });

            // Select2 inside modal must have dropdownParent set
            $('#copyAgreementForm, #copyBoatOrder, #copyBranding, #copyUserType, #copyUser').select2({
                width: '100%',
                dropdownParent: $('#copyModal')
            });

            $('.copy-assignment').click(function(e){
                e.preventDefault();

                // Get data from the clicked button
                let agreementFormId = $(this).data('agreement-form-id');
                let boatOrderId = $(this).data('boat-order-id');
                let brandingId = $(this).data('branding-id');
                let userType = $(this).data('user-type');
                let userId = $(this).data('user-id');
                let old_boatagreementid = $(this).data('id');

                // Set Agreement Form
                $('#copyAgreementForm').val(agreementFormId).trigger('change');

                $('#old_agreement_id').val(old_boatagreementid);

                // Load Users based on user type
                $.get('{{ route("boat_order_agreement.getUsers") }}', { type: userType }, function(data){
                    $('#copyUser').empty().append('<option value=""></option>');
                    $.each(data, function(i, user){
                        $('#copyUser').append('<option value="'+user.id+'">'+user.name+'</option>');
                    });
                   // $('#copyUser').val(userId).trigger('change');
                });

                // Show the modal
                $('#copyModal').modal('show');
                $('#copyModal').modal({
                    backdrop: 'static',
                    keyboard: false,
                    show: true
                });
            });

            // Update user dropdown when user type changes inside modal
            $('#copyUserType').change(function(){
                let type = $(this).val();
                $('#copyUser').empty();
                if(type){
                    $.get('{{ route("boat_order_agreement.getUsers") }}', { type:type }, function(data){
                        $('#copyUser').append('<option value=""></option>');
                        $.each(data, function(i,user){
                            $('#copyUser').append('<option value="'+user.id+'">'+user.name+'</option>');
                        });
                       // $('#copyUser').trigger('change');
                    });
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#productagreementsTable').DataTable({
                pageLength: 100,          // ✅ default rows
                lengthMenu: [             // ✅ dropdown options
                    [25, 50, 100, 250, -1],
                    [25, 50, 100, 250, "All"]
                ],
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "columnDefs": [
                    { "orderable": false, "targets": 8 } // Actions column
                ]
            });
        });

        $(document).on('click', '.preview-agreement', function(e) {
            e.preventDefault();
            let id = $(this).data('id');
            $('#previewModal').modal('show');
            $('#previewContent').html('<p class="text-center text-muted">Loading...</p>');

            $.ajax({
                url: '/boat-order-agreement/agreement/preview/' + id,
                type: 'GET',
                success: function(response) {
                    $('#previewContent').html(response.html_content);
                },
                error: function() {
                    $('#previewContent').html('<p class="text-danger text-center">Failed to load agreement preview.</p>');
                }
            });
        });

    </script>
@endsection
