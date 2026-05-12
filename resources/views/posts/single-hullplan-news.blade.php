@extends('layouts.app')
@section('title', 'Help')
@section('content')
    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header">Help</div>
                <div class="card-body">
                    <h3>{{$result->title}}</h3>
                    <p>Published At: {{ \Carbon\Carbon::parse($result->created_at,'UTC')->timezone($userTz)->format('m/d/Y') }}{{--{{$result->created_at}}--}}</p>
                    <div>
                        <?php echo html_entity_decode($result->body); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
