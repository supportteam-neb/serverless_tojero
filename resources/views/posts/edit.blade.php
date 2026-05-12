@extends('layouts.app')
@section('title', 'Admin Edit ' . ($orgsettings->news ?? 'News'))

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                @if (\Session::has('success'))
                    <div class="alert alert-success">
                        <p>{{ \Session::get('success') }}</p>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">Admin Edit {{ $orgsettings->news ?? 'News' }}
                        <span class="float-right">
                    <a class="btn green-btn" href="{{ route('posts.index') }}">Back</a>
                </span>
                    </div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form action="/posts/{{$post->id}}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="">{{ $orgsettings->news ?? 'News' }} Title</label>
                                <input type="text" name="title" class="form-control" value="{{$post->title}}">
                            </div>

                            <div class="form-group">
                                <label for="">{{ $orgsettings->news ?? 'News' }} Body</label>
                                <textarea name="body" id="body" class="ckeditor form-control">{{$post->body}}</textarea>
                            </div>

                            <?php
                            $subCategory = json_decode($post->sub_category);
                            ?>
                            <div class="form-group">
                                <label for="">Parent Category</label>
                                <select name="category" class="form-control" id="category" required>
                                    @foreach($categories as  $detail)
                                        <option value="{{ $detail->id }}" {{ $detail->id == $post->category ? 'selected' : '' }}>
                                            {{ $detail->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                                <div class="form-group">
                                    <label for="">Sub Category</label>
                                    <select id="sub_category" class="form-control" name="sub_category[]" multiple>
                                        <?php ?>
                                        @foreach($details as $k=> $detail)
                                            <?php //print_r($subCategory) ?>
                                            <option
                                                value="{{ $detail->id }}" {{ (is_array($subCategory) && in_array($detail->id, $subCategory)) ? 'selected' : '' }}>
                                                {{ $detail->name }}
                                            </option>
                                        @endforeach
                                    </select>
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
    @push('scripts')
        <script src="//cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

        <script>
            $(document).ready(function () {
                $('.ckeditor').each(function () {
                    CKEDITOR.replace(this.id, {
                        filebrowserUploadUrl: "{{ route('ckeditor.image-upload', ['_token' => csrf_token() ]) }}",
                        filebrowserUploadMethod: 'form'
                    });
                });

                $('#category').select2();
                $('#sub_category').select2();

                $('#category').on('change', function () {
                    let categoryId = $(this).val();
                    if (categoryId == 1) {
                        $.ajax({
                            url: '/api/news-sub-categories/' + categoryId,
                            type: 'GET',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (result) {
                                $('#sub_category').empty();
                                result.forEach(function (item) {
                                    $('#sub_category').append(`<option value="${item.id}">${item.name}</option>`);
                                });
                                $('#sub_category').trigger('change');
                                $('#sub-category').show();
                            }
                        });
                    } else {
                        $('#sub_category').empty().trigger('change');
                        $('#sub-category').hide();
                    }
                });

                if ($('#category').val() != 1) {
                    $('#sub-category').hide();
                }
            });
        </script>
    @endpush

@endsection
