@extends('layouts.app')
@section('title', 'Admin Create '.$product_name.' Year')
@section('content')
    <div class="container inner-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Create {{$product_name}} Year
                    <span class="float-right">
                        @can('boat-create')
                            <a class="btn btn-primary green-btn" href="{{ route('productyears.index') }}">{{$product_name}} Years</a>
                        @endcan('boat-create')
                </span>
                </div>

                <div class="card-body">
                    {!! Form::open(array('route' => 'productyears.store','method'=>'POST')) !!}
                    <div class="form-group">
                        <select id="boats" class="form-control" name="boats">
                            <option value="" disabled selected value>Select {{$product_name}}</option>
                            @foreach ($data as $key => $boats)
                                <option value="{{$boats->id}}" name="{{$boats->id}}">{{$boats->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="boat_years" style="display: none;">
                        <div class="input-group control-group after-add-more">
                            <input type="number" name="addmore[]" class="form-control" placeholder="Enter Year Here">
                            <div class="input-group-btn">
                                <button type="button" title="Add a Year" class="btn add-more">
                                    <i class="fas fa-plus" style="color: #46a546"></i>
                                </button>
                            </div>
                        </div>


                        <button type="submit" class="btn green-btn" style="margin-top:10px;">Submit</button>
                        {!! Form::close() !!}
                    </div>
                    <!-- Copy Fields -->
                    <div class="copy hide" style="display: none;">
                        <div class="control-group input-group" style="margin-top:10px">
                            <input type="number" name="addmore[]" class="form-control" placeholder="Enter Year Here">
                            <div class="input-group-btn">
                                <button type="button" title="Remove the Year" class="btn remove">
                                    <i class="fas fa-minus" style="color: #a44646"></i>
                                </button>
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
    @push('scripts')
        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/boat-years-create.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function () {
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
            });
        </script>
    @endpush
    {{--    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>--}}
    {{--    <script>--}}
    {{--        $(document).ready(function () {--}}
    {{--            $('#boats').on('change', function () {--}}
    {{--                var idBoat = this.value;--}}
    {{--                $("#boat_years").css("display", "block");--}}

    {{--            });--}}

    {{--            $(".add-more").click(function () {--}}
    {{--                var html = $(".copy").html();--}}
    {{--                $(".after-add-more").after(html);--}}
    {{--            });--}}


    {{--            $("body").on("click", ".remove", function () {--}}
    {{--                $(this).parents(".control-group").remove();--}}
    {{--            });--}}


    {{--        });--}}

    {{--    </script>--}}
@endsection
