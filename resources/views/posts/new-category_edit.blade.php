@extends('layouts.app')

@section('content')
    <div class="container inner-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">Edit Categories
                    <span class="float-right">
                        <a class="btn btn-primary" href="{{ route('posts.indexCategory') }}">Categories</a>
                    </span>
                </div>

                <div class="card-body">
                    <form action="{{ '/posts/new-category/update/'.$category->id }}" method="post">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <strong>Name</strong>
                            <input type="text" class="form-control" id="name" placeholder="Name" name="name" required
                                   value="{{ $category->name }}">
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
