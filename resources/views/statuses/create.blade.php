@extends('layouts.app')
@section('title', 'Admin Create Status')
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
                        {{ __('Create Status') }}
                        <span class="float-right">
                        <a class="btn green-btn" href="{{ route('statuses.index') }}">
                            Statuses
                        </a>
                    </span>
                    </div>

                    <div class="card-body">
                        <br/>

                        <form method="POST" action="{{ route('statuses.store') }}">
                            @csrf

                            {{-- Status Type --}}
                            <div class="form-group">
                                <label><strong>Status Type</strong></label>
                                <select name="type" class="form-control" required>
                                    <option value="">Select Type</option>
                                    <option value="product">Product</option>
                                    <option value="parts">Parts</option>
                                    <option value="warranty">Warranty</option>
                                    <option value="prospective">Prospective</option>
                                </select>
                            </div>

                            {{-- Status Label --}}
                            <div class="form-group">
                                <label><strong>Status Label</strong></label>
                                <input type="text"
                                       name="label"
                                       class="form-control"
                                       placeholder="Label"
                                       required>
                            </div>

                            {{-- Color Code --}}
                            <div class="form-group">
                                <label><strong>Status Color</strong></label>
                                <input type="color"
                                       name="color_code"
                                       class="form-control"
                                       value="">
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
                               href="{{ route('statuses.index') }}">
                                Cancel
                            </a>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
