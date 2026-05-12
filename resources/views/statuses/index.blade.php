@extends('layouts.app')
@section('title', 'Admin Statuses')
@section('content')

    <div class="container">
        <div class="justify-content-center">

            @if (session('success'))
                <div class="alert alert-success">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">
                    Statuses
                    <span class="float-right">
                    <a href="{{ route('statuses.create') }}" class="btn green-btn">
                        Create New
                    </a>
                </span>
                </div>

                <div class="card-body">

                    {{-- Filter by Type --}}
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label><strong>Filter by Type</strong></label>
                            <select id="typeFilter" class="form-control">
                                <option value="">All</option>
                                <option value="Product">Product</option>
                                <option value="Parts">Parts</option>
                                <option value="Warranty">Warranty</option>
                                <option value="Prospective">Prospective</option>
                            </select>
                        </div>
                    </div>

                    <table class="bordered dataTable dataTables_scrollBody" id="statustable">
                        <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Label</th>
                            <th>Color Code</th>
                            <th>Color</th>
                            <th>Active</th>
                            <th>Updated At</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @foreach($statuses as $status)
                            <tr>
                                <td>{{ $status->id }}</td>
                                <td>{{ ucfirst($status->type) }}</td>
                                <td>{{ $status->label }}</td>
                                <td>{{ $status->color_code }}</td>
                                <td style="background: {{ $status->color_code }}; width:300px;"></td>
                                <td>{{ $status->is_active ? 'Yes' : 'No' }}</td>
                                <td>{{ $status->updated_at->format('Y-m-d') }}</td>
                                <td>
                                    <a href="{{ route('statuses.edit', $status->id) }}" title="Edit Status">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('statuses.destroy', $status->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Delete {{ $status->label }}?')"
                                                style="border:none;background:none;color:#d52a1a"
                                                title="Delete Status">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>

    @push('style')
        <link rel="stylesheet"
              href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
    @endpush

    @push('scripts')
        <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>

        <script>
            $(document).ready(function () {

                let table = $('#statustable').DataTable({
                    pageLength: 100,
                    lengthMenu: [
                        [25, 50, 100, 250, -1],
                        [25, 50, 100, 250, "All"]
                    ],
                    order: [[0, "desc"]],
                    autoWidth: false,
                    scrollX: true,
                });

                // Filter by Type
                $('#typeFilter').on('change', function () {
                    table.column(1).search(this.value).draw();
                });

            });
        </script>
    @endpush

@endsection
