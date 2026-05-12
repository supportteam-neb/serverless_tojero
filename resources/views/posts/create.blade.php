@extends('layouts.app')
@section('title', 'Admin ' . ($orgsettings->news ?? 'News'))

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
                    <div class="card-header" style="background: #232f3e !important;">Admin Create {{$orgsettings->news ?? 'News'}}
                        <span class="float-right">
                    <a class="btn green-btn" href="{{ route('posts.index') }}">{{ $orgsettings->news ?? 'News' }}</a>
                </span>
                    </div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form action="/post" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="">{{ $orgsettings->news ?? 'News' }} Title</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="">{{ $orgsettings->news ?? 'News' }} Body</label>
                                {{--  <textarea name="body" id="" cols="30" rows="10" class="form-control" required></textarea>--}}

                                <textarea class="ckeditor form-control" name="body" id="body" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="">Category</label>

                                <select name="category" class="form-control" id="category" required>
                                    <option value="">Select</option>
                                    @foreach($categories as $_category)
                                        <option value="{{ $_category->id }}">{{ $_category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="sub-category" class="form-group" style="display: none">
                                <label for="">Sub Category</label>
                                <select id="sub_category" class="form-control" name="sub_category[]" multiple></select>
                            </div>
                            <br/>
                            <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                            <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                            <a class="btn red-btn" href="{{ route('posts.index') }}">Cancel</a>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush
    <script src="//cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script type="text/javascript">
        $('#category').select2({
            placeholder: "Select Category",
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
        $('#sub_category').select2({
            placeholder: "Select Sub Category",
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
        $('#category').on('change', function () {

            //$('#update-form').css('display', 'block');
            //AJAX call
            let news_category_id = $('#category').val();
            if (news_category_id == 1) {
                $('#sub-category').css('display', 'block');
                $("#sub_category").empty()
                $.ajax({
                    url: '/api/news-sub-categories/' + news_category_id,
                    type: 'GET',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (result) {
                        $.each(result, function (key, value) {
                            $("#sub_category").append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else  {
                $('#sub-category').hide();
                console.log('A')
            }

        });

        $(document).ready(function () {
            $('.ckeditor').ckeditor();
        });

        CKEDITOR.replace('body', {
            filebrowserUploadUrl: "{{route('ckeditor.image-upload', ['_token' => csrf_token() ])}}",
            filebrowserUploadMethod: 'form'
        });


    </script>


@endsection
