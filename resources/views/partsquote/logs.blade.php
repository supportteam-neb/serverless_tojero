@extends('layouts.app')
@section('title', 'Admin Part Order Logs')
@section('content')

    <div class="container inner-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Part Order Logs</div>
            </div>
            <div class="card-body">
                <h3>Part Logs</h3>
                <div class="table-style">
                    <table class="table table-on-create" id="">
                        <thead class="thead-dark table-bordered">
                        <tr style="background: #232f3e !important;">
                            <th>ID</th>
                            <th>Description</th>
                            <th>IP</th>
                            <th>Agent</th>
                            <th>User ID</th>
                            <th>Order ID</th>
                            <th>Date Time (UTC)</th>
                        </tr>
                        @foreach($logs as $log)
                            <tr>
                                <td>{{ $log->id }}</td>
                                <td><?php echo html_entity_decode($log->subject);?></td>
                                <td class="text-warning">{{ $log->ip }}</td>
                                <td class="text-danger">{{ $log->agent }}</td>
                                <td>{{ $log->user_id }}</td>
                                <td>{{ $log->order_id }}</td>
                                <td>{{ date("F j, Y, g:i a", strtotime($log->created_at)) }}</td>
                            </tr>
                        @endforeach
                        </thead>
                    </table>
                </div>

                <div class="d-flex justify-content-center">
                    {{  $logs->render('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>

    @push('style')
        <link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
        <style>
            .table .thead-dark th {
                background-color: #232f3e !important;
            }
        </style>
    @endpush
    @push('scripts')
        <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>
        <script>

            $(document).ready(function () {
                $('#editable').DataTable({
                    "paging": false,
                    "ordering": true,
                    "info": false,

                    "order": [[0, "desc"]],


                });
            });
        </script>
    @endpush

@endsection
