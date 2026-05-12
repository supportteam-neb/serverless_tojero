//ajax call to controller

Loadalldata(false);
function Loadalldata(dragstatus) {
    $.ajax({

        url: 'getFilePaths',
        type: 'get',
        data: {"getFilePaths": ''},
        dataType: 'json',
        beforeSend: function () {

        },
        complete: function () {

        },
        success: function (response) {

            //create file array
            var files = Array();

            //console.log(files);
            //fetch each paths from json
            $.each((response), function (i, p) {
                //console.log(p);
                files.push({webkitRelativePath: p.location, lastmodified: p.last_modified, size: p.file_size});
            });

            //console.log(files);
            var idcount = 0;
            var treeJSON = [];
            var idmap = {};

            //fetching paths by seperating '/'
            //more documentation - https://www.jstree.com/
            function add(dirs, last_modified, size_file) {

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
                    if (ext == "jpg" || ext == "jpeg" || ext == "png") {

                        ty = "fa fa-file-image";
                        format = "file";
                    }
                    if (ext == "mp4") {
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
                treeJSON.push({
                    id: id,
                    parent: parent,
                    text: treetext,
                    type: format,
                    fullfilename: name,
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

                add(name.split("/"), last_modified, size_file);
            }

            // console.log(treeJSON);
            $('#tree')
                .jstree({
                    'core': {
                        'check_callback': true,
                        'data': treeJSON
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
                    "plugins": ['themes', 'html_data', 'crrm', 'dnd', 'contextmenu', "search", "types", "ui"],
                    "search": {
                        "case_sensitive": false,
                        "show_only_matches": true
                    },
                    "themes": {"stripes": true},
                    state: {"opened": true},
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
                });
            var tree = $('#tree').jstree(true);

            tree.refresh();

        }
    });
}
function formatBytes(bytes, decimals = 2) {
    if (!+bytes) return '0 Bytes'

    const k = 1024
    const dm = decimals < 0 ? 0 : decimals
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB']

    const i = Math.floor(Math.log(bytes) / Math.log(k))

    return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`
}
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

$("#tree").on("show_contextmenu.jstree", function (e,data) {

if(data.node.original.text === "ATX") {
    $('.vakata-context').remove();
}

})



function customMenu(node)
{
    var items = {
        "Create": {
            "label": "Create New Folder",
            action: function() {

                createFolder(node);
            },
            separator_before: true
        },
        "view": {
            label: "View Files",
            action: function (obj) {
                $(this).addClass('show-image-trigger-clicked');
                console.log(node.original.fullfilename);

                if (node.original.type === 'file') {

                    ShowFiles(node);
                }else {
                    GetFiles(node);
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
        "Upload" : {
            label: "Upload Files",
            action: function() {
                UploadFiles(node);
            },
            separator_before: true
        },
        "delete": {
            label: "Delete",
            action: function () {
                var myContent = node.text;
                var deletetext = myContent.replace(/(<([^>]+)>)/ig,"")
                if (confirm("Really delete " + deletetext + "?")) {
                    deleteNode(node);
                }
            },
            separator_before: true
        }
    }

    if (node.original.type === 'file') {


        delete items.Create;
        delete items.Upload;

    }

    return items;
}


$('#tree').bind("dblclick.jstree", function (event) {
    var tree = $(this).jstree();
    var node = tree.get_node(event.target);

    if(node.original.type == "file") {
        ShowFiles(node);
    }
  //  console.log(node);
});

