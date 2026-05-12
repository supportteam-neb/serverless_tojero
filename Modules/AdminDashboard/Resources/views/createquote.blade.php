@extends('layouts.app')
@section('title', 'Create '.$product_name.' Quote')
@section('content')
    <div class="container inner-main main-admindash">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <i class="fas fa-circle-notch fa-spin show-spinner"
                   style="font-size:60px;position: absolute;left: 50%;top: 50%;z-index: 9999;color: #000000;display: none"></i>
                <div class="card-header">Create {{$product_name}} Quote
                    <span class="float-right">

                            <a class="btn btn-primary green-btn" href="{{ route('admindashboard.quoteindex') }}">Back</a>

                </span>
                </div>
                <div class="card-body">
                    {!! Form::open(array('route' => 'admindashboard.store','method'=>'POST','id' => 'tbl-form')) !!}


                    <div class="form-group disabled-dealers">
                        <strong>Dealer</strong>
                        <select id="dealerselect" class="form-control" name="dealers" required>
                            <option value="" disabled selected>Select Dealer</option>

                            @foreach ($dealers as $dealer)
                                <option value="{{$dealer->id}}" name="{{$dealer->name}}">
                                    {{$dealer->name}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="products-add" style="display: none;">
                        <div class="form-group">
                            <select id="boats" class="form-control" name="boats">

                            </select>
                        </div>


                        <div class="form-group">
                            <select id="years" class="form-control" name="years">
                            </select>
                        </div>

                        <div class="form-group">
                            <select id="models" class="form-control" name="models">
                            </select>
                        </div>
                    </div>

                    <div class="row" id="display_none" style="display: none">
                        <div class="col-md-4">
                            <b>Unique ID</b>
                            <div class="form-group">
                                <input type="text" class="form-control" value="" name="unique_id" id="unique_id"
                                       required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <b>PO #</b>
                            <div class="form-group">
                                <input type="text" class="form-control" value="" name="po" id="po">
                            </div>
                        </div>

                        @if(in_array('dealer-price',$allowedpermissions))
                            <div class="col-md-4">

                                <div class="form-group" style="display: inline;">
                                    <b>Dealer Cost</b> <input type="checkbox" class="form-control" value=""
                                                              name="dealer_cost" id="dealer_cost">
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- <form id="tbl-form">--}}

                    <div class="table-responsive">
                        <table class="table table-bordered table-hove table-form table" id="order"></table>
                    </div>
                    <div class="text-center"></div>

                    </form>
                </div>
            </div>
        </div>
        <style type="text/css">

            #dealer_cost:focus {
                box-shadow: none !important;
            }

            #dealer_cost {
                height: auto !important;
                width: auto !important;
                margin: 10px 0;
            }

            .carousel-item {
                padding-bottom: 56%;
                overflow: hidden;
                position: relative;
            }
            .imageHeight {
                object-fit: cover;
                -o-object-fit: cover;
                position: absolute;
                top: 0;
                bottom: 0;
                left: 0;
                right: 0;
                margin: auto;
            }

        </style>
        @push('style')
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

        @endpush
        @push('scripts')
            <script src="{{ \Illuminate\Support\Facades\URL::asset('js/boat-order-create.js') }}"></script>
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
            <script>


                $('#dealerselect').select2();
                $('#boats').select2({
                    placeholder: "Select {{$product_name}}",
                    width: "resolve",
                    templateResult: function (data) {
                        return data.text;
                    },
                    sorter: function (data) {
                        return data.sort(function (a, b) {
                            return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                        });
                    }
                });
                $('#years').select2({
                    placeholder: "Select Year",
                    width: "resolve",
                    templateResult: function (data) {
                        return data.text;
                    },
                    // sorter: function (data) {
                    //     return data.sort(function (a, b) {
                    //         return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                    //     });
                    // },

                });
                $('#models').select2({
                    placeholder: "Select Model",
                    width: "resolve",
                    templateResult: function (data) {
                        return data.text;
                    },
                    sorter: function (data) {
                        return data.sort(function (a, b) {
                            return a.text < b.text ? -1 : a.text > b.text ? 1 : 0;
                        });
                    }
                });

                $('#dealerselect').on('change', function () {
                    let dealer_id = $(this).val();

                    if (!dealer_id) return;

                    // Show products section
                    $('#products-add').show();

                    // Disable dealer select after choosing
                    $(this).prop('disabled', true);

                    // Fetch boats for selected dealer
                    $.ajax({
                        url: `/dealer/${dealer_id}/boats`,
                        type: 'GET',
                        success: function (boats) {
                            let $boatsDropdown = $('#boats');
                            $boatsDropdown.empty();
                            $boatsDropdown.append('<option value="">Select {{$product_name}}</option>');

                            if (boats.length > 0) {
                                $.each(boats, function (index, boat) {
                                    $boatsDropdown.append(`<option value="${boat.id}">${boat.name}</option>`);
                                });
                                $boatsDropdown.prop('disabled', false);
                            } else {
                                $boatsDropdown.append('<option value="" disabled>No boats available</option>');
                                $boatsDropdown.prop('disabled', true);
                            }
                        }
                    });
                });

            </script>

        @endpush


        <!-- Attachment Modal -->
        <div class="modal fade" id="add-new-modal" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="edit-modal-label">Child Product</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="add-form" class="form-horizontal" method="POST" action="">
                        <div class="modal-body" id="attachment-body-content">

                            <div class="card text-white bg-dark mb-0">
                                <div class="card-body">
                                    Save The Order First

                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            {{--   <button type="button" class="btn btn-primary" id="add-submit" data-dismiss="modal">Submit
                               </button>--}}
                            <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                        </div>

                    </form>
                </div>


            </div>
        </div>
        <!-- /Attachment Modal -->





        <div id="lightbox4" class="modal fade" role="dialog" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-lg modalCenter" role="document">
                <!--modal-xl modal-lg-->
                <div class="modal-content">
                    <div class="modal-body">
                        <div id="demoslider" class="carousel slide" data-ride="carousel">


                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


@endsection
