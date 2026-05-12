@extends('layouts.app')
@section('title', 'Admin Categories List')
@section('content')
    <div class="container">
        <div class="row justify-content-center add-post">
            <div class="col-md-12">
                @if (\Session::has('success'))
                    <div class="alert alert-success">
                        <p>{{ \Session::get('success') }}</p>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">{{ __('Categories') }}
                        <span class="float-right">
                    <a class="btn green-btn" href="{{ route('categories.create') }}">Create Category</a>
                </span>
                    </div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        {{--@include('partials.alerts')--}}

                            <div class="row">



                                <div class="col-md-12 dd" id="nestable-wrapper">

<!--                                    <menu id="nestable-menu">
                                        <button type="button" data-action="expand-all">Expand All</button>
                                        <button type="button" data-action="collapse-all">Collapse All</button>
                                    </menu>-->
                                    <div id="collapsebutton" class="nodisp expandcollapse btn btn-small btn-success no-print enable-btn black-btn" style="margin: 10px 0px;display: none"><i class="fas fa-minus"></i> Collapse All
                                    </div>
                                    <div id="expandbutton" class="disp expandcollapse btn btn-small btn-success no-print green-btn" style="margin: 10px 0px;"><i class="fas fa-plus"></i> Expand All
                                    </div>
                                    <ol class="dd-list">
                                        @foreach($categories as $category)
                                            <li class="dd-item" data-id="{{ $category->id }}" >
                                                <div class="dd-handle" >{{ $category->name }}</div>
                                                <div class="dd-option-handle">
                                                    <a title="Edit" href="{{ route('categories.edit', $category->id) }}"> <i class="fas fa-edit"></i></a>
                                                    <form action="{{ route('categories.destroy',$category->id) }}" method="POST" style="display: inline-block;">
                                                        @method('DELETE')
                                                        @csrf
                                                        <button style="background: none;padding: 0;vertical-align: baseline;" class="btn" title="Edit"  type="submit" onclick="return confirm('Are you sure you want to DELETE ID:' +{{$category->id}}+'?')"> <i class="fas fa-trash" style="color: #d52a1a;"></i></button>

                                                    </form>
                                                </div>

                                                @if(count($category->childs) > 0)
                                                    {{--@include('category-subcategory.child-includes.child-category-view', [ 'category' => $category])--}}
                                                    @include('userguide/indexchild',['childs' => $category->childs])
                                                @endif
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>
                            </div>

                            <div class="row">
                                <form action="{{ route('userguide.save-nested-categories') }}" method="post">
                                    @csrf
                                    <textarea style="display: none;" name="nested_category_array" id="nestable-output"></textarea>
                                    <button type="submit" class="btn green-btn" style="margin-top: 15px;" >Save Sorting Order</button>
                                </form>
                            </div>


<!--                            <table class="table">
                            <thead>
                            <tr>
                                <th>Category Name</th>
                                <th>Parent Category</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>{{ $category->name}}</td>
                                    <td>
                                        @if ($category->parent)
                                            {{ $category->parent->name}}
                                        @endif
                                    </td>
                                    <td>
                                        <a title="Edit" href="{{ route('categories.edit', $category->id) }}"> <i class="fas fa-edit"></i></a>
                                        <form action="{{ route('categories.destroy',$category->id) }}" method="POST" style="display: inline-block;">
                                            @method('DELETE')
                                            @csrf
                                            <button style="background: none;padding: 0;vertical-align: baseline;" class="btn" title="Edit"  type="submit" onclick="return confirm('Are you sure you want to DELETE ID:' +{{$category->id}}+'?')"> <i class="fas fa-trash" style="color: #d52a1a;"></i></button>
