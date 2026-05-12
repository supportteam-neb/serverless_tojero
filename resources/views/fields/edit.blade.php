@extends('layouts.app')
@section('title', 'Admin Edit Field')
@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">

                @if (session('success'))
                    <div class="alert alert-success">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">
                        {{ __('Admin Edit Field') }}
                        <span class="float-right">
                        <a class="btn green-btn" href="{{ route('fields.index') }}">
                            Back
                        </a>
                    </span>
                    </div>

                    <div class="card-body">

                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        {{-- Edit Form --}}
                        <form method="POST"
                              action="{{ route('fields.update', $field->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label><strong>Field Label</strong></label>
                                <input type="text"
                                       name="label"
                                       class="form-control"
                                       value="{{ $field->label }}"
                                       required>
                            </div>

                            <br/>

                            <button name="redirect"
                                    type="submit"
                                    class="btn green-btn"
                                    value="off">
                                Update
                            </button>

                            <button name="redirect"
                                    type="submit"
                                    class="btn green-btn"
                                    value="on">
                                Update and Close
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
