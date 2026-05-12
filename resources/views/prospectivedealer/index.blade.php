@extends('layouts.app')
@section('title', 'View Form')
@section('content')
<style>
    #prospective_dealer .form-control:disabled, .form-control[readonly] {
        background-color: transparent;
        opacity: 1;
    }

    #location_table td, #location_table th {
        border: transparent;
        padding: 5px 20px;
    }
</style>

    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">

                <div class="card-body">


                        <div class="row">
                            <div  class="col-md-12">
                            <table class="table" style="width: 100%"  border="1">

                                <thead class="thead-dark table-bordered">
                                <tr>
                                    <th>Action</th>
                                    <th>Company Name</th>
                                    <th>Primary Contact Person Name</th>
                                    <th>ABN/ACN</th>
                                    <th>Status</th>
                                    <th>Date Modified</th>


                                </tr>
                                @foreach($formdata as $prospectivedealer)
                                <tr class="data-row row1 odd ui-sortable-handle">
                                    <td>{{--<a title="View" href="prospectivedealer/{{$prospectivedealer->id}}">
                                            <i style="text-align: center;" class="fas fa-eye"
                                               type="submit" value="Show" id=""></i>
                                        </a>--}}&nbsp;&nbsp;
                                        <?php
                                        if ($prospectivedealer->status == "Info Required" || $prospectivedealer->status == "Drafted") { ?>
                                       <a title="Edit Order" href="prospectivedealer/{{$prospectivedealer->id}}/edit">
                                            <i style="text-align: center;" class="fas fa-edit"
                                               type="submit" value="Edit" id=""></i>
                                        </a>
                                        <?php  } ?>

                                    </td>



                                    <td>{{$prospectivedealer->company_name}}</td>
                                    <td>{{$prospectivedealer->primary_contact_person_name}}</td>
                                    <td>
                                        <?php $acnabn = json_decode(@$prospectivedealer->company_acn_abn);
                                        $acn = isset($acnabn[ 1 ]) ? $acnabn[ 1 ] : "";

                                        ?>
                                        {{$acn}}</td>
                                    <td>{{$prospectivedealer->status}}</td>
                                    <td>{{$prospectivedealer->updated_at}}</td>



                                </tr>
                                @endforeach
                                </thead>
                            </table>

                            </div>
                        </div>



                </div>
            </div>
        </div>
    </div>

@endsection