&lt;!&ndash;                                            <button class="btn btn-xs btn-danger">Delete</button>&ndash;&gt;
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>-->
                    </div>
                </div>
            </div>
        </div>


    </div>
    <style type="text/css">

        .cf:after { visibility: hidden; display: block; font-size: 0; content: " "; clear: both; height: 0; }
        * html .cf { zoom: 1; }
        *:first-child+html .cf { zoom: 1; }


        /**
         * Nestable
         */

        .dd { position: relative; display: block; margin: 0; padding: 0; max-width: 600px; list-style: none; font-size: 13px; line-height: 20px; }

        .dd-list { display: block; position: relative; margin: 0; padding: 0; list-style: none; }
        .dd-list .dd-list { padding-left: 30px; }
        .dd-collapsed .dd-list { display: none; }

        .dd-option-handle {
            position: relative;
            float: right;
            top: -34px;
            left: -20px;
        }
        .dd-item, .dd-empty, .dd-placeholder {
            display: block;
            position: relative;
            margin: 10px 0;
            padding: 0;
            min-height: 20px;
            font-size: 15px;
            line-height: 20px;
            font-weight: normal !important;
            border: none !important;
            box-shadow: none !important;
        }

        .dd-handle {
            display: block;
            height: 30px;
            margin: 5px 0;
            padding: 5px 10px;
            color: #858796;
            text-decoration: none;
            font-weight: bold;
            border: 1px dashed #ccc;
            background: #fafafa;
            background: -webkit-linear-gradient(top, #fafafa 0%, #eee 100%);
            background: transparent !important;
            background: linear-gradient(top, #fafafa 0%, #eee 100%);
            -webkit-border-radius: 3px;
            border-radius: 0px;
            box-sizing: border-box;
        / -moz-box-sizing: border-box; /
        font-weight: 300;
            font-size: 16px;
            color: #858796;
        }
        .dd-handle:hover {
            color: #858796;
            background: transparent;
        }

        .dd-item > button {
            display: block;
            position: relative;
            cursor: pointer;
            float: left;
            width: 25px;
            height: 20px;
            margin: 5px 0;
            padding: 0;
            text-indent: 100%;
            white-space: nowrap;
            overflow: hidden;
            border: 0;
            background: transparent;
            font-size: 1rem;
            line-height: 1;
            text-align: center;
            font-weight: 900;
        }
        .dd-item > button::before {
            content: "\f067";
            display: block;
            position: absolute;
            width: 100%;
            text-align: center;
            text-indent: 0;
            font-size: 16px !important;
            font-weight: 900;
            color: #858796;
            font-family: "Font Awesome 5 Free";
        }
        .dd-item > button[data-action="collapse"]:before { content: "\f068"; }

        .dd-placeholder,
        .dd-empty { margin: 5px 0; padding: 0; min-height: 30px; background: #f2fbff; border: 1px dashed #b6bcbf; box-sizing: border-box; -moz-box-sizing: border-box; }
        .dd-empty { border: 1px dashed #bbb; min-height: 100px; background-color: #e5e5e5;
            background-image: -webkit-linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff),
            -webkit-linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff);
            background-image:    -moz-linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff),
            -moz-linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff);
            background-image:         linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff),
            linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff);
            background-size: 60px 60px;
            background-position: 0 0, 30px 30px;
        }

        .dd-dragel { position: absolute; pointer-events: none; z-index: 9999; }
        .dd-dragel > .dd-item .dd-handle { margin-top: 0; }
        .dd-dragel .dd-handle {
            -webkit-box-shadow: 2px 4px 6px 0 rgba(0,0,0,.1);
            box-shadow: 2px 4px 6px 0 rgba(0,0,0,.1);
        }

        /**
         * Nestable Extras
         */

        .nestable-lists { display: block; clear: both; padding: 30px 0; width: 100%; border: 0; border-top: 2px solid #ddd; border-bottom: 2px solid #ddd; }

        #nestable-menu { padding: 0; margin: 20px 0; }

        #nestable-output,
        #nestable2-output { width: 100%; height: 7em; font-size: 0.75em; line-height: 1.333333em; font-family: Consolas, monospace; padding: 5px; box-sizing: border-box; -moz-box-sizing: border-box; }

        #nestable2 .dd-handle {
            color: #fff;
            border: 1px solid #999;
            background: #bbb;
            background: -webkit-linear-gradient(top, #bbb 0%, #999 100%);
            background:    -moz-linear-gradient(top, #bbb 0%, #999 100%);
            background:         linear-gradient(top, #bbb 0%, #999 100%);
        }
        #nestable2 .dd-handle:hover { background: #bbb; }
        #nestable2 .dd-item > button:before { color: #fff; }

        @media  only screen and (min-width: 700px) {

            .dd { float: left; width: 48%; }
            .dd + .dd { margin-left: 2%; }

        }

        .dd-hover > .dd-handle { background: #2ea8e5 !important; }

        /**
         * Nestable Draggable Handles
         */

        .dd3-content { display: block; height: 30px; margin: 5px 0; padding: 5px 10px 5px 40px; color: #333; text-decoration: none; font-weight: bold; border: 1px solid #ccc;
            background: #fafafa;
            background: -webkit-linear-gradient(top, #fafafa 0%, #eee 100%);
            background:    -moz-linear-gradient(top, #fafafa 0%, #eee 100%);
            background:         linear-gradient(top, #fafafa 0%, #eee 100%);
            -webkit-border-radius: 3px;
            border-radius: 3px;
            box-sizing: border-box; -moz-box-sizing: border-box;
        }
        .dd3-content:hover { color: #2ea8e5; background: #fff; }

        .dd-dragel > .dd3-item > .dd3-content { margin: 0; }

        .dd3-item > button { margin-left: 30px; }

        .dd3-handle { position: absolute; margin: 0; left: 0; top: 0; cursor: pointer; width: 30px; text-indent: 100%; white-space: nowrap; overflow: hidden;
            border: 1px solid #aaa;
            background: #ddd;
            background: -webkit-linear-gradient(top, #ddd 0%, #bbb 100%);
            background:    -moz-linear-gradient(top, #ddd 0%, #bbb 100%);
            background:         linear-gradient(top, #ddd 0%, #bbb 100%);
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        .dd3-handle:before { content: '≡'; display: block; position: absolute; left: 0; top: 3px; width: 100%; text-align: center; text-indent: 0; color: #fff; font-size: 20px; font-weight: normal; }
        .dd3-handle:hover { background: #ddd; }

        /**
         * Socialite
         */

        .socialite { display: block; float: left; height: 35px; }

    </style>
    @push('scripts')

        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/jquery.nestable.js') }}"></script>
        <script type="application/javascript">

            $(document).ready(function()
            {

                var updateOutput = function(e)
                {
                    var list   = e.length ? e : $(e.target),
                        output = list.data('output');
                    if (window.JSON) {
                        output.val(window.JSON.stringify(list.nestable('serialize')));//, null, 2));
                    } else {
                        output.val('JSON browser support required for this demo.');
                    }
                };

                // activate Nestable for list 1
                $('#nestable-wrapper').nestable({
                    group: 1,
                    maxDepth : 10,
                })
                    .on('change', updateOutput);

                // output initial serialised data
                updateOutput($('#nestable-wrapper').data('output', $('#nestable-output')));

                $('#nestable-menu').on('click', function(e)
                {
                    var target = $(e.target),
                        action = target.data('action');
                    if (action === 'expand-all') {
                        $('.dd').nestable('expandAll');
                    }
                    if (action === 'collapse-all') {
                        $('.dd').nestable('collapseAll');
                    }
                });

                $('.dd').nestable('collapseAll');

                $(document).on('click', '#expandbutton', function (e) {

                    $('.dd').nestable('expandAll');
                    $("#expandbutton").hide();
                    $("#collapsebutton").show();

                });
                $(document).on('click', '#collapsebutton', function (e) {

                    $('.dd').nestable('collapseAll');
                    $("#expandbutton").show();
                    $("#collapsebutton").hide();

                });


            });


        </script>

    @endpush
@endsection
