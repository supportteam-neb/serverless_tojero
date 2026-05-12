@extends('layouts.app')
@section('title', 'Admin View ' . ($orgsettings->news ?? 'News'))

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">Admin View {{ $orgsettings->news ?? 'News' }}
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

                        <h2>{{$post->title}}</h2>
                        <p>Category: <strong>{{$post->name}}</strong></p>
                        <p>
                            Sub Category:
                            <?php echo ($sub_category == null) ? '-' : html_entity_decode(implode('', str_replace('Boats', '', $sub_category))) ?>
                        </p>
                        <p>Published At: {{$post->created_at}}</p>
                        <br>
                        <div>
                            <?php echo html_entity_decode($post->body); ?>
                            {{--{{$post->body}}--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
