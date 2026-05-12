{{--@extends('user::layouts.master')--}}
@extends('layouts.app')

@section('content')
    <h1>Testing Modules</h1>

    <p>
        New Module created for  the : {!! config('user.name') !!}
    </p>
@endsection
