@extends('layouts.app')
@section('title', 'Admin Create Field')
@section('content')

    <div class="container">
        <div class="row justify-content-center add-post">
            <div class="col-md-12">

                @if (session('success'))
                    <div class="alert alert-success">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">
                        {{ __('Create Field') }}
                        <span class="float-right">
                        <a class="btn green-btn" href="{{ route('fields.index') }}">
                            Fields
                        </a>
                    </span>
                    </div>

                    <div class="card-body">

                        <br />

                        <form method="POST" action="{{ route('fields.store') }}">
                            @csrf

                            <div class="form-group">
                                <label><strong>Field Label</strong></label>
                                <input type="text"
                                       name="label"
                                       class="form-control"
                                       required>
                            </div>

                            <br/>

                            <button name="redirect"
                                    type="submit"
                                    class="btn green-btn"
                                    value="off">
                                Submit
                            </button>

                            <button name="redirect"
                                    type="submit"
                                    class="btn green-btn"
                                    value="on">
                                Submit and Close
                            </button>

                            <a class="btn red-btn"
                               href="{{ route('fields.index') }}">
                                Cancel
                            </a>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
