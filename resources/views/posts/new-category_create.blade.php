@extends('layouts.app')
@section('title', 'Admin Create Post Category')
@section('content')
    <div class="container inner-main">
        <div class="justify-content-center">
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Create Post Category
                    <span class="float-right">
                    <a class="btn green-btn" href="{{ route('posts.indexCategory') }}">Categories</a>
                </span>
                </div>

                <div class="card-body">
                    {!! Form::open(array('route' => 'posts.postCategory', 'method'=>'POST')) !!}
                    <div class="form-group">
                        <strong>Name</strong>
                        <input type="text" class="form-control" id="name" placeholder="Name" name="name" required>
                    </div>
                    <div class="form-group">
                        <strong>Parent</strong>
                        <select id="parent" name="parent" class="form-control">
                            <option value="">Select</option>
                            @foreach($category as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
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
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $('#parent').select2({
            placeholder: "Select Parent",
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
@endsection
