@extends('layouts.app')
@section('title', 'Admin Columns')
@section('content')
    <div class="container">
        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <strong>Oops!</strong> Something went wrong. Please check the errors below.
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header" style="background: #232f3e !important;">Admin Columns
                <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('admindashboard') }}">Back</a>
                </span>
            </div>

            <div class="card-body">

            <form method="POST" action="{{ route('columns.saveDefaults') }}">
                    @csrf
                    <input type="hidden" name="type" value="{{ $type }}">

                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <strong class="tagline-select">Select Default Columns for: {{ ucfirst($type) }}</strong>
                            <div class="select_all-main">
                                <input type="checkbox" id="select_all"> <label for="select_all" class="ms-1 mb-0">Select All</label>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach ($columnList as $id => $label)
                                    <div class="col-md-2 mb-3">
                                        <div class="form-check">
                                            <input type="checkbox" name="hide_columns[]" class="form-check-input column-checkbox" id="column_{{ $id }}" value="{{ $id }}"
                                                   {{ in_array((string)$id, $checked ?? []) ? 'checked' : '' }}
                                                   @if(in_array($id, [1,2,4, 5])) disabled @endif>
                                            <label class="form-check-label" for="column_{{ $id }}">{{ $label }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" id="reset_columns" class="btn btn-secondary">Reset All</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('select_all').addEventListener('change', function () {
            document.querySelectorAll('.column-checkbox:not([disabled])').forEach(el => {
                el.checked = this.checked;
            });
        });

        document.getElementById('reset_columns').addEventListener('click', function () {
            document.querySelectorAll('.column-checkbox:not([disabled])').forEach(el => {
                el.checked = true;
            });
        });
    </script>
@endsection
