@extends('layouts.app')
@section('title', 'Preview Bulk Update')

@section('content')
    <div class="container inner-main">

        <div class="card">
            <div class="card-header" style="background:#232f3e">
                Preview Bulk Price Update
                <span class="float-right">
                <a class="btn btn-primary green-btn" href="{{ route('productmodels.bulk.update.form') }}">Bulk Update Prices</a>
                </span>
            </div>

            <div class="alert alert-secondary">
                <strong>Brand:</strong> {{ $brand }} <br>
                @if(!empty($year))
                    <strong>Year:</strong> {{ $year }}<br>
                @endif
                <strong>Specification Description:</strong>
                {{ $input['description_search'] }}
            </div>


            <div class="card-body">

                <div class="alert alert-warning">
                    <strong>{{ $count }}</strong> records will be updated
                </div>





                <table class="table table-bordered table-sm">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Model</th>
                        <th>Year</th>
                        <th>Option</th>
                        <th>Description (Exact Match)</th>
                        <th>Current Dealer</th>
                        <th>Current Retail</th>
                    </tr>
                    </thead>

                    <tbody>
                    <tbody>
                    @foreach($records as $row)
                        <tr>
                            <td><code>{{ $row->spec_id }}</code></td>
                            <td>{{ $row->model_name }}</td>
                            <td>
            <span class="badge badge-info">
                {{ $row->year }}
            </span>
                            </td>
                            <td>{{ $row->option_name }}</td>
                            <td>{{ $row->description }}</td>
                            <td>{{ $row->dealer_cost }}</td>
                            <td>{{ $row->retail_price }}</td>
                        </tr>
                    @endforeach
                    </tbody>

                </table>

                {{-- CONFIRM FORM --}}
                <form method="POST" action="{{ route('productmodels.bulk.update') }}">
                    @csrf

                    {{-- PASS ALL INPUTS --}}
                    @foreach($input as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <strong>Enter New Prices to Apply</strong>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label>New Dealer Price</label>
                                    <input type="number"
                                           step="0.01"
                                           name="dealer_price"
                                           class="form-control"
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label>New Retail Price</label>
                                    <input type="number"
                                           step="0.01"
                                           name="retail_price"
                                           class="form-control"
                                           required>
                                </div>
                            </div>
                        </div>
                    </div>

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
                        Confirm & Update Prices
                    </button>
                </form>

            </div>
        </div>
    </div>
@endsection
