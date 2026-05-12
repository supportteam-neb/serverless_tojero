@extends('layouts.app')
@section('title', 'Bulk Update Prices')
@section('content')

    <div class="container inner-main">
        <div class="card">
            <div class="card-header" style="background:#232f3e">
                Bulk Update Model Prices

                <span class="float-right">
                        @can('boat-create')
                        <a class="btn btn-primary green-btn" href="{{ route('productmodels.index') }}">{{$product_name}} Models</a>
                    @endcan('boat-create')
                </span>
            </div>

            <div class="card-body">

                {{-- SUCCESS --}}
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                {{-- SEARCH FORM --}}
                <form method="POST" action="{{ route('productmodels.bulk.preview') }}">
                    @csrf

                    {{-- BRAND --}}
                    <div class="form-group">
                        <label>Select {{ $product_name }}</label>
                        <select id="boats" class="form-control" name="boat_id" required>
                            <option value="" disabled selected>Select</option>
                            @foreach ($data as $boats)
                                <option value="{{ $boats->id }}">{{ $boats->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- YEAR (OPTIONAL) --}}
                    <div class="form-group">
                        <select id="years" class="form-control" name="year_id">
                            <option value="">All Years</option>
                        </select>
                    </div>

                    {{-- DESCRIPTION SEARCH --}}
                    <div class="form-group">
                        <label>Specification Description (Exact Match)</label>
                        <input type="text"
                               name="description_search"
                               class="form-control"
                               placeholder="Enter exact specification description"
                               required>
                        <small class="text-muted">
                            Must exactly match the specification description (case-sensitive).
                        </small>
                    </div>


                    <input type="hidden" name="action_type" id="action_type">


                    <div class="mt-3">
                        <button type="submit"
                                class="btn green-btn"
                                onclick="setAction('price')">
                            Search & Preview (Update Price)
                        </button>

                        <button type="submit"
                                class="btn btn-warning ml-2"
                                onclick="setAction('name')">
                            Search & Preview (Update Name)
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            function setAction(type) {
                document.getElementById('action_type').value = type;
            }

            $(document).ready(function () {

                $('#boats').select2({
                    placeholder: "Select {{ $product_name }}",
                    width: '100%'
                });

                $('#years').select2({
                    placeholder: "All Years",
                    width: '100%'
                });

                $('#boats').on('change', function () {
                    let idBoat = this.value;
                    $('#years').empty();

                    $.ajax({
                        url: "{{ url('/product/fetch-years') }}",
                        type: "POST",
                        data: {
                            boat_id: idBoat,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (result) {
                            $('#years').append('<option value="">All Years</option>');
                            $.each(result.years, function (key, value) {
                                $('#years').append(
                                    `<option value="${value.id}">${value.year}</option>`
                                );
                            });
                            $('#years').trigger('change');
                        }
                    });
                });


            });


        </script>
    @endpush
@endsection

