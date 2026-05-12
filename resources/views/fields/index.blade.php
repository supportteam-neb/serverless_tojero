@extends('layouts.app')
@section('title', 'Admin Fields')
@section('content')

    <div class="container">
        <div class="justify-content-center">

            {{-- Success / Error --}}
            @if (session('success'))
                <div class="alert alert-success">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">
                    Fields
                    <span class="float-right">
                    <a href="{{ route('fields.create') }}" class="btn green-btn">
                        Create New
                    </a>
                </span>
                </div>

                <div class="card-body">
                    <table class="bordered dataTable dataTables_scrollBody" id="usertable">
                        <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Label</th>
                            <th>Created By</th>
                            <th>Updated At</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @foreach($fields as $field)
                            <tr>
                                <td>{{ $field->id }}</td>
                                <td>{{ $field->label }}</td>
                                <td>{{ $field->created_by }}</td>
                                <td>{{ $field->updated_at->format('Y-m-d') }}</td>
                                <td>
                                    <a href="{{ route('fields.edit', $field->id) }}"
                                       title="Edit Field">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('fields.destroy', $field->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Are you sure you want to delete {{ $field->label }}?')"
                                                style="border:none;background:none;color:#d52a1a"
                                                title="Delete Field">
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

    {{-- Styles --}}
    @push('style')
        <link rel="stylesheet"
              href="https://cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css" defer>
    @endpush

    {{-- Scripts --}}
    @push('scripts')
        <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>

        <script>
            $(document).ready(function () {
                $('#usertable').DataTable({

                    pageLength: 100,          // ✅ default rows
                    lengthMenu: [             // ✅ dropdown options
                        [25, 50, 100, 250, -1],
                        [25, 50, 100, 250, "All"]
                    ],
                    order: [[0, "desc"]],
                    processing: true,
                    serverSide: false,
                    autoWidth: false,
                    scrollX: true,
                    scrollCollapse: true,
                    scroller: true,
                });
            });
        </script>
    @endpush
@endsection
