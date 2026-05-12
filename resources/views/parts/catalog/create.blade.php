@extends('layouts.app')
@section('title', 'Admin Create Part Catalog')
@section('content')

    <div class="container inner-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Create Part Catalog
                    <span class="float-right"> <a class="btn btn-primary green-btn" href="{{ route('catalog.index') }}">Part Models</a></span>
                </div>
                <div class="card-body">
                    {!! Form::open(['route' => 'catalog.store','method'=>'POST', 'enctype' => 'multipart/form-data']) !!}

                    <div class="form-group">
                        <select id="parts" class="form-control" name="parts" required>
                            <option value="" disabled selected value>Select Catalog</option>
                            @foreach ($data as $key => $catalog)
                                <option value="{{$catalog->id}}" name="{{$catalog->id}}">{{$catalog->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" col-md-6>
                        <select id="years" class="form-control" name="years">
                        </select>
                    </div>

                    {{--<div class="form-group" col-md-6>
                        <input name="file" type="file" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                    {!! Form::close() !!}--}}

                    <div id="boat_years" style="display: none;">
                        <div class="input-group control-group after-add-more"  >
                            <input type="text"  name="model_name" class="form-control" placeholder="Enter Model Here">
                        </div>

                        <br />


                    </div>
                    <div class="form-group" col-md-6>
                        <input name="file" type="file" required>
                    </div>
                    <button type="submit" class="btn green-btn">Submit</button>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $('#parts').select2({
                placeholder: "Select Manufacturer",
                width: "resolve",
                templateResult: function(data) {
                    return data.text;
                },
                sorter: function(data) {
                    return data.sort(function(a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                }
            });
            $('#years').select2({
                placeholder: "Select Year",
                width: "resolve",
                templateResult: function(data) {
                    return data.text;
                },
                // sorter: function(data) {
                //     return data.sort(function(a, b) {
                //         return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                //     });
                // }
            });

            $(document).ready(function () {

                $('#parts').on('change', function () {
                    var idBoat = this.value;
                    $("#years").html('');
                    $.ajax({
                        url: '/parts/fetch-part-years',
                        type: 'POST',
                        data: {
                            manufacturer_id: idBoat,
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (result) {

                            console.log(result);
                            $('#years').html('<option value="">Select Year</option>');
                            $.each(result, function (key, value) {
                                $("#years").append('<option value="' + value
                                    .id + '">' + value.year + '</option>');
                            });
                            // $('#models').html('<option value="">Select Model</option>');
                        }
                    });
                });
                $('#years').on('change', function () {
                    var idYears = this.value;
                    var idBoat = $('#boats').val();

                    $("#boat_years").css("display", "block");

                });

            });


        </script>
    @endpush
@endsection
