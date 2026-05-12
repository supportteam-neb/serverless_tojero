@extends('layouts.app')
@section('title'){{ 'Boat an Order' }} @endsection
@section('content')
    <div class="container">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Boat Order</h1>
        </div>

        <form>
            <div class="form-group">
                <label for="brands">Brands</label>
                <select class="form-control" id="brands">
                    <option>1</option>
                    <option>2</option>
                    <option>3</option>
                    <option>4</option>
                    <option>5</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
@endsection

