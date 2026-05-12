@extends('layouts.app')
@section('title', 'Notification')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">Notification
                        <span class="float-right">
                        <a class="btn btn-primary green-btn" href="{{ route('notification-user') }}" id="">Back</a>
                    </span>
                    </div>
                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <h2>{{$post['title']}}</h2>
                        <p>Category: <strong>{{$post['name']}}</strong></p>
                        <p>
                            <?php //echo ($sub_category == null) ? '-' : html_entity_decode(implode('', str_replace('Boats', '', $sub_category))) ?>
                            <?php
                            if (!empty($post['modules'])) {
                                echo 'Sub Category: ';
                                $subCategory = [];
                                foreach ($post['modules'] as $module) {
                                    $subCategory[] = '<label class="badge badge-dark">' . $module['name'] . '</label>';
                                }
                                echo $subCategory = implode(' ', str_replace('Boats', '', $subCategory));
                            }
                            ?>
                        </p>
                        <p>Published At:  {{ \Carbon\Carbon::parse($post['created_at'],'UTC')->timezone($userTz)->format('m/d/Y') }}{{--{{$post['created_at']}}--}}</p>
                        <div>
                            <?php echo html_entity_decode($post['body']); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
