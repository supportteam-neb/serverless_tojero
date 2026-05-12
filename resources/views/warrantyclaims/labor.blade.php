@extends('layouts.app')
@section('title', 'Admin '.($orgsettings->warranty ?? 'Warranty').' Claim Labour')
@section('content')

    <div class="container inner-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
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
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin {{ $orgsettings->warranty ?? 'Warranty' }} Claim Labour
                    <span class="float-right"> <a class="btn btn-primary green-btn" href="{{ route('warrantyclaims.index') }}">{{ $orgsettings->warranty ?? 'Warranty' }} Claims</a></span>
                </div>
                <div class="card-body">
                    {!! Form::open(['route' => 'warrantyclaims.storelabor','method'=>'POST', 'enctype' => 'multipart/form-data']) !!}

                    <div class="form-group">
                        <select  id="boats" class="form-control" name="boats" required>
                            <option value="" disabled selected value>Select Mfg</option>
                            @foreach ($data as $key => $boats)
                                <option  value="{{$boats->id}}" name="{{$boats->id}}">{{$boats->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="boat_years"  style="display: none;">

                        <br />

                        <div class="form-group" col-md-6>
                            <input name="file" type="file" required>
                        </div>
                        <button type="submit" class="btn green-btn">Submit</button>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $('#boats').select2({
                placeholder: "Select Mfg",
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
        </script>
    @endpush
    <script>
        $(document).ready(function () {
    $('#boats').on('change', function () {
    var idYears = this.value;
    var idBoat = $('#boats').val();

    $("#boat_years").css("display", "block");

    });
        });
    </script>
@endsection
