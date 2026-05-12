@extends('layouts.app')
@section('title'){{ 'View Users' }} @endsection
@section('content')
    <div class="container">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">View Users</h1>
        </div>

        <div class="table-responsive">
            <table class="table table-hover ">
                <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Address</th>
                    <th scope="col">City</th>
                    <th scope="col">State</th>
                    <th scope="col">Zip</th>
                    <th scope="col">Country</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Email</th>
                    <th scope="col">Created Date</th>
                    <th scope="col">Modified Date</th>
                    <th scope="col">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($data as $env)
                    <tr>
                        <td>{{ $env->id }}</td>
                        <td>{{ $env->name }}</td>
                        <td>{{ $env->address }}</td>
                        <td>{{ $env->city }}</td>
                        <td>{{ $env->state }}</td>
                        <td>{{ $env->zip }}</td>
                        <td>{{ $env->country }}</td>
                        <td>{{ $env->phone }}</td>
                        <td>{{ $env->email }}</td>
                        <td>{{ date('d-m-Y h:m') }}</td>
                        <td>{{ date('d-m-Y h:m') }}</td>
                        <td>
                            <a href="javascript:;" class="">Edit</a>
                            <a href="javascript:;" class="">Delete</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

    </div>
@endsection
