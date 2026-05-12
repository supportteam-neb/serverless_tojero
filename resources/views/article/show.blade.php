@extends('layouts.app')
@section('title', 'Admin Article')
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
                    <div class="card-header" style="background: #232f3e !important;">{{ $article->title }}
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
    <h1>{{ $article->title }}</h1>
    {!! $article->content !!}

                    </div></div></div></div></div>
@endsection
