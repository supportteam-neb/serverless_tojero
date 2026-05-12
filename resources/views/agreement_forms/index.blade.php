@extends('layouts.app')
@section('title', 'Agreement Forms')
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
                    <div class="card-header" style="background: #232f3e !important;">{{ __('Agreement Forms') }}
                        <span class="float-right">

                             <a class="btn green-btn" href="{{ route('fields.index') }}">Fields</a>
                    <a class="btn green-btn" href="{{ route('agreement_forms.create') }}">Add New Form</a>
                </span>
                    </div>
                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

        <table id="agreementTable" class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Actions</th>
                <th>Title</th>
                <th>Created</th>

            </tr>
            </thead>
            <tbody>
            @foreach ($forms as $form)
                <tr>
                    <td>

                        <!-- View Icon -->
                        <button class=" view-btn"
                                data-title="{{ $form->title }}"
                                data-content='@json($form->html_content)'
                                title="View">
                            <i class="fa fa-eye"></i>
                        </button>


                        <!-- Edit Icon -->
                        <a href="{{ route('agreement_forms.edit', $form) }}" class="" title="Edit">
                            <i class="fa fa-edit"></i>
                        </a>

                        @if($form->is_deleted)
                            <form action="{{ route('agreement_forms.restore', $form->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">Restore</button>
                            </form>
                        @else

                            <!-- Delete Icon -->
                            <form action="{{ route('agreement_forms.destroy', $form) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this form?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                    <td>{{ $form->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($form->created_at,'UTC')->timezone($userTz)->format('d M Y') }}{{--{{ $form->created_at->format('d M Y') }}--}}</td>

                </tr>
            @endforeach
            </tbody>
        </table>
                    </div>
                </div></div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">Agreement Form</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modalContent">
                    <!-- HTML content will be injected here -->
                </div>
                <div class="modal-footer text-center">
                    <button type="button" class="btn red-btn" data-dismiss="modal">Cancel</button>

                </div>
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


    <!-- Scripts -->
    <script>
        $(document).ready(function() {
            $('#agreementTable').DataTable({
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
                    { "orderable": false, "targets": 2 } // Actions column not sortable
                ],
                responsive: true
            });

            // Handle View button click
            $('.view-btn').on('click', function() {
                var title = $(this).data('title');
                var content = $(this).data('content');

                // If content is a stringified JSON, parse it
                if (typeof content === 'string') {
                    content = JSON.parse(content);
                }

                $('#viewModalLabel').text(title);
                $('#modalContent').html(content); // Inject HTML
                $('#viewModal').modal('show');
            });

        });
    </script>
@endsection
