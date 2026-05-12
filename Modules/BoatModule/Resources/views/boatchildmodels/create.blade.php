
@extends('layouts.app')
@section('title', 'Admin Create '.$product_name.' Child Model')
@section('content')
    <div class="container inner-main popup-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Create {{$product_name}} Child Model
                    <span class="float-right">
                        @can('boat-create')
                            <a class="btn btn-primary green-btn" href="{{ route('productchildmodels.index') }}">Child Models</a>  {{--  <a class="btn btn-primary" href="{{ route('boatchildmodels.updatechildmodel') }}">Update Child Model</a>--}}

                        @endcan('boat-create')
                </span>
                </div>
                <div class="card-body">
                    {!! Form::open(['route' => 'productchildmodels.store','method'=>'POST', 'enctype' => 'multipart/form-data']) !!}
                    <div class="form-group">
                        <select id="boats" class="form-control" name="boats">
                            <option value="">Select {{$product_name}}</option>
                            @foreach ($data as $key => $boats)
                                <option value="{{$boats->id}}">
                                    {{$boats->name}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" col-md-6>
                        <select id="years" class="form-control" name="years">
                        </select>
                    </div>

                    <div class="form-group" col-md-6>

                        <select id="models" class="form-control" name="models">
                        </select>
                    </div>

                    <div class="form-group" col-md-6>

                        <select id="models-options" class="form-control" name="models-options">
                        </select>
                    </div>
                    @can('model-specs-edit')

                        <div class="form-group" col-md-6>

                            <select id="model-option-specs" class="form-control" name="model-option-specs">
                            </select>
                        </div>


                        <div id="boat_new_child" style="display: none;">
                           {{-- <div class="input-group control-group after-add-more"  >
                                <input type="text"  name="model_name" class="form-control" placeholder="Enter Model Here" required>
                            </div>--}}

                            <br />

                            <div class="form-group" col-md-6>
                                <input name="file" type="file" required>
                            </div>
                            <button type="submit" class="btn green-btn">Submit</button>
                            {!! Form::close() !!}
                        </div>

                    @endcan
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $('#boats').select2({
                placeholder: "Select {{$product_name}}",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                }
            });
            $('#years').select2({
                placeholder: "Select Year",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                // sorter: function (data) {
                //     return data.sort(function (a, b) {
                //         return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                //     });
                // }
            });
            $('#models').select2({
                placeholder: "Select Model",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                }
            });
            $('#models-options').select2({
                placeholder: "Select Model Options",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                }
            });
            $('#model-option-specs').select2({
                placeholder: "Select Model Options Specification",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                }
            });
            $('#model-child-option').select2({
                placeholder: "Select Model Child Options",
                width: "resolve",
                templateResult: function (data) {
                    return data.text;
                },
                sorter: function (data) {
                    return data.sort(function (a, b) {
                        return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    });
                }
            });
        </script>
    @endpush
    <script>
        $(document).ready(function () {

            $('#years').html('');
            $('#boats').on('change', function () {
                var idBoat = this.value;
                $("#years").html('');
                $.ajax({
                    url: "{{url('/product/fetch-years')}}",
                    type: "POST",
                    data: {
                        boat_id: idBoat,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        ///console.log(result);
                        $('#years').html('<option value="">Select Year</option>');
                        $.each(result.years, function (key, value) {
                            $("#years").append('<option value="' + value
                                .id + '">' + value.year + '</option>');
                        });
                    }
                });
            });
            $('#years').on('change', function () {
                var idYears = this.value;
                var idBoat = $('#boats').val();
                $("#models").html('');
                $.ajax({
                    url: "{{url('/product/fetch-models')}}",
                    type: "POST",
                    data: {
                        year_id: idYears,
                        boat_id: idBoat,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        $('#models').html('<option value="">Select Model</option>');
                        $.each(res.models, function (key, value) {
                            $("#models").append('<option value="' + value
                                .id + '">' + value.name + '</option>');
                        });
                    }
                });
            });
            $('#models').on('change', function () {
                var idmodels = this.value;
                $.ajax({
                    url: "{{url('/product/fetch-model-option')}}",
                    type: "POST",
                    data: {
                        model_id: idmodels,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        $('#models-options').html('<option value="">Select Model</option>');
                        //  $('#models-options').append('<option value="newmodeloptions">Add New</option>');
                        $.each(res.modelsoptions, function (key, value) {
                            $("#models-options").append('<option value="' + value
                                .id + '">' + value.name + '</option>');
                        });
                    }
                });
            });
            @can('model-specs-edit')

            $('#models-options').on('change', function () {
                $("#model-option-specs").html('');
                var idmodelsoption = this.value;


                $.ajax({
                    url: "{{url('/product/fetch-model-option-specs')}}",
                    type: "POST",
                    data: {
                        model_option_id: idmodelsoption,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {

                        $('#model-option-specs').html('<option value="">Select Model</option>');
                        //  $('#models-options').append('<option value="newmodeloptions">Add New</option>');
                        $.each(res.modelsoptionsspecs, function (key, value) {
                            $("#model-option-specs").append('<option value="' + value
                                .id + '">' + value.description + '</option>');
                        });

                    }
                });

            });

            $('#model-option-specs').on('change', function () {
                $("#model-option-specs-child").html('');
                var idmodelsoption = this.value;

                $("#boat_new_child").css("display", "block");

            });


            @endcan
        });
    </script>


@endsection
