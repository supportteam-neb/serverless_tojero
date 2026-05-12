@extends('layouts.app')
@section('title', 'Admin Create '.$product_name.' Model')
@section('content')
    <div class="container inner-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Create {{$product_name}} Model
                    <span class="float-right">
                        @can('boat-create')
                            <a class="btn btn-primary green-btn" href="{{ route('productmodels.updatemodels') }}">Update Models</a>
                            <a class="btn btn-primary green-btn" href="{{ route('productmodels.index') }}">{{$product_name}} Models</a>
                        @endcan('boat-create')
                </span>
                </div>

                <div class="card-body">
                    {!! Form::open(array('route' => 'productmodels.store','method'=>'POST', 'enctype' => 'multipart/form-data')) !!}
                    <div class="form-group">
                        <select  id="boats" class="form-control" name="boats" required>
                            <option value="" disabled selected value>Select {{$product_name}}</option>
                            @foreach ($data as $key => $boats)
                                <option  value="{{$boats->id}}" name="{{$boats->id}}">{{$boats->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" col-md-6>
                        <select id="years" class="form-control" name="years" required>
                        </select>
                    </div>

                    <div id="boat_years" style="display: none;">
                        <div class="input-group control-group after-add-more"  >
                            <input type="text"  name="addmore" class="form-control" placeholder="Enter Model Here" required>
                        </div>

                        <br />

                        <div class="form-group" col-md-6>
                            <input name="file" type="file" required>
                        </div>
                        <button type="submit" class="btn green-btn">Submit</button>
                        {!! Form::close() !!}
                    </div>
                    <!-- Copy Fields -->
                    <div class="copy hide" style="display: none;">
                        <div class="control-group input-group" style="margin-top:10px">
                            <input type="text" name="addmore[]" class="form-control" placeholder="Enter Year Here">
                            <div class="input-group-btn">
                                <button class="btn red-btn remove" type="button"><i class="glyphicon glyphicon-remove"></i> Remove</button>
                            </div>
                        </div>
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
        </script>
    @endpush
    <script>
        $(document).ready(function () {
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

                $("#boat_years").css("display", "block");

            });

            // $(".add-more").click(function(){
            //     var html = $(".copy").html();
            //     $(".after-add-more").after(html);
            // });


            $("body").on("click",".remove",function(){
                $(this).parents(".control-group").remove();
            });


        });

    </script>
@endsection
