@extends('layouts.app')
@section('title', 'Libraries')
@section('content')
    <div class="container">

        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif

            <div class="card">

                <div class="card-body">


                    <?php $users = Auth::user(); if ($users->hasRole('admin') || $users->hasRole('Admin') || $users->hasRole('SuperAdmin')) { ?>
                    <div class="row enable-btn"><input type="checkbox" id="drag_drop_enable" class="dnd"> Enable Drag &
                        Drop
                    </div>
                    <?php } ?>
                    @if($users->hasRole('Dealer'))
                        <div class="filter-buttons">
                            <div class="list-view-button"><a href="{{ route('library.view') }}"><i class="fa fa-bars"
                                                                                                   aria-hidden="true"></i>
                                    List view</a></div>
                            <div class="grid-view-button"><a href="{{ route('library.treegridview') }}"><i
                                            class="fa fa-th-large" aria-hidden="true"></i> Grid view</a></div>
                        </div>


                    @endif

                    <!-- Sorting Buttons -->
                    <div class="d-flex justify-content-center mb-3">

                        <button id="asc-sort" class="btn btn-outline-primary mx-2">
                            <i class="fas fa-sort-alpha-up-alt"></i> Sort Ascending
                        </button>

                        <button id="desc-sort" class="btn btn-outline-danger mx-2">
                            <i class="fas fa-sort-alpha-down-alt"></i> Sort Descending
                        </button>

                        @can('admin-dashboard')
                            <button id="ai-assist-search" class="btn mx-2 ai-btn">
                                <i class="fas fa-robot"></i> AI Assist Search
                            </button>
                        @endcan

                    </div>

                    <div id="collapsebutton"
                         class="nodisp expandcollapse btn btn-small btn-success no-print enable-btn black-btn"
                         style="margin: 10px 0px;"><i class="fas fa-minus"></i> Collapse All
                    </div>
                    <div id="expandbutton" class="disp expandcollapse btn btn-small btn-success no-print green-btn"
                         style="margin: 10px 0px;"><i class="fas fa-plus"></i> Expand All
                    </div>


                    <div>
                        <input type="text" id="search-input" class="search-input" placeholder="Search.."/>
                        <br/>


                        <!--tree view-->
                        <div id="tree"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="show-image-modal" tabindex="-1" role="dialog" aria-labelledby="show-image-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="show-image-modal-label">Attachments</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="card text-white bg-dark mb-0">
                    <div class="card-body">


                        <div id="attachment"></div>


                    </div>
                </div>


                <div class="modal-footer">
                    <a href="/tree/download/" id="download_attachment">
                        <button type="button" class="btn green-btn" id="image-submit">Download All</button>
                    </a>
                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="create_folder" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Folder name:</h4>
                    <button type="button" class="close" data-dismiss="modal" id="clear-dropzone"
                            aria-label="Close"><span
                                aia-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <input id="folder_name" type="text" class="form-control" required>
                </div>
                <input type="hidden" name="parent_folder" class="form-control" id="parent_folder"
                       required>
                <input type="hidden" name="node_id" class="form-control" id="node_id"
                       required>
                <div class="modal-footer">
                    <button type="button" class="btn w-100 red-btn"
                            data-dismiss="modal">Close
                    </button>
                    <button id="folder_create" type="button" class="btn w-100 green-btn">Confirm</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">

            <link
                    href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                    rel="stylesheet">

            <script
                    src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>
            <script type="text/javascript">

                Dropzone.options.dropzone =
                    {
                        maxFiles: {{@$file_no}},
                        maxFilesize: {{@$file_limit}},
                        //  acceptedFiles: ".mov,image/jpeg,image/pjpeg,image/png,image/gif,application/pdf,text/plain,text/csv,video/*,video/mov,video/mpeg,application/docx,application/msword,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,.pv1,.pv2",
                        acceptedFiles: "{{@$extns}}",
                        addRemoveLinks: true,
                        timeout: 50000,
                        init: function () {


                        },
                        removedfile: function (file) {

                        },

                        success: function (file, response) {


                            if (response.success == "1") {
                                //  console.log(response);
                                var ext = response.file_name.split('.').pop();
                                var ty = "";
                                if (ext) {


                                    if (ext == "pdf") {
                                        ty = "fa fa-file-pdf filepdf";
                                        color = "red";
                                        format = "file";
                                    }
                                    if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "JPG" || ext == "tif" || ext == "pv1" || ext == "gz" || ext == "gciBin" || ext == "zip" || ext == "pv2") {

                                        ty = "fa fa-file-image";
                                        format = "file";
                                    }
                                    if (ext == "mp4" || ext == "mov") {
                                        ty = "fas fa-file-video";
                                        format = "file";
                                    }
                                    if (ext == "xls" || ext == "xlsx") {
                                        ty = "fa fa-file-excel filexls";
                                        format = "file";
                                    }
                                    if (ext == "doc" || ext == "docx") {
                                        ty = "fa fa-file filedoc";
                                        format = "file";
                                    }
                                    if (ext == "pptx") {
                                        ty = "fa fa-file-powerpoint fileppt";
                                        format = "file";
                                    }

                                }
                                var num = Math.floor(Math.random() * 290000) + 10000;
                                var newNode = {
                                    id: "ajson" + num,
                                    parent: response.parent_id,
                                    text: response.file_name,
                                    fullfilename: response.fullfilename,
                                    type: format,
                                    icon: ty,
                                    last_modified: response.last_modified,
                                    size_file: formatBytes(file.size, 2),
                                    "state": {"opened": true},
                                };
                                //  console.log(newNode);
                                $('#tree').jstree("create_node", response.parent_id, newNode, 'last', false, false);

                                //    $('#tree').jstree(true).refresh(false, true);
                                //     $('#tree').jstree("open_all");
                                // $('#tree').jstree(true).refresh_node("#ajson13");
                                //  $('.dz-preview').remove()
                            }
                        },
                        error: function (file, response) {
                            if ($.type(response) === "string")
                                var message = response; //dropzone sends it's own error messages in string
                            else
                                var message = response.message;
                            file.previewElement.classList.add("dz-error");
                            _ref = file.previewElement.querySelectorAll("[data-dz-errormessage]");
                            _results = [];
                            for (_i = 0, _len = _ref.length; _i < _len; _i++) {
                                node = _ref[_i];
                                _results.push(node.textContent = message);
                            }
                            return _results;
                        }

                    };
            </script>
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Upload File(s)</h4>
                    <button type="button" class="close" data-dismiss="modal" id="clear-dropzone"
                            aria-label="Close"><span
                                aia-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">

                    <form action="{{ route('library.UploadFiles') }}" method="post"
                          enctype="multipart/form-data" id="dropzone" class="dropzone">
                        @csrf
                        <div>
                            <h3>Upload Multiple Images and Videos By Click On Box</h3>
                        </div>
                        <input type='hidden' name='working_dir' id='working_dir'>
                        <input type='hidden' name='n_id' id='n_id'>
                        <input type='hidden' name='_token' value='{{csrf_token()}}'>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary w-100 red-btn" id="clear-dropzone"
                            data-dismiss="modal">Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    {{--<div id="overlay">
        <div class="cv-spinner">
            <span class="spinner"></span>
        </div>
    </div>--}}

    <style type="text/css">


        .ai-btn {
            background: linear-gradient(135deg,#4f46e5,#06b6d4);
            color: white;
            border: none;
            font-weight: 600;
            padding: 8px 18px;
            border-radius: 25px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .ai-btn i{
            margin-right:6px;
        }

        .ai-btn:hover{
            background: linear-gradient(135deg,#4338ca,#0891b2);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.25);
        }

        .btn-outline-primary:hover {
            color: #fff;
            background-color: #1a4d80 !important;
            border-color: #1a4d80 !important;
        }
        .btn-outline-danger:hover {
            color: #fff;
            background-color: #a44646 !important;
            border-color: #a44646 !important;
        }
        /* Add a nice hover effect */
        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }


        .filter-buttons {
            display: flex;
            margin-bottom: 20px;
        }

        .list-view-button,
        .grid-view-button {
            color: white;
            border: 1px solid white;
            padding: 5px;
            font-size: 14px;
            cursor: pointer;
            border-radius: 3px;
        }

        .list-view-button:hover,
        .grid-view-button:hover {
            background: white;
            color: #0e2439;
        }

        .list-view-button {
            margin-right: 10px;
        }

        #overlay {
            position: fixed;
            top: 0;
            z-index: 999;
            width: 100%;
            height: 100%;
            display: none;
            background: black;
        }

        .cv-spinner {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .spinner {
            width: 80px;
            height: 80px;
            border: 4px #ddd solid;
            border-top: 4px #2e93e6 solid;
            border-radius: 50%;
            animation: sp-anime 0.8s infinite linear;
        }

        @keyframes sp-anime {
            100% {
                transform: rotate(360deg);
            }
        }

        .is-hide {
            display: none;
        }

        .filepdf {
            color: red;
        }

        .filexls {
            color: green;
        }

        .filedoc {
            color: blue;
        }

        .fileppt {
            color: blue;
        }

        #uploadForm > .dz-default.dz-message {
            border: 2px dashed #ccc;
            border-radius: 5px;
            color: #aaa;
            margin: 0;
            padding: 3rem 0;
        }

        .jstree-default .jstree-anchor {
            line-height: 36px;
            height: 36px;
            border-bottom: 1px dashed #ccc !important;
            width: 100%;
        }

        .jstree-default .jstree-anchor:hover {
            background: #ececec;
        }

        .bg-dark {
            background-color: #fff !important;
            padding: 10px 20px;
        }


        @media only screen and (max-width: 450px) {

            .jstree-default .jstree-anchor {
                line-height: 36px;
                height: 36px;
                border-bottom: 1px dashed #ccc;
                width: 100%;
                font-size: 14px !important;
            }
        }

        #drag_drop_enable {
            background: #0073bb !important;
            color: #fff;
            padding: .375rem .75rem;
            font-size: 1rem;
            border: none;
            border-radius: .35rem;
            display: flex;
            float: right;
            margin: 0px;
        }

        #search-input {
            float: right;
            border: 2px solid #1a4d80 !important;
            padding: 5px;
            box-shadow: 3px 3px 5px #ccc;
        }

        #attachment img {
            width: 250px;
            height: auto;
            float: left;
        }

        .row.enable-btn {
            float: right;
            margin: 0 5px;
        }

        #attachment a:hover {
            text-decoration: none !important;
        }

        #attachment span {
            margin-top: 0 !important;
            display: inline;
            vertical-align: middle !important;
            line-height: 1.2em;
            position: relative;
            top: 7px !important;
        }

        #attachment a {
            display: inline-block;

        }

        .jstree-container-ul.jstree-children a span {
            float: right;
            margin: 0 20px;
            width: 200px;
        }

        .row.enable-btn {
            float: right;
            margin: 8px 5px;
        }

        #drag_drop_enable {
            background: #0073bb !important;
            color: #fff;
            padding: .375rem .75rem;
            font-size: 1rem;
            border: none;
            border-radius: .35rem;
            display: flex;
            float: right;
            margin: 0px 5px;
        }

        #search-input {
            float: right;
            border: 2px solid #1a4d80 !important;
            padding: 5px;
            box-shadow: 3px 3px 5px #ccc;
            position: relative;
            top: -20px !important;
        }

        @media only screen and (max-width: 450px) {
            #attachment img {
                width: 250px;
                height: auto;
                float: inherit;
            }

            .row.enable-btn {
                float: inherit !important;
                margin: 0 !important;
            }

            #search-input {
                float: inherit !important;
                border: 2px solid #1a4d80 !important;
                padding: 5px;
                box-shadow: 3px 3px 5px #ccc;
                position: inherit !important;
                top: 0px !important;
                margin: 10px 0 !important;
            }

            #tree {
                overflow-x: scroll !important;
                width: 100% !important;
            }

            #last_modified {
                display: none;
            }

            #file_size {
                display: none !important;
            }

            .jstree-container-ul.jstree-children a span {
                margin-left: 100px;
                width: auto !important;
                text-align: right;
                float: inherit !important;
            }

            #attachment {
                margin: 0 auto !important;
                text-align: center !important;
            }

            #attachment span {
                padding-top: 0 !important;
                display: block;
                text-align: center;
                margin: 10px 0;
            / border-bottom: 1 px dashed #000;
            / padding-bottom: 10 px !important;
                top: 0 !important;
            }
        }

        #collapsebutton {
            /*background: #1a4d80;*/
            /*border: #1a4d80 1px solid;*/
        }

        @media only screen and (max-width: 1334px) {

            #tree {
                overflow-x: scroll !important;
                width: 100% !important;
            }

            .jstree-default > .jstree-container-ul > .jstree-node {
                min-width: 1800px !important;
                margin: 0 !important;
                padding: 0 !important;

            }
        }

        /* Completely hide jstree's default loading throbber */
        .jstree-default .jstree-loading {
            background-image: none !important;
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.2.1/themes/default/style.min.css"/>


    @push('scripts')

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.2.1/jstree.min.js"></script>
        <!--        <script src="{{ \Illuminate\Support\Facades\URL::asset('js/treeviewscript.js') }}"></script>-->

        <!--        <link
                    href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                    rel="stylesheet">

                <script
                    src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>-->
        <script type="text/javascript">

            function moveNode(data) {
                //   console.log(data.node.original.fullfilename);
                //     console.log(data);


                var filenametomove = data.node.original.fullfilename;
                var old_parent = $('#tree').jstree(true).get_node(data.old_parent).original.fullfilename;
                var new_parent = $('#tree').jstree(true).get_node(data.parent).original.fullfilename;

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "MoveFiles",
                    type: "POST",
                    data: {
                        filenametomove: filenametomove,
                        old_parent: old_parent,
                        new_parent: new_parent,
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        //  console.log(res);
                    }
                });
                // console.log($('#tree').jstree(true).get_node(data.old_parent));
                //  console.log($('#tree').jstree(true).get_node(data.parent));


                /*  var parentId = data.parent == "#" ? null : data.parent;

                  var sfNode = new SObjectModel.sfNode({
                      Id: data.node.id,
                      Parent: parentId
                  });

                  sfNode.update(function (err) {
                      if (err) {
                          displayErr(err);
                      } else {
                          displayMsg(
                              "Moved " + data.node.text +
                              " from /" + getPath(data.old_parent) +
                              " to /" + getPath(data.parent)
                          );
                      }
                  });*/
            }


            function deleteNode(node) {

                var filenametodel = node.original.fullfilename;


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "DeleteFiles",
                    type: "POST",
                    data: {
                        filenametodel: filenametodel,
                        node: node,
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        //   console.log(res);
                        $('#' + res).remove();
                    }
                });
            }

            function GetFiles(node) {

                var filenametoshow = node.original.fullfilename;


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "GetFiles",
                    type: "POST",
                    data: {
                        filenametoshow: filenametoshow,
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        var options = {
                            'backdrop': 'static'
                        };
                        var encodedString = window.btoa(filenametoshow);
                        console.log(encodedString);
                        $("#download_attachment").attr("href", "/treefile/download/" + encodedString);
                        $('#attachment').html(res);
                        $('#show-image-modal').modal(options)
                    }
                });
            }

            function ShowFiles(node) {

                var filenametoshow = node.original.fullfilename;


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "ShowFiles",
                    type: "POST",
                    data: {
                        filenametoshow: filenametoshow,
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        // console.log(res);
                        window.open(res, '_blank');
                    }
                });
            }

            function createFolder(node) {

                // console.log(node);

                var parentfolder = node.original.fullfilename;
                var options = {
                    'backdrop': 'static'
                };

                $("#parent_folder").val(parentfolder);
                $("#node_id").val(node.id);
                $('#create_folder').modal(options);


                /*

                                $.ajaxSetup({
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    }
                                });
                                $.ajax({
                                    url: "CreateFolders",
                                    type: "POST",
                                    data: {
                                        parentfolder: parentfolder,
                                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        var options = {
                            'backdrop': 'static'
                        };
                        // $("#download_attachment").attr("href", "/partfile/download/" + parts_id);
                        $('#attachment').html(res);
                        $('#show-image-modal').modal(options)
                    }
                });
                var newNode = {
                    id: "new1",
                    text: "Test",
                    type:"folder",
                };
                var tree = $("#tree").jstree(true);
                var id = tree.create_node(node, newNode, "last", null, true);
                if (tree.is_closed(node)) {
                    tree.open_node(node, function() {
                        tree.deselect_all(true);
                        tree.edit(id);
                    });
                }


                tree.refresh_node(node.id)*/

            }

            function UploadFiles(node) {

                var workingdirectory = node.original.fullfilename;

                var options = {
                    'backdrop': 'static'
                };

                $("#working_dir").val(workingdirectory);
                $("#n_id").val(node.id);
                $('#uploadModal').modal(options)
                $('.dz-preview').remove();

            }
            function ExpandOnlyThisBranch(nodeId) {
                var tree = $('#tree').jstree(true);

                // Step 1: Collapse all nodes
                tree.close_all();

                // Step 2: Expand the clicked node and all of its descendants
                function openRecursive(id) {
                    tree.open_node(id, function (openedNode) {
                        var children = tree.get_node(id).children;
                        if (children.length > 0) {
                            children.forEach(function (childId) {
                                openRecursive(childId);
                            });
                        }
                    });
                }

                openRecursive(nodeId);

                // Step 3: Optionally select and scroll into view
                tree.deselect_all();
                tree.select_node(nodeId);
                tree.get_node(nodeId, true)[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            function CopyURlDealer(node) {
                try {
                    // full path from jstree:  libraries/shares/Tige/.../file.pv1
                    let fullPath = node.original.fullfilename || '';
                    if (!fullPath) return alert("No path found");

                    // remove ONLY "libraries/shares/"
                    fullPath = fullPath.replace(/^libraries\/shares\//, "");

                    // check if file or folder
                    const isFile = /\.[a-z0-9]+$/i.test(fullPath);

                    // --- BUILD CORRECT HASH ---
                    // UI uses:  #files/<path>
                    let finalHash = "files/" + fullPath;

                    // encode each folder but keep slashes
                    finalHash = finalHash
                        .split("/")
                        .map(s => encodeURIComponent(s))
                        .join("/");

                    // final URL
                    const finalUrl = window.location.origin + "/library/treegrid/tree#" + finalHash;

                    // copy to clipboard
                    navigator.clipboard.writeText(finalUrl)
                        .catch(() => {
                            const temp = document.createElement("textarea");
                            temp.value = finalUrl;
                            document.body.appendChild(temp);
                            temp.select();
                            document.execCommand("copy");
                            document.body.removeChild(temp);
                        });

                } catch (e) {
                    console.error(e);
                }
            }




            $(document).ready(function () {

                $('#ai-assist-search').click(function(){
                    window.location.href = "/chat";
                });


                $("#collapsebutton").hide();

                $("#expandbutton").click(function () {

                    $.ajax({
                        beforeSend: function () {
                            //  $("#overlay").fadeIn();
                        },
                        complete: function () {
                            //  $("#overlay").fadeOut();
                        },
                        success: function (response) {


                            var m = $('#tree').jstree(true)._model.data, i;
                            for(i in m) {
                                if(m.hasOwnProperty(i) && i !== '#') {
                                    m[i].state.opened = true;
                                }
                            }
                            $('#tree').jstree(true).redraw(true);
                            /*$("#tree").jstree("open_all");

                            $('#tree').bind('loaded.jstree', function(event,data) {
                                var tree = $(this).jstree(true);
                                var node = data.instance._model.data;

                                $.each(node, function (index, value) {
                                    var level = value.parents.length;
                                    if (level >= 3) {
                                        //console.log(level);
                                        $('#tree').jstree().close_node({"id": value.id});
                                    }
                                });

                            });*/
                            $("#expandbutton").hide();
                            $("#collapsebutton").show();
                        }
                    });

                });

                $("#collapsebutton").click(function () {


                    $.ajax({
                        beforeSend: function () {
                            // $("#overlay").fadeIn();
                        },
                        complete: function () {
                            //   $("#overlay").fadeOut();
                        },
                        success: function (response) {

                            /* $('#tree li').each(function () {
                                 var node = $("#tree").jstree().get_node(this.id);
                                 var level = node.parents.length;

                                 if (level >= 3) {
                                     //   console.log(level);
                                     $('#tree').jstree().close_node({"id": node.id});
                                 }
                             });*/
                            $("#tree").jstree("close_all");
                            $("#expandbutton").show();
                            $("#collapsebutton").hide();
                        }
                    });

                });

                // $(".search-input").keyup(function () {

                $(".search-input").keypress(function (event) {
                    var keycode = (event.keyCode ? event.keyCode : event.which);
                    if (keycode == '13') {
                        //   alert('You pressed a "enter" key in textbox');

                        //  event.stopPropagation();

                        var searchString = $(this).val();

                        var sear = searchString.length;

                        if (sear >= 3) {

                            //  $("#overlay").fadeIn();
                            $.ajax({
                                url: "{{url('Tree/Search')}}",
                                type: "POST",
                                data: {
                                    searchString: searchString,
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                beforeSend: function () {
                                    //    $("#overlay").fadeIn();
                                },
                                complete: function () {
                                    // $("#overlay").fadeOut();
                                },
                                success: function (response) {

                                    console.log(response);
                                    //create file array
                                    var files = Array();

                                    //console.log(files);
                                    //fetch each paths from json
                                    $.each((response), function (i, p) {
                                        //console.log(p);
                                        files.push({
                                            webkitRelativePath: p.location,
                                            lastmodified: p.last_modified,
                                            size: p.file_size
                                        });
                                    });

                                    //console.log(files);
                                    var idcount = 0;
                                    var newtreeJSON = [];
                                    var idmap = {};

                                    //fetching paths by seperating '/'
                                    //more documentation - https://www.jstree.com/
                                    function add(dirs, last_modified, size_file, fullfilename) {

                                        // console.log(last_modified);
                                        if (!dirs.length) return "#";
                                        var name = dirs.join("/");
                                        if (name in idmap) return idmap[name];
                                        var dir = dirs.pop();
                                        var parent = add(dirs);
                                        var id = "ajson" + ++idcount;

                                        var ext = name.split('.').pop();
                                        var ty = "";

                                        var color = "";
                                        var format = "";
                                        // console.log(ext);
                                        if (ext) {

                                            if (ext == "pdf") {
                                                ty = "fa fa-file-pdf filepdf";
                                                color = "red";
                                                format = "file";
                                            }
                                            if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "JPG" || ext == "tif" || ext == "pv1" || ext == "gz" || ext == "gciBin" || ext == "zip" || ext == "pv2") {

                                                ty = "fa fa-file-image";
                                                format = "file";
                                            }
                                            if (ext == "mp4" || ext == "mov") {
                                                ty = "fas fa-file-video";
                                                format = "file";
                                            }
                                            if (ext == "xls" || ext == "xlsx") {
                                                ty = "fa fa-file-excel filexls";
                                                format = "file";
                                            }
                                            if (ext == "doc" || ext == "docx") {
                                                ty = "fa fa-file filedoc";
                                                format = "file";
                                            }
                                            if (ext == "pptx") {
                                                ty = "fa fa-file-powerpoint fileppt";
                                                format = "file";
                                            }
                                        } else {

                                            ty = "folder";
                                            format = "file";
                                        }

                                        if (last_modified != undefined && last_modified != "" && size_file != "0") {
                                            var treetext = dir + "   <span id='file_size'>" + formatBytes(size_file, 2) + "</span><span id='last_modified'>" + last_modified + "</span>";
                                        } else {
                                            var treetext = dir;
                                        }
                                        newtreeJSON.push({
                                            id: id,
                                            parent: parent,
                                            text: treetext,
                                            type: format,
                                            fullfilename: fullfilename,
                                            icon: ty,
                                            last_modified: last_modified,
                                            size_file: size_file,
                                            "state": {"opened": true},
                                        });
                                        return idmap[name] = id;
                                    }

                                    for (var i = 0; i < files.length; ++i) {
                                        var name = files[i].webkitRelativePath;
                                        var last_modified = files[i].lastmodified;
                                        var size_file = files[i].size;

                                        add(name.split("/").slice(2), last_modified, size_file, name); // ← pass original path
                                    }

                                    $('#tree').jstree(true).settings.core.data = newtreeJSON;
                                    $('#tree').jstree(true).refresh();

                                }
                            });
                            // $('#tree').jstree('search', searchString);
                            // $("#overlay").fadeOut();
                        } else {
                            $('#tree').jstree('destroy');

                            Loadalldata(false);


                        }
                    }
                });


                $('#folder_create').on('click', function () {

                    var folder_name = $("#folder_name").val();
                    // var node = $("#node").val();
                    var parent_folder = $("#parent_folder").val();
                    var folder_id = $("#node_id").val();
                    var parent = '#' + folder_id;
                    var fullfilename = parent_folder + "/" + folder_name;
                    //  console.log(folder_id);

                    if (folder_name == "") {
                        alert('Please enter folder name');
                        return false;
                    } else {

                        var parentfolder = $("#parent_folder").val();
                        // console.log(parentfolder);

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });
                        $.ajax({
                            url: "CreateFolders",
                            type: "POST",
                            data: {
                                parentfolder: parentfolder,
                                folder_name: folder_name,
                                _token: '{{csrf_token()}}',

                            },
                            success: function (res) {

                                if (res == "1") {

                                    var num = Math.floor(Math.random() * 90000) + 10000;
                                    var newNode = {
                                        id: "ajson" + num,
                                        parent: parent,
                                        text: folder_name,
                                        fullfilename: fullfilename,
                                        type: "folder",
                                        "state": {"opened": true},
                                    };
                                    $('#tree').jstree("create_node", parent, newNode, 'last', false, false);
                                    $("#folder_name").val('');
                                    $("#parent_folder").val('');
                                    $("#node_id").val('');
                                    $('#create_folder').modal('hide');

                                    /*var tree = $("#tree").jstree(true);
                                    var id = tree.create_node(node, newNode, "last", null, true);
                                    if (tree.is_closed(node)) {
                                        tree.open_node(node, function() {
                                            tree.deselect_all(true);
                                            tree.edit(id);
                                        });
                                    }
                                    tree.refresh_node(node.id)*/
                                }
                            }
                        });
                    }
                });
                $("input[type='checkbox'].dnd").change(function () {

                    $('#tree').jstree('destroy');
                    var ischecked = $(this).is(':checked');
                    if (!ischecked) {
                        Loadalldata(false);
                    } else {
                        Loadalldata(true);

                        $("#tree").on("move_node.jstree", function (event, data) {
                            var myContent = data.node.original.text;
                            var deletetext = myContent.replace(/(<([^>]+)>)/ig, "");
                            if (confirm("Are You Sure You want to move  " + deletetext + "?")) {

                                moveNode(data);
                            } else {
                                return false;
                            }
                            // moveNode(data);
                        });

                    }
                });

                /*  $('#drag_drop_enable').on('click', function () {



                      return false;
                      var is_dragging_allowed = true;

                      $('#tree').jstree('destroy');


                      Loadalldata(true);
                  });*/

                $("#tree").on("move_node.jstree", function (event, data) {

                    if (confirm("Are You Sure You want to move  " + data.node.original.text + "?")) {

                        moveNode(data);
                    }
                    // moveNode(data);
                });

                var oTree = $('#tree');
                oTree.on("select_node.jstree", function (e, data) {
                    //Open file here using data.node

                    console.log(data.node.original.fullfilename);
                })

                $("#tree").on("show_contextmenu.jstree", function (e, data) {

                    if (data.node.original.text === "ATX") {
                        $('.vakata-context').remove();
                    }

                })
                $('#tree').bind("dblclick.jstree", function (event) {
                    var tree = $(this).jstree();
                    var node = tree.get_node(event.target);

                    if (node.original.type == "file") {
                        ShowFiles(node);
                    }
                    //  console.log(node);
                });

                $('#tree').bind('loaded.jstree', function(event,data) {
                    var tree = $(this).jstree(true);
                    var node = data.instance._model.data;

                    $.each(node, function (index, value) {
                        var level = value.parents.length;
                        if (level == 3) {
                            //   console.log(level);
                            $('#tree').jstree().close_node({"id": value.id});
                        }
                    });

                });



            });


            //ajax call to controller

            Loadalldata(false);

            function showSpinner() {
                const $overlay = $('#loading-overlay');
                if ($overlay.length) {
                    $overlay.css('display', 'flex'); // Make sure it's visible immediately
                }
            }

            function hideSpinner() {
                setTimeout(function () {
                    $('#loading-overlay').fadeOut();
                }, 500);
            }
            var shouldSortAscending = true; // set default sort to ascending
            var shouldSortDescending = false;
            function Loadalldata(dragstatus) {

                showSpinner();

                setTimeout(function () {
                    $.ajax({

                        url: 'getFilePaths',
                        type: 'get',
                        data: {"getFilePaths": ''},
                        dataType: 'json',
                        // async: false, // Forces browser to complete loader display first
                        beforeSend: function () {
                            //  $("#overlay").fadeIn();

                            if ($.jstree.reference("#tree")) {
                                $("#tree").jstree("destroy").empty(); // Force destroy jstree
                            }
                        },
                        complete: function () {
                            // $("#overlay").fadeOut();
                            console.log('complete');
                            // hideSpinner();
                        },
                        success: function (response) {
                            showSpinner();
                            //create file array
                            var files = Array();

                            console.log(files);
                            //fetch each paths from json
                            $.each((response), function (i, p) {
                                //console.log(p);
                                files.push({
                                    webkitRelativePath: p.location,
                                    lastmodified: p.last_modified,
                                    size: p.file_size
                                });
                            });

                            //console.log(files);
                            var idcount = 0;
                            var treeJSON = [];
                            var idmap = {};

                            //fetching paths by seperating '/'
                            //more documentation - https://www.jstree.com/
                            //  function add(dirs, last_modified, size_file) {
                            function add(dirs, last_modified, size_file, fullfilename) {
                                // console.log(last_modified);
                                if (!dirs.length) return "#";
                                var name = dirs.join("/");
                                if (name in idmap) return idmap[name];
                                var dir = dirs.pop();
                                var parent = add(dirs);
                                var id = "ajson" + ++idcount;

                                var ext = name.split('.').pop();
                                var ty = "";

                                var color = "";
                                var format = "";
                                // console.log(ext);
                                if (ext) {

                                    if (ext == "pdf") {
                                        ty = "fa fa-file-pdf filepdf";
                                        color = "red";
                                        format = "file";
                                    }
                                    if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "JPG" || ext == "tif" || ext == "pv1" || ext == "gz" || ext == "gciBin" || ext == "zip" || ext == "pv2") {

                                        ty = "fa fa-file-image";
                                        format = "file";
                                    }
                                    if (ext == "mp4" || ext == "mov") {
                                        ty = "fas fa-file-video";
                                        format = "file";
                                    }
                                    if (ext == "xls" || ext == "xlsx") {
                                        ty = "fa fa-file-excel filexls";
                                        format = "file";
                                    }
                                    if (ext == "doc" || ext == "docx") {
                                        ty = "fa fa-file filedoc";
                                        format = "file";
                                    }
                                    if (ext == "pptx") {
                                        ty = "fa fa-file-powerpoint fileppt";
                                        format = "file";
                                    }
                                } else {

                                    ty = "folder";
                                    format = "file";
                                }

                                if (last_modified != undefined && last_modified != "" && size_file != "0") {
                                    var treetext = dir + "   <span id='file_size'>" + formatBytes(size_file, 2) + "</span><span id='last_modified'>" + convertUTCToUserTimezone(last_modified) + "</span>";
                                } else {
                                    //var treetext = dir;
                                    if (dir == 'Supra') {
                                        var treetext = '<img src="{{ url('img/supra.png')}}" style="height: inherit">';
                                    } else if (dir == 'Moomba') {
                                        var treetext = '<image src="{{ url('img/moomba.png')}}" style="height: inherit">';
                                    } else if (dir == 'Tige') {
                                        var treetext = '<image src="{{ url('img/tige.png')}}" style="height: inherit">';
                                    } else if (dir == 'ATX') {
                                        var treetext = '<image src="{{ url('img/atx.png')}}" style="height: inherit">';
                                    } else if (dir == 'Indmar') {
                                        var treetext = '<image src="{{ url('img/indmar.png')}}" style="height: inherit">';
                                    } else if (dir == 'Barletta') {
                                        var treetext = '<image src="{{ url('img/barletta.png')}}" style="height: inherit">';
                                    } else if (dir == 'Boatmate') {
                                        var treetext = '<image src="{{ url('img/boatmate.png')}}" style="height: inherit">';
                                    } else if (dir == 'PCM') {
                                        var treetext = '<image src="{{ url('img/PCM.png')}}" style="height: inherit">';
                                    } else {
                                        var treetext = dir;
                                    }
                                }

                                treeJSON.push({
                                    id: id,
                                    parent: parent,
                                    text: treetext,
                                    type: format,
                                    sortname: dir.toLowerCase(), // ← plain name used for sorting
                                    //fullfilename: name,
                                    fullfilename: fullfilename,
                                    icon: ty,
                                    last_modified: last_modified,
                                    size_file: size_file,
                                    "state": {"opened": false},
                                });
                                return idmap[name] = id;
                            }

                            for (var i = 0; i < files.length; ++i) {

                                var name = files[i].webkitRelativePath; // full path
                                var last_modified = files[i].lastmodified;
                                var size_file = files[i].size;

// Display path from 3rd level, but keep full path in `fullfilename`
                                add(name.split("/").slice(2), last_modified, size_file, name); // ← pass original path

                                //add(name.split("/"), last_modified, size_file);
                                // add(name.split("/").slice(2), last_modified, size_file);
                            }


                            // Sorting the treeJSON array based on the user's sort direction
                            if (shouldSortAscending) {
                                treeJSON.sort(function (a, b) {
                                    return a.sortname.localeCompare(b.sortname); // Ascending
                                });
                            } else if (shouldSortDescending) {
                                treeJSON.sort(function (a, b) {
                                    return b.sortname.localeCompare(a.sortname); // Descending
                                });
                            }
                            /* treeJSON.sort(function(a, b) {
                                 return a.sortname.localeCompare(b.sortname);
                             });*/
                            // console.log(treeJSON);
                            $('#tree')
                                .jstree({
                                    'core': {
                                        'check_callback': true,
                                        'data': treeJSON,
                                        expand_selected_onload : false,
                                    },
                                    'types': {

                                        "folder": {
                                            "icon": "jstree-icon jstree-folder"
                                        },
                                        "pdf": {
                                            "icon": "glyphicon glyphicon-leaf"
                                        },
                                        "file": {
                                            // I want this type to have no children (so only leaf nodes)
                                            // In my case - those are files
                                            "valid_children": "none",
                                            // If we specify an icon for the default type it WILL OVERRIDE the theme icons

                                        },
                                    },
                                    "plugins": ['themes', 'html_data', 'crrm', 'dnd', 'contextmenu', "types", "ui", "massload", "unique", "search"],
                                    "search": {
                                        "case_sensitive": true,
                                        "show_only_matches": true,
                                        /* "ajax" : {
                                             "url" : "Tree/Search",
                                             // You get the search string as a parameter
                                             "data" : function (str) {
                                                 return {
                                                     "operation" : "search",
                                                     "q" : str
                                                 };
                                             }
                                         }*/
                                    },
                                    "themes": {"stripes": true},
                                    state: {"opened": false},
                                    dnd: {
                                        is_draggable: dragstatus
                                    },
                                    /*  'dnd' : {
                                          'drop_finish' : function () {
                                              alert("DROP");
                                          },
                                          'drag_check' : function (data) {
                                              if(data.r.attr("id") == "phtml_1") {
                                                  return false;
                                              }
                                              return {
                                                  after : false,
                                                  before : false,
                                                  inside : true
                                              };

                                              alert("hhh jjj kk ");
                                          },
                                          'drag_finish' : function () {
                                              alert("DRAG OK");
                                          }
                                      },*/
                                    contextmenu: {
                                        'items': customMenu
                                    },
                                }).bind("open_node.jstree", function (event, data) {
                                var obj =  data.instance.get_node(data.node, true);
                                /* if(obj) {
                                     obj.siblings('.jstree-open').each(function () { data.instance.close_node(this, 0); });
                                 }*/
                            }).on("ready.jstree", function () {
                                hideSpinner(); // 100% when fully loaded

                            }).on("refresh.jstree", function () {
                                hideSpinner(); // Hide loader after refresh
                            }).on("open_node.jstree", function () {
                                hideSpinner(); // Hide loader when opening nodes
                            });
                            /*   var tree = $('#tree').jstree(true);

                               tree.refresh();*/

                        }
                    });
                }, 100); // Let the UI update before the AJAX starts
            }



            function formatBytes(bytes, decimals = 2) {
                if (!+bytes) return '0 Bytes'

                const k = 1024
                const dm = decimals < 0 ? 0 : decimals
                const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB']

                const i = Math.floor(Math.log(bytes) / Math.log(k))

                return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`
            }


            function customMenu(node) {

                var level = node.parents.length;
                console.log(level);
                if (level >= 1) {
                    var items = {
                        "Create": {
                            "label": "Create New Folder",
                            action: function () {
                                var level = node.parents.length;
                                if (level >= 1) {
                                    createFolder(node);
                                }
                            },
                            separator_before: true
                        },
                        "view": {
                            label: "View Files",
                            action: function (obj) {
                                $(this).addClass('show-image-trigger-clicked');
                                // console.log(node.original.fullfilename);

                                var level = node.parents.length;

                                if (node.original.type === 'file') {

                                    GetFiles(node);
                                } else {
                                    if (level >= 1) {
                                        GetFiles(node);
                                    }
                                }
                                /* var options = {
                                     'backdrop': 'static',
                                     'node_id':node.id
                                 };
                                // window.open("/" + node.id);
                                 $('#show-image-modal').modal(options);*/
                            },
                            separator_before: true
                        },
                        /*"rename" : {
                            label: "Rename",
                            action: function(obj) {
                                $j("#jstree").jstree(true).edit(node)
                            }
                        },*/
                        "Upload": {
                            label: "Upload Files",
                            action: function () {

                                if (level >= 1) {
                                    UploadFiles(node);
                                }
                            },
                            separator_before: true
                        },
                        "delete": {
                            label: "Delete",
                            action: function () {
                                var myContent = node.text;
                                var deletetext = myContent.replace(/(<([^>]+)>)/ig, "");


                                if (level > 1) {
                                    if (confirm("Really delete " + deletetext + "?")) {
                                        deleteNode(node);
                                    }
                                }
                            },
                            separator_before: true
                        },
                        "expand": {
                            label: "Expand All",
                            action: function (obj) {

                                ExpandOnlyThisBranch(node.id); // Use node.id here
                                /* var options = {
                                     'backdrop': 'static',
                                     'node_id':node.id
                                 };
                                // window.open("/" + node.id);
                                 $('#show-image-modal').modal(options);*/
                            },
                            separator_before: true
                        },
                        "CopyurlDealer": {
                            "label": "Copy URL for Dealer",
                            action: function () {
                                var level = node.parents.length;
                                if (level >= 1) {
                                    CopyURlDealer(node);
                                }
                            },
                            separator_before: true
                        },
                    }

                    if (node.original.type === 'file') {
                        <?php $users = Auth::user();

                        if ($users->hasRole('admin') || $users->hasRole('Admin') || $users->hasRole('SuperAdmin')) { ?>



                        if (level === 1) {
                            delete items.delete;
                            delete items.view;

                        }
                        delete items.Create;
                        delete items.Upload;


                        <?php }else{
                            ?>
                            delete items.Create;
                        delete items.Upload;
                        delete items.delete;
                        <?php } ?>
                    } else {

                        <?php if ($users->hasRole('admin') || $users->hasRole('Admin') || $users->hasRole('SuperAdmin')) { ?>

                        if (level === 1) {
                            delete items.view;
                            delete items.delete;

                        }

                        <?php }else{
                            ?>

                        if (level === 1) {
                            delete items.view;

                        }
                        <?php } ?>

                    }

                    return items;
                }
            }


            // Event listeners for sorting
            $('#asc-sort').on('click', function() {
                shouldSortAscending = true;
                shouldSortDescending = false;
                Loadalldata(false); // Reload data with ascending sort
            });

            $('#desc-sort').on('click', function() {
                shouldSortDescending = true;
                shouldSortAscending = false;
                Loadalldata(false); // Reload data with descending sort
            });

        </script>
    @endpush
@endsection

<style type="text/css">
    .list-view-button a {
        color: #1a4d80 !important;
        font-size: 1rem !important;
    }

    .list-view-button i {
        font-size: 1rem !important;
        margin-right: 2px;
    }

    .grid-view-button a {
        color: #1a4d80 !important;
        font-size: 1rem !important;
    }

    .grid-view-button i {
        font-size: 1rem !important;
        margin-right: 2px;
    }

    #search-input {
        display: block !important;
        outline-offset: -2px;
        -webkit-appearance: none;
        border: 2px solid #232f3e !important;
        box-shadow: 3px 3px 5px #ccc;
        border-radius: 5px;
        padding: 5px;
        outline: none !important;
        font-size: 1rem;
    }

    .list-view-button a:hover {
        text-decoration: none;
    }

    .grid-view-button a:hover {
        text-decoration: none;
    }
</style>
