@extends('layouts.app')
@section('title', 'Admin Labels')
@section('content')
    <div class="container inner-main main-admindash">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">Change Field Labels
                   {{-- <span class="float-right">

                            <a class="btn btn-primary green-btn" href="{{ route('extension.create') }}">New Extension</a>

                </span>--}}
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('labels.update') }}" id="labelsForm">
                        @csrf

                        <input type="hidden" name="deleted_keys" id="deletedKeys">

                        <table class="table table-bordered" id="labelsTable">
                            <thead>
                            <tr>
                                <th style="width: 30%">Field Key</th>
                                <th style="width: 60%">Label Text</th>
                                <th style="width: 10%">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(!empty($labels) && is_array($labels))
                                @foreach($labels as $key => $value)
                                    <tr>
                                        <td><input type="text" name="{{ $key }}" value="{{ $key }}" class="form-control key-field" readonly></td>
                                        <td><input type="text" name="{{ $key }}" value="{{ $value }}" class="form-control value-field"></td>
                                        <td class="text-center"><button type="button" class="btn red-btn btn-sm remove-row" data-key="{{ $key }}">X</button></td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No labels found.</td>
                                </tr>
                            @endif
                            </tbody>


                        </table>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn green-btn">Update</button>
                            <button type="button" id="addRow" class="btn green-btn">+ Add New Label</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tableBody = document.querySelector('#labelsTable tbody');
            const addRowBtn = document.querySelector('#addRow');
            const deletedKeysInput = document.querySelector('#deletedKeys');
            let deletedKeys = [];

            // Add new row dynamically
            addRowBtn.addEventListener('click', function() {
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
            <td><input type="text" name="new_key[]" placeholder="new_label_key" class="form-control key-field"></td>
            <td><input type="text" name="new_value[]" placeholder="Label Text" class="form-control value-field"></td>
            <td class="text-center"><button type="button" class="btn red-btn btn-sm remove-row">X</button></td>
        `;
                tableBody.appendChild(newRow);
            });

            // Remove row with confirmation
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-row')) {
                    const row = e.target.closest('tr');
                    const key = e.target.getAttribute('data-key');
                    if (confirm(`Are you sure you want to delete "${key}"?`)) {
                        if (key) {
                            deletedKeys.push(key);
                            deletedKeysInput.value = JSON.stringify(deletedKeys);
                        }
                        row.remove();
                    }
                }
            });

            // Before submit, merge new key/value pairs into request
            document.querySelector('#labelsForm').addEventListener('submit', function(e) {
                const newKeys = document.querySelectorAll('input[name="new_key[]"]');
                const newVals = document.querySelectorAll('input[name="new_value[]"]');

                newKeys.forEach((keyInput, index) => {
                    const valueInput = newVals[index];
                    if (keyInput.value.trim() && valueInput.value.trim()) {
                        const hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = keyInput.value.trim();
                        hidden.value = valueInput.value.trim();
                        e.target.appendChild(hidden);
                    }
                });
            });
        });
    </script>
@endsection
