
@extends('layouts.app')
@section('title', 'Admin Create Form')
@section('content')
    <style>
        .required:after {
            content:" *";
            color: red;
        }
    </style>
    <div class="container">
        <div class="justify-content-center">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Opps!</strong> Something went wrong, please check below errors.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header custom-admin">Admin Create Form
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('form-builder.list') }}">Forms</a>
                </span>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('form-builder.store') }}" class="mt-4">
                        @csrf

                        <div class="mb-3">
                            <label for="new_form_name" class="form-label">New Form Name</label>
                            <input type="text" class="form-control" id="new_form_name" name="new_form_name" required placeholder="Enter new form name">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Creation Type</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="creation_type" id="blank" value="blank" checked>
                                <label class="form-check-label" for="blank">
                                    Blank (from default)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="creation_type" id="copy" value="copy">
                                <label class="form-check-label" for="copy">
                                    Copy existing
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="source_form" class="form-label">Select Source Form (if copy)</label>
                            <select name="source_form" id="source_form" class="form-select">
                                <option value="">-- Choose Form --</option>
                                @foreach ($forms as $form)
                                    <option value="{{ $form }}">{{ $form }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Create Form</button>
                    </form>
                </div>
            </div></div></div>


@endsection
@section('scripts')
    <script>
        // Optionally auto-disable source_form unless "copy" is selected
        document.addEventListener('DOMContentLoaded', function () {
            const copyRadio = document.getElementById('copy');
            const blankRadio = document.getElementById('blank');
            const sourceSelect = document.getElementById('source_form');

            function toggleSourceForm() {
                sourceSelect.disabled = !copyRadio.checked;
            }

            copyRadio.addEventListener('change', toggleSourceForm);
            blankRadio.addEventListener('change', toggleSourceForm);

            toggleSourceForm(); // Set initial state
        });
    </script>
@endsection
