@extends('layouts.app')
@section('title', 'Admin Create New Part Year')
@section('content')
    <div class="container inner-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Create New Part Year
                    <span class="float-right">
                        @can('boat-create')
                            <a class="btn btn-primary green-btn" href="{{ route('partyears.index') }}">Part Years</a>
                        @endcan('boat-create')
                </span>
                </div>

                <div class="card-body">
                    {!! Form::open(array('route' => 'partyears.store','method'=>'POST')) !!}
                    <div class="form-group">
                        <select id="manufacturer" class="form-control" name="manufacturer">
                            <option value="" disabled selected value>Select Manufacturer</option>
                            @foreach ($data as $key => $boats)
                                <option value="{{$boats->id}}" name="{{$boats->id}}">{{$boats->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="part_years" style="display: none;">
                        <div class="input-group control-group after-add-more">
                            <input type="number" name="addmore[]" class="form-control" placeholder="Enter Year Here" required>
                            {{--  <div class="input-group-btn">
                                  <button type="button" title="Add a Year" class="btn add-more">
                                      <i class="fas fa-plus" style="color: #1cc88a"></i>
                                  </button>
                              </div>--}}
                        </div>

                        <button name="redirect" type="submit" class="btn green-btn" value="off" style="margin-top:10px;">Submit</button>
                        <button name="redirect" type="submit" class="btn green-btn" value="on" style="margin-top:10px;">Submit and Close</button>
                        <a class="btn red-btn" href="{{ route('partyears.index') }}" style="margin-top: 10px">Cancel</a>
                        {!! Form::close() !!}
                    </div>
                    <!-- Copy Fields -->
                    <div class="copy hide" style="display: none;">
                        <div class="control-group input-group" style="margin-top:10px">
                            <input type="number" name="addmore[]" class="form-control" placeholder="Enter Year Here">
                            <div class="input-group-btn">
                                <button type="button" title="Remove the Year" class="btn remove">
                                    <i class="fas fa-minus" style="color: #e74a3b"></i>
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
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>

            $('#manufacturer').select2({
                placeholder: "Select Manufacture",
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
            $(document).ready(function () {
                $('#manufacturer').on('change', function () {
                    var idBoat = this.value;
                    $("#part_years").css("display", "block");

                });

                $(".add-more").click(function () {
                    var html = $(".copy").html();
                    $(".after-add-more").after(html);
                });


                $("body").on("click", ".remove", function () {
                    $(this).parents(".control-group").remove();
                });

            });

        </script>
    @endpush


@endsection
