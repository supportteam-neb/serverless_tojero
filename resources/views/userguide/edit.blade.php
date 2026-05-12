@extends('layouts.app')
@section('title', 'Admin Create News')
@section('content')
    <div class="container">
        <div class="row justify-content-center add-post">
            <div class="col-md-12">
                @if (\Session::has('success'))
                    <div class="alert alert-success">
                        <p>{{ \Session::get('success') }}</p>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">{{ __('Admin Edit Category') }}
                        <span class="float-right">
                    <a class="btn green-btn" href="{{ route('categories.index') }}">Categories</a>
                </span>
                    </div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form action="{{ route('categories.update', $category->id) }}" method="post">
                            {{ csrf_field() }}
                            <input name="_method" type="hidden" value="PUT">
                            <div class="form-group">
                                <label for="name"><strong>Category Name:</strong></label>
                                <input type="name" class="form-control" id="name" name="name" value="{{ $category->name }}">
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>

                            <div class="form-group">
                                <label for="pwd"><strong>Parent Category:</strong></label>
                                <select class="form-control" name="parent_category" id="parent_category">
                                    <option>Select a category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" @if($parent_id == @$category->id) {{'selected = "true"'}} @endif>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger">{{ $errors->first('parent_category') }}</span>
                            </div>

                            @if($parent_id == 0)
                                <div id="showrole">
                            <div class="form-group">
                                <label for="role"><strong>Role</strong></label>
                                <select name="role[]" id="role" class="form-control"
                                        multiple="multiple" required>
                                    @foreach ($roles as $key => $role)
                                        <option value="{{$key}}"  @if(is_array($categoryroles) && in_array($key, $categoryroles)) {{'selected = "true"'}} @endif>{{$role}}</option>
                                    @endforeach
                                </select>
                            </div>
                                </div>
                            @endif
                            <button type="submit" class="btn green-btn text-center">Submit</button>
                            <a class="btn btn-danger text-center red-btn" href="{{ route('categories.index') }}">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    @endpush
    @push('scripts')

        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

        <script>

            $('#role').select2({
                placeholder: "Select Role",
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

            $('#parent_category').select2({
                placeholder: "Select a Parent Category",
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

            $(document).ready(function () {
                $('#parent_category').on('change', function (e) {

                    var catid = $(this).val();
                    if (catid > 0) {
                        $("#showrole").hide();
                        $('#role').prop('required',false);
                    } else {

                        $("#showrole").show();
                        $('#role').prop('required',true);
                    }
                });
            });

        </script>
    @endpush
@endsection
