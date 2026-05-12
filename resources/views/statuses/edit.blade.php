@extends('layouts.app')
@section('title', 'Admin Edit Status')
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
                        {{ __('Admin Edit Status') }}
                        <span class="float-right">
                        <a class="btn green-btn" href="{{ route('statuses.index') }}">
                            Back
                        </a>
                    </span>
                    </div>

                    <div class="card-body">

                        {{-- Edit Form --}}
                        <form method="POST"
                              action="{{ route('statuses.update', $status->id) }}">
                            @csrf
                            @method('PUT')

                            {{-- Status Type (Readonly) --}}
                            <div class="form-group">
                                <label><strong>Status Type</strong></label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ ucfirst($status->type) }}"
                                       readonly>
                            </div>

                            {{-- Status Label --}}
                            <div class="form-group">
                                <label><strong>Status Label</strong></label>
                                <input type="text"
                                       name="label"
                                       class="form-control"
                                       value="{{ $status->label }}"
                                       required>
                            </div>

                            {{-- Status Color --}}
                            <div class="form-group">
                                <label><strong>Status Color</strong></label>
                                <input type="color"
                                       name="color_code"
                                       class="form-control"
                                       value="{{ $status->color_code ?? '' }}">
                            </div>

                            {{-- Active --}}
                            <div class="form-group">
                                <label><strong>Active</strong></label>
                                <select name="is_active" class="form-control">
                                    <option value="1"  @if($status->is_active) selected @endif>Yes</option>
                                    <option value="0"  @if(!$status->is_active) selected @endif>No</option>
                                </select>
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
