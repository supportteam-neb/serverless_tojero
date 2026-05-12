@extends('layouts.app')
@section('title', 'Preview Bulk Name Update')

@section('content')
    <div class="container inner-main">

        <div class="card">

            {{-- HEADER --}}
            <div class="card-header" style="background:#232f3e">
                Preview Bulk Name Update

                <span class="float-right">
                <a class="btn btn-primary green-btn"
                   href="{{ route('productmodels.bulk.update.form') }}">
                    Bulk Update
                </a>
            </span>
            </div>

            {{-- CONTEXT SUMMARY --}}
            <div class="alert alert-secondary m-3">
                <strong>Brand:</strong> {{ $brand }} <br>

                @if(!empty($year))
                    <strong>Year:</strong> {{ $year }}<br>
                @endif

                <strong>Current Specification Description:</strong>
                {{ $input['description_search'] }}
            </div>

            <div class="card-body">

                {{-- AFFECTED COUNT --}}
                <div class="alert alert-warning">
                    <strong>{{ $count }}</strong> records will be updated
                </div>

                {{-- PREVIEW TABLE --}}
                <table class="table table-bordered table-sm">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Year</th>
                        <th>Model</th>
                        <th>Option</th>
                        <th>Current Description</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($records as $row)
                        <tr>
                            <td><code>{{ $row->spec_id }}</code></td>
                           <td> <span class="badge badge-info">
                {{ $row->year }}
            </span></td>
                            <td>{{ $row->model_name }}</td>
                            <td>{{ $row->option_name }}</td>
                            <td>{{ $row->description }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                {{-- CONFIRM FORM --}}
                <form method="POST"
                      action="{{ route('productmodels.bulk.update.name') }}"
                      id="confirmForm">
                    @csrf

                    {{-- PASS SEARCH INPUTS --}}
                    @foreach($input as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach

                    <input type="hidden"
                           id="old_description"
                           value="{{ $input['description_search'] }}">

                    {{-- NEW DESCRIPTION --}}
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <strong>Enter New Specification Name</strong>
                        </div>

                        <div class="card-body">
                            <div class="form-group">
                                <label>New Description</label>
                                <input type="text"
                                       name="new_description"
                                       id="new_description"
                                       class="form-control"
                                       required>
                            </div>
                        </div>
                    </div>

                    {{-- LIVE PREVIEW --}}
                    <div class="alert alert-info">
                        <strong>New Description to Apply:</strong><br>
                        <span id="previewText" class="text-success font-weight-bold">—</span>
                    </div>

                    {{-- DOUBLE CONFIRM --}}
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" required>
                        <label class="form-check-label">
                            I understand this action cannot be undone
                        </label>
                    </div>

                    <div class="form-group mt-2">
                        <label>Type <b>CONFIRM UPDATE</b> to proceed</label>
                        <input type="text"
                               name="confirm_text"
                               class="form-control"
                               required>
                    </div>

                    <button class="btn btn-danger mt-3">
                        Confirm & Update Name
                    </button>
                </form>

            </div>
        </div>
    </div>

    {{-- INLINE SAFETY JS --}}
    <script>
        const newDescInput = document.getElementById('new_description');
        const previewText  = document.getElementById('previewText');
        const oldDesc      = document.getElementById('old_description').value.trim();

        newDescInput.addEventListener('input', function () {
            previewText.innerText = this.value || '—';
        });

        document.getElementById('confirmForm').addEventListener('submit', function (e) {
            if (newDescInput.value.trim() === oldDesc) {
                alert('New description must be different from the current description.');
                e.preventDefault();
            }
        });
    </script>

@endsection
