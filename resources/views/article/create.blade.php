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
                    <div class="card-header" style="background: #232f3e !important;">{{ __('Admin Create Article') }}
                        <span class="float-right">
                    <a class="btn green-btn" href="{{ route('article.index') }}">Articles</a>
                </span>
                    </div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif


    <form action="{{ route('article.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required minlength="3" maxlength="80" />
        </div>


        <div class="form-group">
            <label for="description">Article description</label>
            <textarea name="description" id="description" rows="4" class="form-control" required>{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="content">Article content</label>
            <textarea class="ckeditor form-control" name="content" id="content" required></textarea>
<!--            <textarea name="contentarea" id="contentarea" class="form-control" rows="8">{{ old('content') }}</textarea>-->
        </div>

        <div class="form-group">
            <label for="pwd"><strong>Category:</strong></label>
            <select class="form-control" name="category_id" id="category_id" required>
                <option value="">Select a category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <span class="text-danger">{{ $errors->first('parent_category') }}</span>
        </div>

        <button style="text-align: center;" name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
        <a class="btn btn-danger text-center red-btn" href="{{ route('article.index') }}">Cancel</a>
    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
@endpush
@push('scripts')

    <script src="//cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>

        $('#category_id').select2({
        });
        $(document).ready(function () {
            $('.ckeditor').ckeditor();
        });

        CKEDITOR.replace('content', {
            filebrowserUploadUrl: "{{route('ckeditor.image-upload', ['_token' => csrf_token() ])}}",
            filebrowserUploadMethod: 'form'
        });
    </script>
@endpush

